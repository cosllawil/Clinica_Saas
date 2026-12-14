<?php

declare(strict_types=1);

final class HospitalizacionOrdenService
{
    public function __construct(private PDO $db) {}

    public function servicios(int $clinic, int $branch): array
    {
        $q = $this->db->prepare("SELECT id_servicio,nombre FROM servicios WHERE clinica_id=? AND sede_id=? AND tipo='HOSPITALIZACION' AND estado=1 AND deleted_at IS NULL ORDER BY nombre");
        $q->execute([$clinic,$branch]);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function load(int $clinic, int $branch, int $attention): ?array
    {
        $q = $this->db->prepare("SELECT o.*,s.nombre AS servicio_nombre, CONCAT(d.codigo,' - ',d.descripcion) AS diagnostico_nombre FROM hospitalizacion_ordenes o JOIN servicios s ON s.id_servicio=o.servicio_id AND s.clinica_id=o.clinica_id AND s.sede_id=o.sede_id JOIN diagnosticos_cie10 d ON d.id_diagnostico=o.diagnostico_id AND (d.clinica_id=o.clinica_id OR d.clinica_id IS NULL) WHERE o.clinica_id=? AND o.sede_id=? AND o.atencion_id=?");
        $q->execute([$clinic,$branch,$attention]);
        return $q->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Called inside the existing clinical transaction, after the attention row has been locked.
    public function save(int $clinic,int $branch,int $attention,int $professional,int $user,bool $authorized,bool $finalize,bool $provided,mixed $data): bool
    {
        $old=$this->load($clinic,$branch,$attention);
        if ($provided && !$authorized) throw new DomainException('No está autorizado para emitir órdenes de hospitalización.');
        if (!$provided) {
            if (!$finalize || !$old || $old['estado']!=='BORRADOR') return false;
            if (!$authorized) throw new DomainException('La orden de hospitalización requiere la validación del médico responsable.');
            $data=$old;
        }
        if ($old && $old['estado']!=='BORRADOR') throw new DomainException('La orden ya fue emitida y no puede modificarse desde consulta externa.');
        if ($data===null) {
            if ($old) $this->db->prepare("DELETE FROM hospitalizacion_ordenes WHERE clinica_id=? AND sede_id=? AND atencion_id=? AND estado='BORRADOR'")->execute([$clinic,$branch,$attention]);
            return false;
        }
        if (!is_array($data)) throw new DomainException('Solicitud de hospitalización inválida.');
        $service=filter_var($data['servicio_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        $diagnosis=filter_var($data['diagnostico_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        $priority=$data['prioridad']??'';
        $date=$data['fecha_prevista']??'';
        $reason=$data['motivo']??''; $instructions=$data['indicaciones']??'';
        if (!$service || !$diagnosis || !is_string($priority) || !in_array($priority,['INMEDIATA','PROGRAMADA'],true) || !is_string($reason) || !is_string($instructions) || !is_string($date)) throw new DomainException('Complete los datos de hospitalización.');
        $reason=mb_strtoupper(trim($reason),'UTF-8'); $instructions=mb_strtoupper(trim($instructions),'UTF-8');
        if ($reason==='' || mb_strlen($reason)>4000 || mb_strlen($instructions)>4000) throw new DomainException('Ingrese el motivo de hospitalización y verifique la extensión de los textos (máximo 4000 caracteres).');
        $today=(new DateTimeImmutable('today',new DateTimeZone('America/Lima')))->format('Y-m-d');
        if ($date==='' && $priority==='INMEDIATA') $date=$today;
        $dt=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
        if (!$dt || $dt->format('Y-m-d')!==$date || ($priority==='PROGRAMADA' && $date<$today) || ($priority==='INMEDIATA' && $date!==$today)) throw new DomainException('Verifique la fecha prevista de ingreso según la prioridad.');
        $q=$this->db->prepare("SELECT 1 FROM servicios WHERE id_servicio=? AND clinica_id=? AND sede_id=? AND tipo='HOSPITALIZACION' AND estado=1 AND deleted_at IS NULL");$q->execute([$service,$clinic,$branch]);
        if (!$q->fetchColumn()) throw new DomainException('Seleccione un servicio hospitalario activo de la sede.');
        $q=$this->db->prepare('SELECT 1 FROM atencion_diagnostico WHERE clinica_id=? AND atencion_id=? AND diagnostico_id=?');$q->execute([$clinic,$attention,$diagnosis]);
        if (!$q->fetchColumn()) throw new DomainException('El diagnóstico de ingreso debe pertenecer a la atención médica.');
        $state=$finalize?'PENDIENTE':'BORRADOR';
        $this->db->prepare("INSERT INTO hospitalizacion_ordenes (clinica_id,sede_id,atencion_id,servicio_id,profesional_id,diagnostico_id,prioridad,fecha_prevista,motivo,indicaciones,estado,usuario_id,fecha_emision) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE servicio_id=VALUES(servicio_id),profesional_id=VALUES(profesional_id),diagnostico_id=VALUES(diagnostico_id),prioridad=VALUES(prioridad),fecha_prevista=VALUES(fecha_prevista),motivo=VALUES(motivo),indicaciones=VALUES(indicaciones),estado=VALUES(estado),usuario_id=VALUES(usuario_id),fecha_emision=VALUES(fecha_emision)")->execute([$clinic,$branch,$attention,$service,$professional,$diagnosis,$priority,$date,$reason,$instructions,$state,$user,$finalize?(new DateTimeImmutable('now',new DateTimeZone('America/Lima')))->format('Y-m-d H:i:s'):null]);
        return $finalize;
    }
}
