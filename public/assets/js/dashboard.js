(() => {
  const token = document.querySelector('meta[name="csrf-token"]')?.content;
  if (!token) return;

  const isSafeMethod = (method) =>
    ["GET", "HEAD", "OPTIONS"].includes((method || "GET").toUpperCase());
  const nativeFetch = window.fetch?.bind(window);

  if (nativeFetch) {
    window.fetch = (resource, options = {}) => {
      const method =
        options.method ||
        (resource instanceof Request ? resource.method : "GET");
      if (isSafeMethod(method)) return nativeFetch(resource, options);

      const headers = new Headers(
        options.headers ||
          (resource instanceof Request ? resource.headers : undefined),
      );
      headers.set("X-CSRF-Token", token);
      return nativeFetch(resource, { ...options, headers });
    };
  }

  if (window.jQuery) {
    window.jQuery.ajaxSetup({
      beforeSend(xhr, settings) {
        if (!isSafeMethod(settings.type))
          xhr.setRequestHeader("X-CSRF-Token", token);
      },
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('form[method="post"]').forEach((form) => {
      if (form.querySelector('input[name="_csrf"]')) return;
      const field = document.createElement("input");
      field.type = "hidden";
      field.name = "_csrf";
      field.value = token;
      form.append(field);
    });
  });
})();

document.addEventListener("DOMContentLoaded", () => {
  if (typeof lucide !== "undefined") {
    lucide.createIcons({
      attrs: {
        "stroke-width": 1.8,
      },
    });
  }

  if (window.jQuery && typeof window.jQuery.fn.select2 !== "undefined") {
    window.jQuery(".branch-select").select2({
      minimumResultsForSearch: Infinity,
      width: "auto",
    });
  }

  const headerActions = document.querySelector(".dash-header-actions");
  const welcome = document.getElementById("main-dashboard-welcome");

  if (welcome) {
    const box = welcome.querySelector("div");
    if (box && !box.querySelector(".welcome-badge")) {
      box.insertAdjacentHTML(
        "afterbegin",
        '<span class="welcome-badge">¡Bienvenido al sistema!</span>',
      );
    }
    const shortcuts = document.createElement("div");
    shortcuts.className = "welcome-shortcuts";
    const isBranchSelection =
      document.getElementById("sucursales-container") !== null;
    const sucursalesShortcut =
      document.body.dataset.userRole === "SUPERADMIN"
        ? '<div><i data-lucide="chart-column"></i><strong>Reportes</strong><small>Indicadores y análisis</small></div>'
        : isBranchSelection
          ? '<div class="welcome-shortcut-static"><i data-lucide="building-2"></i><strong>Sucursales</strong><small>Sucursal activos</small></div>'
          : '<div data-sucursales-link role="link" tabindex="0"><i data-lucide="building-2"></i><strong>Sucursales</strong><small>Sucursal activos</small></div>';
    shortcuts.innerHTML =
      '<div><i data-lucide="calendar-days"></i><strong>Agenda</strong><small>Citas y horarios</small></div><div><i data-lucide="users-round"></i><strong>Pacientes</strong><small>Gestión completa</small></div><div><i data-lucide="clipboard-plus"></i><strong>Historias</strong><small>Clínicas y reportes</small></div>' +
      sucursalesShortcut;
    welcome.insertBefore(shortcuts, welcome.querySelector(".welcome-doctor"));
    const sucursalesLink = shortcuts.querySelector("[data-sucursales-link]");
    if (sucursalesLink) {
      const goToSucursales = () => {
        window.location.href = "/Clinica_Saas/dashboard/sucursales";
      };
      sucursalesLink.addEventListener("click", goToSucursales);
      sucursalesLink.addEventListener("keydown", (event) => {
        if (event.key === "Enter" || event.key === " ") {
          event.preventDefault();
          goToSucursales();
        }
      });
    }
  }

  if (welcome && !welcome.querySelector(".welcome-stars-layer")) {
    const layer = document.createElement("div");
    layer.className = "welcome-stars-layer";
    layer.innerHTML =
      '<span></span><span></span><span></span><span></span><span></span><span></span><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i>';
    welcome.append(layer);
  }

  const notificationButton = headerActions?.querySelector(".header-action");
  if (notificationButton) {
    notificationButton.innerHTML = '<i data-lucide="bell"></i><b hidden>0</b>';
    const context = notificationButton.dataset.farmaciaContext;
    if (context) {
      const panel = document.createElement("div");
      panel.id = "menu-farmacia-alertas";
      panel.className = "profile-dropdown";
      panel.innerHTML = '<div class="profile-dropdown-head"><strong>Alertas de Farmacia</strong><small role="status" aria-live="polite">Consultando alertas...</small></div><div data-alert-items></div>';
      headerActions.classList.add("farmacia-alerts-enabled");
      headerActions.append(panel);
      notificationButton.setAttribute("aria-controls", panel.id);
      const status = panel.querySelector("small");
      const items = panel.querySelector("[data-alert-items]");
      const badge = notificationButton.querySelector("b");
      let pending = false;
      const close = () => {
        headerActions.classList.remove("farmacia-alerts-open");
        notificationButton.setAttribute("aria-expanded", "false");
      };
      const refresh = async () => {
        if (pending || document.hidden) return;
        pending = true;
        try {
          const response = await fetch("/Clinica_Saas/api/farmacia-alertas?" + new URLSearchParams({context}), {credentials:"same-origin", cache:"no-store"});
          if (!response.ok) throw new Error("Consulta no disponible");
          const result = await response.json();
          if (!result.success || !Array.isArray(result.data?.items)) throw new Error("Respuesta inválida");
          const data = result.data;
          const links = data.items.map(item => {
            const link = document.createElement("a");
            link.href = item.href;
            const icon = document.createElement("i");
            icon.setAttribute("data-lucide", item.icon);
            const text = document.createElement("span");
            text.textContent = `${item.title} (${item.count})`;
            link.append(icon, text);
            return link;
          });
          items.replaceChildren(...links);
          badge.textContent = String(data.total);
          badge.hidden = data.total === 0;
          status.textContent = !data.authorized ? "No tiene alertas de Farmacia disponibles." : data.total ? `${data.total} tipos de alertas activas · Sede actual` : "Sin alertas activas en esta sede.";
          notificationButton.setAttribute("aria-label", data.total ? `Notificaciones: ${data.total} tipos de alertas activas` : "Notificaciones");
          if (typeof lucide !== "undefined") lucide.createIcons({attrs:{"stroke-width":1.8}});
        } catch {
          badge.hidden = true;
          items.replaceChildren();
          status.textContent = "No se pudieron consultar las alertas. Actualice la página o vuelva a intentarlo.";
          notificationButton.setAttribute("aria-label", "Notificaciones no disponibles");
        } finally { pending = false; }
      };
      notificationButton.addEventListener("click", () => {
        if (headerActions.classList.contains("farmacia-alerts-open")) return close();
        document.getElementById("dropdown-user-profile")?.classList.remove("profile-open");
        headerActions.classList.add("farmacia-alerts-open");
        notificationButton.setAttribute("aria-expanded", "true");
        refresh();
      });
      document.addEventListener("click", event => { if (!panel.contains(event.target) && !notificationButton.contains(event.target)) close(); });
      document.addEventListener("keydown", event => { if (event.key === "Escape" && headerActions.classList.contains("farmacia-alerts-open")) { close(); notificationButton.focus(); } });
      document.addEventListener("visibilitychange", () => { if (!document.hidden) refresh(); });
      window.addEventListener("pageshow", refresh);
      window.setInterval(refresh, 60000);
      refresh();
    }
    const themeButton = document.createElement("button");
    themeButton.id = "btn-theme-toggle";
    themeButton.className = "header-action theme-toggle";
    themeButton.setAttribute("aria-label", "Cambiar modo");
    themeButton.innerHTML = '<i data-lucide="moon"></i>';

    const dateButton = document.createElement("button");
    dateButton.id = "btn-date-control";
    dateButton.className = "date-control";
    dateButton.style.width = "210px";
    dateButton.style.minWidth = "0";
    dateButton.style.flex = "0 0 210px";
    dateButton.style.boxSizing = "border-box";
    dateButton.innerHTML = `<i class="date-control-icon" data-lucide="calendar"></i><span>${new Intl.DateTimeFormat("es-PE", { day: "numeric", month: "long", year: "numeric" }).format(new Date())}</span>`;

    headerActions.insertBefore(themeButton, notificationButton);
    headerActions.insertBefore(dateButton, themeButton);

    const branchSwitcher = document.querySelector(".branch-switcher");
    if (branchSwitcher) {
      const branchDivider = document.createElement("span");
      branchDivider.className = "header-divider branch-divider";
      headerActions.insertBefore(branchDivider, themeButton);
      headerActions.insertBefore(branchSwitcher, themeButton);
      const existingDivider = headerActions.querySelector(".header-divider");
      const userProfile = headerActions.querySelector("#dropdown-user-profile");
      headerActions.append(
        branchSwitcher,
        branchDivider,
        dateButton,
        themeButton,
        notificationButton,
      );
      if (existingDivider) headerActions.append(existingDivider);
      if (userProfile) headerActions.append(userProfile);
    }

    const savedTheme = localStorage.getItem("theme");
    if (savedTheme === "dark") {
      document.body.classList.add("dark-mode");
      document.documentElement.classList.add("dark-mode");
    }

    themeButton.innerHTML = `<i data-lucide="${document.body.classList.contains("dark-mode") ? "sun" : "moon"}"></i>`;

    themeButton.addEventListener("click", () => {
      document.body.classList.toggle("dark-mode");
      document.documentElement.classList.toggle("dark-mode");
      const isDark = document.body.classList.contains("dark-mode");
      localStorage.setItem("theme", isDark ? "dark" : "light");
      themeButton.innerHTML = `<i data-lucide="${isDark ? "sun" : "moon"}"></i>`;
      if (typeof lucide !== "undefined") {
        lucide.createIcons({
          attrs: {
            "stroke-width": 1.8,
          },
        });
      }
    });

    if (typeof lucide !== "undefined") {
      lucide.createIcons({
        attrs: {
          "stroke-width": 1.8,
        },
      });
    }
    const dateIcon = dateButton.querySelector("svg");
    if (dateIcon) {
      dateIcon.style.width = "25px";
      dateIcon.style.height = "25px";
      dateIcon.style.transform = "scale(1.2)";
    }
  }

  const userBox = document.querySelector(".dash-user");
  if (userBox) {
    const userName = userBox.dataset.name || "Usuario";
    const userEmail = userBox.dataset.email || "";
    const needsSetup = userBox.dataset.needsSetup === "true";

    const dropdown = document.createElement("div");
    dropdown.id = "menu-user-profile";
    dropdown.className = "profile-dropdown";
    dropdown.innerHTML = `<div class="profile-dropdown-head"><strong>${userName}</strong><small>${userEmail}</small></div><a href="/Clinica_Saas/perfil"><i data-lucide="user-round"></i><span>Mi Perfil</span></a><a href="/Clinica_Saas/logout"><i data-lucide="log-out"></i><span>Cerrar Sesión</span></a>`;
    userBox.appendChild(dropdown);
    if (needsSetup) {
      const profileLink = dropdown.querySelector(
        'a[href="/Clinica_Saas/perfil"]',
      );
      if (profileLink) {
        profileLink.removeAttribute("href");
        profileLink.classList.add("profile-link-disabled");
        profileLink.setAttribute("aria-disabled", "true");
        profileLink.tabIndex = -1;
      }
    }

    if (typeof lucide !== "undefined") {
      lucide.createIcons({
        attrs: {
          "stroke-width": 1.8,
        },
      });
    }

    userBox.addEventListener("click", (e) => {
      userBox.classList.toggle("profile-open");
    });
  }

  if (welcome && !welcome.querySelector(".welcome-space-canvas")) {
    const canvas = document.createElement("canvas");
    canvas.className = "welcome-space-canvas";
    welcome.append(canvas);
    const ctx = canvas.getContext("2d");
    const stars = [];

    const resize = () => {
      const d = window.devicePixelRatio || 1;
      canvas.width = welcome.clientWidth * d;
      canvas.height = welcome.clientHeight * d;
      canvas.style.width = welcome.clientWidth + "px";
      canvas.style.height = welcome.clientHeight + "px";
      ctx.setTransform(d, 0, 0, d, 0, 0);
    };

    const seed = () => {
      stars.length = 0;
      for (let i = 0; i < 42; i++)
        stars.push({
          x: Math.random() * welcome.clientWidth,
          y: Math.random() * welcome.clientHeight,
          r: Math.random() * 1.8 + 0.5,
          vx: (Math.random() - 0.5) * 0.22,
          vy: (Math.random() - 0.5) * 0.16,
          a: Math.random() * 6.28,
          s: Math.random() * 1.8 + 0.5,
        });
    };

    const draw = () => {
      const w = welcome.clientWidth,
        h = welcome.clientHeight;
      ctx.clearRect(0, 0, w, h);
      for (const p of stars) {
        p.x += p.vx;
        p.y += p.vy;
        p.a += 0.025 * p.s;
        if (p.x < -5) p.x = w + 5;
        if (p.x > w + 5) p.x = -5;
        if (p.y < -5) p.y = h + 5;
        if (p.y > h + 5) p.y = -5;
        ctx.globalAlpha = 0.25 + (0.35 * (Math.sin(p.a) + 1)) / 2;
        ctx.fillStyle = "#fff";
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fill();
      }
      ctx.globalAlpha = 1;
      requestAnimationFrame(draw);
    };

    resize();
    seed();
    window.addEventListener("resize", () => {
      resize();
      seed();
    });
    draw();
  }

  document.addEventListener("click", (e) => {
    if (!e.target.closest(".dash-user")) {
      document.querySelector(".dash-user")?.classList.remove("profile-open");
    }
  });
  document.querySelector(".nav-hamburger")?.addEventListener("click", (e) => {
    e.stopPropagation();
    if (window.innerWidth <= 768) {
      document.body.classList.toggle("mobile-menu-open");
    } else {
      document.body.classList.toggle("sidebar-collapsed");
    }
  });

  document.addEventListener("click", (e) => {
    if (
      window.innerWidth <= 768 &&
      document.body.classList.contains("mobile-menu-open")
    ) {
      const sidebar = document.querySelector(".dash-sidebar");
      if (sidebar && !sidebar.contains(e.target)) {
        document.body.classList.remove("mobile-menu-open");
      }
    }
  });

  const logoutModal = document.getElementById("logout-modal");
  const logoutModalContent = document.getElementById("logout-modal-content");
  const btnCancelLogout = document.getElementById("btn-cancel-logout");

  if (logoutModal && logoutModalContent) {
    const openLogoutModal = (e) => {
      e.preventDefault();
      logoutModal.classList.remove("hidden");
      logoutModal.classList.add("flex");

      void logoutModal.offsetWidth;

      logoutModal.classList.remove("opacity-0");
      logoutModalContent.classList.remove("scale-95", "opacity-0");
      logoutModalContent.classList.add("scale-100", "opacity-100");
    };

    const closeLogoutModal = () => {
      logoutModal.classList.add("opacity-0");
      logoutModalContent.classList.remove("scale-100", "opacity-100");
      logoutModalContent.classList.add("scale-95", "opacity-0");

      setTimeout(() => {
        logoutModal.classList.remove("flex");
        logoutModal.classList.add("hidden");
      }, 300);
    };

    document.addEventListener("click", (e) => {
      const link = e.target.closest("a");
      if (link) {
        const href = link.getAttribute("href");

        if (href && href.includes("logout") && !logoutModal.contains(link)) {
          openLogoutModal(e);
        }
      }
    });

    if (btnCancelLogout) {
      btnCancelLogout.addEventListener("click", closeLogoutModal);
    }

    const btnConfirmLogout = document.getElementById("btn-confirm-logout");
    const logoutProgressOverlay = document.getElementById(
      "logout-progress-overlay",
    );
    const logoutProgressCard = document.getElementById("logout-progress-card");

    if (btnConfirmLogout && logoutProgressOverlay) {
      btnConfirmLogout.addEventListener("click", (e) => {
        e.preventDefault();

        closeLogoutModal();

        setTimeout(() => {
          logoutProgressOverlay.style.display = "flex";
          void logoutProgressOverlay.offsetHeight;
          logoutProgressOverlay.classList.add("is-visible");
          let progress = 0;
          const progressBar = document.getElementById("logout-progress-bar");
          const progressText = document.getElementById("logout-progress-text");
          const spinnerPath = document.getElementById("logout-spinner-path");
          const statusSection = document.getElementById(
            "logout-status-section",
          );

          const interval = setInterval(() => {
            progress += 2;
            if (progress > 100) progress = 100;

            if (progressBar) progressBar.style.width = `${progress}%`;
            if (progressText) progressText.textContent = `${progress}%`;
            if (spinnerPath) {
              const circumference = 289;
              const filled = (progress / 100) * circumference;
              spinnerPath.setAttribute(
                "stroke-dasharray",
                `${filled} ${circumference}`,
              );
            }

            if (progress > 2 && progressBar) {
              progressBar.classList.add("is-moving");
            }

            if (progress === 100) {
              clearInterval(interval);

              if (statusSection) {
                statusSection.classList.add("is-visible");
              }

              setTimeout(() => {
                window.location.href = btnConfirmLogout.getAttribute("href");
              }, 1000);
            }
          }, 25);
        }, 300);
      });
    }

    logoutModal.addEventListener("click", (e) => {
      if (e.target === logoutModal) {
        closeLogoutModal();
      }
    });
  }

  document.addEventListener("contextmenu", (e) => e.preventDefault());
  window.history.pushState(null, "", window.location.href);
  window.onpopstate = function () {
    window.history.pushState(null, "", window.location.href);
  };
});

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".clinical-menu").forEach((menu) => {
    if (menu.style.pointerEvents === "none") return;
    const groups = [...menu.querySelectorAll(".menu-group")];
    const normalize = (path) => path.replace(/\/+$/, "");
    const currentPath = normalize(window.location.pathname);
    const links = [...menu.querySelectorAll('.submenu a[href]:not([href="#"])')];
    // Prefer the exact route; for nested pages use the longest parent route.
    const activeLink = links.filter((link) => {
      const path = normalize(link.pathname);
      return link.origin === window.location.origin &&
        (currentPath === path || currentPath.startsWith(path + "/"));
    }).sort((a, b) => b.pathname.length - a.pathname.length)[0];
    const activeGroup = activeLink?.closest(".menu-group");
    const home = menu.querySelector(".clinical-home");
    const homeActive = !!home && normalize(home.pathname) === currentPath;
    home?.classList.toggle("active", homeActive);
    if (homeActive) home.setAttribute("aria-current", "page");
    links.forEach((link) => {
      link.classList.toggle("active", link === activeLink);
      if (link === activeLink) link.setAttribute("aria-current", "page");
      else link.removeAttribute("aria-current");
    });
    const setOpen = (group, open) => {
      group.classList.toggle("open", open);
      group.querySelector(".menu-group-toggle")?.setAttribute("aria-expanded", String(open));
    };
    groups.forEach((group) => {
      const toggle = group.querySelector(".menu-group-toggle");
      if (!toggle) return;
      toggle.classList.remove("active");
      setOpen(group, group === activeGroup);
      toggle.addEventListener("click", () => {
        const wasOpen = group.classList.contains("open");
        groups.forEach((other) => setOpen(other, other === group && !wasOpen));
      });
    });
  });
});


