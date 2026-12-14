<?php
require_once __DIR__.'/../../Core/VisibleText.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$money=static fn($v)=>'S/ '.number_format((float)$v,2);
if($gpSection==='stats'): ?>
<section id="gp-stats" class="dash-stats interconsulta-cards mb-6" aria-label="Resumen de pagos">
<?php foreach([['Total recaudado',$money($stats['neto']),'green','wallet','Neto de devoluciones'],['Pagos realizados',$stats['pagados'],'blue','receipt','Recibos vigentes'],['Pagos anulados',$stats['anulados'],'purple stat-card-cancelled','ban','Recibos anulados'],['Devoluciones',$money($stats['devoluciones']),'purple','undo-2','Reintegros y devoluciones']] as [$label,$value,$color,$icon,$note]): ?><article class="stat-card stat-card-<?= $color ?>"><div class="stat-top"><span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span></div><small><?= $e($label) ?></small><strong><?= $e($value) ?></strong><p><?= $e($note) ?></p></article><?php endforeach; ?>
</section>
<?php elseif($gpSection==='rows'): ?>
<?php foreach($rows as $r): ?><tr class="paciente-item" tabindex="0" aria-selected="false" data-id="<?= (int)$r['id'] ?>" data-detail-token="<?= $e($r['detail_token']) ?>" data-origin="<?= $e($r['origen']) ?>" data-state="<?= $e($r['estado']) ?>" data-token="<?= $e($canAnnul?$r['token']:'') ?>" data-number="<?= $e($r['serie'].'-'.$r['numero']) ?>" data-returns="<?= (int)$r['devoluciones'] ?>">
<?php foreach([date('d/m/Y h:i A',strtotime($r['fecha'])),$r['serie'].'-'.$r['numero'],VisibleText::format($r['paciente']),$r['documento']?:'—',$r['cuenta']?:'—',$r['origen']==='GEN'?'Caja POS':'Farmacia',ucwords(mb_strtolower(VisibleText::format($r['metodo']))),$money($r['monto']),$money($r['devuelto'])] as $v): ?><td class="table-cell"><?= $e($v) ?></td><?php endforeach; ?><td class="table-cell"><span class="fi-badge <?= $r['estado']==='EMITIDO'?'gp-paid':'gp-void' ?>"><?= $r['estado']==='EMITIDO'?'Pagado':'Anulado' ?></span></td><td class="table-cell"><?= $e(VisibleText::format($r['cajero']?:'—')) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="11" class="empty-state-cell"><?php require __DIR__.'/../components/gestion_pagos_empty.php'; ?></td></tr><?php endif; ?>

<?php elseif($gpSection==='pagination'): ?>
<div class="table-footer-pagination" id="gp-pagination"><span class="pagination-info">Mostrando <?= $stats['total']?($page-1)*10+1:0 ?> a <?= min($page*10,(int)$stats['total']) ?> de <?= (int)$stats['total'] ?></span><div class="pagination-controls"><button type="button" data-page="<?= $page-1 ?>" class="btn-page <?= $page<=1?'btn-page-disabled':'' ?>" <?= $page<=1?'disabled':'' ?>><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg> Anterior</button><div class="page-current"><?= $page ?></div><button type="button" data-page="<?= $page+1 ?>" class="btn-page <?= $page>=$pages?'btn-page-disabled':'' ?>" <?= $page>=$pages?'disabled':'' ?>>Siguiente <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg></button></div></div>
<?php endif; ?>
