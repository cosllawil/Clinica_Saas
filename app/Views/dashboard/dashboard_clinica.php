<?php if ($userRole === 'TENANT' && count($clinicBranches) > 0 && empty($_SESSION['sede_elegida'])): ?>
    <div id="sucursales-container" style="padding-top: 1px; padding-bottom: 24px;">
        <?php if (empty($hideBranchOverview)): ?>
        <section id="main-dashboard-welcome" class="dash-welcome dash-welcome-custom">
            <div>
                <h1><?= $greeting ?>, <?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h1>
                <p>Administra las sucursales de tu clínica desde un solo lugar</p>
            </div>
            <div class="welcome-doctor" aria-hidden="true">
                <div class="welcome-health-icon">
                    <i data-lucide="heart-pulse"></i>
                </div>
                <img src="/Clinica_Saas/public/assets/img/doctor-dashboard.png" alt="Médico">
            </div>
        </section>
        <?php
        $totalSucursales = count($clinicBranches);
        $totalEmpleados = 0;
        $totalConsultorios = 0;
        $totalCitasHoy = 0;
        foreach ($clinicBranches as $branch) {
            $totalEmpleados += (int)($branch['usuarios'] ?? 0);
            $totalConsultorios += (int)($branch['consultorios'] ?? 0);
            $totalCitasHoy += (int)($branch['citas_hoy'] ?? 0);
        }
        ?>
        <section class="dash-stats branch-summary-stats">
            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-icon"><i data-lucide="building-2" aria-hidden="true"></i></span>
                </div>
                <small>Sucursales</small>
                <strong><?= number_format($totalSucursales) ?></strong>
                <p>Total registradas</p>
            </article>
            <article class="stat-card accent-teal">
                <div class="stat-top">
                    <span class="stat-icon"><i data-lucide="users-round" aria-hidden="true"></i></span>
                </div>
                <small>Empleados</small>
                <strong><?= number_format($totalEmpleados) ?></strong>
                <p>En todas las sucursales</p>
            </article>
            <article class="stat-card accent-violet">
                <div class="stat-top">
                    <span class="stat-icon"><i data-lucide="stethoscope" aria-hidden="true"></i></span>
                </div>
                <small>Consultorios</small>
                <strong><?= number_format($totalConsultorios) ?></strong>
                <p>En total</p>
            </article>
            <article class="stat-card accent-amber">
                <div class="stat-top">
                    <span class="stat-icon"><i data-lucide="calendar-days" aria-hidden="true"></i></span>
                </div>
                <small>Citas hoy</small>
                <strong><?= number_format($totalCitasHoy) ?></strong>
                <p>En todas las sucursales</p>
            </article>
        </section>
        <?php endif; ?>
        <?php if (empty($hideBranchOverview)): ?>
        <section class="clinic-branches-panel">
            <div class="clinic-branches-heading">
                <div>
                    <h2>Mis sucursales</h2>
                    <p>Selecciona la sede para visualizar y gestionar las historias clínicas de los pacientes.</p>
                </div>
                <i data-lucide="building-2"></i>
            </div>
            <div class="clinic-branches-grid">
                <?php
                foreach ($clinicBranches as $branch):
                    $isActiveBranch = !empty($_SESSION['sede_elegida']) && (int)$branch['id_sede'] === $currentBranchId;
                    $branchImageSource = $branch['foto_clinica'] ?? '';
                    $branchImage = !empty($branchImageSource) ? '/Clinica_Saas/' . ltrim(str_replace('/Clinica_Saas/', '', $branchImageSource), '/') : '/Clinica_Saas/public/assets/img/doctor-dashboard.png';
                ?>
                    <article
                        class="clinic-branch-card <?= $isActiveBranch ? 'active' : '' ?>"
                        <?= !empty($branch['principal']) ? 'style="border: 2px solid #2563eb;"' : '' ?>>
                        <div class="clinic-branch-photo">
                            <img
                                src="<?= htmlspecialchars($branchImage, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($branch['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php if (!empty($branch['principal'])): ?>
                                <span class="clinic-branch-primary-badge">★&nbsp; Sede Principal</span>
                            <?php endif; ?>
                            <?php if (!isset($branch['estado']) || $branch['estado'] == 1): ?>
                                <span class="clinic-branch-active-badge">
                                    <i data-lucide="check-circle-2"></i> Activa
                                </span>
                            <?php else: ?>
                                <span class="clinic-branch-inactive-badge">
                                    <i data-lucide="x-circle"></i> Inactiva
                                </span>
                            <?php endif; ?>
                        </div>
                        <h3><?= htmlspecialchars($branch['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p>
                            <i data-lucide="map-pin"></i>
                            <?= htmlspecialchars(!empty($branch['direccion']) ? $branch['direccion'] : 'Dirección no registrada', ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p>
                            <i data-lucide="phone"></i>
                            <?= htmlspecialchars(!empty($branch['telefono']) ? $branch['telefono'] : 'Teléfono no registrado', ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p>
                            <i data-lucide="mail"></i>
                            <?= htmlspecialchars(!empty($branch['correo']) ? $branch['correo'] : 'Correo no registrado', ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <div class="branch-stats">
                            <span>
                                <i data-lucide="stethoscope"></i>
                                <b><?= (int)$branch['consultorios'] ?></b>
                                <small>Consultorios</small>
                            </span>
                            <span>
                                <i data-lucide="users"></i>
                                <b><?= (int)$branch['usuarios'] ?></b>
                                <small>Usuarios</small>
                            </span>
                            <span>
                                <i data-lucide="calendar-days"></i>
                                <b><?= (int)($branch['citas_hoy'] ?? 0) ?></b>
                                <small>Citas hoy</small>
                            </span>
                        </div>
                        <button type="button" data-branch-id="<?= (int)$branch['id_sede'] ?>">
                            <?= $isActiveBranch ? 'Sede activa' : 'Ingresar a esta sede <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>' ?>
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
    <?php
    if (empty($_SESSION['sede_elegida'])):
        return;
    endif;
    ?>
<?php endif; ?>
<?php if (!isset($hideWelcomeBanner) || !$hideWelcomeBanner): ?>
    <section id="main-dashboard-welcome" class="dash-welcome dash-welcome-custom">
        <div>
            <h1><?= $greeting ?>, <?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="welcome-doctor" aria-hidden="true">
            <div class="welcome-health-icon">
                <i data-lucide="heart-pulse"></i>
            </div>
            <img src="/Clinica_Saas/public/assets/img/doctor-dashboard.png" alt="Médico">
        </div>
    </section>
<?php endif; ?>
<?php if (isset($showTrialBanner) && $showTrialBanner): ?>
    <?php
    $isWarning = isset($bannerType) && $bannerType === 'expired';
    $bannerClasses = $isWarning
        ? 'bg-gradient-to-br from-red-600 to-red-800'
        : 'bg-gradient-to-br from-[#1a71c2] to-[#145a9e]';
    ?>
    <section class="trial-banner <?= $bannerClasses ?> <?= $isWarning ? 'trial-banner-warning' : '' ?>">
        <div class="trial-banner-content">
            <div class="trial-banner-icon <?= $isWarning ? 'text-red' : 'text-blue' ?>">
                <i data-lucide="<?= $isWarning ? 'alert-triangle' : 'gift' ?>"></i>
            </div>
            <div class="trial-banner-text-container">
                <h3>
                    <?php if (isset($bannerType) && $bannerType === 'expired'): ?>
                        Suscripción vencida (Modo solo lectura)
                    <?php elseif (isset($bannerType) && $bannerType === 'expiring'): ?>
                        Tu suscripción está por vencer
                    <?php else: ?>
                        Tu prueba gratuita está activa
                    <?php endif; ?>
                </h3>
                <p>
                    <?php if (isset($bannerType) && $bannerType === 'expired'): ?>
                        Tienes <strong><?= $daysExpired ?? 0 ?> <?= (($daysExpired ?? 0) === 1) ? 'día' : 'días' ?> de atraso</strong>. Por favor, regulariza tu pago pronto para evitar la suspensión total.
                    <?php elseif (isset($bannerType) && $bannerType === 'expiring'): ?>
                        <?= ($trialDaysLeft === 1) ? 'Te queda' : 'Te quedan' ?> <strong><?= $trialDaysLeft ?> <?= ($trialDaysLeft === 1) ? 'día' : 'días' ?></strong> antes de que tu plan expire. Por favor, renueva tu suscripción.
                    <?php else: ?>
                        Tienes <strong><?= $trialDaysLeft ?> <?= ($trialDaysLeft === 1) ? 'día' : 'días' ?></strong> para descubrir todo lo que CliniSaaS puede hacer por tu clínica.
                    <?php endif; ?>
                </p>
            </div>
        </div>
        <div class="trial-banner-info">
            <div class="trial-banner-days">
                <div class="trial-banner-days-text">
                    <div class="trial-banner-days-value">
                        <?= (isset($bannerType) && $bannerType === 'expired') ? ($daysExpired ?? 0) : $trialDaysLeft ?>
                    </div>
                    <span class="trial-banner-days-label">
                        <?php
                        if (isset($bannerType) && $bannerType === 'expired') {
                            echo (($daysExpired ?? 0) === 1) ? 'día atrasado' : 'días atrasados';
                        } else {
                            echo ($trialDaysLeft === 1) ? 'día restante' : 'días restantes';
                        }
                        ?>
                    </span>
                </div>
                <div class="trial-banner-progress-bg">
                    <div
                        class="trial-banner-progress-fill"
                        style="width: <?= min(100, max(0, ($trialDaysLeft / 15) * 100)) ?>%;"></div>
                </div>
            </div>
            <div class="trial-banner-actions">
                <a href="/Clinica_Saas/mis-planes" class="trial-banner-btn-primary">
                    <i data-lucide="credit-card"></i>
                    Ver planes
                </a>
                <a href="#" class="trial-banner-btn-secondary">
                    <i data-lucide="info"></i>
                    Más información
                </a>
            </div>
        </div>
        <div class="trial-banner-image-wrapper">
            <img src="/Clinica_Saas/public/assets/img/trial_calendar_3d_v2.png" alt="Calendario" class="trial-banner-image">
        </div>
        <div class="trial-banner-decor-1"></div>
        <div class="trial-banner-decor-2"></div>
    </section>
<?php endif; ?>
<section class="dash-stats" style="margin-bottom: 16px !important;">
    <article class="stat-card stat-card-blue">
        <div class="stat-top">
            <span class="stat-icon stat-icon-blue">◷</span>
        </div>
        <small>Citas de Hoy</small>
        <strong><?= number_format($citas_hoy ?? 0) ?></strong>
        <p style="color: #3b82f6; font-weight: 500;"><?= number_format($citas_pendientes ?? 0) ?> pendientes</p>
    </article>
    <article class="stat-card stat-card-green">
        <div class="stat-top">
            <span class="stat-icon stat-icon-green">☑</span>
        </div>
        <small>Pacientes Atendidos</small>
        <strong><?= number_format($pacientes_atendidos_hoy ?? 0) ?></strong>
        <p style="color: #10b981; font-weight: 500;">Hoy</p>
    </article>
    <article class="stat-card stat-card-purple">
        <div class="stat-top">
            <span class="stat-icon stat-icon-purple">♙</span>
        </div>
        <small>Pacientes Nuevos</small>
        <strong><?= number_format($pacientes_nuevos_mes ?? 0) ?></strong>
        <p style="color: #8b5cf6; font-weight: 500;">Este mes</p>
    </article>
    <article class="stat-card stat-card-purple stat-card-cancelled">
        <div class="stat-top">
            <span class="stat-icon stat-icon-purple"><svg width="78" height="78" viewBox="0 0 78 78" fill="none" aria-hidden="true"><circle cx="29" cy="24" r="11" stroke="currentColor" stroke-width="5"></circle><path d="M9 62c2-13 9-20 20-20s18 7 20 20" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path><path d="m52 43 17 17m0-17L52 60" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path></svg></span>
        </div>
        <small>Pacientes cancelados</small>
        <strong><?= number_format($pacientes_cancelados_hoy ?? 0) ?></strong>
        <p style="color: #c4b5fd; font-weight: 500;">Hoy</p>
    </article>
    <?php if (false): ?><article class="stat-card stat-card-amber">
        <div class="stat-top">
            <span class="stat-icon stat-icon-yellow">$</span>
        </div>
        <small>Ingresos del Día</small>
        <strong>S/ <?= number_format((float)($ingresos_dia ?? 0), 2) ?></strong>
        <p style="color: <?= ($trend_class ?? 'green') === 'green' ? '#10b981' : '#ef4444' ?>; font-weight: 500;">
            <?= htmlspecialchars($trend_ingresos ?? '+0.0%', ENT_QUOTES, 'UTF-8') ?> vs. ayer
        </p>
    </article><?php endif; ?>
</section>
<section class="dash-stats finance-stats" style="margin-bottom: 16px !important;">
    <article class="stat-card stat-card-amber">
        <div class="stat-top"><span class="stat-icon stat-icon-yellow">$</span></div>
        <small>Ingresos del Día</small>
        <strong>S/ <?= number_format((float)($ingresos_dia ?? 0), 2) ?></strong>
        <p style="color: <?= ($trend_class ?? 'green') === 'green' ? '#10b981' : '#ef4444' ?>; font-weight: 500;">
            <?= htmlspecialchars($trend_ingresos ?? '+0.0%', ENT_QUOTES, 'UTF-8') ?> vs. ayer
        </p>
    </article>
    <?php if (false): ?><article class="stat-card stat-card-finance-green">
        <div class="stat-top"><span class="stat-icon">$</span></div>
        <small>Total ingresos <?= ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'][(int)date('n') - 1] ?></small>
        <strong>S/ <?= number_format((float)($ingresos_dia ?? 0), 2) ?></strong>
        <p>Recaudación del mes</p>
    </article><?php endif; ?>
    <article class="stat-card stat-card-finance-blue">
        <div class="stat-top"><span class="stat-icon">$</span></div>
        <small>Total ingresos <?= ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'][(int)date('n') - 1] ?></small>
        <strong>S/ <?= number_format((float)($ingresos_mes ?? 0), 2) ?></strong>
        <p>Recaudación mensual</p>
    </article>
    <article class="stat-card stat-card-finance-dark">
        <div class="stat-top"><span class="stat-icon">$</span></div>
        <small>Total ingresos año <?= date('Y') ?></small>
        <strong>S/ <?= number_format((float)($ingresos_anio ?? 0), 2) ?></strong>
        <p>Acumulado del ejercicio <?= date('Y') ?></p>
    </article>
</section>
<section class="dash-grid-main" style="margin-bottom: 16px !important;">
    <article class="dash-panel chart-panel">
        <div class="panel-heading">
            <div>
                <span class="panel-kicker">RENDIMIENTO</span>
                <h2>Resumen de atenciones por día</h2>
            </div>
            <div class="dashboard-range-select">
                <input type="hidden" id="select-chart-range" value="Últimos 7 días">
                <button type="button" id="select-chart-range-button" class="dashboard-range-button" aria-haspopup="listbox" aria-expanded="false">
                    <span>Últimos 7 días</span>
                    <span class="dashboard-range-chevron" aria-hidden="true"></span>
                </button>
                <div id="select-chart-range-menu" class="dashboard-range-menu" role="listbox" hidden>
                    <button type="button" role="option" data-value="Últimos 7 días" aria-selected="true">Últimos 7 días</button>
                    <button type="button" role="option" data-value="Último mes" aria-selected="false">Último mes</button>
                </div>
            </div>
        </div>
        <div class="chart-summary">
            <strong id="atenciones-hoy-val"><?= number_format($pacientes_atendidos_hoy ?? 0) ?></strong>
            <span>atenciones hoy <b id="atenciones-tendencia" style="color: #10b981;">0%</b></span>
        </div>
        <div style="position: relative; height: 180px; width: 100%; margin-top: 20px;">
            <canvas id="atencionesChart"></canvas>
        </div>
    </article>
    <article class="dash-panel schedule-panel">
        <div class="panel-heading" style="margin-bottom: 16px;">
            <div>
                <span class="panel-kicker">AGENDA</span>
                <h2>Agenda del día</h2>
            </div>
        </div>
        <div id="appointments-list">
            <?php if (!empty($proximas_citas)): ?>
                <?php
                foreach ($proximas_citas as $i => $cita):
                    $time = new DateTime($cita['hora_cita']);
                    $colors = ['blue', 'teal', 'violet', 'amber', 'red'];
                    $color = $colors[$i % count($colors)];
                    $iniciales = strtoupper(substr($cita['nombres'], 0, 1) . substr($cita['apellido_paterno'], 0, 1));
                    $nombreCompleto = trim($cita['nombres'] . ' ' . $cita['apellido_paterno'] . ' ' . $cita['apellido_materno']);
                    $motivo = ($i % 2 === 0) ? 'Consulta General' : 'Control / Seguimiento';
                ?>
                    <div
                        class="appointment"
                        data-page="<?= floor($i / 4) + 1 ?>"
                        style="<?= $i >= 4 ? 'display: none;' : '' ?>">
                        <span class="time"><?= $time->format('H:i') ?></span>
                        <div>
                            <strong><?= htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8') ?></strong>
                            <p style="font-size: 12px; color: #64748b; margin: 0; margin-top: 2px;">
                                <?= $motivo ?>
                            </p>
                        </div>
                        <span
                            class="appointment-status-badge"
                            style="<?= strtolower($cita['estado']) === 'pendiente' ? 'background-color: #fff7df; color: #d97706;' : 'background-color: #eef5ff; color: #3578e5;' ?>">
                            <?= $cita['estado'] ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 20px; text-align: center;">
                    <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 12px;">
                        <ellipse cx="12" cy="22" rx="9" ry="1.5" class="empty-state-ellipse" />
                        <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" class="empty-state-folder-back" />
                        <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" class="empty-state-folder-front" stroke-width="1" />
                    </svg>
                    <span class="empty-state-text" style="font-size: 14px; font-weight: 500;">No hay médicos con citas este mes</span>
                </div>
            <?php endif; ?>
        </div>
        <?php if (!empty($proximas_citas) && count($proximas_citas) > 4): ?>
            <div
                style="display: flex; justify-content: flex-end; align-items: center; gap: 6px; margin-top: 14px; padding-top: 14px;">
                <button
                    id="btn-prev-page"
                    onclick="changePage(-1)"
                    style="display: flex; justify-content: center; align-items: center; gap: 4px; height: 28px; padding: 0 12px; box-sizing: border-box; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; color: #94a3b8; font-size: 12px; font-weight: 500; cursor: not-allowed;"
                    disabled>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Anterior
                </button>
                <div
                    id="current-page-display"
                    style="display: flex; justify-content: center; align-items: center; width: 28px; height: 28px; box-sizing: border-box; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; font-weight: 500; color: #475569;">
                    1
                </div>
                <button
                    id="btn-next-page"
                    onclick="changePage(1)"
                    style="display: flex; justify-content: center; align-items: center; gap: 4px; height: 28px; padding: 0 12px; box-sizing: border-box; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; color: #334155; font-size: 12px; font-weight: 500; cursor: pointer;">
                    Siguiente
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        <?php endif; ?>
        <div style="margin-top: 20px; text-align: center;">
            <?php if (!empty($proximas_citas)): ?>
                <button
                    class="outline-button notificaciones-btn"
                    style="border-color:#1e3a8a; color:#1e3a8a; cursor: pointer;">
                    Ver agenda
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </button>
            <?php else: ?>
                <button
                    class="outline-button notificaciones-btn"
                    style="border-color:#cbd5e1; color:#94a3b8; cursor: not-allowed; opacity: 0.6;"
                    disabled>
                    Ver agenda
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </button>
            <?php endif; ?>
        </div>
    </article>
</section>
<section class="dash-grid-bottom" style="margin-bottom: 16px !important;">
    <article class="dash-panel consultorios-panel" style="padding: 24px;">
        <div class="panel-heading" style="margin-bottom: 24px; align-items: center;">
            <h2 class="panel-title-custom" style="font-size: 16px; font-weight: 500; margin: 0;">Pacientes por consultorio</h2>
            <div class="dashboard-range-select">
                <input type="hidden" id="select-consultorios-range" value="Hoy">
                <button type="button" id="select-consultorios-range-button" class="dashboard-range-button" aria-haspopup="listbox" aria-expanded="false">
                    <span>Hoy</span><span class="dashboard-range-chevron" aria-hidden="true"></span>
                </button>
                <div id="select-consultorios-range-menu" class="dashboard-range-menu" role="listbox" hidden>
                    <button type="button" role="option" data-value="Hoy" aria-selected="true">Hoy</button>
                    <button type="button" role="option" data-value="Ayer" aria-selected="false">Ayer</button>
                    <button type="button" role="option" data-value="Esta semana" aria-selected="false">Esta semana</button>
                </div>
            </div>
        </div>
        <div
            id="consultorios-list-container"
            class="consultorios-list"
            style="display: flex; flex-direction: column; gap: 18px; max-height: 215px; overflow-y: auto; padding-right: 14px; margin-right: -6px;">
            <div style="display: flex; justify-content: center; padding: 20px;">
                <span style="color: #64748b; font-size: 13px;">Cargando...</span>
            </div>
        </div>
    </article>
    <article
        class="dash-panel notifications-panel"
        style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
        <div class="panel-heading" style="padding: 20px 24px 16px 24px; border-bottom: 1px solid transparent;">
            <h2 class="panel-title-custom" style="font-size: 16px; font-weight: 500; margin: 0;">Notificaciones y Tareas</h2>
        </div>
        <div
            id="dynamic-notifications"
            class="notifications-list"
            style="display: flex; flex-direction: column; flex: 1; max-height: 295px; overflow-y: auto; padding-right: 4px;">
            <div style="padding: 20px; text-align: center; color: #64748b; font-size: 13px;">Cargando notificaciones...</div>
        </div>
        <div style="padding: 16px; text-align: center; margin-top: auto;">
            <button class="outline-button notificaciones-btn" id="btn-ver-todas-notificaciones">
                Ver todas las notificaciones
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </button>
        </div>
    </article>
</section>
<section style="margin-bottom: 24px;">
    <article class="dash-panel" style="padding: 0; display: flex; flex-direction: column; overflow: hidden;">
        <div class="panel-heading" style="padding: 20px 24px 16px 24px;">
            <div>
                <h2 class="panel-title-custom" style="font-size: 16px; font-weight: 500; margin: 0;">Últimos pacientes atendidos</h2>
                <?php
                $meses = [
                    'enero',
                    'febrero',
                    'marzo',
                    'abril',
                    'mayo',
                    'junio',
                    'julio',
                    'agosto',
                    'septiembre',
                    'octubre',
                    'noviembre',
                    'diciembre',
                ];
                $fecha_lima = new DateTimeImmutable('now', new DateTimeZone('America/Lima'));
                $fecha_hoy_texto = "Hoy " . $fecha_lima->format('j') . " de "
                    . $meses[(int) $fecha_lima->format('n') - 1] . " del "
                    . $fecha_lima->format('Y');
                ?>
                <p class="table-text-muted" style="margin: 4px 0 0 0; font-size: 13px;">
                    <?= $fecha_hoy_texto ?>
                </p>
            </div>
        </div>
        <div class="recent-patients-table-container" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr class="table-header-row">
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase;">Paciente</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase;">Edad</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase;">Servicio</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase;">Diagnóstico / Motivo</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase;">Médico</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase; text-align: right;">Hora</th>
                    </tr>
                </thead>
                <tbody id="pacientes-list">
                    <?php if (!empty($ultimos_pacientes)): ?>
                        <?php
                        foreach ($ultimos_pacientes as $i => $pac):
                            $nombreCompleto = trim($pac['nombres'] . ' ' . $pac['apellido_paterno'] . ' ' . $pac['apellido_materno']);
                            $medico = 'Dr(a). ' . trim($pac['medico_nombres'] . ' ' . $pac['medico_apellidos']);
                            $edad = '-';
                            if (!empty($pac['fecha_nacimiento'])) {
                                $nacimiento = new DateTime($pac['fecha_nacimiento']);
                                $hoy = new DateTime();
                                $edad = $hoy->diff($nacimiento)->y . ' años';
                            }
                            $hora = new DateTime($pac['hora_cita']);
                            $page = floor($i / 6) + 1;
                        ?>
                            <tr
                                class="table-row-item paciente-item"
                                data-page="<?= $page ?>"
                                style="<?= $i >= 6 ? 'display: none;' : '' ?>">
                                <td class="panel-title-custom" style="padding: 14px 24px; font-weight: 500;">
                                    <?= htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="table-text-muted" style="padding: 14px 24px;">
                                    <?= $edad ?>
                                </td>
                                <td class="table-text-muted" style="padding: 14px 24px;">
                                    <?= htmlspecialchars($pac['servicio_nombre'] ?? 'Consulta General', ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="table-text-muted" style="padding: 14px 24px;">
                                    <?= htmlspecialchars($pac['observacion'] ?? 'Control rutinario', ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="table-text-muted" style="padding: 14px 24px;">
                                    <?= htmlspecialchars($medico, ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="table-text-muted" style="padding: 14px 24px; text-align: right;">
                                    <?= $hora->format('h:i A') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="padding: 25px 20px; text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 12px;">
                                        <ellipse cx="12" cy="22" rx="9" ry="1.5" class="empty-state-ellipse" />
                                        <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" class="empty-state-folder-back" />
                                        <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" class="empty-state-folder-front" stroke-width="1" />
                                    </svg>
                                    <span class="empty-state-text" style="font-size: 14px; font-weight: 500;">No hay pacientes atendidos recientemente</span>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="table-footer-pagination" style="display: flex; align-items: center; justify-content: space-between; padding: 16px 24px;">
                <div id="pacientes-display-text" style="font-size: 13px; font-weight: 500;">Mostrando <?= empty($ultimos_pacientes) ? '0' : '1' ?> a <?= min(count($ultimos_pacientes ?? []), 6) ?> de <?= count($ultimos_pacientes ?? []) ?></div>
                <div style="display: flex; gap: 6px; align-items: center;">
                    <button id="btn-prev-pacientes" class="dash-table-btn" style="display: flex; justify-content: center; align-items: center; gap: 4px; height: 28px; padding: 0 12px; box-sizing: border-box; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: not-allowed;" disabled>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg> Anterior
                    </button>
                    <div id="pacientes-page-display" class="dash-table-btn" style="display: flex; justify-content: center; align-items: center; width: 28px; height: 28px; box-sizing: border-box; border-radius: 6px; font-size: 12px; font-weight: 500;">
                        1
                    </div>
                    <button id="btn-next-pacientes" class="dash-table-btn" style="display: flex; justify-content: center; align-items: center; gap: 4px; height: 28px; padding: 0 12px; box-sizing: border-box; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: not-allowed;" disabled>
                        Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </article>
</section>
<div id="dashboard-clinica-data" style="display:none;" data-total-pages-citas="<?= ceil(count($proximas_citas ?? []) / 4) ?: 1 ?>" data-total-pacientes="<?= count($ultimos_pacientes ?? []) ?: 0 ?>"></div>
<script src="/Clinica_Saas/public/assets/js/dashboard_clinica.js?v=<?= assetVersion('public/assets/js/dashboard_clinica.js') ?>"></script>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/dashboard_clinica.css?v=<?= assetVersion('public/assets/css/dashboard_clinica.css') ?>">
