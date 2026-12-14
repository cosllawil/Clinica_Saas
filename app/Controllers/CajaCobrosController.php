<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/CajaAdministracionService.php';
require_once __DIR__.'/../Services/CajaCargosService.php';
final class CajaCobrosController extends BaseController {
    private CajaCargosService $service;
    private bool $canCharge;
    public function __construct(){
        $c=(int)($_SESSION['clinica_id']??0);$s=(int)($_SESSION['sede_id']??0);$u=(int)($_SESSION['usuario_id']??0);$db=Database::connection();
        if(!$c||!$s||!$u||empty($_SESSION['sede_elegida'])||!CajaAdministracionService::hasSede($db,$c,$s,$u))AccessResponse::deny(403,'Sede no autorizada.','sede');
        $q=$db->prepare("SELECT DISTINCT p.codigo FROM usuario_rol ur JOIN usuarios u ON u.id_usuario=ur.usuario_id AND u.clinica_id=ur.clinica_id JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND u.tipo_usuario<>'SUPERADMIN' AND p.codigo IN ('VER_CAJA','VER_COBROS')");$q->execute([$u,$c]);$perms=$q->fetchAll(PDO::FETCH_COLUMN);$admin=CajaAdministracionService::isAdmin($db,$c,$u);
        if(!$admin&&!$perms)AccessResponse::deny(403,'No tiene permiso de Caja.');
        $this->canCharge=$admin||in_array('VER_COBROS',$perms,true);
        $this->service=new CajaCargosService($db,$c,$s,$u);
    }
    public function page():void {$activeView='caja_cobros';$hideWelcomeBanner=true;$canCharge=$this->canCharge;$financiadores=$this->service->financiadores();$documentos=$this->service->documentos();$this->renderDashboard(compact('activeView','hideWelcomeBanner','canCharge','financiadores','documentos'));}
    public function ticket():void {
        $venta=$this->service->ticket((string)($_GET['token']??''));
        if(!$venta){AccessResponse::deny(404,'Ticket no encontrado.');return;}
        header('Cache-Control: private, no-store');
        $ticketCaja=true;
        if(($_GET['pdf']??'')==='1'){require_once __DIR__.'/../Services/RecipePdfService.php';ob_start();try{require __DIR__.'/../Views/dashboard/farmacia_ticket.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}RecipePdfService::respond($html,(in_array($_GET['formato']??'',['a4','a5'],true)?'a5':'ticket'));return;}require __DIR__.'/../Views/dashboard/farmacia_ticket.php';
    }
    public function api():void {
        header('Content-Type: application/json; charset=UTF-8');header('Cache-Control: no-store');
        try{
            if(!hash_equals(Csrf::token(),(string)($_SERVER['HTTP_X_CSRF_TOKEN']??''))){http_response_code(419);echo json_encode(['success'=>false,'message'=>'Sesión de seguridad inválida. Actualice la pantalla.']);return;}
            $d=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);if(!is_array($d))throw new DomainException('Solicitud inválida.');
            $codigo=trim((string)($d['codigo']??''));if(in_array($d['action']??'',['buscar','cobrar'],true)&&($codigo===''||strlen($codigo)>30))throw new DomainException('Ingrese un código de cita válido.');
            $action=$d['action']??'';
            if($action==='estado')$r=$this->service->estadoCaja();
            elseif($action==='paciente')$r=$this->service->paciente((string)($d['tipo']??''),trim((string)($d['documento']??'')));
            elseif($action==='prestaciones')$r=$this->service->prestaciones((int)($d['paciente']??0),(int)($d['financiador']??0));
            elseif($action==='catalogo')$r=$this->service->catalogoCobro((int)($d['paciente']??0),(int)($d['financiador']??0),trim((string)($d['term']??'')));
            elseif($action==='cobrar_directo'&&$this->canCharge)$r=$this->service->cobrarDirecto((int)($d['paciente']??0),(int)($d['financiador']??0),(array)($d['lineas']??[]),(string)($d['metodo']??''),trim((string)($d['operacion']??'')),(string)($d['clave']??''),(string)($d['recibido']??''),$d['receptor']??null);
            elseif($action==='buscar')$r=$this->service->buscar($codigo);
            elseif($action==='cobrar'&&$this->canCharge)$r=$this->service->cobrar($codigo,(string)($d['metodo']??''),trim((string)($d['operacion']??'')),(string)($d['recibido']??''),$d['receptor']??null);
            else throw new DomainException('Operación no autorizada.');
            echo json_encode(['success'=>true,'data'=>$r],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
        }catch(DomainException $e){http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}catch(Throwable $e){error_log('Caja cobros: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación.']);}
    }
}
