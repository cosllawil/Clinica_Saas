<?php // Reutiliza el mismo modal de detalle de operaciones y su tabla; confirmación compartida. ?>
<dialog class="ft-dialog fi-dialog op-dialog" id="op-dialog">
 <header class="ft-modal-header"><i data-lucide="layers"></i><h3 id="op-title" tabindex="-1">Registrar Devolución</h3><button type="button" class="ft-modal-close" id="op-close" aria-label="Cerrar"><i data-lucide="x"></i></button></header>
 <div class="ft-modal-body">
  <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
  <article class="dash-panel paciente-panel">
   <div class="panel-heading paciente-panel-heading" id="op-detail-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input id="return-search" class="search-input" placeholder="Buscar por medicamento, lote o almacén..." autocomplete="off"></div></div></div>
   <div class="op-table-wrap table-container"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach(['Medicamento','Almacén','Lote','Vendido','Devuelto','Disponible'] as $label): ?><th class="table-header-cell" scope="col"><?= $e($label) ?></th><?php endforeach; ?></tr></thead><tbody id="return-items"></tbody></table></div>
   <div class="table-footer-pagination"><span id="return-count" class="pagination-info"></span><div class="pagination-controls"><button id="return-prev" type="button" class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg> Anterior</button><div id="return-page" class="page-current">1</div><button id="return-next" type="button" class="btn-page btn-page-disabled" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg></button></div></div>
  </article>
  </div>
  <section class="ft-modal-card mt-4"><div class="ft-modal-card-heading">Información de la devolución</div><div class="op-modal-content p-4">
   <div class="grid grid-cols-1 md:grid-cols-2 gap-4"><?= renderInput('Cantidad a devolver','return-qty','layers','Ingrese cantidad','number','id="return-qty" min="0.01" step="0.01" autocomplete="off" disabled') ?><?= renderInput('Cantidad disponible','return-available','package','Seleccione un lote','text','id="return-available" readonly') ?></div>
  </div></section>
 </div>
 <footer class="ft-actions"><button type="button" id="op-cancel" class="ft-btn ft-red"><i data-lucide="x"></i>Cancelar</button><button type="button" id="return-confirm" class="ft-btn ft-blue" disabled><i data-lucide="check"></i>Continuar</button></footer>
</dialog>
