function toggleBilling(type) {
  const btnMensual = document.getElementById("btn-mensual");
  const btnAnual = document.getElementById("btn-anual");
  const dynamicPrices = document.querySelectorAll(".dynamic-price");
  const periods = document.querySelectorAll(".billing-period");

  if (type === "mensual") {
    btnMensual.classList.add("active");
    btnMensual.classList.remove("inactive");
    btnAnual.classList.add("inactive");
    btnAnual.classList.remove("active");

    dynamicPrices.forEach((priceEl) => {
      priceEl.textContent = priceEl.getAttribute("data-mensual");
    });
    periods.forEach((p) => (p.textContent = "/ mes"));
  } else {
    btnAnual.classList.add("active");
    btnAnual.classList.remove("inactive");
    btnMensual.classList.add("inactive");
    btnMensual.classList.remove("active");

    dynamicPrices.forEach((priceEl) => {
      priceEl.textContent = priceEl.getAttribute("data-anual");
    });
    periods.forEach((p) => (p.textContent = "/ año"));
  }
}
