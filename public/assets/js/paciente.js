document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  let selectedUuid = null;
  let selectedId = null;

  // One AJAX flow for advanced filters, quick search and pagination.
  const filterForm = document.getElementById("filter-pacientes-form");
  const searchForm = document.getElementById("search-pacientes-form");
  const searchInput = document.getElementById("search-pacientes-input");
  if (filterForm && searchForm && searchInput) {
    let appliedFilters = new URLSearchParams(new FormData(filterForm));
    const hasCriteria = () => [...appliedFilters.values()].some((value) => value.trim() !== "");
    let timer;
    let request;
    const panel = document.querySelector(".paciente-panel");
    const normalize = (field) => {
      if (field.name === "dni") {
        field.value = field.value.replace(/\D/g, "");
        field.value = field.value.slice(0, 8);
      } else {
        field.value = field.value.replace(/[^\p{L}\p{M}\s']/gu, "").toUpperCase();
      }
    };
    filterForm.addEventListener("input", (event) => {
      if (event.target instanceof HTMLInputElement && !event.isComposing) normalize(event.target);
    });
    filterForm.addEventListener("compositionend", (event) => {
      if (event.target instanceof HTMLInputElement) normalize(event.target);
    });
    const searchLoading = document.getElementById("pacientes-search-loading");
    const setSearchLoading = (visible) => {
      searchLoading?.classList.toggle("is-visible", visible);
      searchLoading?.setAttribute("aria-hidden", String(!visible));
    };
    const performSearch = async (page = 1, showLoading = false) => {
      clearTimeout(timer);
      if (request) request.abort();
      const current = new AbortController();
      request = current;
      const params = new URLSearchParams(appliedFilters);
      params.set("search", searchInput.value.trim());
      params.set("page", String(page));
      for (const [key, value] of [...params]) if (!value) params.delete(key);
      const url = new URL(filterForm.action, window.location.href);
      url.search = params.toString();
      panel.setAttribute("aria-busy", "true");
      setSearchLoading(showLoading);
      try {
        const response = await fetch(url, { signal: current.signal, headers: { "X-Requested-With": "XMLHttpRequest" }, cache: "no-store" });
        if (!response.ok) throw new Error("Error de búsqueda");
        const doc = new DOMParser().parseFromString(await response.text(), "text/html");
        const tbody = doc.getElementById("pacientes-list");
        const pagination = doc.querySelector(".table-footer-pagination");
        if (!tbody || !pagination) throw new Error("Respuesta inválida");
        if (current.signal.aborted) return;
        const hasResults = tbody.querySelector(".paciente-item") !== null;
        document.getElementById("pacientes-list").replaceChildren(...tbody.childNodes);
        panel.querySelector(".table-footer-pagination").replaceChildren(...pagination.childNodes);
        selectedUuid = null;
        selectedId = null;
        ["btn-editar-historia", "btn-ficha-afiliacion"].forEach((id) => {
          document.getElementById(id)?.setAttribute("disabled", "true");
        });
        if (typeof lucide !== "undefined") lucide.createIcons();
        if (showLoading && hasCriteria() && !hasResults) {
          setSearchLoading(false);
          window.ClinicaValidation.show('Validación', 'No se encontraron pacientes.', filterForm.querySelector('input'), 'error');
        }
      } catch (error) {
        if (error.name !== "AbortError" && request === current) {
          setSearchLoading(false);
          showPacienteValidationModal("No se pudo actualizar la búsqueda. Intente nuevamente.");
        }
      } finally {
        if (request === current) {
          panel.removeAttribute("aria-busy");
          setSearchLoading(false);
        }
      }
    };
    // Enter navigates the filters; only the Buscar button submits them.
    filterForm.addEventListener("keydown", (event) => {
      if (event.key !== "Enter" || event.isComposing || event.defaultPrevented) return;
      if (!(event.target instanceof HTMLInputElement)) return;
      const fields = [...filterForm.querySelectorAll('input:not([type="hidden"]):not(:disabled)')]
        .filter((field) => field.tabIndex >= 0 && field.getClientRects().length > 0);
      const index = fields.indexOf(event.target);
      if (index === -1) return;
      event.preventDefault();
      if (event.repeat) return;
      const next = fields[index + 1] || filterForm.querySelector('button[type="submit"]');
      next?.focus();
    });
    filterForm.addEventListener("submit", (event) => {
      event.preventDefault();
      filterForm.querySelectorAll("input").forEach(normalize);
      const nextFilters = new URLSearchParams(new FormData(filterForm));
      if (![...nextFilters.values()].some((value) => value.trim() !== "")) {
        showPacienteValidationModal("Por favor, ingresa al menos un criterio de búsqueda.", "error", filterForm.querySelector("input"));
        return;
      }
      appliedFilters = nextFilters;
      performSearch(1, true);
    });
    document.getElementById("btn-limpiar-pacientes").addEventListener("click", () => {
      filterForm.querySelectorAll("input").forEach((field) => { field.value = ""; });
      searchInput.value = "";
      appliedFilters = new URLSearchParams();
      performSearch();
    });
    searchForm.addEventListener("submit", (event) => {
      event.preventDefault();
      if (hasCriteria()) performSearch();
    });
    searchInput.addEventListener("input", () => {
      if (!hasCriteria()) return;
      clearTimeout(timer);
      if (request) request.abort();
      timer = setTimeout(() => performSearch(), 250);
    });
    panel.addEventListener("click", (event) => {
      const link = event.target.closest(".pagination-controls a");
      if (!link) return;
      event.preventDefault();
      performSearch(new URL(link.href).searchParams.get("page") || 1);
    });
  }

  document.addEventListener("click", (e) => {
    const row = e.target.closest(".paciente-item");
    const btnEditar = document.getElementById("btn-editar-historia");
    const btnFicha = document.getElementById("btn-ficha-afiliacion");

    const btnEditarClicked = e.target.closest("#btn-editar-historia");
    const btnFichaClicked = e.target.closest("#btn-ficha-afiliacion");

    if (row) {
      const rows = document.querySelectorAll(".paciente-item");
      rows.forEach((r) => r.classList.remove("selected"));
      row.classList.add("selected");
      selectedUuid = row.getAttribute("data-uuid");
      selectedId = row.getAttribute("data-id");

      if (btnEditar) btnEditar.removeAttribute("disabled");
      if (btnFicha) btnFicha.removeAttribute("disabled");
    } else if (btnEditarClicked && !btnEditarClicked.hasAttribute("disabled")) {
      if (selectedUuid) {
        window.location.href =
          "/Clinica_Saas/historia/editar?uuid=" +
          encodeURIComponent(selectedUuid);
      } else if (selectedId) {
        window.location.href =
          "/Clinica_Saas/historia/editar?id=" + encodeURIComponent(selectedId);
      }
    } else if (btnFichaClicked && !btnFichaClicked.hasAttribute("disabled")) {
      if (selectedUuid || selectedId) {
        openFichaModal(selectedUuid, selectedId);
      }
    } else {
      const isPagination = e.target.closest(".pagination-controls");
      const isSearch = e.target.closest(".search-form, #filter-pacientes-form");
      const isAction = e.target.closest("button") || e.target.closest("a");

      if (
        !isPagination &&
        !isSearch &&
        (!isAction ||
          isAction.id === "btn-editar-historia" ||
          isAction.id === "btn-ficha-afiliacion")
      ) {
        const rows = document.querySelectorAll(".paciente-item");
        rows.forEach((r) => r.classList.remove("selected"));
        selectedUuid = null;
        selectedId = null;

        if (btnEditar) btnEditar.setAttribute("disabled", "true");
        if (btnFicha) btnFicha.setAttribute("disabled", "true");
      }
    }
  });

  // Add event listeners for buttons that previously used onclick attributes
  const btnCrearHistoria = document.getElementById("btn-crear-historia");
  if (btnCrearHistoria) {
    btnCrearHistoria.addEventListener("click", () => {
      window.location.href = "/Clinica_Saas/historia";
    });
  }

  const btnPrintFicha = document.getElementById("btn-print-ficha");
  if (btnPrintFicha) {
    btnPrintFicha.addEventListener("click", () => {
      printFicha();
    });
  }

  const btnCloseFichaElements = document.querySelectorAll(".btn-close-ficha");
  btnCloseFichaElements.forEach((btn) => {
    btn.addEventListener("click", () => {
      closeFichaModal();
    });
  });

  // Check for flash error
  const container = document.getElementById("perfil-container");
  if (container && container.dataset.flashError) {
    const flashError = JSON.parse(container.dataset.flashError);
    if (flashError && typeof showPacienteValidationModal === "function") {
      showPacienteValidationModal(flashError);
    }
  }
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

  window.RecipePdfViewer.open(content, loading, document.getElementById("btn-print-ficha"), url + "&pdf=1", "Ficha de Afiliación", "afiliacion");
}

function closeFichaModal() {
  const modal = document.getElementById("ficha-modal");
  const content = document.getElementById("ficha-content-container");
  window.RecipePdfViewer.clear(content);
  content.replaceChildren();
  modal.classList.remove("opacity-100");
  modal.classList.add("opacity-0");
  setTimeout(() => {
    if (!modal.classList.contains("opacity-0")) return;
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }, 300);
}

function printFicha() {
  window.RecipePdfViewer.print(document.getElementById("ficha-content-container"));
}

function showPacienteValidationModal(msg, type = "error", focusField = null) {
  if (window.ClinicaValidation?.show(type === 'success' ? 'Registro guardado' : 'Validación', msg, focusField, type, () => { if(focusField) focusPacienteField(focusField); })) return;
  const modal = document.querySelector("#validation-modal");
  const message = document.querySelector("#validation-modal-message");
  const closeBtn = document.querySelector("#validation-modal-close");
  const iconDiv = document.querySelector(".validation-modal__icon");

  if (modal && message) {
    message.textContent = msg;

    if (type === "success") {
      if (iconDiv) {
        iconDiv.style.backgroundColor = "#dcfce7";
        iconDiv.style.color = "#16a34a";
        iconDiv.innerHTML =
          '<svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
      }
      if (closeBtn) closeBtn.style.backgroundColor = "#16a34a";
    } else {
      if (iconDiv) {
        iconDiv.style.backgroundColor = "";
        iconDiv.style.color = "";
        iconDiv.innerHTML =
          '<svg viewBox="0 0 24 24" focusable="false"><path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" /><path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" /></svg>';
      }
      if (closeBtn) closeBtn.style.backgroundColor = "";
    }

    modal.classList.add("is-visible");
    if (closeBtn) {
      closeBtn.onclick = () => {
        modal.classList.remove("is-visible");
        if (focusField) focusPacienteField(focusField);
      };
      closeBtn.focus();
    }
  } else {
    console.error(msg);
    if (focusField) focusPacienteField(focusField);
  }
}

function focusPacienteField(field) {
  if (field.tagName === "SELECT" && typeof jQuery !== "undefined" && jQuery(field).data("select2")) {
    jQuery(field).next(".select2").find(".select2-selection").trigger("focus");
  } else field.focus();
}
