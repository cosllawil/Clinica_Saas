<?php
declare(strict_types=1);

final class CupoCitaService
{
    public static function zona(PDO $db, int $clinica): DateTimeZone
    {
        $q=$db->prepare('SELECT timezone FROM clinicas WHERE id_clinica=?');
        $q->execute([$clinica]);
        try { return new DateTimeZone((string)($q->fetchColumn() ?: 'America/Lima')); }
        catch (Exception $e) { return new DateTimeZone('America/Lima'); }
    }

    public static function intervalos(array $p, DateTimeZone $zona): array
    {
        $inicio=new DateTimeImmutable($p['fecha'].' '.$p['hora_inicio'],$zona);
        $fin=new DateTimeImmutable($p['fecha'].' '.$p['hora_fin'],$zona);
        $min=max(1,(int)($p['duracion_cita'] ?: 30));
        $limite=max(0,(int)$p['cantidad_cupos']);
        $slots=[];
        for ($t=$inicio; $t<$fin; $t=$f) {
            $f=$t->modify("+$min minutes");
            if ($f>$fin || ($limite>0 && count($slots)>=$limite)) break;
            $slots[$t->format('H:i:s')]=$f->getTimestamp();
        }
        return $slots;
    }

    public static function validar(PDO $db,int $clinica,int $sede,int $id,string $fecha,string $hora,int $adicional,bool $lock=false): array
    {
        if (!in_array($adicional,[0,1],true) || !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9](?::00)?$/D',$hora)) throw new DomainException('Horario de cita no válido.');
        $hora=substr($hora,0,5).':00';
        $q=$db->prepare('SELECT * FROM programacion_medica WHERE id_programacion=? AND clinica_id=? AND sede_id=? AND fecha=? AND estado_id=1'.($lock?' FOR UPDATE':''));
        $q->execute([$id,$clinica,$sede,$fecha]);
        $p=$q->fetch(PDO::FETCH_ASSOC);
        if (!$p) throw new DomainException('La programación médica no está activa para esta fecha y sede.');
        $zona=self::zona($db,$clinica);
        $slots=self::intervalos($p,$zona);
        if ($adicional) {
            $inicio=new DateTimeImmutable($fecha.' '.$p['hora_inicio'],$zona);
            $fin=new DateTimeImmutable($fecha.' '.$p['hora_fin'],$zona);
            $t=new DateTimeImmutable($fecha.' '.$hora,$zona);
            $f=$t->modify('+'.max(1,(int)($p['duracion_cita'] ?: 30)).' minutes');
            if ($t<$inicio || $f>$fin || (int)$p['cupos_adicionales']<=0) throw new DomainException('La cita adicional debe estar dentro del horario y cupos autorizados del médico.');
            $vencimiento=$f->getTimestamp();
        } else {
            if (!isset($slots[$hora])) throw new DomainException('El cupo no corresponde al horario programado del médico.');
            $vencimiento=$slots[$hora];
        }
        if ($vencimiento<=time()) throw new DomainException('El horario de este cupo ha vencido. Seleccione otro cupo disponible.');
        $q=$db->prepare("SELECT hora_cita,es_adicional FROM citas WHERE clinica_id=? AND sede_id=? AND programacion_id=? AND fecha_cita=? AND estado NOT IN ('CANCELADA','CANCELADO','NO_ASISTIO','REPROGRAMADA')".($lock?' FOR UPDATE':''));
        $q->execute([$clinica,$sede,$id,$fecha]);
        $extras=0;
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $c) {
            if ((int)$c['es_adicional']===1) $extras++;
            if (!$adicional && !(int)$c['es_adicional'] && $c['hora_cita']===$hora) throw new DomainException('Este cupo ya tiene una cita registrada.');
        }
        if ($adicional && $extras >= (int)$p['cupos_adicionales']) throw new DomainException('Se agotaron los cupos adicionales autorizados.');
        return $p;
    }
}
