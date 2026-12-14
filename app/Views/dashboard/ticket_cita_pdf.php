<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Ticket de Cita - <?= htmlspecialchars((string)($cita['codigo_cita'] ?? 'Ticket')) ?></title>
  <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/ticket_cita.css?v=<?= assetVersion('public/assets/css/ticket_cita.css') ?>">
</head>

<body>
  <div class="ticket-container">
    <div class="header-box">
      <div class="hospital-info">
        <div class="hospital-name"><?= htmlspecialchars((string)$hospitalNombre) ?></div>
        <?php if (!empty($hospitalWeb)): ?>
          <div class="hospital-web"><?= htmlspecialchars((string)$hospitalWeb) ?></div>
        <?php endif; ?>
        <?php if (!empty($hospitalDireccion)): ?>
          <div class="hospital-address"><?= htmlspecialchars((string)$hospitalDireccion) ?></div>
        <?php endif; ?>
        <?php if (!empty($hospitalTelefono)): ?>
          <div class="hospital-phone">Teléfono: <?= htmlspecialchars((string)$hospitalTelefono) ?></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="ticket-title">TICKET DE CITA</div>
    <div class="cupo-box">CUPO: <?= $cupoNumero ?></div>
    <div class="row">
      <span class="label">Fecha:</span>
      <span class="value ticket-fecha-val"><?= date('d/m/Y', strtotime((string)$cita['fecha_cita'])) ?></span>
      <span class="label">Hora:</span>
      <span class="value"><?= date('H:i', strtotime((string)$cita['hora_cita'])) ?></span>
    </div>
    <div class="row">
      <span class="label">Servicio:</span>
      <span class="value"><?= htmlspecialchars((string)($cita['servicio_nombre'] ?: 'Consulta Externa')) ?></span>
    </div>
    <div class="row">
      <span class="label">Turno:</span>
      <span class="value"><?= htmlspecialchars((string)$turnoNombre) ?></span>
    </div>
    <div class="row-inline">
      <span class="label"><?= !empty($cita['especialidad_nombre']) ? 'Médico ' . htmlspecialchars((string)$cita['especialidad_nombre']) : 'Médico' ?>:</span>
      <span class="value"><?= htmlspecialchars((string)$medicoNombre) ?></span>
    </div>
    <hr class="divider">
    <div class="row">
      <span class="label">N° Historia:</span>
      <span class="value ticket-historia-val"><?= htmlspecialchars((string)($cita['historia_clinica'] ?: ($cita['numero_documento'] ?: '---'))) ?></span>
    </div>
    <div class="row row-top">
      <span class="label">Paciente:</span>
      <span class="value ticket-paciente-val"><?= htmlspecialchars((string)$pacienteNombre) ?></span>
    </div>
    <div class="row">
      <span class="label">N° Cuenta:</span>
      <span class="value"><?= htmlspecialchars((string)$cita['codigo_cita']) ?></span>
    </div>
    <div class="row">
      <span class="label">Tipo de Seguro:</span>
      <span class="value"><?= htmlspecialchars((string)($cita['financiador_nombre'] ?: 'PARTICULAR')) ?></span>
    </div>
    <?php if (!empty($estabReferencia) && $estabReferencia !== '---'): ?>
      <div class="row row-top">
        <span class="label">Estab. Referencia:</span>
        <span class="value"><?= htmlspecialchars((string)$estabReferencia) ?></span>
      </div>
    <?php endif; ?>
    <?php if (!empty($nroReferencia) && $nroReferencia !== '---'): ?>
      <div class="row">
        <span class="label">Nro. Referencia:</span>
        <span class="value"><?= htmlspecialchars((string)$nroReferencia) ?></span>
      </div>
    <?php endif; ?>
    <div class="row">
      <span class="label">Interconsulta:</span>
      <span class="value ticket-interconsulta-val">SI ( ) &nbsp;NO ( X )</span>
    </div>
    <hr class="divider">
    <div class="row">
      <span class="label">Fecha:</span>
      <span class="value ticket-meta-fecha-val"><?= date('d/m/Y H:i', strtotime((string)$cita['created_at'])) ?></span>
    </div>
    <div class="row">
      <span class="label">Usuario:</span>
      <span class="value ticket-meta-usuario-val"><?= htmlspecialchars((string)$usuarioNombre) ?></span>
    </div>
    <div class="important-card">
      <div class="icon-col">
        <svg viewBox="0 0 24 24">
          <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zM7 11h2v2H7zm4 0h2v2h-2zm-4 4h2v2H7z" />
          <circle cx="16.5" cy="16.5" r="4.5" fill="#ffffff" stroke="#1a2a3a" stroke-width="1.8" />
          <polyline points="16.5,14 16.5,16.5 18,18" fill="none" stroke="#1a2a3a" stroke-width="1.5" stroke-linecap="round" />
        </svg>
      </div>
      <div class="text-col">
        <div class="important-header">IMPORTANTE:</div>
        <div class="important-body">
          Debe presentarse con 30 minutos de anticipación pertinente <?= !empty($cita['consultorio_nombre']) ? 'al consultorio ' . htmlspecialchars((string)$cita['consultorio_nombre']) : 'al consultorio asignado' ?> para su atención
        </div>
      </div>
    </div>
    <div class="ticket-footer">
      <div class="conserve-msg">Conserve su ticket</div>
      <div class="print-date">Fecha y Hora de Impresión: <?= date('d/m/Y H:i:s') ?></div>
    </div>
  </div>
  <script src="/Clinica_Saas/public/assets/js/ticket_cita.js?v=<?= assetVersion('public/assets/js/ticket_cita.js') ?>"></script>
</body>

</html>