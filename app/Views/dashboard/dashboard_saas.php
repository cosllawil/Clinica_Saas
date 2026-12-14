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
        <div class="stat-top"><span class="stat-icon stat-icon-saas-blue" style="background:#e0e7ff;color:#3b82f6;display:flex;align-items:center;justify-content:center;border-radius:50%;width:40px;height:40px;"><i data-lucide="building-2"></i></span></div>
        <small class="stat-label" style="color:#64748b;font-weight: 500;">Clínicas Registradas</small>
        <strong class="stat-value" style="color:#0f172a;font-size:24px;font-weight:800;"><?= number_format($total_clinicas ?? 0) ?></strong>
        <p class="stat-trend" style="color:var(--green-600);font-weight: 500;font-size:12px;margin-top:6px;">+<?= $nuevas_clinicas ?? 0 ?> este mes</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon stat-icon-saas-green" style="background:#dcfce7;color:#22c55e;display:flex;align-items:center;justify-content:center;border-radius:50%;width:40px;height:40px;"><i data-lucide="user"></i></span></div>
        <small class="stat-label" style="color:#64748b;font-weight: 500;">Usuarios Totales</small>
        <strong class="stat-value" style="color:#0f172a;font-size:24px;font-weight:800;"><?= number_format($total_usuarios ?? 0) ?></strong>
        <p class="stat-trend" style="color:var(--green-600);font-weight: 500;font-size:12px;margin-top:6px;">+<?= $nuevos_usuarios ?? 0 ?> este mes</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon stat-icon-saas-purple" style="background:#f3e8ff;color:#a855f7;display:flex;align-items:center;justify-content:center;border-radius:50%;width:40px;height:40px;"><i data-lucide="shield-check"></i></span></div>
        <small class="stat-label" style="color:#64748b;font-weight: 500;">Suscripciones Activas</small>
        <strong class="stat-value" style="color:#0f172a;font-size:24px;font-weight:800;"><?= number_format($suscripciones_activas ?? 0) ?></strong>
        <p class="stat-trend" style="color:var(--green-600);font-weight: 500;font-size:12px;margin-top:6px;">+<?= $nuevas_suscripciones ?? 0 ?> este mes</p>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon stat-icon-saas-orange" style="background:#ffedd5;color:#f97316;display:flex;align-items:center;justify-content:center;border-radius:50%;width:40px;height:40px;"><i data-lucide="circle-dollar-sign"></i></span></div>
        <small class="stat-label" style="color:#64748b;font-weight: 500;">MRR Proyectado</small>
        <strong class="stat-value" style="color:#0f172a;font-size:24px;font-weight:800;">S/ <?= number_format($ingresos_mensuales ?? 0) ?></strong>
        <p class="stat-trend" style="color:var(--green-600);font-weight: 500;font-size:12px;margin-top:6px;">+<?= $crecimiento_ingresos ?? 0 ?>% vs. mes anterior</p>
    </article>
