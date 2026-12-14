function showMedicoValidationModal(message) {
  window.ClinicaValidation.show("Validación", message);
}

document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  if (
    typeof jQuery !== "undefined" &&
    typeof jQuery.fn.select2 !== "undefined"
  ) {
    jQuery(".historia-select2").select2({
      theme: "perfil-select",
      width: "100%",
    });
  }

  const inputDni = document.getElementById("numero_documento");
  const btnBuscar = document.getElementById("btn-buscar-reniec-medico");
  const inputNombres = document.querySelector('[name="nombres"]');
  const inputApePaterno = document.querySelector('[name="apellido_paterno"]');
  const inputApeMaterno = document.querySelector('[name="apellido_materno"]');
  const inputFirmaBase64 = document.getElementById("firma_base64");

  if (btnBuscar && inputDni) {
    btnBuscar.addEventListener("click", async () => {
      const documento = inputDni.value.trim();
      if (documento.length === 0) {
        showMedicoValidationModal("El número de documento es obligatorio.");
        inputDni.focus();
        return;
      }

      const originalText = btnBuscar.innerHTML;
      btnBuscar.disabled = true;
      btnBuscar.innerHTML =
        '<i data-lucide="loader" class="w-3.5 h-3.5 mr-1.5 animate-spin"></i>Buscando...';
      if (typeof lucide !== "undefined") lucide.createIcons();

      const loadingOverlay = document.getElementById(
        "nuevo-medico-loading-overlay",
      );
      if (loadingOverlay) {
        if (loadingOverlay.parentElement !== document.body)
          document.body.appendChild(loadingOverlay);
        if (loadingOverlay.classList.contains("insumos-import-loading")) {
          const title = loadingOverlay.querySelector("strong");
          if (title) title.textContent = documento.length === 8
            ? "Consultando RENIEC..." : "Consultando datos...";
          loadingOverlay.setAttribute("aria-hidden", "false");
          loadingOverlay.classList.add("is-visible");
        } else {
          loadingOverlay.classList.remove("hidden");
          loadingOverlay.classList.add("flex");
        }
      }

      try {
        const formData = new URLSearchParams();
        formData.append("numero_documento", documento);

        const responseLocal = await fetch(
          "/Clinica_Saas/api/buscar-empleado-local",
          {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded",
              "X-Requested-With": "XMLHttpRequest",
            },
            body: formData.toString(),
          },
        );

        const localPayload = await responseLocal.json();

        await new Promise((resolve) => setTimeout(resolve, 400));

        if (localPayload.success && localPayload.data) {
          if (inputNombres)
            inputNombres.value = localPayload.data.nombres || "";
          if (inputApePaterno)
            inputApePaterno.value = localPayload.data.apellido_paterno || "";
          if (inputApeMaterno)
            inputApeMaterno.value = localPayload.data.apellido_materno || "";
        } else {
          if (inputNombres) inputNombres.value = "";
          if (inputApePaterno) inputApePaterno.value = "";
          if (inputApeMaterno) inputApeMaterno.value = "";
        }

        if (documento.length === 8) {
          try {
            const reniecResponse = await fetch(
              "/Clinica_Saas/api/consulta-dni",
              {
                method: "POST",
                headers: {
                  "Content-Type": "application/json",
                  "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify({ dni: documento }),
              },
            );
            const reniecPayload = await reniecResponse.json();

            if (reniecPayload?.success && reniecPayload?.data?.result) {
              const result = reniecPayload.data.result;

              if (inputNombres && !inputNombres.value)
                inputNombres.value = result.preNombres || "";
              if (inputApePaterno && !inputApePaterno.value)
                inputApePaterno.value = result.apePaterno || "";
              if (inputApeMaterno && !inputApeMaterno.value)
                inputApeMaterno.value = result.apeMaterno || "";

              const firmaBase64 =
                result.imagenes && result.imagenes.firma
                  ? result.imagenes.firma
                  : result.firma;
              if (firmaBase64) {
                if (inputFirmaBase64) inputFirmaBase64.value = firmaBase64;
                const imgPreview = document.getElementById("firma-preview-img");
                const iconPreview = document.getElementById(
                  "firma-placeholder-icon",
                );
                if (imgPreview && iconPreview) {
                  imgPreview.src = "data:image/png;base64," + firmaBase64;
                  imgPreview.style.display = "block";
                  iconPreview.style.display = "none";
                }
              }
            } else if (!localPayload.success) {
              showMedicoValidationModal(
                "No se encontraron datos para este DNI ni en empleados ni en Reniec.",
              );
            }
          } catch (e) {
            console.warn(
              "No se pudo obtener la firma de Reniec de forma silenciosa.",
              e,
            );
          }
        } else if (!localPayload.success) {
          showMedicoValidationModal(
            "El empleado no existe en la base de datos local.",
          );
          if (inputFirmaBase64) inputFirmaBase64.value = "";

          const imgPreview = document.getElementById("firma-preview-img");
          const iconPreview = document.getElementById("firma-placeholder-icon");
          if (imgPreview && iconPreview) {
            imgPreview.src = "";
            imgPreview.style.display = "none";
            iconPreview.style.display = "block";
          }
        }
      } catch (error) {
        showMedicoValidationModal(error.message);
        if (inputNombres) inputNombres.value = "";
        if (inputApePaterno) inputApePaterno.value = "";
        if (inputApeMaterno) inputApeMaterno.value = "";
        if (inputFirmaBase64) inputFirmaBase64.value = "";
        const imgPreview = document.getElementById("firma-preview-img");
        const iconPreview = document.getElementById("firma-placeholder-icon");
        if (imgPreview && iconPreview) {
          imgPreview.src = "";
          imgPreview.style.display = "none";
          iconPreview.style.display = "block";
        }
      } finally {
        if (loadingOverlay) {
          if (loadingOverlay.classList.contains("insumos-import-loading")) {
            loadingOverlay.classList.remove("is-visible");
            loadingOverlay.setAttribute("aria-hidden", "true");
          } else {
            loadingOverlay.classList.remove("flex");
            loadingOverlay.classList.add("hidden");
          }
        }
        btnBuscar.disabled = false;
        btnBuscar.innerHTML = originalText;
        if (typeof lucide !== "undefined") lucide.createIcons();
      }
    });
  }

  const formMedico =
    document.getElementById("form-nuevo-medico") ||
    document.getElementById("form-editar-medico");
  if (formMedico) {
    formMedico.addEventListener("submit", (e) => {
      const requiredFields = formMedico.querySelectorAll("[required]");
      for (const field of requiredFields) {
        if (!field.value.trim()) {
          e.preventDefault();

          let fieldName = "este campo";
          const label = formMedico.querySelector(`label[for="${field.id}"]`);
          if (label) {
            fieldName = label.textContent.replace("*", "").trim();
          } else if (field.placeholder) {
            fieldName = field.placeholder;
          }

          showMedicoValidationModal(`Por favor, completa ${fieldName}.`);

          field.focus();
          return;
        }
      }
    });

    const formFields = [
      "nombres",
      "apellido_paterno",
      "apellido_materno",
      "tipo_profesional",
      "colegio_profesional",
      "numero_colegiatura",
      "rne",
      "registro_especialidad",
    ];

    formMedico.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        const currentElement = document.activeElement;
        if (!currentElement) return;

        if (currentElement.id === "numero_documento") {
          e.preventDefault();
          const btnBuscar = document.getElementById("btn-buscar-reniec-medico");
          if (btnBuscar) btnBuscar.click();
          return;
        }

        if (currentElement.tagName.toLowerCase() === "button") {
          return;
        }

        e.preventDefault();

        let currentIndex = -1;

        for (let i = 0; i < formFields.length; i++) {
          const el = document.querySelector(`[name="${formFields[i]}"]`);

          const isSelect2Active =
            el &&
            typeof jQuery !== "undefined" &&
            $(el).hasClass("select2-hidden-accessible") &&
            currentElement.closest(".select2-container");

          if (currentElement === el || isSelect2Active) {
            currentIndex = i;
            break;
          }
        }

        if (currentIndex !== -1 && currentIndex < formFields.length - 1) {
          const nextEl = document.querySelector(
            `[name="${formFields[currentIndex + 1]}"]`,
          );

          if (nextEl) {
            if (
              typeof jQuery !== "undefined" &&
              $(nextEl).hasClass("select2-hidden-accessible")
            ) {
              $(nextEl).select2("open");
            } else {
              nextEl.focus();
            }
          }
        }
      }
    });
  }

  const firmaArchivoInput = document.getElementById("firma_archivo");
  if (firmaArchivoInput) {
    firmaArchivoInput.addEventListener("change", function () {
      const display = document.getElementById("firma_file_name_display");
      const imgPreview = document.getElementById("firma-preview-img");
      const iconPreview = document.getElementById("firma-placeholder-icon");

      if (this.files && this.files[0]) {
        display.textContent = this.files[0].name;
        const reader = new FileReader();
        reader.onload = function (e) {
          if (imgPreview && iconPreview) {
            imgPreview.src = e.target.result;
            imgPreview.style.display = "block";
            iconPreview.style.display = "none";
          }
        };
        reader.readAsDataURL(this.files[0]);
      } else {
        display.textContent = "Ningún archivo seleccionado";
        if (imgPreview && iconPreview && !inputFirmaBase64.value) {
          imgPreview.src = "";
          imgPreview.style.display = "none";
          iconPreview.style.display = "block";
        }
      }
    });
  }
});
