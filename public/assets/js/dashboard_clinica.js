document.addEventListener("DOMContentLoaded", function () {
  const statIcons = ["clock-3", "clipboard-check", "user-round-plus", "user-x", "coins", "wallet-cards", "calendar-range"];
  document.querySelectorAll(".dash-stats > .stat-card .stat-icon").forEach((icon, index) => {
    icon.textContent = "";
    icon.setAttribute("data-lucide", statIcons[index] || "circle");
  });
  if (typeof lucide !== "undefined") lucide.createIcons();
  const chartEl = document.getElementById("atencionesChart");
  const selectRange = document.getElementById("select-chart-range");
  const rangeButton = document.getElementById("select-chart-range-button");
  const rangeMenu = document.getElementById("select-chart-range-menu");

  if (!chartEl || !selectRange) return;

  if (rangeButton && rangeMenu) {
    rangeButton.addEventListener("click", (event) => {
      event.stopPropagation();
      const isOpen = !rangeMenu.hidden;
      rangeMenu.hidden = false;
      rangeMenu.classList.toggle("is-open", !isOpen);
      rangeButton.setAttribute("aria-expanded", String(!isOpen));
    });

    rangeMenu.querySelectorAll("[data-value]").forEach((option) => {
      option.addEventListener("click", () => {
        selectRange.value = option.dataset.value;
        rangeButton.querySelector("span").textContent = option.dataset.value;
        rangeMenu.querySelectorAll("[data-value]").forEach((item) => {
          item.setAttribute("aria-selected", String(item === option));
        });
        rangeMenu.hidden = true;
        rangeMenu.classList.remove("is-open");
        rangeButton.setAttribute("aria-expanded", "false");
        selectRange.dispatchEvent(new Event("change", { bubbles: true }));
      });
    });

    document.addEventListener("click", (event) => {
      if (event.target.closest(".dashboard-range-select")) return;
      rangeMenu.hidden = true;
      rangeMenu.classList.remove("is-open");
      rangeButton.setAttribute("aria-expanded", "false");
    });
  }
  const chartCtx = chartEl.getContext("2d");
  let atencionesChart;

  function cargarAtenciones() {
    const filtro = selectRange.value;

    fetch(
      "/Clinica_Saas/dashboard/getAtencionesPorDia?filtro=" +
      encodeURIComponent(filtro),
    )
      .then((response) => response.json())
      .then((data) => {
        if (!data.success) {
          console.error("Error cargando atenciones:", data.error);
          return;
        }
        document.getElementById("atenciones-hoy-val").textContent = data.hoy;

        const tendEl = document.getElementById("atenciones-tendencia");
        const tendVal = parseFloat(data.tendencia);
        if (tendVal >= 0) {
          tendEl.textContent = "↑ " + tendVal.toFixed(1) + "%";
          tendEl.style.color = "#10b981";
        } else {
          tendEl.textContent = "↓ " + Math.abs(tendVal).toFixed(1) + "%";
          tendEl.style.color = "#ef4444";
        }

        const etiquetas = data.data.map((item) => item.etiqueta);
        const valores = data.data.map((item) => item.total);
        let gradient = chartCtx.createLinearGradient(0, 0, 0, 180);
        gradient.addColorStop(0, "rgba(59, 130, 246, 0.4)");
        gradient.addColorStop(1, "rgba(59, 130, 246, 0.0)");

        if (atencionesChart) {
          atencionesChart.data.labels = etiquetas;
          atencionesChart.data.datasets[0].data = valores;
          atencionesChart.update();
        } else {
          atencionesChart = new Chart(chartCtx, {
            type: "line",
            data: {
              labels: etiquetas,
              datasets: [
                {
                  label: "Atenciones",
                  data: valores,
                  borderColor: "#3b82f6",
                  backgroundColor: gradient,
                  borderWidth: 3,
                  pointBackgroundColor: "#ffffff",
                  pointBorderColor: "#3b82f6",
                  pointBorderWidth: 2,
                  pointRadius: 3,
                  pointHoverRadius: 5,
                  fill: true,
                  tension: 0.4,
                },
              ],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  display: false,
                },
                tooltip: {
                  backgroundColor: "#1e293b",
                  padding: 10,
                  titleFont: {
                    size: 13,
                    family: "Inter",
                  },
                  bodyFont: {
                    size: 14,
                    family: "Inter",
                    weight: "bold",
                  },
                  displayColors: false,
                },
              },
              scales: {
                y: {
                  beginAtZero: true,
                  grid: {
                    color: "#f1f5f9",
                    drawBorder: false,
                  },
                  ticks: {
                    color: "#94a3b8",
                    font: {
                      size: 12,
                      family: "Inter",
                    },
                    precision: 0,
                  },
                },
                x: {
                  grid: {
                    display: false,
                    drawBorder: false,
                  },
                  ticks: {
                    color: "#94a3b8",
                    font: {
                      size: 12,
                      family: "Inter",
                    },
                  },
                },
              },
            },
          });
        }
      })
      .catch((e) => console.error(e));
  }

  selectRange.addEventListener("change", cargarAtenciones);
  if (typeof Chart !== "undefined") {
    cargarAtenciones();
  } else {
    const checkChart = setInterval(() => {
      if (typeof Chart !== "undefined") {
        clearInterval(checkChart);
        cargarAtenciones();
      }
    }, 50);
  }
});

