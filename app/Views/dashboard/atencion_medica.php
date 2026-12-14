<?php

declare(strict_types=1);
require_once __DIR__.'/../components/form_components.php';

$escape = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$isReadOnly = !empty($isReadOnly);
?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/consulta_externa.css?v=<?= assetVersion('public/assets/css/consulta_externa.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/odontograma.css?v=<?= assetVersion('public/assets/css/odontograma.css') ?>">

<div class="paciente-wrapper consulta-externa-wrapper" id="atencion-medica-module">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="stethoscope" aria-hidden="true"></i>
            <div>
                <h2>Atención Médica</h2>
                <p>Registro del expediente de atención médica</p>
            </div>
        </div>
        <a href="/Clinica_Saas/consulta-externa" class="perfil-page-banner__back">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
            Volver Atrás
        </a>
    </div>

    <?php
    $pacienteNombre = trim(($atencion['pac_nombres'] ?? '') . ' ' . ($atencion['pac_paterno'] ?? '') . ' ' . ($atencion['pac_materno'] ?? ''));
    if ($pacienteNombre === '') {
        $pacienteNombre = 'PACIENTE SIN REGISTRO';
    }

    $hc = !empty($atencion['historia_clinica']) ? (string)$atencion['historia_clinica'] : (!empty($atencion['pac_doc']) ? (string)$atencion['pac_doc'] : '—');
    $edad = !empty($atencion['pac_edad']) ? (string)$atencion['pac_edad'] : '—';

    $sexoRaw = strtoupper(trim((string)($atencion['pac_sexo'] ?? 'M')));
    $sexoTexto = ($sexoRaw === 'F' || $sexoRaw === 'FEMENINO') ? 'Femenino' : 'Masculino';

    $fechaHoraRaw = $atencion['fecha_ingreso'] ?? '';
    if (empty($fechaHoraRaw) && !empty($atencion['fecha_cita'])) {
        $fechaHoraRaw = $atencion['fecha_cita'] . ' ' . (!empty($atencion['hora_cita']) ? $atencion['hora_cita'] : date('H:i:s'));
    }
    $fechaHoraFormateada = date('d/m/Y H:i');
    if (!empty($fechaHoraRaw)) {
        try {
            $dt = new DateTimeImmutable($fechaHoraRaw);
            $fechaHoraFormateada = $dt->format('d/m/Y H:i');
        } catch (Throwable) {
            $fechaHoraFormateada = (string)$fechaHoraRaw;
        }
    }

    $especialidad = !empty($atencion['especialidad_nombre']) ? (string)$atencion['especialidad_nombre'] : 'Medicina General';
    $consultorio = !empty($atencion['consultorio_nombre']) ? (string)$atencion['consultorio_nombre'] : 'C-01';
    if (strcasecmp($consultorio, $especialidad) === 0) {
        $consultorio = $consultorio;
    }

    $financiadorRaw = (string)($atencion['financiador_nombre'] ?? 'Particular');
    $financiadorShort = $financiadorRaw;
    if (stripos($financiadorRaw, 'integral de salud') !== false || stripos($financiadorRaw, 'sis') !== false) {
        $financiadorShort = 'SIS';
    } elseif (stripos($financiadorRaw, 'essalud') !== false) {
        $financiadorShort = 'ESSALUD';
    } elseif (stripos($financiadorRaw, 'particular') !== false) {
        $financiadorShort = 'PARTICULAR';
    } elseif (stripos($financiadorRaw, 'rimac') !== false || stripos($financiadorRaw, 'rímac') !== false) {
        $financiadorShort = 'RÍMAC';
    } elseif (stripos($financiadorRaw, 'pacifico') !== false || stripos($financiadorRaw, 'pacífico') !== false) {
        $financiadorShort = 'PACÍFICO';
    }

    $numeroAtencion = trim((string)($atencion['numero_atencion'] ?? ''));
    if (empty($numeroAtencion)) {
        $numeroAtencion = 'AT-' . str_pad((string)($atencion['id_atencion'] ?? 8), 6, '0', STR_PAD_LEFT);
    } elseif (!str_starts_with($numeroAtencion, 'AT-') && is_numeric($numeroAtencion)) {
        $numeroAtencion = 'AT-' . str_pad($numeroAtencion, 6, '0', STR_PAD_LEFT);
    }

    $medicoNombre = trim(($atencion['med_nombres'] ?? '') . ' ' . ($atencion['med_paterno'] ?? ''));
    $medicoTratante = !empty($medicoNombre)
        ? ((stripos($medicoNombre, 'Dr') === 0 ? '' : 'Dr. ') . $medicoNombre)
        : (!empty($atencion['profesional_nombre']) ? $atencion['profesional_nombre'] : 'Dr. Carlos Mendoza');

    $st = $atencion['atencion_estado'] ?? 'EN_ATENCION';
    if ($st === 'FINALIZADA') {
        $statusClass = 'ce-status-atendido';
        $statusText = 'Atendido';
    } elseif ($st === 'EN_ESPERA' || $st === 'PENDIENTE') {
        $statusClass = 'ce-status-espera';
        $statusText = 'Pendiente';
    } else {
        $statusClass = 'ce-status-en-atencion';
        $statusText = 'En atención';
    }

    $pacFoto = trim((string)($atencion['pac_foto'] ?? ''));
    $fotoUrl = '';
    if ($pacFoto !== '') {
        if (str_starts_with($pacFoto, 'public/')) {
            $fotoUrl = '/Clinica_Saas/' . $pacFoto;
        } elseif (str_starts_with($pacFoto, 'uploads/')) {
            $fotoUrl = '/Clinica_Saas/public/' . $pacFoto;
        } elseif (str_starts_with($pacFoto, '/Clinica_Saas/')) {
            $fotoUrl = $pacFoto;
        } else {
            $fotoUrl = '/Clinica_Saas/public/uploads/pacientes/' . $pacFoto;
        }
    }
    $isFemenino = ($sexoTexto === 'Femenino');
    ?>
    <div class="ce-patient-card transition-colors">
        <div class="ce-patient-left">
            <div class="ce-patient-avatar">
                <?php if (!empty($fotoUrl)): ?>
                    <img src="<?= $escape($fotoUrl) ?>"
                        alt="<?= $escape($pacienteNombre) ?>"
                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($pacienteNombre) ?>&background=dbeafe&color=1d4ed8&bold=true&size=128';">
                <?php else: ?>
                    <svg viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="36" cy="36" r="36" fill="#DBEAFE" />
                        <mask id="avatar-patient-mask" maskUnits="userSpaceOnUse" x="0" y="0" width="72" height="72">
                            <circle cx="36" cy="36" r="36" fill="#FFFFFF" />
                        </mask>
                        <g mask="url(#avatar-patient-mask)">
                            <ellipse cx="36" cy="36" rx="14" ry="15" fill="#F8D7BE" />
                            <path d="M22 30C22 23 27 18 36 18C45 18 50 23 50 30C50 32 48 35 46 35C44 35 44 32 42 31C39 29.5 33 29.5 30 31C28 32 28 35 26 35C24 35 22 32 22 30Z" fill="#1E293B" />
                            <path d="M12 72C12 55 22 50 36 50C50 50 60 55 60 72" fill="#2563EB" />
                            <path d="M31 50C31 53 33 55 36 55C39 55 41 53 41 50" fill="#F8D7BE" />
                        </g>
                    </svg>
                <?php endif; ?>
            </div>

            <div class="ce-patient-info">
                <div class="ce-patient-header-row">
                    <h2 class="ce-patient-name"><?= $escape($pacienteNombre) ?></h2>
                    <div class="ce-patient-header-actions">
                        <span class="ce-status-badge <?= $statusClass ?>">
                            <span class="ce-status-dot"></span>
                            <?= $statusText ?>
                        </span>
                        <?php if ($isReadOnly): ?>
                            <span class="ce-readonly-badge">
                                <i data-lucide="eye" style="width: 13px; height: 13px;"></i> Lectura
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="ce-patient-subline">
                    <div class="ce-demographic-item">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <line x1="2" y1="10" x2="22" y2="10" />
                            <circle cx="6" cy="15" r="1" />
                        </svg>
                        <span>HC: <strong><?= $escape($hc) ?></strong></span>
                    </div>
                    <span class="ce-pipe">|</span>
                    <div class="ce-demographic-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span><?= $escape($edad) ?> <?= is_numeric($edad) ? 'años' : '' ?></span>
                    </div>
                    <span class="ce-pipe">|</span>
                    <div class="ce-demographic-item">
                        <?php if ($isFemenino): ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="5" />
                                <path d="M12 13v8M9 17h6" />
                            </svg>
                        <?php else: ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="10" cy="14" r="5" />
                                <path d="M13.5 10.5 20 4M15 4h5v5" />
                            </svg>
                        <?php endif; ?>
                        <span><?= $escape($sexoTexto) ?></span>
                    </div>
                </div>

                <div class="ce-metadata-box dark:border-slate-700/80 transition-colors">
                    <div class="ce-meta-col">
                        <div class="ce-meta-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </div>
                        <div class="ce-meta-texts">
                            <span class="ce-meta-label">Fecha y hora</span>
                            <span class="ce-meta-val"><?= $escape($fechaHoraFormateada) ?></span>
                        </div>
                    </div>

                    <div class="ce-meta-col-divider dark:bg-slate-700/80"></div>
                    <div class="ce-meta-col">
                        <div class="ce-meta-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3" />
                                <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4" />
                                <circle cx="20" cy="10" r="2" />
                            </svg>
                        </div>
                        <div class="ce-meta-texts">
                            <span class="ce-meta-label">Servicio</span>
                            <span class="ce-meta-val"><?= $escape($especialidad) ?></span>
                        </div>
                    </div>

                    <div class="ce-meta-col-divider dark:bg-slate-700/80"></div>
                    <div class="ce-meta-col">
                        <div class="ce-meta-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18" />
                                <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16" />
                                <path d="M9 21v-4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v4" />
                                <circle cx="10" cy="9" r="1" />
                            </svg>
                        </div>
                        <div class="ce-meta-texts">
                            <span class="ce-meta-label">Consultorio</span>
                            <span class="ce-meta-val"><?= $escape($consultorio) ?></span>
                        </div>
                    </div>

                    <div class="ce-meta-col-divider dark:bg-slate-700/80"></div>
                    <div class="ce-meta-col">
                        <div class="ce-meta-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="7" r="4" />
                                <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" />
                                <path d="M9 3h6" />
                            </svg>
                        </div>
                        <div class="ce-meta-texts">
                            <span class="ce-meta-label">Médico tratante</span>
                            <span class="ce-meta-val"><?= $escape($medicoTratante) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ce-divider dark:bg-slate-700/80"></div>
        <div class="ce-account-box">
            <span class="ce-account-label">N.° Atención</span>
            <span class="ce-account-number"><?= $escape($numeroAtencion) ?></span>
            <div class="ce-financer-group">
                <span class="ce-financer-pill"><?= $escape($financiadorShort) ?></span>
                <div class="ce-financer-info">
                    <span class="ce-financer-sublabel">Financiador</span>
                    <span class="ce-financer-name"><?= $escape($financiadorShort) ?></span>
                </div>
            </div>
        </div>
    </div>

    <section class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden transition-colors">
        <div class="ce-tabs-container">
            <div class="ce-tabs-scroll-wrapper">
                <nav class="ce-tabs-nav flex w-full" aria-label="Tabs" id="estacion-tabs">
                    <button type="button" data-tab="tab-historial" class="tab-btn flex-1 justify-center">
                        <i data-lucide="history"></i>
                        <span>Historial de atenciones</span>
                    </button>
                    <button type="button" data-tab="tab-triaje" class="tab-btn active flex-1 justify-center">
                        <i data-lucide="activity"></i>
                        <span>1. Triaje</span>
                    </button>
                    <button type="button" data-tab="tab-anamnesis" class="tab-btn flex-1 justify-center">
                        <i data-lucide="clipboard-list"></i>
                        <span>2. Anamnesis</span>
                    </button>
                    <button type="button" data-tab="tab-diagnosticos" class="tab-btn flex-1 justify-center">
                        <i data-lucide="file-check"></i>
                        <span>3. Diagnósticos CIE-10</span>
                    </button>
                    <button type="button" data-tab="tab-receta" class="tab-btn flex-1 justify-center">
                        <i data-lucide="pill"></i>
                        <span>4. Plan terapéutico</span>
                    </button>
                    <button type="button" data-tab="tab-procedimientos" class="tab-btn flex-1 justify-center">
                        <i data-lucide="microscope"></i>
                        <span>5. Procedimientos</span>
                    </button>
                    <button type="button" data-tab="tab-interconsulta" class="tab-btn flex-1 justify-center">
                        <i data-lucide="git-merge"></i>
                        <span>6. Interconsulta</span>
                    </button>
                    <?php if (isset($isOdontologo) && $isOdontologo): ?>
                        <button type="button" data-tab="tab-odontograma" class="tab-btn flex-1 justify-center">
                            <i data-lucide="smile"></i>
                            <span>7. Odontograma</span>
                        </button>
                        <button type="button" data-tab="tab-ortodoncia" class="tab-btn flex-1 justify-center">
                            <i data-lucide="scissors"></i>
                            <span>8. Ortodoncia</span>
                        </button>
                    <?php endif; ?>
                    <?php if (isset($isSaludMental) && $isSaludMental): ?>
                        <button type="button" data-tab="tab-examen-mental" class="tab-btn flex-1 justify-center">
                            <i data-lucide="brain"></i>
                            <span>7. Examen Mental</span>
                        </button>
                        <button type="button" data-tab="tab-psicometria" class="tab-btn flex-1 justify-center">
                            <i data-lucide="clipboard-list"></i>
                            <span>8. Psicométricas</span>
                        </button>
                    <?php endif; ?>
                    <?php if (isset($isGinecologo) && $isGinecologo): ?>
                        <button type="button" data-tab="tab-ginecologia" class="tab-btn flex-1 justify-center">
                            <i data-lucide="baby"></i>
                            <span>7. Gineco-Obstetricia</span>
                        </button>
                    <?php endif; ?>
                    <?php if (isset($isPediatra) && $isPediatra): ?>
                        <button type="button" data-tab="tab-pediatria" class="tab-btn flex-1 justify-center">
                            <i data-lucide="smile"></i>
                            <span>7. Pediatría</span>
                        </button>
                    <?php endif; ?>
                </nav>
            </div>
        </div>

        <div class="px-6 pb-6 pt-2 md:px-8 md:pb-8 md:pt-2 bg-white dark:bg-[#122442]">
            <div id="tab-historial" class="tab-pane hidden">
                <?php require __DIR__ . '/partials/historial_atenciones.php'; ?>
            </div>

            <div id="tab-triaje" class="tab-pane">
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Signos vitales</h4>
                    </div>
                    <div class="p-5 historia-fields">
                        <div class="historia-grid four">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Presión Sistólica (mmHg)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="gauge" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" id="sv-sistolica" value="<?= $escape((string)($signosVitales['presion_sistolica'] ?? '')) ?>" placeholder="Ej: 120" min="50" max="250" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Presión Diastólica (mmHg)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="gauge" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" id="sv-diastolica" value="<?= $escape((string)($signosVitales['presion_diastolica'] ?? '')) ?>" placeholder="Ej: 80" min="30" max="150" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Frecuencia Cardíaca (lpm)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="heart" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" id="sv-fc" value="<?= $escape((string)($signosVitales['frecuencia_cardiaca'] ?? '')) ?>" placeholder="Ej: 75" min="30" max="220" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Frecuencia Respiratoria (rpm)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="wind" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" id="sv-fr" value="<?= $escape((string)($signosVitales['frecuencia_respiratoria'] ?? '')) ?>" placeholder="Ej: 18" min="8" max="60" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                        </div>

                        <div class="historia-grid four">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Temperatura (°C)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="thermometer" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" step="0.1" id="sv-temperatura" value="<?= $escape((string)($signosVitales['temperatura'] ?? '')) ?>" placeholder="Ej: 36.5" min="30" max="45" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Saturación de Oxígeno SpO2 (%)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="activity" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" step="0.1" id="sv-sato2" value="<?= $escape((string)($signosVitales['saturacion_oxigeno'] ?? '')) ?>" placeholder="Ej: 98" min="50" max="100" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Glucosa Capilar (mg/dL)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="droplet" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" step="0.1" id="sv-glucosa" value="<?= $escape((string)($signosVitales['glucosa'] ?? '')) ?>" placeholder="Ej: 95" min="20" max="600" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Escala de dolor (0 a 10)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="gauge" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" step="1" id="sv-dolor" value="<?= $escape((string)($signosVitales['dolor_escala'] ?? '')) ?>" placeholder="Ej: 0" min="0" max="10" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Evaluación antropométrica</h4>
                    </div>
                    <div class="p-5 historia-fields">
                        <div class="historia-grid three items-end">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Peso (kg)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="scale" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" step="0.1" id="sv-peso" value="<?= $escape((string)($signosVitales['peso'] ?? '')) ?>" placeholder="Ej: 70.5" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Talla (cm)</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                        <i data-lucide="ruler" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="number" step="0.01" id="sv-talla" value="<?= $escape((string)($signosVitales['talla'] ?? '')) ?>" placeholder="Ej: 170" <?= $isReadOnly ? 'disabled' : '' ?> class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Índice de Masa Corporal (IMC)</label>
                                <div class="flex items-center justify-between border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-4 bg-slate-50/60" style="padding-left: 16px; padding-right: 16px;">
                                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Resultado:</span>
                                    <div class="flex items-center gap-2.5">
                                        <span id="sv-imc-valor" class="text-lg font-bold text-[#1e293b] dark:text-white">—</span>
                                        <span id="sv-imc-badge" class="px-2.5 py-0.5 rounded text-xs font-semibold bg-slate-200 text-slate-700 dark:bg-slate-700">Pendiente</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if (!empty($signosVitales['gestante'])): ?>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Evaluación obstétrica</h4></div>
                    <div class="p-5 historia-fields"><div class="historia-grid four">
                    <?= renderInput('¿Es gestante?','triaje-gestante','activity','','text','readonly value="'.$escape(['SI'=>'Sí','NO'=>'No','NO_DETERMINADO'=>'No determinado'][$signosVitales['gestante']]??'—').'"') ?>
                    <?php if ($signosVitales['gestante']==='SI'): ?>
                    <?= renderInput('Edad gestacional','triaje-edad-gestacional','calendar','','text','readonly value="'.$escape($signosVitales['gestacion_semanas'].' semanas y '.$signosVitales['gestacion_dias'].' días').'"') ?>
                    <?= renderInput('F. probable de parto','triaje-fpp','calendar','','text','readonly value="'.$escape(!empty($signosVitales['fecha_probable_parto'])?date('d/m/Y',strtotime($signosVitales['fecha_probable_parto'])):'—').'"') ?>
                    <?= renderInput('Fecha de evaluación','triaje-gestacion-fecha','calendar','','text','readonly value="'.$escape(!empty($signosVitales['gestacion_fecha_evaluacion'])?date('d/m/Y',strtotime($signosVitales['gestacion_fecha_evaluacion'])):'—').'"') ?>
                    <?php endif; ?></div></div>
                </div><?php endif; ?>
            </div>

            <div id="tab-anamnesis" class="tab-pane hidden">
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Enfermedad actual</h4>
                    </div>
                    <div class="p-5 historia-fields">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Tiempo de Enfermedad</label>
                            <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                    <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="w-full">
                                    <textarea id="cm-tiempo" rows="2" placeholder="Ej: 3 días, 2 semanas..." <?= $isReadOnly ? 'disabled' : '' ?> class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed"><?= $escape((string)($consultaMedica['tiempo_enfermedad'] ?? '')) ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="historia-grid two">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Motivo Principal de Consulta</label>
                                <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                        <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="w-full">
                                        <textarea id="cm-motivo" rows="3" placeholder="Describa el motivo por el cual acude el paciente..." <?= $isReadOnly ? 'disabled' : '' ?> class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed"><?= $escape((string)($consultaMedica['motivo_consulta'] ?? $atencion['cita_motivo'] ?? '')) ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Relato de la Enfermedad Actual</label>
                                <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                        <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="w-full">
                                        <textarea id="cm-relato" rows="3" placeholder="Inicio de síntomas, evolución, tratamientos previos recibidos..." <?= $isReadOnly ? 'disabled' : '' ?> class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed"><?= $escape((string)($consultaMedica['enfermedad_actual'] ?? '')) ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Evaluación clínica</h4>
                    </div>
                    <div class="p-5 historia-fields">
                        <div class="historia-grid two">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Antecedentes Relevantes (Patológicos, Quirúrgicos, Alergias)</label>
                                <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                        <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="w-full">
                                        <textarea id="cm-antecedentes" rows="3" placeholder="Alergias a medicamentos, diabetes, HTA, cirugías previas..." <?= $isReadOnly ? 'disabled' : '' ?> class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed"><?= $escape((string)($consultaMedica['antecedentes_relevantes'] ?? '')) ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Examen Físico (General y Regional)</label>
                                <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                        <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="w-full">
                                        <textarea id="cm-examen" rows="3" placeholder="Estado general, piel, cabeza y cuello, tórax, abdomen, neurológico..." <?= $isReadOnly ? 'disabled' : '' ?> class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed"><?= $escape((string)($consultaMedica['examen_fisico'] ?? '')) ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg p-5 mb-6">
                    <label for="cm-impresion" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Impresión clínica</label>
                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                        </span>
                        <div class="w-full">
                            <textarea id="cm-impresion" rows="3" placeholder="Impresión diagnóstica, hallazgos clínicos y posibles diagnósticos..." <?= $isReadOnly ? 'disabled' : '' ?> class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed"><?= $escape((string)($consultaMedica['impresion_clinica'] ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div id="tab-diagnosticos" class="tab-pane hidden">
                <?php if (!$isReadOnly): ?>
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Búsqueda de diagnóstico CIE-10</h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="w-full" style="display: flex; flex-wrap: nowrap; gap: 12px; align-items: flex-end;">
                                <div style="flex: 1; min-width: 0;" class="relative">
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Diagnóstico</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="search" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="diag-busqueda" class="w-full bg-transparent dark:text-slate-200 outline-none"></select>
                                        </div>
                                    </div>
                                </div>
                                <div style="flex: 0 0 18%; min-width: 0;" class="relative">
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors truncate w-full">Tipo de Diagnóstico</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="tag" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="diag-tipo" class="w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="" disabled selected>Seleccione...</option>
                                                <option value="PRESUNTIVO">Presuntivo</option>
                                                <option value="DEFINITIVO">Definitivo</option>
                                                <option value="REPETITIVO">Repetitivo</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div style="flex: 0 0 auto; display: flex; gap: 8px;">
                                    <button type="button" id="btn-agregar-diag" style="white-space: nowrap;" class="table-action-button py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" id="btn-eliminar-diag" style="white-space: nowrap;" class="table-action-button py-2.5 px-5 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h2 class="panel-title-custom paciente-panel-title">Diagnósticos de la atención</h2>
                    </div>
                    <div class="table-container ce-tabs-scroll-wrapper">
                        <table class="pacientes-table">
                            <thead>
                                <tr class="table-header-row">
                                    <th class="table-header-cell whitespace-nowrap" style="width: 50px;">#</th>
                                    <th class="table-header-cell whitespace-nowrap" style="width: 140px;">Código</th>
                                    <th class="table-header-cell whitespace-nowrap">Descripción</th>
                                    <th class="table-header-cell whitespace-nowrap" style="width: 160px;">Tipo</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-diag-body">
                                <tr>
                                    <td colspan="4" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No se han registrado diagnósticos.</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer-pagination">
                        <span class="pagination-info" id="diag-pagination-info">Mostrando 0 a 0 de 0</span>
                        <div class="pagination-controls">
                            <button type="button" class="btn-page btn-page-disabled" id="btn-diag-prev" disabled>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </button>
                            <div class="page-current" id="diag-page-current">1</div>
                            <button type="button" class="btn-page btn-page-disabled" id="btn-diag-next" disabled>
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
</div>
            </div>

            <div id="tab-receta" class="tab-pane hidden">
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Plan terapéutico</h4>
                    </div>
                    <div class="p-5 historia-fields">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Plan de trabajo y recomendaciones</label>
                            <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                    <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="w-full">
                                    <textarea id="cm-plan" rows="2" placeholder="Reposo, dieta, pautas de alarma o indicaciones higiénico-dietéticas..." <?= $isReadOnly ? 'disabled' : '' ?> class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed"><?= $escape((string)($consultaMedica['plan_trabajo'] ?? '')) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!$isReadOnly && !empty($canPrescribe)): ?>
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Prescripción de medicamentos</h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="historia-grid items-end" style="grid-template-columns: 1fr 150px;">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Medicamento</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="search" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="rec-med-select" class="w-full bg-transparent dark:text-slate-200 outline-none"></select>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Cantidad</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="hash" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <input type="number" id="rec-cant" placeholder="Ej: 10" min="1" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                    </div>
                                </div>
                            </div>
                            <div class="historia-grid three items-end">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Dosis</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="shield-check" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="rec-dosis" class="w-full bg-transparent dark:text-slate-200 outline-none"></select>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Frecuencia</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="repeat" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="rec-frec" class="w-full bg-transparent dark:text-slate-200 outline-none"></select>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Duración</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="calendar" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="rec-dur" class="w-full bg-transparent dark:text-slate-200 outline-none"></select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="historia-grid items-end">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Indicaciones</label>
                                    <div class="flex items-start gap-3">
                                        <div class="flex-1 flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="height: 88px;">
                                            <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors mt-[2px]" style="width: 24px; height: 24px;">
                                                <i data-lucide="info" class="w-[18px] h-[18px]"></i>
                                            </span>
                                            <textarea id="rec-ind" placeholder="Ej: Tomar después de las comidas" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none"></textarea>
                                        </div>
                                        <div class="flex flex-col gap-2 shrink-0">
                                            <button type="button" id="btn-agregar-med" class="py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                                <i data-lucide="plus" class="w-4 h-4"></i>
                                            </button>
                                            <button type="button" id="btn-eliminar-med" class="py-2.5 px-5 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="panel-title-custom paciente-panel-title">Medicamentos prescritos</h2>
                        <button type="button" data-ticket-kind="receta" id="btn-imprimir-receta" class="table-action-button btn-verde shrink-0 py-1.5 px-3 text-white text-sm font-semibold rounded-lg shadow-sm flex items-center justify-center gap-1.5" title="Imprimir receta guardada">
                            <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
                            Imprimir Receta
                        </button>
                    </div>
                    <div class="table-container ce-tabs-scroll-wrapper">
                        <table class="pacientes-table">
                            <thead>
                                <tr class="table-header-row">
                                    <th class="table-header-cell whitespace-nowrap" style="width: 50px;">#</th>
                                    <th class="table-header-cell whitespace-nowrap" style="width: 140px;">Código</th>
                                    <th class="table-header-cell whitespace-nowrap" style="width: 35%;">Medicamento</th>
                                    <th class="table-header-cell whitespace-nowrap" style="width: 100px; text-align: center;">Cantidad</th>
                                    <th class="table-header-cell whitespace-nowrap" style="width: 150px;">Dosis</th>
                                    <th class="table-header-cell whitespace-nowrap" style="width: 160px;">Frecuencia</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-rec-body">
                                <tr>
                                    <td colspan="6" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No se han prescrito medicamentos para esta atención aún.</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer-pagination">
                        <span class="pagination-info" id="rec-pagination-info">Mostrando 0 a 0 de 0</span>
                        <div class="pagination-controls">
                            <button type="button" class="btn-page btn-page-disabled" id="btn-rec-prev" disabled>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </button>
                            <div class="page-current" id="rec-page-current">1</div>
                            <button type="button" class="btn-page btn-page-disabled" id="btn-rec-next" disabled>
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
</div>
            </div>

            <div id="tab-procedimientos" class="tab-pane hidden">
                <div class="ce-tabs-scroll-wrapper ce-procedure-subtabs">
                    <nav id="procedimiento-subtabs" class="ce-tabs-nav" role="tablist" aria-label="Procedimientos e insumos">
                        <button type="button" id="subtab-procedimientos-btn" class="tab-btn active" role="tab" aria-selected="true" aria-controls="subtab-procedimientos" data-subtab="subtab-procedimientos">
                            <i data-lucide="microscope"></i>
                            <span>Procedimientos y exámenes</span>
                        </button>
                        <button type="button" id="subtab-insumos-btn" class="tab-btn" role="tab" aria-selected="false" aria-controls="subtab-insumos" data-subtab="subtab-insumos" tabindex="-1">
                            <i data-lucide="package"></i>
                            <span>Insumo médico</span>
                        </button>
                    </nav>
                </div>
                <div id="subtab-procedimientos" class="ce-procedure-panel" role="tabpanel" aria-labelledby="subtab-procedimientos-btn">
                    <?php if (!$isReadOnly): ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Procedimientos y exámenes</h4>
                            </div>
                            <div class="p-5 historia-fields">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                                    <div class="md:col-span-12 relative">
                                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Procedimiento</label>
                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                            <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                                <i data-lucide="search" class="w-[18px] h-[18px]"></i>
                                            </span>
                                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                                <select id="proc-select" class="w-full bg-transparent dark:text-slate-200 outline-none"></select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="historia-grid items-end">
                                    <div>
                                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observación</label>
                                        <div class="flex items-start gap-3">
                                            <div class="flex-1 flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="height: 88px;">
                                                <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors mt-[2px]" style="width: 24px; height: 24px;">
                                                    <i data-lucide="info" class="w-[18px] h-[18px]"></i>
                                                </span>
                                                <textarea id="proc-obs" placeholder="Ej: En ayunas, urgente..." class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none"></textarea>
                                            </div>
                                            <div class="flex flex-col gap-2 shrink-0">
                                                <button type="button" id="btn-agregar-proc" class="py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                                </button>
                                                <button type="button" id="btn-eliminar-proc" class="py-2.5 px-5 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                            <h2 class="panel-title-custom paciente-panel-title">Procedimientos realizados</h2>
                            <button type="button" data-ticket-kind="orden" id="btn-imprimir-procedimientos" class="table-action-button btn-verde shrink-0 py-1.5 px-3 text-white text-sm font-semibold rounded-lg shadow-sm flex items-center justify-center gap-1.5" title="Imprimir orden guardada">
                                <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
                                Imprimir Orden
                            </button>
                        </div>
                        <div class="table-container ce-tabs-scroll-wrapper">
                            <table class="pacientes-table">
                                <thead>
                                    <tr class="table-header-row">
                                        <th class="table-header-cell whitespace-nowrap" style="width: 50px;">#</th>
                                        <th class="table-header-cell whitespace-nowrap" style="width: 140px;">Código</th>
                                        <th class="table-header-cell whitespace-nowrap">Procedimiento</th>
                                        <th class="table-header-cell whitespace-nowrap">Observación</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-proc-body">
                                    <tr>
                                        <td colspan="4" class="empty-state-cell">
                                            <div class="empty-state-container">
                                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                                </svg>
                                                <span class="empty-state-text">No se han solicitado procedimientos adicionales.</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-footer-pagination">
                            <span class="pagination-info" id="proc-pagination-info">Mostrando 0 a 0 de 0</span>
                            <div class="pagination-controls">
                                <button type="button" class="btn-page btn-page-disabled" id="btn-proc-prev" disabled>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg> Anterior
                                </button>
                                <div class="page-current" id="proc-page-current">1</div>
                                <button type="button" class="btn-page btn-page-disabled" id="btn-proc-next" disabled>
                                    Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
</div>
                </div>
                <div id="subtab-insumos" class="ce-procedure-panel" role="tabpanel" aria-labelledby="subtab-insumos-btn" hidden>
                    <?php if (!$isReadOnly): ?>
                        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Insumo médico</h4>
                            </div>
                            <div class="p-5 historia-fields">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                                    <div class="md:col-span-12 relative">
                                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Insumo médico</label>
                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                            <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                                <i data-lucide="search" class="w-[18px] h-[18px]"></i>
                                            </span>
                                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                                <select id="insumo-select" class="w-full bg-transparent dark:text-slate-200 outline-none"></select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="historia-grid two">
                                    <div>
                                        <label for="insumo-cantidad" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Cantidad</label>
                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                            <i data-lucide="hash" class="w-[18px] h-[18px] text-[#647892]"></i>
                                            <input id="insumo-cantidad" type="number" min="0.01" max="9999999999.99" step="0.01" value="1" class="w-full bg-transparent outline-none border-0 focus:ring-0 ml-2 text-sm dark:text-slate-200">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="insumo-unidad" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Unidad / presentación</label>
                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                            <i data-lucide="package" class="w-[18px] h-[18px] text-[#647892]"></i>
                                            <input id="insumo-unidad" type="text" readonly placeholder="Según catálogo" class="w-full bg-transparent outline-none border-0 focus:ring-0 ml-2 text-sm dark:text-slate-200">
                                        </div>
                                    </div>
                                </div>
                                <div class="historia-grid items-end">
                                    <div>
                                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observación</label>
                                        <div class="flex items-start gap-3">
                                            <div class="flex-1 flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="height: 88px;">
                                                <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors mt-[2px]" style="width: 24px; height: 24px;">
                                                    <i data-lucide="info" class="w-[18px] h-[18px]"></i>
                                                </span>
                                                <textarea maxlength="500" id="insumo-obs" placeholder="Observación del insumo (opcional)..." class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none"></textarea>
                                            </div>
                                            <div class="flex flex-col gap-2 shrink-0">
                                                <button type="button" id="btn-agregar-insumo" title="Agregar o actualizar insumo" aria-label="Agregar o actualizar insumo" class="table-action-button py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                                </button>
                                                <button type="button" id="btn-eliminar-insumo" title="Eliminar insumo" aria-label="Eliminar insumo" class="py-2.5 px-5 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                            <h2 class="panel-title-custom paciente-panel-title">Insumos utilizados</h2>
                            <button type="button" data-ticket-kind="insumos" id="btn-imprimir-insumos" class="table-action-button btn-verde shrink-0 py-1.5 px-3 text-white text-sm font-semibold rounded-lg shadow-sm flex items-center justify-center gap-1.5" title="Imprimir insumos guardados">
                                <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
                                Imprimir Insumos
                            </button>
                        </div>
                        <div class="table-container ce-tabs-scroll-wrapper">
                            <table class="pacientes-table">
                                <thead>
                                    <tr class="table-header-row">
                                        <th class="table-header-cell whitespace-nowrap" style="width: 50px;">#</th>
                                        <th class="table-header-cell whitespace-nowrap" style="width: 140px;">Código</th>
                                        <th class="table-header-cell whitespace-nowrap">Insumo</th>
                                        <th class="table-header-cell whitespace-nowrap">Cantidad</th>
                                        <th class="table-header-cell whitespace-nowrap">Unidad / presentación</th>
                                        <th class="table-header-cell whitespace-nowrap">Observación</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-insumo-body">
                                    <tr>
                                        <td colspan="6" class="empty-state-cell">
                                            <div class="empty-state-container">
                                                <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                    <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                    <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                    <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                                </svg>
                                                <span class="empty-state-text">No se han registrado insumos.</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-footer-pagination">
                            <span class="pagination-info" id="insumo-pagination-info">Mostrando 0 a 0 de 0</span>
                            <div class="pagination-controls">
                                <button type="button" class="btn-page btn-page-disabled" id="btn-insumo-prev" disabled>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg> Anterior
                                </button>
                                <div class="page-current" id="insumo-page-current">1</div>
                                <button type="button" class="btn-page btn-page-disabled" id="btn-insumo-next" disabled>
                                    Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
</div>
                </div>
            </div>

            <div id="tab-interconsulta" class="tab-pane hidden">
                <div class="ce-tabs-scroll-wrapper ce-procedure-subtabs">
                    <nav id="interconsulta-subtabs" class="ce-tabs-nav" role="tablist" aria-label="Interconsulta y hospitalización">
                        <button type="button" id="subtab-interconsulta-btn" class="tab-btn active" role="tab" aria-selected="true" aria-controls="subtab-interconsulta" data-subtab="subtab-interconsulta"><i data-lucide="git-branch"></i><span>Interconsulta</span></button>
                        <button type="button" id="subtab-hospitalizacion-btn" class="tab-btn" role="tab" aria-selected="false" aria-controls="subtab-hospitalizacion" data-subtab="subtab-hospitalizacion" tabindex="-1"><i data-lucide="bed-double"></i><span>Hospitalización</span></button>
                    </nav>
                </div>
                <div id="subtab-interconsulta" class="ce-procedure-panel" role="tabpanel" aria-labelledby="subtab-interconsulta-btn">
                <?php if (!$isReadOnly): ?>
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Solicitud de interconsulta</h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="historia-grid two">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Médico quien solicita</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="user" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <input type="text" id="ic-medico-solicitante" value="<?= $escape($medicoTratante) ?>" readonly class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors cursor-not-allowed opacity-80">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Servicio de donde viene</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="building" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <input type="text" id="ic-servicio-solicitante" value="<?= $escape($especialidad) ?>" readonly class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors cursor-not-allowed opacity-80">
                                    </div>
                                </div>
                            </div>
                            <div class="historia-grid two">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Servicio a donde se deriva</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="stethoscope" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="ic-especialidad" class="w-full bg-transparent dark:text-slate-200 outline-none">
                                                <option value="" disabled selected>Seleccione una especialidad...</option>
                                                <?php foreach ($especialidadesList ?? [] as $esp): ?>
                                                    <option value="<?= htmlspecialchars((string)$esp['id_especialidad']) ?>"><?= htmlspecialchars((string)$esp['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Prioridad</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="alert-circle" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select id="ic-prioridad" class="w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <?php foreach ($prioridadesAtencion ?? [] as $prio): ?>
                                                    <option value="<?= htmlspecialchars((string)$prio['id_prioridad']) ?>"><?= htmlspecialchars((string)$prio['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="historia-grid">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Motivo de Interconsulta</label>
                                    <div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="height: 68px;">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors mt-[2px]" style="width: 24px; height: 24px;">
                                            <i data-lucide="help-circle" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <textarea id="ic-motivo" placeholder="Ej: Evaluación pre-quirúrgica, Descartar patología..." class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="historia-grid items-end">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Resumen Clínico</label>
                                    <div class="flex items-start gap-3">
                                        <div class="flex-1 flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="height: 88px;">
                                            <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors mt-[2px]" style="width: 24px; height: 24px;">
                                                <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                            </span>
                                            <textarea id="ic-resumen" placeholder="Breve resumen del caso para el especialista..." class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none"></textarea>
                                        </div>
                                        <div class="flex flex-col gap-2 shrink-0">
                                            <button type="button" id="btn-agregar-ic" class="py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                                <i data-lucide="plus" class="w-4 h-4"></i>
                                            </button>
                                            <button type="button" id="btn-eliminar-ic" class="py-2.5 px-5 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="panel-title-custom paciente-panel-title">Interconsultas solicitadas</h2>
                        <button type="button" data-ticket-kind="interconsulta" id="btn-imprimir-interconsulta" class="table-action-button btn-verde shrink-0 py-1.5 px-3 text-white text-sm font-semibold rounded-lg shadow-sm flex items-center justify-center gap-1.5" title="Imprimir interconsultas guardadas">
                            <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i> Imprimir Interconsulta
                        </button>
                    </div>
                    <div class="table-container ce-tabs-scroll-wrapper">
                        <table class="pacientes-table">
                            <thead>
                                <tr class="table-header-row">
                                    <th class="table-header-cell whitespace-nowrap" style="width: 50px;">#</th>
                                    <th class="table-header-cell whitespace-nowrap">Especialidad</th>
                                    <th class="table-header-cell whitespace-nowrap">Motivo</th>
                                    <th class="table-header-cell whitespace-nowrap text-center" style="width: 120px;">Prioridad</th>
                                </tr>
                            </thead>
                            <tbody id="ic-table-body">
                                <tr>
                                    <td colspan="4" class="empty-state-cell">
                                        <div class="empty-state-container">
                                            <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg>
                                            <span class="empty-state-text">No se han solicitado interconsultas.</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer-pagination">
                        <span class="pagination-info" id="ic-pagination-info">Mostrando 0 a 0 de 0</span>
                        <div class="pagination-controls">
                            <button type="button" class="btn-page btn-page-disabled" id="btn-ic-prev" disabled>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg> Anterior
                            </button>
                            <div class="page-current" id="ic-page-current">1</div>
                            <button type="button" class="btn-page btn-page-disabled" id="btn-ic-next" disabled>
                                Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
</div>
                </div>
                <?php require __DIR__.'/atencion_hospitalizacion.php'; ?>
            </div>

            <?php if (isset($isOdontologo) && $isOdontologo): ?>
                <div id="tab-odontograma" class="tab-pane hidden">
                    <div class="w-full">
                        <div class="w-full overflow-x-auto pb-8">
                            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden w-full max-w-[1000px] mx-auto mb-6">
                                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Anamnesis Odontológica</h4>
                                </div>
                                <div class="p-5">
                                    <div class="grid grid-cols-1 gap-4 mb-5">
                                        <label class="flex items-center justify-between p-3 rounded-lg border border-[#d7e0eb] dark:border-slate-700 bg-white dark:bg-[#0f172a] cursor-pointer hover:border-blue-400 transition-colors">
                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Alergia a Anestésicos</span>
                                            <input data-clinical-field="alergia_anestesicos" type="checkbox" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                                        </label>
                                        <label class="flex items-center justify-between p-3 rounded-lg border border-[#d7e0eb] dark:border-slate-700 bg-white dark:bg-[#0f172a] cursor-pointer hover:border-blue-400 transition-colors">
                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Trastornos de Coagulación</span>
                                            <input data-clinical-field="trastorno_coagulacion" type="checkbox" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                                        </label>
                                        <label class="flex items-center justify-between p-3 rounded-lg border border-[#d7e0eb] dark:border-slate-700 bg-white dark:bg-[#0f172a] cursor-pointer hover:border-blue-400 transition-colors">
                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Enfermedad Cardiovascular</span>
                                            <input data-clinical-field="enfermedad_cardiovascular" type="checkbox" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                                        </label>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Otras observaciones médicas</label>
                                        <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                            <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                                <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                            </span>
                                            <div class="w-full">
                                                <textarea data-clinical-field="observaciones_medicas" rows="3" placeholder="Ej. Paciente con marcapasos, diabetes no controlada..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[60px]"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden w-full max-w-[1000px] mx-auto mb-6">
                                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4 flex justify-between items-center">
                                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Odontograma Interactivo</h4>
                                    <div class="flex gap-3 items-center">
                                        <span class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Patología</span>
                                        <span class="badge badge-masculino" style="text-[13.5px] font-semibold;">Tratamiento Previo</span>
                                    </div>
                                </div>
                                <div class="p-6 overflow-x-auto flex justify-center">
                                    <div id="odontograma-container" class="odontograma-wrapper flex flex-col items-center"></div>
                                </div>
                            </div>

                            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden w-full max-w-[1000px] mx-auto mb-6">
                                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                                    <h4 class="panel-title-custom paciente-panel-title">Resumen de Hallazgos Clínicos</h4>
                                </div>
                                <div class="table-container ce-tabs-scroll-wrapper">
                                    <table class="pacientes-table">
                                        <thead>
                                            <tr class="table-header-row">
                                                <th class="table-header-cell whitespace-nowrap" style="width: 50px;">#</th>
                                                <th class="table-header-cell whitespace-nowrap" style="width: 80px;">Pieza</th>
                                                <th class="table-header-cell whitespace-nowrap" style="width: 140px;">Nivel</th>
                                                <th class="table-header-cell whitespace-nowrap">Patología</th>
                                            </tr>
                                        </thead>
                                        <tbody id="odontograma-resumen-body">
                                            <tr>
                                                <td colspan="4" class="empty-state-cell">
                                                    <div class="empty-state-container">
                                                        <svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                            <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                            <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                            <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                                        </svg>
                                                        <span class="empty-state-text">No hay hallazgos registrados.</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-footer-pagination">
                                    <span class="pagination-info" id="odon-pagination-info">Mostrando 0 a 0 de 0 entradas</span>
                                    <div class="pagination-controls">
                                        <button type="button" class="btn-page btn-page-disabled" id="btn-odon-prev" disabled>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m15 18-6-6 6-6" />
                                            </svg> Anterior
                                        </button>
                                        <div class="page-current" id="odon-page-current">1</div>
                                        <button type="button" class="btn-page btn-page-disabled" id="btn-odon-next" disabled>
                                            Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m9 18 6-6-6-6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
</div>

                            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden w-full max-w-[1000px] mx-auto mb-6">
                                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                                    <h4 class="panel-title-custom paciente-panel-title">Índices Epidemiológicos Automáticos</h4>
                                </div>
                                <div class="p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 shadow-sm">
                                            <h6 class="text-[11px] font-bold text-blue-800 uppercase mb-2">CPO-D (Dentición Permanente)</h6>
                                            <div class="flex justify-between items-center bg-white rounded p-2 border border-blue-100">
                                                <div class="text-center">
                                                    <div class="text-[10px] text-slate-500 font-bold">Cariados</div>
                                                    <div class="text-lg font-bold text-red-600" id="cpo-c">0</div>
                                                </div>
                                                <div class="text-center">
                                                    <div class="text-[10px] text-slate-500 font-bold">Perdidos</div>
                                                    <div class="text-lg font-bold text-slate-700 dark:text-slate-200" id="cpo-p">0</div>
                                                </div>
                                                <div class="text-center">
                                                    <div class="text-[10px] text-slate-500 font-bold">Obturados</div>
                                                    <div class="text-lg font-bold text-blue-600" id="cpo-o">0</div>
                                                </div>
                                                <div class="text-center border-l border-blue-100 pl-2">
                                                    <div class="text-[10px] text-blue-800 font-bold">TOTAL</div>
                                                    <div class="text-xl font-black text-blue-900" id="cpo-total">0</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 shadow-sm">
                                            <h6 class="text-[11px] font-bold text-green-800 uppercase mb-2">ceo-d (Dentición Decidua)</h6>
                                            <div class="flex justify-between items-center bg-white rounded p-2 border border-green-100">
                                                <div class="text-center">
                                                    <div class="text-[10px] text-slate-500 font-bold">Cariados</div>
                                                    <div class="text-lg font-bold text-red-600" id="ceo-c">0</div>
                                                </div>
                                                <div class="text-center">
                                                    <div class="text-[10px] text-slate-500 font-bold">Extr/Ind.</div>
                                                    <div class="text-lg font-bold text-slate-700 dark:text-slate-200" id="ceo-e">0</div>
                                                </div>
                                                <div class="text-center">
                                                    <div class="text-[10px] text-slate-500 font-bold">Obturados</div>
                                                    <div class="text-lg font-bold text-blue-600" id="ceo-o">0</div>
                                                </div>
                                                <div class="text-center border-l border-green-100 pl-2">
                                                    <div class="text-[10px] text-green-800 font-bold">TOTAL</div>
                                                    <div class="text-xl font-black text-green-900" id="ceo-total">0</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="tab-ortodoncia" class="tab-pane hidden">
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Seguimiento de Ortodoncia</h4>
                        </div>
                        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="border border-slate-200 dark:border-slate-700 rounded-lg p-4">
                                <h5 class="text-sm font-bold text-slate-700 mb-3">Registro Fotográfico</h5>
                                <div class="bg-slate-50 border-2 border-dashed border-blue-300 rounded-lg p-6 flex flex-col items-center justify-center cursor-pointer hover:bg-blue-50 transition relative overflow-hidden group" id="orto-dropzone">
                                    <input type="file" id="orto-file-input" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" title="Seleccionar imágenes">
                                    <i data-lucide="image-plus" class="w-8 h-8 text-blue-500 mb-2 group-hover:scale-110 transition-transform"></i>
                                    <span class="text-sm text-slate-600 font-medium text-center">Haz clic o arrastra fotos aquí</span>
                                    <span class="text-xs text-slate-400 mt-1">JPG, PNG (Máx. 5MB)</span>
                                </div>
                                <div id="orto-preview-container" class="grid grid-cols-3 gap-3 empty:hidden" style="margin-top: 24px;"></div>
                            </div>
                            <div class="border border-slate-200 dark:border-slate-700 rounded-lg p-4">
                                <h5 class="text-sm font-bold text-slate-700 mb-3">Evolución de Cita</h5>
                                <textarea data-clinical-field="observaciones" placeholder="Ej. Cambio de arcos NiTi 0.14 superior, uso de elásticos clase II..." class="w-full h-32 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($isSaludMental) && $isSaludMental): ?>
                <div id="tab-examen-mental" class="tab-pane hidden">
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Examen Mental</h4>
                        </div>
                        <div class="p-5">
                            <div class="historia-grid two">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Aspecto y Actitud</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="user" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="aspecto_actitud" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="">Sin evaluar</option>
                                                <option value="Colaborador">Colaborador, Adecuado</option>
                                                <option value="Hostil">Hostil / A la defensiva</option>
                                                <option value="Indiferente">Indiferente / Aislado</option>
                                                <option value="Inquieto">Inquieto / Agitado</option>
                                                <option value="Otro">Otro (Especificar)</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observaciones</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="aspecto_actitud_observaciones" rows="2" placeholder="Detalles de vestimenta, higiene..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Conciencia y Orientación</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="compass" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="conciencia_orientacion" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="">Sin evaluar</option>
                                                <option value="Lucido">Lúcido, Orientado en T/E/P</option>
                                                <option value="Desorientado">Desorientado Parcialmente</option>
                                                <option value="Obnubilado">Obnubilado / Confuso</option>
                                                <option value="Estupor">Estupor / Somnoliento</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observaciones</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="conciencia_orientacion_observaciones" rows="2" placeholder="Nivel de vigilancia, orientación..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Pensamiento y Lenguaje</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="message-square" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="pensamiento_lenguaje" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="">Sin evaluar</option>
                                                <option value="Normal">Curso y Contenido Normal</option>
                                                <option value="Bradipsiquia">Bradipsiquia / Pensamiento lento</option>
                                                <option value="Taquipsiquia">Fuga de ideas / Taquipsiquia</option>
                                                <option value="Delirios">Ideas delirantes u obsesivas</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observaciones</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="pensamiento_lenguaje_observaciones" rows="2" placeholder="Tono, velocidad del habla, delirios..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Sensopercepción</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="eye" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="sensopercepcion" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="">Sin evaluar</option>
                                                <option value="SinAlteraciones">Sin alteraciones sensoperceptivas</option>
                                                <option value="AlucinacionesAuditivas">Alucinaciones Auditivas</option>
                                                <option value="AlucinacionesVisuales">Alucinaciones Visuales</option>
                                                <option value="Ilusiones">Ilusiones / Despersonalización</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observaciones</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="sensopercepcion_observaciones" rows="2" placeholder="Describir alteraciones si las hay..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Afectividad y Ánimo</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="heart" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="afectividad_animo" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="">Sin evaluar</option>
                                                <option value="Eutimico">Eutímico (Normal)</option>
                                                <option value="Deprimido">Deprimido / Triste</option>
                                                <option value="Ansioso">Ansioso / Angustiado</option>
                                                <option value="Euforico">Eufórico / Expansivo</option>
                                                <option value="Aplanado">Aplanamiento afectivo</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observaciones</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="afectividad_animo_observaciones" rows="2" placeholder="Congruencia ideo-afectiva..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Juicio y Conciencia de Enfermedad</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="scale" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="juicio_conciencia" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="">Sin evaluar</option>
                                                <option value="Conservado">Juicio conservado, con insight</option>
                                                <option value="Debilitado">Juicio debilitado, insight parcial</option>
                                                <option value="Nulo">Juicio alterado, sin conciencia de enfermedad</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observaciones</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="juicio_conciencia_observaciones" rows="2" placeholder="Capacidad de abstracción..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="tab-psicometria" class="tab-pane hidden">
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Pruebas Psicométricas</h4>
                        </div>
                        <div class="p-5">
                            <div class="historia-grid two">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Instrumento / Prueba Administrada</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="clipboard-list" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="instrumento" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="" disabled selected>Seleccione...</option>
                                                <option value="Beck Depresion">Inventario de Depresión de Beck (BDI)</option>
                                                <option value="Beck Ansiedad">Inventario de Ansiedad de Beck (BAI)</option>
                                                <option value="MMPI-2">Cuestionario de Personalidad MMPI-2</option>
                                                <option value="WAIS-IV">Escala de Inteligencia WAIS-IV</option>
                                                <option value="WISC-V">Escala de Inteligencia WISC-V</option>
                                                <option value="Bender">Test Gestáltico Visomotor de Bender</option>
                                                <option value="Rorschach">Test de Rorschach</option>
                                                <option value="Figura Humana">Dibujo de la Figura Humana (Machover / HTP)</option>
                                                <option value="Mini-Mental">Examen Cognitivo Mini-Mental (MMSE)</option>
                                                <option value="Millon">Inventario Clínico de Millon (MCMI)</option>
                                                <option value="Otro">Otra prueba psicométrica</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Motivo de Aplicación</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="motivo" rows="2" placeholder="Motivo de evaluación y otros detalles..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Actitud durante la evaluación</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="user-check" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="actitud" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="" disabled selected>Seleccione...</option>
                                                <option value="Colaborador">Colaborador y concentrado</option>
                                                <option value="Ansioso">Ansioso / Inquieto</option>
                                                <option value="Resistente">Resistente / Defensivo</option>
                                                <option value="Apatico">Apático / Desmotivado</option>
                                                <option value="Impulsivo">Impulsivo / Poco reflexivo</option>
                                                <option value="Otro">Otro (Especificar en observaciones)</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Observaciones Conductuales</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="observaciones_conductuales" rows="2" placeholder="Observaciones durante el desarrollo..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Validez de la prueba</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="check-circle" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="validez" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="" disabled selected>Seleccione...</option>
                                                <option value="Valida">Válida y Confiable (Representativa)</option>
                                                <option value="Dudosa">Validez Dudosa (Fatiga, simulación...)</option>
                                                <option value="Invalida">Inválida (No se puede interpretar)</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Resultados Cuantitativos</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="resultados_cuantitativos" rows="2" placeholder="Puntuaciones directas, escalas, percentiles..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Impacto Diagnóstico</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 mb-3">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">
                                            <i data-lucide="bar-chart-2" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select data-clinical-field="impacto_diagnostico" class="mental-select2 w-full bg-transparent dark:text-slate-200 outline-none text-sm text-[#243b5e]">
                                                <option value="" disabled selected>Seleccione...</option>
                                                <option value="Confirma">Confirma impresión clínica / Diagnóstico</option>
                                                <option value="Modifica">Modifica impresión clínica</option>
                                                <option value="NoConcluyente">Resultados no concluyentes</option>
                                                <option value="Complementaria">Requiere evaluación complementaria</option>
                                            </select>
                                            <span class="text-[#647892] pointer-events-none absolute right-[4px]">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Interpretación y Conclusiones</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                            <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="w-full">
                                            <textarea data-clinical-field="interpretacion" rows="2" placeholder="Interpretación cualitativa y conclusiones finales..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($isGinecologo) && $isGinecologo): ?>
                <div id="tab-ginecologia" class="tab-pane hidden">
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Antecedentes Gineco-Obstétricos</h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="historia-grid three">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">F.U.R.</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="fur" type="date" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">F.P.P.</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="fpp" type="date" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Gestaciones (G)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="gestaciones" type="number" min="0" placeholder="0" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                            </div>

                            <div class="historia-grid three">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Partos (P)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="partos" type="number" min="0" placeholder="0" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Abortos (A)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="abortos" type="number" min="0" placeholder="0" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Cesáreas (C)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="cesareas" type="number" min="0" placeholder="0" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                            </div>

                            <div class="historia-grid">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Método Anticonceptivo (MAC)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center mr-2">
                                            <i data-lucide="shield" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <input data-clinical-field="anticonceptivo" type="text" placeholder="Ej. Ninguno, DIU, Orales..." class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white flex items-center gap-2">
                                Examen Gineco-Obstétrico
                            </h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="historia-grid two">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Examen de Mamas</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <textarea data-clinical-field="examen_mamas" rows="2" placeholder="Describir hallazgos..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Tacto Vaginal / Examen Pélvico</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <textarea data-clinical-field="examen_pelvico" rows="2" placeholder="Cérvix, dilatación, borramiento, membranas..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="historia-grid two">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Altura Uterina (cm)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="altura_uterina" type="number" step="0.1" placeholder="0.0" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">L.C.F. (lpm)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] shrink-0 flex items-center justify-center mr-2">
                                            <i data-lucide="activity" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <input data-clinical-field="lcf" type="number" placeholder="Ej. 140" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($isPediatra) && $isPediatra): ?>
                <div id="tab-pediatria" class="tab-pane hidden">
                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white flex items-center gap-2">
                                Antecedentes Perinatales
                            </h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="historia-grid three">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Semanas de Gestación</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="semanas_gestacion" type="number" min="0" placeholder="Ej. 38" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Peso al nacer (g)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="peso_nacer" type="number" min="0" placeholder="Ej. 3200" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Apgar</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="apgar" type="text" placeholder="Ej. 8/9" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white flex items-center gap-2">
                                Desarrollo y Crecimiento
                            </h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="historia-grid three">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Percentil Peso/Edad</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="percentil_peso_edad" type="text" placeholder="Ej. P50" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Percentil Talla/Edad</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="percentil_talla_edad" type="text" placeholder="Ej. P75" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Perímetro Cefálico (cm)</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <input data-clinical-field="perimetro_cefalico" type="number" step="0.1" placeholder="Ej. 35.5" class="w-full bg-transparent border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#122442] shadow-sm overflow-hidden mb-6">
                        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white flex items-center gap-2">
                                Inmunizaciones y Desarrollo Psicomotor
                            </h4>
                        </div>
                        <div class="p-5 historia-fields">
                            <div class="historia-grid two">
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Esquema de Vacunación</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <textarea data-clinical-field="vacunacion" rows="2" placeholder="Vacunas al día, próximas vacunas..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-200 mb-1.5 transition-colors">Hitos del Desarrollo Psicomotor</label>
                                    <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <textarea data-clinical-field="desarrollo_psicomotor" rows="2" placeholder="Sostén cefálico, sedestación, gateo, lenguaje..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] bg-transparent resize-none leading-relaxed min-h-[50px]"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="historia-actions mb-4">
                <a href="/Clinica_Saas/consulta-externa" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar
                </a>
                <?php if (!$isReadOnly): ?>
                    <button type="button" id="btn-guardar-borrador" class="btn-azul text-white text-sm font-medium py-2.5 px-6 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i> Guardar Cambios</button>
                <?php endif; ?>
                <?php if (!$isReadOnly): ?>
                    <button type="button" id="btn-finalizar-atencion" class="btn-verde text-white text-sm font-medium py-2.5 px-6 rounded-lg shadow-sm transition-colors inline-flex items-center">
                        <i data-lucide="check-circle" class="w-4 h-4 mr-2"></i> Finalizar Atención
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<?php $printPageFormat='a5'; require __DIR__.'/../components/print_format_modal.php'; unset($printPageFormat); ?>

<div id="validation-modal" class="validation-modal" role="dialog" aria-modal="true" aria-labelledby="validation-modal-title" aria-describedby="validation-modal-message">
    <div class="validation-modal__dialog">
        <div class="validation-modal__body">
            <div class="validation-modal__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" focusable="false">
                    <path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" />
                    <path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" />
                </svg>
            </div>
            <div class="validation-modal__content">
                <h2 id="validation-modal-title">Validación</h2>
                <p id="validation-modal-message"></p>
            </div>
        </div>
        <div class="validation-modal__footer">
            <button type="button" id="validation-modal-close">✓&nbsp; Entendido</button>
        </div>
    </div>
</div>

<div id="delete-diag-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border-[#274365]" id="delete-diag-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900">¿Eliminar diagnóstico?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de eliminar este diagnóstico.</p>
                <p class="text-gray-700 dark:text-gray-200 mt-2 text-[15px] font-medium leading-relaxed break-words" id="delete-diag-nombre"></p>
            </div>
        </div>

        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Podrás volver a agregarlo a la atención médica cuando lo necesites.</p>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="button" id="btn-cancel-delete-diag" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button type="button" id="btn-confirm-delete-diag" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="trash-2" class="w-[18px] h-[18px]"></i> Eliminar diagnóstico
            </button>
        </div>
    </div>
</div>

<div id="delete-med-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border-[#274365]" id="delete-med-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900">¿Eliminar medicamento?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de eliminar este medicamento de la receta.</p>
                <p class="text-gray-700 dark:text-gray-200 mt-2 text-[15px] font-medium leading-relaxed break-words" id="delete-med-nombre"></p>
            </div>
        </div>

        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Podrás volver a agregarlo a la receta cuando lo necesites.</p>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="button" id="btn-cancel-delete-med" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button type="button" id="btn-confirm-delete-med" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="trash-2" class="w-[18px] h-[18px]"></i> Eliminar medicamento
            </button>
        </div>
    </div>
</div>

<div id="delete-ic-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border-[#274365]" id="delete-ic-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900">¿Eliminar interconsulta?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de eliminar esta interconsulta de la solicitud.</p>
                <p class="text-gray-700 dark:text-gray-200 mt-2 text-[15px] font-medium leading-relaxed break-words" id="delete-ic-nombre"></p>
            </div>
        </div>

        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Podrás volver a agregarla a la solicitud cuando lo necesites.</p>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="button" id="btn-cancel-delete-ic" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button type="button" id="btn-confirm-delete-ic" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="trash-2" class="w-[18px] h-[18px]"></i> Eliminar Interconsulta
            </button>
        </div>
    </div>
</div>

<div id="delete-proc-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border-[#274365]" id="delete-proc-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900">¿Eliminar procedimiento?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de eliminar este procedimiento de la solicitud.</p>
                <p class="text-gray-700 dark:text-gray-200 mt-2 text-[15px] font-medium leading-relaxed break-words" id="delete-proc-nombre"></p>
            </div>
        </div>

        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Podrás volver a agregarlo a la solicitud cuando lo necesites.</p>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="button" id="btn-cancel-delete-proc" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button type="button" id="btn-confirm-delete-proc" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                <i data-lucide="trash-2" class="w-[18px] h-[18px]"></i> Eliminar procedimiento
            </button>
        </div>
    </div>
</div>

<div id="finalizar-atencion-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
    <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border-[#274365]" id="finalizar-atencion-modal-content">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-emerald-200 bg-emerald-50 dark:bg-emerald-500/10 dark:border-emerald-500/30 text-emerald-600">
                <i data-lucide="check-circle" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900">¿Finalizar atención?</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de finalizar esta atención médica.</p>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">El estado de la cita cambiará a <strong>Atendido</strong> y se consolidará el expediente.</p>
            </div>
        </div>

        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug">Asegúrate de haber ingresado todos los diagnósticos y recetas requeridos.</p>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="button" id="btn-cancel-finalizar" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
            </button>
            <button type="button" id="btn-confirm-finalizar" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#10b981] hover:bg-emerald-700 transition-colors">
                <i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Sí, finalizar
            </button>
        </div>
    </div>
</div>

<?php
$atencionConfig = [
    'uuid' => (string)($atencion['atencion_uuid'] ?? $uuid),
    'isReadOnly' => $isReadOnly,
    'canValidateClinical' => !empty($canValidateClinical),
    'csrf' => Csrf::token(),
    'especializados' => $especializados ?? [],
    'interconsultas' => $interconsultas ?? [],
    'hospitalizacion' => $hospitalizacionOrden ?? null,
    'canHospitalize' => !empty($canHospitalize),
    'canPreviewHospitalization' => !empty($canPreviewHospitalization),
    'canPrescribe' => $canPrescribe ?? false,
    'diagnosticos' => array_map(static function ($d) {
        return [
            'diagnostico_id' => $d['diagnostico_id'] ?? $d['id_diagnostico'] ?? 0,
            'codigo' => $d['codigo'] ?? '',
            'descripcion' => $d['descripcion'] ?? '',
            'tipo' => $d['tipo'] ?? 'PRESUNTIVO',
            'principal' => (bool)($d['principal'] ?? false),
            'observacion' => $d['observacion'] ?? ''
        ];
    }, $diagnosticos ?? []),
    'recetaDetalles' => array_map(static function ($r) {
        return [
            'medicamento_id' => $r['medicamento_id'] ?? 0,
            'producto_codigo' => $r['producto_codigo'] ?? '',
            'producto_nombre' => $r['producto_nombre'] ?? 'Medicamento',
            'cantidad' => $r['cantidad'] ?? 1,
            'dosis' => $r['dosis'] ?? '',
            'frecuencia' => $r['frecuencia'] ?? '',
            'via_administracion' => $r['via_administracion'] ?? 'Oral',
            'duracion' => $r['duracion'] ?? '',
            'indicaciones' => $r['indicaciones'] ?? ''
        ];
    }, $recetaDetalles ?? []),
    'insumos' => $insumosAtencion ?? [],
    'procedimientos' => array_map(static function ($p) {
        return [
            'procedimiento_id' => $p['procedimiento_id'] ?? 0,
            'codigo' => $p['codigo'] ?? '',
            'nombre' => $p['nombre'] ?? '',
            'cantidad' => $p['cantidad'] ?? 1,
            'observacion' => $p['observacion'] ?? ''
        ];
    }, $procedimientos ?? [])
];
?>
<?php $ticketModalTitle = 'Ticket de Receta'; require __DIR__ . '/../components/ticket_modal.php'; ?>
<div id="atencion-config-data" style="display:none;" data-config="<?= htmlspecialchars(json_encode($atencionConfig), ENT_QUOTES, 'UTF-8') ?>"></div>
<script src="/Clinica_Saas/public/assets/js/atencion_medica.js?v=<?= assetVersion('public/assets/js/atencion_medica.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/odontograma.js?v=<?= assetVersion('public/assets/js/odontograma.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/ortodoncia.js?v=<?= assetVersion('public/assets/js/ortodoncia.js') ?>"></script>
