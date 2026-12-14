if (typeof lucide !== "undefined") {
  lucide.createIcons();
}

function previewProfileImage(input) {
  const previewImg = document.getElementById("avatar-preview-img");
  const placeholderIcon = document.getElementById("avatar-placeholder-icon");
  const fileNameDisplay = document.getElementById("file_name_display");

  if (input.files && input.files[0]) {
    const reader = new FileReader();

    reader.onload = function (e) {
      previewImg.src = e.target.result;
      previewImg.style.display = "block";
      if (placeholderIcon) placeholderIcon.style.display = "none";

      const base64Input = document.getElementById("foto_base64");
      if (base64Input) base64Input.value = ""; // clear base64 if manual file is selected
    };

    reader.readAsDataURL(input.files[0]);
    if (fileNameDisplay) fileNameDisplay.textContent = input.files[0].name;
  } else {
    previewImg.src = "";
    previewImg.style.display = "none";
    if (placeholderIcon) placeholderIcon.style.display = "block";
    if (fileNameDisplay)
      fileNameDisplay.textContent = "Ningún archivo seleccionado";

    const base64Input = document.getElementById("foto_base64");
    if (base64Input) base64Input.value = "";
  }
}

function initFormUsuarioJS() {
  if (
    typeof jQuery === "undefined" ||
    typeof jQuery.fn.select2 === "undefined"
  ) {
    setTimeout(initFormUsuarioJS, 100);
    return;
  }

  const selectTipoDoc = jQuery('#form-usuario select[name="tipo_documento"]');
  const inputDocumento = document.querySelector(
    '#form-usuario input[name="numero_documento"]',
  );
  const btnBuscar = document.getElementById("btn-buscar-reniec-usr");

  function actualizarTipoDocumento() {
    if (!inputDocumento || !selectTipoDoc.length) return;
    const tipo = selectTipoDoc.val();
    if (tipo === "DNI") {
      inputDocumento.setAttribute("maxlength", "8");
      if (btnBuscar) btnBuscar.style.display = "flex";
    } else {
      inputDocumento.setAttribute("maxlength", "12");
      if (btnBuscar) btnBuscar.style.display = "none";
    }
  }

  selectTipoDoc.on("change", function () {
    inputDocumento.value = "";
    actualizarTipoDocumento();
    setTimeout(() => {
      if (inputDocumento) inputDocumento.focus();
    }, 100);
  });

  actualizarTipoDocumento();

  if (inputDocumento) {
    inputDocumento.addEventListener("input", function () {
      this.value = this.value.replace(/\D/g, "");
    });
  }

  function showUsrValidationModal(message) {
    window.ClinicaValidation.show("Validación", message);
  }

  async function buscarDatosReniecUsuario() {
    const dni = inputDocumento?.value.trim() || "";
    if (!/^\d{8}$/.test(dni)) {
      showUsrValidationModal(
        dni
          ? "El DNI debe contener exactamente 8 dígitos."
          : "Ingresa el DNI para buscar sus datos correspondientes.",
      );
      inputDocumento?.focus();
      return;
    }

    const loadingOverlay = document.getElementById("historia-loading-overlay");
    if (loadingOverlay) {
      const loadingText = loadingOverlay.querySelector("h3");
      if (loadingText) loadingText.textContent = "Buscando en RENIEC...";
      loadingOverlay.classList.remove("hidden");
      loadingOverlay.classList.add("flex");
    }

    if (btnBuscar) {
      btnBuscar.disabled = true;
      btnBuscar.lastChild.textContent = " Consultando...";
    }

    try {
      const response = await fetch("/Clinica_Saas/api/consulta-dni", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
        body: JSON.stringify({
          dni,
        }),
      });
      const payload = await response.json();
      const result = payload?.data?.result;
      if (!payload?.success || !result)
        throw new Error(
          payload?.message || "No se encontraron datos para este DNI.",
        );

      const nombresInput = document.querySelector(
        '#form-usuario [name="nombres"]',
      );
      const apellidosInput = document.querySelector(
        '#form-usuario [name="apellidos"]',
      );
      const sexoSelect = document.querySelector('#form-usuario [name="sexo"]');

      if (nombresInput) nombresInput.value = result.preNombres || "";
      if (apellidosInput) {
        const apePaterno = result.apePaterno || "";
        const apeMaterno = result.apeMaterno || "";
        apellidosInput.value = (apePaterno + " " + apeMaterno).trim();
      }
      if (sexoSelect && result.sexo) {
        const s = result.sexo.toUpperCase();
        if (s.startsWith("M") || s === "1") {
          jQuery(sexoSelect).val("M").trigger("change");
        } else if (s.startsWith("F") || s === "2") {
          jQuery(sexoSelect).val("F").trigger("change");
        }
      }

      if (result.imagenes && result.imagenes.foto) {
        const base64 = result.imagenes.foto;
        const src = base64.startsWith("data:")
          ? base64
          : `data:image/jpeg;base64,${base64}`;

        const previewImg = document.getElementById("avatar-preview-img");
        const placeholderIcon = document.getElementById(
          "avatar-placeholder-icon",
        );
        const fileNameDisplay = document.getElementById("file_name_display");
        const base64Input = document.getElementById("foto_base64");

        if (base64Input) base64Input.value = src;
        if (previewImg) {
          previewImg.src = src;
          previewImg.style.display = "block";
        }
        if (placeholderIcon) placeholderIcon.style.display = "none";
        if (fileNameDisplay)
          fileNameDisplay.textContent = "Foto RENIEC obtenida";
      }
    } catch (error) {
      showUsrValidationModal(error.message || "No se pudo consultar RENIEC.");
    } finally {
      if (btnBuscar) {
        btnBuscar.disabled = false;
        btnBuscar.lastChild.textContent = " Buscar";
      }
      if (loadingOverlay) {
        loadingOverlay.classList.remove("flex");
        loadingOverlay.classList.add("hidden");
      }
    }
  }

  if (btnBuscar) {
    btnBuscar.addEventListener("click", buscarDatosReniecUsuario);
  }

  const selectRole = document.querySelector('select[name="tipo_usuario"]');
  const seccionMedica = document.getElementById("seccion-medica");
  const numColegiatura = document.getElementById("numero_colegiatura");

  if (selectRole && seccionMedica) {
    const toggleMedica = () => {
      const isMedico = selectRole.value === "MEDICO";
      if (isMedico) {
        seccionMedica.style.display = "block";
        numColegiatura?.setAttribute("required", "required");
      } else {
        seccionMedica.style.display = "none";
        numColegiatura?.removeAttribute("required");
      }
    };

    if (typeof jQuery !== "undefined") {
      jQuery(selectRole).on("change", toggleMedica);
    } else {
      selectRole.addEventListener("change", toggleMedica);
    }
    toggleMedica();
  }

  const selectTipoProf = document.getElementById("tipo_profesional");
  const selectColegio = document.getElementById("colegio_profesional");
  const inputRne = document.getElementById("rne");
  const selectEspecialidad = document.querySelector(
    'select[name="especialidades[]"]',
  );

  if (selectTipoProf && selectColegio) {
    const contenedorEsp = document.getElementById("contenedor-especialidad");
    const contenedorRne = document.getElementById("contenedor-rne");

    const autoSelectColegio = () => {
      const tipo = selectTipoProf.value.toLowerCase();
      let colegioIdeal = "";

      const usaEspecialidad =
        tipo.includes("médico") ||
        tipo.includes("medico") ||
        tipo.includes("cirujan") ||
        tipo.includes("cardiolog") ||
        tipo.includes("pediatr");

      if (
        tipo.includes("médico") ||
        tipo.includes("medico") ||
        tipo.includes("cirujan") ||
        tipo.includes("cardiolog") ||
        tipo.includes("pediatr")
      ) {
        colegioIdeal = "CMP";
      } else if (tipo.includes("odont") || tipo.includes("dentis")) {
        colegioIdeal = "COP";
      } else if (tipo.includes("psicólog") || tipo.includes("psicolog")) {
        colegioIdeal = "CPSP";
      } else if (tipo.includes("enfermer")) {
        colegioIdeal = "CEP";
      }

      if (colegioIdeal) {
        let optionExists = false;
        Array.from(selectColegio.options).forEach((opt) => {
          if (opt.value === colegioIdeal) optionExists = true;
        });

        if (!optionExists) {
          const newOption = new Option(
            colegioIdeal,
            colegioIdeal,
            false,
            false,
          );
          selectColegio.add(newOption);
        }

        if (window.jQuery && jQuery(selectColegio).data("select2")) {
          jQuery(selectColegio).val(colegioIdeal).trigger("change.select2");
        } else {
          selectColegio.value = colegioIdeal;
        }
      }

      if (contenedorEsp) {
        contenedorEsp.style.display = usaEspecialidad ? "block" : "none";
      }
      if (contenedorRne) {
        contenedorRne.style.display = usaEspecialidad ? "block" : "none";
      }
    };

    if (typeof jQuery !== "undefined") {
      jQuery(selectTipoProf).on("change", autoSelectColegio);
    } else {
      selectTipoProf.addEventListener("change", autoSelectColegio);
    }

    setTimeout(autoSelectColegio, 100);
  }

  if (selectEspecialidad && inputRne) {
    const toggleRne = () => {
      let hasEspecialidad = false;

      if (window.jQuery && jQuery(selectEspecialidad).data("select2")) {
        const val = jQuery(selectEspecialidad).val();
        hasEspecialidad = Array.isArray(val) ? val.length > 0 : !!val;
      } else {
        const selectedOptions = Array.from(selectEspecialidad.options).filter(
          (opt) => opt.selected && opt.value !== "",
        );
        hasEspecialidad = selectedOptions.length > 0;
      }

      if (hasEspecialidad) {
        inputRne.disabled = false;
        inputRne.placeholder = "Registro de Especialidad";
        inputRne.classList.remove(
          "opacity-50",
          "bg-slate-100",
          "dark:bg-slate-800",
        );
      } else {
        inputRne.disabled = true;
        inputRne.value = "";
        inputRne.placeholder = "Requiere especialidad";
        inputRne.classList.add(
          "opacity-50",
          "bg-slate-100",
          "dark:bg-slate-800",
        );
      }
    };

    if (typeof jQuery !== "undefined") {
      jQuery(selectEspecialidad).on("change", toggleRne);
    } else {
      selectEspecialidad.addEventListener("change", toggleRne);
    }

    setTimeout(toggleRne, 200); 
  }
}

document.addEventListener("DOMContentLoaded", () => {
  initFormUsuarioJS();
});
