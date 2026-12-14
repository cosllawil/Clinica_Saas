document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();

  const input = document.getElementById("search-servicios-input");
  const form = document.getElementById("search-servicios-form");
  const edit = document.getElementById("btn-editar-servicio");
  const state = document.getElementById("btn-desactivar-servicio");
  const serviciosList = document.getElementById("servicios-list");
  let timer;
  let id = null;
  let uuid = null;
  let estado = "1";

  const reset = () => {
    id = null;
    uuid = null;
    estado = "1";
    serviciosList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    edit.disabled = true;
    state.disabled = true;
    state.id = "btn-desactivar-servicio";
    state.innerHTML =
      '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Servicio';
    if (window.lucide) lucide.createIcons();
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#servicios-list .paciente-item");
    if (row) {
      serviciosList?.querySelectorAll(".paciente-item").forEach((item) => {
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
      state.id = activar ? "btn-activar-servicio" : "btn-desactivar-servicio";
      state.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar Servicio'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Servicio';
      if (window.lucide) lucide.createIcons();
      return;
    }

    if (event.target.closest("#btn-editar-servicio") && uuid) {
      location.href =
        "/Clinica_Saas/nuevo-servicioeditar?uuid=" + encodeURIComponent(uuid);
    }

    const statusButton =
      event.target.closest("#btn-desactivar-servicio") ||
      event.target.closest("#btn-activar-servicio");
    if (statusButton && uuid) {
      const activar = estado === "0";
      const modal = document.getElementById("desactivar-servicio-modal");
      const content = document.getElementById(
        "desactivar-servicio-modal-content",
      );
      const confirm = document.getElementById(
        "btn-confirm-desactivar-servicio",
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
          ? "¿Activar Servicio?"
          : "¿Desactivar Servicio?";
      if (descriptions[0])
        descriptions[0].textContent = activar
          ? "Estás a punto de activar este servicio."
          : "Estás a punto de desactivar este servicio.";
      if (descriptions[1])
        descriptions[1].textContent = activar
          ? "Esta acción volverá a hacer visible el servicio en los listados y permitirá nuevos registros."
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
        fetch("/Clinica_Saas/servicios/toggle-estado", {
          method: "POST",
          body: new URLSearchParams({
            uuid,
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
      !event.target.closest("#btn-editar-servicio") &&
      !statusButton &&
      !event.target.closest("#desactivar-servicio-modal")
    ) {
      reset();
    }
  });

  document
    .getElementById("btn-cancel-desactivar-servicio")
    ?.addEventListener("click", () => {
      const modal = document.getElementById("desactivar-servicio-modal");
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    });

  if (input && form) {
    form.onsubmit = (event) => event.preventDefault();
    input.oninput = () => {
      clearTimeout(timer);
      timer = setTimeout(() => {
        fetch(
          "/Clinica_Saas/servicios?search=" + encodeURIComponent(input.value),
        )
          .then((response) => response.text())
          .then((html) => {
            const list = new DOMParser()
              .parseFromString(html, "text/html")
              .getElementById("servicios-list");
            if (list) {
              document.getElementById("servicios-list").innerHTML =
                list.innerHTML;
              reset();
            }
          });
      }, 100);
    };
  }
});
