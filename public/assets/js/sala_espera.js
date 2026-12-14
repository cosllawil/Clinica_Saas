document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();
  const initSalaSelects = (attempt = 0) => {
    if (typeof jQuery !== "undefined" && $.fn.select2) {
      $(".sala-espera-filters select").each(function () {
        const select = $(this);
        if (select.hasClass("select2-hidden-accessible")) return;
        select.select2({
          theme: "perfil-select",
          width: "100%",
          minimumResultsForSearch: 0,
        });
      });
      return;
    }
    if (attempt < 20) setTimeout(() => initSalaSelects(attempt + 1), 100);
  };
  initSalaSelects();
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "",
    start = document.getElementById("sala-btn-iniciar"),
    back = document.getElementById("sala-btn-devolver");
  const searchForm = document.querySelector(".sala-espera-search");
  const searchInput = searchForm?.querySelector('input[name="search"]');
  const tableBody = document.querySelector(".sala-espera-table tbody");
  const tableRows = [...document.querySelectorAll(".sala-espera-table tbody .paciente-item")];
  let emptyRow = document.querySelector(".sala-espera-table tbody .empty-state-cell")?.closest("tr");
  const pagination = document.querySelector(".sala-espera-card .table-footer-pagination");
  const paginationInfo = pagination?.querySelector(".pagination-info");
  const paginationControls = pagination?.querySelector(".pagination-controls");
  const originalPaginationInfo = paginationInfo?.textContent || "";
  if (!emptyRow && tableBody) {
    emptyRow = document.createElement("tr");
    emptyRow.innerHTML = '<td colspan="5" class="empty-state-cell admission-empty"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" aria-hidden="true"><ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9"/><path d="M4 7C4 5.343 5.343 4 7 4h2.5c.828 0 1.621.328 2.207.914L13.293 6.5c.586.586 1.379.914 2.207.914H17A3 3 0 0 1 20 10.414V17a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7Z" fill="#e2e8f0"/><path d="M2.5 12.5C2.5 11.672 3.172 11 4 11h16c.828 0 1.5.672 1.5 1.5l-1.056 5.281A3 3 0 0 1 17.148 20.5H6.851a3 3 0 0 1-3.295-2.719L2.5 12.5Z" fill="#cbd5e1" stroke="#fff"/></svg><span class="empty-state-text">No hay citas programadas.</span></div></td>';
    emptyRow.style.display = tableRows.length === 0 ? "table-row" : "none";
    tableBody.appendChild(emptyRow);
  }
  searchForm?.addEventListener("submit", (event) => event.preventDefault());
  const filterForm = document.querySelector(".sala-espera-filters");
  const applyFilters = () => {
    if (!filterForm || !tableBody) return;
    const service = filterForm.querySelector('[name="servicio_id"]')?.value || "0";
    const doctor = filterForm.querySelector('[name="medico_id"]')?.value || "0";
    const status = filterForm.querySelector('[name="estado"]')?.value || "TODOS";
    let visible = 0;
    tableRows.forEach((row) => {
      const matches =
        (service === "0" || row.dataset.servicioId === service) &&
        (doctor === "0" || row.dataset.medicoId === doctor) &&
        (status === "TODOS" || status === "ACTIVOS" || row.dataset.estado === status);
      row.style.display = matches ? "" : "none";
      if (matches) visible += 1;
    });
    if (emptyRow) {
      emptyRow.style.display = visible === 0 ? "table-row" : "none";
      const message = emptyRow.querySelector(".empty-state-text");
      if (message) message.textContent = "No hay citas programadas.";
    }
    if (paginationInfo) paginationInfo.textContent = `Mostrando ${visible ? 1 : 0} a ${visible} de ${visible}`;
    if (paginationControls) {
      const filtered = service !== "0" || doctor !== "0" || (status !== "TODOS" && status !== "ACTIVOS");
      paginationControls.style.visibility = filtered ? "hidden" : "visible";
    }
  };

  if (typeof jQuery !== "undefined") {
    $(".sala-espera-filters select")
      .off("change.salaFilters")
      .on("change.salaFilters", applyFilters);
  } else {
    document.querySelectorAll(".sala-espera-filters select").forEach((select) => {
      select.addEventListener("change", applyFilters);
    });
  }
  searchInput?.addEventListener("input", () => {
    const term = searchInput.value.trim().toLocaleLowerCase();
    let visible = 0;
    tableRows.forEach((tableRow) => {
      const matches = !term || tableRow.textContent.toLocaleLowerCase().includes(term);
      tableRow.hidden = !matches;
      tableRow.style.display = matches ? "" : "none";
      if (matches) visible += 1;
    });
    if (emptyRow) {
      emptyRow.hidden = visible !== 0;
      emptyRow.style.display = visible === 0 ? "table-row" : "none";
      const message = emptyRow.querySelector(".empty-state-text");
      if (message) message.textContent = term ? "No se encontraron pacientes." : "No hay citas programadas.";
    }
    if (paginationInfo) {
      paginationInfo.textContent = term && visible === 0 ? "Mostrando 0 a 0 de 0" : originalPaginationInfo;
    }
  });
  let row = null;
  const sync = () => {
    const state = row?.querySelector(".sala-action")?.dataset.estado || "";
    if (start) start.disabled = !row || state !== "EN_ATENCION";
    if (back) back.disabled = !row || state !== "ABIERTA";
  };
  const clearSelection = () => {
    row?.classList.remove("selected");
    row = null;
    sync();
  };
  document.addEventListener("click", (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;
    if (target.closest(".sala-espera-table, .sala-espera-filters, .sala-espera-search, .select2-container, .sala-espera-actions button")) return;
    clearSelection();
  });
  document.querySelectorAll(".paciente-item").forEach((r) =>
    r.addEventListener("click", () => {
      row?.classList.remove("selected");
      row = r;
      row.classList.add("selected");
      sync();
    }),
  );
  const change = async (state, button) => {
    if (!row) return;
    const action = row.querySelector(".sala-action");
    if (!action) return;
    button.disabled = true;
    const body = new FormData();
    body.append("_csrf", csrf);
    body.append("id_atencion", action.dataset.id || "");
    body.append("estado", state);
    try {
      const response = await fetch("/Clinica_Saas/sala-espera/cambiar-estado", {
        method: "POST",
        body,
      });
      const data = await response.json();
      if (!data.success)
        throw new Error(data.message || "No se pudo actualizar la atención.");
      action.dataset.estado = state === "EN_ATENCION" ? "ABIERTA" : "EN_ATENCION";
      action.textContent = state === "EN_ATENCION" ? "Devolver" : "Iniciar";
      const badge = row.querySelector(".badge");
      if (badge) {
        badge.textContent = state === "EN_ATENCION" ? "En atención" : "En espera";
        badge.classList.toggle("badge-particular", state === "EN_ATENCION");
        badge.classList.toggle("badge-na", state !== "EN_ATENCION");
      }
      sync();
    } catch (error) {
      window.alert(error.message);
      sync();
    }
  };
  start?.addEventListener("click", () => change("EN_ATENCION", start));
  back?.addEventListener("click", () => change("ABIERTA", back));
});
