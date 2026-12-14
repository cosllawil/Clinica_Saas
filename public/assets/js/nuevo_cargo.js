document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") lucide.createIcons();
  if (typeof jQuery !== "undefined" && typeof jQuery.fn.select2 !== "undefined")
    jQuery(".historia-select2").select2({
      theme: "perfil-select",
      width: "100%",
    });
  const form = document.getElementById("form-cargo");
  const codigo = form?.querySelector('[name="codigo"]');
  const nombre = form?.querySelector('[name="nombre"]');
  nombre?.focus();
  const showValidation = (message) => window.ClinicaValidation?.show("Validación", message);
  codigo?.addEventListener("input", function () {
    if (this.readOnly) return;
    this.value = this.value.replace(/[^a-zA-Z0-9_\-ñÑ]/g, "").toUpperCase();
  });
  nombre?.addEventListener("input", function () {
    const p = this.selectionStart;
    this.value = this.value
      .toLowerCase()
      .replace(/(^|\s)(\S)/g, (m) => m.toUpperCase());
    this.setSelectionRange(p, p);
  });
  form?.addEventListener("keydown", (event) => {
    if (event.key !== "Enter" || event.target.closest("button")) return;
    event.preventDefault();
    const fields = Array.from(
      form.querySelectorAll('input:not([type="hidden"]):not([readonly]), select'),
    );
    const currentIndex = fields.indexOf(event.target);
    fields[currentIndex + 1]?.focus();
  });
  form?.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!codigo?.readOnly && !codigo?.value.trim()) {
      showValidation("Por favor, ingresa el código del cargo.");
      codigo?.focus();
      return;
    }
    if (!nombre?.value.trim()) {
      showValidation("Por favor, ingresa el nombre del cargo.");
      nombre?.focus();
      return;
    }
    fetch("/Clinica_Saas/api/guardar-cargo", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) =>
        data.success
          ? (window.confirmarRegistroFormulario("/Clinica_Saas/cargos", "Cargo", "id_cargo", form))
          : showValidation(
              data.message || "Ocurrió un error al guardar el cargo.",
            ),
      )
      .catch(() =>
        showValidation("Ocurrió un error de red al intentar guardar el cargo."),
      );
  });
});
