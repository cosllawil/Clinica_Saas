<?php
declare(strict_types=1);
require_once __DIR__.'/../Services/CajaAdministracionService.php';
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Core/Csrf.php';
final class InterconsultasController extends BaseController {
    private PDO $db;
    private int $clinic, $branch, $doctor;
    private bool $admin;
    private bool $previewOwner = false;
    public function __construct(){
        if(session_status()!==PHP_SESSION_ACTIVE)session_start();
        $this->db=Database::connection();
        $this->clinic=(int)($_SESSION['clinica_id']??0); $this->branch=(int)($_SESSION['sede_id']??0); $user=(int)($_SESSION['usuario_id']??0);
        $q=$this->db->prepare("SELECT DISTINCT r.codigo FROM usuarios u JOIN usuario_rol ur ON ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 JOIN sedes s ON s.id_sede=? AND s.clinica_id=u.clinica_id AND s.estado=1 AND s.deleted_at IS NULL WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND ".CajaAdministracionService::BRANCH_ACCESS." AND p.codigo='VER_INTERCONSULTAS'");
        $q->execute([$this->branch,$user,$this->clinic]);$roles=$q->fetchAll(PDO::FETCH_COLUMN);
        if(!$roles){AccessResponse::deny(403, 'Acceso restringido a Interconsultas.');}
        $this->admin=in_array('ADMIN_CLINICA',$roles,true);
        if($this->admin){
            $owner=$this->db->prepare('SELECT 1 FROM usuarios u JOIN clinicas c ON c.id_clinica=u.clinica_id WHERE u.id_usuario=? AND u.clinica_id=? AND u.email=? AND c.correo=u.email');
            $owner->execute([$user,$this->clinic,'khaterine@test.com']);
            $this->previewOwner=(bool)$owner->fetchColumn();
        }
        $q=$this->db->prepare("SELECT ps.id_profesional FROM profesionales_salud ps JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=ps.clinica_id WHERE ps.clinica_id=? AND e.usuario_id=? AND ps.estado=1 AND e.estado='ACTIVO' AND e.deleted_at IS NULL AND (e.sede_id IS NULL OR e.sede_id=?) LIMIT 2");
        $q->execute([$this->clinic,$user,$this->branch]);$ids=$q->fetchAll(PDO::FETCH_COLUMN);$this->doctor=count($ids)===1?(int)$ids[0]:0;
        if(!$this->doctor&&!$this->admin){AccessResponse::deny(403, 'Acceso restringido.');}
        // Owner's functional sandbox: never write clinical records.
        if ($this->previewOwner) {
            $this->db->exec('CREATE TEMPORARY TABLE IF NOT EXISTS interconsultas_prueba LIKE interconsultas');
            $this->db->exec('DELETE FROM interconsultas_prueba');
            $q=$this->db->prepare('INSERT INTO interconsultas_prueba SELECT i.* FROM interconsultas i JOIN atenciones a ON a.id_atencion=i.atencion_id AND a.clinica_id=i.clinica_id WHERE i.clinica_id=? AND a.sede_id=?');
            $q->execute([$this->clinic,$this->branch]);
            foreach (($_SESSION['interconsultas_prueba'][$this->clinic][$this->branch]??[]) as $id=>$v) {
                $q=$this->db->prepare('UPDATE interconsultas_prueba SET medico_responde_id=?, respuesta=?, estado=?, fecha_respuesta=? WHERE id_interconsulta=? AND clinica_id=?');
                $q->execute([$v['medico_responde_id'],$v['respuesta'],$v['estado'],$v['fecha_respuesta'],(int)$id,$this->clinic]);
            }
            $this->doctor=0;
        }
        header('Cache-Control: private, no-store');
    }
    private function scope(string $tab): string {
        $d=$this->doctor;
        $eligible="EXISTS (SELECT 1 FROM profesional_especialidad pe JOIN especialidades es ON es.id_especialidad=pe.especialidad_id AND es.clinica_id=pe.clinica_id AND es.estado=1 AND es.deleted_at IS NULL WHERE pe.clinica_id=i.clinica_id AND pe.profesional_id=$d AND pe.especialidad_id=i.especialidad_solicitada_id)";
        return match($tab){
            'recibidas'=>"i.estado='PENDIENTE' AND i.medico_responde_id IS NULL AND $eligible",
            'mias'=>"i.estado='PENDIENTE' AND i.medico_responde_id=$d AND $eligible",
            'enviadas'=>"i.medico_solicitante_id=$d",
            'atendidas'=>"i.estado='RESPONDIDA' AND i.medico_responde_id=$d",
            'pendientes_admin'=>$this->admin&&!$d?"i.estado='PENDIENTE' AND i.medico_responde_id IS NULL":'1=0',
            'en_atencion_admin'=>$this->admin&&!$d?"i.estado='PENDIENTE' AND i.medico_responde_id IS NOT NULL":'1=0',
            'atendidas_admin'=>$this->admin&&!$d?"i.estado='RESPONDIDA'":'1=0',
            'todas'=>$this->admin&&!$d?'1=1':'1=0',default=>'1=0'};
    }
    private function base(): string {return " FROM ".($this->previewOwner?"interconsultas_prueba":"interconsultas")." i JOIN atenciones a ON a.id_atencion=i.atencion_id AND a.clinica_id=i.clinica_id JOIN pacientes p ON p.id_paciente=a.paciente_id AND p.clinica_id=a.clinica_id JOIN especialidades esp ON esp.id_especialidad=i.especialidad_solicitada_id AND esp.clinica_id=i.clinica_id LEFT JOIN servicios s ON s.id_servicio=a.servicio_id AND s.clinica_id=a.clinica_id LEFT JOIN prioridades_atencion pr ON pr.id_prioridad=i.prioridad_id LEFT JOIN profesionales_salud ps ON ps.id_profesional=i.medico_solicitante_id AND ps.clinica_id=i.clinica_id LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=i.clinica_id WHERE i.clinica_id=".$this->clinic." AND a.sede_id=".$this->branch;}
    private function fields():string{return "SELECT i.*,a.numero_atencion,p.numero_documento,p.historia_clinica,p.foto,p.tipo_documento,p.fecha_nacimiento,p.sexo,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) paciente,esp.nombre destino,s.nombre origen,pr.nombre prioridad,CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) solicitante,(SELECT CONCAT_WS(' ',er.nombres,er.apellido_paterno,er.apellido_materno) FROM profesionales_salud psr JOIN empleados er ON er.id_empleado=psr.empleado_id AND er.clinica_id=psr.clinica_id WHERE psr.id_profesional=i.medico_responde_id AND psr.clinica_id=i.clinica_id) especialista";}
    private function issueToken(int $id): string {
        $key=$this->clinic.':'.$this->branch.':'.(int)($_SESSION['usuario_id']??0);
        $tokens=&$_SESSION['interconsulta_navigation'][$key];
        if(!is_array($tokens))$tokens=[];
        foreach($tokens as $token=>$entry){if($entry['expires']<time())unset($tokens[$token]);elseif($entry['id']===$id)return $token;}
        if(count($tokens)>=500)array_shift($tokens);
        $token=bin2hex(random_bytes(24));$tokens[$token]=['id'=>$id,'expires'=>time()+7200];return $token;
    }
    private function resolveToken(string $token): int {
        if(!preg_match('/^[a-f0-9]{48}$/D',$token))return 0;
        $key=$this->clinic.':'.$this->branch.':'.(int)($_SESSION['usuario_id']??0);
        $entry=$_SESSION['interconsulta_navigation'][$key][$token]??null;
        return $entry&&$entry['expires']>=time()?(int)$entry['id']:0;
    }
    public function index():void{
        if (isset($_GET['token']) || isset($_GET['vista']) || isset($_GET['responder'])) {
            $viewMode=(string)($_GET['vista']??'');
            $id=$this->resolveToken((string)($_GET['token']??''));
            if(!$id || !in_array($viewMode,['ver','tomar','responder','respuesta','anular','imprimir'],true)){AccessResponse::deny(404, 'Solicitud no disponible.');}
            $scopes=$this->doctor?['recibidas','mias','enviadas','atendidas']:['todas'];
            $scope=implode(' OR ',array_map(fn($t)=>'('.$this->scope($t).')',$scopes));
            $q=$this->db->prepare($this->fields().$this->base().' AND i.id_interconsulta=? AND ('.$scope.')');
            $q->execute([$id]);$responseRow=$q->fetch(PDO::FETCH_ASSOC);
            if(!$responseRow){AccessResponse::deny(404, 'Solicitud no disponible.');}
            $responseRow['token']=$this->issueToken($id);
            $responseRow['estado_texto']=match($responseRow['estado']){'PENDIENTE'=>empty($responseRow['medico_responde_id'])?'Pendiente':'En Atención','RESPONDIDA'=>'Atendida','CANCELADA'=>'Anulada',default=>$responseRow['estado']};
            foreach(['fecha_solicitud','fecha_respuesta'] as $field)if(!empty($responseRow[$field]))$responseRow[$field]=date('d/m/Y H:i:s',strtotime($responseRow[$field]));
            $pending=$responseRow['estado']==='PENDIENTE';$assigned=(int)$responseRow['medico_responde_id'];
            $allowedScope=match($viewMode){'tomar'=>$this->scope('recibidas'),'responder'=>$this->scope('mias'),'anular'=>"i.medico_solicitante_id=".$this->doctor." AND i.estado='PENDIENTE' AND i.medico_responde_id IS NULL",default=>'1=0'};
            $q=$this->db->prepare('SELECT COUNT(*)'.$this->base().' AND i.id_interconsulta=? AND ('.$allowedScope.')');$q->execute([$id]);
            $canRespond=$this->doctor>0 && (bool)$q->fetchColumn();
            if($this->previewOwner)$canRespond=$pending && (in_array($viewMode,['tomar','anular'],true)?!$assigned:($viewMode==='responder'&&$assigned));
            $previewOwner=$this->previewOwner;$activeView='interconsultas';$hideWelcomeBanner=true;$this->renderDashboard(get_defined_vars());return;
        }

        $tabs=$this->doctor?['recibidas'=>'Recibidas','mias'=>'Mis interconsultas','enviadas'=>'Enviadas','atendidas'=>'Atendidas']:['todas'=>'Total interconsultas','pendientes_admin'=>'Pendientes','en_atencion_admin'=>'En atención','atendidas_admin'=>'Atendidas'];
        $tab=(string)($_GET['tab']??array_key_first($tabs));if(!isset($tabs[$tab]))$tab=array_key_first($tabs);
        $counts=[];foreach($tabs as $key=>$label)$counts[$key]=(int)$this->db->query('SELECT COUNT(*)'.$this->base().' AND ('.$this->scope($key).')')->fetchColumn();
        $period=(string)($_GET['periodo']??'hoy');
        $periods=['hoy'=>'Hoy','ayer'=>'Ayer','7'=>'Últimos 7 días','30'=>'Últimos 30 días','mes'=>'Este mes','todas'=>'Todas las fechas'];
        if(!isset($periods[$period]))$period='hoy';
        $filtered=($_GET['filtrar']??'')==='1';
        $search=$filtered?trim((string)($_GET['search']??'')):'';
        $args=[];$where=$this->base().' AND ('.$this->scope($tab).')';
        $rows=[];$total=0;$pages=1;$page=1;
        if($filtered){
        $today=new DateTimeImmutable('today',new DateTimeZone('America/Lima'));
        $from=match($period){'ayer'=>$today->modify('-1 day'),'7'=>$today->modify('-6 days'),'30'=>$today->modify('-29 days'),'mes'=>$today->modify('first day of this month'),default=>$today};
        $until=$period==='ayer'?$today:$today->modify('+1 day');
        if($period!=='todas'){$where.=' AND i.fecha_solicitud >= ? AND i.fecha_solicitud < ?';$args=[$from->format('Y-m-d H:i:s'),$until->format('Y-m-d H:i:s')];}
        if($search!==''){$where.=" AND (CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE ? OR p.numero_documento LIKE ? OR a.numero_atencion LIKE ? OR esp.nombre LIKE ?)";$args=array_merge($args,array_fill(0,4,'%'.$search.'%'));}
        $q=$this->db->prepare('SELECT COUNT(*)'.$where);$q->execute($args);$total=(int)$q->fetchColumn();$pages=max(1,(int)ceil($total/10));$page=min($pages,max(1,(int)($_GET['page']??1)));
        $q=$this->db->prepare($this->fields().$where.' ORDER BY i.fecha_solicitud DESC,i.id_interconsulta DESC LIMIT 10 OFFSET '.(($page-1)*10));$q->execute($args);$rows=$q->fetchAll(PDO::FETCH_ASSOC);
        foreach($rows as &$row)$row['token']=$this->issueToken((int)$row['id_interconsulta']);unset($row);
        }
        $doctor=$this->doctor;$previewOwner=$this->previewOwner;$activeView='interconsultas';$hideWelcomeBanner=true;$this->renderDashboard(get_defined_vars());
    }
    public function diagnoses():void{
        if(!$this->doctor&&!$this->previewOwner){AccessResponse::deny(403, 'No tienes permiso para esta operación.');}
        header('Content-Type: application/json; charset=UTF-8');
        $term='%'.trim((string)($_GET['q']??'')).'%';
        $q=$this->db->prepare("SELECT id_diagnostico id,CONCAT(codigo,' - ',descripcion) text FROM diagnosticos_cie10 WHERE estado=1 AND (clinica_id=? OR clinica_id IS NULL) AND (codigo LIKE ? OR descripcion LIKE ?) ORDER BY codigo LIMIT 30");$q->execute([$this->clinic,$term,$term]);echo json_encode(['results'=>$q->fetchAll(PDO::FETCH_ASSOC)],JSON_UNESCAPED_UNICODE);
    }
    public function ticket():void{
        $id=$this->resolveToken((string)($_GET['token']??''));$scopes=$this->doctor?['recibidas','mias','enviadas','atendidas']:['todas'];
        $where=implode(' OR ',array_map(fn($t)=>'('.$this->scope($t).')',$scopes));
        $q=$this->db->prepare($this->fields().$this->base().' AND i.id_interconsulta=? AND ('.$where.')');$q->execute([$id]);$r=$q->fetch(PDO::FETCH_ASSOC);
        if(!$r){AccessResponse::deny(404, 'Solicitud no disponible.');}
        $q=$this->db->prepare('SELECT c.nombre_comercial,c.correo,c.direccion,c.telefono,s.correo sede_correo,s.direccion sede_direccion,s.telefono sede_telefono FROM clinicas c JOIN sedes s ON s.clinica_id=c.id_clinica WHERE c.id_clinica=? AND s.id_sede=?');$q->execute([$this->clinic,$this->branch]);$institution=$q->fetch(PDO::FETCH_ASSOC);
        if(($_GET['pdf']??'')==='1'){require_once __DIR__.'/../Services/RecipePdfService.php';ob_start();try{require __DIR__.'/../Views/dashboard/interconsulta_ticket.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}RecipePdfService::respond($html,'ticket');return;}require __DIR__.'/../Views/dashboard/interconsulta_ticket.php';
    }
    public function action():void{
        header('Content-Type: application/json; charset=UTF-8');
        try{Csrf::verify((string)($_POST['_csrf']??''));}catch(Throwable){http_response_code(403);echo json_encode(['message'=>'Sesión inválida.']);return;}
        $id=$this->resolveToken((string)($_POST['token']??''));$op=(string)($_POST['op']??'');$d=$this->doctor;
        try{
            if((!$d&&!$this->previewOwner)||$id<=0)throw new DomainException('Acción no autorizada.');
            $scope=match($op){'tomar'=>$this->scope('recibidas'),'responder'=>$this->scope('mias'),'anular'=>"i.medico_solicitante_id=$d AND i.estado='PENDIENTE' AND i.medico_responde_id IS NULL",default=>throw new DomainException('Acción inválida.')};
            if ($this->previewOwner) {
                $scope=match($op){'tomar'=>"i.estado='PENDIENTE' AND i.medico_responde_id IS NULL",'responder'=>"i.estado='PENDIENTE' AND i.medico_responde_id IS NOT NULL",'anular'=>"i.estado='PENDIENTE' AND i.medico_responde_id IS NULL",default=>throw new DomainException('Acción inválida.')};
                if ($op==='tomar') {
                    $q=$this->db->prepare('SELECT ps.id_profesional FROM interconsultas_prueba i JOIN profesional_especialidad pe ON pe.clinica_id=i.clinica_id AND pe.especialidad_id=i.especialidad_solicitada_id JOIN profesionales_salud ps ON ps.id_profesional=pe.profesional_id AND ps.clinica_id=i.clinica_id AND ps.estado=1 JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=ps.clinica_id AND e.estado=\'ACTIVO\' AND e.deleted_at IS NULL WHERE i.id_interconsulta=? AND i.clinica_id=? AND (e.sede_id IS NULL OR e.sede_id=?) ORDER BY ps.id_profesional LIMIT 1');
                    $q->execute([$id,$this->clinic,$this->branch]);$d=(int)$q->fetchColumn();
                    if(!$d)throw new DomainException('No hay especialista disponible para la prueba.');
                }
            }
            $response='';if($op==='responder'){
                $evaluation=trim((string)($_POST['respuesta']??''));$conclusion=trim((string)($_POST['conclusion']??''));$recommendation=trim((string)($_POST['recomendacion']??''));$diagnosis=(int)($_POST['diagnostico']??0);
                if($evaluation==='')throw new DomainException('Ingrese la evaluación médica.');
                $response='Evaluación médica: '.$evaluation;
                if($diagnosis){$q=$this->db->prepare("SELECT CONCAT(codigo,' - ',descripcion) FROM diagnosticos_cie10 WHERE id_diagnostico=? AND estado=1 AND (clinica_id=? OR clinica_id IS NULL)");$q->execute([$diagnosis,$this->clinic]);$label=$q->fetchColumn();if(!$label)throw new DomainException('Diagnóstico no válido.');$response.="\nDiagnóstico CIE-10: ".$label;}
                if($conclusion!=='')$response.="\nConclusiones: ".$conclusion;if($recommendation!=='')$response.="\nRecomendaciones: ".$recommendation;
                if(strlen($response)>12000)throw new DomainException('La respuesta supera el límite de 12000 bytes.');
            }
            $set=match($op){'tomar'=>"i.medico_responde_id=$d",'responder'=>"i.respuesta=?,i.estado='RESPONDIDA',i.fecha_respuesta=NOW()",'anular'=>"i.estado='CANCELADA'"};
            $q=$this->db->prepare("UPDATE ".($this->previewOwner?"interconsultas_prueba":"interconsultas")." i JOIN atenciones a ON a.id_atencion=i.atencion_id AND a.clinica_id=i.clinica_id SET $set WHERE i.clinica_id=? AND a.sede_id=? AND i.id_interconsulta=? AND ($scope)");
            $q->execute(array_merge($op==='responder'?[$response]:[],[$this->clinic,$this->branch,$id]));if($q->rowCount()!==1)throw new DomainException('La solicitud ya no está disponible para esta acción.');
            if ($this->previewOwner) {
                $q=$this->db->prepare('SELECT medico_responde_id,respuesta,estado,fecha_respuesta FROM interconsultas_prueba WHERE id_interconsulta=? AND clinica_id=?');$q->execute([$id,$this->clinic]);
                $_SESSION['interconsultas_prueba'][$this->clinic][$this->branch][$id]=$q->fetch(PDO::FETCH_ASSOC);
            }
            echo json_encode(['success'=>true]);
        }catch(DomainException $e){http_response_code(409);echo json_encode(['message'=>$e->getMessage()]);}catch(Throwable $e){error_log($e->getMessage());http_response_code(500);echo json_encode(['message'=>'No se pudo realizar la acción.']);}
    }
}
