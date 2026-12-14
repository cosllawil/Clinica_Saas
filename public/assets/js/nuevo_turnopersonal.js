document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();
  if (window.jQuery && jQuery.fn.select2)
    jQuery(".historia-select2").select2({
      theme: "perfil-select",
      width: "100%",
    });

  const form = document.getElementById("form-turno");
  const codigo = form?.elements.codigo;
  const nombre = form?.elements.nombre;
  const estado = form?.elements.estado;
  const horaInicio = form?.elements.hora_inicio;
  const horaFin = form?.elements.hora_fin;
  const submitButton = form?.querySelector('button[type="submit"]');

  nombre?.focus();
  if (!codigo?.readOnly) codigo?.addEventListener("input", () => {
    codigo.value = codigo.value.replace(/[^a-zA-Z0-9_\-ñÑ]/g, "").toUpperCase();
  });
  nombre?.addEventListener("input", () => {
    if (!nombre.value) return;
    const position = nombre.selectionStart;
    nombre.value = nombre.value
      .toLowerCase()
      .replace(/(^|\s)(\S)/g, (match) => match.toUpperCase());
    nombre.setSelectionRange(position, position);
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
      nombre?.focus();
    } else if (event.target === nombre) {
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

  const showValidation = (message, source = null) => window.ClinicaValidation.show("Validación", message, source);

  form?.addEventListener("submit", (event) => {
    event.preventDefault();
    const inicio = form.elements.hora_inicio.value;
    const fin = form.elements.hora_fin.value;
    if (!codigo.readOnly && !codigo.value.trim()) {
      showValidation("Por favor, ingresa el código del turno.", codigo);
      return;
    }
    if (!form.elements.nombre.value.trim()) {
      showValidation("Por favor, ingresa el nombre del turno.", nombre);
      return;
    }
    if (!inicio) {
      showValidation("Por favor, selecciona la hora de inicio.", horaInicio);
      return;
    }
    if (!fin) {
      showValidation("Por favor, selecciona la hora de fin.", horaFin);
      return;
    }
    if (inicio >= fin) {
      showValidation("La hora de fin debe ser posterior a la hora de inicio.");
      return;
    }
    fetch("/Clinica_Saas/api/guardar-turnopersonal", {
      method: "POST",
      body: new FormData(form),
    })
      .then((response) => response.json())
      .then((data) =>
        data.success
          ? window.confirmarRegistroFormulario("/Clinica_Saas/turnospersonal", "Turno de personal", "id_turno_personal", form)
          : showValidation(data.message || "No se pudo guardar el turno."),
      )
      .catch(() =>
        showValidation("Ocurrió un error de red al guardar el turno."),
      );
  });
});
