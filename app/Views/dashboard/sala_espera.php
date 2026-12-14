<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/admission.css?v=<?= assetVersion('public/assets/css/admission.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sala_espera.css?v=<?= assetVersion('public/assets/css/sala_espera.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sala_espera_overrides.css?v=<?= assetVersion('public/assets/css/sala_espera_overrides.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sala_espera_actions.css?v=<?= assetVersion('public/assets/css/sala_espera_actions.css') ?>">
<div class="paciente-wrapper admission-wrapper sala-espera-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="clock-3"></i>
            <div>
                <h2>Sala de Espera</h2>
                <p>Administra la cola de pacientes admitidos en la sede activa.</p>
            </div>
        </div><a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><i data-lucide="arrow-left"></i>Volver al Inicio</a>
    </div>
    <section class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden transition-colors sala-espera-shell">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Pacientes en espera</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Consulta y gestiona los pacientes admitidos de la sede activa.</p>
            </div>
            <form method="get" action="/Clinica_Saas/sala-espera" class="admission-filters sala-espera-filters">
                <div class="min-w-0"><label for="sala-servicio" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Servicio</label><div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="sala-servicio" name="servicio_id" class="w-full bg-transparent dark:text-slate-200 outline-none select2-admission">
                        <option value="0">Todos los servicios</option><?php foreach ($servicios as $servicio): ?><option value="<?= (int) $servicio['id_servicio'] ?>" <?= $servicioId === (int) $servicio['id_servicio'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $servicio['nombre'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                    </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div></div></div>
                <div class="min-w-0"><label for="sala-medico" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Médico</label><div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="sala-medico" name="medico_id" class="w-full bg-transparent dark:text-slate-200 outline-none select2-admission">
                        <option value="0">Todos los médicos</option><?php foreach ($medicos as $medico): ?><option value="<?= (int) $medico['id_profesional'] ?>" <?= $medicoId === (int) $medico['id_profesional'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $medico['nombre'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                    </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div></div></div>
                <div class="min-w-0"><label for="sala-estado" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado</label><div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] w-full transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="sala-estado" name="estado" class="w-full bg-transparent dark:text-slate-200 outline-none select2-admission">
                                <option value="TODOS" <?= $estado === 'TODOS' || $estado === 'ACTIVOS' ? 'selected' : '' ?>>Todos</option>
                        <option value="ABIERTA" <?= $estado === 'ABIERTA' ? 'selected' : '' ?>>En espera</option>
                        <option value="EN_ATENCION" <?= $estado === 'EN_ATENCION' ? 'selected' : '' ?>>En atención</option>
                    </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div></div></div>
            </form>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar sala-espera-actions" aria-label="Acciones de la sala de espera">
                <button type="button" id="sala-btn-iniciar" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all" disabled><i data-lucide="play" width="18" height="18"></i>Iniciar atención</button>
                <button type="button" id="sala-btn-devolver" class="inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all" disabled><i data-lucide="undo-2" width="18" height="18"></i>Devolver a espera</button>
            </div>
            <article class="dash-panel paciente-panel admission-panel sala-espera-card">
                <div class="panel-heading paciente-panel-heading sala-espera-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
                    <form method="get" action="/Clinica_Saas/sala-espera" class="search-form sala-espera-search"><i data-lucide="search" class="search-icon"></i><input type="text" name="search" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Buscar por DNI, N° atención o nombre..." class="search-input" autocomplete="off"></form>
                </div>
                <div class="table-container sala-espera-table-wrap">
                    <table class="pacientes-table sala-espera-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">Hora</th>
                                <th class="table-header-cell">Paciente</th>
                                <th class="table-header-cell">Médico</th>
                                <th class="table-header-cell">Servicio</th>
                                <th class="table-header-cell">Estado</th>
                                <th class="table-header-cell">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$espera): ?><tr>
                                    <td colspan="6" class="empty-state-cell admission-empty">
                                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon" aria-hidden="true">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No hay citas programadas.</span></div>
                                    </td>
                                </tr><?php endif; ?>
                            <?php foreach ($espera as $item): ?><tr class="paciente-item" data-servicio-id="<?= (int) ($item['servicio_id'] ?? 0) ?>" data-medico-id="<?= (int) ($item['profesional_id'] ?? 0) ?>" data-estado="<?= htmlspecialchars((string) $item['estado'], ENT_QUOTES, 'UTF-8') ?>">
                                    <td class="table-cell muted"><strong><?= htmlspecialchars(date('H:i', strtotime((string) $item['fecha_ingreso'])), ENT_QUOTES, 'UTF-8') ?></strong><small class="sala-date"><?= htmlspecialchars(date('d/m/Y', strtotime((string) $item['fecha_ingreso'])), ENT_QUOTES, 'UTF-8') ?></small></td>
                                    <td class="table-cell">
                                        <div class="patient-name"><?= htmlspecialchars(trim(($item['nombres'] ?? '') . ' ' . ($item['apellido_paterno'] ?? '') . ' ' . ($item['apellido_materno'] ?? '')), ENT_QUOTES, 'UTF-8') ?></div>
                                        <div class="patient-doc">DNI: <?= htmlspecialchars((string) ($item['numero_documento'] ?? 'No disponible'), ENT_QUOTES, 'UTF-8') ?></div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="patient-name"><?= htmlspecialchars((string) ($item['profesional_nombre'] ?? 'Sin asignar'), ENT_QUOTES, 'UTF-8') ?></div>
                                        <div class="patient-doc"><?= htmlspecialchars((string) ($item['numero_atencion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                    </td>
                                    <td class="table-cell muted"><?= htmlspecialchars((string) ($item['servicio_nombre'] ?? 'No disponible'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="table-cell"><span class="badge <?= $item['estado'] === 'EN_ATENCION' ? 'badge-particular' : 'badge-na' ?>"><?= $item['estado'] === 'EN_ATENCION' ? 'En atención' : 'En espera' ?></span></td>
                                    <td class="table-cell"><button class="sala-action" data-id="<?= (int) $item['id_atencion'] ?>" data-estado="<?= $item['estado'] === 'EN_ATENCION' ? 'ABIERTA' : 'EN_ATENCION' ?>"><?= $item['estado'] === 'EN_ATENCION' ? 'Devolver' : 'Iniciar' ?></button></td>
                                </tr><?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php $inicioMuestra = $totalRegistros > 0 ? (($page - 1) * $limit) + 1 : 0;
                $finMuestra = min($page * $limit, $totalRegistros);
                $queryBase = '&search=' . urlencode($search) . '&estado=' . urlencode($estado) . '&servicio_id=' . $servicioId . '&medico_id=' . $medicoId; ?>
                <div class="table-footer-pagination"><span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?><a href="/Clinica_Saas/sala-espera?page=<?= $page - 1 . $queryBase ?>" class="btn-page btn-page-link"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior</a><?php else: ?><button class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior</button><?php endif; ?>
                        <div class="page-current"><?= $page ?></div>
                        <?php if ($page < $totalPaginas): ?><a href="/Clinica_Saas/sala-espera?page=<?= $page + 1 . $queryBase ?>" class="btn-page btn-page-link">Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg></a><?php else: ?><button class="btn-page btn-page-disabled" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg></button><?php endif; ?>
                    </div>
                </div>
            </article>
</div>
        </div>
    </section>
</div>
<script src="/Clinica_Saas/public/assets/js/sala_espera.js?v=<?= assetVersion('public/assets/js/sala_espera.js') ?>"></script>
