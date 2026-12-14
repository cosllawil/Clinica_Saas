<?php

declare(strict_types=1);
$escape = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$todayLima = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
$isToday = ($filters['fecha'] ?? '') === $todayLima;
?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/consulta_externa.css?v=<?= assetVersion('public/assets/css/consulta_externa.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
<div class="paciente-wrapper consulta-externa-wrapper" id="consulta-externa-module" data-csrf="<?= $escape(Csrf::token()) ?>" data-can-attend="<?= !empty($canAttend) ? '1' : '0' ?>">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="stethoscope" aria-hidden="true"></i>
            <div>
                <h2>Consulta Externa</h2>
                <p>Estación de atención médica, triaje, diagnósticos CIE-10 y prescripción farmacológica.</p>
            </div>
        </div>
        <a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
            Volver al Inicio
        </a>
    </div>
    <div id="consulta-feedback" class="ce-shared-feedback hidden" role="status" aria-live="polite"></div>
    <section class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Pacientes en Espera y Consulta</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Citas programadas para atención médica en la sede activa.</p>
            </div>
            <form id="consulta-filters-form" method="get" action="/Clinica_Saas/consulta-externa" class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden" novalidate>
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Búsqueda de pacientes para consulta externa</h4>
                </div>
                <div class="p-5">
                <div class="ce-shared-filters">
                <div class="min-w-0">
                    <label for="filter-fecha" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Fecha de Atención</label>
                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                            <i data-lucide="calendar" class="w-[18px] h-[18px]"></i>
                        </span>
                        <input type="date" id="filter-fecha" name="fecha" value="<?= $escape($filters['fecha']) ?>" data-today="<?= $escape($todayLima) ?>" class="w-full bg-transparent border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 ml-1">
                    </div>
                </div>
                <div class="min-w-0">
                    <label for="filter-profesional" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Médico de Consulta</label>
                    <?php if (!empty($isDoctor) && empty($admin) && !empty($loggedDoctor)): ?>
                        <div class="flex items-center border-[1.5px] border-blue-200 dark:border-blue-800/80 rounded-lg h-[45px] px-[12px] bg-blue-50/70 dark:bg-blue-950/40 transition-colors">
                            <span class="text-blue-600 dark:text-blue-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                                <i data-lucide="user-check" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-2 flex items-center justify-between min-w-0">
                                <span class="text-sm font-semibold text-blue-950 dark:text-blue-200 truncate">
                                    <?= $escape($loggedDoctor['nombre_completo']) ?>
                                </span>
                                <span class="text-[11px] font-semibold bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 px-2 py-0.5 rounded-full shrink-0 ml-1.5">
                                    <?= $escape($loggedDoctor['tipo_profesional']) ?>
                                </span>
                            </div>
                            <input type="hidden" id="filter-profesional" name="profesional_id" value="<?= (int)$loggedDoctor['id_profesional'] ?>">
                        </div>
                    <?php else: ?>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                                <i data-lucide="stethoscope" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-1 relative flex items-center min-w-0">
                                <select id="filter-profesional" name="profesional_id" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <option value="0">Todos los Médicos</option>
                                    <?php foreach ($profesionalesFiltro as $med): ?>
                                        <option value="<?= (int)$med['id_profesional'] ?>" <?= ((int)$filters['profesional_id'] === (int)$med['id_profesional']) ? 'selected' : '' ?>>
                                            <?= $escape('Dr. ' . trim($med['nombres'] . ' ' . $med['apellido_paterno'])) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="min-w-0">
                    <label for="filter-estado" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado de Atención</label>
                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                            <i data-lucide="list-filter" class="w-[18px] h-[18px]"></i>
                        </span>
                        <div class="flex-1 ml-1 relative flex items-center min-w-0">
                            <select id="filter-estado" name="estado" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                <option value="" <?= $filters['estado'] === '' ? 'selected' : '' ?>>Todos los Estados</option>
                                <option value="ABIERTA" <?= $filters['estado'] === 'ABIERTA' ? 'selected' : '' ?>>Pendiente</option>
                                <option value="EN_ATENCION" <?= $filters['estado'] === 'EN_ATENCION' ? 'selected' : '' ?>>En Consulta</option>
                                <option value="FINALIZADA" <?= $filters['estado'] === 'FINALIZADA' ? 'selected' : '' ?>>Atendidos</option>
                            </select>
                        </div>
                    </div>
                </div>
                </div>
                </div>
            </form>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                <button type="button" id="btn-atender-paciente" disabled class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all">
                    <i data-lucide="stethoscope" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Iniciar Atención
                </button>
                <button type="button" id="btn-editar-atencion" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                    <i data-lucide="edit-3" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Editar Atención
                </button>
                <button type="button" id="btn-ver-historial" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                    <i data-lucide="file-text" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Ver Atención
                </button>
            </div>
            <article class="dash-panel paciente-panel ce-shared-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Citas programadas</h2>
                    <div class="paciente-search-wrapper">
                        <div class="search-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" id="search-consulta-input" value="<?= $escape($filters['search']) ?>" placeholder="Buscar por DNI, N° de historia o nombre..." class="search-input" autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="table-container ce-shared-table-container">
                    <table class="pacientes-table ce-shared-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">N° Historia</th>
                                <th class="table-header-cell">Hora</th>
                                <th class="table-header-cell">Paciente</th>
                                <th class="table-header-cell">Médico</th>
                                <th class="table-header-cell">Financiador</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="consulta-list">
                            <?php if ($atenciones === []): ?>
                                <tr>
                                    <td colspan="6" class="empty-state-cell ce-shared-empty">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon" aria-hidden="true">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No se encontraron pacientes.</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($atenciones as $item): ?>
                                <?php
                                $patientName = trim(implode(' ', array_filter([
                                    $item['pac_paterno'] ?? '',
                                    $item['pac_materno'] ?? '',
                                ])) . ', ' . ($item['pac_nombres'] ?? ''));
                                $estadoItem = (string) $item['atencion_estado'];
                                ?>
                                <tr class="paciente-item" data-atencion-row="<?= $escape($item['atencion_uuid']) ?>" data-atencion-id="<?= (int)$item['id_atencion'] ?>" data-cita-uuid="<?= $escape($item['cita_uuid']) ?>" data-view-token="<?= $escape($item['token_view'] ?? '') ?>" data-admin-manage="<?= !empty($item['can_admin_manage']) ? '1' : '0' ?>" data-can-take="<?= !empty($item['can_take']) ? '1' : '0' ?>" data-own-attention="<?= !empty($loggedDoctor) && (int)$loggedDoctor['id_profesional'] === (int)$item['atencion_profesional_id'] ? '1' : '0' ?>" data-atencion-estado="<?= $escape($estadoItem) ?>" data-today="<?= $isToday ? 'true' : 'false' ?>">
                                    <td class="table-cell font-medium text-slate-800 dark:text-slate-200">
                                        <?= $escape(!empty($item['historia_clinica']) ? $item['historia_clinica'] : '—') ?>
                                    </td>
                                    <td class="table-cell">
                                        <div class="ce-shared-time text-slate-800 dark:text-white font-medium">
                                            <?= $escape(!empty($item['hora_cita']) ? substr((string)$item['hora_cita'], 0, 5) : substr((string)$item['fecha_ingreso'], 11, 5)) ?>
                                        </div>
                                        <div class="patient-doc ce-shared-document text-xs text-slate-500 mt-0.5">
                                            <?= $escape(date('d/m/Y', strtotime((string)$item['fecha_ingreso']))) ?>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="patient-name ce-shared-patient-name font-semibold text-slate-800 dark:text-white">
                                            <?= $escape($patientName) ?>
                                        </div>
                                        <div class="patient-doc ce-shared-document text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                                            <span>DNI: <?= $escape($item['pac_doc'] ?: '—') ?></span>
                                            <?php if (!empty($item['numero_atencion'])): ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="patient-name ce-shared-patient-name muted font-medium text-slate-700 dark:text-slate-300">
                                            <?= $escape('Dr. ' . ($item['med_nombres'] ?? '') . ' ' . ($item['med_paterno'] ?? '')) ?>
                                        </div>
                                        <?php
                                        $consultorioNombre = trim((string)($item['consultorio_nombre'] ?? ''));
                                        $especialidadNombre = trim((string)($item['especialidad_nombre'] ?? ''));
                                        ?>
                                        <div class="patient-doc ce-shared-document text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                                            <?php if ($consultorioNombre !== '' && $especialidadNombre !== '' && strcasecmp($consultorioNombre, $especialidadNombre) === 0): ?>
                                                <span class="text-blue-600 dark:text-blue-400 font-medium"><?= $escape($especialidadNombre) ?></span>
                                            <?php else: ?>
                                                <?= $escape($consultorioNombre ?: 'Consultorio General') ?>
                                                <?php if ($especialidadNombre !== ''): ?>
                                                    <span class="text-blue-600 dark:text-blue-400 font-medium">(<?= $escape($especialidadNombre) ?>)</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="patient-name ce-shared-patient-name muted text-xs text-slate-600 dark:text-slate-400">
                                            <?= $escape($item['financiador_nombre'] ?: 'Particular') ?>
                                        </div>
                                    </td>
                                    <td class="table-cell" data-status-cell>
                                        <?php if ($estadoItem === 'ABIERTA'): ?>
                                            <span class="badge ce-list-badge--pendiente">
                                                Pendiente
                                            </span>
                                        <?php elseif ($estadoItem === 'EN_ATENCION'): ?>
                                            <span class="badge ce-list-badge--consulta">
                                                En Consulta
                                            </span>
                                        <?php elseif ($estadoItem === 'FINALIZADA'): ?>
                                            <span class="badge ce-list-badge--atendido">
                                                Atendido
                                            </span>
                                        <?php else: ?>
                                            <span class="badge ce-list-badge--otro">
                                                <?= $escape(ucfirst(strtolower($estadoItem))) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $firstRecord = $totalRecords > 0 ? (($page - 1) * $limit) + 1 : 0;
                $lastRecord = min($page * $limit, $totalRecords);
                $consultaQuery = http_build_query([
                    'fecha' => $filters['fecha'],
                    'profesional_id' => $filters['profesional_id'],
                    'estado' => $filters['estado'],
                    'search' => $filters['search'],
                ]);
                $pageUrl = static fn(int $targetPage): string => '/Clinica_Saas/consulta-externa?' . $consultaQuery . '&page=' . $targetPage;
                ?>
                <div class="table-footer-pagination ce-shared-pagination" id="consulta-pagination">
                    <span class="pagination-info">Mostrando <?= $firstRecord ?> a <?= $lastRecord ?> de <?= $totalRecords ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="<?= $escape($pageUrl($page - 1)) ?>" class="btn-page btn-page-link">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </a>
                        <?php else: ?>
                            <button class="btn-page btn-page-disabled" disabled>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </button>
                        <?php endif; ?>
                        <div class="page-current"><?= $page ?></div>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= $escape($pageUrl($page + 1)) ?>" class="btn-page btn-page-link">
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        <?php else: ?>
                            <button class="btn-page btn-page-disabled" disabled>
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
</div>
        </div>
    </section>
</div>
<script src="/Clinica_Saas/public/assets/js/consulta_externa.js?v=<?= assetVersion('public/assets/js/consulta_externa.js') ?>"></script>
