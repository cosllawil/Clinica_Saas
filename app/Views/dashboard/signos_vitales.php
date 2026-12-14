<?php
$h = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$base = '/Clinica_Saas/signos-vitales';
$back = $base;
$editable = !empty($selected) && !empty($canWrite) && in_array($selected['estado'], ['ABIERTA', 'EN_ATENCION'], true);
$format = static fn($v) => $v ? date('d/m/Y H:i:s', strtotime($v)) : '—';
?>
<div class="paciente-wrapper sv-module" id="sv-module" data-csrf="<?= $h(Csrf::token()) ?>" data-base="<?= $base ?>" data-can-write="<?= !empty($canWrite) ? '1' : '0' ?>">
  <div class="perfil-page-banner">
    <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
    <div class="perfil-page-banner__content"><i data-lucide="activity"></i>
      <div>
        <h2><?= !empty($selected) ? ($editable ? (!empty($measurements) ? 'Editar Signos Vitales' : 'Registrar Signos Vitales') : 'Consultar Signos Vitales') : 'Gestionar Signos Vitales' ?></h2>
        <p>Registro y control de signos vitales de pacientes con cita o atención.</p>
      </div>
    </div><a class="perfil-page-banner__back" href="<?= $h(!empty($selected) ? $back : '/Clinica_Saas/dashboard') ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5" /><path d="m12 19-7-7 7-7" /></svg><?= !empty($selected) ? 'Volver al Listado' : 'Volver al Inicio' ?></a>
  </div>
  <?php if (!empty($selected) && empty($svDenied) && empty($svError)): ?>
    <?php
    $svPhoto = trim((string)($selected['foto'] ?? ''));
    $svPhoto = preg_replace('~^/?Clinica_Saas/~i', '', $svPhoto);
    $svPhoto = ltrim($svPhoto, '/');
    if (str_starts_with($svPhoto, 'uploads/')) $svPhoto = 'public/' . $svPhoto;
    if (preg_match('~^[a-zA-Z0-9_.-]+\.(?:jpg|jpeg|png|webp|gif)$~i', $svPhoto)) $svPhoto = 'public/uploads/pacientes/' . $svPhoto;
    $svPhotoUrl = preg_match('~^public/uploads/pacientes/[a-zA-Z0-9_.-]+\.(?:jpg|jpeg|png|webp|gif)$~i', $svPhoto) && is_file(dirname(__DIR__, 3) . '/' . $svPhoto) ? '/Clinica_Saas/' . $svPhoto : '';
    $svBirth = DateTimeImmutable::createFromFormat('!Y-m-d', (string)($selected['fecha_nacimiento'] ?? ''));
    $svToday = new DateTimeImmutable('today', new DateTimeZone('America/Lima'));
    $svAge = $svBirth && $svBirth->format('Y-m-d') === ($selected['fecha_nacimiento'] ?? '') && $svBirth <= $svToday ? $svBirth->diff($svToday)->y . ' años' : '—';
    $svSex = ['M' => 'Masculino', 'F' => 'Femenino', 'OTRO' => 'Otro'][$selected['sexo'] ?? ''] ?? '—';
    $svFullName = trim(($selected['nombres'] ?? '') . ' ' . ($selected['apellido_paterno'] ?? '') . ' ' . ($selected['apellido_materno'] ?? '')) ?: $selected['paciente'];
    [$svStateLabel, $svStateClass] = match ($selected['estado']) {
      'EN_ATENCION' => ['En atención', 'ce-status-en-atencion'],
      'FINALIZADA' => ['Finalizada', 'ce-status-atendido'],
      'CANCELADA' => ['Cancelada', 'sv-ce-cancelled'],
      default => ['Abierta', 'ce-status-espera']
    };
    $svFinancer = trim((string)($selected['financiador'] ?? '')) ?: 'No registrado';
    $svFinancerShort = match (true) {
      stripos($svFinancer, 'integral de salud') !== false || strcasecmp($svFinancer, 'SIS') === 0 => 'SIS',
      stripos($svFinancer, 'essalud') !== false => 'ESSALUD',
      stripos($svFinancer, 'particular') !== false => 'PARTICULAR',
      stripos($svFinancer, 'rimac') !== false || stripos($svFinancer, 'rímac') !== false => 'RÍMAC',
      stripos($svFinancer, 'pacifico') !== false || stripos($svFinancer, 'pacífico') !== false => 'PACÍFICO',
      default => $svFinancer
    };
    $svDoctor = trim((string)($selected['medico'] ?? ''));
    $svMeta = [
      ['calendar', 'Fecha y hora', !empty($selected['fecha_ingreso']) ? date('d/m/Y H:i', strtotime($selected['fecha_ingreso'])) : '—'],
      ['stethoscope', 'Servicio', $selected['especialidad_nombre'] ?: ($selected['servicio'] ?? '—')],
      ['building-2', 'Consultorio', $selected['consultorio'] ?? '—'],
      ['user-round', 'Médico tratante', $svDoctor ?: 'No asignado'],
    ];
    ?>
    <section class="ce-patient-card transition-colors">
      <div class="ce-patient-left">
        <div class="ce-patient-avatar">
          <?php if ($svPhotoUrl): ?><img src="<?= $h($svPhotoUrl) ?>" alt="Foto del paciente"><?php else: ?><i data-lucide="user-round" aria-hidden="true"></i><?php endif; ?>
        </div>
        <div class="ce-patient-info">
          <div class="ce-patient-header-row">
            <h2 class="ce-patient-name"><?= $h($svFullName) ?></h2>
            <div class="ce-patient-header-actions"><span class="ce-status-badge <?= $h($svStateClass) ?>"><span class="ce-status-dot"></span><?= $h($svStateLabel) ?></span></div>
          </div>
          <div class="ce-patient-subline">
            <div class="ce-demographic-item"><i data-lucide="credit-card"></i><span>HC: <strong><?= $h($selected['historia_clinica']) ?></strong></span></div><span class="ce-pipe">|</span>
            <div class="ce-demographic-item"><i data-lucide="user-round"></i><span><?= $h($svAge) ?></span></div><span class="ce-pipe">|</span>
            <div class="ce-demographic-item"><i data-lucide="<?= $svSex === 'Femenino' ? 'venus' : ($svSex === 'Masculino' ? 'mars' : 'user-round') ?>"></i><span><?= $h($svSex) ?></span></div>
          </div>
          <div class="ce-metadata-box">
            <?php foreach ($svMeta as $svIndex => [$svIcon, $svLabel, $svValue]): ?>
              <?php if ($svIndex): ?><div class="ce-meta-col-divider"></div><?php endif; ?>
              <div class="ce-meta-col">
                <div class="ce-meta-icon"><i data-lucide="<?= $h($svIcon) ?>"></i></div>
                <div class="ce-meta-texts"><span class="ce-meta-label"><?= $h($svLabel) ?></span><span class="ce-meta-val" title="<?= $h($svValue) ?>"><?= $h($svValue) ?></span></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="ce-divider"></div>
      <div class="ce-account-box"><span class="ce-account-label">N.° Atención</span><span class="ce-account-number"><?= $h($selected['numero_atencion']) ?></span>
        <div class="ce-financer-group"><span class="ce-financer-pill" title="<?= $h($svFinancer) ?>"><?= $h($svFinancerShort) ?></span>
          <div class="ce-financer-info"><span class="ce-financer-sublabel">Financiador</span><span class="ce-financer-name" title="<?= $h($svFinancer) ?>"><?= $h($svFinancerShort) ?></span></div>
        </div>
      </div>
    </section>
  <?php endif; ?>
  <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
    <div class="p-6 md:p-8 space-y-6">
      <?php if (!empty($svDenied) || !empty($svError)): ?>
        <div class="sv-notice" role="alert"><i data-lucide="shield-alert"></i><?= $h($svError ?? 'Acceso restringido. Se requiere el permiso VER_SIGNOS_VITALES y una sede autorizada.') ?></div>
      <?php elseif (!empty($selected)): ?>

        <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
          <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Evaluación clínica del paciente</h3>
          <p class="text-[13.5px] text-slate-500 dark:text-slate-400">Registre las medidas antropométricas, signos vitales y datos complementarios de la evaluación del paciente.</p>
        </div>
        <?php if (!$editable): ?><div class="sv-notice">Consulta de solo lectura. No se permite modificar esta atención con tu autorización o su estado actual.</div><?php endif; ?>
        <form id="sv-form" method="post" action="/Clinica_Saas/api/signos-vitales/guardar" data-return="<?= $h($back) ?>" novalidate>
          <input type="hidden" name="_csrf" value="<?= $h(Csrf::token()) ?>"><input type="hidden" name="atencion" value="<?= $h($selected['uuid']) ?>"><input type="hidden" name="registro_id" value="<?= (int)($measurements['id_signo_vital'] ?? 0) ?>"><input type="hidden" name="registro_fecha" value="<?= $h($measurements['fecha_registro'] ?? '') ?>">
          <?php foreach (['Medidas antropométricas' => ['peso', 'talla', 'imc'], 'Signos vitales' => ['temperatura', 'presion_sistolica', 'presion_diastolica', 'frecuencia_cardiaca', 'frecuencia_respiratoria', 'saturacion_oxigeno', 'glucosa', 'dolor_escala']] as $heading => $keys): ?>
            <section class="sv-form-section">
              <h4><?= $h($heading) ?></h4>
              <div class="sv-fields">
                <?php foreach ($keys as $key): if ($key === 'imc'): ?>
                    <div class="sv-field"><label for="sv-imc">IMC (kg/m²)</label>
                      <div class="sv-input"><i data-lucide="calculator"></i><input id="sv-imc" readonly value="<?= $h($measurements['imc'] ?? '') ?>" placeholder="Automático"></div>
                    </div>
                  <?php else: [$label, $min, $max, $scale, $icon] = SignosVitalesService::FIELDS[$key];
                    $value = $measurements[$key] ?? '';
                    if ($key === 'talla' && $value !== '' && (float)$value <= 3) $value = round((float)$value * 100, 2); ?>
                    <div class="sv-field"><label for="sv-<?= $key ?>"><?= $h($label) ?></label>
                      <div class="sv-input"><i data-lucide="<?= $h($icon) ?>"></i><input type="number" id="sv-<?= $key ?>" name="<?= $key ?>" data-label="<?= $h($label) ?>" <?= in_array($key, ['peso', 'talla'], true) ? 'required' : '' ?> min="<?= $min ?>" max="<?= $max ?>" step="<?= $scale === 0 ? '1' : ($scale === 1 ? '0.1' : '0.01') ?>" value="<?= $h($value) ?>" placeholder="Sin medición" <?= $editable ? '' : 'disabled' ?>></div>
                    </div>
                <?php endif;
                endforeach; ?>
              </div>
            </section><?php endforeach; ?>
          <?php if (($selected['sexo']??'')==='F'):
            $obEligible=SignosVitalesService::obstetricEligible($selected);
            $obExisting=!empty($measurements['gestante']);
            $obShow=$obEligible||$obExisting;
            $obState=$measurements['gestante']??'NO_DETERMINADO';
          ?>
          <?php if (!$obEligible && $editable): ?><div class="sv-help"><label><input type="checkbox" id="sv-ob-exception" name="obstetric_exception" value="1" <?= $obExisting?'checked':'' ?>> Habilitar evaluación obstétrica excepcional</label></div><?php endif; ?>
          <section class="sv-form-section" id="sv-ob-card" <?= $obShow?'':'hidden' ?> data-today="<?= $h($svToday->format('Y-m-d')) ?>" data-old-weeks="<?= $h($measurements['gestacion_semanas']??'') ?>" data-old-days="<?= $h($measurements['gestacion_dias']??'') ?>" data-old-fpp="<?= $h($measurements['fecha_probable_parto']??'') ?>" data-old-state="<?= $h($obState) ?>">
            <h4>Evaluación obstétrica</h4>
            <div class="sv-fields sv-ob-grid"><div class="sv-field sv-ob-choice"><label id="sv-ob-label">¿Es gestante?</label><div class="flex flex-wrap gap-3 sv-radio-group" role="radiogroup" aria-labelledby="sv-ob-label">
              <?php foreach (['SI'=>'Sí','NO'=>'No','NO_DETERMINADO'=>'No determinado'] as $k=>$v): ?><label class="sv-input sv-radio-option"><input type="radio" name="gestante" value="<?= $k ?>" <?= $obState===$k?'checked':'' ?> <?= $editable&&$obShow?'':'disabled' ?>> <?= $v ?></label><?php endforeach; ?>
            </div></div>
            <div id="sv-ob-fields" <?= $obState==='SI'?'':'hidden' ?>><div class="sv-fields">
              <?php foreach (['gestacion_semanas'=>['Edad gestacional (semanas)',42,'calendar'],'gestacion_dias'=>['Días adicionales',6,'calendar-clock']] as $k=>[$label,$max,$icon]): ?>
                <div class="sv-field"><label for="sv-<?= $k ?>"><?= $label ?></label><div class="sv-input"><i data-lucide="<?= $icon ?>"></i><input type="number" id="sv-<?= $k ?>" name="<?= $k ?>" data-label="<?= $label ?>" min="0" max="<?= $max ?>" step="1" value="<?= $h($measurements[$k]??'') ?>" placeholder="Sin medición" <?= $editable&&$obShow&&$obState==='SI'?'':'disabled' ?>></div></div>
              <?php endforeach; ?>
              <div class="sv-field"><label for="sv-ob-fpp">Fecha probable de parto (estimada)</label><div class="sv-input"><i data-lucide="calendar"></i><input id="sv-ob-fpp" readonly placeholder="Automático" value="<?= $h(!empty($measurements['fecha_probable_parto'])?date('d/m/Y',strtotime($measurements['fecha_probable_parto'])):'') ?>"></div></div>
            </div></div></div>
          </section><?php endif; ?>
          <div class="sv-actions sv-actions-end"><a class="sv-btn sv-red" href="<?= $h($back) ?>"><i data-lucide="x"></i><?= $editable ? 'Cancelar' : 'Volver' ?></a><?php if ($editable): ?><button class="sv-btn sv-blue" type="submit"><i data-lucide="save"></i>Guardar Cambios</button><?php endif; ?></div>
        </form>
      <?php else: ?>
        <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
          <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de pacientes para triaje</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Gestiona los signos vitales de pacientes con cita o atención en Consulta Externa.</p>
        </div>
        <form method="get" action="<?= $base ?>" id="sv-filters" class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
          <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Búsqueda de pacientes para triaje</h4>
          </div>
          <div class="p-5">
            <div class="sv-filters">
          <div class="sv-field sv-period-field"><label for="sv-period">Período</label>
            <div class="sv-input sv-select-field" data-select2-field>
              <div class="sv-select-inner"><select id="sv-period" name="periodo" class="historia-select2"><option value="__select__" disabled selected>Seleccione...</option>
                <?php foreach (['hoy'=>'Hoy','ayer'=>'Ayer','7'=>'Últimos 7 días','30'=>'Últimos 30 días','mes'=>'Este mes','todas'=>'Todas las fechas'] as $key=>$label): ?>
                  <option value="<?= $h($key) ?>" <?= isset($_GET['filtrar']) && (string)$key === $period ? 'selected' : '' ?>><?= $h($label) ?></option>
                <?php endforeach; ?>
              </select></div><i data-lucide="chevron-down" class="sv-select-chevron" aria-hidden="true"></i>
            </div>
          </div>
          <div class="sv-field"><label for="sv-status">Estado de triaje</label>
            <div class="sv-input sv-select-field" data-select2-field>
              <div class="sv-select-inner"><select id="sv-status" name="triaje" class="historia-select2"><option value="__select__" disabled selected>Seleccione...</option>
                  <option value="">Todos los estados</option>
                  <option value="pendiente" <?= isset($_GET['filtrar']) && $status === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                  <option value="registrado" <?= isset($_GET['filtrar']) && $status === 'registrado' ? 'selected' : '' ?>>Registrado</option>
                </select></div><i data-lucide="chevron-down" class="sv-select-chevron" aria-hidden="true"></i>
            </div>
          </div>
            </div>
          </div>
        </form>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
          <div class="table-action-toolbar sv-actions" id="sv-list-actions"><button class="sv-btn sv-blue" id="sv-new" disabled><i data-lucide="plus-circle"></i>Registrar Signos Vitales</button><button class="sv-btn sv-amber" id="sv-edit" disabled><i data-lucide="edit-3"></i>Editar Signos Vitales</button><button class="sv-btn sv-green" id="sv-history" disabled><i data-lucide="eye"></i>Ver Historial</button></div>
          <article class="dash-panel paciente-panel" id="sv-list">
            <div class="panel-heading paciente-panel-heading">
              <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
              <div class="paciente-search-wrapper">
                <form class="search-form" id="sv-search" action="<?= $base ?>"><i data-lucide="search" class="search-icon"></i><input name="search" class="search-input" type="text" value="<?= $h($search) ?>" placeholder="Buscar por DNI, cuenta o paciente..." autocomplete="off"></form>
              </div>
            </div>
            <div class="table-container">
              <table class="pacientes-table">
                <thead>
                  <tr class="table-header-row"><?php foreach (['Cuenta', 'Fecha', 'N.º H.C.', 'Documento', 'Paciente', 'Servicio', 'Triaje'] as $col): ?><th class="table-header-cell"><?= $h($col) ?></th><?php endforeach; ?></tr>
                </thead>
                <tbody id="sv-rows">
                  <?php foreach ($rows as $r): $registered = !empty($r['id_signo_vital']);
                    $active = in_array($r['estado'], ['ABIERTA', 'EN_ATENCION'], true); ?><tr class="paciente-item" tabindex="0" aria-selected="false" data-uuid="<?= $h($r['uuid']) ?>" data-attention-id="<?= (int)$r['id_atencion'] ?>" data-patient="<?= $h($r['paciente_uuid']) ?>" data-registered="<?= $registered ? '1' : '0' ?>" data-active="<?= $active ? '1' : '0' ?>">
                      <td class="table-cell"><span class="badge badge-na"><?= $h((int)$r['id_atencion'] > 0 ? $r['numero_atencion'] : '—') ?></span></td>
                      <td class="table-cell"><?= $h($format($r['fecha_ingreso'])) ?></td>
                      <td class="table-cell"><?= $h($r['historia_clinica']) ?></td>
                      <td class="table-cell"><?= $h($r['numero_documento']) ?></td>
                      <td class="table-cell">
                        <div class="patient-name"><?= $h($r['paciente']) ?></div>
                      </td>
                      <td class="table-cell"><?= $h($r['servicio'] ?? '—') ?></td>
                      <td class="table-cell"><span class="badge sv-status-<?= $registered ? 'green' : ($active ? 'amber' : 'gray') ?>"><?= $registered ? 'Registrado' : ($active ? 'Pendiente' : ($r['estado'] === 'CANCELADA' ? 'Cancelada' : 'Finalizada sin registro')) ?></span></td>
                    </tr><?php endforeach; ?>
                  <?php if (!$rows): ?><tr>
                      <td colspan="7" class="empty-state-cell">
                        <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" class="empty-state-icon">
                            <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                            <path d="M4 7a3 3 0 0 1 3-3h2.5a3 3 0 0 1 2.2.9l1.6 1.6a3 3 0 0 0 2.2.9H17a3 3 0 0 1 3 3V17a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3Z" fill="#e2e8f0" />
                            <path d="M4 11h16a1.5 1.5 0 0 1 1.5 1.8l-1 5a3 3 0 0 1-3 2.7h-11a3 3 0 0 1-3-2.7l-1-5A1.5 1.5 0 0 1 4 11Z" fill="#cbd5e1" stroke="#fff" />
                          </svg><span class="empty-state-text">No se encontraron pacientes para triaje.</span></div>
                      </td>
                    </tr><?php endif; ?></tbody>
              </table>
            </div>
            <div class="table-footer-pagination"><span class="pagination-info">Mostrando <?= $total ? ($page - 1) * 10 + 1 : 0 ?> a <?= min($page * 10, $total) ?> de <?= $total ?></span>
              <div class="pagination-controls"><?php foreach ([['Anterior', -1, 'chevron-left'], ['Siguiente', 1, 'chevron-right']] as [$label, $delta, $icon]): if ($delta === 1): ?><div class="page-current"><?= $page ?></div><?php endif;
                                                                                                                                                                                                                                $enabled = $page + $delta >= 1 && $page + $delta <= $pages;
                                                                                                                                                                                                                                if ($enabled): ?><button type="button" class="btn-page btn-page-link" data-sv-page="<?= $page + $delta ?>"><?php if ($delta < 0): ?><i data-lucide="<?= $icon ?>"></i><?php endif; ?><?= $label ?><?php if ($delta > 0): ?><i data-lucide="<?= $icon ?>"></i><?php endif; ?></button><?php else: ?><button class="btn-page btn-page-disabled" disabled><?php if ($delta < 0): ?><i data-lucide="<?= $icon ?>"></i><?php endif; ?><?= $label ?><?php if ($delta > 0): ?><i data-lucide="<?= $icon ?>"></i><?php endif; ?></button><?php endif;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              endforeach; ?></div>
            </div>
          </article>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>