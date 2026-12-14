<?php
$plan = $planData['plan'];
$planName = htmlspecialchars($plan['plan_nombre'], ENT_QUOTES, 'UTF-8');
$planStatus = htmlspecialchars($plan['estado'], ENT_QUOTES, 'UTF-8');
$planStartDateStr = !empty($plan['started_at']) ? strtotime($plan['started_at']) : null;
$planEndDateStr = !empty($plan['fecha_fin']) ? strtotime($plan['fecha_fin']) : null;
$daysLeftText = '';
$isExpired = false;
if (!empty($plan['estado']) && in_array(strtoupper($plan['estado']), ['EXPIRED', 'VENCIDO', 'SUSPENDED', 'CANCELLED'])) {
    $isExpired = true;
}
if (!empty($plan['fecha_fin'])) {
    $timezone = new DateTimeZone('America/Lima');
    $end = new DateTime($plan['fecha_fin'], $timezone);
    $end->setTime(0, 0, 0);
    $now = new DateTime('now', $timezone);
    $now->setTime(0, 0, 0);
    $diff = $now->diff($end);
    $daysLeft = $diff->invert ? -$diff->days : $diff->days;
    if ($daysLeft > 0) {
        $daysLeftText = $daysLeft === 1 ? "Queda 1 día" : "Quedan $daysLeft días";
    } elseif ($daysLeft === 0) {
        $daysLeftText = "Vence hoy";
    } else {
        $absDays = abs($daysLeft);
        $daysWord = $absDays === 1 ? 'día' : 'días';
        $daysLeftText = "Vencido hace $absDays $daysWord";
        $isExpired = true;
    }
}
$months = ['Jan' => 'ene.', 'Feb' => 'feb.', 'Mar' => 'mar.', 'Apr' => 'abr.', 'May' => 'may.', 'Jun' => 'jun.', 'Jul' => 'jul.', 'Aug' => 'ago.', 'Sep' => 'set.', 'Oct' => 'oct.', 'Nov' => 'nov.', 'Dec' => 'dic.'];
$startDateText = $planStartDateStr ? date('d', $planStartDateStr) . ' ' . $months[date('M', $planStartDateStr)] . ' ' . date('Y', $planStartDateStr) : 'N/A';
$endDateText = $planEndDateStr ? date('d', $planEndDateStr) . ' ' . $months[date('M', $planEndDateStr)] . ' ' . date('Y', $planEndDateStr) : 'N/A';
$billingCycleText = ($plan['billing_cycle'] ?? 'MONTHLY') === 'YEARLY' ? 'Anual' : 'Mensual';
$clinicaNombre = htmlspecialchars($plan['clinica_nombre'] ?? 'Tu Clínica', ENT_QUOTES, 'UTF-8');
$clinicaRuc = htmlspecialchars($plan['clinica_ruc'] ?? '00000000000', ENT_QUOTES, 'UTF-8');
?>
<div style="padding-top: 1px; padding-bottom: 24px;" id="planes-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2v20"></path>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
            <div>
                <h2>Planes y Suscripción</h2>
                <p>Gestiona tu plan actual y elige el plan que mejor se adapte a tu clínica.</p>
            </div>
        </div>
        <a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver al Inicio
        </a>
    </div>
    <div class="bg-white dark:bg-[#1e293b] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-slate-700/50 overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 transition-colors flex justify-between items-center" style="padding-bottom: 1.5rem;">
                <div>
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Resumen de Suscripción</h3>
                    <p class="text-[13.5px] text-slate-500 dark:text-slate-400 mt-1">Consulta los detalles de tu suscripción actual.</p>
                </div>
                <?php if (!empty($daysLeftText)): ?>
                    <?php if ($isExpired): ?>
                        <span style="background-color: #fef2f2; color: #dc2626; font-size: 12.5px; font-weight: 600; padding: 5px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #fecaca; box-shadow: 0 1px 2px rgba(0,0,0,0.05); white-space: nowrap;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <?= $daysLeftText ?>
                        </span>
                    <?php else: ?>
                        <span style="background-color: #ecfdf5; color: #059669; font-size: 12.5px; font-weight: 600; padding: 5px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #a7f3d0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); white-space: nowrap;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <?= $daysLeftText ?>
                        </span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="border <?= $isExpired ? 'border-red-400 dark:border-red-500/50' : 'border-slate-200 dark:border-slate-700' ?> rounded-lg shadow-sm overflow-hidden mb-6">
                <div class="card-header-bg border-b <?= $isExpired ? 'border-red-400 dark:border-red-500/50' : 'border-slate-200 dark:border-slate-700' ?> px-5 py-4 flex justify-between items-center <?= $isExpired ? 'bg-red-50 dark:bg-red-900/20' : 'bg-slate-50 dark:bg-slate-800' ?>">
                    <h4 class="text-sm font-semibold <?= $isExpired ? 'text-red-700 dark:text-red-400' : 'text-slate-800 dark:text-white' ?> flex items-center gap-2">
                        Plan Actual
                    </h4>
                </div>
                <div class="p-6 overflow-x-auto plan-actual-body <?= $isExpired ? 'bg-red-50/50 dark:bg-red-900/10' : '' ?>">
                    <div class="flex items-center whitespace-nowrap" style="justify-content: flex-start;">
                        <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-xl plan-icon-box-main" style="margin-right: 24px;">
                            <i data-lucide="building-2" class="w-8 h-8"></i>
                        </div>
                        <div class="flex flex-col" style="margin-right: 32px;">
                            <div class="flex items-center" style="gap: 8px;">
                                <span class="plan-badge-main">
                                    <?= mb_strtoupper($planName, 'UTF-8') ?>
                                </span>
                            </div>
                            <div class="font-extrabold mt-1.5 leading-tight tracking-tight plan-text-primary" style="font-size: 17px;">
                                <?= $clinicaNombre ?>
                            </div>
                            <div class="font-medium mt-0.5 plan-text-secondary" style="font-size: 13px;">
                                RUC: <?= $clinicaRuc ?>
                            </div>
                        </div>
                        <div class="plan-divider" style="width: 1px; height: 40px; margin-right: 32px;"></div>
                        <div class="flex items-center" style="margin-right: 32px;">
                            <div class="flex-shrink-0 flex items-center justify-center rounded-xl plan-icon-box-small" style="width: 42px; height: 42px; margin-right: 12px;">
                                <i data-lucide="calendar" style="width: 22px; height: 22px;"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-medium leading-tight plan-text-secondary" style="font-size: 12px;">Fecha de inicio</span>
                                <span class="font-bold mt-0.5 plan-text-primary" style="font-size: 15px;"><?= $startDateText ?></span>
                            </div>
                        </div>
                        <div class="plan-divider" style="width: 1px; height: 40px; margin-right: 32px;"></div>
                        <div class="flex items-center" style="margin-right: 32px;">
                            <div class="flex-shrink-0 flex items-center justify-center rounded-xl plan-icon-box-small" style="width: 42px; height: 42px; margin-right: 12px;">
                                <i data-lucide="calendar" style="width: 22px; height: 22px;"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-medium leading-tight plan-text-secondary" style="font-size: 12px;">Fecha de vencimiento</span>
                                <span class="font-bold mt-0.5 plan-text-primary" style="font-size: 15px;"><?= $endDateText ?></span>
                            </div>
                        </div>
                        <div class="plan-divider" style="width: 1px; height: 40px; margin-right: 32px;"></div>
                        <div class="flex items-center pr-2">
                            <div class="flex-shrink-0 flex items-center justify-center rounded-xl plan-icon-box-small" style="width: 42px; height: 42px; margin-right: 12px;">
                                <i data-lucide="credit-card" style="width: 22px; height: 22px;"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-medium leading-tight plan-text-secondary" style="font-size: 12px;">Pago recurrente</span>
                                <div class="flex items-center mt-0.5" style="gap: 8px;">
                                    <span class="font-bold plan-text-primary" style="font-size: 15px;"><?= $billingCycleText ?></span>
                                    <?php if ($planStatus === 'ACTIVE' || $planStatus === 'TRIAL'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full font-bold plan-badge-success" style="font-size: 11px;">Activo</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-0.5 rounded-full font-bold plan-badge-danger" style="font-size: 11px;">Inactivo</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="planes-header-card border-slate-200 dark:border-slate-700">
                <div class="planes-header-card__body bg-white dark:bg-slate-900">
                    <div style="flex: 1; min-width: 280px;">
                        <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Elige el plan ideal para tu clínica. Todos los planes incluyen soporte técnico y actualizaciones.</p>
                    </div>
                    <div class="planes-toggle-container">
                        <button id="btn-mensual" class="planes-toggle-btn active" onclick="toggleBilling('mensual')">
                            Mensual
                        </button>
                        <button id="btn-anual" class="planes-toggle-btn planes-toggle-btn--anual inactive" onclick="toggleBilling('anual')">
                            Anual
                        </button>
                    </div>
                </div>
            </div>
            <div class="planes-grid">
                <?php
                $planStyles = [
                    'TRIAL' => ['card' => 'plan-card--trial', 'icon_box' => 'plan-icon-box--trial', 'icon' => 'send', 'btn' => 'btn-bg-trial'],
                    'BASICO' => ['card' => 'plan-card--basic', 'icon_box' => 'plan-icon-box--basic', 'icon' => 'stethoscope', 'btn' => 'btn-bg-basic'],
                    'PRO' => ['card' => 'plan-card--pro', 'icon_box' => 'plan-icon-box--pro', 'icon' => 'crown', 'btn' => 'btn-bg-pro'],
                    'ENTERPRISE' => ['card' => 'plan-card--enterprise', 'icon_box' => 'plan-icon-box--enterprise', 'icon' => 'building', 'btn' => 'btn-bg-enterprise'],
                ];
                $defaultStyle = ['card' => 'plan-card--basic', 'icon_box' => 'plan-icon-box--basic', 'icon' => 'star', 'btn' => 'btn-bg-basic'];
                foreach ($planesDisponibles as $planRow):
                    $style = $planStyles[$planRow['codigo']] ?? $defaultStyle;
                    $isTrial = $planRow['tipo'] === 'TRIAL';
                    $precio_mensual = number_format((float)($planRow['precio_mensual'] ?? 0), 2, '.', '');
                    $precio_anual = number_format((float)($planRow['precio_anual'] ?? 0), 2, '.', '');
                    $max_sedes = $planRow['max_sedes'] === null ? 'Sedes ilimitadas' : ((int)$planRow['max_sedes'] === 1 ? '1 sede' : 'Hasta ' . number_format((int)$planRow['max_sedes'], 0, ',', '.') . ' sedes');
                    $max_usuarios = $planRow['max_usuarios'] === null ? 'Usuarios ilimitados' : 'Hasta ' . number_format((int)$planRow['max_usuarios'], 0, ',', '.') . ' usuarios';
                    $max_profesionales = $planRow['max_profesionales'] === null ? 'Profesionales ilimitados' : 'Hasta ' . number_format((int)$planRow['max_profesionales'], 0, ',', '.') . ' profesionales';
                    $max_pacientes = $planRow['max_pacientes'] === null ? 'Pacientes ilimitados' : 'Hasta ' . number_format((int)$planRow['max_pacientes'], 0, ',', '.') . ' pacientes';
                ?>
                    <div class="plan-card <?= $style['card'] ?>">
                        <?php if ($style['card'] === 'plan-card--pro'): ?>
                            <div class="plan-badge-popular">Más popular</div>
                        <?php endif; ?>
                        <div class="plan-card-header">
                            <div class="plan-icon-box <?= $style['icon_box'] ?>">
                                <i data-lucide="<?= $style['icon'] ?>"></i>
                            </div>
                            <div>
                                <h3 class="plan-title <?= str_replace('plan-card--', 'plan-title--', $style['card']) ?>">
                                    <?= htmlspecialchars(mb_strtoupper($planRow['nombre'] ?? '', 'UTF-8')) ?>
                                </h3>
                                <p class="plan-subtitle">Plan <?= htmlspecialchars($planRow['nombre'] ?? '') ?></p>
                            </div>
                        </div>
                        <div class="plan-price-container">
                            <div class="plan-price-row">
                                <?php if ($isTrial): ?>
                                    <span class="plan-price-amount">Gratis</span>
                                    <span class="plan-price-period">/ por 15 días</span>
                                <?php else: ?>
                                    <span class="plan-price-currency">S/</span>
                                    <span class="plan-price-amount dynamic-price" data-mensual="<?= $precio_mensual ?>" data-anual="<?= $precio_anual ?>"><?= $precio_mensual ?></span>
                                    <span class="plan-price-period billing-period">/ mes</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="plan-description <?= $isTrial ? '' : 'plan-description--short' ?>">
                            <?= htmlspecialchars($planRow['descripcion'] ?? 'Conoce todas nuestras funcionalidades.') ?>
                        </p>
                        <ul class="plan-features-list">
                            <?php if (!empty($planRow['modulos'])): ?>
                                <?php foreach ($planRow['modulos'] as $modulo): ?>
                                    <li class="plan-feature-item"><i data-lucide="check-circle-2" class="plan-feature-icon"></i><?= htmlspecialchars($modulo) ?></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <li class="plan-feature-item"><i data-lucide="check-circle-2" class="plan-feature-icon"></i><?= htmlspecialchars($max_sedes) ?></li>
                            <li class="plan-feature-item"><i data-lucide="check-circle-2" class="plan-feature-icon"></i><?= htmlspecialchars($max_usuarios) ?></li>
                            <li class="plan-feature-item"><i data-lucide="check-circle-2" class="plan-feature-icon"></i><?= htmlspecialchars($max_profesionales) ?></li>
                            <li class="plan-feature-item"><i data-lucide="check-circle-2" class="plan-feature-icon"></i><?= htmlspecialchars($max_pacientes) ?></li>
                            <li class="plan-feature-item"><i data-lucide="check-circle-2" class="plan-feature-icon"></i>Soporte técnico</li>
                        </ul>
                        <?php if ($isTrial): ?>
                            <button disabled class="<?= $style['btn'] ?> w-full flex items-center justify-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm opacity-50 cursor-not-allowed">
                                Comenzar prueba <span class="icon-arrow-wrapper"><i data-lucide="arrow-right" class="w-4 h-4"></i></span>
                            </button>
                        <?php else: ?>
                            <button class="btn-plan-hover <?= $style['btn'] ?> w-full flex items-center justify-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                                Seleccionar Plan <span class="icon-arrow-wrapper"><i data-lucide="arrow-right" class="w-4 h-4"></i></span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="planes-features-banner">
                <div class="feature-item">
                    <div class="feature-icon-wrapper">
                        <i data-lucide="headset"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Soporte técnico</h4>
                        <p>Siempre a tu disposición</p>
                    </div>
                </div>
                <div class="feature-divider"></div>
                <div class="feature-item">
                    <div class="feature-icon-wrapper">
                        <i data-lucide="refresh-cw"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Actualizaciones incluidas</h4>
                        <p>Sin costos adicionales</p>
                    </div>
                </div>
                <div class="feature-divider"></div>
                <div class="feature-item">
                    <div class="feature-icon-wrapper">
                        <i data-lucide="lock"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Pago seguro</h4>
                        <p>Tus datos protegidos</p>
                    </div>
                </div>
                <div class="feature-divider"></div>
                <div class="feature-item">
                    <div class="feature-icon-wrapper">
                        <i data-lucide="settings"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Escalable</h4>
                        <p>Crece junto a tu clínica</p>
                    </div>
                </div>
            </div>
            <div class="planes-payment-banner">
                <div class="payment-info-section">
                    <div class="payment-icon-wrapper">
                        <i data-lucide="scan"></i>
                    </div>
                    <div class="payment-text">
                        <h4>Métodos de pago</h4>
                        <p>Paga de forma segura con los principales métodos.</p>
                    </div>
                </div>
                <div class="payment-methods-logos">
                    <span class="payment-logo-visa">VISA</span>
                    <svg width="34" height="22" viewBox="0 0 40 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="15" cy="12" r="12" fill="#EA001B" />
                        <circle cx="25" cy="12" r="12" fill="#FFA200" fill-opacity="0.8" />
                    </svg>
                    <div class="payment-logo-amex">AMERICAN<br>EXPRESS</div>
                    <span class="payment-logo-yape">yape</span>
                    <div class="payment-logo-plin">plin</div>
                </div>
                <div class="payment-divider"></div>
                <div class="payment-bank-section">
                    <i data-lucide="landmark"></i>
                    <span>Transferencia<br>Bancaria</span>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="/Clinica_Saas/public/assets/js/mis_planes.js?v=<?= assetVersion('public/assets/js/mis_planes.js') ?>"></script>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/mis_planes.css?v=<?= assetVersion('public/assets/css/mis_planes.css') ?>">