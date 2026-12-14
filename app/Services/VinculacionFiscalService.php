<?php
declare(strict_types=1);
require_once __DIR__.'/PreparacionFiscalService.php';

/** Etapa 5C.1: preparación persistente BETA, sin emisión ni movimientos financieros. */
final class VinculacionFiscalService {
    public function __construct(private PDO $db, private int $c, private int $s, private int $u) {}
    private function query(string $sql,array $args): PDOStatement {
        $q=$this->db->prepare($sql); $q->execute($args); return $q;
    }
    /** Acquire before the POS reads or locks its operational rows, matching billing configuration lock order. */
    public function lockConfiguration(): void {
        if (!$this->db->inTransaction()) throw new LogicException('La vinculación requiere la transacción del POS.');
        if (!$this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c])->fetchColumn()) throw new DomainException('Clínica no disponible.');
    }
    public function enabled(): bool {
        return (new FacturacionTenantService($this->db,$this->c,$this->s,$this->u))->sandboxEnabled();
    }
    public static function snapshot(array $source): array {
        $classes=[];
        foreach($source['partidas'] as $item){
            $code=$item['afectacion_igv']??null;
            if(!is_string($code)||!in_array($code,['10','20','30'],true)) throw new DomainException('El recibo contiene partidas históricas sin clasificación tributaria. Requiere revisión antes de vincular.');
            $classes[(string)$item['id_detalle']]=$code;
        }
        return ['version'=>1,'ambiente'=>'BETA','documento'=>$source['documento'],'partidas'=>$source['partidas'],'pagado'=>$source['pagado'],'calculo'=>PreparacionFiscalService::calculate($source,$classes)];
    }
    /** Preserve an ineligible receipt without treating it as ready for electronic issuance. */
    public static function automaticSnapshot(array $source): array {
        try {
            return self::snapshot($source)+['estado'=>'PREPARADO','motivo_bloqueo'=>null];
        } catch (DomainException $e) {
            return ['version'=>1,'ambiente'=>'BETA','documento'=>$source['documento'],'partidas'=>$source['partidas'],'pagado'=>$source['pagado'],'calculo'=>null,'estado'=>'BLOQUEADO','motivo_bloqueo'=>$e->getMessage()];
        }
    }
    /** Called only from an authorized POS transaction for a newly registered receipt. */
    public function registerAutomatic(int $id,?array $receptor=null): void {
        if (!$this->db->inTransaction()) throw new LogicException('La vinculación requiere la transacción del POS.');
        if (!$this->enabled()) return;
        if (!$this->query("SELECT id_comprobante FROM comprobantes WHERE id_comprobante=? AND clinica_id=? AND sede_id=? AND tipo_comprobante='RECIBO' AND estado='EMITIDO' FOR UPDATE",[$id,$this->c,$this->s])->fetchColumn()) throw new DomainException('Recibo no disponible.');
        if ($this->query('SELECT id_vinculo FROM facturacion_vinculos_recibo WHERE clinica_id=? AND sede_id=? AND recibo_id=?',[$this->c,$this->s,$id])->fetchColumn()) return;
        $source=(new PreparacionFiscalService($this->db,$this->c,$this->s,$this->u))->source($id);
        // Sin pago del paciente no existe un comprobante electrónico de POS que preparar.
        if (NotaImportes::cents((string)$source['pagado']) <= 0) return;
        $snapshot=self::automaticSnapshot($source);
        if ($receptor!==null) { $snapshot['version']=2; $snapshot['receptor']=$receptor; }
        $this->query('INSERT INTO facturacion_vinculos_recibo (clinica_id,sede_id,recibo_id,usuario_id,preparacion) VALUES (?,?,?,?,?)',[$this->c,$this->s,$id,$this->u,json_encode($snapshot,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE)]);
    }
}
