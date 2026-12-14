<?php
declare(strict_types=1);

final class SignosVitalesService
{
    public const FIELDS = [
        'peso'=>['Peso (kg)',0.01,9999.99,2,'scale'],
        'talla'=>['Talla (cm)',0.01,999.99,2,'ruler'],
        'temperatura'=>['Temperatura (°C)',0.1,999.9,1,'thermometer'],
        'presion_sistolica'=>['Presión sistólica (mmHg)',1,32767,0,'heart-pulse'],
        'presion_diastolica'=>['Presión diastólica (mmHg)',1,32767,0,'heart-pulse'],
        'frecuencia_cardiaca'=>['Frecuencia cardiaca (lpm)',0,32767,0,'heart'],
        'frecuencia_respiratoria'=>['Frecuencia respiratoria (rpm)',0,32767,0,'wind'],
        'saturacion_oxigeno'=>['Saturación de oxígeno (%)',0,100,2,'activity'],
        'glucosa'=>['Glucosa (mg/dL)',0,999999.99,2,'droplet'],
        'dolor_escala'=>['Escala de dolor (0 a 10)',0,10,0,'gauge'],
    ];
    public function __construct(private PDO $db) {}
    public static function obstetricEligible(array $patient): bool
    {
        if (($patient['sexo']??'') !== 'F') return false;
        $birth=(string)($patient['fecha_nacimiento']??'');
        $tz=new DateTimeZone('America/Lima');
        $d=DateTimeImmutable::createFromFormat('!Y-m-d',$birth,$tz);
        $today=new DateTimeImmutable('today',$tz);
        if (!$d || $d->format('Y-m-d')!==$birth || $d>$today) return false;
        $age=$d->diff($today)->y;
        return $age>=10 && $age<=49;
    }
    private function obstetricValues(int $clinic,int $branch,int $attention,array $payload,array $old): array
    {
        if (!array_key_exists('gestante',$payload)) return [];
        $q=$this->db->prepare('SELECT p.sexo,p.fecha_nacimiento FROM atenciones a JOIN pacientes p ON p.id_paciente=a.paciente_id AND p.clinica_id=a.clinica_id WHERE a.id_atencion=? AND a.clinica_id=? AND a.sede_id=?');
        $q->execute([$attention,$clinic,$branch]); $patient=$q->fetch(PDO::FETCH_ASSOC)?:[];
        if (($patient['sexo']??'')!=='F' || (!self::obstetricEligible($patient) && ($payload['obstetric_exception']??'')!=='1' && empty($old['gestante']))) throw new DomainException('Evaluación obstétrica no habilitada para esta paciente.');
        $state=$payload['gestante'];
        if (!in_array($state,['SI','NO','NO_DETERMINADO'],true)) throw new DomainException('Selecciona una condición de gestación válida.');
        $v=['gestante'=>$state,'gestacion_semanas'=>null,'gestacion_dias'=>null,'gestacion_fecha_evaluacion'=>null,'fecha_probable_parto'=>null];
        if ($state!=='SI') return $v;
        $w=filter_var($payload['gestacion_semanas']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>42]]);
        $d=filter_var($payload['gestacion_dias']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>6]]);
        if ($w===false || $d===false) throw new DomainException('Ingresa la edad gestacional en semanas (0 a 42) y días (0 a 6).');
        if (($old['gestante']??null)==='SI' && (int)$old['gestacion_semanas']===$w && (int)$old['gestacion_dias']===$d && !empty($old['fecha_probable_parto']) && !empty($old['gestacion_fecha_evaluacion'])) {
            $ref=new DateTimeImmutable($old['gestacion_fecha_evaluacion'],new DateTimeZone('America/Lima'));
            $fpp=$old['fecha_probable_parto'];
        } else {
            $ref=new DateTimeImmutable('today',new DateTimeZone('America/Lima'));
            $fpp=$ref->modify(sprintf('%+d days',280-$w*7-$d))->format('Y-m-d');
        }
        return array_replace($v,['gestacion_semanas'=>$w,'gestacion_dias'=>$d,'gestacion_fecha_evaluacion'=>$ref->format('Y-m-d'),'fecha_probable_parto'=>$fpp]);
    }
    public function employee(int $clinic,int $branch,int $user): ?int
    {
        $q=$this->db->prepare("SELECT id_empleado FROM empleados WHERE clinica_id=? AND usuario_id=? AND (sede_id IS NULL OR sede_id=?) AND estado='ACTIVO' AND deleted_at IS NULL LIMIT 2");
        $q->execute([$clinic,$user,$branch]); $ids=$q->fetchAll(PDO::FETCH_COLUMN);
        return count($ids)===1?(int)$ids[0]:null;
    }
    public function current(int $clinic,int $branch,int $attention): array
    {
        $q=$this->db->prepare('SELECT * FROM signos_vitales WHERE clinica_id=? AND sede_id=? AND atencion_id=? ORDER BY id_signo_vital DESC LIMIT 1');
        $q->execute([$clinic,$branch,$attention]); return $q->fetch(PDO::FETCH_ASSOC)?:[];
    }
    // All writers use the same transaction and attention lock. Missing keys preserve prior measurements.
    public function save(int $clinic,int $branch,int $attention,array $payload,int $user,?int $employee,bool $requireMeasurement=true,?int $expectedId=null,?string $expectedDate=null,bool $requireAnthropometry=false): void
    {
        if (!$this->db->inTransaction()) throw new LogicException('Se requiere una transacción.');
        if ($user <= 0) throw new DomainException('No se pudo identificar al usuario que registra los signos vitales.');
        $author=$this->db->prepare("SELECT id_usuario FROM usuarios WHERE id_usuario=? AND clinica_id=? AND estado='ACTIVO' AND deleted_at IS NULL");
        $author->execute([$user,$clinic]);
        if (!$author->fetchColumn()) throw new DomainException('El usuario no está autorizado para registrar signos vitales en esta clínica.');
        $lock=$this->db->prepare('SELECT estado FROM atenciones WHERE id_atencion=? AND clinica_id=? AND sede_id=? FOR UPDATE');
        $lock->execute([$attention,$clinic,$branch]);
        if (!in_array($lock->fetchColumn(),['ABIERTA','EN_ATENCION'],true)) throw new DomainException('La atención no está disponible para modificaciones.');
        $old=$this->current($clinic,$branch,$attention);
        if ($expectedId!==null && ($expectedId!==(int)($old['id_signo_vital']??0) || ($expectedDate!==null && $expectedDate!==(string)($old['fecha_registro']??'')))) throw new DomainException('El registro cambió. Vuelve a abrir el formulario.');
        $values=[];
        foreach(self::FIELDS as $key=>[$label,$min,$max,$scale]) {
            $raw=array_key_exists($key,$payload)?$payload[$key]:($old[$key]??null);
            if ($requireAnthropometry && in_array($key,['peso','talla'],true) && (!array_key_exists($key,$payload) || $raw===null || $raw==='')) throw new DomainException("Por favor, ingresa el campo $label.");
            if ($raw===null || $raw==='') { $values[$key]=null; continue; }
            if (!is_scalar($raw) || !is_numeric($raw)) throw new DomainException("Valor inválido: $label.");
            $n=(float)$raw;
            if (!is_finite($n) || $n<$min || $n>$max || abs($n-round($n,$scale))>0.000001) throw new DomainException("Valor fuera de rango o precisión inválida: $label.");
            $values[$key]=round($n,$scale);
        }
        if (!array_filter($values,static fn($v)=>$v!==null)) {
            if ($requireMeasurement || $old) throw new DomainException('Registra al menos una medición.');
            return;
        }
        $h=$values['talla']; $w=$values['peso'];
        // Legacy records may store metres. New triaje input uses centimetres.
        $m=$h!==null?($h>3?$h/100:$h):null;
        $values['imc']=$w!==null && $m>0?round($w/($m*$m),2):null;
        if ($values['imc']!==null && $values['imc']>999.99) throw new DomainException('Revisa el peso y la talla: IMC fuera del rango de almacenamiento.');
        $obstetric=$this->obstetricValues($clinic,$branch,$attention,$payload,$old);
        if ($old && !array_filter($values,static fn($v,$k)=>$v===null?($old[$k]??null)!==null:(float)($old[$k]??-1)!==(float)$v,ARRAY_FILTER_USE_BOTH) && !array_filter($obstetric,static fn($v,$k)=>$v===null?($old[$k]??null)!==null:(string)($old[$k]??'')!==(string)$v,ARRAY_FILTER_USE_BOTH)) return;
        $values=array_merge($values,$obstetric);
        $now=(new DateTimeImmutable('now',new DateTimeZone('America/Lima')))->format('Y-m-d H:i:s');
        $columns=array_keys($values);
        if ($old) {
            $sql='UPDATE signos_vitales SET '.implode('=?,',$columns).'=?, registrado_por=?, fecha_registro=? WHERE id_signo_vital=? AND clinica_id=? AND sede_id=? AND atencion_id=?';
            $this->db->prepare($sql)->execute([...array_values($values),$user,$now,$old['id_signo_vital'],$clinic,$branch,$attention]);
        } else {
            $columns=[...$columns,'clinica_id','sede_id','atencion_id','registrado_por','fecha_registro'];
            $this->db->prepare('INSERT INTO signos_vitales ('.implode(',',$columns).') VALUES ('.implode(',',array_fill(0,count($columns),'?')).')')->execute([...array_values($values),$clinic,$branch,$attention,$user,$now]);
        }
    }
}
