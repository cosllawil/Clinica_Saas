document.addEventListener("DOMContentLoaded", () => {
  const canAttend=document.getElementById("consulta-externa-module")?.dataset.canAttend === "1";
  let selectedUuid = null;
  let selectedEstado = null;

  const btnAtender = document.getElementById("btn-atender-paciente");
  const btnEditar = document.getElementById("btn-editar-atencion");
  const btnVerHistorial = document.getElementById("btn-ver-historial");
  const feedbackEl = document.getElementById("consulta-feedback");

  const tableBody = document.getElementById("consulta-list");
  const searchInput = document.getElementById("search-consulta-input");
  const filtersForm = document.getElementById("consulta-filters-form");
  filtersForm?.addEventListener("submit", (event) => event.preventDefault());
  const fechaInput = document.getElementById("filter-fecha");
  const doctorInput = document.getElementById("filter-profesional");
  const estadoSelect = document.getElementById("filter-estado");

  const getSystemToday = () => {
    const todayAttr = fechaInput?.getAttribute("data-today");
    if (todayAttr) return todayAttr;
    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, "0");
    const d = String(now.getDate()).padStart(2, "0");
    return `${y}-${m}-${d}`;
  };

  const isDateToday = () => {
    const selectedDate = fechaInput?.value;
    const systemToday = getSystemToday();
    return Boolean(selectedDate && selectedDate === systemToday);
  };

  const resetActionButtons = () => {
    selectedUuid = null;
    selectedEstado = null;
    if (btnAtender) {
      btnAtender.disabled = true;
      btnAtender.classList.add("opacity-50", "cursor-not-allowed");
      btnAtender.removeAttribute("title");
      btnAtender.innerHTML =
        '<i data-lucide="stethoscope" class="w-[18px] h-[18px] stroke-[2.5]"></i> Iniciar Atención';
    }
    if (btnEditar) {
      btnEditar.disabled = true;
      btnEditar.classList.add("opacity-50", "cursor-not-allowed");
      btnEditar.removeAttribute("title");
    }
    
    if (btnVerHistorial) {
      btnVerHistorial.disabled = true;
      btnVerHistorial.classList.add("opacity-50", "cursor-not-allowed");
      btnVerHistorial.removeAttribute("title");
    }
    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const showFeedback = (msg, type = "success") => {
    if (!feedbackEl) return;
    feedbackEl.className = `ce-shared-feedback ce-shared-feedback--${type}`;
    feedbackEl.textContent = msg;
    feedbackEl.classList.remove("hidden");
    feedbackEl.scrollIntoView({ behavior: "smooth", block: "nearest" });
    setTimeout(() => {
      feedbackEl.classList.add("hidden");
    }, 5000);
  };

  document.getElementById("consulta-list")?.addEventListener("click", (e) => {
    const row = e.target.closest(".paciente-item");
    if (!row) return;

    document
      .querySelectorAll(".paciente-item")
      .forEach((r) => r.classList.remove("selected"));
    row.classList.add("selected");

    selectedUuid = row.getAttribute("data-atencion-row");
    selectedEstado = row.getAttribute("data-atencion-estado");
    const isToday = row.getAttribute("data-today") === "true" || isDateToday();

    if (btnVerHistorial) {
      btnVerHistorial.disabled = false;
      btnVerHistorial.classList.remove("opacity-50", "cursor-not-allowed");
      btnVerHistorial.title = "Ver atención médica (modo lectura)";
    }

    const hasAttention=Number(row.dataset.atencionId)>0;
    const writable=canAttend && (row.dataset.ownAttention === "1" || row.dataset.canTake === "1" || row.dataset.adminManage === "1") && ["ABIERTA","EN_ATENCION"].includes(selectedEstado);
    if(btnVerHistorial && !hasAttention)btnVerHistorial.disabled=true;
    if (isToday && writable) {
      if (btnAtender) {
        btnAtender.disabled = selectedEstado !== "ABIERTA";
        btnAtender.classList.toggle("opacity-50", btnAtender.disabled);
        btnAtender.classList.toggle("cursor-not-allowed", btnAtender.disabled);
        btnAtender.removeAttribute("title");
        btnAtender.innerHTML =
          '<i data-lucide="stethoscope" class="w-[18px] h-[18px] stroke-[2.5]"></i> Iniciar Atención';
      }

      if (btnEditar) {
        btnEditar.disabled = selectedEstado !== "EN_ATENCION";
        btnEditar.classList.toggle("opacity-50", btnEditar.disabled);
        btnEditar.classList.toggle("cursor-not-allowed", btnEditar.disabled);
        btnEditar.removeAttribute("title");
      }

      
    } else {
      const msgBloqueo =
        !canAttend ? "Modo consulta" : !writable ? "Atención cerrada o fuera de sus permisos" : "Solo se pueden atender y llamar citas de la fecha actual";
      if (btnAtender) {
        btnAtender.disabled = true;
        btnAtender.classList.add("opacity-50", "cursor-not-allowed");
        btnAtender.title = msgBloqueo;
        btnAtender.innerHTML =
          '<i data-lucide="stethoscope" class="w-[18px] h-[18px] stroke-[2.5]"></i> Iniciar Atención';
      }

      if (btnEditar) {
        btnEditar.disabled = true;
        btnEditar.classList.add("opacity-50", "cursor-not-allowed");
        btnEditar.title = msgBloqueo;
      }

      
    }

    
    if (typeof lucide !== "undefined") lucide.createIcons();
  });

  document.addEventListener("click", (e) => {
    if (
      e.target.closest(
        "#validation-modal, #consulta-list, #btn-atender-paciente, #btn-editar-atencion, #btn-ver-historial, .ce-shared-filters",
      )
    )
      return;
    document
      .querySelectorAll(".paciente-item")
      .forEach((r) => r.classList.remove("selected"));
    resetActionButtons();
  });

  let searchTimer = null;
  let filterRequest = null;
  let isUpdatingFilters = false;

  async function refreshConsultaResults(targetUrl = null) {
    if (!tableBody) return;

    filterRequest?.abort();
    const current = new AbortController();
    filterRequest = current;

    let fetchUrl;
    if (typeof targetUrl === "string" && targetUrl) {
      fetchUrl = targetUrl;
    } else {
      const params = new URLSearchParams();
      if (fechaInput?.value) params.set("fecha", fechaInput.value);
      if (doctorInput?.value) params.set("profesional_id", doctorInput.value);
      if (estadoSelect?.value) params.set("estado", estadoSelect.value);
      if (searchInput?.value) params.set("search", searchInput.value.trim());
      fetchUrl = `/Clinica_Saas/consulta-externa?${params.toString()}`;
    }

    tableBody.setAttribute("aria-busy", "true");
    const closeLoading = window.ClinicaSearchLoading.begin("Buscando pacientes...", current.signal);

    try {
      const res = await fetch(fetchUrl, {
        credentials: "same-origin",
        signal: current.signal,
        cache: "no-store",
        headers: { "X-Requested-With": "XMLHttpRequest" },
      });
      if (!res.ok)
        throw new Error("Error al actualizar la lista de pacientes.");

      const html = await res.text();
      const doc = new DOMParser().parseFromString(html, "text/html");

      const newTable = doc.getElementById("consulta-list");
      if (filterRequest !== current || current.signal.aborted) return;
      if (!newTable) throw new Error("Respuesta de búsqueda inválida.");
      const hasRecords = Boolean(newTable.querySelector("[data-atencion-row]"));
      const newPagination = doc.getElementById("consulta-pagination");
      const newDoctorSelect = doc.getElementById("filter-profesional");
      const newFechaInput = doc.getElementById("filter-fecha");

      if (newFechaInput && fechaInput) {
        const newToday = newFechaInput.getAttribute("data-today");
        if (newToday) fechaInput.setAttribute("data-today", newToday);
      }

      if (newTable) {
        tableBody.innerHTML = newTable.innerHTML;
      }

      const currentPagination = document.getElementById("consulta-pagination");
      if (currentPagination && newPagination) {
        currentPagination.replaceWith(newPagination);
      }

      if (newDoctorSelect && doctorInput && doctorInput.tagName === "SELECT") {
        const currentVal = doctorInput.value;
        isUpdatingFilters = true;
        doctorInput.innerHTML = newDoctorSelect.innerHTML;
        if (doctorInput.querySelector(`option[value="${currentVal}"]`)) {
          doctorInput.value = currentVal;
        } else {
          doctorInput.value = "0";
        }
        if (typeof jQuery !== "undefined" && $.fn.select2) {
          $(doctorInput).trigger("change.select2");
        }
        isUpdatingFilters = false;
      }

      resetActionButtons();
      bindPaginationLinks();
      closeLoading();
      if (!hasRecords) {
        window.ClinicaValidation.show("Validación", "No hay citas programadas para los filtros seleccionados.");
      }
    } catch (err) {
      closeLoading();
      if (err.name !== "AbortError" && filterRequest === current) {
        console.error(err);
        window.ClinicaValidation.show("Aviso", "Error al actualizar la lista de atenciones.");
      }
    } finally {
      closeLoading();
      if (filterRequest === current) {
        filterRequest = null;
        tableBody.removeAttribute("aria-busy");
      }
    }
  }

  function bindPaginationLinks() {
    document.querySelectorAll("#consulta-pagination a").forEach((link) => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        refreshConsultaResults(link.href);
      });
    });
  }

  bindPaginationLinks();

  fechaInput?.addEventListener("change", () => refreshConsultaResults());

  if (typeof jQuery !== "undefined" && $.fn.select2) {
    $(filtersForm).find(".historia-select2").on("change", () => {
      if (isUpdatingFilters) return;
      refreshConsultaResults();
    });
  } else {
    doctorInput?.addEventListener("change", () => {
      if (isUpdatingFilters) return;
      refreshConsultaResults();
    });
    estadoSelect?.addEventListener("change", () => {
      if (isUpdatingFilters) return;
      refreshConsultaResults();
    });
  }

  searchInput?.addEventListener("input", () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
      refreshConsultaResults();
    }, 300);
  });

  document
    .getElementById("btn-limpiar-filtro")
    ?.addEventListener("click", (e) => {
      e.preventDefault();
      const today = getSystemToday();
      if (fechaInput) fechaInput.value = today;
      if (estadoSelect) {
        if (typeof jQuery !== "undefined" && $.fn.select2) {
          $(estadoSelect).val("").trigger("change.select2");
        }
        estadoSelect.value = "";
      }
      if (doctorInput && doctorInput.tagName === "SELECT") {
        if (typeof jQuery !== "undefined" && $.fn.select2) {
          $(doctorInput).val("0").trigger("change.select2");
        }
        doctorInput.value = "0";
      }
      if (searchInput) searchInput.value = "";
      refreshConsultaResults();
    });

  let preparingAttention = false;
  const openEditable = async (row, mode) => {
    if (preparingAttention || !row || !canAttend || !isDateToday() || !["ABIERTA","EN_ATENCION"].includes(row.dataset.atencionEstado)) return;
    if (row.dataset.atencionEstado !== (mode === "start" ? "ABIERTA" : "EN_ATENCION")) return;
    const take = row.dataset.canTake === "1";
    const own = row.dataset.ownAttention === "1";
    if (!own && !take && row.dataset.adminManage !== "1") return;
    if (!own && take && !window.confirm("¿Asumir esta atención de Medicina General bajo su responsabilidad profesional?")) return;
    preparingAttention=true;
    const root=document.getElementById("consulta-externa-module");
    try {
      const formData=new FormData();formData.append("cita_uuid",row.dataset.citaUuid);formData.append("_csrf",root.dataset.csrf);
      const res=await fetch("/Clinica_Saas/consulta-externa/preparar",{method:"POST",body:formData,headers:{"X-Requested-With":"XMLHttpRequest"}});
      const data=await res.json();
      if (!res.ok || !data.success) {
        const msg=data.message||"No se pudo preparar la atención.";
        window.ClinicaValidation.show(msg.includes("pago pendiente")?"Pago pendiente":"Validación",msg,btnAtender);
        return;
      }
      if (!own) {
        const assign=new FormData();assign.append("uuid",data.uuid);assign.append("_csrf",root.dataset.csrf);if(!take)assign.append("modo","administrativo");
        const rr=await fetch("/Clinica_Saas/consulta-externa/asumir",{method:"POST",body:assign,headers:{"X-Requested-With":"XMLHttpRequest"}});
        const result=await rr.json();if(!rr.ok||!result.success){window.ClinicaValidation.show("Validación",result.message||"No se pudo asumir la atención.");return;}
      }
      window.location.href=`/Clinica_Saas/consulta-externa/${data.mode === "start"?"atender":"editar"}?token=${encodeURIComponent(data.token)}`;
    } catch(err) { window.ClinicaValidation.show("Validación","No se pudo conectar con el servidor."); }
    finally {preparingAttention=false;}
  };
  btnAtender?.addEventListener("click", () => {if(!btnAtender.disabled)openEditable(tableBody?.querySelector(".paciente-item.selected"), "start");});
  btnEditar?.addEventListener("click", () => {if(!btnEditar.disabled)openEditable(tableBody?.querySelector(".paciente-item.selected"), "edit");});

  btnVerHistorial?.addEventListener("click", () => {
    if (!selectedUuid || btnVerHistorial.disabled) return;
    const token = tableBody?.querySelector(".paciente-item.selected")?.dataset.viewToken;
    if (!token) { showFeedback("Actualice la lista de pacientes.", "error"); return; }
    window.location.href = `/Clinica_Saas/consulta-externa/ver?token=${encodeURIComponent(token)}`;
  });
});