document.addEventListener("DOMContentLoaded", () => {
  if (window.location.search.includes("page=")) {
    try {
      const cleanUrlObj = new URL(window.location.href);
      cleanUrlObj.searchParams.delete("page");
      const remaining = cleanUrlObj.searchParams.toString();
      const cleanPath =
        cleanUrlObj.pathname + (remaining ? "?" + remaining : "");
      window.history.replaceState(null, "", cleanPath);
    } catch (_) {}
  }
});

document.addEventListener("click", (event) => {
  const pageLink = event.target.closest(
    ".table-footer-pagination .btn-page-link, .pagination-controls .btn-page-link",
  );
  if (
    !pageLink ||
    !pageLink.href ||
    pageLink.hasAttribute("disabled") ||
    event.defaultPrevented
  ) {
    return;
  }

  event.preventDefault();
  const url = pageLink.href;

  const paginationContainer = pageLink.closest(".table-footer-pagination");
  const panel =
    paginationContainer?.closest(
      ".dash-panel, .paciente-panel, .citas-day-card, .bg-white, .paciente-wrapper, main",
    ) || document;
  const currentTbody =
    panel.querySelector("table tbody") || document.querySelector("table tbody");

  if (currentTbody) currentTbody.style.opacity = "0.4";

  fetch(url)
    .then((res) => {
      if (!res.ok) throw new Error("Error de red al cargar la página");
      return res.text();
    })
    .then((html) => {
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, "text/html");

      let newTbody = null;
      if (currentTbody && currentTbody.id) {
        newTbody = doc.getElementById(currentTbody.id);
      }
      if (!newTbody) {
        const newPanel =
          doc.querySelector(
            ".dash-panel, .paciente-panel, .citas-day-card, .bg-white, .paciente-wrapper, main",
          ) || doc;
        newTbody =
          newPanel.querySelector("table tbody") ||
          doc.querySelector("table tbody");
      }

      if (newTbody && currentTbody) {
        currentTbody.innerHTML = newTbody.innerHTML;
        currentTbody.style.opacity = "1";
      }

      const newPagination = doc.querySelector(
        ".table-footer-pagination, .pagination-controls",
      );
      if (paginationContainer && newPagination) {
        paginationContainer.innerHTML = newPagination.innerHTML;
        limpiarPaginadoresDuplicados();
      }

      document
        .querySelectorAll(
          ".paciente-item.selected, .empleado-item.selected, .cita-item.selected, tr.selected",
        )
        .forEach((row) => {
          row.classList.remove("selected");
          row.setAttribute("aria-selected", "false");
        });

      const actionButtons = document.querySelectorAll(`
                #btn-editar-paciente, #btn-editar-historia, #btn-ficha-afiliacion,
                #btn-editar-medico, #btn-desactivar-medico, #btn-activar-medico,
                #btn-editar-especialidad, #btn-desactivar-especialidad, #btn-activar-especialidad,
                #btn-editar-servicio, #btn-desactivar-servicio, #btn-activar-servicio,
                #btn-editar-consultorio, #btn-desactivar-consultorio, #btn-activar-consultorio,
                #btn-editar-turno, #btn-desactivar-turno, #btn-activar-turno,
                #btn-editar-turnopersonal, #btn-desactivar-turnopersonal, #btn-activar-turnopersonal,
                #btn-editar-procedimiento, #btn-desactivar-procedimiento, #btn-activar-procedimiento,
                #btn-editar-diagnostico, #btn-desactivar-diagnostico, #btn-activar-diagnostico,
                #btn-editar-tarifa, #btn-desactivar-tarifa, #btn-activar-tarifa,
                #btn-editar-empleado, #btn-desactivar-empleado, #btn-activar-empleado,
                #btn-editar-cargo, #btn-desactivar-cargo, #btn-activar-cargo,
                #btn-editar-area, #btn-desactivar-area, #btn-activar-area,
                #btn-editar-sede, #btn-desactivar-sede, #btn-activar-sede,
                #btn-editar-cita, #btn-cancelar-cita,
                #btn-editar-programacion, #btn-cancelar-programacion, #btn-reactivar-programacion
            `);
      actionButtons.forEach((btn) => {
        btn.disabled = true;
        btn.setAttribute("disabled", "true");
      });

      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons();
      }

      document.dispatchEvent(
        new CustomEvent("table-paginated", { detail: { url, currentTbody } }),
      );
    })
    .catch((err) => {
      if (currentTbody) currentTbody.style.opacity = "1";
      console.error("Error al paginar la tabla:", err);
    });
});

