document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  if (
    typeof jQuery !== "undefined" &&
    typeof jQuery.fn.select2 !== "undefined"
  ) {
    jQuery(".historia-select2").each(function () {
      const select = jQuery(this);
      const field = select.parents("div.flex.items-center").filter(function () {
        return /border/.test(this.className || "");
      }).first()[0];
      if (field) field.classList.add("historia-select-field");
      select.select2({
        theme: "perfil-select",
        width: "100%",
      });
    });
  }

  const inputDocumento = document.querySelector(
    'input[name="numero_documento"]',
  );
  const inputHistoria = document.querySelector('input[name="numero_historia"]');

  if (inputDocumento && inputHistoria) {
    inputDocumento.addEventListener("input", function () {
      const {codigo, automatico, sinDocumento} = tipoDocumentoActual();
      if (sinDocumento || automatico) return;
      if (codigo === 1 || codigo === 2 || codigo >= 4) {
        this.value = this.value.replace(/\D/g, "").slice(0, codigo === 1 ? 8 : 20);
      } else {
        this.value = this.value.replace(codigo === 3 ? /[^a-zA-Z0-9]/g : /[^a-zA-Z0-9+\-]/g, "").slice(0, 20);
      }
      inputHistoria.value = this.value;
    });
  }

  const phoneFields = document.querySelectorAll(
    'input[name="celular"], input[name="telefono"]',
  );
  phoneFields.forEach((field) => {
    field.addEventListener("input", function () {
      this.value = this.value.replace(/\D/g, "");
    });
  });

  const nameFields = document.querySelectorAll(
    'input[name="nombres"], input[name="apellido_paterno"], input[name="apellido_materno"]',
  );
  nameFields.forEach((field) => {
    field.addEventListener("input", function () {
      let val = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s']/g, "");

      val = val
        .split(" ")
        .map((word) => {
          if (word.length > 0) {
            return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
          }
          return word;
        })
        .join(" ");

      this.value = val;
    });
  });

  const selectTipoDoc = jQuery('select[name="tipo_documento"]');
  const btnBuscarReniec = document.getElementById("btn-buscar-reniec");

  function tipoDocumentoActual() {
    const opcion = selectTipoDoc[0]?.selectedOptions[0];
    return {codigo: Number(opcion?.dataset.codigo ?? -1), automatico: opcion?.dataset.autogenerado === "1", sinDocumento: opcion?.dataset.sinDocumento === "1"};
  }

  const reservaDocumento = document.querySelector('[name="reserva_documento"]');
  const original = {
    automatico: tipoDocumentoActual().automatico,
    documento: inputDocumento?.value || "",
    historia: inputHistoria?.value || "",
    editar: Boolean(document.querySelector('[name="id_paciente"]')?.value || document.querySelector('[name="uuid"]')?.value),
  };
  let solicitudDocumento = 0;
  let consultaDocumentoPendiente = false;

  function actualizarTipoDocumento() {
    if (!inputDocumento) return;
    const {codigo, automatico, sinDocumento} = tipoDocumentoActual();
    inputDocumento.maxLength = codigo === 1 || automatico ? 8 : 20;
    inputDocumento.inputMode = codigo === 1 || codigo === 2 || codigo >= 4 ? "numeric" : "text";
    inputDocumento.disabled = sinDocumento;
    inputDocumento.readOnly = automatico;
    inputDocumento.required = !sinDocumento;
    inputDocumento.tabIndex = sinDocumento || automatico ? -1 : 0;
    if (sinDocumento) {
      inputDocumento.value = "";
      if (inputHistoria) inputHistoria.value = original.editar ? original.historia : "";
    }
    if (btnBuscarReniec) btnBuscarReniec.style.display = codigo === 1 ? "flex" : "none";
  }

  async function generarDocumentoAutomatico() {
    const solicitud = ++solicitudDocumento;
    consultaDocumentoPendiente = false;
    if (reservaDocumento) reservaDocumento.value = "";
    actualizarTipoDocumento();
    if (!tipoDocumentoActual().automatico) return;
    if (original.editar && original.automatico && /^\d{8}$/.test(original.documento)) {
      inputDocumento.value = original.documento;
      if (inputHistoria) inputHistoria.value = original.historia;
      return;
    }
    consultaDocumentoPendiente = true;
    inputDocumento.value = "";
    if (inputHistoria) inputHistoria.value = original.editar ? original.historia : "";
    inputDocumento.placeholder = "Generando código...";
    const datos = new FormData();
    datos.append("accion", "reservar_documento");
    datos.append("tipo_documento", selectTipoDoc.val());
    datos.append("_csrf", document.querySelector('[name="_csrf"]')?.value || "");
    try {
      const respuesta = await fetch("/Clinica_Saas/api/guardar-historia", {method:"POST", body:datos});
      const data = await respuesta.json();
      if (solicitud !== solicitudDocumento) return;
      if (!respuesta.ok || !data.success || !/^\d{8}$/.test(data.codigo || "") || !/^[a-f0-9]{64}$/.test(data.reserva || "")) {
        throw new Error(data.message || "No se pudo generar el código.");
      }
      inputDocumento.value = data.codigo;
      if (reservaDocumento) reservaDocumento.value = data.reserva;
      if (inputHistoria) inputHistoria.value = original.editar ? original.historia : data.codigo;
    } catch (error) {
      if (solicitud === solicitudDocumento) showHistoriaValidationModal(error.message || "No se pudo generar el código.", selectTipoDoc[0]);
    } finally {
      if (solicitud === solicitudDocumento) {
        consultaDocumentoPendiente = false;
        inputDocumento.placeholder = "Ingrese número de documento";
      }
    }
  }

  if (selectTipoDoc.length) {
    selectTipoDoc.on("change", function () {
      ++solicitudDocumento;
      consultaDocumentoPendiente = false;
      inputDocumento.value = "";
      inputDocumento.placeholder = "Ingrese número de documento";
      if (reservaDocumento) reservaDocumento.value = "";
      if (inputHistoria) inputHistoria.value = "";
      actualizarTipoDocumento();
      if (tipoDocumentoActual().automatico) generarDocumentoAutomatico();
    });
    actualizarTipoDocumento();
    if (tipoDocumentoActual().automatico && !/^\d{8}$/.test(inputDocumento?.value || "")) generarDocumentoAutomatico();
    inputDocumento?.form?.addEventListener("submit", (event) => {
      if (consultaDocumentoPendiente) {
        event.preventDefault();
        event.stopImmediatePropagation();
        showHistoriaValidationModal("Espere a que se genere el código.", selectTipoDoc[0]);
      } else if (tipoDocumentoActual().automatico && !inputDocumento.value) {
        event.preventDefault();
        event.stopImmediatePropagation();
        generarDocumentoAutomatico();
      }
    }, true);
  }

  const focusDocumentoAlSeleccionar = (selector, input) => {
    if (!input) return;
    jQuery(selector).on("select2:select.historiaFocus", () => {
      requestAnimationFrame(() => {
        if (input === inputDocumento && (input.disabled || input.readOnly)) document.querySelector('input[name="nombres"]')?.focus();
        else input.focus();
      });
    });
  };
  focusDocumentoAlSeleccionar(selectTipoDoc, inputDocumento);
  focusDocumentoAlSeleccionar(
    'select[name="tutor_tipo_documento"]',
    document.querySelector('input[name="tutor_numero_documento"]'),
  );

  const dept = document.getElementById("departamento");
  const prov = document.getElementById("provincia");
  const dist = document.getElementById("distrito");
  if (dept && prov && dist) {
    const ubigeo = window.CliniUbigeo.bind(dept, prov, dist);
    ubigeo.fill(dept.value, prov.dataset.selected, dist.dataset.selected).catch(console.error);
  }
});

