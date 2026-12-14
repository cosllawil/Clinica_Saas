document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();

  const input = document.getElementById("search-procedimientos-input");
  const form = document.getElementById("search-procedimientos-form");
  const edit = document.getElementById("btn-editar-procedimiento");
  const state = document.getElementById("btn-desactivar-procedimiento");
  const procedimientosList = document.getElementById("procedimientos-list");
  let timer;
  let id = null;
  let uuid = null;
  let estado = "1";

  const reset = () => {
    id = null;
    uuid = null;
    estado = "1";
    procedimientosList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    edit.disabled = true;
    state.disabled = true;
    state.id = "btn-desactivar-procedimiento";
    state.innerHTML =
      '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Procedimiento';
    if (window.lucide) lucide.createIcons();
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#procedimientos-list .paciente-item");
    if (row) {
      procedimientosList?.querySelectorAll(".paciente-item").forEach((item) => {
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
      state.id = activar
        ? "btn-activar-procedimiento"
        : "btn-desactivar-procedimiento";
      state.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar Procedimiento'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Procedimiento';
      if (window.lucide) lucide.createIcons();
      return;
    }

    if (event.target.closest("#btn-editar-procedimiento") && uuid) {
      location.href =
        "/Clinica_Saas/nuevo-procedimiento/editar?uuid=" +
        encodeURIComponent(uuid);
    }

    const statusButton =
      event.target.closest("#btn-desactivar-procedimiento") ||
      event.target.closest("#btn-activar-procedimiento");
    if (statusButton && uuid) {
      const activar = estado === "0";
      const modal = document.getElementById("desactivar-procedimiento-modal");
      const content = document.getElementById(
        "desactivar-procedimiento-modal-content",
      );
      const confirm = document.getElementById(
        "btn-confirm-desactivar-procedimiento",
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
          ? "¿Activar Procedimiento?"
          : "¿Desactivar Procedimiento?";
      if (descriptions[0])
        descriptions[0].textContent = activar
          ? "Estás a punto de activar este procedimiento."
          : "Estás a punto de desactivar este procedimiento.";
      if (descriptions[1])
        descriptions[1].textContent = activar
          ? "Esta acción volverá a hacer visible el procedimiento en los listados y permitirá nuevos registros."
          : "Esta acción lo ocultará de los listados y no estará disponible para nuevos registros.";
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

      confirm.style.backgroundColor = activar ? "#059669" : "#d1242f";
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
      confirm.onclick = () => {
        fetch("/Clinica_Saas/procedimientos/toggle-estado", {
          method: "POST",
          body: new URLSearchParams({
            uuid: uuid,
            nuevo_estado: activar ? "1" : "0",
          }),
        })
          .then((response) => response.json())
          .then((data) =>
            data.success
              ? location.reload()
              : alert(data.error || "No se pudo actualizar"),
          );
      };
    }

    if (
      !row &&
      !event.target.closest("#btn-editar-procedimiento") &&
      !statusButton &&
      !event.target.closest("#desactivar-procedimiento-modal")
    ) {
      reset();
    }
  });

  document
    .getElementById("btn-cancel-desactivar-procedimiento")
    ?.addEventListener("click", () => {
      const modal = document.getElementById("desactivar-procedimiento-modal");
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    });

  if (input && form) {
    form.onsubmit = (event) => event.preventDefault();
    input.oninput = () => {
      clearTimeout(timer);
      timer = setTimeout(() => {
        fetch(
          "/Clinica_Saas/procedimientos?search=" +
            encodeURIComponent(input.value),
        )
          .then((response) => response.text())
          .then((html) => {
            const list = new DOMParser()
              .parseFromString(html, "text/html")
              .getElementById("procedimientos-list");
            if (list) {
              document.getElementById("procedimientos-list").innerHTML =
                list.innerHTML;
              reset();
            }
          });
      }, 100);
    };
  }
});
