<?php if (!isset($hideWelcomeBanner) || !$hideWelcomeBanner): ?>
    <section id="main-dashboard-welcome" class="dash-welcome dash-welcome-custom">
        <div>
            <h1><?= $greeting ?>, <?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Resumen general de tu plataforma CliniSaaS.</p>
        </div>
        <div class="welcome-doctor" aria-hidden="true">
            <div class="welcome-health-icon" style="background:#1e3a8a;"><i data-lucide="building-2"></i></div><img src="/Clinica_Saas/public/assets/img/doctor-dashboard.png" alt="SaaS Admin">
        </div>
    </section>
<?php endif; ?>

<section class="dash-stats" style="margin-bottom: 16px !important;">
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">💰</span><span class="stat-trend">↑ 5.2%</span></div><small>MRR Estimado</small><strong>S/ <?= number_format($mrr_estimado ?? 0, 2) ?></strong>
        <p>Proyección mensual de planes</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">🏥</span><span class="stat-trend">↑ 2</span></div><small>Clínicas Activas</small><strong><?= number_format($total_clinicas ?? 0) ?></strong>
        <p>Total de clínicas registradas</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">🚀</span><span class="stat-trend">↑ 12</span></div><small>Nuevos Registros</small><strong><?= number_format($nuevos_registros ?? 0) ?></strong>
        <p>Clínicas nuevas este mes</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">⚠️</span><span class="stat-trend neutral"><?= $tasa_abandono ?? '0' ?>%</span></div><small>Tasa de Abandono</small><strong><?= $tasa_abandono ?? '0' ?>%</strong>
        <p>Churn rate general</p>
    </article>
</section>

