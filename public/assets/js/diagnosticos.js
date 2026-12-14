document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();

  const input = document.getElementById("search-diagnosticos-input");
  const form = document.getElementById("search-diagnosticos-form");
  const edit = document.getElementById("btn-editar-diagnostico");
  const state = document.getElementById("btn-desactivar-diagnostico");
  const diagnosticosList = document.getElementById("diagnosticos-list");
  const importButton = document.getElementById("btn-importar-diagnostico");
  const importFile = document.getElementById("archivo-diagnosticos");
  const importAlert = document.querySelector(".mb-4.rounded-lg.px-4.py-3.text-sm");
  if (importAlert) {
    const modal = document.getElementById("validation-modal");
    const title = document.getElementById("validation-modal-title");
    const message = document.getElementById("validation-modal-message");
    const close = document.getElementById("validation-modal-close");
    importAlert.style.display = "none";
    if (modal && title && message && close) {
      title.textContent = "Importación";
      message.textContent = importAlert.textContent.trim();
      modal.classList.add("is-visible");
      close.onclick = () => modal.classList.remove("is-visible");
    }
  }
  let timer;
  let pending;
  let refreshResults = null;
  const filters = document.getElementById("filter-diagnosticos-form");
  const validation = (message, field = null) => window.ClinicaValidation.show("Validación", message, field, "error");
  let id_diagnostico = null;
  let uuid_diagnostico = null;
  let estado = "1";
  importButton?.addEventListener("click", () => importFile?.click());
  importFile?.addEventListener("change", () => {
    if (!importFile.files?.length) return;
    window.CatalogConfirm.importFile({file: importFile, button: importButton, form: document.getElementById("form-importar-diagnosticos"), loading: "diagnosticos-import-loading", noun: "diagnósticos"});
  });

  const reset = () => {
    id_diagnostico = null;
    uuid_diagnostico = null;
    estado = "1";
    diagnosticosList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    edit.disabled = true;
    state.disabled = true;
    state.id = "btn-desactivar-diagnostico";
    state.innerHTML =
      '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Diagnóstico';
    if (window.lucide) lucide.createIcons();
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#diagnosticos-list .paciente-item");
    if (row) {
      diagnosticosList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      id_diagnostico = row.dataset.id;
      uuid_diagnostico = row.dataset.uuid;
      estado = row.dataset.estado;
      edit.disabled = false;
      state.disabled = false;

      const activar = estado === "0";
      state.id = activar
        ? "btn-activar-diagnostico"
        : "btn-desactivar-diagnostico";
      state.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar Diagnóstico'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Diagnóstico';
      if (window.lucide) lucide.createIcons();
      return;
    }

    if (event.target.closest("#btn-editar-diagnostico") && uuid_diagnostico) {
      location.href =
        "/Clinica_Saas/nuevo-diagnostico/editar?uuid=" +
        encodeURIComponent(uuid_diagnostico);
    }

    const statusButton =
      event.target.closest("#btn-desactivar-diagnostico") ||
      event.target.closest("#btn-activar-diagnostico");
    if (statusButton && id_diagnostico) {
      const activar = estado === "0";
      const modal = document.getElementById("desactivar-diagnostico-modal");
      const content = document.getElementById(
        "desactivar-diagnostico-modal-content",
      );
      const confirm = document.getElementById(
        "btn-confirm-desactivar-diagnostico",
      );
      if (!modal || !content || !confirm) return;

      const descriptions = content.querySelectorAll(
        ".service-status-description",
      );
      const title = content.querySelector("h3");
      const note = content.querySelector(".service-status-note p");
      const icon = content.querySelector(".rounded-full");

      if (title)
        title.textContent = activar
          ? "¿Activar Diagnóstico?"
          : "¿Desactivar Diagnóstico?";
      if (descriptions[0])
        descriptions[0].textContent = activar
          ? "Estás a punto de activar este diagnóstico."
          : "Estás a punto de desactivar este diagnóstico.";
      if (descriptions[1])
        descriptions[1].textContent = activar
          ? "Esta acción volverá a hacer visible el diagnóstico en los listados y permitirá nuevos registros."
          : "Esta acción lo ocultará de los listados y no estará disponible para nuevos registros.";
      if (note)
        note.textContent = activar
          ? "Nota: Podrás desactivarlo nuevamente si lo necesitas."
          : "Nota: Podrás reactivarlo en cualquier momento.";

      if (icon) {
        icon.removeAttribute("style");
        icon.className =
          "service-status-icon service-status-icon--" +
          (activar ? "success" : "danger") +
          " flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
        icon.innerHTML = activar
          ? '<i data-lucide="check-circle" class="w-6 h-6"></i>'
          : '<i data-lucide="ban" class="w-6 h-6"></i>';
      }

      confirm.style.backgroundColor = activar ? "#059669" : "#d1242f";
      confirm.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar';

      modal.classList.remove("hidden");
      modal.classList.add("flex");
      setTimeout(() => {
        modal.classList.remove("opacity-0");
        content.classList.remove("scale-95", "opacity-0");
      }, 10);

      if (window.lucide) lucide.createIcons();
      confirm.onclick = () => {
        fetch("/Clinica_Saas/diagnosticos/toggle-estado", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-Requested-With": "XMLHttpRequest",
          },
          body: new URLSearchParams({
            id_diagnostico: id_diagnostico,
            nuevo_estado: activar ? "1" : "0",
          }),
        })
          .then((response) => response.json())
          .then((data) =>
            {
            if (!data.success) return validation(data.error || "No se pudo actualizar");
            modal.classList.add("hidden");
            modal.classList.remove("flex");
            if (refreshResults) refreshResults();
          },
          );
      };
    }

    if (
      !row &&
      !event.target.closest("#btn-editar-diagnostico") &&
      !statusButton &&
      !event.target.closest("#desactivar-diagnostico-modal")
    ) {
      reset();
    }
  });

  document
    .getElementById("btn-cancel-desactivar-diagnostico")
    ?.addEventListener("click", () => {
      const modal = document.getElementById("desactivar-diagnostico-modal");
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    });

  if (input && form && filters) {
    const fields = [...filters.querySelectorAll('input[name="codigo"], input[name="descripcion"]')];
    const footer = document.querySelector('#diagnosticos-container .table-footer-pagination');
    let applied = new URLSearchParams(location.search);
    let currentPage = Number(applied.get('page')) || 1;
    const hasCriteria = () => ['codigo', 'descripcion'].some(key => (applied.get(key) || '').trim());
    const loadResults = async (page = 1, focus = null, notifyEmpty = false) => {
      clearTimeout(timer);
      pending?.abort();
      const request = new AbortController();
      pending = request;
      reset();
      diagnosticosList.style.pointerEvents = 'none';
      diagnosticosList.setAttribute('aria-busy', 'true');
      const url = new URL(filters.action, location.href);
      for (const key of ['codigo', 'descripcion']) if (applied.get(key)) url.searchParams.set(key, applied.get(key));
      if (hasCriteria() && input.value.trim()) url.searchParams.set('search', input.value.trim());
      if (hasCriteria() && page > 1) url.searchParams.set('page', String(page));
      const closeLoading = notifyEmpty ? window.ClinicaSearchLoading.begin('Buscando diagnósticos...', request.signal) : () => {};
      try {
        const response = await fetch(url, { signal: request.signal, cache: 'no-store', headers: {'X-Requested-With': 'XMLHttpRequest'} });
        if (!response.ok) throw new Error('No se pudo cargar el listado.');
        const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
        const rows = doc.getElementById('diagnosticos-list');
        const nextFooter = doc.querySelector('#diagnosticos-container .table-footer-pagination');
        if (!rows || !nextFooter || !footer) throw new Error('Listado no disponible.');
        if (pending !== request || request.signal.aborted) return;
        diagnosticosList.innerHTML = rows.innerHTML;
        footer.innerHTML = nextFooter.innerHTML;
        currentPage = Number(footer.querySelector('.page-current')?.textContent.trim()) || 1;
        
        reset();
        if (focus) focus.focus();
        closeLoading();
        if (notifyEmpty && hasCriteria() && !rows.querySelector('.paciente-item')) {
          validation('No se encontraron diagnósticos.', fields[0]);
        }
      } catch (error) {
        closeLoading();
        if (error.name !== 'AbortError' && pending === request) {
          // Do not navigate away or leave stale results selectable after an error.
          diagnosticosList.replaceChildren();
          footer.replaceChildren();
          validation('No se pudo cargar el listado. Vuelve a presionar Buscar.', fields[0]);
        }
      } finally {
        closeLoading();
        if (pending === request) {
          pending = null;
          diagnosticosList.style.pointerEvents = '';
          diagnosticosList.removeAttribute('aria-busy');
        }
      }
    };
    refreshResults = () => loadResults(currentPage);
    filters.addEventListener('keydown', event => {
      if (event.key !== 'Enter' || event.isComposing || !fields.includes(event.target)) return;
      event.preventDefault();
      if (!event.repeat) (fields[fields.indexOf(event.target) + 1] || filters.querySelector('button[type="submit"]')).focus();
    });
    filters.addEventListener('submit', event => {
      event.preventDefault();
      fields.forEach(field => { field.value = field.value.trim(); });
      if (!fields.some(field => field.value)) {
        validation('Por favor, ingresa al menos un criterio de búsqueda.', fields[0]);
        return;
      }
      applied = new URLSearchParams(new FormData(filters));
      input.value = '';
      
      loadResults(1, null, true);
    });
    document.getElementById('btn-limpiar-diagnosticos')?.addEventListener('click', () => {
      fields.forEach(field => { field.value = ''; });
      applied = new URLSearchParams();
      input.value = '';
      
      loadResults(1, fields[0]);
    });
    footer?.addEventListener('click', event => {
      const link = event.target.closest('a[data-page]');
      if (!link) return;
      event.preventDefault();
      if (hasCriteria()) loadResults(Number(link.dataset.page) || 1);
    });
    form.addEventListener('submit', event => { event.preventDefault(); filters.querySelector('button[type="submit"]').focus(); });
    input.addEventListener('input', () => {
      if (!hasCriteria()) return;
      clearTimeout(timer);
      pending?.abort();
      reset();
      diagnosticosList.style.pointerEvents = 'none';
      timer = setTimeout(() => loadResults(), 250);
    });
  }
});