function limpiarPaginadoresDuplicados() {
  document.querySelectorAll(".table-footer-pagination").forEach((footer) => {
    const textos = footer.querySelectorAll(":scope > .pagination-info");
    textos.forEach((texto, index) => {
      if (index > 0) texto.remove();
    });
    footer.querySelectorAll(".table-footer-pagination .table-footer-pagination").forEach((nested) => {
      nested.querySelectorAll(":scope > .pagination-info").forEach((texto) => texto.remove());
    });
  });
}

document.addEventListener("DOMContentLoaded", limpiarPaginadoresDuplicados);
function validarFormularioInsumo() {
  const form = document.getElementById('form-insumo');
  if (!form || form.hasAttribute('data-catalog-form')) return;
  form.elements['ins_CodIns']?.focus();
  const grid = form.querySelector('.historia-grid');
  if (grid && !form.elements.stock_minimo) {
    const stock = document.createElement('div');
    stock.innerHTML = '<label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Stock mínimo</label><div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="boxes" class="w-[18px] h-[18px]"></i></span><input name="stock_minimo" type="number" min="0" step="1" value="0" class="w-full bg-transparent border-0 outline-none px-2 text-[#243b5e] dark:text-slate-200"></div>';
    grid.appendChild(stock);
  }
  if (grid && !form.elements.estado) {
    const estado = document.createElement('div');
    estado.innerHTML = '<label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estado</label><div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="shield-check" class="w-[18px] h-[18px]"></i></span><select name="estado" class="no-select2 w-full bg-transparent outline-none border-0"><option value="1">Activo</option><option value="0">Inactivo</option></select></div>';
    grid.appendChild(estado);
  }
  if (window.lucide) window.lucide.createIcons();
  const nombre = form.elements['ins_Nombre'];
  nombre?.addEventListener('input', () => { nombre.value = nombre.value.toUpperCase(); });
  form.addEventListener('submit', (event) => {
    const fields = [['ins_CodIns', 'Código'], ['ins_Nombre', 'Nombre'], ['ins_FormaFarmaceutica', 'Forma farmacéutica'], ['ins_Costo', 'Costo']];
    const missing = fields.find(([name]) => !String(form.elements[name]?.value || '').trim());
    if (!missing) { if (nombre) nombre.value = nombre.value.toUpperCase(); return; }
    event.preventDefault();
    event.stopImmediatePropagation();
    const modal = document.getElementById('validation-modal');
    const title = document.getElementById('validation-modal-title');
    const message = document.getElementById('validation-modal-message');
    const close = document.getElementById('validation-modal-close');
    form.elements[missing[0]]?.focus();
    if (modal && title && message && close) { title.textContent = 'Validación'; message.textContent = `Por favor, ingresa el campo de ${missing[1]}.`; modal.classList.add('is-visible'); close.onclick = () => modal.classList.remove('is-visible'); }
  }, true);
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', validarFormularioInsumo); else validarFormularioInsumo();

document.addEventListener('click', (event) => {
  const insumoRow = event.target.closest('#insumos-container .paciente-item');
  if (insumoRow) {
    document.querySelectorAll('#insumos-container .paciente-item').forEach(row => row.classList.remove('selected'));
    insumoRow.classList.add('selected');
    window.selectedInsumoCode = insumoRow.querySelector('.badge')?.textContent.trim() || '';
    window.selectedInsumoUuid = insumoRow.dataset.uuid || '';
    ['btn-editar-insumo','btn-desactivar-insumo'].forEach(id => { const button=document.getElementById(id); if(button){button.disabled=false;button.removeAttribute('disabled');button.style.setProperty('opacity','1','important');button.style.setProperty('cursor','pointer','important');} });
    return;
  }
  if (event.target.closest('#btn-editar-insumo') && (window.selectedInsumoUuid || window.selectedInsumoCode)) {
    const key = window.selectedInsumoUuid ? 'uuid=' + encodeURIComponent(window.selectedInsumoUuid) : 'codigo=' + encodeURIComponent(window.selectedInsumoCode);
    window.location.href = '/Clinica_Saas/nuevo-insumo/editar?' + key;
  }
  if (event.target.closest('#btn-desactivar-insumo') && window.selectedInsumoCode) {
    const modal = document.getElementById('validation-modal'); const title = document.getElementById('validation-modal-title'); const message = document.getElementById('validation-modal-message'); const close = document.getElementById('validation-modal-close');
    if (modal && title && message && close) { title.textContent='Confirmar desactivación'; message.textContent='¿Deseas desactivar el insumo seleccionado?'; modal.classList.add('is-visible'); close.onclick=()=>{modal.classList.remove('is-visible')}; }
  }
  if (!event.target.closest('#insumos-container table') &&
      !event.target.closest('#btn-editar-insumo') &&
      !event.target.closest('#btn-desactivar-insumo')) {
    window.selectedInsumoCode = null;
    document.querySelectorAll('#insumos-container .paciente-item').forEach(row => {
      row.classList.remove('selected');
      row.setAttribute('aria-selected', 'false');
    });
    ['btn-editar-insumo','btn-desactivar-insumo'].forEach(id => {
      const button = document.getElementById(id);
      if (button) {
        button.disabled = true;
        button.setAttribute('disabled', 'disabled');
        button.style.setProperty('opacity', '.5', 'important');
        button.style.setProperty('cursor', 'not-allowed', 'important');
      }
    });
  }
});



// Confirmación compartida para formularios independientes y modales.
window.confirmarRegistroFormulario = function (url, entidad, campo, formulario, editado, detalle = "") {
  const form = formulario || document.querySelector('form.historia-card');
  const id = campo && form?.elements.namedItem(campo)?.value;
  const editar = editado ?? Boolean(id && id !== '0');
  const modal = document.getElementById('validation-modal');
  const close = document.getElementById('validation-modal-close');
  if (!modal || !close) return;
  if (modal.dataset.registroConfirmado === '1') return;
  if (window.ClinicaValidation?.show(editar ? 'Registro actualizado' : 'Registro guardado', entidad + (editar ? ' actualizado correctamente.' : ' guardado correctamente.') + detalle, null, 'success', () => { if(url) location.assign(url); })) {
    modal.dataset.registroConfirmado = '1';
    if (form) form.addEventListener('submit', e => { e.preventDefault(); e.stopImmediatePropagation(); }, true);
    return;
  }
  if (modal.classList.contains('is-visible')) return;
  modal.dataset.registroConfirmado = '1';
  document.getElementById('validation-modal-title').textContent = editar ? 'Registro actualizado' : 'Registro guardado';
  document.getElementById('validation-modal-message').textContent = entidad + (editar ? ' actualizado correctamente.' : ' guardado correctamente.') + detalle;
  const icon = modal.querySelector('.validation-modal__icon svg');
  if (icon) icon.innerHTML = '<path d="m5 12 4 4L19 6"/>';
  modal.classList.remove('validation-modal--error');
  modal.classList.add('validation-modal--success','is-visible');
  if (form) { form.addEventListener('submit', e => {e.preventDefault();e.stopImmediatePropagation();}, true); }
  close.addEventListener('click', e => {e.preventDefault();e.stopImmediatePropagation();location.assign(url);}, {capture:true,once:true});
  close.focus();
};

// Solo formularios normales con POST y respuesta explícita del servidor.
document.addEventListener('submit', async function (event) {
  const form = event.target;
  if (event.defaultPrevented || !(form instanceof HTMLFormElement) || form.closest('dialog,[role="dialog"]')) return;
  const path = new URL(form.action, location.href).pathname;
  const config = {
    '/Clinica_Saas/citas/guardar':['citas','Cita',false],
    '/Clinica_Saas/citas/actualizar':['citas','Cita',true],
    '/Clinica_Saas/nuevo-medico':['medicos','Médico',false],
    '/Clinica_Saas/editar-medico/editar':['medicos','Médico',true]
  }[path];
  if (!config || form.method.toLowerCase() !== 'post') return;
  event.preventDefault();
  if (form.dataset.registroPendiente) return;
  form.dataset.registroPendiente='1';
  const buttons=[...form.querySelectorAll('button[type="submit"],input[type="submit"]')].filter(b=>!b.disabled);
  const body=new FormData(form); buttons.forEach(b=>b.disabled=true);
  let success=false;
  try {
    const response=await fetch(form.action,{method:'POST',body,headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}});
    if (!(response.headers.get('content-type')||'').includes('application/json')) throw new Error('No se recibió confirmación del servidor. Revise el listado antes de volver a guardar.');
    const result=await response.json();
    if (!response.ok || !result.success) throw new Error(result.message || 'No se pudo guardar.');
    let detalle = '';
    if (path === '/Clinica_Saas/citas/guardar') {
      const campos = [['numero_orden_pago','cita-vista-orden','N.º Orden Pago'],['numero_cuenta','cita-vista-cuenta','N.º Cuenta'],['numero_atencion','cita-vista-atencion','N.º Atención']];
      for (const [key,id,label] of campos) {
        const input = document.getElementById(id);
        if (input) input.value = result[key] || '';
        if (result[key]) detalle += ' ' + label + ': ' + result[key] + '.';
      }
    }
    success=true; window.confirmarRegistroFormulario('/Clinica_Saas/'+config[0], 'Registro de '+config[1].toLowerCase(), null, form, config[2], detalle);
  } catch(error) {
    const modal=document.getElementById('validation-modal'), close=document.getElementById('validation-modal-close');
    document.getElementById('validation-modal-title').textContent='Validación';
    document.getElementById('validation-modal-message').textContent=error.message;
    modal.classList.remove('validation-modal--success');modal.classList.add('is-visible');
    close.onclick=()=>modal.classList.remove('is-visible');close.focus();
  } finally {if(!success){delete form.dataset.registroPendiente;buttons.forEach(b=>b.disabled=false);}}
});
