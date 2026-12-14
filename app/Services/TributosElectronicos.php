<?php
declare(strict_types=1);
require_once __DIR__.'/NotaImportes.php';
/** Supported paid operations only; never infer the affected items for a partial mixed note. */
final class TributosElectronicos {
    private const TAX = ['10'=>['1000',18,'gravadas'],'20'=>['9997',0,'exoneradas'],'30'=>['9998',0,'inafectas']];
    public static function totals(array $lines): array {
        $t=['base'=>0,'igv'=>0,'total'=>0,'gravadas'=>0,'exoneradas'=>0,'inafectas'=>0];
        foreach($lines as $l){$group=self::TAX[$l['afectacion']][2];$t[$group]+=$l['net'];$t['base']+=$l['net'];$t['igv']+=$l['tax'];}
        $t['total']=$t['base']+$t['igv'];return array_map(static fn($v)=>$v/100,$t)+['lines'=>$lines];
    }
    public static function line(array $l):array {
        $tax=self::TAX[$l['afectacion']??'']??null;
        if(!$tax||($l['tax_scheme']??'')!==$tax[0]||(int)($l['tax_count']??0)!==1||!is_numeric($l['tasa'])||(float)$l['tasa']!==(float)$tax[1])throw new DomainException('Afectación tributaria no soportada para esta nota.');
        $c=NotaImportes::cents(...);$net=$c($l['subtotal']);$igv=$c($l['igv']);$qty=$l['cantidad'];
        if(!is_numeric($qty)||(float)$qty<=0||$net<=0||$c($l['tax_base'])!==$net||$igv!==intdiv($net*$tax[1]+50,100)||!is_numeric($l['unit_net'])||!is_numeric($l['precio_unitario'])||abs((float)$l['unit_net']*(float)$qty-$net/100)>0.005001||abs((float)$l['precio_unitario']*(float)$qty-($net+$igv)/100)>0.010001||trim($l['concepto'])===''||trim($l['unidad'])==='')throw new DomainException('Los importes de la partida no son consistentes.');
        return $l+['net'=>$net,'tax'=>$igv,'rate'=>$tax[1]];
    }
    public static function noteReasons(string $type,bool $multiple=false):array {
        return match($type){'07'=>['01','09'],'08'=>['02'],default=>[]};
    }
    public static function note(array $ref,string $type,string $reason,string $amount,array $selection=[]):array {
        $c=NotaImportes::cents(...);$gross=$c($amount);$original=$c($ref['total']);
        if(!in_array($reason,self::noteReasons($type),true))throw new DomainException('Motivo no habilitado en este flujo.');
        if($gross<=0||$original<=0||($type==='07'&&($gross>$original||($reason==='01'&&$gross!==$original)))||$ref['has_adjustments']||$ref['moneda']!=='PEN'||empty($ref['items']))throw new DomainException('Referencia o importe no soportado: se requieren soles y partidas sin descuentos ni otros ajustes.');
        $lines=array_map(self::line(...),$ref['items']);$t=self::totals($lines);
        if((int)round($t['base']*100)!==$c($ref['subtotal'])||(int)round($t['igv']*100)!==$c($ref['igv'])||(int)round($t['total']*100)!==$original||(int)$ref['tax_count']!==count(array_unique(array_column($lines,'afectacion'))))throw new DomainException('Totales tributarios de referencia inconsistentes.');
        if($type==='07'&&$reason==='01'){if($selection)throw new DomainException('La anulación no admite partidas parciales.');return $t;}
        if($selection)return self::selected($lines,$type,$gross,$selection);
        if(count($lines)!==1)throw new DomainException('Para ajustar parcialmente o incrementar un comprobante con varias partidas se requiere seleccionar las partidas afectadas.');
        return self::selected($lines,$type,$gross,[0=>$amount]);
    }
    private static function split(int $gross,int $rate):array {
        $net=intdiv($gross*100+intdiv(100+$rate,2),100+$rate);$tax=$gross-$net;
        if($net<=0||$tax!==intdiv($net*$rate+50,100))throw new DomainException('Importe sin desglose tributario consistente.');
        return ['net'=>$net,'tax'=>$tax];
    }
    /** Explicit positions from the immutable original XML. Amounts are gross, in soles. */
    public static function selected(array $lines,string $type,int $gross,array $selection):array {
        $out=[];$sum=0;$seen=[];
        foreach($selection as $index=>$amount){
            if(!ctype_digit((string)$index)||!isset($lines[(int)$index])||isset($seen[(int)$index])||!is_string($amount))throw new DomainException('Partida o importe inválido.');
            $seen[(int)$index]=true;$l=$lines[(int)$index];$g=NotaImportes::cents($amount);
            if($g<=0||($type==='07'&&$g>$l['net']+$l['tax']))throw new DomainException('El importe supera la partida original o no es válido.');
            $split=self::split($g,$l['rate']);$l['net']=$split['net'];$l['tax']=$split['tax'];
            $qty=(float)$l['cantidad'];$l['unit_net']=round($l['net']/100/$qty,10);$l['precio_unitario']=round($g/100/$qty,10);$out[]=$l;$sum+=$g;
        }
        if($sum!==$gross)throw new DomainException('La suma de las partidas no coincide con el importe de la nota.');
        return self::totals($out);
    }
    private static function remaining(array $ref,array $history):array {
        $balances=[];foreach($ref['items'] as $i=>$line){$l=self::line($line);$balances[$i]=['net'=>$l['net'],'tax'=>$l['tax'],'rate'=>$l['rate']];}
        foreach($history as $h){
            if($h['tipo']!=='07')continue;
            if($h['motivo']==='01'){foreach($balances as &$b){$b['net']=$b['tax']=0;}unset($b);return $balances;}
            $selection=$h['partidas']??[];
            if(!$selection){if(count($balances)!==1)throw new DomainException('Existe un crédito anterior sin asignación de partidas. Revise su historial.');$selection=[0=>(string)$h['importe']];}
            $sum=0;foreach($selection as $i=>$amount){if(!isset($balances[$i]))throw new DomainException('Historial de partidas inconsistente.');$g=NotaImportes::cents((string)$amount);$sum+=$g;$t=self::split($g,$balances[$i]['rate']);foreach(['net','tax'] as $key){$balances[$i][$key]-=$t[$key];if($balances[$i][$key]<0)throw new DomainException('El historial excede la base o el impuesto de una partida.');}}
            if($sum!==NotaImportes::cents((string)$h['importe']))throw new DomainException('Historial de partidas inconsistente.');
        }
        return $balances;
    }
    public static function lineBalances(array $ref,array $history):array {
        return array_map(static fn($b)=>$b['net']+$b['tax'],self::remaining($ref,$history));
    }
    public static function validateSelection(array $ref,string $type,array $selection,array $history):void {
        if(!$selection||$type!=='07')return;
        $balances=self::remaining($ref,$history);
        foreach($selection as $i=>$amount){if(!isset($balances[$i]))throw new DomainException('Partida inválida.');$t=self::split(NotaImportes::cents((string)$amount),$balances[$i]['rate']);if($t['net']>$balances[$i]['net']||$t['tax']>$balances[$i]['tax'])throw new DomainException('El importe supera el saldo disponible de la partida o su impuesto.');}
    }
    public static function detail(array $l):\Greenter\Model\Sale\SaleDetail {
        $detail=(new \Greenter\Model\Sale\SaleDetail())->setCodProducto($l['codigo_interno']?:null)->setUnidad($l['unidad'])->setDescripcion($l['concepto'])->setCantidad((float)$l['cantidad'])->setMtoValorUnitario((float)$l['unit_net'])->setMtoValorVenta($l['net']/100)->setMtoBaseIgv($l['net']/100)->setPorcentajeIgv($l['rate'])->setIgv($l['tax']/100)->setTipAfeIgv($l['afectacion'])->setTotalImpuestos($l['tax']/100)->setMtoPrecioUnitario((float)$l['precio_unitario']);
        if(isset($l['discount'])){$d=$l['discount'];$detail->setDescuentos([(new \Greenter\Model\Sale\Charge())->setCodTipo('00')->setFactor($d['factor'])->setMontoBase($d['base']/100)->setMonto($d['amount']/100)]);}
        return $detail;
    }
    public static function applyTotals(\Greenter\Model\Sale\BaseSale $doc,array $t):void {
        $doc->setMtoOperGravadas($t['gravadas']?:null)->setMtoOperExoneradas($t['exoneradas']?:null)->setMtoOperInafectas($t['inafectas']?:null)->setMtoIGV($t['igv'])->setTotalImpuestos($t['igv'])->setValorVenta($t['base'])->setSubTotal($t['total'])->setMtoImpVenta($t['total']);
    }
    /** A 10% discount per taxable item, affecting the IGV base (catalogue 53, code 00). */
    public static function discountedFixture():array {
        $l=self::fixture(false)['lines'][0];$l['discount']=['factor'=>0.10,'base'=>10000,'amount'=>1000];$l['net']=9000;$l['tax']=1620;$l['precio_unitario']=106.20;return self::totals([$l]);
    }
    public static function fixture(bool $mixed):array {
        $spec=$mixed?[[ '10',2,5000],['20',1,3000],['30',1,2000]]:[['10',1,10000]];$lines=[];
        foreach($spec as $i=>[$code,$qty,$unit]){[$scheme,$rate]=self::TAX[$code];$net=$unit*$qty;$igv=intdiv($net*$rate+50,100);$lines[]=['afectacion'=>$code,'cantidad'=>$qty,'unidad'=>'NIU','concepto'=>'CONCEPTO FICTICIO '.($i+1).' SIN VALIDEZ TRIBUTARIA','codigo_interno'=>'TEST0'.($i+1),'codigo_sunat'=>'','unit_net'=>$unit/100,'precio_unitario'=>($net+$igv)/100/$qty,'net'=>$net,'tax'=>$igv,'rate'=>$rate];}
        return self::totals($lines);
    }
}
