<?php
declare(strict_types=1);
final class ReniecRepository {
    public function __construct(private PDO $db) {}
    private function query(string $sql,array $args=[]): PDOStatement {
        $q=$this->db->prepare($sql); $q->execute($args); return $q;
    }
    public function branches(): array {
        return $this->query("SELECT c.id_clinica,c.nombre_comercial,s.id_sede,s.nombre,s.estado,COALESCE(r.proveedor,'NINGUNO') proveedor FROM clinicas c LEFT JOIN sedes s ON s.clinica_id=c.id_clinica AND s.deleted_at IS NULL LEFT JOIN sede_reniec_config r ON r.sede_id=s.id_sede WHERE c.deleted_at IS NULL ORDER BY c.nombre_comercial,c.id_clinica,s.nombre,s.id_sede")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function monthlyConsumption(string $month): array {
        $start=$month.'-01 00:00:00';
        $end=(new DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d H:i:s');
        $rows=$this->query("SELECT sede_id, JSON_UNQUOTE(JSON_EXTRACT(new_values,'$.proveedor')) proveedor, COUNT(*) total FROM audit_logs WHERE module='RENIEC' AND action='CONSULTA_INTENTO' AND created_at>=? AND created_at<? GROUP BY sede_id, proveedor",[$start,$end])->fetchAll(PDO::FETCH_ASSOC);
        $counts=[];
        foreach($rows as $row) $counts[(int)$row['sede_id']][$row['proveedor']]=(int)$row['total'];
        return $counts;
    }
    public function latestMasitaPrexBalance(): ?array {
        $row=$this->query("SELECT new_values, created_at FROM audit_logs WHERE module='RENIEC' AND action='SALDO_MASITAPREX' ORDER BY id_audit DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if(!$row) return null;
        $values=json_decode((string)$row['new_values'],true);
        if(!is_array($values)) return null;
        return ['tipo'=>$values['tipo']??null,'creditosRestantes'=>$values['creditosRestantes']??null,'consultasRestantes'=>$values['consultasRestantes']??null,'created_at'=>$row['created_at']];
    }
    public function provider(int $c,int $s): string {
        return (string)($this->query("SELECT r.proveedor FROM sede_reniec_config r JOIN sedes s ON s.id_sede=r.sede_id JOIN clinicas c ON c.id_clinica=s.clinica_id WHERE s.id_sede=? AND s.clinica_id=? AND s.estado=1 AND s.deleted_at IS NULL AND c.estado='ACTIVA' AND c.deleted_at IS NULL",[$s,$c])->fetchColumn()?:'NINGUNO');
    }
    public function save(int $s,string $provider,int $u): void {
        $this->db->beginTransaction();
        try {
            $c=$this->query('SELECT clinica_id FROM sedes WHERE id_sede=? AND deleted_at IS NULL FOR UPDATE',[$s])->fetchColumn();
            if(!$c) throw new DomainException('Sucursal no encontrada.');
            $old=$this->query('SELECT proveedor FROM sede_reniec_config WHERE sede_id=?',[$s])->fetchColumn()?:'NINGUNO';
            $this->query('INSERT INTO sede_reniec_config(sede_id,proveedor) VALUES(?,?) ON DUPLICATE KEY UPDATE proveedor=VALUES(proveedor)',[$s,$provider]);
            $this->audit((int)$c,$s,$u,'CONFIGURAR', ['anterior'=>$old,'proveedor'=>$provider]);
            $this->db->commit();
        } catch(Throwable $e) { $this->db->rollBack(); throw $e; }
    }
    public function cached(int $s,string $dni): ?array {
        $row=$this->query('SELECT proveedor,raw_json,created_at,updated_at FROM reniec_cache WHERE sede_id=? AND dni=? LIMIT 1',[$s,$dni])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
    public function cache(int $s,string $provider,string $dni,array $payload,callable $merge): array {
        $this->db->beginTransaction();
        try {
            $raw=json_encode($payload,JSON_THROW_ON_ERROR);
            $this->query('INSERT INTO reniec_cache(sede_id,proveedor,dni,raw_json) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE dni=dni',[$s,$provider,$dni,$raw]);
            $row=$this->query('SELECT proveedor,raw_json,created_at,updated_at FROM reniec_cache WHERE sede_id=? AND dni=? FOR UPDATE',[$s,$dni])->fetch(PDO::FETCH_ASSOC);
            $combined=$merge($row,$payload,$provider,$dni);
            $this->query('UPDATE reniec_cache SET proveedor=?,raw_json=?,updated_at=NOW() WHERE sede_id=? AND dni=?',[$provider,json_encode($combined,JSON_THROW_ON_ERROR),$s,$dni]);
            $this->db->commit();
            return $combined;
        } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public function audit(int $c,int $s,int $u,string $action,array $values): void {
        $this->query('INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,new_values) VALUES(?,?,?,?,?,?,?,?)',[$c,$s,$u,$action,'RENIEC','sedes',$s,json_encode($values,JSON_THROW_ON_ERROR)]);
    }
}
