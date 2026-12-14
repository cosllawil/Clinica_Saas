<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="layout-list"></i>
            <div>
                <h2><?= !empty($areaData) ? 'Editar Área' : 'Registro de Área' ?></h2>
                <p><?= !empty($areaData) ? 'Actualice los datos del área clínica.' : 'Complete los datos para registrar una nueva área.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/areas" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg> Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-area" action="#" method="post" autocomplete="off">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_area" value="<?= htmlspecialchars((string)($areaData['id_area'] ?? '')) ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos del Área</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Defina el código, nombre y estado del área usada.</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <?= renderInput('Código', 'codigo', 'barcode', 'Generado automáticamente', 'text', 'maxlength="30" value="' . htmlspecialchars((string)($areaData['codigo'] ?? $codigoNuevo ?? '')) . '"' . (empty($areaData) ? ' readonly tabindex="-1"' : '')); ?>
                    <?= renderInput('Nombre', 'nombre', 'building-2', 'Ingrese nombre del área', 'text', 'maxlength="150" value="' . htmlspecialchars((string)($areaData['nombre'] ?? '')) . '"'); ?>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="shield-check" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                <?php $estadoArea = (int)($areaData['estado'] ?? 1); ?>
                                <select name="estado" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <?php foreach (($estadosArea ?? []) as $estado): ?>
                                        <?php $valorEstado = (int)$estado['valor']; ?>
                                        <option value="<?= $valorEstado ?>" <?= $estadoArea === $valorEstado ? 'selected' : '' ?>><?= htmlspecialchars((string)$estado['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Descripción</label>
                    <div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="min-height: 109px;">
                        <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors" style="padding-top: 9px; margin-right: 4px;">
                            <i data-lucide="align-left" class="w-[18px] h-[18px]"></i>
                        </span>
                        <textarea name="descripcion" maxlength="255" placeholder="Ingrese una descripción breve" class="w-full border-0 outline-none focus:ring-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-2 transition-colors resize-none" style="min-height: 82px; padding: 8px 6px 6px 2px; line-height: 1.45;"><?= htmlspecialchars((string)($areaData['descripcion'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/areas" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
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
<script src="/Clinica_Saas/public/assets/js/nueva_area.js?v=<?= assetVersion('public/assets/js/nueva_area.js') ?>"></script>