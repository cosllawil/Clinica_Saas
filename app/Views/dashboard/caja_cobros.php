<?php require_once __DIR__.'/../../Services/BillingPresentation.php'; $showSunat=BillingPresentation::showsSunat(); ?>
<?php require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$particulares=array_values(array_filter($financiadores,static fn($f)=>$f['tipo']==='PARTICULAR'));
$particularId=count($particulares)===1?(string)$particulares[0]['id_financiador']:'';
$payerOptions='<option value="">Seleccione financiador...</option>'; foreach($financiadores as $f){$payerOptions.='<option value="'.$e($f['id_financiador']).'" data-tipo="'.$e($f['tipo']).'"'.((string)$f['id_financiador']===$particularId?' selected':'').'>'.$e($f['nombre']).'</option>';}
$documentOptions=''; foreach($documentos as $d){$documentOptions.='<option value="'.$e($d['nombre']).'">'.$e($d['nombre']).'</option>';}
$registeredPatientOnly=true;
$btn='inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all';
$red='inline-flex items-center justify-center gap-2 bg-red-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg';
?>
<?php foreach(['badges_tablas','paciente','empleados','farmacia_pos','interconsultas'] as $css): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>"><?php endforeach; ?>
<div class="paciente-wrapper" id="caja-cobros" data-show-sunat="<?= $showSunat ? '1' : '0' ?>" data-csrf="<?= htmlspecialchars(Csrf::token(),ENT_QUOTES,'UTF-8') ?>" data-particular-id="<?= $e($particularId) ?>" data-can-charge="<?= $canCharge?'1':'0' ?>">
 <div class="perfil-page-banner"><div class="perfil-page-banner__pattern" aria-hidden="true"></div><div class="perfil-page-banner__content"><i data-lucide="wallet"></i><div><h2>Cobros de caja (POS)</h2><p>Consulta y cobra las prestaciones pendientes del paciente.</p></div></div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver al Inicio</a></div>
 <section class="dash-stats interconsulta-cards mb-6">
 <?php foreach([['Estado de caja','fp-state','blue','wallet'],['Monto inicial','fp-initial','green','banknote'],['Cobros del turno','fp-paid','purple','credit-card'],['Efectivo esperado','fp-expected','purple stat-card-cancelled','calculator']] as [$label,$id,$color,$icon]): ?><article class="stat-card stat-card-<?= $color ?>"><div class="stat-top"><span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span></div><small><?= $label ?></small><strong id="<?= $id ?>">—</strong><p>Caja</p></article><?php endforeach; ?>
 </section>
 <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm border border-slate-200 dark:border-[#274365] overflow-hidden w-full"><div class="p-6 md:p-8 space-y-6">
 <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Nuevo Cobro</h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Busque por código de cita o seleccione un paciente y agregue prestaciones tarifadas.</p></div>
 <div class="flex flex-wrap items-center gap-3"><a id="fp-cash-link" href="/Clinica_Saas/caja/apertura-cierre" class="<?= $btn ?>"><i data-lucide="wallet" class="w-4 h-4"></i>Apertura / Cierre</a><button type="button" id="fp-reset" class="<?= $btn ?>"><i data-lucide="plus-circle" class="w-4 h-4"></i>Nuevo Cobro</button></div>
 <article class="dash-panel paciente-panel fp-sale-search-card"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Datos del Cobro</h2></div><div class="fp-sale-search-body">
 <form id="caja-buscar" novalidate autocomplete="off" class="fp-grid fp-identity-grid">
 <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="caja-codigo">Código de cita</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="scan-barcode" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input id="caja-codigo" name="codigo" maxlength="30" type="text"  autocomplete="off" placeholder="Código de cita" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="submit" id="fp-load" class="h-full shrink-0 px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                            </div>
                        </div>
<div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="fp-client-input">Paciente / Cliente</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="user-round" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input id="fp-client-input" name="paciente" type="text" readonly autocomplete="off" placeholder="Seleccione paciente" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="button" id="fp-client-open" class="h-full shrink-0 px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                            </div>
                        </div><?= renderSelect('Financiador','financiador','shield-check',$payerOptions,'disabled') ?>
 </form>
 <div class="fp-product-picker"><?= renderSelect('Buscar prestaciones','caja-filtro','search','<option value=""></option>','aria-label="Buscar prestaciones"') ?></div>
 </div></article>
 <?php require __DIR__.'/../components/pos_cart_toolbar.php'; ?>
 <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<article class="dash-panel paciente-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Detalle del Cobro</h2></div><div class="table-container"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach(['Prestación','Código SUNAT','Afectación tributaria','Cantidad','Precio','Cobertura (S/)','Importe','Estado'] as $h): ?><?php if(!$showSunat && in_array($h,['Código SUNAT','Afectación tributaria'],true)) continue; ?><th class="table-header-cell"><?= $h ?></th><?php endforeach; ?></tr></thead><tbody id="fp-cart"></tbody></table></div><div class="table-footer-pagination"><span class="pagination-info" id="fp-cart-info">Mostrando 0 a 0 de 0</span><div class="pagination-controls"><button type="button" class="btn-page" id="fp-cart-prev" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>Anterior</button><div class="page-current" id="fp-cart-page">1</div><button type="button" class="btn-page" id="fp-cart-next" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg></button></div></div></article>
</div>
 <template id="caja-empty-template"><tr><td colspan="<?= 8 - 2*(int)!$showSunat ?>" class="empty-state-cell"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" class="empty-state-icon" aria-hidden="true"><ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9"/><path d="M4 7C4 5.34 5.34 4 7 4H9.5L13.3 7.4H17C18.7 7.4 20 8.76 20 10.4V17C20 18.7 18.7 20 17 20H7C5.34 20 4 18.7 4 17Z" fill="#e2e8f0"/><path d="M2.5 12.5Q2.5 11 4 11H20Q22 11 21.5 13L20.4 17.8Q20 20.5 17.2 20.5H6.8Q4 20.5 3.6 17.8Z" fill="#cbd5e1" stroke="#fff"/></svg><span class="empty-state-text"></span></div></td></tr></template>
 <form id="caja-pago" novalidate autocomplete="off"><div class="fp-grid fp-payment-grid fp-cash-payment"><?= renderSelect('Medio de pago','metodo','credit-card','<option>EFECTIVO</option><option>YAPE</option><option>PLIN</option><option>TARJETA</option><option>TRANSFERENCIA</option>') ?><div id="fp-operation-wrap" hidden><?= renderInput('N.º de operación','operacion','file-text','Ingrese número de operación','text','maxlength="100"') ?></div><div id="fp-received-wrap"><?= renderInput('Monto recibido (S/)','recibido','banknote','0.00','number','min="0" step="0.01" inputmode="decimal"') ?></div><div id="fp-change-wrap"><?= renderInput('Vuelto (S/)','vuelto','calculator','0.00','text','readonly value="0.00"') ?></div></div>
 <div class="fp-totals mt-6"><div class="fp-summary"><div><span>Subtotal</span><strong id="fp-total">S/ 0.00</strong></div><div id="fp-insurance-row" hidden><span>Cargo al seguro</span><strong id="fp-insurance">S/ 0.00</strong></div><div class="fp-summary-due"><span>Total a pagar</span><strong id="fp-due">S/ 0.00</strong></div></div></div>
 <div class="flex flex-wrap items-center justify-end gap-3 mt-6"><button type="button" id="fp-cancel-sale" class="<?= $red ?>"><i data-lucide="x" class="w-4 h-4"></i>Cancelar</button><button type="submit" id="fp-sale" class="<?= $btn ?>" disabled><i data-lucide="wallet" class="w-4 h-4"></i>Registrar Cobro</button></div></form>
 </div></div>
<?php $fiscalInClientModal=true; require __DIR__.'/../components/pos_client_modal.php'; $removeIsCaja=true; require __DIR__.'/../components/pos_remove_modal.php'; $ticketModalTitle='Ticket de Cobro'; require __DIR__.'/../components/ticket_modal.php'; $printFormatTitle='Imprimir comprobante de pago'; $printFormatDescription='Seleccione el formato en el que desea imprimir el comprobante.'; require __DIR__.'/../components/print_format_modal.php'; ?>
</div>
<script src="/Clinica_Saas/public/assets/js/pos_remove.js?v=<?= assetVersion('public/assets/js/pos_remove.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/pos_cart_selection.js?v=<?= assetVersion('public/assets/js/pos_cart_selection.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/pos_receptor_fiscal.js?v=<?= assetVersion('public/assets/js/pos_receptor_fiscal.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/caja_cobros.js?v=<?= assetVersion('public/assets/js/caja_cobros.js') ?>" defer></script>
