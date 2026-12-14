<?php require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="stethoscope"></i>
            <div>
                <h2><?= !empty($servicioData) ? 'Editar Servicio' : 'Registro de Servicio' ?></h2>
                <p><?= !empty($servicioData) ? 'Actualice los datos del servicio.' : 'Complete los datos para registrar un nuevo servicio.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/servicios" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-servicio" autocomplete="off">
        <input type="hidden" name="id_servicio" value="<?= htmlspecialchars((string)($servicioData['id_servicio'] ?? '')) ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos del Servicio</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Registre prestaciones asistenciales independientes, como hospitalización o ambulancia. Para consultas por especialidad use Especialidades; para actos clínicos específicos use Procedimientos.</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid three">
                    <?= renderInput('Código', 'codigo', 'barcode', 'Generado automáticamente', 'text', 'maxlength="30" value="' . htmlspecialchars((string)($servicioData['codigo'] ?? $codigoNuevo ?? '')) . '"' . (empty($servicioData) ? ' readonly tabindex="-1"' : '')) ?>
                    <?php $sunatProductCode = $servicioData['codigo_sunat'] ?? ''; require __DIR__.'/../components/sunat_product_field.php'; ?>
                    <?= renderInput('Nombre', 'nombre', 'heart-pulse', 'Ingrese nombre del servicio', 'text', 'maxlength="150" value="' . htmlspecialchars((string)($servicioData['nombre'] ?? '')) . '"') ?>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Área</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                            <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="building-2" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center">
                                <select name="area_id" class="historia-select2 w-full bg-transparent outline-none" required>
                                    <?php foreach ($areas as $area): ?>
                                        <option value="<?= $area['id_area'] ?>" <?= ((int)($servicioData['area_id'] ?? 0) === (int)$area['id_area'] ? 'selected' : '') ?>><?= htmlspecialchars($area['nombre']) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <span class="pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                    <?php if (BillingPresentation::showsSunat()): require_once __DIR__.'/../../Services/AfectacionFiscal.php'; ?>
                    <div class="servicio-afectacion-field">
                        <?= renderSelect('Afectación tributaria','afectacion_igv','calculator',AfectacionFiscal::options($servicioData['afectacion_igv'] ?? null)) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="historia-grid three">
                    <?php
                    $selectField = function ($label, $name, $icon, $options, $selected) {
                    ?>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5"><?= $label ?></label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="<?= $icon ?>" class="w-[18px] h-[18px]"></i></span>
                                <div class="flex-1 ml-1 relative flex items-center">
                                    <select name="<?= $name ?>" class="historia-select2 w-full bg-transparent outline-none">
                                        <?php foreach ($options as $option): ?>
                                            <option value="<?= htmlspecialchars((string)$option['codigo']) ?>" <?= ((string)$selected === (string)$option['codigo']) ? 'selected' : '' ?>><?= htmlspecialchars((string)$option['nombre']) ?></option>
                                        <?php endforeach ?>
                                    </select>
                                    <span class="pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                                </div>
                            </div>
                        </div>
                    <?php
                    };
                    $especialidadesOptions = [['codigo'=>'','nombre'=>'Sin asignar']];
                    foreach ($especialidadesServicio ?? [] as $esp) {
                        $especialidadesOptions[] = ['codigo'=>(string)$esp['id_especialidad'],'nombre'=>$esp['nombre']];
                    }
                    $selectField('Especialidad asistencial','especialidad_id','badge-plus',$especialidadesOptions,$servicioData['especialidad_id'] ?? '');
                    $selectField('Tipo', 'tipo', 'stethoscope', $tiposServicio ?? [], $servicioData['tipo'] ?? 'CONSULTA_EXTERNA');
                    $selectField('Formulario', 'tipo_formulario_atencion', 'clipboard-list', $formulariosAtencion ?? [], $servicioData['tipo_formulario_atencion'] ?? 'GENERAL');
                    $estadosOptions = array_map(fn($estado) => ['codigo' => (string)$estado['valor'], 'nombre' => $estado['nombre']], $estadosServicio ?? []);
                    $selectField('Estado', 'estado', 'shield-check', $estadosOptions, (string)($servicioData['estado'] ?? 1));
                    ?>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/servicios" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a>
            <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/nuevo_servicio.css?v=<?= assetVersion('public/assets/css/nuevo_servicio.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nuevo_servicio.js?v=<?= assetVersion('public/assets/js/nuevo_servicio.js') ?>&rev=4"></script>
