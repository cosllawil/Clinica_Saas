document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }
  const searchForm = document.getElementById("search-sedes-form");
  const searchInput = document.getElementById("search-sedes-input");

  if (searchInput && searchForm) {
    let typingTimer;
    const doneTypingInterval = 50;
    let abortController = null;

    const performSearch = () => {
      const val = searchInput.value;
      const url = "/Clinica_Saas/sedes?search=" + encodeURIComponent(val);

      if (abortController) abortController.abort();
      abortController = new AbortController();

      const tbody = document.getElementById("sedes-list");

      fetch(url, { signal: abortController.signal })
        .then((res) => res.text())
        .then((html) => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, "text/html");

          const newTbody = doc.getElementById("sedes-list");
          if (newTbody && tbody) {
            tbody.innerHTML = newTbody.innerHTML;
            tbody.style.opacity = "1";
          }

          const currentPagination = document.querySelector(
            ".table-footer-pagination",
          );
          const newPagination = doc.querySelector(".table-footer-pagination");
          if (currentPagination && newPagination) {
            currentPagination.innerHTML = newPagination.innerHTML;
          }

          selectedUuid = null;
          selectedId = null;
          const btnEditar = document.getElementById("btn-editar-sede");
          if (btnEditar) btnEditar.setAttribute("disabled", "true");
          const btnFicha = document.getElementById("btn-ficha-afiliacion");
          if (btnFicha) btnFicha.setAttribute("disabled", "true");
        })
        .catch((err) => {
          if (err.name !== "AbortError" && tbody) {
            tbody.style.opacity = "1";
          }
        });
    };

    searchForm.addEventListener("submit", (e) => {
      e.preventDefault();
      performSearch();
    });

    searchInput.addEventListener("input", () => {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(performSearch, doneTypingInterval);
    });

    const val = searchInput.value;
    if (val) {
      searchInput.focus();
      searchInput.setSelectionRange(val.length, val.length);
    }
  }

  let selectedUuid = null;
  let selectedId = null;

  document.addEventListener("click", (e) => {
    const row = e.target.closest(".sede-item");
    const btnEditar = document.getElementById("btn-editar-sede");
    const btnDesactivar =
      document.getElementById("btn-desactivar-sede") ||
      document.getElementById("btn-activar-sede");
    const btnFicha = document.getElementById("btn-ficha-afiliacion");

    const btnEditarClicked = e.target.closest("#btn-editar-sede");
    const btnDesactivarClicked =
      e.target.closest("#btn-desactivar-sede") ||
      e.target.closest("#btn-activar-sede");
    const btnFichaClicked = e.target.closest("#btn-ficha-afiliacion");

    if (row) {
      const rows = document.querySelectorAll(".sede-item");
      rows.forEach((r) => r.classList.remove("selected"));
      row.classList.add("selected");
      selectedUuid = row.getAttribute("data-uuid");
      selectedId = row.getAttribute("data-id");
      const estado = row.getAttribute("data-estado");

      if (btnEditar) btnEditar.removeAttribute("disabled");
      if (btnFicha) btnFicha.removeAttribute("disabled");

      if (btnDesactivar) {
        btnDesactivar.removeAttribute("disabled");
        btnDesactivar.dataset.estado = estado;
        btnDesactivar.dataset.uuid = selectedUuid || "";
        btnDesactivar.dataset.idSede = selectedId || "";

        if (estado === "0") {
          btnDesactivar.id = "btn-activar-sede";
          btnDesactivar.innerHTML =
            '<i data-lucide="check-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i> Activar Sede';
        } else {
          btnDesactivar.id = "btn-desactivar-sede";
          btnDesactivar.innerHTML =
            '<i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i> Desactivar Sede';
        }
        if (typeof lucide !== "undefined") lucide.createIcons();
      }
    } else if (btnEditarClicked) {
      if (selectedUuid) {
        window.location.href =
          "/Clinica_Saas/sedes/editar?uuid=" + encodeURIComponent(selectedUuid);
      } else if (selectedId) {
        window.location.href =
          "/Clinica_Saas/sedes/editar?id=" + encodeURIComponent(selectedId);
      }
    } else if (
      btnDesactivarClicked &&
      !btnDesactivarClicked.hasAttribute("disabled")
    ) {
      if (selectedUuid || selectedId) {
        const isActivar = btnDesactivarClicked.id === "btn-activar-sede";

        const desactivarModal = document.getElementById(
          "desactivar-sede-modal",
        );
        const desactivarModalContent = document.getElementById(
          "desactivar-sede-modal-content",
        );
        const btnCancelDesactivar = document.getElementById(
          "btn-cancel-desactivar",
        );
        const btnConfirmDesactivar = document.getElementById(
          "btn-confirm-desactivar",
        );

        if (desactivarModal && desactivarModalContent) {
          // Update Modal Content Dynamically
          const paragraphs = desactivarModalContent.querySelectorAll("p");
          const modalTitle = desactivarModalContent.querySelector("h3");
          const modalText1 = paragraphs[0];
          const modalText2 = paragraphs[1];
          const modalNote = paragraphs[2];
          const modalIconContainer =
            desactivarModalContent.querySelector(".rounded-full");

          if (isActivar) {
            if (modalTitle) modalTitle.textContent = "¿Activar Sede?";
            if (modalText1)
              modalText1.textContent = "Estás a punto de activar esta sede.";
            if (modalText2)
              modalText2.innerHTML =
                "Esta acción volverá a hacer visible la sede en los listados y permitirá nuevos registros.";
            if (modalNote)
              modalNote.textContent =
                "Nota: Podrás desactivarla nuevamente si lo necesitas.";

            if (modalIconContainer) {
              modalIconContainer.className =
                "flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
              modalIconContainer.style.borderColor = "#a7f3d0";
              modalIconContainer.style.backgroundColor = "#ecfdf5";
              modalIconContainer.style.color = "#059669";
              modalIconContainer.innerHTML =
                '<i data-lucide="check-circle" class="w-6 h-6"></i>';
            }

            btnConfirmDesactivar.className =
              "flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white transition-colors";
            btnConfirmDesactivar.style.backgroundColor = "#059669";
            btnConfirmDesactivar.innerHTML =
              '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Activar';
          } else {
            if (modalTitle) modalTitle.textContent = "¿Desactivar Sede?";
            if (modalText1)
              modalText1.textContent = "Estás a punto de desactivar esta sede.";
            if (modalText2)
              modalText2.innerHTML =
                "Esta acción ocultará la sede de los listados y ya no estará disponible para nuevos registros.";
            if (modalNote)
              modalNote.textContent =
                "Nota: Podrás reactivarla en cualquier momento si tienes los permisos necesarios.";

            if (modalIconContainer) {
              modalIconContainer.className =
                "flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
              modalIconContainer.style.borderColor = "#fecaca";
              modalIconContainer.style.backgroundColor = "#fef2f2";
              modalIconContainer.style.color = "#ef4444";
              modalIconContainer.innerHTML =
                '<i data-lucide="ban" class="w-6 h-6"></i>';
            }

            btnConfirmDesactivar.className =
              "flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white transition-colors";
            btnConfirmDesactivar.style.backgroundColor = "#d1242f";
            btnConfirmDesactivar.innerHTML =
              '<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar';
          }
          if (typeof lucide !== "undefined") lucide.createIcons();

          desactivarModal.classList.remove("hidden");
          desactivarModal.classList.add("flex");
          setTimeout(() => {
            desactivarModal.classList.remove("opacity-0");
            desactivarModalContent.classList.remove("scale-95", "opacity-0");
          }, 10);

          const closeModal = () => {
            desactivarModal.classList.add("opacity-0");
            desactivarModalContent.classList.add("scale-95", "opacity-0");
            setTimeout(() => {
              desactivarModal.classList.add("hidden");
              desactivarModal.classList.remove("flex");
            }, 300);
          };

          if (btnCancelDesactivar) {
            btnCancelDesactivar.onclick = closeModal;
          }

          if (btnConfirmDesactivar) {
            btnConfirmDesactivar.onclick = () => {
              const originalHtml = btnConfirmDesactivar.innerHTML;
              btnConfirmDesactivar.innerHTML = `<i data-lucide="loader-2" class="w-[18px] h-[18px] animate-spin"></i> ${isActivar ? "Activando..." : "Desactivando..."}`;
              if (typeof lucide !== "undefined") lucide.createIcons();
              btnConfirmDesactivar.disabled = true;

              const formData = new FormData();
              const uuidSede =
                btnDesactivarClicked.dataset.uuid || selectedUuid;
              const idSede = btnDesactivarClicked.dataset.idSede || selectedId;
              if (uuidSede) formData.append("uuid", uuidSede);
              if (idSede) formData.append("id_sede", idSede);
              formData.append("nuevo_estado", isActivar ? "1" : "0");

              fetch("/Clinica_Saas/sedes/toggle-estado", {
                method: "POST",
                body: formData,
              })
                .then((res) => res.json())
                .then((data) => {
                  if (data.success) {
                    window.location.reload();
                  } else {
                    btnConfirmDesactivar.innerHTML = originalHtml;
                    btnConfirmDesactivar.disabled = false;
                    if (typeof lucide !== "undefined") lucide.createIcons();
                    alert(
                      "Error: " +
                        (data.error ||
                          "No se pudo actualizar el estado de la sede."),
                    );
                  }
                })
                .catch((err) => {
                  console.error(err);
                  btnConfirmDesactivar.innerHTML = originalHtml;
                  btnConfirmDesactivar.disabled = false;
                  if (typeof lucide !== "undefined") lucide.createIcons();
                  alert("Ocurrió un error al procesar la solicitud.");
                });
            };
          }
        }
      }
    } else if (btnFichaClicked && !btnFichaClicked.hasAttribute("disabled")) {
      if (selectedUuid || selectedId) {
        openFichaModal(selectedUuid, selectedId);
      }
    } else {
      const isPagination = e.target.closest(".pagination-controls");
      const isSearch = e.target.closest(".search-form");
      const isAction = e.target.closest("button") || e.target.closest("a");

      if (
        !isPagination &&
        !isSearch &&
        (!isAction ||
          isAction.id === "btn-editar-sede" ||
          isAction.id === "btn-desactivar-sede" ||
          isAction.id === "btn-activar-sede" ||
          isAction.id === "btn-ficha-afiliacion")
      ) {
        const rows = document.querySelectorAll(".sede-item");
        rows.forEach((r) => r.classList.remove("selected"));
        selectedUuid = null;
        selectedId = null;

        if (btnEditar) btnEditar.setAttribute("disabled", "true");
        if (btnDesactivar) {
          btnDesactivar.setAttribute("disabled", "true");
          btnDesactivar.id = "btn-desactivar-sede";
          btnDesactivar.innerHTML =
            '<i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i> Desactivar Sede';
          if (typeof lucide !== "undefined") lucide.createIcons();
        }
        if (btnFicha) btnFicha.setAttribute("disabled", "true");
      }
    }
  });
});
function openFichaModal(uuid, id) {
  const modal = document.getElementById("ficha-modal");
  const loading = document.getElementById("ficha-loading");
  const content = document.getElementById("ficha-content-container");

  modal.classList.remove("hidden");
  modal.classList.add("flex");
  setTimeout(() => {
    modal.classList.remove("opacity-0");
    modal.classList.add("opacity-100");
  }, 10);

  loading.classList.remove("hidden");
  loading.classList.add("flex");
  content.innerHTML = "";

  let url = "/Clinica_Saas/api/ficha-afiliacion?";
  if (uuid) url += "uuid=" + encodeURIComponent(uuid);
  else if (id) url += "id=" + encodeURIComponent(id);
  url += "&_ts=" + Date.now();

  const iframe = document.createElement("iframe");
  iframe.src = url;
  iframe.className = "w-full h-full border-0";
  iframe.id = "ficha-pdf-iframe";

  iframe.onload = function () {
    loading.classList.add("hidden");
    loading.classList.remove("flex");
  };

  iframe.onerror = function () {
    loading.classList.add("hidden");
    loading.classList.remove("flex");
    content.innerHTML =
      '<div class="p-8 text-center text-white">Error al cargar la ficha de afiliación.</div>';
  };

  content.appendChild(iframe);
}

