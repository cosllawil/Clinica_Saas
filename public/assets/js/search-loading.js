(() => {
  let overlay, active = null;
  window.ClinicaSearchLoading = {
    begin(title, signal) {
      if (signal?.aborted) return () => {};
      if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'diagnosticos-import-loading';
        overlay.setAttribute('role', 'status');
        overlay.setAttribute('aria-live', 'polite');
        overlay.innerHTML = '<div class="diagnosticos-import-loading__box"><span class="diagnosticos-import-loading__spinner" aria-hidden="true"></span><strong></strong><small>Estamos procesando la búsqueda, espera un momento.</small></div>';
        document.body.appendChild(overlay);
      }
      const token = {}; active = token;
      overlay.querySelector('strong').textContent = title;
      overlay.classList.add('is-visible');
      overlay.setAttribute('aria-busy', 'true');
      const close = () => {
        signal?.removeEventListener('abort', close);
        if (active !== token) return;
        active = null;
        overlay.classList.remove('is-visible');
        overlay.setAttribute('aria-busy', 'false');
      };
      signal?.addEventListener('abort', close, {once:true});
      return close;
    }
  };
})();
