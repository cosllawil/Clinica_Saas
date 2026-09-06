document.addEventListener('DOMContentLoaded', () => {
    const menuIcons = ['house', 'user-round', 'stethoscope', 'siren', 'flask-conical', 'pill', 'bed-double', 'wallet-cards', 'file-text', 'chart-no-axes-combined', 'file-bar-chart', 'users-round', 'shield-check', 'settings', 'file-clock'];
    document.querySelectorAll('.model-sidebar-menu > .dash-nav-link').forEach((link, index) => {
        const icon = link.querySelector('.nav-icon');
        if (icon && menuIcons[index]) icon.outerHTML = `<i class="nav-icon" data-lucide="${menuIcons[index]}"></i>`;
    });

    if (typeof lucide !== 'undefined') {
        lucide.createIcons({
            attrs: {
                'stroke-width': 1.8
            }
        });
    }

    document.querySelectorAll('.clinical-menu > .dash-section-label').forEach(label => label.remove());

    const sectionStarts = {
        0: 'MÓDULOS',
        4: 'OPERACIONES',
        9: 'INFORMACIÓN',
        13: 'RECURSOS',
        15: 'REPORTES',
        17: 'CONFIGURACIÓN'
    };

    document.querySelectorAll('.clinical-menu .menu-group').forEach((group, index) => {
        if (sectionStarts[index]) {
            const title = document.createElement('p');
            title.className = 'dash-section-label';
            title.textContent = sectionStarts[index];
            group.parentNode.insertBefore(title, group);
        }
    });

    const headerActions = document.querySelector('.dash-header-actions');
    const welcome = document.getElementById('main-dashboard-welcome');

    if (welcome) {
        const box = welcome.querySelector('div');
        if (box && !box.querySelector('.welcome-badge')) {
            box.insertAdjacentHTML('afterbegin', '<span class="welcome-badge">¡Bienvenido al sistema!</span>');
        }
        const shortcuts = document.createElement('div');
        shortcuts.className = 'welcome-shortcuts';
        const sucursalesShortcut = document.body.dataset.userRole === 'SUPERADMIN'
            ? '<div><i data-lucide="chart-column"></i><strong>Reportes</strong><small>Indicadores y análisis</small></div>'
            : '<div data-sucursales-link role="link" tabindex="0"><i data-lucide="building-2"></i><strong>Sucursales</strong><small>Sucursal activos</small></div>';
        shortcuts.innerHTML = '<div><i data-lucide="calendar-days"></i><strong>Agenda</strong><small>Citas y horarios</small></div><div><i data-lucide="users-round"></i><strong>Pacientes</strong><small>Gestión completa</small></div><div><i data-lucide="clipboard-plus"></i><strong>Historias</strong><small>Clínicas y reportes</small></div>' + sucursalesShortcut;
        welcome.insertBefore(shortcuts, welcome.querySelector('.welcome-doctor'));
        const sucursalesLink = shortcuts.querySelector('[data-sucursales-link]');
        if (sucursalesLink) {
            const goToSucursales = () => { window.location.href = '/Clinica_Saas/dashboard/sucursales'; };
            sucursalesLink.addEventListener('click', goToSucursales);
            sucursalesLink.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    goToSucursales();
                }
            });
        }
    }

    if (welcome && !welcome.querySelector('.welcome-stars-layer')) {
        const layer = document.createElement('div');
        layer.className = 'welcome-stars-layer';
        layer.innerHTML = '<span></span><span></span><span></span><span></span><span></span><span></span><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i><i class="falling-particle"></i>';
        welcome.append(layer);
    }

    const notificationButton = headerActions?.querySelector('.header-action');
    if (notificationButton) {
        notificationButton.innerHTML = '<i data-lucide="bell"></i><b>3</b>';
        const themeButton = document.createElement('button');
        themeButton.id = 'btn-theme-toggle';
        themeButton.className = 'header-action theme-toggle';
        themeButton.setAttribute('aria-label', 'Cambiar modo');
        themeButton.innerHTML = '<i data-lucide="moon"></i>';

        const dateButton = document.createElement('button');
        dateButton.id = 'btn-date-control';
        dateButton.className = 'date-control';
        dateButton.style.width = '198px';
        dateButton.style.minWidth = '0';
        dateButton.style.flex = '0 0 198px';
        dateButton.style.boxSizing = 'border-box';
        dateButton.innerHTML = `<i data-lucide="calendar"></i><span>${new Intl.DateTimeFormat('es-PE', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date())}</span>`;

        headerActions.insertBefore(themeButton, notificationButton);
        headerActions.insertBefore(dateButton, themeButton);

        const branchSwitcher = document.querySelector('.branch-switcher');
        if (branchSwitcher) {
            const branchDivider = document.createElement('span');
            branchDivider.className = 'header-divider branch-divider';
            headerActions.insertBefore(branchDivider, themeButton);
            headerActions.insertBefore(branchSwitcher, themeButton);
            const existingDivider = headerActions.querySelector('.header-divider');
            const userProfile = headerActions.querySelector('#dropdown-user-profile');
            headerActions.append(branchSwitcher, branchDivider, dateButton, themeButton, notificationButton);
            if (existingDivider) headerActions.append(existingDivider);
            if (userProfile) headerActions.append(userProfile);
        }

        themeButton.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            themeButton.innerHTML = `<i data-lucide="${document.body.classList.contains('dark-mode') ? 'sun' : 'moon'}"></i>`;
            if (typeof lucide !== 'undefined') {
                lucide.createIcons({
                    attrs: {
                        'stroke-width': 1.8
                    }
                });
            }
        });

        if (typeof lucide !== 'undefined') {
            lucide.createIcons({
                attrs: {
                    'stroke-width': 1.8
                }
            });
        }
        const dateIcon = dateButton.querySelector('svg');
        if (dateIcon) {
            dateIcon.style.width = '25px';
            dateIcon.style.height = '25px';
            dateIcon.style.transform = 'scale(1.2)';
        }
    }

    const userBox = document.querySelector('.dash-user');
    if (userBox) {
        const userName = userBox.dataset.name || 'Usuario';
        const userEmail = userBox.dataset.email || '';
        const needsSetup = userBox.dataset.needsSetup === 'true';

        const dropdown = document.createElement('div');
        dropdown.id = 'menu-user-profile';
        dropdown.className = 'profile-dropdown';
        dropdown.innerHTML = `<div class="profile-dropdown-head"><strong>${userName}</strong><small>${userEmail}</small></div><a href="/Clinica_Saas/perfil"><i data-lucide="user-round"></i><span>Mi Perfil</span></a><a href="/Clinica_Saas/logout"><i data-lucide="log-out"></i><span>Cerrar Sesión</span></a>`;
        userBox.appendChild(dropdown);
        if (needsSetup) {
            const profileLink = dropdown.querySelector('a[href="/Clinica_Saas/perfil"]');
            if (profileLink) {
                profileLink.removeAttribute('href');
                profileLink.classList.add('profile-link-disabled');
                profileLink.setAttribute('aria-disabled', 'true');
                profileLink.tabIndex = -1;
            }
        }

        if (typeof lucide !== 'undefined') {
            lucide.createIcons({
                attrs: {
                    'stroke-width': 1.8
                }
            });
        }

        userBox.addEventListener('click', e => {

            userBox.classList.toggle('profile-open');
        });
    }

    if (welcome && !welcome.querySelector('.welcome-space-canvas')) {
        const canvas = document.createElement('canvas');
        canvas.className = 'welcome-space-canvas';
        welcome.append(canvas);
        const ctx = canvas.getContext('2d');
        const stars = [];

        const resize = () => {
            const d = window.devicePixelRatio || 1;
            canvas.width = welcome.clientWidth * d;
            canvas.height = welcome.clientHeight * d;
            canvas.style.width = welcome.clientWidth + 'px';
            canvas.style.height = welcome.clientHeight + 'px';
            ctx.setTransform(d, 0, 0, d, 0, 0);
        };

        const seed = () => {
            stars.length = 0;
            for (let i = 0; i < 42; i++) stars.push({
                x: Math.random() * welcome.clientWidth,
                y: Math.random() * welcome.clientHeight,
                r: Math.random() * 1.8 + .5,
                vx: (Math.random() - .5) * .22,
                vy: (Math.random() - .5) * .16,
                a: Math.random() * 6.28,
                s: Math.random() * 1.8 + .5
            });
        };

        const draw = () => {
            const w = welcome.clientWidth,
                h = welcome.clientHeight;
            ctx.clearRect(0, 0, w, h);
            for (const p of stars) {
                p.x += p.vx;
                p.y += p.vy;
                p.a += .025 * p.s;
                if (p.x < -5) p.x = w + 5;
                if (p.x > w + 5) p.x = -5;
                if (p.y < -5) p.y = h + 5;
                if (p.y > h + 5) p.y = -5;
                ctx.globalAlpha = .25 + .35 * (Math.sin(p.a) + 1) / 2;
                ctx.fillStyle = '#fff';
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.globalAlpha = 1;
            requestAnimationFrame(draw);
        };

        resize();
        seed();
        window.addEventListener('resize', () => {
            resize();
            seed();
        });
        draw();
    }

    document.addEventListener('click', (e) => {

        if (!e.target.closest('.dash-user')) {
            document.querySelector('.dash-user')?.classList.remove('profile-open');
        }
    });
    document.querySelector('.nav-hamburger')?.addEventListener('click', (e) => {
        e.stopPropagation();
        if (window.innerWidth <= 768) {
            document.body.classList.toggle('mobile-menu-open');
        } else {
            document.body.classList.toggle('sidebar-collapsed');
        }
    });


    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768 && document.body.classList.contains('mobile-menu-open')) {
            const sidebar = document.querySelector('.dash-sidebar');
            if (sidebar && !sidebar.contains(e.target)) {
                document.body.classList.remove('mobile-menu-open');
            }
        }
    });


    const logoutModal = document.getElementById('logout-modal');
    const logoutModalContent = document.getElementById('logout-modal-content');
    const btnCancelLogout = document.getElementById('btn-cancel-logout');

    if (logoutModal && logoutModalContent) {
        const openLogoutModal = (e) => {
            e.preventDefault();
            logoutModal.classList.remove('hidden');
            logoutModal.classList.add('flex');

            void logoutModal.offsetWidth;

            logoutModal.classList.remove('opacity-0');
            logoutModalContent.classList.remove('scale-95', 'opacity-0');
            logoutModalContent.classList.add('scale-100', 'opacity-100');
        };

        const closeLogoutModal = () => {
            logoutModal.classList.add('opacity-0');
            logoutModalContent.classList.remove('scale-100', 'opacity-100');
            logoutModalContent.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                logoutModal.classList.remove('flex');
                logoutModal.classList.add('hidden');
            }, 300);
        };

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            if (link) {
                const href = link.getAttribute('href');

                if (href && href.includes('logout') && !logoutModal.contains(link)) {
                    openLogoutModal(e);
                }
            }
        });

        if (btnCancelLogout) {
            btnCancelLogout.addEventListener('click', closeLogoutModal);
        }

        const btnConfirmLogout = document.getElementById('btn-confirm-logout');
        const logoutProgressOverlay = document.getElementById('logout-progress-overlay');
        const logoutProgressCard = document.getElementById('logout-progress-card');

        if (btnConfirmLogout && logoutProgressOverlay) {
            btnConfirmLogout.addEventListener('click', (e) => {
                e.preventDefault();


                closeLogoutModal();

                setTimeout(() => {

                    logoutProgressOverlay.style.display = 'flex';
                    void logoutProgressOverlay.offsetHeight;
                    logoutProgressOverlay.classList.add('is-visible');
                    let progress = 0;
                    const progressBar = document.getElementById('logout-progress-bar');
                    const progressText = document.getElementById('logout-progress-text');
                    const spinnerPath = document.getElementById('logout-spinner-path');
                    const statusSection = document.getElementById('logout-status-section');

                    const interval = setInterval(() => {
                        progress += 2;
                        if (progress > 100) progress = 100;

                        if (progressBar) progressBar.style.width = `${progress}%`;
                        if (progressText) progressText.textContent = `${progress}%`;
                        if (spinnerPath) {
                            const circumference = 289;
                            const filled = (progress / 100) * circumference;
                            spinnerPath.setAttribute('stroke-dasharray', `${filled} ${circumference}`);
                        }

                        if (progress > 2 && progressBar) {
                            progressBar.classList.add('is-moving');
                        }

                        if (progress === 100) {
                            clearInterval(interval);


                            if (statusSection) {
                                statusSection.classList.add('is-visible');
                            }

                            setTimeout(() => {
                                window.location.href = btnConfirmLogout.getAttribute('href');
                            }, 1000);
                        }
                    }, 25);
                }, 300);
            });
        }

        logoutModal.addEventListener('click', (e) => {
            if (e.target === logoutModal) {
                closeLogoutModal();
            }
        });
    }


    document.addEventListener('contextmenu', e => e.preventDefault());
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function () {
        window.history.pushState(null, "", window.location.href);
    };
});
