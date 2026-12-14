document.addEventListener("DOMContentLoaded", () => {
  const flashError = document.getElementById("medicos-container")?.dataset.flashError;
  if (flashError) window.ClinicaValidation.show("Validación", flashError);

  if (window.lucide) lucide.createIcons();

  const inputBusqueda = document.getElementById("search-medicos-input");
  const formBusqueda = document.getElementById("search-medicos-form");
  const btnEditar = document.getElementById("btn-editar-medico");
  const btnEstado = document.getElementById("btn-desactivar-medico");
  const medicosList = document.getElementById("medicos-list");

  const root = document.getElementById('medicos-container');
  const filters = document.getElementById('filter-medicos-form');
  const clear = document.getElementById('btn-limpiar-medicos');
  if (!root || !filters || !clear || !inputBusqueda || !formBusqueda) return;
  let applied = new URLSearchParams(new FormData(filters));
  const hasCriteria = () => [...applied.values()].some(v => v.trim() !== '');
  let timer = null, request = null;
  const icons = () => window.lucide?.createIcons();
  const validation = (message, field = null) => window.ClinicaValidation.show('Validación', message, field, 'error');
  let selectedId = null;
  let selectedUuid = null;
  let selectedEstado = "1";

  const resetSelection = () => {
    selectedId = null;
    selectedUuid = null;
    selectedEstado = "1";
    medicosList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    btnEditar.disabled = true;
    btnEstado.disabled = true;
    btnEstado.id = "btn-desactivar-medico";
    btnEstado.innerHTML =
      '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Médico';
    if (window.lucide) lucide.createIcons();
  };

  const selectMedico = (row) => {
    medicosList.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    row.classList.add("selected");
    row.setAttribute("aria-selected", "true");
    selectedId = row.dataset.id;
    selectedUuid = row.dataset.uuid;
    selectedEstado = row.dataset.estado;

    btnEditar.disabled = false;
    btnEstado.disabled = false;

    const isActivar = selectedEstado === "0";
    btnEstado.id = isActivar ? "btn-activar-medico" : "btn-desactivar-medico";
    btnEstado.innerHTML = isActivar
      ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar Médico'
      : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Médico';

    if (window.lucide) lucide.createIcons();
  };

  medicosList?.addEventListener("click", (event) => {
    const row = event.target.closest(".paciente-item");
    if (row && medicosList.contains(row) && !request && !timer) {
      selectMedico(row);
    }
  });

  document.addEventListener("click", (e) => {
    if (e.target.closest("#btn-editar-medico") && selectedUuid) {
      window.location.href =
        "/Clinica_Saas/editar-medico/editar?uuid=" +
        encodeURIComponent(selectedUuid);
      return;
    }

    if (
      (e.target.closest("#btn-desactivar-medico") ||
        e.target.closest("#btn-activar-medico")) &&
      selectedId
    ) {
      const isActivar = selectedEstado === "0";
      const modal = document.getElementById("desactivar-medico-modal");
      const modalContent = document.getElementById(
        "desactivar-medico-modal-content",
      );
      const btnConfirm = document.getElementById(
        "btn-confirm-desactivar-medico",
      );

      modal.classList.remove("hidden");
      modal.classList.add("flex");
      setTimeout(() => {
        modal.classList.remove("opacity-0");
        modalContent.classList.remove("scale-95", "opacity-0");
      }, 10);

      const iconContainer = modalContent.querySelector(".rounded-full");
      if (iconContainer) {
        iconContainer.style.borderColor = isActivar ? "#a7f3d0" : "#fecaca";
        iconContainer.style.backgroundColor = isActivar ? "#ecfdf5" : "#fef2f2";
        iconContainer.style.color = isActivar ? "#059669" : "#ef4444";
        iconContainer.innerHTML = isActivar
          ? '<i data-lucide="check-circle" class="w-6 h-6"></i>'
          : '<i data-lucide="ban" class="w-6 h-6"></i>';
      }

      const title = modalContent.querySelector("h3");
      const p1 = modalContent.querySelectorAll("p")[0];
      const p2 = modalContent.querySelectorAll("p")[1];

      if (title)
        title.textContent = isActivar
          ? "¿Activar Médico?"
          : "¿Desactivar Médico?";
      if (p1)
        p1.textContent = isActivar
          ? "Estás a punto de reactivar este médico."
          : "Estás a punto de desactivar este médico.";
      if (p2)
        p2.textContent = isActivar
          ? "Este médico volverá a aparecer en los listados y podrá ser asignado a citas."
          : "Esta acción lo ocultará de los listados y no estará disponible para nuevos registros.";

      btnConfirm.style.backgroundColor = isActivar ? "#059669" : "#d1242f";
      btnConfirm.innerHTML = isActivar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar';

      if (window.lucide) lucide.createIcons();

      btnConfirm.onclick = () => {
        fetch("/Clinica_Saas/medicos/toggle-estado", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams({
            id: selectedId,
            nuevo_estado: isActivar ? "1" : "0",
          }),
        })
          .then((r) => r.json())
          .then((data) => {
            if (data.success) {
              document.getElementById('btn-cancel-desactivar-medico')?.click();
              refresh(searchUrl());
            } else {
              window.ClinicaValidation.show("Validación", 
                data.error || "No se pudo actualizar el estado del médico.",
              );
            }
          })
          .catch((err) => {
            window.ClinicaValidation.show("Validación", "Error de conexión.");
          });
      };
      return;
    }

    const clickedInsideRecord = e.target.closest(
      "#medicos-list .paciente-item",
    );
    const clickedInsideStatusModal = e.target.closest(
      "#desactivar-medico-modal",
    );
    if (!clickedInsideRecord && !clickedInsideStatusModal) {
      resetSelection();
    }
  });

  document
    .getElementById("btn-cancel-desactivar-medico")
    ?.addEventListener("click", () => {
      const modal = document.getElementById("desactivar-medico-modal");
      const modalContent = document.getElementById(
        "desactivar-medico-modal-content",
      );
      if (modal && modalContent) {
        modal.classList.add("opacity-0");
        modalContent.classList.add("scale-95", "opacity-0");
        setTimeout(() => {
          modal.classList.add("hidden");
          modal.classList.remove("flex");
        }, 300);
      }
    });

  const refresh = async (url, notifyEmpty = false) => {
    request?.abort(); request = new AbortController();
    const current = request;
    resetSelection();
    const panel = root.querySelector('.paciente-panel');
    panel.setAttribute('aria-busy','true');
    const closeLoading = notifyEmpty ? window.ClinicaSearchLoading?.begin('Buscando médicos...', current.signal) || (() => {}) : () => {};
    try {
      const response = await fetch(url, {signal:current.signal, cache:'no-store', credentials:'same-origin'});
      if (!response.ok) throw Error('HTTP');
      const doc = new DOMParser().parseFromString(await response.text(),'text/html');
      const list = doc.getElementById('medicos-list');
      const footer = doc.querySelector('#medicos-container .table-footer-pagination');
      if (request !== current) return;
      if (!list || !footer) throw Error('Respuesta inválida');
      const found = !!list.querySelector('tr.paciente-item[data-id]');
      root.querySelector('#medicos-list').replaceChildren(...list.childNodes);
      root.querySelector('.table-footer-pagination').replaceWith(footer);
      resetSelection(); icons(); closeLoading();
      if (notifyEmpty && !found) validation('No se encontraron médicos.', filters.querySelector('input'));
    } catch (err) {
      closeLoading();
      if (err.name !== 'AbortError' && request === current) validation('No se pudo realizar la búsqueda de médicos.', filters.querySelector('input'));
    } finally {
      closeLoading();
      if (request === current) { request = null; panel.removeAttribute('aria-busy'); }
    }
  };
  const searchUrl = () => {
    const url = new URL(formBusqueda.action, location.href);
    url.search = applied.toString();
    if (hasCriteria() && inputBusqueda.value.trim()) url.searchParams.set('search', inputBusqueda.value.trim());
    return url.href;
  };
  const normalize = field => {
    field.value = field.name === 'dni' ? field.value.replace(/\D/g,'').slice(0,8) : field.value.replace(/[^\p{L}\p{M}\s']/gu,'').toUpperCase();
  };
  filters.addEventListener('input', e => { if (e.target instanceof HTMLInputElement && !e.isComposing) normalize(e.target); });
  filters.addEventListener('compositionend', e => { if (e.target instanceof HTMLInputElement) normalize(e.target); });
  filters.addEventListener('keydown', e => {
    if (e.key !== 'Enter' || e.isComposing || !(e.target instanceof HTMLInputElement)) return;
    e.preventDefault(); if (e.repeat) return;
    const fields = [...filters.querySelectorAll('input:not(:disabled)')];
    (fields[fields.indexOf(e.target)+1] || filters.querySelector('button[type="submit"]'))?.focus();
  });
  filters.addEventListener('submit', e => {
    e.preventDefault();
    filters.querySelectorAll('input').forEach(normalize);
    const next = new URLSearchParams(new FormData(filters));
    if (![...next.values()].some(v => v.trim() !== '')) { validation('Por favor, ingresa al menos un criterio de búsqueda.', filters.querySelector('input')); return; }
    clearTimeout(timer); timer=null; applied=next; inputBusqueda.value=''; 
    refresh(searchUrl(), true);
  });
  clear.addEventListener('click', () => {
    clearTimeout(timer); timer=null; filters.querySelectorAll('input').forEach(f => f.value='');
    applied=new URLSearchParams(); inputBusqueda.value=''; 
    refresh(searchUrl()); filters.querySelector('input')?.focus();
  });
  root.addEventListener('click', event => {
    const page = event.target.closest('.table-footer-pagination .btn-page-link');
    if (page) { event.preventDefault(); clearTimeout(timer); timer=null; refresh(page.href); }
  });
  formBusqueda.addEventListener('submit', event => event.preventDefault());
  inputBusqueda.addEventListener('input', () => {
    if (!hasCriteria()) return;
    clearTimeout(timer); request?.abort(); resetSelection();
    timer=setTimeout(()=>{timer=null;refresh(searchUrl());},250);
  });
});
