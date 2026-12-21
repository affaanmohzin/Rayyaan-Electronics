<?php
$products = require __DIR__ . '/products.php';
$allowedTerms = [3, 6, 9, 12, 18, 24, 36];
$errors = [];

$productId = $_POST['product'] ?? '';
$priceValue = $_POST['price'] ?? '';
$depositValue = $_POST['down_payment'] ?? '';
$termValue = $_POST['term'] ?? '';
$rateValue = $_POST['annual_rate'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    $errors[] = 'Please create an estimate from the calculator first.';
}

if (!is_string($productId) || !isset($products[$productId])) {
    $errors[] = 'Choose a valid product from the catalog.';
    $productId = '';
}

$price = is_string($priceValue) && filter_var($priceValue, FILTER_VALIDATE_INT) !== false
    ? (int) $priceValue
    : 0;
if ($price < 1000 || $price > 10000000) {
    $errors[] = 'Product price must be between PKR 1,000 and PKR 10,000,000.';
}

$depositPercent = is_string($depositValue) && filter_var($depositValue, FILTER_VALIDATE_INT) !== false
    ? (int) $depositValue
    : -1;
if ($depositPercent < 0 || $depositPercent > 80) {
    $errors[] = 'Down payment must be between 0% and 80%.';
}

$term = is_string($termValue) && filter_var($termValue, FILTER_VALIDATE_INT) !== false
    ? (int) $termValue
    : 0;
if (!in_array($term, $allowedTerms, true)) {
    $errors[] = 'Choose a valid payment period.';
}

$annualRate = is_string($rateValue) && is_numeric($rateValue) ? (float) $rateValue : -1;
if (!is_finite($annualRate) || $annualRate < 0 || $annualRate > 40) {
    $errors[] = 'Annual rate must be between 0% and 40%.';
}

if ($errors !== [] && $_SERVER['REQUEST_METHOD'] === 'POST') {
    http_response_code(422);
}

$formatPrice = static function (float|int $amount): string {
    return 'PKR ' . number_format((int) round($amount));
};
$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

if ($errors === []) {
    $product = $products[$productId];
    $upfront = (int) round($price * $depositPercent / 100);
    $financed = $price - $upfront;
    $monthlyRate = $annualRate / 100 / 12;
    $monthlyPayment = $monthlyRate === 0.0
        ? $financed / $term
        : $financed * $monthlyRate / (1 - (1 + $monthlyRate) ** -$term);
    $totalPayments = (int) round($monthlyPayment * $term);
    $monthlyPayment = (int) round($monthlyPayment);
    $reference = 'RY-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f8fc">
    <title><?= $errors === [] ? 'Estimate Receipt' : 'Estimate Error' ?> | Rayyaan Electronics</title>
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
  </head>
  <body class="receipt-page">
    <header class="site-header">
      <a class="brand" href="index.php" aria-label="Rayyaan Electronics home">
        <span class="brand-mark">
          <img src="assets/rayyaan-electronics-logo.png" alt="Rayyaan Electronics">
        </span>
      </a>
      <a class="header-link" href="index.php">← Back to shop</a>
    </header>

    <main class="receipt-main">
      <?php if ($errors !== []): ?>
        <section class="receipt-card receipt-error" aria-labelledby="receipt-title">
          <p class="eyebrow">ESTIMATE NOT CREATED</p>
          <h1 id="receipt-title">Let’s try <span>that again.</span></h1>
          <ul class="receipt-errors">
            <?php foreach ($errors as $error): ?>
              <li><?= $escape($error) ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="receipt-back" href="index.php#calculator">Return to calculator <span aria-hidden="true">→</span></a>
        </section>
      <?php else: ?>
        <section class="receipt-card" aria-labelledby="receipt-title">
          <div class="receipt-banner">
            <p class="eyebrow"><span class="eyebrow-dot"></span> RAYYAAN ELECTRONICS</p>
            <span class="receipt-status">ESTIMATE ONLY</span>
          </div>
          <div class="receipt-title-row">
            <div>
              <p class="receipt-kicker">YOUR PLAN SUMMARY</p>
              <h1 id="receipt-title">Estimate <span>receipt.</span></h1>
            </div>
            <div class="receipt-reference"><span>REFERENCE</span><strong><?= $escape($reference) ?></strong><small><?= $escape(date('d M Y')) ?></small></div>
          </div>

          <div class="receipt-product">
            <span class="receipt-product-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><use href="assets/product-icons.svg#<?= $escape($product['icon']) ?>"></use></svg></span>
            <div><span>YOUR SELECTED PRODUCT</span><strong><?= $escape($product['name']) ?></strong></div>
            <strong class="receipt-price"><?= $escape($formatPrice($price)) ?></strong>
          </div>

          <div class="receipt-payment">
            <span>ESTIMATED MONTHLY PAYMENT</span>
            <strong><?= $escape($formatPrice($monthlyPayment)) ?><small> / month</small></strong>
            <span><?= $term ?> months · <?= $escape(number_format($annualRate, 2)) ?>% illustrative annual rate</span>
          </div>

          <div class="receipt-breakdown">
            <div><span>Product price</span><strong><?= $escape($formatPrice($price)) ?></strong></div>
            <div><span>Down payment (<?= $depositPercent ?>%)</span><strong><?= $escape($formatPrice($upfront)) ?></strong></div>
            <div><span>Estimated financed amount</span><strong><?= $escape($formatPrice($financed)) ?></strong></div>
            <div><span>Payment period</span><strong><?= $term ?> months</strong></div>
            <div class="receipt-total"><span>Estimated total of monthly payments</span><strong><?= $escape($formatPrice($totalPayments)) ?></strong></div>
            <div class="receipt-total"><span>Estimated total including down payment</span><strong><?= $escape($formatPrice($totalPayments + $upfront)) ?></strong></div>
          </div>

          <p class="receipt-disclaimer">This estimate receipt is for planning purposes only and is not proof of purchase, payment, credit approval, or a financing offer. Product availability, prices, rates, fees, eligibility, and final terms must be confirmed with Rayyaan Electronics.</p>
          <div class="receipt-actions">
            <a class="receipt-back" href="index.php#calculator">← Edit your estimate</a>
            <button class="receipt-print" type="button" onclick="window.print()">Print estimate <span aria-hidden="true">↗</span></button>
          </div>
        </section>
      <?php endif; ?>
    </main>

    <footer class="site-footer">
      <span>© <?= date('Y') ?> Rayyaan Electronics</span>
      <span>Tech that fits your life.</span>
    </footer>
  </body>
</html>
