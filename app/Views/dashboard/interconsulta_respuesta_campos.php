 <div class="w-full space-y-6"><div class="seguro-paciente-resumen card-header-bg border border-slate-200 dark:border-slate-700 rounded-xl p-4 flex items-center gap-3 shadow-sm"><div class="inter-avatar bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0 overflow-hidden"><img id="inter-photo" class="w-full h-full object-cover" hidden alt="Foto del paciente"><span id="inter-photo-fallback"><i data-lucide="user-round" class="w-8 h-8 text-slate-500"></i></span></div><div class="flex-1 min-w-0"><h4 id="inter-patient" class="font-bold uppercase text-slate-800 dark:text-white"></h4><div id="inter-account" class="flex flex-wrap items-center gap-3 mt-1 text-sm text-slate-500 dark:text-slate-400"><span id="inter-doc"></span><span class="text-slate-300 dark:text-slate-600 font-light">|</span><span id="inter-birth"></span><span class="text-slate-300 dark:text-slate-600 font-light">|</span><span id="inter-sex"></span></div></div></div>
<?php
$sectionClass = 'border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mt-6';
$labelClass = 'block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors';
$areaClass = 'flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20';
$textareaClass = 'flex-1 min-w-0 w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors';
$area = static function($id,$label,$icon,$placeholder,$readonly=false,$field='motivo') use($e,$labelClass,$areaClass,$textareaClass) { ?>
<div><label class="<?= $labelClass ?>" for="<?= $e($id) ?>"><?= $e($label) ?></label><div class="<?= $areaClass ?>"><span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="<?= $e($icon) ?>" class="w-[18px] h-[18px]"></i></span><textarea id="<?= $e($id) ?>" rows="4" maxlength="12000" class="<?= $textareaClass ?>" placeholder="<?= $e($placeholder) ?>" <?= $readonly?'readonly data-field="'.$e($field).'"':'' ?>></textarea></div></div>
<?php }; ?>
<div class="<?= $sectionClass ?>"><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información de la Interconsulta</h4></div><div class="p-5 historia-fields">
<div class="historia-grid two"><?php foreach(['solicitante'=>['Médico solicitante','user-round'],'origen'=>['Servicio de origen','building-2'],'destino'=>['Especialidad destino','stethoscope'],'prioridad'=>['Prioridad','circle-alert'] ] as $key=>$item): ?>
<?= renderInput($item[0],$key,$item[1],'','text','readonly data-field="'.$key.'"') ?>
<?php endforeach; ?></div>
<div class="historia-grid four"><?php foreach(['numero_atencion'=>['Cuenta de atención','clipboard-list'],'historia_clinica'=>['N.º Historia Clínica','folder-open'],'fecha_solicitud'=>['Fecha de solicitud','calendar'],'estado_texto'=>['Estado','activity']] as $key=>$item): ?>
<?= renderInput($item[0],$key,$item[1],'','text','readonly data-field="'.$key.'"') ?>
<?php endforeach; ?></div>
<div class="historia-grid two"><?php $area('inter-motivo','Motivo','circle-help','',true); $area('inter-resumen','Resumen clínico','file-text','',true,'resumen_clinico'); ?></div>
<?php if(!empty($responseRow['medico_responde_id']) || !empty($responseRow['fecha_respuesta'])): ?>
<div class="historia-grid <?= !empty($responseRow['medico_responde_id']) && !empty($responseRow['fecha_respuesta']) ? 'two' : '' ?>">
<?php if(!empty($responseRow['medico_responde_id'])): ?><?= renderInput('Especialista responsable','inter-especialista','user-round','','text','readonly data-field="especialista"') ?><?php endif; ?>
<?php if(!empty($responseRow['fecha_respuesta'])): ?><?= renderInput('Fecha de respuesta','inter-fecha-respuesta','calendar','','text','readonly data-field="fecha_respuesta"') ?><?php endif; ?>
</div>
<?php endif; ?>
<?php if($viewMode==='respuesta' || !empty($responseRow['respuesta'])): $area('inter-respuesta-registrada','Respuesta del especialista','clipboard-list','',true,'respuesta'); endif; ?></div></div>
<?php if($viewMode==='responder'): ?><div id="inter-editor" class="<?= $sectionClass ?>"><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Evaluación médica</h4></div><div class="p-5 historia-fields">
<?php $area('inter-response','Evaluación médica','clipboard-list','Ingrese la evaluación médica...'); ?>
<?= renderSelect('Diagnóstico CIE-10','inter-diagnosis','clipboard-list','<option value=""></option>','aria-label="Diagnóstico CIE-10"','historia-select2 no-select2') ?>
<div class="historia-grid two"><?php $area('inter-conclusion','Conclusiones','file-text','Ingrese las conclusiones...'); $area('inter-recommendation','Recomendaciones y tratamiento','file-text','Ingrese las recomendaciones...'); ?></div></div></div></div>

<?php endif; ?>
