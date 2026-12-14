<?php
require_once __DIR__.'/../../Services/BillingPresentation.php';
if (!BillingPresentation::showsSunat()) return;
require_once __DIR__.'/../../Services/SunatProductCatalog.php';
require_once __DIR__.'/../../Core/Database.php';
$code=(string)($sunatProductCode??'');
$options='<option value=""></option>';
if($code!=='') {
    $description=(new SunatProductCatalog(Database::connection()))->description($code);
    $options.='<option selected value="'.htmlspecialchars($code,ENT_QUOTES,'UTF-8').'">'.htmlspecialchars($code.' — '.($description??'Código no disponible'),ENT_QUOTES,'UTF-8').'</option>';
}
$optional = true;
$label = 'Código de Producto SUNAT (UNSPSC)' . ($optional ? ' — Opcional' : '');
$attributes = 'data-sunat-product="1"' . ($optional ? ' data-sunat-optional="1"' : '');
echo renderSelect($label,'codigo_sunat','search',$options,$attributes,'sunat-product-select');
?>
<script src="/Clinica_Saas/public/assets/js/sunat-product.js?v=<?= assetVersion('public/assets/js/sunat-product.js') ?>"></script>
