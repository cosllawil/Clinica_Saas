(() => {
  const init = () => {
    const list = document.querySelector("#insumos-container table tbody"),
      edit = document.getElementById("btn-editar-insumo"),
      state = document.getElementById("btn-desactivar-insumo");
    let selected = null,
      meta = null;
    if (!list || !edit || !state) return;
    document.getElementById('insumos-container')?.addEventListener('catalog:reset', () => {
      selected = null; meta = null;
      list.querySelectorAll('.paciente-item').forEach(row => { row.classList.remove('selected'); row.setAttribute('aria-selected', 'false'); });
      for (const button of [edit, state]) { button.disabled = true; button.style.removeProperty('opacity'); button.style.removeProperty('cursor'); }
      state.classList.remove('is-activate');
      state.innerHTML = '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Insumo';
    });
    list.addEventListener("click", (e) => {
      const row = e.target.closest(".paciente-item");
      if (!row) return;
      selected = row;
      meta = null;
      state.classList.toggle("is-activate", row.dataset.estado === "0");
      state.innerHTML = row.dataset.estado === "0" ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar Insumo' : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Insumo';
      window.lucide?.createIcons();
      list.querySelectorAll(".paciente-item").forEach((r) => {
        r.classList.remove("selected");
        r.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      edit.disabled = false;
      state.disabled = false;
      edit.removeAttribute("disabled");
      state.removeAttribute("disabled");
      edit.style.setProperty("opacity", "1", "important");
      state.style.setProperty("opacity", "1", "important");
      edit.style.setProperty("cursor", "pointer", "important");
      state.style.setProperty("cursor", "pointer", "important");
      const code = row.querySelector(".badge")?.textContent.trim() || "";
      fetch("/Clinica_Saas/insumos/meta?codigo=" + encodeURIComponent(code))
        .then((r) => r.json())
        .then((d) => {
          if (selected === row) meta = d;
        });
    });
    edit.addEventListener("click", () => {
      if (!selected || !selected.isConnected) return;
      const uuid = selected.dataset.uuid || meta?.uuid || "";
      const code = selected.querySelector(".badge")?.textContent.trim() || "";
      location.href =
        "/Clinica_Saas/nuevo-insumo/editar?" +
        (uuid
          ? "uuid=" + encodeURIComponent(uuid)
          : "codigo=" + encodeURIComponent(code));
    });

  };
  if (document.readyState === "loading")
    document.addEventListener("DOMContentLoaded", init);
  else init();
})();
