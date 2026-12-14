<section class="total" aria-label="Resumen de venta">
  <div class="total-row"><span>Total:</span><span><?= $e($money($venta['total'])) ?></span></div>
  <?php if ((float)$venta['importe_seguro'] > 0): ?>
  <div class="total-row"><span>Cargo al seguro:</span><span><?= $e($money($venta['importe_seguro'])) ?></span></div>
  <?php endif; ?>
  <div class="total-row total-paid"><span>Total pagado:</span><span><?= $e($money($venta['importe_paciente'])) ?></span></div>
  <?php if (!empty($venta['pago'])): $pago=$venta['pago']; ?>
  <div class="total-row"><span>Medio de pago:</span><span><?= $e($pago['metodo']) ?></span></div>
  <?php if ($pago['metodo']==='EFECTIVO' && $pago['monto_recibido']!==null): ?>
  <div class="total-row"><span>Monto recibido:</span><span><?= $e($money($pago['monto_recibido'])) ?></span></div>
  <div class="total-row"><span>Vuelto:</span><span><?= $e($money($pago['vuelto'])) ?></span></div>
  <?php endif; endif; ?>
  <?php if((int)($venta['devoluciones']['operaciones']??0)>0): ?>
  <div class="total-row"><span>Devuelto al paciente:</span><span><?= $e($money($venta['devoluciones']['paciente'])) ?></span></div>
  <div class="total-row"><span>Reversión seguro:</span><span><?= $e($money($venta['devoluciones']['seguro'])) ?></span></div>
  <div class="total-row"><span>Pago neto:</span><span><?= $e($money((float)$venta['importe_paciente']-(float)$venta['devoluciones']['paciente'])) ?></span></div>
  <?php endif; ?>
</section>
