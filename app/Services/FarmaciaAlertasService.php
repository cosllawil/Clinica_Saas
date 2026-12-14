<?php
declare(strict_types=1);
require_once __DIR__.'/FarmaciaInventarioService.php';
require_once __DIR__.'/FarmaciaPosService.php';
require_once __DIR__.'/CajaAdministracionService.php';

/** Proyección de alertas activas; no crea notificaciones repetidas ni modifica stock. */
final class FarmaciaAlertasService {
 public function __construct(private PDO $db,private int $c,private int $s,private int $u){}
 public function resumen():array {
  if(min($this->c,$this->s,$this->u)<=0||!CajaAdministracionService::hasSede($this->db,$this->c,$this->s,$this->u))throw new DomainException('Sede no autorizada.');
  $admin=CajaAdministracionService::isAdmin($this->db,$this->c,$this->u);
  $permissions=[];
  if(!$admin){
   $q=$this->db->prepare("SELECT DISTINCT p.codigo FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo IN ('VER_PRODUCTOS','VER_VENCIMIENTOS','VER_RECETAS_PENDIENTES')");
   $q->execute([$this->u,$this->c]);$permissions=$q->fetchAll(PDO::FETCH_COLUMN);
  }
  $has=static fn(string $p):bool=>$admin||in_array($p,$permissions,true);
  $items=[];$inventory=new FarmaciaInventarioService($this->db,$this->c,$this->s,$this->u);
  $add=static function(string $key,string $title,int $count,string $icon,string $href,string $unit)use(&$items):void{if($count>0)$items[]=compact('key','title','count','icon','href','unit');};
  if($has('VER_PRODUCTOS')){
   $stats=$inventory->productos('',0,'',1,statsOnly:true)['stats'];
   $add('agotados','Medicamentos agotados',(int)$stats['AGOTADO'],'package-x','/Clinica_Saas/farmacia/productos?estado=AGOTADO','medicamentos');
   $add('stock_bajo','Stock bajo',(int)$stats['STOCK BAJO'],'alert-triangle','/Clinica_Saas/farmacia/productos?estado=STOCK%20BAJO','medicamentos');
  }
  if($has('VER_VENCIMIENTOS')){
   $stats=$inventory->vencimientos('',0,'',1,statsOnly:true)['stats'];
   $add('vencidos','Lotes vencidos',(int)$stats['VENCIDO'],'calendar-x','/Clinica_Saas/farmacia/vencimientos?estado=VENCIDO','lotes');
   $add('criticos','Vencimiento crítico (0–30 días)',(int)$stats['CRITICO'],'alert-triangle','/Clinica_Saas/farmacia/vencimientos?estado=CRITICO','lotes');
   $add('proximos','Próximos a vencer (31–90 días)',(int)$stats['PROXIMO'],'calendar-clock','/Clinica_Saas/farmacia/vencimientos?estado=PROXIMO','lotes');
   $add('bloqueados','Lotes bloqueados',(int)$stats['BLOQUEADO'],'ban','/Clinica_Saas/farmacia/vencimientos?estado=BLOQUEADO','lotes');
  }
  if($has('VER_RECETAS_PENDIENTES')){
   $stats=(new FarmaciaPosService($this->db,$this->c,$this->s,$this->u))->pendingList('','ABIERTAS','',1,statsOnly:true)['stats'];
   $add('recetas','Recetas pendientes de atención',(int)$stats['pendientes']+(int)$stats['parciales'],'clipboard-list','/Clinica_Saas/farmacia/recetas?estado=ABIERTAS','recetas');
  }
  return ['items'=>$items,'total'=>count($items),'authorized'=>$admin||count($permissions)>0];
 }
}
