<?php
require_once __DIR__.'/../../Core/VisibleText.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$localNote = !empty($renderPdf) && is_array($testPrint['localNote'] ?? null) ? $testPrint['localNote'] : null;
if ($localNote === null) {
$doc=new DOMDocument();
if(!$doc->loadXML($testPrint['xml'],LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING) || $doc->doctype){
    if (!empty($renderPdf)) throw new DomainException('XML no válido.');
    AccessResponse::deny(404,'XML no válido.');
}
$xp=new DOMXPath($doc);
$v=static fn(string $path): string => (string)$xp->evaluate('string('.$path.')');
$renderPdf = !empty($renderPdf);
$a4=$renderPdf || in_array($_GET['formato']??'',['a4','a5'],true);
require_once __DIR__.'/../../Services/SandboxPdfService.php';
$documentType=SandboxPdfService::documentType($doc);
$portrait=$a4 && $documentType!=='Boleta electrónica';
$isNote=in_array($documentType,['Nota de crédito','Nota de débito'],true);
$related=$v('/*/*[local-name()="BillingReference"]/*[local-name()="InvoiceDocumentReference"]/*[local-name()="ID"]');
if (preg_match('/^(.+)-([0-9]+)$/D',$related,$parts)) $related=VisibleText::comprobante($parts[1],$parts[2]);
$reason=$v('/*/*[local-name()="DiscrepancyResponse"]/*[local-name()="Description"]');
$xmlCustomer=$v('/*/*[local-name()="AccountingCustomerParty"]//*[local-name()="RegistrationName"]');
$xmlReasonCode=$v('/*/*[local-name()="DiscrepancyResponse"]/*[local-name()="ResponseCode"]');
$lines=[];
foreach ($xp->query('/*/*[local-name()="InvoiceLine" or local-name()="CreditNoteLine" or local-name()="DebitNoteLine"]') as $line) {
    $get=static fn(string $path): string => trim((string)$xp->evaluate('string('.$path.')',$line));
    $description=$get('./*[local-name()="Item"]/*[local-name()="Description"]');
    $quantity=$get('./*[local-name()="InvoicedQuantity" or local-name()="CreditedQuantity" or local-name()="DebitedQuantity"]');
    $net=(float)$get('./*[local-name()="LineExtensionAmount"]');
    $lineTax=(float)$xp->evaluate('sum(./*[local-name()="TaxTotal"]/*[local-name()="TaxAmount"])',$line);
    $lines[]=['description'=>$description,'quantity'=>$quantity,'amount'=>$net+$lineTax];
}
$issuer=$v('/*/*[local-name()="AccountingSupplierParty"]//*[local-name()="RegistrationName"]');
$ruc=$v('/*/*[local-name()="AccountingSupplierParty"]//*[local-name()="PartyIdentification"]/*[local-name()="ID"]');
$total=(float)$v('/*/*[local-name()="LegalMonetaryTotal" or local-name()="RequestedMonetaryTotal"]/*[local-name()="PayableAmount"]');
$tax=(float)$v('sum(/*/*[local-name()="TaxTotal"]/*[local-name()="TaxAmount"])');
$subtotal=max(0,$total-$tax);
} else {
    // Local preview only: referential amounts from the original demo receipt; no invented XML, signature or CDR.
    $renderPdf=true; $a4=true; $portrait=true; $isNote=true;
    $documentType=match($localNote['type']){'07'=>'Nota de crédito','08'=>'Nota de débito',default=>throw new DomainException('Tipo no válido.')};
    $related=$localNote['reference']; $reason=$localNote['reason'];
    $total=(float)$localNote['total']; $tax=$localNote['igv'] ?? null; $subtotal=$localNote['subtotal'] ?? null;
    $issuer=$pdfBrand['nombre_comercial']; $ruc='';
    $lines=[['description'=>$reason.' — '.$localNote['support'],'quantity'=>'1','amount'=>$total]];
}
$currency=$localNote !== null ? ($localNote['currency']==='PEN'?'S/':$localNote['currency']) : 'S/';

$emisionRaw=trim((string)($testPrint['fecha'] ?? ''));
try{$emision=$emisionRaw!==''?new DateTimeImmutable($emisionRaw,new DateTimeZone('America/Lima')):new DateTimeImmutable('now',new DateTimeZone('America/Lima'));}
catch(Throwable $error){$emision=new DateTimeImmutable('now',new DateTimeZone('America/Lima'));}
$printTime=new DateTimeImmutable('now',new DateTimeZone('America/Lima'));
require_once __DIR__.'/../../Services/PrintBrandService.php';
if ($renderPdf) {
    $receta = $pdfBrand['receta'];
    $marcaReceta = $pdfBrand['marcaReceta'];
} else {
$db=Database::connection();
$clinic=(int)($_SESSION['clinica_id']??0);$branch=(int)($_SESSION['sede_id']??0);
$q=$db->prepare('SELECT c.nombre_comercial clinica,c.correo clinica_correo,c.direccion clinica_direccion,c.telefono clinica_telefono,s.correo sede_correo,s.direccion sede_direccion,s.telefono sede_telefono FROM clinicas c JOIN sedes s ON s.clinica_id=c.id_clinica AND s.id_sede=? WHERE c.id_clinica=?');
$q->execute([$branch,$clinic]);$receta=$q->fetch(PDO::FETCH_ASSOC);
if(!$receta){AccessResponse::deny(404,'Clínica o sede no disponible.');return;}
$marcaReceta=PrintBrandService::forClinic($db,$clinic);
 }
