document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();
  const input = document.getElementById("search-tarifas-input"),
    form = document.getElementById("search-tarifas-form"),
    edit = document.getElementById("btn-editar-tarifa"),
    state = document.getElementById("btn-desactivar-tarifa");
  if (!form) return;
  const filters = form.querySelectorAll('select');
  const tarifasList = document.getElementById("tarifas-list");
  let id = null,
    uuid = null,
    estado = "1";

  const reset = () => {
    id = null;
    uuid = null;
    estado = "1";
    tarifasList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    if (edit) edit.disabled = true;
    if (!state) return;
    state.disabled = true;
    state.id = "btn-desactivar-tarifa";
    state.innerHTML =
      '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Tarifa';
    if (window.lucide) lucide.createIcons();
  };

  // Consultar el listado existente, sin enviar el formulario desde el buscador.
  const footer = document.querySelector("#tarifas-container .table-footer-pagination");
  let timer, pending, sequence = 0;
  const load = async (page = 1) => {
    clearTimeout(timer);
    pending?.abort();
    const current = ++sequence;
    const controller = new AbortController();
    pending = controller;
    const url = new URL(form.action, location.href);
    for (const [key, value] of new FormData(form)) url.searchParams.set(key, value);
    if (input.value.trim()) url.searchParams.set("search", input.value.trim());
    if (page > 1) url.searchParams.set("page", String(page));
    reset();
    tarifasList.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(url, {signal: controller.signal, credentials: "same-origin"});
      if (!response.ok) throw new Error("No se pudo consultar el tarifario.");
      const doc = new DOMParser().parseFromString(await response.text(), "text/html");
      if (current !== sequence) return;
      const rows = doc.getElementById("tarifas-list");
      const pagination = doc.querySelector("#tarifas-container .table-footer-pagination");
      if (!rows || !pagination) throw new Error("No se pudo actualizar el listado de tarifas.");
      reset();
      tarifasList.innerHTML = rows.innerHTML;
      footer.innerHTML = pagination.innerHTML;
      // Actualizar solo la tabla; conservar intacta la URL del navegador.
    } catch (error) {
      if (current === sequence && error.name !== "AbortError") {
        window.ClinicaValidation?.show("Validación", error.message, input);
      }
    } finally {
      if (current === sequence) tarifasList.removeAttribute("aria-busy");
    }
  };
  if (input && tarifasList && footer) {
    input.addEventListener("input", () => {
      clearTimeout(timer);
      pending?.abort();
      ++sequence;
      reset();
      tarifasList.setAttribute("aria-busy", "true");
      timer = setTimeout(() => load(), 250);
    });
    form.addEventListener("submit", e => { e.preventDefault(); load(); });
    if (window.jQuery?.fn.select2) {
      window.jQuery(filters).on("change", () => load());
    } else {
      filters.forEach(filter => filter.addEventListener("change", () => load()));
    }
    footer.addEventListener("click", e => {
      const link = e.target.closest("a.btn-page-link");
      if (!link) return;
      e.preventDefault();
      load(Number(new URL(link.href).searchParams.get("page")) || 1);
    });
  }

  document.addEventListener("click", (e) => {
    const row = e.target.closest("#tarifas-list .paciente-item");
    if (row && tarifasList.getAttribute("aria-busy") === "true") return;
    if (row && edit && state) {
      tarifasList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      id = row.dataset.id;
      uuid = row.dataset.uuid;
      estado = row.dataset.estado;
      edit.disabled = false;
      state.disabled = false;
      const activar = estado === "0";
      state.id = activar ? "btn-activar-tarifa" : "btn-desactivar-tarifa";
      state.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar Tarifa'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Tarifa';
      if (window.lucide) lucide.createIcons();
      return;
    }

    if (e.target.closest("#btn-editar-tarifa") && uuid) {
      location.href =
        "/Clinica_Saas/nueva-tarifa/editar?uuid=" + encodeURIComponent(uuid);
    }

    if (
      (e.target.closest("#btn-desactivar-tarifa") ||
        e.target.closest("#btn-activar-tarifa")) &&
      uuid
    ) {
      const activar = estado === "0",
        m = document.getElementById("desactivar-tarifa-modal"),
        c = document.getElementById("desactivar-tarifa-modal-content"),
        confirm = document.getElementById("btn-confirm-desactivar-tarifa");
      if (!m || !c || !confirm) return;

      const descriptions = c.querySelectorAll(".tarifa-status-description");
      const title = c.querySelector("h3");
      const note = c.querySelector(".tarifa-status-note p");
      m.classList.add("opacity-0");
      c.classList.add("scale-95", "opacity-0");
      m.classList.remove("hidden");
      m.classList.add("flex");
      setTimeout(() => {
        m.classList.remove("opacity-0");
        c.classList.remove("scale-95", "opacity-0");
      }, 10);

      if (title)
        title.textContent = activar
          ? "¿Activar Tarifa?"
          : "¿Desactivar Tarifa?";
      if (descriptions[0])
        descriptions[0].textContent = activar
          ? "Estás a punto de activar esta tarifa."
          : "Estás a punto de desactivar esta tarifa.";
      if (descriptions[1])
        descriptions[1].textContent = activar
          ? "Esta tarifa volverá a estar disponible para nuevas operaciones."
          : "Esta tarifa dejará de estar disponible para nuevas operaciones.";
      if (note)
        note.textContent = activar
          ? "Nota: Podrás desactivarla nuevamente si lo necesitas."
          : "Nota: Podrás reactivarla en cualquier momento.";

      const icon = c.querySelector(".rounded-full");
      if (icon) {
        icon.removeAttribute("style");
        icon.className =
          "tarifa-status-icon tarifa-status-icon--" +
          (activar ? "success" : "danger") +
          " flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
        icon.innerHTML = activar
          ? '<i data-lucide="check-circle" class="w-6 h-6"></i>'
          : '<i data-lucide="ban" class="w-6 h-6"></i>';
      }
      confirm.classList.toggle("bg-[#059669]", activar);
      confirm.classList.toggle("bg-[#d1242f]", !activar);
      confirm.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar';
      if (window.lucide) lucide.createIcons();

      confirm.onclick = async () => {
        if (confirm.disabled) return;
        confirm.disabled = true;
        try {
          const response = await fetch("/Clinica_Saas/tarifas/toggle-estado", {
            method: "POST",
            headers: {"X-CSRF-Token": document.querySelector('meta[name="csrf-token"]')?.content || "", "X-Requested-With": "XMLHttpRequest"},
            body: new URLSearchParams({uuid, nuevo_estado: activar ? "1" : "0"}),
          });
          const data = await response.json();
          if (!response.ok || !data.success) throw new Error(data.error || data.message || "No se pudo actualizar la tarifa.");
          location.reload();
        } catch (error) {
          m.classList.add("hidden");
          m.classList.remove("flex");
          window.ClinicaValidation?.show("Validación", error.message || "No se pudo completar la solicitud.", state);
        } finally {
          confirm.disabled = false;
        }
      };
    }

    const statusButton =
      e.target.closest("#btn-desactivar-tarifa") ||
      e.target.closest("#btn-activar-tarifa");
    if (
      !row &&
      !e.target.closest("#btn-editar-tarifa") &&
      !statusButton &&
      !e.target.closest("#desactivar-tarifa-modal")
    ) {
      reset();
    }
  });

  document
    .getElementById("btn-cancel-desactivar-tarifa")
    ?.addEventListener("click", () => {
      const m = document.getElementById("desactivar-tarifa-modal");
      m.classList.add("hidden");
      m.classList.remove("flex");
    });

});
