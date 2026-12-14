<?php
declare(strict_types=1);
final class HistoriaArchivosService {
    public function __construct(private PDO $db, private int $clinic, private int $branch, private int $user, private int $patient) {}
    private function query(string $sql,array $args): PDOStatement { $q=$this->db->prepare($sql); $q->execute($args); return $q; }
    private function scope(): array { return [$this->clinic,$this->branch,$this->patient]; }
    public function permission(string $code): bool {
        return (bool)$this->query('SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo=? LIMIT 1',[$this->user,$this->clinic,$code])->fetchColumn();
    }
    public function professional(): int {
        return (int)$this->query("SELECT ps.id_profesional FROM profesionales_salud ps JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=ps.clinica_id WHERE ps.clinica_id=? AND e.usuario_id=? AND (e.sede_id IS NULL OR e.sede_id=?) AND e.estado='ACTIVO' AND e.deleted_at IS NULL AND ps.estado=1 AND ps.colegio_profesional='CMP' ORDER BY ps.id_profesional LIMIT 1",[$this->clinic,$this->user,$this->branch])->fetchColumn();
    }
    public function data(): array {
        $a=$this->query("SELECT id_atencion,numero_atencion,estado,profesional_id FROM atenciones WHERE clinica_id=? AND sede_id=? AND paciente_id=? AND estado<>'CANCELADA' ORDER BY fecha_ingreso DESC",$this->scope())->fetchAll(PDO::FETCH_ASSOC);
        $studies=$this->query('SELECT id_estudio,nombre,modalidad FROM estudios_imagenes WHERE clinica_id=? AND estado=1 ORDER BY nombre',[$this->clinic])->fetchAll(PDO::FETCH_ASSOC);
        $pending=$this->query("SELECT d.id_detalle,o.numero_orden,e.nombre FROM imagen_orden_detalle d JOIN imagen_ordenes o ON o.id_orden=d.orden_id AND o.clinica_id=d.clinica_id JOIN atenciones a ON a.id_atencion=o.atencion_id AND a.clinica_id=o.clinica_id AND a.sede_id=o.sede_id JOIN estudios_imagenes e ON e.id_estudio=d.estudio_id AND e.clinica_id=d.clinica_id WHERE a.clinica_id=? AND a.sede_id=? AND a.paciente_id=? AND d.estado IN ('PENDIENTE','REALIZADO') AND o.estado NOT IN ('CANCELADA','INFORMADA')",$this->scope())->fetchAll(PDO::FETCH_ASSOC);
        $professional=$this->professional();
        $write=$this->permission('historia.crear');
        $documentExpiry=[];
        if($write) {
            $docs=$this->query('SELECT t.id_documento, GREATEST(0,TIMESTAMPDIFF(SECOND,NOW(),DATE_ADD(t.fecha,INTERVAL 10 HOUR))) AS remaining FROM documentos_paciente t LEFT JOIN atenciones a ON a.id_atencion=t.atencion_id AND a.clinica_id=t.clinica_id AND a.paciente_id=t.paciente_id WHERE t.clinica_id=? AND t.paciente_id=? AND (t.atencion_id IS NULL OR a.sede_id=?) AND t.subido_por=? AND t.deleted_at IS NULL AND t.fecha<=NOW()',[$this->clinic,$this->patient,$this->branch,$this->user])->fetchAll(PDO::FETCH_ASSOC);
            foreach($docs as $doc) $documentExpiry[(int)$doc['id_documento']]=(int)$doc['remaining'];
        }
        return ['attentions'=>$a,'studies'=>$studies,'pending'=>$pending,'professional'=>$professional,'write'=>$write,'documentExpiry'=>$documentExpiry,'report'=>$professional && $this->permission('imagenes.informar'),'catalog'=>$this->permission('imagenes.catalogo')];
    }
    private function storage(): string {
        $root=realpath((string)($_SERVER['DOCUMENT_ROOT']??'')); if(!$root) throw new RuntimeException('Directorio web no disponible.');
        $dir=getenv('CLINICAL_PRIVATE_STORAGE') ?: dirname($root).DIRECTORY_SEPARATOR.'clinisaas_clinical_private';
        if(!is_dir($dir)&&!mkdir($dir,0700,true)) throw new RuntimeException('No se pudo crear almacenamiento privado.');
        $real=realpath($dir); if(!$real || str_starts_with(strtolower($real.DIRECTORY_SEPARATOR),strtolower($root.DIRECTORY_SEPARATOR))) throw new RuntimeException('Configure almacenamiento fuera del directorio web.');
        return $real;
    }
    private function upload(bool $required): ?array {
        $f=$_FILES['archivo']??null; if(!$f || $f['error']===UPLOAD_ERR_NO_FILE){if($required)throw new DomainException('Seleccione un archivo.');return null;}
        if($f['error']!==UPLOAD_ERR_OK || $f['size']<1 || $f['size']>20*1024*1024 || !is_uploaded_file($f['tmp_name']))throw new DomainException('Archivo inválido o superior a 20 MB.');
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $ext=['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'][$mime]??null;
        if(!$ext)throw new DomainException('Solo se permiten PDF, JPG y PNG.');
        $key=bin2hex(random_bytes(24)).'.'.$ext; $path=$this->storage().DIRECTORY_SEPARATOR.$key;
        if(!move_uploaded_file($f['tmp_name'],$path))throw new RuntimeException('No se pudo guardar el archivo.');
        return ['key'=>$key,'path'=>$path,'mime'=>$mime,'ext'=>$ext,'name'=>mb_substr(basename(str_replace('\\','/',$f['name'])),0,255),'hash'=>hash_file('sha256',$path)];
    }
    private function audit(string $action,string $entity,int $id): void {
        $this->query('INSERT INTO audit_logs (clinica_id,sede_id,user_id,action,module,entity,entity_id) VALUES (?,?,?,?,?,?,?)',[$this->clinic,$this->branch,$this->user,$action,'HCE',$entity,$id]);
    }
    private function text(string $key,int $max,bool $required=false): string { $v=trim((string)($_POST[$key]??'')); if(($required&&$v==='')||mb_strlen($v)>$max)throw new DomainException('Revise los campos obligatorios y su longitud.'); return $v; }
    public function save(string $action): void {
        $file=null; $this->db->beginTransaction();
        try {
            if($action==='eliminar_documento') {
                if(!$this->permission('historia.crear'))throw new DomainException('No tiene permiso para eliminar documentos.');
                $id=(int)($_POST['documento_id']??0);
                $updated=$this->query('UPDATE documentos_paciente t LEFT JOIN atenciones a ON a.id_atencion=t.atencion_id AND a.clinica_id=t.clinica_id AND a.paciente_id=t.paciente_id SET t.deleted_at=NOW(),t.deleted_by=? WHERE t.id_documento=? AND t.clinica_id=? AND t.paciente_id=? AND (t.atencion_id IS NULL OR a.sede_id=?) AND t.subido_por=? AND t.deleted_at IS NULL AND t.fecha<=NOW() AND NOW()<DATE_ADD(t.fecha,INTERVAL 10 HOUR)',[$this->user,$id,$this->clinic,$this->patient,$this->branch,$this->user]);
                if($updated->rowCount()!==1)throw new DomainException('No se puede eliminar el documento: plazo de 10 horas vencido, documento no disponible o sin autorización.');
                $this->audit('ELIMINAR','documentos_paciente',$id);
            } elseif(in_array($action,['documento','orden'],true)) {
                if(!$this->permission('historia.crear'))throw new DomainException('No tiene permiso de registro clínico.');
                $aid=(int)($_POST['atencion_id']??0); $a=$aid?$this->query("SELECT id_atencion,profesional_id,estado FROM atenciones WHERE clinica_id=? AND sede_id=? AND paciente_id=? AND id_atencion=? AND estado<>'CANCELADA' FOR UPDATE",[...$this->scope(),$aid])->fetch(PDO::FETCH_ASSOC):null;
                if($aid&&!$a)throw new DomainException('Atención no válida.');
                if($action==='documento') {
                    $type=$this->text('tipo',100,true);$desc=$this->text('descripcion',500);$file=$this->upload(true);
                    $this->query('INSERT INTO documentos_paciente (clinica_id,paciente_id,atencion_id,tipo_documento,nombre_archivo,ruta_archivo,extension,mime_type,hash_archivo,descripcion,subido_por) VALUES (?,?,?,?,?,?,?,?,?,?,?)',[$this->clinic,$this->patient,$aid?:null,$type,$file['name'],$file['key'],$file['ext'],$file['mime'],$file['hash'],$desc,$this->user]);
                    $this->audit('ADJUNTAR','documentos_paciente',(int)$this->db->lastInsertId());
                } else {
                    $professional=$this->professional(); if(!$a||!$professional||(int)$a['profesional_id']!==$professional||!in_array($a['estado'],['ABIERTA','EN_ATENCION'],true))throw new DomainException('Solo el médico asignado puede solicitar estudios durante una atención abierta.');
                    $study=(int)($_POST['estudio_id']??0);if(!$this->query('SELECT 1 FROM estudios_imagenes WHERE id_estudio=? AND clinica_id=? AND estado=1',[$study,$this->clinic])->fetchColumn())throw new DomainException('Estudio inválido.');
                    $priority=$this->text('prioridad',20,true);if(!in_array($priority,['NORMAL','URGENTE','EMERGENCIA'],true))throw new DomainException('Prioridad inválida.');
                    $this->query('INSERT INTO imagen_ordenes (clinica_id,sede_id,numero_orden,atencion_id,profesional_id,prioridad) VALUES (?,?,?,?,?,?)',[$this->clinic,$this->branch,'IMG-'.strtoupper(bin2hex(random_bytes(10))),$aid,$professional,$priority]);$id=(int)$this->db->lastInsertId();
                    $this->query('INSERT INTO imagen_orden_detalle (clinica_id,orden_id,estudio_id,region_anatomica,observacion) VALUES (?,?,?,?,?)',[$this->clinic,$id,$study,$this->text('region',120),$this->text('descripcion',500)]);$this->audit('SOLICITAR','imagen_ordenes',$id);
                }
            } elseif($action==='informe') {
                $professional=$this->professional();if(!$professional||!$this->permission('imagenes.informar'))throw new DomainException('No tiene autorización para informar estudios.');
                $id=(int)($_POST['detalle_id']??0);
                $d=$this->query("SELECT d.id_detalle,o.id_orden FROM imagen_orden_detalle d JOIN imagen_ordenes o ON o.id_orden=d.orden_id AND o.clinica_id=d.clinica_id JOIN atenciones a ON a.id_atencion=o.atencion_id AND a.clinica_id=o.clinica_id AND a.sede_id=o.sede_id WHERE a.clinica_id=? AND a.sede_id=? AND a.paciente_id=? AND d.id_detalle=? AND d.estado IN ('PENDIENTE','REALIZADO') AND o.estado NOT IN ('CANCELADA','INFORMADA') FOR UPDATE",[...$this->scope(),$id])->fetch(PDO::FETCH_ASSOC);
                if(!$d || $this->query('SELECT 1 FROM imagen_resultados WHERE clinica_id=? AND detalle_id=?',[$this->clinic,$id])->fetchColumn())throw new DomainException('Estudio no disponible o ya informado.');
                $report=$this->text('informe',20000,true);$conclusion=$this->text('conclusion',10000,true);$file=$this->upload(false);
                $this->query('INSERT INTO imagen_resultados (clinica_id,detalle_id,informe,conclusion,archivo_url,informado_por,fecha_informe) VALUES (?,?,?,?,?,?,NOW())',[$this->clinic,$id,$report,$conclusion,$file['key']??null,$professional]);$rid=(int)$this->db->lastInsertId();
                $this->query("UPDATE imagen_orden_detalle SET estado='INFORMADO' WHERE clinica_id=? AND id_detalle=?",[$this->clinic,$id]);
                $this->query("UPDATE imagen_ordenes SET estado='INFORMADA' WHERE clinica_id=? AND id_orden=? AND NOT EXISTS (SELECT 1 FROM imagen_orden_detalle WHERE clinica_id=? AND orden_id=? AND estado NOT IN ('INFORMADO','CANCELADO'))",[$this->clinic,$d['id_orden'],$this->clinic,$d['id_orden']]);$this->audit('INFORMAR','imagen_resultados',$rid);
            } elseif($action==='catalogo') {
                if(!$this->permission('imagenes.catalogo'))throw new DomainException('No tiene autorización para administrar estudios.');
                $mod=$this->text('modalidad',20,true);if(!in_array($mod,['RX','TAC','RM','ECO','MAMOGRAFIA','OTRO'],true))throw new DomainException('Modalidad inválida.');
                $this->query('INSERT INTO estudios_imagenes (clinica_id,codigo,nombre,modalidad) VALUES (?,?,?,?)',[$this->clinic,$this->text('codigo',30,true),$this->text('nombre',180,true),$mod]);$this->audit('CREAR','estudios_imagenes',(int)$this->db->lastInsertId());
            } else throw new DomainException('Acción inválida.');
            $this->db->commit();
        } catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();if($file)@unlink($file['path']);throw $e;}
    }
    public function download(string $kind,int $id,bool $attachment): void {
        if($kind==='documento') $r=$this->query('SELECT t.ruta_archivo AS file,t.nombre_archivo AS name,t.atencion_id FROM documentos_paciente t LEFT JOIN atenciones a ON a.id_atencion=t.atencion_id AND a.clinica_id=t.clinica_id AND a.paciente_id=t.paciente_id WHERE t.clinica_id=? AND t.paciente_id=? AND (t.atencion_id IS NULL OR a.sede_id=?) AND t.id_documento=? AND t.deleted_at IS NULL',[$this->clinic,$this->patient,$this->branch,$id])->fetch(PDO::FETCH_ASSOC);
        else if($kind==='imagen') $r=$this->query("SELECT r.archivo_url AS file,CONCAT('estudio-',r.id_resultado) AS name,a.id_atencion AS atencion_id FROM imagen_resultados r JOIN imagen_orden_detalle d ON d.id_detalle=r.detalle_id AND d.clinica_id=r.clinica_id JOIN imagen_ordenes o ON o.id_orden=d.orden_id AND o.clinica_id=d.clinica_id JOIN atenciones a ON a.id_atencion=o.atencion_id AND a.clinica_id=o.clinica_id AND a.sede_id=o.sede_id WHERE a.clinica_id=? AND a.sede_id=? AND a.paciente_id=? AND r.id_resultado=?",[...$this->scope(),$id])->fetch(PDO::FETCH_ASSOC);
        else $r=null;
        if(!$r || !preg_match('/^[a-f0-9]{48}\.(pdf|jpg|png)$/D',(string)$r['file'])){http_response_code(404);return;}
        $path=$this->storage().DIRECTORY_SEPARATOR.$r['file'];if(!is_file($path)){http_response_code(404);return;}
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);if(!in_array($mime,['application/pdf','image/jpeg','image/png'],true)){http_response_code(404);return;}
        $this->query('INSERT INTO clinical_access_logs (clinica_id,sede_id,user_id,paciente_id,atencion_id,action) VALUES (?,?,?,?,?,?)',[$this->clinic,$this->branch,$this->user,$this->patient,$r['atencion_id'],$attachment?'DOWNLOAD':'VIEW']);
        $name=pathinfo($r['name'],PATHINFO_FILENAME).'.'.pathinfo($path,PATHINFO_EXTENSION);
        header('Content-Type: '.$mime);header('X-Content-Type-Options: nosniff');header('Content-Security-Policy: sandbox');header('Content-Disposition: '.($attachment?'attachment':'inline')."; filename*=UTF-8''".rawurlencode($name));header('Content-Length: '.filesize($path));readfile($path);
    }
}
