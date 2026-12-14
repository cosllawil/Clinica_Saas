<?php
$stockValue = (float)$stock;
$stockLimit = isset($stockMinimum) && is_numeric($stockMinimum) ? max(0, (float)$stockMinimum) : 1;
$stockClass = $stockValue <= 0 ? 'stock-zero' : (!empty($stockReference) ? 'stock-reference' : ($stockValue <= $stockLimit ? 'stock-one' : 'stock-many'));
?>
<span class="badge catalog-stock <?= $stockClass ?>"><?= rtrim(rtrim(number_format($stockValue, 2, '.', ''), '0'), '.') ?></span>
<?php unset($stockMinimum, $stockReference, $stockValue, $stockLimit, $stockClass); ?>
