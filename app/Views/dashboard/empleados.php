<?php
require_once __DIR__ . '/../components/form_components.php';
?>
<div class="paciente-wrapper" id="empleados-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <div>
                <h2>Directorio de Empleados</h2>
                <p>Gestiona el personal y los empleados de tu clínica.</p>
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
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Empleados Registrados</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Lista completa del personal de la clínica con su información de contacto y cargo.</p>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                <a href="/Clinica_Saas/nuevo-empleado" id="btn-crear-empleado" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all" style="text-decoration:none;">
                    <i data-lucide="user-plus" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Nuevo Empleado
                </a>
                <button type="button" id="btn-editar-empleado" disabled class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <i data-lucide="edit-3" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Editar Empleado
                </button>
                <button type="button" id="btn-desactivar-empleado" disabled>
                    <i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Desactivar Empleado
                </button>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/empleados" method="GET" class="search-form" id="search-empleados-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-empleados-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por DNI o nombre..." class="search-input" autocomplete="off">
                        </form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Clínica</th>
                                <th class="table-header-cell">Empleado</th>
                                <th class="table-header-cell">Contacto</th>
                                <th class="table-header-cell">Cargo</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="empleados-list">
                            <?php if (!empty($empleados)) : ?>
                                <?php foreach ($empleados as $emp): ?>
                                    <tr class="paciente-item" data-id="<?= htmlspecialchars($emp['id_empleado'] ?? '') ?>" data-uuid="<?= htmlspecialchars($emp['uuid'] ?? '') ?>" data-estado="<?= htmlspecialchars($emp['estado'] ?? 'ACTIVO') ?>" aria-selected="false">
                                        <td class="table-cell">
                                            <span class="badge badge-sede">
                                                <?= htmlspecialchars($emp['clinica_nombre'] ?? 'CLÍNICA') ?>
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars(trim($emp['nombres'] . ' ' . ($emp['apellido_paterno'] ?? '') . ' ' . ($emp['apellido_materno'] ?? ''))) ?></div>
                                            <div class="patient-doc"><?= htmlspecialchars($emp['tipo_documento'] ?? 'DNI') ?>: <?= htmlspecialchars($emp['numero_documento'] ?? '') ?></div>
                                        </td>
                                        <td class="table-cell muted">
                                            <div><?= htmlspecialchars($emp['celular'] ?? 'No disp.') ?></div>
                                            <div class="text-xs"><?= htmlspecialchars($emp['correo'] ?? '') ?></div>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= htmlspecialchars($emp['cargo_nombre'] ?? 'Sin cargo') ?>
                                        </td>
                                        <td class="table-cell">
                                            <?php
                                            $estado = $emp['estado'] ?? 'ACTIVO';
                                            $estadoClass = $estado === 'ACTIVO' ? 'badge-masculino' : 'badge-na';
                                            ?>
                                            <span class="badge <?= $estadoClass ?>"><?= htmlspecialchars($estado) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No hay empleados registrados.</span>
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
                            <a href="/Clinica_Saas/empleados?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/empleados?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
<div id="desactivar-empleado-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0" style="background:rgba(31,41,55,.50)">
    <div id="desactivar-empleado-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0 dark:border dark:border-[#274365]">
        <div class="flex items-start gap-4 mb-5">
            <div class="employee-status-icon employee-status-icon--danger flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border">
                <i data-lucide="ban" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 id="empleado-status-modal-title" class="text-xl font-bold text-gray-900 dark:text-white">¿Desactivar Empleado?</h3>
                <p id="empleado-status-modal-message" class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de desactivar este empleado.</p>
                <p id="empleado-status-modal-description" class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">Esta acción lo ocultará de los listados y no estará disponible para nuevos registros.</p>
            </div>
        </div>
        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p id="empleado-status-modal-note" class="text-[14.5px] font-medium leading-snug">Nota: Podrás reactivarlo en cualquier momento.</p>
        </div>
        <div class="flex items-center justify-end gap-4">
            <button id="btn-cancel-desactivar-empleado" type="button" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button id="btn-confirm-desactivar-empleado" type="button" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar
            </button>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<script src="/Clinica_Saas/public/assets/js/empleados.js?v=<?= assetVersion('public/assets/js/empleados.js') ?>"></script>