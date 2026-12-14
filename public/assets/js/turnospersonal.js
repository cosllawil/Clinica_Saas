document.addEventListener("DOMContentLoaded", () => {
  if (window.lucide) lucide.createIcons();

  const editButton = document.getElementById("btn-editar-turno");
  const stateButton = document.getElementById("btn-desactivar-turno");
  const searchInput = document.getElementById("search-turnos-input");
  const turnosList = document.getElementById("turnos-list");
  const csrfToken =
    document.querySelector('meta[name="csrf-token"]')?.content || "";
  let selectedId = null;
  let selectedUuid = null;
  let selectedEstado = "1";
  let searchTimer;

  const resetSelection = () => {
    selectedId = null;
    selectedUuid = null;
    selectedEstado = "1";
    turnosList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    editButton.disabled = true;
    stateButton.disabled = true;
    stateButton.id = "btn-desactivar-turno";
    stateButton.innerHTML =
      '<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar Turno';
    if (window.lucide) lucide.createIcons();
  };

  const closeModal = () => {
    const modal = document.getElementById("estado-turno-modal");
    const content = document.getElementById("estado-turno-modal-content");
    modal?.classList.add("opacity-0");
    content?.classList.add("scale-95", "opacity-0");
    setTimeout(() => {
      modal?.classList.remove("flex");
      modal?.classList.add("hidden");
    }, 200);
  };

  const openStateModal = (activar) => {
    const modal = document.getElementById("estado-turno-modal");
    const content = document.getElementById("estado-turno-modal-content");
    const confirm = document.getElementById("btn-confirm-estado-turno");
    const message = document.getElementById("estado-turno-mensaje");
    if (!selectedId || !modal || !content || !confirm) return;

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    setTimeout(() => {
      modal.classList.remove("opacity-0");
      content.classList.remove("scale-95", "opacity-0");
    }, 10);
    confirm.style.backgroundColor = activar ? "#059669" : "#d1242f";
    confirm.innerHTML = activar
      ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Activar'
      : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar';
    if (message)
      message.textContent = activar
        ? "El turno volverá a estar disponible para nuevas programaciones."
        : "El turno dejará de estar disponible para nuevas programaciones.";
    if (window.lucide) lucide.createIcons();

    confirm.onclick = () => {
      fetch("/Clinica_Saas/turnospersonal/toggle-estado", {
        method: "POST",
        body: new URLSearchParams({
          id_turno_personal: selectedId,
          nuevo_estado: activar ? "1" : "0",
          _csrf: csrfToken,
        }),
      })
        .then((response) => response.json())
        .then((data) =>
          data.success
            ? window.location.reload()
            : alert(data.error || "No se pudo actualizar el turno."),
        )
        .catch(() => alert("Ocurrió un error de red al actualizar el turno."));
    };
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#turnos-list .paciente-item");
    if (row) {
      turnosList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      selectedId = row.dataset.id;
      selectedUuid = row.dataset.uuid || null;
      selectedEstado = row.dataset.estado;
      editButton.disabled = !(selectedUuid || selectedId);
      stateButton.disabled = false;
      const activar = selectedEstado === "0";
      stateButton.id = activar ? "btn-activar-turno" : "btn-desactivar-turno";
      stateButton.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Activar Turno'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar Turno';
      if (window.lucide) lucide.createIcons();
      return;
    }
    if (
      event.target.closest("#btn-editar-turno") &&
      (selectedUuid || selectedId)
    ) {
      if (selectedUuid) {
        window.location.href =
          "/Clinica_Saas/nuevo-turnopersonal/editar?uuid=" +
          encodeURIComponent(selectedUuid);
      } else if (selectedId) {
        window.location.href =
          "/Clinica_Saas/nuevo-turnopersonal/editar?id=" +
          encodeURIComponent(selectedId);
      }
      return;
    }
    if (
      event.target.closest("#btn-desactivar-turno, #btn-activar-turno") &&
      selectedId
    ) {
      openStateModal(selectedEstado === "0");
      return;
    }

    if (!event.target.closest("#estado-turno-modal")) {
      resetSelection();
    }
  });

  document
    .getElementById("btn-cancel-estado-turno")
    ?.addEventListener("click", closeModal);

  searchInput?.addEventListener("input", () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
      fetch(
        "/Clinica_Saas/turnospersonal?search=" +
          encodeURIComponent(searchInput.value),
      )
        .then((response) => response.text())
        .then((html) => {
          const result = new DOMParser().parseFromString(html, "text/html");
          const nextRows = result.getElementById("turnos-list");
          const nextPagination = result.querySelector(
            ".table-footer-pagination",
          );
          const currentRows = document.getElementById("turnos-list");
          const currentPagination = document.querySelector(
            ".table-footer-pagination",
          );
          if (nextRows && currentRows)
            currentRows.innerHTML = nextRows.innerHTML;
          if (nextPagination && currentPagination)
            currentPagination.innerHTML = nextPagination.innerHTML;
          resetSelection();
        })
        .catch(() => alert("No se pudo realizar la búsqueda de turnos."));
    }, 180);
  });
});
