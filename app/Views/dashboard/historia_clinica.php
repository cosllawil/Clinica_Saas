<?php
$h = static fn($v): string => htmlspecialchars((string)($v ?? '—'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$formatClinicalValue = static function ($column, $value) {
  // Quitar solo ceros decimales finales, sin redondear los valores clínicos.
  if (
    in_array($column, ['Temperatura', 'SpO2', 'Glucosa', 'Cantidad'], true)
    && $value !== null && $value !== '' && is_numeric($value)
  ) {
    $raw = (string)$value;
    if (strpos($raw, '.') !== false && preg_match('/^-?\d+\.\d+$/D', $raw)) {
      $raw = rtrim(rtrim($raw, '0'), '.');
    }
    return $column === 'Temperatura' ? $raw . ' °C' : $raw;
  }
  if (!in_array($column, ['Fecha', 'Inicio', 'Validado'], true) || $value === null || $value === '') return $value;
  $raw = (string)$value;
  foreach (['Y-m-d H:i:s' => 'd/m/Y H:i:s', 'Y-m-d' => 'd/m/Y'] as $source => $target) {
    $date = DateTimeImmutable::createFromFormat('!' . $source, $raw);
    if ($date && $date->format($source) === $raw) return $date->format($target);
  }
  return $value;
};
// Formato de presentación de valores categóricos; no modifica los datos almacenados.
$clinicalLabel = static function ($value): string {
  $raw = trim((string)($value ?? ''));
  if ($raw === '') return '—';
  $key = mb_strtoupper(str_replace(' ', '_', $raw), 'UTF-8');
  $labels = [
    'EN_ATENCION' => 'En Atención',
    'CONSULTA_EXTERNA' => 'Consulta Externa',
    'HOSPITALIZACION' => 'Hospitalización',
    'PRESCRIPCION' => 'Prescripción'
  ];
  return $labels[$key] ?? mb_convert_case(str_replace('_', ' ', $raw), MB_CASE_TITLE, 'UTF-8');
};
$clinicalStatus = static function ($value): string {
  $key = mb_strtoupper(str_replace(' ', '_', trim((string)$value)), 'UTF-8');
  return [
    'ABIERTA' => 'blue',
    'EN_ATENCION' => 'amber',
    'FINALIZADA' => 'green',
    'CANCELADA' => 'red',
    'PENDIENTE' => 'orange',
    'RESPONDIDA' => 'green',
    'ATENDIDA' => 'green',
    'PARCIAL' => 'purple',
    'ANULADA' => 'red',
    'ACTIVO' => 'blue',
    'ACTIVA' => 'blue',
    'INACTIVO' => 'gray',
    'INACTIVA' => 'gray',
  ][$key] ?? 'gray';
};
$base = '/Clinica_Saas/historia-clinica';
$url = static fn(array $q): string => $base . '?' . http_build_query($q);
?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia_clinica.css?v=<?= assetVersion('public/assets/css/historia_clinica.css') ?>">
<div class="paciente-wrapper hc-module">
  <div class="perfil-page-banner">
    <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
    <div class="perfil-page-banner__content"><i data-lucide="clipboard-plus"></i>
      <div>
        <h2>Historia Clínica Electrónica</h2>
        <p>Consulta y seguimiento del historial médico de los pacientes.</p>
      </div>
    </div>
    <a class="perfil-page-banner__back" href="<?= !empty($patient) ? $base : '/Clinica_Saas/dashboard' ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 12H5" />
        <path d="m12 19-7-7 7-7" />
      </svg><?= !empty($patient) ? 'Volver Atrás' : 'Volver al Inicio' ?></a>
  </div>
  <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
    <div class="p-6 md:p-8 space-y-6">
      <?php if (!empty($hcDenied)): ?>
        <div class="hc-notice" role="alert"><i data-lucide="shield-alert"></i>
          <div>
            <h3>Acceso restringido</h3>
            <p>Necesitas el permiso clínico historia.ver y una sede autorizada para consultar expedientes. Solicita la asignación a tu administrador.</p>
          </div>
        </div>
      <?php elseif (!empty($hcError)): ?>
        <div class="hc-notice" role="alert"><i data-lucide="alert-circle"></i><?= $h($hcError) ?></div><a class="btn-page btn-page-link" href="<?= $base ?>">Volver al listado</a>
      <?php elseif (empty($patient)): ?>
        <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom">
          <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Listado de Historias Clínicas</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Consulta los expedientes registrados en la sede actual.</p>
        </div>
        <?php
        $patientFilterAction = $base;
        $patientFilterId = 'filter-hc-form';
        $patientFilterClearId = 'btn-limpiar-hc';
        require __DIR__ . '/../components/patient_search_filters.php';
        ?>
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
        <div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3">
          <button type="button" id="btn-ver-historia-clinica" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all" disabled><i data-lucide="folder-open" class="w-[18px] h-[18px]"></i>Ver Historia Clínica</button>
        </div>
        <article class="dash-panel paciente-panel" id="hc-list-panel">
          <div class="panel-heading paciente-panel-heading">
            <h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2>
            <div class="paciente-search-wrapper">
              <form action="<?= $base ?>" method="GET" class="search-form hc-search"><i data-lucide="search" class="search-icon"></i><input class="search-input" name="search" value="<?= $h($search) ?>" placeholder="N.º H.C., DNI o paciente..." aria-label="Buscar historia clínica" autocomplete="off" ></form>
            </div>
          </div>
          <div class="table-container">
            <table class="pacientes-table">
              <thead>
                <tr class="table-header-row"><?php foreach (['N.º H.C.', 'Documento', 'Paciente', 'Atenciones', 'Estado'] as $col): ?><th class="table-header-cell"><?= $h($col) ?></th><?php endforeach; ?></tr>
              </thead>
              <tbody id="hc-list-body">
                <?php foreach ($rows as $p): ?><tr class="paciente-item" data-hc-uuid="<?= $h($p['uuid']) ?>" tabindex="0" aria-selected="false">
                    <td class="table-cell"><span class="badge badge-na"><?= $h($p['historia_clinica']) ?></span></td>
                    <td class="table-cell"><?= $h($p['numero_documento']) ?></td>
                    <td class="table-cell">
                      <div class="patient-name"><?= $h(trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ' ' . $p['nombres'])) ?></div>
                    </td>
                    <td class="table-cell"><?= (int)$p['atenciones'] ?></td>
                    <td class="table-cell"><span class="badge <?= $p['estado'] ? 'badge-masculino' : 'badge-na' ?>"><?= $p['estado'] ? 'ACTIVO' : 'INACTIVO' ?></span></td>
                  </tr><?php endforeach; ?>
                <?php if (!$rows): ?><tr>
                    <td colspan="5" class="empty-state-cell">
                      <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                          <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                          <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                          <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                        </svg><span class="empty-state-text">No se encontraron historias clínicas.</span></div>
                    </td>
                  </tr><?php endif; ?>
              </tbody>
            </table>
          </div>
          <?php $totalPaginas = max(1, (int)ceil($total / 10));
          $inicioMuestra = $total ? ($page - 1) * 10 + 1 : 0;
          $finMuestra = min($page * 10, $total);
           $searchParam = $h('&' . http_build_query(array_filter($filters + ['search' => $search], static fn($value) => $value !== ''))); ?><div class="table-footer-pagination"><span class="pagination-info">Mostrando <?= $inicioMuestra ?> a <?= $finMuestra ?> de <?= $total ?></span>
            <div class="pagination-controls"><?php if ($page > 1): ?><a href="/Clinica_Saas/historia-clinica?page=<?= $page - 1 ?><?= $searchParam ?>" class="btn-page btn-page-link"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                  </svg>Anterior</a><?php else: ?><button class="btn-page btn-page-disabled" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                  </svg>Anterior</button><?php endif; ?><div class="page-current"><?= $page ?></div><?php if ($page < $totalPaginas): ?><a href="/Clinica_Saas/historia-clinica?page=<?= $page + 1 ?><?= $searchParam ?>" class="btn-page btn-page-link">Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                  </svg></a><?php else: ?><button class="btn-page btn-page-disabled" disabled>Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                  </svg></button><?php endif; ?></div>
          </div>
        </article>
        </div>
      <?php else: ?>
        <?php
        $photo = ltrim((string)($patient['foto'] ?? ''), '/');
        $photoUrl = preg_match('~^public/uploads/pacientes/[a-zA-Z0-9_.-]+\.(?:jpg|jpeg|png|webp|gif)$~i', $photo) ? '/Clinica_Saas/' . $photo : '';
        $birth = DateTimeImmutable::createFromFormat('!Y-m-d', (string)($patient['fecha_nacimiento'] ?? ''));
        $birthLabel = $birth && $birth->format('Y-m-d') === $patient['fecha_nacimiento'] ? $birth->format('d/m/Y') : '—';
        $sex = ['M' => 'Masculino', 'F' => 'Femenino', 'OTRO' => 'Otro'][$patient['sexo'] ?? ''] ?? '—';
        $icons = ['Atenciones' => 'calendar-check', 'Consultas' => 'stethoscope', 'Signos vitales' => 'activity', 'Diagnósticos' => 'clipboard-list', 'Procedimientos' => 'heart-pulse', 'Evoluciones' => 'file-text', 'Laboratorio' => 'flask-conical', 'Imágenes' => 'scan', 'Interconsultas' => 'users', 'Recetas' => 'pill', 'Antecedentes' => 'history', 'Alergias' => 'shield-alert', 'Vacunas' => 'syringe', 'Documentos' => 'folder-open'];
        $metricCards = [
          ['key' => 'Atenciones', 'label' => 'ATENCIONES', 'subtitle' => 'Registradas', 'icon' => 'calendar-check', 'theme' => 'blue'],
          ['key' => 'Diagnósticos', 'label' => 'DIAGNÓSTICOS', 'subtitle' => 'Documentados', 'icon' => 'clipboard-list', 'theme' => 'green'],
          ['key' => 'Procedimientos', 'label' => 'PROCEDIMIENTOS', 'subtitle' => 'Realizados', 'icon' => 'heart-pulse', 'theme' => 'violet'],
          ['key' => 'Recetas', 'label' => 'RECETAS (ÍTEMS)', 'subtitle' => 'Prescritos', 'icon' => 'pill', 'theme' => 'red'],
        ];
        ?>
        <section class="hc-summary">
          <div class="hc-avatar"><i data-lucide="user-round"></i><?php if ($photoUrl): ?><img src="<?= $h($photoUrl) ?>" alt="Foto del paciente" class="hc-patient-photo"><?php endif; ?></div>
          <div class="hc-identity">
            <h3><?= $h(trim($patient['nombres'] . ' ' . $patient['apellido_paterno'] . ' ' . $patient['apellido_materno'])) ?></h3>
            <div class="hc-demographics"><span><?= $h($patient['tipo_documento'] ?? 'Documento') ?>: <?= $h($patient['numero_documento']) ?></span><span>F. Nac: <?= $h($birthLabel) ?></span><span>Sexo: <?= $h($sex) ?></span><span>H.C.: <?= $h($patient['historia_clinica']) ?></span></div>
          </div><span class="badge <?= $patient['estado'] ? 'badge-masculino' : 'badge-na' ?>"><?= $patient['estado'] ? 'ACTIVO' : 'INACTIVO' ?></span>
        </section>
        <section class="dash-stats hc-metrics" aria-label="Resumen clínico">
          <?php $metricThemes = ['blue' => 'stat-card-blue', 'green' => 'stat-card-green', 'violet' => 'stat-card-purple', 'red' => 'stat-card-cancelled']; ?>
          <?php foreach ($metricCards as $metric): $count = count($sections[$metric['key']] ?? []); ?>
            <article class="stat-card <?= $h($metricThemes[$metric['theme']]) ?>">
              <div class="stat-top"><i class="stat-icon" data-lucide="<?= $h($metric['icon']) ?>" aria-hidden="true"></i></div>
              <small><?= $h($metric['label']) ?></small>
              <strong><?= number_format($count) ?></strong>
              <p><?= $h($metric['subtitle']) ?></p>
            </article>
          <?php endforeach; ?>
        </section>
        <?php if (!empty($hcNotice)): ?>
          <div hidden data-hc-file-notice data-tone="<?= $hcNotice['ok'] ? 'success' : 'error' ?>" data-message="<?= $h($hcNotice['text']) ?>"></div>
        <?php endif; ?>
        <div class="hc-tabs" role="tablist" aria-label="Secciones clínicas"><?php foreach (array_keys($sections) as $i => $name): ?><button type="button" role="tab" id="hc-tab-<?= $i ?>" aria-controls="hc-section-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" data-hc-tab="<?= $i ?>"><i data-lucide="<?= $h($icons[$name] ?? 'file-text') ?>"></i><?= $h($name) ?></button><?php endforeach; ?></div>
        <?php $i = 0;
        foreach ($sections as $name => $records): ?><section class="hc-section border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0" role="tabpanel" id="hc-section-<?= $i ?>" aria-labelledby="hc-tab-<?= $i ?>" <?= $i !== 0 ? 'hidden' : '' ?>><?php if ($name === 'Atenciones'): ?>
              <div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3">
                <button type="button" class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all opacity-50 cursor-not-allowed" disabled><i data-lucide="eye" class="w-[18px] h-[18px]"></i>Ver Atención</button>
                <button type="button" class="inline-flex items-center justify-center gap-2 hc-reprint-placeholder text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all cursor-not-allowed" disabled><i data-lucide="printer" class="w-[18px] h-[18px]"></i>Imprimir Atención</button>
              </div>
              <?php endif; ?><?php if (in_array($name, ['Documentos', 'Imágenes'], true)): require __DIR__ . '/historia_archivos.php';
                              endif; ?><article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading">
                  <h2 class="panel-title-custom paciente-panel-title"><?= $h($name) ?></h2>
                  <div class="paciente-search-wrapper">
                    <form class="search-form hc-section-search" role="search"><i data-lucide="search" class="search-icon"></i><input type="text" class="search-input" data-hc-filter inputmode="search" placeholder="Buscar en <?= $h(mb_strtolower($name)) ?>..." aria-label="Buscar en <?= $h($name) ?>" autocomplete="off"></form>
                  </div>
                </div>
                <div class="table-container">
                  <table class="pacientes-table">
                    <thead>
                      <tr class="table-header-row"><?php $columns = $records ? array_keys($records[0]) : ($name === 'Documentos' ? ['Fecha','Tipo','Documento','Descripción'] : [$name]); if ($name === 'Documentos') $columns = array_values(array_diff($columns, ['Archivo'])); foreach ($columns as $col): ?><th class="table-header-cell"><?= $h($col) ?></th><?php endforeach; ?></tr>
                    </thead>
                    <tbody>
                      <tr data-hc-empty <?= $records ? 'hidden' : '' ?>>
                        <td colspan="<?= count($columns) ?>" class="empty-state-cell">
                          <div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                              <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                              <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                              <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                            </svg><span class="empty-state-text" data-hc-empty-message>No hay registros de <?= $h(mb_strtolower($name)) ?>.</span></div>
                        </td>
                      </tr><?php foreach ($records as $recordIndex => $record): ?><tr data-hc-record <?= $recordIndex >= 10 ? 'hidden' : '' ?> <?php if ($name === 'Documentos'): $docId=(int)$record['Archivo']; $docUrl=$url(['paciente'=>$patient['uuid'],'archivo'=>'documento','id'=>$docId]); ?>class="paciente-item" tabindex="0" aria-selected="false" data-hc-document="<?= $docId ?>" data-hc-document-url="<?= $h($docUrl) ?>" data-hc-document-name="<?= $h($record['Documento']) ?>" data-hc-delete-seconds="<?= (int)($hcFiles['documentExpiry'][$docId] ?? 0) ?>"<?php endif; ?>><?php foreach ($record as $column => $value): if ($name === 'Documentos' && $column === 'Archivo') continue; ?><td class="table-cell hc-value"><?php if ($column === 'Archivo' && in_array($name, ['Documentos', 'Imágenes'], true)): ?><?php if ($value): $fileUrl = $url(['paciente' => $patient['uuid'], 'archivo' => $name === 'Documentos' ? 'documento' : 'imagen', 'id' => (int)$value]); ?><div class="hc-file-links"><button type="button" data-hc-preview="<?= $h($fileUrl) ?>" class="hc-file-btn hc-file-btn-view"><i data-lucide="eye"></i>Ver</button><a href="<?= $h($fileUrl . '&descargar=1') ?>" class="hc-file-btn hc-file-btn-download"><i data-lucide="download"></i>Descargar</a></div><?php else: ?>—<?php endif; ?><?php elseif ($column === 'Estado'): ?><span class="badge hc-status-badge hc-status-<?= $h($clinicalStatus($value)) ?>"><?= $h($clinicalLabel($value)) ?></span><?php elseif ($column === 'Tipo'): ?><?= $h($clinicalLabel($value)) ?><?php else: ?><?= $h($formatClinicalValue($column, $value)) ?><?php endif; ?></td><?php endforeach; ?></tr><?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
                <div class="table-footer-pagination" data-hc-pagination><span class="pagination-info" aria-live="polite">Mostrando <?= $records ? 1 : 0 ?> a <?= min(10, count($records)) ?> de <?= count($records) ?></span>
                  <div class="pagination-controls"><button type="button" class="btn-page btn-page-disabled" data-hc-prev disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                      </svg>Anterior</button>
                    <div class="page-current">1</div><button type="button" class="btn-page <?= count($records) > 10 ? 'btn-page-link' : 'btn-page-disabled' ?>" data-hc-next <?= count($records) > 10 ? '' : 'disabled' ?>>Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                      </svg></button>
                  </div>
                </div>
              </article>
          </section><?php $i++;
                  endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<div id="hc-preview-modal" role="dialog" aria-modal="true" aria-labelledby="hc-preview-title" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
  <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden max-w-4xl w-full mx-4 h-[90vh] flex flex-col relative transform transition-all border border-slate-200 dark:border-slate-500">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
      <div class="flex items-center gap-2.5">
        <i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
        <h3 id="hc-preview-title" class="text-lg font-bold text-slate-800 dark:text-white transition-colors">Vista del documento</h3>
      </div>
      <button type="button" aria-label="Cerrar" class="hc-preview-close flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>
    <div id="hc-preview-modal-body" class="flex-1 flex flex-col bg-[#525659] dark:bg-[#1e293b] overflow-hidden relative transition-colors">
      <div id="hc-preview-loading" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-[#323639] dark:bg-[#1e293b]">
        <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
          <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
          <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Cargando...</span>
        </div>
      </div>
      <div id="hc-preview-content" class="flex-1 overflow-y-auto w-full hc-preview-content"></div>
    </div>
    <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3">
      <a id="hc-preview-download" class="btn-print-custom flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm" href="#">
        <i data-lucide="download" class="w-4 h-4"></i>Descargar
      </a>
      <button type="button" class="hc-preview-close flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
        <i data-lucide="check" class="w-4 h-4"></i>
        Cerrar
      </button>
    </div>
  </div>
</div>
<script src="/Clinica_Saas/public/assets/js/historia_clinica.js?v=<?= assetVersion('public/assets/js/historia_clinica.js') ?>" defer></script>