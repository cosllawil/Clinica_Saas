function validarFormularioPerfil(event) {
  const nombresInput = document.querySelector('input[name="nombres"]');
  const apellidosInput = document.querySelector('input[name="apellidos"]');
  const dniInput = document.querySelector('input[name="dni"]');

  if (dniInput.value.trim() !== "" && dniInput.value.trim().length !== 8) {
    event.preventDefault();
    showPerfilValidationModal("Debe contener exactamente 8 dígitos.");
    dniInput.focus();
    return false;
  }

  if (nombresInput.value.trim() === "") {
    event.preventDefault();
    showPerfilValidationModal("El campo Nombres no puede estar vacío.");
    nombresInput.focus();
    return false;
  }

  if (apellidosInput.value.trim() === "") {
    event.preventDefault();
    showPerfilValidationModal("El campo Apellidos no puede estar vacío.");
    apellidosInput.focus();
    return false;
  }

  event.preventDefault();

  const form = event.target;
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalContent = submitBtn.innerHTML;
  submitBtn.innerHTML =
    '<i data-lucide="loader" class="w-4 h-4 mr-2 animate-spin"></i>Guardando...';
  submitBtn.disabled = true;

  fetch(form.action, {
    method: "POST",
    body: new FormData(form),
    headers: {
      "X-Requested-With": "XMLHttpRequest",
    },
  })
    .then((response) => response.json())
    .then((data) => {
      showPerfilValidationModal(
        data.message,
        data.success ? "success" : "error",
      );
      if (data.success) {
        const container = document.getElementById("perfil-container");
        if (container) container.dataset.perfilCompleto = "true";
        setEditMode(false);

        if (typeof lucide !== "undefined") {
          lucide.createIcons();
        }
      }
    })
    .catch((error) => {
      console.error("Error al guardar el perfil:", error);
      showPerfilValidationModal(
        "Ocurrió un error al intentar guardar los datos.",
      );
    })
    .finally(() => {
      if (submitBtn.id !== "btn-editar-perfil") {
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
      }
      if (typeof lucide !== "undefined") {
        lucide.createIcons();
      }
    });

  return false;
}

function validarDNIBuscar() {
  const tipoDoc = document.getElementById("tipo_doc_perfil")?.value;
  if (tipoDoc && tipoDoc !== "DNI") return;

  const dniInput = document.querySelector('input[name="dni"]');
  const dniValue = dniInput.value.trim();

  if (dniValue === "") {
    showPerfilValidationModal(
      "Ingresa el DNI para buscar sus datos correspondientes.",
    );
    return;
  }

  if (dniValue.length !== 8) {
    showPerfilValidationModal("Debe contener exactamente 8 dígitos.");
    return;
  }

  const btn = document.querySelector('button[onclick="validarDNIBuscar()"]');
  const originalContent = btn.innerHTML;
  btn.innerHTML =
    '<i data-lucide="loader" class="w-3.5 h-3.5 mr-1.5 animate-spin"></i>Buscando';
  btn.disabled = true;

  const loadingOverlay = document.getElementById("perfil-loading-overlay");
  if (loadingOverlay) {
    if (loadingOverlay.parentElement !== document.body)
      document.body.appendChild(loadingOverlay);
    loadingOverlay.classList.remove("hidden");
    loadingOverlay.classList.add("flex");
  }

  fetch("/Clinica_Saas/api/consulta-dni", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ dni: dniValue }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data && data.data.result) {
        const result = data.data.result;
        const nombresInput = document.querySelector('input[name="nombres"]');
        const apellidosInput = document.querySelector(
          'input[name="apellidos"]',
        );

        const capitalize = (str) =>
          str.toLowerCase().replace(/(?:^|\s)\S/g, (a) => a.toUpperCase());

        nombresInput.value = capitalize(result.preNombres || "");

        const apellidos =
          `${result.apePaterno || ""} ${result.apeMaterno || ""}`.trim();
        apellidosInput.value = capitalize(apellidos);

        if (result.sexo) {
          const sexoSelect = $("#select2-prefijo");
          if (result.sexo.toUpperCase() === "FEMENINO") {
            sexoSelect.val("F").trigger("change");
          } else if (result.sexo.toUpperCase() === "MASCULINO") {
            sexoSelect.val("M").trigger("change");
          }
        }

        if (result.imagenes && result.imagenes.foto) {
          const img = document.getElementById("avatar-preview-img");
          const icon = document.getElementById("avatar-placeholder-icon");
          img.src = "data:image/jpeg;base64," + result.imagenes.foto;
          img.style.display = "block";
          if (icon) icon.style.display = "none";

          let hiddenInput = document.getElementById("foto_base64_input");
          if (!hiddenInput) {
            hiddenInput = document.createElement("input");
            hiddenInput.type = "hidden";
            hiddenInput.name = "foto_base64";
            hiddenInput.id = "foto_base64_input";
            document.getElementById("form-perfil").appendChild(hiddenInput);
          }
          hiddenInput.value = result.imagenes.foto;
        }
      } else {
        showPerfilValidationModal(
          data.message || "No se encontraron resultados para el DNI ingresado.",
        );
      }
    })
    .catch((error) => {
      console.error("Error fetching DNI:", error);
      showPerfilValidationModal(
        "Hubo un error al conectar con el servidor. Inténtalo de nuevo.",
      );
    })
    .finally(() => {
      btn.innerHTML = originalContent;
      btn.disabled = false;
      if (typeof lucide !== "undefined") lucide.createIcons();

      if (loadingOverlay) {
        loadingOverlay.classList.remove("flex");
        loadingOverlay.classList.add("hidden");
      }
    });
}

