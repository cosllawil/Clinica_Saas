<?php require_once __DIR__.'/../../Core/VisibleText.php'; require_once __DIR__ . '/../components/form_components.php'; ?>
<div class="historia-page">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern"></div>
        <div class="perfil-page-banner__content">
            <i data-lucide="coins"></i>
            <div>
                <h2><?= !empty($tarifaData) ? 'Editar Tarifa' : 'Registro de Tarifa' ?></h2>
                <p><?= !empty($tarifaData) ? 'Actualice los datos de la tarifa.' : 'Complete los datos para registrar una nueva tarifa.' ?></p>
            </div>
        </div>
        <a href="/Clinica_Saas/tarifas" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <form class="historia-card relative" id="form-tarifa" autocomplete="off" novalidate>
        <input type="hidden" name="id_tarifa" value="<?= htmlspecialchars((string)($tarifaData['id_tarifa'] ?? '')) ?>">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES) ?>">
        <div class="historia-section-title">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Datos de la Tarifa</h3>
            <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Seleccione el catálogo que corresponde a la prestación: consulta por especialidad, atención por servicio, procedimiento o insumo. Evite cobrar dos veces la misma prestación.</p>
        </div>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
            <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información General</h4>
            </div>
            <div class="p-5 historia-fields">
                <div class="historia-grid four">
                    <?php ob_start(); ?>
                    <?php foreach ($tiposPrestacion as $tipo): $key=$tipo['codigo']; ?>
                        <option value="<?= htmlspecialchars($key) ?>" <?= $tipoActual===$key?'selected':'' ?>><?= htmlspecialchars(VisibleText::format($tipo['nombre']).' — '.(match($tipo['origen_catalogo']){'consulta'=>'Especialidades','atencion'=>'Servicios','procedimiento'=>'Procedimientos','insumo'=>'Insumos',default=>'Catálogo'})) ?></option>
                    <?php endforeach; ?>
                    <?= renderSelect('Tipo de prestación', 'tipo', 'list', ob_get_clean()) ?>
                        <?= renderSelect('Prestación', 'item_id', 'clipboard-list', '<option value="">Seleccionar...</option>', 'required') ?>
                        <?php foreach($catalogos as $key=>$items): ?>
                            <template id="catalogo-<?= $key ?>">
                                <option value="">Seleccionar...</option>
                                <?php foreach($items as $item): ?>
                                    <option value="<?= (int)$item['id'] ?>" <?= $tipoActual===$key && $itemActual===(int)$item['id']?'selected':'' ?>><?= htmlspecialchars(VisibleText::format($item['nombre'])) ?></option>
                                <?php endforeach; ?>
                            </template>
                        <?php endforeach; ?>
                    <?php ob_start(); ?>
                    <option value="">Todas las modalidades</option>
                    <?php foreach($modalidades as $modalidad): ?>
                        <option value="<?= htmlspecialchars($modalidad,ENT_QUOTES,'UTF-8') ?>" <?= $modalidadActual===$modalidad?'selected':'' ?>><?= htmlspecialchars(VisibleText::format($modalidad),ENT_QUOTES,'UTF-8') ?></option>
                    <?php endforeach; ?>
                    <?= renderSelect('Modalidad de atención','modalidad_atencion','stethoscope',ob_get_clean()) ?>
                    <div>
                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Financiador (Opcional)</label>
                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                            <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="shield-check" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 ml-1 relative flex items-center">
                                <select name="financiador_id" class="historia-select2 w-full bg-transparent outline-none">
                                    <option value="" <?= empty($tarifaData['financiador_id']) ? 'selected' : '' ?>>General (sin cobertura)</option>
                                    <?php foreach ($financiadores as $finan): ?>
                                        <option value="<?= $finan['id_financiador'] ?>" <?= ((int)($tarifaData['financiador_id'] ?? 0) === (int)$finan['id_financiador'] ? 'selected' : '') ?>><?= htmlspecialchars(VisibleText::format($finan['nombre'])) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <span class="pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="historia-grid four">
                    <?= renderInput('Precio (S/.)', 'precio', 'coins', 'Ej. 150.00', 'number', 'step="0.01" min="0" required value="' . htmlspecialchars((string)($tarifaData['precio'] ?? '')) . '"') ?>
                    <?php ob_start(); ?>
                    <option value="general" <?= $sedeSeleccionada==='general'?'selected':'' ?>>Toda la clínica</option>
                    <?php foreach ($sedesTarifa as $sede): ?>
                        <option value="<?= (int)$sede['id_sede'] ?>" <?= $sedeSeleccionada===(string)$sede['id_sede']?'selected':'' ?>><?= htmlspecialchars(VisibleText::format($sede['nombre']), ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                    <?= renderSelect('Ámbito', 'ambito', 'building-2', ob_get_clean()) ?>
                    <?= renderInput('Cobertura (%)', 'cobertura', 'shield-check', '0.00', 'number', 'step="0.01" min="0" max="100" required value="' . htmlspecialchars((string)($tarifaData['cobertura'] ?? '0')) . '"') ?>
                    <?= renderInput('Copago fijo (opcional, S/)', 'copago_fijo', 'coins', 'Sin copago fijo', 'number', 'step="0.01" min="0" value="' . htmlspecialchars((string)($tarifaData['copago_fijo'] ?? '')) . '"') ?>
                </div>

                <div>
                    <label id="tarifa-resumen-label" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Resumen de cobertura</label>
                    <div id="tarifa-resumen" class="tarifa-resumen-control flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] text-sm text-[#243b5e] dark:text-slate-200" role="status" aria-labelledby="tarifa-resumen-label" aria-live="polite">Paciente: S/ 0.00 · Financiador: S/ 0.00</div>
                </div>
                <div class="historia-grid three">
                    <?= renderInput('Vigencia Desde', 'vigencia_desde', 'calendar', 'Fecha de inicio', 'date', 'required value="' . htmlspecialchars((string)($tarifaData['vigencia_desde'] ?? date('Y-m-d'))) . '"') ?>
                    <?= renderInput('Vigencia Hasta (Opcional)', 'vigencia_hasta', 'calendar-off', 'Fecha de fin', 'date', 'value="' . htmlspecialchars((string)($tarifaData['vigencia_hasta'] ?? '')) . '"') ?>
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
                                            <option value="<?= htmlspecialchars((string)$option['codigo']) ?>" <?= ((string)$selected === (string)$option['codigo']) ? 'selected' : '' ?>><?= htmlspecialchars(VisibleText::format((string)$option['nombre'])) ?></option>
                                        <?php endforeach ?>
                                    </select>
                                    <span class="pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                                </div>
                            </div>
                        </div>
                    <?php
                    };
                    $estadosOptions = array_map(fn($estado) => ['codigo' => (string)$estado['valor'], 'nombre' => $estado['nombre']], $estadosTarifa ?? []);
                    $selectField('Estado', 'estado', 'shield-check', $estadosOptions, (string)($tarifaData['estado'] ?? 1));
                    ?>
                </div>
            </div>
        </div>
        <div class="historia-actions">
            <a href="/Clinica_Saas/tarifas" class="btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a>
            <button type="button" id="btn-submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button>
        </div>
    </form>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/nueva_tarifa.css?v=<?= assetVersion('public/assets/css/nueva_tarifa.css') ?>">
<script src="/Clinica_Saas/public/assets/js/nueva_tarifa.js?v=<?= assetVersion('public/assets/js/nueva_tarifa.js') ?>&rev=2"></script>