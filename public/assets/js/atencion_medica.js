document.addEventListener("DOMContentLoaded", () => {

  if (
    typeof jQuery !== "undefined" &&
    typeof jQuery.fn.select2 !== "undefined"
  ) {
    jQuery(".mental-select2").select2({
      theme: "perfil-select",
      width: "100%",
      minimumResultsForSearch: 0,
    });
  }

  const configEl = document.getElementById("atencion-config-data");
  let config = {};
  if (configEl && configEl.dataset.config) {
    try {
      config = JSON.parse(configEl.dataset.config);
    } catch (e) {
      console.error("Error parsing atencion config:", e);
    }
  }
  const atencionUuid = config.uuid || null;
  const ticketModal = document.getElementById('ticket-modal');
  if (ticketModal) {
    const content = document.getElementById('ticket-content-container');
    const loading = document.getElementById('ticket-loading');
    const print = document.getElementById('btn-print-ticket');
    const titles = {receta:'Ticket de Receta',orden:'Ticket de Orden',insumos:'Ticket de Insumos',interconsulta:'Ticket de Interconsulta',hospitalizacion:'Ticket de Hospitalización'};
    const saved = {receta:config.recetaDetalles,orden:config.procedimientos,insumos:config.insumos,interconsulta:config.interconsultas,hospitalizacion:config.hospitalizacion?[config.hospitalizacion]:[]};
    let trigger = null, closeTimer = null, generation = 0;
    const close = () => {
      generation++;
      window.RecipePdfViewer.clear(content);
      modalHide();
      function modalHide() {
        ticketModal.classList.remove('opacity-100'); ticketModal.classList.add('opacity-0');
        clearTimeout(closeTimer);
        closeTimer=setTimeout(()=>{
          ticketModal.classList.add('hidden'); ticketModal.classList.remove('flex');
          content.replaceChildren(); trigger?.focus();
        },300);
      }
    };
    const open = (button, formato = "ticket") => {
      const kind=button.dataset.ticketKind;
      if (!atencionUuid || !saved[kind]?.length) {
        showValidationModal('Primero guarda los registros de esta sección para imprimirlos.'); return;
      }
      trigger=button; clearTimeout(closeTimer); const current=++generation;
      const isPagedDocument=formato!=='ticket';
      const documentTitles={a4:{receta:'Receta médica - A4',orden:'Orden médica - A4',insumos:'Insumos médicos - A4',interconsulta:'Interconsulta médica - A4',hospitalizacion:'Solicitud de hospitalización - A4'},a5:{receta:'Receta médica - A5',orden:'Orden médica - A5',insumos:'Insumos médicos - A5',interconsulta:'Interconsulta médica - A5',hospitalizacion:'Solicitud de hospitalización - A5'}};
      const previewTitle=isPagedDocument?(documentTitles[formato]?.[kind] || documentTitles.a4[kind] || titles[kind]):titles[kind];
      const panel=ticketModal.firstElementChild;
      panel.classList.toggle('max-w-4xl',isPagedDocument);
      panel.classList.toggle('max-w-[460px]',!isPagedDocument);
      ticketModal.querySelector('h3').textContent=previewTitle;
      ticketModal.classList.remove('hidden'); ticketModal.classList.add('flex');
      requestAnimationFrame(()=>{ticketModal.classList.remove('opacity-0');ticketModal.classList.add('opacity-100');});
      loading.classList.remove('hidden'); loading.classList.add('flex'); print.disabled=true;
      print.title='';
      {
        print.title='Abrir PDF para imprimir desde el visor';
        window.RecipePdfViewer.open(content,loading,print,'/Clinica_Saas/consulta-externa/ticket?'+new URLSearchParams({uuid:atencionUuid,tipo:kind,formato,pdf:'1'}),previewTitle,formato);
        ticketModal.querySelector('.btn-close-ticket')?.focus();return;
      }
    };
    const chooser=document.getElementById('receta-format-modal');
    let recipeTrigger=null;
    const closeChooser=(restoreFocus=true)=>{
      chooser.classList.remove('is-visible');
      const button=recipeTrigger; recipeTrigger=null;
      if(restoreFocus) button?.focus();
      return button;
    };
    if(chooser){
      chooser.querySelectorAll('[data-receta-format]').forEach(option=>option.addEventListener('click',()=>{
        const button=closeChooser(false);
        if(button) open(button,option.dataset.recetaFormat);
      }));
      chooser.querySelector('#receta-format-cancel').addEventListener('click',()=>closeChooser());
      chooser.addEventListener('click',event=>{if(event.target===chooser)closeChooser();});
      document.addEventListener('keydown',event=>{
        if(!chooser.classList.contains('is-visible'))return;
        if(event.key==='Escape'){event.preventDefault();event.stopImmediatePropagation();closeChooser();}
        if(event.key==='Tab'){
          const buttons=[...chooser.querySelectorAll('button')];
          const index=buttons.indexOf(document.activeElement);
          event.preventDefault();event.stopImmediatePropagation();
          buttons[(index+(event.shiftKey?-1:1)+buttons.length)%buttons.length].focus();
        }
      },true);
    }
    document.querySelectorAll('[data-ticket-kind]').forEach(button=>button.addEventListener('click',()=>{
      if(!chooser){open(button);return;}
      if(!atencionUuid||!saved[button.dataset.ticketKind]?.length){showValidationModal('Primero guarda los registros de esta sección para imprimirlos.');return;}
      const documentNames={receta:'receta médica',orden:'orden médica',insumos:'insumos médicos',interconsulta:'interconsulta médica',hospitalizacion:'solicitud de hospitalización'};
      const kind=button.dataset.ticketKind;
      const documentName=documentNames[kind];
      chooser.querySelector('#receta-format-title').textContent='Imprimir '+documentName;
      chooser.querySelector('#receta-format-description').textContent='Seleccione el formato en el que desea imprimir '+(kind==='insumos'?'los ':'la ')+(kind==='interconsulta'?'interconsulta':documentName)+'.';
      window.RecipePdfViewer.configureFormat(chooser,kind==='receta');
      recipeTrigger=button; chooser.classList.add('is-visible'); window.lucide?.createIcons?.(); chooser.querySelector('[data-receta-format]').focus();
    }));
    ticketModal.querySelectorAll('.btn-close-ticket').forEach(button=>button.addEventListener('click',close));
    ticketModal.addEventListener('click',event=>{if(event.target===ticketModal)close();});
    document.addEventListener('keydown',event=>{if(event.key==='Escape'&&!ticketModal.classList.contains('hidden'))close();});
    print.addEventListener('click',()=>{if(print.disabled)return;if(window.RecipePdfViewer.active(content)){window.RecipePdfViewer.print(content);return;}const win=content.querySelector('iframe')?.contentWindow;if(win){win.focus();win.print();}});
  }
  const isReadOnly = Boolean(config.isReadOnly);
  const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  // Mostrar cantidades sin ceros decimales innecesarios, sin redondear valores reales.
  const formatQuantity = value => {
    const raw = String(value ?? "").trim();
    return /^\d+(?:\.\d+)?$/.test(raw) ? raw.replace(/(\.\d*?[1-9])0+$|\.0+$/, "$1") : raw;
  };
  const specialized = config.especializados || {};
  document.querySelectorAll('[data-clinical-field]').forEach(field => {
    const tab = field.closest('.tab-pane').id.slice(4);
    const value = specialized[tab]?.[field.dataset.clinicalField];
    if (value !== undefined) { if(field.type==='checkbox') field.checked=Boolean(value); else field.value=value; }
    if(isReadOnly) field.disabled=true;
    if(field.tagName==='SELECT' && window.jQuery) window.jQuery(field).trigger('change.select2');
  });

  const getPhotoData = async () => Promise.all((window.ortodonciaFiles || []).map(file => new Promise((resolve,reject)=>{ const reader=new FileReader(); reader.onload=()=>resolve(reader.result);reader.onerror=reject;reader.readAsDataURL(file); })));
  async function collectSpecialized() {
    const result={};
    document.querySelectorAll('[data-clinical-field]').forEach(field=>{ const key=field.closest('.tab-pane').id.slice(4); (result[key] ||= {})[field.dataset.clinicalField]=field.type==='checkbox'?field.checked:field.value; });
    if(result.odontograma) result.odontograma.piezas=window.getOdontogramaData();
    if(result.ortodoncia) result.ortodoncia.fotos=[...(window.ortodonciaSaved || []),...await getPhotoData()];
    return result;
  }
  let saving=false;

  let diagnosticosList = Array.isArray(config.diagnosticos)
    ? [...config.diagnosticos]
    : [];
  let recetaList = Array.isArray(config.recetaDetalles)
    ? [...config.recetaDetalles]
    : [];
  let procList = Array.isArray(config.procedimientos)
    ? [...config.procedimientos]
    : [];
  let icList = Array.isArray(config.interconsultas)
    ? [...config.interconsultas]
    : [];

  const btnFinalizarAtencion = document.getElementById(
    "btn-finalizar-atencion",
  );

  let onModalConfirm = null;
  let saveConfirmed = false;

  const showValidationModal = (msg, type = "error", title = "Validación", onConfirm = null) => {
    const modal = document.getElementById("validation-modal");
    const titleEl = document.getElementById("validation-modal-title");
    const messageEl = document.getElementById("validation-modal-message");
    const closeBtn = document.getElementById("validation-modal-close");
    const iconDiv = modal?.querySelector(".validation-modal__icon");

    if (modal && messageEl) {
      onModalConfirm = onConfirm;
      modal.classList.toggle("validation-modal--success", type === "success");
      messageEl.innerHTML = type === "success" ? escapeHtml(msg) : msg;
      if (titleEl) titleEl.textContent = title;

      if (type === "success") {
        if (iconDiv) {
          iconDiv.style.backgroundColor = "#dcfce7";
          iconDiv.style.color = "#16a34a";
          iconDiv.innerHTML =
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>';
        }
        if (closeBtn) closeBtn.style.backgroundColor = "#16a34a";
      } else if (type === "warning") {
        if (iconDiv) {
          iconDiv.style.backgroundColor = "#fef3c7";
          iconDiv.style.color = "#d97706";
          iconDiv.innerHTML =
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><path d="M12 9v4m0 4h.01"/></svg>';
        }
        if (closeBtn) closeBtn.style.backgroundColor = "#d97706";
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

      const closeModal = () => {
        modal.classList.remove("is-visible");
        const callback = onModalConfirm;
        onModalConfirm = null;
        callback?.();
      };
      if (closeBtn && !closeBtn.dataset.listenerAttached) {
        closeBtn.addEventListener("click", closeModal);
        closeBtn.dataset.listenerAttached = "true";
      }
      if (!modal.dataset.listenerAttached) {
        modal.addEventListener("click", (e) => {
          if (e.target === modal && !onModalConfirm) closeModal();
        });
        modal.dataset.listenerAttached = "true";
      }
      closeBtn?.focus();
    } else {
      alert(msg.replace(/<br>/g, "\n"));
      onConfirm?.();
    }
  };

  document.addEventListener("keydown", (e) => {
    if (onModalConfirm && (e.key === "Escape" || e.key === "Tab")) {
      e.preventDefault();
      document.getElementById("validation-modal-close")?.focus();
      return;
    }
    if (e.key === "Escape") {
      const modal = document.getElementById("validation-modal");
      if (modal?.classList.contains("is-visible")) {
        modal.classList.remove("is-visible");
      }
      if (deleteDiagModal && !deleteDiagModal.classList.contains("hidden")) {
        closeDeleteDiagModal();
      }
      if (finalizarModal && !finalizarModal.classList.contains("hidden")) {
        closeFinalizarModal();
      }
    }
  });

  const tabBtns = document.querySelectorAll("#estacion-tabs .tab-btn");
  tabBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetTab = btn.getAttribute("data-tab");

      tabBtns.forEach((b) => {
        b.classList.remove("active");
      });

      btn.classList.add("active");

      document
        .querySelectorAll(".tab-pane")
        .forEach((pane) => pane.classList.add("hidden"));
      const targetPane = document.getElementById(targetTab);
      if (targetPane) targetPane.classList.remove("hidden");

      if (typeof lucide !== "undefined") lucide.createIcons();
    });
  });

  // Subpestañas de procedimientos: conservan los formularios y sus listas en el DOM.
  function bindSubtabs(navId, onActivate = () => {}) {
    const buttons = Array.from(document.getElementById(navId)?.querySelectorAll('[data-subtab]') || []);
    function activate(id, focus = false) {
      if (!buttons.some(button => button.dataset.subtab === id)) return;
      buttons.forEach(button => {
        const active = button.dataset.subtab === id;
        button.classList.toggle('active', active);
        button.setAttribute('aria-selected', String(active));
        button.tabIndex = active ? 0 : -1;
        const panel = document.getElementById(button.dataset.subtab);
        if (panel) panel.hidden = !active;
        if (active && focus) button.focus();
      });
      onActivate(id);
    }
    buttons.forEach((button,index) => {
      button.addEventListener('click', () => activate(button.dataset.subtab));
      button.addEventListener('keydown', event => {
        const last = buttons.length-1;
        const next = {ArrowLeft:(index+last)%buttons.length,ArrowRight:(index+1)%buttons.length,Home:0,End:last}[event.key];
        if(next===undefined)return;
        event.preventDefault(); activate(buttons[next].dataset.subtab,true);
      });
    });
    return activate;
  }
  const activateProcedureSubtab = bindSubtabs('procedimiento-subtabs');
  const activateInterconsultaSubtab = bindSubtabs('interconsulta-subtabs', id => {
    if(id==='subtab-hospitalizacion') refreshHospitalDiagnoses();
  });
  const hosp = id => document.getElementById('hosp-'+id);
  const hospitalPreview = !isReadOnly && Boolean(config.canPreviewHospitalization) && !config.canHospitalize;
  let hospitalOrder = hospitalPreview ? null : (config.hospitalizacion || null);
  const hospitalEditable = !isReadOnly && (config.canHospitalize || hospitalPreview) && Boolean(hosp('add'));
  let hospitalSelected = false;
  const hospitalRemovable = () => hospitalEditable && hospitalOrder && (hospitalPreview || hospitalOrder.estado === 'BORRADOR');
  function hospitalSelect(value) {
    hospitalSelected = Boolean(value && hospitalRemovable());
    const row = hosp('table-body')?.querySelector('.paciente-item');
    row?.classList.toggle('selected', hospitalSelected);
    row?.setAttribute('aria-selected', String(hospitalSelected));
    if (hosp('remove')) hosp('remove').disabled = !hospitalSelected;
  }
  const hospitalEmpty = hosp('table-body')?.firstElementChild?.cloneNode(true);
  function refreshHospitalDiagnoses() {
    const select=hosp('diagnostico'); if(!select)return;
    const previous=select.value;
    select.replaceChildren(new Option('Seleccione diagnóstico de la atención...',''));
    diagnosticosList.forEach(d => select.add(new Option([d.codigo,d.descripcion].filter(Boolean).join(' - '),String(d.diagnostico_id))));
    select.value=previous;
    if(window.jQuery)jQuery(select).trigger('change.select2');
  }
  const hospitalFields=['servicio','prioridad','diagnostico','fecha','motivo','indicaciones'];
  const hospitalKeys=['servicio_id','prioridad','diagnostico_id','fecha_prevista','motivo','indicaciones'];
  function hospitalFill(order) {
    if(!hospitalEditable)return;
    refreshHospitalDiagnoses();
    hospitalFields.forEach((key,i)=>{const el=hosp(key);el.value=order?.[hospitalKeys[i]]??'';if(el.tagName==='SELECT'&&window.jQuery)jQuery(el).trigger('change.select2');});
  }
  function hospitalRead(){return Object.fromEntries(hospitalFields.map((key,i)=>[hospitalKeys[i],hosp(key).value.trim()]));}
  function hospitalRender(){
    const tbody=hosp('table-body');if(!tbody)return;
    hospitalSelected = false;
    tbody.replaceChildren();
    if(hospitalOrder){
      const row=document.createElement('tr');
      const date=String(hospitalOrder.fecha_prevista||'').split('-').reverse().join('/');
      for(const value of [date,hospitalOrder.servicio_nombre,hospitalOrder.diagnostico_nombre,hospitalOrder.prioridad,hospitalOrder.motivo,hospitalOrder.indicaciones,String(hospitalOrder.estado||'BORRADOR').replace(/_/g,' ')]){
        const td=document.createElement('td');td.className='table-cell whitespace-nowrap';td.textContent=value||'—';row.append(td);
      }
      if (hospitalRemovable()) {
        row.classList.add('paciente-item');
        row.tabIndex = 0;
        row.setAttribute('aria-selected','false');
        row.addEventListener('click', () => hospitalSelect(!hospitalSelected));
        row.addEventListener('keydown', event => { if (['Enter',' '].includes(event.key)) { event.preventDefault(); hospitalSelect(!hospitalSelected); } });
      }
      tbody.append(row);
    }else if(hospitalEmpty)tbody.append(hospitalEmpty.cloneNode(true));
    hosp('pagination-info').textContent=hospitalOrder?'Mostrando 1 a 1 de 1':'Mostrando 0 a 0 de 0';
    hospitalSelect(false);
  }
  if(hospitalEditable){
    if(window.jQuery?.fn?.select2) jQuery('.hosp-select').select2({theme:'perfil-select',width:'100%',minimumResultsForSearch:0});
    for(const key of ['motivo','indicaciones'])hosp(key).addEventListener('input',()=>{const el=hosp(key),start=el.selectionStart,end=el.selectionEnd;el.value=el.value.toLocaleUpperCase('es-PE');el.setSelectionRange(start,end);});
    hospitalFill(hospitalOrder);
    hosp('add').addEventListener('click',()=>{
      const data=hospitalRead();
      if(!data.servicio_id||!data.prioridad||!data.diagnostico_id||!data.motivo||!data.fecha_prevista){showValidationModal('Complete el servicio, la prioridad, el diagnóstico, la fecha prevista y el motivo de hospitalización.');return;}
      if(data.motivo.length>4000||data.indicaciones.length>4000){showValidationModal('Los textos de hospitalización no deben superar 4000 caracteres.');return;}
      hospitalOrder={...data,servicio_nombre:hosp('servicio').selectedOptions[0].text,diagnostico_nombre:hosp('diagnostico').selectedOptions[0].text,estado:hospitalPreview?'PRUEBA':'BORRADOR'};
      hospitalRender();
    });
    hosp('remove').addEventListener('click',()=>{
      if (!hospitalSelected || !hospitalRemovable()) return;
      const target = hospitalOrder;
      openDeleteMedModal(target.servicio_nombre || '', {
        title:'¿Eliminar solicitud de hospitalización?',
        message:'Estás a punto de eliminar la solicitud de hospitalización de esta atención.',
        help:'Podrás volver a agregar la solicitud de hospitalización cuando lo necesites.',
        button:'Eliminar solicitud',
        confirm:()=>{if(hospitalOrder!==target || !hospitalRemovable())return;hospitalOrder=null;hospitalFill(null);hospitalRender();}
      });
    });
    document.addEventListener('click', event => {
      if (hospitalSelected && !event.target.closest('#hosp-table-body .paciente-item, #hosp-remove, #delete-med-modal')) hospitalSelect(false);
    });
  }
  hospitalRender();

  const pesoInput = document.getElementById("sv-peso");
  const tallaInput = document.getElementById("sv-talla");
  const valorEl = document.getElementById("sv-imc-valor");
  const badgeEl = document.getElementById("sv-imc-badge");

  const calcularIMC = () => {
    const peso = parseFloat(pesoInput?.value) || 0;
    let talla = parseFloat(tallaInput?.value) || 0;

    if (peso > 0 && talla > 0) {
      if (talla > 3) talla = talla / 100;
      const imc = (peso / (talla * talla)).toFixed(2);
      if (valorEl) valorEl.textContent = imc;

      if (badgeEl) {
        badgeEl.className = "px-2.5 py-0.5 rounded text-xs font-bold";
        if (imc < 18.5) {
          badgeEl.textContent = "Bajo Peso";
          badgeEl.classList.add("imc-bajo");
        } else if (imc < 25.0) {
          badgeEl.textContent = "Normal";
          badgeEl.classList.add("imc-normal");
        } else if (imc < 30.0) {
          badgeEl.textContent = "Sobrepeso";
          badgeEl.classList.add("imc-sobrepeso");
        } else {
          badgeEl.textContent = "Obesidad";
          badgeEl.classList.add("imc-obesidad");
        }
      }
    } else {
      if (valorEl) valorEl.textContent = "—";
      if (badgeEl) {
        badgeEl.textContent = "Pendiente";
        badgeEl.className =
          "px-2.5 py-0.5 rounded text-xs font-bold bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300";
      }
    }
  };

  pesoInput?.addEventListener("input", calcularIMC);
  tallaInput?.addEventListener("input", calcularIMC);
  calcularIMC();

  const $diagSelect =
    typeof jQuery !== "undefined" ? jQuery("#diag-busqueda") : null;
  const $tipoSelect =
    typeof jQuery !== "undefined" ? jQuery("#diag-tipo") : null;

  if ($tipoSelect && typeof $tipoSelect.select2 === "function") {
    $tipoSelect.select2({
      theme: "perfil-select",
      width: "100%",
      minimumResultsForSearch: 0,
      language: {
        noResults: function () {
          return "No se encontraron tipos de diagnóstico";
        },
        searching: function () {
          return "Buscando...";
        },
      },
    });
  }

  if ($diagSelect && typeof $diagSelect.select2 === "function") {
    $diagSelect.select2({
      theme: "perfil-select",
      placeholder: "Escribe para buscar (Ej: A00, Cólera, Gastritis)...",
      allowClear: false,
      width: "100%",
      minimumInputLength: 0,
      ajax: {
        url: "/Clinica_Saas/consulta-externa/buscar-cie10",
        dataType: "json",
        delay: 250,
        data: function (params) {
          return {
            q: params.term || "",
          };
        },
        processResults: function (data) {
          return {
            results: (data.results || data.data || []).map(function (item) {
              return {
                id: item.id_diagnostico || item.id,
                text: item.codigo + " - " + item.descripcion,
                codigo: item.codigo,
                descripcion: item.descripcion,
              };
            }),
          };
        },
        cache: true,
      },
      templateResult: function (item) {
        if (!item.id) return item.text;
        return jQuery(`
                    <div class="py-1">
                        <strong class="font-mono text-blue-600 dark:text-blue-400">${escapeHtml(item.codigo || "")}</strong>
                        <span class="text-slate-700 dark:text-slate-300 ml-1.5">- ${item.descripcion || item.text}</span>
                    </div>
                `);
      },
      templateSelection: function (item) {
        if (!item.id) return item.text;
        return item.codigo ? item.codigo + " - " + item.descripcion : item.text;
      },
      language: {
        noResults: function () {
          return "No se encontraron diagnósticos CIE-10";
        },
        searching: function () {
          return "Buscando diagnósticos CIE-10...";
        },
        inputTooShort: function () {
          return "Escribe para buscar (Ej: A00, Cólera, Gastritis)...";
        },
      },
    });
  }

  document.getElementById("btn-agregar-diag")?.addEventListener("click", () => {
    let selectedItem = null;
    if ($diagSelect && typeof $diagSelect.select2 === "function") {
      const data = $diagSelect.select2("data");
      if (data && data.length > 0 && data[0].id) {
        selectedItem = data[0];
      }
    }

    if (!selectedItem || !selectedItem.id) {
      showValidationModal(
        "Por favor busque y seleccione un diagnóstico CIE-10 de la lista.",
      );
      return;
    }

    const id = selectedItem.id;
    const code =
      selectedItem.codigo || (selectedItem.text.split(" - ")[0] || "").trim();
    const desc =
      selectedItem.descripcion ||
      (selectedItem.text.includes(" - ")
        ? selectedItem.text.substring(selectedItem.text.indexOf(" - ") + 3)
        : selectedItem.text
      ).trim();
    const tipo = document.getElementById("diag-tipo")?.value || "PRESUNTIVO";

    if (diagnosticosList.some((d) => String(d.diagnostico_id) === String(id))) {
      showValidationModal("Este diagnóstico ya está agregado a la atención.");
      return;
    }

    const isFirst = diagnosticosList.length === 0;
    diagnosticosList.push({
      diagnostico_id: id,
      codigo: code,
      descripcion: desc,
      tipo: tipo,
      principal: diagnosticosList.length === 0,
      observacion: "",
    });

    if ($diagSelect && typeof $diagSelect.select2 === "function") {
      $diagSelect.val(null).trigger("change");
    }

    selectedDiagIndex = null;
    renderDiagnosticos();
  });

  const deleteDiagModal = document.getElementById("delete-diag-modal");
  const deleteDiagModalContent = document.getElementById(
    "delete-diag-modal-content",
  );
  const btnCancelDeleteDiag = document.getElementById("btn-cancel-delete-diag");
  const btnConfirmDeleteDiag = document.getElementById(
    "btn-confirm-delete-diag",
  );
  const deleteDiagNombre = document.getElementById("delete-diag-nombre");

  const openDeleteDiagModal = (diagTexto) => {
    if (!deleteDiagModal || !deleteDiagModalContent) return;
    if (deleteDiagNombre) {
      deleteDiagNombre.textContent = `"${diagTexto}"`;
    }
    deleteDiagModal.classList.remove("hidden");
    deleteDiagModal.classList.add("flex");
    void deleteDiagModal.offsetWidth;
    deleteDiagModal.classList.remove("opacity-0");
    deleteDiagModalContent.classList.remove("scale-95", "opacity-0");
    deleteDiagModalContent.classList.add("scale-100", "opacity-100");
    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const closeDeleteDiagModal = () => {
    if (!deleteDiagModal || !deleteDiagModalContent) return;
    deleteDiagModal.classList.add("opacity-0");
    deleteDiagModalContent.classList.remove("scale-100", "opacity-100");
    deleteDiagModalContent.classList.add("scale-95", "opacity-0");
    setTimeout(() => {
      deleteDiagModal.classList.remove("flex");
      deleteDiagModal.classList.add("hidden");
    }, 300);
  };

  btnCancelDeleteDiag?.addEventListener("click", closeDeleteDiagModal);
  deleteDiagModal?.addEventListener("click", (e) => {
    if (e.target === deleteDiagModal) closeDeleteDiagModal();
  });

  btnConfirmDeleteDiag?.addEventListener("click", () => {
    if (selectedDiagIndex !== null) {
      window.removeDiag(selectedDiagIndex);
    }
    closeDeleteDiagModal();
  });

  document
    .getElementById("btn-eliminar-diag")
    ?.addEventListener("click", () => {
      if (isReadOnly || selectedDiagIndex === null) return;
      if (!diagnosticosList || !diagnosticosList[selectedDiagIndex]) return;

      const targetDiag = diagnosticosList[selectedDiagIndex];
      const diagNombre = `${targetDiag.codigo} - ${targetDiag.descripcion}`;
      openDeleteDiagModal(diagNombre);
    });

  let selectedDiagIndex = null;
  let diagCurrentPage = 1;
  const diagPageSize = 10;

  window.selectDiagRow = (index, event) => {
    if (event && typeof event.stopPropagation === "function") {
      event.stopPropagation();
    }
    if (isReadOnly) return;
    selectedDiagIndex = selectedDiagIndex === index ? null : index;
    renderDiagnosticos();
  };

  document.getElementById("tabla-diag-body")?.addEventListener("click", (e) => {
    const row = e.target.closest("tr.paciente-item");
    if (row) {
      e.stopPropagation();
    }
  });

  document.addEventListener("click", (e) => {
    if (selectedDiagIndex === null) return;
    if (e.target.closest("#tabla-diag-body tr")) return;
    if (e.target.closest("#btn-eliminar-diag")) return;
    if (e.target.closest("#delete-diag-modal")) return;

    selectedDiagIndex = null;
    renderDiagnosticos();
  });

  const renderDiagnosticos = () => {
    const tbody = document.getElementById("tabla-diag-body");
    const badgeCount = document.getElementById("diag-count-badge");
    const paginationInfo = document.getElementById("diag-pagination-info");
    const pageCurrent = document.getElementById("diag-page-current");
    const btnPrev = document.getElementById("btn-diag-prev");
    const btnNext = document.getElementById("btn-diag-next");
    const btnEliminar = document.getElementById("btn-eliminar-diag");

    if (!tbody) return;

    const total = diagnosticosList.length;
    if (badgeCount)
      badgeCount.textContent = `${total} ${total === 1 ? "diagnóstico" : "diagnósticos"}`;

    const totalPages = Math.max(1, Math.ceil(total / diagPageSize));
    if (diagCurrentPage > totalPages) diagCurrentPage = totalPages;
    if (diagCurrentPage < 1) diagCurrentPage = 1;

    if (
      selectedDiagIndex !== null &&
      (selectedDiagIndex < 0 || selectedDiagIndex >= total)
    ) {
      selectedDiagIndex = null;
    }

    if (btnEliminar) {
      btnEliminar.disabled = selectedDiagIndex === null || isReadOnly;
    }

    if (total === 0) {
      tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-state-cell">
                        <div class="empty-state-container">
                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                            </svg>
                            <span class="empty-state-text">No se han registrado diagnósticos.</span>
                        </div>
                    </td>
                </tr>`;
      if (paginationInfo) paginationInfo.textContent = "Mostrando 0 a 0 de 0";
      if (pageCurrent) pageCurrent.textContent = "1";
      if (btnPrev) {
        btnPrev.disabled = true;
        btnPrev.className = "btn-page btn-page-disabled";
      }
      if (btnNext) {
        btnNext.disabled = true;
        btnNext.className = "btn-page btn-page-disabled";
      }
      return;
    }

    const startIndex = (diagCurrentPage - 1) * diagPageSize;
    const endIndex = Math.min(startIndex + diagPageSize, total);
    const pagedItems = diagnosticosList.slice(startIndex, endIndex);

    tbody.innerHTML = pagedItems
      .map((d, i) => {
        const actualIndex = startIndex + i;
        const isSelected = selectedDiagIndex === actualIndex;
        return `
                <tr class="paciente-item ${isSelected ? "selected" : ""}" onclick="window.selectDiagRow(${actualIndex}, event)" style="cursor: pointer;">
                    <td class="table-cell whitespace-nowrap" style="width: 50px;">
                        ${actualIndex + 1}
                    </td>
                    <td class="table-cell whitespace-nowrap" style="width: 140px;">
                        ${escapeHtml(d.codigo)}
                    </td>
                    <td class="table-cell whitespace-nowrap">
                        ${escapeHtml(d.descripcion)}
                    </td>
                    <td class="table-cell whitespace-nowrap" style="width: 160px;">
                        <span class="badge badge-masculino">
                            ${escapeHtml(d.tipo)}
                        </span>
                    </td>
                </tr>
            `;
      })
      .join("");

    if (paginationInfo)
      paginationInfo.textContent = `Mostrando ${startIndex + 1} a ${endIndex} de ${total}`;
    if (pageCurrent) pageCurrent.textContent = String(diagCurrentPage);

    if (btnPrev) {
      if (diagCurrentPage > 1) {
        btnPrev.disabled = false;
        btnPrev.className = "btn-page btn-page-link";
      } else {
        btnPrev.disabled = true;
        btnPrev.className = "btn-page btn-page-disabled";
      }
    }

    if (btnNext) {
      if (diagCurrentPage < totalPages) {
        btnNext.disabled = false;
        btnNext.className = "btn-page btn-page-link";
      } else {
        btnNext.disabled = true;
        btnNext.className = "btn-page btn-page-disabled";
      }
    }

    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  document.getElementById("btn-diag-prev")?.addEventListener("click", () => {
    if (diagCurrentPage > 1) {
      diagCurrentPage--;
      renderDiagnosticos();
    }
  });

  document.getElementById("btn-diag-next")?.addEventListener("click", () => {
    const totalPages = Math.max(
      1,
      Math.ceil(diagnosticosList.length / diagPageSize),
    );
    if (diagCurrentPage < totalPages) {
      diagCurrentPage++;
      renderDiagnosticos();
    }
  });

  window.removeDiag = (index) => {
    if (isReadOnly) return;
    diagnosticosList.splice(index, 1);
    selectedDiagIndex = null;
    renderDiagnosticos();
  };

  // 4. PRESCRIPCIÓN DE MEDICAMENTOS (Búsqueda Select2 AJAX)
  const $medSelect =
    typeof jQuery !== "undefined" ? jQuery("#rec-med-select") : null;
  const $dosisSelect =
    typeof jQuery !== "undefined" ? jQuery("#rec-dosis") : null;
  const $frecSelect =
    typeof jQuery !== "undefined" ? jQuery("#rec-frec") : null;
  const $durSelect = typeof jQuery !== "undefined" ? jQuery("#rec-dur") : null;

  if ($medSelect && typeof $medSelect.select2 === "function") {
    $medSelect.select2({
      theme: "perfil-select",
      placeholder: "Escribe para buscar (Ej: MED-001, Paracetamol)...",
      allowClear: false,
      width: "100%",
      minimumInputLength: 0,
      ajax: {
        url: "/Clinica_Saas/consulta-externa/buscar-medicamentos",
        dataType: "json",
        delay: 250,
        data: function (params) {
          return {
            q: params.term || "",
          };
        },
        processResults: function (data) {
          return {
            results: (data.results || data.data || []).map(function (item) {
              return {
                id: item.id_producto || item.id,
                text: item.codigo + " - " + item.nombre,
                codigo: item.codigo,
                nombre: item.nombre,
                concentracion: item.concentracion,
                presentacion: item.presentacion,
              };
            }),
          };
        },
        cache: true,
      },
      templateResult: function (item) {
        if (!item.id) return item.text;
        return jQuery(`
                    <div class="py-1">
                        <strong class="font-mono text-blue-600 dark:text-blue-400">${escapeHtml(item.codigo || "")}</strong>
                        <span class="text-slate-700 dark:text-slate-300 ml-1.5">- ${item.nombre || item.text}</span>
                        ${item.presentacion ? `<span class="text-xs text-slate-400 ml-1">(${escapeHtml(item.presentacion)})</span>` : ""}
                    </div>
                `);
      },
      templateSelection: function (item) {
        if (!item.id) return item.text;
        return item.codigo ? item.codigo + " - " + item.nombre : item.text;
      },
      language: {
        noResults: function () {
          return "No se encontraron medicamentos en el catálogo";
        },
        searching: function () {
          return "Buscando medicamentos...";
        },
        inputTooShort: function () {
          return "Escribe para buscar por código o nombre...";
        },
      },
    });
  }

  if ($dosisSelect && typeof $dosisSelect.select2 === "function") {
    $dosisSelect.select2({
      theme: "perfil-select",
      placeholder: "Seleccione...",
      allowClear: false,
      width: "100%",
      minimumInputLength: 0,
      ajax: {
        url: "/Clinica_Saas/consulta-externa/buscar-dosis",
        dataType: "json",
        delay: 250,
        data: function (params) {
          return { q: params.term || "" };
        },
        processResults: function (data) {
          return {
            results: (data.results || data.data || []).map(function (item) {
              return {
                id: item.id_via || item.id,
                text: item.nombre || item.text,
              };
            }),
          };
        },
        cache: true,
      },
    });
  }

  if ($frecSelect && typeof $frecSelect.select2 === "function") {
    $frecSelect.select2({
      theme: "perfil-select",
      placeholder: "Seleccione...",
      allowClear: false,
      width: "100%",
      minimumInputLength: 0,
      ajax: {
        url: "/Clinica_Saas/consulta-externa/buscar-frecuencias",
        dataType: "json",
        delay: 250,
        data: function (params) {
          return { q: params.term || "" };
        },
        processResults: function (data) {
          return {
            results: (data.results || data.data || []).map(function (item) {
              return {
                id: item.id_frecuencia || item.id,
                text: item.nombre || item.text,
              };
            }),
          };
        },
        cache: true,
      },
    });
  }

  if ($durSelect && typeof $durSelect.select2 === "function") {
    $durSelect.select2({
      theme: "perfil-select",
      placeholder: "Seleccione...",
      allowClear: false,
      width: "100%",
      minimumInputLength: 0,
      ajax: {
        url: "/Clinica_Saas/consulta-externa/buscar-duraciones",
        dataType: "json",
        delay: 250,
        data: function (params) {
          return { q: params.term || "" };
        },
        processResults: function (data) {
          return {
            results: (data.results || data.data || []).map(function (item) {
              return {
                id: item.id_duracion || item.id,
                text: item.nombre || item.text,
              };
            }),
          };
        },
        cache: true,
      },
    });
  }

  document.getElementById("btn-agregar-med")?.addEventListener("click", () => {
    if(isReadOnly || !config.canPrescribe)return;
    let selectedProduct = null;
    if ($medSelect && typeof $medSelect.select2 === "function") {
      const data = $medSelect.select2("data");
      if (data && data.length > 0 && data[0].id) {
        selectedProduct = data[0];
      }
    }

    if (!selectedProduct || !selectedProduct.id) {
      showValidationModal(
        "Por favor busque y seleccione un medicamento de la lista.",
      );
      return;
    }

    const cant = document.getElementById("rec-cant")?.value.trim() || 1;
    const dosis =
      $dosisSelect && $dosisSelect.select2("data").length > 0
        ? $dosisSelect.select2("data")[0].text
        : "";
    const frec =
      $frecSelect && $frecSelect.select2("data").length > 0
        ? $frecSelect.select2("data")[0].text
        : "";
    const dur =
      $durSelect && $durSelect.select2("data").length > 0
        ? $durSelect.select2("data")[0].text
        : "";
    const ind = document.getElementById("rec-ind")?.value.trim();

    if (parseInt(cant, 10) <= 0) {
      showValidationModal("Por favor ingrese una cantidad válida mayor a 0.");
      return;
    }

    recetaList.push({
      medicamento_id: parseInt(selectedProduct.id, 10) || 0,
      producto_codigo: selectedProduct.codigo || "",
      producto_nombre: selectedProduct.nombre || selectedProduct.text,
      cantidad: cant,
      dosis: dosis,
      frecuencia: frec,
      via_administracion: "Oral",
      duracion: dur,
      indicaciones: ind,
    });

    if ($medSelect && typeof $medSelect.val === "function") {
      $medSelect.val(null).trigger("change");
    }
    if ($dosisSelect && typeof $dosisSelect.val === "function") {
      $dosisSelect.val(null).trigger("change");
    }
    if ($frecSelect && typeof $frecSelect.val === "function") {
      $frecSelect.val(null).trigger("change");
    }
    if ($durSelect && typeof $durSelect.val === "function") {
      $durSelect.val(null).trigger("change");
    }
    document.getElementById("rec-cant").value = "";
    document.getElementById("rec-ind").value = "";

    renderReceta();
  });

  const deleteMedModal = document.getElementById("delete-med-modal");
  const deleteMedModalContent = document.getElementById(
    "delete-med-modal-content",
  );
  const btnCancelDeleteMed = document.getElementById("btn-cancel-delete-med");
  const btnConfirmDeleteMed = document.getElementById("btn-confirm-delete-med");
  const deleteMedNombre = document.getElementById("delete-med-nombre");

  let deleteMedAction = null;
  let deleteMedCloseTimer = null;
  const deleteMedTitle = deleteMedModalContent?.querySelector('h3');
  const deleteMedMessage = deleteMedTitle?.nextElementSibling;
  const deleteMedHelp = deleteMedModalContent?.querySelector('.leading-snug');
  const deleteMedButtonText = Array.from(btnConfirmDeleteMed?.childNodes || []).find(node => node.nodeType === Node.TEXT_NODE && node.textContent.trim());
  const deleteMedOriginal = [deleteMedTitle, deleteMedMessage, deleteMedHelp, deleteMedButtonText].map(node => node?.textContent);
  const openDeleteMedModal = (medTexto, options = null) => {
    if (!deleteMedModal || !deleteMedModalContent) return;
    clearTimeout(deleteMedCloseTimer);
    deleteMedAction = options?.confirm || null;
    [deleteMedTitle, deleteMedMessage, deleteMedHelp, deleteMedButtonText].forEach((node,i)=>{
      if(node) node.textContent = options ? [options.title,options.message,options.help,' '+options.button][i] : deleteMedOriginal[i];
    });
    if (deleteMedNombre) deleteMedNombre.textContent = medTexto;

    deleteMedModal.classList.remove("hidden");
    deleteMedModal.classList.add("flex");

    requestAnimationFrame(() => {
      deleteMedModal.classList.remove("opacity-0");
      deleteMedModalContent.classList.remove("scale-95", "opacity-0");
    });
  };

  const closeDeleteMedModal = () => {
    if (!deleteMedModal || !deleteMedModalContent) return;
    deleteMedModal.classList.add("opacity-0");
    deleteMedModalContent.classList.add("scale-95", "opacity-0");

    deleteMedAction = null;
    clearTimeout(deleteMedCloseTimer);
    deleteMedCloseTimer = setTimeout(() => {
      deleteMedModal.classList.add("hidden");
      deleteMedModal.classList.remove("flex");
    }, 300);
  };

  btnCancelDeleteMed?.addEventListener("click", closeDeleteMedModal);

  btnConfirmDeleteMed?.addEventListener("click", () => {
    if (deleteMedModal.classList.contains("opacity-0")) return;
    if (deleteMedAction) {
      deleteMedAction();
      closeDeleteMedModal();
      return;
    }
    if (selectedMedIndex !== null) {
      recetaList.splice(selectedMedIndex, 1);
      selectedMedIndex = null;
      renderReceta();
    }
    closeDeleteMedModal();
  });

  document.getElementById("btn-eliminar-med")?.addEventListener("click", () => {
    if (isReadOnly || !config.canPrescribe || selectedMedIndex === null) return;
    if (!recetaList || !recetaList[selectedMedIndex]) return;

    const targetMed = recetaList[selectedMedIndex];
    const medNombre = `${targetMed.producto_codigo ? targetMed.producto_codigo + " - " : ""}${targetMed.producto_nombre}`;
    openDeleteMedModal(medNombre);
  });

  let selectedMedIndex = null;
  let recCurrentPage = 1;
  const recPageSize = 10;

  window.selectMedRow = (index, event) => {
    if (event) {
      event.stopPropagation();
    }
    if (isReadOnly) return;
    selectedMedIndex = selectedMedIndex === index ? null : index;
    renderReceta();
  };

  document.addEventListener("click", (e) => {
    if (selectedMedIndex === null) return;
    if (e.target.closest("#tabla-rec-body tr")) return;
    if (e.target.closest("#btn-eliminar-med")) return;
    if (e.target.closest("#delete-med-modal")) return;

    selectedMedIndex = null;
    renderReceta();
  });

  const renderReceta = () => {
    const tbody = document.getElementById("tabla-rec-body");
    const paginationInfo = document.getElementById("rec-pagination-info");
    const pageCurrent = document.getElementById("rec-page-current");
    const btnPrev = document.getElementById("btn-rec-prev");
    const btnNext = document.getElementById("btn-rec-next");
    const btnEliminarMed = document.getElementById("btn-eliminar-med");
    if (!tbody) return;

    const total = recetaList.length;
    const totalPages = Math.max(1, Math.ceil(total / recPageSize));
    if (recCurrentPage > totalPages) recCurrentPage = totalPages;
    if (recCurrentPage < 1) recCurrentPage = 1;

    if (
      selectedMedIndex !== null &&
      (selectedMedIndex < 0 || selectedMedIndex >= total)
    ) {
      selectedMedIndex = null;
    }

    if (btnEliminarMed) {
      btnEliminarMed.disabled = selectedMedIndex === null || isReadOnly || !config.canPrescribe;
    }

    if (total === 0) {
      tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-state-cell">
                        <div class="empty-state-container">
                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                            </svg>
                            <span class="empty-state-text">No se han prescrito medicamentos para esta atención aún.</span>
                        </div>
                    </td>
                </tr>`;
      if (paginationInfo) paginationInfo.textContent = "Mostrando 0 a 0 de 0";
      if (pageCurrent) pageCurrent.textContent = "1";
      if (btnPrev) {
        btnPrev.disabled = true;
        btnPrev.className = "btn-page btn-page-disabled";
      }
      if (btnNext) {
        btnNext.disabled = true;
        btnNext.className = "btn-page btn-page-disabled";
      }
      return;
    }

    const startIndex = (recCurrentPage - 1) * recPageSize;
    const endIndex = Math.min(startIndex + recPageSize, total);
    const pagedItems = recetaList.slice(startIndex, endIndex);

    tbody.innerHTML = pagedItems
      .map((r, i) => {
        const actualIndex = startIndex + i;
        const isSelected = selectedMedIndex === actualIndex;
        return `
                <tr class="paciente-item ${isSelected ? "selected" : ""}" onclick="window.selectMedRow(${actualIndex}, event)" style="cursor: pointer;">
                    <td class="table-cell whitespace-nowrap" style="width: 50px;">
                        ${actualIndex + 1}
                    </td>
                    <td class="table-cell whitespace-nowrap" style="width: 140px;">
                        ${escapeHtml(r.producto_codigo || "")}
                    </td>
                    <td class="table-cell whitespace-nowrap">
                        
                            ${escapeHtml(r.producto_nombre)}
                        
                    </td>
                    <td class="table-cell whitespace-nowrap text-center" style="width: 100px;">${escapeHtml(formatQuantity(r.cantidad))}</td>
                    <td class="table-cell whitespace-nowrap" style="width: 150px;">${escapeHtml(r.dosis || "—")}</td>
                    <td class="table-cell whitespace-nowrap">${escapeHtml(r.frecuencia || "")} ${r.duracion ? "• " + escapeHtml(r.duracion) : ""}</td>
                </tr>
            `;
      })
      .join("");

    if (paginationInfo)
      paginationInfo.textContent = `Mostrando ${startIndex + 1} a ${endIndex} de ${total}`;
    if (pageCurrent) pageCurrent.textContent = String(recCurrentPage);

    if (btnPrev) {
      if (recCurrentPage > 1) {
        btnPrev.disabled = false;
        btnPrev.className = "btn-page btn-page-link";
      } else {
        btnPrev.disabled = true;
        btnPrev.className = "btn-page btn-page-disabled";
      }
    }

    if (btnNext) {
      if (recCurrentPage < totalPages) {
        btnNext.disabled = false;
        btnNext.className = "btn-page btn-page-link";
      } else {
        btnNext.disabled = true;
        btnNext.className = "btn-page btn-page-disabled";
      }
    }

    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  document.getElementById("btn-rec-prev")?.addEventListener("click", () => {
    if (recCurrentPage > 1) {
      recCurrentPage--;
      renderReceta();
    }
  });

  document.getElementById("btn-rec-next")?.addEventListener("click", () => {
    const totalPages = Math.max(1, Math.ceil(recetaList.length / recPageSize));
    if (recCurrentPage < totalPages) {
      recCurrentPage++;
      renderReceta();
    }
  });

  window.removeRecetaItem = (index) => {
    if (isReadOnly) return;
    recetaList.splice(index, 1);
    renderReceta();
  };

  const $procSelect =
    typeof jQuery !== "undefined" ? jQuery("#proc-select") : null;
  if (
    $procSelect &&
    $procSelect.length &&
    typeof $procSelect.select2 === "function"
  ) {
    $procSelect.select2({
      theme: "perfil-select",
      placeholder: "Buscar procedimiento disponible...",
      allowClear: false,
      width: "100%",
      minimumInputLength: 0,
      ajax: {
        url: "/Clinica_Saas/consulta-externa/buscar-procedimientos",
        dataType: "json",
        delay: 250,
        data: function (params) {
          return { q: params.term || "" };
        },
        processResults: function (data) {
          return {
            results: (data.results || data.data || []).map(function (item) {
              return {
                id: item.id_procedimiento || item.id,
                text: item.codigo
                  ? `${escapeHtml(item.codigo)} - ${escapeHtml(item.nombre)}`
                  : item.nombre || item.text,
                codigo: item.codigo,
                nombre: item.nombre,
              };
            }),
          };
        },
        cache: true,
      },
      templateResult: function (item) {
        if (!item.id) return item.text;
        return jQuery(`
                    <div class="py-1">
                        <strong class="font-mono text-blue-600 dark:text-blue-400">${escapeHtml(item.codigo || "")}</strong>
                        <span class="text-slate-700 dark:text-slate-300 ml-1.5">- ${item.nombre || item.text}</span>
                    </div>
                `);
      },
      templateSelection: function (item) {
        if (!item.id) return item.text;
        return item.codigo ? item.codigo + " - " + item.nombre : item.text;
      },
      language: {
        noResults: function () {
          return "No se encontraron procedimientos";
        },
        searching: function () {
          return "Buscando procedimientos...";
        },
        inputTooShort: function () {
          return "Escribe para buscar...";
        },
      },
    });
  }

  document.getElementById("btn-agregar-proc")?.addEventListener("click", () => {
    let selectedProc = null;
    if ($procSelect && typeof $procSelect.select2 === "function") {
      const data = $procSelect.select2("data");
      if (data && data.length > 0 && data[0].id) {
        selectedProc = data[0];
      }
    }

    const obs = document.getElementById("proc-obs")?.value.trim();

    if (!selectedProc || !selectedProc.id) {
      showValidationModal("Por favor busque y seleccione un procedimiento.");
      return;
    }

    procList.push({
      procedimiento_id: selectedProc.id,
      codigo: selectedProc.codigo || "",
      nombre: selectedProc.nombre || selectedProc.text,
      cantidad: 1,
      observacion: obs,
    });

    if ($procSelect && typeof $procSelect.val === "function") {
      $procSelect.val(null).trigger("change");
    }
    document.getElementById("proc-obs").value = "";

    renderProcedimientos();
  });

  let selectedProcIndex = null;
  let procCurrentPage = 1;
  const procPageSize = 5;

  const renderProcedimientos = () => {
    const tbody = document.getElementById("tabla-proc-body");
    const badgeCount = document.getElementById("proc-count-badge");
    const procPaginationInfo = document.getElementById("proc-pagination-info");
    const procPageCurrent = document.getElementById("proc-page-current");
    const btnProcPrev = document.getElementById("btn-proc-prev");
    const btnProcNext = document.getElementById("btn-proc-next");

    if (!tbody) return;

    if (badgeCount)
      badgeCount.textContent = `${procList.length} procedimientos`;

    const total = procList.length;
    const totalPages = Math.max(1, Math.ceil(total / procPageSize));

    if (procCurrentPage > totalPages) procCurrentPage = totalPages;
    if (procCurrentPage < 1) procCurrentPage = 1;

    if (
      selectedProcIndex !== null &&
      (selectedProcIndex < 0 || selectedProcIndex >= total)
    ) {
      selectedProcIndex = null;
    }

    const btnEliminarProc = document.getElementById("btn-eliminar-proc");
    if (btnEliminarProc) {
      btnEliminarProc.disabled = selectedProcIndex === null || isReadOnly;
    }

    if (total === 0) {
      tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-state-cell">
                        <div class="empty-state-container">
                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                            </svg>
                            <span class="empty-state-text">No se han solicitado procedimientos adicionales.</span>
                        </div>
                    </td>
                </tr>`;
      if (procPaginationInfo)
        procPaginationInfo.textContent = "Mostrando 0 a 0 de 0";
      if (btnProcPrev) btnProcPrev.disabled = true;
      if (btnProcNext) btnProcNext.disabled = true;
      if (procPageCurrent) procPageCurrent.textContent = "1";
      if (typeof lucide !== "undefined") lucide.createIcons();
      return;
    }

    const startIndex = (procCurrentPage - 1) * procPageSize;
    const endIndex = Math.min(startIndex + procPageSize, total);
    const paginatedList = procList.slice(startIndex, endIndex);

    tbody.innerHTML = paginatedList
      .map((p, index) => {
        const actualIndex = startIndex + index;
        const isSelected = selectedProcIndex === actualIndex;
        return `
            <tr class="paciente-item ${isSelected ? "selected" : ""}" onclick="window.selectProcRow(${actualIndex}, event)" style="cursor: pointer;">
                <td class="table-cell whitespace-nowrap" style="width: 50px;">
                    ${actualIndex + 1}
                </td>
                <td class="table-cell whitespace-nowrap">
                    ${escapeHtml(p.codigo || "—")}
                </td>
                <td class="table-cell whitespace-nowrap">
                    ${escapeHtml(p.nombre)}
                </td>
                <td class="table-cell whitespace-nowrap">${escapeHtml(p.observacion || "")}</td>
            </tr>`;
      })
      .join("");

    if (procPaginationInfo)
      procPaginationInfo.textContent = `Mostrando ${startIndex + 1} a ${endIndex} de ${total}`;
    if (procPageCurrent) procPageCurrent.textContent = procCurrentPage;
    if (btnProcPrev) btnProcPrev.disabled = procCurrentPage === 1;
    if (btnProcNext) btnProcNext.disabled = procCurrentPage === totalPages;

    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  document.getElementById("btn-proc-prev")?.addEventListener("click", () => {
    if (procCurrentPage > 1) {
      procCurrentPage--;
      renderProcedimientos();
    }
  });

  document.getElementById("btn-proc-next")?.addEventListener("click", () => {
    const totalPages = Math.max(1, Math.ceil(procList.length / procPageSize));
    if (procCurrentPage < totalPages) {
      procCurrentPage++;
      renderProcedimientos();
    }
  });

  window.selectProcRow = (index, event) => {
    if (event) {
      event.stopPropagation();
    }
    if (isReadOnly) return;
    selectedProcIndex = selectedProcIndex === index ? null : index;
    renderProcedimientos();
  };

  const modalDeleteProc = document.getElementById("delete-proc-modal");
  const modalContentDeleteProc = document.getElementById(
    "delete-proc-modal-content",
  );
  const btnCancelDeleteProc = document.getElementById("btn-cancel-delete-proc");
  const btnConfirmDeleteProc = document.getElementById(
    "btn-confirm-delete-proc",
  );

  const openDeleteProcModal = (nombre) => {
    const nameEl = document.getElementById("delete-proc-nombre");
    if (nameEl) nameEl.textContent = nombre;
    modalDeleteProc.classList.remove("hidden");
    modalDeleteProc.classList.add("flex");
    void modalDeleteProc.offsetWidth;
    modalDeleteProc.classList.remove("opacity-0");
    modalContentDeleteProc.classList.remove("scale-95", "opacity-0");
  };

  const closeDeleteProcModal = () => {
    modalDeleteProc.classList.add("opacity-0");
    modalContentDeleteProc.classList.add("scale-95", "opacity-0");
    setTimeout(() => {
      modalDeleteProc.classList.add("hidden");
      modalDeleteProc.classList.remove("flex");
    }, 300);
  };

  btnCancelDeleteProc?.addEventListener("click", closeDeleteProcModal);

  btnConfirmDeleteProc?.addEventListener("click", () => {
    if (selectedProcIndex !== null) {
      procList.splice(selectedProcIndex, 1);
      selectedProcIndex = null;
      renderProcedimientos();
    }
    closeDeleteProcModal();
  });

  document
    .getElementById("btn-eliminar-proc")
    ?.addEventListener("click", () => {
      if (isReadOnly || selectedProcIndex === null) return;
      if (!procList || !procList[selectedProcIndex]) return;

      const targetProc = procList[selectedProcIndex];
      const procNombre = `${targetProc.codigo ? targetProc.codigo + " - " : ""}${targetProc.nombre}`;
      openDeleteProcModal(procNombre);
    });

  document.addEventListener("click", (e) => {
    if (selectedProcIndex !== null) {
      if (
        !e.target.closest("#tabla-proc-body tr") &&
        !e.target.closest("#btn-eliminar-proc") &&
        !e.target.closest("#delete-proc-modal") &&
        !e.target.closest("#procedimiento-subtabs")
      ) {
        selectedProcIndex = null;
        renderProcedimientos();
      }
    }

    if (!e.target.closest("#proc-busqueda, #proc-resultados")) {
      procDropdown?.classList.add("hidden");
    }

    if (selectedIcIndex !== null) {
      if (
        !e.target.closest("#ic-table-body tr") &&
        !e.target.closest("#btn-eliminar-ic") &&
        !e.target.closest("#delete-ic-modal")
      ) {
        selectedIcIndex = null;
        renderInterconsultas();
      }
    }
  });

  const $icEspecialidad =
    typeof jQuery !== "undefined" ? jQuery("#ic-especialidad") : null;
  const $icPrioridad =
    typeof jQuery !== "undefined" ? jQuery("#ic-prioridad") : null;

  if ($icEspecialidad && typeof $icEspecialidad.select2 === "function") {
    $icEspecialidad.select2({
      theme: "perfil-select",
      width: "100%",
      placeholder: "Seleccione una especialidad...",
      language: {
        noResults: function () {
          return "No se encontraron especialidades";
        },
      },
    });
  }

  if ($icPrioridad && typeof $icPrioridad.select2 === "function") {
    $icPrioridad.select2({
      theme: "perfil-select",
      width: "100%",
      language: {
        noResults: function () {
          return "No se encontraron prioridades";
        },
      },
    });
  }

  let selectedIcIndex = null;
  let icCurrentPage = 1;
  const icPageSize = 5;

  document.getElementById("btn-agregar-ic")?.addEventListener("click", () => {
    let especialidadId = null;
    let especialidadNombre = "";

    if ($icEspecialidad && typeof $icEspecialidad.select2 === "function") {
      const data = $icEspecialidad.select2("data");
      if (data && data.length > 0 && data[0].id) {
        especialidadId = data[0].id;
        especialidadNombre = data[0].text;
      }
    }

    let prioridadId = null;
    let prioridadNombre = "";
    if ($icPrioridad && typeof $icPrioridad.select2 === "function") {
      const pData = $icPrioridad.select2("data");
      if (pData && pData.length > 0 && pData[0].id) {
        prioridadId = pData[0].id;
        prioridadNombre = pData[0].text;
      }
    } else {
      const pSel = document.getElementById("ic-prioridad");
      if (pSel) {
        prioridadId = pSel.value;
        prioridadNombre = pSel.options[pSel.selectedIndex]?.text || "";
      }
    }

    const motivo = document.getElementById("ic-motivo")?.value.trim();
    const resumen = document.getElementById("ic-resumen")?.value.trim();

    if (!especialidadId) {
      showValidationModal("Por favor seleccione una especialidad.");
      return;
    }

    const servicioOrigen = document
      .getElementById("ic-servicio-solicitante")
      ?.value.trim();
    if (
      servicioOrigen &&
      especialidadNombre &&
      servicioOrigen.toLowerCase() === especialidadNombre.toLowerCase()
    ) {
      showValidationModal(
        "El servicio a donde se deriva no puede ser igual al servicio de donde viene.",
      );
      return;
    }

    if (!motivo) {
      showValidationModal("El motivo de la interconsulta es obligatorio.");
      return;
    }

    icList.push({
      especialidad_id: especialidadId,
      especialidad_nombre: especialidadNombre,
      prioridad_id: prioridadId,
      prioridad_nombre: prioridadNombre,
      motivo: motivo,
      resumen_clinico: resumen,
    });

    if ($icEspecialidad && typeof $icEspecialidad.val === "function") {
      $icEspecialidad.val(null).trigger("change");
    }
    if ($icPrioridad && typeof $icPrioridad.val === "function") {
    }

    const inMotivo = document.getElementById("ic-motivo");
    if (inMotivo) inMotivo.value = "";
    const inResumen = document.getElementById("ic-resumen");
    if (inResumen) inResumen.value = "";

    renderInterconsultas();
  });

  const deleteIcModal = document.getElementById("delete-ic-modal");
  const deleteIcModalContent = document.getElementById(
    "delete-ic-modal-content",
  );
  const deleteIcNombre = document.getElementById("delete-ic-nombre");
  const btnCancelDeleteIc = document.getElementById("btn-cancel-delete-ic");
  const btnConfirmDeleteIc = document.getElementById("btn-confirm-delete-ic");

  const openDeleteIcModal = (nombreStr) => {
    if (!deleteIcModal || !deleteIcModalContent) return;
    if (deleteIcNombre) deleteIcNombre.textContent = nombreStr;

    deleteIcModal.classList.remove("hidden");
    deleteIcModal.classList.add("flex");

    void deleteIcModal.offsetWidth;

    deleteIcModal.classList.remove("opacity-0");
    deleteIcModalContent.classList.remove("scale-95", "opacity-0");
    deleteIcModalContent.classList.add("scale-100", "opacity-100");
  };

  const closeDeleteIcModal = () => {
    if (!deleteIcModal || !deleteIcModalContent) return;

    deleteIcModal.classList.add("opacity-0");
    deleteIcModalContent.classList.remove("scale-100", "opacity-100");
    deleteIcModalContent.classList.add("scale-95", "opacity-0");

    setTimeout(() => {
      deleteIcModal.classList.remove("flex");
      deleteIcModal.classList.add("hidden");
    }, 300);
  };

  btnCancelDeleteIc?.addEventListener("click", closeDeleteIcModal);

  btnConfirmDeleteIc?.addEventListener("click", () => {
    if (
      selectedIcIndex !== null &&
      selectedIcIndex >= 0 &&
      selectedIcIndex < icList.length
    ) {
      icList.splice(selectedIcIndex, 1);
      selectedIcIndex = null;
      renderInterconsultas();
    }
    closeDeleteIcModal();
  });

  document.getElementById("btn-eliminar-ic")?.addEventListener("click", () => {
    if (isReadOnly || selectedIcIndex === null) return;
    if (!icList || !icList[selectedIcIndex]) return;

    const targetIc = icList[selectedIcIndex];
    if (targetIc.medico_responde_id || (targetIc.estado && targetIc.estado !== "PENDIENTE")) return;
    const icNombre = targetIc.especialidad_nombre;
    openDeleteIcModal(icNombre);
  });

  const renderInterconsultas = () => {
    const tbody = document.getElementById("ic-table-body");
    const badgeCount = document.getElementById("ic-count-badge");
    const icPaginationInfo = document.getElementById("ic-pagination-info");
    const icPageCurrent = document.getElementById("ic-page-current");
    const btnIcPrev = document.getElementById("btn-ic-prev");
    const btnIcNext = document.getElementById("btn-ic-next");

    if (!tbody) return;
    if (badgeCount) badgeCount.textContent = `${icList.length} interconsultas`;

    const total = icList.length;
    const totalPages = Math.max(1, Math.ceil(total / icPageSize));

    if (icCurrentPage > totalPages) icCurrentPage = totalPages;
    if (icCurrentPage < 1) icCurrentPage = 1;

    if (
      selectedIcIndex !== null &&
      (selectedIcIndex < 0 || selectedIcIndex >= total)
    ) {
      selectedIcIndex = null;
    }

    const btnEliminarIc = document.getElementById("btn-eliminar-ic");
    if (btnEliminarIc) {
      btnEliminarIc.disabled = selectedIcIndex === null || isReadOnly || Boolean(icList[selectedIcIndex]?.medico_responde_id) || Boolean(icList[selectedIcIndex]?.estado && icList[selectedIcIndex].estado !== "PENDIENTE");
    }

    if (total === 0) {
      tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-state-cell">
                        <div class="empty-state-container">
                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                            </svg>
                            <span class="empty-state-text">No se han solicitado interconsultas.</span>
                        </div>
                    </td>
                </tr>`;
      if (icPaginationInfo)
        icPaginationInfo.textContent = "Mostrando 0 a 0 de 0";
      if (btnIcPrev) btnIcPrev.disabled = true;
      if (btnIcNext) btnIcNext.disabled = true;
      if (icPageCurrent) icPageCurrent.textContent = "1";
      return;
    }

    const startIndex = (icCurrentPage - 1) * icPageSize;
    const endIndex = Math.min(startIndex + icPageSize, total);
    const pageItems = icList.slice(startIndex, endIndex);

    let html = "";
    pageItems.forEach((ic, idx) => {
      const actualIndex = startIndex + idx;
      const isSelected = actualIndex === selectedIcIndex;

      let badgeClass = "badge badge-masculino";

      html += `
                <tr class="paciente-item selectable-row ${isSelected ? "selected" : ""}" data-index="${actualIndex}" style="cursor: pointer;">
                    <td class="table-cell whitespace-nowrap" style="width: 50px;">
                        ${actualIndex + 1}
                    </td>
                    <td class="table-cell whitespace-nowrap">
                        ${escapeHtml(ic.especialidad_nombre || "—")}
                    </td>
                    <td class="table-cell whitespace-nowrap">
                        ${escapeHtml(ic.motivo || "—")}
                    </td>
                    <td class="table-cell whitespace-nowrap text-center">
                        <span class="${badgeClass}">
                            ${escapeHtml(ic.prioridad_nombre ? ic.prioridad_nombre.toUpperCase() : "—")}
                        </span>
                    </td>
                </tr>
            `;
    });
    tbody.innerHTML = html;

    tbody.querySelectorAll(".selectable-row").forEach((row) => {
      row.addEventListener("click", (e) => {
        if (isReadOnly) return;
        const idx = parseInt(e.currentTarget.getAttribute("data-index"), 10);
        if (selectedIcIndex === idx) {
          selectedIcIndex = null;
        } else {
          selectedIcIndex = idx;
        }
        renderInterconsultas();
      });
    });

    if (icPaginationInfo)
      icPaginationInfo.textContent = `Mostrando ${startIndex + 1} a ${endIndex} de ${total}`;
    if (icPageCurrent) icPageCurrent.textContent = icCurrentPage.toString();
    if (btnIcPrev) btnIcPrev.disabled = icCurrentPage === 1;
    if (btnIcNext) btnIcNext.disabled = icCurrentPage === totalPages;
  };

  document.getElementById("btn-ic-prev")?.addEventListener("click", () => {
    if (icCurrentPage > 1) {
      icCurrentPage--;
      renderInterconsultas();
    }
  });

  document.getElementById("btn-ic-next")?.addEventListener("click", () => {
    const totalPages = Math.ceil(icList.length / icPageSize);
    if (icCurrentPage < totalPages) {
      icCurrentPage++;
      renderInterconsultas();
    }
  });

  renderInterconsultas();


  // Insumos: shared clinical save, no stock movement here.
  const insumoList = Array.isArray(config.insumos) ? [...config.insumos] : [];
  const insumoBody = document.getElementById('tabla-insumo-body');
  const insumoQty = document.getElementById('insumo-cantidad');
  const insumoObs = document.getElementById('insumo-obs');
  const insumoUnit = document.getElementById('insumo-unidad');
  const insumoAdd = document.getElementById('btn-agregar-insumo');
  const insumoRemove = document.getElementById('btn-eliminar-insumo');
  const insumoPrev = document.getElementById('btn-insumo-prev');
  const insumoNext = document.getElementById('btn-insumo-next');
  const $insumo = window.jQuery ? jQuery('#insumo-select') : null;
  let insumoPage = 1, selectedInsumo = null;
  const insumoPageSize = 5;
  const unitLabel = item => [item.unidad,item.presentacion].filter(Boolean).join(' / ');
  const showInsumoValidation = (message, focus) => showValidationModal(message,'error','Validación',focus);
  const emptyInsumoHtml = insumoBody?.innerHTML || '';
  function renderInsumos() {
    if (!insumoBody) return;
    const total=insumoList.length, pages=Math.max(1,Math.ceil(total/insumoPageSize));
    insumoPage=Math.min(Math.max(1,insumoPage),pages);
    const start=(insumoPage-1)*insumoPageSize, end=Math.min(start+insumoPageSize,total);
    insumoBody.innerHTML = total ? insumoList.slice(start,end).map((item,i)=>`<tr class="paciente-item ${selectedInsumo===start+i?'selected':''}" data-insumo-index="${start+i}"><td class="table-cell whitespace-nowrap">${start+i+1}</td><td class="table-cell whitespace-nowrap">${escapeHtml(item.codigo||'—')}</td><td class="table-cell whitespace-nowrap">${escapeHtml(item.nombre||'—')}</td><td class="table-cell whitespace-nowrap">${escapeHtml(formatQuantity(item.cantidad))}</td><td class="table-cell whitespace-nowrap">${escapeHtml(unitLabel(item)||'—')}</td><td class="table-cell whitespace-nowrap">${escapeHtml(item.observacion||'')}</td></tr>`).join('') : emptyInsumoHtml;
    document.getElementById('insumo-pagination-info').textContent=`Mostrando ${total?start+1:0} a ${end} de ${total}`;
    document.getElementById('insumo-page-current').textContent=insumoPage;
    if(insumoPrev) insumoPrev.disabled=insumoPage===1;
    if(insumoNext) insumoNext.disabled=insumoPage===pages;
    if(insumoRemove) insumoRemove.disabled=isReadOnly||selectedInsumo===null;
    if(insumoAdd) insumoAdd.title=selectedInsumo===null?'Agregar insumo':'Actualizar insumo';
  }
  function resetInsumo() {
    selectedInsumo=null;
    if($insumo?.length) $insumo.val(null).trigger('change');
    if(insumoQty) insumoQty.value='1';
    if(insumoObs) insumoObs.value='';
    if(insumoUnit) insumoUnit.value='';
  }
  if($insumo?.length && typeof $insumo.select2==='function') {
    $insumo.select2({theme:'perfil-select',width:'100%',placeholder:'Buscar insumo por código o nombre...',minimumInputLength:0,allowClear:false,ajax:{url:'/Clinica_Saas/consulta-externa/buscar-insumos',dataType:'json',delay:250,data:params=>({q:params.term||''}),processResults:data=>({results:(data.data||[]).map(item=>({...item,id:String(item.id_insumo),text:[item.codigo,item.nombre,unitLabel(item)].filter(Boolean).join(' - ')}))})},language:{noResults:()=> 'No se encontraron insumos',searching:()=> 'Buscando insumos...'}});
    $insumo.on('select2:select',e=>{
      const item=e.params.data;
      if(insumoUnit) insumoUnit.value=unitLabel(item);
      if(selectedInsumo!==null && String(insumoList[selectedInsumo]?.insumo_id)!==String(item.id)) {selectedInsumo=null;renderInsumos();}
      insumoQty?.focus();
    });
  }
  insumoBody?.addEventListener('click',e=>{
    if(isReadOnly||!$insumo?.length||typeof $insumo.select2!=='function')return;
    const row=e.target.closest('[data-insumo-index]'); if(!row)return;
    const i=Number(row.dataset.insumoIndex), item=insumoList[i]; if(!item)return;
    if(selectedInsumo===i){resetInsumo();renderInsumos();return;}
    selectedInsumo=i;
    const id=String(item.insumo_id), text=[item.codigo,item.nombre,unitLabel(item)].filter(Boolean).join(' - ');
    $insumo.find('option').filter(function(){return this.value===id;}).remove();
    const option=new Option(text,id,true,true); $insumo.append(option).trigger('change');
    insumoQty.value=formatQuantity(item.cantidad); insumoObs.value=item.observacion||''; insumoUnit.value=unitLabel(item);
    renderInsumos();
  });
  insumoAdd?.addEventListener('click',()=>{
    if(isReadOnly||saving)return;
    const selected=$insumo?.select2('data')?.[0];
    if(!selected?.id){showInsumoValidation('Seleccione un insumo médico.',()=> $insumo?.select2('open'));return;}
    const qty=insumoQty.value;
    if(!/^\d{1,10}(?:\.\d{1,2})?$/.test(qty)||Number(qty)<=0){showInsumoValidation('Ingrese una cantidad mayor a cero, con hasta dos decimales.',()=>insumoQty.focus());return;}
    const obs=insumoObs.value.trim();
    if(obs.length>500){showInsumoValidation('La observación no debe superar 500 caracteres.',()=>insumoObs.focus());return;}
    const existing=insumoList.findIndex(item=>String(item.insumo_id)===String(selected.id));
    if(existing>=0 && selectedInsumo!==existing){showInsumoValidation('El insumo ya está registrado. Seleccione su fila para modificar la cantidad.',()=> $insumo?.select2('open'));return;}
    if(existing>=0){insumoList[existing]={...insumoList[existing],cantidad:qty,observacion:obs};insumoPage=Math.floor(existing/insumoPageSize)+1;}
    else{insumoList.push({insumo_id:Number(selected.id),codigo:selected.codigo||'',nombre:selected.nombre||selected.text,unidad:selected.unidad||'',presentacion:selected.presentacion||'',cantidad:qty,observacion:obs});insumoPage=Math.ceil(insumoList.length/insumoPageSize);}
    resetInsumo();renderInsumos();
  });
  insumoRemove?.addEventListener('click',()=>{
    if(isReadOnly||saving||selectedInsumo===null)return;
    const index=selectedInsumo;
    // Removal affects only the local list until the attention is saved.
    insumoList.splice(index,1);resetInsumo();renderInsumos();
  });
  insumoPrev?.addEventListener('click',()=>{insumoPage--;resetInsumo();renderInsumos();});
  insumoNext?.addEventListener('click',()=>{insumoPage++;resetInsumo();renderInsumos();});
  renderInsumos();

  const guardarAtencion = async (estadoFinal) => {
    if (!atencionUuid || isReadOnly) return;
    if (estadoFinal === "FINALIZADA" && !config.canValidateClinical) { showValidationModal("La finalización clínica requiere la validación del profesional responsable. Puedes guardar toda la atención."); return; }

    const pendingInsumo = $insumo?.length && $insumo.val();
    if (pendingInsumo && (selectedInsumo===null || Number(insumoQty.value)!==Number(insumoList[selectedInsumo]?.cantidad) || insumoObs.value.trim()!==(insumoList[selectedInsumo]?.observacion||''))) {
      document.querySelector('[data-tab="tab-procedimientos"]')?.click();
      activateProcedureSubtab("subtab-insumos");
      showInsumoValidation('Agregue o actualice el insumo seleccionado antes de guardar la atención.',()=>insumoAdd?.focus());return;
    }
    if(hospitalEditable && !hospitalPreview){
      const fields=hospitalRead();
      const dirty=hospitalKeys.some(key=>String(fields[key]??'')!==String(hospitalOrder?.[key]??''));
      const invalidDiagnosis=hospitalOrder&&!diagnosticosList.some(d=>String(d.diagnostico_id)===String(hospitalOrder.diagnostico_id));
      if(dirty||invalidDiagnosis){document.querySelector('[data-tab="tab-interconsulta"]')?.click();activateInterconsultaSubtab('subtab-hospitalizacion');showValidationModal(invalidDiagnosis?'Seleccione un diagnóstico vigente de esta atención y actualice la solicitud.':'Agregue o actualice la solicitud de hospitalización antes de guardar la atención.');return;}
    }
    const motivo = document.getElementById("cm-motivo")?.value.trim();
    if (estadoFinal === "FINALIZADA" && !motivo) {
      showValidationModal(
        "Debe ingresar el Motivo de Consulta para poder finalizar la atención médica.",
      );
      document
        .querySelector('#estacion-tabs .tab-btn[data-tab="tab-anamnesis"]')
        ?.click();
      document.getElementById("cm-motivo")?.focus();
      return;
    }

    let payload = {
      uuid: atencionUuid,
      estado_final: estadoFinal,
      signos_vitales: {
        presion_sistolica: document.getElementById("sv-sistolica")?.value,
        presion_diastolica: document.getElementById("sv-diastolica")?.value,
        frecuencia_cardiaca: document.getElementById("sv-fc")?.value,
        frecuencia_respiratoria: document.getElementById("sv-fr")?.value,
        temperatura: document.getElementById("sv-temperatura")?.value,
        saturacion_oxigeno: document.getElementById("sv-sato2")?.value,
        peso: document.getElementById("sv-peso")?.value,
        talla: document.getElementById("sv-talla")?.value,
      },
      consulta_medica: {
        motivo_consulta: motivo,
        tiempo_enfermedad: document.getElementById("cm-tiempo")?.value.trim(),
        enfermedad_actual: document.getElementById("cm-relato")?.value.trim(),
        antecedentes_relevantes: document
          .getElementById("cm-antecedentes")
          ?.value.trim(),
        examen_fisico: document.getElementById("cm-examen")?.value.trim(),
        plan_trabajo: document.getElementById("cm-plan")?.value.trim(),
      },
      diagnosticos: diagnosticosList,
      receta_detalles: recetaList,
      procedimientos: procList,
      insumos: insumoList.map(({insumo_id,cantidad,observacion}) => ({insumo_id,cantidad,observacion})),
      interconsultas: icList,
    };

    if(hospitalEditable && !hospitalPreview)payload.hospitalizacion=hospitalOrder;

    const vitalIds={presion_sistolica:'sv-sistolica',presion_diastolica:'sv-diastolica',frecuencia_cardiaca:'sv-fc',frecuencia_respiratoria:'sv-fr',temperatura:'sv-temperatura',saturacion_oxigeno:'sv-sato2',peso:'sv-peso',talla:'sv-talla',glucosa:'sv-glucosa',dolor_escala:'sv-dolor'};
    payload.signos_vitales={};
    for(const [key,id] of Object.entries(vitalIds)){const input=document.getElementById(id);if(input && input.value!==input.defaultValue){if(input.validity.badInput || (key==='dolor_escala' && input.value!=='' && !input.validity.valid)){showValidationModal(key==='dolor_escala'?'Ingresa una escala de dolor entera entre 0 y 10.':'Verifica el campo '+key+'.');return;}if(key==='dolor_escala' && input.value==='')continue;payload.signos_vitales[key]=input.value;}}
    payload.consulta_medica.impresion_clinica=document.getElementById('cm-impresion')?.value.trim() || '';
    if(saving)return;saving=true;
    for(const field of document.querySelectorAll('[data-clinical-field]')){if(field.validity && !field.validity.valid){saving=false;document.querySelector('[data-tab="'+field.closest('.tab-pane').id+'"]')?.click();showValidationModal('Revisa el valor del campo especializado.');return;}}
    try { payload.especializados=await collectSpecialized(); } catch(error){saving=false;showValidationModal('No se pudieron leer las fotografías.');return;}
    const activeBtn = estadoFinal === "FINALIZADA" ? btnFinalizarAtencion : document.getElementById("btn-guardar-borrador");
    const originalText = activeBtn ? activeBtn.innerHTML : "";
    if (activeBtn) {
      activeBtn.innerHTML =
        '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Guardando...';
      activeBtn.disabled = true;
      if (typeof lucide !== "undefined") lucide.createIcons();
    }

    try {
      const res = await fetch("/Clinica_Saas/consulta-externa/guardar", {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-Token": config.csrf || "", "X-Requested-With": "XMLHttpRequest" },
        body: JSON.stringify(payload),
      });
      const data = await res.json();
      if (res.ok && data.success === true) {
        saveConfirmed = true;
        showValidationModal(
          data.message || "Atención médica guardada correctamente.",
          "success",
          "Registro guardado",
          () => { window.location.href = "/Clinica_Saas/consulta-externa"; }
        );
      } else {
        showValidationModal(
          data.message || "Ocurrió un error al guardar la atención.",
        );
      }
    } catch (err) {
      console.error("Error guardando atención:", err);
      showValidationModal("Error de conexión al guardar la atención médica.");
    } finally {
      saving=saveConfirmed;
      if (activeBtn && !saveConfirmed) {
        activeBtn.innerHTML = originalText;
        activeBtn.disabled = false;
        if (typeof lucide !== "undefined") lucide.createIcons();
      }
    }
  };

  document.getElementById("btn-guardar-borrador")?.addEventListener("click",()=>guardarAtencion("EN_ATENCION"));
  const finalizarModal = document.getElementById("finalizar-atencion-modal");
  const finalizarModalContent = document.getElementById(
    "finalizar-atencion-modal-content",
  );
  const btnCancelFinalizar = document.getElementById("btn-cancel-finalizar");
  const btnConfirmFinalizar = document.getElementById("btn-confirm-finalizar");

  const openFinalizarModal = () => {
    if (!finalizarModal || !finalizarModalContent) return;
    finalizarModal.classList.remove("hidden");
    finalizarModal.classList.add("flex");
    void finalizarModal.offsetWidth;
    finalizarModal.classList.remove("opacity-0");
    finalizarModalContent.classList.remove("scale-95", "opacity-0");
    finalizarModalContent.classList.add("scale-100", "opacity-100");
    if (typeof lucide !== "undefined") lucide.createIcons();
  };

  const closeFinalizarModal = () => {
    if (!finalizarModal || !finalizarModalContent) return;
    finalizarModal.classList.add("opacity-0");
    finalizarModalContent.classList.remove("scale-100", "opacity-100");
    finalizarModalContent.classList.add("scale-95", "opacity-0");
    setTimeout(() => {
      finalizarModal.classList.remove("flex");
      finalizarModal.classList.add("hidden");
    }, 300);
  };

  btnCancelFinalizar?.addEventListener("click", closeFinalizarModal);
  finalizarModal?.addEventListener("click", (e) => {
    if (e.target === finalizarModal) closeFinalizarModal();
  });

  btnConfirmFinalizar?.addEventListener("click", () => {
    closeFinalizarModal();
    guardarAtencion("FINALIZADA");
  });

  btnFinalizarAtencion?.addEventListener("click", () => {
    if (!config.canValidateClinical) { showValidationModal("La finalización clínica requiere la validación del profesional responsable. Puedes guardar toda la atención."); return; }
    const motivo = document.getElementById("cm-motivo")?.value.trim();
    if (!motivo) {
      showValidationModal(
        "Debe ingresar el Motivo de Consulta para poder finalizar la atención médica.",
      );
      document
        .querySelector('#estacion-tabs .tab-btn[data-tab="tab-anamnesis"]')
        ?.click();
      document.getElementById("cm-motivo")?.focus();
      return;
    }
    openFinalizarModal();
  });

  renderDiagnosticos();
  renderReceta();
  renderProcedimientos();

  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }
  document.querySelector('#estacion-tabs .tab-btn[data-tab="tab-triaje"]')?.click();
});
