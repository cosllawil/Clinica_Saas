<?php
require_once __DIR__ . '/../components/form_components.php';
// En DashboardController.php lo llame $sedesData
?>
<div class="sede-wrapper" id="perfil-container" data-flash-error="<?= htmlspecialchars(json_encode($flashError ?? null, JSON_INVALID_UTF8_SUBSTITUTE), ENT_QUOTES, 'UTF-8') ?>" data-is-superadmin="<?= ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN' ? 'true' : 'false' ?>">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21h18" />
                <path d="M5 21V7l8-4v18" />
                <path d="M19 21V11l-6-4" />
                <path d="M9 9v.01" />
                <path d="M9 13v.01" />
                <path d="M9 17v.01" />
            </svg>
            <div>
                <h2>Gestionar Sedes</h2>
                <p>Administra las sucursales de tu clínica.</p>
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

    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">

        <div class="p-6 md:p-8 space-y-6">

            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6" style="padding-bottom: 1.5rem;">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Listado de Sedes</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona las sucursales registradas en el sistema.</p>
            </div>

            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                <a href="/Clinica_Saas/sedes/crear-nueva" id="btn-crear-sede" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg shadow-lg shadow-blue-500/40 transition-all">
                    <i data-lucide="plus-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Crear Sede
                </a>
                <button type="button" id="btn-editar-sede" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                    <i data-lucide="edit-3" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Editar Sede
                </button>
                <button type="button" id="btn-desactivar-sede" disabled class="inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Desactivar Sede
                </button>
            </div>

            <article class="dash-panel sede-panel">

                <div class="panel-heading sede-panel-heading">
                    <h2 class="panel-title-custom sede-panel-title">Resultados de la Búsqueda</h2>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <form action="/Clinica_Saas/sedes" method="GET" class="search-form" id="search-sedes-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-sedes-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por código o nombre..." class="search-input">
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="sedes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Establecimiento</th>
                                <th class="table-header-cell">Sede</th>
                                <th class="table-header-cell">Dirección</th>
                                <th class="table-header-cell">Teléfono</th>
                                <th class="table-header-cell">Principal</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="sedes-list">
                            <?php if (!empty($sedesData)) : ?>
                                <?php foreach ($sedesData as $sede): ?>
                                    <tr class="sede-item" data-uuid="<?= htmlspecialchars($sede['uuid'] ?? '') ?>" data-id="<?= htmlspecialchars($sede['id_sede'] ?? '') ?>" data-estado="<?= htmlspecialchars($sede['estado'] ?? '1') ?>">
                                        <td class="table-cell">
                                            <div class="patient-doc" style="font-weight: 600;"><?= htmlspecialchars($sede['clinica_nombre'] ?? 'N/A') ?></div>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars($sede['nombre'] ?? 'N/A') ?></div>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-doc"><?= htmlspecialchars($sede['direccion'] ?? 'N/A') ?></div>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= htmlspecialchars($sede['telefono'] ?? 'N/A') ?>
                                        </td>
                                        <td class="table-cell">
                                            <?php if (!empty($sede['principal'])): ?>
                                                <span class="badge badge-particular" style="background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">PRINCIPAL</span>
                                            <?php else: ?>
                                                <span class="badge" style="background-color: #fff7ed; color: #c2410c; border: 1px solid #ffedd5;">SECUNDARIA</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="table-cell">
                                            <?php if (!empty($sede['estado'])): ?>
                                                <span class="badge" style="background: #e0f2fe; color: #0369a1;">ACTIVA</span>
                                            <?php else: ?>
                                                <span class="badge" style="background: #fee2e2; color: #b91c1c;">INACTIVA</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No hay sedes registradas.</span>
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
                            <a href="/Clinica_Saas/sedes?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/sedes?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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

<div id="desactivar-sede-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365]" id="desactivar-sede-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="ban" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">¿Desactivar Sede?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de desactivar esta sede.</p>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">Esta acción ocultará la sede de los listados<br>y ya no estará disponible para nuevos registros.</p>
            </div>
        </div>

        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Nota: Podrás reactivarla en cualquier momento si tienes los permisos necesarios.</p>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button id="btn-cancel-desactivar" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button id="btn-confirm-desactivar" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar
            </button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= time() ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sede.css?v=<?= time() ?>">
<script src="/Clinica_Saas/public/assets/js/sede.js?v=<?= time() ?>"></script>