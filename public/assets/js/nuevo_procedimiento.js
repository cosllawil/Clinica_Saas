document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") lucide.createIcons();
  if (
    typeof jQuery !== "undefined" &&
    typeof jQuery.fn.select2 !== "undefined"
  ) {
    jQuery("#form-procedimiento .historia-select2:not(.select2-hidden-accessible)").select2({
      theme: "perfil-select",
      width: "100%",
    });
  }

  const form = document.getElementById("form-procedimiento");
  const codigo = form?.querySelector('[name="codigo"]');
  const nombre = form?.querySelector('[name="nombre"]');
  const costo = form?.querySelector('[name="PrecioUnitario"]');
  const estado = form?.querySelector('[name="estado"]');
  if (form) form.noValidate = true;
  codigo?.focus();
  const focusField = (field) => {
    if (!field) return;
    const selection = field.matches('select.select2-hidden-accessible')
      ? field.nextElementSibling?.querySelector('.select2-selection')
      : null;
    (selection || field).focus();
  };
  const showValidation = (message, field = null) => {
    const modal = document.getElementById("validation-modal");
    const content = document.getElementById("validation-modal-message");
    const close = document.getElementById("validation-modal-close");
    if (!modal || !content || !close) { focusField(field); return; }
    const title = document.getElementById("validation-modal-title");
    if (title) title.textContent = "Validación";
    content.textContent = message;
    modal.classList.add("is-visible");
    close.onclick = () => {
      modal.classList.remove("is-visible");
      close.onclick = null;
      requestAnimationFrame(() => focusField(field));
    };
    close.focus();
  };

  codigo?.addEventListener("input", function () {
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
      form.querySelectorAll('input:not([type="hidden"]), select, textarea'),
    );
    const currentIndex = fields.indexOf(event.target);
    fields[currentIndex + 1]?.focus();
  });

  form?.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!codigo?.value.trim()) {
      showValidation("Por favor, ingresa el código del procedimiento.", codigo);
      return;
    }
    if (!nombre?.value.trim()) {
      showValidation("Por favor, ingresa el Procedimiento.", nombre);
      return;
    }
    if (!costo?.value.trim() || !Number.isFinite(Number(costo.value)) || Number(costo.value) <= 0 || !costo.checkValidity()) {
      showValidation("Por favor, ingresa un Costo válido mayor que cero.", costo);
      return;
    }
    if (!estado || !["0", "1"].includes(estado.value)) {
      showValidation("Por favor, selecciona el Estado.", estado);
      return;
    }

    fetch("/Clinica_Saas/api/guardar-procedimiento", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          window.confirmarRegistroFormulario("/Clinica_Saas/procedimientos", "Procedimiento", "uuid", form);
          return;
        }
        showValidation(
          data.message || "Ocurrió un error al guardar el procedimiento.",
        );
      })
      .catch(() =>
        showValidation(
          "Ocurrió un error de red al intentar guardar el procedimiento.",
        ),
      );
  });
});
