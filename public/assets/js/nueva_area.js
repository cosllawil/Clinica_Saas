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

  const formArea = document.getElementById("form-area");
  const codigo = formArea?.querySelector('[name="codigo"]');
  const nombre = formArea?.querySelector('[name="nombre"]');
  const descripcion = formArea?.querySelector('[name="descripcion"]');

  nombre?.focus();

  codigo?.addEventListener("input", function () {
    if (this.readOnly) return;
    this.value = this.value.replace(/[^a-zA-Z0-9_\-ñÑ]/g, "").toUpperCase();
  });

  const capitalizarPalabras = (value) =>
    value.toLowerCase().replace(/(^|\s)(\S)/g, (match) => match.toUpperCase());

  [nombre, descripcion].forEach((field) => {
    field?.addEventListener("input", function () {
      const start = this.selectionStart;
      const end = this.selectionEnd;
      this.value = capitalizarPalabras(this.value);
      this.setSelectionRange(start, end);
    });
  });

  const showAreaValidationModal = (message) => window.ClinicaValidation?.show("Validación", message);

  formArea?.addEventListener("keydown", (event) => {
    if (event.key !== "Enter" || event.target.closest("button")) return;
    event.preventDefault();
    const fields = Array.from(
      formArea.querySelectorAll('input:not([type="hidden"]):not([readonly]), select, textarea'),
    );
    const currentIndex = fields.indexOf(event.target);
    fields[currentIndex + 1]?.focus();
  });

  formArea?.addEventListener("submit", (event) => {
    event.preventDefault();

    if (!codigo?.readOnly && !codigo?.value.trim()) {
      showAreaValidationModal("Por favor, ingresa el código del área.");
      codigo?.focus();
      return;
    }

    if (!nombre?.value.trim()) {
      showAreaValidationModal("Por favor, ingresa el nombre del área.");
      nombre?.focus();
      return;
    }

    const loadingOverlay = document.getElementById("historia-loading-overlay");
    if (loadingOverlay) {
      if (loadingOverlay.parentElement !== document.body)
        document.body.appendChild(loadingOverlay);
      const loadingText = loadingOverlay.querySelector("span");
      if (loadingText) loadingText.textContent = "Guardando área...";
      loadingOverlay.classList.remove("hidden");
      loadingOverlay.classList.add("flex");
    }

    fetch("/Clinica_Saas/api/guardar-area", {
      method: "POST",
      body: new FormData(formArea),
    })
      .then((response) => response.json())
      .then((data) => {
        if (loadingOverlay) {
          loadingOverlay.classList.remove("flex");
          loadingOverlay.classList.add("hidden");
        }
        if (data.success) {
          window.confirmarRegistroFormulario("/Clinica_Saas/areas", "Registro de área", "id_area", formArea);
          return;
        }
        showAreaValidationModal(
          data.message || "Ocurrió un error al guardar el área.",
        );
      })
      .catch(() => {
        if (loadingOverlay) {
          loadingOverlay.classList.remove("flex");
          loadingOverlay.classList.add("hidden");
        }
        showAreaValidationModal(
          "Ocurrió un error de red al intentar guardar el área.",
        );
      });
  });
});
