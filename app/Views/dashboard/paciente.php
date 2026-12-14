<?php
require_once __DIR__ . '/../components/form_components.php';
$isProfileComplete = !empty($userData['dni']) && !empty($userData['nombres']) && !empty($userData['apellidos']) && !empty($userData['sexo']);
?>
<div class="paciente-wrapper" id="perfil-container" data-perfil-completo="<?= $isProfileComplete ? 'true' : 'false' ?>" data-is-superadmin="<?= ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN' ? 'true' : 'false' ?>" data-flash-error="<?= htmlspecialchars(json_encode($flashError ?? null), ENT_QUOTES, 'UTF-8') ?>">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
            <div>
                <h2>Gestionar Historias Clínicas</h2>
                <p>Gestiona las historias clínicas de los pacientes registrados.</p>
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
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Listado de Historias Clínicas</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualice y gestione las historias clínicas de los pacientes.</p>
            </div>
            <?php
            $patientFilterAction = '/Clinica_Saas/pacientes';
            $patientFilterId = 'filter-pacientes-form';
            $patientFilterClearId = 'btn-limpiar-pacientes';
            require __DIR__ . '/../components/patient_search_filters.php';
            ?>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
                <div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3">
                    <button type="button" id="btn-crear-historia" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all">
                        <i data-lucide="edit" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                        Nueva historia clínica
                    </button>
                    <button type="button" id="btn-editar-historia" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                        <i data-lucide="edit-3" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                        Editar historia clínica
                    </button>
                    <button type="button" id="btn-ficha-afiliacion" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                        <i data-lucide="file-text" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                        Ficha Afiliación
                    </button>
                </div>
                <article class="dash-panel paciente-panel">
                    <div class="panel-heading paciente-panel-heading">
                        <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                        <div class="paciente-search-wrapper">
                            <form action="/Clinica_Saas/pacientes" method="GET" autocomplete="off" class="search-form" id="search-pacientes-form">
                                <i data-lucide="search" class="search-icon"></i>
                                <input type="text" name="search" id="search-pacientes-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por DNI, código o nombre..." class="search-input" autocomplete="off">
                            </form>
                        </div>
                    </div>
                    <div class="table-container paciente-results-scroll" tabindex="0" role="region" aria-label="Resultados de pacientes con desplazamiento horizontal">
                        <table class="pacientes-table">
                            <thead>
                                <tr class="table-header-row">
                                    <th class="table-header-cell">Apellido Paterno</th>
                                    <th class="table-header-cell">Apellido Materno</th>
                                    <th class="table-header-cell">Nombres</th>
                                    <th class="table-header-cell">Nro Historia</th>
                                    <th class="table-header-cell">Fecha de Nac.</th>
                                    <th class="table-header-cell">Ult. Tipo de Serv.</th>
                                    <th class="table-header-cell">Ult. Serv. Ing.</th>
                                    <th class="table-header-cell">Ult. Fecha. Ing.</th>
                                </tr>
                            </thead>
                            <tbody id="pacientes-list">
                                <?php if (!empty($pacientes)) : ?>
                                    <?php foreach ($pacientes as $pac): ?>
                                        <?php
                                        $display = static fn($value): string => htmlspecialchars(trim((string)$value) !== '' ? (string)$value : '—', ENT_QUOTES, 'UTF-8');
                                        $birthDate = !empty($pac['fecha_nacimiento']) ? date('d/m/Y', strtotime($pac['fecha_nacimiento'])) : '—';

                                        ?>
                                        <tr class="paciente-item" data-uuid="<?= htmlspecialchars($pac['uuid'] ?? '') ?>" data-id="<?= htmlspecialchars($pac['id_paciente'] ?? '') ?>">
                                            <td class="table-cell"><?= $display($pac['apellido_paterno'] ?? '') ?></td>
                                            <td class="table-cell"><?= $display($pac['apellido_materno'] ?? '') ?></td>
                                            <td class="table-cell"><?= $display($pac['nombres'] ?? '') ?></td>
                                            <td class="table-cell"><?= $display($pac['historia_clinica'] ?? '') ?></td>
                                            <td class="table-cell muted"><?= $birthDate ?></td>
                                            <td class="table-cell"><?= $display($pac['ultimo_tipo'] ?? '') ?></td>
                                            <td class="table-cell"><?= $display($pac['ultimo_servicio'] ?? '') ?></td>
                                            <td class="table-cell muted"><?= !empty($pac['ultimo_ingreso']) ? date('d/m/Y', strtotime($pac['ultimo_ingreso'])) : '—' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" class="empty-state-cell">
                                            <div class="empty-state-container">
                                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                                </svg>
                                                <span class="empty-state-text">No se encontraron pacientes.</span>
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
                    $searchParam = htmlspecialchars('&' . http_build_query(array_filter($filters + ['search' => $search], static fn($value) => $value !== '')), ENT_QUOTES, 'UTF-8');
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
</div>
<div id="ficha-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden max-w-4xl w-full mx-4 h-[90vh] flex flex-col relative transform transition-all border border-slate-200 dark:border-slate-500" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5">
                <i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white transition-colors">Ficha de Afiliación</h3>
            </div>
            <button type="button" class="btn-close-ficha flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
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
            <div id="ficha-content-container" class="flex-1 min-h-0 overflow-hidden w-full"></div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3">
            <button type="button" id="btn-print-ficha" class="btn-print-custom flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Imprimir
            </button>
            <button type="button" class="btn-close-ficha btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                Cancelar
            </button>
        </div>
    </div>
</div>
<div id="pacientes-search-loading" class="diagnosticos-import-loading" role="status" aria-live="polite" aria-hidden="true">
    <div class="diagnosticos-import-loading__box">
        <span class="diagnosticos-import-loading__spinner" aria-hidden="true"></span>
        <strong>Buscando historias clínicas...</strong>
        <small>Estamos consultando los registros, espera un momento.</small>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/diagnosticos.css?v=<?= assetVersion('public/assets/css/diagnosticos.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<script src="/Clinica_Saas/public/assets/js/recipe_pdf_viewer.js?v=<?= assetVersion('public/assets/js/recipe_pdf_viewer.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/paciente.js?v=<?= assetVersion('public/assets/js/paciente.js') ?>"></script>