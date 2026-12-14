// Shared access-denial presentation. Do not change authorization rules.
(() => {
  try {
    if (localStorage.getItem('theme') === 'dark') {
      document.documentElement.classList.add('dark-mode');
      document.body.classList.add('dark-mode');
    }
  } catch (_) { /* Storage may be disabled. */ }
  const modal = document.getElementById('validation-modal');
  const title = document.getElementById('validation-modal-title');
  const message = document.getElementById('validation-modal-message');
  const close = document.getElementById('validation-modal-close');
  const icon = modal?.querySelector('.validation-modal__icon');
  if (!modal || !title || !message || !close || !icon) return;
  const errorIcon = icon.innerHTML;
  const menuSelector = '.dash-sidebar .submenu a, .dash-sidebar .dash-nav-link, #menu-farmacia-alertas a, #dropdown-user-profile a[href="/Clinica_Saas/perfil"]';
  let pending = false, previous = null, focused = null, afterClose = null, placement = null, actionButton = null, actionCallback = null, actionNotice = null;
  const deniedCodes = new Set([401, 402, 403, 404, 419, 429]);

  function showAccessAlert(heading, text, source, callback = null, tone = 'error', action = null) {
    previous = {title:title.textContent, message:message.innerHTML, icon:icon.innerHTML,
      iconStyle:icon.getAttribute('style'), buttonStyle:close.getAttribute('style'),
      classes:modal.className, closeText:close.innerHTML};
    focused = source || document.activeElement;
    const dialogs = [...document.querySelectorAll('dialog[open]')];
    const top = dialogs.at(-1);
    if (top && !top.contains(modal)) {
      placement = {parent:modal.parentNode, next:modal.nextSibling};
      top.append(modal);
    }
    afterClose = callback;
    title.textContent = heading;
    message.textContent = text;
    icon.innerHTML = tone === 'success' ? '<svg viewBox="0 0 24 24" focusable="false"><path d="M20 6 9 17l-5-5" /></svg>' : errorIcon;
    icon.removeAttribute('style');
    close.removeAttribute('style');
    modal.classList.remove('validation-modal--success','validation-modal--warning','validation-modal--error');
    if (tone === 'success') modal.classList.add('validation-modal--success');
    if (action) {
      modal.classList.add('validation-modal--choice');
      icon.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 3h.01"/></svg>';
      close.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg> Cancelar';
      actionButton = document.createElement('button');
      actionButton.type = 'button';
      actionButton.className = 'validation-modal__apply';
      actionButton.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>';
      actionButton.append(document.createTextNode(action.label));
      if (action.notice) {
        actionNotice = document.createElement('div');
        actionNotice.className = 'validation-modal__notice';
        actionNotice.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18h6m-5 4h4M9 15c0-2-3-3-3-7a6 6 0 0 1 12 0c0 4-3 5-3 7"/></svg>';
        const noticeText = document.createElement('span');
        noticeText.textContent = action.notice;
        actionNotice.append(noticeText);
        close.closest('.validation-modal__footer').before(actionNotice);
      }
      actionCallback = action.apply;
      close.after(actionButton);
    }
    modal.dataset.accessAlert = 'true';
    modal.classList.add('is-visible');
    close.focus();
  }
  function restoreStyle(el, style) {
    if (style === null) el.removeAttribute('style'); else el.setAttribute('style', style);
  }
  function dismiss(apply = false) {
    const chosen = apply ? actionCallback : null;
    actionButton?.remove(); actionButton = null; actionCallback = null;
    actionNotice?.remove(); actionNotice = null;
    delete modal.dataset.accessAlert;
    modal.classList.remove('is-visible');
    const callback = afterClose;
    afterClose = null;
    if (previous) {
      close.innerHTML = previous.closeText;
      title.textContent = previous.title;
      message.innerHTML = previous.message;
      icon.innerHTML = previous.icon;
      restoreStyle(icon, previous.iconStyle);
      restoreStyle(close, previous.buttonStyle);
      modal.className = previous.classes;
      modal.classList.remove('is-visible');
      previous = null;
    } else {
      title.textContent = 'Validación';
      message.textContent = '';
    }
    if (placement) { placement.parent.insertBefore(modal, placement.next); placement = null; }
    focused?.focus?.(); focused = null;
    if (callback) callback();
    if (chosen) chosen();
  }
  // Other read-only modules reuse the same validation component and close behavior.
  window.ClinicaValidation = {show(heading, text, source = null, tone = 'error', callback = null) {
    if (modal.classList.contains('is-visible')) return false;
    showAccessAlert(heading, text, source, callback, tone);
    return true;
  }, choose(heading, text, source, label, apply, notice = null) {
    if (modal.classList.contains('is-visible')) return false;
    showAccessAlert(heading,text,source,null,'warning',{label,apply,notice});
    return true;
  }, fiscalConflict(data, form) {
    const field=form?.querySelector('[name="afectacion_igv"]');
    if (!data || !field || !['10','20','30'].includes(data.codigo) || !Array.from(field.options).some(o=>o.value===data.codigo)) return false;
    const text=`Prestación: ${data.prestacion}\nCatálogo de referencia: ${data.catalogo}\nValor seleccionado: ${data.seleccionado}\nValor registrado: ${data.referencia}`;
    return this.choose('Inconsistencia tributaria',text,field,'Aplicar '+data.referencia,()=>{
      field.value=data.codigo;
      if (window.jQuery) window.jQuery(field).trigger('change');
      else field.dispatchEvent(new Event('change',{bubbles:true}));
    }, 'Selecciona '+data.referencia+' para mantener la consistencia tributaria.');
  }, notify(text, tone = 'error', updated = false, source = null) {
    return new Promise(resolve => {
      if (!this.show(tone === 'success' ? (updated ? 'Registro actualizado' : 'Registro guardado') : 'Validación', text, source, tone, resolve)) resolve(false);
    });
  }};
  // Capture only while this modal belongs to access control. Existing form
  // validation/success callbacks must not run on an access-denial confirmation.
  document.addEventListener('click', event => {
    if (modal.dataset.accessAlert === 'true' && actionButton?.contains(event.target)) {
      event.preventDefault(); event.stopImmediatePropagation(); dismiss(true); return;
    }
    if (modal.dataset.accessAlert === 'true' && (event.target === modal || close.contains(event.target))) {
      event.preventDefault(); event.stopImmediatePropagation(); dismiss(); return;
    }
  }, true);
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && modal.dataset.accessAlert === 'true') {
      event.preventDefault(); event.stopImmediatePropagation(); dismiss();
    }
  }, true);
  if (modal.dataset.accessAlert === 'true') close.focus();

  document.addEventListener('click', async event => {
    if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest?.(menuSelector);
    if (!link || link.closest('.elegir-sede-disabled-menu') || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;
    const raw = link.getAttribute('href');
    if (!raw) return;
    const url = new URL(raw, location.href);
    if (raw !== '#' && (url.origin !== location.origin || !url.pathname.startsWith('/Clinica_Saas/') || url.pathname === '/Clinica_Saas/logout')) return;
    event.preventDefault(); event.stopImmediatePropagation();
    if (pending || modal.classList.contains('is-visible')) return;
    if (raw === '#') {
      showAccessAlert('Módulo no disponible', 'Esta funcionalidad aún no está disponible.', link);
      return;
    }
    pending = true;
    try {
      // Use the real GET route and its existing guards, not a duplicated permission map.
      // The dashboard renderer returns 204 for a successful probe after those checks.
      const response = await fetch(url.href, {
        method:'GET', credentials:'same-origin', cache:'no-store', redirect:'manual',
        headers:{'X-Clinica-Navigation':'1'}
      });
      if (deniedCodes.has(response.status)) {
        let result = {};
        if ((response.headers.get('content-type') || '').includes('application/json')) {
          try { result = await response.json(); } catch (_) {}
        }
        const defaultTitle = response.status === 404 ? 'Página no disponible' : 'Acceso denegado';
        // Normal permission/sede denials only close the modal. Invalid sessions
        // and expired subscriptions may require navigation to a safe screen.
        const target = result.target;
        const safeTargets = ['/Clinica_Saas/', '/Clinica_Saas/logout', '/Clinica_Saas/suscripcion'];
        const mustLeave = [401,402,419].includes(response.status) && safeTargets.includes(target);
        showAccessAlert(result.title || defaultTitle, result.message || result.error || 'No tienes autorización para acceder a este módulo.', link,
          mustLeave ? () => location.assign(target) : null);
        return;
      }
      // A normal server redirect (e.g. selecting a branch) retains its behavior.
      if (response.ok || response.type === 'opaqueredirect' || (response.status >= 300 && response.status < 400)) {
        if (response.body) response.body.cancel().catch(() => {});
        location.assign(url.href);
        return;
      }
      showAccessAlert('No se pudo acceder', 'No se pudo abrir el módulo. Inténtalo nuevamente.', link);
    } catch (_) {
      showAccessAlert('Error de conexión', 'No se pudo verificar el acceso. Inténtalo nuevamente.', link);
    } finally { pending = false; }
  }, true);
})();
