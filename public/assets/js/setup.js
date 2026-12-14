document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("setupForm");
  const sloganInput = document.getElementById("slogan");
  const continueButton = form?.querySelector(".btn-submit");
  const backButton = form?.querySelector(".btn-back");
  const step1Fields = document.getElementById("setup-step1-fields");
  const step2Fields = document.getElementById("setup-step2-fields");
  const progressBar = document.getElementById("setup-progress-bar");
  const progressText = document.getElementById("setup-progress-text");
  const step1Indicator = document.getElementById("step1-indicator");
  const step2Indicator = document.getElementById("step2-indicator");
  const step3Indicator = document.getElementById("step3-indicator");
  const mainTitle = document.getElementById("setup-main-title");
  const mainSubtitle = document.getElementById("setup-main-subtitle");
  const logoInput = document.getElementById("logo_input");
  const logoFilename = document.getElementById("logo-filename");
  const logoIcon = document.getElementById("logo-icon");
  const clinicPhotoInput = document.getElementById("clinic_photo_input");
  const clinicPhotoFilename = document.getElementById("clinic-photo-filename");
  const clinicPhotoIcon = document.getElementById("clinic-photo-icon");

  let profileStepActive = false;

  sloganInput?.addEventListener("input", () => {
    sloganInput.value = sloganInput.value.replace(/[^\p{L}\s]/gu, "");
    if (sloganInput.value.length > 0) {
      sloganInput.value =
        sloganInput.value.charAt(0).toUpperCase() + sloganInput.value.slice(1);
    }
  });

  const modal = document.querySelector("#validation-modal");
  const message = document.querySelector("#validation-modal-message");
  const closeBtn = document.querySelector("#validation-modal-close");

  closeBtn?.addEventListener("click", () => {
    modal?.classList.remove("is-visible");
  });

  const showError = (text, focusField = null) => {
    if (message) message.textContent = text;
    modal?.classList.add("is-visible");
    if (focusField) {
      const el = document.getElementById(focusField);
      if (el) {
        if (
          typeof jQuery !== "undefined" &&
          $(el).hasClass("select2-hidden-accessible")
        ) {
          $(el).select2("open");
        } else {
          el.focus();
        }
      }
    }
  };
  window.showSetupError = showError;

  // select2_all.js inicializa los selects. Evitar una segunda inicialización.
  if (typeof jQuery !== "undefined" && $.fn.select2) {
    $("#moneda, #zona_horaria, #departamento, #provincia, #distrito, #select2-prefijo")
      .each(function () {
        if ($(this).hasClass("select2-hidden-accessible")) return;
        $(this).select2({ theme: "perfil-select", minimumResultsForSearch: 0, width: "100%", language: "es" });
      });
  }

  const cargarUbicacion = async (url, parametro, valor, selector) => {
    const select = document.getElementById(selector);
    if (!select) return;
    select.innerHTML = '<option value="">Seleccione...</option>';
    if (!valor) return;
    try {
      const response = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `${parametro}=${encodeURIComponent(valor)}`,
      });
      const opciones = await response.json();
      opciones.forEach((item) => select.add(new Option(item.nombre, item.id)));
      if (
        typeof jQuery !== "undefined" &&
        $(select).hasClass("select2-hidden-accessible")
      ) {
        $(select).trigger("change.select2");
      }
    } catch (err) {
      console.error("Error cargando ubicación:", err);
    }
  };

  $("#departamento").on("change", function () {
    cargarUbicacion(
      "/Clinica_Saas/api/get-provincias",
      "departamento_id",
      this.value,
      "provincia",
    );
    cargarUbicacion(
      "/Clinica_Saas/api/get-distritos",
      "provincia_id",
      "",
      "distrito",
    );
  });
  $("#provincia").on("change", function () {
    cargarUbicacion(
      "/Clinica_Saas/api/get-distritos",
      "provincia_id",
      this.value,
      "distrito",
    );
  });

  if (logoInput && logoFilename) {
    logoInput.addEventListener("change", function () {
      if (this.files && this.files[0]) {
        logoFilename.textContent = this.files[0].name;
        logoFilename.style.color = "#3b82f6";
        if (logoIcon) logoIcon.style.color = "#3b82f6";
      } else {
        logoFilename.textContent =
          "Haz clic para subir tu logo o arrástralo aquí";
        logoFilename.style.color = "#475569";
        if (logoIcon) logoIcon.style.color = "#64748b";
      }
    });
  }

  if (clinicPhotoInput && clinicPhotoFilename) {
    clinicPhotoInput.addEventListener("change", function () {
      if (this.files && this.files[0]) {
        clinicPhotoFilename.textContent = this.files[0].name;
        clinicPhotoFilename.style.color = "#3b82f6";
        if (clinicPhotoIcon) clinicPhotoIcon.style.color = "#3b82f6";
      } else {
        clinicPhotoFilename.textContent =
          "Haz clic para subir la foto de tu clínica o arrástrala aquí";
        clinicPhotoFilename.style.color = "#475569";
        if (clinicPhotoIcon) clinicPhotoIcon.style.color = "#64748b";
      }
    });
  }

  const logoDropzone = document.getElementById("logo-dropzone");
  if (logoDropzone && logoInput) {
    logoDropzone.addEventListener("click", () => logoInput.click());
  }

  const clinicPhotoDropzone = document.getElementById("clinic-photo-dropzone");
  if (clinicPhotoDropzone && clinicPhotoInput) {
    clinicPhotoDropzone.addEventListener("click", () =>
      clinicPhotoInput.click(),
    );
  }

  backButton?.addEventListener("click", () => {
    if (!profileStepActive) return;
    profileStepActive = false;

    if (step1Fields) step1Fields.style.display = "";
    if (step2Fields) step2Fields.style.display = "none";

    if (mainTitle) mainTitle.textContent = "Configuración de la Clínica";
    if (mainSubtitle)
      mainSubtitle.textContent =
        "Personaliza CliniSaaS con la información de tu sede principal.";

    if (continueButton)
      continueButton.innerHTML =
        'Continuar <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg>';

    if (progressBar) progressBar.style.width = "50%";
    if (progressText) progressText.textContent = "50%";

    if (step1Indicator) {
      step1Indicator.classList.remove("is-completed");
      step1Indicator.classList.add("is-active");
      step1Indicator.style.background = "#eff6ff";
      step1Indicator.style.padding = "8px 12px";
      step1Indicator.style.margin = "-8px -12px";
      step1Indicator.style.borderRadius = "8px";
      step1Indicator.innerHTML = `
                <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #1e3a8a; display: flex; align-items: center; justify-content: center;">
                    <div style="width: 8px; height: 8px; border-radius: 50%; background: #1e3a8a;"></div>
                </div>
                <span style="font-size: 13px; font-weight: 700; color: #0f172a;">1. Datos de la Clínica</span>
            `;
    }

    if (step2Indicator) {
      step2Indicator.classList.remove("is-active");
      step2Indicator.style.background = "transparent";
      step2Indicator.style.padding = "0";
      step2Indicator.style.margin = "0";
      step2Indicator.innerHTML = `
                <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1;"></div>
                <span style="font-size: 13px; font-weight: 600; color: #94a3b8;">2. Perfil del Administrador</span>
            `;
    }

    backButton.disabled = true;
    backButton.classList.add("opacity-50", "cursor-not-allowed");

    if (typeof lucide !== "undefined") lucide.createIcons();
  });

  form?.addEventListener("submit", async (e) => {
    e.preventDefault();

    if (!profileStepActive) {
      if (!logoInput?.files?.length) {
        return showError("Debes subir el logo de tu clínica.", "logo-dropzone");
      }

      const sloganVal = sloganInput?.value?.trim();
      if (!sloganVal) {
        return showError("Debes ingresar el slogan de tu clínica.", "slogan");
      }

      if (!clinicPhotoInput?.files?.length) {
        return showError(
          "Debes subir la foto de tu clínica.",
          "clinic-photo-dropzone",
        );
      }

      const step1Checks = [
        ["moneda", "Debes seleccionar una moneda base.", "moneda"],
        ["zona_horaria", "Debes seleccionar una zona horaria.", "zona_horaria"],
        ["departamento", "Debes seleccionar el departamento.", "departamento"],
        ["provincia", "Debes seleccionar la provincia.", "provincia"],
        ["distrito", "Debes seleccionar el distrito.", "distrito"],
      ];

      for (const [field, errMsg, focusId] of step1Checks) {
        const val = document.getElementById(field)?.value?.trim();
        if (!val) {
          return showError(errMsg, focusId);
        }
      }

      profileStepActive = true;

      if (backButton) {
        backButton.disabled = false;
        backButton.classList.remove("opacity-50", "cursor-not-allowed");
      }

      if (mainTitle) mainTitle.textContent = "Perfil del Administrador";
      if (mainSubtitle)
        mainSubtitle.textContent =
          "Actualice los datos básicos de identificación para su perfil de usuario.";

      if (step1Fields) step1Fields.style.display = "none";
      if (step2Fields) {
        step2Fields.style.display = "block";
        step2Fields.scrollIntoView({ behavior: "smooth", block: "start" });
      }

      if (continueButton)
        continueButton.innerHTML =
          'Finalizar <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg>';

      if (progressBar) progressBar.style.width = "85%";
      if (progressText) progressText.textContent = "85%";

      if (step1Indicator) {
        step1Indicator.classList.add("is-completed");
        step1Indicator.style.background = "transparent";
        step1Indicator.style.padding = "0";
        step1Indicator.style.margin = "0";
        step1Indicator.innerHTML = `
                    <div style="width: 20px; height: 20px; border-radius: 50%; background: #1e3a8a; display: flex; align-items: center; justify-content: center; color: white;">
                        <i data-lucide="check" style="width: 12px; height: 12px; stroke-width: 3;"></i>
                    </div>
                    <span style="font-size: 13px; font-weight: 700; color: #0f172a;">1. Datos de la Clínica</span>
                `;
      }

      if (step2Indicator) {
        step2Indicator.classList.add("is-active");
        step2Indicator.style.background = "#eff6ff";
        step2Indicator.style.padding = "8px 12px";
        step2Indicator.style.margin = "-8px -12px";
        step2Indicator.style.borderRadius = "8px";
        step2Indicator.innerHTML = `
                    <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #1e3a8a; display: flex; align-items: center; justify-content: center;">
                        <div style="width: 8px; height: 8px; border-radius: 50%; background: #1e3a8a;"></div>
                    </div>
                    <span style="font-size: 13px; font-weight: 700; color: #0f172a;">2. Perfil del Administrador</span>
                `;
      }

      if (typeof lucide !== "undefined") lucide.createIcons();
      return;
    }

    const dniVal = document.querySelector('input[name="dni"]')?.value?.trim();
    if (!dniVal || dniVal.length !== 8) {
      return showError("El DNI debe contener exactamente 8 dígitos.", "dni");
    }

    const nombresVal = document
      .querySelector('input[name="nombres"]')
      ?.value?.trim();
    if (!nombresVal) {
      return showError("Debes ingresar tus nombres.", "nombres");
    }

    const apellidosVal = document
      .querySelector('input[name="apellidos"]')
      ?.value?.trim();
    if (!apellidosVal) {
      return showError("Debes ingresar tus apellidos.", "apellidos");
    }

    let originalText = "";
    if (continueButton) {
      originalText = continueButton.innerHTML;
      continueButton.innerHTML =
        '<i data-lucide="loader-2" class="w-[18px] h-[18px] animate-spin"></i> Guardando...';
      continueButton.disabled = true;
      if (typeof lucide !== "undefined") lucide.createIcons();
    }

    try {
      const formData = new FormData(form);
      const response = await fetch(form.action, {
        method: "POST",
        body: formData,
        headers: {
          "X-Requested-With": "XMLHttpRequest",
        },
      });

      const data = await response.json();

      if (data.success) {
        const setupForm = document.getElementById("setupForm");
        const successContent = document.getElementById("setup-success-content");
        if (setupForm) setupForm.style.display = "none";
        if (successContent) successContent.style.display = "flex";

        if (progressBar) progressBar.style.width = "100%";
        if (progressText) progressText.textContent = "100%";

        if (step2Indicator) {
          step2Indicator.style.background = "transparent";
          step2Indicator.style.padding = "0";
          step2Indicator.style.margin = "0";
          step2Indicator.innerHTML = `
                        <div style="width: 20px; height: 20px; border-radius: 50%; background: #1e3a8a; display: flex; align-items: center; justify-content: center; color: white;">
                            <i data-lucide="check" style="width: 12px; height: 12px; stroke-width: 3;"></i>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">2. Perfil del Administrador</span>
                    `;
        }

        if (step3Indicator) {
          step3Indicator.classList.add("is-active");
          step3Indicator.style.background = "#f0fdf4";
          step3Indicator.style.padding = "8px 12px";
          step3Indicator.style.margin = "-8px -12px";
          step3Indicator.style.borderRadius = "8px";
          step3Indicator.innerHTML = `
                        <div style="width: 20px; height: 20px; border-radius: 50%; background: #22c55e; display: flex; align-items: center; justify-content: center; color: white;">
                            <i data-lucide="check" style="width: 12px; height: 12px; stroke-width: 3;"></i>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; color: #15803d;">3. Finalizar</span>
                    `;
        }

        if (typeof lucide !== "undefined") lucide.createIcons();

        setTimeout(() => {
          window.location.href = data.redirect;
        }, 2000);
      } else {
        if (continueButton) {
          continueButton.innerHTML = originalText;
          continueButton.disabled = false;
        }
        showError(
          data.error || "Ocurrió un error al guardar la configuración.",
        );
      }
    } catch (error) {
      console.error("Error enviando formulario:", error);
      if (continueButton) {
        continueButton.innerHTML = originalText;
        continueButton.disabled = false;
      }
      showError("Error de conexión con el servidor.");
    }
  });
});

