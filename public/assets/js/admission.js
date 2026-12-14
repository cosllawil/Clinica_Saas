document.addEventListener("DOMContentLoaded", () => {
  const module = document.getElementById("admission-module");
  const modal = document.getElementById("admission-detail-modal");
  const feedback = document.getElementById("admission-feedback");
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? "";
  const searchForm = document.getElementById("search-admission-form");
  const searchInput = document.getElementById("search-admission-input");

  if (typeof jQuery !== "undefined" && $.fn.select2) {
    $(".select2-admission").select2({
      theme: "perfil-select",
      width: "100%",
      minimumResultsForSearch: 0,
    });

    $(".select2-admission").on("change", function () {
      refreshAdmissionResults();
    });

    const dateInput = document.getElementById("admission-fecha");
    if (dateInput) {
      dateInput.addEventListener("change", refreshAdmissionResults);
    }
  }

  if (!module || !modal) return;
  if (typeof lucide !== "undefined") lucide.createIcons();

  const escapeHtml = (value) =>
    String(value ?? "—")
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");

  const showFeedback = (message, type = "success") => {
    if (!feedback) return;
    feedback.textContent = message;
    feedback.className = `admission-feedback admission-feedback--${type}`;
    window.setTimeout(() => feedback.classList.add("hidden"), 5000);
  };

  const closeModal = () => {
    const modalContent = document.getElementById(
      "admission-detail-modal-content",
    );
    if (modalContent) {
      modalContent.classList.remove("scale-100", "opacity-100");
      modalContent.classList.add("scale-95", "opacity-0");
    }
    modal.classList.remove("opacity-100");
    modal.classList.add("opacity-0");
    setTimeout(() => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
      document.body.style.overflow = "";
    }, 300);
  };

  const openModal = () => {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.style.overflow = "hidden";

    // Trigger reflow
    void modal.offsetWidth;

    modal.classList.remove("opacity-0");
    modal.classList.add("opacity-100");

    const modalContent = document.getElementById(
      "admission-detail-modal-content",
    );
    if (modalContent) {
      modalContent.classList.remove("scale-95", "opacity-0");
      modalContent.classList.add("scale-100", "opacity-100");
    }

    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const renderDetail = (data) => {
    const patientName = [
      data.apellido_paterno,
      data.apellido_materno,
      data.paciente_nombres,
    ]
      .filter(Boolean)
      .join(" ");

    // Populate Patient Info
    document.getElementById("admission-detail-nombre").textContent =
      patientName;
    document.getElementById("admission-detail-dni").textContent =
      data.numero_documento || "No reg.";
    document.getElementById("admission-detail-fnac").textContent =
      data.fecha_nacimiento
        ? data.fecha_nacimiento.split("-").reverse().join("/")
        : "No reg.";
    document.getElementById("admission-detail-sexo").textContent =
      data.sexo === "M"
        ? "Masculino"
        : data.sexo === "F"
          ? "Femenino"
          : data.sexo || "N/A";

    const avatarContainer = document.getElementById(
      "admission-detail-avatar-container",
    );
    if (avatarContainer) {
      if (data.foto) {
        avatarContainer.innerHTML = `<img src="${escapeHtml(data.foto)}" class="w-full h-full object-cover" alt="Foto">`;
      } else {
        avatarContainer.innerHTML = `<i data-lucide="user" class="w-6 h-6"></i>`;
      }
    }

    // Populate Form Inputs
    const setSelectValue = (id, text) => {
      const el = document.getElementById(id);
      if (!el) return;
      if (el.tagName === "INPUT") {
        el.value = text;
      } else {
        el.innerHTML = `<option value="${escapeHtml(text)}">${escapeHtml(text)}</option>`;
        if (typeof jQuery !== "undefined" && $.fn.select2) {
          $(el).select2({
            theme: "perfil-select",
            width: "100%",
            minimumResultsForSearch: Infinity,
          });
        }
      }
    };

    const numeroCitaEl = document.getElementById(
      "admission-detail-numero-cita",
    );
    if (numeroCitaEl) numeroCitaEl.value = data.codigo_cita || "Sin código";
    setSelectValue(
      "admission-detail-estado",
      data.admitido ? "ADMITIDO" : data.cita_estado || "",
    );
    const especialidadInput = document.getElementById(
      "admission-detail-especialidad-input",
    );
    if (especialidadInput) {
      especialidadInput.value = data.especialidad_nombre || "Sin especialidad";
    }

    const motivoEl = document.getElementById("admission-detail-motivo");
    if (motivoEl) motivoEl.value = data.observacion || "";

    const registradoPorEl = document.getElementById(
      "admission-detail-registrado-por",
    );
    if (registradoPorEl) {
      registradoPorEl.value = data.usuario_nombre || "No registrado";
    }

    const registradoFechaEl = document.getElementById(
      "admission-detail-registrado-fecha",
    );
    if (registradoFechaEl) {
      let formattedDate = "Desconocido";
      if (data.created_at) {
        const parts = data.created_at.split(" ");
        const dateParts = parts[0].split("-");
        if (dateParts.length === 3) {
          formattedDate = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
          if (parts.length > 1) {
            formattedDate += ` ${parts[1]}`;
          }
        } else {
          formattedDate = data.created_at;
        }
      }
      registradoFechaEl.value = formattedDate;
    }

    // Populate Programmed Attention Inputs
    const servicioText = `${data.servicio_nombre || ""}${data.especialidad_nombre ? ` - ${data.especialidad_nombre}` : ""}`;
    setSelectValue("admission-detail-servicio", servicioText);
    setSelectValue("admission-detail-medico", data.medico_nombre || "");
    const consultorioText = data.consultorio_nombre
      ? `${data.consultorio_nombre}${data.consultorio_codigo ? ` (${data.consultorio_codigo})` : ""}`
      : "Sin asignar";
    setSelectValue("admission-detail-consultorio", consultorioText);

    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  let searchTimer;
  let searchRequest;
  let currentResultsUrl = window.location.href;
  async function refreshAdmissionResults(url = null, paymentOnly = false) {
    if (!searchForm) return;

    if (paymentOnly && searchRequest) return;
    searchRequest?.abort();
    searchRequest = new AbortController();
    const request = searchRequest;

    let targetUrl;
    if (typeof url === "string" && url) {
      targetUrl = url;
    } else {
      const query = new URLSearchParams(
        new FormData(document.getElementById("admission-filters-form")),
      );
      if (searchInput) {
        query.set("search", searchInput.value);
      }
      targetUrl = `${searchForm.action}?${query.toString()}`;
    }

    try {
      const response = await fetch(targetUrl, {
        credentials: "same-origin",
        signal: searchRequest.signal,
      });
      if (!response.ok) throw new Error("No se pudo buscar las citas.");

      const documentResponse = new DOMParser().parseFromString(
        await response.text(),
        "text/html",
      );
      const nextRows = documentResponse.getElementById("admission-list");
      const currentRows = document.getElementById("admission-list");
      const nextPagination = documentResponse.querySelector(
        ".admission-pagination",
      );
      const currentPagination = document.querySelector(".admission-pagination");

      if (!nextRows || !currentRows || !nextPagination || !currentPagination) {
        throw new Error("No se pudo actualizar la tabla de admisión.");
      }

      if (paymentOnly) {
        const incoming = new Map([...nextRows.querySelectorAll('[data-admission-row]')].map(row => [row.dataset.admissionRow, row]));
        for (const row of currentRows.querySelectorAll('[data-admission-row]')) {
          const next = incoming.get(row.dataset.admissionRow);
          if (!next) continue;
          row.dataset.porPagar = next.dataset.porPagar;
          row.dataset.admitted = next.dataset.admitted;
          const badge = row.querySelector('[data-admission-payment]');
          const nextBadge = next.querySelector('[data-admission-payment]');
          if (badge && nextBadge) badge.innerHTML = nextBadge.innerHTML;
          const status = row.querySelector('[data-admission-status]');
          const nextStatus = next.querySelector('[data-admission-status]');
          if (status && nextStatus) status.innerHTML = nextStatus.innerHTML;
          if (row.dataset.admissionRow === selectedUuid) updateAdmitButton(row);
        }
        return;
      }
      currentResultsUrl = targetUrl;
      currentRows.innerHTML = nextRows.innerHTML;
      currentPagination.replaceWith(nextPagination);
      if (typeof lucide !== "undefined") lucide.createIcons();

      selectedUuid = null;
      if (btnMostrar) {
        btnMostrar.disabled = true;
        btnMostrar.classList.add("opacity-50", "cursor-not-allowed");
      }
      if (btnAdmitir) {
        btnAdmitir.disabled = true;
        btnAdmitir.classList.add("opacity-50", "cursor-not-allowed");
      }

      bindPaginationLinks();
    } catch (error) {
      if (!paymentOnly && error.name !== "AbortError") {
        showFeedback(error.message || "No se pudo buscar las citas.", "error");
      }
    } finally {
      if (searchRequest === request) searchRequest = null;
    }
  }

  function bindPaginationLinks() {
    document
      .querySelectorAll(".admission-pagination .btn-page-link")
      .forEach((link) => {
        link.addEventListener("click", (e) => {
          e.preventDefault();
          refreshAdmissionResults(link.href);
        });
      });
  }

  bindPaginationLinks();

  searchForm?.addEventListener("submit", (event) => {
    event.preventDefault();
    refreshAdmissionResults();
  });

  searchInput?.addEventListener("input", () => {
    window.clearTimeout(searchTimer);
    searchTimer = window.setTimeout(refreshAdmissionResults, 300);
  });

  let selectedUuid = null;
  const btnMostrar = document.getElementById("btn-agregar-seguro");
  const btnAdmitir = document.getElementById("btn-ficha-afiliacion");
  const btnImprimir = document.getElementById("btn-imprimir-ticket");

  function updateAdmitButton(row) {
    const isAdmitted = row.dataset.admitted === 'true';
    const isToday = row.dataset.today === 'true';
    const isPorPagar = row.dataset.porPagar === 'true';
      if (btnAdmitir) {
        if (isAdmitted || !isToday || isPorPagar) {
          btnAdmitir.disabled = true;
          if (isAdmitted) {
            btnAdmitir.title = "El paciente ya fue admitido";
          } else if (isPorPagar) {
            btnAdmitir.title = "Valide el seguro y el pago de la cita";
          } else {
            btnAdmitir.title = "Solo se pueden admitir citas del día actual";
          }
          btnAdmitir.classList.add("opacity-50", "cursor-not-allowed");
        } else {
          btnAdmitir.disabled = false;
          btnAdmitir.title = "";
          btnAdmitir.classList.remove("opacity-50", "cursor-not-allowed");
        }
      }
  }
  function refreshPaymentStatus() {
    if (document.hidden || !document.getElementById('admit-modal')?.classList.contains('hidden') || !modal.classList.contains('hidden')) return;
    refreshAdmissionResults(currentResultsUrl, true);
  }
  window.addEventListener('focus', refreshPaymentStatus);
  document.addEventListener('visibilitychange', refreshPaymentStatus);
  window.setInterval(refreshPaymentStatus, 10000);

  module.addEventListener("click", (event) => {
    const row = event.target.closest(".paciente-item");
    if (row) {
      const rows = document.querySelectorAll(".paciente-item");
      rows.forEach((r) => r.classList.remove("selected"));
      row.classList.add("selected");

      selectedUuid = row.getAttribute("data-admission-row");
      const isAdmitted = row.getAttribute("data-admitted") === "true";
      const isToday = row.getAttribute("data-today") === "true";
      const isPorPagar = row.getAttribute("data-por-pagar") === "true";

      if (btnMostrar) {
        btnMostrar.disabled = false;
        btnMostrar.classList.remove("opacity-50", "cursor-not-allowed");
      }

      if (btnImprimir) {
        btnImprimir.disabled = false;
        btnImprimir.classList.remove("opacity-50", "cursor-not-allowed");
      }

      updateAdmitButton(row);
    } else {
      const isInteractive = event.target.closest(
        "button, a, input, select, .modal-overlay, #admission-detail-modal, #ticket-modal, .select2-container, .admission-filters",
      );
      if (!isInteractive) {
        const rows = document.querySelectorAll(".paciente-item");
        rows.forEach((r) => r.classList.remove("selected"));
        selectedUuid = null;
        if (btnMostrar) {
          btnMostrar.disabled = true;
          btnMostrar.classList.add("opacity-50", "cursor-not-allowed");
        }
        if (btnImprimir) {
          btnImprimir.disabled = true;
          btnImprimir.classList.add("opacity-50", "cursor-not-allowed");
        }
        if (btnAdmitir) {
          btnAdmitir.disabled = true;
          btnAdmitir.title = "";
          btnAdmitir.classList.add("opacity-50", "cursor-not-allowed");
        }
      }
    }
  });

  if (btnMostrar) {
    btnMostrar.addEventListener("click", async () => {
      if (!selectedUuid) return;
      btnMostrar.disabled = true;
      try {
        const response = await fetch(
          `/Clinica_Saas/admision/detalle?uuid=${encodeURIComponent(selectedUuid)}`,
          {
            headers: { Accept: "application/json" },
            credentials: "same-origin",
          },
        );
        const payload = await response.json();
        if (!response.ok || !payload.success)
          throw new Error(payload.message || "No se pudo consultar la cita.");
        renderDetail(payload.data);
        openModal();
      } catch (error) {
        showFeedback(error.message || "No se pudo consultar la cita.", "error");
      } finally {
        btnMostrar.disabled = false;
      }
    });
  }

  if (btnAdmitir) {
    btnAdmitir.addEventListener("click", () => {
      if (!selectedUuid || btnAdmitir.disabled) return;

      const admitModal = document.getElementById("admit-modal");
      const admitModalContent = document.getElementById("admit-modal-content");
      const btnCancel = document.getElementById("btn-cancel-admit");
      const btnConfirm = document.getElementById("btn-confirm-admit");

      if (admitModal && btnConfirm) {
        admitModal.classList.remove("hidden");
        admitModal.classList.add("flex");
        void admitModal.offsetWidth;
        admitModal.classList.remove("opacity-0");
        admitModalContent.classList.remove("scale-95", "opacity-0");
        admitModalContent.classList.add("scale-100", "opacity-100");

        const closeModal = () => {
          admitModal.classList.add("opacity-0");
          admitModalContent.classList.remove("scale-100", "opacity-100");
          admitModalContent.classList.add("scale-95", "opacity-0");
          setTimeout(() => {
            admitModal.classList.remove("flex");
            admitModal.classList.add("hidden");
          }, 300);
        };

        const handleCancel = () => {
          closeModal();
          btnCancel?.removeEventListener("click", handleCancel);
          btnConfirm.removeEventListener("click", handleConfirm);
        };

        const handleConfirm = async () => {
          btnConfirm.disabled = true;
          btnConfirm.innerHTML =
            '<i data-lucide="loader-2" class="w-[18px] h-[18px] animate-spin"></i> Admitiendo...';
          if (typeof lucide !== "undefined") lucide.createIcons();

          try {
            const formData = new FormData();
            formData.set("uuid", selectedUuid);
            formData.set("_csrf", csrf);
            const response = await fetch("/Clinica_Saas/admision/admitir", {
              method: "POST",
              body: formData,
              headers: { Accept: "application/json", "X-CSRF-Token": csrf },
              credentials: "same-origin",
            });
            const payload = await response.json();
            if (!response.ok || !payload.success)
              throw new Error(
                payload.message || "No se pudo realizar la admisión.",
              );

            const row = document.querySelector(
              `.paciente-item[data-admission-row="${selectedUuid}"]`,
            );
            if (row) {
              row.setAttribute("data-admitted", "true");
              const statusCell = row.querySelector("[data-admission-status]");
              if (statusCell)
                statusCell.innerHTML =
                  '<span class="badge" style="background-color: #dbeafe; color: #1e40af; border: none;">Admitido</span>';

              btnAdmitir.disabled = true;
              btnAdmitir.title = "El paciente ya fue admitido";
              btnAdmitir.classList.add("opacity-50", "cursor-not-allowed");
            }
            if (typeof lucide !== "undefined") lucide.createIcons();
            showFeedback(payload.message, "success");
            closeModal();
          } catch (error) {
            showFeedback(
              error.message || "No se pudo realizar la admisión.",
              "error",
            );
          } finally {
            btnConfirm.disabled = false;
            btnConfirm.innerHTML =
              '<i data-lucide="check" class="w-[18px] h-[18px]"></i> Sí, admitir';
            if (typeof lucide !== "undefined") lucide.createIcons();
            btnCancel?.removeEventListener("click", handleCancel);
            btnConfirm.removeEventListener("click", handleConfirm);
          }
        };

        btnCancel?.addEventListener("click", handleCancel);
        btnConfirm.addEventListener("click", handleConfirm);
      }
    });
  }

  if (btnImprimir) {
    btnImprimir.addEventListener("click", () => {
      if (!selectedUuid) return;
      openTicketModal(selectedUuid);
    });
  }

  const btnDetailImprimir = document.getElementById(
    "btn-detail-imprimir-ticket",
  );
  if (btnDetailImprimir) {
    btnDetailImprimir.addEventListener("click", () => {
      if (!selectedUuid) return;
      openTicketModal(selectedUuid);
    });
  }

  const btnPrintTicket = document.getElementById("btn-print-ticket");
  if (btnPrintTicket) {
    btnPrintTicket.addEventListener("click", () => {
      printTicket();
    });
  }

  const btnCloseTicketElements = document.querySelectorAll(".btn-close-ticket");
  btnCloseTicketElements.forEach((btn) => {
    btn.addEventListener("click", () => {
      closeTicketModal();
    });
  });

  const ticketModalBackdrop = document.getElementById("ticket-modal");
  if (ticketModalBackdrop) {
    ticketModalBackdrop.addEventListener("click", (event) => {
      if (event.target === ticketModalBackdrop) closeTicketModal();
    });
    ticketModalBackdrop.addEventListener("contextmenu", (event) => {
      event.preventDefault();
      return false;
    });
  }

  modal.addEventListener("click", (event) => {
    if (event.target === modal) {
      closeModal();
      return;
    }
    if (event.target.closest("[data-admission-close]")) {
      closeModal();
    }
  });

  document.querySelectorAll("[data-admission-close]").forEach((btn) => {
    btn.addEventListener("click", closeModal);
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      const ticketModal = document.getElementById("ticket-modal");
      if (ticketModal && !ticketModal.classList.contains("hidden")) {
        closeTicketModal();
      } else if (modal && !modal.classList.contains("hidden")) {
        closeModal();
      }
    }
  });
});

