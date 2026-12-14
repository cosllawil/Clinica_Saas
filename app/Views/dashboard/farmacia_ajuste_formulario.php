<?php
require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$physical=($operationMode??'ajustes')==='fisico';
$baja=($operationMode??'')==='bajas';
$back='/Clinica_Saas/farmacia/'.($operationMode??'ajustes');
$options='<option value="">Seleccione...</option><option value="AJUSTE_POSITIVO">Ingreso</option><option value="AJUSTE_NEGATIVO">Salida</option>';
if($baja){$options='<option value="">Seleccione...</option>';foreach(['VENCIMIENTO'=>'Vencimiento','DETERIORO'=>'Deterioro','ROTURA'=>'Rotura','CONTAMINACION'=>'Contaminación','RETIRO_SANITARIO'=>'Retiro sanitario','OTRO'=>'Otro'] as $key=>$label)$options.='<option value="'.$key.'">'.$label.'</option>';}
$read=static fn($label,$key,$icon)=>renderInput($label,$key,$icon,'','text','readonly aria-label="'.$e($label).'" value="'.$e($lote[$key]??'').'"');
?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content"><i data-lucide="arrow-left-right"></i><div><h2><?= $baja?'Registro de Baja':($physical?'Registro de Conteo Físico':'Registro de Ajuste') ?></h2><p><?= $baja?'Registre el retiro definitivo del medicamento seleccionado.':($physical?'Registre la cantidad física del lote seleccionado.':'Complete los datos para ajustar las existencias del medicamento.') ?></p></div></div>
        <a href="<?= $back ?>" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver Atrás</a>
    </div>
    <form class="historia-card relative" id="form-ajuste" novalidate autocomplete="off" data-mode="<?= $e($operationMode??'ajustes') ?>" data-csrf="<?= $e(Csrf::token()) ?>" data-stock="<?= $e($lote['stock']) ?>" data-back="<?= $back ?>">
        <input type="hidden" name="token" value="<?= $e($transferToken) ?>">
        <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white"><?= $baja?'Datos de la Baja':($physical?'Datos del Conteo':'Datos del Ajuste') ?></h3><p class="text-[13.5px] text-slate-500 dark:text-slate-400"><?= $baja?'Verifique el lote y la cantidad que será retirada definitivamente. Por contaminación o retiro sanitario se bloqueará el saldo del lote seleccionado.':($physical?'Verifique las existencias físicas antes de guardar.':'Verifique el lote seleccionado e indique el tipo de ajuste y la cantidad.') ?></p></div>
        <div class="w-full space-y-6">
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información del Medicamento</h4></div>
            <div class="p-5 historia-fields">
                <?= $read('Medicamento','medicamento','pill') ?>
                <div class="historia-grid three">
                    <?= $read('Código','codigo','barcode') ?>
                    <?= $read('Almacén','almacen','warehouse') ?>
                    <?= $read('Lote','lote','package') ?>
                </div>
                <div class="historia-grid three">
                    <?= $read('Vencimiento','vencimiento','calendar') ?>
                    <?= $read($physical?'Stock del sistema':'Stock disponible','stock','boxes') ?>
                    <?= $read('Estado','estado','shield-check') ?>
                </div>
            </div>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white"><?= $baja?'Información de la Baja':($physical?'Información del Conteo':'Información del Ajuste') ?></h4></div>
            <div class="p-5 historia-fields">
                <div class="historia-grid two">
                    <?php if($physical): ?>
                    <?= renderInput('Stock físico','cantidad','package','Ingrese cantidad física','text','inputmode="decimal" maxlength="13" aria-label="Stock físico"') ?>
                    <?= renderInput('Diferencia','diferencia','arrow-left-right','','text','readonly aria-label="Diferencia"') ?>
                    <?php else: ?>
                    <?= renderSelect($baja?'Motivo de baja':'Tipo de ajuste','tipo','arrow-left-right',$options,($baja?'aria-label="Motivo de baja"':'aria-label="Tipo de ajuste"')) ?>
                    <?= renderInput('Cantidad','cantidad','package','Ingrese cantidad','text',($baja?'inputmode="decimal" maxlength="13"':'id="ajuste-cantidad" inputmode="numeric" maxlength="10"').' aria-label="Cantidad"') ?>
                    <?php endif; ?>
                </div>
                <div><label for="ajuste-motivo" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Motivo</label>
                    <div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center w-[24px] h-[24px]"><i data-lucide="file-text" class="w-[18px] h-[18px]"></i></span>
                        <textarea name="motivo" id="ajuste-motivo" maxlength="<?= $baja?470:500 ?>" rows="3" placeholder="<?= $baja?'Ingrese el detalle de la baja...':($physical?'Ingrese el motivo del conteo...':'Ingrese el motivo del ajuste...') ?>" class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1"></textarea>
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
