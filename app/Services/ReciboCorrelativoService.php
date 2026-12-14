<?php
declare(strict_types=1);
final class ReciboCorrelativoService {
    public static function reservar(PDO $db,int $clinica,int $sede,string $tipo):array {
        if(!$db->inTransaction())throw new LogicException('La numeración requiere una transacción de venta.');
        if(!in_array($tipo,['recibo_caja','recibo_farmacia'],true))throw new LogicException('Tipo de recibo inválido.');
        $q=$db->prepare("SELECT id_serie,serie,inicio,ultimo_interno FROM facturacion_series WHERE clinica_id=? AND sede_id=? AND modo='INTERNO' AND tipo=? AND estado=1 FOR UPDATE");
        $q->execute([$clinica,$sede,$tipo]);$rows=$q->fetchAll(PDO::FETCH_ASSOC);
        if(count($rows)!==1)throw new DomainException('Configure una única serie interna activa para esta sucursal.');
        $r=$rows[0];$n=max((int)$r['inicio'],(int)$r['ultimo_interno']+1);
        if($n>99999999)throw new DomainException('Serie agotada. Configure una nueva serie.');
        $q=$db->prepare('UPDATE facturacion_series SET ultimo_interno=? WHERE id_serie=? AND clinica_id=? AND sede_id=?');$q->execute([$n,$r['id_serie'],$clinica,$sede]);
        return [$r['serie'],str_pad((string)$n,8,'0',STR_PAD_LEFT)];
    }
}