let currentPage = 1;
let totalPages = 1;

document.addEventListener("DOMContentLoaded", () => {
  const configEl = document.getElementById("dashboard-clinica-data");
  if (configEl) {
    totalPages = parseInt(configEl.dataset.totalPagesCitas, 10) || 1;
  }
});

function changePage(delta) {
  currentPage += delta;
  if (currentPage < 1) currentPage = 1;
  if (currentPage > totalPages) currentPage = totalPages;

  document.querySelectorAll(".appointment").forEach((el) => {
    if (parseInt(el.getAttribute("data-page")) === currentPage) {
      el.style.display = "flex";
    } else {
      el.style.display = "none";
    }
  });

  document.getElementById("current-page-display").innerText = currentPage;

  const btnPrev = document.getElementById("btn-prev-page");
  const btnNext = document.getElementById("btn-next-page");

  if (currentPage === 1) {
    btnPrev.disabled = true;
    btnPrev.style.cursor = "not-allowed";
    btnPrev.style.color = "#94a3b8";
  } else {
    btnPrev.disabled = false;
    btnPrev.style.cursor = "pointer";
    btnPrev.style.color = "#334155";
  }

  if (currentPage === totalPages) {
    btnNext.disabled = true;
    btnNext.style.cursor = "not-allowed";
    btnNext.style.color = "#94a3b8";
  } else {
    btnNext.disabled = false;
    btnNext.style.cursor = "pointer";
    btnNext.style.color = "#334155";
  }
}

document.addEventListener("DOMContentLoaded", function () {
  const selectConsultorios = document.getElementById(
    "select-consultorios-range",
  );
  const container = document.getElementById("consultorios-list-container");
  const rangeButton = document.getElementById("select-consultorios-range-button");
  const rangeMenu = document.getElementById("select-consultorios-range-menu");

  if (!selectConsultorios || !container) return;

  if (rangeButton && rangeMenu) {
    rangeButton.addEventListener("click", (event) => {
      event.stopPropagation();
      const open = rangeMenu.classList.contains("is-open");
      rangeMenu.hidden = false;
      rangeMenu.classList.toggle("is-open", !open);
      rangeButton.setAttribute("aria-expanded", String(!open));
    });
    rangeMenu.querySelectorAll("[data-value]").forEach((option) => {
      option.addEventListener("click", () => {
        selectConsultorios.value = option.dataset.value;
        rangeButton.querySelector("span").textContent = option.dataset.value;
        rangeMenu.querySelectorAll("[data-value]").forEach((item) => item.setAttribute("aria-selected", String(item === option)));
        rangeMenu.hidden = true;
        rangeMenu.classList.remove("is-open");
        rangeButton.setAttribute("aria-expanded", "false");
        cargarConsultorios();
      });
    });
    document.addEventListener("click", (event) => {
      if (event.target.closest(".dashboard-range-select")) return;
      rangeMenu.hidden = true;
      rangeMenu.classList.remove("is-open");
      rangeButton.setAttribute("aria-expanded", "false");
    });
  }

  const colores = [
    "#ec4899",
    "#3b82f6",
    "#10b981",
    "#a855f7",
    "#ef4444",
    "#f59e0b",
    "#06b6d4",
    "#6366f1",
    "#14b8a6",
  ];

  function cargarConsultorios() {
    const filtro = selectConsultorios.value;
    container.innerHTML =
      '<div style="display: flex; justify-content: center; padding: 20px;"><span style="color: #64748b; font-size: 13px;">Cargando...</span></div>';

    fetch(
      "/Clinica_Saas/dashboard/getPacientesPorConsultorio?filtro=" +
      encodeURIComponent(filtro),
    )
      .then((response) => response.json())
      .then((data) => {
        if (!data.success) {
          console.error("Error:", data.error);
          container.innerHTML =
            '<div style="color: #ef4444; font-size: 13px;">Error al cargar datos</div>';
          return;
        }

        container.innerHTML = "";

        if (data.data.length === 0) {
          container.innerHTML = `
                                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 25px 20px; text-align: center;">
                                    <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 12px;">
                                        <ellipse cx="12" cy="22" rx="9" ry="1.5" class="empty-state-ellipse" />
                                        <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" class="empty-state-folder-back" />
                                        <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" class="empty-state-folder-front" stroke-width="1" />
                                    </svg>
                                    <span class="empty-state-text" style="font-size: 14px; font-weight: 500;">No hay pacientes para este periodo</span>
                                </div>
                            `;
          return;
        }
        let maxPacientes = 0;
        data.data.forEach((item) => {
          if (parseInt(item.total_pacientes) > maxPacientes) {
            maxPacientes = parseInt(item.total_pacientes);
          }
        });

        data.data.forEach((item, index) => {
          const nombre = item.consultorio;
          const total = parseInt(item.total_pacientes);
          const porcentaje =
            maxPacientes > 0 ? Math.round((total / maxPacientes) * 100) : 0;
          const color = colores[index % colores.length];

          const row = document.createElement("div");
          row.style.cssText = "display: flex; align-items: center; gap: 16px;";
          row.innerHTML = `
                                <span class="consultorio-text" style="font-weight: 500; font-size: 13px; flex: 0 0 115px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${nombre}">${nombre}</span>
                                <div style="flex: 1; height: 10px; background: #f1f5f9; border-radius: 99px; overflow: hidden;">
                                    <div style="width: ${porcentaje}%; height: 100%; background: ${color}; border-radius: 99px; transition: width 0.5s ease;"></div>
                                </div>
                                <span class="consultorio-text" style="font-weight: 500; font-size: 14px; width: 20px; text-align: right;">${total}</span>
                            `;
          container.appendChild(row);
        });
      })
      .catch((e) => {
        console.error(e);
        container.innerHTML =
          '<div style="color: #ef4444; font-size: 13px;">Error de conexión</div>';
      });
  }

  selectConsultorios.addEventListener("change", cargarConsultorios);
  cargarConsultorios();
});

