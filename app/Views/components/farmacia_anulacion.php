<?php require_once __DIR__.'/form_components.php'; ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-confirm.css?v=<?= assetVersion('public/assets/css/catalog-confirm.css') ?>">
<div id="farm-annul-dialog" class="catalog-overlay fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="farm-annul-title">
 <div class="catalog-dialog service-status-modal rounded-2xl shadow-2xl w-full max-w-[460px] p-6">
  <div class="flex items-start gap-4 mb-5">
   <div class="service-status-icon service-status-icon--danger flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border"><i data-lucide="ban" class="w-6 h-6"></i></div>
   <div class="pt-1"><h3 id="farm-annul-title" class="text-xl font-bold">¿Anular operación?</h3><p id="farm-annul-description" class="service-status-description mt-1.5"></p></div>
  </div>
  <div class="service-status-note flex gap-3 border rounded-xl p-4 mb-6"><i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i><p id="farm-annul-note" class="text-[14.5px] font-medium">Nota: Se actualizará el inventario, Kardex y la receta vinculada, si corresponde.</p></div>
  <form id="farm-annul-form" novalidate>
   <div class="catalog-confirm-fields mb-5">
    <div><label for="farm-annul-reason" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5" id="farm-annul-reason-label">Motivo de anulación</label><div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center w-[24px] h-[24px]"><i data-lucide="file-text" class="w-[18px] h-[18px]"></i></span><textarea id="farm-annul-reason" rows="2" maxlength="400" required placeholder="Ingrese el motivo..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1"></textarea></div></div>
    <label id="farm-annul-stock-group" class="catalog-confirm-option"><input type="checkbox" id="farm-annul-stock" class="catalog-confirm-checkbox" required><span>Medicamentos no entregados o devueltos, identificados y verificados como aptos para reincorporación por personal autorizado.</span></label>
    <div id="farm-annul-payment-group" hidden><label class="catalog-confirm-option"><input type="checkbox" id="farm-annul-payment" class="catalog-confirm-checkbox"><span id="farm-annul-payment-label"></span></label></div>
    <div id="farm-annul-refund-group" hidden><?= renderInput('Referencia del reintegro','referencia_reembolso','receipt','Número de operación','text','id="farm-annul-refund" maxlength="100" autocomplete="off" aria-label="Referencia del reintegro"') ?></div>
    <div id="farm-annul-insurance-group" hidden><label class="catalog-confirm-option"><input type="checkbox" id="farm-annul-insurance" class="catalog-confirm-checkbox"><span id="farm-annul-insurance-label"></span></label></div>
   </div>
   <div class="flex items-center justify-end gap-4"><button type="button" class="catalog-cancel" data-annul-close><i data-lucide="x"></i>Cancelar</button><button type="submit" class="catalog-continue" id="farm-annul-confirm"><i data-lucide="ban"></i><span id="farm-annul-confirm-text">Anular</span></button></div>
  </form>
 </div>
</div>
<script src="/Clinica_Saas/public/assets/js/farmacia_anulacion.js?v=<?= assetVersion('public/assets/js/farmacia_anulacion.js') ?>" defer></script>
