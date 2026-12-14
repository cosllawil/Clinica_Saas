<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="paciente-wrapper" id="programaciones-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="calendar-clock"></i>
            <div>
                <h2>Programación Médica</h2>
                <p>Organiza la disponibilidad de los profesionales y sus cupos de atención.</p>
            </div>
        </div>
        <a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver al Inicio
        </a>
    </div>
    <?php
    $hoy = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
    $esc = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    $agendaJson = json_encode($catalogosAgenda, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?: '{}';
    $queryAgenda = ['mes'=>$mes, 'dia'=>$dia, 'hasta'=>$hasta, 'dep'=>$dep, 'esp'=>$esp, 'med'=>$med, 'search'=>$search];
    $mesesAgenda = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
    $fechaMes = new DateTimeImmutable($mes . '-01');
    $year = (int)$fechaMes->format('Y');
    $month = (int)$fechaMes->format('n');
    $countJson = json_encode($conteoAgenda, JSON_INVALID_UTF8_SUBSTITUTE) ?: '{}';
    $stateJson = json_encode($queryAgenda, JSON_INVALID_UTF8_SUBSTITUTE) ?: '{}';

    ?>
    <?php if (!empty($_GET['error'])): ?>
        <div class="mb-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[14px] font-semibold flex items-center gap-2.5 shadow-sm">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 shrink-0"></i>
            <span><?= htmlspecialchars((string) $_GET['error'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Agenda de Profesionales</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Crea, edita o cancela las programaciones por fecha y sede.</p>
            </div>
            <div id="pm-agenda" class="pm-agenda-layout" data-catalogos="<?= $esc($agendaJson) ?>" data-estado="<?= $esc($stateJson) ?>" data-conteos="<?= $esc($countJson) ?>" data-hoy="<?= $esc($hoy) ?>">
                <aside class="pm-agenda-sidebar space-y-4 min-w-0">
                    <div class="bg-white dark:bg-[#122442] rounded-xl border border-slate-200 dark:border-[#274365] shadow-sm flex-none overflow-hidden transition-colors min-w-0">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700/50 px-5 py-4 transition-colors">
                            <h4 class="text-[15px] font-medium text-slate-800 dark:text-white">Filtros de programación</h4>
                        </div>
                        <div class="p-5 space-y-4">
                            <?= renderSelect('Departamento','pm-departamento','building-2','<option value="">Todos los departamentos</option>') ?>
                            <?= renderSelect('Especialidad','pm-especialidad','stethoscope','<option value="">Todas las especialidades</option>') ?>
                            <?= renderSelect('Médico','pm-medico','user-round','<option value="">Todos los médicos</option>') ?>
                            <p id="pm-vinculo-aviso" class="text-xs text-slate-500 dark:text-slate-400" role="status" hidden></p>
                            <div class="flex gap-3 pt-2">
                                <button type="button" id="pm-limpiar-filtros" class="flex-1 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2 rounded-lg flex items-center justify-center gap-2 transition-colors">
                                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Limpiar filtros
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-[#122442] rounded-xl border border-slate-200 dark:border-[#274365] shadow-sm flex-none overflow-hidden transition-colors min-w-0">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700/50 px-5 py-4 transition-colors flex items-center justify-between gap-2">
                            <h4 class="text-[15px] font-medium text-slate-800 dark:text-white">Calendario</h4>
                            <button type="button" id="pm-hoy" class="pm-secondary-btn"><i data-lucide="calendar-check" class="w-4 h-4"></i> Hoy</button>
                        </div>
                        <div class="p-5 space-y-4">
                            <div class="pm-month-controls">
                                <?= renderSelect('Mes','pm-mes','calendar',implode('', array_map(static fn($n,$i)=>'<option value="'.($i+1).'"'.(($i+1)===$month?' selected':'').'>'.$esc($n).'</option>', $mesesAgenda, array_keys($mesesAgenda)))) ?>
                                <?php $years=''; for($y=min($year,(int)substr($hoy,0,4)-5);$y<=max($year,(int)substr($hoy,0,4)+5);$y++) $years.='<option value="'.$y.'"'.($y===$year?' selected':'').'>'.$y.'</option>'; ?>
                                <?= renderSelect('Año','pm-anio','calendar-days',$years) ?>
                            </div>
                            <div id="pm-calendario" class="pm-calendar" aria-label="Calendario de programación"></div>

                        <button type="button" id="pm-agregar" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 rounded-lg flex items-center justify-center gap-2 transition-colors"><i data-lucide="plus-circle" class="w-4 h-4"></i> Nueva Programación</button>
                        </div>
                    </div>
                </aside>
                <section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0" id="pm-resultados">
<div class="table-action-toolbar mb-3 flex items-center gap-3"><button type="button" id="btn-editar-programacion" disabled><i data-lucide="edit-3" class="w-[18px] h-[18px]"></i> Editar Programación</button><button type="button" id="btn-cancelar-programacion" disabled><i data-lucide="ban" class="w-[18px] h-[18px]"></i> Cancelar Programación</button><button type="button" id="btn-consultar-programacion" class="table-action-button inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white" disabled><i data-lucide="eye" class="w-[18px] h-[18px]"></i> Consultar</button></div>
            <div id="pm-resumen-agenda" class="flex flex-wrap items-center gap-4 mb-4 text-xs" role="status" aria-live="polite" data-total="<?= (int)$totalRegistros ?>">
                <span id="pm-resumen-fecha" class="badge badge-masculino"></span>
                <span id="pm-resumen-filtros" class="text-slate-600 dark:text-slate-300 break-words"></span>
            </div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                    <h2 class="panel-title-custom paciente-panel-title">Programación Médica</h2>
                    <div class="paciente-search-wrapper">
                        <form action="/Clinica_Saas/programacion-medica" method="get" class="search-form" id="search-programaciones-form"><i data-lucide="search" class="search-icon"></i><input type="text" name="search" id="search-programaciones-input" value="<?= htmlspecialchars((string) ($search ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Buscar programación..." aria-label="Buscar por profesional, servicio o fecha" class="search-input" autocomplete="off"></form>
                    </div>
                </div>
                <div class="table-container pm-table-scroll" tabindex="0" aria-label="Listado de programaciones médicas">
                    <table class="pacientes-table">
                        <thead>
                            <tr class="table-header-row">
                                <th class="table-header-cell">N.º</th><th class="table-header-cell">Fecha</th>
                                <th class="table-header-cell">Profesional</th>
                                <th class="table-header-cell">Servicio / Consultorio</th><th class="table-header-cell">Turno</th>
                                <th class="table-header-cell">Horario</th>
                                <th class="table-header-cell">Tiempo (min)</th><th class="table-header-cell">Cupos</th>
                                <th class="table-header-cell">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="programaciones-list">
                            <?php if (!empty($programaciones)): ?>
                                <?php foreach ($programaciones as $programacion): ?>
                                    <?php
                                    $estadoProgramacion = (string) $programacion['estado'];
                                    $fechaRow = (string) $programacion['fecha'];
                                    $esPasada = ($fechaRow < $hoy);
                                    ?>
                                    <tr class="paciente-item" data-id="<?= (int) $programacion['id_programacion'] ?>" data-uuid="<?= htmlspecialchars((string) ($programacion['uuid'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-fecha="<?= htmlspecialchars($fechaRow, ENT_QUOTES, 'UTF-8') ?>" data-es-pasada="<?= $esPasada ? '1' : '0' ?>" data-estado="<?= htmlspecialchars($estadoProgramacion, ENT_QUOTES, 'UTF-8') ?>" data-detalle="<?= $esc(json_encode(array_intersect_key($programacion, array_flip(['id_programacion','profesional_nombre','especialidad_nombre','servicio_nombre','consultorio_nombre','turno_nombre','fecha','hora_inicio','hora_fin','duracion_cita','cantidad_cupos','cupos_adicionales','estado','tipo_programacion','tipo_programacion_nombre','descripcion'])), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) ?>" tabindex="0" aria-selected="false">
                                        <td class="table-cell muted"><?= (int)$programacion['id_programacion'] ?></td>
                                        <td class="table-cell">
                                            <span class="badge badge-sede">
                                                <?= htmlspecialchars(date('d/m/Y', strtotime($fechaRow)), ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="patient-name"><?= htmlspecialchars((string) $programacion['profesional_nombre'], ENT_QUOTES, 'UTF-8') ?></div>
                                        </td>
                                        <td class="table-cell muted"><div><?= $esc($programacion['servicio_nombre']) ?></div><small> / <?= $esc($programacion['consultorio_nombre'] ?: 'Sin asignar') ?></small></td>
                                        <td class="table-cell muted"><?= $esc($programacion['turno_nombre'] ?: 'Personalizado') ?></td>
                                        <td class="table-cell muted"><?= htmlspecialchars(substr((string) $programacion['hora_inicio'], 0, 5) . ' - ' . substr((string) $programacion['hora_fin'], 0, 5), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="table-cell muted"><?= (int)$programacion['duracion_cita'] ?></td><td class="table-cell"><span class="badge badge-na"><?= (int) $programacion['cantidad_cupos'] + (int) $programacion['cupos_adicionales'] ?></span></td>
                                        <td class="table-cell"><span class="badge <?= $estadoProgramacion === 'PROGRAMADO' ? 'badge-masculino' : 'badge-na' ?>"><?= htmlspecialchars($estadoProgramacion, ENT_QUOTES, 'UTF-8') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="empty-state-cell">
                                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No hay programaciones médicas registradas.</span></div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php $inicioMuestra = $totalRegistros ? ($page - 1) * 10 + 1 : 0;
                $finMuestra = min($page * 10, $totalRegistros);
                $searchParam = '&amp;' . $esc(http_build_query($queryAgenda)); ?>
                <div class="table-footer-pagination">
                    <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
                    <div class="pagination-controls">
                        <?php if ($page > 1): ?>
                            <a href="/Clinica_Saas/programacion-medica?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                            <a href="/Clinica_Saas/programacion-medica?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                </section>
            </div>
        </div>
    </div>
</div>
<dialog id="pm-form-dialog" class="pm-form-dialog bg-white dark:bg-[#122442] rounded-xl shadow-2xl" aria-labelledby="pm-dialog-title">
    <header class="pm-dialog-heading flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-[#122442] shrink-0 transition-colors">
        <div class="flex items-center gap-2.5 min-w-0">
            <i data-lucide="calendar-clock" class="w-5 h-5 text-slate-800 dark:text-white shrink-0" aria-hidden="true"></i>
            <h2 id="pm-dialog-title" class="text-lg font-bold text-slate-800 dark:text-white">Programación Médica</h2>
        </div>
        <button type="button" id="pm-dialog-close" class="flex items-center justify-center w-8 h-8 shrink-0 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm" aria-label="Cerrar">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </header>
    <div id="pm-dialog-body" class="pm-dialog-body"></div>
</dialog>
<div id="estado-programacion-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0" style="background:rgba(31,41,55,.50)">
    <div id="estado-programacion-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0 dark:border dark:border-[#274365]">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500"><i data-lucide="ban" class="w-6 h-6"></i></div>
            <div class="pt-1">
                <h3 id="estado-programacion-titulo" class="text-xl font-bold text-gray-900 dark:text-white">¿Cancelar Programación?</h3>
                <p id="estado-programacion-mensaje" class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">La programación no estará disponible para nuevas citas.</p>
            </div>
        </div>
        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400"><i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Puedes reactivarla si vuelve a estar disponible.</p>
        </div>
        <div class="flex items-center justify-end gap-4"><button id="btn-cancel-estado-programacion" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#0e5bc5]"><i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar</button><button id="btn-confirm-estado-programacion" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#d1242f]"><i data-lucide="ban" class="w-[18px] h-[18px]"></i> Cancelar programación</button></div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/programacion_medica.css?v=<?= assetVersion('public/assets/css/programacion_medica.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nueva_programacion_medica.js?v=<?= assetVersion('public/assets/js/nueva_programacion_medica.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/programacion_medica.js?v=<?= assetVersion('public/assets/js/programacion_medica.js') ?>"></script>