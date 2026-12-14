<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_pos.css?v=<?= assetVersion('public/assets/css/farmacia_pos.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_inventario.css?v=<?= assetVersion('public/assets/css/farmacia_inventario.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_operaciones.css?v=<?= assetVersion('public/assets/css/farmacia_operaciones.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_dispensacion.css?v=<?= assetVersion('public/assets/css/farmacia_dispensacion.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/interconsultas.css?v=<?= assetVersion('public/assets/css/interconsultas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/listado_filtros.css?v=<?= assetVersion('public/assets/css/listado_filtros.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_recetas.css?v=<?= assetVersion('public/assets/css/farmacia_recetas.css') ?>">
<?php $e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8"); ?>
<div class="paciente-wrapper" id="recetas-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="pill"></i>
            <div>
                <h2>Dispensación de Medicamentos</h2>
                <p>Consulta las entregas registradas con receta médica.</p>
            </div>
        </div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver al Inicio</a>
    </div>
    <section class="dash-stats interconsulta-cards mb-6" id="fr-stats">
<?php foreach([['Dispensaciones de hoy','hoy','blue','clipboard-list'],['Unidades entregadas hoy','unidades','green','pill'],['Por seguro hoy','seguros','purple','shield-check'],['Particulares hoy','particulares','purple stat-card-cancelled','users']] as [$label,$key,$color,$icon]): ?>
<article class="stat-card stat-card-<?= $color ?>"><div class="stat-top"><span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span></div><small><?= $label ?></small><strong><?= (int)($stats[$key]??0) ?></strong><p>Dispensaciones</p></article>
<?php endforeach; ?></section>
<div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Dispensación de Medicamentos</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza las dispensaciones de la sede seleccionada.</p>
            </div>
<section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm min-w-0"><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 rounded-t-lg"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Búsqueda de Dispensación</h4></div><div class="p-5 farmacia-filter-card"><div class="listado-filtros fd-filters">
<div><label for="fd-fecha">Fecha</label><div class="fd-field"><i data-lucide="calendar"></i><input type="date" id="fd-fecha" name="fecha" form="fd-form" value="<?= $e($filters['fecha']) ?>"></div></div>
<?php foreach(['financiador'=>['Financiador',$funders,'Todos los financiadores'],'almacen'=>['Almacén',$warehouses,'Todos los almacenes'],'estado'=>['Estado',[['id'=>'COMPLETA','nombre'=>'Completa'],['id'=>'PARCIAL','nombre'=>'Parcial'],['id'=>'ANULADA','nombre'=>'Anulada']],'Todos los estados']] as $key=>[$label,$opts,$placeholder]): ?>
<div><label for="fd-<?= $key ?>"><?= $label ?></label><div class="fd-field" data-select2-field><div class="listado-select-inner fd-select"><select id="fd-<?= $key ?>" name="<?= $key ?>" form="fd-form"><option value="__select__" disabled selected>Seleccione...</option><option value="<?= $key==='estado'?'TODAS':'0' ?>"><?= $placeholder ?></option><?php foreach($opts as $opt): ?><option value="<?= $e($opt['id']) ?>" <?= isset($_GET['filtrar'])&&(string)$filters[$key]===(string)$opt['id']?'selected':'' ?>><?= $e($opt['nombre']) ?></option><?php endforeach; ?></select><span class="fd-arrow"><i data-lucide="chevron-down"></i></span></div></div></div>
<?php endforeach; ?></div></div></section>
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3 procedimientos-action-row"><button type="button" id="btn-ver-receta" disabled class="receta-action fr-action fd-blue"><i data-lucide="eye"></i>Ver Detalle</button><button type="button" id="fd-print" disabled class="receta-action fr-action fr-green"><i data-lucide="printer"></i>Imprimir Ticket</button><?php if(!empty($canAnnul)): ?><button type="button" id="fd-annul" disabled class="receta-action fr-action farm-annul-red"><i data-lucide="ban"></i>Anular Dispensación</button><?php endif; ?></div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/farmacia/dispensacion" method="GET" id="fd-form" class="search-form">
                        <i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="fd-search" value="<?= $e($filters['search']) ?>" placeholder="Buscar dispensación, receta o paciente..." class="search-input" autocomplete="off"></form>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead><tr class="table-header-row">
                            <th class="table-header-cell">N.º Dispensa</th><th class="table-header-cell">Fecha</th><th class="table-header-cell">Paciente</th><th class="table-header-cell">Receta</th><th class="table-header-cell">Financiador</th><th class="table-header-cell">Cantidad</th><th class="table-header-cell">Responsable</th><th class="table-header-cell">Estado</th></tr></thead>
                        <tbody id="recetas-list">
                        <?php if ($deliveries): foreach ($deliveries as $r): ?>
<tr class="paciente-item" data-token="<?= $e($r['token']) ?>" data-state="<?= $e($r['estado']) ?>" aria-selected="false" tabindex="0">
<?php foreach([str_pad((string)$r['id_dispensacion'],8,'0',STR_PAD_LEFT),date('d/m/Y H:i:s',strtotime($r['fecha'])),$r['paciente'],$r['receta_id']?str_pad((string)$r['receta_id'],8,'0',STR_PAD_LEFT):'—',$r['financiador'],rtrim(rtrim(number_format((float)$r['cantidad'],2,'.',''),'0'),'.'),$r['responsable']] as $value): ?><td class="table-cell"><?= $e($value) ?></td><?php endforeach; ?><td class="table-cell"><span class="fr-status fr-<?= $e(strtolower($r['estado'])) ?>"><?= $e($r['estado']) ?></span></td></tr>
<?php endforeach; else: ?><tr>
                                    <td colspan="8" class="empty-state-cell">
                                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron dispensaciones.</span></div>
                                    </td>
                                </tr>
<?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $inicioMuestra = $total ? ($page - 1) * 10 + 1 : 0;
                $finMuestra = min($page * 10, $total);
                $searchParam = '&amp;'.htmlspecialchars(http_build_query($filters),ENT_QUOTES,'UTF-8');
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $total ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/farmacia/dispensacion?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/farmacia/dispensacion?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
<div id="fi-root" data-mode="kardex" class="fd-detail-root">
<dialog class="ft-dialog op-dialog" id="fd-detail-dialog" aria-labelledby="fd-detail-title">
<header class="ft-modal-header"><i data-lucide="layers"></i><h3 id="fd-detail-title">Detalle de Dispensación</h3><button type="button" class="ft-modal-close fd-close-detail" aria-label="Cerrar"><i data-lucide="x"></i></button></header>
<div class="ft-modal-body fd-detail-body">
<p id="fd-detail-status" role="status" aria-live="polite"></p>
<div id="fd-detail-content" hidden>
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<article class="dash-panel paciente-panel"><div class="panel-heading paciente-panel-heading" id="fd-detail-search-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" id="fd-detail-search" class="search-input" placeholder="Buscar medicamento, lote o almacén..." aria-label="Buscar medicamentos dispensados" autocomplete="off"></div></div></div><div class="table-container fd-items-wrap" tabindex="0" role="region" aria-label="Medicamentos dispensados"><table class="pacientes-table fd-items-table"><thead><tr class="table-header-row"><th class="table-header-cell" scope="col">Medicamento</th><th class="table-header-cell" scope="col">Lote</th><th class="table-header-cell" scope="col">Almacén</th><th class="table-header-cell" scope="col">Cantidad</th></tr></thead><tbody id="fd-items-rows"></tbody></table></div>
<div class="table-footer-pagination"><span class="pagination-info" id="fd-items-count">Mostrando 0 a 0 de 0</span><div class="pagination-controls"><button type="button" id="fd-items-prev" class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg> Anterior</button><span class="page-current" id="fd-items-page" aria-current="page">1</span><button type="button" id="fd-items-next" class="btn-page btn-page-disabled" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button></div></div></article>
</div><template id="fd-detail-empty"><tr><td colspan="4" class="empty-state-cell">
                                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron medicamentos dispensados.</span></div>
                                    </td></tr></template>
</div></div><footer class="ft-actions"><button type="button" class="ft-btn ft-red fd-close-detail"><i data-lucide="x"></i>Cerrar</button></footer></dialog></div>
<?php $ticketModalTitle = 'Ticket de Dispensación'; require __DIR__ . '/../components/ticket_modal.php'; ?>
<?php $printFormatTitle='Imprimir dispensación'; $printFormatDescription='Seleccione el formato en el que desea imprimir la constancia.'; require __DIR__.'/../components/print_format_modal.php'; ?>
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/farmacia_dispensacion.js?v=<?= assetVersion('public/assets/js/farmacia_dispensacion.js') ?>"></script>

<?php if(!empty($canAnnul)): require __DIR__.'/../components/farmacia_anulacion.php'; endif; ?>
