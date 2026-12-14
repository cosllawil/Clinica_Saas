<?php
// Read-only view of saved outpatient encounters including current encounter. All values are escaped.
$hxEscape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$hxHas = static fn($value): bool => $value !== null && $value !== '';
$hxNumber = static function ($value) use ($hxHas): string {
    if (!$hxHas($value)) return '—';
    $text = (string)$value;
    return preg_match('/^-?\d+\.\d+$/D', $text) ? rtrim(rtrim($text, '0'), '.') : $text;
};
$hxDate = static function ($value, string $format = 'd/m/Y H:i'): string {
    if (!$value) return '—';
    try { return (new DateTimeImmutable((string)$value, new DateTimeZone('America/Lima')))->format($format); }
    catch (Throwable) { return '—'; }
};
$hxMonths = [1=>'Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
$hxStates = ['ABIERTA'=>'Pendiente','EN_ATENCION'=>'En consulta','FINALIZADA'=>'Finalizada','CANCELADA'=>'Cancelada'];
$hxSpecialTitles = ['odontograma'=>'Odontograma / evaluación odontológica','ortodoncia'=>'Seguimiento de Ortodoncia','examen-mental'=>'Examen Mental','psicometria'=>'Psicométricas','ginecologia'=>'Evaluación gineco-obstétrica','pediatria'=>'Evaluación pediátrica'];
$hxLabels = [
    'alergia_anestesicos'=>'Alergia a anestésicos','trastorno_coagulacion'=>'Trastorno de coagulación','enfermedad_cardiovascular'=>'Enfermedad cardiovascular','observaciones_medicas'=>'Observaciones médicas','observaciones'=>'Observaciones',
    'aspecto_actitud'=>'Aspecto y actitud','conciencia_orientacion'=>'Conciencia y orientación','pensamiento_lenguaje'=>'Pensamiento y lenguaje','sensopercepcion'=>'Sensopercepción','afectividad_animo'=>'Afectividad y ánimo','juicio_conciencia'=>'Juicio y conciencia de enfermedad',
    'instrumento'=>'Instrumento','motivo'=>'Motivo de aplicación','actitud'=>'Actitud durante la evaluación','observaciones_conductuales'=>'Observaciones conductuales','validez'=>'Validez','resultados_cuantitativos'=>'Resultados cuantitativos','impacto_diagnostico'=>'Impacto diagnóstico','interpretacion'=>'Interpretación y conclusiones',
    'fur'=>'Fecha de última regla (FUR)','fpp'=>'Fecha probable de parto (FPP)','gestaciones'=>'Gestaciones','partos'=>'Partos','abortos'=>'Abortos','cesareas'=>'Cesáreas','anticonceptivo'=>'Método anticonceptivo','examen_mamas'=>'Examen de mamas','examen_pelvico'=>'Examen pélvico','altura_uterina'=>'Altura uterina','lcf'=>'Latidos cardíacos fetales',
    'semanas_gestacion'=>'Semanas de gestación','peso_nacer'=>'Peso al nacer','apgar'=>'Apgar','percentil_peso_edad'=>'Percentil peso/edad','percentil_talla_edad'=>'Percentil talla/edad','perimetro_cefalico'=>'Perímetro cefálico','vacunacion'=>'Esquema de vacunación','desarrollo_psicomotor'=>'Desarrollo psicomotor',
];
$hxDentalStates = ['state-caries'=>'Caries','state-restored'=>'Restaurado','state-sealant-good'=>'Sellado bueno','state-sealant-bad'=>'Sellado malo','state-absent'=>'Ausente','state-extracted'=>'Extraído','state-to-extract'=>'Por extraer','state-crown-good'=>'Corona buena','state-crown-bad'=>'Corona mala'];
$hxHeading = static function (string $icon, string $title, string $color) use ($hxEscape): void { ?>
    <div class="hx-inner-header"><i data-lucide="<?= $hxEscape($icon) ?>" class="hx-section-icon text-<?= $hxEscape($color) ?>" aria-hidden="true"></i><h4 class="hx-inner-title text-<?= $hxEscape($color) ?>"><?= $hxEscape($title) ?></h4></div>
<?php };
$hxField = static function (string $label, $value) use ($hxEscape, $hxHas): void {
    if (!$hxHas($value)) return;
    if (is_bool($value)) $value = $value ? 'Sí' : 'No'; ?>
    <p class="hx-text-content hx-field"><strong><?= $hxEscape($label) ?>:</strong> <?= $hxEscape($value) ?></p>
<?php };
?>
<div class="historial-scroll hx-history">
<?php if (!empty($historialError)): ?>
    <div class="hx-card hx-history-empty" role="status"><i data-lucide="alert-circle" aria-hidden="true"></i><p class="hx-text-content">No se pudo recuperar el historial de atenciones. Vuelva a cargar la página o contacte al administrador.</p></div>
<?php elseif (empty($historialAtenciones)): ?>
    <div class="hx-card hx-history-empty" role="status"><i data-lucide="history" aria-hidden="true"></i><p class="hx-text-content">El paciente no tiene información clínica guardada en esta sede.</p></div>
<?php else: ?>
    <?php foreach ($historialAtenciones as $hxIndex => $hx):
        $hxLast = $hxIndex === count($historialAtenciones)-1;
        $hxFinal = $hx['estado'] === 'FINALIZADA';
        $hxConsult = $hx['consultaMedica'] ?? [];
        $hxVital = $hx['signosVitales'] ?? [];
        $hxReview = !empty($hxConsult['pendiente_revision']);
        $hxTitle = trim((string)($hx['servicio'] ?? '')) ?: (trim((string)($hx['especialidad'] ?? '')) ?: 'Consulta externa');
        $hxMonth = (int)$hxDate($hx['fecha_ingreso'], 'n');
        $hxVitals = ['Presión arterial (mmHg)'=>$hxNumber($hxVital['presion_sistolica']??null).' / '.$hxNumber($hxVital['presion_diastolica']??null),'Frecuencia cardíaca (lpm)'=>$hxNumber($hxVital['frecuencia_cardiaca']??null),'Frecuencia respiratoria (rpm)'=>$hxNumber($hxVital['frecuencia_respiratoria']??null),'Temperatura (°C)'=>$hxNumber($hxVital['temperatura']??null),'Saturación de oxígeno (%)'=>$hxNumber($hxVital['saturacion_oxigeno']??null),'Glucosa capilar (mg/dL)'=>$hxNumber($hxVital['glucosa']??null),'Peso (kg)'=>$hxNumber($hxVital['peso']??null),'Talla (cm)'=>$hxNumber($hxVital['talla']??null),'Índice de masa corporal'=>$hxNumber($hxVital['imc']??null),'Escala de dolor (0 a 10)'=>$hxNumber($hxVital['dolor_escala']??null)];
        if (!empty($hxVital['gestante'])) {
            $hxVitals['Gestante']=str_replace('_',' ',$hxVital['gestante']);
            if ($hxVital['gestante']==='SI') {
                $hxVitals['Edad gestacional registrada']=$hxNumber($hxVital['gestacion_semanas']??null).' semanas y '.$hxNumber($hxVital['gestacion_dias']??null).' días';
                $hxVitals['Fecha de evaluación obstétrica']=$hxDate($hxVital['gestacion_fecha_evaluacion']??null,'d/m/Y');
                $hxVitals['Fecha probable de parto (estimada)']=$hxDate($hxVital['fecha_probable_parto']??null,'d/m/Y');
            }
        }

    ?>
    <article class="hx-timeline-item">
        <div class="hx-timeline-line-col" aria-hidden="true"><div class="hx-timeline-line<?= $hxLast?' hx-timeline-line-end':'' ?>"></div><div class="hx-timeline-dot<?= $hxFinal?'':' hx-timeline-dot-gray' ?>"></div></div>
        <div class="hx-date-col"><span class="hx-date-day"><?= $hxEscape($hxDate($hx['fecha_ingreso'],'d')) ?></span><span class="hx-date-month"><?= $hxEscape(($hxMonths[$hxMonth]??'').' '.$hxDate($hx['fecha_ingreso'],'Y')) ?></span><span class="hx-time-badge"><?= $hxEscape($hxDate($hx['fecha_ingreso'],'h:i A')) ?></span></div>
        <div class="hx-card-col<?= $hxLast?' hx-card-col-last':'' ?>">
            <div class="hx-card">
                <header class="hx-card-header">
                    <div class="hx-card-header-left">
                        <div class="hx-card-icon-main"><i data-lucide="stethoscope" aria-hidden="true"></i></div>
                        <div><div class="hx-card-title-row"><h3 class="hx-card-title"><?= $hxEscape($hxTitle) ?></h3><span class="hx-status-badge<?= $hxFinal?'':' hx-status-open' ?>"><?= $hxEscape($hxStates[$hx['estado']]??$hx['estado']) ?></span><?php if (!empty($hx['es_actual'])): ?><span class="hx-status-badge hx-status-open">Atención actual</span><?php endif; ?><?php if ($hxReview): ?><span class="hx-status-badge hx-status-review">Pendiente de revisión médica</span><?php endif; ?></div>
                        <div class="hx-doctor-info">
                            <span class="hx-info-item"><i data-lucide="user" aria-hidden="true"></i><?= $hxEscape(trim((string)$hx['profesional']) ?: 'Profesional no registrado') ?></span>
                            <?php if (!empty($hx['consultorio'])): ?><span class="hx-info-item"><i data-lucide="map-pin" aria-hidden="true"></i><?= $hxEscape($hx['consultorio']) ?></span><?php endif; ?>
                            <?php if (!empty($hx['especialidad'])): ?><span class="hx-info-item"><i data-lucide="briefcase-medical" aria-hidden="true"></i><?= $hxEscape($hx['especialidad']) ?></span><?php endif; ?>
                            <span class="hx-info-item"><i data-lucide="hash" aria-hidden="true"></i><?= $hxEscape($hx['numero_atencion']) ?></span>
                        </div></div>
                    </div>
                </header>
                <div class="hx-card-body">
                    <section class="hx-inner-card bg-red">
                        <?php $hxHeading('activity','Signos vitales (Triaje)','red'); ?>
                        <?php if (!$hxVital): ?><p class="hx-empty-state">Sin signos vitales registrados.</p><?php else: ?>
                        <div class="hx-vitals-grid"><?php foreach ($hxVitals as $label=>$value): ?><div class="hx-vital-item"><span class="hx-vital-label"><?= $hxEscape($label) ?></span><span class="hx-vital-val"><?= $hxEscape($value) ?></span></div><?php endforeach; ?></div>
                        <?php endif; ?>
                    </section>
                    <section class="hx-inner-card bg-blue">
                        <?php $hxHeading('file-text','Motivo de consulta / Anamnesis','blue'); ?>
                        <?php $hxAnamnesis=['Motivo de consulta'=>'motivo_consulta','Tiempo de enfermedad'=>'tiempo_enfermedad','Enfermedad actual'=>'enfermedad_actual','Antecedentes relevantes'=>'antecedentes_relevantes','Examen físico (general y regional)'=>'examen_fisico','Impresión clínica'=>'impresion_clinica']; $hxFound=false; foreach ($hxAnamnesis as $label=>$key) { if ($hxHas($hxConsult[$key]??null)) { $hxFound=true; $hxField($label,$hxConsult[$key]); } } ?>
                        <?php if (!$hxFound): ?><p class="hx-empty-state">Sin anamnesis registrada.</p><?php endif; ?>
                    </section>
                    <section class="hx-inner-card bg-green">
                        <?php $hxHeading('stethoscope','Diagnóstico(s)','green'); ?>
                        <?php if (empty($hx['diagnosticos'])): ?><p class="hx-empty-state">Sin diagnósticos registrados.</p><?php else: ?><div class="hx-list-container"><?php foreach ($hx['diagnosticos'] as $hxDx): ?>
                        <div class="hx-item-box hx-diagnosis"><span class="hx-item-code"><?= $hxEscape($hxDx['codigo']) ?></span><div class="hx-item-name"><?= $hxEscape($hxDx['descripcion']) ?><?php if (!empty($hxDx['principal'])): ?><p class="hx-list-desc">Principal</p><?php endif; ?><?php $hxField('Observación',$hxDx['observacion']??null); ?></div><span class="hx-item-type"><?= $hxEscape(ucfirst(strtolower($hxDx['tipo']))) ?></span></div>
                        <?php endforeach; ?></div><?php endif; ?>
                    </section>
                    <section class="hx-inner-card bg-orange">
                        <?php $hxHeading('pill','Tratamiento / Receta médica','orange'); ?>
                        <?php if (empty($hx['recetaDetalles'])): ?><p class="hx-empty-state">Sin medicamentos registrados.</p><?php else: ?><div class="hx-list-container"><?php foreach ($hx['recetaDetalles'] as $hxMed): ?>
                        <div class="hx-item-box-col"><div class="hx-list-icon bg-blue-light"><i data-lucide="pill" aria-hidden="true"></i></div><div class="hx-item-details"><h5 class="hx-list-title"><?= $hxEscape($hxMed['producto_nombre']??'Medicamento sin descripción') ?></h5><div class="hx-list-meta"><span><?= $hxEscape($hxMed['producto_codigo']??'') ?></span><span>Receta <?= $hxEscape($hxMed['receta_id']) ?> · <?= $hxEscape($hxMed['receta_estado']) ?></span></div><?php $hxField('Cantidad',$hxNumber($hxMed['cantidad']??null)); foreach (['Dosis'=>'dosis','Frecuencia'=>'frecuencia','Vía de administración'=>'via_administracion','Duración'=>'duracion','Indicaciones'=>'indicaciones'] as $label=>$key) $hxField($label,$hxMed[$key]??null); ?></div></div>
                        <?php endforeach; ?></div><?php endif; ?>
                    </section>
                    <section class="hx-inner-card bg-gray">
                        <?php $hxHeading('microscope','Procedimientos y exámenes solicitados','gray'); ?>
                        <?php if (empty($hx['procedimientos'])): ?><p class="hx-empty-state">Sin procedimientos registrados.</p><?php else: ?><div class="hx-list-container"><?php foreach ($hx['procedimientos'] as $hxProc): ?>
                        <div class="hx-item-box-col"><div class="hx-list-icon bg-gray-light"><i data-lucide="microscope" aria-hidden="true"></i></div><div class="hx-item-details"><h5 class="hx-list-title"><?= $hxEscape($hxProc['nombre']) ?></h5><div class="hx-list-meta"><span><?= $hxEscape($hxProc['codigo']) ?></span></div><?php $hxField('Cantidad',$hxNumber($hxProc['cantidad']??null)); $hxField('Observación',$hxProc['observacion']??null); ?></div></div>
                        <?php endforeach; ?></div><?php endif; ?>
                    </section>
                    <section class="hx-inner-card bg-purple">
                        <?php $hxHeading('clipboard-list','Plan de trabajo','purple'); ?>
                        <?php if (!$hxHas($hxConsult['plan_trabajo']??null) && !$hxHas($hxConsult['indicaciones']??null)): ?><p class="hx-empty-state">Sin plan de trabajo registrado.</p><?php else: ?><?php $hxField('Plan',$hxConsult['plan_trabajo']??null); $hxField('Indicaciones registradas anteriormente',$hxConsult['indicaciones']??null); ?><?php endif; ?>
                    </section>
                    <section class="hx-inner-card bg-green">
                        <?php $hxHeading('package','Insumos utilizados','green'); ?>
                        <?php if (empty($hx['insumosAtencion'])): ?><p class="hx-empty-state">Sin insumos registrados.</p><?php else: ?><div class="hx-list-container"><?php foreach ($hx['insumosAtencion'] as $hxIns): ?>
                        <div class="hx-item-box-col"><div class="hx-list-icon bg-gray-light"><i data-lucide="package" aria-hidden="true"></i></div><div class="hx-item-details"><h5 class="hx-list-title"><?= $hxEscape($hxIns['nombre']) ?></h5><div class="hx-list-meta"><span><?= $hxEscape($hxIns['codigo']) ?></span></div><?php $hxField('Cantidad',$hxNumber($hxIns['cantidad']??null)); $hxField('Unidad',$hxIns['unidad']??null); $hxField('Presentación',$hxIns['presentacion']??null); $hxField('Observación',$hxIns['observacion']??null); ?></div></div>
                        <?php endforeach; ?></div><?php endif; ?>
                    </section>
                    <section class="hx-inner-card bg-blue">
                        <?php $hxHeading('workflow','Interconsultas','blue'); ?>
                        <?php if (empty($hx['interconsultas'])): ?><p class="hx-empty-state">Sin interconsultas registradas.</p><?php else: ?><div class="hx-list-container"><?php foreach ($hx['interconsultas'] as $hxIc): ?>
                        <div class="hx-item-box-col"><div class="hx-list-icon bg-blue-light"><i data-lucide="workflow" aria-hidden="true"></i></div><div class="hx-item-details"><h5 class="hx-list-title"><?= $hxEscape($hxIc['especialidad_nombre']) ?></h5><div class="hx-list-meta"><span><?= $hxEscape($hxIc['estado']) ?></span></div><?php foreach (['Prioridad'=>'prioridad_nombre','Motivo'=>'motivo','Resumen clínico'=>'resumen_clinico','Respuesta'=>'respuesta'] as $label=>$key) $hxField($label,$hxIc[$key]??null); if (!empty($hxIc['fecha_solicitud'])) $hxField('Fecha de solicitud',$hxDate($hxIc['fecha_solicitud'])); if (!empty($hxIc['fecha_respuesta'])) $hxField('Fecha de respuesta',$hxDate($hxIc['fecha_respuesta'])); ?></div></div>
                        <?php endforeach; ?></div><?php endif; ?>
                    </section>
                    <?php foreach (($hx['especializados']??[]) as $hxTab=>$hxData): if (!isset($hxSpecialTitles[$hxTab]) || !is_array($hxData)) continue; ?>
                    <section class="hx-inner-card bg-purple">
                        <?php $hxHeading('clipboard-check',$hxSpecialTitles[$hxTab],'purple'); $hxSpecialFound=false;
                        foreach ($hxData as $key=>$value) {
                            if (!is_scalar($value) || !$hxHas($value)) continue;
                            $label=$hxLabels[$key]??null;
                            if ($label===null && str_ends_with($key,'_observaciones')) $label=($hxLabels[substr($key,0,-14)]??'Evaluación').' — Observaciones';
                            if ($label!==null) { $hxSpecialFound=true; $hxField($label,$value); }
                        }
                        if ($hxTab==='odontograma' && !empty($hxData['piezas']) && is_array($hxData['piezas'])): $hxSpecialFound=true; ?>
                        <div class="hx-list-container hx-dental-list"><?php foreach ($hxData['piezas'] as $hxTooth): if (!is_array($hxTooth)) continue; ?>
                            <div class="hx-item-box-col"><div class="hx-item-details"><h5 class="hx-list-title">Pieza <?= $hxEscape($hxTooth['pieza']??'—') ?></h5><?php if (!empty($hxTooth['estado_diente'])) $hxField('Estado',$hxDentalStates[$hxTooth['estado_diente']]??$hxTooth['estado_diente']); foreach (($hxTooth['caras']??[]) as $hxFace=>$hxCondition) $hxField(ucfirst($hxFace),$hxDentalStates[$hxCondition]??$hxCondition); foreach (($hxTooth['raices']??[]) as $hxRoot=>$hxCondition) if ($hxCondition!==null) $hxField('Raíz '.($hxRoot+1),$hxDentalStates[$hxCondition]??$hxCondition); ?></div></div>
                        <?php endforeach; ?></div>
                        <?php endif; ?>
                        <?php if ($hxTab==='ortodoncia' && !empty($hxData['fotos']) && is_array($hxData['fotos'])): ?>
                            <div class="hx-photo-grid"><?php foreach ($hxData['fotos'] as $hxPhoto): if (!is_string($hxPhoto) || !preg_match('~^data:image/(jpeg|png|webp);base64,[A-Za-z0-9+/=]+$~D',$hxPhoto)) continue; $hxSpecialFound=true; ?><img src="<?= $hxEscape($hxPhoto) ?>" alt="Fotografía clínica registrada" loading="lazy" decoding="async"><?php endforeach; ?></div>
                        <?php endif; if (!$hxSpecialFound): ?><p class="hx-empty-state">Sin campos completados.</p><?php endif; ?>
                    </section>
                    <?php endforeach; ?>
                    <?php if ($hxHas($hx['observacion']??null)): ?><section class="hx-inner-card full-width"><?php $hxHeading('file-text','Observación de la atención','slate'); $hxField('Observación',$hx['observacion']); ?></section><?php endif; ?>
                </div>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
<?php endif; ?>
</div>
