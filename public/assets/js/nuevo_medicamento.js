document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("form-medicamento");
  if (!form) return;
  form.elements.med_CodMed?.focus();
  const medicamentoField = form.elements.med_Nombre;
  medicamentoField?.addEventListener("input", () => {
    medicamentoField.value = medicamentoField.value.toUpperCase();
  });
  const show = message => {
    const modal = document.getElementById("validation-modal");
    document.getElementById("validation-modal-title").textContent = "Validación";
    document.getElementById("validation-modal-message").textContent = message;
    modal.classList.add("is-visible");
    const close = document.getElementById("validation-modal-close");
    close.onclick = () => modal.classList.remove("is-visible");
    close.focus();
  };
  const button = form.querySelector("button");
  form.addEventListener("submit", async event => {
    event.preventDefault();
    if (button.disabled) return;
    const requiredFields = [["med_CodMed", "Código"], ["med_Nombre", "Medicamento"], ["med_Concen", "Concentración"], ["med_Costo", "Costo"], ["stock_minimo", "Stock mínimo"]];
    for (const [name, label] of requiredFields) {
      const field = form.elements[name];
      if (!field || String(field.value ?? "").trim() === "") {
        show(`Por favor, ingresa el campo ${label}.`);
        field?.focus();
        return;
      }
    }
    if (!form.checkValidity()) { show("Revisa los valores ingresados en el formulario."); return; }
    button.disabled = true;
    try {
      const response = await fetch("/Clinica_Saas/api/guardar-medicamento", {method: "POST", body: new FormData(form)});
      const data = await response.json();
      if (data.success) location.href = "/Clinica_Saas/medicamentos";
      else show(data.message || "No se pudo guardar el medicamento.");
    } catch { show("No se pudo conectar con el servidor."); }
    finally { button.disabled = false; }
  });
});