function openTicketModal(uuid) {
  const modal = document.getElementById("ticket-modal");
  const loading = document.getElementById("ticket-loading");
  const content = document.getElementById("ticket-content-container");

  if (!modal || !content) return;

  if (window.lucide && typeof window.lucide.createIcons === "function") {
    window.lucide.createIcons();
  }

  modal.classList.remove("hidden");
  modal.classList.add("flex");
  setTimeout(() => {
    modal.classList.remove("opacity-0");
    modal.classList.add("opacity-100");
  }, 10);

  if (loading) {
    loading.classList.remove("hidden");
    loading.classList.add("flex");
  }
  content.innerHTML = "";

  const url =
    "/Clinica_Saas/citas/ticket-pdf?uuid=" +
    encodeURIComponent(uuid) +
    "&_ts=" +
    Date.now();

  const print = document.getElementById("btn-print-ticket");
  window.RecipePdfViewer.open(content, loading, print, url + "&pdf=1", "Ticket de cita", "ticket");
}

function closeTicketModal() {
  const modal = document.getElementById("ticket-modal");
  if (!modal) return;
  modal.classList.remove("opacity-100");
  modal.classList.add("opacity-0");
  setTimeout(() => {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    const content = document.getElementById("ticket-content-container");
    if (content) {
      window.RecipePdfViewer.clear(content);
      content.replaceChildren();
    }
  }, 300);
}

function printTicket() {
  window.RecipePdfViewer.print(document.getElementById("ticket-content-container"));
}
