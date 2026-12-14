<div id="subtab-hospitalizacion" class="ce-procedure-panel" role="tabpanel" aria-labelledby="subtab-hospitalizacion-btn" hidden>
<?php if (!$isReadOnly && (!empty($canHospitalize) || !empty($canPreviewHospitalization))): ?>
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
 <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Solicitud de hospitalización</h4></div>
 <div class="p-5 historia-fields">
 <?php $hospOptions='<option value="">Seleccione servicio...</option>'; foreach ($hospitalizacionServicios as $serv) $hospOptions.='<option value="'.$escape($serv['id_servicio']).'">'.$escape($serv['nombre']).'</option>'; ?>
 <div class="historia-grid two">
 <?= renderInput('Médico solicitante','hosp-medico','user','','text','id="hosp-medico" readonly value="'.$escape($medicoTratante).'"') ?>
 <?= renderInput('Servicio de origen','hosp-origen','building','','text','id="hosp-origen" readonly value="'.$escape($especialidad).'"') ?>
 </div>
 <div class="historia-grid three">
 <?= renderSelect('Servicio de hospitalización','hosp-servicio','bed-double',$hospOptions,'','hosp-select') ?>
 <?= renderSelect('Prioridad de ingreso','hosp-prioridad','alert-circle','<option value="">Seleccione...</option><option value="INMEDIATA">Inmediata</option><option value="PROGRAMADA">Programada</option>','','hosp-select') ?>
 <?= renderInput('Fecha prevista de ingreso','hosp-fecha','calendar','','date','id="hosp-fecha"') ?>
 </div>
 <div class="historia-grid">
 <?= renderSelect('Diagnóstico de ingreso CIE-10','hosp-diagnostico','clipboard-check','<option value="">Seleccione diagnóstico de la atención...</option>','','hosp-select') ?>
 </div>
                             <div class="historia-grid">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Motivo de hospitalización</label>
                                    <div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="height: 68px;">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors mt-[2px]" style="width: 24px; height: 24px;">
                                            <i data-lucide="help-circle" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <textarea id="hosp-motivo" placeholder="Ingrese el motivo de hospitalización..." class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="historia-grid items-end">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Indicaciones médicas de ingreso</label>
                                    <div class="flex items-start gap-3">
                                        <div class="flex-1 flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="height: 88px;">
                                            <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors mt-[2px]" style="width: 24px; height: 24px;">
                                                <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                            </span>
                                            <textarea id="hosp-indicaciones" placeholder="Ingrese las indicaciones médicas..." class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none"></textarea>
                                        </div>
                                        <div class="flex flex-col gap-2 shrink-0">
                                            <button type="button" id="hosp-add" title="Agregar / actualizar solicitud" aria-label="Agregar / actualizar solicitud" class="py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                                <i data-lucide="plus" class="w-4 h-4"></i>
                                            </button>
                                            <button type="button" id="hosp-remove" title="Quitar solicitud" aria-label="Quitar solicitud" class="py-2.5 px-5 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
 </div>
</div>
<?php endif; ?>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="panel-title-custom paciente-panel-title">Solicitud de hospitalización</h2>
                        <button type="button" data-ticket-kind="hospitalizacion" id="btn-imprimir-hospitalizacion" class="table-action-button btn-verde shrink-0 py-1.5 px-3 text-white text-sm font-semibold rounded-lg shadow-sm flex items-center justify-center gap-1.5" title="Imprimir solicitud guardada"><i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i> Imprimir Hospitalización</button>
                    </div>
                    <div class="table-container ce-tabs-scroll-wrapper" tabindex="0" role="region" aria-label="Solicitud de hospitalización">
                        <table class="pacientes-table">
                            <thead>
                                <tr class="table-header-row">
                                    <?php foreach (['Fecha prevista','Servicio','Diagnóstico','Prioridad','Motivo','Indicaciones','Estado'] as $heading): ?><th class="table-header-cell whitespace-nowrap"><?= $escape($heading) ?></th><?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody id="hosp-table-body">
                                <tr>
                                    <td colspan="7" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No se ha registrado una solicitud de hospitalización.</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer-pagination">
                        <span class="pagination-info" id="hosp-pagination-info">Mostrando 0 a 0 de 0</span>
                        <div class="pagination-controls">
                            <button type="button" class="btn-page btn-page-disabled" id="btn-hosp-prev" disabled>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </button>
                            <div class="page-current" id="hosp-page-current">1</div>
                            <button type="button" class="btn-page btn-page-disabled" id="btn-hosp-next" disabled>
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div></div>
                </div>
</div>
</div>