function showPerfilValidationModal(msg, type = "error") {
  const modal = document.querySelector("#validation-modal");
  const message = document.querySelector("#validation-modal-message");
  const closeBtn = document.querySelector("#validation-modal-close");
  const iconDiv = document.querySelector(".validation-modal__icon");

  if (modal && message) {
    message.innerHTML = msg;

    if (type === "success") {
      if (iconDiv) {
        iconDiv.style.backgroundColor = "#dcfce7";
        iconDiv.style.color = "#16a34a";
        iconDiv.innerHTML =
          '<svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
      }
      if (closeBtn) {
        closeBtn.style.backgroundColor = "#16a34a";
      }
    } else {
      if (iconDiv) {
        iconDiv.style.backgroundColor = "";
        iconDiv.style.color = "";
        iconDiv.innerHTML =
          '<svg viewBox="0 0 24 24" focusable="false"><path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" /><path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" /></svg>';
      }
      if (closeBtn) {
        closeBtn.style.backgroundColor = "";
      }
    }

    modal.classList.add("is-visible");

    if (closeBtn && !closeBtn.dataset.listenerAttached) {
      closeBtn.addEventListener("click", function () {
        modal.classList.remove("is-visible");
      });
      closeBtn.dataset.listenerAttached = "true";
    }
  } else {
    alert(msg.replace(/<br>/g, "\n"));
  }
}

