<?php
declare(strict_types=1);
require_once __DIR__.'/AuthenticatedDashboardController.php';
require_once __DIR__.'/../Core/Database.php';
require_once __DIR__.'/../Services/TarifarioService.php';
require_once __DIR__.'/../Services/CajaAdministracionService.php';
final class TarifasController extends AuthenticatedDashboardController
{
    private bool $canManage=false;
    private function servicio(bool $write=false): TarifarioService {
        $cid=(int)($_SESSION['clinica_id']??0);$sid=(int)($_SESSION['sede_id']??0);$uid=(int)($_SESSION['usuario_id']??0);
        if(!$cid||!$sid||!$uid||empty($_SESSION['sede_elegida']))AccessResponse::deny(403,'Seleccione una sede válida.','sede');
        $db=Database::connection();
        if(!CajaAdministracionService::hasSede($db,$cid,$sid,$uid))AccessResponse::deny(403,'Sede no autorizada.','sede');
        $admin=CajaAdministracionService::isAdmin($db,$cid,$uid);$this->canManage=$admin;
        $st=$db->prepare("SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=ur.rol_id JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo='VER_TARIFARIO' LIMIT 1");$st->execute([$uid,$cid]);
        if(!$admin&&($write||!$st->fetchColumn()))AccessResponse::deny(403,'No tiene permiso para esta operación.');
        return new TarifarioService($db,$cid,$sid,$admin?$uid:null);
    }
    public function tarifas(): void {
        $service=$this->servicio();$search=trim((string)($_GET['search']??''));$tipo=(string)($_GET['tipo']??'');$fin=(int)($_GET['financiador']??0);
         $modalidadFiltro=(string)($_GET['modalidad']??'');
        extract($service->listado($search,$tipo,$fin,(int)($_GET['page']??1),$modalidadFiltro));
        $modalidades=$service->modalidades((int)$_SESSION['sede_id']);
        $tiposPrestacion=$service->tipos();$financiadores=$service->financiadores();$canManage=$this->canManage;$activeView='tarifas';$hideWelcomeBanner=true;$this->renderDashboard(get_defined_vars());
    }
    public function nuevaTarifa(): void {
        $service=$this->servicio(true);$uuid=trim((string)($_GET['uuid']??''));$tarifaData=$uuid!==''?$service->buscar($uuid):null;
        if($uuid!==''&&!$tarifaData){AccessResponse::deny(404,'Tarifa no encontrada.','dashboard');return;}
        $tiposPrestacion=$service->tipos();$tipoActual='procedimiento';$itemActual=0;
        foreach(TarifarioService::TIPOS as $origen=>$col)if(!empty($tarifaData[$col])){$itemActual=(int)$tarifaData[$col];$tipoActual=$service->clasificacion($origen,$itemActual);break;}
        $catalogos=[];foreach($tiposPrestacion as $tipo)$catalogos[$tipo['codigo']]=$service->catalogoTipo($tipo,$tipo['codigo']===$tipoActual?$itemActual:0,true);
        $sedesTarifa=array_values(array_filter($service->sedes(),static fn(array $s):bool=>(int)$s['id_sede']===(int)$_SESSION['sede_id']));$sedeSeleccionada=$tarifaData ? ($tarifaData['sede_id']===null?'general':(string)$tarifaData['sede_id']) : (string)($_SESSION['sede_id']??'');
        $modalidades=$service->modalidades();
        $modalidadActual=$tarifaData['modalidad_atencion']??'';
        if($modalidadActual!==''&&!in_array($modalidadActual,$modalidades,true))$modalidades[]=$modalidadActual;
        $financiadores=$service->financiadores();$estadosTarifa=$service->estados();
        $activeView='nueva_tarifa';$hideWelcomeBanner=true;$this->renderDashboard(get_defined_vars());
    }
    private function tipoTokenScope(): string {
        return (int)($_SESSION['clinica_id']??0).':'.(int)($_SESSION['sede_id']??0).':'.(int)($_SESSION['usuario_id']??0);
    }
    private function issueTipoToken(int $id): string {
        $tokens=&$_SESSION['tipo_prestacion_navigation'][$this->tipoTokenScope()];
        if(!is_array($tokens))$tokens=[];
        $now=time();
        foreach($tokens as $token=>$entry){if($entry['expires']<=$now)unset($tokens[$token]);elseif($entry['id']===$id)return $token;}
        $token=bin2hex(random_bytes(24));$tokens[$token]=['id'=>$id,'expires'=>$now+7200];return $token;
    }
    private function resolveTipoToken(mixed $token): ?int {
        if(!is_string($token)||!preg_match('/^[a-f0-9]{48}$/D',$token))return null;
        $entry=$_SESSION['tipo_prestacion_navigation'][$this->tipoTokenScope()][$token]??null;
        return $entry&&$entry['expires']>time()?(int)$entry['id']:null;
    }
    public function tiposPrestacion(): void {
        $service=$this->servicio(true);$tiposPrestacion=$service->tipos(true);$tipoEdit=null;$id=0;
        $formMode=array_key_exists('token',$_GET);$formToken=$formMode?$_GET['token']:'';
        if(isset($_GET['nuevo'])||isset($_GET['id'])||($formMode&&($id=$this->resolveTipoToken($formToken))===null)){
            AccessResponse::deny(403,'Enlace inválido o expirado. Abra el formulario desde el listado.','dashboard');return;
        }
        foreach($tiposPrestacion as &$t){
            if($formMode&&(int)$t['id_tipo_prestacion']===$id)$tipoEdit=$t;
            if(!$formMode)$t['token']=$this->issueTipoToken((int)$t['id_tipo_prestacion']);
        }unset($t);
        if($id&&!$tipoEdit){AccessResponse::deny(404,'Tipo no disponible para edición.','dashboard');return;}
        $nuevoToken=$formMode?'':$this->issueTipoToken(0);
        $codigoNuevo=$formMode&&!$tipoEdit?$service->siguienteCodigoTipo():'';
        $origenes=$service->origenes();$estadosTipo=$service->estados();
        $itemsSeleccionados=$tipoEdit?$service->itemsTipo($id):[];$catalogos=[];
        if($formMode&&!(int)($tipoEdit['es_base']??0))foreach(TarifarioService::TIPOS as $origen=>$col)if(!$tipoEdit||$tipoEdit['origen_catalogo']===$origen)$catalogos[$origen]=$service->catalogoAdministrable($origen,$id);
        $activeView='tipos_prestacion';$hideWelcomeBanner=true;$this->renderDashboard(get_defined_vars());
    }
    public function guardarTipoPrestacion(): void {
        $this->responder(function(){
            $service=$this->servicio(true);$id=$this->resolveTipoToken($_POST['token']??null);
            if($id===null)throw new DomainException('Enlace inválido o expirado. Abra nuevamente el formulario.');
            if(($_POST['accion']??'')==='estado'){
                $estado=$_POST['nuevo_estado']??null;
                if(!$id||!in_array($estado,['0','1'],true))throw new DomainException('Estado inválido.');
                $service->estadoTipo($id,(int)$estado);return;
            }
            $data=$_POST;$data['id_tipo_prestacion']=$id;
            $service->guardarTipo($data);
            if($id===0)unset($_SESSION['tipo_prestacion_navigation'][$this->tipoTokenScope()][$_POST['token']]);
        });
    }
    private function responder(callable $fn): void {
        header('Content-Type: application/json; charset=UTF-8');
        try{$fn();echo json_encode(['success'=>true]);}catch(DomainException $e){echo json_encode(['success'=>false,'message'=>$e->getMessage(),'error'=>$e->getMessage()]);}catch(Throwable $e){error_log('Tarifario: '.$e->getMessage());echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación.','error'=>'No se pudo completar la operación.']);}
    }
    public function guardarTarifa(): void {$this->responder(fn()=> $this->servicio(true)->guardar($_POST));}
    public function toggleEstadoTarifa(): void {$this->responder(fn()=> $this->servicio(true)->estado(trim((string)($_POST['uuid']??'')),(int)($_POST['nuevo_estado']??0)===1?1:0));}
}
