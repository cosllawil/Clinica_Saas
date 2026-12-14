<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="paciente-wrapper" id="roles-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="shield"></i>
            <div>
                <h2>Gestionar Roles</h2>
                <p>Gestiona los roles del sistema.</p>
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
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Roles</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">visualice y gestione los roles definidos en la arquitectura de la clínica.</p>
            </div>
            <?php if (!empty($isSuperadmin)): ?>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                    <a href="/Clinica_Saas/nuevo-rol" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg"><i data-lucide="plus-circle" class="w-[18px]"></i>Nuevo Rol</a>
                    <button id="btn-editar-rol" disabled class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg opacity-50 cursor-not-allowed transition-all duration-200"><i data-lucide="edit-3" class="w-[18px]"></i>Editar Rol</button>
                    <button id="btn-toggle-estado-rol" disabled class="inline-flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg opacity-50 cursor-not-allowed transition-all duration-200"><i data-lucide="power" class="w-[18px]"></i><span id="text-toggle-estado">Desactivar Rol</span></button>
                </div>
            <?php endif; ?>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/roles" method="GET" id="search-roles-form" class="search-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-roles-input" value="<?= htmlspecialchars($search ?? '') ?>" class="search-input" placeholder="Buscar rol..." autocomplete="off">
                        </form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Identificador</th>
                                <th class="table-header-cell">Nombre del Rol</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="roles-list">
                            <?php if (!empty($rolesList)): ?>
                                <?php foreach ($rolesList as $rol): ?>
                                    <tr class="paciente-item" data-id="<?= $rol['id_rol'] ?>" data-sistema="<?= $rol['es_sistema'] ?>" data-estado="<?= $rol['estado'] ?>" aria-selected="false">
                                        <td class="table-cell"><span class="badge badge-na"><?= htmlspecialchars($rol['codigo']) ?></span></td>
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars($rol['nombre']) ?></div>
                                        </td>
                                        <td class="table-cell"><span class="badge <?= ((int)$rol['estado'] === 1 ? 'badge-masculino' : 'badge-na') ?>"><?= ((int)$rol['estado'] === 1 ? 'ACTIVO' : 'INACTIVO') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34 5.34 4 7 4h2.5c.83 0 1.62.33 2.21.91L13.29 6.5c.59.59 1.38.91 2.21.91H17c1.66 0 3 1.34 3 3V17c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5c0-.83.67-1.5 1.5-1.5h16c.83 0 1.5.67 1.5 1.5l-1.06 5.28A3.25 3.25 0 0 1 17.15 20.5H6.85a3.25 3.25 0 0 1-3.29-2.72L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" />
                                            </svg>
                                            <span class="empty-state-text">No se encontraron los roles.</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $inicio = $totalRegistros ? ($page - 1) * 10 + 1 : 0;
                $fin = min($page * 10, $totalRegistros);
                $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicio ?> a <?= $fin ?> de <?= $totalRegistros ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/roles?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                        <div class="page-current"><?= $page ?></div>
                        <?php if ($page < $totalPaginas): ?>
                            <a href="/Clinica_Saas/roles?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
                                Siguiente
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        <?php else: ?>
                            <button class="btn-page btn-page-disabled" disabled>
                                Siguiente
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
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
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<script src="/Clinica_Saas/public/assets/js/roles.js?v=<?= assetVersion('public/assets/js/roles.js') ?>"></script>