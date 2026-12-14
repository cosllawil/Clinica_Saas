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

  const inputDocumento = document.querySelector(
    '#form-empleado input[name="numero_documento"]',
  );

  if (inputDocumento) {
    inputDocumento.addEventListener("input", function () {
      this.value = this.value.replace(/\D/g, "");
    });
  }

  const phoneFields = document.querySelectorAll(
    '#form-empleado input[name="celular"]',
  );
  phoneFields.forEach((field) => {
    field.addEventListener("input", function () {
      this.value = this.value.replace(/\D/g, "");
    });
  });

  const nameFields = document.querySelectorAll(
    '#form-empleado input[name="nombres"], #form-empleado input[name="apellido_paterno"], #form-empleado input[name="apellido_materno"]',
  );
  nameFields.forEach((field) => {
    field.addEventListener("input", function () {
      let val = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s']/g, "");
      val = val
        .split(" ")
        .map((word) => {
          if (word.length > 0)
            return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
          return word;
        })
        .join(" ");
      this.value = val;
    });
  });

  const selectTipoDoc = jQuery('#form-empleado select[name="tipo_documento"]');
  const btnBuscar = document.getElementById("btn-buscar-reniec-emp");

  function actualizarTipoDocumento() {
    if (!inputDocumento) return;
    const tipo = selectTipoDoc.val();
    if (tipo === "DNI") {
      inputDocumento.setAttribute("maxlength", "8");
      if (btnBuscar) btnBuscar.style.display = "flex";
    } else {
      inputDocumento.setAttribute("maxlength", "12");
      if (btnBuscar) btnBuscar.style.display = "none";
    }
  }

  if (selectTipoDoc.length) {
    selectTipoDoc.on("change", function () {
      inputDocumento.value = "";
      actualizarTipoDocumento();
      setTimeout(() => {
        if (inputDocumento) inputDocumento.focus();
      }, 100);
    });
    actualizarTipoDocumento();
  }
});

document
  .querySelectorAll("#form-empleado input, #form-empleado select")
  .forEach((field) => {
    field.setAttribute("autocomplete", "off");
  });

const btnBuscarReniecEmp = document.getElementById("btn-buscar-reniec-emp");
const inputDniEmp = document.querySelector(
  '#form-empleado input[name="numero_documento"]',
);

function seleccionarPorTextoEmp(select, texto) {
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
    return textoOpcion === buscado || textoOpcion.startsWith(`${buscado} `);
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

function showEmpValidationModal(message) {
  const modal = document.getElementById("validation-modal");
  const messageElement = document.getElementById("validation-modal-message");
  const closeButton = document.getElementById("validation-modal-close");
  if (!modal || !messageElement) return;
  messageElement.textContent = message;
  modal.classList.add("is-visible");
  closeButton?.focus();
  closeButton?.addEventListener(
    "click",
    () => modal.classList.remove("is-visible"),
    { once: true },
  );
}

async function buscarDatosReniecEmpleado() {
  const dni = inputDniEmp?.value.trim() || "";
  if (!/^\d{8}$/.test(dni)) {
    showEmpValidationModal(
      dni
        ? "El DNI debe contener exactamente 8 dígitos."
        : "Ingresa el DNI para buscar sus datos correspondientes.",
    );
    inputDniEmp?.focus();
    return;
  }

  if (btnBuscarReniecEmp) {
    btnBuscarReniecEmp.disabled = true;
    btnBuscarReniecEmp.dataset.originalText =
      btnBuscarReniecEmp.textContent.trim();
    btnBuscarReniecEmp.lastChild.textContent = " Consultando...";
  }

  const loadingOverlay = document.getElementById("empleado-reniec-loading");
  if (loadingOverlay) {
    loadingOverlay.setAttribute("aria-hidden", "false");
    loadingOverlay.classList.add("is-visible");
  }

  try {
    const response = await fetch("/Clinica_Saas/api/consulta-dni", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-Requested-With": "XMLHttpRequest",
      },
      body: JSON.stringify({ dni }),
    });
    const payload = await response.json();
    const result = payload?.data?.result;
    if (!payload?.success || !result)
      throw new Error(
        payload?.message || "No se encontraron datos para este DNI.",
      );

    const setValue = (name, value) => {
      const field = document.querySelector(`#form-empleado [name="${name}"]`);
      if (field && value != null) field.value = value;
    };
    setValue("nombres", result.preNombres || "");
    setValue("apellido_paterno", result.apePaterno || "");
    setValue("apellido_materno", result.apeMaterno || "");
    setValue(
      "fecha_nacimiento",
      result.feNacimiento
        ? result.feNacimiento.split("/").reverse().join("-")
        : "",
    );
    setValue("direccion", result.desDireccion || "");
    setValue("correo", result.email || "");
    setValue("celular", result.telefono || "");

    seleccionarPorTextoEmp(
      document.querySelector('#form-empleado [name="sexo"]'),
      result.sexo,
    );
  } catch (error) {
    showEmpValidationModal(error.message || "No se pudo consultar RENIEC.");
  } finally {
    if (btnBuscarReniecEmp) {
      btnBuscarReniecEmp.disabled = false;
      btnBuscarReniecEmp.lastChild.textContent = " Buscar";
    }
    if (loadingOverlay) {
      loadingOverlay.classList.remove("is-visible");
      loadingOverlay.setAttribute("aria-hidden", "true");
    }
  }
}

