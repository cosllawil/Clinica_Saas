document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  if (
    typeof jQuery !== "undefined" &&
    typeof jQuery.fn.select2 !== "undefined"
  ) {
    jQuery(".historia-select2").select2({
      theme: "perfil-select",
      width: "100%",
    });
  }

  const form = document.getElementById("form-consultorio");
  const codigo = form?.querySelector('[name="codigo"]');
  const nombre = form?.querySelector('[name="nombre"]');
  const servicio = form?.querySelector('[name="servicio_id"]');
  const piso = form?.querySelector('[name="piso"]');
  const ubicacion = form?.querySelector('[name="ubicacion"]');

  nombre?.focus();

  const showValidation = (message) => window.ClinicaValidation?.show("Validación", message);

  codigo?.addEventListener("input", function () {
    if (this.readOnly) return;
    this.value = this.value.replace(/[^a-zA-Z0-9_\-ñÑ]/g, "").toUpperCase();
  });

  [nombre, piso, ubicacion].forEach((field) => {
    field?.addEventListener("input", function () {
      const start = this.selectionStart;
      const end = this.selectionEnd;
      this.value = this.value
        .toLowerCase()
        .replace(/(^|\s)(\S)/g, (match) => match.toUpperCase());
      this.setSelectionRange(start, end);
    });
  });

  form?.addEventListener("keydown", (event) => {
    if (event.key !== "Enter" || event.target.closest("button")) {
      return;
    }

    event.preventDefault();

    const fields = Array.from(
      form.querySelectorAll('input:not([type="hidden"]):not([readonly]), select'),
    );
    const currentIndex = fields.indexOf(event.target);
    const nextField = fields[currentIndex + 1];

    nextField?.focus();
  });

  form?.addEventListener("submit", (event) => {
    event.preventDefault();

    if (!codigo?.readOnly && !codigo?.value.trim()) {
      showValidation("Por favor, ingresa el código del consultorio.");
      codigo?.focus();
      return;
    }

    if (!nombre?.value.trim()) {
      showValidation("Por favor, ingresa el nombre del consultorio.");
      nombre?.focus();
      return;
    }

    if (!servicio?.value) {
      showValidation("Por favor, selecciona el servicio del consultorio.");
      return;
    }

    fetch("/Clinica_Saas/api/guardar-consultorio", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          window.confirmarRegistroFormulario("/Clinica_Saas/consultorios", "Consultorio", "id_consultorio", form);
          return;
        }

        showValidation(
          data.message || "Ocurrió un error al guardar el consultorio.",
        );
      })
      .catch(() =>
        showValidation(
          "Ocurrió un error de red al intentar guardar el consultorio.",
        ),
      );
  });
});
