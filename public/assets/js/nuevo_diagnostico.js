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

  const form = document.getElementById("form-diagnostico");
  const codigo = form?.querySelector('[name="codigo"]');
  const descripcion = form?.querySelector('[name="descripcion"]');
  let pendingField = null;
  codigo?.focus();
  const showValidation = (message, field = pendingField) => {
    const modal = document.getElementById("validation-modal");
    const content = document.getElementById("validation-modal-message");
    const close = document.getElementById("validation-modal-close");
    if (!modal || !content) return;
    content.textContent = message;
    modal.classList.add("is-visible");
    close?.addEventListener(
      "click",
      () => { modal.classList.remove("is-visible"); const restoreFocus = () => { if (modal.classList.contains("is-visible")) { requestAnimationFrame(restoreFocus); return; } field?.focus(); }; requestAnimationFrame(restoreFocus); },
      { once: true },
    );
  };

  codigo?.addEventListener("input", function () {
    this.value = this.value.replace(/[^a-zA-Z0-9_\-ñÑ]/g, "").toUpperCase();
  });
  descripcion?.addEventListener("input", function () {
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
      pendingField = codigo;
      showValidation("Por favor, ingresa el código del diagnóstico.");
      codigo?.focus();
      return;
    }
    if (!descripcion?.value.trim()) {
      pendingField = descripcion;
      showValidation("Por favor, ingresa la descripción del diagnóstico.");
      descripcion?.focus();
      return;
    }

    fetch("/Clinica_Saas/api/guardar-diagnostico", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          window.confirmarRegistroFormulario("/Clinica_Saas/diagnosticos", "Diagnóstico", "id_diagnostico", form);
          return;
        }
        showValidation(
          data.message || "Ocurrió un error al guardar el diagnóstico.",
        );
      })
      .catch(() =>
        showValidation(
          "Ocurrió un error de red al intentar guardar el diagnóstico.",
        ),
      );
  });
});
