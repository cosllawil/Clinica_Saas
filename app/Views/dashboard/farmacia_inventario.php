<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<?php
require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$title=$lotes?'Lotes de Farmacia':'Almacenes de Farmacia';
$opts='<option value="">Seleccione almacén...</option>';foreach($almacenes as $a)if((int)$a['estado']===1)$opts.='<option value="'.$e($a['id_almacen']).'">'.$e($a['nombre']).'</option>';
?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_inventario.css?v=<?= assetVersion('public/assets/css/farmacia_inventario.css') ?>">
<div class="paciente-wrapper" id="fi-root" data-csrf="<?= $e(Csrf::token()) ?>" data-mode="<?= $lotes?'lotes':'almacenes' ?>">
 <div class="perfil-page-banner"><div class="perfil-page-banner__pattern" aria-hidden="true"></div><div class="perfil-page-banner__content"><i data-lucide="<?= $lotes?'layers':'warehouse' ?>"></i><div><h2><?= $title ?></h2><p><?= $lotes?'Registre ingresos y consulte existencias por lote.':'Administre los almacenes de farmacia de la sede actual.' ?></p></div></div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5" /><path d="m12 19-7-7 7-7" /></svg>Volver al Inicio</a></div>
 <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors"><div class="p-6 md:p-8 space-y-6">
 <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de <?= $lotes?'Lotes':'Almacenes' ?></h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona los registros de la sede seleccionada.</p></div>
 <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<?php if($canWrite): ?><div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3 ft-toolbar"><button type="button" id="fi-new" class="ft-btn ft-blue"><i data-lucide="plus-circle"></i><?= $lotes?'Registrar Ingreso':'Nuevo Almacén' ?></button><button type="button" id="fi-edit" class="ft-btn ft-red" disabled title="<?= $lotes?'Seleccione un lote editable':'Seleccione un almacén sin movimientos para editarlo' ?>"><i data-lucide="edit-3"></i><?= $lotes?'Editar Lote':'Editar Almacén' ?></button></div>
 <dialog class="ft-dialog fi-dialog" id="fi-editor" aria-labelledby="fi-title"><header class="ft-modal-header"><i data-lucide="<?= $lotes?'layers':'warehouse' ?>"></i><h3 id="fi-title" tabindex="-1"><?= $lotes?'Registrar ingreso':'Nuevo almacén' ?></h3><button type="button" id="fi-close" class="ft-modal-close" aria-label="Cerrar"><i data-lucide="x"></i></button></header>
 <div class="ft-modal-body"><section class="ft-modal-card"><div class="card-header-bg ft-modal-card-heading"><?= $lotes?'Información del lote':'Información del almacén' ?></div><form id="fi-form" class="fi-form" autocomplete="off" novalidate>
 <?php if($lotes): ?>
 <input type="hidden" id="fi-id-lote" value="">
 <div class="fi-full"><?= renderSelect('Medicamento','fi-med','pill','<option value=""></option>','required','fi-select') ?></div>
 <div class="fi-full"><?= renderSelect('Almacén','fi-warehouse','warehouse',$opts,'required','fi-select') ?></div>
 <?= renderInput('Número de lote','fi-lot','barcode','Ingrese lote','text','required maxlength="80" autocomplete="off"') ?>
 <?= renderInput('Fecha de vencimiento','fi-expiry','calendar','', 'date','required autocomplete="off"') ?>
 <?= renderInput('Cantidad','fi-qty','package','0','number','required min="1" step="1" max="9999999999" autocomplete="off"') ?>
 <?= renderInput('Costo unitario (S/)','fi-cost','banknote','0.0000','number','required min="0" step="0.0001" max="99999999.9999" autocomplete="off"') ?>
 <?php else: ?>
 <input type="hidden" id="fi-id-almacen" name="id_almacen" value="">
 <?= renderInput('Código','fi-code','barcode','FAR-001','text','required maxlength="30" autocomplete="off"') ?>
 <?= renderInput('Nombre del almacén','fi-name','warehouse','FARMACIA PRINCIPAL','text','required maxlength="150" autocomplete="off"') ?>
 <?php endif; ?>
 </form></section><p id="fi-error" class="fi-error" role="alert" hidden></p></div><footer class="ft-actions"><button type="button" id="fi-cancel" class="ft-btn ft-red"><i data-lucide="x"></i>Cancelar</button><button type="submit" form="fi-form" id="fi-save" class="ft-btn ft-blue"><i data-lucide="save"></i>Guardar Cambios</button></footer></dialog><?php endif; ?>
 <article class="dash-panel paciente-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input id="fi-search" type="text" class="search-input" placeholder="Buscar por código o nombre..." autocomplete="off"></div></div></div><div class="table-container"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach($lotes?['Código','Medicamento','Almacén','Lote','Vencimiento','Stock','Precio','Estado']:['Código','Nombre','Estado'] as $h): ?><th class="table-header-cell"><?= $h ?></th><?php endforeach; ?></tr></thead><tbody id="fi-rows"></tbody></table></div><div class="table-footer-pagination"><span class="pagination-info" id="fi-count">Mostrando 0 a 0 de 0</span><div class="pagination-controls"><button type="button" class="btn-page btn-page-disabled" id="fi-prev" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior</button><div class="page-current" id="fi-page">1</div><button type="button" class="btn-page btn-page-disabled" id="fi-next" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg></button></div></div></article>
</div><template id="fi-empty-template"><tr><td colspan="<?= $lotes?8:3 ?>" class="empty-state-cell"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon"> <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" /> <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" /> <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" /> </svg><span class="empty-state-text"><?= $lotes?'No se encontraron lotes.':'No se encontraron almacenes.' ?></span></div></td></tr></template><p id="fi-notice" role="status"></p>
 </div></div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-stock.css?v=<?= assetVersion('public/assets/css/catalog-stock.css') ?>">
<script src="/Clinica_Saas/public/assets/js/catalog-stock.js?v=<?= assetVersion('public/assets/js/catalog-stock.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/farmacia_inventario.js?v=<?= assetVersion('public/assets/js/farmacia_inventario.js') ?>" defer></script>
