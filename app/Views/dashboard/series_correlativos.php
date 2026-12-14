<?php
require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$url='/Clinica_Saas/configuracion/series-correlativos';
$opts=static function(array $items)use($e){$html='';foreach($items as $k=>$v)$html.='<option value="'.$e($k).'">'.$e($v).'</option>';return $html;};
$types=[];foreach(FacturacionTenantService::SERIES_FIELDS as $k=>$v)$types[$k]=$v[0];
$sites=[];foreach($branches as $b)$sites[$b['id_sede']]=$b['nombre'].' — '.$b['codigo'];
?>
<?php foreach(['paciente','empleados','historia','historia_clinica','badges_tablas','facturacion_modal','series_correlativos'] as $css): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>">
<?php endforeach; ?>
<div class="paciente-wrapper" id="series-catalog" data-integration-enabled="<?= $integrationEnabled?'1':'0' ?>">
<div class="perfil-page-banner"><div class="perfil-page-banner__pattern" aria-hidden="true"></div><div class="perfil-page-banner__content"><i data-lucide="list-ordered"></i><div><h2>Series y Correlativos</h2><p>Administre las series por sucursal y ambiente.</p></div></div><a class="perfil-page-banner__back" href="/Clinica_Saas/dashboard"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg> Volver al Inicio</a></div>
<div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors"><div class="p-6 md:p-8 space-y-6">
<div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Series y Correlativos</h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1"><?= $integrationEnabled?'Gestione las series de comprobantes. La emisión en producción permanece bloqueada.':'Gestione las series internas. Las series electrónicas existentes están disponibles para consulta.' ?></p></div>
<?php if($message!==''): ?><span id="series-feedback" hidden data-title="<?= $e($feedbackTitle??($success?'Registro guardado':'Validación')) ?>" data-success="<?= $success?'1':'0' ?>" data-message="<?= $e($message) ?>"></span><?php endif; ?>
<?php if(!$entitled): ?><p class="text-sm text-slate-500">El plan no habilita esta configuración.</p><?php endif; ?>
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3 procedimientos-action-row">
<?php foreach(['create'=>['Nueva Serie','plus-circle','btn-verde'],'edit'=>['Modificar Serie','edit-3','bg-blue-600 hover:bg-blue-700'],'view'=>['Consultar Serie','eye','bg-slate-500'],'toggle'=>['Desactivar Serie','ban','bg-red-600 hover:bg-red-700'],'activate'=>['Activar Serie','check-circle','bg-emerald-500']] as $a=>$b): ?>
<button type="button" data-series-action="<?= $a ?>" <?= $a==='activate'?'hidden':'' ?> <?= ($a!=='create'||!$entitled)?'disabled':'' ?> class="<?= $a==='activate'?'hidden':'inline-flex' ?> items-center justify-center gap-2 <?= $b[2] ?> text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"><i data-lucide="<?= $b[1] ?>" class="w-[18px] h-[18px] stroke-[2.5]"></i><?= $b[0] ?></button>
<?php endforeach; ?></div>
<article class="dash-panel paciente-panel"><div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><form method="get" action="<?= $url ?>" class="search-form" id="search-series-form"><i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="search-series-input" autocomplete="off" class="search-input" placeholder="Buscar serie o sucursal..." value="<?= $e($search) ?>"></form></div></div>
<div class="table-container"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach(['N.º','Comprobante','Serie','Sucursal','Ambiente','Último','Siguiente','Estado'] as $h): ?><th class="table-header-cell"><?= $e($h) ?></th><?php endforeach; ?></tr></thead><tbody id="series-list">
<?php foreach($seriesRows as $i=>$r): ?><tr class="paciente-item" tabindex="0" aria-selected="false" data-series="<?= $e(json_encode($r,JSON_INVALID_UTF8_SUBSTITUTE)) ?>">
<?php foreach([($page-1)*10+$i+1,$r['label'],$r['serie'],$r['sucursal'].' — '.$r['codigo_sede'],($r['modo']==='INTERNO'?'Interno':($r['modo']==='BETA'?'Sandbox':'Producción')),str_pad((string)$r['last'],8,'0',STR_PAD_LEFT),str_pad((string)$r['next'],8,'0',STR_PAD_LEFT)] as $v): ?><td class="table-cell"><?= $e($v) ?></td><?php endforeach; ?><td class="table-cell procedure-status-cell"><span class="badge procedure-status-badge <?= $r['estado']?'cb-success':'cb-danger' ?>"><?= $r['estado']?'Activo':'Inactivo' ?></span></td></tr><?php endforeach; ?>
<?php if(!$seriesRows): ?><tr><td colspan="8" class="empty-state-cell"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron series.</span></div></td></tr><?php endif; ?></tbody></table></div>
<?php
                $inicioMuestra = $total ? ($page - 1) * 10 + 1 : 0;
                $finMuestra = min($page * 10, $total);
                $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $total ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/configuracion/series-correlativos?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/configuracion/series-correlativos?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
</div></div></div>
<div id="fe-action-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="series-title"><div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden w-full fe-form-dialog flex flex-col relative border border-slate-200 dark:border-slate-700">
  <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
   <div class="flex items-center gap-2.5"><i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white"></i><h3 id="series-title" class="text-lg font-bold text-slate-800 dark:text-white">Nueva serie</h3></div>
   <button type="button" data-series-close aria-label="Cerrar" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm"><i data-lucide="x" class="w-4 h-4"></i></button>
  </div>
<form method="post" action="<?= $url ?>" id="fe-action-form" novalidate class="flex flex-col min-h-0"><input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>"><input type="hidden" name="action" value="create"><input type="hidden" name="id" value="">
<div class="p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col gap-6 overflow-y-auto fe-form-body"><section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden"><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información de la serie</h4></div><div class="p-5 historia-fields historia-grid two">
<?= renderSelect('Tipo de comprobante','tipo','file-text',$opts($types),'required') ?>
<?= renderSelect('Sucursal','sede_id','building-2',$opts($sites),'disabled') ?>
<?= renderSelect('Ambiente','modo','globe',$opts(['BETA'=>'Sandbox','PRODUCCION'=>'Producción','INTERNO'=>'Interno']),'required') ?>
<?= renderInput('Serie','serie','hash','F001','text','required maxlength="10"') ?>
<?= renderInput('Correlativo inicial','inicio','list-ordered','','number','required min="1" max="99999999"') ?>
<?= renderSelect('Estado','estado','check-circle',$opts([1=>'Activo',0=>'Inactivo']),'required') ?>
</div></section></div>
<div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3"><button type="button" data-series-close class="flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="x" class="w-4 h-4"></i><span id="series-close-label">Cancelar</span></button><div id="series-save-wrap"><button type="submit" id="series-save" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm disabled:opacity-50"><i data-lucide="save" class="w-4 h-4"></i><span id="series-save-label">Guardar Cambios</span></button></div></div></form></div></div>
<?php $statusPrefix='series-status'; $statusCopy=['title'=>'¿Desactivar Serie?','intro'=>'Estás a punto de desactivar esta serie.','description'=>'Esta acción impedirá que la serie esté disponible para la emisión de nuevos comprobantes.','note'=>'Nota: Podrás reactivarla en cualquier momento.']; require __DIR__.'/../components/status_confirmation.php'; ?>
<form id="series-status-form" method="post" action="<?= $url ?>" hidden><input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value=""></form>
</div>
<script src="/Clinica_Saas/public/assets/js/series_correlativos.js?v=<?= assetVersion('public/assets/js/series_correlativos.js') ?>" defer></script>