btnBuscarReniecEmp?.addEventListener("click", buscarDatosReniecEmpleado);

const empEnterOrder = [
  '#form-empleado input[name="numero_documento"]',
  '#form-empleado input[name="nombres"]',
  '#form-empleado input[name="apellido_paterno"]',
  '#form-empleado input[name="apellido_materno"]',
  '#form-empleado input[name="fecha_nacimiento"]',
  '#form-empleado select[name="sexo"]',
  '#form-empleado input[name="correo"]',
  '#form-empleado input[name="celular"]',
  '#form-empleado select[name="area_id"]',
  '#form-empleado select[name="cargo_id"]',
  '#form-empleado input[name="direccion"]',
  '#form-empleado button[type="submit"]',
];

const empEnterFields = empEnterOrder
  .map((s) => document.querySelector(s))
  .filter(Boolean);
empEnterFields.forEach((field, index) => {
  field.addEventListener("keydown", (event) => {
    if (event.key !== "Enter") return;
    event.preventDefault();
    const nextField = empEnterFields[index + 1];
    if (nextField) {
      nextField.focus();
      if (
        typeof nextField.select === "function" &&
        nextField.tagName === "INPUT"
      )
        nextField.select();
    }
  });
});

const formEmpleado = document.getElementById("form-empleado");
if (formEmpleado) {
  formEmpleado.addEventListener("submit", function (event) {
    const validaciones = [
      { name: "tipo_documento", label: "Tipo de Documento", tipo: "select" },
      { name: "numero_documento", label: "Número de Documento", tipo: "input" },
      { name: "nombres", label: "Nombres", tipo: "input" },
      { name: "apellido_paterno", label: "Apellido Paterno", tipo: "input" },
      { name: "fecha_nacimiento", label: "Fecha de Nacimiento", tipo: "input" },
      { name: "sexo", label: "Sexo", tipo: "select" },
      { name: "celular", label: "Celular", tipo: "input" },
    ];

    for (let i = 0; i < validaciones.length; i++) {
      const fieldInfo = validaciones[i];
      const field = document.querySelector(
        `#form-empleado [name="${fieldInfo.name}"]`,
      );
      if (!field || !field.value.trim()) {
        event.preventDefault();
        const accion = fieldInfo.tipo === "select" ? "selecciona" : "ingresa";
        showEmpValidationModal(`Por favor, ${accion} ${fieldInfo.label}.`);
        if (
          window.jQuery &&
          jQuery(field).hasClass("select2-hidden-accessible")
        ) {
          jQuery(field).select2("open");
        } else if (field) {
          field.focus();
        }
        return;
      }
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

    const formData = new FormData(formEmpleado);
    fetch("/Clinica_Saas/api/guardar-empleado", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (loadingOverlay) {
          loadingOverlay.classList.remove("flex");
          loadingOverlay.classList.add("hidden");
        }
        if (data.success) {
          window.confirmarRegistroFormulario("/Clinica_Saas/empleados", "Empleado", "id_empleado", formEmpleado);
        } else {
          showEmpValidationModal(
            data.message || "Ocurrió un error al guardar.",
          );
        }
      })
      .catch((error) => {
        if (loadingOverlay) {
          loadingOverlay.classList.remove("flex");
          loadingOverlay.classList.add("hidden");
        }
        showEmpValidationModal(
          "Ocurrió un error de red al intentar guardar los datos.",
        );
      });
  });
}
