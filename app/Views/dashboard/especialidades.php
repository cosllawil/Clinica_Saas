<?php require_once __DIR__.'/../../Services/AfectacionFiscal.php'; require_once __DIR__.'/../../Services/BillingPresentation.php'; $showSunat=BillingPresentation::showsSunat(); ?>
<?php if (!empty($sunatAssignmentPage)) { require __DIR__ . "/medicamentos_asignacion_sunat.php"; return; } ?>
<?php
require_once __DIR__ . '/../components/form_components.php';
?>
<div class="paciente-wrapper" id="especialidades-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="layout-list"></i>
            <div>
                <h2>Gestionar especialidades</h2>
                <p>Gestiona las especialidades médicas de tu clínica.</p>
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
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Listado de especialidades</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualice y gestione las especialidades médicas de tu clínica.</p>
            </div>
            <form action="/Clinica_Saas/especialidades" method="GET" autocomplete="off" novalidate class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden" id="filter-especialidades-form">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Búsqueda de Especialidades</h4>
                </div>
                <div class="p-5">
                    <div class="flex gap-4" style="flex-wrap:wrap;align-items:flex-end;justify-content:flex-start;">
                        <div class="min-w-0" style="flex:0 1 180px;max-width:100%;"><?= renderInput('Código', 'codigo', 'hash', 'Ingrese código', 'text', 'aria-label="Código" autocomplete="off" value="' . htmlspecialchars($filters['codigo'] ?? '', ENT_QUOTES, 'UTF-8') . '"') ?></div>
                        <?php
                        $especialidadOptions = '<option value="">Seleccione...</option>';
                        foreach ($especialidadesFiltro as $item) {
                            $id = (string)$item['id_especialidad'];
                            $especialidadOptions .= '<option value="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"' . (($filters['especialidad_id'] ?? '') === $id ? ' selected' : '') . '>' . htmlspecialchars((string)$item['nombre'], ENT_QUOTES, 'UTF-8') . '</option>';
                        }
                        ?>
                        <div class="min-w-0" style="flex:0 1 360px;max-width:100%;"><?= renderSelect('Especialidad', 'especialidad_id', 'layout-list', $especialidadOptions, 'aria-label="Especialidad"') ?></div>
                        <div class="flex flex-wrap items-end justify-start gap-3 especialidades-filter-actions">
                            <button type="submit" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                                <i data-lucide="search" class="w-[18px] h-[18px]" aria-hidden="true"></i> Buscar
                            </button>
                            <button type="button" id="btn-limpiar-especialidades" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                                <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i> Limpiar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
            <div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3">
                <a href="/Clinica_Saas/nueva-especialidad" id="btn-crear-especialidad" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all" style="text-decoration:none;">
                    <i data-lucide="plus-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Nueva Especialidad
                </a>
                <button type="button" id="btn-editar-especialidad" disabled class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <i data-lucide="edit-3" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Editar Especialidad
                </button>
                <button type="button" id="btn-desactivar-especialidad" disabled class="inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <i data-lucide="ban" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Desactivar Especialidad
                </button>
                <?php require __DIR__ . "/../components/sunat_assignment_button.php"; ?>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/especialidades" method="GET" class="search-form" id="search-especialidades-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-especialidades-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por código, nombre o descripción..." class="search-input" autocomplete="off">
                        </form>
                    </div>
                </div>
                <div class="table-container sunat-assignment-table">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Clínica</th>
                                <th class="table-header-cell">Código</th>
                                <?php if($showSunat): ?><th class="table-header-cell">Código SUNAT</th><th class="table-header-cell">Afectación tributaria</th><?php endif; ?>
                                <th class="table-header-cell">Especialidad</th>
                                <th class="table-header-cell">Descripción</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="especialidades-list">
                            <?php if (!empty($especialidades)) : ?>
                                <?php foreach ($especialidades as $especialidad): ?>
                                    <tr class="paciente-item" data-id="<?= htmlspecialchars((string)($especialidad['id_especialidad'] ?? '')) ?>" data-uuid="<?= htmlspecialchars((string)($especialidad['uuid'] ?? '')) ?>" data-estado="<?= htmlspecialchars((string)($especialidad['estado'] ?? '1')) ?>" aria-selected="false">
                                        <td class="table-cell">
                                            <span class="badge badge-sede"><?= htmlspecialchars($especialidad['clinica_nombre'] ?? 'Clínica') ?></span>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge badge-na"><?= htmlspecialchars($especialidad['codigo'] ?? '') ?></span>
                                        </td>
                                        <?php if($showSunat): ?><td class="table-cell"><?= htmlspecialchars((string)($especialidad['codigo_sunat'] ?? '—')) ?></td><td class="table-cell"><?= htmlspecialchars(AfectacionFiscal::label($especialidad['afectacion_igv'] ?? null), ENT_QUOTES, 'UTF-8') ?></td><?php endif; ?>
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars($especialidad['nombre'] ?? '') ?></div>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= htmlspecialchars($especialidad['descripcion'] ?: 'Sin descripción') ?>
                                        </td>
                                        <td class="table-cell">
                                            <?php $isActive = (int)($especialidad['estado'] ?? 0) === 1; ?>
                                            <span class="badge <?= $isActive ? 'badge-masculino' : 'badge-na' ?>"><?= $isActive ? 'ACTIVA' : 'INACTIVA' ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="<?= 7 - 2*(int)!$showSunat ?>" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No se encontraron especialidades.</span>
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
                $filterQuery = '';
                foreach (($filters ?? []) as $filterKey => $filterValue) {
                    if ($filterValue !== '') {
                        $filterQuery .= '&' . urlencode((string)$filterKey) . '=' . urlencode((string)$filterValue);
                    }
                }
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/especialidades?page=<?= $page - 1 ?><?= $searchParam . $filterQuery ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/especialidades?page=<?= $page + 1 ?><?= $searchParam . $filterQuery ?>" class="btn-page btn-page-link">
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
<div id="desactivar-especialidad-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365]" id="desactivar-especialidad-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="ban" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 id="modal-titulo" class="text-xl font-bold text-gray-900 dark:text-white">¿Desactivar Especialidad?</h3>
                <p id="modal-mensaje" class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de desactivar esta especialidad.</p>
                <p id="modal-submensaje" class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">Esta acción ocultará la especialidad de los listados y ya no estará disponible para nuevos registros.</p>
            </div>
        </div>
        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p id="modal-nota" class="text-[14.5px] font-medium leading-snug">Nota: Podrás reactivarla en cualquier momento si tienes los permisos necesarios.</p>
        </div>
        <div class="flex items-center justify-end gap-4">
            <button id="btn-cancel-desactivar-especialidad" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button id="btn-confirm-desactivar-especialidad" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="ban" class="w-[18px] h-[18px]"></i> Desactivar
            </button>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sunat-assignment.css?v=<?= assetVersion('public/assets/css/sunat-assignment.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<script src="/Clinica_Saas/public/assets/js/especialidades.js?v=<?= assetVersion('public/assets/js/especialidades.js') ?>"></script>