<?php
declare(strict_types=1);
require_once __DIR__.'/AuthenticatedDashboardController.php';
require_once __DIR__.'/../Services/ReniecService.php';
require_once __DIR__.'/../Core/Csrf.php';
final class ReniecAdminController extends AuthenticatedDashboardController {
    public function dispatch(): void {
        header('Cache-Control: private, no-store');
        $db=Database::connection(); $u=(int)$_SESSION['usuario_id'];
        $q=$db->prepare("SELECT 1 FROM usuarios WHERE id_usuario=? AND tipo_usuario='SUPERADMIN' AND estado='ACTIVO' AND deleted_at IS NULL"); $q->execute([$u]);
        if(($_SESSION['tipo_usuario']??'')!=='SUPERADMIN'||!$q->fetchColumn()) AccessResponse::deny(403,'Acceso exclusivo del dueño del SaaS.');
        $repo=new ReniecRepository($db);
        if($_SERVER['REQUEST_METHOD']==='POST') {
            header('Content-Type: application/json; charset=utf-8');
            try {
                Csrf::verify((string)($_POST['_csrf']??''));
                $provider=(string)($_POST['proveedor']??'');
                if(!isset(ReniecService::PROVIDERS[$provider])||($provider!=='NINGUNO'&&!ReniecService::available($provider))) throw new DomainException('Proveedor no disponible o no autorizado.');
                $s=filter_var($_POST['sede_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
                if(!$s) throw new DomainException('Sucursal inválida.');
                $repo->save($s,$provider,$u); echo json_encode(['success'=>true,'message'=>'Configuración guardada.']);
            } catch(DomainException $e) { http_response_code(422); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
            catch(Throwable $e) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'No se pudo guardar la configuración.']); }
            return;
        }
        $month=is_string($_GET['mes']??null)?$_GET['mes']:date('Y-m');
        if(!preg_match('/^20[0-9]{2}-(0[1-9]|1[0-2])$/D',$month)||$month>date('Y-m')) $month=date('Y-m');
        if (($_GET['consulta'] ?? '') === 'consumo') {
            header('Content-Type: application/json; charset=utf-8');
            try {
                echo json_encode(['success'=>true,'month'=>$month,'consumption'=>(object)$repo->monthlyConsumption($month)], JSON_THROW_ON_ERROR);
            } catch (Throwable $e) {
                http_response_code(503);
                echo json_encode(['success'=>false,'message'=>'No se pudo consultar el consumo mensual.']);
            }
            return;
        }
        try { $branches=$repo->branches(); $consumption=$repo->monthlyConsumption($month); } catch(PDOException $e) { AccessResponse::deny(503,'Ejecute la migración RENIEC por sucursal.'); }
        $masitaPrexBalance=null;
        if(ReniecService::available('MASITAPREX')) {
            try { $masitaPrexBalance=$repo->latestMasitaPrexBalance(); }
            catch(PDOException $e) { error_log('[RENIEC] No se pudo leer el saldo MasitaPrex.'); }
        }
        $activeView='reniec_admin'; $hideWelcomeBanner=true; $this->renderDashboard(compact('activeView','hideWelcomeBanner','branches','month','consumption','masitaPrexBalance'));
    }
}
