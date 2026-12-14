document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  const inicializarSelectsCitas = (scope = document) => {
    if (
      typeof jQuery === "undefined" ||
      typeof jQuery.fn.select2 === "undefined"
    )
      return;

    const $scope = jQuery(scope);

    $scope.find(".citas-select2:not(.citas-calendar-period__select)").each(function () {
      const $selector = jQuery(this);
      if ($selector.hasClass("select2-hidden-accessible")) return;
      const config = {
        theme: this.closest("#nueva-cita-container") ? "perfil-select" : "citas-select",
        width: "100%",
        closeOnSelect: true
      };
      if (this.id === "cita-vista-tipo-consulta") {
        Object.assign(config, {
          placeholder: "Seleccione...",
          minimumInputLength: 2,
          maximumInputLength: 150,
          language: {
            inputTooShort: () => "Ingrese al menos 2 caracteres para buscar.",
            inputTooLong: () => "Ingrese hasta 150 caracteres.",
            searching: () => "Buscando procedimientos...",
            loadingMore: () => "Cargando más resultados...",
            noResults: () => "No se encontraron procedimientos.",
            errorLoading: () => "No se pudieron cargar los procedimientos. Intente nuevamente."
          },
          ajax: {
            url: "/Clinica_Saas/citas/nueva",
            dataType: "json",
            delay: 250,
            cache: true,
            data: params => ({ catalogo: "cpms", q: params.term || "", page: params.page || 1 }),
            processResults: data => data
          }
        });
      }
      const centroGrupo = /^cita-vista-(proc|nac)-centro$/.exec(this.id)?.[1];
      if (centroGrupo) {
        Object.assign(config, {
          placeholder: "Seleccione...",
          ajax: {
            url: "/Clinica_Saas/citas/nueva", dataType: "json", delay: 250,
            data: params => ({catalogo: "centros-poblados", distrito_id: document.getElementById(`cita-vista-${centroGrupo}-distrito`).value, q: params.term || "", page: params.page || 1}),
            processResults: data => data
          }
        });
      }
      $selector.select2(config);
    });

    $scope.find(".citas-calendar-period__select").each(function () {
      const $selector = jQuery(this);
      if ($selector.hasClass("select2-hidden-accessible")) return;

      $selector.select2({
        theme: "citas-select",
        width: this.name === "mes" ? "126px" : "86px",
      });
    });
  };

  inicializarSelectsCitas();
  const ubigeosCita = {};
  for (const grupo of ["dom", "proc", "nac"]) {
    const campos = ["departamento", "provincia", "distrito"].map(k => document.getElementById(`cita-vista-${grupo}-${k}`));
    if (campos.every(Boolean)) ubigeosCita[grupo] = window.CliniUbigeo.bind(...campos);
  }

  const paisesUbigeoCita = [];
  const actualizarCentrosCita = {};
  for (const grupo of ["proc", "nac"]) {
    const pais = document.getElementById(`cita-vista-${grupo}-pais`);
    const centro = document.getElementById(`cita-vista-${grupo}-centro`);
    if (!pais || !centro || !ubigeosCita[grupo]) continue;
    paisesUbigeoCita.push(pais);
    const [dep, prov, dist] = ["departamento", "provincia", "distrito"].map(k => document.getElementById(`cita-vista-${grupo}-${k}`));
    const esPeru = () => !!pais.value && pais.value === pais.dataset.peruId;
    const actualizarCentro = () => {
      jQuery(centro).select2("close");
      centro.replaceChildren(new Option("Seleccione...", ""));
      centro.disabled = !esPeru() || !dist.value;
      jQuery(centro).trigger("change.select2");
    };
    actualizarCentrosCita[grupo] = actualizarCentro;
    const actualizarPais = () => {
      ubigeosCita[grupo].clear();
      [dep, prov, dist].forEach(el => { el.disabled = !esPeru(); jQuery(el).trigger("change.select2"); });
      actualizarCentro();
    };
    jQuery(pais).on("change.citaUbicacion", actualizarPais);
    jQuery([dep, prov, dist]).on("change.citaUbicacion", actualizarCentro);
    actualizarPais();
  }

  // Un único formulario para referencia y contrarreferencia.
  const origenReferencia = document.getElementById("cita-vista-origen");
  const tipoReferencia = document.getElementById("cita-vista-ref-tipo");
  const codigoReferencia = document.getElementById("cita-vista-ref-estab");
  const botonReferencia = document.getElementById("cita-ref-buscar");
  const nombreReferencia = document.getElementById("cita-vista-ref-nombre");
  const numeroReferencia = document.getElementById("cita-vista-ref-num");
  let aplicarReferenciaSis = () => {};
  let sincronizarReferenciaSis = () => {};
  let referenciaSisActiva = false;
  let limpiarReferenciaSis = () => {};
  if (origenReferencia && tipoReferencia && codigoReferencia && botonReferencia && nombreReferencia && numeroReferencia && typeof jQuery !== "undefined" && jQuery.fn.select2) {
    const limpiarEstablecimiento = () => {
      codigoReferencia.value = nombreReferencia.value = "";
    };
    const actualizarReferencia = () => {
      const activo = ["2", "3"].includes(origenReferencia.value);
      const contra = origenReferencia.value === "3";
      const minsa = activo && tipoReferencia.value === "1";
      const otros = activo && tipoReferencia.value === "2";
      const etiquetaEstab = document.querySelector('label[for="cita-vista-ref-estab"]');
      if (etiquetaEstab) etiquetaEstab.textContent = contra ? "Estab. Contrareferencia" : "Estab. Referencia";
      const etiquetaTipo = contra ? "Tipo de contrarreferencia" : "Tipo de referencia";
      const etiquetaTipoEl = tipoReferencia.parentElement.parentElement.parentElement.querySelector("label");
      if (etiquetaTipoEl) etiquetaTipoEl.textContent = etiquetaTipo;
      tipoReferencia.setAttribute("aria-label", etiquetaTipo);
      const etiquetaNumeroEl = numeroReferencia.parentElement.parentElement.querySelector("label");
      if (etiquetaNumeroEl) etiquetaNumeroEl.textContent = contra ? "N.º Contrarreferencia" : "N.º Referencia";
      tipoReferencia.disabled = !activo;
      codigoReferencia.disabled = !(minsa || otros);
      codigoReferencia.readOnly = !otros;
      botonReferencia.disabled = !minsa;
      nombreReferencia.disabled = !activo;
      nombreReferencia.readOnly = !otros;
      numeroReferencia.disabled = !activo;
    };
    jQuery(origenReferencia).on("change.citaReferencia", () => {
      tipoReferencia.value = referenciaSisActiva ? "1" : "";
      jQuery(tipoReferencia).trigger("change.select2");
      limpiarEstablecimiento();
      numeroReferencia.value = "";
      actualizarReferencia();
    });
    jQuery(tipoReferencia).on("change.citaReferencia", () => {
      if (referenciaSisActiva && tipoReferencia.value !== "1") {
        tipoReferencia.value = "1";
        jQuery(tipoReferencia).trigger("change.select2");
      }
      limpiarEstablecimiento();
      actualizarReferencia();
    });
    const dlg = document.getElementById("cita-estab-dialog");
    const el = id => document.getElementById("cita-estab-" + id);
    const codigo = el("codigo"), nombre = el("nombre"), tbody = el("resultados");
    const prev = el("prev"), next = el("next"), info = el("info");
    const paginaActual = el("page"), search = el("search");
    let pagina = 1, filtros = null, solicitud = 0, searchTimer;
    const pageSize = 5;
    // Restringir los filtros también al pegar texto, conservando los ceros iniciales.
    const limpiarCodigo = valor => valor.replace(/[^0-9]/g, "");
    const limpiarNombre = valor => valor.replace(/[^\p{L}\p{M} ]/gu, "");
    for (const [campo, limpiar] of [[codigo, limpiarCodigo], [nombre, limpiarNombre]]) {
      const aplicarFiltro = () => {
        const valor = campo.value;
        const filtrado = limpiar(valor);
        if (valor === filtrado) return;
        const inicio = campo.selectionStart, fin = campo.selectionEnd;
        campo.value = filtrado;
        if (inicio !== null && fin !== null) {
          campo.setSelectionRange(limpiar(valor.slice(0, inicio)).length, limpiar(valor.slice(0, fin)).length);
        }
      };
      campo.addEventListener("input", e => { if (!e.isComposing) aplicarFiltro(); });
      campo.addEventListener("compositionend", aplicarFiltro);
    }
    const actualizarPaginacion = (anterior, siguiente) => {
      for (const [boton, habilitado] of [[prev, anterior], [next, siguiente]]) {
        boton.disabled = !habilitado;
        boton.classList.toggle("btn-page-disabled", !habilitado);
        boton.classList.toggle("btn-page-link", habilitado);
      }
    };
    const estadoTabla = mensaje => {
      actualizarPaginacion(false, false); paginaActual.textContent = "1";
      tbody.replaceChildren(); const tr = tbody.insertRow(); const td = tr.insertCell();
      td.colSpan = tbody.closest("table").tHead.rows[0].cells.length; td.className = "empty-state-cell";
      if (mensaje === "No hay información disponible") {
        td.appendChild(el("empty").content.cloneNode(true));
      } else {
        const texto = document.createElement("span");
        texto.className = "empty-state-text";
        texto.textContent = mensaje;
        td.appendChild(texto);
      }
      info.textContent = "Mostrando 0 a 0 de 0";
    };
    const completar = item => {
      codigoReferencia.value = String(item.id); nombreReferencia.value = item.nombre;
    };
    const cerrar = (focus = botonReferencia) => {
      clearTimeout(searchTimer); ++solicitud; dlg.classList.add("hidden"); dlg.classList.remove("flex"); dlg.setAttribute("aria-hidden", "true");
      if (!focus.disabled) focus.focus();
    };
    const consultar = async page => {
      clearTimeout(searchTimer); const actual = ++solicitud; estadoTabla("Buscando establecimientos...");
      try {
        const params = new URLSearchParams({catalogo:"establecimientos", codigo:filtros.codigo, nombre:filtros.nombre, search:search.value.trim(), page:String(page)});
        const resp = await fetch("/Clinica_Saas/citas/nueva?" + params, {credentials:"same-origin", headers:{Accept:"application/json"}});
        if (!resp.ok) throw new Error("consulta");
        const data = await resp.json(); if (actual !== solicitud) return;
        if (!Array.isArray(data.results)) throw new Error("respuesta");
        pagina = page; tbody.replaceChildren();
        if (!data.results.length) { estadoTabla("No hay información disponible"); return; }
        for (const item of data.results) {
          const tr = tbody.insertRow(); tr.className = "cita-item cursor-pointer";
          tr.addEventListener("click", () => {
            for (const fila of tbody.rows) fila.classList.remove("selected");
            tr.classList.add("selected");
          });
          tr.addEventListener("dblclick", () => {
            if (botonReferencia.disabled) return;
            completar(item); cerrar(numeroReferencia);
          });
          for (const [indice, valor] of [item.id, item.nombre, item.distrito || "—", item.provincia || "—", item.departamento || "—"].entries()) {
            const td = tr.insertCell(); td.className = "table-cell cursor-pointer"; td.title = String(valor ?? "");
            if (indice < 2) {
              const contenido = document.createElement(indice === 0 ? "span" : "div");
              contenido.className = indice === 0 ? "badge badge-na" : "patient-name";
              contenido.textContent = valor; td.appendChild(contenido);
            } else td.textContent = valor;
          }
        }
        info.textContent = `Mostrando ${(page-1)*pageSize+1} a ${(page-1)*pageSize+data.results.length} de ${data.total}`;
        paginaActual.textContent = String(page); actualizarPaginacion(page > 1, !!data.pagination?.more);
      } catch (error) { if (actual === solicitud) estadoTabla("No se pudo realizar la búsqueda. Intente nuevamente."); }
    };
    const buscar = () => {
      
      clearTimeout(searchTimer); search.value = ""; filtros = {codigo:limpiarCodigo(codigo.value), nombre:limpiarNombre(nombre.value).trim()};
      if (!filtros.codigo && Array.from(filtros.nombre).length < 2) {
        const ambosVacios = !filtros.nombre;
        ++solicitud;
        filtros = null;
        estadoTabla("No hay información disponible");
        showCitaValidationModal(ambosVacios
          ? "Por favor, ingresa el código IPRESS o el nombre del establecimiento para realizar la búsqueda."
          : "Por favor, ingresa al menos dos caracteres del nombre del establecimiento.", "error");
        const validation = document.getElementById("validation-modal");
        const close = document.getElementById("validation-modal-close");
        const campo = ambosVacios ? codigo : nombre;
        if (validation?.classList.contains("is-visible") && close) {
          close.focus();
          close.addEventListener("click", () => {
            if (!dlg.classList.contains("hidden")) campo.focus();
          }, {once:true});
        } else campo.focus();
        return;
      }
      consultar(1);
    };
    search.addEventListener("input", () => {
      if (!filtros) return;
      clearTimeout(searchTimer); ++solicitud; actualizarPaginacion(false, false);
      searchTimer = setTimeout(() => consultar(1), 300);
    });
    search.addEventListener("keydown", e => { if (e.key === "Enter") { e.preventDefault(); if (filtros) consultar(1); } });
    botonReferencia.addEventListener("click", () => { if (botonReferencia.disabled) return; clearTimeout(searchTimer); codigo.value = nombre.value = search.value = ""; filtros = null; estadoTabla("No hay información disponible"); dlg.classList.remove("hidden"); dlg.classList.add("flex"); dlg.setAttribute("aria-hidden", "false"); codigo.focus(); });
    el("cerrar").addEventListener("click", () => cerrar()); el("cancelar").addEventListener("click", () => cerrar());
    el("buscar").addEventListener("click", buscar); el("limpiar").addEventListener("click", () => { ++solicitud; clearTimeout(searchTimer); codigo.value = nombre.value = search.value = ""; filtros = null; estadoTabla("No hay información disponible"); codigo.focus(); });
    for (const campo of [codigo, nombre]) campo.addEventListener("keydown", e => {
      if (e.key !== "Enter" || e.isComposing) return;
      e.preventDefault();
      e.stopPropagation();
      if (campo === codigo) nombre.focus();
      else el("buscar").focus();
    });
    dlg.addEventListener("keydown", e => { if (e.key === "Escape") { e.preventDefault(); cerrar(); } if (e.key === "Tab") { const focusables = [...dlg.querySelectorAll("button:not([disabled]),input:not([disabled])")]; if (!focusables.length) return; const first=focusables[0], last=focusables[focusables.length-1]; if (e.shiftKey && document.activeElement===first) { e.preventDefault(); last.focus(); } else if (!e.shiftKey && document.activeElement===last) { e.preventDefault(); first.focus(); } } });
    prev.addEventListener("click", () => { if (filtros && pagina > 1) consultar(pagina-1); }); next.addEventListener("click", () => { if (filtros && !next.disabled) consultar(pagina+1); });
    let referenciaAutomatica = false;
    sincronizarReferenciaSis = esSis => {
      const anterior = referenciaSisActiva;
      referenciaSisActiva = esSis;
      for (const o of origenReferencia.options) o.disabled = esSis && !["2", "3"].includes(o.value);
      for (const o of tipoReferencia.options) o.disabled = esSis && o.value !== "1";
      if (esSis) {
        referenciaAutomatica = true;
        if (!["2", "3"].includes(origenReferencia.value)) jQuery(origenReferencia).val("2").trigger("change");
        if (tipoReferencia.value !== "1") jQuery(tipoReferencia).val("1").trigger("change");
      } else if (anterior) {
        limpiarReferenciaSis();
      }
      jQuery([origenReferencia, tipoReferencia]).trigger("change.select2");
    };
    limpiarReferenciaSis = () => {
      if (!referenciaAutomatica) return;
      referenciaAutomatica = false;
      jQuery(origenReferencia).val(referenciaSisActiva ? "2" : "1").trigger("change");
    };
    aplicarReferenciaSis = afiliacion => {
      const estado = String(afiliacion.estado ?? "").trim().toUpperCase();
      if (!["ACTIVO", "ACTIVA"].includes(estado)) return;
      sincronizarReferenciaSis(true);
      const establecimiento = afiliacion.establecimientoReferencia;
      if (!establecimiento?.id || !establecimiento.nombre || codigoReferencia.disabled) return;
      completar(establecimiento);
      requestAnimationFrame(() => { if (!numeroReferencia.disabled && codigoReferencia.value) numeroReferencia.focus(); });
    };
    actualizarReferencia();
  }


  const normalizarTexto = (texto) =>
    texto
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "")
      .toLowerCase()
      .trim();

  document.addEventListener("input", (event) => {
    const input = event.target.closest(".citas-professionals-search__input");
    if (!input) return;

    const panel = input.closest(".citas-professionals-card");
    if (!panel) return;

    const termino = normalizarTexto(input.value);
    const profesionales = panel.querySelectorAll(".citas-professional-item");
    const mensajeSinResultados = panel.querySelector(
      ".citas-professionals-no-results",
    );
    let coincidencias = 0;

    profesionales.forEach((profesional) => {
      const coincide =
        !termino || normalizarTexto(profesional.textContent).includes(termino);
      profesional.classList.toggle("hidden", !coincide);
      if (coincide) coincidencias += 1;
    });

    if (mensajeSinResultados) {
      mensajeSinResultados.classList.toggle("hidden", coincidencias !== 0);
    }
  });

  const seleccionarProfesional = (fila) => {
    const form = fila.closest(".calendar-navigation-form");
    if (!form || form.dataset.loading === "true") return;

    form.requestSubmit();
  };

  document.addEventListener("click", (event) => {
    const fila = event.target.closest(".citas-professional-row");
    if (!fila) return;

    event.preventDefault();
    seleccionarProfesional(fila);
  });

  document.addEventListener("keydown", (event) => {
    const fila = event.target.closest(".citas-professional-row");
    if (!fila || !["Enter", " "].includes(event.key)) return;

    event.preventDefault();
    seleccionarProfesional(fila);
  });

  jQuery(document).on(
    "change",
    ".citas-calendar-period__select",
    function (event) {
      const formularioPeriodo = event.target.closest(".citas-calendar-period");
      if (formularioPeriodo) formularioPeriodo.requestSubmit();
    },
  );

  document.addEventListener("submit", async (event) => {
    const form = event.target.closest(".calendar-navigation-form");
    if (!form) return;

    const scheduleLayout = document.querySelector(".citas-schedule-layout");
    if (!scheduleLayout || form.dataset.loading === "true") return;

    event.preventDefault();
    form.dataset.loading = "true";
    scheduleLayout.classList.add("opacity-60", "pointer-events-none");

    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        credentials: "same-origin",
        headers: { "X-Requested-With": "XMLHttpRequest" },
      });

      if (!response.ok) throw new Error("No se pudo actualizar el calendario.");

      const html = await response.text();
      const documentActualizado = new DOMParser().parseFromString(
        html,
        "text/html",
      );
      const nuevoScheduleLayout = documentActualizado.querySelector(
        ".citas-schedule-layout",
      );

      if (!nuevoScheduleLayout)
        throw new Error("La respuesta no contiene el calendario.");

      scheduleLayout.replaceWith(nuevoScheduleLayout);
      inicializarSelectsCitas(nuevoScheduleLayout);

      if (typeof lucide !== "undefined") {
        lucide.createIcons();
      }
    } catch (error) {
      form.submit();
    }
  });

  const profesionalesCard = document.querySelector(".citas-professionals-card");
  const citasTableContent = document.querySelector(".citas-table-content");

  const sincronizarAlturaProfesionales = () => {
    if (!profesionalesCard || !citasTableContent) return;

    if (window.innerWidth < 1024) {
      profesionalesCard.style.height = "";
      return;
    }

    profesionalesCard.style.height = `${citasTableContent.getBoundingClientRect().height + 380}px`;
  };

  if (profesionalesCard && citasTableContent) {
    sincronizarAlturaProfesionales();
    window.addEventListener("resize", sincronizarAlturaProfesionales);

    if (typeof ResizeObserver !== "undefined") {
      new ResizeObserver(sincronizarAlturaProfesionales).observe(
        citasTableContent,
      );
    }
  }

  const searchForm = document.getElementById("search-citas-form");
  const searchInput = document.getElementById("search-citas-input");

  if (searchInput && searchForm) {
    let typingTimer;
    const doneTypingInterval = 50;
    let abortController = null;

    const performSearch = () => {
      const val = searchInput.value;
      const url = "/Clinica_Saas/citas?search=" + encodeURIComponent(val);

      if (abortController) abortController.abort();
      abortController = new AbortController();

      const tbody = document.getElementById("citas-list");

      fetch(url, { signal: abortController.signal })
        .then((res) => res.text())
        .then((html) => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, "text/html");

          const newTbody = doc.getElementById("citas-list");
          if (newTbody && tbody) {
            tbody.innerHTML = newTbody.innerHTML;
            tbody.style.opacity = "1";
          }

          const currentPagination = document.querySelector(
            ".table-footer-pagination",
          );
          const newPagination = doc.querySelector(".table-footer-pagination");
          if (currentPagination && newPagination) {
            currentPagination.innerHTML = newPagination.innerHTML;
          }

          selectedUuid = null;
          selectedId = null;
          const btnEditar = document.getElementById("btn-editar-cita");
          if (btnEditar) btnEditar.setAttribute("disabled", "true");
          const btnFicha = document.getElementById("btn-cancelar-cita");
          if (btnFicha) btnFicha.setAttribute("disabled", "true");
        })
        .catch((err) => {
          if (err.name !== "AbortError" && tbody) {
            tbody.style.opacity = "1";
          }
        });
    };

    searchForm.addEventListener("submit", (e) => {
      e.preventDefault();
      performSearch();
    });

    searchInput.addEventListener("input", () => {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(performSearch, doneTypingInterval);
    });

    const val = searchInput.value;
    if (val) {
      searchInput.focus();
      searchInput.setSelectionRange(val.length, val.length);
    }
  }

  let selectedUuid = null;
  let selectedId = null;

  document.addEventListener("click", (e) => {
    if (e.target.closest("#cita-estab-dialog")) return;
    const row = e.target.closest(".cita-item");
    const btnEditar = document.getElementById("btn-editar-cita");
    const btnFicha = document.getElementById("btn-cancelar-cita");

    const btnEditarClicked = e.target.closest("#btn-editar-cita");
    const btnFichaClicked = e.target.closest("#btn-cancelar-cita");

    if (row) {
      const rows = document.querySelectorAll(".cita-item");
      rows.forEach((r) => r.classList.remove("selected"));
      row.classList.add("selected");
      selectedUuid = row.getAttribute("data-uuid");
      selectedId = row.getAttribute("data-id");

      if (btnEditar) btnEditar.removeAttribute("disabled");
      if (btnFicha) btnFicha.removeAttribute("disabled");
    } else if (btnEditarClicked) {
      if (selectedUuid) {
        window.location.href =
          "/Clinica_Saas/historia/editar?uuid=" +
          encodeURIComponent(selectedUuid);
      } else if (selectedId) {
        window.location.href =
          "/Clinica_Saas/historia/editar?id=" + encodeURIComponent(selectedId);
      }
    } else if (btnFichaClicked && !btnFichaClicked.hasAttribute("disabled")) {
      if (selectedUuid || selectedId) {
        openFichaModal(selectedUuid, selectedId);
      }
    } else {
      const isPagination = e.target.closest(".pagination-controls");
      const isSearch = e.target.closest(".search-form");
      const isProfessionalRow = e.target.closest(".citas-professional-row");
      const isAction = e.target.closest("button") || e.target.closest("a");

      if (
        !isPagination &&
        !isSearch &&
        !isProfessionalRow &&
        (!isAction ||
          isAction.id === "btn-editar-cita" ||
          isAction.id === "btn-cancelar-cita")
      ) {
        const rows = document.querySelectorAll(".cita-item");
        rows.forEach((r) => r.classList.remove("selected"));
        selectedUuid = null;
        selectedId = null;

        if (btnEditar) btnEditar.setAttribute("disabled", "true");
        if (btnFicha) btnFicha.setAttribute("disabled", "true");
      }
    }
  });

  const btnCrearHistoria = document.getElementById("btn-crear-historia");
  if (btnCrearHistoria) {
    btnCrearHistoria.addEventListener("click", () => {
      window.location.href = "/Clinica_Saas/historia";
    });
  }

  const btnPrintFicha = document.getElementById("btn-print-ficha");
  if (btnPrintFicha) {
    btnPrintFicha.addEventListener("click", () => {
      printFicha();
    });
  }

  const btnCloseFichaElements = document.querySelectorAll(".btn-close-ficha");
  btnCloseFichaElements.forEach((btn) => {
    btn.addEventListener("click", () => {
      closeFichaModal();
    });
  });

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

  const fichaModalBackdrop = document.getElementById("ficha-modal");
  if (fichaModalBackdrop) {
    fichaModalBackdrop.addEventListener("click", (event) => {
      if (event.target === fichaModalBackdrop) closeFichaModal();
    });
  }

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      const ticketModal = document.getElementById("ticket-modal");
      if (ticketModal && !ticketModal.classList.contains("hidden")) {
        closeTicketModal();
      }
      const fichaModal = document.getElementById("ficha-modal");
      if (fichaModal && !fichaModal.classList.contains("hidden")) {
        closeFichaModal();
      }
    }
  });

  const container = document.getElementById("perfil-container");
  if (container && container.dataset.flashError) {
    const flashError = JSON.parse(container.dataset.flashError);
    if (flashError && typeof showCitaValidationModal === "function") {
      showCitaValidationModal(flashError);
    }
  }

  const contextMenu = document.getElementById("cita-context-menu");
  let cupoSeleccionadoData = null;

  if (contextMenu) {
    const fechaActualSistema = container?.dataset.fechaActual || "";
    const deleteModal = document.getElementById("cita-delete-modal");
    const deleteModalContent = document.getElementById(
      "cita-delete-modal-content",
    );
    const cancelDeleteButton = document.getElementById(
      "btn-cancel-delete-cita",
    );
    const confirmDeleteButton = document.getElementById(
      "btn-confirm-delete-cita",
    );
    const deleteCsrfToken =
      document.getElementById("cita-delete-csrf")?.value || "";

    const closeDeleteModal = () => {
      if (!deleteModal || !deleteModalContent) return;

      deleteModal.classList.remove("opacity-100");
      deleteModal.classList.add("opacity-0");
      deleteModalContent.classList.remove("scale-100", "opacity-100");
      deleteModalContent.classList.add("scale-95", "opacity-0");
      window.setTimeout(() => {
        deleteModal.classList.add("hidden");
        deleteModal.classList.remove("flex");
        deleteModal.setAttribute("aria-hidden", "true");
      }, 200);
    };

    const openDeleteModal = () => {
      if (!deleteModal || !deleteModalContent) return;

      deleteModal.classList.remove("hidden");
      deleteModal.classList.add("flex");
      deleteModal.setAttribute("aria-hidden", "false");
      window.setTimeout(() => {
        deleteModal.classList.remove("opacity-0");
        deleteModal.classList.add("opacity-100");
        deleteModalContent.classList.remove("scale-95", "opacity-0");
        deleteModalContent.classList.add("scale-100", "opacity-100");
      }, 10);
    };

    cancelDeleteButton?.addEventListener("click", closeDeleteModal);
    deleteModal?.addEventListener("click", (event) => {
      if (event.target === deleteModal) closeDeleteModal();
    });

    document.addEventListener("contextmenu", (e) => {
      const slot = e.target.closest(".citas-available-slot");
      if (slot) {
        e.preventDefault();

        cupoSeleccionadoData = {
          fechaCita: slot.dataset.fechaCita,
          horaInicio: slot.dataset.horaInicio,
          horaFin: slot.dataset.horaFin,
          citaToken: slot.dataset.citaToken,
          uuid: slot.dataset.uuid,
          codigoCita: slot.dataset.codigoCita || "",
          estado: slot.dataset.estado,
          consultorio: slot.dataset.consultorio,
          especialidad: slot.dataset.especialidad,
        };

        // Un único menú para todos los estados; cada acción valida el cupo al ejecutarse.
        contextMenu.querySelectorAll(".cita-ctx-item, .menu-action-divider").forEach(item => {
          item.classList.remove("hidden");
        });

        contextMenu.style.top = e.pageY + "px";
        contextMenu.style.left = e.pageX + "px";
        contextMenu.classList.remove("hidden");
      }
    });

    document.addEventListener("click", (e) => {
      if (!contextMenu.contains(e.target)) {
        contextMenu.classList.add("hidden");
      }
    });

    contextMenu
      .querySelector(".menu-action-add")
      .addEventListener("click", () => {
        contextMenu.classList.add("hidden");

        if (
          fechaActualSistema &&
          cupoSeleccionadoData?.fechaCita &&
          cupoSeleccionadoData.fechaCita < fechaActualSistema
        ) {
          showCitaValidationModal(
            "No está permitido programar citas en fechas anteriores a la fecha actual.",
            "error",
          );
          return;
        }

        if (cupoSeleccionadoData?.estado !== "Disponible") {
          showCitaValidationModal("Este cupo no está disponible.", "error"); return;
        }
        if (cupoSeleccionadoData?.uuid) {
          showCitaValidationModal(
            "Este cupo ya cuenta con una cita registrada.",
            "error",
          );
          return;
        }

        const token = cupoSeleccionadoData.citaToken;
        if (!token) {
          showCitaValidationModal("El enlace del cupo no está disponible. Actualice la agenda.", "error");
          return;
        }
        window.location.href = "/Clinica_Saas/citas/nueva?token=" + encodeURIComponent(token);
      });

    contextMenu
      .querySelector(".menu-action-edit")
      .addEventListener("click", () => {
        contextMenu.classList.add("hidden");

        if (!cupoSeleccionadoData || !cupoSeleccionadoData.uuid) {
          showCitaValidationModal(
            "No existe una cita registrada para modificar en este cupo.",
            "error",
          );
          return;
        }

        if (
          fechaActualSistema &&
          cupoSeleccionadoData.fechaCita &&
          cupoSeleccionadoData.fechaCita < fechaActualSistema
        ) {
          showCitaValidationModal(
            "No está permitido modificar citas de fechas anteriores a la fecha actual.",
            "error",
          );
          return;
        }

        window.location.href =
          "/Clinica_Saas/citas/editar?uuid=" +
          encodeURIComponent(cupoSeleccionadoData.uuid);
      });

    contextMenu
      .querySelector(".menu-action-view")
      .addEventListener("click", () => {
        contextMenu.classList.add("hidden");

        if (!cupoSeleccionadoData || !cupoSeleccionadoData.uuid) {
          showCitaValidationModal(
            "No existe una cita registrada para consultar en este cupo.",
            "error",
          );
          return;
        }

        window.location.href =
          "/Clinica_Saas/citas/consultar?uuid=" +
          encodeURIComponent(cupoSeleccionadoData.uuid);
      });

    contextMenu
      .querySelector(".menu-action-print")
      ?.addEventListener("click", () => {
        contextMenu.classList.add("hidden");

        if (!cupoSeleccionadoData || !cupoSeleccionadoData.uuid) {
          showCitaValidationModal(
            "No existe una cita registrada para imprimir en este cupo.",
            "error",
          );
          return;
        }

        openTicketModal(cupoSeleccionadoData.uuid);
      });

    const interDialog = document.getElementById("cita-interconsultas-dialog");
    ["cita-interconsultas-x", "cita-interconsultas-close"].forEach(id => {
      document.getElementById(id)?.addEventListener("click", () => interDialog?.close());
    });
    const interSearch = document.getElementById("cita-interconsultas-search");
    const interPrev = document.getElementById("cita-interconsultas-prev");
    const interNext = document.getElementById("cita-interconsultas-next");
    const interKeys = ["cuenta", "fecha", "destino", "prioridad", "estado"];
    const interPageSize = 10;
    let interRows = [], interPage = 1;
    const normalizeInter = value => String(value ?? "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
    function renderInterRows() {
      const term = normalizeInter(interSearch.value.trim());
      const filtered = interRows.filter(row => interKeys.some(key => normalizeInter(row[key]).includes(term)));
      const pages = Math.max(1, Math.ceil(filtered.length / interPageSize));
      interPage = Math.max(1, Math.min(interPage, pages));
      const offset = (interPage - 1) * interPageSize;
      const tbody = document.getElementById("cita-interconsultas-rows");
      tbody.replaceChildren();
      filtered.slice(offset, offset + interPageSize).forEach(row => {
        const tr = document.createElement("tr"); tr.className = "cita-item";
        interKeys.forEach(key => {
          const td = document.createElement("td"); td.className = "table-cell"; td.textContent = row[key] || "—"; tr.appendChild(td);
        }); tbody.appendChild(tr);
      });
      if (!filtered.length) tbody.appendChild(document.getElementById("cita-interconsultas-empty").content.cloneNode(true));
      document.getElementById("cita-interconsultas-info").textContent = `Mostrando ${filtered.length ? offset + 1 : 0} a ${Math.min(offset + interPageSize, filtered.length)} de ${filtered.length}`;
      document.getElementById("cita-interconsultas-page").textContent = interPage;
      [[interPrev, interPage <= 1], [interNext, interPage >= pages]].forEach(([btn, disabled]) => {
        btn.disabled = disabled; btn.classList.toggle("btn-page-disabled", disabled); btn.classList.toggle("btn-page-link", !disabled);
      });
    }
    interSearch?.addEventListener("input", () => { interPage = 1; renderInterRows(); });
    interPrev?.addEventListener("click", () => { interPage--; renderInterRows(); });
    interNext?.addEventListener("click", () => { interPage++; renderInterRows(); });
    interDialog?.addEventListener("close", () => { interRows = []; interPage = 1; interSearch.value = ""; renderInterRows(); });
    let interRequest = 0;
    contextMenu.querySelector(".menu-action-inter")?.addEventListener("click", async () => {
      contextMenu.classList.add("hidden");
      const request = ++interRequest;
      const uuid = cupoSeleccionadoData?.uuid;
      if (!uuid) {
        showCitaValidationModal("No existe una cita registrada para consultar interconsultas en este cupo.", "error");
        return;
      }
      try {
        const response = await fetch("/Clinica_Saas/citas/interconsultas?uuid=" + encodeURIComponent(uuid), {
          headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" }, credentials: "same-origin", cache: "no-store"
        });
        if (request !== interRequest) return;
        if (response.status === 403) { showCitaValidationModal("No tiene permiso para consultar interconsultas desde Citas."); return; }
        if (response.status === 404) { showCitaValidationModal("La cita seleccionada no está disponible."); return; }
        if (!response.ok) throw new Error("Consulta no disponible");
        const data = await response.json();
        if (request !== interRequest) return;
        if (!data.success || !Array.isArray(data.rows)) throw new Error("Respuesta inválida");
        if (!data.rows.length) { showCitaValidationModal("El paciente seleccionado no tiene interconsultas registradas en Consulta Externa de esta sede."); return; }
        document.getElementById("cita-interconsultas-paciente").textContent = data.patient.paciente;
        document.getElementById("cita-interconsultas-dni").textContent = data.patient.numero_documento || "—";
        document.getElementById("cita-interconsultas-fnac").textContent = data.patient.fecha_nacimiento || "—";
        document.getElementById("cita-interconsultas-sexo").textContent = data.patient.sexo || "—";
        const avatar = document.getElementById("cita-interconsultas-avatar");
        const fallback = () => { avatar.innerHTML = '<i data-lucide="user" class="w-6 h-6"></i>'; window.lucide?.createIcons(); };
        fallback();
        const photo = String(data.patient.foto || "");
        if (/^public\/uploads\/pacientes\/[a-zA-Z0-9_.-]+$/.test(photo)) {
          const image = document.createElement("img");
          image.alt = "Foto del paciente";
          image.className = "w-full h-full object-cover";
          image.addEventListener("error", () => { if (avatar.contains(image)) fallback(); }, { once: true });
          avatar.replaceChildren(image);
          image.src = "/Clinica_Saas/" + photo;
        }
        interRows = data.rows;
        interPage = 1;
        interSearch.value = "";
        renderInterRows();
        if (interDialog && !interDialog.open) interDialog.showModal();
        window.lucide?.createIcons();
      } catch (_) {
        if (request === interRequest) showCitaValidationModal("No fue posible consultar las interconsultas. Inténtelo nuevamente.");
      }
    });

    contextMenu
      .querySelector(".menu-action-delete")
      .addEventListener("click", () => {
        contextMenu.classList.add("hidden");

        if (!cupoSeleccionadoData || !cupoSeleccionadoData.uuid) {
          showCitaValidationModal(
            "No existe una cita registrada para eliminar en este cupo.",
            "error",
          );
          return;
        }

        if (
          fechaActualSistema &&
          cupoSeleccionadoData.fechaCita &&
          cupoSeleccionadoData.fechaCita < fechaActualSistema
        ) {
          showCitaValidationModal(
            "No está permitido eliminar citas de fechas anteriores a la fecha actual.",
            "error",
          );
          return;
        }

        openDeleteModal();
      });

    confirmDeleteButton?.addEventListener("click", async () => {
      if (
        !cupoSeleccionadoData ||
        !cupoSeleccionadoData.uuid ||
        !deleteCsrfToken
      ) {
        return;
      }

      confirmDeleteButton.disabled = true;
      try {
        const response = await fetch("/Clinica_Saas/citas/eliminar", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
          },
          body: new URLSearchParams({
            uuid: cupoSeleccionadoData.uuid,
            _csrf: deleteCsrfToken,
          }),
        });
        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(result.message || "No fue posible eliminar la cita.");
        }

        window.location.href = "/Clinica_Saas/citas";
      } catch (error) {
        closeDeleteModal();
        if (typeof showCitaValidationModal === "function") {
          showCitaValidationModal(
            error.message || "No fue posible eliminar la cita.",
            "error",
          );
        } else {
          alert(error.message || "No fue posible eliminar la cita.");
        }
      } finally {
        confirmDeleteButton.disabled = false;
      }
    });
  }

  // Selector de afiliaciones: usa las clases de tabla, selección y botones existentes.
  function crearSelectorAfiliacionesSis(dialog) {
    const el = key => dialog.querySelector(`#cita-sis-afiliaciones-${key}`);
    const tbody = el("filas"), agregar = el("agregar"), tabla = tbody.closest("table"), zona = tabla.parentElement;
    let elegido = null, confirmar = null, focoAnterior = null, registros = [], pagina = 1;
    const porPagina = 10, prev = el("prev"), next = el("next");
    const abierto = () => dialog.getAttribute("aria-hidden") === "false";
    function seleccionar(item, fila) {
      elegido = item;
      for (const tr of tbody.rows) {
        tr.classList.toggle("selected", tr === fila);
        tr.setAttribute("aria-selected", String(tr === fila));
      }
      agregar.disabled = !item;
    }
    function ajustar() {
      if (!abierto()) return;
      zona.style.removeProperty("max-height");
      if (tbody.rows.length <= 5) return;
      const altura = tabla.tHead.getBoundingClientRect().height + Array.from(tbody.rows).slice(0,5).reduce((n,tr)=>n+tr.getBoundingClientRect().height,0);
      zona.style.maxHeight = `${Math.ceil(altura + zona.offsetHeight - zona.clientHeight)}px`;
    }
    function cerrar() {
      if (!abierto()) return;
      seleccionar(null, null); confirmar = null;
      dialog.classList.add("hidden"); dialog.classList.remove("flex"); dialog.setAttribute("aria-hidden","true");
      tbody.replaceChildren(); registros = []; pagina = 1; el("info").textContent = ""; zona.style.removeProperty("max-height");
      if (focoAnterior?.isConnected) focoAnterior.focus();
    }
    function renderPagina() {
      tbody.replaceChildren(); seleccionar(null,null);
      const offset = (pagina - 1) * porPagina;
      for (const item of registros.slice(offset, offset + porPagina)) {
        const tr = tbody.insertRow(); tr.className = "cita-item cursor-pointer"; tr.tabIndex = 0; tr.setAttribute("aria-selected","false");
        for (const [i,valor] of [item.numeroAfiliacion,item.tipoSeguro,item.establecimiento,item.estado].entries()) {
          const td = tr.insertCell(); td.className = "table-cell";
          const span = document.createElement("span");
          if (i === 0) span.className = "badge badge-na";
          if (i === 3) span.className = "badge badge-particular";
          span.textContent = String(valor || "—"); td.append(span);
        }
        tr.addEventListener("click", () => seleccionar(item,tr));
        tr.addEventListener("keydown", e => { if (["Enter"," "].includes(e.key)) { e.preventDefault(); seleccionar(item,tr); } });
      }
      el("info").textContent = `Mostrando ${registros.length ? offset + 1 : 0} a ${Math.min(offset + porPagina, registros.length)} de ${registros.length}`;
      el("page").textContent = String(pagina);
      for (const [boton, habilitado] of [[prev, pagina > 1], [next, offset + porPagina < registros.length]]) {
        boton.disabled = !habilitado;
        boton.classList.toggle("btn-page-disabled", !habilitado);
        boton.classList.toggle("btn-page-link", habilitado);
      }
      ajustar(); zona.scrollTop = 0;
    }
    function abrir(items, callback) {
      focoAnterior = document.activeElement; confirmar = callback; registros = items; pagina = 1;
      dialog.classList.remove("hidden"); dialog.classList.add("flex"); dialog.setAttribute("aria-hidden","false");
      renderPagina(); tbody.rows[0]?.focus();
    }
    prev.addEventListener("click", () => { if (pagina > 1) { pagina--; renderPagina(); if (prev.disabled) tbody.rows[0]?.focus(); } });
    next.addEventListener("click", () => { if (pagina * porPagina < registros.length) { pagina++; renderPagina(); if (next.disabled) tbody.rows[0]?.focus(); } });
    el("cerrar").addEventListener("click",cerrar); el("cancelar").addEventListener("click",cerrar);
    agregar.addEventListener("click",()=>{ if (!elegido || !confirmar) return; const item=elegido, callback=confirmar; cerrar(); callback(item); });
    dialog.addEventListener("click",e=>{ if (!zona.contains(e.target) && !agregar.contains(e.target)) seleccionar(null,null); e.stopPropagation(); });
    dialog.addEventListener("keydown", e=>{
      if (e.key === "Escape") { e.preventDefault(); e.stopPropagation(); cerrar(); }
      if (e.key === "Tab") {
        const controles = Array.from(dialog.querySelectorAll("button:not(:disabled),tr[tabindex='0']")).filter(x=>x.getClientRects().length);
        const primero=controles[0], ultimo=controles[controles.length-1];
        if (e.shiftKey && document.activeElement===primero) { e.preventDefault(); ultimo?.focus(); }
        else if (!e.shiftKey && document.activeElement===ultimo) { e.preventDefault(); primero?.focus(); }
      }
    });
    if (typeof ResizeObserver !== "undefined") new ResizeObserver(ajustar).observe(tabla);
    return {abrir,cerrar};
  }

  window.initModalAgregarCita = function () {
    if (
      typeof jQuery !== "undefined" &&
      typeof jQuery.fn.select2 !== "undefined"
    ) {
      const $pacienteSelect = jQuery("#paciente_id");
      const $catalogoFinanciamiento = jQuery("#cita-financiamiento-catalogo");
      const usaCatalogoFinanciamiento = $catalogoFinanciamiento.length > 0;
      const mapaFinanciamiento = usaCatalogoFinanciamiento ? JSON.parse($catalogoFinanciamiento.attr("data-mapa") || "{}") : {};
      const $financiadorSelect = usaCatalogoFinanciamiento ? $catalogoFinanciamiento : jQuery("#financiador_id");
      const esFinanciamientoSis = () => /^(SIS|SEGURO INTEGRAL DE SALUD)$/i.test(($financiadorSelect[0]?.selectedOptions[0]?.textContent || "").trim());
      const $prestacionSis = jQuery("#cita-vista-prestacion");
      function sincronizarPrestacionSis() {
        const habilitado = esFinanciamientoSis();
        if (!habilitado) $prestacionSis.val("");
        $prestacionSis.prop("disabled", !habilitado).trigger("change.select2");
      }

      const patientIndex = document.getElementById("cita-patient-index");
      if (!patientIndex || !$pacienteSelect.length) return;
      const original = JSON.parse(patientIndex.textContent || "[]");
      const selectedPatient = () => original.find(p => p.value === $pacienteSelect.val());

      if (!usaCatalogoFinanciamiento) $financiadorSelect.select2({
        theme: "perfil-select",
        placeholder: "Seleccione un paciente primero...",
        width: "100%",
      });

      let pacienteSegurosData = [];
      let sisOnlineResult = null;
      const requiereParticular = () => ["reniec", "nuevo"].includes(document.getElementById("cita-busqueda-modo")?.value);
      const valorFinanciamiento = nombre => {
        const opciones = Array.from($financiadorSelect[0].options).filter(o => o.value);
        const normalizar = texto => texto.trim().toUpperCase().replace(/\s+/g, " ");
        const objetivo = normalizar(nombre);
        // Cat-A es la opción predeterminada de Particular; conservar el catálogo anterior.
        const nombres = objetivo === "PARTICULAR" ? ["PARTICULAR (CAT-A)", "PARTICULAR"] : [objetivo];
        for (const etiqueta of nombres) {
          const coincidencias = opciones.filter(o => normalizar(o.textContent) === etiqueta);
          if (coincidencias.length === 1) return coincidencias[0].value;
          if (coincidencias.length > 1) return "";
        }
        return "";
      };
      function seleccionarFinanciamientoSis(nombre) {
        if (!usaCatalogoFinanciamiento) return;
        const valor = valorFinanciamiento(requiereParticular() ? "Particular" : nombre);
        $financiadorSelect.val(valor);
        jQuery("#seguro-det-plan").val(valor).trigger("change.select2");
        $financiadorSelect.trigger("change");
      }
      function financiamientoPorAfiliacion(afiliacion) {
        const estado = String(afiliacion.estado ?? "").trim().toUpperCase();
        if (estado === "ACTIVO" || estado === "ACTIVA") seleccionarFinanciamientoSis("SIS");
        else if (["INACTIVO", "INACTIVA", "CANCELADO", "CANCELADA", "ANULADO", "ANULADA", "SUSPENDIDO", "SUSPENDIDA", "VENCIDO", "VENCIDA"].includes(estado)) seleccionarFinanciamientoSis("Particular");
        else $financiadorSelect.val("").trigger("change");
      }

      function renderSisAffiliationNumber(value) {
        const raw = String(value ?? "").trim();
        const match = raw.match(/^([0-9]+)\s*-\s*(.+)$/);
        document.getElementById("cita-tipo-sis").value = match ? match[1] : "";
        document.getElementById("cita-afiliacion-sis").value = match ? match[2].trim() : raw;
      }
      function renderSisOnlineResult() {
        const selected = selectedPatient();
        const mode = document.getElementById("cita-buscar-sis");
        if (!sisOnlineResult || !mode?.checked || selected?.value !== sisOnlineResult.pid) return false;
        const a = sisOnlineResult.afiliacion;
        document.getElementById("cita-tipo-afiliacion").value = [a.tipoSeguro, a.tipoFormato].map(v => String(v ?? "").trim()).filter(Boolean).join(" - ");
        document.getElementById("cita-disa").value = String(a.codigoDisa ?? "");
        renderSisAffiliationNumber(a.numeroAfiliacion);
        return true;
      }

      let patientDetailRequest = null;
      const search = document.getElementById("cita-buscar-paciente");
      if (search && !search.dataset.bound) {
        search.dataset.bound = "1";
        const field = (suffix) => document.getElementById("cita-" + suffix);
        const keys = ["dni", "hc", "ap", "am", "n1", "n2"];
        const filter = (key) => field("filtro-" + key);
        const norm = (value) => String(value || "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim().toUpperCase();
        const sis = field("buscar-sis"), reniec = field("buscar-reniec"), nuevo = field("buscar-nuevo");
        const modes = [sis, reniec, nuevo];
        const modeField = field("busqueda-modo");
        const noHistory = "El paciente no cuenta con historia clínica registrada en esta sede. Debe crear su historia clínica antes de programar una cita médica.";
        const hasHistory = o => !!String(o?.dataset.hc || "").trim();
        function validHistories(matches) {
          const valid = matches.filter(hasHistory);
          if (!valid.length) showCitaValidationModal(matches.length ? noHistory : "El paciente no cuenta con Historia Clínica en este establecimiento.", "error");
          return valid;
        }
        const modalidad = document.getElementById("cita_sis_modalidad");
        const modalidadWrap = field("sis-modalidad-wrap");
        const personalSlot = field("buscar-personal-slot");
        const $modalidad = jQuery(modalidad);
        function syncSisMode() {
          modeField.value = sis.checked ? "sis" : reniec.checked ? "reniec" : nuevo.checked ? "nuevo" : "";
          if (usaCatalogoFinanciamiento) {
            if (reniec.checked || nuevo.checked) seleccionarFinanciamientoSis("Particular");
            else $financiadorSelect.val("").trigger("change");
          }
          modalidadWrap.classList.add("hidden");
          modalidad.disabled = true;
          personalSlot.classList.add("hidden");
          const permiteBusquedaDocumento = !sis.checked && (reniec.checked || nuevo.checked);
          const afiliacionFields = document.querySelector("#nueva-cita-container .cita-filtros-afiliacion");
          if (afiliacionFields) afiliacionFields.style.display = sis.checked ? "" : "none";
          search.hidden = !permiteBusquedaDocumento;
          search.classList.toggle("hidden", !permiteBusquedaDocumento);
          search.classList.toggle("flex", permiteBusquedaDocumento);
          search.disabled = !permiteBusquedaDocumento;
          const active = permiteBusquedaDocumento ? ["dni"] : [];
          keys.forEach(k => {
            const el = filter(k);
            el.readOnly = !active.includes(k);
            el.setAttribute("aria-disabled", String(el.readOnly));
            el.classList.toggle("cursor-not-allowed", el.readOnly);
            el.classList.remove("opacity-60");
            el.tabIndex = el.readOnly ? -1 : 0;
          });
          $modalidad.trigger("change.select2");
          filter("dni").maxLength = nuevo.checked ? 11 : sis.checked ? 9 : 8;
          filter("dni").placeholder = reniec.checked ? "Ingrese 8 dígitos" : "N.º documento";
        }
        let revision = 0;
        function clearSelection() {
          sisOnlineResult = null;
          limpiarReferenciaSis();
          $pacienteSelect.val("").trigger("change");
          ["tipo-afiliacion", "disa", "tipo-sis", "afiliacion-sis"].forEach(k => field(k).value = "");
        }
        function listMatches(matches) {
          clearSelection();
          if (matches.length === 1) {
            $pacienteSelect.val(matches[0].value).trigger("change");
            return patientDetailRequest;
          }
          else if (matches.length > 1) showCitaValidationModal("Se encontraron varias historias clínicas. Identifique un único paciente antes de continuar.", "error");
        }
        function resetSearch() {
          revision++;
          clearSelection();
        }
        modes.forEach(check => check.addEventListener("change", () => {
          if (check.checked) modes.forEach(other => { if (other !== check) other.checked = false; });
          resetSearch();
          keys.forEach(k => filter(k).value = "");
          syncSisMode();
          if (sis.checked) {
            openSis(null, "dni", revision);
          } else if (modeField.value) {
            filter("dni").focus();
          }
        }));
        resetSearch();
        syncSisMode();
        keys.forEach(k => {
          filter(k).addEventListener("input", () => {
            const el = filter(k);
            if (el.readOnly) return;
            el.value = (k === "dni" || k === "hc") ? el.value.replace(/[^0-9]/g, "").slice(0, k === "dni" ? el.maxLength : undefined) : el.value.replace(/[^\p{L}\p{M} ]/gu, "").toUpperCase();
            resetSearch();
            keys.filter(other => filter(other).readOnly).forEach(other => filter(other).value = "");
          });
          filter(k).addEventListener("keydown", e => { if (e.key === "Enter") { e.preventDefault(); if (!filter(k).readOnly && !search.hidden && !search.disabled) search.click(); } });
        });
        const dialog = document.getElementById("cita-sis-dialog");
        const dialogAfiliaciones = document.getElementById("cita-sis-afiliaciones-dialog");
        const selectorAfiliaciones = dialogAfiliaciones ? crearSelectorAfiliacionesSis(dialogAfiliaciones) : null;
        const sisEl = (key) => document.getElementById("cita-sis-" + key);
        let sisPreviousFocus = null;
        const sisIsOpen = () => dialog?.getAttribute("aria-hidden") === "false";
        let challenge = "", modalRevision = 0, modalTicket = 0, modalMode = "dni", busy = false;
        function sisMessage(message) { sisEl("mensaje").textContent = message || ""; sisEl("mensaje").hidden = !message; }
        function clearSisResults() { sisEl("resultados").replaceChildren(); sisEl("resultados").hidden = true; sisMessage(""); }
        function setSisBusy(value, title = "") {
          busy = value;
          sisEl("renovar").disabled = value;
          ["busqueda","tipo"].forEach(k => jQuery(sisEl(k)).prop("disabled", value || (k === "tipo" && modalMode === "personal")));
          ["documento","digito","fecha","ap","am","nombres","captcha"].forEach(k => { sisEl(k).readOnly = value; });
          sisEl("consultar").disabled = value || !challenge;
          setCitaLoading(value, title);
          dialog?.setAttribute("aria-busy", String(value));
        }
        async function sisRequest(action, data) {
          const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";
          const response = await fetch("/Clinica_Saas/citas", {
            method: "POST", credentials: "same-origin", cache: "no-store",
            headers: { "X-Requested-With":"XMLHttpRequest", "X-CSRF-Token":csrf },
            body: new URLSearchParams({sis_action:action, _csrf:csrf, ...data})
          });
          let payload;
          try { payload = await response.json(); } catch { throw new Error("El servidor no devolvió una respuesta SIS válida."); }
          if (!response.ok || !payload.ok) throw new Error(payload.mensaje || payload.message || "No se pudo consultar el SIS.");
          return payload;
        }
        function focusSisRequired() {
          const target = modalMode === "personal" ? "ap" : "documento";
          if (!sisEl(target).value.trim()) sisEl(target).focus();
          else if (modalMode === "dni" && !/^\d$/.test(sisEl("digito").value.trim())) sisEl("digito").focus();
          else if (!sisEl("fecha").value) sisEl("fecha").focus();
          else sisEl("captcha").focus();
        }
        function syncModalSis(clear = false) {
          modalMode = sisEl("busqueda").value === "personal" ? "personal" : sisEl("tipo").value;
          const personal = modalMode === "personal";
          sisEl("faltantes").querySelector(".cita-sis-fields").dataset.modo = modalMode;
          const visible = {tipo:!personal, documento:!personal, digito:modalMode==="dni", ap:personal, am:personal, nombres:personal};
          Object.entries(visible).forEach(([k,show]) => {
            sisEl(k+"-wrap").classList.toggle("hidden",!show);
            sisEl(k).disabled = !show;
            if (!show && k!=="tipo") sisEl(k).value = "";
          });
          sisEl("documento").maxLength = modalMode === "ce" ? 9 : 8;
          if (clear) { sisEl("documento").value=""; sisEl("digito").value=""; clearSisResults(); }
          jQuery(sisEl("tipo")).trigger("change.select2");
        }
        function sisIsoDate(value) {
          const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(value);
          if (!m) return "";
          const iso = `${m[3]}-${m[2]}-${m[1]}`, d = new Date(iso+"T00:00:00Z");
          if (Number.isNaN(d.getTime()) || d.toISOString().slice(0,10)!==iso || iso<"1920-01-01" || iso>new Intl.DateTimeFormat("sv-SE", {timeZone:"America/Lima"}).format(new Date())) return "";
          return iso;
        }
        function sisValidation(message, field) {
          const safeMessage = document.createElement("span");
          safeMessage.textContent = String(message);
          showCitaValidationModal(safeMessage.innerHTML, "error");
          const validation = document.getElementById("validation-modal");
          const close = document.getElementById("validation-modal-close");
          if (validation?.classList.contains("is-visible") && close) {
            close.focus();
            close.addEventListener("click", () => {
              if (sisIsOpen()) sisEl(field).focus();
            }, {once:true});
          } else if (sisIsOpen()) sisEl(field).focus();
        }
        async function cargarCodigoSis() {
          const current = ++modalRevision;
          challenge = "";
          sisEl("captcha-img").hidden = true;
          sisEl("captcha-img").removeAttribute("src");
          sisEl("captcha").value = "";

          clearSisResults(); setSisBusy(true, "Cargando código de seguridad…");
          try {
            const r = await sisRequest("iniciar", {modo:modalMode});
            if (current !== modalRevision || !sisIsOpen()) return;
            if (!r.challenge || !/^data:image\/(png|jpeg|gif);base64,/.test(r.captcha || "")) throw new Error("El SIS no devolvió un código de seguridad válido.");
            challenge = r.challenge;
            sisEl("captcha-img").src = r.captcha;
            sisEl("captcha-img").hidden = false;
            sisMessage("");
            if (document.activeElement === sisEl("cerrar") || document.activeElement === sisEl("renovar") || document.activeElement === sisEl("captcha") || document.activeElement === sisEl("digito") || document.activeElement === document.body) focusSisRequired();
          } catch (error) {
            if (current === modalRevision && sisIsOpen()) {
              setSisBusy(false);
              sisValidation(error.message, "renovar");
            }
          } finally { if (current === modalRevision) setSisBusy(false); }
        }
        function openSis(patient, mode, ticket, initialDoc = "") {
          if (!dialog) { showCitaValidationModal("No se encontró el formulario SIS.", "error"); return; }
          modalTicket = ticket;
          const data = patient?.dataset || {};
          sisPreviousFocus = document.activeElement;
          dialog.classList.remove("hidden"); dialog.classList.add("flex"); dialog.setAttribute("aria-hidden", "false");
          ["busqueda","tipo"].forEach(k => {
            const $el = jQuery(sisEl(k));
            if (!$el.hasClass("select2-hidden-accessible")) $el.select2({theme:"perfil-select",width:"100%",minimumResultsForSearch:Infinity,dropdownParent:jQuery(dialog)});
          });
          jQuery(sisEl("busqueda")).val(mode === "personal" ? "personal" : "documento").trigger("change.select2");
          jQuery(sisEl("tipo")).val(mode === "ce" ? "ce" : "dni").trigger("change.select2");
          sisEl("documento").value = data.dni || initialDoc;
          sisEl("ap").value = data.ap || ""; sisEl("am").value = data.am || ""; sisEl("nombres").value = data.nombres || "";
          sisEl("digito").value = "";
          sisEl("fecha").value = /^\d{4}-\d{2}-\d{2}$/.test(data.fecha || "") ? data.fecha.split("-").reverse().join("/") : "";
          syncModalSis(); clearSisResults(); sisEl(modalMode === "personal" ? "ap" : "documento").focus(); cargarCodigoSis();
        }
        function closeSis() {
          if (!sisIsOpen()) return;
          dialog.classList.add("hidden"); dialog.classList.remove("flex"); dialog.setAttribute("aria-hidden", "true");
          dialog.dispatchEvent(new Event("close")); sisPreviousFocus?.focus();
        }
        if (dialog) {
          dialog.addEventListener("keydown", e => {
            if (e.key === "Escape") { if (jQuery(sisEl("busqueda")).data("select2")?.isOpen() || jQuery(sisEl("tipo")).data("select2")?.isOpen()) return; e.preventDefault(); closeSis(); }
            if (e.key === "Tab") {
              if (busy) { e.preventDefault(); return; }
              const controls = Array.from(dialog.querySelectorAll("button:not(:disabled), input:not(:disabled), .select2-selection[tabindex]:not([tabindex='-1'])")).filter(el => el.getClientRects().length);
              const first = controls[0], last = controls[controls.length-1];
              if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last?.focus(); }
              else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first?.focus(); }
            }
          });
          ["cerrar", "cancelar"].forEach(k => sisEl(k).addEventListener("click", () => closeSis()));
          dialog.addEventListener("close", () => {
            modalRevision++; challenge = ""; setSisBusy(false);
            sisEl("captcha-img").hidden = true; sisEl("captcha-img").removeAttribute("src");
            ["digito","fecha","captcha","documento","ap","am","nombres"].forEach(k => sisEl(k).value = "");
            clearSisResults();
          });
          sisEl("renovar").addEventListener("click", cargarCodigoSis);
          jQuery(sisEl("busqueda")).add(sisEl("tipo")).on("change.citaSisModal", () => syncModalSis(true));
          ["documento","digito"].forEach(k => sisEl(k).addEventListener("input", () => {
            const el=sisEl(k); el.value=el.value.replace(/\D/g,"").slice(0,el.maxLength); clearSisResults();
          }));
          sisEl("fecha").addEventListener("input", () => {
            const digits=sisEl("fecha").value.replace(/\D/g,"").slice(0,8);
            sisEl("fecha").value=[digits.slice(0,2),digits.slice(2,4),digits.slice(4,8)].filter(Boolean).join("/"); clearSisResults();
          });
          ["ap","am","nombres"].forEach(k => sisEl(k).addEventListener("input", () => clearSisResults()));
          ["documento", "digito", "fecha", "ap", "am", "nombres", "captcha"].forEach(k => sisEl(k).addEventListener("keydown", e => {
            if (e.key !== "Enter" || e.isComposing) return;
            e.preventDefault();
            e.stopPropagation();
            if (busy || e.repeat) return;
            const order = modalMode === "personal" ? ["ap", "am", "nombres", "fecha", "captcha", "consultar"] :
              modalMode === "dni" ? ["documento", "digito", "fecha", "captcha", "consultar"] : ["documento", "fecha", "captcha", "consultar"];
            const index = order.indexOf(k);
            if (index < 0) return;
            const next = order.slice(index + 1).map(sisEl).find(el => el && !el.disabled && !el.hidden && el.getClientRects().length);
            next?.focus();
          }));
          sisEl("consultar").addEventListener("click", async () => {
            if (busy || !challenge) return;
            const digit = sisEl("digito").value.trim(), fecha = sisIsoDate(sisEl("fecha").value), code = sisEl("captcha").value.trim().toUpperCase();
            const documento = sisEl("documento").value.trim();
            if (modalMode !== "personal" && !(modalMode === "dni" ? /^\d{8}$/ : /^\d{9}$/).test(documento)) { sisValidation("Ingrese un número de documento válido.", "documento"); return; }
            if (modalMode === "personal" && !sisEl("ap").value.trim()) { sisValidation("Ingrese el apellido paterno.", "ap"); return; }
            if (modalMode === "personal" && !sisEl("nombres").value.trim()) { sisValidation("Ingrese los nombres.", "nombres"); return; }
            if (modalMode === "dni" && !/^\d$/.test(digit)) { sisValidation("Ingrese un dígito verificador válido del DNI.", "digito"); return; }
            if (!fecha) { sisValidation("Ingrese una fecha de nacimiento válida (dd/mm/aaaa).", "fecha"); return; }
            if (!code) { sisValidation("Ingrese el código de seguridad.", "captcha"); return; }
            if (!/^[A-Z0-9]{5}$/.test(code)) { sisValidation("Ingrese los cinco caracteres del código de seguridad.", "captcha"); return; }
            const current = ++modalRevision, id = challenge;
            challenge = ""; clearSisResults(); setSisBusy(true, "Consultando afiliación SIS…");
  
            try {
              const r = await sisRequest("consultar", {modo:modalMode, challenge:id, documento:modalMode==="personal"?"":documento, apellido_paterno:sisEl("ap").value, apellido_materno:sisEl("am").value, nombres:sisEl("nombres").value, digito_verificador:digit, fecha_nacimiento:fecha, captcha:code});
              if (current !== modalRevision || !sisIsOpen() || modalTicket !== revision || !sis.checked) return;
              sisEl("captcha").value = ""; sisEl("captcha-img").hidden = true; sisEl("captcha-img").removeAttribute("src");
              if (!Array.isArray(r.afiliaciones)) throw new Error("El SIS no devolvió una lista de afiliaciones válida.");
              if (!r.afiliaciones.length) {
                if (r.paciente_id) seleccionarFinanciamientoSis("Particular");
                setSisBusy(false);
                sisValidation("No se encontraron afiliaciones coincidentes. Puede actualizar el código y volver a consultar.", "renovar");
                return;
              }
              const activas = r.afiliaciones.filter(a => ["ACTIVO", "ACTIVA"].includes(String(a.estado ?? "").trim().toUpperCase()));
              const patient = original.find(o => o.value === String(r.paciente_id || "") && hasHistory(o)), ticket = modalTicket;
              const aplicar = a => {
                if (ticket !== revision || !sis.checked || !patient || current !== modalRevision) return;
                listMatches([patient]);
                const d = patient.dataset, parts = String(d.nombres || "").trim().split(/\s+/);
                filter("dni").value = d.dni || ""; filter("hc").value = d.hc || "";
                filter("ap").value = d.ap || ""; filter("am").value = d.am || "";
                filter("n1").value = parts.shift() || ""; filter("n2").value = parts.join(" ");
                sisOnlineResult = {pid:patient.value, afiliacion:a};
                renderSisOnlineResult();
                financiamientoPorAfiliacion(a);
                aplicarReferenciaSis(a);
              };
              const inactivas = ["INACTIVO", "INACTIVA", "CANCELADO", "CANCELADA", "ANULADO", "ANULADA", "SUSPENDIDO", "SUSPENDIDA", "VENCIDO", "VENCIDA"];
              const conocidas = r.afiliaciones.every(a => inactivas.includes(String(a.estado ?? "").trim().toUpperCase()));
              if (!patient) {
                setSisBusy(false);
                sisValidation("El SIS devolvió afiliaciones, pero no existe una historia clínica activa única que coincida con los datos ingresados en esta sede.", "renovar");
                return;
              }
              const elegibles = activas.length ? activas : conocidas ? r.afiliaciones : [];
              if (!elegibles.length) {
                setSisBusy(false);
                sisValidation("No se pudo confirmar el estado de la afiliación SIS.", "renovar");
                return;
              }
              const confirmar = a => {
                if (ticket !== revision || !sis.checked || current !== modalRevision || !sisIsOpen()) return;
                aplicar(a);
                closeSis();
              };
              if (elegibles.length === 1) {
                confirmar(elegibles[0]);
                return;
              }
              setSisBusy(false);
              if (!selectorAfiliaciones) {
                sisValidation("Se encontraron varias afiliaciones. No se puede seleccionar una de forma segura.", "renovar");
                return;
              }
              selectorAfiliaciones.abrir(elegibles, confirmar);
            } catch (error) {
              if (current === modalRevision && sisIsOpen()) {
                setSisBusy(false);
                sisEl("captcha").value = "";
                const message = String(error.message || "No se pudo consultar el SIS.");
                sisValidation(/actual[ií]c/i.test(message) ? message : message + " Actualice el código para reintentar.", "renovar");
              }
            } finally { if (current === modalRevision) setSisBusy(false); }
          });
        }
        search.addEventListener("click", async () => {
          if (search.disabled || search.hidden || sis.checked || !(reniec.checked || nuevo.checked) || document.getElementById("cita-sis-loading")?.classList.contains("is-visible")) return;
          resetSearch();
          const ticket = revision;
          if (reniec.checked || nuevo.checked) seleccionarFinanciamientoSis("Particular");
          const q = Object.fromEntries(keys.map(k => [k, filter(k).readOnly ? "" : norm(filter(k).value)]));
          if (!Object.values(q).some(Boolean)) {
            showCitaValidationModal("Ingrese un dato para buscar al paciente.", "error"); return;
          }
          if (reniec.checked) {
            if (!/^\d{8}$/.test(q.dni)) { showCitaValidationModal("Ingrese un DNI válido de 8 dígitos.", "error"); return; }
            search.disabled = true;
            setCitaLoading(true, "Consultando datos RENIEC...", "Estamos consultando los datos del paciente, espera un momento.");
            try {
              const response = await fetch("/Clinica_Saas/api/consulta-dni", {method:"POST", headers:{"Content-Type":"application/json","X-Requested-With":"XMLHttpRequest"}, body:JSON.stringify({dni:q.dni})});
              const payload = await response.json();
              if (ticket !== revision) return;
              const r = payload.data?.result;
              if (!response.ok || payload.success !== true || !r) throw new Error(payload.message || "No se pudo consultar RENIEC.");
              const nombres = String(r.preNombres || "").trim().split(/\s+/);
              filter("ap").value = r.apePaterno || "";
              filter("am").value = r.apeMaterno || "";
              filter("n1").value = nombres.shift() || "";
              filter("n2").value = nombres.join(" ");
              const matches = original.filter(o => norm(o.dataset.dni) === q.dni && ["DNI", "1", "1 = DNI"].includes(norm(o.dataset.tipo)));
              const valid = matches.filter(hasHistory);
              await listMatches(valid);
              if (!valid.length) showCitaValidationModal(noHistory, "error");
            } catch (error) {
              if (ticket === revision) showCitaValidationModal(error.message || "No se pudo consultar RENIEC.", "error");
            } finally { setCitaLoading(false); search.disabled = sis.checked || !(reniec.checked || nuevo.checked); }
            return;
          }
          if (!/^\d{1,11}$/.test(q.dni)) { showCitaValidationModal("Ingrese un número de documento válido de hasta 11 dígitos.", "error"); filter("dni").focus(); return; }
          search.disabled = true;
          setCitaLoading(true, "Buscando paciente...", "Estamos consultando el número de documento, espera un momento.");
          try {
            const matches = original.filter(o => norm(o.dataset.dni) === q.dni);
            const valid = validHistories(matches);
            await listMatches(valid);
          } catch (error) {
            if (ticket === revision) showCitaValidationModal("No se pudo consultar la historia clínica del paciente.", "error");
          } finally { setCitaLoading(false); search.disabled = sis.checked || !(reniec.checked || nuevo.checked); }
        });
      }


      const mostrarPestanaTutor = (esMenor) => {
        const tab = document.getElementById("cita-tab-tutor");
        if (!tab) return;
        if (!esMenor && tab.getAttribute("aria-selected") === "true") {
          document.getElementById("cita-tab-paciente")?.click();
        }
        tab.hidden = !esMenor;
        tab.classList.toggle("hidden", !esMenor);
      };
      const camposComplementarios = Array.from(document.querySelectorAll("#nueva-cita-container [data-cita-paciente-campo]"));
      camposComplementarios.forEach(el => { el.dataset.valorOriginal = el.value; });
      camposComplementarios.forEach(el => el.addEventListener("keydown", e => {
        if (e.key !== "Enter") return;
        e.preventDefault();
        const next = camposComplementarios[camposComplementarios.indexOf(el) + 1];
        (next || document.querySelector('#form-agregar-cita button[type="submit"]'))?.focus();
      }));
      camposComplementarios.forEach(el => jQuery(el).on(el.tagName === "SELECT" ? "change.citaComplementario" : "input.citaComplementario", () => {
        if (el.dataset.citaPacienteCampo === "numero_hijo") el.value = el.value.replace(/\D/g, "").slice(0, 2);
        if (el.value === el.dataset.valorOriginal) el.removeAttribute("name");
        else el.name = "cita_datos_paciente[" + el.dataset.citaPacienteCampo + "]";
      }));
      let patientRequest = 0;
      $pacienteSelect.off("change.citaPaciente").on("change.citaPaciente", function () {
        const request = ++patientRequest;
        patientDetailRequest = null;
        mostrarPestanaTutor(false);
        ["edad-atencion", "tipo-edad"].forEach(k => { const el = document.getElementById("cita-vista-" + k); if (el) { el.value = ""; if (el.tagName === "SELECT") jQuery(el).trigger("change.select2"); } });
        Object.values(ubigeosCita).forEach(ubigeo => ubigeo.clear());
        paisesUbigeoCita.forEach(pais => jQuery(pais).val("").trigger("change"));
        document.querySelectorAll("[data-cita-vista]:not([data-cita-ubigeo])").forEach(el => {
          if (el.tagName === "SELECT") { el.value = ""; jQuery(el).trigger("change.select2"); }
          else el.value = "";
        });
        camposComplementarios.forEach(el => { el.disabled = false; el.querySelectorAll("option[data-valor-previo]").forEach(o => o.remove()); el.removeAttribute("name"); el.dataset.valorOriginal = ""; if (el.tagName === "SELECT") jQuery(el).trigger("change.select2"); });
        const fechaCreacion = document.getElementById("cita-vista-fecha-creacion");
        if (fechaCreacion) fechaCreacion.value = fechaCreacion.dataset.fechaSistema || "";
        const photo = document.getElementById("cita-vista-foto");
        const placeholder = document.getElementById("cita-vista-foto-placeholder");
        if (photo) { photo.classList.add("hidden"); photo.removeAttribute("src"); }
        placeholder?.classList.remove("hidden");
        const pacienteId = this.value;
        if ($pacienteSelect[0].value !== sisOnlineResult?.pid) { sisOnlineResult = null; limpiarReferenciaSis(); }

        if (!usaCatalogoFinanciamiento) {
        $financiadorSelect
          .empty()
          .append(
            new Option("Seleccione un paciente primero...", "", true, true),
          );
        $financiadorSelect.prop("disabled", true);
        }
        pacienteSegurosData = [];
        resetSeguroFields();
        if (usaCatalogoFinanciamiento) {
          $financiadorSelect.trigger("change");
        } else {
          $financiadorSelect.trigger("change.select2");
          sincronizarPrestacionSis();
        }

        if (!pacienteId) {
            return;
        }

        patientDetailRequest = jQuery.ajax({
          url: "/Clinica_Saas/api/paciente-detalle",
          type: "POST",
          data: { paciente_id: pacienteId },
          success: function (response) {
            if (request !== patientRequest) return;
            if (response.success) {
              const pac = response.paciente;
              document.getElementById("cita-vista-id-paciente").value = String(pacienteId);
              document.getElementById("cita-vista-fecha-creacion").value = pac.fecha_creacion || "";
              camposComplementarios.forEach(el => {
                const valor = String(pac[el.dataset.citaPacienteCampo] ?? "");
                if (el.tagName === "SELECT" && valor && !Array.from(el.options).some(o => o.value === valor)) {
                  const anterior = new Option(valor, valor);
                  anterior.dataset.valorPrevio = "1";
                  el.add(anterior);
                }
                el.value = valor;
                el.dataset.valorOriginal = el.value;
                el.disabled = false;
                if (el.tagName === "SELECT") jQuery(el).trigger("change.select2");
              });
              let esMenor = false;
              const nacimientoCita = pac.fecha_nacimiento_iso;
              const fechaAtencionCita = document.getElementById("cita-fecha-hidden")?.value;
              if (/^\d{4}-\d{2}-\d{2}$/.test(nacimientoCita || "") && /^\d{4}-\d{2}-\d{2}$/.test(fechaAtencionCita || "") && fechaAtencionCita >= nacimientoCita) {
                const [an,mn,dn] = nacimientoCita.split("-").map(Number), [aa,ma,da] = fechaAtencionCita.split("-").map(Number);
                const meses = (aa-an)*12+ma-mn-(da<dn?1:0);
                esMenor = meses < 18 * 12;
                const dias = Math.floor((Date.parse(fechaAtencionCita)-Date.parse(nacimientoCita))/86400000);
                const edad = document.getElementById("cita-vista-edad-atencion"), tipo = document.getElementById("cita-vista-tipo-edad");
                if (edad && tipo) { edad.value = meses >= 12 ? Math.floor(meses/12) : meses >= 1 ? meses : dias; tipo.value = meses >= 12 ? "A" : meses >= 1 ? "M" : "D"; jQuery(tipo).trigger("change.select2"); }
              }
              const option = selectedPatient();
              const vista = {nombres:pac.nombres ?? option?.dataset.nombres, ap:pac.apellido_paterno ?? option?.dataset.ap, am:pac.apellido_materno ?? option?.dataset.am, fecha:pac.fecha_nacimiento_iso, sexo:pac.sexo_codigo_label || pac.sexoFormateado, civil:pac.estado_civil, correo:pac.correo, celular:pac.celular, telefono:pac.telefono, idioma:pac.catalogos?.id_idioma, grado:pac.catalogos?.id_grado_instruccion, etnia:pac.catalogos?.id_etnia, religion:pac.catalogos?.id_religion, "dom-direccion":pac.domicilio?.direccion};
              Object.entries(vista).forEach(([key,value]) => {
                const field = document.getElementById("cita-vista-"+key);
                if (!field) return;
                if (field.tagName === "SELECT") {
                  const normalize = v => String(v ?? "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim().toLowerCase();
                  const selected = Array.from(field.options).find(o => o.value && normalize(o.textContent) === normalize(value));
                  field.value = selected?.value || "";
                  jQuery(field).trigger("change.select2");
                } else field.value = value ?? "";
              });
              const domicilio = pac.domicilio || {};
              const cargarUbicaciones = async () => {
                if (!ubigeosCita.dom) return;
                await ubigeosCita.dom.fill(domicilio.departamento_id || domicilio.departamento, domicilio.provincia_id || domicilio.provincia, domicilio.distrito_id || domicilio.distrito);
                if (request !== patientRequest) return;
                const valores = ["departamento", "provincia", "distrito"].map(k => document.getElementById(`cita-vista-dom-${k}`).value);
                if (!valores[0]) return;
                await Promise.all(["proc", "nac"].map(async grupo => {
                  const pais = document.getElementById(`cita-vista-${grupo}-pais`);
                  if (!pais || !ubigeosCita[grupo] || !pais.dataset.peruId || pais.value) return;
                  jQuery(pais).val(pais.dataset.peruId).trigger("change");
                  if (pais.value !== pais.dataset.peruId) return;
                  await ubigeosCita[grupo].fill(...valores);
                  if (request === patientRequest) actualizarCentrosCita[grupo]?.();
                }));
              };
              cargarUbicaciones().catch(() => {
                if (request === patientRequest) showCitaValidationModal("No se pudieron cargar los datos de ubicación del paciente.");
              });
              mostrarPestanaTutor(esMenor);
              const tutor = esMenor ? (pac.tutor || {}) : {};
              const tutorType = document.getElementById("tutor_tipo_documento");
              if (tutorType) { tutorType.value = String(tutor.tutor_tipo_documento ?? ""); jQuery(tutorType).trigger("change"); }
              Object.entries({doc:"numero_documento",fecha:"fecha_nacimiento",nombres:"nombres",ap:"apellido_paterno",am:"apellido_materno"}).forEach(([key, name]) => {
                const el = document.getElementById("cita-vista-tutor-" + key);
                if (el) el.value = tutor["tutor_" + name] ?? "";
              });
              if (photo && pac.foto) {
                const path = String(pac.foto).replace(/^\/+/, "");
                const relative = path.replace(/^Clinica_Saas\//, "");
                if (relative.startsWith("public/uploads/") && !relative.split("/").includes("..")) {
                  photo.onerror = () => { photo.classList.add("hidden"); placeholder?.classList.remove("hidden"); };
                  photo.src = "/Clinica_Saas/" + relative;
                  photo.classList.remove("hidden"); placeholder?.classList.add("hidden");
                }
              }
              if (document.getElementById("cita-filtro-dni") && option) {
                const names = String(option.dataset.nombres || "").trim().split(/\s+/);
                const values = {dni:option.dataset.dni,hc:pac.historia_clinica,ap:option.dataset.ap,am:option.dataset.am,n1:names.shift(),n2:names.join(" ")};
                Object.entries(values).forEach(([key,value]) => document.getElementById("cita-filtro-"+key).value = value || "");
              }

              if (usaCatalogoFinanciamiento) {
                pacienteSegurosData = response.seguros || [];
                if (["reniec", "nuevo"].includes(document.getElementById("cita-busqueda-modo")?.value)) {
                  seleccionarFinanciamientoSis("Particular");
                } else $financiadorSelect.trigger("change");
              } else {
              $financiadorSelect.empty().append(new Option("", ""));
              const particular = response.particular;
              if (particular && Number(particular.id_financiador) > 0) {
                $financiadorSelect.append(new Option(particular.nombre, String(particular.id_financiador)));
              }
              if (response.seguros && response.seguros.length > 0) {
                pacienteSegurosData = response.seguros;
                response.seguros.forEach((seg) => {
                  if (particular && String(seg.financiador_id) === String(particular.id_financiador)) return;
                  $financiadorSelect.append(
                    new Option(seg.financiador_nombre, seg.financiador_id),
                  );
                });
              }
              $financiadorSelect.prop("disabled", false);
              $financiadorSelect.select2({
                theme: "perfil-select",
                placeholder: "Seleccione un financiador",
                width: "100%",
              });
              if (!particular && !$financiadorSelect.find('option[value!=""]').length) {
                showCitaValidationModal("Configure un único financiador Particular activo en la clínica.", "error");
              }
              }
            }
          },
        });
      });

      $financiadorSelect.off("change.citaFinanciamiento").on("change.citaFinanciamiento", function () {
        if (usaCatalogoFinanciamiento && requiereParticular()) {
          const particular = valorFinanciamiento("Particular");
          if (this.value !== particular) $financiadorSelect.val(particular).trigger("change.select2");
        }
        sincronizarPrestacionSis();
        sincronizarReferenciaSis(esFinanciamientoSis());
        const seleccionado = this.value;
        const fid = usaCatalogoFinanciamiento ? mapaFinanciamiento[seleccionado] : seleccionado;
        resetSeguroFields();
        if (usaCatalogoFinanciamiento) jQuery("#seguro-det-plan").val(seleccionado || "").trigger("change.select2");

        if (fid && pacienteSegurosData.length > 0) {
          const seg = pacienteSegurosData.find((s) => s.financiador_id == fid);
          if (seg) {
            const plan = document.getElementById("seguro-det-plan");
            if (!usaCatalogoFinanciamiento && seg.plan) plan.add(new Option(seg.plan, seg.plan, true, true));
            jQuery(plan).trigger("change.select2");
            const tipo = document.getElementById("cita-tipo-afiliacion");
            if (tipo && !renderSisOnlineResult() && /\bSIS\b|SEGURO INTEGRAL DE SALUD/i.test(seg.financiador_nombre || "")) {
              tipo.value = seg.financiador_nombre || "";
              renderSisAffiliationNumber(seg.numero_afiliacion);
            }


          }
        }
      });

      function resetSeguroFields() {
        if (!renderSisOnlineResult()) {
          ["tipo-afiliacion", "disa", "tipo-sis", "afiliacion-sis"].forEach(k => { const el = document.getElementById("cita-" + k); if (el) el.value = ""; });
        }
        const plan = document.getElementById("seguro-det-plan");
        if (usaCatalogoFinanciamiento) plan.value = $financiadorSelect.val() || "";
        else plan.replaceChildren(new Option("Seleccione...", "", true, true));
        jQuery(plan).trigger("change.select2");

      }

      if (usaCatalogoFinanciamiento && requiereParticular()) seleccionarFinanciamientoSis("Particular");
      else sincronizarReferenciaSis(esFinanciamientoSis());
      sincronizarPrestacionSis();

      // Form validation
      const formAgregar = document.getElementById("form-agregar-cita");
      if (formAgregar) {
        formAgregar.addEventListener("submit", function (e) {
          const pacienteEl = document.getElementById("paciente_id");
          const financiadorEl = $financiadorSelect[0];
          const modo = document.getElementById("cita-busqueda-modo");
          if (modo && !modo.value) { e.preventDefault(); showCitaValidationModal("Debe seleccionar una modalidad de búsqueda: Buscar SIS, Buscar RENIEC o Paciente nuevo.", "error"); return; }
          if (pacienteEl?.value && !String(selectedPatient()?.dataset.hc || "").trim()) { e.preventDefault(); showCitaValidationModal("El paciente no cuenta con historia clínica registrada en esta sede.", "error"); return; }

          if (pacienteEl && !pacienteEl.value) {
            e.preventDefault();
            if (typeof showCitaValidationModal === "function") {
              showCitaValidationModal("Debe buscar e identificar un paciente.", "error");
            } else {
              alert("Debe buscar e identificar un paciente.");
            }
            return;
          }

          if (usaCatalogoFinanciamiento && requiereParticular()) seleccionarFinanciamientoSis("Particular");
          if (usaCatalogoFinanciamiento && financiadorEl?.value && !mapaFinanciamiento[financiadorEl.value]) {
            e.preventDefault();
            showCitaValidationModal("El financiamiento seleccionado no tiene un financiador interno activo y único en esta clínica. Configure su equivalencia antes de guardar.", "error");
            return;
          }
          if (financiadorEl && !financiadorEl.value) {
            e.preventDefault();
            if (typeof showCitaValidationModal === "function") {
              showCitaValidationModal(
                "Debe seleccionar un financiador.",
                "error",
              );
            } else {
              alert("Debe seleccionar un financiador.");
            }
            return;
          }
          if (esFinanciamientoSis()) {
            const prestacion = document.getElementById("cita-vista-prestacion");
            const pendientes = [
              [origenReferencia, !["2", "3"].includes(origenReferencia?.value), "Por favor, selecciona Referencia o Contrareferencia como origen."],
              [tipoReferencia, tipoReferencia?.value !== "1", "Por favor, selecciona Establecimiento MINSA como tipo de referencia."],
              [botonReferencia, !codigoReferencia?.value.trim(), `Por favor, ingresa el campo Estab. ${origenReferencia?.value === "3" ? "Contrareferencia" : "Referencia"}.`],
              [botonReferencia, !nombreReferencia?.value.trim(), "Por favor, ingresa el campo Nombre de Establecimiento."],
              [numeroReferencia, !numeroReferencia?.value.trim(), "Por favor, ingresa el campo N.º Referencia."],
              [prestacion, !prestacion?.value, "Por favor, selecciona el campo Cód. Prestación (SIS)."]
            ];
            const pendiente = pendientes.find(item => item[1]);
            if (pendiente) {
              e.preventDefault();
              document.getElementById("cita-tab-cita")?.click();
              showCitaValidationModal(pendiente[2], "error");
              const enfocar = () => {
                const campo = pendiente[0];
                if (campo?.matches("select") && jQuery(campo).hasClass("select2-hidden-accessible")) jQuery(campo).select2("open");
                else campo?.focus();
              };
              const cerrar = document.getElementById("validation-modal-close");
              if (cerrar) cerrar.addEventListener("click", () => requestAnimationFrame(enfocar), {once:true});
              else enfocar();
              return;
            }
          }
        });
      }
    }
  };
});
function openFichaModal(uuid, id) {
  const modal = document.getElementById("ficha-modal");
  const loading = document.getElementById("ficha-loading");
  const content = document.getElementById("ficha-content-container");

  modal.classList.remove("hidden");
  modal.classList.add("flex");
  setTimeout(() => {
    modal.classList.remove("opacity-0");
    modal.classList.add("opacity-100");
  }, 10);

  loading.classList.remove("hidden");
  loading.classList.add("flex");
  content.innerHTML = "";

  let url = "/Clinica_Saas/api/ficha-afiliacion?";
  if (uuid) url += "uuid=" + encodeURIComponent(uuid);
  else if (id) url += "id=" + encodeURIComponent(id);
  url += "&_ts=" + Date.now();

  const iframe = document.createElement("iframe");
  iframe.src = url;
  iframe.className = "w-full h-full border-0";
  iframe.id = "ficha-pdf-iframe";

  iframe.onload = function () {
    loading.classList.add("hidden");
    loading.classList.remove("flex");
  };

  iframe.onerror = function () {
    loading.classList.add("hidden");
    loading.classList.remove("flex");
    content.innerHTML =
      '<div class="p-8 text-center text-white">Error al cargar la ficha de afiliación.</div>';
  };

  content.appendChild(iframe);
}

