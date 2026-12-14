<?php
require_once __DIR__ . '/../components/form_components.php';
$hasInfo = !empty($programacionInfo);
$fechaFormateada = '';
if (!empty($fechaCita)) {
    $fechaObj = DateTime::createFromFormat('Y-m-d', $fechaCita);
    if ($fechaObj) {
        $fechaFormateada = $fechaObj->format('d/m/Y');
    }
}
$horaTexto = '';
if ($hasInfo) {
    $horaInicioGet = trim($horaInicioCita ?? '');
    $horaFinGet = trim($horaFinCita ?? '');
    if (!empty($horaInicioGet) && !empty($horaFinGet)) {
        $horaTexto = date('h:i A',strtotime($horaInicioGet)) . ' - ' . date('h:i A',strtotime($horaFinGet));
    } else {
        $horaInicio = substr($programacionInfo['hora_inicio'] ?? '', 0, 5);
        $horaFin = substr($programacionInfo['hora_fin'] ?? '', 0, 5);
        $horaTexto = date('h:i A',strtotime($horaInicio)) . ' - ' . date('h:i A',strtotime($horaFin));
    }
    $medicoCompleto = trim(($programacionInfo['medico_nombres'] ?? '') . ' ' . ($programacionInfo['medico_apellidos'] ?? ''));
    $especialidad = $programacionInfo['especialidad_nombre'] ?? '';
    $consultorio = $programacionInfo['consultorio_nombre'] ?? '';
}
?>
<div class="pt-[1px] pb-6" id="nueva-cita-container">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
                <path d="M8 14h.01"></path>
                <path d="M12 14h.01"></path>
                <path d="M16 14h.01"></path>
                <path d="M8 18h.01"></path>
                <path d="M12 18h.01"></path>
                <path d="M16 18h.01"></path>
            </svg>
            <div>
                <h2>Agregar Nueva Cita</h2>
                <p>Complete la información para agendar un nuevo paciente.</p>
            </div>
        </div>
        <a href="/Clinica_Saas/citas" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver Atrás
        </a>
    </div>
    <div class="bg-white dark:bg-[#1e293b] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-slate-700/50 overflow-hidden w-full relative transition-colors mb-6">
        <form id="form-agregar-cita" method="post" action="/Clinica_Saas/citas/guardar" class="flex flex-col" novalidate>
            <input type="hidden" name="cita_token" value="<?= htmlspecialchars($citaToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" id="cita-programacion-id" name="programacion_id" value="<?= htmlspecialchars($programacionId ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" id="cita-fecha-hidden" name="fecha_cita" value="<?= htmlspecialchars($fechaCita ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (empty($esAdicional)): ?>
                <input type="hidden" id="cita-hora-hidden" name="hora_cita" value="<?= htmlspecialchars($horaInicioCita ?? substr($programacionInfo['hora_inicio'] ?? '', 0, 5), ENT_QUOTES, 'UTF-8') ?>">
            <?php else: ?>
                <input type="hidden" name="es_adicional" value="1">
            <?php endif; ?>
            <div class="p-6 md:p-8 space-y-6">
                <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom transition-colors">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white transition-colors">Información de la Cita</h3>
                    <p class="text-[13.5px] text-slate-500 dark:text-slate-400 mt-1">Verifique la disponibilidad y asigne al paciente correspondiente.</p>
                </div>
                <div class="cita-filtro-opciones" role="group" aria-label="Origen de búsqueda">
                    <label class="cita-filtro-opcion"><input type="checkbox" id="cita-buscar-sis" class="cita-filtro-check"><span>Buscar SIS</span></label>
                    <label class="cita-filtro-opcion"><input type="checkbox" id="cita-buscar-reniec" class="cita-filtro-check"><span>Buscar RENIEC</span></label>
                    <label class="cita-filtro-opcion"><input type="checkbox" id="cita-buscar-nuevo" class="cita-filtro-check"><span>Paciente nuevo</span></label>
                    <input type="hidden" name="cita_busqueda_modo" id="cita-busqueda-modo" value="">
                </div>
                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Información del Paciente</h4>
                    </div>
                    <div class="p-5 historia-fields">
                        <div class="cita-filtros-primera-fila gap-4">
                            <div id="cita-sis-modalidad-wrap" class="flex items-end gap-3 hidden">
                                <div class="w-full min-w-0 max-w-lg">
                                <?= renderSelect('Modalidad de búsqueda SIS', 'cita_sis_modalidad', 'shield-check', '<option value="dni">DNI</option><option value="ce">Carnet de Extranjería</option><option value="personal">Datos personales (Afiliación temporal)</option>', 'aria-label="Modalidad de búsqueda SIS"', 'cita-sis-modalidad-select') ?>
                                </div>
                                <div id="cita-buscar-personal-slot" class="hidden shrink-0"></div>
                            </div>
                            <div id="cita-identidad-documento" class="historia-grid cita-filtros-identidad">

                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Número de Documento</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="id-card" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" name="cita_filtro_dni" id="cita-filtro-dni" readonly aria-disabled="true" tabindex="-1" maxlength="8" inputmode="numeric" aria-label="Número de documento" placeholder="N.º documento" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                    <button type="button" id="cita-buscar-paciente" hidden disabled class="h-full shrink-0 px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors hidden items-center text-sm">
                                        <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                        Buscar
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">N.º Historia</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="folder-open" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" name="cita_filtro_hc" id="cita-filtro-hc" inputmode="numeric" aria-label="Número de historia" placeholder="Ingrese N.º Historia" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                </div>
                            </div>
                            <?= renderInput('Id Paciente', 'cita_vista_id_paciente', 'hash', 'Automático', 'text', 'data-cita-vista="1" id="cita-vista-id-paciente" readonly tabindex="-1"') ?>
                            <?= renderInput('Fecha de creación', 'cita_vista_fecha_creacion', 'calendar', 'dd/mm/aa', 'text', 'data-cita-vista="1" id="cita-vista-fecha-creacion" readonly tabindex="-1" data-fecha-sistema="' . $hoy->format('d/m/y') . '" value="' . $hoy->format('d/m/y') . '"') ?>
                            </div>
                        </div>
                        <div class="historia-grid cita-filtros-nombres">
                            <?= renderInput('Apellido Paterno', 'cita_filtro_ap', 'user', 'Apellido paterno', 'text', 'id="cita-filtro-ap" aria-label="Apellido paterno"') ?>
                            <?= renderInput('Apellido Materno', 'cita_filtro_am', 'user', 'Apellido materno', 'text', 'id="cita-filtro-am" aria-label="Apellido materno"') ?>
                            <?= renderInput('Primer Nombre', 'cita_filtro_n1', 'user', 'Primer nombre', 'text', 'id="cita-filtro-n1" aria-label="Primer nombre"') ?>
                            <?= renderInput('Segundo Nombre', 'cita_filtro_n2', 'user', 'Segundo nombre', 'text', 'id="cita-filtro-n2" aria-label="Segundo nombre"') ?>
                        </div>
                        <div class="historia-grid cita-filtros-afiliacion" style="display: none;">
                            <?= renderInput('Tipo de Afiliación', 'cita_tipo_afiliacion', 'shield-check', '-', 'text', 'id="cita-tipo-afiliacion" readonly aria-label="Tipo de afiliación"') ?>
                            <div class="cita-afiliacion-grupo" role="group" aria-labelledby="cita-afiliacion-label">
                                <label id="cita-afiliacion-label" class="block text-center text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">N.º de Afiliación SIS</label>
                                <div class="historia-grid cita-afiliacion-campos">
                                    <?php foreach ([['cita_disa', 'cita-disa', 'DISA', 'building-2'], ['cita_tipo_sis', 'cita-tipo-sis', 'Tipo', 'tag'], ['cita_afiliacion_sis', 'cita-afiliacion-sis', 'N.º Afiliación', 'credit-card']] as [$name, $id, $placeholder, $icon]): ?>
                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors">
                                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors" aria-hidden="true">
                                                <i data-lucide="<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" class="w-[18px] h-[18px]"></i>
                                            </span>
                                            <input type="text" name="<?= htmlspecialchars($name) ?>" id="<?= htmlspecialchars($id) ?>" placeholder="<?= htmlspecialchars($placeholder) ?>" aria-label="<?= htmlspecialchars($placeholder) ?>" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" readonly>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="paciente_id" id="paciente_id" value="">
                <?php
                $citaPatientIndex = [];
                foreach (($pacientesList ?? []) as $paciente) {
                    $datos = [];
                    foreach (['numero_documento'=>'dni','historia_clinica'=>'hc','apellido_paterno'=>'ap','apellido_materno'=>'am','nombres'=>'nombres','tipo_documento'=>'tipo','fecha_nacimiento'=>'fecha'] as $campo => $atributo) {
                        $datos[$atributo] = (string) ($paciente[$campo] ?? '');
                    }
                    $citaPatientIndex[] = ['value' => (string) $paciente['id_paciente'], 'dataset' => $datos];
                }
                ?>
                <script type="application/json" id="cita-patient-index"><?= json_encode($citaPatientIndex, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
<div class="ce-tabs-scroll-wrapper"><nav class="ce-tabs-nav" id="cita-tabs" role="tablist" aria-label="Secciones de la cita"><button type="button" class="tab-btn active" id="cita-tab-paciente" role="tab" aria-controls="cita-panel-paciente" aria-selected="true" tabindex="0"><i data-lucide="user-round" aria-hidden="true"></i>Datos del paciente</button><button type="button" class="tab-btn" id="cita-tab-cita" role="tab" aria-controls="cita-panel-cita" aria-selected="false" tabindex="-1"><i data-lucide="calendar" aria-hidden="true"></i>Cita</button><button type="button" class="tab-btn hidden" id="cita-tab-tutor" hidden role="tab" aria-controls="cita-panel-tutor" aria-selected="false" tabindex="-1"><i data-lucide="users" aria-hidden="true"></i>Datos de la madre o tutor</button></nav></div><?php
$citaCatalogOptions = static function (array $rows, string $id, bool $withCode = false, string $selected = "", ?string $codeField = null): string {
    $html = '<option value="">Seleccione...</option>';
    foreach ($rows as $row) {
        $value = (string) $row[$id];
        $label = ($withCode ? (string) ($codeField !== null ? $row[$codeField] : $value) . ' = ' : '') . trim($row['nombre']);
        $html .= '<option value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"' . ($value === $selected ? ' selected' : '') . '>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</option>';
    }
    return $html;
};
$citaNormalizeCatalogName = static function (string $text): string {
    $text = mb_strtoupper(trim($text), 'UTF-8');
    $text = strtr($text, ['Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U', 'Ü'=>'U', 'Ñ'=>'N', "\u{0301}"=>'', "\u{0308}"=>'', "\u{0303}"=>'']);
    return preg_replace('/\s+/u', ' ', $text) ?? $text;
};
$citaFindCatalogId = static function (array $rows, string $id, string $name) use ($citaNormalizeCatalogName): string {
    $needle = $citaNormalizeCatalogName($name);
    if ($needle === '') return '';
    $matches = array_values(array_filter($rows, static fn(array $row): bool => $citaNormalizeCatalogName((string) $row['nombre']) === $needle));
    return count($matches) === 1 ? (string) $matches[0][$id] : '';
};
$citaTipoServicioSisId = $citaFindCatalogId($tiposServicioSis, 'id_tipo_servicio', (string) ($programacionInfo['tipo_servicio_nombre'] ?? ''));
if ($citaTipoServicioSisId === '' && in_array($citaNormalizeCatalogName((string) ($programacionInfo['tipo_servicio_nombre'] ?? '')), ['CONSULTA EXTERNA', 'CONSULTORIO EXTERNO', 'CONSULTORIOS EXTERNOS'], true)) {
    $citaTipoServicioSisId = '1';
}
$citaEspecialidadSisId = $citaFindCatalogId($especialidadesSis, 'id_especialidad', (string) ($programacionInfo['especialidad_nombre'] ?? ''));
$citaServicioHisId = '';
$codigoServicio = trim((string) ($programacionInfo['servicio_codigo'] ?? ''));
foreach ($serviciosHis as $servicioHis) {
    if ((string) $servicioHis['ups'] === $codigoServicio) {
        $citaServicioHisId = $codigoServicio;
        break;
    }
}
if ($citaServicioHisId === '') {
    $citaServicioHisId = $citaFindCatalogId($serviciosHis, 'ups', (string) ($programacionInfo['servicio_nombre_base'] ?? ''));
}
// Mantener visible la programación cuando no exista una equivalencia única.
$citaProgrammedOptions = static function (array $rows, string $id, string $selected, string $programmedName) use ($citaCatalogOptions): string {
    if ($selected !== '') return $citaCatalogOptions($rows, $id, true, $selected);
    $label = trim($programmedName);
    $label = $label !== '' ? $label . ' (sin equivalencia en catálogo)' : 'Sin programación';
    return '<option value="" selected>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</option>';
};
?>
<div id="cita-panel-paciente" role="tabpanel" aria-labelledby="cita-tab-paciente" class="space-y-6">                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
<div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos del paciente</h4></div>
<div class="p-5 historia-fields">
<div class="flex flex-col md:flex-row gap-6">
<div class="historia-fields flex-1 min-w-0">
<div class="historia-grid three"><?= renderInput('Nombres', 'cita_vista_nombres', 'user', 'Ingrese los nombres', 'text', 'data-cita-vista="1" id="cita-vista-nombres" readonly') ?>
<?= renderInput('Apellido Paterno', 'cita_vista_ap', 'user', 'Ingrese apellido paterno', 'text', 'data-cita-vista="1" id="cita-vista-ap" readonly') ?>
<?= renderInput('Apellido Materno', 'cita_vista_am', 'user', 'Ingrese apellido materno', 'text', 'data-cita-vista="1" id="cita-vista-am" readonly') ?></div>
<div class="historia-grid three"><?= renderInput('Fecha de Nacimiento', 'cita_vista_fecha', 'calendar', '', 'date', 'data-cita-vista="1" id="cita-vista-fecha" readonly') ?>
<?= renderSelect('Sexo', 'cita-vista-sexo', 'user-check', $citaCatalogOptions($sexos, 'id_sexo', true), 'data-cita-vista="1" aria-label="Sexo"', 'citas-select2') ?>
<?= renderSelect('Estado Civil', 'cita-vista-civil', 'heart', $citaCatalogOptions($estadosCiviles, 'id_estado_civil'), 'data-cita-vista="1" aria-label="Estado Civil"', 'citas-select2') ?></div>
<div class="historia-grid four"><div style="grid-column: span 2;"><?= renderInput('Correo Electrónico', 'cita_vista_correo', 'mail', 'Ingrese correo electrónico', 'email', 'data-cita-vista="1" id="cita-vista-correo" readonly') ?></div><?= renderInput('Celular', 'cita_vista_celular', 'smartphone', 'Ingrese celular', 'text', 'data-cita-vista="1" id="cita-vista-celular" readonly') ?><?= renderInput('Teléfono', 'cita_vista_telefono', 'phone', 'Ingrese teléfono', 'text', 'data-cita-vista="1" id="cita-vista-telefono" readonly') ?></div></div>
<aside class="historia-photo shrink-0 mx-auto relative !h-auto min-h-[240px]" style="align-self: stretch;">
<div id="cita-vista-foto-placeholder" class="flex flex-col items-center justify-center w-full h-full text-slate-400"><i data-lucide="user-round"></i><span class="text-xs mt-2">Sin fotografía</span></div>
<img id="cita-vista-foto" alt="Fotografía del paciente" class="absolute inset-0 w-full h-full object-cover hidden">
</aside></div>
<div class="historia-grid four"><?= renderSelect('Idioma materno', 'cita-vista-idioma', 'languages', $citaCatalogOptions($patientCatalogs['id_idioma']['options'], 'id'), 'data-cita-vista="1" aria-label="Idioma materno"', 'citas-select2') ?>
<?= renderSelect('Grado de Instrucción', 'cita-vista-grado', 'graduation-cap', $citaCatalogOptions($patientCatalogs['id_grado_instruccion']['options'], 'id'), 'data-cita-vista="1" aria-label="Grado de Instrucción"', 'citas-select2') ?>
<?= renderSelect('Etnia', 'cita-vista-etnia', 'users', $citaCatalogOptions($patientCatalogs['id_etnia']['options'], 'id'), 'data-cita-vista="1" aria-label="Etnia"', 'citas-select2') ?>
<?= renderSelect('Religión', 'cita-vista-religion', 'book-open', $citaCatalogOptions($patientCatalogs['id_religion']['options'], 'id'), 'data-cita-vista="1" aria-label="Religión"', 'citas-select2') ?></div>
<div class="historia-grid four cita-complementarios-grid">
<?= renderSelect('Procedencia', 'cita-vista-procedencia', 'map-pin', $citaCatalogOptions($procedenciasPaciente, 'nombre'), 'data-cita-vista="1" data-cita-paciente-campo="procedencia" aria-label="Procedencia"', 'citas-select2') ?>
<?= renderSelect('Ocupación', 'cita-vista-ocupacion', 'briefcase', $citaCatalogOptions($ocupacionesPaciente, 'nombre'), 'data-cita-vista="1" data-cita-paciente-campo="ocupacion" aria-label="Ocupación"', 'citas-select2') ?>
<?= renderInput('Es hijo N°', 'cita_numero_hijo', 'hash', 'N.º', 'text', 'data-cita-vista="1" data-cita-paciente-campo="numero_hijo" id="cita-vista-numero-hijo" inputmode="numeric" maxlength="2"') ?>
<?= renderInput('Nombre del Padre', 'cita_nombre_padre', 'user', 'Ingrese nombre del padre', 'text', 'data-cita-vista="1" data-cita-paciente-campo="nombre_padre" id="cita-vista-nombre-padre" maxlength="150"') ?>
</div></div></div>
<div class="ce-tabs-scroll-wrapper"><nav class="ce-tabs-nav" id="cita-datos-tabs" role="tablist" aria-label="Datos complementarios del paciente"><button type="button" class="tab-btn active" id="cita-datos-tab-domicilio" role="tab" aria-controls="cita-datos-panel-domicilio" aria-selected="true" tabindex="0"><i data-lucide="home" aria-hidden="true"></i>Datos del domicilio</button><button type="button" class="tab-btn" id="cita-datos-tab-procedencia" role="tab" aria-controls="cita-datos-panel-procedencia" aria-selected="false" tabindex="-1"><i data-lucide="map-pin" aria-hidden="true"></i>Datos de procedencia</button><button type="button" class="tab-btn" id="cita-datos-tab-nacimiento" role="tab" aria-controls="cita-datos-panel-nacimiento" aria-selected="false" tabindex="-1"><i data-lucide="calendar" aria-hidden="true"></i>Datos de nacimiento</button><button type="button" class="tab-btn" id="cita-datos-tab-observacion" role="tab" aria-controls="cita-datos-panel-observacion" aria-selected="false" tabindex="-1"><i data-lucide="file-text" aria-hidden="true"></i>Observaciones</button></nav></div>
<div id="cita-datos-panel-domicilio" role="tabpanel" aria-labelledby="cita-datos-tab-domicilio">
    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos del domicilio</h4></div>
        <div class="p-5 historia-fields"><div class="historia-grid three"><?= renderSelect('Departamento', 'cita-vista-dom-departamento', 'map', $citaCatalogOptions($departamentos, 'id'), 'data-cita-vista="1" data-cita-ubigeo="1"', 'citas-select2') ?><?= renderSelect('Provincia', 'cita-vista-dom-provincia', 'map-pin', '<option value="">Seleccione...</option>', 'data-cita-vista="1" data-cita-ubigeo="1"', 'citas-select2') ?><?= renderSelect('Distrito', 'cita-vista-dom-distrito', 'map-pinned', '<option value="">Seleccione...</option>', 'data-cita-vista="1" data-cita-ubigeo="1"', 'citas-select2') ?></div><?= renderInput('Dirección', 'cita_vista_dom-direccion', 'home', 'Ingrese dirección completa', 'text', 'data-cita-vista="1" id="cita-vista-dom-direccion"') ?></div>
    </div>
</div>
<?php foreach (['proc' => ['procedencia', 'Datos de procedencia'], 'nac' => ['nacimiento', 'Datos de nacimiento']] as $ubicacionGrupo => [$ubicacionPestana, $ubicacionTitulo]): ?>
<div id="cita-datos-panel-<?= $ubicacionPestana ?>" role="tabpanel" aria-labelledby="cita-datos-tab-<?= $ubicacionPestana ?>" hidden>
    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white"><?= $ubicacionTitulo ?></h4></div>
        <div class="p-5 historia-fields"><div class="historia-grid three"><?= renderSelect('País', 'cita-vista-' . $ubicacionGrupo . '-pais', 'globe', $citaCatalogOptions($paises, 'id'), 'data-cita-vista="1" data-cita-ubigeo="1" data-peru-id="' . htmlspecialchars($paisPeruId, ENT_QUOTES, 'UTF-8') . '"', 'citas-select2') ?><?= renderSelect('Departamento', 'cita-vista-' . $ubicacionGrupo . '-departamento', 'map', $citaCatalogOptions($departamentos, 'id'), 'data-cita-vista="1" data-cita-ubigeo="1"', 'citas-select2') ?><?= renderSelect('Provincia', 'cita-vista-' . $ubicacionGrupo . '-provincia', 'map-pin', '<option value="">Seleccione...</option>', 'data-cita-vista="1" data-cita-ubigeo="1"', 'citas-select2') ?></div><div class="historia-grid three"><?= renderSelect('Distrito', 'cita-vista-' . $ubicacionGrupo . '-distrito', 'map-pinned', '<option value="">Seleccione...</option>', 'data-cita-vista="1" data-cita-ubigeo="1"', 'citas-select2') ?><?= renderSelect('Centro poblado', 'cita-vista-' . $ubicacionGrupo . '-centro', 'map-pin', '<option value="">Seleccione...</option>', 'data-cita-vista="1" data-cita-ubigeo="1" disabled', 'citas-select2') ?></div></div>
    </div>
</div>
<?php endforeach; ?>
<div id="cita-datos-panel-observacion" role="tabpanel" aria-labelledby="cita-datos-tab-observacion" hidden>
    <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
        <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Observaciones</h4></div>
        <div class="p-5 historia-fields"><div>
                        <label for="cita-observacion" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Observaciones</label>
                        <div class="flex items-start gap-1.5 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg p-3 bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-start justify-center pt-[2px] transition-colors">
                                <i data-lucide="file-text" class="w-[18px] h-[18px]"></i>
                            </span>
                            <div class="w-full">
                                <textarea name="observacion" id="cita-observacion" rows="3" maxlength="500" placeholder="Ingrese observaciones..." class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-none transition-colors capitalize"></textarea>
                            </div>
                        </div>
                    </div></div>
    </div>
</div>
</div>
            <div id="cita-panel-tutor" class="ce-procedure-panel space-y-6" role="tabpanel" aria-labelledby="cita-tab-tutor" hidden>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos de la Madre o Tutor</h4>
                </div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid three">
                        <?php
                        $tutorOptions = $citaCatalogOptions($tiposDocumento, 'codigo', true);
                        ?>
                        <?= renderSelect('Tipo de Documento', 'tutor_tipo_documento', 'file-text', $tutorOptions, 'data-cita-vista="1"', 'citas-select2'); ?>
                        <div>
                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Número de Documento</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                    <i data-lucide="id-card" class="w-[18px] h-[18px]"></i>
                                </span>
                                <input name="tutor_numero_documento" id="cita-vista-tutor-doc" data-cita-vista="1" autocomplete="off" placeholder="Ingrese número de documento" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <?php if (!empty($reniecEnabled)): ?>
                                <button type="button" id="cita-buscar-reniec-tutor" class="h-full px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                    <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                    Buscar
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?= renderInput('Fecha de Nacimiento', 'tutor_fecha_nacimiento', 'calendar', '', 'date', 'autocomplete="off" id="cita-vista-tutor-fecha" data-cita-vista="1"'); ?>
                    </div>
                    <div class="historia-grid three">
                        <?= renderInput('Nombres', 'tutor_nombres', 'user', 'Ingrese los nombres', 'text', 'autocomplete="off" maxlength="120" id="cita-vista-tutor-nombres" data-cita-vista="1"'); ?>
                        <?= renderInput('Apellido Paterno', 'tutor_apellido_paterno', 'user', 'Ingrese apellido paterno', 'text', 'autocomplete="off" maxlength="80" id="cita-vista-tutor-ap" data-cita-vista="1"'); ?>
                        <?= renderInput('Apellido Materno', 'tutor_apellido_materno', 'user', 'Ingrese apellido materno', 'text', 'autocomplete="off" maxlength="80" id="cita-vista-tutor-am" data-cita-vista="1"'); ?>
                    </div>
                </div>
            </div>
            </div>
<div id="cita-panel-cita" role="tabpanel" aria-labelledby="cita-tab-cita" class="space-y-6" hidden><div class="cita-datos-card border border-slate-200 dark:border-slate-700 rounded-lg shadow-sm overflow-hidden mb-6"><div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos de la cita</h4></div><div class="cita-datos-layout p-5"><div class="historia-fields min-w-0"><div class="historia-grid cita-datos-grid-half"><?= renderSelect('Origen', 'cita-vista-origen', 'map-pin', $citaCatalogOptions($origenesAtencionSis, 'id_tipo_origen_atencion', true, '1', 'codigo'), '', 'citas-select2') ?></div><div class="historia-grid cita-datos-grid-2"><?= renderSelect('Tipo de servicio', 'cita-vista-tipo-servicio', 'stethoscope', $citaCatalogOptions($tiposServicioSis, 'id_tipo_servicio', true, $citaTipoServicioSisId), 'data-cita-draft="1"', 'citas-select2') ?><div class="w-full">
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Médico</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="user" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" id="modal-info-medico" value="<?= htmlspecialchars($medicoCompleto ?? '', ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors cursor-not-allowed" readonly>
                                </div>
                            </div></div><div class="historia-grid cita-datos-grid-2"><?= renderSelect('Especialidad', 'modal-info-especialidad', 'stethoscope', $citaProgrammedOptions($especialidadesSis, 'id_especialidad', $citaEspecialidadSisId, (string) ($programacionInfo['especialidad_nombre'] ?? '')), 'data-cita-draft="1" disabled', 'citas-select2') ?><?= renderSelect('Servicio', 'cita-vista-servicio', 'hospital', $citaProgrammedOptions($serviciosHis, 'ups', $citaServicioHisId, (string) ($programacionInfo['servicio_nombre_base'] ?? '')), 'data-cita-draft="1" disabled', 'citas-select2') ?></div><div class="historia-grid four"><div class="w-full">
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Fecha</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="calendar" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <input type="text" id="modal-info-fecha" value="<?= htmlspecialchars($fechaFormateada, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors cursor-not-allowed" readonly>
                                </div>
                            </div><div class="w-full">
                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Hora inicio</label>
                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                    <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                        <i data-lucide="clock" class="w-[18px] h-[18px]"></i>
                                    </span>
                                    <?php if (!empty($esAdicional)): ?>
                                        <input type="time" name="hora_cita" value="<?= htmlspecialchars($horaInicioCita ?? substr($programacionInfo['hora_inicio'] ?? '', 0, 5), ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors" required>
                                    <?php else: ?>
                                        <input type="text" id="modal-info-hora" value="<?= htmlspecialchars(substr((string)($horaInicioCita ?? ($programacionInfo['hora_inicio'] ?? '')), 0, 5), ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent ml-1 transition-colors cursor-not-allowed" readonly>
                                    <?php endif; ?>
                                </div>
                            </div><?= renderInput('Hora fin', 'cita-vista-hora-fin', 'clock', '—', 'text', 'readonly id="cita-vista-hora-fin"' . ' value="' . htmlspecialchars((string)(substr((string)($horaFinCita ?? ($programacionInfo['hora_fin'] ?? '')), 0, 5)), ENT_QUOTES, 'UTF-8') . '"') ?><?= renderInput('Edad atención', 'cita-vista-edad-atencion', 'calendar', '—', 'text', 'readonly id="cita-vista-edad-atencion"') ?></div><div class="historia-grid cita-datos-grid-consulta"><?= renderSelect('Tipo consulta', 'cita-vista-tipo-consulta', 'file-text', ($citaTipoServicioSisId === '1' && !empty($programacionInfo) && !empty($consultaCpmsSugerida)) ? $citaCatalogOptions($consultaCpmsSugerida, 'codigo_cpms', true, '99203') : '<option value=""></option>', 'data-cita-draft="1"', 'citas-select2') ?><?= renderSelect('Tipo edad', 'cita-vista-tipo-edad', 'calendar', $citaCatalogOptions($tiposEdad, 'codigo', true), 'data-cita-draft="1"', 'citas-select2') ?></div></div><div class="cita-datos-finanzas border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 historia-fields min-w-0"><div class="historia-grid cita-datos-grid-1"><?= renderSelect('Fte. Financiamiento / IAFA', 'cita-financiamiento-catalogo', 'shield-check', $citaCatalogOptions($catalogoFinanciamiento, 'id_financiamiento'), 'aria-label="Fte. Financiamiento / IAFA" data-mapa="' . htmlspecialchars(json_encode((object) $mapaFinanciamiento), ENT_QUOTES, 'UTF-8') . '"', 'citas-select2') ?></div><div class="historia-grid cita-datos-grid-1"><?= renderSelect('Producto / Plan', 'seguro-det-plan', 'file-text', $citaCatalogOptions($catalogoFinanciamiento, 'id_financiamiento'), 'data-cita-draft="1" disabled', 'citas-select2') ?></div><div class="historia-grid cita-datos-grid-1"><?= renderSelect('Cód. Prestación (SIS)', 'cita-vista-prestacion', 'file-text', $citaCatalogOptions($prestacionesSis, 'codigo', true), 'disabled', 'citas-select2') ?></div><div class="historia-grid cita-datos-grid-1"><?= renderInput('N.º Orden Pago', 'cita-vista-orden', 'hash', '—', 'text', 'readonly id="cita-vista-orden"') ?></div><div class="historia-grid cita-datos-grid-2"><?= renderInput('N.º Cuenta', 'cita-vista-cuenta', 'hash', '—', 'text', 'readonly id="cita-vista-cuenta"') ?><?= renderInput('N.º Atención', 'cita-vista-atencion', 'hash', '—', 'text', 'readonly id="cita-vista-atencion"') ?></div></div></div></div>                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
<div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Referencia (si aplica)</h4></div><div class="p-5 historia-fields"><div class="w-full" style="max-width: 340px;"><?= renderSelect('Tipo de referencia', 'cita-vista-ref-tipo', 'file-text', $citaCatalogOptions($tiposReferencia, 'id_tipo_referencia', true), ' aria-label="Tipo de referencia" disabled', 'citas-select2') ?></div>
<div class="flex flex-col md:flex-row gap-4 items-end">
<div class="w-full min-w-0" style="flex: 2 1 0%;">
    <div>
        <label for="cita-vista-ref-estab" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estab. Referencia</label>
        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center"><i data-lucide="building" class="w-[18px] h-[18px]"></i></span>
            <input type="text" id="cita-vista-ref-estab" name="cita_vista_ref_estab" placeholder="Código de establecimiento" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] bg-transparent ml-1" readonly disabled>
            <button type="button" id="cita-ref-buscar" class="h-full shrink-0 px-2 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center text-sm" disabled><i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>Buscar</button>
        </div>
    </div>
</div>
<div class="w-full min-w-0" style="flex: 3 1 0%;">
<?= renderInput('Nombre de Establecimiento', 'cita_vista_ref_nombre', 'building', 'Nombre del establecimiento', 'text', 'id="cita-vista-ref-nombre" disabled readonly') ?>
</div>
<div class="w-full min-w-0" style="flex: 1 1 0%;">
<?= renderInput('N.º Referencia', 'cita_vista_ref-num', 'hash', "—", "text", 'id="cita-vista-ref-num" disabled') ?></div></div></div></div>
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <a href="/Clinica_Saas/citas" class="bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                        <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                        Cancelar
                    </a>
                    <button type="submit" id="btn-guardar-cita" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                        <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<div id="cita-estab-dialog" class="fixed inset-0 z-[9999] hidden items-start justify-center py-2 bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm" aria-hidden="true">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden w-full flex flex-col relative border border-slate-200 dark:border-slate-700" style="width:min(1100px,calc(100% - 32px));max-height:calc(100dvh - 16px)" role="dialog" aria-modal="true" aria-labelledby="cita-estab-title">
        <div class="flex items-center justify-between px-6 py-2 border-b border-slate-100 dark:border-slate-700 shrink-0">
            <div class="flex items-center gap-2.5"><i data-lucide="building" class="w-5 h-5 text-slate-800 dark:text-white" aria-hidden="true"></i><h3 id="cita-estab-title" class="text-lg font-bold text-slate-800 dark:text-white">Buscar Establecimiento de Salud</h3></div>
            <button type="button" id="cita-estab-cerrar" aria-label="Cerrar" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div class="cita-estab-body p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col gap-4" style="min-height:0">
            <div class="shrink-0 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] overflow-hidden">
                <div class="card-header-bg px-5 py-4 border-b border-slate-200 dark:border-slate-700"><h4 class="text-[13.5px] font-semibold">Filtros de búsqueda</h4></div>
                <div class="p-5">
                    <div class="cita-estab-fields">
                        <div class="cita-estab-code-field"><?= renderInput('Cód. IPRESS', 'estab_buscar_codigo', 'hash', 'Ingrese código', 'text', 'id="cita-estab-codigo" maxlength="10" inputmode="numeric" autocomplete="off"') ?></div>
                        <div class="cita-estab-name-field"><?= renderInput('Nombre del establecimiento', 'estab_buscar_nombre', 'building', 'Nombre del establecimiento', 'text', 'id="cita-estab-nombre" maxlength="150" autocomplete="off" aria-label="Nombre del establecimiento"') ?></div>
                            <div class="flex flex-wrap items-end justify-start gap-3">
                                <button type="button" id="cita-estab-buscar" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="search" class="w-[18px] h-[18px]" aria-hidden="true"></i> Buscar</button>
                                <button type="button" id="cita-estab-limpiar" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"> <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i> Limpiar </button></div>
                    </div>
                </div>
            </div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="cita-panel">
                <div class="cita-panel-heading shrink-0">
                    <h2 class="cita-panel-title">Resultados de la Búsqueda</h2>
                    <div class="cita-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" id="cita-estab-search" class="search-input" placeholder="Buscar por código o nombre..." aria-label="Buscar por código o nombre en los resultados" maxlength="150" autocomplete="off"></div></div>
                </div>
                <div class="table-container min-w-0" style="flex:0 1 205px;min-height:0;height:205px;overflow:auto"><table class="citas-table whitespace-nowrap"><thead style="position:sticky;top:0;z-index:1"><tr class="table-header-row"><th class="table-header-cell">Código</th><th class="table-header-cell">Nombre</th><th class="table-header-cell">Distrito</th><th class="table-header-cell">Provincia</th><th class="table-header-cell">Departamento</th></tr></thead><tbody id="cita-estab-resultados"></tbody></table></div>
                <template id="cita-estab-empty"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron establecimientos.</span></div></template>
                <div class="table-footer-pagination shrink-0" style="flex:none;gap:12px;flex-wrap:wrap"><span id="cita-estab-info" class="pagination-info" aria-live="polite"></span><div class="pagination-controls" style="margin-left:auto;flex-shrink:0"><button type="button" id="cita-estab-prev" class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> Anterior</button><div id="cita-estab-page" class="page-current">1</div><button type="button" id="cita-estab-next" class="btn-page btn-page-disabled" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button></div></div>
            </div>
</div>
        </div>
        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-100 dark:border-slate-700 shrink-0"><button type="button" id="cita-estab-cancelar" class="flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="x" class="w-4 h-4"></i>Cancelar</button></div>
    </div>
</div>
<div id="cita-sis-dialog" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm" aria-hidden="true">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden w-full flex flex-col relative border border-slate-200 dark:border-slate-700 cita-sis-content" role="dialog" aria-modal="true" aria-labelledby="cita-sis-title">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5"><i data-lucide="shield-check" class="w-5 h-5 text-slate-800 dark:text-white"></i><h3 id="cita-sis-title" class="text-lg font-bold text-slate-800 dark:text-white">Consulta de afiliación SIS</h3></div>
            <button type="button" id="cita-sis-cerrar" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors" aria-label="Cerrar"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div class="p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col gap-6 overflow-y-auto">
            <section id="cita-sis-faltantes" class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos de consulta SIS</h4></div>
                <div class="cita-sis-fields" data-modo="dni">
                    <div id="cita-sis-busqueda-wrap"><?= renderSelect('Búsqueda por', 'cita-sis-busqueda', 'list-filter', '<option value="documento">TIPO DE DOCUMENTO</option><option value="personal">DATOS PERSONALES (AFILIACIÓN TEMPORAL)</option>', 'aria-required="true"', 'cita-sis-modal-select') ?></div>
                    <div id="cita-sis-tipo-wrap"><?= renderSelect('Tipo de documento', 'cita-sis-tipo', 'credit-card', '<option value="dni">DNI</option><option value="ce">CARNET DE EXTRANJERÍA</option>', 'aria-required="true"', 'cita-sis-modal-select') ?></div>
                    <div id="cita-sis-documento-wrap"><?= renderInput('Número de documento', 'sis_documento', 'credit-card', 'Ingrese documento', 'text', 'id="cita-sis-documento" maxlength="8" inputmode="numeric" autocomplete="off"') ?></div>
                    <div id="cita-sis-digito-wrap"><?= renderInput('Dígito verificador', 'sis_digito', 'hash', 'Ingrese dígito', 'text', 'id="cita-sis-digito" maxlength="1" inputmode="numeric" aria-required="true"') ?></div>
                    <div id="cita-sis-fecha-wrap"><?= str_replace('<span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;"><i data-lucide="" class="w-[18px] h-[18px]"></i></span>', '', renderInput('Fecha de nacimiento', 'sis_fecha', '', 'dd/mm/aaaa', 'text', 'id="cita-sis-fecha" maxlength="10" inputmode="numeric" autocomplete="off" aria-required="true"')) ?></div>
                    <div id="cita-sis-ap-wrap" class="hidden"><?= renderInput('Apellido paterno', 'sis_ap', 'user', 'Apellido paterno', 'text', 'id="cita-sis-ap" maxlength="150" disabled') ?></div>
                    <div id="cita-sis-am-wrap" class="hidden"><?= renderInput('Apellido materno', 'sis_am', 'user', 'Apellido materno', 'text', 'id="cita-sis-am" maxlength="150" disabled') ?></div>
                    <div id="cita-sis-nombres-wrap" class="hidden"><?= renderInput('Nombres', 'sis_nombres', 'user', 'Ingrese nombres', 'text', 'id="cita-sis-nombres" maxlength="150" disabled') ?></div>
                </div>
            </section>
            <section class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Código de seguridad</h4></div>
                <div class="p-5 flex flex-col gap-4">
                    <div class="cita-sis-security-grid">
                        <div><img id="cita-sis-captcha-img" alt="Código de seguridad del SIS" hidden><button type="button" id="cita-sis-renovar" class="text-sm text-blue-600 dark:text-blue-400 mt-2 flex items-center gap-2"><i data-lucide="refresh-cw" class="w-4 h-4"></i>Actualizar código</button></div>
                        <?= renderInput('Ingrese código de seguridad', 'sis_captcha', 'shield-check', 'Ingrese código', 'text', 'id="cita-sis-captcha" maxlength="5" autocomplete="off"') ?>
                    </div>
                    <p id="cita-sis-mensaje" class="text-sm text-slate-700 dark:text-slate-300" role="status" aria-live="polite" hidden></p>
                    <div id="cita-sis-resultados" class="flex flex-col gap-2" hidden></div>
                </div>
            </section>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 gap-3 bg-white dark:bg-slate-800 shrink-0">
            <button type="button" id="cita-sis-cancelar" class="bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</button>
            <button type="button" id="cita-sis-consultar" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center" disabled><i data-lucide="search" class="w-4 h-4 mr-2"></i>Consultar SIS</button>
        </div>
    </div>
</div>
<div id="cita-sis-afiliaciones-dialog" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm" aria-hidden="true">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden w-full flex flex-col relative border border-slate-200 dark:border-slate-700" style="width:min(1100px,calc(100% - 32px));max-height:calc(100dvh - 32px)" role="dialog" aria-modal="true" aria-labelledby="cita-sis-afiliaciones-title">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 shrink-0">
            <div class="flex items-center gap-2.5"><i data-lucide="shield-check" class="w-5 h-5 text-slate-800 dark:text-white"></i><h3 id="cita-sis-afiliaciones-title" class="text-lg font-bold text-slate-800 dark:text-white">Seleccionar afiliación SIS</h3></div>
            <button type="button" id="cita-sis-afiliaciones-cerrar" aria-label="Cerrar" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div class="p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col gap-4" style="min-height:0">
            <p class="text-sm text-slate-700 dark:text-slate-300 shrink-0">El paciente cuenta con varias afiliaciones activas. Seleccione la afiliación que corresponda a la atención.</p>
            <div class="shrink-0"><button type="button" id="cita-sis-afiliaciones-agregar" disabled class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"><i data-lucide="plus-circle" class="w-[18px] h-[18px]"></i>Agregar afiliación</button></div>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="cita-panel" style="margin:0;min-height:0">
                <div class="table-container" style="min-height:0;overflow:auto"><table class="citas-table"><thead style="position:sticky;top:0;z-index:1"><tr class="table-header-row"><th class="table-header-cell">N.º afiliación</th><th class="table-header-cell">Tipo de seguro</th><th class="table-header-cell">Establecimiento</th><th class="table-header-cell">Estado</th></tr></thead><tbody id="cita-sis-afiliaciones-filas"></tbody></table></div>
                <div class="table-footer-pagination" style="flex:none;gap:12px;flex-wrap:wrap"><span id="cita-sis-afiliaciones-info" class="pagination-info" aria-live="polite"></span><div class="pagination-controls" style="margin-left:auto;flex-shrink:0"><button type="button" id="cita-sis-afiliaciones-prev" class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg> Anterior</button><div id="cita-sis-afiliaciones-page" class="page-current">1</div><button type="button" id="cita-sis-afiliaciones-next" class="btn-page btn-page-disabled" disabled>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button></div></div>
            </div>
</div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 shrink-0"><button type="button" id="cita-sis-afiliaciones-cancelar" class="bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2.5 px-5 rounded-lg flex items-center gap-2"><i data-lucide="x" class="w-4 h-4"></i>Cancelar</button></div>
    </div>
</div>
<div id="cita-sis-loading" class="procedimientos-import-loading" role="status" aria-live="polite" aria-hidden="true">
    <div class="procedimientos-import-loading__box">
        <span class="procedimientos-import-loading__spinner" aria-hidden="true"></span>
        <strong id="cita-sis-loading-title"></strong>
        <small>Estamos conectando con el SIS, espera un momento.</small>
    </div>
</div>
<div id="validation-modal" class="validation-modal" role="dialog" aria-modal="true" aria-labelledby="validation-modal-title" aria-describedby="validation-modal-message">
    <div class="validation-modal__dialog">
        <div class="validation-modal__body">
            <div class="validation-modal__icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" />
                </svg>
            </div>
            <div class="validation-modal__content">
                <h2 id="validation-modal-title">Validación</h2>
                <p id="validation-modal-message"></p>
            </div>
        </div>
        <div class="validation-modal__footer">
            <button type="button" id="validation-modal-close">✓&nbsp; Entendido</button>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/tabs-compartidos.css?v=<?= assetVersion('public/assets/css/tabs-compartidos.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia.css?v=<?= assetVersion('public/assets/css/historia.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/citas.css?v=<?= assetVersion('public/assets/css/citas.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/procesamiento_compartido.css?v=<?= assetVersion('public/assets/css/procesamiento_compartido.css') ?>">
<script src="/Clinica_Saas/public/assets/js/ubigeo.js?v=<?= assetVersion('public/assets/js/ubigeo.js') ?>"></script>
<script src="/Clinica_Saas/public/assets/js/citas.js?v=<?= assetVersion('public/assets/js/citas.js') ?>"></script>