<section class="dash-grid-main" style="margin-bottom: 16px !important;">
    <article class="dash-panel chart-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">CRECIMIENTO</span>
                <h2>Ingresos Mensuales</h2>
            </div><select id="select-chart-range">
                <option>Últimos 6 meses</option>
                <option>Este año</option>
            </select>
        </div>
        <div class="chart-summary"><strong>S/ 84,200</strong><span>ingresos acumulados <b>↑ 15.4%</b></span></div>
        <div class="fake-chart">
            <div class="chart-y"><span>20k</span><span>15k</span><span>10k</span><span>5k</span><span>0</span></div>
            <div class="chart-area">
                <div class="chart-lines"></div><svg viewBox="0 0 600 170" preserveAspectRatio="none" aria-label="Gráfico de Ingresos">
                    <defs>
                        <linearGradient id="area-saas" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#8b5cf6" stop-opacity=".25" />
                            <stop offset="1" stop-color="#8b5cf6" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M0,135 C45,110 58,120 92,95 S145,105 182,75 S240,90 275,60 S330,70 365,40 S420,55 455,25 S510,40 550,15 S580,20 600,5 L600,170 L0,170Z" fill="url(#area-saas)" />
                    <path d="M0,135 C45,110 58,120 92,95 S145,105 182,75 S240,90 275,60 S330,70 365,40 S420,55 455,25 S510,40 550,15 S580,20 600,5" fill="none" stroke="#8b5cf6" stroke-width="3" />
                </svg>
                <div class="chart-months"><span>Mar</span><span>Abr</span><span>May</span><span>Jun</span><span>Jul</span><span>Ago</span></div>
            </div>
        </div>
    </article>
    <article class="dash-panel schedule-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">SUSCRIPCIONES</span>
                <h2>Próximas a Vencer</h2>
            </div><a class="panel-link" href="#">Ver todas →</a>
        </div>
        
        <?php if (!empty($clinicas_por_vencer)): ?>
            <?php foreach ($clinicas_por_vencer as $i => $cv): ?>
                <?php
                    $colors = ['red', 'amber', 'teal', 'blue', 'violet'];
                    $color = $colors[$i % count($colors)];
                    $fechaFinStr = $cv['ends_at'] ?: $cv['trial_ends_at'];
                    $fechaFin = $fechaFinStr ? new DateTime($fechaFinStr) : null;
                    $hoy = new DateTime();
                    
                    $dias = 0;
                    $textoDias = '';
                    if ($fechaFin) {
                        $interval = $hoy->diff($fechaFin);
                        $dias = $interval->invert ? -$interval->days : $interval->days;
                        
                        if ($dias < 0) {
                            $textoDias = "<span style='color:red'>Venció<br><small>hace " . abs($dias) . "d</small></span>";
                            $color = 'red';
                        } elseif ($dias == 0) {
                            $textoDias = "Vence<br><small>HOY</small>";
                            $color = 'red';
                        } else {
                            $textoDias = "En $dias<br><small>DÍAS</small>";
                        }
                    } else {
                        $textoDias = "Sin<br><small>FECHA</small>";
                    }
                    
                    $iniciales = strtoupper(substr(str_replace(['Clinica', 'Clínica', 'Centro'], '', $cv['nombre_comercial']), 0, 2));
                    if (empty(trim($iniciales))) $iniciales = "CL";
                ?>
                <div class="appointment">
                    <span class="time"><?= $textoDias ?></span>
                    <span class="appt-line <?= $color ?>"></span>
                    <span class="patient-avatar" style="background-color: var(--<?= $color ?>-light); color: var(--<?= $color ?>-600); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; width: 40px; height: 40px;"><?= $iniciales ?></span>
                    <div>
                        <strong><?= htmlspecialchars($cv['nombre_comercial'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <small>Estado: <?= $cv['estado'] ?></small>
                    </div>
                    <?php if ($dias <= 2): ?>
                        <span class="more" style="color:#ef4444; font-weight:bold;">¡Avisar!</span>
                    <?php else: ?>
                        <span class="more">Revisar</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align:center; padding: 20px; color:#64748b;">No hay suscripciones activas registradas.</div>
        <?php endif; ?>
        
        <button class="outline-button" style="border-color:#1e3a8a; color:#1e3a8a;">+ Ver historial de pagos</button>
    </article>
</section>
<section class="dash-grid-bottom" style="margin-bottom: 16px !important;">
    <article class="dash-panel activity-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">MONITOREO GLOBAL</span>
                <h2>Actividad de Clínicas</h2>
            </div><a class="panel-link" href="#">Ver todo →</a>
        </div>
        <div class="activity"><span class="activity-dot green">✓</span>
            <div><strong>Pago Recibido</strong>
                <p>Clínica San Juan renovó su Plan Premium</p>
            </div><time>Hace 2 horas</time>
        </div>
        <div class="activity"><span class="activity-dot blue">+</span>
            <div><strong>Nueva Clínica Registrada</strong>
                <p>Centro Pediátrico Los Andes inició Trial</p>
            </div><time>Hace 5 horas</time>
        </div>
        <div class="activity"><span class="activity-dot red">⚠️</span>
            <div><strong>Alerta de Uso de API</strong>
                <p>Consultas a RENIEC al 90% del límite mensual</p>
            </div><time>Hace 1 día</time>
        </div>
    </article>
    <article class="dash-panel quick-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">CONTROL MAESTRO</span>
                <h2>Acciones Administrativas</h2>
            </div>
        </div>
        <div class="quick-grid">
            <a href="#"><span class="quick-icon blue-bg"><i data-lucide="building"></i></span><span>Gestionar Clínicas</span><b>→</b></a>
            <a href="#"><span class="quick-icon teal-bg"><i data-lucide="receipt"></i></span><span>Facturación SaaS</span><b>→</b></a>
            <a href="#"><span class="quick-icon amber-bg"><i data-lucide="megaphone"></i></span><span>Aviso Global</span><b>→</b></a>
            <a href="#"><span class="quick-icon red-bg" style="background:#fef2f2; color:#dc2626;"><i data-lucide="shield-alert"></i></span><span>Suspender Servicio</span><b>→</b></a>
        </div>
    </article>
</section>
