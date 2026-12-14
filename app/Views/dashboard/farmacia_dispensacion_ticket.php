<?php
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$i = $delivery['institution'] ?? [];
$number = str_pad((string)$delivery['id_dispensacion'], 8, '0', STR_PAD_LEFT);
$recipe = !empty($delivery['receta_id']) ? str_pad((string)$delivery['receta_id'], 8, '0', STR_PAD_LEFT) : '—';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ticket de Dispensación - <?= $e($number) ?></title>
  <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/ticket_cita.css?v=<?= assetVersion('public/assets/css/ticket_cita.css') ?>">
  <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/farmacia_dispensacion_ticket.css?v=<?= assetVersion('public/assets/css/farmacia_dispensacion_ticket.css') ?>">
</head>
<body>
  <div class="ticket-container">
    <div class="header-box">
      <div class="hospital-info">
        <div class="hospital-name"><?= $e($i['nombre_comercial'] ?? '') ?></div>
        <?php if (!empty($i['correo'])): ?><div class="hospital-web"><?= $e($i['correo']) ?></div><?php endif; ?>
        <?php if (!empty($i['direccion'])): ?><div class="hospital-address"><?= $e($i['direccion']) ?></div><?php endif; ?>
        <?php if (!empty($i['telefono'])): ?><div class="hospital-phone">Teléfono: <?= $e($i['telefono']) ?></div><?php endif; ?>
      </div>
    </div>
    <div class="ticket-title">DISPENSACIÓN DE MEDICAMENTOS</div>
    <div class="fd-ticket-number">N.º <?= $e($number) ?></div>
    <div class="row"><span class="label">Fecha:</span><span class="value"><?= $e(date('d/m/Y H:i:s', strtotime($delivery['fecha']))) ?></span></div>
    <div class="row row-top"><span class="label">Paciente:</span><span class="value ticket-paciente-val"><?= $e($delivery['paciente']) ?></span></div>
    <div class="row"><span class="label">Receta:</span><span class="value"><?= $e($recipe) ?></span></div>
    <div class="row row-top"><span class="label">Financiador:</span><span class="value"><?= $e($delivery['financiador']) ?></span></div>
    <div class="row"><span class="label">Estado:</span><span class="value"><?= $e($delivery['estado']) ?></span></div>
    <hr class="divider">
    <table class="fd-ticket-items">
      <thead><tr><th>Medicamento / lote / almacén</th><th>Cant.</th></tr></thead>
      <tbody>
      <?php foreach ($delivery['items'] as $item): ?>
        <tr><td><?= $e($item['medicamento'] ?? 'Sin identificar') ?><br>Lote: <?= $e($item['numero_lote'] ?? '—') ?><br><?= $e($item['almacen'] ?? '—') ?></td><td><?= $e(rtrim(rtrim(number_format((float)$item['cantidad'], 2, '.', ''), '0'), '.')) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <hr class="divider">
    <div class="row row-top"><span class="label">Responsable:</span><span class="value"><?= $e($delivery['responsable']) ?></span></div>
    <div class="ticket-footer fd-ticket-footer">
      <div class="conserve-msg">Conserve su ticket</div>
      <div class="print-date">Constancia de entrega — no acredita pago.</div>
      <div class="print-date">Fecha y Hora de Impresión: <?= date('d/m/Y H:i:s') ?></div>
    </div>
  </div>
</body>
</html>
