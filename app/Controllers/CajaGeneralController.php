<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/CajaAdministracionService.php';
require_once __DIR__.'/../Services/FarmaciaPosService.php';
final class CajaGeneralController extends BaseController {
 private FarmaciaPosService $service;
 public function __construct(){
  $c=(int)($_SESSION['clinica_id']??0);$s=(int)($_SESSION['sede_id']??0);$u=(int)($_SESSION['usuario_id']??0);
  if(!$c||!$s||!$u||empty($_SESSION['sede_elegida']))AccessResponse::deny(403,'Seleccione una sede e inicie sesión.','sede');
  $db=Database::connection();
  if(!CajaAdministracionService::hasSede($db,$c,$s,$u))AccessResponse::deny(403,'Sede no autorizada.','sede');
  $this->service=new FarmaciaPosService($db,$c,$s,$u,true);
  if(!CajaAdministracionService::isAdmin($db,$c,$u)&&!$this->service->one("SELECT 1 FROM usuario_rol ur JOIN usuarios u ON u.id_usuario=ur.usuario_id AND u.clinica_id=ur.clinica_id JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND u.tipo_usuario<>'SUPERADMIN' AND p.codigo='VER_APERTURA_CIERRE'",[$u,$c]))AccessResponse::deny(403,'No tiene permiso de Apertura / Cierre.');
 }
 public function page():void{
  $activeView='farmacia_pos';$hideWelcomeBanner=true;$isCash=true;$isGeneralCash=true;$isOwner=false;$financiadores=[];
  $this->renderDashboard(compact('activeView','hideWelcomeBanner','isCash','isGeneralCash','isOwner','financiadores'));
 }
 public function api():void{
  header('Content-Type: application/json; charset=UTF-8');header('Cache-Control: no-store');
  try{
   $action=(string)($_GET['action']??'');$method=$_SERVER['REQUEST_METHOD'];
   if($method==='GET'&&$action==='cash')$data=[];
   elseif($method==='POST'&&in_array($action,['open','close'],true)){
    if(!hash_equals(Csrf::token(),(string)($_SERVER['HTTP_X_CSRF_TOKEN']??''))) {http_response_code(419);echo json_encode(['success'=>false,'message'=>'CSRF inválido. Actualice la pantalla.']);return;}
    $data=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);if(!is_array($data))throw new DomainException('Solicitud inválida.');
   }else throw new DomainException('Operación no habilitada.');
   echo json_encode(['success'=>true,'data'=>$this->service->run($action,$data)],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
  }catch(DomainException $e){http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}catch(Throwable $e){error_log('Caja General: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación.']);}
 }
}
