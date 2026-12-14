<?php
declare(strict_types=1);
require_once __DIR__.'/../Services/CajaAdministracionService.php';
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Services/SignosVitalesService.php';
require_once __DIR__.'/../Services/ClinicalAttentionService.php';

final class SignosVitalesController extends BaseController
{
    private PDO $db;
    private int $clinic,$branch,$user;
    private SignosVitalesService $service;
    private bool $canWrite=false;
    private ?int $employee=null;
    private function authorize(): bool
    {
        $this->user=(int)($_SESSION['usuario_id']??0); $this->clinic=(int)($_SESSION['clinica_id']??0); $this->branch=(int)($_SESSION['sede_id']??0);
        if (!$this->user || !$this->clinic || !$this->branch) return false;
        $this->db=Database::connection(); $this->service=new SignosVitalesService($this->db);
        $q=$this->db->prepare("SELECT DISTINCT r.codigo FROM usuarios u JOIN usuario_rol ur ON ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 JOIN sedes s ON s.id_sede=? AND s.clinica_id=u.clinica_id AND s.estado=1 AND s.deleted_at IS NULL WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND ".CajaAdministracionService::BRANCH_ACCESS." AND p.codigo='VER_SIGNOS_VITALES'");
        $q->execute([$this->branch,$this->user,$this->clinic]); $roles=$q->fetchAll(PDO::FETCH_COLUMN);
        $this->employee=$this->service->employee($this->clinic,$this->branch,$this->user);
        // El administrador de clínica tiene acceso operativo en su sede autorizada.
        $this->canWrite=in_array('ADMIN_CLINICA',$roles,true)
            || ($this->employee!==null && in_array('ENFERMERA',$roles,true));
        return (bool)$roles;
    }
    private function baseQuery(bool $includeScheduled = false): string
    {
        $source = 'atenciones';
        if ($includeScheduled) {
            // Only the active day's unstarted appointments supplement historical attention rows.
            $source="(SELECT id_atencion,uuid,numero_atencion,fecha_ingreso,estado,paciente_id,servicio_id,profesional_id,cita_id,financiador_id,clinica_id,sede_id,tipo_atencion FROM atenciones WHERE clinica_id=? AND sede_id=? AND tipo_atencion='CONSULTA_EXTERNA'
                UNION ALL
                SELECT 0,c.uuid,c.codigo_cita,TIMESTAMP(c.fecha_cita,c.hora_cita),'ABIERTA',c.paciente_id,pm.servicio_id,pm.profesional_id,c.id_cita,c.financiador_id,c.clinica_id,c.sede_id,'CONSULTA_EXTERNA'
                FROM citas c JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=c.clinica_id AND pm.sede_id=c.sede_id
                JOIN servicios sx ON sx.id_servicio=pm.servicio_id AND sx.clinica_id=c.clinica_id AND sx.sede_id=c.sede_id AND sx.tipo='CONSULTA_EXTERNA' AND sx.estado=1 AND sx.deleted_at IS NULL
                WHERE c.clinica_id=? AND c.sede_id=? AND c.estado IN ('RESERVADA','CONFIRMADA') AND c.fecha_cita=? AND NOT EXISTS (SELECT 1 FROM atenciones ax WHERE ax.cita_id=c.id_cita AND ax.clinica_id=c.clinica_id AND ax.sede_id=c.sede_id))";
        }
        return " FROM {$source} a JOIN pacientes p ON p.id_paciente=a.paciente_id AND p.clinica_id=a.clinica_id LEFT JOIN servicios s ON s.id_servicio=a.servicio_id AND s.clinica_id=a.clinica_id AND s.sede_id=a.sede_id LEFT JOIN profesionales_salud ps ON ps.id_profesional=a.profesional_id AND ps.clinica_id=a.clinica_id LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=a.clinica_id LEFT JOIN citas c ON c.id_cita=a.cita_id AND c.clinica_id=a.clinica_id AND c.sede_id=a.sede_id LEFT JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=a.clinica_id AND pm.sede_id=a.sede_id LEFT JOIN especialidades esp ON esp.id_especialidad=pm.especialidad_id AND esp.clinica_id=a.clinica_id LEFT JOIN consultorios co ON co.id_consultorio=pm.consultorio_id AND co.clinica_id=a.clinica_id AND co.sede_id=a.sede_id LEFT JOIN financiadores f ON f.id_financiador=a.financiador_id AND f.clinica_id=a.clinica_id LEFT JOIN signos_vitales v ON v.id_signo_vital=(SELECT MAX(v2.id_signo_vital) FROM signos_vitales v2 WHERE v2.atencion_id=a.id_atencion AND v2.clinica_id=a.clinica_id AND v2.sede_id=a.sede_id) WHERE a.clinica_id=? AND a.sede_id=? AND a.tipo_atencion='CONSULTA_EXTERNA'";
    }
    private function columns(): string
    {
        return "SELECT a.id_atencion,a.uuid,a.numero_atencion,a.fecha_ingreso,CASE WHEN a.estado='ABIERTA' AND c.estado IN ('CANCELADA','NO_ASISTIO','REPROGRAMADA') THEN 'CANCELADA' ELSE a.estado END AS estado,p.uuid AS paciente_uuid,p.historia_clinica,p.numero_documento,p.fecha_nacimiento,p.sexo,p.estado AS paciente_estado,p.foto,p.nombres,p.apellido_paterno,p.apellido_materno,CONCAT_WS(' ',p.apellido_paterno,p.apellido_materno,p.nombres) AS paciente,s.nombre AS servicio,esp.nombre AS especialidad_nombre,co.nombre AS consultorio,CONCAT_WS(' ',e.nombres,e.apellido_paterno) AS medico,f.nombre AS financiador,v.id_signo_vital,v.fecha_registro";
    }
    public function index(): void
    {
        header('Cache-Control: no-store, private'); header('Referrer-Policy: no-referrer');
        if (empty($_SESSION['usuario_id'])) {AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login');}
        $svDenied=!$this->authorize(); $activeView='signos_vitales';
        if ($svDenied) {AccessResponse::deny(403, 'No tienes autorización para acceder a signos vitales.');}
        $canWrite=$this->canWrite; $today=(new DateTimeImmutable('now',new DateTimeZone('America/Lima')))->format('Y-m-d');
        $search=substr(trim((string)($_GET['search']??'')),0,150);$status=(string)($_GET['triaje']??'');$page=max(1,(int)($_GET['page']??1));
        $period=(string)($_GET['periodo']??'hoy');
        $day=new DateTimeImmutable($today,new DateTimeZone('America/Lima'));
        $from=$to=$today;
        if (!in_array($period,['hoy','ayer','7','30','mes','todas'],true)) $period='hoy';
        switch ($period) {
            case 'ayer': $from=$to=$day->modify('-1 day')->format('Y-m-d'); break;
            case '7': $from=$day->modify('-6 days')->format('Y-m-d'); break;
            case '30': $from=$day->modify('-29 days')->format('Y-m-d'); break;
            case 'mes': $from=$day->modify('first day of this month')->format('Y-m-d'); break;

        }
        if (!in_array($status,['','pendiente','registrado'],true)) $status='';
        $selected=null;$measurements=[];$rows=[];$total=0;$pages=1;$svError=null;
        try {
            $uuid=trim((string)($_GET['atencion']??''));
            if ($uuid!=='') {
                $q=$this->db->prepare($this->columns().$this->baseQuery().' AND a.uuid=? LIMIT 1');$q->execute([$this->clinic,$this->branch,$uuid]);$selected=$q->fetch(PDO::FETCH_ASSOC);
                if (!$selected) {http_response_code(404);$svError='Atención no encontrada.';}
                else $measurements=$this->service->current($this->clinic,$this->branch,(int)$selected['id_atencion']);
            } elseif (($_GET['filtrar']??'')==='1') {
                $where=$this->baseQuery(true);$args=[$this->clinic,$this->branch,$this->clinic,$this->branch,$today,$this->clinic,$this->branch];
                if ($period!=='todas') {$where.=' AND a.fecha_ingreso>=? AND a.fecha_ingreso<DATE_ADD(?, INTERVAL 1 DAY)';$args[]=$from;$args[]=$to;}
                if ($status==='pendiente') $where.=" AND v.id_signo_vital IS NULL AND a.estado IN ('ABIERTA','EN_ATENCION') AND (c.id_cita IS NULL OR c.estado NOT IN ('CANCELADA','NO_ASISTIO','REPROGRAMADA'))";
                if ($status==='registrado') $where.=' AND v.id_signo_vital IS NOT NULL';
                if ($search!=='') {$where.=" AND (a.numero_atencion LIKE ? OR p.numero_documento LIKE ? OR p.historia_clinica LIKE ? OR CONCAT_WS(' ',p.apellido_paterno,p.apellido_materno,p.nombres) LIKE ? OR s.nombre LIKE ?)";for($i=0;$i<5;$i++)$args[]='%'.$search.'%';}
                $q=$this->db->prepare('SELECT COUNT(*)'.$where);$q->execute($args);$total=(int)$q->fetchColumn();$pages=max(1,(int)ceil($total/10));$page=min($page,$pages);$offset=($page-1)*10;
                $q=$this->db->prepare($this->columns().$where.' ORDER BY a.fecha_ingreso DESC,a.id_atencion DESC LIMIT 10 OFFSET '.$offset);$q->execute($args);$rows=$q->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch(Throwable $e){error_log('Signos vitales: '.$e->getMessage());http_response_code(500);$svError='No fue posible cargar los signos vitales.';}
        $this->renderDashboard(compact('activeView','svDenied','canWrite','search','period','status','page','pages','selected','measurements','rows','total','svError'));
    }
    public function prepare(): void
    {
        header('Content-Type: application/json; charset=UTF-8'); header('Cache-Control: no-store');
        try {
            if (!$this->authorize() || !$this->canWrite) { http_response_code(403); echo json_encode(['success'=>false,'message'=>'No tienes autorización para registrar triaje.']); return; }
            $uuid=trim((string)($_POST['cita_uuid']??''));
            if (!preg_match('/^(?:[a-f0-9]{32}|[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12})$/Di',$uuid)) throw new DomainException('Cita no válida.');
            $row=ClinicalAttentionService::fromDatabase($this->db)->prepare($uuid,$this->clinic,$this->branch,$this->user,false,
                fn(array $appointment, ?array $existing): bool => $this->canWrite,
                (string)($_SERVER['REMOTE_ADDR']??''),(string)($_SERVER['HTTP_USER_AGENT']??''),$_SERVER['HTTP_X_REQUEST_ID']??null);
            echo json_encode(['success'=>true,'uuid'=>$row['uuid']]);
        } catch(DomainException $e) { http_response_code(422); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
        catch(Throwable $e) { error_log('Preparación de triaje: '.$e->getMessage()); http_response_code(500); echo json_encode(['success'=>false,'message'=>'No se pudo preparar el triaje.']); }
    }
    public function save(): void
    {
        header('Content-Type: application/json; charset=UTF-8');header('Cache-Control: no-store');
        try {
            if (!$this->authorize() || !$this->canWrite) {http_response_code(403);echo json_encode(['success'=>false,'message'=>'No tienes autorización clínica para registrar signos vitales.']);return;}
            $uuid=(string)($_POST['atencion']??'');
            $q=$this->db->prepare($this->columns().$this->baseQuery().' AND a.uuid=? LIMIT 1');$q->execute([$this->clinic,$this->branch,$uuid]);$row=$q->fetch(PDO::FETCH_ASSOC);
            if (!$row) {http_response_code(404);echo json_encode(['success'=>false,'message'=>'Atención no encontrada.']);return;}
            if (!in_array($row['estado'],['ABIERTA','EN_ATENCION'],true)) throw new DomainException('La atención no está disponible para registrar signos vitales.');
            $this->db->beginTransaction();
            $this->service->save($this->clinic,$this->branch,(int)$row['id_atencion'],$_POST,$this->user,$this->employee,true,(int)($_POST['registro_id']??0),(string)($_POST['registro_fecha']??''),true);
            $this->db->commit();
            error_log(sprintf('SignosVitales save: user=%d clinic=%d branch=%d attention=%d', $this->user, $this->clinic, $this->branch, (int)$row['id_atencion']));
            echo json_encode(['success'=>true,'message'=>'Signos vitales guardados correctamente.']);
        } catch(DomainException $e){if(isset($this->db)&&$this->db->inTransaction())$this->db->rollBack();http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}
        catch(Throwable $e){if(isset($this->db)&&$this->db->inTransaction())$this->db->rollBack();error_log('Signos vitales: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo guardar el registro.']);}
    }
}
