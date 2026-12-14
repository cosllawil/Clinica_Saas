<?php
$isProfileComplete = !empty($userData['dni']) && !empty($userData['nombres']) && !empty($userData['apellidos']) && !empty($userData['sexo']);
?>
<div style="padding-top: 1px; padding-bottom: 24px;" id="perfil-container" data-perfil-completo="<?= $isProfileComplete ? 'true' : 'false' ?>" data-is-superadmin="<?= ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN' ? 'true' : 'false' ?>">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
            <div>
                <h2>Mi Perfil</h2>
                <p>Actualiza tus datos personales y preferencias del sistema.</p>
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
    <div class="bg-white dark:bg-[#1e293b] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-slate-700/50 overflow-hidden w-full relative transition-colors">
        <div id="perfil-loading-overlay" class="fixed inset-0 hidden flex-col items-center justify-center transition-all duration-300" style="position: fixed; inset: 0; z-index: 99999; width: 100vw; height: 100vh; background: rgba(31, 41, 55, .50); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);">
            <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
                <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
                <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Buscando en reniec...</span>
            </div>
        </div>
        <form id="form-perfil" action="/Clinica_Saas/perfil" method="POST" enctype="multipart/form-data" autocomplete="off" novalidate onsubmit="return validarFormularioPerfil(event)">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <div class="p-6 md:p-8 space-y-6">
                <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 transition-colors" style="padding-bottom: 1.5rem;">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Información Personal</h3>
                    <p class="text-[13.5px] text-slate-500 dark:text-slate-400 mt-1">Actualice los datos básicos de identificación para su perfil de usuario.</p>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos personales</h4>
                    </div>
                    <div class="p-5 flex flex-col gap-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Tipo de Documento</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                        <select name="tipo_documento" id="tipo_doc_perfil" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" required>
                                            <option value="DNI" <?= (isset($userData['tipo_documento']) && $userData['tipo_documento'] === 'DNI') ? 'selected' : '' ?>>DNI</option>
                                            <option value="CARNET DE EXTRANJERIA" <?= (isset($userData['tipo_documento']) && $userData['tipo_documento'] === 'CARNET DE EXTRANJERIA') ? 'selected' : '' ?>>CARNET DE EXTRANJERÍA</option>
                                            <option value="PASAPORTE" <?= (isset($userData['tipo_documento']) && $userData['tipo_documento'] === 'PASAPORTE') ? 'selected' : '' ?>>PASAPORTE</option>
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
                                    <input type="text" name="dni" id="num_doc_perfil" value="<?= htmlspecialchars($userData['dni'] ?? '', ENT_QUOTES, 'UTF-8') ?>" autofocus class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" placeholder="Tu número de documento" autocomplete="off" maxlength="8" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    <button type="button" id="btn-buscar-reniec-perfil" onclick="validarDNIBuscar()" class="h-full px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                        <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                        Buscar
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Nombres</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="user" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" name="nombres" value="<?= htmlspecialchars($userData['nombres'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" placeholder="Tus nombres" autocomplete="off" title="Solo se permiten letras" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '').replace(/(?:^|\s)\S/g, function(a) { return a.toUpperCase(); });">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Apellidos</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="users" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" name="apellidos" value="<?= htmlspecialchars($userData['apellidos'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" placeholder="Tus apellidos" autocomplete="off" title="Solo se permiten letras" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '').replace(/(?:^|\s)\S/g, function(a) { return a.toUpperCase(); });">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Correo Electrónico</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="mail" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="email" value="<?= htmlspecialchars($userData['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" readonly class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-400 bg-transparent ml-1 transition-colors" autocomplete="off">
                                </div>
                                <p class="mt-1.5 text-[12.5px] text-slate-500 dark:text-slate-400/80 flex items-center transition-colors"><i data-lucide="info" class="w-3.5 h-3.5 mr-1 text-slate-400 dark:text-slate-500"></i> El correo no se puede modificar porque se utiliza para iniciar sesión.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-2">
                    <div class="bg-slate-50/70 dark:bg-[#0f172a]/50 border border-[#e2e8f0] dark:border-slate-700/50 rounded-xl p-5 transition-colors">
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-3 transition-colors">Foto de Perfil</label>
                        <div class="flex items-center gap-4">
                            <div id="avatar-preview-container" class="w-16 h-16 rounded-full border border-slate-200 dark:border-slate-600 shadow-sm bg-white dark:bg-slate-800 overflow-hidden shrink-0 flex items-center justify-center text-slate-400 transition-colors">
                                <?php if (!empty($userData['foto'])): ?>
                                    <img id="avatar-preview-img" src="/Clinica_Saas/public/uploads/avatars/<?= htmlspecialchars($userData['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil" class="w-full h-full object-cover cursor-pointer hover:opacity-80 transition-opacity" onclick="openPhotoModal()">
                                    <div id="avatar-placeholder-icon" style="display: none;"><i data-lucide="user"></i></div>
                                <?php else: ?>
                                    <img id="avatar-preview-img" src="" alt="Foto de perfil" class="w-full h-full object-cover cursor-pointer hover:opacity-80 transition-opacity" style="display: none;" onclick="openPhotoModal()">
                                    <div id="avatar-placeholder-icon"><i data-lucide="user"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <input type="file" name="foto" id="foto_perfil_input" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="previewProfileImage(this)">
                                    <label for="foto_perfil_input" class="cursor-pointer flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border-[1.5px] border-[#d7e0eb] dark:border-slate-700 hover:bg-[#f1f5f9] dark:hover:bg-slate-700 dark:hover:border-blue-500 text-[#243b5e] dark:text-slate-200 text-[13px] font-semibold rounded-lg transition-all duration-200 shadow-sm">
                                        <i data-lucide="image-plus" class="w-4 h-4 text-blue-600 dark:text-blue-500"></i>
                                        Elegir imagen...
                                    </label>
                                    <span id="file_name_display" class="text-[13px] text-slate-500 dark:text-slate-400 font-medium truncate max-w-[200px] transition-colors">Ningún archivo seleccionado</span>
                                </div>
                                <p class="mt-2 text-[12.5px] text-slate-500 dark:text-slate-400/80 transition-colors">Sube una imagen en formato JPG, PNG o WEBP.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Preferencias</h4>
                    </div>
                    <div class="p-5 flex flex-col gap-6">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Prefijo Profesional</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] w-full md:w-1/2 transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="stethoscope" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select id="select2-prefijo" name="sexo" class="w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="M" <?= ($userData['sexo'] ?? 'M') === 'M' ? 'selected' : '' ?> class="dark:bg-slate-800 dark:text-slate-200">Dr. (Masculino)</option>
                                        <option value="F" <?= ($userData['sexo'] ?? 'M') === 'F' ? 'selected' : '' ?> class="dark:bg-slate-800 dark:text-slate-200">Dra. (Femenino)</option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                            <p class="mt-1.5 text-[12.5px] text-slate-500 dark:text-slate-400/80 transition-colors">Define si el sistema te saludará como Dr. o Dra. en el dashboard.</p>
                        </div>
                    </div>
                </div>
                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                        <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<div id="photo-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden max-w-4xl w-full mx-4 h-[90vh] flex flex-col relative transform transition-all border border-slate-200 dark:border-slate-500" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5">
                <i data-lucide="image" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white transition-colors">Foto de Perfil</h3>
            </div>
            <button type="button" onclick="closePhotoModal()" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="flex-1 flex items-center justify-center bg-[#323639] dark:bg-[#1e293b] overflow-hidden p-6 relative transition-colors">
            <img id="photo-modal-img" src="" alt="Foto ampliada" class="max-w-full max-h-full object-contain shadow-lg dark:shadow-2xl bg-white">
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <button type="button" onclick="closePhotoModal()" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="check" class="w-4 h-4"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<script src="/Clinica_Saas/public/assets/js/perfil.js?v=<?= assetVersion('public/assets/js/perfil.js') ?>"></script>