<?php require_once __DIR__.'/../components/form_components.php';
require_once __DIR__.'/../../Core/VisibleText.php';
$h=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$esBase=(int)($tipoEdit['es_base']??0)===1;


?>
<div class="<?= $formMode ? 'historia-page' : 'paciente-wrapper' ?>" id="tipos-prestacion-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="list"></i><div><h2><?= $formMode ? ($tipoEdit ? 'Editar Tipo de Prestación' : 'Registro de Tipo de Prestación') : 'Tipos de prestación' ?></h2><p><?= $formMode ? 'Complete los datos del tipo de prestación.' : 'Administra los tipos de prestación registrados en la clínica.' ?></p></div></div>
        <a href="<?= $formMode ? '/Clinica_Saas/tipos-prestacion' : '/Clinica_Saas/dashboard' ?>" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg> <?= $formMode ? 'Volver Atrás' : 'Volver al Inicio' ?></a>
    </div>
    <?php if ($formMode): ?>
    <form class="historia-card relative" id="form-tipo-prestacion" action="/Clinica_Saas/api/guardar-tipo-prestacion" method="post" autocomplete="off" novalidate>
        <input type="hidden" name="_csrf" value="<?= $h(Csrf::token()) ?>"><input type="hidden" name="token" value="<?= $h($formToken) ?>"><input type="hidden" name="id_tipo_prestacion" value="<?= $h($tipoEdit['id_tipo_prestacion']??'') ?>">
        <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white"><?= $tipoEdit?'Editar tipo de prestación':'Registro de tipo de prestación' ?></h3><p class="text-sm text-slate-500 dark:text-slate-400"><?= $esBase ? 'Actualiza el nombre del tipo base. Su configuración permanece protegida.' : 'Selecciona las prestaciones existentes que pertenecerán a este tipo.' ?></p></div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden"><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4></div><div class="p-5 historia-fields">
            <div class="historia-grid tipo-fields-grid">
                <?= renderInput('Código','codigo','hash','Generado automáticamente','text','readonly tabindex="-1" maxlength="30" value="'.$h(strtoupper($tipoEdit['codigo']??$codigoNuevo)).'"') ?>
                <?= renderInput('Nombre','nombre','list','Ej. Laboratorio','text','required maxlength="150" value="'.$h($tipoEdit['nombre']??'').'"') ?>
                <?php ob_start(); foreach($origenes as $key=>$nombre): if($tipoEdit&&$tipoEdit['origen_catalogo']!==$key)continue; ?><option value="<?= $h($key) ?>" <?= ($tipoEdit['origen_catalogo']??'procedimiento')===$key?'selected':'' ?>><?= $h($nombre) ?></option><?php endforeach; echo renderSelect('Catálogo asociado','origen_catalogo','database',ob_get_clean(),$esBase?'disabled':'required'); ?>

                <?php ob_start(); foreach($estadosTipo as $estado): if($esBase&&(int)$estado['valor']!==1)continue; ?><option value="<?= (int)$estado['valor'] ?>" <?= (int)($tipoEdit['estado']??1)===(int)$estado['valor']?'selected':'' ?>><?= $h(VisibleText::format($estado['nombre'])) ?></option><?php endforeach; echo renderSelect('Estado','estado','shield-check',ob_get_clean(),$esBase?'disabled':''); ?>
            </div>
            <?php if(!$esBase): ?>
            <div class="min-w-0 tipo-items-field">
                <?= renderSelect('Prestaciones asociadas','tipo-items','clipboard-list','','multiple') ?>
                <?php foreach($catalogos as $origen=>$items): ?><template id="tipo-items-<?= $h($origen) ?>"><?php foreach($items as $item): ?><option value="<?= (int)$item['id'] ?>" <?= in_array((int)$item['id'],$itemsSeleccionados,true)?'selected':'' ?>><?= $h(VisibleText::format($item['nombre'])) ?></option><?php endforeach; ?></template><?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        </div>
        <div class="historia-actions"><a href="/Clinica_Saas/tipos-prestacion" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a><button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg inline-flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button></div>
    </form>
    <?php else: ?>
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de tipos de prestación</h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona los tipos de prestación registrados.</p></div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3">
                <a href="/Clinica_Saas/tipos-prestacion?token=<?= $h($nuevoToken) ?>" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="plus-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i>Nueva Presentación</a>
                <button type="button" id="btn-editar-tipo-prestacion" disabled><i data-lucide="edit-3" class="w-[18px] h-[18px]"></i>Editar Presentación</button>
                <button type="button" id="btn-desactivar-tarifa" data-csrf="<?= $h(Csrf::token()) ?>" disabled><i data-lucide="ban" class="w-[18px] h-[18px]"></i><span>Desactivar Presentación</span></button>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" id="search-tipos-input" placeholder="Buscar por código o descripción..." class="search-input" autocomplete="off" aria-label="Buscar tipos de prestación"></div></div></div>
                <div class="table-container"><table class="pacientes-table"><thead><tr class="table-header-row"><th class="table-header-cell">Código</th><th class="table-header-cell">Descripción</th><th class="table-header-cell">Catálogo asociado</th><th class="table-header-cell">Estado</th><th class="table-header-cell">Clasificación</th></tr></thead><tbody id="tipos-list">
                <?php foreach ($tiposPrestacion as $t): ?>
                    <tr class="paciente-item" data-token="<?= $h($t['token']??'') ?>" data-editable="1" data-base="<?= (int)$t['es_base'] ?>" data-estado="<?= (int)$t['estado'] ?>" aria-selected="false" tabindex="0"><td class="table-cell"><?= $h(strtoupper($t['codigo'])) ?></td><td class="table-cell"><div class="patient-name"><?= $h(VisibleText::format($t['nombre'])) ?></div></td><td class="table-cell muted"><?= $h($origenes[$t['origen_catalogo']]) ?></td><td class="table-cell"><span class="badge <?= (int)$t['estado'] ? 'cb-success' : 'cb-danger' ?>"><?= (int)$t['estado'] ? 'ACTIVO' : 'INACTIVO' ?></span></td><td class="table-cell muted"><?= (int)$t['es_base'] ? 'Tipo base' : 'Personalizado' ?></td></tr>
                <?php endforeach; ?>
                <tr id="tipos-empty" hidden><td colspan="5" class="empty-state-cell"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron tipos de prestación.</span></div></td></tr>
                </tbody></table></div>
                <div class="table-footer-pagination"><span class="pagination-info" id="tipos-info" aria-live="polite"></span><div class="pagination-controls"><button type="button" class="btn-page" id="tipos-prev"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg> Anterior</button><div class="page-current" id="tipos-page">1</div><button type="button" class="btn-page" id="tipos-next">Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6" /></svg></button></div></div>
            </article>
