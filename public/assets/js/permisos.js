document.addEventListener("DOMContentLoaded", function () {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  const rolSelect = document.getElementById("rol_id");
  if (rolSelect) {
    const fetchPermisos = (id) => {
      const form = document.createElement("form");
      form.method = "POST";
      form.action = "/Clinica_Saas/permisos";

      const input = document.createElement("input");
      input.type = "hidden";
      input.name = "rol_id";
      input.value = id;

      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    };

    const bindSelect = () => {
      if (typeof jQuery !== "undefined") {
        jQuery(document).on("change", "#rol_id", function () {
          fetchPermisos(jQuery(this).val());
        });
      } else {
        setTimeout(bindSelect, 100);
      }
    };
    bindSelect();
  }
  const form = document.getElementById("form-permisos");
  if (form) {
    form.addEventListener("submit", async function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      const btn = this.querySelector('button[type="submit"]');
      const btnText = btn.innerHTML;
      btn.innerHTML =
        '<i data-lucide="loader-2" class="w-[18px] animate-spin"></i> Guardando...';
      btn.disabled = true;
      if (typeof lucide !== "undefined") lucide.createIcons();
      try {
        const response = await fetch(this.action, {
          method: "POST",
          body: formData,
        });
        const result = await response.json();
        const showValidationModal = (msg, type = "error") => {
          const modal = document.querySelector("#validation-modal");
          const message = document.querySelector("#validation-modal-message");
          const closeBtn = document.querySelector("#validation-modal-close");
          const iconDiv = document.querySelector(".validation-modal__icon");

          if (modal && message) {
            message.innerHTML = msg;

            if (type === "success") {
              if (iconDiv) {
                iconDiv.style.backgroundColor = "#dcfce7";
                iconDiv.style.color = "#16a34a";
                iconDiv.innerHTML =
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>';
              }
              if (closeBtn) {
                closeBtn.style.backgroundColor = "#16a34a";
                closeBtn.style.borderColor = "#16a34a";
              }
            } else {
              if (iconDiv) {
                iconDiv.style.backgroundColor = "";
                iconDiv.style.color = "";
                iconDiv.innerHTML =
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" /></svg>';
              }
              if (closeBtn) {
                closeBtn.style.backgroundColor = "";
                closeBtn.style.borderColor = "";
              }
            }

            modal.classList.add("is-visible");

            if (closeBtn && !closeBtn.dataset.listenerAttached) {
              closeBtn.addEventListener("click", function () {
                modal.classList.remove("is-visible");
              });
              closeBtn.dataset.listenerAttached = "true";
            }
          } else {
            alert(msg.replace(/<br>/g, "\n"));
          }
        };

        if (result.success) {
          showValidationModal("Permisos guardados correctamente.", "success");
        } else {
          throw new Error(result.error || "Error desconocido");
        }
      } catch (error) {
        const modal = document.querySelector("#validation-modal");
        if (modal) {
          // Si ya existe la función la usamos
          const showValidationModal = (msg, type = "error") => {
            const message = document.querySelector("#validation-modal-message");
            const closeBtn = document.querySelector("#validation-modal-close");
            const iconDiv = document.querySelector(".validation-modal__icon");
            message.innerHTML = msg;
            if (iconDiv) {
              iconDiv.style.backgroundColor = "";
              iconDiv.style.color = "";
              iconDiv.innerHTML =
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" /></svg>';
            }
            if (closeBtn) {
              closeBtn.style.backgroundColor = "";
              closeBtn.style.borderColor = "";
            }
            modal.classList.add("is-visible");
            if (closeBtn && !closeBtn.dataset.listenerAttached) {
              closeBtn.addEventListener("click", () =>
                modal.classList.remove("is-visible"),
              );
              closeBtn.dataset.listenerAttached = "true";
            }
          };
          showValidationModal(error.message, "error");
        } else {
          alert("Error: " + error.message);
        }
      } finally {
        btn.innerHTML = btnText;
        btn.disabled = false;
        if (typeof lucide !== "undefined") lucide.createIcons();
      }
    });
  }
});
