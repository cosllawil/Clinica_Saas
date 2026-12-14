<?php
require_once __DIR__.'/../components/form_components.php';
require_once __DIR__.'/../../Core/VisibleText.php';
require_once __DIR__.'/../../Services/AfectacionFiscal.php';
// Datos exclusivos del detalle: el dashboard usa $items para el menú lateral.
$doc=$comprobanteDetalle['documento'];
$comprobanteConceptos=$comprobanteDetalle['conceptos'];
$e=static fn($value)=>htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');
$money=static fn($value)=>($doc['moneda']==='PEN'?'S/':$doc['moneda']).' '.number_format((float)$value,2,'.',',');
$read=static fn($label,$name,$icon,$value)=>renderInput($label,$name,$icon,'','text','readonly aria-label="'.$e($label).'" value="'.$e($value===null||$value===''?'—':$value).'"');
$back='/Clinica_Saas/caja/comprobantes';
$fields=[
 ['Comprobante','comprobante','receipt',$doc['serie'].'-'.$doc['numero']],
 ['Tipo','tipo','file-text',VisibleText::format($doc['tipo_comprobante'])],
 ['Fecha','fecha','calendar',date('d/m/Y h:i A',strtotime($doc['fecha']))],
 ['Subtotal','subtotal','wallet',$money($doc['subtotal'])],
 ['IGV','igv','calculator',$money($doc['igv'])],
 ['Total','total','wallet',$money($doc['total'])],
 ['Estado','estado','shield-check',VisibleText::format($doc['estado'])],
];
$tables=[['Conceptos cobrados',['Concepto','Cantidad','Precio unitario','Subtotal'],array_map(static fn($x)=>[VisibleText::format($x['concepto']),$x['cantidad'],$money($x['precio_unitario']),$money($x['subtotal'])],$comprobanteConceptos)]];
?>
<?php foreach(['perfil','historia','paciente','farmacia_operaciones','gestion_pagos'] as $css): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>">
<?php endforeach; ?>
<div class="historia-page" id="fi-root" data-mode="comprobantes" data-payment-detail>
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="receipt"></i><div><h2>Detalle del comprobante</h2><p>Consulte la información del documento registrado.</p></div></div>
        <a href="<?= $back ?>" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver Atrás</a>
    </div>
    <div class="historia-card">
        <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Información del comprobante</h3><p class="text-[13.5px] text-slate-500 dark:text-slate-400">Datos del documento y conceptos registrados.</p></div>
        <div class="w-full space-y-6">
            <section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información del documento</h4></div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid three">
                        <?php foreach(array_slice($fields,0,3) as $field): ?><?= $read(...$field) ?><?php endforeach; ?>
                    </div>
                    <div class="historia-grid four">
                        <?php foreach(array_slice($fields,3) as $field): ?><?= $read(...$field) ?><?php endforeach; ?>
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
        <?php if(isset($fiscalPreview)): ?>
        <section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden" id="fiscal-preparation">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Preparación tributaria</h4></div>
            <div class="p-5 fiscal-preparation-body">
                <p class="text-sm text-slate-600 dark:text-slate-300">Evaluación local del recibo. No emite comprobantes, no modifica Caja y no envía datos a SUNAT. Los precios registrados se consideran importes finales para este cálculo.</p>
                <?php if($fiscalPreview['motivo_bloqueo']!==null): ?>
                    <p class="text-sm text-slate-600 dark:text-slate-300" role="status"><?= $e($fiscalPreview['motivo_bloqueo']) ?></p>
                <?php else: ?>
                <form id="fiscal-preview-form" method="post" action="<?= $back ?>" novalidate>
                    <input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>">
                    <input type="hidden" name="action" value="fiscal_preview">
                    <input type="hidden" name="token" value="<?= $e($_GET['token']??'') ?>">
                    <div class="fiscal-line-list">
                    <?php foreach($fiscalPreview['partidas'] as $line): $lineId=(int)$line['id_detalle']; ?>
                        <div class="fiscal-line border border-slate-200 dark:border-slate-700 rounded-lg">
                            <div class="text-sm text-slate-700 dark:text-slate-300"><p class="font-semibold"><?= $e(VisibleText::format($line['concepto'])) ?></p><p><?= $e($money($line['subtotal'])) ?> · UNSPSC: <?= $e($line['codigo_sunat']?:'Sin código') ?></p></div>
                            <?= renderSelect('Afectación tributaria','afectacion['.$lineId.']','calculator',AfectacionFiscal::options($line['afectacion_igv']??null),'data-fiscal-class aria-label="Afectación tributaria de partida '.$lineId.'"') ?>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    <div id="fiscal-preview-result" hidden aria-live="polite" class="fiscal-result border border-slate-200 dark:border-slate-700 rounded-lg">
                        <div class="historia-grid three">
                        <?php foreach(['gravadas'=>'Base gravada','exoneradas'=>'Base exonerada','inafectas'=>'Base inafecta','base'=>'Base total','igv'=>'IGV','total'=>'Total'] as $key=>$label): ?>
                            <div><p class="text-sm text-slate-500 dark:text-slate-400"><?= $label ?></p><strong data-fiscal-total="<?= $key ?>"></strong></div>
                        <?php endforeach; ?>
                        </div>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </section>
        <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/preparacion_fiscal.css?v=<?= assetVersion('public/assets/css/preparacion_fiscal.css') ?>">
        <script src="/Clinica_Saas/public/assets/js/preparacion_fiscal.js?v=<?= assetVersion('public/assets/js/preparacion_fiscal.js') ?>" defer></script>
        <?php endif; ?>
        <div class="historia-actions fiscal-footer-actions"><a href="<?= $back ?>" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a><?php if(isset($fiscalPreview) && $fiscalPreview['motivo_bloqueo']===null): ?><button type="submit" form="fiscal-preview-form" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="calculator" class="w-4 h-4 mr-2"></i>Calcular preparación</button><?php endif; ?></div>
    </div>
</div>

<script src="/Clinica_Saas/public/assets/js/historia_clinica.js?v=<?= assetVersion('public/assets/js/historia_clinica.js') ?>" defer></script>