</section>
<section class="dash-grid-main" style="margin-bottom: 16px !important;">
    <article class="dash-panel chart-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">RENDIMIENTO</span>
                <h2 style="font-size: 16px; font-weight: 500; color: #102442; font-family: Inter, Arial, sans-serif; margin: 0;">Flujo de caja real</h2>
            </div>
            <select class="dash-select" id="select-chart-range">
                <option>Últimos 6 meses</option>
                <option>Este año</option>
            </select>
        </div>
        <div class="chart-summary">
            <strong id="ingresos-acumulados-val">S/ <?= number_format($ingresos_acumulados ?? 0) ?></strong>
            <span>ingresos acumulados <b id="crecimiento-acumulado-val" style="color: <?= ($crecimiento_acumulado ?? 0) >= 0 ? '#10b981' : '#ef4444' ?>;"><?= ($crecimiento_acumulado ?? 0) >= 0 ? '↑' : '↓' ?> <?= abs($crecimiento_acumulado ?? 0) ?>%</b></span>
        </div>
        <div class="fake-chart">
            <div class="chart-y"><span>20k</span><span>15k</span><span>10k</span><span>5k</span><span>0</span></div>
            <div class="chart-area">
                <div class="chart-lines"></div>
                <svg viewBox="0 0 600 170" preserveAspectRatio="none" aria-label="Gráfico de Ingresos">
                    <defs>
                        <linearGradient id="area-saas" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#8b5cf6" stop-opacity=".25" />
                            <stop offset="1" stop-color="#8b5cf6" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M0,135 C45,110 58,120 92,95 S145,105 182,75 S240,90 275,60 S330,70 365,40 S420,55 455,25 S510,40 550,15 S580,20 600,5 L600,170 L0,170Z" fill="url(#area-saas)" />
                    <path d="M0,135 C45,110 58,120 92,95 S145,105 182,75 S240,90 275,60 S330,70 365,40 S420,55 455,25 S510,40 550,15 S580,20 600,5" fill="none" stroke="#8b5cf6" stroke-width="3" />
                </svg>
                <div id="chart-months-container" class="chart-months">
                    <?php if (isset($meses_labels)): ?>
                        <?php foreach ($meses_labels as $mes): ?>
                            <span><?= $mes ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span>Mar</span><span>Abr</span><span>May</span><span>Jun</span><span>Jul</span><span>Ago</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </article>
    <article class="dash-panel schedule-panel">
        <div class="panel-heading">
            <div><span class="panel-kicker">SUSCRIPCIONES</span>
                <h2 class="clinicas-title" style="font-size: 16px; font-weight: 500; color: #102442; font-family: Inter, Arial, sans-serif; margin: 0;">Próximas a vencer</h2>
            </div>
        </div>
        <?php if (!empty($clinicas_por_vencer)): ?>
            <div style="max-height: 320px; overflow-y: auto; padding-right: 8px; margin-right: -8px;">
                <?php foreach ($clinicas_por_vencer as $i => $cv): ?>
                    <?php
                    $fechaFinStr = $cv['ends_at'] ?: $cv['trial_ends_at'];
                    $fechaFin = $fechaFinStr ? new DateTime($fechaFinStr) : null;
                    $hoy = new DateTime();
                    $dias = 0;
                    $textoDias = '';
                    if ($fechaFin) {
                        $interval = $hoy->diff($fechaFin);
                        $dias = $interval->invert ? -$interval->days : $interval->days;
                        if ($dias < 0) {
                            $diasText = abs($dias);
                            $diasSub = "Atraso";
                            $badgeBg = '#fee2e2';
                            $badgeText = '#ef4444';
                        } elseif ($dias == 0) {
                            $diasText = "HOY";
                            $diasSub = "Vence";
                            $badgeBg = '#fee2e2';
                            $badgeText = '#ef4444';
                        } elseif ($dias <= 5) {
                            $diasText = $dias;
                            $diasSub = $dias == 1 ? "Día" : "Días";
                            $badgeBg = '#ffedd5';
                            $badgeText = '#f97316';
                        } else {
                            $diasText = $dias;
                            $diasSub = "Días";
                            $badgeBg = '#f1f5f9';
                            $badgeText = '#64748b';
                        }
                    } else {
                        $diasText = "-";
                        $diasSub = "Sin fecha";
                        $badgeBg = "#f1f5f9";
                        $badgeText = "#94a3b8";
                    }
                    ?>
                    <div class="subs-row" style="display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid #f1f5f9; gap: 12px;">
                        <div style="display: flex; align-items: center; gap: 14px; flex: 1;">
                            <div style="background-color: <?= $badgeBg ?>; color: <?= $badgeText ?>; padding: 4px 8px; border-radius: 8px; text-align: center; min-width: 60px; display: flex; flex-direction: column; justify-content: center;">
                                <div style="font-size: <?= is_numeric($diasText) ? '18px' : '14px' ?>; font-weight: 800; line-height: 1; margin-top: 4px;"><?= $diasText ?></div>
                                <div style="font-size: 10px; font-weight: 800; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.5px; opacity: 0.9;"><?= $diasSub ?></div>
                            </div>
                            <div style="display: flex; flex-direction: column; justify-content: center;">
                                <strong class="subs-clinic-name" style="color: #0f172a; font-size: 14px; font-weight: 500;"><?= htmlspecialchars($cv['nombre_comercial'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                        </div>
                        <div>
                            <?php if ($dias <= 5 && $dias !== 0 && $diasText !== '-'): ?>
                                <button style="background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; padding: 6px 14px; border-radius: 6px; font-weight: 500; font-size: 12px; cursor: pointer;">¡Avisar!</button>
                            <?php else: ?>
                                <div style="display: flex; align-items: center; gap: 6px; padding: 6px 12px; background-color: <?= $cv['estado'] === 'ACTIVE' ? '#ecfdf5' : ($cv['estado'] === 'TRIAL' ? '#eff6ff' : '#fffbeb') ?>; border-radius: 20px; border: 1px solid <?= $cv['estado'] === 'ACTIVE' ? '#a7f3d0' : ($cv['estado'] === 'TRIAL' ? '#bfdbfe' : '#fde68a') ?>;">
                                    <span style="width: 8px; height: 8px; border-radius: 50%; background-color: <?= $cv['estado'] === 'ACTIVE' ? '#10b981' : ($cv['estado'] === 'TRIAL' ? '#3b82f6' : '#f59e0b') ?>;"></span>
                                    <small style="color: <?= $cv['estado'] === 'ACTIVE' ? '#047857' : ($cv['estado'] === 'TRIAL' ? '#1d4ed8' : '#b45309') ?>; font-weight: 500; font-size: 12px;"><?= ucfirst(strtolower($cv['estado'])) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 20px; text-align: center;">
                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 12px;">
                    <ellipse cx="12" cy="22" rx="9" ry="1.5" class="empty-state-ellipse" />
                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" class="empty-state-folder-back" />
                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" class="empty-state-folder-front" stroke-width="1" />
                </svg>
                <span class="empty-state-text" style="font-size: 15px; font-weight: 500;">No hay suscripciones activas registradas</span>
            </div>
        <?php endif; ?>
        <?php if (!empty($clinicas_por_vencer)): ?>
            <button class="outline-button subs-btn" style="border-color:#1e3a8a; color:#1e3a8a; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                Ver historial de pagos
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </button>
        <?php else: ?>
            <button class="outline-button subs-btn" style="border-color:#cbd5e1; color:#94a3b8; cursor: not-allowed; opacity: 0.6; display: inline-flex; align-items: center; justify-content: center; gap: 8px;" disabled>
                Ver historial de pagos
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </button>
        <?php endif; ?>
    </article>
</section>
<section class="dash-grid-bottom" style="margin-bottom: 16px !important;">
    <article class="dash-panel">
        <div class="panel-heading" style="margin-bottom: 24px;">
            <div>
                <h2 class="clinicas-title" style="font-size: 16px; font-weight: 500; color: #102442; font-family: Inter, Arial, sans-serif; margin: 0;">Distribución de clínicas por plan</h2>
            </div>
        </div>
        <div style="display: flex; flex-direction: column; gap: 24px; position: relative;">
            <div class="chart-axis-line" style="position: absolute; left: 100px; top: 0; bottom: 0; width: 1px; background-color: #e2e8f0; z-index: 0;"></div>
            <?php foreach ($distribucion_planes as $plan): ?>
                <div style="display: flex; align-items: center; gap: 16px; position: relative; z-index: 1;">
                    <span class="chart-plan-name" style="font-size: 14px; font-weight: 500; color: #0f172a; width: 84px; text-align: left;"><?= htmlspecialchars($plan['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
                    <div style="flex: 1; display: flex; align-items: center; gap: 12px;">
                        <?php $width = $plan['porcentaje'] > 0 ? max($plan['porcentaje'], 2) : 0; ?>
                        <?php if ($width > 0): ?>
                            <div style="background-color: <?= $plan['color'] ?>; width: <?= $width ?>%; height: 16px; border-radius: 0 8px 8px 0; transition: width 1s ease;"></div>
                            <span class="chart-bar-value" style="font-size: 14px; font-weight: 800; color: #0f172a;"><?= $plan['total'] ?></span>
                        <?php else: ?>
                            <span style="font-size: 14px; font-weight: 800; color: #94a3b8; margin-left: 4px;">0</span>
                        <?php endif; ?>
                    </div>
                    <span class="chart-pct" style="font-size: 13px; font-weight: 500; color: #64748b; width: 45px; text-align: right;"><?= $plan['porcentaje'] ?>%</span>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="display: flex; margin-top: 16px; padding-left: 100px; padding-right: 45px; position: relative;">
            <div style="flex: 1; display: flex; justify-content: space-between;">
                <span class="chart-axis-label" style="font-size: 12px; font-weight: 500; color: #64748b;">0</span>
                <span class="chart-axis-label" style="font-size: 12px; font-weight: 500; color: #64748b;">25%</span>
                <span class="chart-axis-label" style="font-size: 12px; font-weight: 500; color: #64748b;">50%</span>
                <span class="chart-axis-label" style="font-size: 12px; font-weight: 500; color: #64748b;">75%</span>
                <span class="chart-axis-label" style="font-size: 12px; font-weight: 500; color: #64748b;">100%</span>
            </div>
        </div>
    </article>
    <article class="dash-panel" style="overflow: hidden; padding-bottom: 24px;">
        <div class="panel-heading" style="margin-bottom: 24px;">
            <div>
                <h2 class="clinicas-title" style="font-size: 16px; font-weight: 500; color: #102442; font-family: Inter, Arial, sans-serif; margin: 0;">Backups del sistema</h2>
            </div>
        </div>
        <?php
        $ultimo_backup_fmt = !empty($backups_stats['ultimo_backup']) ? date('d/m/Y h:i A', strtotime($backups_stats['ultimo_backup'])) : 'Sin datos';
        $siguiente_prog_fmt = !empty($backups_stats['siguiente_programado']) ? date('d/m/Y h:i A', strtotime($backups_stats['siguiente_programado'])) : 'No programado';
        $backups_fallidos_fmt = (int)($backups_stats['backups_fallidos'] ?? 0);
        ?>
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div class="backup-icon-green" style="width: 28px; height: 28px; background-color: #ecfdf5; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="check-square" style="width: 16px; height: 16px; color: #10b981;"></i>
                    </div>
                    <span class="backup-label" style="font-size: 15px; font-weight: 400; color: #0f172a;">Último Backup</span>
                </div>
                <span class="backup-value" style="font-size: 14px; font-weight: 400; color: #0f172a;"><?= $ultimo_backup_fmt ?></span>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div class="backup-icon-blue" style="width: 28px; height: 28px; background-color: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="clock" style="width: 16px; height: 16px; color: #3b82f6;"></i>
                    </div>
                    <span class="backup-label" style="font-size: 15px; font-weight: 400; color: #0f172a;">Siguiente Programado</span>
                </div>
                <span class="backup-value" style="font-size: 14px; font-weight: 400; color: #0f172a;"><?= $siguiente_prog_fmt ?></span>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div class="backup-icon-red" style="width: 28px; height: 28px; background-color: #fee2e2; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="alert-triangle" style="width: 16px; height: 16px; color: #ef4444;"></i>
                    </div>
                    <span class="backup-label" style="font-size: 15px; font-weight: 400; color: #0f172a;">Backups Fallidos</span>
                </div>
                <span style="font-size: 15px; font-weight: 400; color: #ef4444;"><?= $backups_fallidos_fmt ?></span>
            </div>
        </div>
        <?php if (!empty($backups_stats['ultimo_backup'])): ?>
            <button class="outline-button backups-btn" style="border-color:#1e3a8a; color:#1e3a8a; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                Ver historial de backups
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </button>
        <?php else: ?>
            <button class="outline-button backups-btn" style="border-color:#cbd5e1; color:#94a3b8; cursor: not-allowed; opacity: 0.6; display: inline-flex; align-items: center; justify-content: center; gap: 8px;" disabled>
                Ver historial de backups
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </button>
        <?php endif; ?>
    </article>
</section>
<section style="margin-bottom: 24px;">
    <article class="dash-panel" style="padding: 0; display: flex; flex-direction: column; overflow: hidden;">
        <div class="panel-heading" style="padding: 20px 24px 16px 24px;">
            <div>
                <h2 class="clinicas-title" style="font-size: 16px; font-weight: 500; color: #102442; font-family: Inter, Arial, sans-serif; margin: 0;">Clínicas Recientes</h2>
                <?php
                $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
                $fecha_lima = new DateTimeImmutable('now', new DateTimeZone('America/Lima'));
                $fecha_hoy_texto = "Mes de " . $meses[(int) $fecha_lima->format('n') - 1] . " del " . $fecha_lima->format('Y');
                ?>
                <p class="table-text-muted" style="margin: 4px 0 0 0; font-size: 13px; color: #64748b;"><?= $fecha_hoy_texto ?></p>
            </div>
        </div>
        <div class="recent-clinics-table-container" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="border-bottom: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;" class="table-header-row">
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #475569;">Clinica</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #475569;">Plan</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #475569;">Estado</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #475569;">Usuarios</th>
                        <th style="padding: 12px 24px; font-weight: 500; font-size: 12px; text-transform: uppercase; color: #475569;">Registro</th>
                    </tr>
                </thead>
                <tbody id="clinicas-list">
                    <?php if (!empty($ultimas_clinicas)): ?>
                        <?php foreach ($ultimas_clinicas as $i => $clinica):
                            $page = floor($i / 6) + 1;
                        ?>
                            <tr class="table-row-item" data-page="<?= $page ?>" style="<?= $i >= 6 ? 'display: none;' : '' ?> border-bottom: 1px solid #f8fafc;">
                                <td style="padding: 14px 24px; font-weight: 500; color: #0f172a;"><?= htmlspecialchars($clinica['nombre_comercial'] ?? '') ?></td>
                                <td style="padding: 14px 24px; font-weight: 500; color: #64748b;"><?= htmlspecialchars($clinica['plan'] ?? '') ?></td>
                                <td style="padding: 14px 24px;">
                                    <?php if (($clinica['estado'] ?? '') === 'ACTIVA'): ?>
                                        <span style="background-color: #ecfdf5; color: #10b981; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 500;">Activa</span>
                                    <?php elseif (($clinica['estado'] ?? '') === 'PENDIENTE'): ?>
                                        <span style="background-color: #fffbeb; color: #f59e0b; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 500;">Pendiente</span>
                                    <?php else: ?>
                                        <span style="background-color: #f1f5f9; color: #64748b; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 500;"><?= ucfirst(strtolower($clinica['estado'] ?? '')) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 14px 24px; font-weight: 500; color: #0f172a;"><?= (int)($clinica['usuarios'] ?? 0) ?></td>
                                <td style="padding: 14px 24px; font-weight: 500; color: #0f172a;"><?= date('d/m/Y', strtotime($clinica['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="padding: 25px 20px; text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 12px;">
                                        <ellipse cx="12" cy="22" rx="9" ry="1.5" class="empty-state-ellipse" />
                                        <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" class="empty-state-folder-back" />
                                        <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" class="empty-state-folder-front" stroke-width="1" />
                                    </svg>
                                    <span class="empty-state-text" style="font-size: 14px; font-weight: 500;">No hay clínicas recientes</span>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="table-footer-pagination" style="display: flex; align-items: center; justify-content: space-between; padding: 16px 24px;">
                <span id="clinicas-display-text" style="font-size: 13px; color: #64748b; font-weight: 500;">Mostrando <?= empty($ultimas_clinicas) ? '0' : '1' ?> a <?= min(count($ultimas_clinicas ?? []), 6) ?> de <?= count($ultimas_clinicas ?? []) ?></span>
                <div style="display: flex; gap: 6px; align-items: center;">
                    <button id="btn-prev-clinicas" style="display: flex; justify-content: center; align-items: center; gap: 4px; height: 28px; padding: 0 12px; box-sizing: border-box; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; color: #94a3b8; font-size: 12px; font-weight: 500; cursor: not-allowed;" disabled>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg> Anterior
                    </button>
                    <div id="clinicas-page-display" style="display: flex; justify-content: center; align-items: center; width: 28px; height: 28px; box-sizing: border-box; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; font-weight: 500; color: #475569;">
                        1
                    </div>
                    <button id="btn-next-clinicas" style="display: flex; justify-content: center; align-items: center; gap: 4px; height: 28px; padding: 0 12px; box-sizing: border-box; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; color: #94a3b8; font-size: 12px; font-weight: 500; cursor: not-allowed;" disabled>
                        Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </article>
</section>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/dashboard_saas.css?v=<?= assetVersion('public/assets/css/dashboard_saas.css') ?>">
<script src="/Clinica_Saas/public/assets/js/dashboard_saas.js?v=<?= assetVersion('public/assets/js/dashboard_saas.js') ?>"></script>