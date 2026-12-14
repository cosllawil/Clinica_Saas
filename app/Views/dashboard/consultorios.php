<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="paciente-wrapper" id="consultorios-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="door-open"></i>
            <div>
                <h2>Gestionar Consultorios</h2>
                <p>Gestiona los consultorios registrados en la clínica.</p>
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
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Consultorios</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona los consultorios registrados en la clínica.</p>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                <a href="/Clinica_Saas/nuevo-consultorio" id="btn-crear-consultorio" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all" style="text-decoration:none;">
                    <i data-lucide="plus-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Nuevo Consultorio
                </a>
                <button type="button" id="btn-editar-consultorio" disabled>
                    <i data-lucide="edit-3" class="w-[18px] h-[18px]"></i>
                    Editar Consultorio
                </button>
                <button type="button" id="btn-desactivar-consultorio" disabled>
                    <i data-lucide="ban" class="w-[18px] h-[18px]"></i>
                    Desactivar Consultorio
                </button>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/consultorios" method="GET" class="search-form" id="search-consultorios-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-consultorios-input" value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Buscar por código, nombre o servicio..." class="search-input" autocomplete="off">
                        </form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Clínica</th>
                                <th class="table-header-cell">Código</th>
                                <th class="table-header-cell">Consultorio</th>
                                <th class="table-header-cell">Servicio</th>
                                <th class="table-header-cell">Piso</th>
                                <th class="table-header-cell">Ubicación</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="consultorios-list">
                            <?php if (!empty($consultorios)): ?>
                                <?php foreach ($consultorios as $consultorio): ?>
                                    <tr class="paciente-item" data-id="<?= (int) $consultorio['id_consultorio'] ?>" data-uuid="<?= htmlspecialchars((string)($consultorio['uuid'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-estado="<?= (int) $consultorio['estado'] ?>" aria-selected="false">
                                        <td class="table-cell">
                                            <span class="badge badge-sede">
                                                <?= htmlspecialchars($consultorio['clinica_nombre'] ?? 'Clínica', ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge badge-na">
                                                <?= htmlspecialchars($consultorio['codigo'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-name">
                                                <?= htmlspecialchars($consultorio['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= htmlspecialchars($consultorio['servicio_nombre'] ?? 'Sin servicio', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= htmlspecialchars($consultorio['piso'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= htmlspecialchars($consultorio['ubicacion'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge <?= (int) $consultorio['estado'] === 1 ? 'badge-masculino' : 'badge-na' ?>">
                                                <?= (int) $consultorio['estado'] === 1 ? 'ACTIVO' : 'INACTIVO' ?>
                                            </span>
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
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No hay consultorios registrados.</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $inicioMuestra = $totalRegistros ? ($page - 1) * 10 + 1 : 0;
                $finMuestra = min($page * 10, $totalRegistros);
                $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/consultorios?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/consultorios?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
<div id="desactivar-consultorio-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0" style="background:rgba(31,41,55,.50)">
    <div id="desactivar-consultorio-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0 dark:border dark:border-[#274365]">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="ban" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">¿Desactivar Consultorio?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de desactivar este consultorio.</p>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">Esta acción lo ocultará de los listados y no estará disponible para nuevas programaciones.</p>
            </div>
        </div>
        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Nota: Podrás reactivarlo en cualquier momento.</p>
        </div>
        <div class="flex items-center justify-end gap-4">
            <button id="btn-cancel-desactivar-consultorio" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#0e5bc5]">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button id="btn-confirm-desactivar-consultorio" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#d1242f]">
                <i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar
            </button>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<script src="/Clinica_Saas/public/assets/js/consultorios.js?v=<?= assetVersion('public/assets/js/consultorios.js') ?>"></script>