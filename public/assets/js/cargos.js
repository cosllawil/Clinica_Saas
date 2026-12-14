document.addEventListener("DOMContentLoaded", () => {
  const editButton = document.getElementById("btn-editar-cargo");
  const statusButton = document.getElementById("btn-desactivar-cargo");
  const searchForm = document.getElementById("search-cargos-form");
  const searchInput = document.getElementById("search-cargos-input");
  const cargosList = document.getElementById("cargos-list");
  const selectedCargo = { uuid: "", estado: "1" };
  let debounceTimer;
  let activeRequest;

  const refreshIcons = () => {
    if (window.lucide) lucide.createIcons();
  };

  const resetSelection = () => {
    selectedCargo.uuid = "";
    selectedCargo.estado = "1";

    cargosList?.querySelectorAll(".paciente-item").forEach((row) => {
      row.classList.remove("selected");
      row.setAttribute("aria-selected", "false");
    });

    if (editButton) {
      editButton.disabled = true;
      editButton.style.opacity = "0.5";
    }

    if (statusButton) {
      statusButton.disabled = true;
      statusButton.style.opacity = "0.5";
      statusButton.style.background = "#dc2626";
      statusButton.innerHTML =
        '<i data-lucide="ban" class="w-[18px]"></i>Desactivar Cargo';
    }

    refreshIcons();
  };

  const filterVisibleRows = () => {
    const query = searchInput.value.trim().toLocaleLowerCase();
    const rows = [...cargosList.querySelectorAll(".paciente-item")];
    const previousEmptyState = cargosList.querySelector("[data-search-empty]");
    let matches = 0;

    if (previousEmptyState) previousEmptyState.remove();

    rows.forEach((row) => {
      const isMatch =
        !query || row.textContent.toLocaleLowerCase().includes(query);
      row.hidden = !isMatch;
      if (isMatch) matches += 1;
    });

    if (query && rows.length && !matches) {
      cargosList.insertAdjacentHTML(
        "beforeend",
        `
                <tr data-search-empty="true">
                    <td colspan="4" class="empty-state-cell">
                        <div class="empty-state-container">
                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                <path d="M4 7C4 5.34 5.34 4 7 4h2.5c.83 0 1.62.33 2.21.91L13.29 6.5c.59.59 1.38.91 2.21.91H17c1.66 0 3 1.34 3 3V17c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7Z" fill="#e2e8f0" />
                                <path d="M2.5 12.5c0-.83.67-1.5 1.5-1.5h16c.83 0 1.5.67 1.5 1.5l-1.06 5.28A3.25 3.25 0 0 1 17.15 20.5H6.85a3.25 3.25 0 0 1-3.29-2.72L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" />
                            </svg>
                            <span class="empty-state-text">No se encontraron cargos.</span>
                        </div>
                    </td>
                </tr>
            `,
      );
    }
  };

  const selectCargo = (row) => {
    cargosList.querySelectorAll(".paciente-item").forEach((item) => {
      item.classList.remove("selected");
      item.setAttribute("aria-selected", "false");
    });
    row.classList.add("selected");
    row.setAttribute("aria-selected", "true");
    selectedCargo.uuid = row.dataset.uuid || "";
    selectedCargo.estado = row.dataset.estado || "1";

    if (editButton) {
      editButton.disabled = false;
      editButton.style.opacity = "1";
    }

    if (statusButton) {
      const isInactive = selectedCargo.estado === "0";
      statusButton.disabled = false;
      statusButton.style.opacity = "1";
      statusButton.style.background = isInactive ? "#059669" : "#dc2626";
      statusButton.innerHTML = isInactive
        ? '<i data-lucide="check-circle" class="w-[18px]"></i>Activar Cargo'
        : '<i data-lucide="ban" class="w-[18px]"></i>Desactivar Cargo';
    }

    refreshIcons();
  };

  document.body.insertAdjacentHTML(
    "beforeend",
    `
        <div id="cargo-status-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0" style="background:rgba(31,41,55,.5)">
            <div id="cargo-status-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0 dark:border dark:border-[#274365]">
                <div class="flex items-start gap-4 mb-5">
                    <div id="cargo-modal-icon" class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                        <i data-lucide="ban" class="w-6 h-6"></i>
                    </div>
                    <div class="pt-1">
                        <h3 id="cargo-modal-title" class="text-xl font-bold text-gray-900 dark:text-white"></h3>
                        <p id="cargo-modal-summary" class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]"></p>
                        <p id="cargo-modal-description" class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed"></p>
                    </div>
                </div>
                <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
                    <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                    <p id="cargo-modal-note" class="text-[14.5px] font-medium leading-snug"></p>
                </div>
                <div class="flex items-center justify-end gap-4">
                    <button type="button" id="cargo-modal-cancel" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5]">
                        <i data-lucide="x" class="w-[18px]"></i>Cancelar
                    </button>
                    <button type="button" id="cargo-modal-confirm" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f]"></button>
                </div>
            </div>
        </div>
    `,
  );

  const modal = document.getElementById("cargo-status-modal");
  const modalContent = document.getElementById("cargo-status-modal-content");
  const modalIcon = document.getElementById("cargo-modal-icon");
  const modalTitle = document.getElementById("cargo-modal-title");
  const modalSummary = document.getElementById("cargo-modal-summary");
  const modalDescription = document.getElementById("cargo-modal-description");
  const modalNote = document.getElementById("cargo-modal-note");
  const cancelModalButton = document.getElementById("cargo-modal-cancel");
  const confirmModalButton = document.getElementById("cargo-modal-confirm");

  const closeModal = () => {
    modal.classList.add("opacity-0");
    modalContent.classList.add("scale-95", "opacity-0");
    setTimeout(() => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    }, 200);
  };

  const openStatusModal = () => {
    const isActivating = selectedCargo.estado === "0";
    const activeColor = "#059669";
    const inactiveColor = "#d1242f";

    modalIcon.style.borderColor = isActivating ? "#a7f3d0" : "#fecaca";
    modalIcon.style.backgroundColor = isActivating ? "#ecfdf5" : "#fef2f2";
    modalIcon.style.color = isActivating ? activeColor : "#ef4444";
    modalIcon.innerHTML = isActivating
      ? '<i data-lucide="check-circle" class="w-6 h-6"></i>'
      : '<i data-lucide="ban" class="w-6 h-6"></i>';
    modalTitle.textContent = isActivating
      ? "¿Activar Cargo?"
      : "¿Desactivar Cargo?";
    modalSummary.textContent = isActivating
      ? "Estás a punto de activar este cargo."
      : "Estás a punto de desactivar este cargo.";
    modalDescription.innerHTML = isActivating
      ? "Esta acción volverá a hacer visible el cargo en los listados y permitirá nuevos registros."
      : "Esta acción ocultará el cargo de los listados y ya no estará disponible para nuevos registros.";
    modalNote.textContent = isActivating
      ? "Nota: Podrás desactivarlo nuevamente si lo necesitas."
      : "Nota: Podrás reactivarlo en cualquier momento si tienes los permisos necesarios.";
    confirmModalButton.style.background = isActivating
      ? activeColor
      : inactiveColor;
    confirmModalButton.innerHTML = isActivating
      ? '<i data-lucide="check-circle" class="w-[18px]"></i>Activar'
      : '<i data-lucide="ban" class="w-[18px]"></i>Desactivar';

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    setTimeout(() => {
      modal.classList.remove("opacity-0");
      modalContent.classList.remove("scale-95", "opacity-0");
    }, 10);
    refreshIcons();

    confirmModalButton.onclick = async () => {
      const originalContent = confirmModalButton.innerHTML;
      confirmModalButton.disabled = true;
      confirmModalButton.innerHTML =
        '<i data-lucide="loader-2" class="w-[18px] animate-spin"></i>Procesando...';
      refreshIcons();

      try {
        const response = await fetch("/Clinica_Saas/cargos/toggle-estado", {
          method: "POST",
          body: new URLSearchParams({
            uuid: selectedCargo.uuid,
            nuevo_estado: isActivating ? "1" : "0",
          }),
        });
        const result = await response.json();

        if (!result.success)
          throw new Error(result.error || "No se pudo actualizar el cargo.");
        window.location.reload();
      } catch (error) {
        confirmModalButton.disabled = false;
        confirmModalButton.innerHTML = originalContent;
        refreshIcons();
        alert(error.message || "No se pudo actualizar el cargo.");
      }
    };
  };

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#cargos-list .paciente-item");
    if (row) {
      selectCargo(row);
      return;
    }

    if (
      event.target.closest("#btn-editar-cargo") &&
      selectedCargo.uuid &&
      !editButton.disabled
    ) {
      window.location.href = `/Clinica_Saas/nuevo-cargo/editar?uuid=${encodeURIComponent(selectedCargo.uuid)}`;
      return;
    }

    if (
      event.target.closest("#btn-desactivar-cargo") &&
      selectedCargo.uuid &&
      !statusButton.disabled
    ) {
      openStatusModal();
      return;
    }

    if (!event.target.closest("#cargo-status-modal")) {
      resetSelection();
    }
  });

  cancelModalButton.addEventListener("click", closeModal);
  modal.addEventListener("click", (event) => {
    if (event.target === modal) closeModal();
  });

  const performSearch = async () => {
    const query = searchInput.value.trim();

    if (activeRequest) activeRequest.abort();
    activeRequest = new AbortController();

    try {
      const response = await fetch(
        `/Clinica_Saas/cargos?search=${encodeURIComponent(query)}`,
        {
          signal: activeRequest.signal,
        },
      );
      const html = await response.text();
      const resultDocument = new DOMParser().parseFromString(html, "text/html");
      const nextRows = resultDocument.getElementById("cargos-list");
      const nextPagination = resultDocument.querySelector(
        ".table-footer-pagination",
      );
      const pagination = document.querySelector(".table-footer-pagination");

      if (!nextRows) return;

      cargosList.innerHTML = nextRows.innerHTML;
      if (pagination && nextPagination)
        pagination.innerHTML = nextPagination.innerHTML;

      filterVisibleRows();
      resetSelection();
      window.history.replaceState(
        {},
        "",
        query
          ? `/Clinica_Saas/cargos?search=${encodeURIComponent(query)}`
          : "/Clinica_Saas/cargos",
      );
    } catch (error) {
      if (error.name !== "AbortError")
        console.error("No se pudo buscar cargos:", error);
    }
  };

  if (searchForm && searchInput && cargosList) {
    searchForm.addEventListener("submit", (event) => {
      event.preventDefault();
      clearTimeout(debounceTimer);
      performSearch();
    });

    searchInput.addEventListener("input", () => {
      clearTimeout(debounceTimer);
      filterVisibleRows();
      debounceTimer = setTimeout(performSearch, 250);
    });
  }

  refreshIcons();
});
