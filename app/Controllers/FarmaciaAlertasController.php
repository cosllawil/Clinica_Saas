<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/Database.php';
require_once __DIR__.'/../Services/FarmaciaAlertasService.php';
final class FarmaciaAlertasController {
 public function resumen():void {
  header('Content-Type: application/json; charset=UTF-8');
  header('Cache-Control: private, no-store, max-age=0');
  try {
   $c=(int)($_SESSION['clinica_id']??0);$s=(int)($_SESSION['sede_id']??0);$u=(int)($_SESSION['usuario_id']??0);
   if(empty($_SESSION['sede_elegida'])||($_SESSION['tipo_usuario']??'')==='SUPERADMIN'||min($c,$s,$u)<=0||($_GET['context']??null)!=="$c:$s:$u")throw new DomainException('Sesión o sede modificada. Actualice la página.');
   $data=(new FarmaciaAlertasService(Database::connection(),$c,$s,$u))->resumen();
   echo json_encode(['success'=>true,'data'=>$data],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
  }catch(DomainException $e){http_response_code(403);echo json_encode(['success'=>false,'message'=>'Acceso no autorizado o contexto modificado.']);}
  catch(Throwable $e){error_log('Alertas Farmacia: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudieron consultar las alertas.']);}
 }
}