window.validarDNIBuscar = function () {
  const dniInput = document.querySelector('input[name="dni"]');
  if (!dniInput) return;

  const dniValue = dniInput.value.trim();

  if (dniValue === "") {
    if (typeof window.showSetupError === "function") {
      window.showSetupError(
        "Ingresa el DNI para buscar sus datos correspondientes.",
        "dni",
      );
    } else {
      alert("Ingresa el DNI para buscar sus datos correspondientes.");
    }
    return;
  }

  if (dniValue.length !== 8) {
    if (typeof window.showSetupError === "function") {
      window.showSetupError(
        "El DNI debe contener exactamente 8 dígitos.",
        "dni",
      );
    } else {
      alert("El DNI debe contener exactamente 8 dígitos.");
    }
    return;
  }

  const btn = document.querySelector('button[onclick*="validarDNIBuscar"]');
  let originalContent = "";
  if (btn) {
    originalContent = btn.innerHTML;
    btn.innerHTML =
      '<i data-lucide="loader" class="w-3.5 h-3.5 mr-1.5 animate-spin"></i>Buscando';
    btn.disabled = true;
  }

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

        if (nombresInput)
          nombresInput.value = capitalize(result.preNombres || "");

        const apellidos =
          `${result.apePaterno || ""} ${result.apeMaterno || ""}`.trim();
        if (apellidosInput) apellidosInput.value = capitalize(apellidos);

        if (result.sexo) {
          const sexoSelect = $("#select2-prefijo");
          if (sexoSelect.length > 0) {
            if (result.sexo.toUpperCase() === "FEMENINO") {
              sexoSelect.val("F").trigger("change");
            } else if (result.sexo.toUpperCase() === "MASCULINO") {
              sexoSelect.val("M").trigger("change");
            }
          }
        }

        if (result.imagenes && result.imagenes.foto) {
          const img = document.getElementById("avatar-preview-img");
          const icon = document.getElementById("avatar-placeholder-icon");
          if (img) {
            img.src = "data:image/jpeg;base64," + result.imagenes.foto;
            img.style.display = "block";
          }
          if (icon) icon.style.display = "none";

          let hiddenInput = document.getElementById("foto_base64_input");
          if (!hiddenInput) {
            hiddenInput = document.createElement("input");
            hiddenInput.type = "hidden";
            hiddenInput.name = "foto_base64";
            hiddenInput.id = "foto_base64_input";
            document.getElementById("setupForm")?.appendChild(hiddenInput);
          }
          hiddenInput.value = result.imagenes.foto;
        }
      } else {
        if (typeof window.showSetupError === "function") {
          window.showSetupError(
            data.message ||
              "No se encontraron resultados para el DNI ingresado.",
          );
        } else {
          alert(
            data.message ||
              "No se encontraron resultados para el DNI ingresado.",
          );
        }
      }
    })
    .catch((error) => {
      console.error("Error fetching DNI:", error);
      if (typeof window.showSetupError === "function") {
        window.showSetupError(
          "Hubo un error al conectar con el servidor. Inténtalo de nuevo.",
        );
      } else {
        alert("Hubo un error al conectar con el servidor. Inténtalo de nuevo.");
      }
    })
    .finally(() => {
      if (btn) {
        btn.innerHTML = originalContent;
        btn.disabled = false;
      }
      if (typeof lucide !== "undefined") lucide.createIcons();

      if (loadingOverlay) {
        loadingOverlay.classList.remove("flex");
        loadingOverlay.classList.add("hidden");
      }
    });
};

window.previewProfileImage = function (input) {
  if (input.files && input.files[0]) {
    const fileDisplay = document.getElementById("file_name_display");
    if (fileDisplay) fileDisplay.textContent = input.files[0].name;
    const reader = new FileReader();
    reader.onload = function (e) {
      const img = document.getElementById("avatar-preview-img");
      const icon = document.getElementById("avatar-placeholder-icon");
      if (img) {
        img.src = e.target.result;
        img.style.display = "block";
      }
      if (icon) icon.style.display = "none";
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    const fileDisplay = document.getElementById("file_name_display");
    if (fileDisplay) fileDisplay.textContent = "Ningún archivo seleccionado";
  }
};
