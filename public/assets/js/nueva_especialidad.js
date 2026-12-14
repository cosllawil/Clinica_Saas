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

  const formEspecialidad = document.getElementById("form-especialidad");
  const codigo = formEspecialidad?.querySelector('[name="codigo"]');
  const nombre = formEspecialidad?.querySelector('[name="nombre"]');
  const descripcion = formEspecialidad?.querySelector('[name="descripcion"]');

  if (codigo?.readOnly) nombre?.focus();
  else codigo?.focus();

  codigo?.addEventListener("input", function () {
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

  const showValidationModal = (message) => window.ClinicaValidation?.show("Validación", message);

  function showSuccessModal() {
    window.confirmarRegistroFormulario("/Clinica_Saas/especialidades", "Registro de especialidad", "id_especialidad", formEspecialidad);
  }

  formEspecialidad?.addEventListener("keydown", (event) => {
    if (
      event.key !== "Enter" ||
      event.target.closest("button") ||
      event.target.tagName.toLowerCase() === "textarea"
    )
      return;
    event.preventDefault();
    const fields = Array.from(
      formEspecialidad.querySelectorAll(
        'input:not([type="hidden"]), select, textarea',
      ),
    );
    const currentIndex = fields.indexOf(event.target);
    if (fields[currentIndex + 1]) {
      fields[currentIndex + 1].focus();
    }
  });

  formEspecialidad?.addEventListener("submit", (event) => {
    event.preventDefault();

    if (!codigo?.value.trim()) {
      showValidationModal("Por favor, ingresa el código de la especialidad.");
      codigo?.focus();
      return;
    }

    if (!nombre?.value.trim()) {
      showValidationModal("Por favor, ingresa el nombre de la especialidad.");
      nombre?.focus();
      return;
    }

    const btnGuardar = document.getElementById("btn-guardar");
    const btnText = btnGuardar?.querySelector(".btn-text");
    const originalText = btnText?.textContent ?? "";
    if (btnGuardar && btnText) {
      btnGuardar.disabled = true;
      btnText.textContent = "Guardando...";
    }

    fetch("/Clinica_Saas/api/guardar-especialidad", {
      method: "POST",
      body: new FormData(formEspecialidad),
    })
      .then((response) => response.json())
      .then((data) => {
        if (btnGuardar && btnText) {
          btnGuardar.disabled = false;
          btnText.textContent = originalText;
        }

        if (data.success) {
          if (data.codigo && codigo) codigo.value = data.codigo;
          showSuccessModal();
          return;
        }
        if (window.ClinicaValidation?.fiscalConflict(data.fiscal_conflict, formEspecialidad)) return;
        showValidationModal(
          data.message || "Ocurrió un error al guardar la especialidad.",
        );
      })
      .catch(() => {
        if (btnGuardar && btnText) {
          btnGuardar.disabled = false;
          btnText.textContent = originalText;
        }
        showValidationModal(
          "Ocurrió un error de red al intentar guardar la especialidad.",
        );
      });
  });
});