function previewImage(event) {
  const input = event.target;

  if (input.files && input.files[0]) {
    const reader = new FileReader();

    reader.onload = function (e) {
      const preview = document.getElementById("photo-preview");
      const iconContainer = document.getElementById("photo-icon-container");
      const hoverState = document.getElementById("photo-hover");
      const removeBtn = document.getElementById("photo-remove-btn");

      preview.src = e.target.result;
      preview.classList.remove("hidden");

      if (iconContainer) iconContainer.classList.add("hidden");
      if (hoverState) hoverState.classList.remove("hidden");
      if (removeBtn) removeBtn.classList.remove("hidden");
    };

    reader.readAsDataURL(input.files[0]);
  }
}
const loadingOverlay = document.getElementById("historia-loading-overlay");
if (loadingOverlay) {
  document.body.appendChild(loadingOverlay);
}
document.addEventListener("DOMContentLoaded", () => {
  const overlay = document.getElementById("historia-loading-overlay");
  if (overlay && overlay.parentElement !== document.body)
    document.body.appendChild(overlay);
});

function removePhoto(event) {
  if (event) {
    event.preventDefault();
    event.stopPropagation();
  }

  const input = document.getElementById("foto");
  const base64Input = document.getElementById("foto_base64");
  const preview = document.getElementById("photo-preview");
  const iconContainer = document.getElementById("photo-icon-container");
  const hoverState = document.getElementById("photo-hover");
  const removeBtn = document.getElementById("photo-remove-btn");

  if (input) input.value = "";
  if (base64Input) base64Input.value = "";

  if (preview) {
    preview.src = "";
    preview.classList.add("hidden");
  }

  if (iconContainer) iconContainer.classList.remove("hidden");
  if (hoverState) hoverState.classList.add("hidden");
  if (removeBtn) removeBtn.classList.add("hidden");
}
document
  .querySelectorAll(".historia-card input, .historia-card select")
  .forEach((field) => {
    field.setAttribute("autocomplete", "off");
  });

