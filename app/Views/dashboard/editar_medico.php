<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="stethoscope"></i>
            <div>
                <h2>Editar Médico / Profesional</h2>
                <p>Modifica los datos del profesional de la salud registrado en tu clínica.</p>
            </div>
        </div><a href="/Clinica_Saas/medicos" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás</a>
    </div>
    <?php if (isset($_SESSION['error_medico'])): ?>
        <div class="bg-red-50 dark:bg-red-900/30 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg flex items-center justify-between animate-fade-in transition-colors">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i data-lucide="alert-circle" class="h-5 w-5 text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-[13.5px] text-red-700 dark:text-red-400 font-medium"><?= htmlspecialchars((string)$_SESSION['error_medico']) ?></p>
                </div>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-500 focus:outline-none transition-colors">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
    <?php endif; ?>
    <div id="nuevo-medico-loading-overlay" class="fixed inset-0 hidden flex-col items-center justify-center transition-all duration-300" style="position: fixed; inset: 0; z-index: 99999; width: 100vw; height: 100vh; background: rgba(31, 41, 55, .50); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);">
        <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
            <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
            <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Buscando datos...</span>
        </div>
    </div>
    <form action="/Clinica_Saas/editar-medico/editar?uuid=<?= htmlspecialchars((string)$medicoData['uuid']) ?>" method="POST" id="form-editar-medico" enctype="multipart/form-data" class="historia-card relative" autocomplete="off" novalidate>
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos del Profesional</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Actualiza los datos de registro profesional y colegiatura.</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Número de Documento </label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="id-card" class="w-[18px] h-[18px]"></i>
                            </span>
                            <input name="numero_documento" id="numero_documento" value="<?= htmlspecialchars((string)($medicoData['numero_documento'] ?? '')) ?>" required class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors">
                            <button type="button" id="btn-buscar-reniec-medico" class="h-full px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                Buscar
                            </button>
                        </div>
                    </div>
                    <?= renderInput('Nombres', 'nombres', 'user', 'Ingrese los nombres', 'text', 'value="' . htmlspecialchars((string)($medicoData['nombres'] ?? '')) . '" required') ?>
                    <?= renderInput('Apellido Paterno', 'apellido_paterno', 'user', 'Ingrese apellido paterno', 'text', 'value="' . htmlspecialchars((string)($medicoData['apellido_paterno'] ?? '')) . '" required') ?>
                    <?= renderInput('Apellido Materno', 'apellido_materno', 'user', 'Ingrese apellido materno', 'text', 'value="' . htmlspecialchars((string)($medicoData['apellido_materno'] ?? '')) . '" required') ?>
                    <input type="hidden" name="firma_base64" id="firma_base64" value="">
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Tipo Profesional</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                            <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="award" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center">
                                <select name="tipo_profesional" class="historia-select2 w-full bg-transparent outline-none" required>
                                    <option value=""></option>
                                    <?php foreach ($tiposProfesionales ?? [] as $tipo): ?>
                                        <option value="<?= htmlspecialchars((string)$tipo['nombre']) ?>" <?= ($medicoData['tipo_profesional'] ?? '') === $tipo['nombre'] ? 'selected' : '' ?>><?= htmlspecialchars((string)$tipo['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                    <?= renderInput('Colegio Profesional', 'colegio_profesional', 'building', 'Ej. CMP, COP', 'text', 'value="' . htmlspecialchars((string)($medicoData['colegio_profesional'] ?? '')) . '" required maxlength="50"') ?>
                    <div style="grid-column: 1 / -1;">
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Especialidad Asignada</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                            <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="award" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center">
                                <select name="especialidades[]" class="historia-select2 w-full bg-transparent outline-none" data-placeholder="Seleccione la especialidad" required>
                                    <option value=""></option>
                                    <?php foreach ($todasEspecialidades ?? [] as $esp): ?>
                                        <option value="<?= (int) $esp['id_especialidad'] ?>" <?= in_array($esp['id_especialidad'], $especialidadesMedico ?? []) ? 'selected' : '' ?>><?= htmlspecialchars((string) $esp['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="pointer-events-none absolute right-[4px] text-slate-400"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-5">
                    <div class="bg-slate-50/70 dark:bg-[#0f172a]/50 border border-[#e2e8f0] dark:border-slate-700/50 rounded-xl p-5 transition-colors">
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-3 transition-colors">Subir Firma (Opcional si es DNI)</label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full border border-slate-200 dark:border-slate-600 shadow-sm bg-white dark:bg-slate-800 overflow-hidden shrink-0 flex items-center justify-center text-slate-400 transition-colors">
                                <?php if (!empty($medicoData['firma_digital_path'])): ?>
                                    <img id="firma-preview-img" src="<?= htmlspecialchars((string)$medicoData['firma_digital_path']) ?>" alt="Firma" class="w-full h-full object-cover">
                                    <div id="firma-placeholder-icon" style="display: none;"><i data-lucide="pen-tool"></i></div>
                                <?php else: ?>
                                    <img id="firma-preview-img" src="" alt="Firma" class="w-full h-full object-cover" style="display: none;">
                                    <div id="firma-placeholder-icon"><i data-lucide="pen-tool"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <input type="file" name="firma_archivo" id="firma_archivo" accept="image/png, image/jpeg, image/webp" class="hidden">
                                    <label for="firma_archivo" class="cursor-pointer flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border-[1.5px] border-[#d7e0eb] dark:border-slate-700 hover:bg-[#f1f5f9] dark:hover:bg-slate-700 dark:hover:border-blue-500 text-[#243b5e] dark:text-slate-200 text-[13px] font-semibold rounded-lg transition-all duration-200 shadow-sm">
                                        <i data-lucide="image-plus" class="w-4 h-4 text-blue-600 dark:text-blue-500"></i>
                                        Elegir imagen...
                                    </label>
                                    <span id="firma_file_name_display" class="text-[13px] text-slate-500 dark:text-slate-400 font-medium truncate max-w-[200px] transition-colors">Ningún archivo seleccionado</span>
                                </div>
                                <p class="mt-2 text-[12.5px] text-slate-500 dark:text-slate-400/80 transition-colors">Sube una imagen en formato JPG, PNG o WEBP.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="historia-grid three mt-5">
                    <?= renderInput('Nº de Colegiatura', 'numero_colegiatura', 'hash', 'Ej. 12345', 'text', 'value="' . htmlspecialchars((string)($medicoData['numero_colegiatura'] ?? '')) . '" required maxlength="30"') ?>
                    <?= renderInput('RNE', 'rne', 'file-badge-2', 'Registro Nacional de Especialista', 'text', 'value="' . htmlspecialchars((string)($medicoData['rne'] ?? '')) . '" maxlength="30"') ?>
                    <?= renderInput('Registro Especialidad', 'registro_especialidad', 'book-open', 'Especialidad (Opcional)', 'text', 'value="' . htmlspecialchars((string)($medicoData['registro_especialidad'] ?? '')) . '" maxlength="50"') ?>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/medicos" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios
            </button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nuevo_medico.js?v=<?= filemtime(__DIR__ . '/../../../public/assets/js/nuevo_medico.js') ?>"></script>