function previewProfileImage(input) {
  if (input.files && input.files[0]) {
    document.getElementById("file_name_display").textContent =
      input.files[0].name;
    var reader = new FileReader();
    reader.onload = function (e) {
      var img = document.getElementById("avatar-preview-img");
      var icon = document.getElementById("avatar-placeholder-icon");
      img.src = e.target.result;
      img.style.display = "block";
      if (icon) icon.style.display = "none";
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    document.getElementById("file_name_display").textContent =
      "Ningún archivo seleccionado";
  }
}

document.addEventListener("DOMContentLoaded", function () {
  if (typeof jQuery !== "undefined" && $.fn.select2) {
    $("#select2-prefijo").select2({
      theme: "perfil-select",
      width: "100%",
      minimumResultsForSearch: 0,
    });

    if (typeof lucide !== "undefined") {
      lucide.createIcons();
    }
  }

  const container = document.getElementById("perfil-container");
  if (container && container.dataset.perfilCompleto === "true") {
    setEditMode(false);
  }

  const photoModal = document.getElementById("photo-modal");
  if (photoModal) {
    photoModal.addEventListener("click", function (e) {
      if (e.target === photoModal) {
        closePhotoModal();
      }
    });
  }
});

function openPhotoModal() {
  const imgSrc = document.getElementById("avatar-preview-img").src;
  if (!imgSrc || imgSrc === window.location.href) return;

  const modal = document.getElementById("photo-modal");
  const modalImg = document.getElementById("photo-modal-img");

  modalImg.src = imgSrc;

  modal.classList.remove("hidden");
  modal.classList.add("flex");

  setTimeout(() => {
    modal.classList.remove("opacity-0");
    modal.classList.add("opacity-100");
  }, 10);

  if (typeof lucide !== "undefined") lucide.createIcons();
}

function closePhotoModal() {
  const modal = document.getElementById("photo-modal");

  modal.classList.remove("opacity-100");
  modal.classList.add("opacity-0");

  setTimeout(() => {
    modal.classList.remove("flex");
    modal.classList.add("hidden");
  }, 300);
}

function setEditMode(enabled) {
  const container = document.getElementById("perfil-container");
  const isComplete = container?.dataset.perfilCompleto === "true";
  const isSuperadmin = container?.dataset.isSuperadmin === "true";

  if (isSuperadmin) {
    enabled = true;
  } else if (!isComplete && !enabled) {
    return;
  }

  const form = document.getElementById("form-perfil");
  if (!form) return;

  const inputs = form.querySelectorAll('input:not([type="hidden"]), select');
  const btnBuscar = document.querySelector(
    'button[onclick="validarDNIBuscar()"]',
  );
  const submitBtn = form.querySelector(
    'button[type="submit"], button#btn-editar-perfil',
  );
  const labelFoto = document.querySelector('label[for="foto_perfil_input"]');

  inputs.forEach((input) => {
    input.disabled = !enabled;
    if (input.tagName === "SELECT" && typeof jQuery !== "undefined") {
      $(input).prop("disabled", !enabled);
    }
  });

  if (btnBuscar) {
    btnBuscar.disabled = !enabled;
    if (!enabled) {
      btnBuscar.classList.add("opacity-50", "cursor-not-allowed");
    } else {
      btnBuscar.classList.remove("opacity-50", "cursor-not-allowed");
    }
  }

  if (labelFoto) {
    if (!enabled) {
      labelFoto.classList.add("opacity-50", "pointer-events-none");
    } else {
      labelFoto.classList.remove("opacity-50", "pointer-events-none");
    }
  }

  if (submitBtn) {
    if (!enabled) {
      submitBtn.disabled = true;
      submitBtn.innerHTML =
        '<i data-lucide="check-circle" class="w-4 h-4 mr-2"></i>Perfil Completado';
      submitBtn.classList.add("opacity-50", "cursor-not-allowed");
      submitBtn.onclick = null;
    } else {
      submitBtn.disabled = false;
      submitBtn.type = "submit";
      submitBtn.innerHTML =
        '<i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios';
      submitBtn.classList.remove("opacity-50", "cursor-not-allowed");
      submitBtn.onclick = null;
    }
  }

  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }
}

function initFormPerfilJS() {
  if (
    typeof jQuery === "undefined" ||
    typeof jQuery.fn.select2 === "undefined"
  ) {
    setTimeout(initFormPerfilJS, 100);
    return;
  }
  const selectTipoDoc = jQuery("#tipo_doc_perfil");
  const inputDocumento = document.getElementById("num_doc_perfil");
  const btnBuscar = document.getElementById("btn-buscar-reniec-perfil");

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

  if (selectTipoDoc.length > 0) {
    selectTipoDoc.on("change", function () {
      actualizarTipoDocumento();
      if (inputDocumento) {
        inputDocumento.value = "";
        inputDocumento.focus();
      }
    });
    actualizarTipoDocumento();
  }
}

document.addEventListener("DOMContentLoaded", function () {
  initFormPerfilJS();
});
