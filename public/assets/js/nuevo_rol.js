document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") lucide.createIcons();
  if (typeof jQuery !== "undefined" && typeof jQuery.fn.select2 !== "undefined")
    jQuery(".historia-select2").select2({
      theme: "perfil-select",
      width: "100%",
    });
  const form = document.getElementById("form-Rol");
  const codigo = form?.querySelector('[name="codigo"]');
  const nombre = form?.querySelector('[name="nombre"]');
  codigo?.focus();
  const showValidation = (message) => {
    const modal = document.getElementById("validation-modal");
    const content = document.getElementById("validation-modal-message");
    const close = document.getElementById("validation-modal-close");
    if (!modal || !content) return;
    content.textContent = message;
    modal.classList.add("is-visible");
    close?.focus();
    close?.addEventListener(
      "click",
      () => modal.classList.remove("is-visible"),
      { once: true },
    );
  };
  codigo?.addEventListener("input", function () {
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
      form.querySelectorAll('input:not([type="hidden"]), select'),
    );
    const currentIndex = fields.indexOf(event.target);
    fields[currentIndex + 1]?.focus();
  });
  form?.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!codigo?.value.trim()) {
      showValidation("Por favor, ingresa el código del rol.");
      codigo?.focus();
      return;
    }
    if (!nombre?.value.trim()) {
      showValidation("Por favor, ingresa el nombre del rol.");
      nombre?.focus();
      return;
    }
    fetch("/Clinica_Saas/api/guardar-rol", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) =>
        data.success
          ? (window.confirmarRegistroFormulario("/Clinica_Saas/roles", "Rol", "id_rol", form))
          : showValidation(
              data.message || "Ocurrió un error al guardar el rol.",
            ),
      )
      .catch(() =>
        showValidation("Ocurrió un error de red al intentar guardar el rol."),
      );
  });
});
