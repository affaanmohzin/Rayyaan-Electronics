<?php
$products = require __DIR__ . '/products.php';
$formatPrice = static function (int $price): string {
    return 'PKR ' . number_format($price);
};
$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f8fc">
    <meta name="description" content="Explore Rayyaan Electronics products and plan an estimated monthly payment that fits your budget.">
    <title>Shop &amp; Plan | Rayyaan Electronics</title>
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="index.php" aria-label="Rayyaan Electronics home">
        <span class="brand-mark">
          <img src="assets/rayyaan-electronics-logo.png" alt="Rayyaan Electronics">
        </span>
      </a>
      <a class="header-link" href="#products">Shop products <span aria-hidden="true">↗</span></a>
    </header>

    <main>
      <section class="hero" aria-labelledby="hero-title">
        <div class="hero-copy">
          <p class="eyebrow"><span class="eyebrow-dot"></span> RAYYAAN PICKS · MADE FOR EVERY DAY</p>
          <h1 id="hero-title">A little more<br><span>within reach.</span></h1>
          <p class="hero-description">Find your next favorite tech, pick a comfortable payment plan, and get a clear estimate before you decide.</p>
          <a class="hero-link" href="#products">Browse the collection <span aria-hidden="true">↓</span></a>
        </div>
        <div class="hero-art" aria-hidden="true">
          <div class="art-glow"></div>
          <div class="orbit orbit-one"></div>
          <div class="orbit orbit-two"></div>
          <div class="hero-products">
            <div class="hero-product-card hero-product-laptop">
              <span class="hero-product-icon"><svg viewBox="0 0 48 48"><use href="assets/product-icons.svg#laptop"></use></svg></span>
              <span>WORK</span>
            </div>
            <div class="hero-product-card hero-product-audio">
              <span class="hero-product-icon"><svg viewBox="0 0 48 48"><use href="assets/product-icons.svg#headphones"></use></svg></span>
              <span>LISTEN</span>
            </div>
            <div class="hero-product-card hero-product-gaming">
              <span class="hero-product-icon"><svg viewBox="0 0 48 48"><use href="assets/product-icons.svg#gaming"></use></svg></span>
              <span>PLAY</span>
            </div>
          </div>
          <div class="floating-chip chip-one"><span class="chip-icon">↗</span><span><b>Fair &amp; flexible</b><small>Plans to explore</small></span></div>
          <div class="floating-chip chip-two"><span class="chip-check">✓</span><span><b>Clear pricing</b><small>Zero surprises</small></span></div>
          <span class="art-spark spark-one">✳</span>
          <span class="art-spark spark-two">✦</span>
        </div>
      </section>

      <section class="products-section" id="products" aria-labelledby="products-title">
        <div class="section-heading">
          <div>
            <p class="eyebrow">THE GOOD STUFF</p>
            <h2 id="products-title">Find your <span>next favorite.</span></h2>
          </div>
          <p>Thoughtful picks, clear prices. Choose a product to start your estimate.</p>
        </div>
        <div class="product-grid">
          <?php foreach ($products as $id => $product): ?>
            <button class="product-card<?= $id === 'smartphone' ? ' is-selected' : '' ?>" type="button" data-product="<?= $escape($id) ?>" aria-pressed="<?= $id === 'smartphone' ? 'true' : 'false' ?>">
              <span class="product-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><use href="assets/product-icons.svg#<?= $escape($product['icon']) ?>"></use></svg></span>
              <span class="product-category"><?= $escape($product['category']) ?></span>
              <span class="product-name"><?= $escape($product['name']) ?></span>
              <span class="product-description"><?= $escape($product['description']) ?></span>
              <span class="product-card-bottom"><strong><?= $escape($formatPrice($product['price'])) ?></strong><span class="product-add" aria-hidden="true">+</span></span>
            </button>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="calculator-section" id="calculator" aria-labelledby="calculator-title">
        <div class="section-heading">
          <div>
            <p class="eyebrow">YOUR PLAN, YOUR WAY</p>
            <h2 id="calculator-title">Let’s make it <span>work for you.</span></h2>
          </div>
          <p>Adjust your details to explore an estimated monthly payment.</p>
        </div>

        <div class="calculator-card">
          <form class="calculator-form" id="calculator-form" method="post" action="receipt.php">
            <div class="form-heading">
              <span class="step-number">01</span>
              <div><h3>Your purchase</h3><p>Choose a pick or enter your own price.</p></div>
            </div>

            <label class="field-label" for="product-type">Choose a product</label>
            <div class="select-wrap">
              <select id="product-type" name="product" required>
                <?php foreach ($products as $id => $product): ?>
                  <option value="<?= $escape($id) ?>" data-price="<?= $product['price'] ?>"<?= $id === 'smartphone' ? ' selected' : '' ?>><?= $escape($product['name']) ?></option>
                <?php endforeach; ?>
              </select>
              <span class="select-chevron" aria-hidden="true">⌄</span>
            </div>

            <label class="field-label price-label" for="product-price">Product price</label>
            <div class="price-input">
              <span class="currency-prefix">PKR</span>
              <input id="product-price" name="price" type="number" min="1000" max="10000000" step="1" value="<?= $products['smartphone']['price'] ?>" inputmode="numeric" required aria-describedby="price-help">
            </div>
            <p class="field-help" id="price-help">Catalog prices are estimates and may change in store.</p>

            <div class="form-divider"></div>
            <div class="form-heading compact-heading">
              <span class="step-number">02</span>
              <div><h3>Shape your payments</h3><p>Choose an upfront amount and a timeline.</p></div>
            </div>

            <div class="range-heading">
              <label class="field-label" for="down-payment">Down payment</label>
              <output class="range-value" id="down-payment-value" for="down-payment">30%</output>
            </div>
            <input id="down-payment" class="range-input" name="down_payment" type="range" min="0" max="80" step="1" value="30">
            <div class="range-ends"><span>0%</span><span>80%</span></div>
            <div class="down-payment-amount"><span>Upfront amount</span><strong id="down-payment-amount"><?= $escape($formatPrice((int) round($products['smartphone']['price'] * 0.3))) ?></strong></div>

            <div class="field-row">
              <div>
                <label class="field-label" for="term">Payment period</label>
                <div class="select-wrap">
                  <select id="term" name="term">
                    <?php foreach ([3, 6, 9, 12, 18, 24, 36] as $months): ?>
                      <option value="<?= $months ?>"<?= $months === 12 ? ' selected' : '' ?>><?= $months ?> months</option>
                    <?php endforeach; ?>
                  </select>
                  <span class="select-chevron" aria-hidden="true">⌄</span>
                </div>
              </div>
              <div>
                <label class="field-label" for="annual-rate">Est. annual rate</label>
                <div class="rate-input">
                  <input id="annual-rate" name="annual_rate" type="number" min="0" max="40" step="0.25" value="18" inputmode="decimal" required>
                  <span>%</span>
                </div>
              </div>
            </div>
            <p class="rate-help">Illustrative rate only. Confirm current terms with our team.</p>
            <p class="form-error" id="form-error" role="alert" hidden></p>
            <button class="receipt-submit" type="submit">Create estimate receipt <span aria-hidden="true">→</span></button>
          </form>

          <aside class="result-panel" aria-live="polite" aria-atomic="true">
            <div class="result-topline"><span class="result-icon" aria-hidden="true">✦</span><span>YOUR ESTIMATED PLAN</span></div>
            <p class="result-intro">Your estimated monthly payment</p>
            <p class="monthly-payment" id="monthly-payment"><?= $escape($formatPrice(0)) ?><span> / month</span></p>
            <p class="result-product" id="result-product"><?= $escape($products['smartphone']['name']) ?> · 12-month plan</p>

            <div class="result-rule"></div>
            <div class="summary-row"><span>Product price</span><strong id="summary-price"><?= $escape($formatPrice($products['smartphone']['price'])) ?></strong></div>
            <div class="summary-row"><span>Upfront payment</span><strong id="summary-down-payment"><?= $escape($formatPrice((int) round($products['smartphone']['price'] * 0.3))) ?></strong></div>
            <div class="summary-row"><span>Estimated financed amount</span><strong id="summary-financed"><?= $escape($formatPrice((int) round($products['smartphone']['price'] * 0.7))) ?></strong></div>
            <div class="summary-row"><span>Estimated total of payments</span><strong id="summary-total"><?= $escape($formatPrice(0)) ?></strong></div>

            <div class="payment-progress" aria-hidden="true"><span id="payment-progress"></span></div>
            <div class="progress-labels"><span>Upfront</span><span>Monthly payments</span></div>
            <p class="disclaimer">Illustrative estimate only, not a financing offer. Final prices, rates, eligibility, and terms may vary.</p>
          </aside>
        </div>
        <p class="section-footnote"><span aria-hidden="true">ⓘ</span> No commitment — just a clearer picture of your budget.</p>
      </section>
    </main>

    <footer class="site-footer">
      <span>© <?= date('Y') ?> Rayyaan Electronics</span>
      <span>Tech that fits your life.</span>
    </footer>
  </body>
</html>
