<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/FarmaciaReportesService.php';
require_once __DIR__.'/../Repositories/AuditLogRepository.php';

final class FarmaciaReportesController extends BaseController
{
    private PDO $db;
    private FarmaciaReportesService $service;
    private int $c;
    private int $s;
    private int $u;
    private string $context;
    public function __construct()
    {
        $this->c=(int)($_SESSION['clinica_id']??0);
        $this->s=(int)($_SESSION['sede_id']??0);
        $this->u=(int)($_SESSION['usuario_id']??0);
        if(!$this->u)AccessResponse::deny(401,'Inicie sesión para consultar los reportes.','login');
        if(empty($_SESSION['sede_elegida'])||min($this->c,$this->s)<=0)AccessResponse::deny(403,'Seleccione una sede autorizada.','sede');
        if(($_SESSION['tipo_usuario']??'')==='SUPERADMIN')AccessResponse::deny(403,'Seleccione una clínica y usuario autorizados.');
        $this->context="$this->c:$this->s:$this->u";
        $this->db=Database::connection();
        $this->service=new FarmaciaReportesService($this->db,$this->c,$this->s,$this->u);
        $access=$this->service->access();
        if($access==='sede')AccessResponse::deny(403,'Sede no autorizada.','sede');
        if($access!=='ok')AccessResponse::deny(403,'No tiene permiso para consultar Reportes de Farmacia.');
    }
    private function kind(): string
    {
        $kind=$_GET['report']??'ventas';
        if(!is_string($kind))throw new DomainException('Seleccione un reporte válido.');
        FarmaciaReportesService::definition($kind);
        return $kind;
    }
    public function page(): void
    {
        try{$reportKind=$this->kind();}catch(DomainException $e){AccessResponse::deny(404,$e->getMessage());}
        $reportDefinition=FarmaciaReportesService::definition($reportKind);
        $reportCatalog=FarmaciaReportesService::catalogo();
        $reportFilters=FarmaciaReportesService::filters('ventas',[]);
        $reportContext=$this->context;
        $almacenes=$this->service->almacenes();
        $activeView='farmacia_operaciones';$operationMode='reportes';$hideWelcomeBanner=true;
        header('Cache-Control: private, no-store');
        $this->renderDashboard(compact('reportKind','reportDefinition','reportCatalog','reportFilters','reportContext','almacenes','activeView','operationMode','hideWelcomeBanner'));
    }
    private function metadata(): array
    {
        $q=$this->db->prepare('SELECT c.nombre_comercial clinica,s.nombre sede,CONCAT_WS(\' \',u.nombres,u.apellidos) usuario FROM clinicas c JOIN sedes s ON s.clinica_id=c.id_clinica AND s.id_sede=? JOIN usuarios u ON u.clinica_id=c.id_clinica AND u.id_usuario=? WHERE c.id_clinica=?');
        $q->execute([$this->s,$this->u,$this->c]);$row=$q->fetch(PDO::FETCH_ASSOC);
        if(!$row)throw new DomainException('No se pudo verificar el contexto del reporte.');
        return $row+['impresion'=>(new DateTimeImmutable('now',new DateTimeZone('America/Lima')))->format('d/m/Y H:i:s')];
    }
    private function auditExport(string $kind,array $result,string $format):void
    {
        $f=$result['filters'];unset($f['q'],$f['page']);
        (new AuditLogRepository($this->db))->register([
            'clinica_id'=>$this->c,'sede_id'=>$this->s,'user_id'=>$this->u,'action'=>'EXPORTAR_REPORTE','module'=>'FARMACIA','entity'=>'REPORTE_FARMACIA','entity_id'=>null,'old_values'=>null,
            'new_values'=>json_encode(['reporte'=>$kind,'formato'=>$format,'registros'=>$result['total'],'filtros'=>$f],JSON_THROW_ON_ERROR),
            'ip'=>substr((string)($_SERVER['REMOTE_ADDR']??''),0,45),'user_agent'=>substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,500),'request_id'=>null
        ]);
    }
    public function api(): void
    {
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            if(($_GET['context']??null)!==$this->context){http_response_code(403);throw new DomainException('La sesión o sede cambió. Actualice la página antes de consultar o exportar.');}
            $kind=$this->kind();$format=$_GET['format']??'json';
            if(!in_array($format,['json','pdf'],true))throw new DomainException('Formato inválido.');
            if(isset($_GET['export'])&&$_GET['export']!=='1')throw new DomainException('Exportación inválida.');
            $export=$format==='pdf'||isset($_GET['export']);
            $result=$this->service->listado($kind,$_GET,$export);
            if($format==='pdf'){
                if($result['total']>1000)throw new DomainException('El PDF admite hasta 1 000 registros. Reduzca los filtros o exporte a Excel.');
                $reportDefinition=FarmaciaReportesService::definition($kind);
                $reportMetadata=$this->metadata();
                $reportWarehouses=$result['filters']['almacen']?$this->service->almacenes():[];
                require_once dirname(__DIR__,2).'/vendor/autoload.php';
                $options=new \Dompdf\Options();$options->set('isRemoteEnabled',false);$options->set('isPhpEnabled',false);$options->set('isJavascriptEnabled',false);
                $dompdf=new \Dompdf\Dompdf($options);
                ob_start();try{require __DIR__.'/../Views/reportes/farmacia.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}
                $dompdf->loadHtml($html,'UTF-8');$dompdf->setPaper('A5','landscape');$dompdf->render();
                $dompdf->getCanvas()->page_text(510,400,'{PAGE_NUM}/{PAGE_COUNT}', $dompdf->getFontMetrics()->getFont('DejaVu Sans'), 9, [0.22,0.32,0.44]);
                $this->auditExport($kind,$result,'PDF');
                header('Content-Type: application/pdf');header('Content-Disposition: attachment; filename="farmacia-'.$kind.'.pdf"');
                echo $dompdf->output();return;
            }
            if($export)$this->auditExport($kind,$result,'XLSX');
            echo json_encode(['success'=>true,'data'=>$result],JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
        }catch(DomainException $e){if(http_response_code()!==403)http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()],JSON_INVALID_UTF8_SUBSTITUTE);}
        catch(Throwable $e){error_log('Reportes Farmacia: '.$e->getMessage());http_response_code(500);header('Content-Type: application/json; charset=UTF-8');echo json_encode(['success'=>false,'message'=>'No se pudo generar el reporte. Verifique la conexión y las actualizaciones de Farmacia.']);}
    }
}
