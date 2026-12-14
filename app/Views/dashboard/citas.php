<?php
require_once __DIR__ . '/../components/form_components.php';
$isProfileComplete = !empty($userData['dni']) && !empty($userData['nombres']) && !empty($userData['apellidos']) && !empty($userData['sexo']);
if (!function_exists('formatNombreCorto')) {
    function formatNombreCorto($nombres, $apPaterno, $apMaterno)
    {
        $nParts = explode(' ', trim((string)$nombres));
        $primerNombre = $nParts[0] ?? '';
        $ap = trim((string)$apPaterno);
        if (empty($ap)) $ap = trim((string)$apMaterno);
        $apParts = explode(' ', $ap);
        $primerApellido = $apParts[0] ?? '';

        $nombreCorto = trim($primerNombre . ' ' . $primerApellido);
        return mb_convert_case(mb_strtolower($nombreCorto, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }
}
?>
<div class="cita-wrapper" id="perfil-container" data-perfil-completo="<?= $isProfileComplete ? 'true' : 'false' ?>" data-is-superadmin="<?= ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN' ? 'true' : 'false' ?>" data-server-now="<?= time() ?>" data-fecha-actual="<?= htmlspecialchars($hoy->format('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" data-flash-error="<?= htmlspecialchars(json_encode($flashError ?? null), ENT_QUOTES, 'UTF-8') ?>">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <div>
                <h2>Agenda y Citas</h2>
                <p>Gestiona las citas médicas y la agenda de la clínica.</p>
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
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Citas Programadas</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visualiza y gestiona las citas programadas de los pacientes.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-[340px_minmax(0,1fr)] gap-6 citas-schedule-layout" data-resumen-fecha="<?= $fechaSeleccionada->format('Y-m-d') ?>" data-resumen-profesional="<?= (int)$selectedProfesionalId ?>" data-resumen-consultorio="<?= (int)$selectedConsultorioId ?>" data-resumen-activo="<?= $hasActiveFilter ? 1 : 0 ?>">
                <div class="flex flex-col gap-2 citas-schedule-sidebar h-full">
                    <div class="bg-white dark:bg-[#122442] rounded-xl border border-slate-200 dark:border-[#274365] shadow-sm flex-none overflow-hidden citas-filter-card transition-colors">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700/50 px-5 py-4 transition-colors">
                            <h4 class="text-[15px] font-medium text-slate-800 dark:text-white">Filtros de Búsqueda</h4>
                        </div>
                        <div class="p-5 space-y-4">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="citas-filtro-medico">Médico</label>
                                <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="user" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="flex-1 ml-1 relative flex items-center min-w-0">
                                        <form method="post" action="/Clinica_Saas/citas" class="calendar-navigation-form w-full m-0 flex items-center">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\Csrf::token() ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="fecha" value="<?= isset($fechaSeleccionada) ? $fechaSeleccionada->format('Y-m-d') : '' ?>">
                                            <input type="hidden" name="vista" value="<?= htmlspecialchars($calendarView ?? 'semana', ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="filter_source" value="select">
                                            <select id="citas-filtro-medico" name="profesional_id" class="citas-select2 citas-calendar-filter w-full bg-transparent dark:text-slate-200 outline-none">
                                                <option value="">Todos los médicos</option>
                                                <?php foreach (($medicosFiltro ?? []) as $prof): ?>
                                                    <?php
                                                    $nombreProfFiltro = formatNombreCorto($prof['prof_nombres'] ?? '', $prof['prof_ap_paterno'] ?? '', $prof['prof_ap_materno'] ?? '');
                                                    $filterSource = $_SESSION['citas_calendar_filter_source'] ?? 'select';
                                                    $isSelectedFiltro = ($filterSource === 'select' && isset($_SESSION['citas_calendar_profesional_id']) && $_SESSION['citas_calendar_profesional_id'] == $prof['id_profesional']);
                                                    ?>
                                                    <option value="<?= (int) ($prof['id_profesional'] ?? 0) ?>" <?= $isSelectedFiltro ? 'selected' : '' ?>><?= htmlspecialchars($nombreProfFiltro ?: 'Profesional sin nombre', ENT_QUOTES, 'UTF-8') ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                        <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors" for="citas-filtro-consultorio">Consultorio</label>
                                <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="building-2" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="flex-1 ml-1 relative flex items-center min-w-0">
                                        <form method="post" action="/Clinica_Saas/citas" class="calendar-navigation-form w-full m-0 flex items-center">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\Csrf::token() ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="fecha" value="<?= isset($fechaSeleccionada) ? $fechaSeleccionada->format('Y-m-d') : '' ?>">
                                            <input type="hidden" name="vista" value="<?= htmlspecialchars($calendarView ?? 'semana', ENT_QUOTES, 'UTF-8') ?>">
                                            <select id="citas-filtro-consultorio" name="consultorio_id" class="citas-select2 citas-calendar-filter w-full bg-transparent dark:text-slate-200 outline-none">
                                                <option value="">Todos los consultorios</option>
                                                <?php foreach (($consultoriosList ?? []) as $consul): ?>
                                                    <?php $isSelectedConsul = (isset($_SESSION['citas_calendar_consultorio_id']) && $_SESSION['citas_calendar_consultorio_id'] == $consul['id_consultorio']); ?>
                                                    <option value="<?= (int) ($consul['id_consultorio'] ?? 0) ?>" <?= $isSelectedConsul ? 'selected' : '' ?>><?= htmlspecialchars($consul['nombre'] ?? 'Consultorio sin nombre', ENT_QUOTES, 'UTF-8') ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                        <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-3 pt-2">
                                <button type="button" id="btn-limpiar-filtros" class="flex-1 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2 rounded-lg flex items-center justify-center gap-2 transition-colors">
                                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-[#122442] rounded-xl border border-slate-200 dark:border-[#274365] shadow-sm flex-1 flex flex-col min-h-0 overflow-hidden citas-professionals-card transition-colors">
                        <div class="citas-professionals-card__header card-header-bg border-b border-slate-200 dark:border-slate-700/50 px-5 py-4 shrink-0 transition-colors">
                            <h4 class="text-[15px] font-medium text-slate-800 dark:text-white">Profesionales del Día</h4>
                        </div>
                        <div class="citas-professionals-search">
                            <i data-lucide="search" aria-hidden="true"></i>
                            <input type="search" class="citas-professionals-search__input" placeholder="Buscar médico..." aria-label="Buscar médico en la lista de profesionales" autocomplete="off">
                        </div>
                        <div class="citas-professionals-card__body">
                            <div class="overflow-y-auto flex-1 citas-professionals-list scrollbar-thin" role="listbox" aria-label="Profesionales disponibles">
                                <?php
                                $calendarPostAction = '/Clinica_Saas/citas';
                                $calendarCsrfToken = \Csrf::token();
                                $filterSource = $_SESSION['citas_calendar_filter_source'] ?? 'select';

                                $profesionalesMostrar = $profesionalesDia ?? [];
                                if ($filterSource === 'select' && !empty($_SESSION['citas_calendar_profesional_id'])) {
                                    $profesionalesMostrar = array_filter($profesionalesMostrar, function ($p) {
                                        return $p['id_profesional'] == $_SESSION['citas_calendar_profesional_id'];
                                    });
                                }
                                if (!empty($_SESSION['citas_calendar_consultorio_id'])) {
                                    $profesionalesMostrar = array_filter($profesionalesMostrar, function ($p) {
                                        $cIds = array_map('trim', explode(',', (string)($p['consultorio_ids'] ?? '')));
                                        return in_array((string)$_SESSION['citas_calendar_consultorio_id'], $cIds, true);
                                    });
                                }

                                if (!empty($profesionalesMostrar)):
                                    foreach ($profesionalesMostrar as $pi => $prof):
                                        $profNombre = formatNombreCorto($prof['prof_nombres'] ?? '', $prof['prof_ap_paterno'] ?? '', $prof['prof_ap_materno'] ?? '');
                                        $profEspecialidad = $prof['prof_especialidad'] ?? 'General';

                                        $profTotalCupos = (int) ($prof['total_cupos'] ?? 0);
                                        $profTotalCitas = (int) ($prof['total_citas'] ?? 0);
                                        $profCuposLibres = $profTotalCupos - $profTotalCitas;

                                        $statusDotClass = 'status-dot--none';
                                        if ($profTotalCupos > 0) {
                                            if ($profCuposLibres <= 0) {
                                                $statusDotClass = 'status-dot--full';
                                            } elseif ($profCuposLibres <= 2) {
                                                $statusDotClass = 'status-dot--limited';
                                            } else {
                                                $statusDotClass = 'status-dot--available';
                                            }
                                        }

                                        $isSelected = (isset($_SESSION['citas_calendar_profesional_id']) && $_SESSION['citas_calendar_profesional_id'] == $prof['id_profesional']);
                                ?>
                                        <form method="post" action="<?= $calendarPostAction ?>" class="calendar-navigation-form citas-professional-item">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($calendarCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="fecha" value="<?= $fechaSeleccionada->format('Y-m-d') ?>">
                                            <input type="hidden" name="vista" value="<?= $calendarView ?>">
                                            <input type="hidden" name="filter_source" value="card">
                                            <input type="hidden" name="profesional_id" value="<?= $isSelected ? '' : (int)$prof['id_profesional'] ?>">
                                            <div class="citas-professional-row <?= $isSelected ? 'is-selected' : '' ?>" role="option" tabindex="0" aria-selected="<?= $isSelected ? 'true' : 'false' ?>">
                                                <span class="citas-professional-card__status <?= $statusDotClass ?>" aria-hidden="true"></span>
                                                <div class="citas-professional-card__content">
                                                    <span class="citas-professional-card__name"><?= htmlspecialchars($profNombre, ENT_QUOTES, 'UTF-8') ?></span>
                                                    <span class="citas-professional-card__specialty"><?= htmlspecialchars($profEspecialidad, ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php foreach (array_filter(explode('|', (string) ($prof['prof_turnos'] ?? ''))) as $profTurno): ?>
                                                        <?php $profTurno = ucfirst(preg_replace('/^turno\s*:?\s+/iu', '', trim($profTurno))); ?>
                                                        <span class="citas-professional-card__specialty" title="<?= htmlspecialchars($profTurno, ENT_QUOTES, 'UTF-8') ?>"><strong>Turno:</strong> <?= htmlspecialchars($profTurno, ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </form>
                                    <?php endforeach; ?>
                                    <div class="citas-professionals-no-results empty-state-container hidden" role="status">
                                        <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon" aria-hidden="true">
                                            <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                            <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 10.32843 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                            <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                        </svg>
                                        <span class="empty-state-text">No se encontraron profesionales.</span>
                                    </div>
                                <?php else: ?>
                                    <div class="flex flex-col items-center justify-start w-full min-h-[200px] pt-[50px] pb-6 text-center">
                                        <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="block flex-none mb-3">
                                            <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                            <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 10.32843 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                            <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                        </svg>
                                        <span class="empty-state-text">No hay médicos programados.</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-6 citas-schedule-main">
                    <?php
                    $mesesCal = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                    $diasLargosCal = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

                    if ($calendarView === 'mes') {
                        $fechaAnterior = $fechaSeleccionada->modify('first day of previous month');
                        $fechaSiguiente = $fechaSeleccionada->modify('first day of next month');
                        $calendarTitle = $mesesCal[(int) $fechaSeleccionada->format('n')] . ' ' . $fechaSeleccionada->format('Y');
                    } elseif ($calendarView === 'dia') {
                        $fechaAnterior = $fechaSeleccionada->modify('-1 day');
                        $fechaSiguiente = $fechaSeleccionada->modify('+1 day');
                        $calendarTitle = $diasLargosCal[(int) $fechaSeleccionada->format('w')] . ' ' . $fechaSeleccionada->format('d') . ' de ' . $mesesCal[(int) $fechaSeleccionada->format('n')] . ' de ' . $fechaSeleccionada->format('Y');
                    } else {
                        $fechaAnterior = $fechaSeleccionada->modify('-7 days');
                        $fechaSiguiente = $fechaSeleccionada->modify('+7 days');
                        $calendarTitle = $weekStart->format('d') . ' - ' . $weekEnd->format('d') . ' ' . $mesesCal[(int) $weekEnd->format('n')] . ' ' . $weekEnd->format('Y');
                    }

                    $cuposDisponiblesDia = [];
                    if (!empty($selectedProfesionalId)) {
                        $cuposDisponiblesDia = array_values(array_filter(
                            $citasSemana,
                            function (array $slot) use ($fechaSeleccionada, $selectedProfesionalId): bool {
                                return !empty($slot['is_slot']) &&
                                    ($slot['fecha_cita'] ?? '') === $fechaSeleccionada->format('Y-m-d') &&
                                    (int)($slot['profesional_id'] ?? 0) === (int)$selectedProfesionalId;
                            }
                        ));
                        usort($cuposDisponiblesDia, static function (array $a, array $b): int {
                            $isAdicA = !empty($a['es_adicional']) ? 1 : 0;
                            $isAdicB = !empty($b['es_adicional']) ? 1 : 0;
                            if ($isAdicA !== $isAdicB) {
                                return $isAdicA <=> $isAdicB;
                            }
                            return strcmp($a['hora_cita'] ?? '', $b['hora_cita'] ?? '');
                        });
                    }
                    ?>
                    <div class="citas-month-layout">
                        <div style="position: relative;">
                            <div class="flex flex-col gap-3" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0;">
                                <?php if (!empty($selectedProfesionalId) && !empty($cuposDisponiblesDia)):
                                    $cupoExtra = null;
                                    $extrasUsados = [];
                                    foreach ($cuposDisponiblesDia as $c) {
                                        if (!empty($c['es_adicional'])) $extrasUsados[$c['id_programacion']] = ($extrasUsados[$c['id_programacion']] ?? 0)+1;
                                    }
                                    foreach ($cuposDisponiblesDia as $c) {
                                        if (empty($c['es_adicional']) && ($c['fin_cupo_epoch'] ?? 0)>time() && ($c['cupos_adicionales'] ?? 0)>($extrasUsados[$c['id_programacion']] ?? 0)) { $cupoExtra=$c; break; }
                                    }
                                    $isPast = !$cupoExtra;
                                    $horaSugerida = substr($cupoExtra['hora_cita'] ?? '',0,5);
                                ?>
                                    <?php if ($isPast): ?>
                                        <button class="w-full text-sm font-semibold py-2 rounded-lg flex items-center justify-center shadow-sm text-center gap-2 flex-shrink-0" style="background-color: #f59e0b; color: #ffffff; cursor: not-allowed; opacity: 0.6; border: none;" disabled>
                                            <i data-lucide="calendar-plus" class="w-4 h-4"></i> Cita Adicional
                                        </button>
                                    <?php else: ?>
                                        <a href="/Clinica_Saas/citas/nueva?token=<?= $issueCitaToken((int)$cupoExtra['id_programacion'], $fechaSeleccionada->format('Y-m-d'), $horaSugerida, 1) ?>" data-cita-extra-fin="<?= (int)($cupoExtra['fin_cupo_epoch'] ?? 0) ?>" class="w-full text-sm font-semibold py-2 rounded-lg flex items-center justify-center transition-colors shadow-sm text-center gap-2 flex-shrink-0" style="background-color: #f59e0b; color: #ffffff; text-decoration: none; border: none;">
                                            <i data-lucide="calendar-plus" class="w-4 h-4"></i> Cita Adicional
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <aside class="citas-available-slots-card flex-1 min-h-0" aria-label="Cupos disponibles del profesional seleccionado" style="height: auto; min-height: 0;">
                                    <div class="citas-available-slots-card__header">
                                        <h3>Cupos</h3>
                                        <span class="citas-available-slots-card__count" style="background: linear-gradient(135deg, #0ea5e9, #2563eb); color: #ffffff; padding: 4px 12px; border-radius: 9999px; font-weight: 700; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.3), 0 2px 4px -1px rgba(37, 99, 235, 0.2); display: inline-flex; align-items: center; justify-content: center; min-width: 32px; border: 1px solid rgba(255,255,255,0.2); text-shadow: 0 1px 2px rgba(0,0,0,0.2);"><?= count($cuposDisponiblesDia) ?></span>
                                    </div>
                                    <div class="citas-available-slots-card__list">
                                        <?php if (!$selectedProfesionalId): ?>
                                            <div class="empty-state-container min-h-[180px]">
                                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 10.32843 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                                </svg>
                                                <span class="empty-state-text">No hay cupos disponibles.</span>
                                            </div>
                                        <?php elseif (empty($cuposDisponiblesDia)): ?>
                                            <div class="empty-state-container min-h-[180px]">
                                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 10.32843 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                                </svg>
                                                <span class="empty-state-text">No hay cupos disponibles.</span>
                                            </div>
                                        <?php else: ?>
                                            <?php foreach ($cuposDisponiblesDia as $indexCupo => $cupoDisponible): ?>
                                                <?php
                                                $horaCupoInicio = date('H:i', strtotime($cupoDisponible['hora_cita']));
                                                $duracionCupo = (int) ($cupoDisponible['duracion_cita'] ?? 30);
                                                $horaCupoFin = date('H:i', strtotime($cupoDisponible['hora_cita'] . " +{$duracionCupo} minutes"));
                                                $consultorioCupo = $cupoDisponible['consultorio_nombre'] ?? 'Sin consultorio';
                                                $especialidadCupo = $cupoDisponible['especialidad_nombre'] ?? 'Atención médica';
                                                $estadoSlot = $cupoDisponible['estado_slot'] ?? 'disponible';
                                                $isOcupado = $estadoSlot === 'ocupado';
                                                $estadoLabel = $isOcupado ? ($cupoDisponible['estado_cita'] ?? 'Ocupado') : ($estadoSlot === 'vencido' ? 'Vencido' : 'Disponible');
                                                $esAdicional = (isset($cupoDisponible['es_adicional']) && (int)$cupoDisponible['es_adicional'] === 1);
                                                $pacienteNombres = trim(($cupoDisponible['pac_nombres'] ?? '') . ' ' . ($cupoDisponible['pac_ap_paterno'] ?? '') . ' ' . ($cupoDisponible['pac_ap_materno'] ?? ''));
                                                $historiaClinica = $cupoDisponible['numero_historia'] ?? 'Sin HC';
                                                $tipoSeguro = trim((string) ($cupoDisponible['financiador_nombre'] ?? '')) ?: 'Particular';

                                                $cardClass = $estadoSlot === 'vencido' ? 'opacity-60 cursor-not-allowed' : '';
                                                $colorEstado = match (strtoupper($estadoLabel)) {'CONFIRMADA'=>'#16a34a','ADMITIDA'=>'#2563eb','ATENDIDA'=>'#0891b2','EN_ATENCION'=>'#9333ea','VENCIDO'=>'#64748b',default=>($esAdicional?'#ea580c':'#ef4444')};
                                                if ($isOcupado) {
                                                    if ($esAdicional) {
                                                        $cardClass = 'citas-occupied-slot border-l-orange-500 bg-orange-400 dark:bg-orange-600 text-white cursor-default';
                                                    } else {
                                                        $cardClass = 'citas-occupied-slot border-l-red-500 bg-red-50 dark:bg-red-900/40 cursor-default';
                                                    }
                                                }
                                                ?>
                                                <article class="citas-available-slot dark:!bg-[#1e293b] dark:!text-slate-300 <?= $cardClass ?>" data-fin-cupo="<?= (int)($cupoDisponible['fin_cupo_epoch'] ?? 0) ?>" data-fecha-cita="<?= htmlspecialchars($cupoDisponible['fecha_cita'] ?? '', ENT_QUOTES, 'UTF-8') ?>" data-hora-inicio="<?= htmlspecialchars($horaCupoInicio, ENT_QUOTES, 'UTF-8') ?>" data-hora-fin="<?= htmlspecialchars($horaCupoFin, ENT_QUOTES, 'UTF-8') ?>" data-cita-token="<?= $estadoSlot === 'disponible' && !$esAdicional ? $issueCitaToken((int)$cupoDisponible['id_programacion'], (string)$cupoDisponible['fecha_cita'], $horaCupoInicio) : '' ?>" data-id-programacion="<?= (int) ($cupoDisponible['id_programacion'] ?? 0) ?>" data-uuid="<?= htmlspecialchars($cupoDisponible['uuid'] ?? '', ENT_QUOTES, 'UTF-8') ?>" data-codigo-cita="<?= htmlspecialchars($cupoDisponible['codigo_cita'] ?? '', ENT_QUOTES, 'UTF-8') ?>" data-estado="<?= htmlspecialchars($estadoLabel, ENT_QUOTES, 'UTF-8') ?>" data-consultorio="<?= htmlspecialchars($consultorioCupo, ENT_QUOTES, 'UTF-8') ?>" data-especialidad="<?= htmlspecialchars($especialidadCupo, ENT_QUOTES, 'UTF-8') ?>">
                                                    <div class="citas-available-slot__top">
                                                        <strong class="dark:!text-white flex items-center gap-1">
                                                            <span style="background-color: #ef4444; color: #ffffff; border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0; line-height: 1; margin-right: 4px;"><?= $indexCupo + 1 ?></span>
                                                            <?php if ($esAdicional): ?>
                                                                [ADICIONAL]
                                                            <?php endif; ?>
                                                            <?= htmlspecialchars(date('h:i A',strtotime($horaCupoInicio)) . ' - ' . date('h:i A',strtotime($horaCupoFin)), ENT_QUOTES, 'UTF-8') ?>
                                                        </strong>
                                                        <span data-cita-badge style="<?= ($isOcupado || $estadoSlot === 'vencido') ? 'background-color: '.$colorEstado.' !important; color: white !important;' : '' ?>"><?= htmlspecialchars(($estadoLabel==='ATENDIDA'?'Atendido':ucfirst(strtolower(str_replace('_',' ',$estadoLabel)))), ENT_QUOTES, 'UTF-8') ?></span>
                                                    </div>
                                                    <?php if ($isOcupado): ?>
                                                        <span class="font-semibold text-slate-800 dark:text-slate-100 mt-1 block text-[13px]">Paciente: <?= htmlspecialchars($pacienteNombres, ENT_QUOTES, 'UTF-8') ?></span>
                                                        <span class="text-slate-500 dark:text-slate-400 text-[12px] block">HC: <?= htmlspecialchars($historiaClinica, ENT_QUOTES, 'UTF-8') ?></span>
                                                        <span class="text-slate-500 dark:text-slate-400 text-[12px] block">N° Cuenta: <?= htmlspecialchars($cupoDisponible['numero_cuenta'] ?? $cupoDisponible['codigo_cita'] ?? 'Sin Cuenta', ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php endif; ?>
                                                    <span>Servicio: <?= htmlspecialchars($consultorioCupo, ENT_QUOTES, 'UTF-8') ?></span>
                                                    <span>Plan: <?= htmlspecialchars($tipoSeguro, ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php
                                                    $rawUser = $cupoDisponible['usuario_registro'] ?? 'No registrado';
                                                    $partsUser = explode(' ', trim($rawUser));
                                                    $shortUser = $partsUser[0] . (isset($partsUser[1]) ? ' ' . $partsUser[1] : '');
                                                    ?>
                                                    <span>Usuario: <?= htmlspecialchars($shortUser, ENT_QUOTES, 'UTF-8') ?></span>
                                                </article>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </aside>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4 min-w-0">
                            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col h-[520px] citas-calendar">
                                <div class="card-header-bg bg-slate-50 dark:bg-slate-900/50 flex items-center justify-between p-4 border-b border-slate-200 dark:border-slate-700 citas-calendar-header">
                                    <div class="flex items-center gap-2">
                                        <form method="post" action="<?= $calendarPostAction ?>" class="calendar-navigation-form">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($calendarCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="fecha" value="<?= $fechaAnterior->format('Y-m-d') ?>">
                                            <input type="hidden" name="vista" value="<?= $calendarView ?>">
                                            <button type="submit" aria-label="Periodo anterior" class="w-8 h-8 flex items-center justify-center border border-[#d7e0eb] dark:border-slate-600 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                        <form method="post" action="<?= $calendarPostAction ?>" class="calendar-navigation-form">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($calendarCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="fecha" value="<?= $hoy->format('Y-m-d') ?>">
                                            <input type="hidden" name="vista" value="<?= $calendarView ?>">
                                            <button type="submit" class="px-3 h-8 flex items-center justify-center border border-[#d7e0eb] dark:border-slate-600 rounded-lg text-[13px] font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">Hoy</button>
                                        </form>
                                        <form method="post" action="<?= $calendarPostAction ?>" class="calendar-navigation-form">
                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($calendarCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="fecha" value="<?= $fechaSiguiente->format('Y-m-d') ?>">
                                            <input type="hidden" name="vista" value="<?= $calendarView ?>">
                                            <button type="submit" aria-label="Periodo siguiente" class="w-8 h-8 flex items-center justify-center border border-[#d7e0eb] dark:border-slate-600 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <form method="post" action="<?= $calendarPostAction ?>" class="calendar-navigation-form citas-calendar-period" aria-label="Seleccionar periodo del calendario">
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($calendarCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="vista" value="<?= $calendarView ?>">
                                        <input type="hidden" name="dia" value="<?= $fechaSeleccionada->format('d') ?>">
                                        <label for="citas-calendar-month">Mes:</label>
                                        <span class="citas-calendar-period__field citas-calendar-period__field--month">
                                            <select id="citas-calendar-month" name="mes" class="citas-select2 citas-calendar-period__select" aria-label="Mes del calendario">
                                                <?php foreach ($mesesCal as $numeroMes => $nombreMes): ?>
                                                    <option value="<?= $numeroMes ?>" <?= (int) $fechaSeleccionada->format('n') === $numeroMes ? 'selected' : '' ?>><?= htmlspecialchars($nombreMes, ENT_QUOTES, 'UTF-8') ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <i data-lucide="chevron-down"></i>
                                        </span>
                                        <label for="citas-calendar-year">Año:</label>
                                        <span class="citas-calendar-period__field citas-calendar-period__field--year">
                                            <select id="citas-calendar-year" name="anio" class="citas-select2 citas-calendar-period__select" aria-label="Año del calendario">
                                                <?php for ($anio = (int) $fechaSeleccionada->format('Y') - 5; $anio <= (int) $fechaSeleccionada->format('Y') + 5; $anio++): ?>
                                                    <option value="<?= $anio ?>" <?= (int) $fechaSeleccionada->format('Y') === $anio ? 'selected' : '' ?>><?= $anio ?></option>
                                                <?php endfor; ?>
                                            </select>
                                            <i data-lucide="chevron-down"></i>
                                        </span>
                                    </form>
                                    <h2 class="text-[15px] font-medium text-slate-800 dark:text-white m-0 font-sans leading-tight"><?= htmlspecialchars($calendarTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center bg-slate-100 dark:bg-slate-900 rounded-lg p-1 border border-[#d7e0eb] dark:border-slate-700">
                                            <?php foreach (['dia' => 'Día', 'semana' => 'Semana', 'mes' => 'Mes'] as $vista => $etiquetaVista): ?>
                                                <form method="post" action="<?= $calendarPostAction ?>" class="calendar-navigation-form">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($calendarCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="fecha" value="<?= $fechaSeleccionada->format('Y-m-d') ?>">
                                                    <input type="hidden" name="vista" value="<?= $vista ?>">
                                                    <button type="submit" <?= $calendarView === $vista ? 'aria-current="page"' : '' ?> class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors <?= $calendarView === $vista ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white' ?>"><?= $etiquetaVista ?></button>
                                                </form>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="button" class="inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-[13px] font-bold h-9 px-4 rounded-lg shadow-md shadow-blue-500/20 transition-all">
                                            <i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i> Nueva Cita
                                        </button>
                                    </div>
                                </div>
                                <div class="flex-1 overflow-auto bg-slate-50 dark:bg-[#152a4a] citas-calendar-scroll">
                                    <?php if ($calendarView === 'mes'): ?>
                                        <?php
                                        $diasMes = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
                                        $cuposPorFecha = [];
                                        foreach (($citasSemana ?? []) as $citaMes) {
                                            if (empty($citaMes['is_slot'])) {
                                                continue;
                                            }
                                            $fechaCupoMes = $citaMes['fecha_cita'];
                                            if (!isset($cuposPorFecha[$fechaCupoMes])) {
                                                $cuposPorFecha[$fechaCupoMes] = ['total' => 0, 'libres' => 0, 'turnos' => []];
                                            }
                                            $cuposPorFecha[$fechaCupoMes]['total']++;
                                            if (($citaMes['estado_slot'] ?? '') === 'disponible') {
                                                $cuposPorFecha[$fechaCupoMes]['libres']++;
                                            }
                                            $turnoDesc = $citaMes['turno_descripcion'] ?? '';
                                            if ($turnoDesc !== '' && !in_array($turnoDesc, $cuposPorFecha[$fechaCupoMes]['turnos'])) {
                                                $cuposPorFecha[$fechaCupoMes]['turnos'][] = $turnoDesc;
                                            }
                                        }
                                        $inicioMesGrid = $calendarStart->modify('-' . ((int) $calendarStart->format('N') - 1) . ' days');
                                        $finMesGrid = $calendarEnd->modify('+' . (7 - (int) $calendarEnd->format('N')) . ' days');
                                        $diasMesGrid = (int) $inicioMesGrid->diff($finMesGrid)->days + 1;
                                        ?>
                                        <div class="min-w-[800px] h-full p-3 citas-calendar-content">
                                            <div class="grid grid-cols-7 border-t border-l border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 citas-month-grid">
                                                <?php foreach ($diasMes as $diaMes): ?>
                                                    <div class="p-2 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 border-r border-b border-slate-200 dark:border-slate-700 citas-month-weekday"><?= $diaMes ?></div>
                                                <?php endforeach; ?>
                                                <?php for ($i = 0; $i < $diasMesGrid; $i++): ?>
                                                    <?php
                                                    $fechaCelda = $inicioMesGrid->modify("+{$i} days");
                                                    $fechaCeldaStr = $fechaCelda->format('Y-m-d');
                                                    $esMesActual = $fechaCelda->format('m') === $calendarStart->format('m');
                                                    $esHoyCelda = $fechaCeldaStr === $hoy->format('Y-m-d');
                                                    $esFechaSeleccionada = $fechaCeldaStr === $fechaSeleccionada->format('Y-m-d');
                                                    $cuposDia = $cuposPorFecha[$fechaCeldaStr] ?? ['total' => 0, 'libres' => 0];
                                                    $totalCuposDia = (int) $cuposDia['total'];
                                                    $cuposLibresDia = (int) $cuposDia['libres'];
                                                    $estadoCuposDia = $totalCuposDia === 0
                                                        ? 'sin-atencion'
                                                        : ($cuposLibresDia === 0 ? 'sin-cupos' : ($cuposLibresDia <= max(1, (int) floor($totalCuposDia * 0.4)) ? 'limitados' : 'disponibles'));
                                                    $cellClass = ($totalCuposDia > 0) ? 'bg-[#fdefd8]' : '';
                                                    $textColorClass = ($totalCuposDia > 0) ? 'text-[#1e293b]' : '';
                                                    ?>
                                                    <div class="min-h-[112px] border-r border-b border-slate-200 dark:border-slate-700 citas-month-cell <?= $esFechaSeleccionada ? 'is-selected' : '' ?> <?= $esMesActual ? '' : 'is-outside-month' ?> <?= $cellClass ?>">
                                                        <form method="post" action="<?= $calendarPostAction ?>" class="calendar-navigation-form citas-month-day-form">
                                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($calendarCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                            <input type="hidden" name="fecha" value="<?= $fechaCeldaStr ?>">
                                                            <input type="hidden" name="vista" value="mes">
                                                            <button type="submit" class="citas-month-day-button <?= $esHoyCelda ? 'is-today' : '' ?> block text-left <?= $textColorClass ?>">
                                                                <div class="w-full flex justify-between items-start">
                                                                    <span class="citas-month-day-button__number <?= $textColorClass ?>"><?= $fechaCelda->format('j') ?></span>
                                                                    <?php if ($totalCuposDia > 0): ?>
                                                                        <span class="citas-month-capacity citas-month-capacity--<?= $estadoCuposDia ?>"><?= $cuposLibresDia ?>/<?= $totalCuposDia ?></span>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <?php if ($totalCuposDia > 0 && !empty($cuposDia['turnos'])): ?>
                                                                    <div class="w-full text-center px-1 citas-month-turns flex flex-col gap-1 mt-1">
                                                                        <?php foreach ($cuposDia['turnos'] as $tDesc): ?>
                                                                            <span class="w-full text-[10px] leading-tight break-words citas-month-turn-label <?= $textColorClass ?>" title="<?= htmlspecialchars($tDesc, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($tDesc, ENT_QUOTES, 'UTF-8') ?></span>
                                                                        <?php endforeach; ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="min-w-[800px] h-full flex flex-col citas-calendar-content">
                                            <?php
                                            $diasCortos = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
                                            $hoyStr = $hoy->format('Y-m-d');
                                            $agendaDias = $calendarView === 'dia'
                                                ? [$fechaSeleccionada]
                                                : array_map(static fn(int $dia): DateTimeImmutable => $weekStart->modify("+{$dia} days"), range(0, 6));
                                            $agendaColumnCount = count($agendaDias);
                                            $agendaGridColumns = '72px repeat(' . $agendaColumnCount . ', minmax(0, 1fr))';
                                            $agendaDayWidth = 100 / $agendaColumnCount;
                                            $agendaStart = $agendaDias[0];
                                            ?>
                                            <div class="grid border-b border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 sticky top-0 z-10 citas-days-header" style="grid-template-columns: <?= $agendaGridColumns ?>;">
                                                <div class="col-span-1 p-3 text-center border-r border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-500 dark:text-slate-400 citas-days-header__time">Hora</div>
                                                <?php foreach ($agendaDias as $d => $diaFecha):
                                                    $esHoy = ($diaFecha->format('Y-m-d') === $hoyStr);
                                                    $borderR = $d < $agendaColumnCount - 1 ? 'border-r border-slate-200 dark:border-slate-700' : '';
                                                    $indiceDiaCorto = (int) $diaFecha->format('N') - 1;
                                                ?>
                                                    <div class="col-span-1 p-2 text-center citas-days-header__day <?= $borderR ?> <?= $esHoy ? 'is-today bg-blue-50/50 dark:bg-blue-900/10' : '' ?>">
                                                        <div class="text-sm font-bold <?= $esHoy ? 'text-blue-600 dark:text-blue-400' : 'text-slate-800 dark:text-white' ?>"><?= $diasCortos[$indiceDiaCorto] ?></div>
                                                        <div class="text-[11px] <?= $esHoy ? 'font-semibold text-blue-600 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' ?>"><?= $diaFecha->format('d/m') ?></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php
                                            $pxPerHour = 84;
                                            $gridRowHeight = $pxPerHour . 'px';
                                            ?>
                                            <div class="relative flex-1 grid citas-time-grid" style="grid-template-columns: <?= $agendaGridColumns ?>; grid-template-rows: repeat(12, minmax(<?= $gridRowHeight ?>, 1fr));">
                                                <div class="col-span-1 border-r border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 row-span-full grid citas-time-labels" style="grid-template-rows: repeat(12, minmax(<?= $gridRowHeight ?>, 1fr));">
                                                    <?php for ($h = 7; $h <= 18; $h++): ?>
                                                        <div class="border-b border-slate-100 dark:border-slate-700/50 flex items-start justify-center pt-2">
                                                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500"><?= str_pad((string)$h, 2, '0', STR_PAD_LEFT) ?>:00</span>
                                                        </div>
                                                    <?php endfor; ?>
                                                </div>
                                                <div class="row-span-full grid pointer-events-none citas-grid-surface" style="grid-column: 2 / span <?= $agendaColumnCount ?>; grid-template-columns: repeat(<?= $agendaColumnCount ?>, minmax(0, 1fr)); grid-template-rows: repeat(12, minmax(<?= $gridRowHeight ?>, 1fr));">
                                                    <?php
                                                    $todayDayIndex = null;
                                                    foreach ($agendaDias as $agendaIndex => $agendaDia) {
                                                        if ($agendaDia->format('Y-m-d') === $hoyStr) {
                                                            $todayDayIndex = $agendaIndex;
                                                            break;
                                                        }
                                                    }
                                                    for ($i = 0; $i < 12 * $agendaColumnCount; $i++): ?>
                                                        <div class="border-b border-r border-slate-200 dark:border-slate-700/60 <?= ($todayDayIndex !== null && $i % $agendaColumnCount === $todayDayIndex) ? 'bg-blue-50/20 dark:bg-blue-900/5' : '' ?>"></div>
                                                    <?php endfor; ?>
                                                </div>

                                                <div class="row-start-1 row-span-full relative pointer-events-none citas-calendar-events-layer" style="grid-column: 2 / span <?= $agendaColumnCount ?>;">
                                                    <?php

                                                    $agendaEventos = $citasSemana;
                                                    usort($agendaEventos, static function (array $a, array $b): int {
                                                        return strcmp(
                                                            ($a['fecha_cita'] ?? '') . ' ' . ($a['hora_cita'] ?? ''),
                                                            ($b['fecha_cita'] ?? '') . ' ' . ($b['hora_cita'] ?? '')
                                                        );
                                                    });

                                                    $agendaCompacta = [];
                                                    foreach ($agendaEventos as $eventoAgenda) {
                                                        $esCupoLibre = !empty($eventoAgenda['is_slot']) && ($eventoAgenda['estado_slot'] ?? '') === 'disponible';
                                                        $ultimoIndice = count($agendaCompacta) - 1;
                                                        $ultimoEvento = $ultimoIndice >= 0 ? $agendaCompacta[$ultimoIndice] : null;
                                                        $puedeAgrupar = false;

                                                        if ($esCupoLibre && $ultimoEvento && !empty($ultimoEvento['_es_cupo_agrupado'])) {
                                                            $finUltimo = strtotime(
                                                                $ultimoEvento['fecha_cita'] . ' ' . $ultimoEvento['hora_cita'] .
                                                                    ' +' . (int) $ultimoEvento['duracion_cita'] . ' minutes'
                                                            );
                                                            $inicioActual = strtotime($eventoAgenda['fecha_cita'] . ' ' . $eventoAgenda['hora_cita']);
                                                            $duracionAgrupada = (int) $ultimoEvento['duracion_cita'] + (int) ($eventoAgenda['duracion_cita'] ?? 30);
                                                            $puedeAgrupar =
                                                                $ultimoEvento['fecha_cita'] === $eventoAgenda['fecha_cita'] &&
                                                                (int) ($ultimoEvento['profesional_id'] ?? 0) === (int) ($eventoAgenda['profesional_id'] ?? 0) &&
                                                                $finUltimo === $inicioActual &&
                                                                $duracionAgrupada <= 60;
                                                        }

                                                        if ($puedeAgrupar) {
                                                            $agendaCompacta[$ultimoIndice]['duracion_cita'] += (int) ($eventoAgenda['duracion_cita'] ?? 30);
                                                            $agendaCompacta[$ultimoIndice]['_cupos_agrupados']++;
                                                            continue;
                                                        }

                                                        if ($esCupoLibre) {
                                                            $eventoAgenda['_es_cupo_agrupado'] = true;
                                                            $eventoAgenda['_cupos_agrupados'] = 1;
                                                        }
                                                        $agendaCompacta[] = $eventoAgenda;
                                                    }

                                                    foreach ($agendaCompacta as $cs):

                                                        $citaDate = new DateTimeImmutable($cs['fecha_cita']);
                                                        $dayIdx = (int) $agendaStart->diff($citaDate)->days;
                                                        if ($dayIdx < 0 || $dayIdx >= $agendaColumnCount) continue;
                                                        $horaParts = explode(':', $cs['hora_cita']);
                                                        $horaDecimal = (int) $horaParts[0] + ((int) $horaParts[1]) / 60;
                                                        $topPx = ($horaDecimal - 7) * $pxPerHour;
                                                        $duracion = (int) ($cs['duracion_cita'] ?? 30);
                                                        $heightPx = max(26, ($duracion / 60) * $pxPerHour);
                                                        $leftPct = round($dayIdx * $agendaDayWidth, 4);
                                                        $horaInicio = date('H:i', strtotime($cs['hora_cita']));
                                                        $horaFin = date('H:i', strtotime($cs['hora_cita'] . " +{$duracion} minutes"));
                                                        $pacNombre = trim(($cs['pac_nombres'] ?? '') . ' ' . ($cs['pac_ap_paterno'] ?? '') . ' ' . ($cs['pac_ap_materno'] ?? ''));
                                                        $servicio = $cs['servicio_nombre_cal'] ?? $cs['especialidad_nombre'] ?? '';
                                                        $medicoNombre = formatNombreCorto($cs['med_nombres'] ?? '', $cs['med_ap_paterno'] ?? '', $cs['med_ap_materno'] ?? '');
                                                        $isAvailableSlot = (!empty($cs['is_slot']) && $cs['estado_slot'] === 'disponible');
                                                        if ($isAvailableSlot) {
                                                            $cuposAgrupados = max(1, (int) ($cs['_cupos_agrupados'] ?? 1));
                                                            $pacNombre = $cuposAgrupados === 1 ? 'Cupo libre' : $cuposAgrupados . ' cupos libres';
                                                        } elseif (!empty($cs['is_slot'])) {
                                                            $pacNombre = $pacNombre ?: (($cs['estado_slot'] ?? '')==='vencido'?'Cupo vencido':'Cita reservada');
                                                        }

                                                        $eventStateClass = $isAvailableSlot ? 'is-available is-availability' : 'is-booked';
                                                        $eventDensityClass = $duracion <= 30 ? 'is-compact' : '';
                                                        $detalleCita = implode(' · ', array_filter([$pacNombre ?: 'Paciente', $medicoNombre, $servicio]));
                                                    ?>
                                                        <div class="absolute citas-calendar-event-wrap pointer-events-auto" title="<?= htmlspecialchars($detalleCita, ENT_QUOTES, 'UTF-8') ?>" style="left: <?= $leftPct ?>%; width: <?= $agendaDayWidth ?>%; top: <?= $topPx ?>px; height: <?= $heightPx ?>px;">
                                                            <div class="citas-calendar-event <?= $eventStateClass ?> <?= $eventDensityClass ?>">
                                                                <span class="citas-calendar-event__time"><?= htmlspecialchars(date('h:i A',strtotime($horaInicio)) . ' - ' . date('h:i A',strtotime($horaFin)), ENT_QUOTES, 'UTF-8') ?></span>
                                                                <span class="citas-calendar-event__title"><?= htmlspecialchars($pacNombre ?: 'Paciente', ENT_QUOTES, 'UTF-8') ?></span>
                                                                <span class="citas-calendar-event__service"><?= htmlspecialchars($servicio, ENT_QUOTES, 'UTF-8') ?></span>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="calendar-legend flex items-center justify-center gap-6 mt-4 p-2">
                                    <div class="flex items-center gap-2">
                                        <span class="calendar-legend__dot status-dot--available"></span> Cupos disponibles
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="calendar-legend__dot status-dot--limited"></span> Cupos limitados
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="calendar-legend__dot status-dot--full"></span> Sin cupos
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="calendar-legend__dot status-dot--none"></span> Sin atención
                                    </div>
                                </div>
                            </div>

                            <section class="citas-calendar-summary" aria-label="Resumen de la agenda">
                                <?php
                                $selectedProf = null;
                                if ($selectedProfesionalId) {
                                    foreach ($profesionalesDia as $p) {
                                        if ((int)$p['id_profesional'] === (int)$selectedProfesionalId) {
                                            $selectedProf = $p;
                                            break;
                                        }
                                    }
                                }
                                $profFullName = '';
                                $consultorioStr = '';
                                $especialidadStr = '';
                                $turnoStr = '';
                                if ($selectedProf) {
                                    $profFullName = formatNombreCorto($selectedProf['prof_nombres'] ?? '', $selectedProf['prof_ap_paterno'] ?? '', $selectedProf['prof_ap_materno'] ?? '');
                                    $consultorioStr = $selectedProf['consultorio_codigo'] ?? ($selectedProf['consultorio_nombre'] ?? '');
                                    $especialidadStr = $selectedProf['prof_especialidad'] ?? '';
                                    if (!empty($selectedProf['pm_hora_inicio']) && !empty($selectedProf['pm_hora_fin'])) {
                                        $hInicio = substr($selectedProf['pm_hora_inicio'], 0, 5);
                                        $hFin = substr($selectedProf['pm_hora_fin'], 0, 5);
                                        $turnoLabel = (intval(substr($hInicio, 0, 2)) < 13) ? 'Mañana' : 'Tarde';
                                        $turnoStr = "{$turnoLabel} ({$hInicio} - {$hFin})";
                                    }
                                }
                                $showTotalCupos = (int) $totalCupos;
                                $showCuposLibres = (int) $cuposLibres;
                                $showEnCola = (int) ($statsHoy['pendientes'] ?? 0);
                                $showAtendidos = (int) $statsHoy['atendidas'];
                                ?>
                                <div class="citas-calendar-summary__details">
                                    <div class="citas-calendar-summary__details-left">
                                        <?php if ($selectedProf): ?>
                                            <span><strong><?= htmlspecialchars($profFullName, ENT_QUOTES, 'UTF-8') ?></strong></span>
                                            <span><strong>Especialidad:</strong> <?= htmlspecialchars($especialidadStr, ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php else: ?>
                                            <span class="citas-calendar-summary__placeholder">
                                                <?= $selectedConsultorioId ? 'Consultorio seleccionado' : 'Todos los profesionales' ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($selectedProf): ?>
                                        <div>
                                            <span><strong>Turno:</strong> <?= htmlspecialchars($turnoStr, ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="citas-calendar-summary__stats">
                                    <article class="citas-calendar-stat citas-calendar-stat--blue">
                                        <span class="citas-calendar-stat__icon"><i data-lucide="calendar-days" aria-hidden="true"></i></span>
                                        <span class="citas-calendar-stat__value" data-resumen-stat="total_cupos"><?= $showTotalCupos ?></span>
                                        <span class="citas-calendar-stat__label">Cupos asignados</span>
                                    </article>
                                    <article class="citas-calendar-stat citas-calendar-stat--green">
                                        <span class="citas-calendar-stat__icon"><i data-lucide="chart-no-axes-combined" aria-hidden="true"></i></span>
                                        <span class="citas-calendar-stat__value" data-resumen-stat="cupos_libres"><?= $showCuposLibres ?></span>
                                        <span class="citas-calendar-stat__label">Cupos libres</span>
                                    </article>
                                    <article class="citas-calendar-stat citas-calendar-stat--amber">
                                        <span class="citas-calendar-stat__icon"><i data-lucide="circle-alert" aria-hidden="true"></i></span>
                                        <span class="citas-calendar-stat__value" data-resumen-stat="pendientes"><?= $showEnCola ?></span>
                                        <span class="citas-calendar-stat__label">En cola</span>
                                    </article>
                                    <article class="citas-calendar-stat citas-calendar-stat--purple">
                                        <span class="citas-calendar-stat__icon"><i data-lucide="user-check" aria-hidden="true"></i></span>
                                        <span class="citas-calendar-stat__value" data-resumen-stat="atendidas"><?= $showAtendidos ?></span>
                                        <span class="citas-calendar-stat__label">Atendidos</span>
                                    </article>
                                </div>
                            </section>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 citas-bottom-layout">
                                <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm citas-day-card">
                                    <?php
                                    $fechaTituloCitas = $fechaSeleccionada;
                                    $diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                                    $meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                                    $tituloFechaCitas = $diasSemana[(int) $fechaTituloCitas->format('w')] . ' ' . $fechaTituloCitas->format('d') . ' de ' . $meses[(int) $fechaTituloCitas->format('n')] . ' de ' . $fechaTituloCitas->format('Y');
                                    ?>
                                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="citas-table-content">
                                        <div class="table-container">
                                            <table class="citas-table">
                                                <thead>
                                                    <tr class="table-header-row">
                                                        <th class="table-header-cell">Hora</th>
                                                        <th class="table-header-cell">Fecha</th>
                                                        <th class="table-header-cell">Paciente</th>
                                                        <th class="table-header-cell">Servicio</th>
                                                        <th class="table-header-cell">N° Cuenta</th>
                                                        <th class="table-header-cell">Plan</th>
                                                        <th class="table-header-cell">Estado</th>
                                                        <th class="table-header-cell">Atendido</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="citas-list">
                                                    <?php if (!empty($citas)): ?>
                                                        <?php foreach ($citas as $cita): ?>
                                                            <?php
                                                            $estadoCita = strtoupper((string) ($cita['estado'] ?? 'RESERVADA'));
                                                            if ($estadoCita === 'CANCELADO') $estadoCita = 'CANCELADA';
                                                            $estadoClase = [
                                                                'ATENDIDA' => 'badge-particular',
                                                                'CONFIRMADA' => 'badge-particular',
                                                                'ADMITIDA' => 'badge-masculino',
                                                                'EN_ATENCION' => 'badge-masculino',
                                                                'RESERVADA' => 'badge-na',
                                                                'NO_ASISTIO' => 'badge-femenino',
                                                                'CANCELADA' => 'badge-femenino',
                                                                'REPROGRAMADA' => 'badge-na',
                                                            ][$estadoCita] ?? 'badge-na';
                                                            $pacienteNombre = trim(implode(' ', array_filter([
                                                                $cita['nombres'] ?? '',
                                                                $cita['apellido_paterno'] ?? '',
                                                                $cita['apellido_materno'] ?? '',
                                                            ])));
                                                            ?>
                                                            <tr class="cita-item<?= $estadoCita === 'CANCELADA' ? ' cita-item--cancelada' : '' ?>" data-estado="<?= htmlspecialchars($estadoCita, ENT_QUOTES, 'UTF-8') ?>" data-uuid="<?= htmlspecialchars((string) ($cita['uuid'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-id="<?= (int) ($cita['id_cita'] ?? 0) ?>">
                                                                <td class="table-cell muted">
                                                                    <?= !empty($cita['hora_cita']) ? htmlspecialchars(date('h:i A', strtotime((string) $cita['hora_cita'])), ENT_QUOTES, 'UTF-8') : 'No disponible' ?>
                                                                </td>
                                                                <td class="table-cell muted">
                                                                    <?= !empty($cita['created_at']) ? htmlspecialchars(date('d/m/Y', strtotime((string) $cita['created_at'])), ENT_QUOTES, 'UTF-8') : 'No disponible' ?>
                                                                </td>
                                                                <td class="table-cell">
                                                                    <div class="patient-name"><?= htmlspecialchars($pacienteNombre ?: 'Paciente no disponible', ENT_QUOTES, 'UTF-8') ?></div>
                                                                    <div class="patient-doc"><?= htmlspecialchars(($cita['tipo_documento'] ?? 'Documento') . ': ' . ($cita['numero_documento'] ?? 'No disponible'), ENT_QUOTES, 'UTF-8') ?></div>
                                                                </td>
                                                                <td class="table-cell muted"><?= htmlspecialchars((string) ($cita['especialidad_nombre'] ?? $cita['servicio_nombre'] ?? ucwords(strtolower(str_replace('_', ' ', (string) ($cita['origen'] ?? ''))))), ENT_QUOTES, 'UTF-8') ?></td>
                                                                <td class="table-cell muted"><?= htmlspecialchars((string) ($cita['numero_cuenta'] ?? $cita['codigo_cita'] ?? 'Sin cuenta'), ENT_QUOTES, 'UTF-8') ?></td>
                                                                <td class="table-cell muted"><?= htmlspecialchars((string) (($cita['seguro_plan'] ?? '') ?: ($cita['financiador_nombre'] ?? 'Particular')), ENT_QUOTES, 'UTF-8') ?></td>
                                                                <td class="table-cell"><span data-cita-badge class="badge <?= $estadoClase ?>"><?= htmlspecialchars(($estadoCita==='ATENDIDA'?'Atendido':ucfirst(strtolower(str_replace('_', ' ', $estadoCita)))), ENT_QUOTES, 'UTF-8') ?></span></td>
                                                                <td class="table-cell"><span data-cita-atendida class="badge <?= $estadoCita === 'ATENDIDA' ? 'badge-particular' : 'badge-na' ?>"><?= $estadoCita === 'ATENDIDA' ? 'Sí' : 'No' ?></span></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="8" class="empty-state-cell empty-state-cell--table">
                                                                <div class="empty-state-container empty-state-container--table">
                                                                    <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                                        <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                                        <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 10.32843 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                                        <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#ffffff" stroke-width="1" />
                                                                    </svg>
                                                                    <span class="empty-state-text">No hay citas registradas.</span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php
                                        $inicioMuestra = $totalRegistros > 0 ? ($page - 1) * $limit + 1 : 0;
                                        $finMuestra = min($page * $limit, $totalRegistros);
                                        $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';
                                        ?>
                                        <div class="table-footer-pagination">
                                            <span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $totalRegistros ?></span>
                                            <div class="pagination-controls">
                                                <?php if ($page > 1): ?>
                                                    <a href="/Clinica_Saas/citas?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                                                    <a href="/Clinica_Saas/citas?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">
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
                                    </div>
</div>
                                </div>
                                <div class="lg:col-span-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm flex flex-col citas-summary-card">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-[15px] font-bold text-slate-800 dark:text-white">Resumen del Día</h4>
                                        <button type="button" class="flex items-center gap-1.5 text-xs font-semibold text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 rounded-md px-2.5 py-1.5 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                            <i data-lucide="bar-chart-2" class="w-3.5 h-3.5"></i> Ver Reportes
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3 mb-5">
                                        <div class="bg-blue-50/70 dark:bg-blue-900/20 rounded-lg p-3 flex flex-col gap-1">
                                            <div class="flex items-center justify-between">
                                                <i data-lucide="calendar" class="w-5 h-5 text-blue-500"></i>
                                                <span class="text-xl font-bold text-blue-700 dark:text-blue-400" data-resumen-stat="total_citas_hoy"><?= (int) ($statsHoy['total_citas_hoy'] ?? 0) ?></span>
                                            </div>
                                            <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">Citas programadas</div>
                                        </div>
                                        <div class="bg-emerald-50/70 dark:bg-emerald-900/20 rounded-lg p-3 flex flex-col gap-1">
                                            <div class="flex items-center justify-between">
                                                <div class="bg-emerald-500 text-white rounded-full w-5 h-5 flex items-center justify-center"><i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i></div>
                                                <span class="text-xl font-bold text-emerald-700 dark:text-emerald-400" data-resumen-stat="atendidas"><?= (int) ($statsHoy['atendidas'] ?? 0) ?></span>
                                            </div>
                                            <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">Atendida</div>
                                        </div>
                                        <div class="bg-amber-50/70 dark:bg-amber-900/20 rounded-lg p-3 flex flex-col gap-1">
                                            <div class="flex items-center justify-between">
                                                <i data-lucide="clock" class="w-5 h-5 text-amber-500"></i>
                                                <span class="text-xl font-bold text-amber-700 dark:text-amber-400" data-resumen-stat="pendientes"><?= (int) ($statsHoy['pendientes'] ?? 0) ?></span>
                                            </div>
                                            <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">En cola</div>
                                        </div>
                                        <div class="bg-rose-50/70 dark:bg-rose-900/20 rounded-lg p-3 flex flex-col gap-1">
                                            <div class="flex items-center justify-between">
                                                <div class="bg-rose-500 text-white rounded-full w-5 h-5 flex items-center justify-center"><i data-lucide="x" class="w-3.5 h-3.5 stroke-[3]"></i></div>
                                                <span class="text-xl font-bold text-rose-700 dark:text-rose-400" data-resumen-stat="cupos_libres"><?= (int) ($cuposLibres ?? 0) ?></span>
                                            </div>
                                            <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">Cupos libres</div>
                                        </div>
                                    </div>
                                    <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-700/50">
                                        <?php
                                        $agendaCitasHoy = (int) ($statsHoy['total_citas_hoy'] ?? 0);
                                        $agendaOcupacion = $totalCupos > 0 ? min(100, ($agendaCitasHoy / $totalCupos) * 100) : 0;
                                        ?>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Agenda de hoy</span>
                                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300" data-resumen-ocupacion><?= $agendaCitasHoy ?> / <?= (int) $totalCupos ?></span>
                                        </div>
                                        <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2.5">
                                            <div class="bg-emerald-500 h-2.5 rounded-full" data-resumen-barra style="width: <?= number_format($agendaOcupacion, 2, '.', '') ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ficha-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden max-w-4xl w-full mx-4 h-[90vh] flex flex-col relative transform transition-all border border-slate-200 dark:border-slate-500" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5">
                <i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white transition-colors">Ficha de Afiliación</h3>
            </div>
            <button type="button" class="btn-close-ficha flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="ficha-modal-body" class="flex-1 flex flex-col bg-[#525659] dark:bg-[#1e293b] overflow-hidden relative transition-colors">
            <div id="ficha-loading" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-[#323639] dark:bg-[#1e293b]">
                <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
                    <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
                    <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Cargando...</span>
                </div>
            </div>
            <div id="ficha-content-container" class="flex-1 overflow-y-auto w-full"></div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3">
            <button type="button" id="btn-print-ficha" class="btn-print-custom flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Imprimir
            </button>
            <button type="button" class="btn-close-ficha flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="check" class="w-4 h-4"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>
<div id="cita-context-menu" class="hidden absolute z-50 bg-white cita-ctx-menu">
    <button type="button" class="cita-ctx-item menu-action-add">
        <i data-lucide="plus"></i> Agregar Cita
    </button>
    <div class="cita-ctx-divider menu-action-divider"></div>
    <button type="button" class="cita-ctx-item menu-action-edit">
        <i data-lucide="pencil"></i> Modificar Cita
    </button>
    <div class="cita-ctx-divider menu-action-divider"></div>
    <button type="button" class="cita-ctx-item menu-action-view">
        <i data-lucide="eye"></i> Consultar Cita
    </button>
    <div class="cita-ctx-divider menu-action-divider"></div>
    <button type="button" class="cita-ctx-item menu-action-print">
        <i data-lucide="printer"></i> Imprimir Ticket
    </button>
    <div class="cita-ctx-divider menu-action-divider"></div>
    <button type="button" class="cita-ctx-item menu-action-inter">
        <i data-lucide="copy-plus"></i> Interconsultas C.E.
    </button>
    <div class="cita-ctx-divider menu-action-divider"></div>
    <button type="button" class="cita-ctx-item menu-action-delete">
        <i data-lucide="trash-2"></i> Eliminar Cita
    </button>
</div>
<div id="cita-delete-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);" aria-hidden="true">
    <div id="cita-delete-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365] w-full max-w-[460px]" role="dialog" aria-modal="true" aria-labelledby="cita-delete-modal-title">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 id="cita-delete-modal-title" class="text-xl font-bold text-gray-900 dark:text-white">¿Eliminar cita?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de eliminar esta cita.</p>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">El horario quedará disponible nuevamente<br>para programar a otro paciente.</p>
            </div>
        </div>
        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">La cita se cancelará para preservar el historial del paciente.</p>
        </div>
        <div class="flex items-center justify-end gap-4">
            <button type="button" id="btn-cancel-delete-cita" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button type="button" id="btn-confirm-delete-cita" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="trash-2" class="w-[18px] h-[18px]"></i> Eliminar Cita
            </button>
        </div>
    </div>
</div>

<dialog id="cita-interconsultas-dialog" class="rounded-xl shadow-2xl bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700" aria-labelledby="cita-interconsultas-title">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
        <div class="flex items-center gap-2.5"><i data-lucide="copy-plus" class="w-5 h-5"></i><h3 id="cita-interconsultas-title" class="text-lg font-bold">Interconsultas C.E.</h3></div>
        <button type="button" id="cita-interconsultas-x" aria-label="Cerrar" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm"><i data-lucide="x" class="w-4 h-4"></i></button>
    </div>
    <div class="cita-interconsultas-body p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col gap-6 overflow-y-auto">
            <div class="cita-interconsultas-patient card-header-bg border border-slate-200 dark:border-slate-700 rounded-xl flex items-center shadow-sm">
                <div id="cita-interconsultas-avatar" class="bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0 overflow-hidden w-[64px] h-[64px]">
                    <i data-lucide="user" class="w-6 h-6"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h4 id="cita-interconsultas-paciente" class="font-bold text-slate-800 dark:text-white truncate uppercase"></h4>
                    <div class="flex flex-wrap items-center gap-3 mt-1 text-sm text-slate-500 dark:text-slate-400">
                        <span>DNI: <span id="cita-interconsultas-dni" class="font-medium"></span></span>
                        <span class="text-slate-300 dark:text-slate-600 font-light">|</span>
                        <span>F. Nac: <span id="cita-interconsultas-fnac" class="font-medium"></span></span>
                        <span class="text-slate-300 dark:text-slate-600 font-light">|</span>
                        <span>Sexo: <span id="cita-interconsultas-sexo" class="font-medium"></span></span>
                    </div>
                </div>
            </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<article class="cita-panel">
            <div class="cita-panel-heading"><h2 class="cita-panel-title">Interconsultas del paciente</h2><div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" id="cita-interconsultas-search" class="search-input" placeholder="Buscar interconsultas..." aria-label="Buscar interconsultas" autocomplete="off"></div></div>
            <div class="table-container"><table class="citas-table"><thead><tr class="table-header-row">
                <th class="table-header-cell">Cuenta</th><th class="table-header-cell">Fecha de solicitud</th><th class="table-header-cell">Especialidad destino</th><th class="table-header-cell">Prioridad</th><th class="table-header-cell">Estado</th>
            </tr></thead><tbody id="cita-interconsultas-rows"></tbody></table></div>
            <template id="cita-interconsultas-empty"><tr><td colspan="5" class="empty-state-cell"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron interconsultas.</span></div></td></tr></template>
            <div class="table-footer-pagination"><span id="cita-interconsultas-info" class="pagination-info" aria-live="polite"></span><div class="pagination-controls">
                <button type="button" id="cita-interconsultas-prev" class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg> Anterior</button>
                <div class="page-current" id="cita-interconsultas-page">1</div>
                <button type="button" id="cita-interconsultas-next" class="btn-page btn-page-disabled" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6" /></svg></button>
            </div></div>
        </article>
</div>
    </div>
    <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3"><button type="button" id="cita-interconsultas-close" class="flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="x" class="w-4 h-4"></i> Cerrar</button></div>
</dialog>

<?php require __DIR__ . "/../components/ticket_modal.php"; ?>

<input type="hidden" id="cita-delete-csrf" value="<?= htmlspecialchars(\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/citas.css?v=<?= assetVersion('public/assets/css/citas.css') ?>">
<script src="/Clinica_Saas/public/assets/js/citas.js?v=<?= assetVersion('public/assets/js/citas.js') ?>"></script>
