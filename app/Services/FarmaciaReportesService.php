<?php
declare(strict_types=1);
require_once __DIR__.'/CajaAdministracionService.php';
require_once __DIR__.'/FarmaciaInventarioService.php';
require_once __DIR__.'/FarmaciaOperacionesService.php';
require_once __DIR__.'/../Repositories/FarmaciaReportesRepository.php';

final class FarmaciaReportesService
{
    public function __construct(private PDO $db, private int $c, private int $s, private int $u) {}

    public static function catalogo(): array
    {
        $sales = ['periodo'=>'Periodo','operaciones'=>'Ventas','bruto'=>'Importe original','devuelto'=>'Devuelto','total_neto'=>'Importe neto','importe_paciente'=>'Paciente neto','importe_seguro'=>'Seguro neto'];
        $salesCards = ['operaciones'=>'Ventas emitidas','total_neto'=>'Importe neto','importe_paciente'=>'Cargo al paciente','importe_seguro'=>'Cargo al seguro'];
        $salesNote = 'Ventas emitidas no anuladas en soles. Las devoluciones vinculadas se descuentan hasta la fecha de consulta. Los cargos al seguro no equivalen a pagos recibidos.';
        return [
            'ventas'=>['title'=>'Ventas por día','columns'=>$sales,'cards'=>$salesCards,'note'=>$salesNote,'dates'=>true],
            'ventas-mensuales'=>['title'=>'Ventas por mes','columns'=>$sales,'cards'=>$salesCards,'note'=>$salesNote,'dates'=>true],
            'dispensaciones'=>['title'=>'Dispensaciones','columns'=>['fecha'=>'Fecha','numero'=>'Dispensación','receta'=>'Receta','paciente'=>'Paciente','medicamento'=>'Medicamento','almacen'=>'Almacén','lote'=>'Lote','cantidad'=>'Cantidad neta','estado'=>'Estado'],'cards'=>['total'=>'Registros','operaciones'=>'Dispensaciones','cantidad'=>'Unidades netas','anuladas'=>'Dispensaciones anuladas'],'dates'=>true,'warehouse'=>true,'states'=>['COMPLETA'=>'Completa','PARCIAL'=>'Parcial','ANULADA'=>'Anulada'],'note'=>'Cantidades netas por medicamento y lote de las dispensaciones registradas en el periodo. Las anuladas tienen cantidad neta cero.'],
            'inventario'=>['title'=>'Inventario valorizado','columns'=>['codigo'=>'Código','medicamento'=>'Medicamento','almacen'=>'Almacén','lote'=>'Lote','vencimiento'=>'Vencimiento','stock'=>'Stock físico','costo'=>'Costo unitario','valor'=>'Valor conocido','estado'=>'Estado'],'cards'=>['total'=>'Lotes con stock','stock'=>'Unidades físicas','valor'=>'Valor conocido','sin_costo'=>'Lotes sin costo válido'],'warehouse'=>true,'note'=>'Existencias actuales, incluidos lotes bloqueados y vencidos. Valor al costo de adquisición registrado; costos cero o ausentes se consideran no verificables.'],
            'consumo'=>['title'=>'Consumo y rotación','columns'=>['codigo'=>'Código','medicamento'=>'Medicamento','salida'=>'Unidades vendidas','entrada'=>'Unidades retornadas','cantidad'=>'Salida neta'],'cards'=>['total'=>'Medicamentos con movimiento','salida'=>'Salidas por venta','entrada'=>'Retornos','cantidad'=>'Salida neta'],'dates'=>true,'warehouse'=>true,'order'=>true,'note'=>'Movimiento comercial por fecha de Kardex. No incluye bajas ni transferencias. Un saldo negativo puede corresponder a devoluciones de ventas anteriores. No es una tasa de rotación sobre stock medio.'],
            'vencimientos'=>['title'=>'Vencimientos','columns'=>['codigo'=>'Código','medicamento'=>'Medicamento','almacen'=>'Almacén','numero_lote'=>'Lote','vencimiento'=>'Vencimiento','dias'=>'Días','stock'=>'Stock físico','precio_compra'=>'Costo unitario','estado'=>'Estado'],'cards'=>['total'=>'Lotes encontrados','stock'=>'Unidades físicas','valor'=>'Valor conocido','vencidos'=>'Lotes vencidos'],'warehouse'=>true,'states'=>['VIGENTE'=>'Vigente','PROXIMO'=>'Próximo a vencer','CRITICO'=>'Crítico','VENCIDO'=>'Vencido','BLOQUEADO'=>'Bloqueado','SIN FECHA'=>'Sin fecha'],'note'=>'Clasificación vigente de Farmacia: crítico 0–30 días, próximo 31–90 días; se utiliza la misma clasificación que Vencimientos.'],
            'rentabilidad'=>['title'=>'Rentabilidad bruta','columns'=>['fecha'=>'Fecha','numero'=>'Venta','cliente'=>'Cliente','financiador'=>'Financiador','total_neto'=>'Venta neta','costo'=>'Costo neto','margen'=>'Margen bruto','estado'=>'Estado del costo'],'cards'=>['total'=>'Ventas emitidas','total_neto'=>'Ventas netas','margen'=>'Margen calculable','sin_costo'=>'Ventas con costo incompleto'],'dates'=>true,'note'=>$salesNote.' Margen bruto (sin gastos operativos), calculado solo con costos históricos de Kardex verificables. El margen agregado excluye ventas con costo incompleto.'],
            'devoluciones'=>['title'=>'Devoluciones','columns'=>['fecha'=>'Fecha','numero_devolucion'=>'Devolución','numero'=>'Venta','cliente'=>'Cliente','codigo'=>'Código','medicamento'=>'Medicamento','almacen'=>'Almacén','lote'=>'Lote','cantidad'=>'Cantidad','importe_paciente'=>'Reintegro','importe_seguro'=>'Seguro revertido','total'=>'Total','usuario'=>'Usuario','motivo'=>'Motivo'],'cards'=>['total'=>'Devoluciones','cantidad'=>'Unidades devueltas','importe_paciente'=>'Reintegros registrados','importe_seguro'=>'Seguro revertido'],'dates'=>true,'warehouse'=>true,'note'=>'Devoluciones registradas en el periodo por fecha de devolución. Los reintegros son registros internos verificados.'],
            'anulaciones'=>['title'=>'Anulaciones','columns'=>['fecha'=>'Fecha de anulación','numero'=>'Venta','cliente'=>'Cliente','financiador'=>'Financiador','total_anulado'=>'Total anulado','importe_paciente'=>'Paciente','importe_seguro'=>'Seguro','usuario'=>'Usuario','motivo'=>'Motivo'],'cards'=>['total'=>'Anulaciones auditadas','importe_paciente'=>'Paciente revertido','importe_seguro'=>'Seguro revertido','total_anulado'=>'Importe anulado'],'dates'=>true,'note'=>'Operaciones anuladas con auditoría disponible, según fecha de anulación. Las anulaciones históricas sin auditoría no se incluyen.'],
            'bajas'=>['title'=>'Bajas de medicamentos','columns'=>['fecha'=>'Fecha','codigo'=>'Código','medicamento'=>'Medicamento','almacen'=>'Almacén','lote'=>'Lote','salida'=>'Cantidad','costo'=>'Costo unitario','valor_baja'=>'Valor conocido','usuario'=>'Usuario','observacion'=>'Motivo'],'cards'=>['total'=>'Bajas registradas','salida'=>'Unidades retiradas','valor_baja'=>'Pérdida al costo conocido','sin_costo'=>'Bajas sin costo válido'],'dates'=>true,'warehouse'=>true,'note'=>'Bajas registradas en Kardex por fecha de salida. El valor se calcula al costo histórico; se excluyen costos cero o faltantes del valor conocido.'],
            'financiadores'=>['title'=>'Financiadores y copagos','columns'=>['financiador'=>'Financiador']+array_diff_key($sales,['periodo'=>true]),'cards'=>$salesCards,'dates'=>true,'note'=>$salesNote],
        ];
    }
    public const MONEY=['bruto','devuelto','total_neto','importe_paciente','importe_seguro','costo','precio_compra','valor','margen','valor_baja','total_anulado'];
    public const NUMBERS=['operaciones','stock','salida','entrada','cantidad','dias','sin_costo','vencidos','anuladas'];
    public static function definition(string $kind):array
    {
        return self::catalogo()[$kind]??throw new DomainException('Seleccione un reporte válido.');
    }
    public function access(): string
    {
        if(min($this->c,$this->s,$this->u)<=0||!CajaAdministracionService::hasSede($this->db,$this->c,$this->s,$this->u))return 'sede';
        return CajaAdministracionService::isAdmin($this->db,$this->c,$this->u)?'ok':'permiso';
    }
    public function almacenes():array
    {
        return (new FarmaciaInventarioService($this->db,$this->c,$this->s,$this->u))->almacenes();
    }
    public static function filters(string $kind,array $raw):array
    {
        $def=self::definition($kind);
        $today=new DateTimeImmutable('now',new DateTimeZone('America/Lima'));
        $f=['desde'=>'','hasta'=>'','almacen'=>0,'estado'=>'','orden'=>'mayor','q'=>'','page'=>1];
        foreach(array_keys($f) as $key)if(isset($raw[$key])&&!is_scalar($raw[$key]))throw new DomainException('Filtro inválido.');
        if(!empty($def['dates'])){
            $f['desde']=(string)($raw['desde']??$today->format('Y-m-01'));
            $f['hasta']=(string)($raw['hasta']??$today->format('Y-m-d'));
            foreach(['desde','hasta'] as $key){$d=DateTimeImmutable::createFromFormat('!Y-m-d',$f[$key]);if(!$d||$d->format('Y-m-d')!==$f[$key])throw new DomainException('Ingrese fechas válidas.');}
            if($f['desde']>$f['hasta'])throw new DomainException('La fecha inicial no puede ser posterior a la final.');
            if((new DateTimeImmutable($f['desde']))->diff(new DateTimeImmutable($f['hasta']))->days>365)throw new DomainException('Seleccione un intervalo máximo de 366 días.');
        }
        if(!empty($def['warehouse'])){$v=(string)($raw['almacen']??'');if($v!==''&&!preg_match('/^\d{1,18}$/D',$v))throw new DomainException('Almacén inválido.');$f['almacen']=(int)$v;}
        if(isset($def['states'])){$f['estado']=(string)($raw['estado']??'');if($f['estado']!==''&&!isset($def['states'][$f['estado']]))throw new DomainException('Estado inválido.');}
        if(!empty($def['order'])){$f['orden']=(string)($raw['orden']??'mayor');if(!in_array($f['orden'],['mayor','menor'],true))throw new DomainException('Orden inválido.');}
        $q=trim((string)($raw['q']??''));$f['q']=function_exists('mb_substr')?mb_substr($q,0,100):substr($q,0,100);
        $p=(string)($raw['page']??'1');if(!preg_match('/^\d{1,9}$/D',$p))throw new DomainException('Página inválida.');$f['page']=max(1,(int)$p);
        return $f;
    }
    public function listado(string $kind,array $raw,bool $export=false):array
    {
        if($this->access()!=='ok')throw new DomainException('No tiene permiso para consultar reportes de esta sede.');
        $def=self::definition($kind);$f=self::filters($kind,$raw);
        if($f['almacen']&&!in_array($f['almacen'],array_map('intval',array_column($this->almacenes(),'id_almacen')),true))throw new DomainException('Almacén no autorizado en esta sede.');
        // Consistencia entre totales y filas dentro de una misma consulta de reporte.
        $ownTx=!$this->db->inTransaction();if($ownTx)$this->db->beginTransaction();
        try{
            if($kind==='vencimientos'){
                $r=(new FarmaciaInventarioService($this->db,$this->c,$this->s,$this->u))->vencimientos($f['q'],$f['almacen'],$f['estado'],$f['page'],$export,false,true);
                $r['stats']=$r['report_summary'];
            }elseif(in_array($kind,['devoluciones','bajas'],true)){
                $r=(new FarmaciaOperacionesService($this->db,$this->c,$this->s,$this->u))->list($kind==='bajas'?'bajas-historial':'devoluciones-historial',$f,$export,true);
            }else{$r=(new FarmaciaReportesRepository($this->db,$this->c,$this->s))->list($kind,$f,$export);}
            $r['stats']['total']=$r['total'];
            // El API entrega únicamente campos visibles y agregados del reporte; no identificadores internos, tokens ni datos de otros módulos.
            $r['rows']=array_map(static fn($row)=>array_intersect_key($row,$def['columns']),$r['rows']);
            foreach($r['rows'] as &$row)foreach(['fecha','vencimiento','periodo'] as $key)if(isset($row[$key]))$row[$key]=self::format($key,$row[$key],$kind);unset($row);
            foreach($r['chart']??[] as $i=>$point)if(isset($point['periodo']))$r['chart'][$i]['periodo']=self::format('periodo',$point['periodo'],$kind);
            $r['stats']=array_intersect_key($r['stats'],$def['cards']);
            if($ownTx)$this->db->commit();
            return ['rows'=>$r['rows'],'total'=>$r['total'],'page'=>$r['page'],'stats'=>$r['stats'],'filters'=>$f,'chart'=>$r['chart']??[]];
        }catch(Throwable $e){if($ownTx&&$this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public static function isMoney(string $key,string $kind):bool
    {
        return in_array($key,self::MONEY,true)||($key==='total'&&$kind==='devoluciones');
    }
    public static function format(string $key,mixed $value,string $kind):string
    {
        if($value===null||$value==='')return '—';
        if(in_array($key,['fecha','vencimiento','periodo'],true)){
            $v=(string)$value;
            if(preg_match('/^(\d{4})-(\d{2})-(\d{2})( [0-9:]{8})?$/D',$v,$m))return $m[3].'/'.$m[2].'/'.$m[1].($m[4]??'');
            if($key==='periodo'&&preg_match('/^(\d{4})-(\d{2})$/D',$v,$m))return $m[2].'/'.$m[1];
        }
        if(self::isMoney($key,$kind))return 'S/ '.number_format((float)$value,in_array($key,['costo','precio_compra'],true)&&in_array($kind,['inventario','vencimientos','bajas'],true)?4:2,'.',',');
        return (string)$value;
    }
}
