<?php
declare(strict_types=1);
require_once __DIR__.'/TributosElectronicos.php';
/** Summary of freshly prepared test boletas, never of individual submissions. */
final class ResumenBetaModel {
    public static function detail(string $series,int $number,array $totals):\Greenter\Model\Summary\SummaryDetail {
        if(!preg_match('/^B[A-Z0-9]{3}$/D',$series)||$number<1||$number>99999999)throw new DomainException('Numeración de boleta inválida.');
        return (new \Greenter\Model\Summary\SummaryDetail())->setTipoDoc('03')->setSerieNro($series.'-'.$number)->setEstado('1')->setClienteTipo('1')->setClienteNro('00000000')->setTotal($totals['total'])->setMtoOperGravadas($totals['gravadas']?:null)->setMtoOperExoneradas($totals['exoneradas']?:null)->setMtoOperInafectas($totals['inafectas']?:null)->setMtoIGV($totals['igv'])->setPorcentajeIgv(18);
    }
    public static function build(object $company,DateTimeInterface $date,int $number,array $details):\Greenter\Model\Summary\Summary {
        if($number<1||$number>999||!$details||count($details)>500)throw new DomainException('Correlativo o detalle de resumen inválido.');
        $seen=[];foreach($details as $d){if(!$d instanceof \Greenter\Model\Summary\SummaryDetail||$d->getTipoDoc()!=='03'||isset($seen[$d->getSerieNro()]))throw new DomainException('El resumen de pruebas contiene documentos inválidos o duplicados.');$seen[$d->getSerieNro()]=true;}
        return (new \Greenter\Model\Summary\Summary())->setCompany($company)->setFecGeneracion($date)->setFecResumen($date)->setCorrelativo(str_pad((string)$number,3,'0',STR_PAD_LEFT))->setMoneda('PEN')->setDetails($details);
    }
    public static function result(object $r,string $reference):array {
        $status=(string)$r->getCode();$cdr=$r->getCdrResponse();$zip=$r->getCdrZip();
        if(in_array($status,['0','99'],true)&&$cdr&&is_string($zip)&&$zip!==''){
            if((string)$cdr->getId()!==$reference)return ['estado'=>'PENDIENTE','codigo'=>'','mensaje'=>'CDR no coincide con el resumen. Verifique el ticket.','cdr'=>null];
            $code=(string)$cdr->getCode();if(!preg_match('/^\d+$/D',$code))return ['estado'=>'PENDIENTE','codigo'=>'','mensaje'=>'Código CDR no reconocido. Consulte nuevamente.','cdr'=>null];
            if($status==='99'&&$code==='0')return ['estado'=>'PENDIENTE','codigo'=>'','mensaje'=>'Estado y CDR inconsistentes. Consulte nuevamente.','cdr'=>null];
            return ['estado'=>$code==='0'?($cdr->getNotes()?'OBSERVADO':'ACEPTADO'):'RECHAZADO','codigo'=>$code,'mensaje'=>(string)$cdr->getDescription(),'cdr'=>$zip];
        }
        return ['estado'=>'PENDIENTE','codigo'=>$status,'mensaje'=>$status==='98'?'SUNAT continúa procesando el resumen.':($r->getError()?->getMessage()??'Respuesta sin CDR definitivo. Consulte nuevamente.'),'cdr'=>null];
    }
}
