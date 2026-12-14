<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="user-cog"></i>
            <div>
                <h2><?= !empty($cargoData) ? 'Editar Cargo' : 'Registrar Cargo' ?></h2>
                <p>Complete los datos para registrar un nuevo cargo.</p>
            </div>
        </div>
        <a href="/Clinica_Saas/cargos" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form id="form-cargo" class="historia-card relative" autocomplete="off">
        <input type="hidden" name="id_cargo" value="<?= htmlspecialchars($cargoData['id_cargo'] ?? '') ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos del Cargo</h3>
            <p class="text-[13.5px] text-slate-500">Defina el código, nombre y estado del cargo.</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-slate-800 dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <?= renderInput('Código', 'codigo', 'barcode', 'Generado automáticamente', 'text', 'autocomplete="off" maxlength="30" value="' . htmlspecialchars($cargoData['codigo'] ?? $codigoNuevo ?? '') . '"' . (empty($cargoData) ? ' readonly tabindex="-1"' : '')) ?>
                    <?= renderInput('Nombre', 'nombre', 'briefcase-business', 'Ingrese nombre del cargo', 'text', 'autocomplete="off" maxlength="100" value="' . htmlspecialchars($cargoData['nombre'] ?? '') . '"') ?>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estado</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                            <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="shield-check" class="w-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center">
                                <select name="estado" class="historia-select2 w-full bg-transparent outline-none">
                                    <?php foreach ($estadosCargo as $estado): ?>
                                        <option value="<?= $estado['valor'] ?>" <?= ((int)($cargoData['estado'] ?? 1) === (int)$estado['valor'] ? 'selected' : '') ?>><?= htmlspecialchars($estado['nombre']) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <span class="pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/cargos" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a>
            <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nuevo_cargo.js?v=<?= assetVersion('public/assets/js/nuevo_cargo.js') ?>"></script>