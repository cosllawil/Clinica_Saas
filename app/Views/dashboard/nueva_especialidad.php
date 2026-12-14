<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="layout-list"></i>
            <div>
                <h2><?= !empty($especialidadData) ? 'Editar Especialidad' : 'Registro de Especialidad' ?></h2>
                <p><?= !empty($especialidadData) ? 'Actualice los datos de la especialidad médica.' : 'Complete los datos para registrar una nueva especialidad.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/especialidades" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-especialidad" action="#" method="post" autocomplete="off">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_especialidad" value="<?= htmlspecialchars((string)($especialidadData['id_especialidad'] ?? '')) ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos de la Especialidad</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Registre disciplinas médicas para profesionales, citas y tarifas de consulta, como Medicina General o Cardiología.</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <?= renderInput('Código', 'codigo', 'barcode', 'Generado automáticamente', 'text', 'maxlength="30" value="' . htmlspecialchars((string) ($especialidadData['codigo'] ?? $codigoNuevo ?? ''), ENT_QUOTES, 'UTF-8') . '"' . (empty($especialidadData) ? ' readonly tabindex="-1"' : '')); ?>
                    <?php $sunatProductCode = $especialidadData['codigo_sunat'] ?? ''; require __DIR__.'/../components/sunat_product_field.php'; ?>
                    <?= renderInput('Nombre', 'nombre', 'building-2', 'Ingrese nombre de la especialidad', 'text', 'maxlength="150" value="' . htmlspecialchars((string)($especialidadData['nombre'] ?? '')) . '"'); ?>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Estado</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                <i data-lucide="shield-check" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                <?php $estadoEspecialidad = (int)($especialidadData['estado'] ?? 1); ?>
                                <select name="estado" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none">
                                    <?php foreach (($estadosEspecialidad ?? []) as $estado): ?>
                                        <?php $valorEstado = (int)$estado['valor']; ?>
                                        <option value="<?= $valorEstado ?>" <?= $estadoEspecialidad === $valorEstado ? 'selected' : '' ?>><?= htmlspecialchars((string)$estado['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php if (BillingPresentation::showsSunat()): require_once __DIR__.'/../../Services/AfectacionFiscal.php'; ?>
                    <div class="min-w-0 sm:col-span-2">
                        <?= renderSelect('Afectación tributaria','afectacion_igv','calculator',AfectacionFiscal::options($especialidadData['afectacion_igv'] ?? null)) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Descripción</label>
                    <div class="flex items-start border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" style="min-height: 109px;">
                        <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center mt-0.5 transition-colors">
                            <i data-lucide="align-left" class="w-[18px] h-[18px]"></i>
                        </span>
                        <textarea name="descripcion" placeholder="Describa la especialidad médica..." class="flex-1 ml-1 bg-transparent border-none outline-none resize-none text-[14px] text-slate-700 dark:text-slate-200 w-full" rows="3" style="min-height: 80px;"><?= htmlspecialchars((string)($especialidadData['descripcion'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/especialidades" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i> Cancelar
            </a>
            <button type="submit" id="btn-guardar" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i> <span class="btn-text">Guardar Cambios</span>
            </button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nueva_especialidad.js?v=<?= assetVersion('public/assets/js/nueva_especialidad.js') ?>"></script>