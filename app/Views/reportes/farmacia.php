<?php
$esc=static fn($v)=>htmlspecialchars((string)($v??'—'),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$printParts=explode(' ',trim((string)$reportMetadata['impresion']),2);
$printDate=$printParts[0];$printHour=$printParts[1]??'—';
$f=$result['filters'];$columns=$reportDefinition['columns'];
$warehouse='Todos los almacenes';
foreach($reportWarehouses as $a)if((int)$a['id_almacen']===(int)$f['almacen']){$warehouse=$a['nombre'];break;}
if($f['almacen']&&$warehouse==='Todos los almacenes')$warehouse='Almacén '.$f['almacen'];
$fmtDate=static fn(string $s):string=>implode('/',array_reverse(explode('-',$s)));
$summaryValue=static function(string $key,mixed $value)use($kind):string{
    if($value===null)return '—';
    return $key==='total'?(string)$value:FarmaciaReportesService::format($key,$value,$kind);
};
?>
<!doctype html><html lang="es"><head><meta charset="UTF-8"><style><?= file_get_contents(dirname(__DIR__,3).'/public/assets/css/reporte_farmacia_pdf.css') ?></style></head><body>
<header><strong><?= $esc($reportMetadata['clinica']) ?> · <?= $esc($reportMetadata['sede']) ?></strong><h1>Reportes de Farmacia — <?= $esc($reportDefinition['title']) ?></h1></header>
<div class="info">
<table class="report-meta"><tbody><tr>
<td>
<p><b>Usuario:</b> <?= $esc($reportMetadata['usuario']) ?></p>
<p><b><?= $f['desde']?'Periodo:':'Fecha de consulta:' ?></b> <?= $f['desde']?$esc($fmtDate($f['desde']).' al '.$fmtDate($f['hasta'])):$esc($reportMetadata['impresion']) ?></p>
<?php if(!empty($reportDefinition['warehouse'])): ?><p><b>Almacén:</b> <?= $esc($warehouse) ?></p><?php endif; ?>
<?php if($f['estado']!==''): ?><p><b>Estado:</b> <?= $esc($reportDefinition['states'][$f['estado']]??$f['estado']) ?></p><?php endif; ?>
</td><td>
<p><b>Fecha de impresión:</b> <?= $esc($printDate) ?></p>
<p><b>Hora de impresión:</b> <?= $esc($printHour) ?></p>
<p><b>Total de registros:</b> <?= $esc($result['total']) ?></p>
<?php if(!empty($reportDefinition['order'])): ?><p><b>Orden:</b> <?= $f['orden']==='menor'?'Menor salida neta':'Mayor salida neta' ?></p><?php endif; ?>
</td></tr></tbody></table>
<?php if($f['q']!==''): ?><p class="report-search"><b>Búsqueda:</b> <?= $esc($f['q']) ?></p><?php endif; ?>
<?php if(!empty($reportDefinition['note'])): ?><p class="note"><?= $esc($reportDefinition['note']) ?></p><?php endif; ?>
</div>
<table class="summary"><tbody><tr><?php foreach($reportDefinition['cards'] as $key=>$label): ?><td><?= $esc($label) ?><strong><?= $esc($summaryValue($key,$result['stats'][$key]??null)) ?></strong></td><?php endforeach; ?></tr></tbody></table>
<h2>Resultados de la consulta</h2><table><thead><tr><?php foreach($columns as $label): ?><th><?= $esc($label) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php if(!$result['rows']): ?><tr><td colspan="<?= count($columns) ?>">No se encontraron registros.</td></tr><?php else: foreach($result['rows'] as $i=>$row): ?><tr<?= $i%2?' class="alt"':'' ?>><?php foreach($columns as $key=>$label): ?><td><?= $esc(FarmaciaReportesService::format($key,$row[$key]??null,$kind)) ?></td><?php endforeach; ?></tr><?php endforeach; endif; ?>
</tbody></table><footer>Documento confidencial · <?= $esc($reportMetadata['clinica']) ?> · <?= $esc($reportMetadata['sede']) ?></footer></body></html>
