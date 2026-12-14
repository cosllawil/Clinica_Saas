<?php require_once __DIR__.'/../../Services/AfectacionFiscal.php'; require_once __DIR__.'/../../Services/BillingPresentation.php'; $showSunat=BillingPresentation::showsSunat(); ?>
<?php if (!empty($sunatAssignmentPage)) { require __DIR__ . "/medicamentos_asignacion_sunat.php"; return; } ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="paciente-wrapper" id="medicamentos-container" data-catalog-filters="medicamentos" data-catalog="medicamentos" data-singular="medicamento">
  <div class="perfil-page-banner">
    <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
    <div class="perfil-page-banner__content"><i data-lucide="pill"></i>
      <div>
        <h2>Gestionar Medicamentos</h2>
        <p>Gestiona los medicamentos registrados en la clínica.</p>
      </div>
    </div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 12H5" />
        <path d="m12 19-7-7 7-7" />
      </svg>
      Volver al Inicio</a>
  </div>
  <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
    <div class="p-6 md:p-8 space-y-6">
      <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Medicamentos</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona los medicamentos registrados en la clínica. El stock disponible corresponde a Farmacia de la sede actual.</p>
      </div>
      <?php $catalogFilterModule = 'medicamentos'; $catalogFilterTitle = 'Medicamentos'; require __DIR__ . '/../components/catalog_search_filters.php'; ?>
      <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-nowrap overflow-x-auto items-center gap-3"><a href="/Clinica_Saas/nuevo-medicamento" id="btn-crear-medicamento" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="plus-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i>Nuevo Medicamento</a><button type="button" id="btn-editar-medicamento" disabled><i data-lucide="edit-3" class="w-[18px] h-[18px]"></i>Editar Medicamento</button><button type="button" id="btn-desactivar-medicamento" disabled><i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Medicamento</button>
        <button type="button" id="btn-importar-medicamentos" class="inline-flex items-center justify-center gap-2 bg-emerald-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg"><i data-lucide="file-up" class="w-[18px] h-[18px]"></i>Importar Excel</button>
        <?php require __DIR__ . "/../components/sunat_assignment_button.php"; ?>
        <form id="form-importar-medicamentos" action="/Clinica_Saas/medicamentos/importar" method="POST" enctype="multipart/form-data" class="hidden"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>"><input type="file" id="archivo-medicamentos" name="archivo" accept=".xlsx,.xlsm,.csv"></form>
      </div>
      <?php if (!empty($_SESSION['medicamentos_import_message'])): $pm = $_SESSION['medicamentos_import_message'];
        unset($_SESSION['medicamentos_import_message']); ?><div class="medicamentos-import-result mb-4 rounded-lg px-4 py-3 text-sm <?= $pm['type'] === 'success' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' ?>"><?= htmlspecialchars($pm['message'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
      <article class="dash-panel paciente-panel">
        <div class="panel-heading paciente-panel-heading">
          <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
          <div class="paciente-search-wrapper">
            <form action="/Clinica_Saas/medicamentos" method="GET" class="search-form" id="search-medicamentos-form"><i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="search-medicamentos-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por código o nombre..." class="search-input"  autocomplete="off"></form>
          </div>
        </div>
        <div class="table-container sunat-assignment-table">
          <table class="pacientes-table">
            <thead>
              <tr class="table-header-row">
                <th class="table-header-cell">Código</th>
                <?php if($showSunat): ?><th class="table-header-cell">Código SUNAT</th><th class="table-header-cell">Afectación tributaria</th><?php endif; ?>
                <th class="table-header-cell">Medicamento</th>
                <th class="table-header-cell">Forma</th>
                <th class="table-header-cell">Presentación</th>
                <th class="table-header-cell">Concentración</th>
                <th class="table-header-cell">Stock mínimo</th>
                <th class="table-header-cell">Stock disponible</th>
                <th class="table-header-cell">Estado</th>
                <th class="table-header-cell">Costo</th>
              </tr>
            </thead>
            <tbody id="medicamentos-list"><?php if (!empty($medicamentos)): foreach ($medicamentos as $medicamento): ?><tr class="paciente-item" tabindex="0" data-id="<?= htmlspecialchars((string)$medicamento['id_medicamento']) ?>" data-uuid="<?= htmlspecialchars((string)($medicamento['uuid'] ?? '')) ?>" data-estado="<?= htmlspecialchars((string)$medicamento['estado']) ?>" aria-selected="false">
                    <td class="table-cell"><?= htmlspecialchars($medicamento['med_CodMed']) ?></td>
                    <?php if($showSunat): ?><td class="table-cell"><?= htmlspecialchars((string)($medicamento['codigo_sunat'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></td><td class="table-cell"><?= htmlspecialchars(AfectacionFiscal::label($medicamento['afectacion_igv'] ?? null), ENT_QUOTES, 'UTF-8') ?></td><?php endif; ?>
                    <td class="table-cell">
                      <div class="patient-name"><?= htmlspecialchars($medicamento['med_Nombre']) ?></div>
                    </td>
                    <td class="table-cell muted"><?= htmlspecialchars((string)($medicamento['med_FormaFarmaceutica'] ?? '')) ?></td>
                    <td class="table-cell muted"><?= htmlspecialchars((string)($medicamento['med_Presen'] ?? '')) ?></td>
                    <td class="table-cell muted"><?= htmlspecialchars((string)($medicamento['med_Concen'] ?? '')) ?></td>
                    <td class="table-cell"><?php $stock = (int)$medicamento['stock_minimo'];
                                              $stockReference = true; require __DIR__ . '/_stock_badge.php'; ?></td>
                    <td class="table-cell"><?php $stock = (float)$medicamento['stock_disponible']; $stockMinimum = $medicamento['stock_minimo']; require __DIR__ . '/_stock_badge.php'; ?></td>
                    <td class="table-cell procedure-status-cell"><span class="badge procedure-status-badge <?= ((int)$medicamento['estado'] === 1 ? 'cb-success' : 'cb-danger') ?>"><?= ((int)$medicamento['estado'] === 1 ? 'ACTIVO' : 'INACTIVO') ?></span></td>
                    <td class="table-cell procedure-price-cell"><span class="badge cb-price">S/ <?= number_format((float)($medicamento['med_Costo'] ?? 0), 2) ?></span></td>
                  </tr><?php endforeach;
                                          else: ?><tr>
                  <td colspan="<?= 11 - 2*(int)!$showSunat ?>" class="empty-state-cell">
                    <?php require __DIR__ . "/../components/sunat_medication_empty_state.php"; ?>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <?php
        $inicioMuestra = $totalRegistros ? ($page - 1) * 10 + 1 : 0;
        $finMuestra = min($page * 10, $totalRegistros);
        $searchParam = '&amp;' . htmlspecialchars(http_build_query(array_filter($filters + ['search' => $search], static fn($value) => $value !== '')), ENT_QUOTES, 'UTF-8');
        ?>
        <div class="table-footer-pagination">
          <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
          <div class="pagination-controls">
            <?php if ($page > 1): ?>
              <a href="/Clinica_Saas/medicamentos?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
            <?php if ($page < $totalPaginas): ?>
              <a href="/Clinica_Saas/medicamentos?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
        </div>
      </article>
</div>
    </div>
  </div>
</div>
<div id="desactivar-medicamento-modal" class="catalog-overlay fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0">
  <div id="desactivar-medicamento-modal-content" class="catalog-dialog service-status-modal rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0">
    <div class="flex items-start gap-4 mb-5">
      <div class="service-status-icon service-status-icon--danger flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border"><i data-lucide="ban" class="w-6 h-6"></i></div>
      <div class="pt-1">
        <h3 class="text-xl font-bold">¿Desactivar Medicamento?</h3>
        <p class="service-status-description mt-1.5">Estás a punto de desactivar este medicamento.</p>
        <p class="service-status-description mt-2">Esta acción impedirá seleccionarlo en nuevos registros. Se conservará en este catálogo.</p>
      </div>
    </div>
    <div class="service-status-note flex gap-3 border rounded-xl p-4 mb-6"><i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
      <p class="text-[14.5px] font-medium">Nota: Podrás reactivarlo en cualquier momento.</p>
    </div>
    <div class="flex items-center justify-end gap-4"><button id="btn-cancel-desactivar-medicamento" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#0e5bc5]"><i data-lucide="x" class="w-[18px] h-[18px]"></i>Cancelar</button><button id="btn-confirm-desactivar-medicamento" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#d1242f]"><i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar</button></div>
  </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">

<div id="medicamentos-import-loading" class="procedimientos-import-loading" aria-live="polite" aria-busy="true">
  <div class="procedimientos-import-loading__box"><span class="procedimientos-import-loading__spinner"></span><strong>Importando medicamentos...</strong><small>Estamos procesando el archivo, espera un momento.</small></div>
</div>

<script src="/Clinica_Saas/public/assets/js/catalog-import.js?v=<?= assetVersion('public/assets/js/catalog-import.js') ?>&rev=3"></script>
<script src="/Clinica_Saas/public/assets/js/catalog-list.js?v=<?= assetVersion('public/assets/js/catalog-list.js') ?>&rev=2"></script>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/procedimientos.css?v=<?= assetVersion('public/assets/css/procedimientos.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/medicamentos.css?v=<?= assetVersion('public/assets/css/medicamentos.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-confirm.css?v=<?= assetVersion('public/assets/css/catalog-confirm.css') ?>">
<script src="/Clinica_Saas/public/assets/js/catalog-confirm.js?v=<?= assetVersion('public/assets/js/catalog-confirm.js') ?>"></script>

<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-stock.css?v=<?= assetVersion('public/assets/css/catalog-stock.css') ?>">

<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sunat-assignment.css?v=<?= assetVersion('public/assets/css/sunat-assignment.css') ?>">

<script src="/Clinica_Saas/public/assets/js/catalog-filters.js?v=<?= assetVersion('public/assets/js/catalog-filters.js') ?>"></script>
