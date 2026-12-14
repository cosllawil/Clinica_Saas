document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") lucide.createIcons();

  const btnEditar = document.getElementById("btn-editar-especialidad");
  const btnLimpiar = document.getElementById("btn-limpiar-especialidades");
  const filterForm = document.getElementById("filter-especialidades-form");
  if (!filterForm) return;
  const specialtySelect = filterForm.elements.especialidad_id;
  const codeInput = filterForm.elements.codigo;
  const $specialty = window.jQuery ? window.jQuery(specialtySelect) : null;
  if ($specialty && window.jQuery.fn.select2 && !$specialty.data('select2')) {
    $specialty.select2({theme: 'perfil-select', width: '100%', minimumResultsForSearch: 0, language: 'es'});
  }
  const searchForm = document.getElementById("search-especialidades-form");
  const searchInput = document.getElementById("search-especialidades-input");
  const panel = document.querySelector("#especialidades-container .paciente-panel");
  const especialidadesList = document.getElementById("especialidades-list");
  const csrfToken =
    document.querySelector('meta[name="csrf-token"]')?.content || "";
  let selectedId = null;
  let selectedUuid = null;
  let selectedEstado = "1";
  let searchTimer = null;
  let currentRequest = null;
  let appliedFilters = new URLSearchParams(
    filterForm ? new FormData(filterForm) : undefined,
  );

  const resetSelection = () => {
    selectedId = null;
    selectedUuid = null;
    selectedEstado = "1";
    especialidadesList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    if (btnEditar) btnEditar.setAttribute("disabled", "true");
    const currentBtnEstado =
      document.getElementById("btn-desactivar-especialidad") ||
      document.getElementById("btn-activar-especialidad");
    if (currentBtnEstado) {
      currentBtnEstado.id = "btn-desactivar-especialidad";
      currentBtnEstado.setAttribute("disabled", "true");
      currentBtnEstado.innerHTML =
        '<i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i> Desactivar Especialidad';
    }
    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const showValidation = (message, focusField = null) => {
    if (window.ClinicaValidation?.show) {
      window.ClinicaValidation.show(
        "Validación",
        message,
        focusField,
        "error",
        () => focusField?.focus?.(),
      );
      return;
    }
    console.error(message);
    focusField?.focus?.();
  };

  const setSearchLoading = (isLoading) => {
    if (!panel) return;
    panel.classList.toggle("opacity-70", !!isLoading);
    panel.classList.toggle("pointer-events-none", !!isLoading);
  };

  const updateEstadoButton = (estado) => {
    const currentBtnEstado =
      document.getElementById("btn-desactivar-especialidad") ||
      document.getElementById("btn-activar-especialidad");
    if (!currentBtnEstado) return;

    currentBtnEstado.removeAttribute("disabled");
    currentBtnEstado.dataset.estado = estado;

    if (estado === "0") {
      currentBtnEstado.id = "btn-activar-especialidad";
      currentBtnEstado.innerHTML =
        '<i data-lucide="check-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i> Activar Especialidad';
    } else {
      currentBtnEstado.id = "btn-desactivar-especialidad";
      currentBtnEstado.innerHTML =
        '<i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i> Desactivar Especialidad';
    }

    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const buildSearchUrl = (page = 1) => {
    const params = new URLSearchParams(appliedFilters);
    const quickSearch = searchInput?.value.trim() || "";
    if (quickSearch) params.set("search", quickSearch);
    else params.delete("search");
    params.set("page", String(page));
    [...params.keys()].forEach((key) => {
      const value = params.get(key);
      if (value == null || value === "") params.delete(key);
    });
    const url = new URL(
      filterForm?.action || "/Clinica_Saas/especialidades",
      window.location.origin,
    );
    url.search = params.toString();
    return url.toString();
  };

  const updateResultsFromHtml = (html) => {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, "text/html");
    const newTableBody = doc.getElementById("especialidades-list");
    const newPagination = doc.querySelector(".table-footer-pagination");
    if (!newTableBody || !newPagination) {
      throw new Error("Respuesta inválida");
    }

    document
      .getElementById("especialidades-list")
      .replaceChildren(...newTableBody.childNodes);
    document
      .querySelector(".table-footer-pagination")
      ?.replaceChildren(...newPagination.childNodes);
    resetSelection();
    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const performSearch = async (page = 1, showLoading = false) => {
    clearTimeout(searchTimer);
    if (currentRequest) currentRequest.abort();
    const request = new AbortController();
    currentRequest = request;
    const closeLoading = showLoading ? (window.ClinicaSearchLoading?.begin("Buscando especialidades...", request.signal) || (() => {})) : (() => {});
    setSearchLoading(showLoading);
    panel?.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(buildSearchUrl(page), {
        signal: request.signal,
        headers: { "X-Requested-With": "XMLHttpRequest" },
        cache: "no-store",
      });
      if (!response.ok) throw new Error("Error de búsqueda");
      const html = await response.text();
      if (currentRequest !== request || request.signal.aborted) return;
      updateResultsFromHtml(html);
      closeLoading();
      if (showLoading && !especialidadesList.querySelector(".paciente-item")) showValidation("No se encontraron especialidades.", filterForm.querySelector("input"));
    } catch (error) {
      closeLoading();
      if (error.name !== "AbortError" && currentRequest === request) {
        console.error("Error en búsqueda AJAX:", error);
        showValidation("No se pudo actualizar la búsqueda. Intente nuevamente.");
      }
    } finally {
      closeLoading();
      if (currentRequest === request) { panel?.removeAttribute("aria-busy"); setSearchLoading(false); }
    }
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#especialidades-list .paciente-item");
    const editButton = event.target.closest("#btn-editar-especialidad");
    const estadoButton =
      event.target.closest("#btn-desactivar-especialidad") ||
      event.target.closest("#btn-activar-especialidad");

    if (row) {
      especialidadesList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      selectedId = row.dataset.id || null;
      selectedUuid = row.dataset.uuid || null;
      selectedEstado = row.dataset.estado || "1";
      if (btnEditar) btnEditar.disabled = false;
      updateEstadoButton(selectedEstado);
      return;
    }

    if (editButton && !editButton.hasAttribute("disabled") && selectedUuid) {
      window.location.href =
        "/Clinica_Saas/nueva-especialidad/editar?uuid=" +
        encodeURIComponent(selectedUuid);
    }

    if (estadoButton && !estadoButton.hasAttribute("disabled") && selectedId) {
      const isActivar = estadoButton.id === "btn-activar-especialidad";
      const modal = document.getElementById("desactivar-especialidad-modal");
      const modalContent = document.getElementById(
        "desactivar-especialidad-modal-content",
      );
      const btnCancel = document.getElementById(
        "btn-cancel-desactivar-especialidad",
      );
      const btnConfirm = document.getElementById(
        "btn-confirm-desactivar-especialidad",
      );

      if (!modal || !modalContent || !btnConfirm) return;

      const modalTitle = document.getElementById("modal-titulo");
      const modalText1 = document.getElementById("modal-mensaje");
      const modalText2 = document.getElementById("modal-submensaje");
      const modalNote = document.getElementById("modal-nota");
      const modalIconContainer = modalContent.querySelector(".rounded-full");

      if (isActivar) {
        if (modalTitle) modalTitle.textContent = "¿Activar Especialidad?";
        if (modalText1)
          modalText1.textContent =
            "Estás a punto de activar esta especialidad.";
        if (modalText2)
          modalText2.innerHTML =
            "Esta acción volverá a hacer visible la especialidad en los listados y permitirá nuevos registros.";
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
        btnConfirm.style.backgroundColor = "#059669";
        btnConfirm.innerHTML =
          '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Activar';
      } else {
        if (modalTitle) modalTitle.textContent = "¿Desactivar Especialidad?";
        if (modalText1)
          modalText1.textContent =
            "Estás a punto de desactivar esta especialidad.";
        if (modalText2)
          modalText2.innerHTML =
            "Esta acción ocultará la especialidad de los listados y ya no estará disponible para nuevos registros.";
        if (modalNote)
          modalNote.textContent =
            "Nota: Podrás reactivarla en cualquier momento si tienes los permisos necesarios.";
        if (modalIconContainer) {
          modalIconContainer.className =
            "flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
          modalIconContainer.style.borderColor = "rgba(239, 68, 68, 0.3)";
          modalIconContainer.style.backgroundColor = "rgba(239, 68, 68, 0.1)";
          modalIconContainer.style.color = "#ef4444";
          modalIconContainer.innerHTML =
            '<i data-lucide="ban" class="w-6 h-6"></i>';
        }
        btnConfirm.style.backgroundColor = "#d1242f";
        btnConfirm.innerHTML =
          '<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar';
      }

      if (typeof lucide !== "undefined") lucide.createIcons();

      modal.classList.remove("hidden");
      modal.classList.add("flex");

      setTimeout(() => {
        modal.classList.remove("opacity-0");
        modalContent.classList.remove("scale-95", "opacity-0");
        modalContent.classList.add("scale-100", "opacity-100");
      }, 10);

      btnCancel.onclick = () => {
        modal.classList.add("opacity-0");
        modalContent.classList.remove("scale-100", "opacity-100");
        modalContent.classList.add("scale-95", "opacity-0");
        setTimeout(() => {
          modal.classList.remove("flex");
          modal.classList.add("hidden");
        }, 300);
      };

      btnConfirm.onclick = () => {
        const urlParams = new URLSearchParams();
        urlParams.append("id_especialidad", selectedId);
        urlParams.append("nuevo_estado", isActivar ? "1" : "0");
        urlParams.append("_csrf", csrfToken);

        fetch("/Clinica_Saas/especialidades/toggle-estado", {
          method: "POST",
          body: urlParams,
        })
          .then((response) => response.json())
          .then((data) => {
            if (data.success) {
              window.location.reload();
            } else {
              showValidation(
                data.error ||
                  "No se pudo cambiar el estado de la especialidad.",
              );
            }
          })
          .catch((error) => {
            console.error("Error:", error);
            showValidation(
              "Ocurrió un error al cambiar el estado de la especialidad.",
            );
          });
      };
    }

    if (
      !row &&
      !editButton &&
      !estadoButton &&
      !event.target.closest("#desactivar-especialidad-modal") &&
      !event.target.closest(".pagination-controls") &&
      !event.target.closest("#filter-especialidades-form") &&
      !event.target.closest("#search-especialidades-form")
    ) {
      resetSelection();
    }
  });

  const readFilters = () => new URLSearchParams(new FormData(filterForm));
  const hasCriteria = filters => [...filters.values()].some(v => v.trim());
  const applyFilters = (validate = true) => {
    const next = readFilters();
    if (validate && !hasCriteria(next)) {
      showValidation("Por favor, ingresa al menos un criterio de búsqueda.", codeInput);
      return;
    }
    appliedFilters = next;
    searchInput.value = "";
    performSearch(1, hasCriteria(next));
  };
  codeInput.addEventListener("keydown", event => {
    if (event.key !== "Enter" || event.isComposing) return;
    event.preventDefault();
    if (event.repeat) return;
    if ($specialty?.data('select2')) $specialty.next('.select2').find('.select2-selection').trigger('focus');
    else specialtySelect.focus();
  });
  filterForm.addEventListener("submit", event => {
    event.preventDefault();
    applyFilters();
  });
  // Select2 emits change through jQuery; do not bind a second native listener.
  if ($specialty) $specialty.on('change.especialidadesFiltro', () => applyFilters(false));
  else specialtySelect.addEventListener('change', () => applyFilters(false));
  btnLimpiar?.addEventListener("click", () => {
    codeInput.value = "";
    specialtySelect.value = "";
    if ($specialty) $specialty.trigger('change.select2');
    applyFilters(false);
    codeInput.focus();
  });

  searchForm?.addEventListener("submit", (event) => {
    event.preventDefault();
    if ([...appliedFilters.values()].some(v => v.trim())) performSearch(1);
  });

  searchInput?.addEventListener("input", () => {
    if (![...appliedFilters.values()].some(v => v.trim())) return;
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => performSearch(), 300);
  });

  panel?.addEventListener("click", (event) => {
    const link = event.target.closest(".pagination-controls a");
    if (!link) return;
    event.preventDefault();
    const page = new URL(link.href).searchParams.get("page") || "1";
    performSearch(Number(page));
  });
});