const btnBuscarReniecHistoria = document.getElementById("btn-buscar-reniec");
const inputDniHistoria = document.querySelector(
  'input[name="numero_documento"]',
);

function seleccionarPorTexto(select, texto) {
  if (!select || !texto) return;
  const normalizar = (valor) =>
    String(valor)
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "")
      .trim()
      .toUpperCase();
  const buscado = normalizar(texto);
  const opcion = Array.from(select.options).find((item) => {
    const textoOpcion = normalizar(item.text);
    const codigoDescripcion = textoOpcion.match(/^(\d+)\s*=\s*(.+)$/);
    return textoOpcion === buscado || textoOpcion.startsWith(`${buscado} `) ||
      (codigoDescripcion !== null &&
        (codigoDescripcion[1] === buscado || codigoDescripcion[2] === buscado));
  });
  if (opcion) {
    select.value = opcion.value;
    if (window.jQuery && window.jQuery.fn.select2) {
      window.jQuery(select).val(opcion.value).trigger("change");
    } else {
      select.dispatchEvent(new Event("change", { bubbles: true }));
    }
  }
}

// Valores sugeridos únicamente para nuevas historias y consultas del paciente.
function sugerirCatalogosPaciente() {
  if (!formHistoria || formHistoria.querySelector('[name="id_paciente"]')?.value ||
      formHistoria.querySelector('[name="uuid"]')?.value) return;
  const catalogos = {
    id_idioma: "Español",
    id_etnia: "Mestizo",
    id_religion: "Católica",
  };
  for (const [nombre, texto] of Object.entries(catalogos)) {
    const campo = formHistoria.querySelector(`select[name="${nombre}"]`);
    if (!campo || campo.value) continue;
    seleccionarPorTexto(campo, texto);
  }
}

async function llenarUbigeoReniec(departamento, provincia, distrito) {
  const dept = document.getElementById("departamento");
  const prov = document.getElementById("provincia");
  const dist = document.getElementById("distrito");
  if (dept && prov && dist) await window.CliniUbigeo.bind(dept, prov, dist).fill(departamento, provincia, distrito);
}

function llenarFotoReniec(base64) {
  if (!base64) return;
  const src = base64.startsWith("data:")
    ? base64
    : `data:image/jpeg;base64,${base64}`;
  const preview = document.getElementById("photo-preview");
  const iconContainer = document.getElementById("photo-icon-container");
  const hoverState = document.getElementById("photo-hover");
  const removeBtn = document.getElementById("photo-remove-btn");
  const base64Input = document.getElementById("foto_base64");

  if (base64Input) base64Input.value = src;
  if (preview) preview.src = src;
  if (preview) preview.classList.remove("hidden");
  if (iconContainer) iconContainer.classList.add("hidden");
  if (hoverState) hoverState.classList.remove("hidden");
  if (removeBtn) removeBtn.classList.remove("hidden");
}

