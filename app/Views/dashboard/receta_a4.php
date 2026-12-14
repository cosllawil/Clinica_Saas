<?php
// Plantilla institucional compartida por receta, orden e insumos.
$isOrder = ($kind ?? 'receta') === 'orden';
$isSupply = ($kind ?? 'receta') === 'insumos';
$isInter = ($kind ?? '') === 'interconsulta';
$isHosp = ($kind ?? '') === 'hospitalizacion';
$documentTitle = $isHosp ? 'HOSPITALIZACIÓN' : ($isInter ? 'INTERCONSULTA MÉDICA' : ($isSupply ? 'INSUMOS MÉDICOS' : ($isOrder ? 'ORDEN MÉDICA' : 'RECETA MÉDICA')));
$documentSubtitle = $isHosp ? 'FORMATO DE SOLICITUD MÉDICA' : ($isInter ? 'FORMATO DE SOLICITUD DE INTERCONSULTA' : ($isSupply ? 'FORMATO DE INSUMOS UTILIZADOS' : ($isOrder ? 'FORMATO DE PROCEDIMIENTOS Y EXÁMENES' : 'FORMATO DE PRESCRIPCIÓN MÉDICA')));
$documentNumber = ($isOrder || $isSupply || $isInter || $isHosp) ? (string)$receta['numero_atencion'] : str_pad((string)$receta['id_receta'],8,'0',STR_PAD_LEFT);

