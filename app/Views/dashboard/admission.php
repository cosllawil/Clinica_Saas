<?php

declare(strict_types=1);
$escapeAdmission = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$flashErrorAdmission = (string) ($_SESSION['flash_error'] ?? '');
unset($_SESSION['flash_error']);
?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/admission.css?v=<?= assetVersion('public/assets/css/admission.css') ?>">
<div class="paciente-wrapper admission-wrapper" id="admission-module">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="clipboard-plus" aria-hidden="true"></i>
            <div>
                <h2>Admisión</h2>
                <p>Gestiona la llegada de pacientes con cita programada.</p>
            </div>
        </div>
        <a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
            Volver al Inicio
        </a>
    </div>
    <?php if ($flashErrorAdmission !== ''): ?>
        <div class="admission-feedback admission-feedback--error" role="alert"><?= $escapeAdmission($flashErrorAdmission) ?></div>
    <?php endif; ?>
    <div id="admission-feedback" class="admission-feedback hidden" role="status" aria-live="polite"></div>
    <section class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Citas programadas</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Consulta y admite pacientes de la sede activa.</p>
            </div>
            <form id="admission-filters-form" method="get" action="/Clinica_Saas/admision" class="admission-filters" novalidate onsubmit="event.preventDefault();">
                <div class="min-w-0">
                    <label for="admission-fecha" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Fecha</label>
                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                            <i data-lucide="calendar" class="w-[18px] h-[18px]"></i>
                        </span>
                        <style>
                            .dark-mode input[type="date"]#admission-fecha::-webkit-calendar-picker-indicator {
                                filter: invert(1);
                            }
                        </style>
                        <input type="date" id="admission-fecha" name="fecha" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" value="<?= htmlspecialchars((string) ($filters['fecha'] ?? date('Y-m-d')), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="min-w-0">
                    <label for="admission-servicio" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Servicio</label>
                    <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                            <select id="admission-servicio" name="servicio_id" class="w-full bg-transparent dark:text-slate-200 outline-none select2-admission">
                                <option value="" class="dark:bg-slate-800 dark:text-slate-200">Todos los servicios</option>
                                <?php foreach ($filterOptions['servicios'] as $service): ?>
                                    <option value="<?= (int) $service['id_servicio'] ?>" <?= (int) $filters['servicio_id'] === (int) $service['id_servicio'] ? 'selected' : '' ?> class="dark:bg-slate-800 dark:text-slate-200">
                                        <?= $escapeAdmission($service['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="min-w-0">
                    <label for="admission-profesional" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Médico</label>
                    <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                            <select id="admission-profesional" name="profesional_id" class="w-full bg-transparent dark:text-slate-200 outline-none select2-admission">
                                <option value="" class="dark:bg-slate-800 dark:text-slate-200">Todos los médicos</option>
                                <?php foreach ($filterOptions['profesionales'] as $professional): ?>
                                    <option value="<?= (int) $professional['id_profesional'] ?>" <?= (int) $filters['profesional_id'] === (int) $professional['id_profesional'] ? 'selected' : '' ?> class="dark:bg-slate-800 dark:text-slate-200">
                                        <?= $escapeAdmission($professional['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="min-w-0">
                    <label for="admission-estado" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado</label>
                    <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                            <select id="admission-estado" name="estado" class="w-full bg-transparent dark:text-slate-200 outline-none select2-admission">
                                <option value="" class="dark:bg-slate-800 dark:text-slate-200">Todos</option>
                                <?php foreach ($filterOptions['estados'] as $estado): ?>
                                    <option value="<?= htmlspecialchars((string) $estado['codigo']) ?>" <?= $filters['estado'] === $estado['codigo'] ? 'selected' : '' ?> class="dark:bg-slate-800 dark:text-slate-200">
                                        <?= $escapeAdmission($estado['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </form>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex items-center gap-3">
                <button type="button" id="btn-agregar-seguro" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                    <i data-lucide="eye" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Mostrar Detalle
                </button>
                <button type="button" id="btn-ficha-afiliacion" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all">
                    <i data-lucide="clipboard-check" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Admitir Cita
                </button>
                <button type="button" id="btn-imprimir-ticket" disabled class="inline-flex items-center justify-center gap-2 text-[14.5px] font-bold py-2 px-4 rounded-lg shadow transition-all bg-blue-600 hover:bg-blue-700 text-white disabled:opacity-50 disabled:cursor-not-allowed">
                    <i data-lucide="printer" class="w-[18px] h-[18px] stroke-[2.5]"></i>
                    Imprimir Ticket
                </button>
            </div>
            <article class="dash-panel paciente-panel admission-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/admision" method="GET" class="search-form" id="search-admission-form">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="hidden" name="fecha" value="<?= htmlspecialchars((string) ($filters['fecha'] ?? date('Y-m-d')), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="servicio_id" value="<?= (int) $filters['servicio_id'] ?>">
                            <input type="hidden" name="profesional_id" value="<?= (int) $filters['profesional_id'] ?>">
                            <input type="hidden" name="estado" value="<?= $escapeAdmission($filters['estado']) ?>">
                            <input type="text" name="search" id="search-admission-input" value="<?= $escapeAdmission($filters['search']) ?>" placeholder="Buscar por DNI, HC o nombre..." class="search-input" autocomplete="off">
                        </form>
                    </div>
                </div>
                <div class="table-container admission-table-container">
                    <table class="pacientes-table admission-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Hora</th>
                                <th class="table-header-cell">Paciente</th>
                                <th class="table-header-cell">Médico</th>
                                <th class="table-header-cell">Financiador</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="admission-list">
                            <?php if ($appointments === []): ?>
                                <tr>
                                    <td colspan="5" class="empty-state-cell admission-empty">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon" aria-hidden="true">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No hay citas programadas.</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php
                            $isToday = ($filters['fecha'] ?? '') === (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
                            ?>
                            <?php foreach ($appointments as $appointment): ?>
                                <?php
                                $patientName = trim(implode(' ', array_filter([
                                    $appointment['apellido_paterno'] ?? '',
                                    $appointment['apellido_materno'] ?? '',
                                ])) . ', ' . ($appointment['paciente_nombres'] ?? ''));
                                $isAdmitted = (bool) ($appointment['admitido'] ?? false);
                                ?>
                                <tr class="paciente-item" data-admission-row="<?= $escapeAdmission($appointment['uuid']) ?>" data-admitted="<?= $isAdmitted ? 'true' : 'false' ?>" data-today="<?= $isToday ? 'true' : 'false' ?>" data-por-pagar="<?= empty($appointment['habilitada']) ? 'true' : 'false' ?>" aria-selected="false">
                                    <td class="table-cell">
                                        <div class="admission-time text-slate-800 dark:text-white font-medium"><?= $escapeAdmission(substr((string) $appointment['hora_cita'], 0, 5)) ?></div>
                                        <div class="patient-doc admission-document text-xs text-slate-500 mt-0.5"><?= $escapeAdmission(date('d/m/Y', strtotime($appointment['fecha_cita']))) ?></div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="patient-name admission-patient-name"><?= $escapeAdmission($patientName) ?></div>
                                        <div class="patient-doc admission-document">DNI: <?= $escapeAdmission($appointment['numero_documento'] ?: '—') ?></div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="patient-name admission-patient-name muted"><?= $escapeAdmission($appointment['medico_nombre']) ?></div>
                                        <div class="patient-doc admission-document text-xs text-slate-500 mt-0.5"><?= $escapeAdmission($appointment['consultorio_nombre'] ?: 'Sin asignar') ?></div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="patient-name admission-patient-name muted"><?= $escapeAdmission($appointment['financiador_nombre']) ?></div>
                                        <div class="mt-1" data-admission-payment>
                                            <?php if (($appointment['seguro_estado_texto'] ?? 'NO_APLICA') !== 'NO_APLICA'): ?>
                                                <?php
                                                $estadoSeguro = $appointment['seguro_estado_texto'] ?? 'POR REVISAR';
                                                $badgeStyle = '';
                                                if ($estadoSeguro === 'VIGENTE') {
                                                    $badgeStyle = 'background-color: #dbeafe; color: #1e40af; border: none;';
                                                } elseif (in_array($estadoSeguro, ['VENCIDO','NO VIGENTE'], true)) {
                                                    $badgeStyle = 'background-color: #fee2e2; color: #b91c1c; border: none;';
                                                } else {
                                                    $badgeStyle = 'background-color: #fef9c3; color: #a16207; border: none;';
                                                }
                                                ?>
                                                <span class="badge" style="<?= $badgeStyle ?>">
                                                    <?= $escapeAdmission(ucfirst(strtolower($estadoSeguro))) ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if (isset($appointment['estado_pago'])): ?>
                                                <?php
                                                $estadoPago = $appointment['estado_pago'];
                                                $badgeStyle = in_array($estadoPago, ['PAGADO', 'SIN_COBRO'], true) ? 'background-color: #dcfce7; color: #166534; border: none;' : 'background-color: #fef9c3; color: #a16207; border: none;';
                                                ?>
                                                <span class="badge" style="<?= $badgeStyle ?>">
                                                    <?= $escapeAdmission(match ($estadoPago) {'PAGADO' => 'Pagado', 'SIN_COBRO' => 'Sin cobro', 'SIN_CARGO' => 'Sin cargo registrado', default => 'Pendiente de pago'}) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="table-cell" data-admission-status>
                                        <?php if ($isAdmitted): ?>
                                            <span class="badge" style="background-color: #dbeafe; color: #1e40af; border: none;">
                                                Admitido
                                            </span>
                                        <?php else: ?>
                                            <span class="badge" style="background-color: #fee2e2; color: #b91c1c; border: none;">
                                                Pendiente
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php
                $admissionQuery = http_build_query(array_filter([
                    'search' => $filters['search'],
                    'fecha' => $filters['fecha'] ?? null,
                    'servicio_id' => $filters['servicio_id'] ?: null,
                    'profesional_id' => $filters['profesional_id'] ?: null,
                    'estado' => $filters['estado'],
                ], static fn(mixed $value): bool => $value !== null && $value !== ''));
                $firstRecord = $totalRecords > 0 ? (($page - 1) * $limit) + 1 : 0;
                $lastRecord = min($page * $limit, $totalRecords);
                $pageUrl = static fn(int $targetPage): string => '/Clinica_Saas/admision?' . $admissionQuery . '&page=' . $targetPage;
                ?>
                <div class="table-footer-pagination admission-pagination">
                    <span class="pagination-info">Mostrando <?= $firstRecord ?> a <?= $lastRecord ?> de <?= $totalRecords ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="<?= $escapeAdmission($pageUrl($page - 1)) ?>" class="btn-page btn-page-link">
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
                            <a href="<?= $escapeAdmission($pageUrl($page + 1)) ?>" class="btn-page btn-page-link">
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
<div id="admit-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365]" id="admit-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-amber-200 bg-amber-50 dark:bg-amber-500/10 dark:border-amber-500/30 text-amber-500">
                <i data-lucide="clipboard-check" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">¿Admitir paciente?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de confirmar la llegada del paciente a la clínica.</p>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">Para deshacer esta acción deberás contactar al administrador del sistema.</p>
            </div>
        </div>
        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Esta acción pasará la cita al estado "Admitido" para que el médico pueda iniciar la atención.</p>
        </div>
        <div class="flex items-center justify-end gap-4">
            <button type="button" id="btn-cancel-admit" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-red-600 hover:bg-red-700 transition-colors shadow-sm">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button type="button" id="btn-confirm-admit" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white transition-opacity hover:opacity-90" style="background-color: #10b981;">
                <i data-lucide="check" class="w-[18px] h-[18px]"></i> Admitir paciente
            </button>
        </div>
    </div>
</div>
<div id="admission-detail-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div id="admission-detail-modal-content" class="seguro-modal-dialog bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden w-full flex flex-col relative transform transition-all duration-300 scale-95 opacity-0 border border-slate-200 dark:border-slate-700" onclick="event.stopPropagation()" style="width: min(650px, calc(100vw - 32px)); max-width: 650px; max-height: calc(100vh - 32px);">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5">
                <i data-lucide="stethoscope" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white transition-colors">Detalle de la Cita</h3>
            </div>
            <button type="button" data-admission-close class="btn-close-seguro flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="admission-detail-scroll p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col gap-6 flex-1 min-h-0 overflow-y-auto">
            <div class="seguro-paciente-resumen card-header-bg border border-slate-200 dark:border-slate-700 rounded-xl flex items-center shadow-sm" style="padding: 12px; gap: 12px;">
                <div id="admission-detail-avatar-container" class="bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0 overflow-hidden" style="flex: 0 0 64px; width: 64px; height: 64px;"></div>
                <div class="flex-1 min-w-0">
                    <h4 id="admission-detail-nombre" class="font-bold text-slate-800 dark:text-white truncate uppercase"></h4>
                    <div class="flex flex-wrap items-center gap-3 mt-1 text-sm text-slate-500 dark:text-slate-400">
                        <span>DNI: <span id="admission-detail-dni" class="font-medium"></span></span>
                        <span class="text-slate-300 dark:text-slate-600 font-light">|</span>
                        <span>F. Nac: <span id="admission-detail-fnac" class="font-medium"></span></span>
                        <span class="text-slate-300 dark:text-slate-600 font-light">|</span>
                        <span>Sexo: <span id="admission-detail-sexo" class="font-medium"></span></span>
                    </div>
                </div>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos adicionales</h4>
                </div>
                <div class="seguro-form-content flex flex-col">
                    <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; padding: 1rem;">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Número de Cita</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                                    <i data-lucide="hash" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input type="text" id="admission-detail-numero-cita" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                                    <i data-lucide="activity" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input type="text" id="admission-detail-estado" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors cursor-default" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Especialidad</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                                    <i data-lucide="stethoscope" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input type="text" id="admission-detail-especialidad-input" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors" readonly>
                            </div>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Motivo de consulta</label>
                            <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-start justify-center pt-[2px] transition-colors w-[24px] h-[24px]">
                                    <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                </span>
                                <textarea id="admission-detail-motivo" rows="3" placeholder="Motivo de la cita, síntomas o notas adicionales..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none transition-colors capitalize" readonly></textarea>
                            </div>
                        </div>
                        <div style="grid-column: 1 / -1;" class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Registrado por</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                                        <i data-lucide="user" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" id="admission-detail-registrado-por" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Fecha de registro</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors w-[24px] h-[24px]">
                                        <i data-lucide="calendar-clock" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" id="admission-detail-registrado-fecha" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3">
            <button type="button" id="btn-detail-imprimir-ticket" class="btn-print-custom flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Imprimir Ticket
            </button>
            <button type="button" data-admission-close class="flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="x" class="w-4 h-4"></i>
                Cancelar
            </button>
        </div>
    </div>
</div>
<div id="ticket-modal" oncontextmenu="return false;" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden max-w-[460px] w-full mx-4 h-[90vh] flex flex-col relative transform transition-all border border-slate-200 dark:border-slate-500" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5">
                <i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white transition-colors">Ticket de Cita</h3>
            </div>
            <button type="button" class="btn-close-ticket flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="ticket-modal-body" class="flex-1 flex flex-col bg-[#525659] dark:bg-[#1e293b] overflow-hidden relative transition-colors">
            <div id="ticket-loading" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-[#323639] dark:bg-[#1e293b]">
                <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
                    <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
                    <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Cargando...</span>
                </div>
            </div>
            <div id="ticket-content-container" class="flex-1 min-h-0 overflow-hidden w-full"></div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3">
            <button type="button" id="btn-print-ticket" class="btn-print-custom flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Imprimir
            </button>
            <button type="button" class="btn-close-ticket flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="check" class="w-4 h-4"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<script src="/Clinica_Saas/public/assets/js/recipe_pdf_viewer.js?v=<?= assetVersion('public/assets/js/recipe_pdf_viewer.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/admission.js?v=<?= assetVersion('public/assets/js/admission.js') ?>"></script>
