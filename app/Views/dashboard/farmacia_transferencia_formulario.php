<?php
require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$back='/Clinica_Saas/farmacia/transferencias';
$options='<option value="">Seleccione almacén...</option>';
foreach($almacenes as $a){
    if((int)$a['estado']===1 && (int)$a['id_almacen']!==(int)$lote['almacen_id']){
        $options.='<option value="'.$e($a['id_almacen']).'">'.$e($a['nombre']).'</option>';
    }
}
$read=static fn($label,$key,$icon)=>renderInput($label,$key,$icon,'','text','readonly aria-label="'.$e($label).'" value="'.$e($lote[$key]??'').'"');
?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content"><i data-lucide="arrow-left-right"></i><div><h2>Registro de Transferencia</h2><p>Complete los datos para transferir medicamentos entre almacenes.</p></div></div>
        <a href="<?= $back ?>" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver Atrás</a>
    </div>
    <form class="historia-card relative" id="form-transferencia" novalidate autocomplete="off" data-csrf="<?= $e(Csrf::token()) ?>" data-stock="<?= $e($lote['stock']) ?>" data-back="<?= $back ?>">
        <input type="hidden" name="token" value="<?= $e($transferToken) ?>">
        <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos de la Transferencia</h3><p class="text-[13.5px] text-slate-500 dark:text-slate-400">Verifique el lote seleccionado e indique el destino y la cantidad.</p></div>
        <div class="w-full space-y-6">
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información del Medicamento</h4></div>
            <div class="p-5 historia-fields">
                <?= $read('Medicamento','medicamento','pill') ?>
                <div class="historia-grid three">
                    <?= $read('Código','codigo','barcode') ?>
                    <?= $read('Almacén de origen','almacen','warehouse') ?>
                    <?= $read('Lote','lote','package') ?>
                </div>
                <div class="historia-grid three">
                    <?= $read('Vencimiento','vencimiento','calendar') ?>
                    <?= $read('Stock disponible','stock','boxes') ?>
                    <?= $read('Estado','estado','shield-check') ?>
                </div>
            </div>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información de la Transferencia</h4></div>
            <div class="p-5 historia-fields">
                <div class="historia-grid two">
                    <?= renderSelect('Almacén de destino','destino','warehouse',$options,'aria-label="Almacén de destino"') ?>
                    <?= renderInput('Cantidad','cantidad','package','Ingrese cantidad','text','id="transfer-cantidad" inputmode="numeric" maxlength="10" aria-label="Cantidad"') ?>
                </div>
                <div><label for="transfer-motivo" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Motivo</label>
                    <div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center w-[24px] h-[24px]"><i data-lucide="file-text" class="w-[18px] h-[18px]"></i></span>
                        <textarea name="motivo" id="transfer-motivo" maxlength="500" rows="3" placeholder="Ingrese el motivo de la transferencia..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1"></textarea>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="historia-actions">
            <a href="<?= $back ?>" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button>
        </div>
    </form>
</div>
<script src="/Clinica_Saas/public/assets/js/farmacia_transferencia_formulario.js?v=<?= assetVersion('public/assets/js/farmacia_transferencia_formulario.js') ?>" defer></script>
