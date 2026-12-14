<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="user-plus"></i>
            <div>
                <h2><?= !empty($empleadoData) ? 'Editar Empleado' : 'Registro de Empleado' ?></h2>
                <p><?= !empty($empleadoData) ? 'Actualice los datos del empleado.' : 'Complete los datos para registrar un nuevo empleado.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/empleados" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-empleado" action="#" method="post" autocomplete="off">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_empleado" value="<?= htmlspecialchars($empleadoData['id_empleado'] ?? '') ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos del Empleado</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Ingrese los datos básicos de identificación y contacto del empleado.</p>
        </div>
        <div class="w-full space-y-6">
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
                                        <option value="DNI" <?= (isset($empleadoData['tipo_documento']) && $empleadoData['tipo_documento'] === 'DNI') ? 'selected' : '' ?>>DNI</option>
                                        <option value="CE" <?= (isset($empleadoData['tipo_documento']) && $empleadoData['tipo_documento'] === 'CE') ? 'selected' : '' ?>>CE</option>
                                        <option value="PASAPORTE" <?= (isset($empleadoData['tipo_documento']) && $empleadoData['tipo_documento'] === 'PASAPORTE') ? 'selected' : '' ?>>PASAPORTE</option>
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
                                <input name="numero_documento" autofocus value="<?= htmlspecialchars($empleadoData['numero_documento'] ?? '') ?>" placeholder="Ingrese número de documento" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="button" id="btn-buscar-reniec-emp" class="h-full px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                            </div>
                        </div>
                        <?= renderInput('Fecha de Ingreso', 'fecha_ingreso', 'calendar', '', 'date', 'value="' . htmlspecialchars($empleadoData['fecha_ingreso'] ?? (new DateTime('now', new DateTimeZone('America/Lima')))->format('Y-m-d')) . '"'); ?>
                    </div>
                </div>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos personales</h4>
                </div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid three">
                        <?= renderInput('Nombres', 'nombres', 'user', 'Ingrese los nombres', 'text', 'value="' . htmlspecialchars($empleadoData['nombres'] ?? '') . '"'); ?>
                        <?= renderInput('Apellido Paterno', 'apellido_paterno', 'user', 'Ingrese apellido paterno', 'text', 'value="' . htmlspecialchars($empleadoData['apellido_paterno'] ?? '') . '"'); ?>
                        <?= renderInput('Apellido Materno', 'apellido_materno', 'user', 'Ingrese apellido materno', 'text', 'value="' . htmlspecialchars($empleadoData['apellido_materno'] ?? '') . '"'); ?>
                    </div>
                    <div class="historia-grid three">
                        <?= renderInput('Fecha de Nacimiento', 'fecha_nacimiento', 'calendar', '', 'date', 'value="' . htmlspecialchars($empleadoData['fecha_nacimiento'] ?? '') . '"'); ?>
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
                                            $selectedSexo = (isset($empleadoData['sexo']) && $empleadoData['sexo'] === $sexoInicial) ? 'selected' : '';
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
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="shield-check" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="estado" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="ACTIVO" <?= (isset($empleadoData['estado']) && $empleadoData['estado'] === 'ACTIVO') ? 'selected' : '' ?>>ACTIVO</option>
                                        <option value="INACTIVO" <?= (isset($empleadoData['estado']) && $empleadoData['estado'] === 'INACTIVO') ? 'selected' : '' ?>>INACTIVO</option>
                                        <option value="CESADO" <?= (isset($empleadoData['estado']) && $empleadoData['estado'] === 'CESADO') ? 'selected' : '' ?>>CESADO</option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="historia-grid three" style="margin-bottom: 0;">
                        <div style="grid-column: span 2;">
                            <?= renderInput('Correo Electrónico', 'correo', 'mail', 'Ingrese correo electrónico', 'email', 'value="' . htmlspecialchars($empleadoData['correo'] ?? '') . '"'); ?>
                        </div>
                        <?= renderInput('Celular', 'celular', 'smartphone', 'Ingrese celular', 'text', 'minlength="9" maxlength="9" pattern="[0-9]{9}" value="' . htmlspecialchars($empleadoData['celular'] ?? '') . '"'); ?>
                    </div>
                </div>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos Laborales</h4>
                </div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid three">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Área</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="building" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="area_id" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="">Seleccione...</option>
                                        <?php if (!empty($areas)): ?>
                                            <?php foreach ($areas as $area): ?>
                                                <option value="<?= htmlspecialchars((string) $area['id_area']) ?>" <?= (isset($empleadoData['area_id']) && $empleadoData['area_id'] == $area['id_area']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars((string) $area['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Cargo</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="briefcase" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="cargo_id" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="">Seleccione...</option>
                                        <?php if (!empty($cargos)): ?>
                                            <?php foreach ($cargos as $cargo): ?>
                                                <option value="<?= htmlspecialchars((string) $cargo['id_cargo']) ?>" <?= (isset($empleadoData['cargo_id']) && $empleadoData['cargo_id'] == $cargo['id_cargo']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars((string) $cargo['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <?= renderInput('Dirección', 'direccion', 'home', 'Ingrese dirección completa', 'text', 'value="' . htmlspecialchars($empleadoData['direccion'] ?? '') . '"'); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/empleados" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i> Guardar Cambios
            </button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/insumos.css?v=<?= assetVersion('public/assets/css/insumos.css') ?>">
<div id="empleado-reniec-loading" class="insumos-import-loading" role="status" aria-live="polite" aria-hidden="true">
    <div><span aria-hidden="true"></span><strong>Consultando RENIEC...</strong><small>Estamos buscando los datos del DNI, espera un momento.</small></div>
</div>
<script src="/Clinica_Saas/public/assets/js/nuevo_empleado.js?v=<?= assetVersion('public/assets/js/nuevo_empleado.js') ?>"></script>