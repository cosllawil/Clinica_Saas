document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();
  if (window.jQuery && jQuery.fn.select2)
    jQuery(".historia-select2").select2({
      theme: "perfil-select",
      width: "100%",
    });

  const form = document.getElementById("form-turno");
  const codigo = form?.elements.codigo;
  const descripcion = form?.elements.descripcion;
  const estado = form?.elements.estado;
  const horaInicio = form?.elements.hora_inicio;
  const horaFin = form?.elements.hora_fin;
  const submitButton = form?.querySelector('button[type="submit"]');

  if (codigo?.readOnly) descripcion?.focus();
  else codigo?.focus();
  codigo?.addEventListener("input", () => {
    codigo.value = codigo.value.replace(/[^a-zA-Z0-9_\-ñÑ]/g, "").toUpperCase();
  });
  descripcion?.addEventListener("input", () => {
    if (!descripcion.value) return;
    const position = descripcion.selectionStart;
    descripcion.value =
      descripcion.value.charAt(0).toUpperCase() + descripcion.value.slice(1);
    descripcion.setSelectionRange(position, position);
  });

  const focusEstado = () => {
    if (window.jQuery && jQuery.fn.select2) {
      jQuery(estado).select2("open");
      return;
    }
    estado?.focus();
  };

  form?.addEventListener("keydown", (event) => {
    if (event.key !== "Enter" || event.target.closest("button")) return;

    if (event.target === codigo) {
      event.preventDefault();
      descripcion?.focus();
    } else if (event.target === descripcion) {
      event.preventDefault();
      focusEstado();
    } else if (event.target === estado) {
      event.preventDefault();
      horaInicio?.focus();
    } else if (event.target === horaInicio) {
      event.preventDefault();
      horaFin?.focus();
    } else if (event.target === horaFin) {
      event.preventDefault();
      submitButton?.focus();
    }
  });

  estado?.addEventListener("change", () => {
    setTimeout(() => horaInicio?.focus(), 0);
  });

  const showValidation = (message) => {
    const modal = document.getElementById("validation-modal");
    const content = document.getElementById("validation-modal-message");
    const close = document.getElementById("validation-modal-close");
    if (!modal || !content) return window.alert(message);

    content.textContent = message;
    modal.classList.add("is-visible");
    close?.focus();
    close?.addEventListener(
      "click",
      () => modal.classList.remove("is-visible"),
      { once: true },
    );
  };

  form?.addEventListener("submit", (event) => {
    event.preventDefault();
    const inicio = form.elements.hora_inicio.value;
    const fin = form.elements.hora_fin.value;
    if (!form.elements.codigo.value.trim()) {
      showValidation("Por favor, ingresa el código del turno.");
      form.elements.codigo.focus();
      return;
    }
    if (!form.elements.descripcion.value.trim()) {
      showValidation("Por favor, ingresa la descripción del turno.");
      form.elements.descripcion.focus();
      return;
    }
    if (!inicio) {
      showValidation("Por favor, selecciona la hora de inicio.");
      form.elements.hora_inicio.focus();
      return;
    }
    if (!fin) {
      showValidation("Por favor, selecciona la hora de fin.");
      form.elements.hora_fin.focus();
      return;
    }
    if (inicio >= fin) {
      showValidation("La hora de fin debe ser posterior a la hora de inicio.");
      return;
    }
    fetch("/Clinica_Saas/api/guardar-turno", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          if (data.codigo && codigo) codigo.value = data.codigo;
          window.confirmarRegistroFormulario("/Clinica_Saas/turnos", "Turno", "id_turno", form);
        } else showValidation(data.message || "No se pudo guardar el turno.");
      })
      .catch(() =>
        showValidation("Ocurrió un error de red al guardar el turno."),
      );
  });
});
