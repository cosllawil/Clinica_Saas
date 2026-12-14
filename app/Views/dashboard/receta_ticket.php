<?php
$kind=$kind??'receta';
require_once __DIR__.'/../../Core/VisibleText.php';
$isRecipe=$kind==='receta';
$isInter=$kind==='interconsulta';
$isHosp=$kind==='hospitalizacion';
$documentFormat=(string)($formato??'ticket');
$isA4=$documentFormat==='a4';
$isA5=$documentFormat==='a5';
$isPagedDocument=$isA4||$isA5;
$printTime=new DateTimeImmutable('now', new DateTimeZone('America/Lima'));
$title=match($kind){'orden'=>'ORDEN DE PROCEDIMIENTOS','insumos'=>'INSUMOS UTILIZADOS','interconsulta'=>'INTERCONSULTA MÉDICA','hospitalizacion'=>'HOSPITALIZACIÓN',default=>'RECETA MÉDICA'};
$number=$isRecipe?'RECETA N.º '.str_pad((string)$receta['id_receta'],8,'0',STR_PAD_LEFT):'ATENCIÓN '.$receta['numero_atencion'];
$detailTitle=match($kind){'orden'=>'Procedimiento / Observaciones','insumos'=>'Insumo / Observaciones','interconsulta'=>'Especialidad / Motivo','hospitalizacion'=>'Servicio / Diagnóstico',default=>'Medicamento / Indicaciones'};
$totalLabel=match($kind){'orden'=>'TOTAL PROCEDIMIENTOS:','insumos'=>'TOTAL INSUMOS:','interconsulta'=>'TOTAL INTERCONSULTAS:','hospitalizacion'=>'TOTAL SOLICITUDES:',default=>'TOTAL MEDICAMENTOS:'};
$e=static fn($v)=>htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');
$qty=static function($n){$s=rtrim(rtrim(number_format((float)$n,2,'.',''),'0'),'.');return $s===''?'0':$s;};
$buildDose=static function(array $m): string {
    $parts=[];
    foreach (['dosis','frecuencia','via_administracion','duracion','indicaciones'] as $field) {
        $value=trim((string)($m[$field] ?? ''));
        if ($value!=='') $parts[]=$value;
    }
    return $parts ? implode(' - ', $parts) : '-';
};
$buildMedicationText=static function(array $m): string {
    $parts=[];
    $name=trim((string)($m['med_Nombre'] ?? ''));
    $concen=trim((string)($m['med_Concen'] ?? ''));
    $form=trim((string)($m['med_FormaFarmaceutica'] ?? ''));
    if ($name!=='') $parts[]=$name;
    if ($concen!=='') $parts[]=$concen;
    if ($form!=='') $parts[]=$form;
    return implode(' ', $parts);
};
$buildQuantityText=static function(array $m) use ($qty): string {
    $quantity=$qty($m['cantidad'] ?? 0);
    $form=trim((string)($m['med_FormaFarmaceutica'] ?? ''));
    return trim($quantity . ' ' . $form);
};
if ($isHosp) {
    $hospitalPrint=$hospitalPrint??($ticketRows[0]??[]);
    $hospitalValue=static fn($key)=>trim((string)($hospitalPrint[$key]??'')) ?: '—';
    $hospitalDate=static function($value,$format){$time=trim((string)$value)!==''?strtotime((string)$value):false;return $time!==false?date($format,$time):'—';};
    $hospitalRegistered=$hospitalPrint['created_at']??'';
    $hospitalMessage='Preséntese en el servicio de hospitalización según las indicaciones del médico.';
}
if ($isInter) {
    $interValue=static fn($v)=>trim((string)($v??''))!==''?VisibleText::format((string)$v):'—';
    $interDate=static function($v,$format){$t=trim((string)$v)!==''?strtotime((string)$v):false;return $t!==false?date($format,$t):'—';};
    $interMessage='Preséntese en el servicio de Admisión para la programación de su cita en el servicio solicitado.';
}
if ($isPagedDocument) { require __DIR__ . '/receta_a4.php'; return; }
?><!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $e($title) ?></title><?php if (!$isA4): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/ticket_cita.css?v=<?= assetVersion('public/assets/css/ticket_cita.css') ?>"><?php endif; ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_ticket.css?v=<?= assetVersion('public/assets/css/receta_ticket.css') ?>"><?php if ($isA4): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a4.css?v=<?= assetVersion('public/assets/css/receta_a4.css') ?>"><?php endif; ?></head><body><main class="ticket-container">
<header class="header-box"><div class="hospital-info"><div class="hospital-name"><?= $e($receta['clinica']) ?></div><?php if(($receta['sede_correo'] ?: $receta['clinica_correo'])): ?><div class="hospital-web"><?= $e($receta['sede_correo']?:$receta['clinica_correo']) ?></div><?php endif; ?><div class="hospital-address"><?= $e($receta['sede_direccion']?:$receta['clinica_direccion']) ?></div><div class="hospital-phone">Teléfono: <?= $e($receta['sede_telefono']?:$receta['clinica_telefono']) ?></div></div></header>
<h1 class="ticket-title"><?= $e($title) ?></h1><div class="cupo-box"><?= $e($number) ?></div>
<?php if($isHosp): ?>
<div class="row-inline"><b>Fecha prevista:</b> <?= $e($hospitalDate($hospitalPrint['fecha_prevista']??'','d/m/Y')) ?></div>
<div class="row-inline"><b>Servicio:</b> <?= $e(VisibleText::format($hospitalValue('servicio_nombre'))) ?></div>
<div class="row-inline"><b>Médico:</b> <?= $e($receta['medico']) ?></div>
<hr class="divider">
<div class="row-inline"><b>N.º Historia:</b> <?= $e($receta['historia_clinica']) ?></div>
<div class="row-inline"><b>Paciente:</b> <?= $e($receta['paciente']) ?></div>
<div class="row-inline"><b>DNI:</b> <?= $e($receta['numero_documento']?:'—') ?></div>
<div class="row-inline"><b>N.º Cuenta:</b> <?= $e($hospitalValue('cuenta')) ?></div>
<div class="row-inline"><b>Tipo de seguro:</b> <?= $e(VisibleText::format($hospitalValue('seguro'))) ?></div>
<hr class="divider">
<div class="row-inline"><b>Fecha de registro:</b> <?= $e($hospitalDate($hospitalRegistered,'d/m/Y H:i')) ?></div>
<div class="row-inline"><b>Usuario:</b> <?= $e($hospitalValue('usuario_registro')) ?></div>
<div class="important-card"><div class="icon-col">
        <svg viewBox="0 0 24 24">
          <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zM7 11h2v2H7zm4 0h2v2h-2zm-4 4h2v2H7z" />
          <circle cx="16.5" cy="16.5" r="4.5" fill="#ffffff" stroke="#1a2a3a" stroke-width="1.8" />
          <polyline points="16.5,14 16.5,16.5 18,18" fill="none" stroke="#1a2a3a" stroke-width="1.5" stroke-linecap="round" />
        </svg>
      </div>
      <div class="text-col"><div class="important-header">IMPORTANTE:</div><div class="important-body"><?= $e($hospitalMessage) ?></div></div></div>
