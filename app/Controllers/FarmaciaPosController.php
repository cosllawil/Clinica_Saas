<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/FarmaciaPosService.php';
require_once __DIR__.'/../Services/CajaAdministracionService.php';
final class FarmaciaPosController extends BaseController {
 private FarmaciaPosService $service;
 private bool $admin;
 public function __construct(){
  $c=(int)($_SESSION['clinica_id']??0); $s=(int)($_SESSION['sede_id']??0); $u=(int)($_SESSION['usuario_id']??0);
  if(!$c||!$s||!$u||empty($_SESSION['sede_elegida'])){AccessResponse::deny(403, 'Seleccione una sede e inicie sesión.', 'sede');}
  $db=Database::connection(); $this->service=new FarmaciaPosService($db,$c,$s,$u);
  if(!$this->service->one('SELECT 1 FROM usuarios u JOIN sedes s ON s.clinica_id=u.clinica_id WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado=\'ACTIVO\' AND u.deleted_at IS NULL AND s.id_sede=? AND s.estado=1 AND s.deleted_at IS NULL',[$u,$c,$s])){AccessResponse::deny(403, 'Acceso no autorizado.');}
  if(!CajaAdministracionService::hasSede($db,$c,$s,$u)){AccessResponse::deny(403, 'Sede no autorizada.', 'sede');}
  $this->admin=CajaAdministracionService::isAdmin($db,$c,$u);
 }
 private function allowed(string $permission):void{
  if(!$this->admin&&!$this->service->one('SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=ur.rol_id JOIN permisos p ON p.id_permiso=rp.permiso_id WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo=? AND p.estado=1',[$this->service->u,$this->service->c,$permission])){AccessResponse::deny(403, 'No tiene permiso para esta operación.');}
 }
 public function page(bool $cash):void{
  $this->allowed($cash?'VER_CAJA_DE_FARMACIA':'VER_VENTAS_DE_FARMACIA_POS_');
  $activeView='farmacia_pos';$hideWelcomeBanner=true;$isCash=$cash;$isOwner=$this->admin;$financiadores=$this->service->all('SELECT id_financiador,nombre,tipo FROM financiadores WHERE clinica_id=? AND estado=1 ORDER BY nombre',[$this->service->c]);
  $documentos=$this->service->all('SELECT nombre FROM tipo_documento ORDER BY id_tipo_documento');
  $this->renderDashboard(compact('activeView','hideWelcomeBanner','isCash','isOwner','financiadores','documentos'));
 }
 public function dispensationPage():void{
  $this->allowed('VER_DISPENSACI_ON');header('Cache-Control: private, no-store');
  require_once __DIR__.'/../Services/FarmaciaDispensacionService.php';
  $svc=new FarmaciaDispensacionService($this->service);
  $activeView='farmacia_dispensacion';$hideWelcomeBanner=true;$canAnnul=$this->admin;
  $filters=$svc->filters($_GET);$result=$svc->listing($filters,max(1,(int)($_GET['page']??1)),($_GET['filtrar']??'')!=='1');
  foreach($result['deliveries'] as &$row){$row['token']=$this->dispensationToken((int)$row['id_dispensacion']);}unset($row);
  $this->renderDashboard(array_merge(compact('activeView','hideWelcomeBanner','filters','canAnnul'),$result));
 }
 private function dispensationScope():string{return $this->service->c.':'.$this->service->s.':'.$this->service->u;}
 private function dispensationToken(int $id):string{
  $tokens=&$_SESSION['farmacia_dispensacion_tokens'][$this->dispensationScope()];
  if(!is_array($tokens))$tokens=[];
  $now=time();$existing=null;
  foreach($tokens as $token=>$entry){if($entry['expires']<=$now)unset($tokens[$token]);elseif($entry['id']===$id)$existing=$token;}
  if($existing!==null)return $existing;
  if(count($tokens)>=500)array_shift($tokens);
  $token=bin2hex(random_bytes(24));$tokens[$token]=['id'=>$id,'expires'=>$now+7200];return $token;
 }
 private function authorizedDispensation():array{
  $this->allowed('VER_DISPENSACI_ON');header('Cache-Control: private, no-store');
  $token=$_GET['token']??'';
  $entry=is_string($token)&&preg_match('/^[a-f0-9]{48}$/D',$token)?($_SESSION['farmacia_dispensacion_tokens'][$this->dispensationScope()][$token]??null):null;
  if(!$entry||$entry['expires']<=time()){AccessResponse::deny(404, 'Enlace inválido o expirado. Actualice el listado.');}
  require_once __DIR__.'/../Services/FarmaciaDispensacionService.php';
  $delivery=(new FarmaciaDispensacionService($this->service))->detail((int)$entry['id']);
  if(!$delivery){AccessResponse::deny(404, 'Dispensación no encontrada.');}
  return $delivery;
 }
 public function dispensationDetail():void{
  $delivery=$this->authorizedDispensation();
  unset($delivery['institution']);
  header('Content-Type: application/json; charset=UTF-8');
  echo json_encode($delivery,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
 }
 public function dispensationTicket():void{
  $delivery=$this->authorizedDispensation();
  if (in_array($_GET['formato'] ?? '', ['a4','a5'], true)) {
   if(($_GET['pdf']??'')==='1'){require_once __DIR__.'/../Services/RecipePdfService.php';ob_start();try{require __DIR__.'/../Views/dashboard/farmacia_dispensacion_a4.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}RecipePdfService::respond($html,'a5');return;}require __DIR__.'/../Views/dashboard/farmacia_dispensacion_a4.php';
   return;
  }
  if(($_GET['pdf']??'')==='1'){require_once __DIR__.'/../Services/RecipePdfService.php';ob_start();try{require __DIR__.'/../Views/dashboard/farmacia_dispensacion_ticket.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}RecipePdfService::respond($html,'ticket');return;}require __DIR__.'/../Views/dashboard/farmacia_dispensacion_ticket.php';
 }
 public function pendingPage():void{
  $this->allowed('VER_RECETAS_PENDIENTES');
  header('Cache-Control: private, no-store');
  $activeView='farmacia_recetas';$hideWelcomeBanner=true;
  $canAttend=$this->admin||(bool)$this->service->one('SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=ur.rol_id JOIN permisos p ON p.id_permiso=rp.permiso_id WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo=? AND p.estado=1',[$this->service->u,$this->service->c,'VER_VENTAS_DE_FARMACIA_POS_']);
  $search=mb_substr(trim((string)($_GET['search']??'')),0,100);$state=(string)($_GET['estado']??'ABIERTAS');
  if(!in_array($state,['ABIERTAS','PENDIENTE','PARCIAL','ATENDIDA','TODAS'],true))$state='ABIERTAS';
  $recipeFilterDate=(string)($_GET['fecha']??'');if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$recipeFilterDate)||!checkdate((int)substr($recipeFilterDate,5,2),(int)substr($recipeFilterDate,8,2),(int)substr($recipeFilterDate,0,4)))$recipeFilterDate='';
  $run=($_GET['filtrar']??'')==='1';
  $result=$this->service->pendingList($search,$state,$recipeFilterDate,max(1,(int)($_GET['page']??1)),!$run);
  if(!$run)$result+=['recetas'=>[],'total'=>0,'page'=>1,'pages'=>1];
  $this->renderDashboard(array_merge(compact('activeView','hideWelcomeBanner','canAttend','search','state','recipeFilterDate'),$result));
 }
 public function pendingTicket():void{
  $this->allowed('VER_RECETAS_PENDIENTES');
  require_once __DIR__.'/RecetasMedicasController.php';
  (new RecetasMedicasController('VER_RECETAS_PENDIENTES'))->ticket();
 }
 public function tariffPage():void{
  if(!$this->admin){AccessResponse::deny(403, 'Solo el administrador puede gestionar el tarifario de Farmacia.');}
  $activeView='farmacia_tarifario';$hideWelcomeBanner=true;$financiadores=$this->service->all('SELECT id_financiador,nombre,tipo FROM financiadores WHERE clinica_id=? AND estado=1 ORDER BY nombre',[$this->service->c]);
  $this->renderDashboard(compact('activeView','hideWelcomeBanner','financiadores'));
 }
 public function api():void{
  header('Content-Type: application/json; charset=UTF-8');header('Cache-Control: no-store');
  $action=(string)($_GET['action']??'');$cash=in_array($action,['open','close','adjust','cash','create_cash'],true);
  $this->allowed($cash?'VER_CAJA_DE_FARMACIA':'VER_VENTAS_DE_FARMACIA_POS_');
  try{
   $tariffActions=['tariff_list','tariff_products','save_tariff','delete_tariff'];
   if(in_array($action,$tariffActions,true)&&!$this->admin)throw new DomainException('Solo el administrador puede gestionar el tarifario.');
   if(in_array($action,['open','close','adjust','sale','create_cash','client_lookup','save_tariff','delete_tariff'],true)){
    if($_SERVER['REQUEST_METHOD']!=='POST')throw new DomainException('Método no permitido.');
    Csrf::verify((string)($_SERVER['HTTP_X_CSRF_TOKEN']??''));
    $data=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);if(!is_array($data))throw new DomainException('Solicitud inválida.');
   }else{$data=$_GET;}
   if($action==='create_cash')throw new DomainException('Utilice Administración → Cajas de Farmacia.');
   $result=$this->service->run($action,$data);echo json_encode(['success'=>true,'data'=>$result],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
  }catch(DomainException $e){http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}catch(Throwable $e){error_log('Farmacia POS: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación. Verifique la instalación y vuelva a intentar.']);}
 }
 public function ticket():void{
  $this->allowed('VER_VENTAS_DE_FARMACIA_POS_');$venta=$this->service->ticket((string)($_GET['token']??''));if(!$venta){AccessResponse::deny(404, 'Ticket no encontrado.');}header('Cache-Control: private, no-store');if(($_GET['pdf']??'')==='1'){require_once __DIR__.'/../Services/RecipePdfService.php';ob_start();try{require __DIR__.'/../Views/dashboard/farmacia_ticket.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}RecipePdfService::respond($html,(in_array($_GET['formato']??'',['a4','a5'],true)?'a5':'ticket'));return;}require __DIR__.'/../Views/dashboard/farmacia_ticket.php';
 }
}
