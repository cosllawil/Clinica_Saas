<?php
$months = ['Jan' => 'ene.', 'Feb' => 'feb.', 'Mar' => 'mar.', 'Apr' => 'abr.', 'May' => 'may.', 'Jun' => 'jun.', 'Jul' => 'jul.', 'Aug' => 'ago.', 'Sep' => 'set.', 'Oct' => 'oct.', 'Nov' => 'nov.', 'Dec' => 'dic.'];
function formatFechaPago($dateStr, $months)
{
    if (empty($dateStr)) return '—';
    $ts = strtotime($dateStr);
    return date('d', $ts) . ' ' . $months[date('M', $ts)] . ' ' . date('Y', $ts);
}
function formatFechaHoraPago($dateStr, $months)
{
    if (empty($dateStr)) return '—';
    $ts = strtotime($dateStr);
    return date('d', $ts) . ' ' . $months[date('M', $ts)] . ' ' . date('Y', $ts) . ' · ' . date('h:i A', $ts);
}
?>
<div class="paciente-wrapper" id="historial-pagos-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                <line x1="2" x2="22" y1="10" y2="10"></line>
            </svg>
            <div>
                <h2>Historial de Pagos</h2>
                <p>Consulte todos los pagos y comprobantes de la suscripción de su clínica.</p>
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
    <section class="dash-stats pagos-stats-section">
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-icon stat-icon-green">
                    <i data-lucide="wallet" class="stat-icon-size"></i>
                </span>
            </div>
            <small>Total Pagado</small>
            <strong>S/ <?= number_format((float)$totalPagado, 2) ?></strong>
            <p class="stat-text-paid">Monto acumulado</p>
        </article>
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-icon stat-icon-blue">
                    <i data-lucide="receipt" class="stat-icon-size"></i>
                </span>
            </div>
            <small>Transacciones</small>
            <strong><?= (int)$totalTransacciones ?></strong>
            <p class="stat-text-tx">Pagos confirmados</p>
        </article>
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-icon stat-icon-yellow">
                    <i data-lucide="clock" class="stat-icon-size"></i>
                </span>
            </div>
            <small>Pendientes</small>
            <strong><?= (int)$pagosPendientes ?></strong>
            <p class="stat-text-pending">Por procesar</p>
        </article>
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-icon stat-icon-purple">
                    <i data-lucide="crown" class="stat-icon-size"></i>
                </span>
            </div>
            <small>Plan Actual</small>
            <strong class="stat-plan-title"><?= htmlspecialchars($suscripcionActual['plan_nombre'] ?? 'Sin plan', ENT_QUOTES, 'UTF-8') ?></strong>
            <p class="stat-text-plan">Suscripción activa</p>
        </article>
    </section>
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Listado de Transacciones</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualice y gestione las transacciones y estados de pago de su suscripción.</p>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                <a href="/Clinica_Saas/mis-planes" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all btn-admin-suscripcion">
                    <i data-lucide="sparkles" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Administrar Suscripción
                </a>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/historial-pagos" method="GET" class="search-form" id="search-pagos-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-pagos-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por referencia, plan o método..." class="search-input" autocomplete="off">
                        </form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Referencia</th>
                                <th class="table-header-cell">Plan</th>
                                <th class="table-header-cell">Método</th>
                                <th class="table-header-cell">Monto</th>
                                <th class="table-header-cell">Estado</th>
                                <th class="table-header-cell">Fecha de Pago</th>
                                <th class="table-header-cell">Período</th>
                            </tr>
                        </thead>
                        <tbody id="pagos-list">
                            <?php if (!empty($pagos)): ?>
                                <?php foreach ($pagos as $pago):
                                    $ciclo = ($pago['billing_cycle'] ?? 'MONTHLY') === 'YEARLY' ? 'Anual' : 'Mensual';
                                    switch ($pago['estado']) {
                                        case 'PAID':
                                            $badgeClass = 'badge-particular';
                                            $badgeLabel = 'PAGADO';
                                            break;
                                        case 'PENDING':
                                            $badgeClass = 'badge-pendiente';
                                            $badgeLabel = 'PENDIENTE';
                                            break;
                                        case 'FAILED':
                                            $badgeClass = 'badge-femenino';
                                            $badgeLabel = 'FALLIDO';
                                            break;
                                        case 'REFUNDED':
                                            $badgeClass = 'badge-reembolsado';
                                            $badgeLabel = 'REEMBOLSADO';
                                            break;
                                        case 'CANCELLED':
                                        default:
                                            $badgeClass = 'badge-na';
                                            $badgeLabel = 'CANCELADO';
                                            break;
                                    }
                                ?>
                                    <tr class="paciente-item">
                                        <td class="table-cell">
                                            <div class="patient-name fw-600"><?= htmlspecialchars($pago['referencia'] ?? '—', ENT_QUOTES, 'UTF-8') ?></div>
                                            <?php if (!empty($pago['proveedor'])): ?>
                                                <div class="patient-doc"><?= htmlspecialchars($pago['proveedor'], ENT_QUOTES, 'UTF-8') ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars($pago['plan_nombre'] ?? '—', ENT_QUOTES, 'UTF-8') ?></div>
                                            <div class="patient-doc"><?= $ciclo ?></div>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge badge-sede"><?= htmlspecialchars($pago['metodo'] ?? '—', ENT_QUOTES, 'UTF-8') ?></span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-name fw-600"><?= htmlspecialchars($pago['moneda'] ?? 'PEN', ENT_QUOTES, 'UTF-8') === 'PEN' ? 'S/' : '$' ?> <?= number_format((float)$pago['monto'], 2) ?></div>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge <?= $badgeClass ?>"><?= $badgeLabel ?></span>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= formatFechaHoraPago($pago['paid_at'] ?? $pago['created_at'], $months) ?>
                                        </td>
                                        <td class="table-cell muted">
                                            <?php if (!empty($pago['periodo_inicio']) && !empty($pago['periodo_fin'])): ?>
                                                <?= formatFechaPago($pago['periodo_inicio'], $months) ?> — <?= formatFechaPago($pago['periodo_fin'], $months) ?>
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text"><?= !empty($search) ? 'No se encontraron transacciones que coincidan con la búsqueda.' : 'No hay transacciones registradas.' ?></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $limit = 10;
                $inicioMuestra = ($page - 1) * $limit + 1;
                $finMuestra = min($page * $limit, $totalRegistros);
                if ($totalRegistros == 0) {
                    $inicioMuestra = 0;
                }
                $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/historial-pagos?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </a>
                        <?php else: ?>
                            <button class="btn-page btn-page-disabled" disabled>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </button>
                        <?php endif; ?>
                        <div class="page-current">
                            <?= $page ?>
                        </div>
                        <?php if ($page < $totalPaginas): ?>
                            <a href="/Clinica_Saas/historial-pagos?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        <?php else: ?>
                            <button class="btn-page btn-page-disabled" disabled>
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
</div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historial_pagos.css?v=<?= assetVersion('public/assets/css/historial_pagos.css') ?>">
<script src="/Clinica_Saas/public/assets/js/historial_pagos.js?v=<?= assetVersion('public/assets/js/historial_pagos.js') ?>"></script>