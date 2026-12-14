<?php require_once __DIR__.'/../../Services/AfectacionFiscal.php'; require_once __DIR__.'/../../Services/BillingPresentation.php'; $showSunat=BillingPresentation::showsSunat(); ?>
<?php if (!empty($sunatAssignmentPage)) { require __DIR__ . "/medicamentos_asignacion_sunat.php"; return; } ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<?php require_once __DIR__ . '/../components/form_components.php'; ?>

<div class="paciente-wrapper" id="insumos-container" data-catalog-filters="insumos">
  <div class="perfil-page-banner">
    <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
    <div class="perfil-page-banner__content"><i data-lucide="package"></i>
      <div>
        <h2>Gestionar Insumos</h2>
        <p>Visualiza y gestiona los insumos médicos registrados.</p>
      </div>
    </div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 12H5" />
        <path d="m12 19-7-7 7-7" />
      </svg>Volver al Inicio</a>
  </div>
  <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
    <div class="p-6 md:p-8 space-y-6">
      <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Insumos</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Código, nombre y datos farmacéuticos de los insumos.</p>
      </div>
      <?php $catalogFilterModule = 'insumos'; $catalogFilterTitle = 'Insumos'; require __DIR__ . '/../components/catalog_search_filters.php'; ?>
      <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-nowrap overflow-x-auto items-center gap-3"><a href="/Clinica_Saas/nuevo-insumo" id="btn-crear-insumo" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="plus-circle" class="w-[18px] h-[18px]"></i>Nuevo Insumo</a><button type="button" id="btn-editar-insumo" disabled><i data-lucide="edit-3" class="w-[18px] h-[18px]"></i>Editar Insumo</button><button type="button" id="btn-desactivar-insumo" disabled><i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Insumo</button><button type="button" id="btn-importar-insumo" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="file-up" class="w-[18px] h-[18px]"></i>Importar Excel</button>