function closeFichaModal() {
  const modal = document.getElementById("ficha-modal");
  modal.classList.remove("opacity-100");
  modal.classList.add("opacity-0");
  setTimeout(() => {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.getElementById("ficha-content-container").innerHTML = "";
  }, 300);
}

function printFicha() {
  const iframe = document.getElementById("ficha-pdf-iframe");
  if (iframe && iframe.contentWindow) {
    iframe.contentWindow.focus();
    iframe.contentWindow.print();
  }
}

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

  const print=document.getElementById('btn-print-ticket');
  window.RecipePdfViewer.open(content,loading,print,url+'&pdf=1','Ticket de cita','ticket');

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
    if (content) {window.RecipePdfViewer.clear(content);content.innerHTML = "";}
  }, 300);
}

function printTicket() {
  if(window.RecipePdfViewer.print(document.getElementById("ticket-content-container")))return;
  const iframe = document.getElementById("ticket-pdf-iframe");
  if (iframe && iframe.contentWindow) {
    iframe.contentWindow.focus();
    iframe.contentWindow.print();
  }
}

// Control compartido de la animación de carga existente en Citas.
function setCitaLoading(visible, title = "", description = "Estamos conectando con el SIS, espera un momento.") {
  const loading = document.getElementById("cita-sis-loading");
  if (!loading) return;
  document.getElementById("cita-sis-loading-title").textContent = visible ? title : "";
  loading.querySelector("small").textContent = description;
  loading.classList.toggle("is-visible", visible);
  loading.setAttribute("aria-hidden", String(!visible));
}

