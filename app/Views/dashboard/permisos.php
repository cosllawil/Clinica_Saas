<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="paciente-wrapper" id="permisos-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="shield"></i>
            <div>
                <h2>Gestión de Permisos</h2>
                <p>Asigna o revoca permisos a los diferentes roles del sistema.</p>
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
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 pb-4">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Matriz de Permisos por Rol</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Seleccione un rol y active los permisos que desea otorgarle.</p>
            </div>
            <form action="/Clinica_Saas/guardar-permisos" method="POST" id="form-permisos">
                <div class="mb-6 max-w-md">
                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Seleccione el Rol:</label>
                    <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                        <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="shield" class="w-[18px]"></i></span>
                        <div class="flex-1 ml-1 relative flex items-center">
                            <select name="rol_id" id="rol_id" class="historia-select2 w-full bg-transparent outline-none">
                                <?php if (!empty($roles)): ?>
                                    <?php foreach ($roles as $rol): ?>
                                        <option value="<?= htmlspecialchars((string)$rol['id']) ?>" <?= (isset($rol_id) && $rol_id == $rol['id']) ? 'selected' : '' ?>><?= htmlspecialchars((string)$rol['nombre']) ?></option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">No hay roles disponibles</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php if (!empty($modulos)): ?>
                        <?php foreach ($modulos as $modulo_nombre => $permisos_modulo): ?>
                            <div class="border border-slate-200 dark:border-slate-700 rounded-lg overflow-hidden">
                                <div class="bg-slate-50 dark:bg-slate-800 px-4 py-3 border-b border-slate-200 dark:border-slate-700 font-semibold text-slate-700 dark:text-slate-200 flex items-center gap-2">
                                    <?= htmlspecialchars((string)$modulo_nombre) ?>
                                </div>
                                <div class="p-4 space-y-4">
                                    <?php foreach ($permisos_modulo as $permiso): ?>
                                        <label class="flex items-center justify-between cursor-pointer group">
                                            <span class="text-[14px] text-slate-600 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors"><?= htmlspecialchars((string)$permiso['nombre']) ?></span>
                                            <div class="flex items-center">
                                                <?php $p_id = $permiso['id_permiso'] ?? $permiso['id'] ?? ''; ?>
                                                <input type="checkbox" name="permisos[]" value="<?= htmlspecialchars((string)$p_id) ?>" class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer transition-colors" <?= (isset($permisos_asignados) && is_array($permisos_asignados) && in_array($p_id, $permisos_asignados)) ? 'checked' : '' ?>>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-full p-4 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg">No se encontraron permisos en la base de datos.</div>
                    <?php endif; ?>
                </div>
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2.5 px-6 rounded-lg transition-all duration-200">
                        <i data-lucide="save" class="w-[18px]"></i>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<script src="/Clinica_Saas/public/assets/js/permisos.js?v=<?= assetVersion('public/assets/js/permisos.js') ?>"></script>