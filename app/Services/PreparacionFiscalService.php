<?php
declare(strict_types=1);
require_once __DIR__.'/FacturacionTenantService.php';
require_once __DIR__.'/TributosElectronicos.php';

/** Local read-only fiscal reconciliation. Never emits, signs, reserves or sends documents. */
final class PreparacionFiscalService {
    public function __construct(private PDO $db, private int $c, private int $s, private int $u) {}
    private function rows(string $sql,array $args):array {
        $q=$this->db->prepare($sql);$q->execute($args);return $q->fetchAll(PDO::FETCH_ASSOC);
    }
    public function enabled():bool {
        return (new FacturacionTenantService($this->db,$this->c,$this->s,$this->u))->integrationEnabled();
    }
    public function source(int $id):array {
        if(!$this->enabled())throw new DomainException('La preparación fiscal no está habilitada para esta sucursal.');
        $scope=[$this->c,$this->s,$id];
        $doc=$this->rows('SELECT id_comprobante,tipo_comprobante,serie,numero,estado,moneda,total,igv FROM comprobantes WHERE clinica_id=? AND sede_id=? AND id_comprobante=?',$scope)[0]??null;
        if(!$doc)throw new DomainException('Comprobante no disponible.');
        $items=$this->rows('SELECT d.id_detalle,d.concepto,d.tipo_item,d.cantidad,d.precio_unitario,d.subtotal,d.descuento,d.farmacia_importe_seguro,d.codigo_sunat,d.afectacion_igv FROM comprobante_detalle d JOIN comprobantes co ON co.id_comprobante=d.comprobante_id AND co.clinica_id=d.clinica_id WHERE co.clinica_id=? AND co.sede_id=? AND co.id_comprobante=? ORDER BY d.id_detalle',$scope);
        $paid=$this->rows('SELECT COALESCE(SUM(p.monto),0) monto FROM pagos p JOIN comprobantes co ON co.id_comprobante=p.comprobante_id AND co.clinica_id=p.clinica_id WHERE co.clinica_id=? AND co.sede_id=? AND co.id_comprobante=?',$scope)[0]['monto'];
        $returns=$this->rows('SELECT COUNT(*) n FROM farmacia_devoluciones WHERE clinica_id=? AND sede_id=? AND comprobante_id=?',$scope)[0]['n'];
        $farm=$this->rows('SELECT importe_seguro,importe_paciente FROM farmacia_ventas WHERE clinica_id=? AND sede_id=? AND comprobante_id=?',$scope)[0]??null;
        $charges=$this->rows('SELECT COALESCE(SUM(importe_financiador),0) monto FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND comprobante_id=?',$scope)[0]['monto'];
        $reason=self::eligibility($doc,$items,(string)$paid,(int)$returns,$farm,(string)$charges);
        return ['documento'=>$doc,'partidas'=>$items,'pagado'=>$paid,'motivo_bloqueo'=>$reason];
    }
    public static function eligibility(array $doc,array $items,string $paid,int $returns,?array $farm,string $insurance):?string {
        $c=NotaImportes::cents(...);
        if($doc['tipo_comprobante']!=='RECIBO'||$doc['estado']!=='EMITIDO'||$doc['moneda']!=='PEN'||!preg_match('/^(GEN|FAR)([0-9]{3,7})?$/D',$doc['serie']))return 'Solo se admite la evaluación de recibos internos emitidos en soles.';
        if($c((string)$doc['igv'])!==0)return 'El documento ya contiene impuestos registrados; requiere revisión individual.';
        if(!$items||$returns>0)return 'El documento no tiene partidas o registra devoluciones. Requiere conciliación.';
        if($c($insurance)>0||($farm&&$c((string)$farm['importe_seguro'])>0))return 'La operación incluye cobertura de seguro. Requiere separar al adquirente y al financiador.';
        if(str_starts_with($doc['serie'],'FAR')&&!$farm)return 'No se encontró la venta de farmacia vinculada.';
        $sum=0;foreach($items as $i){
            if($c((string)($i['descuento']??'0'))>0||$c((string)($i['farmacia_importe_seguro']??'0'))>0)return 'Existen descuentos o coberturas que requieren conciliación.';
            $gross=$c((string)$i['subtotal']);
            if($gross<=0||!is_numeric($i['cantidad'])||(float)$i['cantidad']<=0)return 'Existe una partida sin importe o cantidad válida.';
            $sum+=$gross;
        }
        if($sum!==$c((string)$doc['total'])||$sum!==$c($paid)||($farm&&$sum!==$c((string)$farm['importe_paciente'])))return 'El total de las partidas no coincide con los pagos registrados.';
        return null;
    }
    public static function calculate(array $source,array $classifications):array {
        if($source['motivo_bloqueo']!==null)throw new DomainException($source['motivo_bloqueo']);
        $items=$source['partidas'];if(count($items)!==count($classifications))throw new DomainException('Seleccione la afectación tributaria de todas las partidas.');
        $lines=[];$out=[];$c=NotaImportes::cents(...);
        foreach($items as $item){
            $id=(string)$item['id_detalle'];$code=$classifications[$id]??null;
            if(!is_string($code)||!in_array($code,['10','20','30'],true))throw new DomainException('Seleccione una afectación tributaria válida para cada partida.');
            $gross=$c((string)$item['subtotal']);$rate=$code==='10'?18:0;
            $net=intdiv($gross*100+intdiv(100+$rate,2),100+$rate);$tax=$gross-$net;
            if($net<=0||$tax!==intdiv($net*$rate+50,100))throw new DomainException('El importe de una partida no permite un desglose exacto del impuesto. Requiere revisión.');
            $lines[]=['afectacion'=>$code,'net'=>$net,'tax'=>$tax];
            $out[]=['id'=>$id,'base'=>number_format($net/100,2,'.',''),'igv'=>number_format($tax/100,2,'.',''),'total'=>number_format($gross/100,2,'.','')];
        }
        $t=TributosElectronicos::totals($lines);unset($t['lines']);
        if((int)round($t['total']*100)!==$c((string)$source['documento']['total']))throw new DomainException('Los totales no coinciden con el recibo.');
        return ['partidas'=>$out,'totales'=>array_map(static fn($v)=>number_format($v,2,'.',''),$t)];
    }
}
