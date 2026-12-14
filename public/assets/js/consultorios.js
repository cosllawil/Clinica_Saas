document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  const editButton = document.getElementById("btn-editar-consultorio");
  const stateButton = document.getElementById("btn-desactivar-consultorio");
  const searchForm = document.getElementById("search-consultorios-form");
  const searchInput = document.getElementById("search-consultorios-input");
  const consultoriosList = document.getElementById("consultorios-list");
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
    consultoriosList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    editButton.disabled = true;
    stateButton.disabled = true;
    stateButton.id = "btn-desactivar-consultorio";
    stateButton.innerHTML =
      '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Consultorio';

    if (typeof lucide !== "undefined") {
      lucide.createIcons();
    }
  };

  const openStateModal = (activar) => {
    const modal = document.getElementById("desactivar-consultorio-modal");
    const content = document.getElementById(
      "desactivar-consultorio-modal-content",
    );
    const confirmButton = document.getElementById(
      "btn-confirm-desactivar-consultorio",
    );

    if (!modal || !content || !confirmButton || !selectedId) {
      return;
    }

    modal.classList.remove("hidden");
    modal.classList.add("flex");

    setTimeout(() => {
      modal.classList.remove("opacity-0");
      content.classList.remove("scale-95", "opacity-0");
    }, 10);

    const icon = content.querySelector(".rounded-full");
    if (icon) {
      icon.style.borderColor = activar ? "#a7f3d0" : "#fecaca";
      icon.style.backgroundColor = activar ? "#ecfdf5" : "#fef2f2";
      icon.style.color = activar ? "#059669" : "#ef4444";
      icon.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-6 h-6"></i>'
        : '<i data-lucide="ban" class="w-6 h-6"></i>';
    }

    confirmButton.style.backgroundColor = activar ? "#059669" : "#d1242f";
    confirmButton.innerHTML = activar
      ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar'
      : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar';

    if (typeof lucide !== "undefined") {
      lucide.createIcons();
    }

    confirmButton.onclick = () => {
      const body = new URLSearchParams({
        id_consultorio: selectedId,
        nuevo_estado: activar ? "1" : "0",
        _csrf: csrfToken,
      });

      fetch("/Clinica_Saas/consultorios/toggle-estado", {
        method: "POST",
        body,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            window.location.reload();
            return;
          }

          alert(data.error || "No se pudo actualizar el consultorio.");
        })
        .catch(() =>
          alert("Ocurrió un error de red al actualizar el consultorio."),
        );
    };
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#consultorios-list .paciente-item");
    if (row) {
      consultoriosList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      selectedId = row.dataset.id;
      selectedUuid = row.dataset.uuid;
      selectedEstado = row.dataset.estado;
      editButton.disabled = false;
      stateButton.disabled = false;

      const activar = selectedEstado === "0";
      stateButton.id = activar
        ? "btn-activar-consultorio"
        : "btn-desactivar-consultorio";
      stateButton.innerHTML = activar
        ? '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>Activar Consultorio'
        : '<i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Consultorio';

      if (typeof lucide !== "undefined") {
        lucide.createIcons();
      }
      return;
    }

    if (event.target.closest("#btn-editar-consultorio") && selectedUuid) {
      window.location.href =
        "/Clinica_Saas/nuevo-consultorio/editar?uuid=" +
        encodeURIComponent(selectedUuid);
      return;
    }

    if (
      (event.target.closest("#btn-desactivar-consultorio") ||
        event.target.closest("#btn-activar-consultorio")) &&
      selectedId
    ) {
      openStateModal(selectedEstado === "0");
      return;
    }

    if (!event.target.closest("#desactivar-consultorio-modal")) {
      resetSelection();
    }
  });

  document
    .getElementById("btn-cancel-desactivar-consultorio")
    ?.addEventListener("click", () => {
      const modal = document.getElementById("desactivar-consultorio-modal");
      const content = document.getElementById(
        "desactivar-consultorio-modal-content",
      );

      modal?.classList.add("opacity-0");
      content?.classList.add("scale-95", "opacity-0");
      setTimeout(() => {
        modal?.classList.remove("flex");
        modal?.classList.add("hidden");
      }, 200);
    });

  if (searchForm && searchInput) {
    searchForm.addEventListener("submit", (event) => event.preventDefault());
    searchInput.addEventListener("input", () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        fetch(
          "/Clinica_Saas/consultorios?search=" +
            encodeURIComponent(searchInput.value),
        )
          .then((response) => response.text())
          .then((html) => {
            const documentResult = new DOMParser().parseFromString(
              html,
              "text/html",
            );
            const nextRows = documentResult.getElementById("consultorios-list");
            const currentRows = document.getElementById("consultorios-list");
            const nextPagination = documentResult.querySelector(
              ".table-footer-pagination",
            );
            const currentPagination = document.querySelector(
              ".table-footer-pagination",
            );

            if (nextRows && currentRows) {
              currentRows.innerHTML = nextRows.innerHTML;
            }
            if (nextPagination && currentPagination) {
              currentPagination.innerHTML = nextPagination.innerHTML;
            }

            resetSelection();
          })
          .catch(() =>
            alert("No se pudo realizar la búsqueda de consultorios."),
          );
      }, 100);
    });
  }
});
