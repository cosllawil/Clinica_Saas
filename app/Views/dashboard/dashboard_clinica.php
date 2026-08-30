<?php if (!isset($hideWelcomeBanner) || !$hideWelcomeBanner): ?>
    <section id="main-dashboard-welcome" class="dash-welcome dash-welcome-custom">
        <div>
            <h1><?= $greeting ?>, <?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="welcome-doctor" aria-hidden="true">
            <div class="welcome-health-icon"><i data-lucide="heart-pulse"></i></div><img src="/Clinica_Saas/public/assets/img/doctor-dashboard.png" alt="Médico">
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
                        Tienes <strong><?= $daysExpired ?? 0 ?> días de atraso</strong>. Por favor, regulariza tu pago pronto para evitar la suspensión total.
                    <?php elseif (isset($bannerType) && $bannerType === 'expiring'): ?>
                        Te quedan <strong><?= $trialDaysLeft ?> días</strong> antes de que tu plan expire. Por favor, renueva tu suscripción.
                    <?php else: ?>
                        Tienes <strong><?= $trialDaysLeft ?> días</strong> para descubrir todo lo que CliniSaaS puede hacer por tu clínica.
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
                        <?= (isset($bannerType) && $bannerType === 'expired') ? 'días atrasados' : 'días restantes' ?>
                    </span>
                </div>
                <div class="trial-banner-progress-bg">
                    <div class="trial-banner-progress-fill" style="width: <?= min(100, max(0, ($trialDaysLeft / 15) * 100)) ?>%;"></div>
                </div>
            </div>

            <div class="trial-banner-actions">
                <a href="/Clinica_Saas/planes" class="trial-banner-btn-primary">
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

        <!-- Elementos decorativos de fondo 3D -->
        <div class="trial-banner-decor-1"></div>
        <div class="trial-banner-decor-2"></div>
    </section>
<?php endif; ?>

<section class="dash-stats" style="margin-bottom: 16px !important;">
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">♙</span><span class="stat-trend">↑ 12.5%</span></div><small>Pacientes registrados</small><strong><?= number_format($total_pacientes ?? 0) ?></strong>
        <p>Total en base de datos</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">◷</span><span class="stat-trend">↑ 8.2%</span></div><small>Citas este mes</small><strong><?= number_format($citas_mes ?? 0) ?></strong>
        <p>Citas programadas del mes actual</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">◉</span><span class="stat-trend">↑ 4.8%</span></div><small>Ingresos del mes</small><strong>S/ <?= number_format((float)($ingresos_mes ?? 0), 2) ?></strong>
        <p>Total facturado en el mes</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">★</span><span class="stat-trend neutral">98.2%</span></div><small>Satisfacción</small><strong>4.9/5</strong>
        <p>Basado en opiniones (Aproximado)</p>
    </article>
</section>

