document.addEventListener("DOMContentLoaded", () => {
  const flashError = document.getElementById("usuarios-container")?.dataset.flashError;
  if (flashError) window.ClinicaValidation.show("Validación", flashError);

  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  const searchInput = document.getElementById("search-usuarios-input");
  const searchForm = document.getElementById("search-usuarios-form");
  const usuariosList = document.getElementById("usuarios-list");

  let activeRequest;
  let debounceTimer;

  const filterVisibleRows = () => {
    const query = searchInput.value.trim().toLowerCase();
    const rows = [...usuariosList.querySelectorAll(".paciente-item")];
    let matches = 0;

    const previousEmptyState = usuariosList.querySelector(
      "[data-search-empty]",
    );
    if (previousEmptyState) previousEmptyState.remove();

    rows.forEach((row) => {
      const text = row.textContent.toLowerCase();
      const isMatch = !query || text.includes(query);
      row.hidden = !isMatch;
      if (isMatch) matches++;
    });

    if (query && rows.length > 0 && matches === 0) {
      const colspan = rows[0] ? rows[0].children.length : 4;
      usuariosList.insertAdjacentHTML(
        "beforeend",
        `
                <tr data-search-empty="true">
                    <td colspan="${colspan}" class="empty-state-cell">
                        <div class="empty-state-container">
                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none">
                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                <path d="M4 7C4 5.34 5.34 4 7 4h2.5c.83 0 1.62.33 2.21.91L13.29 6.5c.59.59 1.38.91 2.21.91H17c1.66 0 3 1.34 3 3V17c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7Z" fill="#e2e8f0" />
                                <path d="M2.5 12.5c0-.83.67-1.5 1.5-1.5h16c.83 0 1.5.67 1.5 1.5l-1.06 5.28A3.25 3.25 0 0 1 17.15 20.5H6.85a3.25 3.25 0 0 1-3.29-2.72L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" />
                            </svg>
                            <span class="empty-state-text">No se encontraron usuarios.</span>
                        </div>
                    </td>
                </tr>
            `,
      );
    }
  };

  const performSearch = async () => {
    const query = searchInput.value.trim();

    if (activeRequest) activeRequest.abort();
    activeRequest = new AbortController();

    try {
      const response = await fetch(
        `/Clinica_Saas/usuarios?search=${encodeURIComponent(query)}`,
        {
          signal: activeRequest.signal,
        },
      );
      const html = await response.text();
      const resultDocument = new DOMParser().parseFromString(html, "text/html");
      const nextRows = resultDocument.getElementById("usuarios-list");
      const nextPagination = resultDocument.querySelector(
        ".table-footer-pagination",
      );
      const pagination = document.querySelector(".table-footer-pagination");

      if (!nextRows) return;

      usuariosList.innerHTML = nextRows.innerHTML;
      if (pagination && nextPagination)
        pagination.innerHTML = nextPagination.innerHTML;

      filterVisibleRows();

      // reset selection
      selectedId = null;
      selectedState = null;
      if (editButton) {
        editButton.disabled = true;
        editButton.classList.add("opacity-50", "cursor-not-allowed");
        editButton.classList.remove("cursor-pointer", "opacity-100");
      }
      if (toggleButton) {
        toggleButton.disabled = true;
        toggleButton.classList.add("opacity-50", "cursor-not-allowed");
        toggleButton.classList.remove("cursor-pointer", "opacity-100");
        toggleButton.classList.remove("bg-emerald-500", "hover:bg-emerald-600");
        toggleButton.classList.add("bg-red-500", "hover:bg-red-600");
        textToggle.textContent = "Bloquear Acceso";
      }

      window.history.replaceState(
        {},
        "",
        query
          ? `/Clinica_Saas/usuarios?search=${encodeURIComponent(query)}`
          : "/Clinica_Saas/usuarios",
      );
    } catch (error) {
      if (error.name !== "AbortError")
        console.error("No se pudo buscar usuarios:", error);
    }
  };

  if (searchForm && searchInput && usuariosList) {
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

  const editButton = document.getElementById("btn-editar-usuario");
  const toggleButton = document.getElementById("btn-toggle-estado-usuario");
  const textToggle = document.getElementById("text-toggle-estado");
  let selectedId = null;
  let selectedState = null;

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#usuarios-list .paciente-item");
    if (row) {
      usuariosList.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });

      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      selectedId = row.dataset.id;
      selectedState = row.dataset.estado;

      if (editButton) {
        editButton.disabled = false;
        editButton.classList.remove("opacity-50", "cursor-not-allowed");
        editButton.classList.add("cursor-pointer", "opacity-100");
      }

      if (toggleButton) {
        toggleButton.disabled = false;
        toggleButton.classList.remove("opacity-50", "cursor-not-allowed");
        toggleButton.classList.add("cursor-pointer", "opacity-100");

        if (selectedState === "ACTIVO") {
          toggleButton.classList.remove(
            "bg-emerald-500",
            "hover:bg-emerald-600",
          );
          toggleButton.classList.add("bg-red-500", "hover:bg-red-600");
          textToggle.textContent = "Bloquear Acceso";
        } else {
          toggleButton.classList.remove("bg-red-500", "hover:bg-red-600");
          toggleButton.classList.add("bg-emerald-500", "hover:bg-emerald-600");
          textToggle.textContent = "Activar Acceso";
        }
      }
      return;
    }

    if (
      event.target.closest("#btn-editar-usuario") &&
      selectedId &&
      !editButton.disabled
    ) {
      window.ClinicaValidation.show("Validación", 'Funcionalidad de "Resetear Clave" en construcción...');
      return;
    }

    if (
      event.target.closest("#btn-toggle-estado-usuario") &&
      selectedId &&
      !toggleButton.disabled
    ) {
      let modal = document.getElementById("usr-status-modal");
      if (!modal) {
        document.body.insertAdjacentHTML(
          "beforeend",
          `
                    <div id="usr-status-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0 transition-opacity duration-200" style="background:rgba(31,41,55,.5)">
                        <div id="usr-status-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0 transition-all duration-200 dark:border dark:border-[#274365]">
                            <div class="flex items-start gap-4 mb-5">
                                <div id="usr-modal-icon" class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border">
                                    <i id="usr-modal-icon-lucide" class="w-6 h-6"></i>
                                </div>
                                <div class="pt-1">
                                    <h3 id="usr-modal-title" class="text-xl font-bold text-gray-900 dark:text-white"></h3>
                                    <p id="usr-modal-summary" class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]"></p>
                                    <p id="usr-modal-description" class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed"></p>
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-4 mt-6">
                                <button type="button" id="usr-modal-cancel" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-slate-500 hover:bg-slate-600 transition-colors">
                                    <i data-lucide="x" class="w-[18px]"></i>Cancelar
                                </button>
                                <button type="button" id="usr-modal-confirm" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white transition-colors"></button>
                            </div>
                        </div>
                    </div>
                `,
        );
        if (typeof lucide !== "undefined") lucide.createIcons();
        modal = document.getElementById("usr-status-modal");

        document
          .getElementById("usr-modal-cancel")
          .addEventListener("click", () => {
            modal.classList.add("opacity-0");
            document
              .getElementById("usr-status-modal-content")
              .classList.add("scale-95", "opacity-0");
            setTimeout(() => {
              modal.classList.add("hidden");
              modal.classList.remove("flex");
            }, 200);
          });
      }

      const isActivating = selectedState !== "ACTIVO";
      const modalIcon = document.getElementById("usr-modal-icon");
      const modalIconLucide = document.getElementById("usr-modal-icon-lucide");
      const confirmModalButton = document.getElementById("usr-modal-confirm");

      modalIcon.style.borderColor = isActivating ? "#a7f3d0" : "#fecaca";
      modalIcon.style.backgroundColor = isActivating ? "#ecfdf5" : "#fef2f2";
      modalIcon.style.color = isActivating ? "#059669" : "#ef4444";

      modalIconLucide.setAttribute(
        "data-lucide",
        isActivating ? "shield-check" : "shield-off",
      );

      document.getElementById("usr-modal-title").textContent = isActivating
        ? "¿Activar Acceso?"
        : "¿Bloquear Acceso?";
      document.getElementById("usr-modal-summary").textContent = isActivating
        ? "Se restaurará el acceso al sistema."
        : "Estás a punto de bloquear este usuario.";
      document.getElementById("usr-modal-description").textContent =
        isActivating
          ? "El usuario podrá iniciar sesión inmediatamente utilizando sus credenciales existentes."
          : "El usuario perderá acceso al sistema inmediatamente. Su historial no será eliminado y podrá ser reactivado luego.";

      confirmModalButton.style.background = isActivating
        ? "#059669"
        : "#dc2626";
      confirmModalButton.innerHTML = isActivating
        ? '<i data-lucide="check-circle" class="w-[18px]"></i>Activar'
        : '<i data-lucide="shield-off" class="w-[18px]"></i>Bloquear';

      if (typeof lucide !== "undefined") lucide.createIcons();

      modal.classList.remove("hidden");
      modal.classList.add("flex");
      setTimeout(() => {
        modal.classList.remove("opacity-0");
        document
          .getElementById("usr-status-modal-content")
          .classList.remove("scale-95", "opacity-0");
      }, 10);

      confirmModalButton.onclick = () => {
        const originalContent = confirmModalButton.innerHTML;
        confirmModalButton.disabled = true;
        confirmModalButton.innerHTML =
          '<i data-lucide="loader-2" class="w-[18px] animate-spin"></i>Procesando...';
        if (typeof lucide !== "undefined") lucide.createIcons();

        fetch("/Clinica_Saas/usuarios/toggle-estado", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: "id=" + encodeURIComponent(selectedId),
        })
          .then((r) => r.json())
          .then((data) => {
            if (data.success) {
              window.location.reload();
            } else {
              window.ClinicaValidation.show("Validación", data.message || "Error al cambiar el estado del usuario");
              confirmModalButton.disabled = false;
              confirmModalButton.innerHTML = originalContent;
              if (typeof lucide !== "undefined") lucide.createIcons();
            }
          })
          .catch((err) => {
            window.ClinicaValidation.show("Validación", "Error de red al intentar cambiar el estado");
            confirmModalButton.disabled = false;
            confirmModalButton.innerHTML = originalContent;
            if (typeof lucide !== "undefined") lucide.createIcons();
          });
      };
      return;
    }

    if (
      !event.target.closest("#usuarios-list") &&
      !event.target.closest("#btn-editar-usuario") &&
      !event.target.closest("#btn-toggle-estado-usuario")
    ) {
      selectedId = null;
      selectedState = null;
      usuariosList?.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });
      if (editButton) {
        editButton.disabled = true;
        editButton.classList.add("opacity-50", "cursor-not-allowed");
        editButton.classList.remove("cursor-pointer", "opacity-100");
      }
      if (toggleButton) {
        toggleButton.disabled = true;
        toggleButton.classList.add("opacity-50", "cursor-not-allowed");
        toggleButton.classList.remove("cursor-pointer", "opacity-100");

        toggleButton.classList.remove("bg-emerald-500", "hover:bg-emerald-600");
        toggleButton.classList.add("bg-red-500", "hover:bg-red-600");
        textToggle.textContent = "Bloquear Acceso";
      }
    }
  });
});
