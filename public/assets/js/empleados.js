document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  const btnEditar = document.getElementById("btn-editar-empleado");
  const btnEstado = document.getElementById("btn-desactivar-empleado");
  const empleadosList = document.getElementById("empleados-list");
  const searchForm = document.getElementById("search-empleados-form");
  const searchInput = document.getElementById("search-empleados-input");
  const csrfToken =
    document.querySelector('meta[name="csrf-token"]')?.content || "";

  let selectedId = null;
  let selectedUuid = null;
  let selectedEstado = null;
  let searchTimer;

  const renderIcons = () => {
    if (typeof lucide !== "undefined") {
      lucide.createIcons();
    }
  };

  const updateEstadoButton = () => {
    if (!btnEstado) return;

    const empleadoCesado = selectedEstado === "CESADO";
    const empleadoInactivo = selectedEstado === "INACTIVO";
    const canToggle = Boolean(selectedId) && !empleadoCesado;

    btnEstado.disabled = !canToggle;
    btnEstado.id = empleadoInactivo
      ? "btn-activar-empleado"
      : "btn-desactivar-empleado";

    if (empleadoCesado) {
      btnEstado.innerHTML =
        '<i data-lucide="user-x" class="w-[18px] h-[18px] stroke-[2.5]"></i> Empleado cesado';
    } else if (empleadoInactivo) {
      btnEstado.innerHTML =
        '<i data-lucide="check-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i> Reactivar Empleado';
    } else {
      btnEstado.innerHTML =
        '<i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i> Desactivar Empleado';
    }

    renderIcons();
  };

  const resetSelection = () => {
    selectedId = null;
    selectedUuid = null;
    selectedEstado = null;

    empleadosList?.querySelectorAll(".paciente-item").forEach((row) => {
      row.classList.remove("selected");
      row.setAttribute("aria-selected", "false");
    });

    if (btnEditar) btnEditar.disabled = true;
    updateEstadoButton();
  };

  const selectEmpleado = (row) => {
    empleadosList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });

    row.classList.add("selected");
    row.setAttribute("aria-selected", "true");
    selectedId = row.dataset.id || null;
    selectedUuid = row.dataset.uuid || null;
    selectedEstado = (row.dataset.estado || "").toUpperCase();

    if (btnEditar) btnEditar.disabled = !selectedUuid;
    updateEstadoButton();
  };

  const closeStateModal = () => {
    const modal = document.getElementById("desactivar-empleado-modal");
    const modalContent = document.getElementById(
      "desactivar-empleado-modal-content",
    );

    modal?.classList.add("opacity-0");
    modalContent?.classList.add("scale-95", "opacity-0");
    setTimeout(() => {
      modal?.classList.remove("flex");
      modal?.classList.add("hidden");
    }, 300);
  };

  const openStateModal = (activar) => {
    const modal = document.getElementById("desactivar-empleado-modal");
    const modalContent = document.getElementById(
      "desactivar-empleado-modal-content",
    );
    const iconContainer = modalContent?.querySelector(".employee-status-icon");
    const title = document.getElementById("empleado-status-modal-title");
    const message = document.getElementById("empleado-status-modal-message");
    const description = document.getElementById(
      "empleado-status-modal-description",
    );
    const note = document.getElementById("empleado-status-modal-note");
    const btnConfirm = document.getElementById(
      "btn-confirm-desactivar-empleado",
    );

    if (!modal || !modalContent || !btnConfirm || !selectedId) return;

    if (iconContainer) {
      iconContainer.className = `employee-status-icon employee-status-icon--${activar ? "success" : "danger"} flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border`;
      iconContainer.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-6 h-6"></i>'
        : '<i data-lucide="ban" class="w-6 h-6"></i>';
    }

    if (title)
      title.textContent = activar
        ? "¿Reactivar Empleado?"
        : "¿Desactivar Empleado?";
    if (message)
      message.textContent = activar
        ? "Estás a punto de reactivar este empleado."
        : "Estás a punto de desactivar este empleado.";
    if (description)
      description.textContent = activar
        ? "El empleado volverá a aparecer en los listados y estará disponible para nuevos registros."
        : "Esta acción lo ocultará de los listados y no estará disponible para nuevos registros.";
    if (note)
      note.textContent = activar
        ? "Nota: Podrás desactivarlo nuevamente si lo necesitas."
        : "Nota: Podrás reactivarlo en cualquier momento.";

    btnConfirm.style.backgroundColor = activar ? "#059669" : "#d1242f";
    btnConfirm.innerHTML = activar
      ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Reactivar'
      : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar';
    btnConfirm.disabled = false;

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    setTimeout(() => {
      modal.classList.remove("opacity-0");
      modalContent.classList.remove("scale-95", "opacity-0");
    }, 10);

    renderIcons();

    btnConfirm.onclick = async () => {
      const originalHtml = btnConfirm.innerHTML;
      btnConfirm.disabled = true;
      btnConfirm.innerHTML =
        '<i data-lucide="loader-2" class="w-[18px] h-[18px] animate-spin"></i> Procesando...';
      renderIcons();

      try {
        const response = await fetch("/Clinica_Saas/empleados/toggle-estado", {
          method: "POST",
          headers: { "X-Requested-With": "XMLHttpRequest" },
          body: new URLSearchParams({
            id_empleado: selectedId,
            nuevo_estado: activar ? "ACTIVO" : "INACTIVO",
            _csrf: csrfToken,
          }),
        });
        const data = await response.json();

        if (!response.ok || !data.success) {
          throw new Error(
            data.error ||
              data.message ||
              "No se pudo actualizar el estado del empleado.",
          );
        }

        window.location.reload();
      } catch (error) {
        btnConfirm.disabled = false;
        btnConfirm.innerHTML = originalHtml;
        renderIcons();
        alert(error.message || "Ocurrió un error al actualizar el empleado.");
      }
    };
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#empleados-list .paciente-item");
    if (row) {
      selectEmpleado(row);
      return;
    }

    if (
      event.target.closest("#btn-editar-empleado") &&
      selectedUuid &&
      !btnEditar?.disabled
    ) {
      window.location.href =
        "/Clinica_Saas/nuevo-empleado/editar?uuid=" +
        encodeURIComponent(selectedUuid);
      return;
    }

    if (
      (event.target.closest("#btn-desactivar-empleado") ||
        event.target.closest("#btn-activar-empleado")) &&
      selectedId &&
      selectedEstado !== "CESADO"
    ) {
      openStateModal(selectedEstado === "INACTIVO");
      return;
    }

    if (!event.target.closest("#desactivar-empleado-modal")) {
      resetSelection();
    }
  });

  document
    .getElementById("btn-cancel-desactivar-empleado")
    ?.addEventListener("click", closeStateModal);

  if (searchForm && searchInput) {
    searchForm.addEventListener("submit", (event) => event.preventDefault());
    searchInput.addEventListener("input", () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        fetch(
          "/Clinica_Saas/empleados?search=" +
            encodeURIComponent(searchInput.value),
        )
          .then((response) => response.text())
          .then((html) => {
            const doc = new DOMParser().parseFromString(html, "text/html");
            const nextRows = doc.getElementById("empleados-list");
            const currentRows = document.getElementById("empleados-list");
            const nextPagination = doc.querySelector(
              ".table-footer-pagination",
            );
            const currentPagination = document.querySelector(
              ".table-footer-pagination",
            );

            if (nextRows && currentRows)
              currentRows.innerHTML = nextRows.innerHTML;
            if (nextPagination && currentPagination)
              currentPagination.innerHTML = nextPagination.innerHTML;
            resetSelection();
          })
          .catch(() => alert("No se pudo realizar la búsqueda de empleados."));
      }, 150);
    });
  }
});