<?php require __DIR__ . "/../components/sunat_assignment_button.php"; ?>
        <form id="form-importar-insumo" action="/Clinica_Saas/insumos/importar" method="POST" enctype="multipart/form-data" class="hidden"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>"><input type="file" id="archivo-insumo" name="archivo" accept=".xlsx,.xlsm,.csv"></form>
      </div>
      <?php if (!empty($_SESSION['insumos_import_message'])): $im = $_SESSION['insumos_import_message'];
        unset($_SESSION['insumos_import_message']); ?><div class="insumos-import-result"><?= htmlspecialchars($im['message'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
      <article class="dash-panel paciente-panel">
        <div class="panel-heading paciente-panel-heading">
          <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
          <div class="paciente-search-wrapper">
            <form action="/Clinica_Saas/insumos" method="GET" class="search-form" id="search-insumos-form"><i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="search-insumos-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por código o nombre..." class="search-input" ></form>
          </div>
        </div>
        <div class="table-container sunat-assignment-table">
          <table class="pacientes-table">
            <thead>
              <tr class="table-header-row">
                <th class="table-header-cell">Código</th>
<?php if($showSunat): ?><th class="table-header-cell">Código SUNAT</th><th class="table-header-cell">Afectación tributaria</th><?php endif; ?>
                <th class="table-header-cell">Nombre</th>
                <th class="table-header-cell">Forma</th>
                <th class="table-header-cell">Presentación</th>
                <th class="table-header-cell">Concentración</th>
                <th class="table-header-cell">Costo</th>
                <th class="table-header-cell">Stock mínimo</th>
                <th class="table-header-cell">Stock disponible</th>
                <th class="table-header-cell">Estado</th>
              </tr>
            </thead>
            <tbody id="insumos-list"><?php if ($insumos): foreach ($insumos as $insumo): ?><tr class="paciente-item" data-id="<?= htmlspecialchars((string)$insumo['id_insumo']) ?>" data-uuid="<?= htmlspecialchars((string)($insumo['uuid'] ?? '')) ?>" data-estado="<?= htmlspecialchars((string)($insumo['estado'] ?? '1')) ?>" aria-selected="false">
                    <td class="table-cell"><?= htmlspecialchars((string)$insumo['ins_CodIns']) ?></td>
<?php if($showSunat): ?><td class="table-cell"><?= htmlspecialchars((string)($insumo['codigo_sunat'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></td><td class="table-cell"><?= htmlspecialchars(AfectacionFiscal::label($insumo['afectacion_igv'] ?? null), ENT_QUOTES, 'UTF-8') ?></td><?php endif; ?>
                    <td class="table-cell">
                      <div class="patient-name"><?= htmlspecialchars((string)$insumo['ins_Nombre']) ?></div>
                    </td>
                    <td class="table-cell"><?= htmlspecialchars((string)($insumo['ins_FormaFarmaceutica'] ?? '')) ?></td>
                    <td class="table-cell"><?= htmlspecialchars((string)($insumo['ins_Presen'] ?? '')) ?></td>
                    <td class="table-cell"><?= htmlspecialchars((string)($insumo['ins_Concen'] ?? '')) ?></td>
                    <td class="table-cell"><span class="badge cb-price">S/ <?= number_format((float)($insumo['ins_Costo'] ?? 0), 2) ?></span></td>
                    <td class="table-cell"><?php $stock = (int)($insumo['stock_minimo'] ?? 0);
                                            $stockReference = true; require __DIR__ . '/_stock_badge.php'; ?></td>
                    <td class="table-cell"><?php $stock = (float)$insumo['stock_disponible']; $stockMinimum = $insumo['stock_minimo'] ?? 0; require __DIR__ . '/_stock_badge.php'; ?></td>
                    <td class="table-cell"><span class="badge <?= ((int)($insumo['estado'] ?? 1) === 1 ? 'cb-success' : 'cb-danger') ?>"><?= ((int)($insumo['estado'] ?? 1) === 1 ? 'ACTIVO' : 'INACTIVO') ?></span></td>
                  </tr><?php endforeach;
                    else: ?><tr>
                  <td colspan="<?= 11 - 2*(int)!$showSunat ?>" class="empty-state-cell">
                    <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                        <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                        <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                        <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                      </svg><span class="empty-state-text">No se encontraron insumos.</span></div>
                  </td>
                </tr><?php endif; ?></tbody>
          </table>
        </div>
        <?php $inicioMuestra = $totalRegistros ? ($page - 1) * 10 + 1 : 0;
        $finMuestra = min($page * 10, $totalRegistros);
        $searchParam = '&amp;' . htmlspecialchars(http_build_query(array_filter($filters + ['search' => $search], static fn($value) => $value !== '')), ENT_QUOTES, 'UTF-8'); ?><div class="table-footer-pagination"><span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
          <div class="pagination-controls"><?php if ($page > 1): ?><a href="/Clinica_Saas/insumos?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="m15 18-6-6 6-6" />
                </svg>Anterior</a><?php else: ?><button class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="m15 18-6-6 6-6" />
                </svg>Anterior</button><?php endif; ?><div class="page-current"><?= $page ?></div><?php if ($page < $totalPaginas): ?><a href="/Clinica_Saas/insumos?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="m9 18 6-6-6-6" />
                </svg></a><?php else: ?><button class="btn-page btn-page-disabled" disabled>Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="m9 18 6-6-6-6" />
                </svg></button><?php endif; ?></div>
        </div>
      </article>
</div>
    </div>
  </div>
</div>
<div id="insumos-import-loading" class="insumos-import-loading">
  <div><span></span><strong>Importando insumos...</strong><small>Estamos procesando el archivo, espera un momento.</small></div>
</div>

<div id="desactivar-insumo-modal" class="catalog-overlay fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0">
  <div id="desactivar-insumo-modal-content" class="catalog-dialog service-status-modal rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0">
    <div class="flex items-start gap-4 mb-5">
      <div class="service-status-icon service-status-icon--danger flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border"><i data-lucide="ban" class="w-6 h-6"></i></div>
      <div class="pt-1">
        <h3 class="text-xl font-bold">¿Desactivar Insumo?</h3>
        <p class="service-status-description mt-1.5">Estás a punto de desactivar este insumo.</p>
        <p class="service-status-description mt-2">Esta acción lo ocultará de los listados y no estará disponible para nuevos registros.</p>
      </div>
    </div>
    <div class="service-status-note flex gap-3 border rounded-xl p-4 mb-6"><i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
      <p class="text-[14.5px] font-medium">Nota: Podrás reactivarlo en cualquier momento.</p>
    </div>
    <div class="flex items-center justify-end gap-4"><button id="btn-cancel-desactivar-insumo" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#0e5bc5]"><i data-lucide="x" class="w-[18px] h-[18px]"></i>Cancelar</button><button id="btn-confirm-desactivar-insumo" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#d1242f]"><i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar</button></div>
  </div>
</div><link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sunat-assignment.css?v=<?= assetVersion('public/assets/css/sunat-assignment.css') ?>">

<script src="/Clinica_Saas/public/assets/js/catalog-filters.js?v=<?= assetVersion('public/assets/js/catalog-filters.js') ?>"></script>
