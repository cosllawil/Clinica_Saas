<?php require_once __DIR__.'/../../Services/AfectacionFiscal.php'; require_once __DIR__.'/../../Services/BillingPresentation.php'; $showSunat=BillingPresentation::showsSunat(); ?>
<?php require_once __DIR__.'/../../Core/VisibleText.php'; require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="paciente-wrapper" id="tarifas-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="coins"></i>
            <div>
                <h2>Tarifario General</h2>
                <p>Administra consultas, procedimientos, insumos y sus coberturas.</p>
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
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Tarifas</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona las tarifas de la sede actual y las de ámbito general de la clínica.</p>
            </div>
            <form action="/Clinica_Saas/tarifas" method="GET" id="search-tarifas-form" class="listado-filtros listado-filtros-doble">
                    <div class="min-w-0">
                        <label for="tarifa-filter-type" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Tipo de prestación</label>
                        <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <div class="flex-1 ml-1 relative flex items-center listado-select-inner">
                                <select id="tarifa-filter-type" name="tipo" class="w-full bg-transparent dark:text-slate-200 outline-none"><option value="">Todos los tipos</option><?php foreach($tiposPrestacion as $t): ?><option value="<?= htmlspecialchars($t['codigo']) ?>" <?= $tipo===$t['codigo']?'selected':'' ?>><?= htmlspecialchars(VisibleText::format($t['nombre'])) ?></option><?php endforeach; ?>
                            </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <label for="tarifa-filter-payer" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Financiador</label>
                        <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <div class="flex-1 ml-1 relative flex items-center listado-select-inner">
                                <select id="tarifa-filter-payer" name="financiador" class="w-full bg-transparent dark:text-slate-200 outline-none"><option value="0">Todos los financiadores</option>
                                <?php foreach($financiadores as $f): ?><option value="<?= (int)$f['id_financiador'] ?>" <?= $fin===(int)$f['id_financiador']?'selected':'' ?>><?= htmlspecialchars(VisibleText::format($f['nombre'])) ?></option><?php endforeach; ?>
                            </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <label for="tarifa-filter-modality" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Atención</label>
                        <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <div class="flex-1 ml-1 relative flex items-center listado-select-inner">
                                <select id="tarifa-filter-modality" name="modalidad" class="w-full bg-transparent dark:text-slate-200 outline-none">
                                <option value="">Todas las modalidades</option>
                                <option value="general" <?= $modalidadFiltro==='general'?'selected':'' ?>>Tarifas generales</option>
                                <?php foreach($modalidades as $m): ?><option value="<?= htmlspecialchars($m,ENT_QUOTES,'UTF-8') ?>" <?= $modalidadFiltro===$m?'selected':'' ?>><?= htmlspecialchars(VisibleText::format($m),ENT_QUOTES,'UTF-8') ?></option><?php endforeach; ?>
                            </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
            </form>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3 flex-wrap">
                <?php if ($canManage): ?><a href="/Clinica_Saas/nueva-tarifa" id="btn-crear-tarifa" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all"><i data-lucide="plus-circle" class="w-[18px] h-[18px] stroke-[2.5]"></i>Nueva Tarifa</a>
                <button type="button" id="btn-editar-tarifa" disabled><i data-lucide="edit-3" class="w-[18px] h-[18px]"></i>Editar Tarifa</button>
                <button type="button" id="btn-desactivar-tarifa" disabled><i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar Tarifa</button><?php endif; ?>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading flex-wrap gap-3">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper flex items-center gap-2 flex-wrap">
                        <div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="search-tarifas-input" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por código o descripción..." class="search-input" autocomplete="off" aria-label="Buscar tarifas"></div>
                    </div>
                </div>
                <div class="table-container">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                
                                <th class="table-header-cell">Código</th>
                                <th class="table-header-cell">Prestación</th>
                                <th class="table-header-cell">Tipo de prestación</th>
                                <th class="table-header-cell">Atención</th>
                                <?php if($showSunat): ?><th class="table-header-cell">Código SUNAT</th><th class="table-header-cell">Afectación tributaria</th><?php endif; ?>
                                <th class="table-header-cell">Financiador</th>
                                <th class="table-header-cell">Precio</th>
                                <th class="table-header-cell">Ámbito</th><th class="table-header-cell">Vigencia</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="tarifas-list">
                            <?php if (!empty($tarifasData)): foreach ($tarifasData as $tarifa): ?>
                                    <tr class="paciente-item" data-id="<?= htmlspecialchars((string)$tarifa['id_tarifa']) ?>" data-uuid="<?= htmlspecialchars((string)($tarifa['uuid'] ?? '')) ?>" data-estado="<?= htmlspecialchars((string)$tarifa['estado']) ?>" aria-selected="false">
                                        <td class="table-cell"><?= htmlspecialchars((string)($tarifa['procedimiento_codigo'] ?: '—')) ?></td>
                                        <td class="table-cell"><?= htmlspecialchars((string)($tarifa['procedimiento_nombre'] ?? 'No disponible')) ?></td>
                                        <td class="table-cell muted"><?= htmlspecialchars((string)($tarifa['tipo'] ?? '—')) ?></td>
                                        <td class="table-cell muted"><?= htmlspecialchars(VisibleText::format($tarifa['modalidad_atencion'] ?? 'Todas las modalidades')) ?></td>
                                        <?php if($showSunat): ?><td class="table-cell"><?= htmlspecialchars((string)($tarifa['codigo_sunat'] ?? '—')) ?></td><td class="table-cell"><?= htmlspecialchars(AfectacionFiscal::label($tarifa['afectacion_igv']??null), ENT_QUOTES, 'UTF-8') ?></td><?php endif; ?>
                                        <td class="table-cell muted"><?= htmlspecialchars(VisibleText::format($tarifa['financiador_nombre'] ?? 'General')) ?></td>
                                        <td class="table-cell font-semibold">S/ <?= number_format((float)$tarifa['precio'], 2) ?></td>
                                        <td class="table-cell muted"><?= $tarifa['sede_id']===null?'Toda la clínica':htmlspecialchars(VisibleText::format($tarifa['sede_nombre']??'Sede no disponible'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="table-cell muted text-xs">
                                            <?= date('d/m/Y', strtotime($tarifa['vigencia_desde'])) ?>
                                            <?= !empty($tarifa['vigencia_hasta']) ? ' - ' . date('d/m/Y', strtotime($tarifa['vigencia_hasta'])) : ' - Indefinido' ?>
                                        </td>
                                        <td class="table-cell"><span class="badge <?= ((int)$tarifa['estado'] === 1 ? 'cb-success' : 'cb-danger') ?>"><?= ((int)$tarifa['estado'] === 1 ? 'ACTIVA' : 'INACTIVA') ?></span></td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="<?= 11 - 2*(int)!$showSunat ?>" class="empty-state-cell">
                                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No hay tarifas registradas.</span></div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $inicioMuestra = $totalRegistros ? ($page - 1) * 10 + 1 : 0;
                $finMuestra = min($page * 10, $totalRegistros);
                $searchParam = '&amp;' . htmlspecialchars(http_build_query(['search'=>$search,'tipo'=>$tipo,'financiador'=>$fin,'modalidad'=>$modalidadFiltro]));
                ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/tarifas?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/tarifas?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
<div id="desactivar-tarifa-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0 bg-slate-800/50" >
    <div id="desactivar-tarifa-modal-content" class="tarifa-status-modal rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0">
        <div class="flex items-start gap-4 mb-5">
            <div class="tarifa-status-icon tarifa-status-icon--danger flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border"><i data-lucide="ban" class="w-6 h-6"></i></div>
            <div class="pt-1">
                <h3 class="text-xl font-bold">¿Desactivar Tarifa?</h3>
                <p class="tarifa-status-description mt-1.5">Estás a punto de desactivar esta tarifa.</p>
                <p class="tarifa-status-description mt-2">Esta tarifa dejará de estar disponible para nuevas operaciones.</p>
            </div>
        </div>
        <div class="tarifa-status-note flex gap-3 border rounded-xl p-4 mb-6"><i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium">Nota: Podrás reactivarla en cualquier momento.</p>
        </div>
        <div class="flex items-center justify-end gap-4"><button id="btn-cancel-desactivar-tarifa" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#0e5bc5]"><i data-lucide="x" class="w-[18px] h-[18px]"></i>Cancelar</button><button id="btn-confirm-desactivar-tarifa" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#d1242f]"><i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar</button></div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/listado_filtros.css?v=<?= assetVersion('public/assets/css/listado_filtros.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/badges_tablas.css?v=<?= assetVersion('public/assets/css/badges_tablas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/tarifas.css?v=<?= assetVersion('public/assets/css/tarifas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<script src="/Clinica_Saas/public/assets/js/tarifas.js?v=<?= assetVersion('public/assets/js/tarifas.js') ?>"></script>