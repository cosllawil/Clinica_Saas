document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  const searchInput = document.getElementById("search-roles-input");
  const searchForm = document.getElementById("search-roles-form");
  const rolesList = document.getElementById("roles-list");

  if (searchForm) {
    searchForm.addEventListener("submit", (e) => e.preventDefault());
  }

  if (searchInput && rolesList) {
    searchInput.addEventListener("input", () => {
      const query = searchInput.value.trim().toLowerCase();
      const rows = [...rolesList.querySelectorAll(".paciente-item")];
      let matches = 0;

      const previousEmptyState = rolesList.querySelector("[data-search-empty]");
      if (previousEmptyState) previousEmptyState.remove();

      rows.forEach((row) => {
        const text = row.textContent.toLowerCase();
        const isMatch = !query || text.includes(query);
        row.hidden = !isMatch;
        if (isMatch) matches++;
      });

      if (query && rows.length > 0 && matches === 0) {
        rolesList.insertAdjacentHTML(
          "beforeend",
          `
                    <tr data-search-empty="true">
                        <td colspan="3" class="empty-state-cell">
                            <div class="empty-state-container">
                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none">
                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                    <path d="M4 7C4 5.34 5.34 4 7 4h2.5c.83 0 1.62.33 2.21.91L13.29 6.5c.59.59 1.38.91 2.21.91H17c1.66 0 3 1.34 3 3V17c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7Z" fill="#e2e8f0" />
                                    <path d="M2.5 12.5c0-.83.67-1.5 1.5-1.5h16c.83 0 1.5.67 1.5 1.5l-1.06 5.28A3.25 3.25 0 0 1 17.15 20.5H6.85a3.25 3.25 0 0 1-3.29-2.72L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" />
                                </svg>
                                <span class="empty-state-text">No se encontraron los roles.</span>
                            </div>
                        </td>
                    </tr>
                `,
        );
      }
    });
  }

  const editButton = document.getElementById("btn-editar-rol");
  const toggleButton = document.getElementById("btn-toggle-estado-rol");
  const textToggle = document.getElementById("text-toggle-estado");
  let selectedRoleId = null;
  let selectedRoleState = null;

  document.addEventListener("click", (event) => {
    const row = event.target.closest("#roles-list .paciente-item");
    if (row) {
      rolesList.querySelectorAll(".paciente-item").forEach((item) => {
        item.classList.remove("selected");
        item.setAttribute("aria-selected", "false");
      });

      row.classList.add("selected");
      row.setAttribute("aria-selected", "true");
      selectedRoleId = row.dataset.id;
      selectedRoleState = parseInt(row.dataset.estado, 10);

      if (editButton) {
        editButton.disabled = false;
        editButton.classList.remove("opacity-50", "cursor-not-allowed");
        editButton.classList.add("cursor-pointer", "opacity-100");
      }

      if (toggleButton) {
        toggleButton.disabled = false;
        toggleButton.classList.remove("opacity-50", "cursor-not-allowed");
        toggleButton.classList.add("cursor-pointer", "opacity-100");

        if (selectedRoleState === 1) {
          toggleButton.classList.remove(
            "bg-emerald-500",
            "hover:bg-emerald-600",
          );
          toggleButton.classList.add("bg-red-500", "hover:bg-red-600");
          textToggle.textContent = "Desactivar Rol";
        } else {
          toggleButton.classList.remove("bg-red-500", "hover:bg-red-600");
          toggleButton.classList.add("bg-emerald-500", "hover:bg-emerald-600");
          textToggle.textContent = "Activar Rol";
        }
      }
      return;
    }

    if (
      event.target.closest("#btn-editar-rol") &&
      selectedRoleId &&
      !editButton.disabled
    ) {
      window.location.href = `/Clinica_Saas/nuevo-rol/editar?id=${encodeURIComponent(selectedRoleId)}`;
      return;
    }

    if (
      event.target.closest("#btn-toggle-estado-rol") &&
      selectedRoleId &&
      !toggleButton.disabled
    ) {
      let modal = document.getElementById("rol-status-modal");
      if (!modal) {
        document.body.insertAdjacentHTML(
          "beforeend",
          `
                    <div id="rol-status-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0 transition-opacity duration-200" style="background:rgba(31,41,55,.5)">
                        <div id="rol-status-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0 transition-all duration-200 dark:border dark:border-[#274365]">
                            <div class="flex items-start gap-4 mb-5">
                                <div id="rol-modal-icon" class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border">
                                    <i id="rol-modal-icon-lucide" class="w-6 h-6"></i>
                                </div>
                                <div class="pt-1">
                                    <h3 id="rol-modal-title" class="text-xl font-bold text-gray-900 dark:text-white"></h3>
                                    <p id="rol-modal-summary" class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]"></p>
                                    <p id="rol-modal-description" class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed"></p>
                                </div>
                            </div>
                            <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
                                <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                                <p id="rol-modal-note" class="text-[14.5px] font-medium leading-snug"></p>
                            </div>
                            <div class="flex items-center justify-end gap-4">
                                <button type="button" id="rol-modal-cancel" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                                    <i data-lucide="x" class="w-[18px]"></i>Cancelar
                                </button>
                                <button type="button" id="rol-modal-confirm" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white transition-colors"></button>
                            </div>
                        </div>
                    </div>
                `,
        );
        if (typeof lucide !== "undefined") lucide.createIcons();
        modal = document.getElementById("rol-status-modal");

        document
          .getElementById("rol-modal-cancel")
          .addEventListener("click", () => {
            modal.classList.add("opacity-0");
            document
              .getElementById("rol-status-modal-content")
              .classList.add("scale-95", "opacity-0");
            setTimeout(() => {
              modal.classList.add("hidden");
              modal.classList.remove("flex");
            }, 200);
          });
      }

      const isActivating = selectedRoleState === 0;
      const modalIcon = document.getElementById("rol-modal-icon");
      const modalIconLucide = document.getElementById("rol-modal-icon-lucide");
      const confirmModalButton = document.getElementById("rol-modal-confirm");

      modalIcon.style.borderColor = isActivating ? "#a7f3d0" : "#fecaca";
      modalIcon.style.backgroundColor = isActivating ? "#ecfdf5" : "#fef2f2";
      modalIcon.style.color = isActivating ? "#059669" : "#ef4444";

      modalIconLucide.setAttribute(
        "data-lucide",
        isActivating ? "check-circle" : "ban",
      );

      document.getElementById("rol-modal-title").textContent = isActivating
        ? "¿Activar Rol?"
        : "¿Desactivar Rol?";
      document.getElementById("rol-modal-summary").textContent = isActivating
        ? "Estás a punto de activar este rol."
        : "Estás a punto de desactivar este rol.";
      document.getElementById("rol-modal-description").textContent =
        isActivating
          ? "Esta acción volverá a hacer visible el rol en los listados y permitirá su asignación."
          : "Esta acción ocultará el rol de los listados y ya no estará disponible para nuevas asignaciones.";
      document.getElementById("rol-modal-note").textContent = isActivating
        ? "Nota: Podrás desactivarlo nuevamente si lo necesitas."
        : "Nota: Podrás reactivarlo en cualquier momento si tienes los permisos necesarios.";

      confirmModalButton.style.background = isActivating
        ? "#059669"
        : "#dc2626";
      confirmModalButton.innerHTML = isActivating
        ? '<i data-lucide="check-circle" class="w-[18px]"></i>Activar'
        : '<i data-lucide="ban" class="w-[18px]"></i>Desactivar';

      if (typeof lucide !== "undefined") lucide.createIcons();

      modal.classList.remove("hidden");
      modal.classList.add("flex");
      setTimeout(() => {
        modal.classList.remove("opacity-0");
        document
          .getElementById("rol-status-modal-content")
          .classList.remove("scale-95", "opacity-0");
      }, 10);

      confirmModalButton.onclick = () => {
        const originalContent = confirmModalButton.innerHTML;
        confirmModalButton.disabled = true;
        confirmModalButton.innerHTML =
          '<i data-lucide="loader-2" class="w-[18px] animate-spin"></i>Procesando...';
        if (typeof lucide !== "undefined") lucide.createIcons();

        fetch("/Clinica_Saas/roles/toggle-estado", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: "id=" + encodeURIComponent(selectedRoleId),
        })
          .then((r) => r.json())
          .then((data) => {
            if (data.success) {
              window.location.reload();
            } else {
              alert(data.message || "Error al cambiar el estado del rol");
              confirmModalButton.disabled = false;
              confirmModalButton.innerHTML = originalContent;
              if (typeof lucide !== "undefined") lucide.createIcons();
            }
          })
          .catch((err) => {
            alert("Error de red al intentar cambiar el estado");
            confirmModalButton.disabled = false;
            confirmModalButton.innerHTML = originalContent;
            if (typeof lucide !== "undefined") lucide.createIcons();
          });
      };
      return;
    }

    if (
      !event.target.closest("#roles-list") &&
      !event.target.closest("#btn-editar-rol") &&
      !event.target.closest("#btn-toggle-estado-rol")
    ) {
      selectedRoleId = null;
      selectedRoleState = null;
      rolesList?.querySelectorAll(".paciente-item").forEach((item) => {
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
        textToggle.textContent = "Desactivar Rol";
      }
    }
  });
});