<div class="ticket-footer"><div class="conserve-msg">Conserve este ticket</div><div class="print-date">Fecha de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div></div>
<?php elseif($isInter): ?>
<?php foreach($ticketRows as $i=>$item): ?>
<?php if($i>0): ?><hr class="divider"><?php endif; ?>
<div class="row-inline"><b>Fecha:</b> <?= $e($interDate($item['fecha_solicitud']??'','d/m/Y')) ?> <b class="shift">Hora:</b> <?= $e($interDate($item['fecha_solicitud']??'','H:i')) ?></div>
<div class="row-inline"><b>Servicio origen:</b> <?= $e($interValue($receta['servicio']??'')) ?></div>
<div class="row-inline"><b>Médico solicitante:</b> <?= $e($interValue($item['solicitante']??'')) ?></div>
<div class="row-inline"><b>Servicio destino:</b> <?= $e($interValue($item['especialidad_nombre']??'')) ?></div>
<hr class="divider">
<div class="row-inline"><b>N.º Historia:</b> <?= $e($receta['historia_clinica']) ?></div>
<div class="row-inline"><b>Paciente:</b> <?= $e($receta['paciente']) ?></div>
<div class="row-inline"><b>DNI:</b> <?= $e($receta['numero_documento']?:'—') ?></div>
<div class="row-inline"><b>N.º Cuenta:</b> <?= $e($interPrint['cuenta']??'—') ?></div>
<div class="row-inline"><b>Tipo de seguro:</b> <?= $e($interValue($interPrint['seguro']??'')) ?></div>
<hr class="divider">
<div class="row-inline"><b>Motivo:</b> <?= nl2br($e($interValue($item['motivo']??''))) ?></div>
<hr class="divider">
<div class="row-inline"><b>Fecha de registro:</b> <?= $e($interDate($item['fecha_solicitud']??'','d/m/Y H:i')) ?></div>
<?php endforeach; ?>
<div class="important-card"><div class="icon-col">
        <svg viewBox="0 0 24 24">
          <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zM7 11h2v2H7zm4 0h2v2h-2zm-4 4h2v2H7z" />
          <circle cx="16.5" cy="16.5" r="4.5" fill="#ffffff" stroke="#1a2a3a" stroke-width="1.8" />
          <polyline points="16.5,14 16.5,16.5 18,18" fill="none" stroke="#1a2a3a" stroke-width="1.5" stroke-linecap="round" />
        </svg>
      </div>
      <div class="text-col"><div class="important-header">IMPORTANTE:</div><div class="important-body"><?= $e($interMessage) ?></div></div></div>
