(() => {
    const root = document.querySelector('.hc-module, [data-payment-detail]');
    if (!root) return;
    const fileNotice = root.querySelector('[data-hc-file-notice]');
    if (fileNotice) {
        const showFileNotice = () => {
            const tone = fileNotice.dataset.tone;
            const message = fileNotice.dataset.message;
            const title = tone === 'success'
                ? (message === 'Documento eliminado correctamente.' ? 'Documento eliminado' : 'Registro guardado')
                : 'Validación';
            window.ClinicaValidation.show(title, message, null, tone);
            fileNotice.remove();
        };
        // The shared alert script is loaded later in the dashboard layout.
        if (document.readyState === 'complete') showFileNotice();
        else window.addEventListener('load', showFileNotice, { once: true });
    }
    const panel = root.querySelector('#hc-list-panel');
    const button = root.querySelector('#btn-ver-historia-clinica');
    const form = panel?.querySelector('.hc-search');
    const input = form?.querySelector('input[name="search"]');
    const tbody = panel?.querySelector('tbody');
    const filters = root.querySelector('#filter-hc-form');
    if (panel && button && input && tbody && filters) {
        let applied = new URLSearchParams(new FormData(filters));
        const hasCriteria = () => [...applied.values()].some(value => value.trim() !== '');
        const normalize = field => {
            field.value = field.name === 'dni' ? field.value.replace(/\D/g,'').slice(0,8) : field.value.replace(/[^\p{L}\p{M}\s']/gu,'').toUpperCase();
        };
        const validation = (message, field = null) => window.ClinicaValidation.show('Validación', message, field, 'error');
        filters.addEventListener('input', e => { if (e.target instanceof HTMLInputElement && !e.isComposing) normalize(e.target); });
        filters.addEventListener('compositionend', e => { if (e.target instanceof HTMLInputElement) normalize(e.target); });
        filters.addEventListener('keydown', e => {
            if (e.key !== 'Enter' || e.isComposing || !(e.target instanceof HTMLInputElement)) return;
            e.preventDefault();
            if (e.repeat) return;
            const fields = [...filters.querySelectorAll('input:not(:disabled)')];
            (fields[fields.indexOf(e.target)+1] || filters.querySelector('button[type="submit"]'))?.focus();
        });
        let selected = null, pending = null, timer = null;
        const reset = () => {
            selected = null;
            button.disabled = true;
            tbody.querySelectorAll('[data-hc-uuid]').forEach(row => {
                row.classList.remove('selected');
                row.setAttribute('aria-selected', 'false');
            });
        };
        const select = row => {
            if (!row || pending || timer) return;
            reset();
            selected = row;
            row.classList.add('selected');
            row.setAttribute('aria-selected', 'true');
            button.disabled = false;
        };
        tbody.addEventListener('click', e => select(e.target.closest('[data-hc-uuid]')));
        tbody.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                const row = e.target.closest('[data-hc-uuid]');
                if (row) { e.preventDefault(); select(row); }
            }
        });
        button.addEventListener('click', () => {
            if (!selected?.isConnected || button.disabled) return;
            const url = new URL(form.action, location.href);
            url.searchParams.set('paciente', selected.dataset.hcUuid);
            location.assign(url.href);
        });
        const load = async (url, notifyEmpty = false) => {
            pending?.abort();
            const request = new AbortController();
            pending = request;
            reset();
            tbody.style.opacity = '.4';
            panel.setAttribute('aria-busy', 'true');
            const closeLoading = notifyEmpty ? window.ClinicaSearchLoading.begin('Buscando historias clínicas...', request.signal) : () => {};
            try {
                const response = await fetch(url, {signal: request.signal, cache: 'no-store'});
                if (!response.ok) throw new Error('No se pudo cargar el listado');
                const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                const rows = doc.querySelector('#hc-list-body');
                const footer = doc.querySelector('#hc-list-panel .table-footer-pagination');
                if (!rows || !footer) throw new Error('Listado no disponible');
                if (pending !== request) return;
                tbody.innerHTML = rows.innerHTML;
                panel.querySelector('.table-footer-pagination').innerHTML = footer.innerHTML;
                history.replaceState(null, '', url);
                closeLoading();
                if (notifyEmpty && hasCriteria() && !rows.querySelector('[data-hc-uuid]')) {
                    validation('No se encontraron historias clínicas.', filters.querySelector('input'));
                }
            } catch (error) {
                closeLoading();
                if (error.name !== 'AbortError' && pending === request) {
                    // A failed request must not leave results from a different filter selectable.
                    location.assign(url);
                }
            } finally {
                closeLoading();
                if (pending === request) {
                    pending = null;
                    tbody.style.opacity = '';
                    panel.removeAttribute('aria-busy');
                }
            }
        };
        const searchUrl = () => {
            const url = new URL(form.action, location.href);
            url.search = applied.toString();
            if (hasCriteria() && input.value.trim()) url.searchParams.set('search', input.value.trim());
            return url.href;
        };
        filters.addEventListener('submit', e => {
            e.preventDefault();
            filters.querySelectorAll('input').forEach(normalize);
            const next = new URLSearchParams(new FormData(filters));
            if (![...next.values()].some(value => value.trim() !== '')) {
                validation('Por favor, ingresa al menos un criterio de búsqueda.', filters.querySelector('input'));
                return;
            }
            clearTimeout(timer); timer = null; applied = next;
            input.value = ''; 
            load(searchUrl(), true);
        });
        root.querySelector('#btn-limpiar-hc').addEventListener('click', () => {
            clearTimeout(timer); timer = null;
            filters.querySelectorAll('input').forEach(field => { field.value = ''; });
            applied = new URLSearchParams(); input.value = ''; 
            load(searchUrl()); filters.querySelector('input')?.focus();
        });
        form.addEventListener('submit', e => { e.preventDefault(); });
        input.addEventListener('input', () => {
            if (!hasCriteria()) return;
            clearTimeout(timer); pending?.abort(); reset();
            timer = setTimeout(() => { timer = null; load(searchUrl()); }, 250);
        });
        panel.addEventListener('click', e => {
            const link = e.target.closest('.table-footer-pagination a.btn-page-link');
            if (!link) return;
            e.preventDefault(); e.stopPropagation();
            if (timer) { clearTimeout(timer); timer = null; load(searchUrl()); return; }
            load(link.href);
        });
        document.addEventListener('click', e => {
            if (!e.target.closest('#hc-list-panel .table-container') && !button.contains(e.target)) reset();
        });
        window.addEventListener('pageshow', reset);
    }
    root.querySelectorAll('.hc-patient-photo').forEach(img => {
        const fallback = () => { img.hidden = true; };
        img.addEventListener('error', fallback);
        if (img.complete && !img.naturalWidth) fallback();
    });
    const actions = root.querySelector('.hc-attention-actions');
    if (actions) {
        const section = actions.closest('.hc-section');
        const view = actions.querySelector('[data-hc-view]');
        const print = actions.querySelector('[data-hc-print]');
        let selected = null;
        const resetAttention = () => {
            selected = null;
            view.disabled = print.disabled = true;
            section.querySelectorAll('[data-hc-account]').forEach(row => {
                row.classList.remove('selected'); row.setAttribute('aria-selected','false');
            });
        };
        const choose = row => {
            if (!row || row.hidden) return;
            resetAttention(); selected = row; row.classList.add('selected'); row.setAttribute('aria-selected','true');
            view.disabled = false; print.disabled = row.dataset.hcState !== 'FINALIZADA';
        };
        section.addEventListener('click', e => choose(e.target.closest('[data-hc-account]')));
        section.addEventListener('keydown', e => {
            const row = e.target.closest('[data-hc-account]');
            if (row && ['Enter',' '].includes(e.key)) { e.preventDefault(); choose(row); }
        });
        document.addEventListener('click', e => {
            if (!actions.contains(e.target) && !e.target.closest('[data-hc-account]')) resetAttention();
        });
        section.querySelector('[data-hc-filter]')?.addEventListener('input',resetAttention);
        section.querySelector('[data-hc-filter]')?.form?.addEventListener('submit',resetAttention);
        window.addEventListener('pageshow',resetAttention);
        const target = pdf => {
            const url = new URL(location.href); url.search = '';
            url.searchParams.set('paciente',actions.dataset.patient);
            url.searchParams.set('atencion',selected.dataset.hcAccount);
            if(pdf) url.searchParams.set('formato','pdf'); return url.href;
        };
        view.addEventListener('click',()=>{if(selected && !view.disabled) location.assign(target(false));});
        print.addEventListener('click',()=>{if(selected && !print.disabled) window.open(target(true),'_blank','noopener,noreferrer');});
    }
    root.querySelectorAll('.hc-section, [data-payment-table]').forEach(section => {
        const footer = section.querySelector('[data-hc-pagination]');
        if (!footer) return;
        const records = [...section.querySelectorAll('[data-hc-record]')];
        const prev = footer.querySelector('[data-hc-prev]');
        const next = footer.querySelector('[data-hc-next]');
        const search = section.querySelector('[data-hc-filter]');
        const empty = section.querySelector('[data-hc-empty]');
        const emptyMessage = empty?.querySelector('[data-hc-empty-message]');
        const originalMessage = emptyMessage?.textContent;
        const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
        const indexed = records.map(row => ({row, text: normalize(row.textContent)}));
        const limit = 10;
        let page = 1, pages = 1;
        const render = () => {
            const terms = normalize(search?.value || '').split(/\s+/).filter(Boolean);
            const matching = indexed.filter(item => terms.every(term => item.text.includes(term)));
            const total = matching.length;
            pages = Math.max(1, Math.ceil(total / limit));
            page = Math.min(page, pages);
            const visible = new Set(matching.slice((page-1)*limit, page*limit).map(item => item.row));
            records.forEach(row => { row.hidden = !visible.has(row); });
            if (empty) empty.hidden = total !== 0;
            if (emptyMessage) emptyMessage.textContent = records.length && terms.length ? 'No se encontraron registros.' : originalMessage;
            footer.querySelector('.pagination-info').textContent = `Mostrando ${total ? (page-1)*limit+1 : 0} a ${Math.min(page*limit,total)} de ${total}`;
            footer.querySelector('.page-current').textContent = page;
            [[prev,page===1],[next,page===pages]].forEach(([btn,disabled]) => {
                btn.disabled = disabled;
                btn.classList.toggle('btn-page-disabled',disabled);
                btn.classList.toggle('btn-page-link',!disabled);
            });
        };
        search?.addEventListener('input', () => { page = 1; render(); });
        search?.form?.addEventListener('submit', e => { e.preventDefault(); page = 1; render(); });
        prev.addEventListener('click', () => { if(page>1){page--;render();} });
        next.addEventListener('click', () => { if(page<pages){page++;render();} });
        render();
    });
    if (root.hasAttribute('data-payment-detail')) return;
    const tabs = [...root.querySelectorAll('[data-hc-tab]')];
    const activate = (tab, focus = false) => {
        tabs.forEach(item => {
            const active = item === tab;
            item.setAttribute('aria-selected', String(active));
            item.tabIndex = active ? 0 : -1;
            document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
        });
        if (focus) tab.focus();
    };
    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => activate(tab));
        tab.addEventListener('keydown', e => {
            const next = {ArrowRight:(i+1)%tabs.length,ArrowLeft:(i+tabs.length-1)%tabs.length,Home:0,End:tabs.length-1}[e.key];
            if (next !== undefined) { e.preventDefault(); activate(tabs[next],true); }
        });
    });
    const tabName = new URLSearchParams(location.search).get('tab');
    const requested = tabs.find(tab => tab.textContent.trim() === tabName);
    if (requested) activate(requested);
    root.querySelectorAll('[data-hc-dialog]').forEach(button => button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.hcDialog);
        if (!dialog || dialog.open) return;
        dialog.showModal();
        if (window.jQuery && typeof window.jQuery.fn.select2 === 'function') {
            window.jQuery(dialog).find('select:not(.select2-hidden-accessible)').each(function () {
                window.jQuery(this).select2({theme:'perfil-select',width:'100%',dropdownParent:window.jQuery(dialog)});
            });
        }
    }));
    root.querySelectorAll('.hc-select-field').forEach((field, index) => {
        const select = field.querySelector('select');
        const label = field.querySelector('label');
        label.id = `hc-file-label-${index}`;
        select.setAttribute('aria-labelledby', label.id);
        label.removeAttribute('for');
    });
    const documentForm = root.querySelector('#hc-dialog-documento form');
    const showDocumentValidation = (message, field) => {
        const modal = document.getElementById('validation-modal');
        const close = document.getElementById('validation-modal-close');
        const owner = documentForm.closest('dialog');
        const marker = document.createComment('validation-modal-home');
        modal.before(marker);
        owner.append(modal); // Native dialog top layer: reuse the original alert inside it.
        document.getElementById('validation-modal-title').textContent = 'Validación';
        document.getElementById('validation-modal-message').textContent = message;
        modal.classList.add('is-visible');
        const dismiss = () => {
            modal.classList.remove('is-visible');
            marker.replaceWith(modal);
            close.removeEventListener('click', dismiss);
            owner.removeEventListener('cancel', cancel);
            if (field.tagName === 'SELECT' && window.jQuery) {
                window.jQuery(field).data('select2')?.$selection?.trigger('focus');
            } else {
                field.focus();
            }
        };
        const cancel = event => { event.preventDefault(); dismiss(); };
        close.addEventListener('click', dismiss);
        owner.addEventListener('cancel', cancel);
        close.focus();
    };
    documentForm?.addEventListener('submit', event => {
        const type = documentForm.elements.tipo;
        const input = documentForm.elements.archivo;
        const file = input.files[0];
        let error;
        if (!type.value.trim()) error = ['Por favor, selecciona el campo Tipo de documento.', type];
        else if (!file) error = ['Por favor, selecciona el campo Archivo.', input];
        else if (file.size > 20 * 1024 * 1024) error = ['El archivo supera los 20 MB.', input];
        else if (!/\.(pdf|jpe?g|png)$/i.test(file.name) || (file.type && !['application/pdf','image/jpeg','image/png'].includes(file.type))) error = ['Selecciona un archivo PDF, JPG o PNG.', input];
        if (error) { event.preventDefault(); showDocumentValidation(...error); }
    });
    root.querySelectorAll('.hc-upload-input').forEach(input => input.addEventListener('change', () => {
        const file = input.files[0];
        input.setCustomValidity(file && file.size > 20 * 1024 * 1024 ? 'El archivo supera los 20 MB.' : '');
        input.closest('.hc-upload-zone').querySelector('[data-hc-file-name]').textContent = file ? file.name : 'Selecciona un archivo';
        if (input.form !== documentForm && file && !input.checkValidity()) input.reportValidity();
    }));
    root.querySelectorAll('[data-hc-dialog-close]').forEach(button => button.addEventListener('click', () => button.closest('dialog')?.close()));
    // Acciones de Documentos: selección única, vencimiento y permisos del servidor.
    const docActions = root.querySelector('[data-hc-doc-action="ver"]')?.closest('.hc-file-actions');
    if (docActions) {
        const section = docActions.closest('.hc-section');
        const rows = [...section.querySelectorAll('[data-hc-document]')];
        const view = docActions.querySelector('[data-hc-doc-action="ver"]');
        const download = docActions.querySelector('[data-hc-doc-action="descargar"]');
        const remove = docActions.querySelector('[data-hc-doc-action="eliminar"]');
        const dialog = section.querySelector('#hc-delete-document');
        const start = performance.now();
        let selected = null, timer = null;
        const remaining = row => Number(row.dataset.hcDeleteSeconds) * 1000 - (performance.now() - start);
        const reset = () => {
            clearTimeout(timer); selected = null;
            rows.forEach(row => { row.classList.remove('selected'); row.setAttribute('aria-selected','false'); });
            view.disabled = download.disabled = remove.disabled = true;
            delete view.dataset.hcPreview;
            remove.title = '';
        };
        const update = () => {
            clearTimeout(timer);
            const left = selected ? remaining(selected) : 0;
            remove.disabled = !dialog || left <= 0;
            remove.title = remove.disabled ? 'Plazo vencido o sin permiso de eliminación' : '';
            if (dialog) dialog.querySelector('[type="submit"]').disabled = remove.disabled;
            if (!remove.disabled) timer = setTimeout(update, Math.min(left + 10, 60000));
        };
        const choose = row => {
            if (!row || row.hidden) return;
            reset(); selected = row; row.classList.add('selected'); row.setAttribute('aria-selected','true');
            view.disabled = download.disabled = false;
            view.dataset.hcPreview = row.dataset.hcDocumentUrl;
            update();
        };
        section.addEventListener('click', e => choose(e.target.closest('[data-hc-document]')));
        section.addEventListener('keydown', e => {
            const row = e.target.closest('[data-hc-document]');
            if (row && ['Enter',' '].includes(e.key)) { e.preventDefault(); choose(row); }
        });
        document.addEventListener('click', e => {
            if (!docActions.contains(e.target) && !dialog?.contains(e.target) && !e.target.closest('[data-hc-document]')) reset();
        });
        section.querySelector('[data-hc-filter]')?.addEventListener('input', reset);
        section.querySelector('[data-hc-filter]')?.form?.addEventListener('submit', reset);
        section.querySelector('[data-hc-pagination]')?.addEventListener('click', reset);
        root.querySelectorAll('[data-hc-tab]').forEach(tab => tab.addEventListener('click', reset));
        window.addEventListener('pageshow', reset);
        download.addEventListener('click', () => {
            if (!selected || download.disabled) return;
            const url = new URL(selected.dataset.hcDocumentUrl, location.href);
            url.searchParams.set('descargar','1'); location.assign(url.href);
        });
        remove.addEventListener('click', () => {
            update(); if (!selected || remove.disabled || !dialog) return;
            dialog.querySelector('[name="documento_id"]').value = selected.dataset.hcDocument;
            dialog.querySelector('[data-hc-delete-name]').textContent = selected.dataset.hcDocumentName;
            dialog.showModal();
            dialog.querySelector('[data-hc-dialog-close]').focus();
        });
        dialog?.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
        dialog?.querySelector('form').addEventListener('submit', e => {
            update(); if (remove.disabled || !selected) { e.preventDefault(); dialog.close(); reset(); }
        });
        reset();
    }
    // Visor único de documentos e imágenes, con el diseño de Ficha de Afiliación.
    const preview = document.getElementById('hc-preview-modal');
    if (preview) {
        const content = document.getElementById('hc-preview-content');
        const loading = document.getElementById('hc-preview-loading');
        const download = document.getElementById('hc-preview-download');
        let request = null, objectUrl = null, trigger = null, previousOverflow = '';
        const release = () => {
            request?.abort(); request = null;
            content.replaceChildren();
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        };
        const closePreview = () => {
            if (preview.classList.contains('hidden')) return;
            release();
            preview.classList.add('hidden', 'opacity-0');
            preview.classList.remove('flex');
            document.body.style.overflow = previousOverflow;
            trigger?.focus(); trigger = null;
        };
        root.addEventListener('click', async event => {
            const button = event.target.closest('[data-hc-preview]');
            if (!button) return;
            release(); trigger = button;
            const url = new URL(button.dataset.hcPreview, location.href);
            if (url.origin !== location.origin) return;
            const attachment = new URL(url); attachment.searchParams.set('descargar','1');
            download.href = attachment.href;
            previousOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            preview.classList.remove('hidden', 'opacity-0'); preview.classList.add('flex');
            loading.classList.remove('hidden');
            preview.querySelector('.hc-preview-close').focus();
            const current = new AbortController(); request = current;
            try {
                const response = await fetch(url.href, {credentials:'same-origin', signal:current.signal, cache:'no-store'});
                if (!response.ok) throw new Error('Archivo no disponible');
                const blob = await response.blob();
                if (request !== current) return;
                if (!['application/pdf','image/jpeg','image/png'].includes(blob.type)) throw new Error('Formato no disponible');
                objectUrl = URL.createObjectURL(blob);
                const viewer = document.createElement(blob.type === 'application/pdf' ? 'iframe' : 'img');
                if (viewer.tagName === 'IFRAME') viewer.title = 'Documento PDF';
                else viewer.alt = 'Documento adjunto';
                viewer.src = objectUrl; content.append(viewer);
            } catch (error) {
                if (request !== current || error.name === 'AbortError') return;
                const message = document.createElement('p'); message.className = 'hc-preview-error';
                message.textContent = 'No se pudo visualizar el archivo. Intenta descargarlo.'; content.append(message);
            } finally { if (request === current) loading.classList.add('hidden'); }
        });
        preview.querySelectorAll('.hc-preview-close').forEach(button => button.addEventListener('click', closePreview));
        preview.addEventListener('click', event => { if (event.target === preview) closePreview(); });
        document.addEventListener('keydown', event => {
            if (preview.classList.contains('hidden')) return;
            if (event.key === 'Escape') { event.preventDefault(); closePreview(); }
            if (event.key === 'Tab') {
                const items = [...preview.querySelectorAll('button,a[href],iframe')];
                if (event.shiftKey && document.activeElement === items[0]) { event.preventDefault(); items.at(-1).focus(); }
                else if (!event.shiftKey && document.activeElement === items.at(-1)) { event.preventDefault(); items[0].focus(); }
            }
        });
    }
})();
