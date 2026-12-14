<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/CajaAdministracionService.php';
require_once __DIR__.'/../Services/CorreoTenantService.php';
final class CorreoTenantController extends BaseController {
    public function dispatch(): void {
        header('Cache-Control: private, no-store');$db=Database::connection();$c=(int)($_SESSION['clinica_id']??0);$s=(int)($_SESSION['sede_id']??0);$u=(int)($_SESSION['usuario_id']??0);
        if(!$c||!$s||!$u||empty($_SESSION['sede_elegida'])||!CajaAdministracionService::isAdmin($db,$c,$u)||!CajaAdministracionService::hasSede($db,$c,$s,$u))AccessResponse::deny(403,'No tiene acceso a esta configuración.');
        $service=new CorreoTenantService($db,$c,$s,$u);$scope=$c.':'.$s.':'.$u;$url='/Clinica_Saas/configuracion/correo';
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $success=false;try{
                switch($_POST['action']??''){
                    case 'save':$service->save($_POST);$message='Configuración de correo guardada correctamente.';break;
                    case 'probe':$last=(int)($_SESSION['smtp_probe'][$scope]??0);if(time()-$last<15)throw new DomainException('Espere unos segundos antes de probar nuevamente.');$_SESSION['smtp_probe'][$scope]=time();$service->probe();$message='Conexión y autenticación SMTP correctas. No se ha enviado ningún correo.';break;
                    default:throw new DomainException('Operación no válida.');
                }$success=true;
            }catch(DomainException $e){$message=$e->getMessage();}catch(Throwable $e){error_log('Correo tenant: '.get_class($e));$message='No se pudo completar la operación. Verifique la instalación del módulo.';}
            $_SESSION['smtp_flash'][$scope]=[$message,$success];header('Location: '.$url,true,303);return;
        }
        try{$cfg=$service->config();}catch(PDOException $e){AccessResponse::deny(503,'Ejecute la migración de configuración de correo electrónico.');}
        [$message,$success]=$_SESSION['smtp_flash'][$scope]??['',false];unset($_SESSION['smtp_flash'][$scope]);$activeView='correo_tenant';$hideWelcomeBanner=true;$this->renderDashboard(compact('activeView','hideWelcomeBanner','cfg','message','success'));
    }
}