</div>
        </div>
    </div>
    <div id="tipo-estado-modal" class="catalog-overlay fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="tipo-estado-title">
        <div class="catalog-dialog service-status-modal rounded-2xl shadow-2xl w-full max-w-[460px] p-6">
            <div class="flex items-start gap-4 mb-5"><div class="service-status-icon service-status-icon--danger flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border"><i data-lucide="ban" class="w-6 h-6"></i></div><div class="pt-1"><h3 id="tipo-estado-title" class="text-xl font-bold"></h3><p class="service-status-description mt-1.5"></p></div></div>
            <div class="service-status-note flex gap-3 border rounded-xl p-4 mb-6"><i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i><p class="text-[14.5px] font-medium">Los precios y las asociaciones existentes se conservarán.</p></div>
            <div class="flex items-center justify-end gap-4"><button type="button" class="catalog-cancel"><i data-lucide="x"></i>Cancelar</button><button type="button" class="catalog-continue"><i data-lucide="ban"></i>Desactivar</button></div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php foreach(['perfil','historia','paciente','empleados','badges_tablas','tipos_prestacion','catalog-confirm'] as $css): ?><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>"><?php endforeach; ?>
<script src="/Clinica_Saas/public/assets/js/tipos_prestacion.js?v=<?= assetVersion('public/assets/js/tipos_prestacion.js') ?>"></script>
