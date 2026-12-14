<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<?php $estadoTurno = (int) ($turnoData['estado'] ?? 1); ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="clock-3"></i>
            <div>
                <h2><?= $turnoData ? 'Editar Turno de Personal' : 'Registro de Turno' ?></h2>
                <p><?= $turnoData ? 'Actualiza el bloque horario de atención.' : 'Define un nuevo bloque horario para la agenda médica.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/turnospersonal" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-turno" autocomplete="off" novalidate>
        <input type="hidden" name="id_turno_personal" value="<?= (int) ($turnoData['id_turno_personal'] ?? 0) ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos del Turno</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">El horario del personal (enfermeria, recepción, laboratorio , etc).</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <?= renderInput('Código', 'codigo', 'barcode', 'Generado automáticamente', 'text', 'maxlength="20" value="' . htmlspecialchars((string) ($turnoData['codigo'] ?? $codigoNuevo), ENT_QUOTES, 'UTF-8') . '"' . ($turnoData ? ' required' : ' readonly tabindex="-1"')); ?>
                    <?= renderInput('Nombre', 'nombre', 'clock-3', 'Ej. Turno mañana', 'text', 'maxlength="100" value="' . htmlspecialchars((string) ($turnoData['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') . '" required'); ?>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estado</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                            <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="shield-check" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center">
                                <select name="estado" class="historia-select2 w-full bg-transparent outline-none">
                                    <?php foreach (($estadosTurno ?? []) as $estado): ?>
                                        <?php $valorEstado = (int) $estado['valor']; ?>
                                        <option value="<?= $valorEstado ?>" <?= $estadoTurno === $valorEstado ? 'selected' : '' ?>><?= htmlspecialchars((string) $estado['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="historia-grid three">
                    <?= renderInput('Hora de inicio', 'hora_inicio', 'clock-3', '', 'time', 'value="' . htmlspecialchars(substr((string) ($turnoData['hora_inicio'] ?? '08:00'), 0, 5), ENT_QUOTES, 'UTF-8') . '" required'); ?>
                    <?= renderInput('Hora de fin', 'hora_fin', 'clock-4', '', 'time', 'value="' . htmlspecialchars(substr((string) ($turnoData['hora_fin'] ?? '12:00'), 0, 5), ENT_QUOTES, 'UTF-8') . '" required'); ?>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/turnospersonal" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i> Guardar Cambios</button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nuevo_turnopersonal.js?v=<?= assetVersion('public/assets/js/nuevo_turnopersonal.js') ?>"></script>