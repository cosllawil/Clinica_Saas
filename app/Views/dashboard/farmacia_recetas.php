<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_pos.css?v=<?= assetVersion('public/assets/css/farmacia_pos.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/listado_filtros.css?v=<?= assetVersion('public/assets/css/listado_filtros.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_recetas.css?v=<?= assetVersion('public/assets/css/farmacia_recetas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/interconsultas.css?v=<?= assetVersion('public/assets/css/interconsultas.css') ?>">
<?php $e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8"); ?>
<div class="paciente-wrapper" id="recetas-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="pill"></i>
            <div>
                <h2>Recetas Pendientes</h2>
                <p>Consulta las recetas pendientes y continúa su atención en Venta POS.</p>
            </div>
        </div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver al Inicio</a>
    </div>
    <section class="dash-stats interconsulta-cards mb-6" id="fr-stats" aria-label="Resumen de recetas">
<?php foreach([['Recetas de hoy','hoy','blue','clipboard-list'],['Pendientes','pendientes','green','clock'],['Atención parcial','parciales','purple','package-open'],['Atendidas','atendidas','purple stat-card-cancelled','clipboard-check']] as [$label,$key,$color,$icon]): ?>
<article class="stat-card stat-card-<?= $color ?>"><div class="stat-top"><span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span></div><small><?= $label ?></small><strong><?= (int)($stats[$key]??0) ?></strong><p>Recetas</p></article>
<?php endforeach; ?></section>
<div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Recetas Pendientes</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza las recetas de la sede seleccionada.</p>
            </div>
            <section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm min-w-0"><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 rounded-t-lg"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Búsqueda de Recetas</h4></div><div class="p-5 farmacia-filter-card"><div class="listado-filtros listado-filtros-doble"><div class="min-w-0"><label for="fr-fecha" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Fecha</label><div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center listado-calendar"><i data-lucide="calendar" class="w-[18px] h-[18px]"></i></span><input type="date" id="fr-fecha" name="fecha" form="search-recetas-medicas-form" value="<?= $e($recipeFilterDate) ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors" autocomplete="off"></div></div><div class="min-w-0"><label for="fr-estado" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado</label><div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><div class="flex-1 ml-1 relative flex items-center listado-select-inner"><select id="fr-estado" name="estado" form="search-recetas-medicas-form" class="w-full bg-transparent dark:text-slate-200 outline-none" aria-label="Estado de receta"><option value="__select__" disabled selected>Seleccione...</option><?php foreach(['TODAS'=>'Todos los estados','ABIERTAS'=>'Pendientes y parciales','PENDIENTE'=>'Pendientes','PARCIAL'=>'Parciales','ATENDIDA'=>'Atendidas'] as $v=>$label): ?><option value="<?= $v ?>" <?= isset($_GET['filtrar'])&&$state===$v?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div></div></div></div></div></section>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3 procedimientos-action-row">
                <button type="button" id="btn-ver-receta" disabled class="receta-action inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="file-text" class="w-[18px] h-[18px] stroke-[2.5]"></i>Imprimir Ticket</button>
                <?php if($canAttend): ?><button type="button" id="fr-attend" disabled class="receta-action fr-action fr-green"><i data-lucide="shopping-cart"></i>Atender Receta</button><?php endif; ?>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/farmacia/recetas" method="GET" id="search-recetas-medicas-form" class="search-form">
                        <i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="search-recetas-medicas-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar receta, paciente o DNI..." class="search-input" autocomplete="off"></form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead><tr class="table-header-row">
                            <th class="table-header-cell">N.º Receta</th><th class="table-header-cell">Fecha</th><th class="table-header-cell">Paciente</th><th class="table-header-cell">N.º Historia</th><th class="table-header-cell">Médico</th><th class="table-header-cell">Financiador</th><th class="table-header-cell">Medicamentos</th><th class="table-header-cell">Estado</th>
                        </tr></thead>
                        <tbody id="recetas-list">
                        <?php if ($recetas): foreach ($recetas as $r): ?>
                            <tr class="paciente-item" data-id="<?= (int)$r['id_receta'] ?>" data-state="<?= $e($r['estado']) ?>" aria-selected="false" tabindex="0">
                                <td class="table-cell"><?= str_pad((string)$r['id_receta'],8,'0',STR_PAD_LEFT) ?></td>
                                <td class="table-cell"><?= $e(date('d/m/Y H:i:s',strtotime($r['fecha']))) ?></td>
                                <td class="table-cell"><div class="patient-name"><?= $e($r['paciente']) ?></div><div class="patient-doc"><?= $e($r['numero_documento']) ?></div></td>
                                <td class="table-cell"><?= $e($r['historia_clinica']) ?></td>
                                <td class="table-cell"><?= $e($r['medico']) ?></td>
                                <td class="table-cell"><?= $e($r['financiador']) ?></td><td class="table-cell"><?= (int)$r['items'] ?></td>
                                <td class="table-cell"><span class="fr-status fr-<?= strtolower($e($r['estado'])) ?>"><?= $e($r['estado']) ?></span></td>
                            </tr>
                        <?php endforeach; else: ?><tr>
                                    <td colspan="8" class="empty-state-cell">
                                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron recetas.</span></div>
                                    </td>
                                </tr>
<?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $inicioMuestra = $total ? ($page - 1) * 10 + 1 : 0;
                $finMuestra = min($page * 10, $total);
                $searchParam = '&amp;'.htmlspecialchars(http_build_query(['search'=>$search,'estado'=>$state,'fecha'=>$recipeFilterDate]),ENT_QUOTES,'UTF-8');
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $total ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/farmacia/recetas?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/farmacia/recetas?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/farmacia_recetas.js?v=<?= assetVersion('public/assets/js/farmacia_recetas.js') ?>"></script>