function showCitaValidationModal(msg, type = "error") {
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
          '<svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
      }
      if (closeBtn) closeBtn.style.backgroundColor = "#16a34a";
    } else {
      if (iconDiv) {
        iconDiv.style.backgroundColor = "";
        iconDiv.style.color = "";
        iconDiv.innerHTML =
          '<svg viewBox="0 0 24 24" focusable="false"><path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" /><path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" /></svg>';
      }
      if (closeBtn) closeBtn.style.backgroundColor = "";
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
}

document.addEventListener("click", (event) => {
  const btnLimpiar = event.target.closest("#btn-limpiar-filtros");
  if (btnLimpiar) {
    const filterCard = btnLimpiar.closest(".citas-filter-card");
    if (filterCard) {
      let form = document.createElement("form");
      form.method = "post";
      form.action = "/Clinica_Saas/citas";

      const csrfInput = filterCard.querySelector('input[name="_csrf"]');
      if (csrfInput) {
        let input = document.createElement("input");
        input.type = "hidden";
        input.name = "_csrf";
        input.value = csrfInput.value;
        form.appendChild(input);
      }

      const selects = filterCard.querySelectorAll(".citas-select2");
      selects.forEach((select) => {
        let input = document.createElement("input");
        input.type = "hidden";
        input.name = select.name;
        input.value = "";
        form.appendChild(input);

        const wasFilter = select.classList.contains("citas-calendar-filter");
        if (wasFilter) select.classList.remove("citas-calendar-filter");

        if (typeof jQuery !== "undefined") {
          jQuery(select).val("").trigger("change");
        }

        if (wasFilter)
          setTimeout(() => select.classList.add("citas-calendar-filter"), 50);
      });

      fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        headers: { "X-Requested-With": "XMLHttpRequest" },
      });

      const tableBody = document.querySelector(".citas-schedule-layout tbody");
      if (tableBody) {
        tableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="empty-state-cell empty-state-cell--table">
                            <div class="empty-state-container empty-state-container--table">
                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 10.32843 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                </svg>
                                <span class="empty-state-text">No hay citas registradas.</span>
                            </div>
                        </td>
                    </tr>
                `;
      }

      const resumenLayout = document.querySelector(".citas-schedule-layout");
      if (resumenLayout) resumenLayout.dataset.resumenActivo = "0";
      document
        .querySelectorAll("[data-resumen-stat]")
        .forEach((el) => (el.textContent = "0"));

      const agendaList = document.querySelector(
        ".citas-available-slots-card__list",
      );
      if (agendaList) {
        agendaList.innerHTML = `
                    <div class="empty-state-container min-h-[180px]">
                        <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                            <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                            <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 10.32843 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                            <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                        </svg>
                        <span class="empty-state-text">No hay cupos disponibles.</span>
                    </div>
                `;
      }
      const agendaCount = document.querySelector(
        ".citas-available-slots-card__count",
      );
      if (agendaCount) agendaCount.textContent = "0";
      const pagInfo = document.querySelector(".pagination-info");
      if (pagInfo) pagInfo.textContent = "Mostrando 0 a 0 de 0";
    }
  }
});

if (typeof jQuery !== "undefined") {
  jQuery(document).on("change.select2", ".citas-calendar-filter", function () {
    const form = this.closest("form");
    if (form) {
      form.requestSubmit();
    }
  });
}

document.addEventListener("DOMContentLoaded", function () {
  if (typeof window.initModalAgregarCita === "function") {
    window.initModalAgregarCita();
  }
});

document.addEventListener("DOMContentLoaded", function () {
  if (
    typeof jQuery === "undefined" ||
    typeof jQuery.fn.select2 === "undefined"
  ) {
    return;
  }

  const $paciente = jQuery("#paciente_id");
  const $financiador = jQuery("#financiador_id");
  const $estado = jQuery("#cita-estado");

  if ($paciente.is("select") && !$paciente.hasClass("select2-hidden-accessible")) {
    $paciente.select2({
      theme: "perfil-select",
      width: "100%",
      placeholder: "Buscar por DNI, apellidos o nombres...",
    });
  }

  if (
    $financiador.length &&
    !$financiador.hasClass("select2-hidden-accessible")
  ) {
    $financiador.select2({
      theme: "perfil-select",
      width: "100%",
      placeholder: "Seleccione un financiador",
    });
  }

  if ($estado.length && !$estado.hasClass("select2-hidden-accessible")) {
    $estado.select2({
      theme: "perfil-select",
      width: "100%",
    });
  }

  const btnImprimirDetalle = document.getElementById(
    "btn-imprimir-ticket-detalle",
  );
  if (btnImprimirDetalle) {
    btnImprimirDetalle.addEventListener("click", function () {
      const urlParams = new URLSearchParams(window.location.search);
      const uuid =
        this.dataset.uuid ||
        urlParams.get("uuid") ||
        document.querySelector('input[name="uuid"]')?.value;
      if (uuid) {
        if (typeof openTicketModal === "function") {
          openTicketModal(uuid);
        } else {
          window.open(
            "/Clinica_Saas/citas/ticket-pdf?uuid=" + encodeURIComponent(uuid),
            "_blank",
          );
        }
      }
    });
  }
});

// Solo actualiza los badges existentes; no reinicia filtros ni formularios.
document.addEventListener('DOMContentLoaded', () => {
  let consultando = false;
  const actualizar = async () => {
    const layout = document.querySelector('.citas-schedule-layout');
    if (document.hidden || consultando || !layout) return;
    const nodos = [...document.querySelectorAll('.citas-available-slot[data-uuid], #citas-list .cita-item[data-uuid]')].filter(n => n.dataset.uuid);
    const ids = [...new Set(nodos.map(n => n.dataset.uuid))];
    consultando = true;
    try {
      for (let i=0; i<Math.max(1,ids.length); i+=100) {
        const url = new URL('/Clinica_Saas/citas', location.origin);
        url.searchParams.set('estados_citas', ids.slice(i,i+100).join(','));
        if (i===0) {
          for (const key of ['Fecha','Profesional','Consultorio','Activo']) url.searchParams.set('resumen_'+key.toLowerCase(),layout.dataset['resumen'+key] || '0');
        }
        const r = await fetch(url, {credentials:'same-origin',cache:'no-store',headers:{'X-Requested-With':'XMLHttpRequest'}});
        if (!r.ok) continue;
        const {estados, ahora, resumen} = await r.json();
        if (resumen && layout.isConnected && (layout.dataset.resumenActivo || '0') === url.searchParams.get('resumen_activo')) {
          layout.querySelectorAll('[data-resumen-stat]').forEach(el => {
            const value = resumen[el.dataset.resumenStat];
            if (Number.isInteger(value)) el.textContent = String(value);
          });
          const ocupacion = layout.querySelector('[data-resumen-ocupacion]');
          const barra = layout.querySelector('[data-resumen-barra]');
          if (ocupacion) ocupacion.textContent = `${resumen.total_citas_hoy} / ${resumen.total_cupos}`;
          if (barra) barra.style.width = `${resumen.total_cupos ? Math.min(100,100*resumen.total_citas_hoy/resumen.total_cupos) : 0}%`;
        }
        if (Number.isFinite(ahora)) {
          for (const slot of document.querySelectorAll('.citas-available-slot[data-fin-cupo]')) {
            if (slot.dataset.uuid || slot.dataset.estado !== 'Disponible' || Number(slot.dataset.finCupo)>ahora) continue;
            slot.dataset.estado='Vencido';
            slot.classList.add('opacity-60','cursor-not-allowed');
            const badge=slot.querySelector('[data-cita-badge]');
            if (badge) { badge.textContent='Vencido'; badge.style.setProperty('background-color','#64748b','important'); badge.style.setProperty('color','white','important'); }
          }
          for (const extra of document.querySelectorAll('[data-cita-extra-fin]')) {
            if (Number(extra.dataset.citaExtraFin)<=ahora) { extra.removeAttribute('href'); extra.setAttribute('aria-disabled','true'); extra.classList.add('opacity-60','cursor-not-allowed'); }
          }
        }
        for (const nodo of nodos) {
          const estado = estados?.[nodo.dataset.uuid]?.estado_visible;
          if (!estado || !nodo.isConnected) continue;
          const badge = nodo.querySelector('[data-cita-badge]');
          if (!badge) continue;
          nodo.dataset.estado = estado;
          badge.textContent = estado==='ATENDIDA'?'Atendido':estado.toLowerCase().replace(/_/g,' ').replace(/^\S/, v=>v.toUpperCase());
          if (nodo.classList.contains('cita-item')) {
            badge.classList.remove('badge-particular','badge-masculino','badge-femenino','badge-na');
            badge.classList.add(({CONFIRMADA:'badge-particular',ATENDIDA:'badge-particular',EN_ATENCION:'badge-masculino',CANCELADA:'badge-femenino',NO_ASISTIO:'badge-femenino'})[estado] || 'badge-na');
            const atendida = nodo.querySelector('[data-cita-atendida]');
            if (atendida) { atendida.textContent = estado==='ATENDIDA'?'Sí':'No'; atendida.classList.toggle('badge-particular',estado==='ATENDIDA'); atendida.classList.toggle('badge-na',estado!=='ATENDIDA'); }
          } else {
            badge.style.setProperty('background-color',({CONFIRMADA:'#16a34a',ATENDIDA:'#0891b2',EN_ATENCION:'#9333ea'})[estado] || (nodo.textContent.includes('[ADICIONAL]')?'#ea580c':'#ef4444'),'important');
          }
        }
      }
    } catch (e) { /* Mantener los datos visibles si falla una actualización. */ }
    finally { consultando = false; }
  };
  window.setInterval(actualizar,10000);
  document.addEventListener('visibilitychange', actualizar);
  window.addEventListener('focus', actualizar);
});

// Secciones de cita: mismas clases del componente de pestañas compartido.
document.addEventListener("DOMContentLoaded", () => {
 for (const nav of document.querySelectorAll("#cita-tabs, #cita-datos-tabs")) {
 const tabs=[...nav.querySelectorAll('[role="tab"]')];
 const activate=(tab,focus=false)=>{ if(!tab || tab.hidden) return; tabs.forEach(t=>{const active=t===tab; t.classList.toggle("active",active); t.setAttribute("aria-selected",String(active)); t.tabIndex=active?0:-1; const p=document.getElementById(t.getAttribute("aria-controls")); if(p) p.hidden=!active;}); if(focus) tab.focus(); };
 tabs.forEach(tab=>{tab.addEventListener("click",()=>activate(tab)); tab.addEventListener("keydown",e=>{const visible=tabs.filter(t=>!t.hidden); const i=visible.indexOf(tab); if(i<0) return; let n; if(e.key==="ArrowRight") n=(i+1)%visible.length; else if(e.key==="ArrowLeft") n=(i+visible.length-1)%visible.length; else if(e.key==="Home") n=0; else if(e.key==="End") n=visible.length-1; else return; e.preventDefault(); activate(visible[n],true);});});
 }
 document.querySelectorAll("[data-cita-vista], [data-cita-draft]").forEach(el=>el.removeAttribute("name"));
});

// Reutiliza el endpoint RENIEC de Historia Clínica y la alerta/animación de Citas.
document.addEventListener("DOMContentLoaded", () => {
 const panel = document.getElementById("cita-panel-tutor"); if (!panel) return;
 const type = document.getElementById("tutor_tipo_documento") || panel.querySelector("select");
 const field = k => document.getElementById("cita-vista-tutor-" + k);
 const input = field("doc"), button = document.getElementById("cita-buscar-reniec-tutor");
 const update = () => { const dni = type.value === "1"; input.maxLength = dni ? 8 : 20; input.inputMode = dni ? "numeric" : "text"; if(button){button.hidden=!dni;button.classList.toggle("hidden",!dni);button.classList.toggle("flex",dni);} };
 jQuery(type).on("change", update); update();
 input.addEventListener("input", () => { if(type.value === "1") input.value=input.value.replace(/\D/g, ""); });
 ["nombres","ap","am"].forEach(k => field(k).addEventListener("input", () => { field(k).value=field(k).value.replace(/[^\p{L}\p{M} '’-]/gu, "").toLocaleUpperCase("es"); }));
 const buscar = async () => {
 if (!button || button.disabled || type.value !== "1") return;
 const dni = input.value.trim(); if(!/^\d{8}$/.test(dni)){showCitaValidationModal("Ingrese un DNI válido de 8 dígitos.");return;}
 const loading=document.getElementById("cita-sis-loading");
 const patient=document.getElementById("paciente_id"); const patientId=patient?.value;
 if(loading?.classList.contains("is-visible"))return;
 button.disabled=true; setCitaLoading(true, "Consultando datos RENIEC...", "Estamos consultando los datos del tutor, espera un momento.");
 let error="";
 try {const csrf=document.querySelector('meta[name="csrf-token"]')?.content||""; const response=await fetch("/Clinica_Saas/api/consulta-dni",{method:"POST",credentials:"same-origin",headers:{"Content-Type":"application/json","X-Requested-With":"XMLHttpRequest","X-CSRF-Token":csrf},body:JSON.stringify({dni,tutor:true})}); const payload=await response.json(); const r=payload?.data?.result; if(!response.ok||!payload.success||!r||!r.preNombres)throw new Error(payload.message||"No se encontraron datos para este DNI."); if(input.value.trim()!==dni||type.value!=="1"||patient?.value!==patientId)return; field("nombres").value=r.preNombres||"";field("ap").value=r.apePaterno||"";field("am").value=r.apeMaterno||"";field("fecha").value=(r.feNacimiento||"").replace(/^(\d{2})\/(\d{2})\/(\d{4})$/,"$3-$2-$1");}
 catch(e){error=e.message||"No se pudo consultar RENIEC.";} finally{button.disabled=false;setCitaLoading(false);}
 if(error)showCitaValidationModal(error);
 };
 button?.addEventListener("click",buscar);input.addEventListener("keydown",e=>{if(e.key==="Enter"){e.preventDefault();buscar();}});
});
