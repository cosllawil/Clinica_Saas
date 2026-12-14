<?php
$ticketCaja = $ticketCaja ?? false;
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$words = static function (int $n) use (&$words): string {
    $small = ['CERO','UNO','DOS','TRES','CUATRO','CINCO','SEIS','SIETE','OCHO','NUEVE','DIEZ','ONCE','DOCE','TRECE','CATORCE','QUINCE','DIECISÉIS','DIECISIETE','DIECIOCHO','DIECINUEVE','VEINTE','VEINTIUNO','VEINTIDÓS','VEINTITRÉS','VEINTICUATRO','VEINTICINCO','VEINTISÉIS','VEINTISIETE','VEINTIOCHO','VEINTINUEVE'];
    $tens = [3=>'TREINTA',4=>'CUARENTA',5=>'CINCUENTA',6=>'SESENTA',7=>'SETENTA',8=>'OCHENTA',9=>'NOVENTA'];
    $hundreds = [1=>'CIENTO',2=>'DOSCIENTOS',3=>'TRESCIENTOS',4=>'CUATROCIENTOS',5=>'QUINIENTOS',6=>'SEISCIENTOS',7=>'SETECIENTOS',8=>'OCHOCIENTOS',9=>'NOVECIENTOS'];
    $apocope = static fn(string $w): string => preg_replace(['/VEINTIUNO$/u','/UNO$/u'], ['VEINTIÚN','UN'], $w);
    if ($n < 30) return $small[$n];
    if ($n < 100) return $tens[intdiv($n,10)].($n%10?' Y '.$words($n%10):'');
    if ($n === 100) return 'CIEN';
    if ($n < 1000) return $hundreds[intdiv($n,100)].($n%100?' '.$words($n%100):'');
    if ($n < 1000000) { $q=intdiv($n,1000); return ($q===1?'MIL':$apocope($words($q)).' MIL').($n%1000?' '.$words($n%1000):''); }
    $q=intdiv($n,1000000); return ($q===1?'UN MILLÓN':$apocope($words($q)).' MILLONES').($n%1000000?' '.$words($n%1000000):'');
};
$amount = explode('.', number_format((float)($ticketCaja ? $venta['importe_paciente'] : $venta['total']), 2, '.', ''));
$integer = (int)$amount[0];
$totalWords = preg_replace(['/VEINTIUNO$/u','/UNO$/u'], ['VEINTIÚN','UN'], $words($integer)).' CON '.$amount[1].'/100 '.($integer===1?'SOL':'SOLES');
$money = static fn($value) => 'S/ '.number_format((float)$value, 2, '.', '');
$fechaOriginal = (string)($venta['fecha'] ?? '');
$fechaTimestamp = $fechaOriginal !== '' ? strtotime($fechaOriginal) : false;
$fechaTicket = $fechaTimestamp !== false ? date('d/m/Y H:i:s', $fechaTimestamp) : $fechaOriginal;
if (in_array($_GET['formato'] ?? '', ['a4','a5'], true)) {
    require __DIR__.'/pos_pago_a4.php';
    return;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title><?= $ticketCaja ? 'Ticket de Cobro' : 'Ticket de Venta' ?></title><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_ticket.css?v=<?= assetVersion('public/assets/css/farmacia_ticket.css') ?>"></head><body><main class="ticket"><header><div class="hospital-info"><div class="hospital-name"><?= $e($venta['clinica']) ?></div><?php foreach (['correo'=>'hospital-web','direccion'=>'hospital-address','telefono'=>'hospital-phone'] as $field=>$class): $value=trim((string)($venta['sede_'.$field]??'')); if($value==='')$value=trim((string)($venta['clinica_'.$field]??'')); if($value!==''): ?><div class="<?= $e($class) ?>"><?= $e(($field==='telefono'?'Teléfono: ':'').$value) ?></div><?php endif; endforeach; ?></div><h2><?= $ticketCaja ? 'COBROS DE CAJA' : 'VENTA DE FARMACIA' ?></h2><b><?= $ticketCaja ? 'RECIBO' : 'VENTA' ?> N.º <?= $e($venta['numero']) ?></b></header><p><b>Fecha:</b> <?= $e($fechaTicket) ?><br><b><?= $ticketCaja ? 'Paciente' : 'Cliente' ?>:</b> <?= $e($venta['cliente']) ?><br><b>Financiador:</b> <?= $e($venta['financiador']) ?><?php if($ticketCaja && !empty($venta['codigo_cita'])): ?><br><b>Cita:</b> <?= $e($venta['codigo_cita']) ?><?php endif; ?><?php if($venta['receta_id']):?><br><b>Receta:</b> <?= $e(str_pad((string)$venta['receta_id'],8,'0',STR_PAD_LEFT)) ?><?php endif;?></p><table><thead><tr><th><?= $ticketCaja ? 'Prestación' : 'Medicamento' ?></th><th>Cant.</th><th>Importe</th></tr></thead><tbody><?php foreach($venta['items'] as $r):?><tr><td><?= $e($ticketCaja ? str_replace('_',' ',$r['concepto']) : $r['concepto']) ?></td><td><?= $e($ticketCaja ? (string)$r['cantidad'] : rtrim(rtrim($r['cantidad'],'0'),'.')) ?></td><td><?= $e($ticketCaja ? number_format((float)$r['subtotal'],2,'.','') : $r['subtotal']) ?></td></tr><?php endforeach;?></tbody></table><?php require __DIR__.'/../components/pos_payment_summary.php'; ?>
<footer class="ticket-footer">
  <div class="amount-words"><?= $e($totalWords) ?></div>
  <div><b><?= $ticketCaja ? 'Caja' : 'Farmacia' ?>:</b> <?= $e($ticketCaja ? $venta['caja_nombre'] : ($venta['farmacia_nombre'] ?? 'FARMACIA')) ?></div>
  <div><b>Usuario:</b> <?= $e(($venta['usuario_nombre'] ?? '') ?: '—') ?></div>
  <div><b>Fecha impresión:</b> <span id="print-date"></span></div>
</footer></main><script src="/Clinica_Saas/public/assets/js/farmacia_ticket.js?v=<?= assetVersion('public/assets/js/farmacia_ticket.js') ?>" defer></script></body></html>