function closeFichaModal() {
  const modal = document.getElementById("ficha-modal");
  modal.classList.remove("opacity-100");
  modal.classList.add("opacity-0");
  setTimeout(() => {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.getElementById("ficha-content-container").innerHTML = "";
  }, 300);
}

function printFicha() {
  const iframe = document.getElementById("ficha-pdf-iframe");
  if (iframe && iframe.contentWindow) {
    iframe.contentWindow.focus();
    iframe.contentWindow.print();
  }
}

function showSedeValidationModal(msg, type = "error") {
  window.ClinicaValidation.show("Validación", msg, null, type);
}

function previewSedePhoto(input) {
  const display = document.getElementById("sede_file_name_display");
  const previewImg = document.getElementById("sede-preview-img");
  const placeholderIcon = document.getElementById("sede-placeholder-icon");

  if (input.files && input.files[0]) {
    const file = input.files[0];
    if (display) display.textContent = file.name;

    if (previewImg && placeholderIcon) {
      const reader = new FileReader();
      reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewImg.style.display = "block";
        placeholderIcon.style.display = "none";
      };
      reader.readAsDataURL(file);
    }
  } else {
    if (display) display.textContent = "Ningún archivo seleccionado";
    if (previewImg && placeholderIcon) {
      previewImg.src = "";
      previewImg.style.display = "none";
      placeholderIcon.style.display = "block";
    }
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const formSede = document.getElementById("form-sede");
  if (formSede) {
    formSede.querySelector('input[name="nombre"]')?.focus();
    const focusableElements = [
      formSede.querySelector('input[name="nombre_clinica"]'),
      formSede.querySelector('input[name="nombre"]'),
      formSede.querySelector('input[name="direccion"]'),
      formSede.querySelector('input[name="telefono"]'),
      formSede.querySelector('input[name="correo"]'),
      formSede.querySelector('label[for="foto_sede"]'),
    ];

    focusableElements.forEach((el, index) => {
      if (!el) return;

      if (el.tagName === "LABEL") {
        el.setAttribute("tabindex", "0");
      }

      el.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
          e.preventDefault();
          if (el.tagName === "LABEL") {
            el.click();
            const btnSave = document.getElementById("btn-save-sede");
            if (btnSave) btnSave.focus();
          } else {
            const nextEl = focusableElements[index + 1];
            if (nextEl) {
              nextEl.focus();
            } else {
              const btnSave = document.getElementById("btn-save-sede");
              if (btnSave) btnSave.focus();
            }
          }
        }
      });
    });

    const deptSelect = document.getElementById("departamento_id");
    const provSelect = document.getElementById("provincia_id");
    const distSelect = document.getElementById("distrito_id");

    if (deptSelect && provSelect && distSelect) {
      if (typeof jQuery !== "undefined" && jQuery.fn.select2) {
        $("#departamento_id, #provincia_id, #distrito_id").select2({
          theme: "perfil-select",
          width: "100%",
          language: {
            noResults: function () {
              return "No se encontraron resultados";
            },
          },
        });

        $("#departamento_id").on("change", function () {
          const depId = $(this).val();
          provSelect.innerHTML = '<option value="">Seleccione</option>';
          distSelect.innerHTML = '<option value="">Seleccione</option>';
          provSelect.disabled = true;
          distSelect.disabled = true;
          $("#provincia_id").trigger("change.select2");
          $("#distrito_id").trigger("change.select2");

          if (depId) {
            const fd = new FormData();
            fd.append("departamento_id", depId);
            fetch("/Clinica_Saas/api/get-provincias", {
              method: "POST",
              body: fd,
            })
              .then((res) => res.json())
              .then((data) => {
                data.forEach((p) => {
                  provSelect.innerHTML += `<option value="${p.id}">${p.nombre}</option>`;
                });
                provSelect.disabled = false;
                $("#provincia_id").trigger("change.select2");
              })
              .catch(console.error);
          }
        });

        $("#provincia_id").on("change", function () {
          const provId = $(this).val();
          distSelect.innerHTML = '<option value="">Seleccione</option>';
          distSelect.disabled = true;
          $("#distrito_id").trigger("change.select2");

          if (provId) {
            const fd = new FormData();
            fd.append("provincia_id", provId);
            fetch("/Clinica_Saas/api/get-distritos", {
              method: "POST",
              body: fd,
            })
              .then((res) => res.json())
              .then((data) => {
                data.forEach((d) => {
                  distSelect.innerHTML += `<option value="${d.id}">${d.nombre}</option>`;
                });
                distSelect.disabled = false;
                $("#distrito_id").trigger("change.select2");
              })
              .catch(console.error);
          }
        });
      } else {
        deptSelect.addEventListener("change", function () {
          const depId = this.value;
          provSelect.innerHTML = '<option value="">Seleccione</option>';
          distSelect.innerHTML = '<option value="">Seleccione</option>';
          provSelect.disabled = true;
          distSelect.disabled = true;

          if (depId) {
            const fd = new FormData();
            fd.append("departamento_id", depId);
            fetch("/Clinica_Saas/api/get-provincias", {
              method: "POST",
              body: fd,
            })
              .then((res) => res.json())
              .then((data) => {
                data.forEach((p) => {
                  provSelect.innerHTML += `<option value="${p.id}">${p.nombre}</option>`;
                });
                provSelect.disabled = false;
              })
              .catch(console.error);
          }
        });

        provSelect.addEventListener("change", function () {
          const provId = this.value;
          distSelect.innerHTML = '<option value="">Seleccione</option>';
          distSelect.disabled = true;

          if (provId) {
            const fd = new FormData();
            fd.append("provincia_id", provId);
            fetch("/Clinica_Saas/api/get-distritos", {
              method: "POST",
              body: fd,
            })
              .then((res) => res.json())
              .then((data) => {
                data.forEach((d) => {
                  distSelect.innerHTML += `<option value="${d.id}">${d.nombre}</option>`;
                });
                distSelect.disabled = false;
              })
              .catch(console.error);
          }
        });
      }
    }

    formSede.addEventListener("submit", (e) => {
      e.preventDefault();

      const nombreInput = formSede.querySelector('input[name="nombre"]');
      const direccionInput = formSede.querySelector('input[name="direccion"]');
      const telefonoInput = formSede.querySelector('input[name="telefono"]');
      const correoInput = formSede.querySelector('input[name="correo"]');

      if (nombreInput && nombreInput.value.trim() === "") {
        showSedeValidationModal(
          "El campo Nombre de Sede no puede estar vacío.",
        );
        nombreInput.focus();
        return false;
      }
      if (direccionInput && direccionInput.value.trim() === "") {
        showSedeValidationModal("El campo Dirección no puede estar vacío.");
        direccionInput.focus();
        return false;
      }
      if (telefonoInput && telefonoInput.value.trim() === "") {
        showSedeValidationModal("El campo Teléfono no puede estar vacío.");
        telefonoInput.focus();
        return false;
      }
      if (telefonoInput && telefonoInput.value.trim().length !== 9) {
        showSedeValidationModal(
          "El Teléfono debe contener exactamente 9 números.",
        );
        telefonoInput.focus();
        return false;
      }
      if (correoInput && correoInput.value.trim() === "") {
        showSedeValidationModal(
          "El campo Correo Electrónico no puede estar vacío.",
        );
        correoInput.focus();
        return false;
      }
      if (correoInput && !correoInput.value.includes("@")) {
        showSedeValidationModal(
          "El Correo Electrónico no es válido, debe contener el símbolo @.",
        );
        correoInput.focus();
        return false;
      }

      const isActualizar =
        formSede.getAttribute("action") &&
        formSede.getAttribute("action").includes("actualizar");

      const fotoInput = formSede.querySelector('input[name="foto_sede"]');
      if (
        !isActualizar &&
        fotoInput &&
        (!fotoInput.files || fotoInput.files.length === 0)
      ) {
        showSedeValidationModal("Por favor, selecciona una Foto de la Sede.");
        const labelElement = formSede.querySelector('label[for="foto_sede"]');
        if (labelElement) labelElement.focus();
        return false;
      }

      const btnSave = document.getElementById("btn-save-sede");
      const originalText = btnSave.innerHTML;
      btnSave.disabled = true;
      btnSave.innerHTML = `<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> <span>${isActualizar ? "Actualizando..." : "Guardando..."}</span>`;
      if (typeof lucide !== "undefined") lucide.createIcons();

      const formData = new FormData(formSede);

      const fetchUrl =
        formSede.getAttribute("action") || "/Clinica_Saas/sedes/crear";

      fetch(fetchUrl, {
        method: "POST",
        body: formData,
      })
        .then((res) => res.json())
        .then((data) => {
          btnSave.disabled = false;
          btnSave.innerHTML = originalText;
          if (typeof lucide !== "undefined") lucide.createIcons();

          if (data.success) {
            window.confirmarRegistroFormulario("/Clinica_Saas/sedes", "Registro de sede", "id_sede", formSede);
          } else {
            showSedeValidationModal(
              "Error: " + (data.error || "No se pudo procesar la solicitud."),
            );
          }
        })
        .catch((err) => {
          console.error(err);
          btnSave.disabled = false;
          btnSave.innerHTML = originalText;
          if (typeof lucide !== "undefined") lucide.createIcons();
          showSedeValidationModal("Ocurrió un error al procesar la solicitud.");
        });
    });
  }

  const container = document.getElementById("perfil-container");
  if (container && container.dataset.flashError) {
    try {
      const flashError = JSON.parse(container.dataset.flashError);
      if (flashError && typeof showSedeValidationModal === "function") {
        showSedeValidationModal(flashError);
      }
    } catch (e) {
      console.error("Error parsing flash error:", e);
    }
  }
});
