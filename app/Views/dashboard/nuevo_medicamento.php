<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="pill"></i>
            <div>
                <h2><?= !empty($medicamentoData) ? 'Editar Medicamento' : 'Registro de Medicamento' ?></h2>
                <p><?= !empty($medicamentoData) ? 'Actualice los datos del medicamento.' : 'Complete los datos para registrar un nuevo medicamento.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/medicamentos" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-medicamento" autocomplete="off" novalidate data-catalog-form="medicamento" data-required-fields="med_CodMed:Código,med_Nombre:Medicamento,med_Concen:Concentración,med_Costo:Costo,stock_minimo:Stock mínimo">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="uuid" value="<?= htmlspecialchars((string)($medicamentoData['uuid'] ?? '')) ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos del Medicamento</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Complete los datos del medicamento.</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three catalog-fields-layout">
                    <?= renderInput('Código', 'med_CodMed', 'barcode', 'Ej. MED-01', 'text', 'maxlength="50" required value="' . htmlspecialchars((string)($medicamentoData['med_CodMed'] ?? ''), ENT_QUOTES, 'UTF-8') . '"') ?>
                    <?php $sunatProductCode = $medicamentoData['codigo_sunat'] ?? ''; require __DIR__.'/../components/sunat_product_field.php'; ?>
                    <?= renderInput('Medicamento', 'med_Nombre', 'pill', 'Nombre del medicamento', 'text', 'maxlength="200" required value="' . htmlspecialchars((string)($medicamentoData['med_Nombre'] ?? ''), ENT_QUOTES, 'UTF-8') . '"') ?>
                    <?= renderInput('Forma farmacéutica', 'med_FormaFarmaceutica', 'pill', 'Ej. Tableta', 'text', 'maxlength="100" value="' . htmlspecialchars((string)($medicamentoData['med_FormaFarmaceutica'] ?? ''), ENT_QUOTES, 'UTF-8') . '"') ?>
                    <?= renderInput('Presentación', 'med_Presen', 'package', 'Ej. Caja', 'text', 'maxlength="120" value="' . htmlspecialchars((string)($medicamentoData['med_Presen'] ?? ''), ENT_QUOTES, 'UTF-8') . '"') ?>
                    <?= renderInput('Concentración', 'med_Concen', 'flask-conical', 'Ej. 500 mg', 'text', 'maxlength="100" value="' . htmlspecialchars((string)($medicamentoData['med_Concen'] ?? ''), ENT_QUOTES, 'UTF-8') . '"') ?>
                    <?= renderInput('Costo', 'med_Costo', 'badge-dollar-sign', '0.00', 'number', 'step="0.01" min="0" max="9999999999.99" required value="' . htmlspecialchars((string)($medicamentoData['med_Costo'] ?? '0'), ENT_QUOTES, 'UTF-8') . '"') ?>
                    <?= renderInput('Stock mínimo', 'stock_minimo', 'boxes', '0', 'number', 'step="1" min="0" max="2147483647" required value="' . htmlspecialchars((string)($medicamentoData['stock_minimo'] ?? '0'), ENT_QUOTES, 'UTF-8') . '"') ?>
                    <?= renderSelect('Condición de venta', 'requiere_receta', 'file-check', '<option value="1"' . ((int)($medicamentoData['requiere_receta'] ?? 1) === 1 ? ' selected' : '') . '>Requiere receta</option><option value="0"' . ((int)($medicamentoData['requiere_receta'] ?? 1) === 0 ? ' selected' : '') . '>Venta libre</option>', 'required') ?>
                    <?php $catalogEstado = $medicamentoData['estado'] ?? 1; $catalogEstadoId = 'medicamento-estado'; require __DIR__ . '/_catalog_estado.php'; ?>
                    <?php if (BillingPresentation::showsSunat()): require_once __DIR__.'/../../Services/AfectacionFiscal.php'; ?>
                        <?= renderSelect('Afectación tributaria','afectacion_igv','calculator',AfectacionFiscal::options($medicamentoData['afectacion_igv'] ?? null)) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/medicamentos" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a>
            <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-form.css?v=<?= assetVersion('public/assets/css/catalog-form.css') ?>">
<script src="/Clinica_Saas/public/assets/js/catalog-form.js?v=<?= assetVersion('public/assets/js/catalog-form.js') ?>"></script>