<div class="ticket-footer"><div class="conserve-msg">Conserve este ticket</div><div class="print-date">Fecha de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div></div>
<?php else: ?>
<div class="row-inline"><b>Fecha:</b> <?= $e(date('d/m/Y',strtotime($receta['fecha']))) ?> <b class="shift">Hora:</b> <?= $e(date('H:i',strtotime($receta['fecha']))) ?></div>
<div class="row-inline"><b>Paciente:</b> <?= $e($receta['paciente']) ?></div><div class="row-inline"><b>DNI:</b> <?= $e($receta['numero_documento']?:'—') ?> <b class="shift">N.º Historia:</b> <?= $e($receta['historia_clinica']) ?></div><div class="row-inline"><b>N.º Atención:</b> <?= $e($receta['numero_atencion']) ?></div><div class="row-inline"><b>Médico:</b> <?= $e($receta['medico']) ?></div><div class="row-inline"><b>Servicio:</b> <?= $e($receta['servicio']?:'Atención médica') ?></div>

<section class="ticket-items-block">
    <?php if($isInter): ?>
    <div class="items-title"><span style="grid-column:1 / -1;text-align:center">INTERCONSULTA</span></div>
    <?php else: ?>
    <div class="items-title"><span><?= $e($detailTitle) ?></span><span>Cant.</span></div>
    <?php endif; ?>
    <?php if($isRecipe): ?>
    <?php foreach($medicamentos as $i=>$m): ?>
        <section class="med">
            <div class="med-main">
                <div class="med-name"><b><?= $i+1 ?>. <?= $e($buildMedicationText($m)) ?></b></div>
                <div class="qty"><b><?= $e($buildQuantityText($m)) ?></b></div>
            </div>
            <div class="instruction"><span class="instruction-label">Dosis:</span> <span class="instruction-value"><?= $e($buildDose($m)) ?></span></div>
        </section>
    <?php endforeach; ?>
    <?php elseif($isInter): ?>
    <?php foreach($ticketRows as $item): ?>
        <section class="med">
            <div class="row-inline"><b>Especialidad:</b> <?= $e(VisibleText::format($item['especialidad_nombre']??'')) ?></div>
            <div class="row-inline"><b>Prioridad:</b> <?= $e(VisibleText::format($item['prioridad_nombre']??'')) ?></div>
            <div class="row-inline"><b>Motivo:</b> <?= nl2br($e($item['motivo']??'')) ?></div>
        </section>
    <?php endforeach; ?>
    <?php else: ?>
    <?php foreach($ticketRows as $i=>$item): ?>
        <section class="med">
            <div class="med-main"><div class="med-name"><b><?= $i+1 ?>. <?= $e(trim(($item['codigo']??'').' - '.($item['nombre']??''),' -')) ?></b></div><div class="qty"><b><?= $e(trim($qty($item['cantidad']).' '.($item['unidad']??''))) ?></b></div></div>
            <?php if(trim((string)($item['observacion']??''))!==''): ?><div class="instruction"><span class="instruction-label">Observación:</span> <?= $e($item['observacion']) ?></div><?php endif; ?>
        </section>
    <?php endforeach; ?>
    <?php endif; ?>
    <?php if(!$isInter): ?><div class="total-row"><span><?= $e($totalLabel) ?></span><span><?= count($isRecipe?$medicamentos:$ticketRows) ?> ÍTEM(S)</span></div><?php endif; ?>
</section>

<?php if($isRecipe): ?><div class="foot"><b>Estado:</b> <?= $e($receta['estado'] === 'EN_ATENCION' ? 'En Atención' : $receta['estado']) ?><div>Fecha de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div><p>Conserve su receta médica</p><small>Presente <?= $isA4 ? 'esta receta' : 'este ticket' ?> en Farmacia para la atención de los medicamentos prescritos.</small></div><?php else: ?><div class="foot"><b>Estado de atención:</b> <?= $e($receta['estado'] === 'EN_ATENCION' ? 'En Atención' : $receta['estado']) ?><div>Fecha de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div><p>Conserve este ticket</p></div><?php endif; ?><?php endif; ?></main><script src="/Clinica_Saas/public/assets/js/ticket_print_date.js?v=<?= assetVersion('public/assets/js/ticket_print_date.js') ?>"></script></body></html>
