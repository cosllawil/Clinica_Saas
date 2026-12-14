document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") lucide.createIcons();

  const btnEditar = document.getElementById("btn-editar-area");
  const btnEstado =
    document.getElementById("btn-desactivar-area") ||
    document.getElementById("btn-activar-area");
  const searchForm = document.getElementById("search-areas-form");
  const searchInput = document.getElementById("search-areas-input");
  const areasList = document.getElementById("areas-list");
  let selectedId = null;
  let selectedUuid = null;
  let selectedEstado = "1";

  const resetSelection = () => {
    selectedId = null;
    selectedUuid = null;
    selectedEstado = "1";
    areasList?.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    if (btnEditar) btnEditar.setAttribute("disabled", "true");
    const currentBtnEstado =
      document.getElementById("btn-desactivar-area") ||
      document.getElementById("btn-activar-area");
    if (currentBtnEstado) {
      currentBtnEstado.id = "btn-desactivar-area";
      currentBtnEstado.setAttribute("disabled", "true");
      currentBtnEstado.innerHTML =
        '<i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i> Desactivar Area';
    }
    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const updateEstadoButton = (estado) => {
    const currentBtnEstado =
      document.getElementById("btn-desactivar-area") ||
      document.getElementById("btn-activar-area");
    if (!currentBtnEstado) return;

    currentBtnEstado.removeAttribute("disabled");
    currentBtnEstado.dataset.estado = estado;

    if (estado === "0") {
      currentBtnEstado.id = "btn-activar-area";
      currentBtnEstado.innerHTML =
        '<i data-lucide="check-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i> Activar Area';
    } else {
      currentBtnEstado.id = "btn-desactivar-area";
      currentBtnEstado.innerHTML =
        '<i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i> Desactivar Area';
    }

    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#areas-list .paciente-item");
    const editButton = event.target.closest("#btn-editar-area");
    const estadoButton =
      event.target.closest("#btn-desactivar-area") ||
      event.target.closest("#btn-activar-area");

    if (row) {
      areasList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      selectedId = row.dataset.id || null;
      selectedUuid = row.dataset.uuid || null;
      selectedEstado = row.dataset.estado || "1";
      if (btnEditar) btnEditar.disabled = false;
      updateEstadoButton(selectedEstado);
      return;
    }

    if (editButton && !editButton.hasAttribute("disabled") && selectedUuid) {
      window.location.href =
        "/Clinica_Saas/nueva-area/editar?uuid=" +
        encodeURIComponent(selectedUuid);
    }

    if (estadoButton && !estadoButton.hasAttribute("disabled") && selectedId) {
      const isActivar = estadoButton.id === "btn-activar-area";
      const modal = document.getElementById("desactivar-area-modal");
      const modalContent = document.getElementById(
        "desactivar-area-modal-content",
      );
      const btnCancel = document.getElementById("btn-cancel-desactivar-area");
      const btnConfirm = document.getElementById("btn-confirm-desactivar-area");

      if (!modal || !modalContent || !btnConfirm) return;

      const paragraphs = modalContent.querySelectorAll("p");
      const modalTitle = modalContent.querySelector("h3");
      const modalText1 = paragraphs[0];
      const modalText2 = paragraphs[1];
      const modalNote = paragraphs[2];
      const modalIconContainer = modalContent.querySelector(".rounded-full");

      if (isActivar) {
        if (modalTitle) modalTitle.textContent = "¿Activar Area?";
        if (modalText1)
          modalText1.textContent = "Estás a punto de activar esta area.";
        if (modalText2)
          modalText2.innerHTML =
            "Esta acción volverá a hacer visible el area en los listados y permitirá nuevos registros.";
        if (modalNote)
          modalNote.textContent =
            "Nota: Podrás desactivarla nuevamente si lo necesitas.";
        if (modalIconContainer) {
          modalIconContainer.className =
            "area-status-icon area-status-icon--success flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
          modalIconContainer.innerHTML =
            '<i data-lucide="check-circle" class="w-6 h-6"></i>';
        }
        btnConfirm.style.backgroundColor = "#059669";
        btnConfirm.innerHTML =
          '<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Activar';
      } else {
        if (modalTitle) modalTitle.textContent = "¿Desactivar Area?";
        if (modalText1)
          modalText1.textContent = "Estás a punto de desactivar esta area.";
        if (modalText2)
          modalText2.innerHTML =
            "Esta acción ocultará el area de los listados<br>y ya no estará disponible para nuevos registros.";
        if (modalNote)
          modalNote.textContent =
            "Nota: Podrás reactivarla en cualquier momento si tienes los permisos necesarios.";
        if (modalIconContainer) {
          modalIconContainer.className =
            "area-status-icon area-status-icon--danger flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border";
          modalIconContainer.innerHTML =
            '<i data-lucide="ban" class="w-6 h-6"></i>';
        }
        btnConfirm.style.backgroundColor = "#d1242f";
        btnConfirm.innerHTML =
          '<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar';
      }

      if (typeof lucide !== "undefined") lucide.createIcons();

      modal.classList.remove("hidden");
      modal.classList.add("flex");
      setTimeout(() => {
        modal.classList.remove("opacity-0");
        modalContent.classList.remove("scale-95", "opacity-0");
      }, 10);

      const closeModal = () => {
        modal.classList.add("opacity-0");
        modalContent.classList.add("scale-95", "opacity-0");
        setTimeout(() => {
          modal.classList.add("hidden");
          modal.classList.remove("flex");
        }, 300);
      };

      btnCancel?.addEventListener("click", closeModal, { once: true });
      btnConfirm.onclick = () => {
        const originalHtml = btnConfirm.innerHTML;
        btnConfirm.innerHTML = `<i data-lucide="loader-2" class="w-[18px] h-[18px] animate-spin"></i> ${isActivar ? "Activando..." : "Desactivando..."}`;
        btnConfirm.disabled = true;
        if (typeof lucide !== "undefined") lucide.createIcons();

        const formData = new FormData();
        formData.append("id_area", selectedId);
        formData.append("nuevo_estado", isActivar ? "1" : "0");

        fetch("/Clinica_Saas/areas/toggle-estado", {
          method: "POST",
          body: formData,
        })
          .then((response) => response.json())
          .then((data) => {
            if (data.success) {
              window.location.reload();
              return;
            }
            btnConfirm.innerHTML = originalHtml;
            btnConfirm.disabled = false;
            if (typeof lucide !== "undefined") lucide.createIcons();
            alert(
              "Error: " +
                (data.error || "No se pudo actualizar el estado del area."),
            );
          })
          .catch(() => {
            btnConfirm.innerHTML = originalHtml;
            btnConfirm.disabled = false;
            if (typeof lucide !== "undefined") lucide.createIcons();
            alert("Ocurrió un error al procesar la solicitud.");
          });
      };
    }

    if (
      !row &&
      !editButton &&
      !estadoButton &&
      !event.target.closest("#desactivar-area-modal")
    ) {
      resetSelection();
    }
  });

  if (searchForm && searchInput) {
    let typingTimer;
    const doneTypingInterval = 50;
    let abortController = null;

    const performSearch = () => {
      const url =
        "/Clinica_Saas/areas?search=" + encodeURIComponent(searchInput.value);
      const tbody = document.getElementById("areas-list");

      if (abortController) abortController.abort();
      abortController = new AbortController();

      fetch(url, { signal: abortController.signal })
        .then((response) => response.text())
        .then((html) => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, "text/html");
          const newTbody = doc.getElementById("areas-list");
          const currentPagination = document.querySelector(
            ".table-footer-pagination",
          );
          const newPagination = doc.querySelector(".table-footer-pagination");

          if (newTbody && tbody) {
            tbody.innerHTML = newTbody.innerHTML;
          }

          if (currentPagination && newPagination) {
            currentPagination.innerHTML = newPagination.innerHTML;
          }

          resetSelection();
        })
        .catch((error) => {
          if (error.name !== "AbortError") {
            console.error("No se pudo buscar areas:", error);
          }
        });
    };

    searchForm.addEventListener("submit", (event) => {
      event.preventDefault();
      performSearch();
    });

    searchInput.addEventListener("input", () => {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(performSearch, doneTypingInterval);
    });

    const value = searchInput.value;
    if (value) {
      searchInput.focus();
      searchInput.setSelectionRange(value.length, value.length);
    }
  }
});
