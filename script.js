const form = document.querySelector("#calculator-form");
const priceInput = document.querySelector("#product-price");
const downPaymentInput = document.querySelector("#down-payment");
const termInput = document.querySelector("#term");
const rateInput = document.querySelector("#annual-rate");
const productTypeInput = document.querySelector("#product-type");
const errorMessage = document.querySelector("#form-error");
const productCards = document.querySelectorAll(".product-card");

const number = new Intl.NumberFormat("en-PK", {
  maximumFractionDigits: 0,
});

const percent = new Intl.NumberFormat("en-PK", {
  maximumFractionDigits: 2,
});

function formatCurrency(amount) {
  return `PKR ${number.format(Math.round(amount))}`;
}

function updateRangeTrack() {
  const min = Number(downPaymentInput.min);
  const max = Number(downPaymentInput.max);
  const value = Number(downPaymentInput.value);
  const percentage = ((value - min) / (max - min)) * 100;
  downPaymentInput.style.background = `linear-gradient(to right, var(--blue) 0%, var(--blue) ${percentage}%, #dce4ef ${percentage}%, #dce4ef 100%)`;
}

function updateProduct(productId, scrollToCalculator = false) {
  const option = Array.from(productTypeInput.options).find((item) => item.value === productId);
  if (!option) {
    return;
  }

  productTypeInput.value = productId;
  priceInput.value = option.dataset.price;
  productCards.forEach((card) => {
    const selected = card.dataset.product === productId;
    card.classList.toggle("is-selected", selected);
    card.setAttribute("aria-pressed", String(selected));
  });
  calculate();

  if (scrollToCalculator) {
    document.querySelector("#calculator").scrollIntoView({ behavior: "smooth", block: "start" });
  }
}

function calculate() {
  const price = Number(priceInput.value);
  const depositPercent = Number(downPaymentInput.value);
  const months = Number(termInput.value);
  const annualRate = Number(rateInput.value);

  if (
    !Number.isFinite(price) ||
    price < Number(priceInput.min) ||
    price > Number(priceInput.max) ||
    !Number.isFinite(depositPercent) ||
    depositPercent < Number(downPaymentInput.min) ||
    depositPercent > Number(downPaymentInput.max) ||
    !Number.isFinite(months) ||
    months <= 0 ||
    !Number.isFinite(annualRate) ||
    annualRate < Number(rateInput.min) ||
    annualRate > Number(rateInput.max)
  ) {
    errorMessage.textContent = "Please enter a valid price and annual rate within the stated ranges.";
    errorMessage.hidden = false;
    return;
  }

  errorMessage.hidden = true;
  const upfront = price * (depositPercent / 100);
  const financed = price - upfront;
  const monthlyRate = annualRate / 100 / 12;
  const monthlyPayment = monthlyRate === 0
    ? financed / months
    : financed * monthlyRate / (1 - (1 + monthlyRate) ** -months);
  const totalPayments = Math.round(monthlyPayment * months);

  document.querySelector("#down-payment-value").textContent = `${percent.format(depositPercent)}%`;
  document.querySelector("#down-payment-amount").textContent = formatCurrency(upfront);
  document.querySelector("#monthly-payment").innerHTML = `${formatCurrency(Math.round(monthlyPayment))}<span> / month</span>`;
  document.querySelector("#result-product").textContent = `${productTypeInput.selectedOptions[0].textContent} · ${months}-month plan`;
  document.querySelector("#summary-price").textContent = formatCurrency(price);
  document.querySelector("#summary-down-payment").textContent = formatCurrency(upfront);
  document.querySelector("#summary-financed").textContent = formatCurrency(financed);
  document.querySelector("#summary-total").textContent = formatCurrency(totalPayments);
  document.querySelector("#payment-progress").style.width = `${depositPercent}%`;
  updateRangeTrack();
}

form.addEventListener("input", calculate);
form.addEventListener("change", (event) => {
  if (event.target === productTypeInput) {
    updateProduct(productTypeInput.value);
    return;
  }
  calculate();
});
productCards.forEach((card) => {
  card.addEventListener("click", () => updateProduct(card.dataset.product, true));
});

updateProduct(productTypeInput.value);
calculate();
