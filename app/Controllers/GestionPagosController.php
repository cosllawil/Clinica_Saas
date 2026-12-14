<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/GestionPagosService.php';
final class GestionPagosController extends BaseController {
    private GestionPagosService $service;private bool $admin;
    public function __construct(){
        $db=Database::connection();$c=(int)($_SESSION['clinica_id']??0);$s=(int)($_SESSION['sede_id']??0);$u=(int)($_SESSION['usuario_id']??0);
        if(empty($_SESSION['sede_elegida'])||!GestionPagosService::allowed($db,$c,$s,$u))AccessResponse::deny(403,'No tiene permiso de Pagos en esta sede.');
        $this->service=new GestionPagosService($db,$c,$s,$u);$this->admin=CajaAdministracionService::isAdmin($db,$c,$u);
    }
    private function navigationScope(): string {
        return (int)($_SESSION['clinica_id']??0).':'.(int)($_SESSION['sede_id']??0).':'.(int)($_SESSION['usuario_id']??0);
    }
    private function issueDetailToken(int $id,array $filters,int $page): string {
        $tokens=&$_SESSION['gestion_pagos_navigation'][$this->navigationScope()];
        if(!is_array($tokens))$tokens=[];
        foreach($tokens as $token=>$entry){
            if($entry['expires']<time())unset($tokens[$token]);
            elseif($entry['id']===$id&&$entry['filters']===$filters&&$entry['page']===$page)return $token;
        }
        if(count($tokens)>=500)array_shift($tokens);
        $token=bin2hex(random_bytes(24));
        $tokens[$token]=['id'=>$id,'expires'=>time()+7200,'filters'=>$filters,'page'=>$page];
        return $token;
    }
    private function resolveDetailToken(string $token): ?array {
        if(!preg_match('/^[a-f0-9]{48}$/D',$token))return null;
        $entry=$_SESSION['gestion_pagos_navigation'][$this->navigationScope()][$token]??null;
        return $entry&&$entry['expires']>=time()?$entry:null;
    }
    private function withDetailTokens(array $result,array $filters): array {
        foreach($result['rows'] as &$row){
            $row['detail_token']=$this->issueDetailToken((int)$row['id'],$filters,(int)$result['page']);
        }
        unset($row);
        return $result;
    }
    public function dispatch(string $path):void {
        header('Cache-Control: private, no-store');
        if($path==='/caja/pagos/ticket'){
            $format=in_array($_GET['formato']??'',['a4','a5'],true)?'a5':'ticket';$r=$this->service->ticket((int)($_GET['token']??0),$format);
            if(!$r){AccessResponse::deny(404,'Comprobante no disponible para reimpresión.');return;}extract($r);if(($_GET['pdf']??'')==='1'){require_once __DIR__.'/../Services/RecipePdfService.php';ob_start();try{require __DIR__.'/../Views/dashboard/farmacia_ticket.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}RecipePdfService::respond($html,(in_array($_GET['formato']??'',['a4','a5'],true)?'a5':'ticket'));return;}require __DIR__.'/../Views/dashboard/farmacia_ticket.php';return;
        }
        if($path==='/caja/pagos/detalle'){
            $token=is_string($_GET['token']??null)?$_GET['token']:'';
            $entry=$this->resolveDetailToken($token);
            if(!$entry)AccessResponse::deny(404,'El enlace del pago no está disponible o ha expirado.');
            $payment=$this->service->detail((int)$entry['id']);
            if(!$payment)AccessResponse::deny(404,'Pago no disponible en esta sede.');
            if(!AccessResponse::isNavigationProbe($_SERVER)){
                $_SESSION['gestion_pagos_return'][$this->navigationScope()]=['filters'=>$entry['filters'],'page'=>$entry['page'],'expires'=>time()+7200];
            }
            $activeView='gestion_pagos_detalle';$hideWelcomeBanner=true;
            $this->renderDashboard(compact('payment','activeView','hideWelcomeBanner'));return;
        }
        if($_SERVER['REQUEST_METHOD']==='POST'){
            header('Content-Type: application/json; charset=UTF-8');
            try{
                if($path==='/caja/pagos'&&in_array($_POST['action']??'', ['annul_preview','annul'],true)){
                    if(!$this->admin)throw new DomainException('No tiene permiso para anular pagos.');
                    $entry=$this->resolveDetailToken(is_string($_POST['token']??null)?$_POST['token']:'');
                    if(!$entry)throw new DomainException('Seleccione nuevamente el pago.');
                    $data=$this->service->anularCaja((int)$entry['id'],$_POST,$_POST['action']==='annul_preview');
                    echo json_encode(['success'=>true,'data'=>$data],JSON_THROW_ON_ERROR);return;
                }
                $filters=$this->service->filters($_POST);
                $export=$path==='/caja/pagos/exportar';
                $result=$this->service->listing($filters,(int)($_POST['page']??1),$export);
                if(!$export){
                    $result=$this->withDetailTokens($result,$filters);
                    extract($result);$canAnnul=$this->admin;$fragments=[];
                    foreach(['stats','rows','pagination'] as $gpSection){ob_start();require __DIR__.'/../Views/dashboard/gestion_pagos_resultados.php';$fragments[$gpSection]=ob_get_clean();}
                    $result=['fragments'=>$fragments,'page'=>$page,'pages'=>$pages,'stats'=>$stats];
                }else{
                    foreach($result['rows'] as &$row){unset($row['token']);}unset($row);
                }
                echo json_encode(['success'=>true,'data'=>$result],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
            }catch(DomainException $e){http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()],JSON_INVALID_UTF8_SUBSTITUTE);}
            catch(Throwable $e){error_log('Gestión de pagos: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo completar la operación. Actualice el listado y verifique el estado antes de repetirla.']);}
            return;
        }
        $scope=$this->navigationScope();
        $return=$_SESSION['gestion_pagos_return'][$scope]??null;
        if(!AccessResponse::isNavigationProbe($_SERVER))unset($_SESSION['gestion_pagos_return'][$scope]);
        if(!is_array($return)||($return['expires']??0)<time())$return=[];
        $filters=$this->service->filters($return['filters']??[]);
        $result=$this->withDetailTokens($this->service->listing($filters,(int)($return['page']??1)),$filters);$cashiers=$this->service->cashiers();$canAnnul=$this->admin;$activeView='gestion_pagos';$hideWelcomeBanner=true;
        $this->renderDashboard(array_merge($result,compact('filters','cashiers','canAnnul','activeView','hideWelcomeBanner')));
    }
}
