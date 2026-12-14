<?php
declare(strict_types=1);
/** Conservative credit reservation, in cents. Debit notes do not increase this limit. */
final class NotaImportes {
    public static function cents(string $amount):int {
        if(!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/D',$amount))throw new DomainException('Ingrese un importe válido con hasta dos decimales.');
        $p=explode('.',$amount);return (int)$p[0]*100+(int)str_pad($p[1]??'',2,'0');
    }
    public static function summary(int $original,array $credits):array {
        $used=0;$cancelled=false;
        foreach($credits as $credit){if(($credit['tipo']??'07')!=='07')continue;$used+=self::cents((string)$credit['importe']);$cancelled=$cancelled||$credit['motivo']==='01';}
        return ['used'=>$used,'available'=>max(0,$original-$used),'cancelled'=>$cancelled];
    }
    public static function validate(int $original,string $type,string $reason,int $amount,array $credits):void {
        if($original<=0||$amount<=0||!in_array($type,['07','08'],true))throw new DomainException('Importe o tipo de nota inválido.');
        $balance=self::summary($original,$credits);$used=$balance['used'];$cancelled=$balance['cancelled'];
        if($cancelled)throw new DomainException('Existe una anulación registrada o reservada para este comprobante.');
        if($type==='07'&&($amount>$original-$used||($reason==='01'&&($credits!==[]||$amount!==$original))))throw new DomainException('El importe supera el saldo disponible o la anulación requiere el importe original sin ajustes previos.');
    }
}
