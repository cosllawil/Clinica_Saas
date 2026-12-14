<?php require_once __DIR__.'/../../Services/BillingPresentation.php'; $showSunat=BillingPresentation::showsSunat(); ?>
<?php
require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$link=static fn($v,$id=0)=>$notesUrl.'?'.http_build_query(['token'=>$issue($v,(int)$id)]);
$money=static fn($v,$currency='PEN')=>($currency==='PEN'?'S/':$currency).' '.number_format((float)$v,2);
$singular=$type==='07'?'Nota de Crédito':'Nota de Débito';
?>
<?php foreach(['paciente','empleados','perfil','farmacia_inventario','farmacia_operaciones','farmacia_vencimientos','listado_filtros','badges_tablas','interconsultas','farmacia_pos','gestion_pagos','insumos','historia','sunat-assignment','procesamiento_compartido'] as $css): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>"><?php endforeach; ?>
<div class="paciente-wrapper" id="fi-root" data-mode="comprobantes">
<div class="perfil-page-banner"><div class="perfil-page-banner__pattern"></div><div class="perfil-page-banner__content"><i data-lucide="receipt"></i><div><h2><?= $e($title) ?></h2><p>Gestión de notas de comprobantes.</p></div></div><a href="<?= $e($view==='list'?'/Clinica_Saas/dashboard':$link('list')) ?>" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5" /><path d="m12 19-7-7 7-7" /></svg> <?= $view==='list'?'Volver al Inicio':'Volver Atrás' ?></a></div>
<?php if($view==='list'): ?>
<section class="dash-stats interconsulta-cards mb-6" aria-label="Resumen de notas">
<?php foreach([['Total notas',(int)($stats['total']??0),'blue','files'],['Aceptadas',(int)($stats['aceptadas']??0),'green','circle-check'],['Pendientes de emisión',(int)($stats['pendientes']??0),'purple','clock'],['Rechazadas',(int)($stats['rechazadas']??0),'purple stat-card-cancelled','circle-x']] as [$label,$count,$color,$icon]): ?>
<article class="stat-card stat-card-<?= $e($color) ?>"><div class="stat-top"><span class="stat-icon"><i data-lucide="<?= $e($icon) ?>"></i></span></div><small><?= $e($label) ?></small><strong><?= $e($count) ?></strong><p>Documentos</p></article>
<?php endforeach; ?></section><?php endif; ?>
<div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm border border-slate-200 dark:border-[#274365] w-full"><div class="p-6 md:p-8 space-y-6">
<div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white"><?= $e(match($view){'list'=>'Listado de '.$title,'references'=>'Seleccionar comprobante','new'=>'Nueva '.$singular,'edit'=>'Editar '.$singular,default=>'Detalle de la '.$singular}) ?></h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1"><?= $e(match($view){'list'=>'Consulte y gestione las notas registradas.','references'=>'Busque y seleccione el comprobante de referencia para registrar la nota correspondiente.','new'=>'Complete los datos de la nota a partir del comprobante seleccionado.','edit'=>'Actualice los datos de la nota seleccionada.',default=>'Consulte la información y los importes de la nota registrada.'}) ?></p></div>
<?php if($message): ?><input type="hidden" id="caja-notas-feedback" data-title="<?= $e($message['title']??($message['success']?'Registro guardado':'Validación')) ?>" data-tone="<?= $message['success']?'success':'error' ?>" value="<?= $e($message['text']) ?>"><?php endif; ?>
<?php if($view==='list'||$view==='references'): ?>
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3">
<?php if($view==='list'&&$canCreate): ?><button type="button" id="btn-crear-nota" data-url="<?= $e($link('references')) ?>" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="plus" class="w-[18px] h-[18px] stroke-[2.5]"></i>Nueva <?= $e($singular) ?></button><?php endif; ?>
<?php if($view==='list'&&$canCreate): ?><button type="button" id="btn-editar-nota" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all text-white disabled:opacity-50 disabled:cursor-not-allowed bg-amber-500 hover:bg-amber-600"><i data-lucide="edit-3" class="w-[18px] h-[18px] stroke-[2.5]"></i><?= $e('Editar '.$singular) ?></button><button type="button" id="btn-eliminar-nota" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all text-white disabled:opacity-50 disabled:cursor-not-allowed bg-red-600 hover:bg-red-700"><i data-lucide="trash-2" class="w-[18px] h-[18px] stroke-[2.5]"></i><?= $e('Eliminar '.$singular) ?></button><?php endif; ?>
<button type="button" id="btn-accion-nota" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all"><i data-lucide="<?= $view==='list'?'eye':'check' ?>" class="w-[18px] h-[18px] stroke-[2.5]"></i><?= $view==='list'?'Ver detalle':'Seleccionar comprobante' ?></button>
<?php if($view==='list'): ?><button type="button" id="btn-emitir-nota" disabled title="Emisión de notas" class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all text-white disabled:opacity-50 disabled:cursor-not-allowed "><i data-lucide="send" class="w-[18px] h-[18px] stroke-[2.5]"></i>Emitir nota</button><button type="button" id="btn-pdf-nota" data-preview-title="<?= $e($type==='07'?'Nota de crédito':'Nota de débito') ?>" disabled title="Descargar representación de la nota" class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all text-white disabled:opacity-50 disabled:cursor-not-allowed op-purple"><i data-lucide="file-down" class="w-[18px] h-[18px] stroke-[2.5]"></i>Descargar PDF</button><?php endif; ?>
</div>
<?php if($view==='list'&&$canCreate): ?>
<div id="caja-notas-emit-loading" class="procedimientos-import-loading" role="status" aria-live="polite" aria-busy="true">
    <div class="procedimientos-import-loading__box"><span class="procedimientos-import-loading__spinner" aria-hidden="true"></span><strong>Emitiendo <?= $e($singular) ?>...</strong><small>Estamos procesando el documento, espera un momento.</small></div>
</div>
<form id="caja-notas-emit-form" method="post" hidden><input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>"></form>
<form id="caja-notas-delete-form" method="post" hidden><input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>"></form>
<?php $removeIsCaja=true; require __DIR__.'/../components/pos_remove_modal.php'; ?>
<script src="/Clinica_Saas/public/assets/js/pos_remove.js?v=<?= assetVersion('public/assets/js/pos_remove.js') ?>" defer></script>
<?php endif; ?>
<article class="dash-panel paciente-panel" id="caja-notas-list-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><form method="get" action="<?= $e($notesUrl) ?>" class="search-form" id="search-caja-notas-form"><input type="hidden" name="token" value="<?= $e($token?:$issue('list')) ?>"><i data-lucide="search" class="search-icon"></i><input type="text" class="search-input" id="search-caja-notas-input" name="q" value="<?= $e($search) ?>" placeholder="Buscar comprobante o paciente..." maxlength="100" autocomplete="off" aria-label="Buscar comprobante o paciente"></form></div></div>
<div class="table-container gp-table bg-white dark:bg-[#122442]"><table class="pacientes-table bg-white dark:bg-[#122442]"><thead><tr class="table-header-row"><?php foreach($view==='list'?['Fecha','Referencia','Paciente','Motivo','Importe','Estado']:['Fecha','Comprobante','Paciente','Total'] as $h): ?><th class="table-header-cell"><?= $e($h) ?></th><?php endforeach; ?></tr></thead><tbody id="caja-notas-list">
<?php foreach($rows as $r): ?><tr class="paciente-item" tabindex="0" aria-selected="false" data-url="<?= $e($view==='list'?$link('detail',$r['id']):$link('new',$r['id_comprobante'])) ?>" <?php if($view==='list'&&$canCreate): ?><?php if(empty($r['beta_emision_id'])): ?>data-edit-url="<?= $e($link('edit',$r['id'])) ?>" data-delete-url="<?= $e($link('delete',$r['id'])) ?>"<?php endif; ?> <?php if(!empty($r['beta_reference_id'])): ?>data-emit-mode="BETA" data-emit-url="<?= $e(!empty($r['beta_allowed'])?$link('beta-emit',$r['id']):'') ?>" data-pdf-url="<?= $e(!empty($r['beta_pdf'])?$link('beta-pdf',$r['id']):'') ?>"<?php endif; ?><?php endif; ?>><?php foreach($view==='list'?[date('d/m/Y H:i',strtotime($r['fecha'])),$r['serie'].'-'.$r['numero'],$r['paciente'],$motives[$r['motivo']]??$r['motivo'],$money($r['importe'],$r['moneda'])]:[date('d/m/Y H:i',strtotime($r['fecha'])),$r['serie'].'-'.$r['numero'].((int)$r['id_comprobante']<0?' · Sandbox':''),$r['paciente'],$money($r['total'],$r['moneda'])] as $v): ?><td class="table-cell"><?= $e($v) ?></td><?php endforeach; ?><?php if($view==='list'): ?><td class="table-cell"><span class="fi-badge cb-price"><?= $e(!empty($r['beta_reference_id'])?(($r['estado_emision']??'PENDIENTE').' · Sandbox'):'Borrador') ?></span></td><?php endif; ?></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="<?= $view==='list'?6:4 ?>" class="empty-state-cell"><?php require __DIR__.'/../components/gestion_pagos_empty.php'; ?></td></tr><?php endif; ?></tbody></table></div>
<div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $total?($page-1)*10+1:0 ?> a <?= min($page*10,$total) ?> de <?= $total ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="<?= $e($notesUrl.'?'.http_build_query(['token'=>$token?:$issue('list'),'q'=>$search,'page'=>$page-1])) ?>" class="btn-page btn-page-link">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </a>
                        <?php else: ?>
                            <button class="btn-page btn-page-disabled" disabled>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </button>
                        <?php endif; ?>
                        <div class="page-current">
                            <?= $page ?>
                        </div>
                        <?php if ($page < $pages): ?>
                            <a href="<?= $e($notesUrl.'?'.http_build_query(['token'=>$token?:$issue('list'),'q'=>$search,'page'=>$page+1])) ?>" class="btn-page btn-page-link">
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        <?php else: ?>
                            <button class="btn-page btn-page-disabled" disabled>
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div></article>
</div>
<?php else: ?>
<section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden" aria-labelledby="caja-notas-reference-title">
    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
        <h4 id="caja-notas-reference-title" class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos del comprobante</h4>
    </div>
    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <?= renderInput('Comprobante','nota_ref_comprobante','receipt','', 'text', 'readonly aria-label="Comprobante" value="'.$e($reference['serie'].'-'.$reference['numero']).'"') ?>
        <?= renderInput('Paciente','nota_ref_paciente','user','', 'text', 'readonly aria-label="Paciente" value="'.$e($reference['paciente']).'"') ?>
        <?= renderInput('Total original','nota_ref_total','calculator','', 'text', 'readonly aria-label="Total original" value="'.$e($money($reference['total'],$reference['moneda'])).'"') ?>
        <?= renderInput('Serie y correlativo','nota_ref_serie','hash','', 'text', 'readonly aria-label="Serie y correlativo" value="'.$e($emission?($emission['serie'].'-'.str_pad((string)$emission['numero'],8,'0',STR_PAD_LEFT)):'Pendiente de asignación').'"') ?>
    </div>
</section>
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<article class="dash-panel paciente-panel" id="caja-notas-detail-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Detalle del comprobante original</h2></div><div class="table-container gp-table bg-white dark:bg-[#122442]"><table class="pacientes-table bg-white dark:bg-[#122442]"><thead><tr class="table-header-row"><?php foreach(['Concepto','Código SUNAT','Cantidad','Precio','Subtotal'] as $h): if(!$showSunat && $h==='Código SUNAT') continue; ?><th class="table-header-cell"><?= $h ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach($notesItems as $index => $r): ?><tr class="paciente-item" data-note-item<?= $index >= 10 ? ' hidden' : '' ?>><?php foreach([$r['concepto'],...($showSunat?[$r['codigo_sunat']?:'—']:[]),$r['cantidad'],$money($r['precio_unitario'],$reference['moneda']),$money($r['subtotal'],$reference['moneda'])] as $v): ?><td class="table-cell"><?= $e($v) ?></td><?php endforeach; ?></tr><?php endforeach; ?><?php if(!$notesItems): ?><tr><td colspan="<?= 5 - (int)!$showSunat ?>" class="empty-state-cell"><?php require __DIR__.'/../components/gestion_pagos_empty.php'; ?></td></tr><?php endif; ?></tbody></table></div><div class="table-footer-pagination">
    <span class="pagination-info" aria-live="polite">Mostrando <?= $notesItems ? 1 : 0 ?> a <?= min(10,count($notesItems)) ?> de <?= count($notesItems) ?></span>
    <div class="pagination-controls">
        <button type="button" class="btn-page btn-page-disabled" data-detail-prev disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg> Anterior</button>
        <div class="page-current" aria-live="polite">1</div>
        <button type="button" class="btn-page <?= count($notesItems)>10?'btn-page-link':'btn-page-disabled' ?>" data-detail-next <?= count($notesItems)<=10?'disabled':'' ?>>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6" /></svg></button>
    </div>
</div></article>
</div>
<?php if($view==='detail'&&$draft): ?>
<section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden" aria-labelledby="caja-notas-adjustment-title">
<div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 id="caja-notas-adjustment-title" class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos de la nota</h4></div>
<div class="p-6 space-y-4"><div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<?= renderInput('Motivo','nota_detalle_motivo','receipt','','text','readonly aria-label="Motivo" value="'.$e($motives[$draft['motivo']]??$draft['motivo']).'"') ?>
<?= renderInput('Importe de la nota','nota_detalle_importe','calculator','','text','readonly aria-label="Importe de la nota" value="'.$e($money($draft['importe'],$reference['moneda'])).'"') ?>
</div>
<div><label for="nota-detalle-sustento" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Sustento</label><div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="file-text" class="w-[18px] h-[18px]"></i></span><textarea id="nota-detalle-sustento" rows="4" readonly class="flex-1 min-w-0 w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors"><?= $e($draft['sustento']) ?></textarea></div></div>
</div></section>
<div class="historia-actions"><a href="<?= $e($link('list')) ?>" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a></div>
<?php else: ?>
<form id="caja-notas-form" method="post" novalidate action="<?= $e($notesUrl.'?'.http_build_query(['token'=>$token])) ?>" class="space-y-4" data-note-type="<?= $e($type) ?>"><input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>">
<section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden" aria-labelledby="caja-notas-adjustment-title">
<div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 id="caja-notas-adjustment-title" class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos de la nota</h4></div>
<div class="p-6 space-y-4"><div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<?php $opts='<option value="">Seleccionar motivo...</option>';foreach($motives as $code=>$label)$opts.='<option value="'.$e($code).'"'.((string)($draft['motivo']??'')===(string)$code?' selected':'').'>'.$e($code.' - '.$label).'</option>';echo renderSelect('Motivo SUNAT','motivo','receipt',$opts,'required'); ?>
<?= renderInput('Importe de la nota ('.$e($reference['moneda']).')','importe','calculator','0.00','number','required min="0.01" step="0.01" max="'.($type==='07'?$e($reference['total']):'999999999999.99').'" value="'.$e($draft['importe']??'').'"') ?>
</div>
<div><label for="nota-sustento" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Sustento del motivo</label><div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="file-text" class="w-[18px] h-[18px]"></i></span><textarea id="nota-sustento" name="sustento" rows="4" required minlength="5" maxlength="250" placeholder="Describa el motivo" class="flex-1 min-w-0 w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors"><?= $e($draft['sustento']??'') ?></textarea></div></div>
</div></section>
<div class="historia-actions"><a href="<?= $e($link('list')) ?>" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a><button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center" <?= (!$notesItems || !$motives)?'disabled':'' ?>><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button></div></form><?php endif; ?>
<?php endif; ?></div></div></div>

<?php if($view==='list'): ?>
<?php $ticketModalTitle=$type==='07'?'Nota de crédito':'Nota de débito'; require __DIR__.'/../components/ticket_modal.php'; ?>
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>" defer></script>
<?php endif; ?>
<script src="/Clinica_Saas/public/assets/js/caja_notas.js?v=<?= assetVersion('public/assets/js/caja_notas.js') ?>" defer></script>