if($a4){
    require __DIR__.'/../components/a4_brand_data.php';
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $e($documentType) ?> — Comprobante de prueba</title>
<?php if($renderPdf): ?>
<meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'unsafe-inline'; script-src 'unsafe-inline'; img-src data:;">
<style><?= file_get_contents(__DIR__.'/../../../public/assets/css/receta_a4.css') ?></style>
<style><?= file_get_contents(__DIR__.'/../../../public/assets/css/receta_a5.css') ?></style>
<?php if($portrait): ?><style><?= file_get_contents(__DIR__.'/../../../public/assets/css/electronic_a4_portrait.css') ?></style><?php endif; ?>
<script><?= file_get_contents(__DIR__.'/../../../public/assets/js/receta_a4.js') ?></script>
<?php elseif($a4): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a4.css?v=<?= assetVersion('public/assets/css/receta_a4.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a5.css?v=<?= assetVersion('public/assets/css/receta_a5.css') ?>">
<?php if($portrait): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/electronic_a4_portrait.css?v=<?= assetVersion('public/assets/css/electronic_a4_portrait.css') ?>"><?php endif; ?>
<script defer src="/Clinica_Saas/public/assets/js/receta_a4.js?v=<?= assetVersion('public/assets/js/receta_a4.js') ?>"></script>
<?php else: ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_ticket.css?v=<?= assetVersion('public/assets/css/farmacia_ticket.css') ?>">
<?php endif; ?>
<?php if(!$renderPdf): ?><script defer src="/Clinica_Saas/public/assets/js/ticket_print_date.js?v=<?= assetVersion('public/assets/js/ticket_print_date.js') ?>"></script><?php endif; ?>

</head><body>
<?php if($a4): ?>
<main class="ticket-container rx-page rx-a5 rx-payment<?= $portrait ? ' rx-electronic-a4' : '' ?>">
    <?php require __DIR__.'/../components/a4_brand_header.php'; ?>
    <?php $bannerDocumentType=$documentType; $bannerEnvironment=$localNote!==null?'LOCAL':'BETA'; require __DIR__.'/../components/electronic_document_banner.php'; ?>
    <div class="rx-meta">
        <div><?= $icon('ticket') ?> <b>Comprobante:</b> <strong><?= $e(VisibleText::comprobante($testPrint['serie'] ?? '', $testPrint['numero'] ?? '')) ?></strong></div>
        <div><?= $icon('calendar-days') ?> <b>Fecha:</b> <?= $e($emision->format('d/m/Y')) ?><span class="rx-meta-separator"></span><?= $icon('clock') ?> <b>Hora:</b> <?= $e($emision->format('H:i:s')) ?></div>
    </div>
    <div class="rx-table-shell"><table class="rx-patient"><colgroup><col><col><col><col></colgroup><tbody>
        <tr><th><?= $icon('user-round-cog') ?> <?= $localNote !== null ? 'Clínica:' : 'Emisor XML:' ?></th><td><?= $e($issuer !== '' ? $issuer : 'No identificado') ?></td><th><?= $icon('id-card') ?> RUC:</th><td><?= $e($ruc !== '' ? $ruc : '—') ?></td></tr>
        <tr><th><?= $icon('shield-check') ?> Estado:</th><td><?= $e(VisibleText::format($testPrint['estado'] ?? 'PENDIENTE')) ?></td><th><?= $icon('file-lines') ?> Código:</th><td><?= $e(trim((string)($testPrint['codigo'] ?? '')) !== '' ? $testPrint['codigo'] : '—') ?></td></tr>
        <tr><th><?= $icon('badge-check') ?> Ambiente:</th><td><?= $localNote !== null ? 'Simulación local' : 'Sandbox / Pruebas' ?></td><th><?= $icon('file-text') ?> Respuesta:</th><td><?= $e(trim((string)($testPrint['mensaje'] ?? '')) !== '' ? $testPrint['mensaje'] : 'Sin respuesta registrada.') ?></td></tr>
        <?php if($isNote): ?><tr><th>Documento relacionado:</th><td><?= $e($related) ?></td><th>Motivo:</th><td><?= $e(isset($testPrint['caja_note_reason'])?($xmlReasonCode.' - '.$testPrint['caja_note_reason']):$reason) ?></td></tr><?php endif; ?>
        <?php if($localNote !== null || isset($testPrint['caja_note_reason'])): ?><tr><th>Paciente / cliente:</th><td colspan="3"><?= $e($localNote !== null ? $localNote['patient'] : $xmlCustomer) ?></td></tr><?php endif; ?>
        <?php if($localNote === null && isset($testPrint['caja_note_reason'])): ?><tr><th>Sustento:</th><td colspan="3"><?= $e($reason) ?></td></tr><?php endif; ?>
    </tbody></table></div>
    <div class="rx-table-shell rx-med-shell"><table class="rx-meds rx-payment-items"><colgroup><col><col><col></colgroup><thead><tr><th>CONCEPTO</th><th>CANT.</th><th>IMPORTE</th></tr></thead><tbody>
        <?php foreach($lines as $index=>$item): ?><tr><td><?= $portrait ? ($index+1).'. ' : '' ?><?= $e($item['description']) ?></td><td><?= $e($item['quantity']) ?></td><td><?= $e($currency) ?> <?= $e(number_format($item['amount'],2)) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <section class="rx-bottom">
        <?php if($portrait): ?><?php require __DIR__.'/../components/electronic_document_qr.php'; ?><?php endif; ?>
        <div class="rx-note-block"><div class="rx-print-date">Fecha y hora de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div><div class="rx-note"><?= $icon('circle-info') ?><span><?= $localNote !== null ? 'Documento sin validez tributaria. Emisión simulada local, sin firma digital ni envío a SUNAT.' : 'No constituye comprobante tributario ni registra un pago. Documento referencial generado solo para pruebas del ambiente Sandbox.' ?></span></div></div>
        <div class="total"><div class="total-row"><span>Subtotal</span><span><?= $subtotal === null ? '—' : $e($currency.' '.number_format($subtotal,2)) ?></span></div><div class="total-row"><span>IGV</span><span><?= $tax === null ? '—' : $e($currency.' '.number_format($tax,2)) ?></span></div><div class="total-row total-paid"><span>Total</span><span><?= $e($currency) ?> <?= $e(number_format($total,2)) ?></span></div></div>
    </section>
    <div class="rx-pagination" hidden></div>
    <div class="rx-footer" aria-hidden="true"></div>
</main>
<?php else: ?>
<main class="ticket">
<header><div class="hospital-info"><div class="hospital-name"><?= $e($receta['clinica']) ?></div><?php foreach(['correo'=>'hospital-web','direccion'=>'hospital-address','telefono'=>'hospital-phone'] as $field=>$class): $value=trim((string)($receta['sede_'.$field]??''))?:trim((string)($receta['clinica_'.$field]??''));if($value!==''): ?><div class="<?= $e($class) ?>"><?= $e(($field==='telefono'?'Teléfono: ':'').$value) ?></div><?php endif; endforeach; ?></div><h2><?= $e(mb_strtoupper($documentType)) ?></h2><b>N.º <?= $e(VisibleText::comprobante($testPrint['serie'], $testPrint['numero'])) ?></b><p><strong>SIN VALIDEZ TRIBUTARIA — SANDBOX</strong></p></header>
<p><b>Fecha:</b> <?= $e($emision->format('d/m/Y H:i:s')) ?><br><b>Emisor XML:</b> <?= $e($issuer) ?><br><b>RUC:</b> <?= $e($ruc) ?><br><b>Estado:</b> <?= $e(VisibleText::format($testPrint['estado']??'')) ?><br><b>Código:</b> <?= $e($testPrint['codigo']??'—') ?></p>
<table><thead><tr><th>Concepto</th><th>Cant.</th><th>Importe</th></tr></thead><tbody><?php foreach($lines as $item): ?><tr><td><?= $e($item['description']) ?></td><td><?= $e($item['quantity']) ?></td><td><?= $e(number_format($item['amount'],2)) ?></td></tr><?php endforeach; ?></tbody></table>
<div class="total"><div class="total-row"><span>Subtotal</span><span>S/ <?= $e(number_format($subtotal,2)) ?></span></div><div class="total-row"><span>IGV</span><span>S/ <?= $e(number_format($tax,2)) ?></span></div><div class="total-row total-paid"><span>Total</span><span>S/ <?= $e(number_format($total,2)) ?></span></div></div>
<?php require __DIR__.'/../components/electronic_document_qr.php'; ?>
<footer class="ticket-footer"><div><b>Respuesta:</b> <?= $e($testPrint['mensaje']??'—') ?></div><div>No constituye comprobante tributario ni registra un pago.</div><div><b>Fecha impresión:</b> <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div></footer></main>
<?php endif; ?>
</body></html>
