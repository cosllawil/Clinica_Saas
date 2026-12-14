<?php
require_once __DIR__ . "/../components/form_components.php";
$modoSoloLectura = $modoSoloLectura ?? false;
$fechaFormateada = '';
if (!empty($cita['fecha_cita'])) {
    $fechaObj = DateTime::createFromFormat('Y-m-d', $cita['fecha_cita']);
    if ($fechaObj) {
        $fechaFormateada = $fechaObj->format('d/m/Y');
    }
}
$horaCita = substr((string) ($cita['hora_cita'] ?? ''), 0, 5);
$medicoCompleto = trim((string) (($cita['medico_nombres'] ?? '') . ' ' . ($cita['medico_apellidos'] ?? '')));
$pacienteCompleto = trim((string) (($cita['paciente_nombres'] ?? '') . ' ' . ($cita['paciente_apellido_paterno'] ?? '') . ' ' . ($cita['paciente_apellido_materno'] ?? '')));
$pacienteDocumento = '';
if (!empty($cita['paciente_numero_documento'])) {
    $pacienteDocumento = trim((string) ($cita['paciente_tipo_documento'] ?? 'Documento')) . ': ' . $cita['paciente_numero_documento'];
}
$pacienteHistoriaClinica = trim((string) ($cita['paciente_historia_clinica'] ?? '')) ?: '-';
$pacienteFechaNacimiento = '-';
if (!empty($cita['paciente_fecha_nacimiento']) && $cita['paciente_fecha_nacimiento'] !== '0000-00-00') {
    $fechaNacimientoObj = DateTime::createFromFormat('Y-m-d', $cita['paciente_fecha_nacimiento']);
    if ($fechaNacimientoObj) {
        $pacienteFechaNacimiento = $fechaNacimientoObj->format('d/m/Y');
    }
}
$pacienteSexo = match ($cita['paciente_sexo'] ?? '') {
    'M' => 'Masculino',
    'F' => 'Femenino',
    default => trim((string) ($cita['paciente_sexo'] ?? '')) ?: '-',
};
$pacienteFotoUrl = trim((string) ($cita['paciente_foto'] ?? ''));
if ($pacienteFotoUrl !== '' && !preg_match('#^https?://#i', $pacienteFotoUrl)) {
    if (!str_starts_with($pacienteFotoUrl, '/')) {
        $pacienteFotoUrl = '/' . $pacienteFotoUrl;
    }
    if (!str_starts_with($pacienteFotoUrl, '/Clinica_Saas/')) {
        $pacienteFotoUrl = '/Clinica_Saas' . $pacienteFotoUrl;
    }
}
$financiadorNombre = trim((string) ($cita['financiador_nombre'] ?? '')) ?: 'Particular (Sin seguro)';
$seguroAfiliacion = trim((string) ($cita['seguro_numero_afiliacion'] ?? '')) ?: '-';
$seguroPlan = trim((string) ($cita['seguro_plan'] ?? '')) ?: '-';
$seguroVigencia = '-';
if (!empty($cita['seguro_fecha_inicio']) && $cita['seguro_fecha_inicio'] !== '0000-00-00') {
    $seguroInicioObj = DateTime::createFromFormat('Y-m-d', $cita['seguro_fecha_inicio']);
    $seguroInicio = $seguroInicioObj ? $seguroInicioObj->format('d/m/Y') : '-';
    $seguroFin = 'Indefinido';
    if (!empty($cita['seguro_fecha_fin']) && $cita['seguro_fecha_fin'] !== '0000-00-00') {
        $seguroFinObj = DateTime::createFromFormat('Y-m-d', $cita['seguro_fecha_fin']);
        $seguroFin = $seguroFinObj ? $seguroFinObj->format('d/m/Y') : '-';
    }
    $seguroVigencia = $seguroInicio . ' - ' . $seguroFin;
}
$tieneSeguro = !empty($cita['financiador_id']);
$seguroEstado = !$tieneSeguro ? 'PARTICULAR' : ((int) ($cita['seguro_activo'] ?? 0) === 1 ? 'ACTIVO' : 'INACTIVO');
$seguroEstadoClase = [
    'ACTIVO' => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400',
    'INACTIVO' => 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400',
    'PARTICULAR' => 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300',
][$seguroEstado];
$seguroEstadoTamano = $seguroEstado === 'PARTICULAR'
    ? 'px-3 py-1 text-[10px] font-semibold'
    : 'px-3 py-1 text-[11px] font-bold';
