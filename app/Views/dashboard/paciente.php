<?php
$isProfileComplete = !empty($userData['dni']) && !empty($userData['nombres']) && !empty($userData['apellidos']) && !empty($userData['sexo']);
?>
<div class="paciente-wrapper" id="perfil-container" data-perfil-completo="<?= $isProfileComplete ? 'true' : 'false' ?>" data-is-superadmin="<?= ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN' ? 'true' : 'false' ?>">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
            <div>
                <h2>Registrar Historia Clínica</h2>
                <p>Ingresa los datos del nuevo paciente en el sistema.</p>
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
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Historias Clínicas</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona las historias clínicas de los pacientes registrados.</p>
            </div>

            <div class="mb-6 flex items-center gap-3">
                <button type="button" onclick="window.location.href='/Clinica_Saas/historia'" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg shadow-lg shadow-blue-500/40 transition-all">
                    <i data-lucide="edit" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Crear Historia Clínica
                </button>
                <button type="button" id="btn-editar-historia" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                    <i data-lucide="edit-3" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Editar Historia
                </button>
                <button type="button" id="btn-ficha-afiliacion" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                    <i data-lucide="file-text" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Ficha Afiliación
                </button>
            </div>

            <article class="dash-panel paciente-panel">

                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <form action="/Clinica_Saas/pacientes" method="GET" class="search-form" id="search-pacientes-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" name="search" id="search-pacientes-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por DNI, código o nombre..." class="search-input">
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">clinica</th>
                                <th class="table-header-cell">Sede</th>
                                <th class="table-header-cell">Paciente</th>
                                <th class="table-header-cell">Fecha nacimiento</th>
                                <th class="table-header-cell">Sexo</th>
                                <th class="table-header-cell">Historia clinica</th>
                            </tr>
                        </thead>
                        <tbody id="pacientes-list">
                            <?php if (!empty($pacientes)) : ?>
                                <?php foreach ($pacientes as $pac): ?>
                                    <tr class="paciente-item" data-uuid="<?= htmlspecialchars($pac['uuid'] ?? '') ?>" data-id="<?= htmlspecialchars($pac['id_paciente'] ?? '') ?>">
                                        <td class="table-cell">
                                            <div class="patient-name" style="font-weight: 600;"><?= htmlspecialchars($pac['clinica_nombre'] ?? 'N/A') ?></div>
                                        </td>
                                        <td class="table-cell">
                                            <span class="badge badge-particular" style="background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                                                <?= htmlspecialchars($pac['sede_nombre'] ?? 'PRINCIPAL') ?>
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars(trim($pac['nombres'] . ' ' . ($pac['apellido_paterno'] ?? '') . ' ' . ($pac['apellido_materno'] ?? ''))) ?></div>
                                            <div class="patient-doc"><?= htmlspecialchars($pac['tipo_documento'] ?? 'DNI') ?>: <?= htmlspecialchars($pac['numero_documento'] ?? '') ?></div>
                                        </td>
                                        <td class="table-cell muted">
                                            <?= !empty($pac['fecha_nacimiento']) ? date('d/m/Y', strtotime($pac['fecha_nacimiento'])) : 'No disp.' ?>
                                        </td>
                                        <td class="table-cell">
                                            <?php
                                            $sexoLabel = $pac['sexo'] ?? 'N/A';
                                            $sexoColor = '#475569';
                                            $sexoBg = '#f1f5f9';
                                            if ($sexoLabel === 'M') {
                                                $sexoLabel = 'MASCULINO';
                                                $sexoColor = '#0369a1';
                                                $sexoBg = '#e0f2fe';
                                            } elseif ($sexoLabel === 'F') {
                                                $sexoLabel = 'FEMENINO';
                                                $sexoColor = '#b91c1c';
                                                $sexoBg = '#fee2e2';
                                            }
                                            ?>
                                            <span class="badge" style="background: <?= $sexoBg ?>; color: <?= $sexoColor ?>;"><?= htmlspecialchars($sexoLabel) ?></span>
                                        </td>
                                        <td class="table-cell muted"><?= htmlspecialchars($pac['historia_clinica'] ?? '') ?></td>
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
                                            <span class="empty-state-text">Crea una historia clínica para empezar.</span>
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
                            <a href="/Clinica_Saas/pacientes?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/pacientes?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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

<div id="ficha-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden max-w-4xl w-full mx-4 h-[90vh] flex flex-col relative transform transition-all border border-slate-200 dark:border-slate-500" onclick="event.stopPropagation()">

        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5">
                <i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white transition-colors">Ficha de Afiliación</h3>
            </div>
            <button type="button" onclick="closeFichaModal()" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div id="ficha-modal-body" class="flex-1 flex flex-col bg-[#525659] dark:bg-[#1e293b] overflow-hidden relative transition-colors">
            <div id="ficha-loading" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-[#323639] dark:bg-[#1e293b]">
                <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
                    <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
                    <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Cargando...</span>
                </div>
            </div>
            <div id="ficha-content-container" class="flex-1 overflow-y-auto w-full"></div>
        </div>

        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3">
            <button type="button" onclick="printFicha()" class="flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm" style="background:#475569 !important; color:#ffffff !important; min-width:120px; justify-content:center;">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Imprimir
            </button>
            <button type="button" onclick="closeFichaModal()" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="check" class="w-4 h-4"></i>
                Cerrar
            </button>
        </div>

    </div>
</div>

<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= time() ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= time() ?>">
<script src="/Clinica_Saas/public/assets/js/paciente.js?v=<?= time() ?>"></script>