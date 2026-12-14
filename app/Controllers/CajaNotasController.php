<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/CajaNotasService.php';
final class CajaNotasController extends BaseController {
    public function dispatch(string $path):void {
        header('Cache-Control: private, no-store');$db=Database::connection();$c=(int)($_SESSION['clinica_id']??0);$s=(int)($_SESSION['sede_id']??0);$u=(int)($_SESSION['usuario_id']??0);
        $type=$path==='/caja/notas-credito'?'07':'08';$title=$type==='07'?'Notas de Crédito':'Notas de Débito';$notesUrl='/Clinica_Saas'.$path;
        if(($_SESSION['tipo_usuario']??'')==='SUPERADMIN'||empty($_SESSION['sede_elegida'])||!FacturacionTenantService::allowed($db,$c,$s,$u,CajaNotasService::permission($type)))AccessResponse::deny(403,'No tiene acceso a este módulo o sede.');
        $canCreate=CajaAdministracionService::isAdmin($db,$c,$u);$service=new CajaNotasService($db,$c,$s,$u,$type);$scope="$c:$s:$u:$type";
        $tokens=&$_SESSION['caja_notas_tokens'][$scope];if(!is_array($tokens))$tokens=[];foreach($tokens as $key=>$value)if($value['exp']<time())unset($tokens[$key]);
        $issue=static function(string $view,int $id=0)use(&$tokens):string{foreach($tokens as $key=>$v)if($v['view']===$view&&$v['id']===$id)return $key;$key=bin2hex(random_bytes(24));$tokens[$key]=['view'=>$view,'id'=>$id,'exp'=>time()+7200];if(count($tokens)>500)array_shift($tokens);return $key;};
        $token=is_string($_GET['token']??null)?$_GET['token']:'';$entry=$token===''?['view'=>'list','id'=>0]:($tokens[$token]??null);if(!$entry)AccessResponse::deny(404,'Enlace vencido o inválido.');
        $view=$entry['view'];$id=$entry['id'];
        unset($_SESSION['caja_notas_demo'][$scope]);
        if(in_array($view,['demo-emit','demo-pdf'],true)){AccessResponse::deny(404,'Operación no disponible.');return;}
        if(in_array($view,['beta-emit','beta-pdf'],true)){
            if(!$canCreate)AccessResponse::deny(403,'Operación no autorizada.');
            if(($view==='beta-emit'&&$_SERVER['REQUEST_METHOD']!=='POST')||($view==='beta-pdf'&&$_SERVER['REQUEST_METHOD']!=='GET'))AccessResponse::deny(405,'Método no permitido.');
            if($view==='beta-emit')Csrf::verify((string)($_POST['_csrf']??''));
            try{
                if($view==='beta-emit'){
                    $row=$service->emitBeta($id);$accepted=in_array($row['estado'],['ACEPTADO','OBSERVADO'],true);
                    $_SESSION['caja_notas_flash'][$scope]=['success'=>$accepted,'title'=>$accepted?'Documento procesado':'Validación','text'=>$accepted?'Nota electrónica procesada en Sandbox. Consulte el estado del documento.':('Estado en Sandbox: '.$row['estado'].'. '.($row['mensaje']??''))];
                }else{
                    $row=$service->betaEmission($id);$pdf=$service->betaPdf($id);header('Content-Type: application/pdf');header('Content-Disposition: inline; filename="NOTA-'.$type.'-'.$row['serie'].'-'.$row['numero'].'.pdf"');echo $pdf;return;
                }
            }catch(DomainException $e){$_SESSION['caja_notas_flash'][$scope]=['success'=>false,'text'=>$e->getMessage()];}
            catch(Throwable $e){error_log('Notas Sandbox: '.get_class($e));$_SESSION['caja_notas_flash'][$scope]=['success'=>false,'text'=>'No se pudo completar la operación. Consulte el historial de Facturación antes de reintentar.'];}
            if($view==='beta-pdf'){AccessResponse::deny(422,'No se pudo generar el PDF de la nota.');return;}
            header('Location: '.$notesUrl,true,303);return;
        }
        if(in_array($view,['references','new','edit','delete'],true)&&!$canCreate)AccessResponse::deny(403,'Solo el administrador de clínica puede registrar notas.');
        $flashKey='caja_notas_flash';$message=$_SESSION[$flashKey][$scope]??null;unset($_SESSION[$flashKey][$scope]);
        if($_SERVER['REQUEST_METHOD']==='POST') {
            if(!in_array($view,['new','edit','delete'],true)||!$canCreate)AccessResponse::deny(403,'Operación no autorizada.');
            Csrf::verify((string)($_POST['_csrf']??''));
            try{
                if($view==='edit'){$service->update($id,$_POST);$successTitle='Registro actualizado';$successText='Registro actualizado correctamente.';}
                elseif($view==='delete'){$service->delete($id);$successTitle='Registro eliminado';$successText='Registro eliminado correctamente.';}
                else{$service->save($id,$_POST);$successTitle='Registro guardado';$successText='Registro guardado correctamente.';}
                unset($tokens[$token]);$_SESSION[$flashKey][$scope]=['success'=>true,'title'=>$successTitle,'text'=>$successText];header('Location: '.$notesUrl,true,303);return;
            }catch(DomainException $e){$message=['success'=>false,'text'=>$e->getMessage()];}
            catch(Throwable $e){error_log('Notas Caja: '.get_class($e));$message=['success'=>false,'text'=>'No se pudo realizar la operación.'];}
            if($view==='delete'){$_SESSION[$flashKey][$scope]=$message;header('Location: '.$notesUrl,true,303);return;}

        }
        if($view==='delete'){AccessResponse::deny(405,'Método no permitido.');return;}
        $search=mb_substr(trim(is_string($_GET['q']??null)?$_GET['q']:''),0,100);$page=max(1,(int)($_GET['page']??1));$rows=[];$stats=[];$reference=null;$draft=null;$notesItems=[];$emission=null;$total=0;$pages=1;
        try {
            $betaEnabled=$service->betaEnabled();
            if($view==='list'){
                extract($service->listing($search,$page));
                foreach($rows as &$row){$row['beta_allowed']=$canCreate&&$betaEnabled&&!empty($row['beta_reference_id'])&&empty($row['beta_emision_id']);$row['beta_pdf']=$canCreate&&!empty($row['beta_emision_id'])&&in_array($row['estado_emision'],['ACEPTADO','OBSERVADO'],true);
                }unset($row);
            }
            elseif($view==='references')extract($service->references($search,$page));
            elseif($view==='new'){if($id<0&&!$betaEnabled)throw new DomainException('Active Sandbox en Facturación.');$reference=$service->reference($id);$notesItems=$service->items($id);}
            elseif(in_array($view,['detail','edit'],true)){$draft=$service->draft($id);if($view==='edit'&&!empty($draft['beta_emision_id']))throw new DomainException('La nota ya fue procesada.');$referenceId=CajaNotasService::referenceId($draft);$reference=$service->reference($referenceId);$notesItems=$service->items($referenceId);if(!empty($draft['beta_emision_id']))$emission=$service->betaEmission($id);}
            else AccessResponse::deny(404,'Vista no disponible.');
            $motives=$service->motives(in_array($view,['new','edit'],true));
            if(in_array($view,['new','edit'],true)&&($reference['id_comprobante']??0)<0&&$type==='07'){unset($motives['04']);if(count($notesItems)>1)unset($motives['09']);}
        }catch(DomainException $e){AccessResponse::deny(422,$e->getMessage());return;}catch(PDOException $e){error_log('Notas Caja: '.get_class($e));AccessResponse::deny(503,'Ejecute las migraciones de integración SUNAT y notas de Caja.');return;}
        $activeView='caja_notas';$hideWelcomeBanner=true;$this->renderDashboard(compact('activeView','hideWelcomeBanner','type','title','notesUrl','view','token','issue','canCreate','message','search','page','rows','stats','total','pages','reference','draft','notesItems','motives','betaEnabled','emission'));
    }
}
