<?php
require_once __DIR__.'/../../Services/PrintBrandService.php';
require_once __DIR__.'/../../Core/VisibleText.php';
$e=static fn($v)=>htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');
$marcaReceta=PrintBrandService::forClinic(Database::connection(),(int)($_SESSION['clinica_id']??0));
$i=$delivery['institution']??[];
$receta=['clinica'=>$i['nombre_comercial']??'', 'sede_correo'=>$i['correo']??'', 'sede_direccion'=>$i['direccion']??'', 'sede_telefono'=>$i['telefono']??'', 'clinica_correo'=>'','clinica_direccion'=>'','clinica_telefono'=>''];
require __DIR__.'/../components/a4_brand_data.php';
$documentTitle='DISPENSACIÓN DE MEDICAMENTOS';
$printTime=new DateTimeImmutable('now',new DateTimeZone('America/Lima'));
$qty=static fn($v)=>rtrim(rtrim(number_format((float)$v,2,'.',''),'0'),'.');
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $e($documentTitle) ?> - A5</title>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a4.css?v=<?= assetVersion('public/assets/css/receta_a4.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a5.css?v=<?= assetVersion('public/assets/css/receta_a5.css') ?>">
<script defer src="/Clinica_Saas/public/assets/js/receta_a4.js?v=<?= assetVersion('public/assets/js/receta_a4.js') ?>"></script>
<script defer src="/Clinica_Saas/public/assets/js/ticket_print_date.js?v=<?= assetVersion('public/assets/js/ticket_print_date.js') ?>"></script>
</head><body><main class="ticket-container rx-page rx-a5">
<?php require __DIR__.'/../components/a4_brand_header.php'; ?>
<div class="rx-banner"><h1><?= $e($documentTitle) ?></h1><p>CONSTANCIA DE ENTREGA</p></div>
<div class="rx-meta"><div><?= $icon('clipboard-list') ?> <b>Dispensación N.º:</b> <?= $e(str_pad((string)$delivery['id_dispensacion'],8,'0',STR_PAD_LEFT)) ?></div><div><?= $icon('calendar-days') ?> <b>Fecha:</b> <?= $e(date('d/m/Y h:i A',strtotime($delivery['fecha']))) ?></div></div>
<div class="rx-table-shell"><table class="rx-patient"><colgroup><col><col><col><col></colgroup><tbody>
<tr><th><?= $icon('user') ?> Paciente:</th><td><?= $e($delivery['paciente']) ?></td><th><?= $icon('id-card') ?> DNI:</th><td><?= $e($delivery['numero_documento']??'—') ?></td></tr>
<tr><th><?= $icon('folder') ?> Historia clínica:</th><td><?= $e($delivery['historia_clinica']??'—') ?></td><th><?= $icon('file-text') ?> Receta:</th><td><?= $e(!empty($delivery['receta_id'])?str_pad((string)$delivery['receta_id'],8,'0',STR_PAD_LEFT):'—') ?></td></tr>
<tr><th><?= $icon('shield-check') ?> Financiador:</th><td><?= $e(VisibleText::format($delivery['financiador'])) ?></td><th><?= $icon('badge-check') ?> Estado:</th><td><?= $e(VisibleText::format($delivery['estado'])) ?></td></tr>
<tr><th><?= $icon('user-round-cog') ?> Responsable:</th><td colspan="3"><?= $e($delivery['responsable']) ?></td></tr>
</tbody></table></div>
<div class="rx-table-shell rx-med-shell"><table class="rx-meds"><colgroup><col><col><col></colgroup><thead><tr><th>MEDICAMENTO</th><th>CANTIDAD</th><th>LOTE / ALMACÉN</th></tr></thead><tbody>
<?php foreach($delivery['items'] as $item): ?><tr><td><?= $e($item['medicamento']??'Sin identificar') ?></td><td><?= $e($qty($item['cantidad'])) ?></td><td><?= $e(($item['numero_lote']??'—').' / '.($item['almacen']??'—')) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<section class="rx-bottom"><div class="rx-note-block"><div class="rx-print-date">Fecha y hora de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div><div class="rx-note"><?= $icon('circle-info') ?><span>Constancia de entrega. No acredita pago.</span></div></div></section>
<div class="rx-pagination" hidden></div><div class="rx-footer" aria-hidden="true"></div></main></body></html>
