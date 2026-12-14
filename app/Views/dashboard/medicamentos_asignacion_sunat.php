<?php
$module = $activeView;
[$singular, $plural, $icon, $endpoint] = match ($module) {
    'medicamentos' => ['medicamento','medicamentos','pill','guardar-medicamento'],
    'insumos' => ['insumo','insumos','package','guardar-insumo'],
    'procedimientos' => ['procedimiento','procedimientos','stethoscope','guardar-procedimiento'],
    'especialidades' => ['especialidad','especialidades','layout-list','guardar-especialidad'],
    'servicios' => ['servicio','servicios','stethoscope','guardar-servicio'],
};
?>
<?php if ($module !== 'insumos'): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/insumos.css?v=<?= assetVersion('public/assets/css/insumos.css') ?>">
<?php endif; ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<?php if (in_array($module, ['medicamentos','especialidades','servicios'], true)): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-confirm.css?v=<?= assetVersion('public/assets/css/catalog-confirm.css') ?>">
<?php endif; ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/interconsultas.css?v=<?= assetVersion('public/assets/css/interconsultas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sunat-assignment.css?v=<?= assetVersion('public/assets/css/sunat-assignment.css') ?>">
<div class="paciente-wrapper" id="sunat-assignment-page" data-endpoint="/Clinica_Saas/api/<?= $endpoint ?>" data-plural="<?= $plural ?>" data-navigation-token="<?= htmlspecialchars($sunatNavigationToken, ENT_QUOTES, 'UTF-8') ?>">
  <div class="perfil-page-banner"><div class="perfil-page-banner__pattern" aria-hidden="true"></div>
    <div class="perfil-page-banner__content"><i data-lucide="tags"></i><div><h2>Asignación de códigos SUNAT</h2><p>Gestione la clasificación UNSPSC de <?= $plural ?>.</p></div></div>
    <a href="/Clinica_Saas/<?= $module ?>?token=<?= htmlspecialchars($sunatBackToken, ENT_QUOTES, 'UTF-8') ?>" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver Atrás</a>
  </div>
  <section class="dash-stats interconsulta-cards mb-6" aria-label="Resumen de asignación SUNAT">
    <?php foreach ([['Total '.$plural,'total','blue',$icon], ['Ya asignados','assigned','green','package-check'], ['Coincidencias','matches','purple','tags'], ['Sin coincidencia','pending','purple stat-card-cancelled','package-x']] as [$label,$key,$color,$icon]): ?>
      <article class="stat-card stat-card-<?= $color ?>"><div class="stat-top"><span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span></div><small><?= $label ?></small><strong id="sunat-count-<?= $key ?>">—</strong><p><?= ucfirst($plural) ?></p></article>
    <?php endforeach; ?>
  </section>
  <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] w-full relative transition-colors"><div class="p-6 md:p-8 space-y-6">
      <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de <?= $plural ?> para asignación SUNAT</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Revise las coincidencias o seleccione un código para <?= $plural ?> pendientes antes de confirmar la asignación.</p>
      </div>
      <?php if (in_array($module, ['especialidades','servicios'], true)): ?>
      <p class="text-sm text-slate-500 dark:text-slate-400">Se incluyen únicamente registros activos<?= $module === 'servicios' ? ' de la sede actual y de tipos admitidos por el Tarifario General' : '' ?>. Seleccione códigos que correspondan a la prestación facturable, no a la unidad organizativa.</p>
      <?php endif; ?>
    <p class="text-sm text-slate-600 dark:text-slate-300" id="sunat-summary" role="status" aria-live="polite" hidden>Analizando catálogo…</p>
      <div class="flex flex-wrap gap-3 items-center text-sm text-slate-700 dark:text-slate-200 sunat-assignment-filters">
        <label class="inline-flex items-center gap-2"><input type="checkbox" id="sunat-select-all" class="catalog-confirm-checkbox">Seleccionar todas las coincidencias</label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" id="sunat-only-pending" class="catalog-confirm-checkbox">Solo pendientes sin coincidencia</label>
      </div>
      <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<article class="dash-panel paciente-panel shrink-0">
        <div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" id="sunat-search" class="search-input" placeholder="Buscar <?= $singular ?> o código..." aria-label="Buscar <?= $singular ?> o código" autocomplete="off" spellcheck="false"></div></div></div>
        <div class="table-container sunat-assignment-table"><table class="pacientes-table"><thead><tr class="table-header-row"><th class="table-header-cell">Seleccionar</th><th class="table-header-cell">Código</th><th class="table-header-cell"><?= ucfirst($singular) ?></th><th class="table-header-cell">Código SUNAT</th><th class="table-header-cell">Estado</th></tr></thead><tbody id="sunat-assignment-rows"></tbody></table></div>
        <div class="table-footer-pagination"><span id="sunat-page-info" class="pagination-info"></span><div class="pagination-controls"><button type="button" id="sunat-prev" class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg> Anterior</button><div class="page-current" id="sunat-page-current">1</div><button type="button" id="sunat-next" class="btn-page btn-page-disabled" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6" /></svg></button></div></div>
      </article>
</div>
    <div class="flex flex-wrap items-center justify-end py-4 gap-3 sunat-assignment-actions"><a href="/Clinica_Saas/<?= $module ?>?token=<?= htmlspecialchars($sunatBackToken, ENT_QUOTES, 'UTF-8') ?>" id="sunat-cancel" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a><button type="button" id="sunat-apply" class="btn-verde text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center" disabled><i data-lucide="check" class="w-4 h-4 mr-2"></i>Confirmar asignación</button></div>
</div></div></div>
<template id="sunat-empty-state"><?php $emptyStateMessage = "No se encontraron registros."; require __DIR__ . "/../components/sunat_medication_empty_state.php"; ?></template>
<div id="sunat-assignment-loading" class="insumos-import-loading" role="status" aria-live="polite" aria-hidden="true">
  <div><span aria-hidden="true"></span><strong>Asignando códigos SUNAT...</strong><small>Estamos procesando <?= $plural ?>, espera un momento.</small></div>
</div>
<?php if ($module === 'medicamentos'): ?><script src="/Clinica_Saas/public/assets/js/catalog-confirm.js?v=<?= assetVersion('public/assets/js/catalog-confirm.js') ?>"></script><?php endif; ?>
<script src="/Clinica_Saas/public/assets/js/sunat-product.js?v=<?= assetVersion('public/assets/js/sunat-product.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/sunat-assignment.js?v=<?= assetVersion('public/assets/js/sunat-assignment.js') ?>"></script>
