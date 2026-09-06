<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="clipboard-plus"></i>
            <div>
                <h2><?= !empty($paciente) ? 'Editar Historia Clínica' : 'Apertura de Historia Clínica' ?></h2>
                <p><?= !empty($paciente) ? 'Actualice los datos de la historia clínica del paciente.' : 'Complete los datos para registrar la historia clínica del paciente.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/pacientes" class="perfil-page-banner__back">
            <i data-lucide="arrow-left"></i> Volver a Pacientes
        </a>
    </div>
    <form class="historia-card relative" action="#" method="post" enctype="multipart/form-data" autocomplete="off">
        <input type="hidden" name="uuid" value="<?= htmlspecialchars($paciente['uuid'] ?? '') ?>">
        <input type="hidden" name="id_paciente" value="<?= htmlspecialchars($paciente['id_paciente'] ?? '') ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos de Filiación</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Ingrese los datos básicos de identificación, contacto y demográficos del paciente.</p>
        </div>
        <div class="w-full">
            <div class="historia-fields">
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Documento de Identidad</h4>
                    </div>
                    <div class="p-5 historia-fields">
                        <div class="historia-grid three">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Tipo de Documento</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                        <select name="tipo_documento" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                            <?php foreach ($tiposDocumento as $td): ?>
                                                <?php $selectedDoc = (isset($paciente['tipo_documento']) && $paciente['tipo_documento'] === $td['nombre']) ? 'selected' : ''; ?>
                                                <option value="<?= htmlspecialchars((string) $td['nombre']) ?>" <?= $selectedDoc ?>>
                                                    <?= htmlspecialchars((string) $td['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Número de Documento</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="id-card" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input name="numero_documento" value="<?= htmlspecialchars($paciente['numero_documento'] ?? '') ?>" placeholder="Ingrese número de documento" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                    <button type="button" id="btn-buscar-reniec" class="h-full px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                        <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                        Buscar
                                    </button>
                                </div>
                            </div>
                            <?= renderInput('Fecha Creación', 'fecha_creacion', 'calendar', '', 'date', 'value="' . (new DateTime('now', new DateTimeZone('America/Lima')))->format('Y-m-d') . '" readonly style="cursor: not-allowed;"'); ?>
                        </div>
                    </div>
                </div>

                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mt-6 mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos personales</h4>
                    </div>
                    <div class="p-5 flex gap-6">
                        <div class="historia-fields flex-1 min-w-0">
                            <div class="historia-grid three">
                                <?= renderInput('Nombres', 'nombres', 'user', 'Ingrese los nombres', 'text', 'value="' . htmlspecialchars($paciente['nombres'] ?? '') . '"'); ?>
                                <?= renderInput('Apellido Paterno', 'apellido_paterno', 'user', 'Ingrese apellido paterno', 'text', 'value="' . htmlspecialchars($paciente['apellido_paterno'] ?? '') . '"'); ?>
                                <?= renderInput('Apellido Materno', 'apellido_materno', 'user', 'Ingrese apellido materno', 'text', 'value="' . htmlspecialchars($paciente['apellido_materno'] ?? '') . '"'); ?>
                            </div>

                            <div class="historia-grid three">
                                <?= renderInput('Fecha de Nacimiento', 'fecha_nacimiento', 'calendar', '', 'date', 'value="' . htmlspecialchars($paciente['fecha_nacimiento'] ?? '') . '"'); ?>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Sexo</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                            <i data-lucide="user-check" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select name="sexo" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                                <option value="">Seleccione...</option>
                                                <?php foreach ($sexos as $s): ?>
                                                    <?php
                                                    $sexoInicial = strtoupper(substr($s['nombre'], 0, 1));
                                                    $selectedSexo = (isset($paciente['sexo']) && $paciente['sexo'] === $sexoInicial) ? 'selected' : '';
                                                    ?>
                                                    <option value="<?= htmlspecialchars((string) $s['id_sexo']) ?>" <?= $selectedSexo ?>>
                                                        <?= htmlspecialchars((string) $s['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado Civil</label>
                                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                        <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                            <i data-lucide="heart" class="w-[18px] h-[18px]"></i>
                                        </span>
                                        <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                            <select name="estado_civil" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                                <option value="">Seleccione...</option>
                                                <?php foreach ($estadosCiviles as $ec): ?>
                                                    <?php $selectedEc = (isset($paciente['estado_civil']) && $paciente['estado_civil'] === $ec['nombre']) ? 'selected' : ''; ?>
                                                    <option value="<?= htmlspecialchars((string) $ec['id_estado_civil']) ?>" <?= $selectedEc ?>>
                                                        <?= htmlspecialchars((string) $ec['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="historia-grid four" style="margin-bottom: 0;">
                                <div style="grid-column: span 2;">
                                    <?= renderInput('Correo Electrónico', 'correo', 'mail', 'Ingrese correo electrónico', 'email', 'value="' . htmlspecialchars($paciente['correo'] ?? '') . '"'); ?>
                                </div>
                                <?= renderInput('Celular', 'celular', 'smartphone', 'Ingrese celular', 'text', 'minlength="9" maxlength="9" pattern="[0-9]{9}" value="' . htmlspecialchars($paciente['celular'] ?? '') . '"'); ?>
                                <?= renderInput('Teléfono', 'telefono', 'phone', 'Ingrese teléfono', 'text', 'minlength="9" maxlength="9" pattern="[0-9]{9}" value="' . htmlspecialchars($paciente['telefono'] ?? '') . '"'); ?>
                            </div>
                        </div>

                        <aside class="historia-photo shrink-0 mx-auto relative !h-auto min-h-[240px]" style="align-self: stretch;">
                            <label for="foto" class="photo-placeholder cursor-pointer relative overflow-hidden group hover:border-blue-400 transition-colors block mx-auto w-full h-full">
                                <?php $hasFoto = !empty($paciente['foto']); ?>

                                <div id="photo-icon-container" class="flex flex-col items-center justify-center w-full h-full text-slate-400 <?= $hasFoto ? 'hidden' : '' ?>">
                                    <i data-lucide="image-plus"></i>
                                    <span class="text-xs font-medium mt-2">Subir foto</span>
                                </div>
                                <img id="photo-preview" src="<?= $hasFoto ? '/Clinica_Saas/' . htmlspecialchars($paciente['foto']) : '' ?>" class="absolute inset-0 w-full h-full object-cover <?= $hasFoto ? '' : 'hidden' ?>">

                                <div id="photo-hover" class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hidden">
                                    <i data-lucide="camera" class="text-white w-8 h-8 mb-2"></i>
                                    <span class="text-white text-xs font-semibold">Cambiar foto</span>
                                </div>
                            </label>
                            <button type="button" id="photo-remove-btn" class="photo-remove-btn <?= $hasFoto ? '' : 'hidden' ?>" onclick="removePhoto(event)" title="Quitar foto">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png" hidden onchange="previewImage(event)">
                            <input type="hidden" id="foto_base64" name="foto_base64">
                        </aside>
                    </div>
                </div>
            </div>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mt-6 mb-6">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos Clínicos</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Grupo Sanguíneo</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="droplet" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                <select name="grupo_sanguineo" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($gruposSanguineos as $gs): ?>
                                        <?php $selectedGs = (isset($paciente['grupo_sanguineo']) && $paciente['grupo_sanguineo'] == $gs['id_grupo_sanguineo']) ? 'selected' : ''; ?>
                                        <option value="<?= htmlspecialchars((string) $gs['id_grupo_sanguineo']) ?>" <?= $selectedGs ?>>
                                            <?= htmlspecialchars((string) $gs['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Factor RH</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="droplet" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                <select name="factor_rh" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <option value="">Seleccione...</option>
                                    <option value="+" <?= (isset($paciente['factor_rh']) && $paciente['factor_rh'] === '+') ? 'selected' : '' ?>>Positivo (+)</option>
                                    <option value="-" <?= (isset($paciente['factor_rh']) && $paciente['factor_rh'] === '-') ? 'selected' : '' ?>>Negativo (-)</option>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?= renderInput('N° Historia Clínica', 'numero_historia', 'file-digit', 'N° de historia', 'text', 'value="' . htmlspecialchars($paciente['historia_clinica'] ?? '') . '" readonly class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors cursor-default"'); ?>
                </div>
            </div>
        </div>

        <div style="grid-column: 1 / -1; margin-top: 24px;" class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos del domicilio</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Departamento</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="map" class="w-[18px] h-[18px]"></i>
                            </span>
                            <?php
                            $deptVal = $paciente['departamento'] ?? $paciente['Departamento'] ?? $paciente['DEPARTAMENTO'] ?? '';
                            $provVal = $paciente['provincia'] ?? $paciente['Provincia'] ?? $paciente['PROVINCIA'] ?? '';
                            $distVal = $paciente['distrito'] ?? $paciente['Distrito'] ?? $paciente['DISTRITO'] ?? $paciente['ubigeo'] ?? '';
                            ?>
                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                <select name="departamento" id="departamento" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($departamentos as $d): ?>
                                        <option value="<?= htmlspecialchars((string) $d['id']) ?>" <?= ($deptVal != '' && $deptVal == $d['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars((string) $d['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Provincia</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="map-pin" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                <select name="provincia" id="provincia" data-selected="<?= htmlspecialchars($provVal) ?>" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <option value="">Seleccione...</option>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Distrito</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="map-pinned" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                <select name="distrito" id="distrito" data-selected="<?= htmlspecialchars($distVal) ?>" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <option value="">Seleccione...</option>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="historia-grid three mt-4">
                    <div style="grid-column: span 3;">
                        <?= renderInput('Dirección', 'direccion', 'home', 'Ingrese dirección completa', 'text', 'value="' . htmlspecialchars($paciente['direccion'] ?? '') . '"'); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/pacientes" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i> <?= !empty($paciente) ? 'Actualizar Historia Clínica' : 'Guardar Historia Clínica' ?>
            </button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= time() ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= time() ?>">
<script src="/Clinica_Saas/public/assets/js/historia.js?v=<?= time() ?>"></script>
