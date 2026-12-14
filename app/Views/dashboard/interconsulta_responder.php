<?php require_once __DIR__.'/../components/form_components.php'; $e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$viewTitle=['ver'=>'Ver Interconsulta','tomar'=>'Atender Interconsulta','responder'=>'Registrar Respuesta','respuesta'=>'Respuesta de Interconsulta','anular'=>'Anular Interconsulta','imprimir'=>'Ticket de Interconsulta'][$viewMode];
$viewSubtitle=['ver'=>'Consulte la solicitud y la respuesta del especialista, si está registrada.','tomar'=>'Revise la solicitud e inicie la atención del paciente.','responder'=>'Registre la evaluación médica, diagnóstico y recomendaciones del especialista.','respuesta'=>'Consulte la evaluación médica y las recomendaciones registradas.','anular'=>'Revise los datos de la solicitud antes de confirmar su anulación.','imprimir'=>'Visualice el ticket de interconsulta.'][$viewMode];
$actionLabel=['tomar'=>'Guardar Cambios','responder'=>'Guardar Cambios','anular'=>'Anular Interconsulta'][$viewMode]??'';
 ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/interconsultas.css?v=<?= assetVersion('public/assets/css/interconsultas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<div class="historia-page" id="inter-response-page" data-row="<?= $e(json_encode($responseRow,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE)) ?>" data-mode="<?= $e($viewMode) ?>" data-can-respond="<?= $canRespond?'1':'0' ?>" data-csrf="<?= $e(Csrf::token()) ?>">
<div class="perfil-page-banner"><div class="perfil-page-banner__pattern" aria-hidden="true"></div><div class="perfil-page-banner__content"><i data-lucide="stethoscope"></i><div><h2><?= $e($viewTitle) ?></h2><p><?= !empty($previewOwner) ? "Modo de prueba funcional" : "Atención de interconsulta médica." ?></p></div></div><a href="/Clinica_Saas/interconsultas" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver Atrás</a></div>
<form class="historia-card relative" autocomplete="off">
<div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white"><?= $e($viewTitle) ?></h3><p class="text-[13.5px] text-slate-500 dark:text-slate-400"><?= $e($viewSubtitle) ?></p></div>
<?php if($viewMode==='imprimir'): ?>
<div class="inter-ticket-page"><iframe id="inter-ticket-frame" title="Ticket de Interconsulta" src="/Clinica_Saas/interconsultas/ticket?token=<?= $e($responseRow['token']) ?>"></iframe></div>
<?php else: require __DIR__.'/interconsulta_respuesta_campos.php'; endif; ?>
<div class="historia-actions"><a href="/Clinica_Saas/interconsultas" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar</a><?php if($actionLabel): ?><button type="button" id="inter-page-save" <?= $canRespond?'':'disabled' ?> class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center disabled:opacity-50"><i data-lucide="<?= $viewMode==='anular'?'ban':'save' ?>" class="w-4 h-4 mr-2"></i> <?= $e($actionLabel) ?></button><?php elseif($viewMode==='imprimir'): ?><button type="button" id="inter-page-print" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm flex items-center"><i data-lucide="printer" class="w-4 h-4 mr-2"></i> Imprimir</button><?php endif; ?></div></form></div>
<?php if ($viewMode==='anular'): ?>
    <div id="inter-annul-modal" role="dialog" aria-modal="true" aria-labelledby="inter-annul-title" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
        <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365]" id="inter-annul-modal-content">
            <div class="flex items-start gap-4 mb-5">
                <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-amber-200 bg-amber-50 dark:bg-amber-500/10 dark:border-amber-500/30 text-amber-500">
                    <i data-lucide="ban" class="w-6 h-6"></i>
                </div>
                <div class="pt-1">
                    <h3 id="inter-annul-title" class="text-xl font-bold text-gray-900 dark:text-white">¿Anular interconsulta?</h3>
                    <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">¿Está seguro de que desea anular esta interconsulta?</p>
                    <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">La solicitud cambiará al estado Anulada.</p>
                </div>
            </div>
            <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
                <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                <p class="text-[14.5px] font-medium leading-snug">Esta acción no se podrá revertir.</p>
            </div>
            <div class="flex items-center justify-end gap-4">
                <button type="button" id="inter-annul-cancel" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                    <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
                </button>
                <button type="button" id="inter-annul-confirm" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                    <i data-lucide="ban" class="w-[18px] h-[18px]"></i> Anular
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>
<script src="/Clinica_Saas/public/assets/js/interconsulta_responder.js?v=<?= assetVersion('public/assets/js/interconsulta_responder.js') ?>"></script>
