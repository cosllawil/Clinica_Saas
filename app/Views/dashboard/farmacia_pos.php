<?php require_once __DIR__.'/../../Services/BillingPresentation.php'; $showSunat=BillingPresentation::showsSunat(); ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<?php require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$options='<option value="">Seleccione financiador...</option>';foreach($financiadores as $f){$options.='<option value="'.$e($f['id_financiador']).'" data-particular="'.($f['tipo']==='PARTICULAR'?'1':'0').'"'.($f['tipo']==='PARTICULAR'?' selected':'').'>'.$e($f['nombre']).'</option>';}
$btn='inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all';
$green='inline-flex items-center justify-center gap-2 bg-emerald-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg';
$red='inline-flex items-center justify-center gap-2 bg-red-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg';
$isGeneralCash=$isGeneralCash??false;
$title=$isCash?($isGeneralCash?'Apertura / Cierre de Caja':'Caja de Farmacia'):'Farmacia POS';?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_pos.css?v=<?= assetVersion('public/assets/css/farmacia_pos.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/interconsultas.css?v=<?= assetVersion('public/assets/css/interconsultas.css') ?>">
<div class="paciente-wrapper" id="farmacia-pos" data-show-sunat="<?= $showSunat ? '1' : '0' ?>" data-general="<?= $isGeneralCash?'1':'0' ?>" data-mode="<?= $isCash?'cash':'pos' ?>" data-csrf="<?= $e(Csrf::token()) ?>">
 <div class="perfil-page-banner"><div class="perfil-page-banner__pattern" aria-hidden="true"></div><div class="perfil-page-banner__content"><i data-lucide="<?= $isCash?'wallet':'shopping-cart' ?>"></i><div><h2><?= $title ?></h2><p><?= $isCash?'Gestiona las aperturas, movimientos y cierres de caja.':'Registra ventas con receta médica o ventas directas.' ?></p></div></div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver al Inicio</a></div>
 <section class="dash-stats interconsulta-cards mb-6">
 <?php foreach([['Estado de caja','fp-state','blue','wallet'],['Monto inicial','fp-initial','green','banknote'],['Cobros del turno','fp-paid','purple','credit-card'],['Efectivo esperado','fp-expected','purple stat-card-cancelled','calculator']] as [$label,$id,$color,$icon]): ?><article class="stat-card stat-card-<?= $color ?>"><div class="stat-top"><span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span></div><small><?= $label ?></small><strong id="<?= $id ?>">—</strong><p>Caja</p></article><?php endforeach; ?>
 </section>
 <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm border border-slate-200 dark:border-[#274365] overflow-hidden w-full"><div class="p-6 md:p-8 space-y-6">
 <?php if($isCash): ?>
 <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Gestión de caja</h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Administre su caja <?= $isGeneralCash?'General':'de Farmacia' ?> y controle el efectivo del turno.</p></div>
 <article class="dash-panel paciente-panel fp-sale-search-card"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Operaciones de caja</h2></div><div class="fp-sale-search-body">

 <form id="fp-open" class="fp-grid" autocomplete="off" novalidate><?= renderSelect('Caja asignada','caja','wallet','<option value="">Seleccione caja asignada...</option>','autocomplete="off"') ?><?= renderInput('Monto inicial (S/)','monto','banknote','0.00','number','min="0" step="0.01" autocomplete="off"') ?><div class="fp-align"><button class="<?= $btn ?>"><i data-lucide="lock-open" class="w-4 h-4"></i>Abrir Caja</button></div></form>
 <?php if(!$isGeneralCash): ?><form id="fp-adjust" class="fp-grid fp-adjust-grid" hidden autocomplete="off" novalidate><?= renderSelect('Movimiento','tipo','arrow-right-left','<option value="ingreso">Ingreso</option><option value="egreso">Egreso</option>','autocomplete="off"') ?><?= renderInput('Monto (S/)','monto','banknote','0.00','number','min="0" step="0.01" autocomplete="off"') ?><div class="fp-adjust-reason"><label for="fp-adjust-reason" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Motivo</label><div class="fp-reason-control"><i data-lucide="file-text" class="w-[18px] h-[18px]" aria-hidden="true"></i><textarea id="fp-adjust-reason" name="motivo" rows="3" maxlength="500" autocomplete="off" placeholder="Ingrese motivo"></textarea></div></div><div class="fp-align fp-adjust-actions"><button type="submit" id="fp-register-movement" class="<?= $btn ?>"><i data-lucide="save" class="w-4 h-4"></i>Registrar Movimiento</button></div></form>
 <?php endif; ?><form id="fp-close" class="fp-grid" hidden autocomplete="off" novalidate><?= renderInput('Efectivo contado (S/)','monto','calculator','0.00','number','min="0" step="0.01" autocomplete="off"') ?><div class="fp-align"><button class="<?= $red ?>"><i data-lucide="lock" class="w-4 h-4"></i>Cerrar Caja</button></div></form>
 </div></article>
 <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<article class="dash-panel paciente-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Historial de aperturas y cierres</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" id="fp-cash-search" class="search-input" placeholder="Buscar por caja, fecha o estado..." aria-label="Buscar en historial de aperturas y cierres" autocomplete="off"></div></div></div><div class="table-container"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach(['Caja','Apertura','Cierre','Monto inicial','Monto contado','Estado'] as $h):?><th class="table-header-cell"><?= $h ?></th><?php endforeach;?></tr></thead><tbody id="fp-cash-rows"></tbody></table></div><div class="table-footer-pagination"><span class="pagination-info" id="fp-cash-info">Mostrando 0 a 0 de 0</span><div class="pagination-controls"><button type="button" class="btn-page" id="fp-cash-prev" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>Anterior</button><div class="page-current" id="fp-cash-page">1</div><button type="button" class="btn-page" id="fp-cash-next" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg></button></div></div></article>
</div>
 <?php else: ?>
 <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Nueva Venta</h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Busque una receta o agregue medicamentos del catálogo.</p></div>
 <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
 <div class="flex flex-wrap items-center gap-3"><a id="fp-cash-link" href="/Clinica_Saas/farmacia/caja" class="inline-flex items-center justify-center gap-2 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="wallet" class="w-4 h-4"></i>Caja de Farmacia</a><button type="button" id="fp-reset" class="<?= $btn ?>"><i data-lucide="plus-circle" class="w-4 h-4"></i>Nueva Venta</button></div>
 <article class="dash-panel paciente-panel fp-sale-search-card"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Datos de la venta</h2></div><div class="fp-sale-search-body"><div class="fp-grid fp-identity-grid"><div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="fp-recipe-input">N.º de receta</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="scan-barcode" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input id="fp-recipe-input" name="recipe" type="text" inputmode="numeric" autocomplete="off" placeholder="N.º de receta" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="button" id="fp-load" class="h-full shrink-0 px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                            </div>
                        </div><div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="fp-client-input">Paciente / Cliente</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="user-round" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input id="fp-client-input" name="cliente" type="text" readonly autocomplete="off" placeholder="Seleccione paciente" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="button" id="fp-client-open" class="h-full shrink-0 px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                            </div>
                        </div><?= renderSelect('Financiador','payer','shield-check',$options,'disabled') ?></div>
 <div class="fp-product-picker"><?= renderSelect('Buscar Medicamentos','fp-product-search','search','<option value=""></option>','disabled aria-label="Buscar medicamentos por código o nombre"') ?></div></div></article>
 </div>
 <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
 <div class="mb-6"><?php require __DIR__.'/../components/pos_cart_toolbar.php'; ?></div>
<article class="dash-panel paciente-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Detalle de la Venta</h2></div><div class="table-container"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach(['Medicamento','Código SUNAT','Afectación tributaria','Pendiente','Stock','Cantidad','Precio','Cobertura (%)','Importe'] as $h):?><?php if(!$showSunat && in_array($h,['Código SUNAT','Afectación tributaria'],true)) continue; ?><th class="table-header-cell"><?= $h ?></th><?php endforeach;?></tr></thead><tbody id="fp-cart"></tbody></table></div><div class="table-footer-pagination"><span class="pagination-info" id="fp-cart-info">Mostrando 0 a 0 de 0</span><div class="pagination-controls"><button type="button" class="btn-page" id="fp-cart-prev" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>Anterior</button><div class="page-current" id="fp-cart-page">1</div><button type="button" class="btn-page" id="fp-cart-next" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg></button></div></div></article>
</div>
 <div id="fp-payment" class="fp-grid fp-payment-grid"><?= renderSelect('Medio de pago','metodo','credit-card','<option>EFECTIVO</option><option>YAPE</option><option>PLIN</option><option>TARJETA</option><option>TRANSFERENCIA</option>') ?><div id="fp-operation-wrap" hidden><?= renderInput('N.º de operación','operacion','file-text','Ingrese número de operación') ?></div><div id="fp-received-wrap"><?= renderInput('Monto recibido (S/)','recibido','banknote','0.00','number','min="0" step="0.01" inputmode="decimal"') ?></div><div id="fp-change-wrap"><?= renderInput('Vuelto (S/)','vuelto','calculator','0.00','text','readonly value="0.00"') ?></div></div>
 <div class="fp-totals"><div class="fp-summary"><div><span>Subtotal</span><strong id="fp-total">S/ 0.00</strong></div><div id="fp-insurance-row" hidden><span>Cargo al seguro</span><strong id="fp-insurance">S/ 0.00</strong></div><div class="fp-summary-due"><span>Total a pagar</span><strong id="fp-due">S/ 0.00</strong></div></div></div>
 <div class="flex flex-wrap items-center justify-end gap-3"><button id="fp-cancel-sale" type="button" class="<?= $red ?>"><i data-lucide="x" class="w-4 h-4"></i>Cancelar</button><button id="fp-sale" type="button" class="<?= $btn ?>"><i data-lucide="shopping-cart" class="w-4 h-4"></i>Generar Venta</button></div>
 <?php endif; ?>
 </div></div>
</div>
<?php if(!$isCash): ?>

<?php $fiscalInClientModal=true; $registeredPatientOnly=true; $documentOptions=''; foreach($documentos as $d){$documentOptions.='<option value="'.$e($d['nombre']).'">'.$e($d['nombre']).'</option>';} require __DIR__.'/../components/pos_client_modal.php'; ?>
<?php $removeIsCaja=false; require __DIR__.'/../components/pos_remove_modal.php'; ?>
    <div id="fp-rx-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0">
        <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365]" id="fp-rx-content" role="alertdialog" aria-modal="true" aria-labelledby="fp-rx-title">
            <div class="flex items-start gap-4 mb-5">
                <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-amber-200 bg-amber-50 dark:bg-amber-500/10 dark:border-amber-500/30 text-amber-500">
                    <i data-lucide="file-check" class="w-6 h-6"></i>
                </div>
                <div class="pt-1">
                    <h3 id="fp-rx-title" class="text-xl font-bold text-gray-900 dark:text-white">¿Verificar receta médica?</h3>
                    <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Esta venta contiene medicamentos sujetos a prescripción. Verifique la receta externa válida y los requisitos de dispensación antes de continuar.</p>
                    
                </div>
            </div>
            <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
                <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                <p class="text-[14.5px] font-medium leading-snug">Si no dispone de una receta válida, cancele la operación.</p>
            </div>
            <div class="flex items-center justify-end gap-4">
                <button type="button" id="fp-rx-cancel" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-red-600 hover:bg-red-700 transition-colors">
                    <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
                </button>
                <button type="button" id="fp-rx-confirm" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#2563eb] hover:bg-blue-700 transition-colors">
                    <i data-lucide="file-check" class="w-[18px] h-[18px]"></i> Confirmar receta
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if(!$isCash):$ticketModalTitle='Ticket de Venta';require __DIR__.'/../components/ticket_modal.php'; $printFormatTitle='Imprimir comprobante de pago'; $printFormatDescription='Seleccione el formato en el que desea imprimir el comprobante.'; require __DIR__.'/../components/print_format_modal.php';endif; ?>
<?php if(!$isCash): ?><script src="/Clinica_Saas/public/assets/js/pos_remove.js?v=<?= assetVersion('public/assets/js/pos_remove.js') ?>" defer></script>
<?php endif; ?>
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>" defer></script>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-stock.css?v=<?= assetVersion('public/assets/css/catalog-stock.css') ?>">
<script src="/Clinica_Saas/public/assets/js/catalog-stock.js?v=<?= assetVersion('public/assets/js/catalog-stock.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/pos_cart_selection.js?v=<?= assetVersion('public/assets/js/pos_cart_selection.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/pos_receptor_fiscal.js?v=<?= assetVersion('public/assets/js/pos_receptor_fiscal.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/farmacia_pos.js?v=<?= assetVersion('public/assets/js/farmacia_pos.js') ?>" defer></script>