document.addEventListener("DOMContentLoaded", function () {
  function timeAgo(dateString) {
    const date = new Date(dateString.replace(/-/g, "/"));
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);

    let interval = Math.floor(seconds / 31536000);
    if (interval >= 1)
      return `Hace ${interval} año${interval === 1 ? "" : "s"}`;
    interval = Math.floor(seconds / 2592000);
    if (interval >= 1)
      return `Hace ${interval} mes${interval === 1 ? "" : "es"}`;
    interval = Math.floor(seconds / 86400);
    if (interval >= 1)
      return `Hace ${interval} día${interval === 1 ? "" : "s"}`;
    interval = Math.floor(seconds / 3600);
    if (interval >= 1)
      return `Hace ${interval} hora${interval === 1 ? "" : "s"}`;
    interval = Math.floor(seconds / 60);
    if (interval >= 1) return `Hace ${interval} min`;
    return "Hace un momento";
  }

  function getIconForType(tipo) {
    const icons = {
      INFO: {
        class: "notif-icon-info",
        svg: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>',
      },
      EXITO: {
        class: "notif-icon-exito",
        svg: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>',
      },
      ADVERTENCIA: {
        class: "notif-icon-adv",
        svg: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
      },
      ERROR: {
        class: "notif-icon-error",
        svg: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>',
      },
    };
    return icons[tipo] || icons["INFO"];
  }

  fetch("/Clinica_Saas/dashboard/getNotificaciones")
    .then((res) => res.json())
    .then((data) => {
      const container = document.getElementById("dynamic-notifications");
      const btnVerTodas = document.getElementById(
        "btn-ver-todas-notificaciones",
      );

      if (!container) return;

      if (data.success && data.data.length > 0) {
        container.innerHTML = "";
        if (btnVerTodas) btnVerTodas.classList.remove("link-disabled");

        data.data.forEach((item) => {
          const iconStyle = getIconForType(item.tipo);
          const notificationHtml = `
                                <div class="notif-item" style="display: flex; align-items: center; padding: 16px 20px; gap: 16px; transition: background-color 0.2s; cursor: pointer;">
                                    <div class="${iconStyle.class}" style="width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        ${iconStyle.svg}
                                    </div>
                                    <div style="flex: 1;">
                                        <h4 class="notif-title" style="margin: 0; font-size: 14px; font-weight: 500;">${item.titulo}</h4>
                                        <p class="notif-desc" style="margin: 3px 0 0 0; font-size: 13px;">${item.mensaje}</p>
                                    </div>
                                    <span class="notif-time" style="font-size: 12.5px; font-weight: 500; white-space: nowrap;">${timeAgo(item.fecha)}</span>
                                </div>
                            `;
          container.insertAdjacentHTML("beforeend", notificationHtml);
        });
      } else {
        if (btnVerTodas) btnVerTodas.classList.add("link-disabled");

        container.innerHTML = `
                            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 25px 20px; text-align: center;">
                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 12px;">
                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" class="empty-state-ellipse" />
                                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" class="empty-state-folder-back" />
                                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" class="empty-state-folder-front" stroke-width="1" />
                                </svg>
                                <span class="empty-state-text" style="font-size: 14px; font-weight: 500;">No hay notificaciones ni tareas pendientes</span>
                            </div>
                        `;
      }
    })
    .catch((err) => {
      console.error(err);
      const container = document.getElementById("dynamic-notifications");
      if (container) {
        container.innerHTML =
          '<div style="padding: 20px; text-align: center; color: #ef4444; font-size: 13px;">Error al cargar notificaciones</div>';
      }
      const btnVerTodas = document.getElementById(
        "btn-ver-todas-notificaciones",
      );
      if (btnVerTodas) btnVerTodas.classList.add("link-disabled");
    });
});

