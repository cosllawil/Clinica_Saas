<?php
// Shared by both POS; the patient selector already supplies boleta identification.
$billing = new FacturacionTenantService(Database::connection(),(int)$_SESSION['clinica_id'],(int)$_SESSION['sede_id'],(int)$_SESSION['usuario_id']);
if ($showSunat && $billing->sandboxEnabled()): $inClientModal=!empty($fiscalInClientModal); ?>
<section id="pos-receptor-fiscal" class="<?= $inClientModal ? 'border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm' : 'dash-panel paciente-panel mb-6' ?> hidden" <?= $inClientModal ? 'data-client-modal' : '' ?> hidden>
 <?php if($inClientModal): ?><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Tipo de comprobante</h4></div><?php else: ?><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Datos del comprobante — Sandbox</h2></div><?php endif; ?>
 <div class="<?= $inClientModal ? 'px-5 py-3' : 'p-5' ?>">
  <?php if($inClientModal): ?>
  <div class="fp-fiscal-radio-group" role="group" aria-label="Tipo de comprobante">
   <label class="fp-fiscal-radio"><input type="radio" name="fiscal_tipo" value="03" checked><span>Boleta electrónica</span></label>
   <label class="fp-fiscal-radio"><input type="radio" name="fiscal_tipo" value="01"><span>Factura electrónica</span></label>
  </div>
  <?php else: ?>
  <div class="<?= $inClientModal ? 'fp-client-fields two' : 'fp-grid' ?>"><?= renderSelect('Tipo de comprobante','fiscal_tipo','file-text','<option value="03">Boleta electrónica</option><option value="01">Factura electrónica</option>','',$inClientModal?'fp-client-select':'historia-select2') ?></div>
  <p class="mt-3 text-sm text-slate-500 dark:text-slate-400" data-fiscal-boleta>Se utilizarán los datos del paciente / cliente seleccionado.</p>
  <?php endif; ?>
  <?php if($inClientModal): ?>
 </div>
</section>
<?php ob_start(); ?>
<section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden hidden" data-fiscal-factura hidden>
 <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos de facturación</h4></div>
 <div class="p-5 fp-client-fields two">
  <?php else: ?>
  <div class="fp-grid mt-4 hidden" data-fiscal-factura hidden>
  <?php endif; ?>
   <?php if($inClientModal): ?>
     <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="fp-fiscal-ruc">RUC</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="credit-card" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input id="fp-fiscal-ruc" name="fiscal_ruc" type="text" inputmode="numeric" maxlength="11" autocomplete="off" placeholder="Número de RUC" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="button" data-fiscal-ruc-search class="h-full shrink-0 px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    <span>Buscar</span>
                                </button>
                            </div>
                        </div>
   <?php else: ?>
   <?= renderInput('RUC','fiscal_ruc','credit-card','Número de RUC','text','maxlength="11" inputmode="numeric"') ?>
   <?php endif; ?>
   <?= renderInput('Razón social','fiscal_razon','building-2','Razón social','text','maxlength="200"') ?>
   <?php if($inClientModal): ?><div class="fp-fiscal-address"><?php endif; ?>
   <?= renderInput('Dirección fiscal','fiscal_direccion','map-pin','Dirección fiscal','text','maxlength="250"') ?>
   <?php if($inClientModal): ?></div><?php endif; ?>
  </div>
  <?php if($inClientModal): ?>
</section>
<?php $fiscalInvoiceCard = ob_get_clean(); ?>
  <?php else: ?><p class="mt-3 text-sm text-slate-500 dark:text-slate-400">Preparación local. No emite ni envía comprobantes.</p>
 </div>
</section>
<?php endif; ?>
<?php endif; ?>
