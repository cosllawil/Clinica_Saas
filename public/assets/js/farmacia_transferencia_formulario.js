document.addEventListener('DOMContentLoaded', () => {
    'use strict';
    const form = document.getElementById('form-transferencia') || document.getElementById('form-ajuste');
    if (!form) return;
    const baja = form.dataset.mode === 'bajas';
    const physical = form.dataset.mode === 'fisico';
    const adjustment = form.id === 'form-ajuste';
    const destino = adjustment ? form.elements.tipo : form.elements.destino;
    const cantidad = form.elements.cantidad;
    const motivo = form.elements.motivo;
    const save = form.querySelector('button[type="submit"]');
    let busy = false;
    let saved = false;
    motivo.addEventListener('input', () => {
        const start = motivo.selectionStart, end = motivo.selectionEnd;
        const original = motivo.value;
        const upper = original.toLocaleUpperCase('es-PE');
        if (original !== upper) {
            motivo.value = upper;
            motivo.setSelectionRange(original.slice(0, start).toLocaleUpperCase('es-PE').length, original.slice(0, end).toLocaleUpperCase('es-PE').length);
        }
    });
    if (window.lucide) lucide.createIcons();
    if (!physical && window.jQuery && jQuery.fn.select2 && !jQuery(destino).hasClass('select2-hidden-accessible')) {
        jQuery(destino).select2({theme: 'perfil-select', width: '100%'});
    }
    const modal = document.getElementById('validation-modal');
    const title = document.getElementById('validation-modal-title');
    const content = document.getElementById('validation-modal-message');
    const close = document.getElementById('validation-modal-close');
    const icon = modal.querySelector('.validation-modal__icon');
    const originalIcon = icon?.innerHTML;
    let pendingField = null;
    close.addEventListener('click', () => {
        if (saved) {
            location.replace(form.dataset.back);
            return;
        }
        modal.classList.remove('is-visible', 'validation-modal--success', 'validation-modal--error');
        const field = pendingField;
        pendingField = null;
        requestAnimationFrame(() => {
            if (field && field === destino && window.jQuery && jQuery(destino).hasClass('select2-hidden-accessible')) {
                jQuery(destino).next('.select2').find('.select2-selection').trigger('focus');
            } else (field || save).focus();
        });
    });
    const fail = (message, field = null) => {
        pendingField = field;
        modal.classList.remove('validation-modal--success');
        modal.classList.add('validation-modal--error');
        if (icon) icon.innerHTML = originalIcon;
        title.textContent = 'Validación';
        content.textContent = message;
        modal.classList.add('is-visible');
        close.focus();
    };
    if (physical) cantidad.addEventListener('input', () => {
        const value = cantidad.value.trim();
        form.elements.diferencia.value = /^\d{1,10}(?:\.\d{1,2})?$/.test(value) ? (Number(value)-Number(form.dataset.stock)).toFixed(2) : '';
    });
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (busy) return;
        const qty = cantidad.value.trim();
        const reason = motivo.value.trim().toLocaleUpperCase('es-PE');
        if (!physical && (adjustment ? !(baja?['VENCIMIENTO','DETERIORO','ROTURA','CONTAMINACION','RETIRO_SANITARIO','OTRO']:['AJUSTE_POSITIVO', 'AJUSTE_NEGATIVO']).includes(destino.value) : !destino.value)) return fail(adjustment ? (baja?'Seleccione el motivo de baja.':'Seleccione el tipo de ajuste.') : 'Seleccione almacén de destino.', destino);
        if (baja ? (!/^\d{1,10}(?:\.\d{1,2})?$/.test(qty)||Number(qty)<=0) : physical ? !/^\d{1,10}(?:\.\d{1,2})?$/.test(qty) : !/^[1-9][0-9]{0,9}$/.test(qty)) return fail(baja?'Ingrese una cantidad positiva con hasta dos decimales.':physical?'Ingrese una cantidad física válida (cero o mayor, hasta dos decimales).':'Ingrese una cantidad entera positiva.', cantidad);
        if (!physical && (baja || !adjustment || destino.value === 'AJUSTE_NEGATIVO') && Number(qty) > Number(form.dataset.stock)) return fail('La cantidad supera el stock disponible.', cantidad);
        if (!reason) return fail('Ingrese el motivo.', motivo);
        busy = true;
        save.disabled = true;
        try {
            const response = await fetch('/Clinica_Saas/api/farmacia-operaciones?mode=' + (form.dataset.mode || 'transferencias'), {
                method: 'POST', credentials: 'same-origin',
                headers: {'Content-Type': 'application/json', 'X-CSRF-Token': form.dataset.csrf},
                body: JSON.stringify({token: form.elements.token.value, ...(physical ? {stock_esperado:form.dataset.stock} : {[adjustment ? 'tipo' : 'destino']: destino.value}), ...(baja?{stock_esperado:form.dataset.stock}:{}), cantidad: qty, motivo: reason})
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || (adjustment ? 'No se pudo registrar el ajuste.' : 'No se pudo registrar la transferencia.'));
            saved = true;
            modal.classList.remove('validation-modal--error');
            modal.classList.add('validation-modal--success');
            if (icon) icon.innerHTML = '<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>';
            title.textContent = 'Registro guardado';
            content.textContent = baja ? 'Baja registrada correctamente.' : physical ? 'Conteo físico registrado correctamente.' : adjustment ? 'Ajuste registrado correctamente.' : 'Transferencia registrada correctamente.';
            modal.classList.add('is-visible');
            close.focus();
        } catch (e) {
            fail(e.message || 'Error de conexión.');
            busy = false;
            save.disabled = false;
        }
    });
});