require __DIR__.'/../components/a4_brand_data.php';
$firma=$localImage($firmaReceta??'', 'uploads/firmas');
$documentFormat=(string)($formato??'a4');
$isA5=$documentFormat==='a5';
// A5: conservar los iconos de contacto institucional y del aviso informativo.
if ($isA5) {
    $institutionalIcon=$icon;
    $icon=static fn(string $name): string => in_array($name,['envelope','location-dot','phone','circle-info'],true) ? $institutionalIcon($name) : '';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $e($documentTitle) ?></title>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a4.css?v=<?= assetVersion('public/assets/css/receta_a4.css') ?>">
<?php if($isA5): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/receta_a5.css?v=<?= assetVersion('public/assets/css/receta_a5.css') ?>"><?php endif; ?>
<script defer src="/Clinica_Saas/public/assets/js/receta_a4.js?v=<?= assetVersion('public/assets/js/receta_a4.js') ?>"></script>
<script defer src="/Clinica_Saas/public/assets/js/ticket_print_date.js?v=<?= assetVersion('public/assets/js/ticket_print_date.js') ?>"></script>
<?php if($isInter || $isHosp): ?>
<style>
.rx-inter-fields{display:grid;grid-template-columns:minmax(0,38fr) minmax(0,62fr);gap:6px 10px;}
.rx-inter-field{display:flex;align-items:center;gap:7px;min-width:0;padding:6px 9px;border:1px solid #a3c8e6;border-radius:7px;background:#f8fbfd;color:#101b2b;font-size:14px;line-height:1.3;}
.rx-inter-field .rx-icon{color:#0878b7;flex-shrink:0;width:16px;height:16px;}
.rx-inter-field span{min-width:0;overflow-wrap:anywhere;}
.rx-inter-field b{color:#075486;}
</style>
<?php endif; ?>
</head><body><main class="ticket-container rx-page<?= $isA5 ? ' rx-a5' : '' ?>" data-rx-format="<?= $e($documentFormat) ?>">
<?php require __DIR__.'/../components/a4_brand_header.php'; ?>
<div class="rx-banner"><h1><?= $e($documentTitle) ?></h1><p><?= $e($documentSubtitle) ?></p></div>
<div class="rx-meta"><div><?= $icon('clipboard-list') ?> <b><?= ($isSupply || $isInter || $isHosp) ? 'N.º Atención:' : ($isOrder ? 'Orden N.º:' : 'Receta N.º:') ?></b> <strong><?= $e($documentNumber) ?></strong></div><div><?= $icon('calendar-days') ?> <b><?= $isHosp ? 'Fecha prevista:' : 'Fecha:' ?></b> <?= $e($isHosp ? $hospitalDate($hospitalPrint['fecha_prevista']??'','d/m/Y') : date('d/m/Y',strtotime($receta['fecha']))) ?><?php if(!$isHosp): ?><span class="rx-meta-separator"></span><?= $icon('clock') ?> <b>Hora:</b> <?= $e(date('H:i',strtotime($receta['fecha']))) ?><?php endif; ?></div></div>
<div class="rx-table-shell"><table class="rx-patient"><colgroup><col><col><col><col></colgroup><tbody>
<tr><th><?= $icon('user') ?> Paciente:</th><td><?= $e($receta['paciente']) ?></td><th><?= $icon('id-card') ?> DNI:</th><td><?= $e($receta['numero_documento']?:'—') ?></td></tr>
<tr><th><?= $icon('folder') ?> N.º Historia:</th><td><?= $e($receta['historia_clinica']) ?></td><th><?= $icon('square-plus') ?> N.º Atención:</th><td><?= $e($receta['numero_atencion']) ?></td></tr>
<?php if(!$isInter && !$isHosp): ?><tr><th><?= $icon('stethoscope') ?> Médico:</th><td><?= $e($receta['medico']) ?></td><th><?= $icon('briefcase-medical') ?> Servicio:</th><td><?= $e($isHosp ? VisibleText::format($hospitalValue('servicio_nombre')) : ($receta['servicio']?:'Atención médica')) ?></td></tr>
<?php endif; ?>
<?php if($isInter): ?>
<tr><th>N.º Cuenta:</th><td><?= $e($interPrint['cuenta']??'—') ?></td><th>Tipo de seguro:</th><td><?= $e($interValue($interPrint['seguro']??'')) ?></td></tr>
<?php endif; ?>
<?php if($isHosp): ?>
<tr><th><?= $icon('ticket') ?> N.º Cuenta:</th><td><?= $e($hospitalValue('cuenta')) ?></td><th><?= $icon('shield-check') ?> Tipo de seguro:</th><td><?= $e(VisibleText::format($hospitalValue('seguro'))) ?></td></tr>
<tr><th><?= $icon('briefcase-medical') ?> Servicio origen:</th><td><?= $e(VisibleText::format($receta['servicio']??'')) ?></td><th><?= $icon('user') ?> Usuario:</th><td><?= $e($hospitalValue('usuario_registro')) ?></td></tr>
<?php endif; ?>
</tbody></table></div>
<?php if($isHosp): ?>
<div class="rx-table-shell rx-med-shell"><table class="rx-meds"><thead><tr><th>SOLICITUD DE HOSPITALIZACIÓN</th></tr></thead><tbody>
<?php foreach($ticketRows as $item): ?><tr><td style="text-align:left;white-space:normal">
<div class="rx-inter-fields">
<?php foreach([
    ['square-plus','Servicio destino',VisibleText::format($hospitalValue('servicio_nombre'))],
    ['stethoscope','Médico solicitante',$receta['medico']??'—'],
    ['calendar-days','Fecha prevista',$hospitalDate($item['fecha_prevista']??'','d/m/Y')],
    ['clock','Fecha de registro',$hospitalDate($hospitalRegistered,'d/m/Y H:i')],
] as [$fieldIcon,$fieldLabel,$fieldValue]): ?>
<div class="rx-inter-field"><?= $icon($fieldIcon) ?><span><b><?= $e($fieldLabel) ?>:</b> <?= $e($fieldValue) ?></span></div>
<?php endforeach; ?>
</div>
<div style="margin-top:8px;padding:6px 0;border-top:1px solid #a3c8e6"><b style="color:#075486">DIAGNÓSTICO</b><div><?= nl2br($e(VisibleText::format($item['diagnostico_nombre'] ?? ''))) ?></div></div>
<div style="padding:6px 0;border-top:1px solid #a3c8e6"><b style="color:#075486">MOTIVO DE HOSPITALIZACIÓN</b><div><?= nl2br($e(VisibleText::format($item['motivo'] ?? ''))) ?></div></div>
</td></tr><?php endforeach; ?>
</tbody></table></div>
<?php elseif($isInter): ?>
<div class="rx-table-shell rx-med-shell"><table class="rx-meds"><thead><tr><th>SOLICITUD DE INTERCONSULTA</th></tr></thead><tbody>
<?php foreach($ticketRows as $item): ?><tr><td style="text-align:left;white-space:normal">
<div class="rx-inter-fields">
<?php foreach([
    ['briefcase-medical','Servicio origen',$interValue($receta['servicio']??'')],
    ['stethoscope','Médico solicitante',$interValue($item['solicitante']??'')],
    ['square-plus','Servicio destino',$interValue($item['especialidad_nombre']??'')],
    ['calendar-days','Fecha de registro',$interDate($item['fecha_solicitud']??'','d/m/Y H:i')],
] as [$fieldIcon,$fieldLabel,$fieldValue]): ?>
<div class="rx-inter-field"><?= $icon($fieldIcon) ?><span><b><?= $e($fieldLabel) ?>:</b> <?= $e($fieldValue) ?></span></div>
<?php endforeach; ?>
</div>
<div style="margin-top:8px;padding:6px 0;border-top:1px solid #a3c8e6"><b style="color:#075486">MOTIVO DE INTERCONSULTA</b><div><?= nl2br($e($interValue($item['motivo']??''))) ?></div></div>
<?php if(trim((string)($item['resumen_clinico']??''))!==''): ?><div style="padding:6px 0;border-top:1px solid #a3c8e6"><b style="color:#075486">RESUMEN CLÍNICO</b><div><?= nl2br($e($interValue($item['resumen_clinico']))) ?></div></div><?php endif; ?>
<?php if(empty($sameDoctor)): ?><div><b>Colegiatura del solicitante:</b> <?= $e($item['solicitante_colegiatura']??'No registrada') ?></div><?php endif; ?>
</td></tr><?php endforeach; ?>
</tbody></table></div>
<?php else: ?>
<div class="rx-table-shell rx-med-shell"><table class="rx-meds<?= $isSupply ? ' rx-supply' : ($isOrder ? ' rx-order' : '') ?>"><colgroup><col><col><?php if (!$isOrder): ?><col><?php endif; ?><?php if ($isSupply): ?><col><?php endif; ?></colgroup><thead><tr><?php if($isInter): ?><th>ESPECIALIDAD SOLICITADA</th><th>PRIORIDAD</th><th>MOTIVO / RESUMEN CLÍNICO</th><?php elseif($isSupply): ?><th>CÓDIGO</th><th>INSUMO MÉDICO</th><th>CANTIDAD</th><th>UNIDAD / PRESENTACIÓN</th><?php elseif($isOrder): ?><th>CÓDIGO</th><th>PROCEDIMIENTO / EXAMEN</th><?php else: ?><th>MEDICAMENTO</th><th>CANTIDAD</th><th>DOSIS / INDICACIONES</th><?php endif; ?></tr></thead><tbody>
<?php if($isInter): foreach($ticketRows as $item): ?><tr><td><?= $e(VisibleText::format($item['especialidad_nombre'] ?? '')) ?></td><td><?= $e(VisibleText::format($item['prioridad_nombre']??'')) ?></td><td><?= $e(VisibleText::format($item['motivo'] ?? '')) ?><?php if(trim((string)($item['resumen_clinico'] ?? ''))!==''): ?><br><b>Resumen clínico:</b> <?= $e(VisibleText::format($item['resumen_clinico'])) ?><?php endif; ?></td></tr><?php endforeach; elseif($isSupply): foreach($ticketRows as $item): ?><tr><td><?= $e($item['codigo'] ?? '') ?></td><td><?= $e($item['nombre'] ?? '') ?></td><td><?= $e($qty($item['cantidad'])) ?></td><td><?= $e(implode(' / ', array_filter([trim((string)($item['unidad'] ?? '')), trim((string)($item['presentacion'] ?? ''))], static fn($value) => $value !== '')) ?: '—') ?></td></tr><?php endforeach; elseif($isOrder): foreach($ticketRows as $item): ?><tr><td><?= $e($item['codigo'] ?? '') ?></td><td><?= $e($item['nombre'] ?? '') ?><?php if ((float)($item['cantidad'] ?? 1) !== 1.0): ?> (Cantidad: <?= $e($qty($item['cantidad'])) ?>)<?php endif; ?></td></tr><?php endforeach; else: ?>
<?php foreach($medicamentos as $m): ?><tr><td><?= $e(trim(($m['med_Nombre']??'').' '.($m['med_Concen']??''))) ?><?php if(!empty($m['med_FormaFarmaceutica'])): ?> (<?= $e($m['med_FormaFarmaceutica']) ?>)<?php endif; ?></td><td><?= $e($buildQuantityText($m)) ?></td><td><?= $e($buildDose($m)) ?></td></tr><?php endforeach; endif; ?>
</tbody></table></div>
<?php endif; ?>
<section class="rx-bottom"><div class="rx-note-block"><div class="rx-print-date">Fecha y hora de impresión: <span id="ticket-print-date" data-server-time="<?= $e($printTime->getTimestamp()) ?>"><?= $e($printTime->format('d/m/Y H:i:s')) ?></span></div><div class="rx-note"><?= $icon('circle-info') ?><span><?= $isHosp ? $hospitalMessage : ($isInter ? $interMessage : ($isSupply ? 'Documento referencial de los insumos médicos utilizados durante la atención.' : 'Documento referencial. Siga estrictamente las indicaciones del profesional de salud.')) ?></span></div></div><div class="rx-sign"><div class="rx-sign-image"><?php if($firma): ?><img src="<?= $e($firma) ?>" alt="Firma registrada del médico"><?php endif; ?></div><strong><?= $e(trim((string)($receta['medico'] ?? '')) !== '' ? ((($receta['receta_medico_sexo'] ?? '') === 'F' ? 'Dra. ' : ((($receta['receta_medico_sexo'] ?? '') === 'M') ? 'Dr. ' : 'Dr(a). ')) . trim((string)$receta['medico'])) : 'Firma y sello del médico') ?></strong><strong>Colegiatura: <?= $e(trim((string)($receta['receta_medico_colegiatura'] ?? '')) ?: 'No registrada') ?></strong></div></section>
<div class="rx-pagination" hidden></div>
<div class="rx-footer" aria-hidden="true"></div>
</main></body></html>
