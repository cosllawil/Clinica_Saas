<?php
require_once __DIR__.'/../../Services/PrintBrandService.php';
require_once __DIR__.'/../../Core/VisibleText.php';
$marcaReceta=PrintBrandService::forClinic(Database::connection(),(int)($_SESSION['clinica_id']??0));
$receta=$venta;
require __DIR__.'/../components/a4_brand_data.php';
$documentTitle=$ticketCaja?'COBROS DE CAJA':'VENTA DE FARMACIA';
$printTime=new DateTimeImmutable('now',new DateTimeZone('America/Lima'));
$qty=static fn($v)=>rtrim(rtrim(number_format((float)$v,6,'.',''),'0'),'.');
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $e($documentTitle) ?> - A5</title>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a4.css?v=<?= assetVersion('public/assets/css/receta_a4.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a5.css?v=<?= assetVersion('public/assets/css/receta_a5.css') ?>">
<script defer src="/Clinica_Saas/public/assets/js/receta_a4.js?v=<?= assetVersion('public/assets/js/receta_a4.js') ?>"></script>
<script defer src="/Clinica_Saas/public/assets/js/ticket_print_date.js?v=<?= assetVersion('public/assets/js/ticket_print_date.js') ?>"></script>
</head><body><main class="ticket-container rx-page rx-a5 rx-payment">
<?php require __DIR__.'/../components/a4_brand_header.php'; ?>
<div class="rx-banner"><h1><?= $e($documentTitle) ?></h1><p>RECIBO INTERNO DE PAGO</p></div>
<div class="rx-meta"><div><?= $icon('clipboard-list') ?> <b>Recibo N.º:</b> <strong><?= $e($venta['numero']) ?></strong></div><div><?= $icon('calendar-days') ?> <b>Fecha:</b> <?= $e($fechaTicket) ?></div></div>
<div class="rx-table-shell"><table class="rx-patient"><colgroup><col><col><col><col></colgroup><tbody>
<tr><th><?= $icon('user') ?> Paciente:</th><td><?= $e($venta['cliente']) ?></td><th><?= $icon('shield-check') ?> Financiador:</th><td><?= $e(VisibleText::format($venta['financiador'])) ?></td></tr>
<tr><th><?= $ticketCaja ? $icon('wallet') . ' Caja:' : $icon('folder-open') . ' Farmacia:' ?></th><td><?= $e($ticketCaja?$venta['caja_nombre']:($venta['farmacia_nombre']??'FARMACIA')) ?></td><th><?= $icon('user-round-cog') ?> Usuario:</th><td><?= $e($venta['usuario_nombre']??'—') ?></td></tr>
<?php if(!empty($venta['codigo_cita'])||!empty($venta['receta_id'])): ?><tr><th><?= $ticketCaja ? $icon('ticket') . ' Cita:' : $icon('file-text') . ' Receta:' ?></th><td colspan="3"><?= $e($ticketCaja?$venta['codigo_cita']:str_pad((string)$venta['receta_id'],8,'0',STR_PAD_LEFT)) ?></td></tr><?php endif; ?>
</tbody></table></div>
<div class="rx-table-shell rx-med-shell"><table class="rx-meds rx-payment-items"><colgroup><col><col><col></colgroup><thead><tr><th><?= $ticketCaja?'PRESTACIÓN':'MEDICAMENTO' ?></th><th>CANTIDAD</th><th>IMPORTE</th></tr></thead><tbody>
<?php foreach($venta['items'] as $r): ?><tr><td><?= $e(VisibleText::format($r['concepto'])) ?></td><td><?= $e($qty($r['cantidad'])) ?></td><td><?= $e($money($r['subtotal'])) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<section class="rx-bottom"><div class="rx-note-block"><div class="rx-print-date">Fecha y hora de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div><div class="rx-note"><?= $icon('circle-info') ?><span><?= $e($totalWords) ?><br>Recibo interno. No constituye comprobante electrónico SUNAT.</span></div></div><?php require __DIR__.'/../components/pos_payment_summary.php'; ?></section>
<div class="rx-pagination" hidden></div><div class="rx-footer" aria-hidden="true"></div>
</main></body></html>
