<?php
require_once __DIR__ . '/../components/form_components.php';
?>
<div style="padding-top: 1px; padding-bottom: 24px;" id="perfil-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 22h18"></path>
                <path d="M6 22V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v18"></path>
                <path d="M10 7h4"></path>
                <path d="M10 11h4"></path>
                <path d="M10 15h4"></path>
            </svg>
            <div>
                <h2>Editar Sede</h2>
                <p>Actualiza los datos de la sucursal seleccionada.</p>
            </div>
        </div>
        <a href="/Clinica_Saas/sedes" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <div class="bg-white dark:bg-[#1e293b] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-slate-700/50 overflow-hidden w-full relative transition-colors">
        <form id="form-sede" action="/Clinica_Saas/sedes/actualizar" method="post" enctype="multipart/form-data" autocomplete="off" novalidate>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id_sede" value="<?= htmlspecialchars($sedeData['id_sede'] ?? '') ?>">
            <div class="p-6 md:p-8 space-y-6">
                <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 transition-colors" style="padding-bottom: 1.5rem;">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Datos de la Sucursal</h3>
                    <p class="text-[13.5px] text-slate-500 dark:text-slate-400 mt-1">Actualiza los campos necesarios de esta sede.</p>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información Principal</h4>
                    </div>
                    <div class="p-5 flex flex-col" style="gap: 1.5rem;">
                        <div class="grid grid-cols-1 md:grid-cols-2" style="gap: 1.5rem;">
                            <?= renderInput('Nombre de Clínica', 'nombre_clinica', 'building', 'Ej: Clínica San Juan', 'text', 'value="' . htmlspecialchars($clinicaNombre ?? '', ENT_QUOTES, 'UTF-8') . '" readonly'); ?>
                            <?= renderInput('Sede', 'nombre', 'building', 'Ej: Sede Sur, Sede San Isidro', 'text', 'value="' . htmlspecialchars($sedeData['nombre'] ?? '', ENT_QUOTES, 'UTF-8') . '" required title="Solo se permiten letras" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, &quot;&quot;).replace(/(?:^|\s)\S/g, function(a) { return a.toUpperCase(); });"'); ?>
                        </div>
                        <?php ob_start(); ?>
                        <option value="">Seleccione</option>
                        <?php foreach ($departamentos as $d): ?>
                            <option value="<?= htmlspecialchars($d['id']) ?>" <?= (($sedeData['departamento_id'] ?? '') == $d['id']) ? 'selected' : '' ?>><?= htmlspecialchars($d['nombre']) ?></option>
                        <?php endforeach; ?>
                        <?php $deptOptions = ob_get_clean(); ?>
                        <?php ob_start(); ?>
                        <option value="">Seleccione</option>
                        <?php foreach ($provincias as $p): ?>
                            <option value="<?= htmlspecialchars($p['id']) ?>" <?= (($sedeData['provincia_id'] ?? '') == $p['id']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                        <?php endforeach; ?>
                        <?php $provOptions = ob_get_clean(); ?>
                        <?php ob_start(); ?>
                        <option value="">Seleccione</option>
                        <?php foreach ($distritos as $d): ?>
                            <option value="<?= htmlspecialchars($d['id']) ?>" <?= (($sedeData['distrito_id'] ?? '') == $d['id']) ? 'selected' : '' ?>><?= htmlspecialchars($d['nombre']) ?></option>
                        <?php endforeach; ?>
                        <?php $distOptions = ob_get_clean(); ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                            <?= renderSelect('Departamento', 'departamento_id', 'map', $deptOptions, '', 'appearance-none cursor-pointer') ?>
                            <?= renderSelect('Provincia', 'provincia_id', 'map-pin', $provOptions, empty($provincias) ? 'disabled' : '', 'appearance-none disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer') ?>
                            <?= renderSelect('Distrito', 'distrito_id', 'navigation', $distOptions, empty($distritos) ? 'disabled' : '', 'appearance-none disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer') ?>
                        </div>
                        <?= renderInput('Dirección', 'direccion', 'map-pin', 'Dirección completa', 'text', 'value="' . htmlspecialchars($sedeData['direccion'] ?? '', ENT_QUOTES, 'UTF-8') . '" oninput="this.value = this.value.replace(/(?:^|\s)\S/g, function(a) { return a.toUpperCase(); });"'); ?>
                        <div class="grid grid-cols-1 md:grid-cols-2" style="gap: 1.5rem;">
                            <?= renderInput('Teléfono', 'telefono', 'phone', 'Número telefónico', 'text', 'value="' . htmlspecialchars($sedeData['telefono'] ?? '', ENT_QUOTES, 'UTF-8') . '" maxlength="9" minlength="9" title="Debe contener exactamente 9 números" oninput="this.value = this.value.replace(/[^0-9]/g, &quot;&quot;);"'); ?>
                            <?= renderInput('Correo Electrónico', 'correo', 'mail', 'Correo de contacto', 'email', 'value="' . htmlspecialchars($sedeData['correo'] ?? '', ENT_QUOTES, 'UTF-8') . '"'); ?>
                        </div>
                        <div class="pt-2">
                            <div class="bg-slate-50/70 dark:bg-[#0f172a]/50 border border-[#e2e8f0] dark:border-slate-700/50 rounded-xl p-5 transition-colors">
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-3 transition-colors">Foto de la Sede</label>
                                <div class="flex items-center gap-4">
                                    <div id="sede-preview-container" class="w-16 h-16 rounded-lg border border-slate-200 dark:border-slate-600 shadow-sm bg-white dark:bg-slate-800 overflow-hidden shrink-0 flex items-center justify-center text-slate-400 transition-colors">
                                        <?php if (!empty($sedeData['foto_sede'])): ?>
                                            <img id="sede-preview-img" src="<?= htmlspecialchars($sedeData['foto_sede']) ?>" alt="Foto de sede" class="w-full h-full object-cover transition-opacity" style="display: block;">
                                            <div id="sede-placeholder-icon" style="display: none;"><i data-lucide="building-2"></i></div>
                                        <?php else: ?>
                                            <img id="sede-preview-img" src="" alt="Foto de sede" class="w-full h-full object-cover transition-opacity" style="display: none;">
                                            <div id="sede-placeholder-icon"><i data-lucide="building-2"></i></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3">
                                            <input type="file" name="foto_sede" id="foto_sede" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="previewSedePhoto(this)">
                                            <label for="foto_sede" tabindex="0" class="cursor-pointer flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border-[1.5px] border-[#d7e0eb] dark:border-slate-700 hover:bg-[#f1f5f9] dark:hover:bg-slate-700 dark:hover:border-blue-500 text-[#243b5e] dark:text-slate-200 text-[13px] font-semibold rounded-lg transition-all duration-200 shadow-sm">
                                                <i data-lucide="image-plus" class="w-4 h-4 text-blue-600 dark:text-blue-500"></i>
                                                Cambiar imagen...
                                            </label>
                                            <span id="sede_file_name_display" class="text-[13px] text-slate-500 dark:text-slate-400 font-medium truncate max-w-[200px] transition-colors">
                                                <?= !empty($sedeData['foto_sede']) ? 'Imagen actual cargada' : 'Ningún archivo seleccionado' ?>
                                            </span>
                                        </div>
                                        <p class="mt-2 text-[12.5px] text-slate-500 dark:text-slate-400/80 transition-colors">Sube una imagen en formato JPG, PNG o WEBP.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-4">
                    <a href="/Clinica_Saas/sedes" class="flex items-center gap-2 px-5 py-2.5 font-medium text-sm rounded-lg transition-colors shadow-sm" style="background-color: #ef4444; color: white;">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                        Cancelar
                    </a>
                    <button type="submit" id="btn-save-sede" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Guardar Cambios</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/sede.css?v=<?= assetVersion('public/assets/css/sede.css') ?>">
<script src="/Clinica_Saas/public/assets/js/sede.js?v=<?= assetVersion('public/assets/js/sede.js') ?>"></script>