?><div class="pt-[1px] pb-6" id="editar-cita-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
                <path d="M8 14h.01"></path>
                <path d="M12 14h.01"></path>
                <path d="M16 14h.01"></path>
                <path d="M8 18h.01"></path>
                <path d="M12 18h.01"></path>
                <path d="M16 18h.01"></path>
            </svg>
            <div>
                <h2><?= $modoSoloLectura ? 'Consultar Cita' : 'Modificar Cita' ?></h2>
                <p><?= $modoSoloLectura ? 'Revise la información registrada para esta cita.' : 'Actualice el estado o las observaciones de la cita.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/citas" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <div class="bg-white dark:bg-[#1e293b] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-slate-700/50 overflow-hidden w-full relative transition-colors mb-6">
        <form method="post" action="/Clinica_Saas/citas/actualizar" class="flex flex-col">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="uuid" value="<?= htmlspecialchars($cita['uuid'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <div class="p-6 md:p-8 space-y-6">
                <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom transition-colors">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Información de la Cita</h3>
                    <p class="text-[13.5px] text-slate-500 dark:text-slate-400 mt-1">El paciente y la programación se mantienen sin cambios en esta pantalla.</p>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Programación</h4>
                    </div>
                    <div class="p-5 flex flex-col gap-6">
                        <div class="citas-form-grid-3">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Fecha</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="calendar" class="w-[18px] h-[18px]"></i></span>
                                    <input type="text" value="<?= htmlspecialchars($fechaFormateada, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 cursor-not-allowed" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Hora</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="clock" class="w-[18px] h-[18px]"></i></span>
                                    <input type="text" value="<?= htmlspecialchars($horaCita, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 cursor-not-allowed" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Médico</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="user" class="w-[18px] h-[18px]"></i></span>
                                    <input type="text" value="<?= htmlspecialchars($medicoCompleto, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 cursor-not-allowed" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Servicio / Especialidad</label>
                                <input type="text" value="<?= htmlspecialchars($cita['especialidad_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="w-full h-[45px] border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] text-sm text-[#243b5e] dark:text-slate-200 bg-white dark:bg-[#0f172a] cursor-not-allowed" readonly>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Consultorio</label>
                                <input type="text" value="<?= htmlspecialchars($cita['consultorio_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="w-full h-[45px] border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] text-sm text-[#243b5e] dark:text-slate-200 bg-white dark:bg-[#0f172a] cursor-not-allowed" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información del Paciente</h4>
                    </div>
                    <div class="p-5 flex flex-col gap-6">
                        <div>
                            <label for="paciente_id" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Buscar Paciente</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="user-search" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center pr-8 min-w-0">
                                    <select id="paciente_id" class="w-full bg-transparent dark:text-slate-200 outline-none" disabled>
                                        <option value="<?= (int) ($cita['paciente_id'] ?? 0) ?>" selected><?= htmlspecialchars($pacienteCompleto . ($pacienteDocumento !== '' ? ' — ' . $pacienteDocumento : ''), ENT_QUOTES, 'UTF-8') ?></option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg p-4 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-500 rounded-full flex items-center justify-center text-white shrink-0 shadow-sm overflow-hidden w-[45px] h-[45px]">
                                    <?php if ($pacienteFotoUrl !== ''): ?>
                                        <img src="<?= htmlspecialchars($pacienteFotoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Foto de <?= htmlspecialchars($pacienteCompleto, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full object-cover rounded-full">
                                    <?php else: ?>
                                        <i data-lucide="user" class="w-5 h-5"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h5 class="font-bold text-[15px] text-[#1e293b] dark:text-white leading-tight mb-1 capitalize"><?= htmlspecialchars($pacienteCompleto ?: 'Paciente sin nombre', ENT_QUOTES, 'UTF-8') ?></h5>
                                    <div class="flex flex-wrap items-center gap-2 text-[12.5px] text-slate-500 dark:text-slate-400 font-medium">
                                        <span><?= htmlspecialchars($pacienteDocumento !== '' ? $pacienteDocumento : 'Documento: -', ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-slate-300 dark:text-slate-600 font-light">|</span>
                                        <span>HC: <?= htmlspecialchars($pacienteHistoriaClinica, ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-slate-300 dark:text-slate-600 font-light">|</span>
                                        <span>F. Nac: <?= htmlspecialchars($pacienteFechaNacimiento, ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-slate-300 dark:text-slate-600 font-light">|</span>
                                        <span>Sexo: <?= htmlspecialchars($pacienteSexo, ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Financiador / Seguro</h4>
                    </div>
                    <div class="p-5 flex flex-col gap-6">
                        <div>
                            <label for="financiador_id" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Financiador</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="shield-check" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center pr-8 min-w-0">
                                    <select id="financiador_id" class="w-full bg-transparent dark:text-slate-200 outline-none" disabled>
                                        <option value="<?= (int) ($cita['financiador_id'] ?? 0) ?>" selected><?= htmlspecialchars($financiadorNombre, ENT_QUOTES, 'UTF-8') ?></option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="citas-form-grid-3">
                            <?php foreach (['numero_orden_pago'=>'N.º Orden Pago','numero_cuenta'=>'N.º Cuenta','numero_atencion_reservado'=>'N.º Atención'] as $key=>$label): ?>
                                <?= renderInput($label, 'detalle-'.$key, 'hash', '—', 'text', 'readonly value="'.htmlspecialchars((string)($cita[$key] ?? ''), ENT_QUOTES, 'UTF-8').'"') ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="citas-form-grid-4">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">N.º de afiliación</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="credit-card" class="w-[18px] h-[18px]"></i></span>
                                    <input type="text" value="<?= htmlspecialchars($seguroAfiliacion, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-[13px] font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 cursor-not-allowed" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Plan</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="file-text" class="w-[18px] h-[18px]"></i></span>
                                    <input type="text" value="<?= htmlspecialchars($seguroPlan, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-[13px] font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 cursor-not-allowed" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Vigencia</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="calendar" class="w-[18px] h-[18px]"></i></span>
                                    <input type="text" value="<?= htmlspecialchars($seguroVigencia, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-[13px] font-medium text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 cursor-not-allowed" readonly>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estado</label>
                                <div class="flex items-center h-[45px]">
                                    <span class="<?= $seguroEstadoTamano ?> rounded-full uppercase tracking-wider <?= $seguroEstadoClase ?>"><?= htmlspecialchars($seguroEstado, ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white"><?= $modoSoloLectura ? 'Detalles de la Cita' : 'Actualización' ?></h4>
                    </div>
                    <div class="p-5 flex flex-col gap-6">
                        <div>
                            <label for="cita-estado" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estado</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="calendar-check-2" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center pr-8 min-w-0">
                                    <select name="estado" id="cita-estado" required <?= $modoSoloLectura ? 'disabled' : '' ?> class="w-full bg-transparent dark:text-slate-200 outline-none">
                                        <?php foreach ($estadosCitaDB as $estadoRow): ?>
                                            <option value="<?= htmlspecialchars($estadoRow['codigo'], ENT_QUOTES, 'UTF-8') ?>" <?= ($cita['estado'] ?? '') === $estadoRow['codigo'] ? 'selected' : '' ?>><?= htmlspecialchars($estadoRow['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="cita-observacion" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Observación</label>
                            <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 <?= $modoSoloLectura ? 'cursor-not-allowed opacity-80' : '' ?>">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                    <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="w-full">
                                    <textarea name="observacion" id="cita-observacion" rows="3" maxlength="500" <?= $modoSoloLectura ? 'readonly' : '' ?> placeholder="Motivo de la cita, síntomas o notas adicionales..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none transition-colors capitalize <?= $modoSoloLectura ? 'cursor-not-allowed' : '' ?>"><?= htmlspecialchars($cita['observacion'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <a href="/Clinica_Saas/citas" class="bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                        <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                        Cancelar
                    </a>
                    <button type="button" id="btn-imprimir-ticket-detalle" data-uuid="<?= htmlspecialchars($cita['uuid'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="btn-print-custom text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                        <i data-lucide="printer" class="w-4 h-4 mr-2"></i>
                        Imprimir Ticket
                    </button>
                    <?php if (!$modoSoloLectura): ?>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                        <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                        Guardar Cambios
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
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
            <div id="ticket-content-container" class="flex-1 overflow-y-auto w-full"></div>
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
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/citas.css?v=<?= assetVersion('public/assets/css/citas.css') ?>">
<script src="/Clinica_Saas/public/assets/js/recipe_pdf_viewer.js?v=<?= assetVersion('public/assets/js/recipe_pdf_viewer.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/citas.js?v=<?= assetVersion('public/assets/js/citas.js') ?>"></script>