<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/FarmaciaInventarioService.php';
final class FarmaciaInventarioController extends BaseController {
 private FarmaciaInventarioService $service;
 private bool $admin;
 private PDO $db;
 private int $c; private int $s; private int $u;
 private function exists(string $sql,array $args):bool{$q=$this->db->prepare($sql);$q->execute($args);return (bool)$q->fetchColumn();}
 public function __construct(){
  $this->c=(int)($_SESSION['clinica_id']??0);$this->s=(int)($_SESSION['sede_id']??0);$this->u=(int)($_SESSION['usuario_id']??0);$this->db=Database::connection();
  if(!$this->c||!$this->s||!$this->u||empty($_SESSION['sede_elegida'])||!$this->exists("SELECT 1 FROM usuarios u JOIN sedes s ON s.clinica_id=u.clinica_id WHERE u.id_usuario=? AND u.clinica_id=? AND s.id_sede=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND s.estado=1 AND s.deleted_at IS NULL",[$this->u,$this->c,$this->s])){AccessResponse::deny(403, 'Acceso no autorizado.');}
  $this->admin=$this->exists("SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id WHERE ur.usuario_id=? AND ur.clinica_id=? AND r.codigo='ADMIN_CLINICA' AND r.estado=1",[$this->u,$this->c]);
  if(!$this->admin&&!$this->exists('SELECT 1 FROM usuarios u WHERE u.id_usuario=? AND u.clinica_id=? AND (u.sede_id=? OR EXISTS(SELECT 1 FROM usuario_sedes us WHERE us.usuario_id=u.id_usuario AND us.clinica_id=u.clinica_id AND us.sede_id=? AND us.estado=1))',[$this->u,$this->c,$this->s,$this->s])){AccessResponse::deny(403, 'Sede no autorizada.', 'sede');}
  $this->service=new FarmaciaInventarioService($this->db,$this->c,$this->s,$this->u);
 }
 private function allowed(bool $lotes):bool{return $this->admin||$this->exists('SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo=?',[$this->u,$this->c,$lotes?'VER_LOTES':'VER_ALMACENES']);}
 public function page(bool $lotes):void{if(!$this->allowed($lotes)){AccessResponse::deny(403, 'No tiene permiso.');}$activeView='farmacia_inventario';$hideWelcomeBanner=true;$canWrite=$this->admin;$almacenes=$lotes&&$canWrite?$this->service->almacenes():[];$this->renderDashboard(compact('activeView','hideWelcomeBanner','lotes','canWrite','almacenes'));}
 private function expiryAllowed():bool{return $this->admin||$this->exists("SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo='VER_VENCIMIENTOS'",[$this->u,$this->c]);}
 private function productsAllowed():bool{return $this->admin||$this->exists("SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo='VER_PRODUCTOS'",[$this->u,$this->c]);}
 public function productsPage():void{if(!$this->productsAllowed()){AccessResponse::deny(403, 'No tiene permiso.');}$activeView='farmacia_productos';$hideWelcomeBanner=true;$almacenes=$this->service->almacenes();$this->renderDashboard(compact('activeView','hideWelcomeBanner','almacenes'));}
 public function expiryPage():void{if(!$this->expiryAllowed()){AccessResponse::deny(403, 'No tiene permiso.');}$activeView='farmacia_vencimientos';$hideWelcomeBanner=true;$canWrite=$this->admin;$almacenes=$this->service->almacenes();$this->renderDashboard(compact('activeView','hideWelcomeBanner','canWrite','almacenes'));}
 public function operations(string $mode):void{
  if(!$this->admin||!in_array($mode,['kardex','transferencias','ajustes','fisico','bajas','fisico-historial','historial','devoluciones','devoluciones-historial','bajas-historial'],true)){AccessResponse::deny(403, 'No tiene permiso.');}
  if(in_array($mode,['devoluciones','devoluciones-historial','bajas','bajas-historial'],true)){require_once __DIR__.'/../Services/CajaAdministracionService.php';if(!CajaAdministracionService::isAdmin($this->db,$this->c,$this->u)||!CajaAdministracionService::hasSede($this->db,$this->c,$this->s,$this->u)){AccessResponse::deny(403, 'No tiene permiso en esta sede.', 'sede');}}
  $activeView='farmacia_operaciones';$hideWelcomeBanner=true;$operationMode=$mode;$almacenes=$this->service->almacenes();$this->renderDashboard(compact('activeView','hideWelcomeBanner','operationMode','almacenes'));
 }
 private function operationTokenScope(string $mode):string{return $mode.':'.$this->c.':'.$this->s.':'.$this->u;}
 private function issueOperationToken(string $mode,int $id):string{
  $tokens=&$_SESSION['farmacia_operation_navigation'][$this->operationTokenScope($mode)];
  if(!is_array($tokens))$tokens=[];
  foreach($tokens as $token=>$entry){if($entry['expires']<time())unset($tokens[$token]);elseif($entry['id']===$id)return $token;}
  if(count($tokens)>=500)array_shift($tokens);
  $token=bin2hex(random_bytes(24));$tokens[$token]=['id'=>$id,'expires'=>time()+7200];return $token;
 }
 private function resolveOperationToken(string $mode,string $token):int{
  if(!preg_match('/^[a-f0-9]{48}$/D',$token))return 0;
  $entry=$_SESSION['farmacia_operation_navigation'][$this->operationTokenScope($mode)][$token]??null;
  return $entry&&$entry['expires']>=time()?(int)$entry['id']:0;
 }
 public function transferForm(string $mode='transferencias'):void{
  if(!in_array($mode,['transferencias','ajustes','fisico','bajas'],true)){http_response_code(404);exit;}
  if(!$this->admin){AccessResponse::deny(403, 'No tiene permiso.');}
  if($mode==='bajas'){require_once __DIR__.'/../Services/CajaAdministracionService.php';if(!CajaAdministracionService::isAdmin($this->db,$this->c,$this->u)||!CajaAdministracionService::hasSede($this->db,$this->c,$this->s,$this->u)){AccessResponse::deny(403, 'No tiene permiso en esta sede.', 'sede');}}
  $transferToken=is_string($_GET['token']??null)?$_GET['token']:'';
  $id=$this->resolveOperationToken($mode,$transferToken);
  if(!$id){AccessResponse::deny(404, 'Operación no disponible o enlace expirado.');}
  require_once __DIR__.'/../Services/FarmaciaOperacionesService.php';
  $op=new FarmaciaOperacionesService($this->db,$this->c,$this->s,$this->u);
  $lote=$op->list($mode,['id'=>$id],false)['rows'][0]??null;
  if(!$lote){AccessResponse::deny(404, 'Lote no disponible en la sede.');}
  if(in_array($mode,['fisico','bajas'],true))$_SESSION['farmacia_operation_navigation'][$this->operationTokenScope($mode)][$transferToken]['stock_esperado']=(string)$lote['stock'];
  $almacenes=$this->service->almacenes();$activeView=$mode!=='transferencias'?'farmacia_ajuste_formulario':'farmacia_transferencia_formulario';$hideWelcomeBanner=true;
  header('Cache-Control: private, no-store');
  $operationMode=$mode;$this->renderDashboard(compact('activeView','hideWelcomeBanner','lote','almacenes','transferToken','operationMode'));
 }
 public function operationsApi():void{
  header('Content-Type: application/json; charset=UTF-8');header('Cache-Control: no-store');try{
   if(!$this->admin){http_response_code(403);throw new DomainException('Operación reservada al administrador.');}
   $mode=(string)($_GET['mode']??'');if(!in_array($mode,['kardex','transferencias','ajustes','fisico','bajas','fisico-historial','historial','devoluciones','devoluciones-historial','bajas-historial'],true))throw new DomainException('Módulo inválido.');
   if(in_array($mode,['devoluciones','devoluciones-historial','bajas','bajas-historial'],true)){require_once __DIR__.'/../Services/CajaAdministracionService.php';if(!CajaAdministracionService::isAdmin($this->db,$this->c,$this->u)||!CajaAdministracionService::hasSede($this->db,$this->c,$this->s,$this->u)){http_response_code(403);throw new DomainException('No tiene permiso en esta sede.');}}
   require_once __DIR__.'/../Services/FarmaciaOperacionesService.php';$op=new FarmaciaOperacionesService($this->db,$this->c,$this->s,$this->u);
   if($_SERVER['REQUEST_METHOD']==='POST'){if(!hash_equals(Csrf::token(),(string)($_SERVER['HTTP_X_CSRF_TOKEN']??'')))throw new DomainException('Sesión expirada.');$d=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);if(!is_array($d))throw new DomainException('Solicitud inválida.');if(in_array($mode,['transferencias','ajustes','fisico','bajas'],true)){ $token=is_string($d['token']??null)?$d['token']:'';$d['id']=$this->resolveOperationToken($mode,$token);if(!$d['id'])throw new DomainException('Enlace expirado. Regrese al listado y seleccione el lote nuevamente.');if(in_array($mode,['fisico','bajas'],true)){ $expected=$_SESSION['farmacia_operation_navigation'][$this->operationTokenScope($mode)][$token]['stock_esperado']??null;if(!is_string($expected)||($d['stock_esperado']??null)!==$expected)throw new DomainException('El formulario cambió o expiró. Abra nuevamente el formulario.');$d['stock_esperado']=$expected; }$d['motivo']=mb_strtoupper(trim((string)($d['motivo']??'')),'UTF-8'); }if($mode==='historial'){
    require_once __DIR__.'/../Services/CajaAdministracionService.php';
    if(!CajaAdministracionService::isAdmin($this->db,$this->c,$this->u)||!CajaAdministracionService::hasSede($this->db,$this->c,$this->s,$this->u)){http_response_code(403);throw new DomainException('No tiene permiso de anulación en esta sede.');}
    if(in_array($d['action']??'',['return_items','return_preview','return_commit'],true)){
     if(($d['source']??'')!=='devoluciones')throw new DomainException('Origen inválido.');
     require_once __DIR__.'/../Services/FarmaciaPosService.php';$pos=new FarmaciaPosService($this->db,$this->c,$this->s,$this->u);
     $data=$d['action']==='return_items'?$pos->returnItems($d):$pos->returnProduct($d,$d['action']==='return_preview');
    }else{
    if(!in_array($d['action']??'',['annul','annul_preview'],true))throw new DomainException('Acción inválida.');
    unset($d['dispensacion_id']);
    if(($d['source']??'')==='dispensacion'){
      $token=is_string($d['token']??null)?$d['token']:'';
      $entry=preg_match('/^[a-f0-9]{48}$/D',$token)?($_SESSION['farmacia_dispensacion_tokens'][$this->c.':'.$this->s.':'.$this->u][$token]??null):null;
      if(!$entry||$entry['expires']<=time())throw new DomainException('Enlace inválido o expirado. Actualice el listado.');
      $d['dispensacion_id']=(int)$entry['id'];unset($d['token']);
    }elseif(($d['source']??'')!=='historial')throw new DomainException('Origen inválido.');
    require_once __DIR__.'/../Services/FarmaciaPosService.php';
    $data=(new FarmaciaPosService($this->db,$this->c,$this->s,$this->u))->annul($d,$d['action']==='annul_preview');}
   }else{if(in_array($mode,['fisico-historial','devoluciones','devoluciones-historial','bajas-historial'],true))throw new DomainException('Operación no permitida.');$op->change($mode,$d);$data=true;}if(in_array($mode,['transferencias','ajustes','fisico','bajas'],true))unset($_SESSION['farmacia_operation_navigation'][$this->operationTokenScope($mode)][$token]);}
   elseif($_SERVER['REQUEST_METHOD']==='GET'){ $data=$op->list($mode,$_GET,isset($_GET['export']));if(in_array($mode,['transferencias','ajustes','fisico','bajas'],true)&&!isset($_GET['export'])){foreach($data['rows'] as &$row){$row['token']=$this->issueOperationToken($mode,(int)$row['id']);unset($row['id']);}unset($row);} }else throw new DomainException('Método no permitido.');
   echo json_encode(['success'=>true,'data'=>$data],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
  }catch(DomainException $e){if(http_response_code()!==403)http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}catch(Throwable $e){error_log('Farmacia operaciones: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación.']);}
 }
 public function historyTicket():void{
  if(!$this->admin){AccessResponse::deny(403, 'No tiene permiso.');}require_once __DIR__.'/../Services/FarmaciaPosService.php';$venta=(new FarmaciaPosService($this->db,$this->c,$this->s,$this->u))->ticket((string)($_GET['token']??''),true);if(!$venta){AccessResponse::deny(404, 'Ticket no encontrado.');}header('Cache-Control: private, no-store');if(($_GET['pdf']??'')==='1'){require_once __DIR__.'/../Services/RecipePdfService.php';ob_start();try{require __DIR__.'/../Views/dashboard/farmacia_ticket.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}RecipePdfService::respond($html,(in_array($_GET['formato']??'',['a4','a5'],true)?'a5':'ticket'));return;}require __DIR__.'/../Views/dashboard/farmacia_ticket.php';
 }
 public function api():void{header('Content-Type: application/json; charset=UTF-8');header('Cache-Control: no-store');try{
  $action=(string)($_GET['action']??'');if(in_array($action,['productos','productos_export','producto_lotes','producto_tarifas'],true)){
 if(!$this->productsAllowed()||$_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(403);throw new DomainException('No tiene permiso.');}
 $warehouse=max(0,(int)($_GET['almacen']??0));
 $result=in_array($action,['producto_lotes','producto_tarifas'],true)?$this->service->productoDetalle((int)($_GET['id']??0),$action,$warehouse):$this->service->productos(mb_substr(trim((string)($_GET['q']??'')),0,100),$warehouse,(string)($_GET['estado']??''),max(1,(int)($_GET['page']??1)),$action==='productos_export');
 echo json_encode(['success'=>true,'data'=>$result],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);return;
 }if(in_array($action,['vencimientos','vencimientos_export','bloquear_lote'],true)){
   if(!$this->expiryAllowed()){http_response_code(403);throw new DomainException('No tiene permiso.');}
   if($action==='bloquear_lote'){if(!$this->admin){http_response_code(403);throw new DomainException('Operación reservada al administrador.');}if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals(Csrf::token(),(string)($_SERVER['HTTP_X_CSRF_TOKEN']??'')))throw new DomainException('Solicitud inválida o sesión expirada.');$d=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);$result=$this->service->bloquearLote($d);}
   else{$result=$this->service->vencimientos(mb_substr(trim((string)($_GET['q']??'')),0,100),(int)($_GET['almacen']??0),(string)($_GET['estado']??''),max(1,(int)($_GET['page']??1)),$action==='vencimientos_export');}
   echo json_encode(['success'=>true,'data'=>$result],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);return;
  }$lotes=in_array($action,['lotes','medicamentos','entrada','editar_lote'],true);if(!$this->allowed($lotes)){http_response_code(403);throw new DomainException('No tiene permiso.');}
  if(in_array($action,['entrada','crear_almacen','editar_almacen','editar_lote'],true)){if(!$this->admin){http_response_code(403);throw new DomainException('Operación reservada al administrador.');}if($_SERVER['REQUEST_METHOD']!=='POST')throw new DomainException('Método no permitido.');if(!hash_equals(Csrf::token(),(string)($_SERVER['HTTP_X_CSRF_TOKEN']??'')))throw new DomainException('Sesión expirada. Actualice la página.');$d=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);if(!is_array($d))throw new DomainException('Solicitud inválida.');if($action==='entrada'){$this->service->entrada($d);$result=true;}elseif($action==='editar_lote'){$result=['id_lote'=>$this->service->editarLote($d)];}elseif($action==='crear_almacen'){$result=['id_almacen'=>$this->service->crearAlmacen($d)];}else{$result=['id_almacen'=>$this->service->editarAlmacen($d)];}}
  elseif($action==='medicamentos'){$result=$this->service->medicamentos(mb_substr(trim((string)($_GET['q']??'')),0,100));}
  elseif(in_array($action,['lotes','almacenes'],true)){$result=$this->service->listado($lotes,mb_substr(trim((string)($_GET['q']??'')),0,100),max(1,(int)($_GET['page']??1)));}else throw new DomainException('Acción inválida.');
  echo json_encode(['success'=>true,'data'=>$result],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
 }catch(DomainException $e){if(http_response_code()!==403)http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}catch(Throwable $e){error_log('Farmacia inventario: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación.']);}}
}
