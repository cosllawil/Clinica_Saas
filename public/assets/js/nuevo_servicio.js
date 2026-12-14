document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") lucide.createIcons();
  if (
    typeof jQuery !== "undefined" &&
    typeof jQuery.fn.select2 !== "undefined"
  ) {
    jQuery(".historia-select2").select2({
      theme: "perfil-select",
      width: "100%",
    });
  }

  const form = document.getElementById("form-servicio");
  const codigo = form?.querySelector('[name="codigo"]');
  const nombre = form?.querySelector('[name="nombre"]');
  nombre?.focus();
  const showValidation = (message) => window.ClinicaValidation?.show("Validación", message);

  codigo?.addEventListener("input", function () {
    if (this.readOnly) return;
    this.value = this.value.replace(/[^a-zA-Z0-9_\-ñÑ]/g, "").toUpperCase();
  });
  nombre?.addEventListener("input", function () {
    const position = this.selectionStart;
    this.value = this.value
      .toLowerCase()
      .replace(/(^|\s)(\S)/g, (match) => match.toUpperCase());
    this.setSelectionRange(position, position);
  });

  form?.addEventListener("keydown", (event) => {
    if (event.key !== "Enter" || event.target.closest("button")) return;
    event.preventDefault();
    const fields = Array.from(
      form.querySelectorAll('input:not([type="hidden"]):not([readonly]), select, textarea'),
    );
    const currentIndex = fields.indexOf(event.target);
    fields[currentIndex + 1]?.focus();
  });

  form?.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!codigo?.readOnly && !codigo?.value.trim()) {
      showValidation("Por favor, ingresa el código del servicio.");
      codigo?.focus();
      return;
    }
    if (!nombre?.value.trim()) {
      showValidation("Por favor, ingresa el nombre del servicio.");
      nombre?.focus();
      return;
    }
    if (!form.querySelector('[name="area_id"]')?.value) {
      showValidation("Por favor, selecciona el área del servicio.");
      return;
    }

    fetch("/Clinica_Saas/api/guardar-servicio", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          window.confirmarRegistroFormulario("/Clinica_Saas/servicios", "Servicio", "id_servicio", form);
          return;
        }
        if (window.ClinicaValidation?.fiscalConflict(data.fiscal_conflict, form)) return;
        showValidation(
          data.message || "Ocurrió un error al guardar el servicio.",
        );
      })
      .catch(() =>
        showValidation(
          "Ocurrió un error de red al intentar guardar el servicio.",
        ),
      );
  });
});
