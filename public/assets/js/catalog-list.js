document.addEventListener("DOMContentLoaded", () => {
  const root = document.querySelector("[data-catalog]");
  if (!root) return;
  const plural = root.dataset.catalog, singular = root.dataset.singular;
  const label = singular[0].toUpperCase() + singular.slice(1);
  const token = document.querySelector('meta[name="csrf-token"]')?.content || "";
  if (window.lucide) lucide.createIcons();

  const input = document.getElementById(`search-${plural}-input`);
  const form = document.getElementById(`search-${plural}-form`);
  const edit = document.getElementById(`btn-editar-${singular}`);
  const state = document.getElementById(`btn-desactivar-${singular}`);
  const catalogList = document.getElementById(`${plural}-list`);
  let timer;
  let uuid = null;
  let estado = "1";

  const showMessage = (message) => {
    const modal = document.getElementById("validation-modal");
    if (!modal) return;
    document.getElementById("validation-modal-title").textContent = "Aviso";
    document.getElementById("validation-modal-message").textContent = message;
    modal.classList.add("is-visible");
    document.getElementById("validation-modal-close").onclick = () => modal.classList.remove("is-visible");
  };
  const reset = () => {
    uuid = null;
    estado = "1";
    catalogList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    edit.disabled = true;
    state.disabled = true;
    state.id = `btn-desactivar-${singular}`;
    state.innerHTML =
      `<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar ${label}`;
    if (window.lucide) lucide.createIcons();
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest(`#${plural}-list .paciente-item`);
    if (row) {
      catalogList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      uuid = row.dataset.uuid;
      estado = row.dataset.estado;
      edit.disabled = false;
      state.disabled = false;

      const activar = estado === "0";
      state.id = activar
        ? `btn-activar-${singular}`
        : `btn-desactivar-${singular}`;
      state.innerHTML = activar
        ? `<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar ${label}`
        : `<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar ${label}`;
      if (window.lucide) lucide.createIcons();
      return;
    }

    if (event.target.closest(`#btn-editar-${singular}`) && uuid) {
      location.href =
        `/Clinica_Saas/nuevo-${singular}/editar?uuid=` +
        encodeURIComponent(uuid);
    }

    const statusButton =
      event.target.closest(`#btn-desactivar-${singular}`) ||
      event.target.closest(`#btn-activar-${singular}`);
    if (statusButton && uuid) {
      const activar = estado === "0";
      const modal = document.getElementById(`desactivar-${singular}-modal`);
      const content = document.getElementById(
        `desactivar-${singular}-modal-content`,
      );
      const confirm = document.getElementById(
        `btn-confirm-desactivar-${singular}`,
      );
      if (!modal || !content || !confirm) return;

      const descriptions = content.querySelectorAll(
        ".service-status-description",
      );
      const title = content.querySelector("h3");
      const note = content.querySelector(".service-status-note p");
      const icon = content.querySelector(".rounded-full");

      if (title)
        title.textContent = activar
          ? `¿Activar ${label}?`
          : `¿Desactivar ${label}?`;
      if (descriptions[0])
        descriptions[0].textContent = activar
          ? `Estás a punto de activar este ${singular}.`
          : `Estás a punto de desactivar este ${singular}.`;
      if (descriptions[1])
        descriptions[1].textContent = activar
          ? `Esta acción volverá a hacer visible el ${singular} en los listados y permitirá nuevos registros.`
          : "Esta acción impedirá seleccionarlo en nuevos registros. Se conservará en este catálogo.";
      if (note)
        note.textContent = activar
          ? "Nota: Podrás desactivarlo nuevamente si lo necesitas."
          : "Nota: Podrás reactivarlo en cualquier momento.";

      if (icon) {
        icon.removeAttribute("style");
        icon.className =
          "service-status-icon service-status-icon--" +
          (activar ? "success" : "danger") +
          " flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
        icon.innerHTML = activar
          ? '<i data-lucide="check-circle" class="w-6 h-6"></i>'
          : '<i data-lucide="ban" class="w-6 h-6"></i>';
      }

      confirm.classList.toggle("catalog-state-confirm--active", activar);
      confirm.classList.toggle("catalog-state-confirm--inactive", !activar);
      confirm.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar';

      modal.classList.remove("hidden");
      modal.classList.add("flex");
      setTimeout(() => {
        modal.classList.remove("opacity-0");
        content.classList.remove("scale-95", "opacity-0");
      }, 10);

      if (window.lucide) lucide.createIcons();
      const selectedUuid = uuid;
      confirm.onclick = () => {
        if (confirm.disabled) return;
        confirm.disabled = true;
        fetch(`/Clinica_Saas/${plural}/toggle-estado`, {
          method: "POST",
          headers: {"X-Requested-With": "XMLHttpRequest"},
          body: new URLSearchParams({
            _csrf: token,
            uuid: selectedUuid,
            nuevo_estado: activar ? "1" : "0",
          }),
        })
          .then((response) => response.json())
          .then((data) =>
            data.success
              ? (root.dataset.catalogFilters ? (modal.classList.add("hidden"), modal.classList.remove("flex"), root.dispatchEvent(new Event("catalog:refresh"))) : location.reload())
              : (modal.classList.add("hidden"), modal.classList.remove("flex"), showMessage(data.message || data.error || "No se pudo actualizar")),
          )
          .catch(() => { modal.classList.add("hidden"); modal.classList.remove("flex"); showMessage("No se pudo conectar con el servidor."); })
          .finally(() => { confirm.disabled = false; });
      };
    }

    if (
      !row &&
      !event.target.closest(`#btn-editar-${singular}`) &&
      !statusButton &&
      !event.target.closest(`#desactivar-${singular}-modal`)
    ) {
      reset();
    }
  });

  document
    .getElementById(`btn-cancel-desactivar-${singular}`)
    ?.addEventListener("click", () => {
      const modal = document.getElementById(`desactivar-${singular}-modal`);
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    });

  let request;
  async function load(url) {
    request?.abort();
    request = new AbortController();
    try {
      const response = await fetch(url, {signal: request.signal});
      if (!response.ok) throw new Error();
      const doc = new DOMParser().parseFromString(await response.text(), "text/html");
      const list = doc.getElementById(`${plural}-list`);
      const footer = doc.querySelector(`#${plural}-container .table-footer-pagination`);
      if (!list || !footer) throw new Error();
      catalogList.innerHTML = list.innerHTML;
      root.querySelector(".table-footer-pagination").replaceWith(footer);
      reset();
      history.replaceState(null, "", url);
    } catch (error) {
      if (error.name !== "AbortError") showMessage("No se pudo actualizar el listado.");
    }
  }
  if (root.dataset.catalogFilters) {
    root.addEventListener("catalog:reset", reset);
    root.addEventListener("keydown", event => { if (event.target.matches(".paciente-item") && ["Enter", " "].includes(event.key)) { event.preventDefault(); event.target.click(); } });
  } else if (input && form) {
    form.addEventListener("submit", event => { event.preventDefault(); clearTimeout(timer); load(`${form.action}?search=${encodeURIComponent(input.value)}`); });
    input.addEventListener("input", () => { clearTimeout(timer); timer = setTimeout(() => load(`${form.action}?search=${encodeURIComponent(input.value)}`), 250); });
    root.addEventListener("click", event => { const link = event.target.closest(".btn-page-link"); if (link) { event.preventDefault(); clearTimeout(timer); load(link.href); } });
    root.addEventListener("keydown", event => { if (event.target.matches(".paciente-item") && ["Enter", " "].includes(event.key)) { event.preventDefault(); event.target.click(); } });
  }
});
