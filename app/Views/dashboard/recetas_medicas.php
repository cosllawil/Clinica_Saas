<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<?php $e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8"); ?>
<div class="paciente-wrapper" id="recetas-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="pill"></i>
            <div>
                <h2>Recetas Médicas</h2>
                <p>Consulta e imprime las recetas emitidas en la sede.</p>
            </div>
        </div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver al Inicio</a>
    </div>
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Recetas Médicas</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza las recetas médicas registradas en la clínica.</p>
            </div>
            <?php
            $patientFilterAction = '/Clinica_Saas/recetas-medicas';
            $patientFilterId = 'filter-recetas-form';
            $patientFilterClearId = 'btn-limpiar-recetas';
            $patientFilterTitle = 'Búsqueda de Recetas Médicas';
            require __DIR__ . '/../components/patient_search_filters.php';
            unset($patientFilterTitle);
            ?>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3 procedimientos-action-row">
                <button type="button" id="btn-ver-receta" disabled class="receta-action inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="file-text" class="w-[18px] h-[18px] stroke-[2.5]"></i>Imprimir Ticket</button>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/recetas-medicas" method="GET" class="search-form" id="search-recetas-medicas-form"><i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="search-recetas-medicas-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar paciente, DNI o historia..." class="search-input" autocomplete="off" ></form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead><tr class="table-header-row">
                            <th class="table-header-cell">N.º Receta</th><th class="table-header-cell">Fecha</th><th class="table-header-cell">Paciente</th><th class="table-header-cell">N.º Historia</th><th class="table-header-cell">Médico</th><th class="table-header-cell">Medicamentos</th><th class="table-header-cell">Estado</th>
                        </tr></thead>
                        <tbody id="recetas-list">
                        <?php if ($recetas): foreach ($recetas as $r): ?>
                            <tr class="paciente-item" data-id="<?= (int)$r['id_receta'] ?>" aria-selected="false" tabindex="0">
                                <td class="table-cell"><span class="badge badge-na">#<?= str_pad((string)$r['id_receta'],8,'0',STR_PAD_LEFT) ?></span></td>
                                <td class="table-cell"><?= $e(date('d/m/Y H:i',strtotime($r['fecha']))) ?></td>
                                <td class="table-cell"><div class="patient-name"><?= $e($r['paciente']) ?></div><div class="patient-doc"><?= $e($r['numero_documento']) ?></div></td>
                                <td class="table-cell"><?= $e($r['historia_clinica']) ?></td>
                                <td class="table-cell"><?= $e($r['medico']) ?></td>
                                <td class="table-cell"><span class="badge badge-na"><?= (int)$r['items'] ?></span></td>
                                <td class="table-cell"><span class="badge <?= match(strtoupper((string)$r['estado'])) {'PENDIENTE'=>'receta-estado-pendiente','PARCIAL'=>'receta-estado-parcial','ATENDIDA','DESPACHADA','DESPACHADO'=>'receta-estado-atendida','ANULADA'=>'receta-estado-anulada',default=>'badge-na'} ?>"><?= $e($r['estado']) ?></span></td>
                            </tr>
                        <?php endforeach; else: ?><tr>
                                    <td colspan="7" class="empty-state-cell">
                                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron recetas médicas.</span></div>
                                    </td>
                                </tr>
<?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $inicioMuestra = $total ? ($page - 1) * 10 + 1 : 0;
                $finMuestra = min($page * 10, $total);
                $searchParam = $e('&' . http_build_query(array_filter($filters + ['search' => $search], static fn($value) => $value !== '')));
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $total ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/recetas-medicas?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                        <?php if ($page < $pages): ?>
                            <a href="/Clinica_Saas/recetas-medicas?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
<?php $ticketModalTitle = 'Ticket de Receta'; require __DIR__ . '/../components/ticket_modal.php'; ?>
<?php $printPageFormat='a5'; require __DIR__.'/../components/print_format_modal.php'; unset($printPageFormat); ?>
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/recetas_medicas.js?v=<?= assetVersion('public/assets/js/recetas_medicas.js') ?>"></script>
