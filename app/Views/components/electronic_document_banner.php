<?php
// El ambiente debe proceder del comprobante persistido, nunca de la configuración actual ni de GET.
// La vista de pruebas pasa BETA explícitamente; la futura vista real debe pasar el ambiente persistido.
$bannerTypes = [
    'Factura electrónica' => ['FACTURA ELECTRÓNICA', 'COMPROBANTE DE PAGO'],
    'Boleta electrónica' => ['BOLETA ELECTRÓNICA', 'COMPROBANTE DE PAGO'],
    'Nota de crédito' => ['NOTA DE CRÉDITO', 'DOCUMENTO ELECTRÓNICO'],
    'Nota de débito' => ['NOTA DE DÉBITO', 'DOCUMENTO ELECTRÓNICO'],
];
if (!isset($bannerTypes[$bannerDocumentType ?? ''])) {
    throw new DomainException('Tipo de comprobante no válido.');
}
[$bannerTitle, $bannerSubtitle] = $bannerTypes[$bannerDocumentType];
$bannerProduction = ($bannerEnvironment ?? '') === 'PRODUCCION';
if (!$bannerProduction) {
    $bannerSubtitle = $bannerTitle . ' — SIN VALIDEZ TRIBUTARIA';
    $bannerTitle = 'COMPROBANTE DE PRUEBA';
}
?>
<div class="rx-banner<?= $bannerProduction ? ' rx-electronic-production' : '' ?>">
    <h1><?= htmlspecialchars($bannerTitle, ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars($bannerSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
</div>
