<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="paciente-wrapper" id="usuarios-container" data-flash-error="<?= htmlspecialchars((string)($flashError ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content"><i data-lucide="users"></i>
            <div>
                <h2>Control de Accesos</h2>
                <p>Gestiona las credenciales de acceso al sistema.</p>
            </div>
        </div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver al Inicio</a>
    </div>
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Usuarios</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Habilite, bloquee o modifique los accesos al sistema según corresponda.</p>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                <a href="/Clinica_Saas/nuevo-usuario" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg"><i data-lucide="user-plus" class="w-[18px]"></i>Nuevo Acceso</a>
                <button id="btn-editar-usuario" disabled class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg opacity-50 cursor-not-allowed transition-all duration-200"><i data-lucide="key" class="w-[18px]"></i>Resetear Clave</button>
                <button id="btn-toggle-estado-usuario" disabled class="inline-flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg opacity-50 cursor-not-allowed transition-all duration-200"><i data-lucide="shield-off" class="w-[18px]"></i><span id="text-toggle-estado">Bloquear Acceso</span></button>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Cuentas Registradas</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/usuarios" method="GET" id="search-usuarios-form" class="search-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-usuarios-input" value="<?= htmlspecialchars($search ?? '') ?>" class="search-input" placeholder="Buscar por nombre o correo..." autocomplete="off">
                        </form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Usuario</th>
                                <?php if (!empty($isSuperadmin)): ?>
                                    <th class="table-header-cell">Clínica</th>
                                <?php endif; ?>
                                <th class="table-header-cell">Nivel</th>
                                <th class="table-header-cell">Estado</th>
                                <th class="table-header-cell">Último Acceso</th>
                            </tr>
                        </thead>
                        <tbody id="usuarios-list">
                            <?php if (!empty($usuariosList)): ?>
                                <?php foreach ($usuariosList as $usr): ?>
                                    <tr class="paciente-item" data-id="<?= $usr['id_usuario'] ?>" data-estado="<?= $usr['estado'] ?>" aria-selected="false">
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars($usr['nombres'] . ' ' . ($usr['apellidos'] ?? '')) ?></div>
                                            <div class="text-xs text-slate-500 font-medium mt-0.5"><?= htmlspecialchars($usr['email']) ?></div>
                                        </td>
                                        <?php if (!empty($isSuperadmin)): ?>
                                            <td class="table-cell">
                                                <div class="text-[14px] font-medium text-slate-700 dark:text-white">
                                                    <?= htmlspecialchars($usr['clinica_nombre'] ?? 'Global / Sin Clínica') ?>
                                                </div>
                                                <?php if (!empty($usr['sede_nombre'])): ?>
                                                    <div class="text-[12.5px] text-slate-500 font-medium mt-0.5">
                                                        Sede: <?= htmlspecialchars($usr['sede_nombre']) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                        <td class="table-cell">
                                            <?php
                                            $rolName = $usr['tipo_usuario'] ?? 'USUARIO';
                                            $rolClasses = 'badge-na';
                                            if ($rolName === 'SUPERADMIN') $rolClasses = 'bg-purple-100 text-purple-700 dark:bg-purple-500/10 dark:text-purple-400 border border-purple-200 dark:border-purple-500/20';
                                            elseif ($rolName === 'TENANT' || $rolName === 'DUEÑO') $rolClasses = 'bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20';
                                            elseif ($rolName === 'MEDICO') $rolClasses = 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20';
                                            elseif ($rolName === 'RECEPCIONISTA') $rolClasses = 'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20';
                                            elseif ($rolName === 'CAJERO') $rolClasses = 'bg-orange-100 text-orange-700 dark:bg-orange-500/10 dark:text-orange-400 border border-orange-200 dark:border-orange-500/20';
                                            ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11.5px] font-bold <?= $rolClasses ?>">
                                                <i data-lucide="<?= $rolName === 'SUPERADMIN' ? 'shield' : ($rolName === 'MEDICO' ? 'stethoscope' : ($rolName === 'CAJERO' ? 'calculator' : 'user')) ?>" class="w-3.5 h-3.5 mr-1.5"></i>
                                                <?= htmlspecialchars(ucfirst(strtolower($rolName))) ?>
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge <?= ($usr['estado'] === 'ACTIVO' ? 'badge-masculino' : 'badge-femenino') ?>">
                                                <?= htmlspecialchars($usr['estado']) ?>
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <span class="text-[13px] text-slate-500 font-medium">
                                                <?= !empty($usr['ultimo_acceso']) ? htmlspecialchars(date('d/m/Y h:i A', strtotime($usr['ultimo_acceso']))) : 'Nunca' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= !empty($isSuperadmin) ? '5' : '4' ?>" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34 5.34 4 7 4h2.5c.83 0 1.62.33 2.21.91L13.29 6.5c.59.59 1.38.91 2.21.91H17c1.66 0 3 1.34 3 3V17c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5c0-.83.67-1.5 1.5-1.5h16c.83 0 1.5.67 1.5 1.5l-1.06 5.28A3.25 3.25 0 0 1 17.15 20.5H6.85a3.25 3.25 0 0 1-3.29-2.72L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" />
                                            </svg>
                                            <span class="empty-state-text">No se encontraron los usuarios.</span>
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
                            <a href="/Clinica_Saas/usuarios?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/usuarios?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<script src="/Clinica_Saas/public/assets/js/usuarios.js?v=<?= assetVersion('public/assets/js/usuarios.js') ?>"></script>