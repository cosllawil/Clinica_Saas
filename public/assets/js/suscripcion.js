document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }
  const btnLogout = document.getElementById("btn-suscripcion-logout");
  if (btnLogout) {
    btnLogout.addEventListener("click", () => {
      window.location.href = "/Clinica_Saas/logout";
    });
  }
});