async function buscarDatosReniecHistoria(tutor = false) {
  const button = tutor ? document.getElementById("btn-buscar-reniec-tutor") : btnBuscarReniecHistoria;
  const input = tutor ? document.querySelector('[name="tutor_numero_documento"]') : inputDniHistoria;
  if ((tutor && !tutorDisponible()) || button?.disabled || document.getElementById("historia-documento-loading")?.classList.contains("is-visible")) return;
  if (!tutor && document.querySelector('[name="tipo_documento"]')?.value !== "DNI") return;
  const dni = input?.value.trim() || "";
  if (!/^\d{8}$/.test(dni)) {
    showHistoriaValidationModal(
      dni
        ? "El DNI debe contener exactamente 8 dígitos."
        : "Ingresa el DNI para buscar sus datos correspondientes.",
    );
    input?.focus();
    return;
  }

  if (button) {
    button.disabled = true;
    button.dataset.originalText =
      button.textContent.trim();
    button.lastChild.textContent = " Consultando...";
  }
  const loadingOverlay = document.getElementById("historia-documento-loading");
  if (loadingOverlay) {
    if (loadingOverlay.parentElement !== document.body)
      document.body.appendChild(loadingOverlay);
    loadingOverlay.classList.add("is-visible");
    loadingOverlay.setAttribute("aria-hidden", "false");
  }

  try {
    const response = await fetch("/Clinica_Saas/api/consulta-dni", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-Requested-With": "XMLHttpRequest",
      },
      body: JSON.stringify({ dni, tutor }),
    });
    const payload = await response.json();
    const result = payload?.data?.result;
    if (!payload?.success || !result)
      throw new Error(
        payload?.message || "No se encontraron datos para este DNI.",
      );

    const setValue = (name, value) => {
      const field = document.querySelector(`[name="${name}"]`);
      if (field && value != null) field.value = value;
    };
    if (input?.value.trim() !== dni || (tutor && !tutorDisponible())) return;
    const prefix = tutor ? "tutor_" : "";
    setValue(prefix + "nombres", result.preNombres || "");
    setValue(prefix + "apellido_paterno", result.apePaterno || "");
    setValue(prefix + "apellido_materno", result.apeMaterno || "");
    setValue(
      prefix + "fecha_nacimiento",
      result.feNacimiento
        ? result.feNacimiento.split("/").reverse().join("-")
        : "",
    );
    if (tutor) return;
    sugerirCatalogosPaciente();
    actualizarDisponibilidadTutor();
    setValue("numero_historia", result.nuDni || dni);
    setValue("direccion", result.desDireccion || "");
    setValue("correo", result.email || "");
    setValue("telefono", result.telefono || "");
    setValue("celular", result.telefono || "");
    seleccionarPorTexto(document.querySelector('[name="sexo"]'), result.sexo);
    seleccionarPorTexto(
      document.querySelector('[name="estado_civil"]'),
      result.estadoCivil,
    );
    seleccionarPorTexto(
      document.querySelector('select[name="id_grado_instruccion"]'),
      result.gradoInstruccion,
    );
    await llenarUbigeoReniec(
      result.depaDireccion || result.departamento,
      result.provDireccion,
      result.distDireccion,
    );
    llenarFotoReniec(result.imagenes?.foto);
  } catch (error) {
    showHistoriaValidationModal(
      error.message || "No se pudo consultar RENIEC.",
    );
  } finally {
    if (button) {
      button.disabled = tutor && !tutorDisponible();
      button.lastChild.textContent = " Buscar";
    }
    if (loadingOverlay) {
      loadingOverlay.classList.remove("is-visible");
      loadingOverlay.setAttribute("aria-hidden", "true");
    }
  }
}

