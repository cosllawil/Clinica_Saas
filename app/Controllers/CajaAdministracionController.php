<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/CajaAdministracionService.php';
final class CajaAdministracionController extends BaseController {
 private CajaAdministracionService $service;
 public function __construct(private string $cashType){
  $c=(int)($_SESSION['clinica_id']??0);$s=(int)($_SESSION['sede_id']??0);$u=(int)($_SESSION['usuario_id']??0);$db=Database::connection();
  if(!$c||!$s||!$u||empty($_SESSION['sede_elegida'])||!CajaAdministracionService::isAdmin($db,$c,$u)||!CajaAdministracionService::hasSede($db,$c,$s,$u)){AccessResponse::deny(403, 'Administración de cajas: acceso restringido.');}
  $this->service=new CajaAdministracionService($db,$c,$s,$u,$this->cashType);
 }
 public function page():void{$activeView='administracion_cajas';$hideWelcomeBanner=true;$cashType=$this->cashType;$this->renderDashboard(compact('activeView','hideWelcomeBanner','cashType'));}
 public function api():void{
  header('Content-Type: application/json; charset=UTF-8');header('Cache-Control: no-store');
  try{$action=(string)($_GET['action']??'');$method=$_SERVER['REQUEST_METHOD'];
   if($method==='GET'&&$action==='list')$data=$this->service->listing(mb_substr(trim((string)($_GET['search']??'')),0,100),max(1,(int)($_GET['page']??1)));
   elseif($method==='GET'&&$action==='users')$data=$this->service->users();
   elseif($method==='POST'&&in_array($action,['create','edit','assign','toggle'],true)){Csrf::verify((string)($_SERVER['HTTP_X_CSRF_TOKEN']??''));$body=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);if(!is_array($body))throw new DomainException('Solicitud inválida.');$data=$this->service->write($action,$body);}else throw new DomainException('Acción no válida.');
   echo json_encode(['success'=>true,'data'=>$data],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
  }catch(DomainException $e){http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}catch(Throwable $e){error_log('Administración de cajas: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación. Verifique la instalación y vuelva a intentar.']);}
 }
}
