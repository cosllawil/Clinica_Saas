<div id="fp-client-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="fp-client-title">
 <div class="fp-client-dialog bg-white dark:bg-[#122442] rounded-xl shadow-2xl overflow-hidden flex flex-col">
  <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-[#122442]">
   <div class="flex items-center gap-2.5"><i data-lucide="user-round-search" class="w-5 h-5"></i><h3 id="fp-client-title" class="text-lg font-bold">Buscar Paciente / Cliente</h3></div>
   <button type="button" id="fp-client-x" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 text-slate-500" aria-label="Cerrar"><i data-lucide="x" class="w-4 h-4"></i></button>
  </div>
  <div class="fp-client-body space-y-6">
   <?php $fiscalInvoiceCard = ''; if(!empty($fiscalInClientModal)) require __DIR__.'/pos_receptor_fiscal.php'; ?>
   <?php if(!empty($fiscalInClientModal)): ?><p id="fp-client-current" class="text-sm font-medium text-slate-700 dark:text-slate-300" hidden></p><?php endif; ?>
   <section data-client-identity class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Documento de Identidad</h4></div>
    <div class="p-5 fp-client-fields two">
     <?= renderSelect('Tipo de Documento','fp_client_type','file-text',$documentOptions ?? '<option>DNI</option><option>CE</option><option>PASAPORTE</option>','','fp-client-select') ?>
     <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="fp-client-document">Número de Documento</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="contact" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input id="fp-client-document" name="fp_client_document" type="text" inputmode="numeric" autocomplete="off" placeholder="Ingrese documento" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="button" id="fp-client-lookup" class="h-full shrink-0 px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                            </div>
                        </div>
    </div>
   </section>
   <section data-client-identity class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos personales</h4></div>
    <div class="p-5 fp-client-fields three">
     <?= renderInput('Nombres','fp_client_names','user-round','Ingrese nombres','text',!empty($registeredPatientOnly)?'readonly':'') ?>
     <?= renderInput('Apellido Paterno','fp_client_father','user-round','Apellido paterno','text',!empty($registeredPatientOnly)?'readonly':'') ?>
     <?= renderInput('Apellido Materno','fp_client_mother','user-round','Apellido materno','text',!empty($registeredPatientOnly)?'readonly':'') ?>
    </div>
   </section>
   <?= $fiscalInvoiceCard ?>
  </div>
  <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 gap-3 bg-white dark:bg-[#122442]">
   <button type="button" id="fp-client-cancel" class="<?= $red ?>"><i data-lucide="x" class="w-4 h-4"></i>Cancelar</button>
   <button type="button" id="fp-client-confirm" class="<?= $btn ?>"><i data-lucide="check" class="w-4 h-4"></i>Seleccionar Cliente</button>
  </div>
 </div>
</div>