<section class="dash-grid-main" style="margin-bottom: 16px !important;">
    <article class="dash-panel chart-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">RENDIMIENTO</span>
                <h2>Resumen de citas</h2>
            </div><select id="select-chart-range">
                <option>Últimos 6 meses</option>
                <option>Este año</option>
            </select>
        </div>
        <div class="chart-summary"><strong><?= number_format($citas_mes ?? 0) ?></strong><span>citas atendidas <b>↑ 18.4%</b></span></div>
        <div class="fake-chart">
            <div class="chart-y"><span>400</span><span>300</span><span>200</span><span>100</span><span>0</span></div>
            <div class="chart-area">
                <div class="chart-lines"></div><svg viewBox="0 0 600 170" preserveAspectRatio="none" aria-label="Gráfico de citas">
                    <defs>
                        <linearGradient id="area" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#3b82f6" stop-opacity=".25" />
                            <stop offset="1" stop-color="#3b82f6" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M0,135 C45,120 58,130 92,105 S145,120 182,82 S240,102 275,70 S330,80 365,48 S420,72 455,34 S510,58 550,22 S580,30 600,10 L600,170 L0,170Z" fill="url(#area)" />
                    <path d="M0,135 C45,120 58,130 92,105 S145,120 182,82 S240,102 275,70 S330,80 365,48 S420,72 455,34 S510,58 550,22 S580,30 600,10" fill="none" stroke="#3b82f6" stroke-width="3" />
                </svg>
                <div class="chart-months"><span>Mar</span><span>Abr</span><span>May</span><span>Jun</span><span>Jul</span><span>Ago</span></div>
            </div>
        </div>
    </article>
    <article class="dash-panel schedule-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">AGENDA</span>
                <h2>Próximas citas de hoy</h2>
            </div><a class="panel-link" href="#">Ver agenda →</a>
        </div>
        
        <?php if (!empty($proximas_citas)): ?>
            <?php foreach ($proximas_citas as $i => $cita): ?>
                <?php
                    $time = new DateTime($cita['hora_cita']);
                    $colors = ['blue', 'teal', 'violet', 'amber', 'red'];
                    $color = $colors[$i % count($colors)];
                    $iniciales = strtoupper(substr($cita['nombres'], 0, 1) . substr($cita['apellido_paterno'], 0, 1));
                    $nombreCompleto = trim($cita['nombres'] . ' ' . $cita['apellido_paterno'] . ' ' . $cita['apellido_materno']);
                ?>
                <div class="appointment">
                    <span class="time"><?= $time->format('h:i') ?> <small><?= $time->format('A') ?></small></span>
                    <span class="appt-line <?= $color ?>"></span>
                    <span class="patient-avatar" style="background-color: var(--<?= $color ?>-light); color: var(--<?= $color ?>-600); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; width: 40px; height: 40px;"><?= $iniciales ?></span>
                    <div>
                        <strong><?= htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8') ?></strong>
                        <small><?= $cita['estado'] ?></small>
                    </div>
                    <span class="more">•••</span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align:center; padding: 20px; color:#64748b;">No hay próximas citas programadas para hoy.</div>
        <?php endif; ?>
        
        <button id="btn-schedule-appointment" class="outline-button" <?= (isset($isExpired) && $isExpired) ? 'disabled style="opacity:0.5; cursor:not-allowed;" title="Renueva tu suscripción para agendar citas"' : '' ?>>+ Agendar nueva cita</button>
    </article>
</section>
<section class="dash-grid-bottom" style="margin-bottom: 16px !important;">
    <article class="dash-panel activity-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">ACTIVIDAD RECIENTE</span>
                <h2>Últimas actualizaciones</h2>
            </div><a class="panel-link" href="#">Ver todo →</a>
        </div>
        <div class="activity"><span class="activity-dot green">✓</span>
            <div><strong>Nueva cita confirmada</strong>
                <p>María Rodríguez · Consulta general</p>
            </div><time>Hace 12 min</time>
        </div>
        <div class="activity"><span class="activity-dot blue">+</span>
            <div><strong>Paciente registrado</strong>
                <p>Se agregó un nuevo paciente al sistema</p>
            </div><time>Hace 35 min</time>
        </div>
        <div class="activity"><span class="activity-dot violet">↗</span>
            <div><strong>Reporte mensual generado</strong>
                <p>El reporte de julio está listo para revisar</p>
            </div><time>Hace 1 h</time>
        </div>
    </article>
    <article class="dash-panel quick-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">ACCESOS RÁPIDOS</span>
                <h2>¿Qué necesitas hacer?</h2>
            </div>
        </div>
        <div class="quick-grid">
            <a href="#"><span class="quick-icon blue-bg">♙</span><span>Nuevo paciente</span><b>→</b></a>
            <a href="#"><span class="quick-icon teal-bg">◷</span><span>Agendar cita</span><b>→</b></a>
            <a href="#"><span class="quick-icon violet-bg">▤</span><span>Ver historias</span><b>→</b></a>
            <a href="#"><span class="quick-icon amber-bg">▥</span><span>Crear reporte</span><b>→</b></a>
        </div>
    </article>
</section>
