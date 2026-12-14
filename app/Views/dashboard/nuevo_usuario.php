<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="user-plus"></i>
            <div>
                <h2><?= !empty($usuarioData) ? 'Editar Usuario' : 'Nuevo Usuario' ?></h2>
                <p><?= !empty($usuarioData) ? 'Actualice los datos de acceso al sistema.' : 'Complete los datos para crear un nuevo usuario de acceso.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/usuarios" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-usuario" action="/Clinica_Saas/nuevo-usuario/guardar" method="post" autocomplete="off">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token() ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuarioData['id_usuario'] ?? '') ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Credenciales de Acceso</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Datos requeridos para iniciar sesión en el sistema.</p>
        </div>
        <div class="w-full space-y-6">
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos Personales</h4>
                </div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid two">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Tipo de Documento</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="tipo_documento" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="DNI" <?= (isset($usuarioData['tipo_documento']) && $usuarioData['tipo_documento'] === 'DNI') ? 'selected' : '' ?>>DNI</option>
                                        <option value="CE" <?= (isset($usuarioData['tipo_documento']) && $usuarioData['tipo_documento'] === 'CE') ? 'selected' : '' ?>>CE</option>
                                        <option value="PASAPORTE" <?= (isset($usuarioData['tipo_documento']) && $usuarioData['tipo_documento'] === 'PASAPORTE') ? 'selected' : '' ?>>PASAPORTE</option>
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
                                <input name="numero_documento" autofocus value="<?= htmlspecialchars($usuarioData['numero_documento'] ?? '') ?>" placeholder="Tu número de documento" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" autocomplete="new-password">
                                <button type="button" id="btn-buscar-reniec-usr" class="h-full px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="historia-grid three">
                        <?= renderInput('Nombres', 'nombres', 'user', 'Nombres del usuario', 'text', 'value="' . htmlspecialchars($usuarioData['nombres'] ?? '') . '" autocomplete="new-password" required'); ?>
                        <?= renderInput('Apellidos', 'apellidos', 'user', 'Apellidos del usuario', 'text', 'value="' . htmlspecialchars($usuarioData['apellidos'] ?? '') . '" autocomplete="new-password" required'); ?>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Sexo</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="user-check" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="sexo" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="">Seleccione...</option>
                                        <option value="M" <?= (isset($usuarioData['sexo']) && $usuarioData['sexo'] === 'M') ? 'selected' : '' ?>>Masculino</option>
                                        <option value="F" <?= (isset($usuarioData['sexo']) && $usuarioData['sexo'] === 'F') ? 'selected' : '' ?>>Femenino</option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="historia-grid two">
                        <?= renderInput('Correo Electrónico', 'email', 'mail', 'ejemplo@clinisaas.com', 'email', 'value="' . htmlspecialchars($usuarioData['email'] ?? '') . '" autocomplete="new-password" required'); ?>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Contraseña <?= !empty($usuarioData) ? '(Dejar en blanco para mantener)' : '' ?></label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="lock" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input type="password" name="password" placeholder="Ingrese contraseña" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" autocomplete="new-password" <?= empty($usuarioData) ? 'required' : '' ?>>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-slate-50/70 dark:bg-[#0f172a]/50 border border-[#e2e8f0] dark:border-slate-700/50 rounded-xl p-5 transition-colors">
                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-3 transition-colors">Foto de Perfil</label>
                <div class="flex items-center gap-4">
                    <div id="avatar-preview-container" class="w-16 h-16 rounded-full border border-slate-200 dark:border-slate-600 shadow-sm bg-white dark:bg-slate-800 overflow-hidden shrink-0 flex items-center justify-center text-slate-400 transition-colors">
                        <?php if (!empty($usuarioData['foto'])): ?>
                            <img id="avatar-preview-img" src="/Clinica_Saas/public/uploads/avatars/<?= htmlspecialchars($usuarioData['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil" class="w-full h-full object-cover">
                            <div id="avatar-placeholder-icon" style="display: none;"><i data-lucide="user"></i></div>
                        <?php else: ?>
                            <img id="avatar-preview-img" src="" alt="Foto de perfil" class="w-full h-full object-cover" style="display: none;">
                            <div id="avatar-placeholder-icon"><i data-lucide="user"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="foto_base64" id="foto_base64">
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
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Asignación</h4>
                </div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid three">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Rol de Usuario</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="shield" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="tipo_usuario" required class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="">Seleccione un rol...</option>
                                        <?php if (!empty($isSuperadmin)): ?>
                                            <option value="SUPERADMIN" <?= (isset($usuarioData['tipo_usuario']) && $usuarioData['tipo_usuario'] === 'SUPERADMIN') ? 'selected' : '' ?>>Super Administrador</option>
                                            <option value="TENANT" <?= (isset($usuarioData['tipo_usuario']) && $usuarioData['tipo_usuario'] === 'TENANT') ? 'selected' : '' ?>>Dueño de Clínica</option>
                                        <?php endif; ?>
                                        <option value="MEDICO" <?= (isset($usuarioData['tipo_usuario']) && $usuarioData['tipo_usuario'] === 'MEDICO') ? 'selected' : '' ?>>Médico</option>
                                        <option value="RECEPCIONISTA" <?= (isset($usuarioData['tipo_usuario']) && $usuarioData['tipo_usuario'] === 'RECEPCIONISTA') ? 'selected' : '' ?>>Recepcionista</option>
                                        <option value="CAJERO" <?= (isset($usuarioData['tipo_usuario']) && $usuarioData['tipo_usuario'] === 'CAJERO') ? 'selected' : '' ?>>Cajero</option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Sede</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="building-2" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="sede_id" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="">Ninguna o Global</option>
                                        <?php if (!empty($clinicBranches)): foreach ($clinicBranches as $branch): ?>
                                                <option value="<?= $branch['id_sede'] ?>" <?= (isset($usuarioData['sede_id']) && (int)$usuarioData['sede_id'] === (int)$branch['id_sede']) ? 'selected' : '' ?>><?= htmlspecialchars($branch['nombre']) ?></option>
                                        <?php endforeach;
                                        endif; ?>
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
                                        <option value="ACTIVO" <?= (isset($usuarioData['estado']) && $usuarioData['estado'] === 'ACTIVO') ? 'selected' : '' ?>>ACTIVO</option>
                                        <option value="INACTIVO" <?= (isset($usuarioData['estado']) && $usuarioData['estado'] === 'INACTIVO') ? 'selected' : '' ?>>INACTIVO</option>
                                        <option value="CESADO" <?= (isset($usuarioData['estado']) && $usuarioData['estado'] === 'CESADO') ? 'selected' : '' ?>>CESADO</option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden" id="seccion-medica" style="display: none;">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información Médica</h4>
                </div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid three">
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Tipo Profesional</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="award" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="tipo_profesional" id="tipo_profesional" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" data-placeholder="Seleccione tipo">
                                        <option value=""></option>
                                        <?php foreach ($tiposProfesionales ?? [] as $tipo): ?>
                                            <option value="<?= htmlspecialchars((string)$tipo['nombre']) ?>"><?= htmlspecialchars((string)$tipo['nombre']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div style="grid-column: span 2;" id="contenedor-especialidad">
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Especialidad Asignada</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="book-open" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="especialidades[]" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" data-placeholder="Seleccione la especialidad">
                                        <option value=""></option>
                                        <?php foreach ($todasEspecialidades ?? [] as $esp): ?>
                                            <option value="<?= (int) $esp['id_especialidad'] ?>"><?= htmlspecialchars((string) $esp['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Colegio Profesional</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="award" class="w-[18px] h-[18px]"></i>
                                </span>
                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                    <select name="colegio_profesional" id="colegio_profesional" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                        <option value="CMP" <?= (isset($medicoData['colegio_profesional']) && $medicoData['colegio_profesional'] === 'CMP') ? 'selected' : '' ?>>CMP</option>
                                        <option value="COP" <?= (isset($medicoData['colegio_profesional']) && $medicoData['colegio_profesional'] === 'COP') ? 'selected' : '' ?>>COP</option>
                                        <option value="CPSP" <?= (isset($medicoData['colegio_profesional']) && $medicoData['colegio_profesional'] === 'CPSP') ? 'selected' : '' ?>>CPSP</option>
                                    </select>
                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px]">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">N° Colegiatura</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a]">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="hash" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input name="numero_colegiatura" id="numero_colegiatura" value="<?= htmlspecialchars($medicoData['numero_colegiatura'] ?? '') ?>" placeholder="Ej: 12345" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1">
                            </div>
                        </div>
                        <div id="contenedor-rne">
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">RNE (Opcional)</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a]">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center">
                                    <i data-lucide="clipboard-list" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input name="rne" id="rne" value="<?= htmlspecialchars($medicoData['rne'] ?? '') ?>" placeholder="Registro de Especialidad" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/usuarios" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i> Guardar Cambios
            </button>
        </div>
    </form>
</div>
<script src="/Clinica_Saas/public/assets/js/nuevo_usuario.js?v=<?= assetVersion('public/assets/js/nuevo_usuario.js') ?>"></script>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">