document.addEventListener("DOMContentLoaded", function () {
  let currentPacPage = 1;
  const configEl = document.getElementById("dashboard-clinica-data");
  const totalPacItems = configEl
    ? parseInt(configEl.dataset.totalPacientes, 10) || 0
    : 0;
  const itemsPerPage = 6;
  const totalPacPages = Math.ceil(totalPacItems / itemsPerPage) || 1;

  const btnPrevPac = document.getElementById("btn-prev-pacientes");
  const btnNextPac = document.getElementById("btn-next-pacientes");
  const displayPac = document.getElementById("pacientes-page-display");
  const displayPacText = document.getElementById("pacientes-display-text");

  function updateDisplayText() {
    if (!displayPacText) return;
    if (totalPacItems === 0) {
      displayPacText.innerText = "Mostrando 0 a 0 de 0";
      return;
    }
    const startItem = (currentPacPage - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPacPage * itemsPerPage, totalPacItems);
    displayPacText.innerText = `Mostrando ${startItem} a ${endItem} de ${totalPacItems}`;
  }

  updateDisplayText();

  if (totalPacPages <= 1) {
    if (btnNextPac) btnNextPac.disabled = true;
    if (btnNextPac) btnNextPac.style.color = "#94a3b8";
    if (btnNextPac) btnNextPac.style.cursor = "not-allowed";
    if (btnPrevPac) btnPrevPac.disabled = true;
    if (btnPrevPac) btnPrevPac.style.color = "#94a3b8";
    if (btnPrevPac) btnPrevPac.style.cursor = "not-allowed";
  }

  if (btnPrevPac) {
    btnPrevPac.addEventListener("click", () => {
      if (currentPacPage > 1) {
        cambiarPaginaPacientes(-1);
      }
    });
  }

  if (btnNextPac) {
    btnNextPac.addEventListener("click", () => {
      if (currentPacPage < totalPacPages) {
        cambiarPaginaPacientes(1);
      }
    });
  }

  function cambiarPaginaPacientes(delta) {
    currentPacPage += delta;
    if (currentPacPage < 1) currentPacPage = 1;
    if (currentPacPage > totalPacPages) currentPacPage = totalPacPages;

    document.querySelectorAll(".paciente-item").forEach((el) => {
      if (parseInt(el.getAttribute("data-page")) === currentPacPage) {
        el.style.display = "table-row";
      } else {
        el.style.display = "none";
      }
    });

    if (displayPac) displayPac.innerText = currentPacPage;
    updateDisplayText();

    if (currentPacPage === 1) {
      btnPrevPac.disabled = true;
      btnPrevPac.style.cursor = "not-allowed";
      btnPrevPac.style.color = "#94a3b8";
    } else {
      btnPrevPac.disabled = false;
      btnPrevPac.style.cursor = "pointer";
      btnPrevPac.style.color = "#334155";
    }

    if (currentPacPage === totalPacPages) {
      btnNextPac.disabled = true;
      btnNextPac.style.cursor = "not-allowed";
      btnNextPac.style.color = "#94a3b8";
    } else {
      btnNextPac.disabled = false;
      btnNextPac.style.cursor = "pointer";
      btnNextPac.style.color = "#334155";
    }
  }
});

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-branch-id]").forEach((b) => {
    b.addEventListener("click", async () => {
      if (b.classList.contains("active")) return;
      try {
        const csrfToken =
          document.querySelector('meta[name="csrf-token"]')?.content || "";
        const r = await fetch("/Clinica_Saas/api/seleccionar-sede", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-CSRF-Token": csrfToken,
          },
          body:
            "sede_id=" +
            encodeURIComponent(b.dataset.branchId) +
            "&_csrf=" +
            encodeURIComponent(csrfToken),
        });
        const d = await r.json();
        if (d.success) {
          window.location.href = b.dataset.branchRedirect || window.location.href;
        } else {
          alert("Error: " + (d.error || "No se pudo seleccionar la sede."));
        }
      } catch (e) {
        console.error("Error switching branch:", e);
        alert("Ocurrió un error al intentar cambiar de sede.");
      }
    });
  });
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }
});
