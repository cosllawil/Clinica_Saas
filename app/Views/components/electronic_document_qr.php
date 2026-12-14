<?php
// El origen del documento determina el QR; una simulación nunca usa un QR fiscal.
require_once __DIR__.'/../../Services/ElectronicDocumentQr.php';
$qr = '';
$isLocalNote = isset($localNote) && is_array($localNote);
try {
    if ($isLocalNote) {
        // Payload deliberadamente incompatible con el formato fiscal SUNAT.
        // No contiene datos personales, RUC ni huellas digitales inventadas.
        $payload = implode('|', [
            'DEMO SIN VALIDEZ TRIBUTARIA',
            (string)$localNote['type'],
            (string)$testPrint['serie'].'-'.(string)$testPrint['numero'],
            (string)$localNote['reference'],
            (string)$localNote['currency'],
            number_format((float)$localNote['total'], 2, '.', ''),
        ]);
        $qr = ElectronicDocumentQr::dataUri($payload);
    } else {
        $qr = ElectronicDocumentQr::fromXml($doc);
    }
}
catch (Throwable $error) { error_log('QR electrónico: '.get_class($error)); }
$qrLabel = match ($documentType) {
    'Factura electrónica' => 'la factura electrónica',
    'Boleta electrónica' => 'la boleta electrónica',
    'Nota de crédito' => 'la nota de crédito electrónica',
    default => 'la nota de débito electrónica',
};
?>
<section class="electronic-ticket-qr">
    <div>Representación impresa de <?= $e($qrLabel) ?></div>
    <div>Gracias por su preferencia</div>
    <?php if ($qr !== ''): ?>
        <img src="<?= $e($qr) ?>" alt="Código QR del comprobante de prueba" width="120" height="120">
    <?php else: ?>
        <div class="electronic-ticket-qr-unavailable">QR no disponible para este documento.</div>
    <?php endif; ?>
    <div>Documento de prueba sin validez tributaria.</div>
    <div>Información SUNAT: www.sunat.gob.pe</div>
</section>
