/* Catálogo de ubigeos compartido por Historia Clínica y Citas. */
(function ($) {
  'use strict';
  const instances = new WeakMap();
  const normalize = value => String(value ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim().toUpperCase();
  function bind(dept, prov, dist) {
    if (instances.has(dept)) return instances.get(dept);
    let version = 0;
    const refresh = el => $(el).trigger('change.select2');
    const reset = el => { el.replaceChildren(new Option('Seleccione...', '')); refresh(el); };
    const select = (el, value) => {
      const text = normalize(value);
      const match = [...el.options].find(o => o.value && (o.value === String(value) || normalize(o.text) === text));
      el.value = match?.value || ''; refresh(el);
    };
    async function load(el, route, param, value, token) {
      if (!value) return false;
      try {
        const rows = await $.ajax({url: '/Clinica_Saas/api/' + route, method: 'POST', data: {[param]: value}, dataType: 'json'});
        if (token !== version) return false;
        if (!Array.isArray(rows)) throw new Error('Catálogo de ubigeos inválido.');
        rows.forEach(item => el.add(new Option(item.nombre, item.id)));
        refresh(el); return true;
      } catch (error) { if (token !== version) return false; throw error; }
    }
    async function provinces(token, p, d) {
      reset(prov); reset(dist);
      if (!await load(prov, 'get-provincias', 'departamento_id', dept.value, token)) return;
      select(prov, p);
      if (await load(dist, 'get-distritos', 'provincia_id', prov.value, token)) select(dist, d);
    }
    $(dept).on('change.cliniUbigeo', () => provinces(++version).catch(console.error));
    $(prov).on('change.cliniUbigeo', () => { const token = ++version; reset(dist); load(dist, 'get-distritos', 'provincia_id', prov.value, token).catch(console.error); });
    const api = {
      clear() { ++version; select(dept, ''); reset(prov); reset(dist); },
      async fill(d, p, di) { const token = ++version; select(dept, d); await provinces(token, p, di); }
    };
    instances.set(dept, api); return api;
  }
  window.CliniUbigeo = {bind};
})(window.jQuery);
