<?php
require_once __DIR__.'/../components/form_components.php';
require_once __DIR__.'/../../Core/VisibleText.php';
$e=static fn($value)=>htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');
$money=static fn($value)=>'S/ '.number_format((float)$value,2,'.',',');
$read=static fn($label,$name,$icon,$value)=>renderInput($label,$name,$icon,'','text','readonly aria-label="'.$e($label).'" value="'.$e($value===null||$value===''?'—':$value).'"');
$date=static fn($value)=>$value&&strtotime((string)$value)!==false?date('d/m/Y h:i A',strtotime((string)$value)):'—';
$back='/Clinica_Saas/caja/pagos';
$paid=$payment['estado']==='EMITIDO';
$fields=[
    ['Recibo','recibo','receipt',$payment['serie'].'-'.$payment['numero']],
    ['Paciente','paciente','user',VisibleText::format($payment['paciente'])],
    ['DNI','documento','credit-card',$payment['documento']],
    ['N.º Atención','cuenta','clipboard-list',$payment['cuenta']],
    ['Cajero','cajero','user-check',VisibleText::format($payment['cajero'])],
    ['Estado','estado','shield-check',$paid?'Pagado':'Anulado'],
    ['Importe original','importe_original','wallet',$money($payment['monto'])],
    ['Devuelto','devuelto','undo-2',$money($payment['devuelto'])],
    ['Importe vigente','importe_vigente','circle-check',$money($paid?(float)$payment['monto']-(float)$payment['devuelto']:0)],
];
$tables=[
    ['Conceptos cobrados',['Concepto','Cantidad','Precio','Subtotal'],array_map(static fn($x)=>[VisibleText::format($x['concepto']),$x['cantidad'],$money($x['precio_unitario']),$money($x['subtotal'])],$payment['items'])],
    ['Operaciones de pago',['Método','Importe','Referencia','Fecha','Recibido','Vuelto'],array_map(static fn($x)=>[ucwords(mb_strtolower(VisibleText::format($x['metodo']))),$money($x['monto']),$x['numero_operacion']?:'—',$date($x['fecha']),$money($x['monto_recibido']),$money($x['vuelto'])],$payment['pagos'])],
];
?>
<?php foreach(['perfil','historia','paciente','farmacia_operaciones','gestion_pagos'] as $css): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>">
<?php endforeach; ?>
<div class="historia-page" id="fi-root" data-mode="pagos" data-payment-detail>
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="receipt"></i><div><h2>Detalle del pago</h2><p>Consulte la información del pago registrado.</p></div></div>
        <a href="<?= $back ?>" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver Atrás</a>
    </div>
    <div class="historia-card">
        <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Información del pago</h3><p class="text-[13.5px] text-slate-500 dark:text-slate-400">Datos del recibo, conceptos cobrados y operaciones de pago.</p></div>
        <div class="w-full space-y-6">
            <section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información del recibo</h4></div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid three">
                        <?php foreach($fields as $field): ?><?= $read(...$field) ?><?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php foreach($tables as [$title,$headers,$values]): ?>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<article class="dash-panel paciente-panel" data-payment-table>
                    <div class="panel-heading paciente-panel-heading">
                        <h2 class="panel-title-custom paciente-panel-title"><?= $e($title) ?></h2>
                        <div class="paciente-search-wrapper"><form class="search-form" role="search"><i data-lucide="search" class="search-icon"></i><input type="text" class="search-input" data-hc-filter inputmode="search" placeholder="<?= $title==='Conceptos cobrados'?'Buscar por concepto o importe...':'Buscar por método, referencia o fecha...' ?>" aria-label="Buscar en <?= $e($title) ?>" autocomplete="off"></form></div>
                    </div>
                    <div class="table-container op-scroll gp-table" tabindex="0" role="region" aria-label="<?= $e($title) ?>">
                        <table class="pacientes-table">
                            <thead><tr class="table-header-row"><?php foreach($headers as $heading): ?><th scope="col" class="table-header-cell"><?= $e($heading) ?></th><?php endforeach; ?></tr></thead>
                            <tbody>
                                <?php foreach($values as $recordIndex=>$record): ?><tr data-hc-record <?= $recordIndex>=10?'hidden':'' ?> class="border-b border-slate-100 dark:border-slate-700"><?php foreach($record as $value): ?><td class="table-cell"><?= $e($value??'—') ?></td><?php endforeach; ?></tr><?php endforeach; ?>
                                <tr data-hc-empty <?= $values?'hidden':'' ?>><td colspan="<?= count($headers) ?>" class="empty-state-cell"><?php require __DIR__.'/../components/gestion_pagos_empty.php'; ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer-pagination" data-hc-pagination>
                        <span class="pagination-info" aria-live="polite">Mostrando <?= $values?1:0 ?> a <?= min(10,count($values)) ?> de <?= count($values) ?></span>
                        <div class="pagination-controls">
                            <button type="button" class="btn-page btn-page-disabled" data-hc-prev disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>Anterior</button>
                            <div class="page-current">1</div>
                            <button type="button" class="btn-page <?= count($values)>10?'btn-page-link':'btn-page-disabled' ?>" data-hc-next <?= count($values)>10?'':'disabled' ?>>Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
                        </div>
                    </div>
                </article>
</div>
            <?php endforeach; ?>
        </div>
        <div class="historia-actions"><a href="<?= $back ?>" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a></div>
    </div>
</div>

<script src="/Clinica_Saas/public/assets/js/historia_clinica.js?v=<?= assetVersion('public/assets/js/historia_clinica.js') ?>" defer></script>
