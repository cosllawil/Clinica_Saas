<?php
declare(strict_types=1);
require_once __DIR__.'/BillingPresentation.php';
final class AfectacionFiscal {
    public const LABELS=['10'=>'Gravado (18 %)','20'=>'Exonerado','30'=>'Inafecto'];
    public static function input(array $input,bool $enabled): array {
        if(!$enabled || !array_key_exists('afectacion_igv',$input)) return [0,null];
        $v=$input['afectacion_igv'];
        if($v==='') return [1,null];
        if(!is_string($v)||!isset(self::LABELS[$v])) throw new InvalidArgumentException('Seleccione una afectación tributaria válida.');
        return [1,$v];
    }
    public static function label(?string $v):string {return self::LABELS[$v??'']??'Sin clasificar';}
    public static function options(?string $v):string {
        $out='<option value="">Sin clasificar</option>';
        foreach(self::LABELS as $code=>$label) $out.='<option value="'.$code.'"'.((string)$code===$v?' selected':'').'>'.$label.'</option>';
        return $out;
    }
    public static function catalog(PDO $db,int $c,int $s,string $type,int $id):?string {
        $map=['consulta'=>['especialidades','id_especialidad'],'procedimiento'=>['procedimientos','id_procedimiento'],'insumo'=>['insumos','id_insumo'],'atencion'=>['servicios','id_servicio'],'medicamento'=>['medicamentos','id_medicamento']];
        if(!isset($map[$type])||$id<=0)return null;
        [$t,$pk]=$map[$type];$args=[$c,$id];$where='';
        if($type==='atencion'){$where=' AND sede_id=?';$args[]=$s;}
        if(in_array($type,['consulta','atencion','medicamento'],true))$where.=' AND deleted_at IS NULL';
        $q=$db->prepare("SELECT afectacion_igv FROM $t WHERE clinica_id=? AND $pk=? AND estado=1 $where");$q->execute($args);$row=$q->fetch(PDO::FETCH_ASSOC);
        if(!$row)return null;
        $v=$row['afectacion_igv'];
        return is_string($v)&&isset(self::LABELS[$v])?$v:null;
    }
    /** Serialize fiscal catalogue writes within a tenant until commit. */
    public static function lockClinic(PDO $db,int $c):void {
        if(!$db->inTransaction()) throw new LogicException('Se requiere una transacción fiscal.');
        $q=$db->prepare('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE');
        $q->execute([$c]);
        if(!$q->fetchColumn()) throw new InvalidArgumentException('Clínica no válida.');
    }
    /** Compare only explicitly verified equivalences; never infer from names or UNSPSC. */
    public static function conflict(PDO $db,int $c,int $s,string $type,int $id,?string $value):?array {
        if($id<=0 || !in_array($type,['consulta','atencion'],true)) return null;
        if($type==='atencion') {
            $q=$db->prepare('SELECT e.id_especialidad,e.nombre,e.afectacion_igv FROM servicios s JOIN especialidades e ON e.clinica_id=s.clinica_id AND e.id_especialidad=s.fiscal_especialidad_id WHERE s.clinica_id=? AND s.sede_id=? AND s.id_servicio=? AND s.deleted_at IS NULL AND e.deleted_at IS NULL');
            $q->execute([$c,$s,$id]);$e=$q->fetch(PDO::FETCH_ASSOC);
            if(!$e)return null;
            $eid=(int)$e['id_especialidad'];$skip=$id;
            $refs=[['catalogo'=>'Especialidades','nombre'=>$e['nombre'],'afectacion_igv'=>$e['afectacion_igv']]];
        } else {
            $eid=$id;$skip=0;$refs=[];
        }
        // Specialty is clinic-wide: examine verified services in all its branches.
        $q=$db->prepare('SELECT nombre,afectacion_igv FROM servicios WHERE clinica_id=? AND fiscal_especialidad_id=? AND id_servicio<>? AND deleted_at IS NULL ORDER BY id_servicio');
        $q->execute([$c,$eid,$skip]);
        while($row=$q->fetch(PDO::FETCH_ASSOC)) $refs[]=['catalogo'=>'Servicios','nombre'=>$row['nombre'],'afectacion_igv'=>$row['afectacion_igv']];
        return self::compareReferences($refs,$value);
    }
    public static function compareReferences(array $refs,?string $value):?array {
        $classified=[];
        foreach($refs as $r) {
            $v=$r['afectacion_igv']??null;
            if(is_string($v)&&isset(self::LABELS[$v]))$classified[$v]=$classified[$v]??$r;
        }
        if(!$classified)return null;
        if(count($classified)>1) return ['success'=>false,'message'=>'Las prestaciones equivalentes tienen clasificaciones registradas diferentes: '.implode(', ',array_map(static fn($v)=>self::label((string)$v),array_keys($classified))).'. No existe un valor único de referencia. Solicite una regularización tributaria antes de guardar.'];
        $code=(string)array_key_first($classified);
        if($code===$value)return null;
        $r=$classified[$code];
        return ['success'=>false,'message'=>'Existe una afectación tributaria diferente en una prestación equivalente.','fiscal_conflict'=>[
            'catalogo'=>$r['catalogo'],'prestacion'=>$r['nombre'],'seleccionado'=>self::label($value),'referencia'=>self::label($code),'codigo'=>$code
        ]];
    }
    public static function tarifa(PDO $db,int $c,int $s,int $id):?string {
        $q=$db->prepare('SELECT especialidad_id,procedimiento_id,insumo_id,servicio_id FROM tarifas_procedimiento WHERE id_tarifa=? AND clinica_id=? AND (sede_id=? OR sede_id IS NULL)');$q->execute([$id,$c,$s]);$r=$q->fetch(PDO::FETCH_ASSOC);if(!$r)return null;
        return self::tariffRow($db,$c,$s,$r);
    }
    public static function tariffRow(PDO $db,int $c,int $s,array $r):?string {
        $map=['consulta'=>'especialidad_id','procedimiento'=>'procedimiento_id','insumo'=>'insumo_id','atencion'=>'servicio_id'];$types=array_filter($map,static fn($col)=>!empty($r[$col]));if(count($types)!==1)return null;$type=array_key_first($types);return self::catalog($db,$c,$s,$type,(int)$r[$types[$type]]);
    }
}