function showHistoriaValidationModal(message, field = null) {
  const modal = document.getElementById("validation-modal");
  const messageElement = document.getElementById("validation-modal-message");
  const closeButton = document.getElementById("validation-modal-close");
  if (!modal || !messageElement) return;

  messageElement.textContent = message;
  modal.classList.add("is-visible");
  closeButton?.focus();
  closeButton?.addEventListener(
    "click",
    () => {
      modal.classList.remove("is-visible");
      if (!field) return;
      mostrarPestanaDelCampo(field);
      if (window.jQuery && jQuery(field).hasClass("select2-hidden-accessible")) {
        jQuery(field).next(".select2-container").find(".select2-selection").trigger("focus");
      } else {
        field.focus();
      }
    },
    { once: true },
  );
}

btnBuscarReniecHistoria?.addEventListener("click", () => buscarDatosReniecHistoria());
const tutorButton = document.getElementById("btn-buscar-reniec-tutor");
const tutorInput = document.querySelector('[name="tutor_numero_documento"]');
const tutorType = document.querySelector('[name="tutor_tipo_documento"]');
function actualizarTipoTutor() {
  const isDni = tutorType?.value === "1";
  if (tutorInput) {
    tutorInput.maxLength = isDni ? 8 : 20;
    tutorInput.inputMode = isDni ? "numeric" : "text";
  }
  if (tutorButton) tutorButton.hidden = !isDni;
  if (tutorButton) tutorButton.classList.toggle("hidden", !isDni);
  if (tutorButton) tutorButton.classList.toggle("flex", isDni);
}
if (tutorType && window.jQuery) jQuery(tutorType).on("change", actualizarTipoTutor);
actualizarTipoTutor();
tutorButton?.addEventListener("click", () => buscarDatosReniecHistoria(true));
tutorInput?.addEventListener("input", () => {
  if (tutorType?.value === "1") tutorInput.value = tutorInput.value.replace(/\D/g, "");
});
document.querySelectorAll('[name="tutor_nombres"], [name="tutor_apellido_paterno"], [name="tutor_apellido_materno"]').forEach(field => {
  field.addEventListener("input", () => { field.value = field.value.replace(/[^\p{L}\p{M} '’-]/gu, "").toLocaleUpperCase("es"); });
});
const formHistoria = document.querySelector("form.historia-card");
const historiaTabs = Array.from(document.querySelectorAll('#historia-tabs [role="tab"], #historia-tabs-complementarios [role="tab"]'));

const historiaTabTutor = document.getElementById("historia-tab-tutor");
const historiaPanelTutor = document.getElementById("historia-panel-tutor");
const fechaNacimientoPaciente = formHistoria?.querySelector('[name="fecha_nacimiento"]');
const camposObligatoriosTutor = [
  { name: "tutor_tipo_documento", label: "Tipo de Documento", tipo: "select" },
  { name: "tutor_numero_documento", label: "Número de Documento", tipo: "input" },
  { name: "tutor_fecha_nacimiento", label: "Fecha de Nacimiento", tipo: "input" },
  { name: "tutor_nombres", label: "Nombres", tipo: "input" },
  { name: "tutor_apellido_paterno", label: "Apellido Paterno", tipo: "input" },
  { name: "tutor_apellido_materno", label: "Apellido Materno", tipo: "input" },
];

function edadPacienteHistoria(value, today = new Intl.DateTimeFormat("sv-SE", {timeZone: "America/Lima", year: "numeric", month: "2-digit", day: "2-digit"}).format(new Date())) {
  if (!/^\d{4}-\d{2}-\d{2}$/.test(value) || value < "1000-01-01" || value > today) return null;
  const parsed = new Date(value + "T00:00:00Z");
  if (!Number.isFinite(parsed.getTime()) || parsed.toISOString().slice(0, 10) !== value) return null;
  let edad = Number(today.slice(0, 4)) - Number(value.slice(0, 4));
  if (today.slice(5) < value.slice(5)) edad--;
  return edad;
}

function tutorDisponible() {
  const edad = edadPacienteHistoria(fechaNacimientoPaciente?.value || "");
  return edad !== null && edad < 18;
}

function actualizarDisponibilidadTutor() {
  if (!historiaTabTutor || !historiaPanelTutor) return;
  const disponible = tutorDisponible();
  historiaTabTutor.hidden = !disponible;
  historiaTabTutor.disabled = !disponible;
  historiaTabTutor.setAttribute("aria-disabled", String(!disponible));
  if (!disponible && historiaTabTutor.getAttribute("aria-selected") === "true") {
    activarPestanaHistoria(historiaTabs[0]);
  }
  if (!disponible) historiaPanelTutor.hidden = true;
  historiaPanelTutor.querySelectorAll("input, select, button, textarea").forEach(field => {
    field.disabled = !disponible;
    if (camposObligatoriosTutor.some(info => info.name === field.name)) {
      field.setAttribute("aria-required", String(disponible));
    }
  });
}

fechaNacimientoPaciente?.addEventListener("input", actualizarDisponibilidadTutor);
fechaNacimientoPaciente?.addEventListener("change", actualizarDisponibilidadTutor);
actualizarDisponibilidadTutor();

function activarPestanaHistoria(tab, focus = false) {
  if (!tab || tab.disabled || tab.hidden) return;
  const group = tab.closest('[role="tablist"]');
  historiaTabs.filter(item => item.closest('[role="tablist"]') === group).forEach((item) => {
    const active = item === tab;
    item.classList.toggle("active", active);
    item.setAttribute("aria-selected", String(active));
    item.tabIndex = active ? 0 : -1;
    const panel = document.getElementById(item.getAttribute("aria-controls"));
    if (panel) panel.hidden = !active;
  });
  if (focus) tab.focus();
}

function mostrarPestanaDelCampo(field) {
  for (let panel = field?.closest('[role="tabpanel"]'); panel; panel = panel.parentElement?.closest('[role="tabpanel"]')) {
    if (panel.hidden) activarPestanaHistoria(historiaTabs.find(tab => tab.getAttribute("aria-controls") === panel.id));
  }
}

historiaTabs.forEach((tab) => {
  tab.addEventListener("click", () => activarPestanaHistoria(tab));
  tab.addEventListener("keydown", (event) => {
    const disponibles = historiaTabs.filter(item => item.closest('[role="tablist"]') === tab.closest('[role="tablist"]') && !item.disabled && !item.hidden);
    const index = disponibles.indexOf(tab);
    let next;
    if (event.key === "ArrowRight") next = (index + 1) % disponibles.length;
    else if (event.key === "ArrowLeft") next = (index - 1 + disponibles.length) % disponibles.length;
    else if (event.key === "Home") next = 0;
    else if (event.key === "End") next = disponibles.length - 1;
    else return;
    event.preventDefault();
    activarPestanaHistoria(disponibles[next], true);
  });
});
// Suppress browser tooltips even when another script explicitly checks validity.
formHistoria?.addEventListener("invalid", (event) => event.preventDefault(), true);

const historiaEnterOrder = [
  'input[name="numero_documento"]',
  'input[name="nombres"]',
  'input[name="apellido_paterno"]',
  'input[name="apellido_materno"]',
  'input[name="fecha_nacimiento"]',
  'select[name="sexo"]',
  'select[name="estado_civil"]',
  'input[type="email"]',
  'input[name="celular"]',
  'input[name="telefono"]',
  'select[name="id_idioma"]',
  'select[name="id_grado_instruccion"]',
  'select[name="id_etnia"]',
  'select[name="id_religion"]',
  'select[name="departamento"]',
  'select[name="provincia"]',
  'select[name="distrito"]',
  'input[name="direccion"]',
  'select[name="grupo_sanguineo"]',
  'select[name="factor_rh"]',
  'select[name="tutor_tipo_documento"]',
  'input[name="tutor_numero_documento"]',
  'input[name="tutor_fecha_nacimiento"]',
  'input[name="tutor_nombres"]',
  'input[name="tutor_apellido_paterno"]',
  'input[name="tutor_apellido_materno"]',
  'button[type="submit"]',
];

const historiaEnterFields = historiaEnterOrder
  .map((selector) => formHistoria?.querySelector(selector))
  .filter(Boolean);

historiaEnterFields.forEach((field, index) => {
  field.addEventListener("keydown", (event) => {
    if (event.key !== "Enter" || field.matches('button[type="submit"]')) return;
    event.preventDefault();

    const nextField = historiaEnterFields.slice(index + 1).find(item => !item.disabled);
    if (nextField) {
      mostrarPestanaDelCampo(nextField);
      if (window.jQuery && jQuery(nextField).hasClass("select2-hidden-accessible")) {
        jQuery(nextField).next(".select2-container").find(".select2-selection").trigger("focus");
      } else nextField.focus();
      if (
        typeof nextField.select === "function" &&
        nextField.tagName === "INPUT"
      ) {
        nextField.select();
      }
    }
  });
});

if (formHistoria) {
  formHistoria.addEventListener("submit", function (event) {
    actualizarDisponibilidadTutor();
    const opcionDocumento = formHistoria.querySelector('[name="tipo_documento"]')?.selectedOptions[0];
    const codigoDocumento = Number(opcionDocumento?.dataset.codigo ?? -1);
    const autoDocumento = opcionDocumento?.dataset.autogenerado === "1";
    const sinDocumento = opcionDocumento?.dataset.sinDocumento === "1";
    const mensajesDocumento = {
      1: "Por favor, ingresa el DNI.",
      2: "Por favor, ingresa el número de carnet de extranjería.",
      3: "Por favor, ingresa el número de pasaporte.",
      4: "Por favor, ingresa el documento de identidad extranjero.",
      5: "Por favor, ingresa el código del recién nacido.",
      7: "Por favor, ingresa el C.I.U.",
    };
    const mensajeDocumento = autoDocumento
      ? "No se ha generado el código automático."
      : mensajesDocumento[codigoDocumento] || "Por favor, ingresa el número de documento.";
    const validaciones = [
      { name: "tipo_documento", label: "Tipo de Documento", tipo: "select" },
      { name: "numero_documento", label: "Número de Documento", tipo: "input" },
      { name: "nombres", label: "Nombres", tipo: "input" },
      { name: "apellido_paterno", label: "Apellido Paterno", tipo: "input" },
      { name: "apellido_materno", label: "Apellido Materno", tipo: "input" },
      { name: "fecha_nacimiento", label: "Fecha de Nacimiento", tipo: "input" },
      { name: "sexo", label: "Sexo", tipo: "select" },
      { name: "estado_civil", label: "Estado Civil", tipo: "select" },
      { name: "celular", label: "Celular", tipo: "input" },
      { name: "departamento", label: "Departamento", tipo: "select" },
      { name: "provincia", label: "Provincia", tipo: "select" },
      { name: "distrito", label: "Distrito", tipo: "select" },
      { name: "direccion", label: "Dirección", tipo: "input" },
    ];

    if (tutorDisponible()) validaciones.push(...camposObligatoriosTutor);

    for (let i = 0; i < validaciones.length; i++) {
      const fieldInfo = validaciones[i];
      const field = formHistoria.querySelector(`[name="${fieldInfo.name}"]`);
      if (sinDocumento && fieldInfo.name === "numero_documento") continue;
      if (!field || !field.value.trim()) {
        event.preventDefault();
        mostrarPestanaDelCampo(field);
        const accion = fieldInfo.tipo === "select" ? "selecciona" : "ingresa";
        const esTutor = fieldInfo.name.startsWith("tutor_");
        showHistoriaValidationModal(
          fieldInfo.name === "numero_documento"
            ? mensajeDocumento
            : esTutor
              ? `Por favor, ${accion} el campo ${fieldInfo.label} de la madre o tutor.`
              : `Por favor, ${accion} tu ${fieldInfo.label}.`,
          field,
        );
        return;
      }
    }

    const patronDocumento = codigoDocumento === 1 || autoDocumento ? /^\d{8}$/ :
      codigoDocumento === 2 || codigoDocumento >= 4 ? /^\d{1,20}$/ :
      codigoDocumento === 3 ? /^[a-zA-Z0-9]{1,20}$/ : /^[a-zA-Z0-9+\-]{1,20}$/;
    if (!sinDocumento && !patronDocumento.test(inputDniHistoria?.value.trim() || "")) {
      event.preventDefault();
      showHistoriaValidationModal("Verifique el número de documento según el tipo seleccionado.", inputDniHistoria);
      return;
    }

    if (edadPacienteHistoria(fechaNacimientoPaciente?.value || "") === null) {
      event.preventDefault();
      mostrarPestanaDelCampo(fechaNacimientoPaciente);
      showHistoriaValidationModal("Por favor, ingresa una fecha de nacimiento válida que no sea futura.");
      return;
    }

    if (tutorDisponible()) {
      const fechaTutor = formHistoria.querySelector('[name="tutor_fecha_nacimiento"]');
      if (edadPacienteHistoria(fechaTutor?.value || "") === null) {
        event.preventDefault();
        mostrarPestanaDelCampo(fechaTutor);
        showHistoriaValidationModal("Por favor, ingresa una fecha de nacimiento válida de la madre o tutor.", fechaTutor);
        return;
      }
      if (tutorType?.value === "1" && !/^\d{8}$/.test(tutorInput?.value.trim() || "")) {
        event.preventDefault();
        mostrarPestanaDelCampo(tutorInput);
        showHistoriaValidationModal("Por favor, ingresa un DNI de 8 dígitos de la madre o tutor.", tutorInput);
        return;
      }
    }

    // Preserve HTML constraints without displaying native browser alerts.
    for (const field of formHistoria.elements) {
      if (!field.willValidate || field.validity.valid) continue;
      const label = validaciones.find(item => item.name === field.name)?.label ||
        field.closest("div.flex.items-center")?.parentElement?.querySelector("label")?.textContent.trim() || "indicado";
      const validity = field.validity;
      let message = `Por favor, verifica el campo ${label}.`;
      if (validity.valueMissing) message = field.name === "numero_documento"
        ? mensajeDocumento : `Por favor, completa el campo ${label}.`;
      else if (field.type === "email" && validity.typeMismatch) message = "Por favor, ingresa un correo electrónico válido.";
      else if (["celular", "telefono"].includes(field.name)) message = `El campo ${label} debe contener 9 dígitos.`;
      else if (validity.tooShort) message = `El campo ${label} debe contener al menos ${field.minLength} caracteres.`;
      else if (validity.tooLong) message = `El campo ${label} debe contener como máximo ${field.maxLength} caracteres.`;
      event.preventDefault();
      mostrarPestanaDelCampo(field);
      showHistoriaValidationModal(message, field);
      return;
    }

    const loadingOverlay = document.getElementById("historia-loading-overlay");
    if (loadingOverlay) {
      if (loadingOverlay.parentElement !== document.body)
        document.body.appendChild(loadingOverlay);
      const loadingText = loadingOverlay.querySelector("span");
      if (loadingText) loadingText.textContent = "Guardando datos...";
      loadingOverlay.classList.remove("hidden");
      loadingOverlay.classList.add("flex");
    }

    event.preventDefault();

    const formData = new FormData(formHistoria);
    fetch("/Clinica_Saas/api/guardar-historia", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (loadingOverlay) {
          loadingOverlay.classList.remove("flex");
          loadingOverlay.classList.add("hidden");
          const loadingText = loadingOverlay.querySelector("span");
          if (loadingText) loadingText.textContent = "Buscando en reniec...";
        }

        if (data.success) {
          window.confirmarRegistroFormulario("/Clinica_Saas/pacientes", "Paciente", "id_paciente", formHistoria);
        } else {
          showHistoriaValidationModal(
            data.message || "Ocurrió un error al guardar.",
          );
        }
      })
      .catch((error) => {
        if (loadingOverlay) {
          loadingOverlay.classList.remove("flex");
          loadingOverlay.classList.add("hidden");
          const loadingText = loadingOverlay.querySelector("span");
          if (loadingText) loadingText.textContent = "Buscando en reniec...";
        }
        showHistoriaValidationModal(
          "Ocurrió un error de red al intentar guardar los datos.",
        );
      });
  });
}
