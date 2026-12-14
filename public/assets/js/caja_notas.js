(() => {
  'use strict';
  // Same live-search pattern as Pacientes, scoped to the shared notes view.
  const searchForm = document.getElementById('search-caja-notas-form');
  const searchInput = document.getElementById('search-caja-notas-input');
  const panel = document.getElementById('caja-notas-list-panel');
  if (searchForm && searchInput && panel) {
    let timer, request, sequence = 0;
    const action = document.getElementById('btn-accion-nota');
    const create = document.getElementById('btn-crear-nota');
    const edit = document.getElementById('btn-editar-nota');
    const remove = document.getElementById('btn-eliminar-nota');
    const deleteForm = document.getElementById('caja-notas-delete-form');
    const emit = document.getElementById('btn-emitir-nota');
    const pdf = document.getElementById('btn-pdf-nota');
    const emitForm = document.getElementById('caja-notas-emit-form');
    let emitUrl = null, pdfUrl = null, emitMode = null, emitting = false;
    let selectedUrl = null, selectedEdit = null, selectedDelete = null, deleting = false;
    const clearSelection = () => {
      panel.querySelectorAll('.paciente-item.selected').forEach(row => {
        row.classList.remove('selected'); row.setAttribute('aria-selected', 'false');
      });
      selectedUrl = selectedEdit = selectedDelete = null;
      if (action) action.disabled = true;
      if (edit) edit.disabled = true;
      if (remove) remove.disabled = true;
      emitUrl = pdfUrl = emitMode = null;
      if (emit) emit.disabled = true;
      if (pdf) pdf.disabled = true;
    };
    const selectRow = row => {
      clearSelection();
      if (!row?.dataset.url) return;
      row.classList.add('selected'); row.setAttribute('aria-selected', 'true');
      selectedUrl = row.dataset.url;
      if (action) action.disabled = false;
      selectedEdit = row.dataset.editUrl || null; selectedDelete = row.dataset.deleteUrl || null;
      if (edit) edit.disabled = !selectedEdit;
      if (remove) remove.disabled = !selectedDelete || deleting;
      emitUrl = row.dataset.emitUrl || null; pdfUrl = row.dataset.pdfUrl || null; emitMode = row.dataset.emitMode || null;
      if (emit) emit.disabled = !emitUrl || emitting;
      if (pdf) pdf.disabled = !pdfUrl;
    };
    create?.addEventListener('click', () => location.assign(create.dataset.url));
    action?.addEventListener('click', () => { if (selectedUrl && !action.disabled) location.assign(selectedUrl); });
    edit?.addEventListener('click', () => { if(selectedEdit && !edit.disabled) location.assign(selectedEdit); });
    emit?.addEventListener('click', () => {
      const url = emitUrl;
      if (!url || !emitForm || emitting || emit.disabled) return;
      window.PosRemove?.confirmDelete(() => {
        if (emitting || emitUrl !== url) return;
        emitting = true; emit.disabled = true; emitForm.action = url;
        const loading = document.getElementById('caja-notas-emit-loading');
        loading?.classList.add('is-visible');
        // Allow the shared processing overlay to paint before native POST/redirect.
        const submit = () => {
          try { emitForm.requestSubmit(); }
          catch (error) {
            loading?.classList.remove('is-visible');
            emitting = false; emit.disabled = !emitUrl;
            window.ClinicaValidation?.show('Validación', 'No se pudo iniciar la emisión.', null, 'error');
          }
        };
        if (loading && document.visibilityState === 'visible') requestAnimationFrame(() => requestAnimationFrame(submit));
        else submit();
      }, () => emitting || emitUrl !== url, {title:'¿Emitir nota?',description:'Se generará y firmará el XML de la nota.',note:'Envío al servicio Sandbox de SUNAT, sin validez tributaria.',label:'Confirmar emisión',cancel:'Cancelar'});
    });
    window.addEventListener('pageshow', event => {
      if (!event.persisted) return;
      document.getElementById('caja-notas-emit-loading')?.classList.remove('is-visible');
      emitting = false; clearSelection();
    });
    pdf?.addEventListener('click', () => {if(pdfUrl && !pdf.disabled) window.PosTicket.previewUrl(pdfUrl, pdf.dataset.previewTitle, 'a4');});
    remove?.addEventListener('click', () => {
      const url = selectedDelete;
      if(!url || remove.disabled || deleting || !deleteForm) return;
      window.PosRemove?.confirmDelete(() => {
        if(deleting || selectedDelete !== url) return;
        deleting = true; remove.disabled = true; deleteForm.action = url; deleteForm.requestSubmit();
      }, () => deleting || selectedDelete !== url, {
        title:'¿Eliminar nota?', description:'¿Desea eliminar la nota seleccionada?',
        note:'Esta acción no modifica el comprobante original ni los pagos registrados.', label:'Eliminar', cancel:'Cancelar'
      });
    });
    panel.addEventListener('keydown', event => {
      const row = event.target.closest('.paciente-item[data-url]');
      if (row && (event.key === 'Enter' || event.key === ' ')) { event.preventDefault(); selectRow(row); }
    });
    document.addEventListener('click', event => {
      const row = event.target.closest('.paciente-item[data-url]');
      if (row && panel.contains(row)) selectRow(row);
      else if (!event.target.closest('.pagination-controls, .search-form, #fp-remove-modal, button, a')) clearSelection();
    });

    const load = async (url) => {
      clearSelection();
      const current = ++sequence;
      request?.abort();
      request = new AbortController();
      panel.setAttribute('aria-busy', 'true');
      try {
        const response = await fetch(url, {signal: request.signal, credentials: 'same-origin', cache: 'no-store'});
        if (!response.ok) throw new Error('No se pudo realizar la búsqueda.');
        const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
        if (current !== sequence) return;
        const next = doc.getElementById('caja-notas-list-panel');
        const rows = next?.querySelector('#caja-notas-list');
        const footer = next?.querySelector('.table-footer-pagination');
        if (!rows || !footer) throw new Error('No se pudo actualizar el listado.');
        clearSelection();
        panel.querySelector('#caja-notas-list').innerHTML = rows.innerHTML;
        panel.querySelector('.table-footer-pagination').innerHTML = footer.innerHTML;
        window.lucide?.createIcons();
      } catch (error) {
        if (current === sequence && error.name !== 'AbortError') window.ClinicaValidation?.show('Validación', error.message, searchInput, 'error');
      } finally {
        if (current === sequence) panel.removeAttribute('aria-busy');
      }
    };
    const search = () => {
      clearTimeout(timer);
      const url = new URL(searchForm.action, location.href);
      url.search = new URLSearchParams(new FormData(searchForm)).toString();
      load(url);
    };
    searchForm.addEventListener('submit', event => { event.preventDefault(); search(); });
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      clearSelection();
      ++sequence;
      request?.abort();
      timer = setTimeout(search, 250);
    });
    panel.addEventListener('click', event => {
      const link = event.target.closest('.pagination-controls a.btn-page-link');
      if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      if (timer) clearTimeout(timer);
      const url = new URL(link.href);
      if ((url.searchParams.get('q') || '') !== searchInput.value.trim()) { search(); return; }
      load(url);
    });
  }
  // Local pagination of the original document, without changing the note form.
  const detailPanel = document.getElementById('caja-notas-detail-panel');
  if (detailPanel) {
    const items = Array.from(detailPanel.querySelectorAll('tbody [data-note-item]'));
    const prev = detailPanel.querySelector('[data-detail-prev]');
    const next = detailPanel.querySelector('[data-detail-next]');
    const info = detailPanel.querySelector('.pagination-info');
    const current = detailPanel.querySelector('.page-current');
    const pageSize = 10, total = items.length, pages = Math.max(1, Math.ceil(total / pageSize));
    let page = 1;
    const setButton = (button, disabled) => {
      button.disabled = disabled;
      button.classList.toggle('btn-page-disabled', disabled);
      button.classList.toggle('btn-page-link', !disabled);
    };
    const render = () => {
      const start = (page - 1) * pageSize;
      items.forEach((item, index) => { item.hidden = index < start || index >= start + pageSize; });
      info.textContent = `Mostrando ${total ? start + 1 : 0} a ${Math.min(start + pageSize, total)} de ${total}`;
      current.textContent = page;
      setButton(prev, page === 1);
      setButton(next, page === pages);
    };
    prev.addEventListener('click', () => { if (page > 1) { page--; render(); } });
    next.addEventListener('click', () => { if (page < pages) { page++; render(); } });
    render();
  }
  const form = document.getElementById('caja-notas-form');
  const flash = document.getElementById('caja-notas-feedback');
  if (flash) {
    const show = () => window.ClinicaValidation?.show(flash.dataset.title || (flash.dataset.tone === 'success' ? 'Registro guardado' : 'Validación'), flash.value.trim(), null, flash.dataset.tone);
    if (document.readyState === 'complete') show(); else window.addEventListener('load', show, {once:true});
  }
  if (!form) return;
  const button = form.querySelector('button[type="submit"]');
  let busy = false;
  form.addEventListener('submit', e => {
    if (busy || button.disabled) { e.preventDefault(); return; }
    const motive = form.elements.namedItem('motivo');
    const amount = form.elements.namedItem('importe');
    const reason = form.elements.namedItem('sustento');
    const fail = (message, field) => {
      e.preventDefault();
      window.ClinicaValidation?.show('Validación', message, field, 'error', () => {
        if (field === motive && window.jQuery && window.jQuery(field).data('select2')) window.jQuery(field).select2('open');
        else field?.focus();
      });
    };
    if (!motive.value || !motive.checkValidity()) { fail('Por favor, seleccione el motivo SUNAT.', motive); return; }
    if (!amount.value || !amount.checkValidity() || !/^\d{1,12}(?:\.\d{1,2})?$/.test(amount.value)) { fail('Por favor, ingrese un importe válido mayor a cero, con hasta dos decimales y dentro del límite permitido.', amount); return; }
    if (form.dataset.noteType === '07' && motive.value === '01' && Math.round(Number(amount.value)*100) !== Math.round(Number(amount.max)*100)) { fail('Para anular la operación, el importe debe ser igual al total original.', amount); return; }
    if (Array.from(reason.value.trim()).length < 5 || Array.from(reason.value.trim()).length > 250) { fail('Por favor, ingrese el sustento del motivo (de 5 a 250 caracteres).', reason); return; }
    busy = true; button.disabled = true;
    form.setAttribute('aria-busy','true');
  });
  window.addEventListener('pageshow', e => {
    if (!e.persisted || !busy) return;
    busy = false; button.disabled = false;
    form.removeAttribute('aria-busy');
  });
})();
