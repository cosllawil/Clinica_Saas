<?php
require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$money=static fn($v)=>'S/ '.number_format((float)$v,2);
$options=static function(array $values,$selected)use($e){$out='<option value="">Todos</option>';foreach($values as $k=>$v)$out.='<option value="'.$e($k).'"'.((string)$k===(string)$selected?' selected':'').'>'.$e($v).'</option>';return $out;};
$cashierOptions=[];foreach($cashiers as $c)$cashierOptions[$c['id']]=$c['nombre'];
?>
<?php foreach(['paciente','empleados','perfil','farmacia_inventario','farmacia_operaciones','farmacia_vencimientos','listado_filtros','badges_tablas','interconsultas','farmacia_pos','gestion_pagos'] as $css): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>"><?php endforeach; ?>
<div class="paciente-wrapper" id="fi-root" data-mode="pagos" data-page="<?= (int)$page ?>" data-csrf="<?= $e(Csrf::token()) ?>" data-report-clinic="<?= $e($clinicName??'Clínica') ?>" data-report-branch="<?= $e($sedeName??'') ?>" data-report-user="<?= $e($loggedName??'Usuario') ?>" data-admin="<?= $canAnnul?'1':'0' ?>">
<div class="perfil-page-banner"><div class="perfil-page-banner__pattern" aria-hidden="true"></div><div class="perfil-page-banner__content"><i data-lucide="wallet"></i><div><h2>Gestión de pagos</h2><p>Consulte los cobros de Caja POS y Farmacia de la sede actual.</p></div></div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5" /><path d="m12 19-7-7 7-7" /></svg>Volver al Inicio</a></div>
<?php $gpSection='stats';require __DIR__.'/gestion_pagos_resultados.php'; ?>
<div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm border border-slate-200 dark:border-[#274365] w-full"><div class="p-6 md:p-8 space-y-6">
<div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de pagos</h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Seleccione un registro para consultar o reimprimir su comprobante.</p></div>
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar flex flex-wrap items-center gap-3 ft-toolbar"><button type="button" id="gp-detail" class="ft-btn ft-blue" disabled><i data-lucide="eye"></i>Ver detalle</button><button type="button" id="gp-print" class="ft-btn ft-green" disabled><i data-lucide="printer"></i>Imprimir Ticket</button><?php if($canAnnul): ?><button type="button" id="gp-annul" class="ft-btn ft-red" disabled title="Anular pago seleccionado"><i data-lucide="ban"></i>Anular Pago</button><?php endif; ?><button type="button" id="gp-export" class="ft-btn fv-green"><i data-lucide="file-spreadsheet"></i>Exportar Excel</button></div>
<form method="post" action="/Clinica_Saas/caja/pagos" class="listado-filtros op-filters gp-filters" id="gp-filters">
<?= renderInput('Fecha desde','desde','calendar','','date','value="'.$e($filters['desde']).'" aria-label="Fecha desde"') ?>
<?= renderInput('Fecha hasta','hasta','calendar','','date','value="'.$e($filters['hasta']).'" aria-label="Fecha hasta"') ?>
<?= renderSelect('Origen','origen','layers',$options(['GEN'=>'Caja POS','FAR'=>'Farmacia'],$filters['origen']),'aria-label="Origen"') ?>
<?= renderSelect('Método de pago','metodo','credit-card',$options(['EFECTIVO'=>'Efectivo','TARJETA'=>'Tarjeta','YAPE'=>'Yape','PLIN'=>'Plin','TRANSFERENCIA'=>'Transferencia','OTRO'=>'Otro'],$filters['metodo']),'aria-label="Método de pago"') ?>
<?= renderSelect('Cajero','cajero','user',$options($cashierOptions,$filters['cajero']),'aria-label="Cajero"') ?>
<?= renderSelect('Estado','estado','check-circle',$options(['EMITIDO'=>'Pagado','ANULADO'=>'Anulado'],$filters['estado']),'aria-label="Estado"') ?>
</form>
<article class="dash-panel paciente-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input id="gp-search" class="search-input" placeholder="Buscar por recibo, DNI o paciente..." aria-label="Buscar paciente, DNI, cuenta o recibo" maxlength="100" autocomplete="off" value="<?= $e($filters['q']) ?>"></div></div></div><div class="table-container op-scroll gp-table"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach(['Fecha / Hora','N.º Recibo','Paciente','Documento','N.º Atención','Origen','Método','Importe','Devuelto','Estado','Cajero'] as $h): ?><th scope="col" class="table-header-cell"><?= $e($h) ?></th><?php endforeach; ?></tr></thead><tbody id="gp-rows">
<?php $gpSection='rows';require __DIR__.'/gestion_pagos_resultados.php'; ?></tbody></table></div><?php $gpSection='pagination';require __DIR__.'/gestion_pagos_resultados.php'; ?></article>
</div>

</div></div>
<?php $ticketModalTitle='Comprobante de pago';require __DIR__.'/../components/ticket_modal.php';$printFormatTitle='Reimprimir pago';$printFormatDescription='Seleccione el formato en el que desea reimprimir el pago.';require __DIR__.'/../components/print_format_modal.php';if($canAnnul)require __DIR__.'/../components/farmacia_anulacion.php'; ?>
</div>
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/reporte_excel.js?v=<?= assetVersion('public/assets/js/reporte_excel.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/gestion_pagos.js?v=<?= assetVersion('public/assets/js/gestion_pagos.js') ?>" defer></script>
