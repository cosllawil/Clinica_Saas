<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<?php
$programacionData = $programacionData ?? [];
$fechaProgramacion = (string) ($programacionData['fecha'] ?? (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d'));
$estadoProgramacion = (int) ($programacionData['estado_id'] ?? 1);
$especialidadesJson = json_encode($especialidadesPorProfesional ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
$camposExtendidos = $camposExtendidos ?? false;
$tiposServicioOpciones = '<option value="">Todos los tipos de servicio</option>';
foreach ($tiposServicioProgramacion as $tipo) {
    $seleccionado = empty($programacionData['id_programacion']) && $tipo['codigo'] === 'CONSULTA_EXTERNA';
    $tiposServicioOpciones .= '<option value="'.htmlspecialchars((string) $tipo['codigo'], ENT_QUOTES, 'UTF-8').'"'.($seleccionado ? ' selected' : '').'>'.htmlspecialchars((string) $tipo['nombre'], ENT_QUOTES, 'UTF-8').'</option>';
}
$tiposProgramacionOpciones = '';
foreach ($tiposProgramacion as $tipo) {
    $tiposProgramacionOpciones .= '<option value="'.htmlspecialchars($tipo['codigo'], ENT_QUOTES, 'UTF-8').'"'.($tipoProgramacionSeleccionado === $tipo['codigo'] ? ' selected' : '').'>'.htmlspecialchars($tipo['nombre'], ENT_QUOTES, 'UTF-8').'</option>';
}
$serviciosConsultoriosJson = json_encode($serviciosConsultoriosPorProfesional ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="calendar-clock"></i>
            <div>
                <h2><?= !empty($programacionData) ? 'Editar Programación Médica' : 'Nueva Programación Médica' ?></h2>
                <p>Asigna profesional, horario, consultorio y cupos de atención.</p>
            </div>
        </div><a href="/Clinica_Saas/programacion-medica" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-programacion-medica" autocomplete="off" novalidate>
        <p id="pm-form-fechas" class="text-sm text-slate-500 dark:text-slate-400 mb-3" hidden></p>
        <input type="hidden" name="id_programacion" value="<?= (int) ($programacionData['id_programacion'] ?? 0) ?>">
        <input type="hidden" name="hora_inicio" value="<?= htmlspecialchars(substr((string) ($programacionData['hora_inicio'] ?? ''), 0, 5), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="hora_fin" value="<?= htmlspecialchars(substr((string) ($programacionData['hora_fin'] ?? ''), 0, 5), ENT_QUOTES, 'UTF-8') ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos de la Programación</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Los horarios no pueden cruzarse para un mismo profesional ni consultorio.</p>
        </div>
        <div class="pm-form-cards">
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos de Atención</h4>
            </div>
            <div class="p-5 historia-fields">
                <?php $hoy = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d'); ?>
                <div class="historia-grid three">
                    <?= renderSelect('Tipo de servicio','tipo_servicio_filtro','list-filter',$tiposServicioOpciones) ?>
                    <?php if ($camposExtendidos): ?>
                        <?= renderSelect('Tipo de programación','tipo_programacion','calendar-clock',$tiposProgramacionOpciones, 'required') ?>
                    <?php endif; ?>
                    <?= renderInput('Fecha', 'fecha', 'calendar-days', '', 'date', 'value="' . htmlspecialchars($fechaProgramacion, ENT_QUOTES, 'UTF-8') . '" min="' . htmlspecialchars($hoy, ENT_QUOTES, 'UTF-8') . '" required'); ?>
                </div>
                <div class="historia-grid two">
                    <div><label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Profesional</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="user-round" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center"><select name="profesional_id" id="profesional_id" data-especialidades="<?= htmlspecialchars($especialidadesJson, ENT_QUOTES, 'UTF-8') ?>" data-servicios-consultorios="<?= htmlspecialchars($serviciosConsultoriosJson, ENT_QUOTES, 'UTF-8') ?>" class="historia-select2 w-full bg-transparent outline-none" required>
                                    <option value="">Seleccione un profesional</option><?php foreach ($profesionalesProgramacion as $profesional): ?><option value="<?= (int) $profesional['id_profesional'] ?>" <?= (int) ($programacionData['profesional_id'] ?? 0) === (int) $profesional['id_profesional'] ? 'selected' : '' ?>><?= htmlspecialchars(trim($profesional['nombres'] . ' ' . $profesional['apellido_paterno'] . ' ' . $profesional['apellido_materno']), ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                                </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div>
                        </div>
                    </div>
                    <div><label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Especialidad</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="badge-plus" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center"><select name="especialidad_id" id="especialidad_id" class="historia-select2 w-full bg-transparent outline-none" required>
                                    <option value="">Seleccione una especialidad</option><?php foreach ($especialidadesProgramacion as $especialidad): ?><option value="<?= (int) $especialidad['id_especialidad'] ?>" <?= (int) ($programacionData['especialidad_id'] ?? 0) === (int) $especialidad['id_especialidad'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $especialidad['nombre'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                                </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div>
                        </div>
                    </div>
                </div>
                <div class="historia-grid three">
                    <div><label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Servicio</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="stethoscope" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center"><select name="servicio_id" class="historia-select2 w-full bg-transparent outline-none" required>
                                    <option value="">Seleccione un servicio</option><?php foreach ($serviciosProgramacion as $servicio): ?><option value="<?= (int) $servicio['id_servicio'] ?>" data-tipo="<?= htmlspecialchars((string)$servicio['tipo'], ENT_QUOTES, 'UTF-8') ?>" data-especialidad="<?= (int)($servicio['especialidad_id'] ?? 0) ?>" <?= (int) ($programacionData['servicio_id'] ?? 0) === (int) $servicio['id_servicio'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $servicio['nombre'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                                </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div>
                        </div>
                    </div>
                    <div><label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Consultorio </label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="door-open" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center"><select name="consultorio_id" class="historia-select2 w-full bg-transparent outline-none">
                                    <option value="">Sin asignar</option><?php foreach ($consultoriosProgramacion as $consultorio): ?><option value="<?= (int) $consultorio['id_consultorio'] ?>" data-servicio="<?= (int)$consultorio['servicio_id'] ?>" <?= (int) ($programacionData['consultorio_id'] ?? 0) === (int) $consultorio['id_consultorio'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $consultorio['nombre'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                                </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div>
                        </div>
                    </div>
                    <div><label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Turno </label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="clock-3" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center"><select name="turno_id" id="turno_id" class="historia-select2 w-full bg-transparent outline-none">
                                    <option value="" disabled <?= empty($programacionData['turno_id']) ? 'selected' : '' ?>>Seleccione un turno</option><?php foreach ($turnosProgramacion as $turno): ?><option value="<?= (int) $turno['id_turno'] ?>" data-hora-inicio="<?= htmlspecialchars(substr((string) $turno['hora_inicio'], 0, 5), ENT_QUOTES, 'UTF-8') ?>" data-hora-fin="<?= htmlspecialchars(substr((string) $turno['hora_fin'], 0, 5), ENT_QUOTES, 'UTF-8') ?>" <?= (int) ($programacionData['turno_id'] ?? 0) === (int) $turno['id_turno'] ? 'selected' : '' ?>><?= htmlspecialchars($turno['descripcion'] . ' (' . substr((string) $turno['hora_inicio'], 0, 5) . ' - ' . substr((string) $turno['hora_fin'], 0, 5) . ')', ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                                </select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Cupos</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid four">
                    <?= renderInput('Duración por cita (min.)', 'duracion_cita', 'timer', 'Ej. 15', 'number', 'min="5" max="240" value="' . (int) ($programacionData['duracion_cita'] ?? 15) . '" required'); ?>
                    <?= renderInput('Cupos base', 'cantidad_cupos', 'users-round', '', 'number', 'min="1" max="1000" value="' . (int) ($programacionData['cantidad_cupos'] ?? 1) . '" required'); ?>
                    <?= renderInput('Cupos adicionales', 'cupos_adicionales', 'user-plus', '', 'number', 'min="0" max="1000" value="' . (int) ($programacionData['cupos_adicionales'] ?? 0) . '"'); ?>
                    <div><label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estado</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]"><span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="shield-check" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center"><select name="estado" class="historia-select2 w-full bg-transparent outline-none"><?php foreach ($estadosProgramacion as $est): ?><option value="<?= $est['id_estado'] ?>" <?= $estadoProgramacion === (int)$est['id_estado'] ? 'selected' : '' ?>><?= htmlspecialchars(ucfirst(strtolower($est['nombre']))) ?></option><?php endforeach; ?></select><span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span></div>
                        </div>
                    </div>
                </div>
                <?php if ($camposExtendidos): ?>
                <div hidden><label for="descripcion-programacion" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Descripción</label><textarea id="descripcion-programacion" name="descripcion" maxlength="500" rows="3" class="w-full p-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] text-sm text-slate-800 dark:text-slate-200"><?= htmlspecialchars((string)($programacionData['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea></div>
                <?php endif; ?>
            </div>
        </div>
        </div>
        <div class="historia-actions"><a href="/Clinica_Saas/programacion-medica" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar</a><button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i> Guardar Cambios</button></div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nueva_programacion_medica.js?v=<?= assetVersion('public/assets/js/nueva_programacion_medica.js') ?>"></script>
