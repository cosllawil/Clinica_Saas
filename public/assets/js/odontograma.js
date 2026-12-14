(function initOdontograma() {
  const container = document.getElementById("odontograma-container");
  if (!container) {
    console.error("Odontograma container not found!");
    return;
  }

  const q1 = [18, 17, 16, 15, 14, 13, 12, 11];
  const q2 = [21, 22, 23, 24, 25, 26, 27, 28];
  const q4 = [48, 47, 46, 45, 44, 43, 42, 41];
  const q3 = [31, 32, 33, 34, 35, 36, 37, 38];

  const q5 = [55, 54, 53, 52, 51];
  const q6 = [61, 62, 63, 64, 65];
  const q8 = [85, 84, 83, 82, 81];
  const q7 = [71, 72, 73, 74, 75];

  const isMolar = (t) => {
    const str = t.toString();
    const num = parseInt(str.charAt(1));
    return num >= 6;
  };

  const isDeciduousMolar = (t) => {
    const str = t.toString();
    const num = parseInt(str.charAt(1));
    return num >= 4;
  };

  const hasMultipleRoots = (t) => isMolar(t) || isDeciduousMolar(t);

  const toothSVG = function (toothNum, isUpper) {
    const viewBox = isUpper ? "0 -60 100 160" : "0 0 100 160";

    let roots = "";
    if (isUpper) {
      if (hasMultipleRoots(toothNum)) {
        roots =
          '<polygon points="5,0 20,-50 35,0" class="tooth-root" data-part="raiz"/><polygon points="35,0 50,-50 65,0" class="tooth-root" data-part="raiz"/><polygon points="65,0 80,-50 95,0" class="tooth-root" data-part="raiz"/>';
      } else {
        roots =
          '<polygon points="25,0 50,-50 75,0" class="tooth-root" data-part="raiz"/>';
      }
    } else {
      if (hasMultipleRoots(toothNum)) {
        roots =
          '<polygon points="10,100 25,150 40,100" class="tooth-root" data-part="raiz"/><polygon points="60,100 75,150 90,100" class="tooth-root" data-part="raiz"/>';
      } else {
        roots =
          '<polygon points="25,100 50,150 75,100" class="tooth-root" data-part="raiz"/>';
      }
    }

    return (
      '<div class="tooth-container" data-tooth="' +
      toothNum +
      '">' +
      (isUpper ? '<span class="tooth-label">' + toothNum + "</span>" : "") +
      '<svg viewBox="' +
      viewBox +
      '" class="tooth-svg">' +
      roots +
      '<polygon points="0,0 100,0 75,25 25,25" class="tooth-part" data-part="vestibular"/>' +
      '<polygon points="100,0 100,100 75,75 75,25" class="tooth-part" data-part="distal"/>' +
      '<polygon points="0,100 100,100 75,75 25,75" class="tooth-part" data-part="palatino"/>' +
      '<polygon points="0,0 0,100 25,75 25,25" class="tooth-part" data-part="mesial"/>' +
      '<polygon points="25,25 75,25 75,75 25,75" class="tooth-part" data-part="oclusal"/>' +
      "</svg>" +
      (!isUpper
        ? '<span class="tooth-label" style="margin-top: 4px;">' +
          toothNum +
          "</span>"
        : "") +
      "</div>"
    );
  };

  const renderQuadrant = function (teeth, isUpper) {
    return (
      '<div class="arch-quadrant">' +
      teeth
        .map(function (t) {
          return toothSVG(t, isUpper);
        })
        .join("") +
      "</div>"
    );
  };

  const toolbarHTML = `
        <div class="odontograma-toolbar">
            <div class="toolbar-group">
                <span class="toolbar-label">Por Cara:</span>
                <button class="tool-btn active" data-action="state-caries" data-scope="part">🔴 Caries</button>
                <button class="tool-btn" data-action="state-restored" data-scope="part">🔵 Restaurado</button>
                <button class="tool-btn" data-action="state-sealant-good" data-scope="part">🅂 Sellado Bueno</button>
                <button class="tool-btn" data-action="state-sealant-bad" data-scope="part">🅂 Sellado Malo</button>
                <button class="tool-btn" data-action="clear" data-scope="part">⚪ Limpiar Cara</button>
            </div>
            <div class="toolbar-group" style="margin-top: 10px;">
                <span class="toolbar-label">Por Diente:</span>
                <button class="tool-btn" data-action="state-absent" data-scope="tooth">⚫ Ausente</button>
                <button class="tool-btn" data-action="state-extracted" data-scope="tooth">🔵 Extraído</button>
                <button class="tool-btn" data-action="state-to-extract" data-scope="tooth">🔴 A Extraer</button>
                <button class="tool-btn" data-action="state-crown-good" data-scope="tooth">⭕ Corona Buena</button>
                <button class="tool-btn" data-action="state-crown-bad" data-scope="tooth">⭕ Corona Mala</button>
                <button class="tool-btn" data-action="clear-tooth" data-scope="tooth">⚪ Limpiar Diente</button>
            </div>
        </div>
    `;

  const gridHTML = `
        <div class="odontograma-grid">
            <div class="arch-row">
                ${renderQuadrant(q1, true)}
                <div style="width: 20px; border-right: 2px solid #cbd5e1; margin-right: 20px;"></div>
                ${renderQuadrant(q2, true)}
            </div>
            <div class="arch-row" style="margin-top: 15px; margin-bottom: 25px;">
                ${renderQuadrant(q5, true)}
                <div style="width: 20px; border-right: 2px solid #cbd5e1; margin-right: 20px;"></div>
                ${renderQuadrant(q6, true)}
            </div>
            <div style="width: 100%; border-bottom: 2px dashed #cbd5e1; margin: 20px 0;"></div>
            <div class="arch-row" style="margin-top: 25px; margin-bottom: 15px;">
                ${renderQuadrant(q8, false)}
                <div style="width: 20px; border-right: 2px solid #cbd5e1; margin-right: 20px;"></div>
                ${renderQuadrant(q7, false)}
            </div>
            <div class="arch-row">
                ${renderQuadrant(q4, false)}
                <div style="width: 20px; border-right: 2px solid #cbd5e1; margin-right: 20px;"></div>
                ${renderQuadrant(q3, false)}
            </div>
        </div>
    `;

  container.innerHTML = toolbarHTML + gridHTML;

  const cfg=JSON.parse(document.getElementById("atencion-config-data")?.dataset.config || "{}");
  const readOnly=Boolean(cfg.isReadOnly);
  let currentTool = { action: "state-caries", scope: "part" };

  const toolBtns = container.querySelectorAll(".tool-btn");
  toolBtns.forEach((btn) => {
    btn.disabled=readOnly;
    btn.addEventListener("click", function () {
      toolBtns.forEach((b) => b.classList.remove("active"));
      this.classList.add("active");
      currentTool = {
        action: this.dataset.action,
        scope: this.dataset.scope,
      };
    });
  });

  const stateNames = {
    "state-caries": "Caries",
    "state-restored": "Restaurado",
    "state-sealant-good": "Sellado Bueno",
    "state-sealant-bad": "Sellado Malo",
    "state-absent": "Ausente",
    "state-extracted": "Extraído",
    "state-to-extract": "A Extraer",
    "state-crown-good": "Corona Buena",
    "state-crown-bad": "Corona Mala",
  };

  window.getOdontogramaData = function () {
    const result = [];
    const teeth = document.querySelectorAll(".tooth-container");

    teeth.forEach((tc) => {
      const pieza = tc.dataset.tooth;
      let estado_diente = null;

      [
        "state-absent",
        "state-extracted",
        "state-to-extract",
        "state-crown-good",
        "state-crown-bad",
      ].forEach((s) => {
        if (tc.classList.contains(s)) estado_diente = s;
      });

      const caras = {};
      const parts = tc.querySelectorAll(".tooth-part, .tooth-root");
      parts.forEach((p) => {
        const partName = p.dataset.part || p.getAttribute("data-part");
        [
          "state-caries",
          "state-restored",
          "state-sealant-good",
          "state-sealant-bad",
        ].forEach((s) => {
          if (p.classList.contains(s)) caras[partName] = s;
        });
      });

      if (estado_diente !== null || Object.keys(caras).length > 0) {
        result.push({
          pieza: pieza,
          estado_diente: estado_diente,
          caras: caras,
          raices: Array.from(tc.querySelectorAll(".tooth-root")).map(p=>["state-caries","state-restored","state-sealant-good","state-sealant-bad"].find(st=>p.classList.contains(st)) || null),
        });
      }
    });
    return result;
  };

  const updateIndices = (data) => {
    let cpo_c = 0,
      cpo_p = 0,
      cpo_o = 0;
    let ceo_c = 0,
      ceo_e = 0,
      ceo_o = 0;

    data.forEach((item) => {
      const num = parseInt(item.pieza);

      const isAdult = num >= 11 && num <= 48;

      if (item.estado_diente) {
        if (
          ["state-absent", "state-extracted", "state-to-extract"].includes(
            item.estado_diente,
          )
        ) {
          if (isAdult) cpo_p++;
          else ceo_e++;
        } else if (item.estado_diente === "state-crown-good") {
          if (isAdult) cpo_o++;
          else ceo_o++;
        } else if (item.estado_diente === "state-crown-bad") {
          if (isAdult) cpo_c++;
          else ceo_c++;
        }
      } else if (Object.keys(item.caras).length > 0) {
        let hasCaries = false;
        let hasRestored = false;

        Object.values(item.caras).forEach((estado) => {
          if (estado === "state-caries" || estado === "state-sealant-bad")
            hasCaries = true;
          if (estado === "state-restored" || estado === "state-sealant-good")
            hasRestored = true;
        });

        if (hasCaries) {
          if (isAdult) cpo_c++;
          else ceo_c++;
        } else if (hasRestored) {
          if (isAdult) cpo_o++;
          else ceo_o++;
        }
      }
    });

    if (document.getElementById("cpo-c"))
      document.getElementById("cpo-c").textContent = cpo_c;
    if (document.getElementById("cpo-p"))
      document.getElementById("cpo-p").textContent = cpo_p;
    if (document.getElementById("cpo-o"))
      document.getElementById("cpo-o").textContent = cpo_o;
    if (document.getElementById("cpo-total"))
      document.getElementById("cpo-total").textContent = cpo_c + cpo_p + cpo_o;

    if (document.getElementById("ceo-c"))
      document.getElementById("ceo-c").textContent = ceo_c;
    if (document.getElementById("ceo-e"))
      document.getElementById("ceo-e").textContent = ceo_e;
    if (document.getElementById("ceo-o"))
      document.getElementById("ceo-o").textContent = ceo_o;
    if (document.getElementById("ceo-total"))
      document.getElementById("ceo-total").textContent = ceo_c + ceo_e + ceo_o;
  };

  const updateResumenTable = () => {
    const body = document.getElementById("odontograma-resumen-body");
    if (!body) return;

    const data = window.getOdontogramaData();

    updateIndices(data);

    if (data.length === 0) {
      body.innerHTML = `<tr>
                <td colspan="4" class="empty-state-cell">
                    <div class="empty-state-container">
                        <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                            <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                            <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                            <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                        </svg>
                        <span class="empty-state-text">No hay hallazgos registrados.</span>
                    </div>
                </td>
            </tr>`;
      return;
    }

    let html = "";
    let index = 1;

    data.forEach((item) => {
      if (item.estado_diente) {
        html += `<tr class="paciente-item">
                    <td class="table-cell whitespace-nowrap" style="width: 50px;">
                        ${index++}
                    </td>
                    <td class="table-cell whitespace-nowrap" style="width: 80px;">
                        ${item.pieza}
                    </td>
                    <td class="table-cell whitespace-nowrap" style="width: 140px;">
                        <span class="badge badge-masculino">DIENTE</span>
                    </td>
                    <td class="table-cell whitespace-nowrap">
                        ${stateNames[item.estado_diente]}
                    </td>
                </tr>`;
      }

      for (const [cara, estado] of Object.entries(item.caras)) {
        html += `<tr class="paciente-item">
                    <td class="table-cell whitespace-nowrap" style="width: 50px;">
                        ${index++}
                    </td>
                    <td class="table-cell whitespace-nowrap" style="width: 80px;">
                        ${item.pieza}
                    </td>
                    <td class="table-cell whitespace-nowrap" style="width: 140px;">
                        <span class="badge badge-masculino">CARA ${cara.toUpperCase()}</span>
                    </td>
                    <td class="table-cell whitespace-nowrap">
                        ${stateNames[estado]}
                    </td>
                </tr>`;
      }
    });
    body.innerHTML = html;
  };

  for(const tooth of cfg.especializados?.odontograma?.piezas || []){
    const tc=Array.from(container.querySelectorAll('.tooth-container')).find(el=>el.dataset.tooth===String(tooth.pieza));if(!tc)continue;
    if(tooth.estado_diente && stateNames[tooth.estado_diente])tc.classList.add(tooth.estado_diente);
    for(const part of tc.querySelectorAll('[data-part]')){const state=tooth.caras?.[part.dataset.part];if(state && stateNames[state] && !(part.dataset.part==='raiz' && Array.isArray(tooth.raices)))part.classList.add(state);}
    if(Array.isArray(tooth.raices))Array.from(tc.querySelectorAll('.tooth-root')).forEach((part,i)=>{if(tooth.raices[i]&&stateNames[tooth.raices[i]])part.classList.add(tooth.raices[i]);});
  }
  updateResumenTable();
  container.addEventListener("click", function (e) {
    if(readOnly)return;
    if (
      e.target.classList.contains("tooth-part") ||
      e.target.classList.contains("tooth-root")
    ) {
      const partElement = e.target;
      const toothContainer = partElement.closest(".tooth-container");
      if (!toothContainer) return;

      if (currentTool.scope === "part") {
        partElement.classList.remove(
          "state-caries",
          "state-restored",
          "state-sealant-good",
          "state-sealant-bad",
        );
        if (currentTool.action !== "clear") {
          partElement.classList.add(currentTool.action);
        }
      } else if (currentTool.scope === "tooth") {
        toothContainer.classList.remove(
          "state-absent",
          "state-extracted",
          "state-to-extract",
          "state-crown-good",
          "state-crown-bad",
        );
        if (currentTool.action === "clear-tooth") {
          const parts = toothContainer.querySelectorAll(
            ".tooth-part, .tooth-root",
          );
          parts.forEach((p) =>
            p.classList.remove(
              "state-caries",
              "state-restored",
              "state-sealant-good",
              "state-sealant-bad",
            ),
          );
        } else {
          toothContainer.classList.add(currentTool.action);
        }
      }

      updateResumenTable();
    }
  });
})();
