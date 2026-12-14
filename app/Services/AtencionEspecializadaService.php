<?php
declare(strict_types=1);
require_once __DIR__.'/CajaAdministracionService.php';

final class AtencionEspecializadaService
{
    public function __construct(private PDO $db) {}
    public const FIELDS = ['odontograma' => ['alergia_anestesicos', 'trastorno_coagulacion', 'enfermedad_cardiovascular', 'observaciones_medicas'], 'ortodoncia' => ['observaciones'], 'examen-mental' => ['aspecto_actitud', 'aspecto_actitud_observaciones', 'conciencia_orientacion', 'conciencia_orientacion_observaciones', 'pensamiento_lenguaje', 'pensamiento_lenguaje_observaciones', 'sensopercepcion', 'sensopercepcion_observaciones', 'afectividad_animo', 'afectividad_animo_observaciones', 'juicio_conciencia', 'juicio_conciencia_observaciones'], 'psicometria' => ['instrumento', 'motivo', 'actitud', 'observaciones_conductuales', 'validez', 'resultados_cuantitativos', 'impacto_diagnostico', 'interpretacion'], 'ginecologia' => ['fur', 'fpp', 'gestaciones', 'partos', 'abortos', 'cesareas', 'anticonceptivo', 'examen_mamas', 'examen_pelvico', 'altura_uterina', 'lcf'], 'pediatria' => ['semanas_gestacion', 'peso_nacer', 'apgar', 'percentil_peso_edad', 'percentil_talla_edad', 'perimetro_cefalico', 'vacunacion', 'desarrollo_psicomotor']];
    private const SELECTS = ['aspecto_actitud' => ['','','Colaborador','Hostil','Indiferente','Inquieto','Otro'],
'conciencia_orientacion' => ['','','Lucido','Desorientado','Obnubilado','Estupor'],
'pensamiento_lenguaje' => ['','','Normal','Bradipsiquia','Taquipsiquia','Delirios'],
'sensopercepcion' => ['','','SinAlteraciones','AlucinacionesAuditivas','AlucinacionesVisuales','Ilusiones'],
'afectividad_animo' => ['','','Eutimico','Deprimido','Ansioso','Euforico','Aplanado'],
'juicio_conciencia' => ['','','Conservado','Debilitado','Nulo'],
'instrumento' => ['','','Beck Depresion','Beck Ansiedad','MMPI-2','WAIS-IV','WISC-V','Bender','Rorschach','Figura Humana','Mini-Mental','Millon','Otro'],
'actitud' => ['','','Colaborador','Ansioso','Resistente','Apatico','Impulsivo','Otro'],
'validez' => ['','','Valida','Dudosa','Invalida'],
'impacto_diagnostico' => ['','','Confirma','Modifica','NoConcluyente','Complementaria']];
    public function access(int $clinic,int $branch,int $user): array
    {
        $q=$this->db->prepare("SELECT DISTINCT r.codigo FROM usuarios u JOIN usuario_rol ur ON ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 JOIN sedes s ON s.id_sede=? AND s.clinica_id=u.clinica_id AND s.estado=1 AND s.deleted_at IS NULL WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND ".CajaAdministracionService::BRANCH_ACCESS." AND p.codigo='VER_CONSULTA_EXTERNA'");
        $q->execute([$branch,$user,$clinic]);return $q->fetchAll(PDO::FETCH_COLUMN);
    }
    public function professional(int $clinic,int $branch,int $user,int $professional): ?array
    {
        $q=$this->db->prepare("SELECT ps.id_profesional,ps.tipo_profesional,ps.colegio_profesional,e.id_empleado FROM profesionales_salud ps JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=ps.clinica_id WHERE ps.id_profesional=? AND ps.clinica_id=? AND ps.estado=1 AND e.usuario_id=? AND e.estado='ACTIVO' AND e.deleted_at IS NULL AND (e.sede_id IS NULL OR e.sede_id=?)");
        $q->execute([$professional,$clinic,$user,$branch]);return $q->fetch(PDO::FETCH_ASSOC)?:null;
    }
    public function context(int $clinic,int $branch,int $attention): string
    {
        $q=$this->db->prepare("SELECT esp.nombre,esp.codigo,s.tipo_formulario_atencion,s.nombre AS servicio FROM atenciones a JOIN servicios s ON s.id_servicio=a.servicio_id AND s.clinica_id=a.clinica_id AND s.sede_id=a.sede_id LEFT JOIN citas c ON c.id_cita=a.cita_id AND c.clinica_id=a.clinica_id AND c.sede_id=a.sede_id LEFT JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=a.clinica_id AND pm.sede_id=a.sede_id LEFT JOIN especialidades esp ON esp.id_especialidad=pm.especialidad_id AND esp.clinica_id=a.clinica_id WHERE a.id_atencion=? AND a.clinica_id=? AND a.sede_id=?");
        $q->execute([$attention,$clinic,$branch]);$row=$q->fetch(PDO::FETCH_ASSOC);if(!$row)return 'GENERAL';
        $text=mb_strtolower(($row['nombre']??'').' '.($row['codigo']??'').' '.($row['tipo_formulario_atencion']??'').' '.($row['servicio']??''),'UTF-8');
        foreach(['ODONTOLOGIA'=>'/odontolog|dentis|ortodon/iu','PSIQUIATRIA'=>'/psiquiatr/iu','PSICOLOGIA'=>'/psicolog/iu','GINECOLOGIA'=>'/ginecolog|obstetr/iu','PEDIATRIA'=>'/pediatr/iu'] as $type=>$pattern)if(preg_match($pattern,$text))return $type;
        return 'GENERAL';
    }
    public function allowed(int $clinic,int $professional,string $context): array
    {
        $q=$this->db->prepare("SELECT e.nombre,e.codigo FROM profesional_especialidad pe JOIN especialidades e ON e.id_especialidad=pe.especialidad_id AND e.clinica_id=pe.clinica_id WHERE pe.clinica_id=? AND pe.profesional_id=? AND e.estado=1 AND e.deleted_at IS NULL");
        $q->execute([$clinic,$professional]);$patterns=['ODONTOLOGIA'=>'/odontolog|dentis|ortodon/iu','PSIQUIATRIA'=>'/psiquiatr/iu','PSICOLOGIA'=>'/psicolog/iu','GINECOLOGIA'=>'/ginecolog|obstetr/iu','PEDIATRIA'=>'/pediatr/iu'];
        if(!isset($patterns[$context]))return [];
        foreach($q->fetchAll(PDO::FETCH_ASSOC) as $r)if(preg_match($patterns[$context],$r['nombre'].' '.$r['codigo']))return match($context){'ODONTOLOGIA'=>['odontograma','ortodoncia'],'PSICOLOGIA','PSIQUIATRIA'=>['examen-mental','psicometria'],'GINECOLOGIA'=>['ginecologia'],'PEDIATRIA'=>['pediatria']};
        return [];
    }
    public function load(int $clinic,int $branch,int $attention,array $allowed): array
    {
        if(!$allowed)return [];
        $q=$this->db->prepare('SELECT formulario,contenido FROM atencion_formulario_especializado WHERE clinica_id=? AND sede_id=? AND atencion_id=?');$q->execute([$clinic,$branch,$attention]);$result=[];
        foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row)if(in_array($row['formulario'],$allowed,true))$result[$row['formulario']]=json_decode($row['contenido'],true,512,JSON_THROW_ON_ERROR);
        return $result;
    }
    public function save(int $clinic,int $branch,int $attention,int $professional,int $user,array $allowed,array $payload): void
    {
        if(!$this->db->inTransaction())throw new LogicException('Se requiere una transacción.');
        foreach($payload as $tab=>$data){
            if(!in_array($tab,$allowed,true)||!is_array($data))throw new DomainException('Formulario especializado no autorizado.');
            $clean=[];
            foreach($data as $key=>$value){
                if($tab==='odontograma'&&$key==='piezas'){$clean[$key]=$this->teeth($value);continue;}
                if($tab==='ortodoncia'&&$key==='fotos'){$clean[$key]=$this->photos($value);continue;}
                if(!in_array($key,self::FIELDS[$tab],true)||(!is_string($value)&&!is_bool($value)))throw new DomainException('Campo especializado inválido.');
                if(is_string($value)&&mb_strlen($value)>12000)throw new DomainException('Texto especializado demasiado largo.');
                $boolean=in_array($key,['alergia_anestesicos','trastorno_coagulacion','enfermedad_cardiovascular'],true);
                if($boolean!==is_bool($value))throw new DomainException('Tipo de dato especializado inválido.');
                if(is_string($value)&&$value!==''){
                    if(in_array($key,['fur','fpp'],true)&&(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value)||!checkdate((int)substr($value,5,2),(int)substr($value,8,2),(int)substr($value,0,4))))throw new DomainException('Fecha especializada inválida.');
                    if(in_array($key,['gestaciones','partos','abortos','cesareas','lcf','semanas_gestacion','peso_nacer','altura_uterina','perimetro_cefalico'],true)&&(!is_numeric($value)||!is_finite((float)$value)||(float)$value<0))throw new DomainException('Medición especializada inválida.');
                }
                if(isset(self::SELECTS[$key]) && !in_array($value,self::SELECTS[$key],true))throw new DomainException('Opción especializada inválida.');
                $clean[$key]=$value;
            }
            $q=$this->db->prepare('INSERT INTO atencion_formulario_especializado (clinica_id,sede_id,atencion_id,profesional_id,registrado_por,formulario,contenido) VALUES (?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE contenido=VALUES(contenido),registrado_por=VALUES(registrado_por),profesional_id=VALUES(profesional_id)');
            $q->execute([$clinic,$branch,$attention,$professional,$user,$tab,json_encode($clean,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE)]);
        }
    }
    private function teeth($value): array
    {
        if(!is_array($value)||count($value)>52)throw new DomainException('Odontograma inválido.');$result=[];$seen=[];
        $whole=['state-absent','state-extracted','state-to-extract','state-crown-good','state-crown-bad'];$part=['state-caries','state-restored','state-sealant-good','state-sealant-bad'];
        foreach($value as $tooth){if(!is_array($tooth))throw new DomainException('Pieza inválida.');$n=(string)($tooth['pieza']??'');$state=$tooth['estado_diente']??null;$faces=$tooth['caras']??[];
            if(!preg_match('/^(?:[1-4][1-8]|[5-8][1-5])$/D',$n)||isset($seen[$n])||($state!==null&&!in_array($state,$whole,true))||!is_array($faces))throw new DomainException('Pieza o condición inválida.');$seen[$n]=true;
            foreach($faces as $face=>$condition)if(!in_array($face,['vestibular','distal','palatino','mesial','oclusal','raiz'],true)||!in_array($condition,$part,true))throw new DomainException('Superficie dental inválida.');
            $roots=$tooth['raices']??[];if(!is_array($roots)||count($roots)>3)throw new DomainException('Raíces dentales inválidas.');foreach($roots as $root)if($root!==null&&!in_array($root,$part,true))throw new DomainException('Condición radicular inválida.');
            $result[]=['pieza'=>$n,'estado_diente'=>$state,'caras'=>$faces,'raices'=>array_values($roots)];
        }return $result;
    }
    private function photos($value): array
    {
        if(!is_array($value)||count($value)>6)throw new DomainException('Máximo 6 fotografías por atención.');$out=[];$total=0;
        foreach($value as $uri){if(!is_string($uri)||!preg_match('~^data:image/(jpeg|png|webp);base64,([A-Za-z0-9+/=]+)$~D',$uri,$m))throw new DomainException('Formato de fotografía no válido.');$bin=base64_decode($m[2],true);$total+=strlen($bin?:'');$info=$bin?@getimagesizefromstring($bin):false;
            if(!$info||strlen($bin)>2*1024*1024||$total>4*1024*1024||$info['mime']!=='image/'.$m[1]||$info[0]*$info[1]>20000000)throw new DomainException('Fotografía inválida o límite de tamaño superado.');$out[]=$uri;
        }return $out;
    }
}
