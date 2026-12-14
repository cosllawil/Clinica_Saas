(() => {
  'use strict';
  const original = document.querySelector('.rx-page');
  if (!original) return;
  const template = original.cloneNode(true);
  const maxRows = original.classList.contains("rx-electronic-a4") ? 15 : (original.classList.contains("rx-a5") ? 10 : Infinity);
  const rows = Array.from(template.querySelectorAll('.rx-meds tbody tr'), row => row.cloneNode(true));
  template.querySelector('.rx-meds tbody').replaceChildren();
  const measure = document.createElement('div');
  measure.className = 'rx-measure';
  measure.setAttribute('aria-hidden', 'true');

  function prepare(finalPage) {
    const page = template.cloneNode(true);
    const number = page.querySelector('.rx-pagination');
    number.hidden = false;
    number.textContent = 'Página 000 de 000';
    if (!finalPage) {
      const continuation = document.createElement('div');
      continuation.className = 'rx-continuation';
      continuation.textContent = 'Continúa en la siguiente página...';
      page.querySelector('.rx-bottom').replaceWith(continuation);
    }
    measure.append(page);
    return page;
  }

  function fits(page) {
    const number = page.querySelector('.rx-pagination');
    const end = number.hidden ? page.querySelector('.rx-bottom') : number;
    const bottom = end.getBoundingClientRect().bottom;
    const limit = page.getBoundingClientRect().bottom - parseFloat(getComputedStyle(page).paddingBottom);
    return bottom <= limit + 0.1;
  }

  function fill(page, start, end) {
    const tbody = page.querySelector('.rx-meds tbody');
    let next = start;
    while (next < end && next - start < maxRows) {
      const row = rows[next].cloneNode(true);
      tbody.append(row);
      if (!fits(page)) { row.remove(); break; }
      next++;
    }
    return next;
  }

  function updatePreviewScale() {
    const page = document.querySelector('body > .rx-page');
    if (!page) return;
    const bodyStyle = getComputedStyle(document.body);
    const available = document.documentElement.clientWidth - parseFloat(bodyStyle.paddingLeft) - parseFloat(bodyStyle.paddingRight);
    document.documentElement.style.setProperty('--rx-preview-zoom', String(Math.min(1, Math.max(0.1, available / page.offsetWidth))));
  }

  function paginate() {
    document.body.append(measure);
    const pages = [];
    let next = 0;
    try {
      do {
        // Primero comprobar si todo lo pendiente cabe con la firma y el aviso.
        const finalPage = prepare(true);
        if (next === 0) finalPage.querySelector('.rx-pagination').hidden = true;
        const finalEnd = fill(finalPage, next, rows.length);
        if (finalEnd === rows.length && fits(finalPage)) {
          pages.push(finalPage);
          break;
        }
        finalPage.remove();
        // Las páginas intermedias no reservan el espacio de la firma.
        // Dejar como mínimo un medicamento para la última página.
        const page = prepare(false);
        const end = fill(page, next, Math.max(next, rows.length - 1));
        if (end > next) {
          pages.push(page);
          next = end;
        } else {
          page.remove();
          // Caso excepcional: una sola fila (o los datos de cabecera) desborda
          // una hoja. Conservar el contenido íntegro, nunca recortarlo.
          const oversized = prepare(next === rows.length - 1 || rows.length === 0);
          if (next < rows.length) oversized.querySelector('.rx-meds tbody').append(rows[next++].cloneNode(true));
          oversized.classList.add('rx-oversize');
          pages.push(oversized);
        }
      } while (next < rows.length);
      pages.forEach((page, index) => {
        const number = page.querySelector('.rx-pagination');
        number.hidden = pages.length === 1;
        number.textContent = `Página ${index + 1} de ${pages.length}`;
      });
      document.body.querySelectorAll(':scope > .rx-page').forEach(page => page.remove());
      document.body.append(...pages);
    } finally {
      measure.remove();
    }
    updatePreviewScale();
  }

  // La geometría no cambia al imprimir; las imágenes institucionales y la firma
  // están incrustadas y se miden después de cargarse.
  if (document.readyState === 'complete') paginate();
  else window.addEventListener('load', paginate, { once:true });
  window.addEventListener('resize', updatePreviewScale);
})();
