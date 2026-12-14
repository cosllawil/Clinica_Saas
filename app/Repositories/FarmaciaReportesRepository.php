<?php
declare(strict_types=1);

/** Consultas de solo lectura, con el contexto de clínica y sede fijo en el servidor. */
final class FarmaciaReportesRepository
{
    public function __construct(private PDO $db, private int $clinica, private int $sede) {}

    private function query(string $sql, array $params): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** $kind y los campos de búsqueda son definidos por el servicio, nunca por SQL recibido del cliente. */
    public function list(string $kind, array $filters, bool $export): array
    {
        $args = [$this->clinica, $this->sede];
        $cte = 'WITH report_scope AS (SELECT CAST(? AS UNSIGNED) c, CAST(? AS UNSIGNED) s) ';
        $range = ' AND %s >= ? AND %s < DATE_ADD(?, INTERVAL 1 DAY)';
        $dated = static fn(string $field): string => sprintf($range, $field, $field);
        $name = "CONCAT_WS(' ',m.med_Nombre,m.med_Concen,m.med_Presen)";
        $warehouse = (int)$filters['almacen'];
        $order = '';
        $search = [];
        $summary = [];

        if (in_array($kind, ['ventas','ventas-mensuales','financiadores','rentabilidad'], true)) {
            // Cohorte de ventas por fecha de emisión: devoluciones acumuladas hasta el momento de consulta.
            // Las anuladas se excluyen de los importes netos; los recibos en otra moneda no se mezclan.
            $cte .= ", retornos AS (
                SELECT r.comprobante_id, SUM(r.importe_paciente) paciente, SUM(r.importe_seguro) seguro
                FROM farmacia_devoluciones r JOIN report_scope sc ON r.clinica_id=sc.c AND r.sede_id=sc.s
                GROUP BY r.comprobante_id
            ), ventas AS (
                SELECT co.id_comprobante id, co.fecha fecha_raw, co.numero, v.cliente, f.id_financiador financiador_id, f.nombre financiador,
                    co.total bruto, COALESCE(r.paciente,0)+COALESCE(r.seguro,0) devuelto,
                    co.total-COALESCE(r.paciente,0)-COALESCE(r.seguro,0) total_neto,
                    v.importe_paciente-COALESCE(r.paciente,0) importe_paciente,
                    v.importe_seguro-COALESCE(r.seguro,0) importe_seguro
                FROM farmacia_ventas v JOIN report_scope sc ON v.clinica_id=sc.c AND v.sede_id=sc.s
                JOIN comprobantes co ON co.id_comprobante=v.comprobante_id AND co.clinica_id=sc.c AND co.sede_id=sc.s
                JOIN financiadores f ON f.id_financiador=v.financiador_id AND f.clinica_id=sc.c
                LEFT JOIN retornos r ON r.comprobante_id=co.id_comprobante
                WHERE co.estado='EMITIDO' AND co.moneda='PEN' AND co.tipo_comprobante='RECIBO'".$dated('co.fecha').') ';
            array_push($args,$filters['desde'],$filters['hasta']);
            if ($kind === 'rentabilidad') {
                // No se estima un costo histórico a partir del precio vigente del lote.
                // Verificar cantidades de salida por medicamento contra detalle original.
                $cte .= ", vendidos AS (
                    SELECT cd.comprobante_id id, cd.referencia_id medicamento_id, SUM(cd.cantidad) cantidad
                    FROM comprobante_detalle cd JOIN report_scope sc ON cd.clinica_id=sc.c
                    JOIN ventas v ON v.id=cd.comprobante_id WHERE cd.tipo_item='PRODUCTO'
                    GROUP BY cd.comprobante_id,cd.referencia_id
                ), salidas AS (
                    SELECT im.referencia_id id, im.medicamento_id, SUM(im.cantidad) cantidad,
                    SUM(im.cantidad*im.costo_unitario) costo,
                    SUM(im.costo_unitario IS NULL OR im.costo_unitario<=0) sin_costo
                    FROM inventario_movimientos im JOIN report_scope sc ON im.clinica_id=sc.c AND im.sede_id=sc.s
                    JOIN ventas v ON v.id=im.referencia_id WHERE im.tipo='SALIDA' AND im.referencia_tipo='VENTA_FARMACIA'
                    GROUP BY im.referencia_id,im.medicamento_id
                ), costos AS (
                    SELECT vd.id, SUM(COALESCE(sa.costo,0)) costo,
                    SUM(sa.id IS NULL OR sa.cantidad<>vd.cantidad OR sa.sin_costo>0) incompletos
                    FROM vendidos vd LEFT JOIN salidas sa ON sa.id=vd.id AND sa.medicamento_id=vd.medicamento_id
                    GROUP BY vd.id
                ), extra AS (
                    SELECT sa.id,COUNT(*) extra FROM salidas sa LEFT JOIN vendidos vd ON vd.id=sa.id AND vd.medicamento_id=sa.medicamento_id
                    WHERE vd.id IS NULL GROUP BY sa.id
                ), costos_devueltos AS (
                    SELECT r.comprobante_id id, SUM(r.cantidad*im.costo_unitario) costo,
                    SUM(im.id_movimiento IS NULL OR im.costo_unitario IS NULL OR im.costo_unitario<=0) incompletos
                    FROM farmacia_devoluciones r JOIN report_scope sc ON r.clinica_id=sc.c AND r.sede_id=sc.s
                    JOIN ventas v ON v.id=r.comprobante_id
                    LEFT JOIN inventario_movimientos im ON im.id_movimiento=r.movimiento_salida_id AND im.clinica_id=sc.c AND im.sede_id=sc.s AND im.referencia_id=r.comprobante_id AND im.almacen_id=r.almacen_id AND im.lote_id=r.lote_id AND im.medicamento_id=r.medicamento_id AND im.referencia_tipo='VENTA_FARMACIA' AND im.tipo='SALIDA'
                    GROUP BY r.comprobante_id
                ), margenes AS (
                    SELECT v.*, CASE WHEN c.id IS NULL OR c.incompletos>0 OR COALESCE(e.extra,0)>0 OR COALESCE(r.incompletos,0)>0 OR c.costo<COALESCE(r.costo,0) THEN NULL ELSE ROUND(c.costo-COALESCE(r.costo,0),2) END costo
                    FROM ventas v LEFT JOIN costos c ON c.id=v.id LEFT JOIN extra e ON e.id=v.id LEFT JOIN costos_devueltos r ON r.id=v.id
                ) ";
                $base = "SELECT DATE_FORMAT(fecha_raw,'%d/%m/%Y %H:%i:%s') fecha, fecha_raw, id, numero, cliente, financiador, total_neto, costo, total_neto-costo margen, CASE WHEN costo IS NULL THEN 'COSTO INCOMPLETO' ELSE 'CALCULADO' END estado FROM margenes";
                $order='fecha_raw DESC,id DESC'; $search=['numero','cliente','financiador','estado'];
                $summary=['total_neto'=> 'COALESCE(SUM(total_neto),0)', 'margen'=>'SUM(margen)', 'sin_costo'=>'COALESCE(SUM(costo IS NULL),0)'];
            } else {
                $group = match($kind) {'ventas'=>"DATE_FORMAT(fecha_raw,'%Y-%m-%d')", 'ventas-mensuales'=>"DATE_FORMAT(fecha_raw,'%Y-%m')", default=>'financiador'};
                $alias=$kind==='financiadores'?'financiador':'periodo';
                $base="SELECT $group $alias,".($kind==='financiadores'?'financiador_id,':'')."COUNT(*) operaciones,SUM(bruto) bruto,SUM(devuelto) devuelto,SUM(total_neto) total_neto,SUM(importe_paciente) importe_paciente,SUM(importe_seguro) importe_seguro FROM ventas GROUP BY $group".($kind==='financiadores'?',financiador_id':'');
                $order=$alias.' DESC'.($kind==='financiadores'?',financiador_id':''); $search=[$alias];
                $summary=['operaciones'=>'COALESCE(SUM(operaciones),0)','total_neto'=>'COALESCE(SUM(total_neto),0)','importe_paciente'=>'COALESCE(SUM(importe_paciente),0)','importe_seguro'=>'COALESCE(SUM(importe_seguro),0)'];
            }
        } elseif ($kind==='inventario') {
            $base="SELECT l.id_lote id,m.med_CodMed codigo,$name medicamento,a.nombre almacen,l.numero_lote lote,DATE_FORMAT(l.fecha_vencimiento,'%d/%m/%Y') vencimiento,l.stock,l.precio_compra costo,CASE WHEN l.precio_compra>0 THEN ROUND(l.stock*l.precio_compra,2) END valor,l.estado
                FROM medicamento_lotes l JOIN report_scope sc ON l.clinica_id=sc.c
                JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=sc.c AND a.sede_id=sc.s AND a.tipo='FARMACIA'
                JOIN medicamentos m ON m.id_medicamento=l.medicamento_id AND m.clinica_id=sc.c WHERE l.stock>0";
            if ($warehouse) {$base.=' AND a.id_almacen=?';$args[]=$warehouse;}
            $order='medicamento,almacen,lote,id';$search=['codigo','medicamento','almacen','lote','estado'];
            $summary=['stock'=>'COALESCE(SUM(stock),0)','valor'=>'SUM(valor)','sin_costo'=>'COALESCE(SUM(costo IS NULL OR costo<=0),0)'];
        } elseif ($kind==='consumo') {
            // Salidas comerciales y retornos registrados dentro del intervalo (no transferencias ni bajas).
            $base="SELECT m.id_medicamento id,m.med_CodMed codigo,$name medicamento,
                SUM(CASE WHEN im.referencia_tipo='VENTA_FARMACIA' AND im.tipo='SALIDA' THEN im.cantidad ELSE 0 END) salida,
                SUM(CASE WHEN im.referencia_tipo IN ('ANULACION_VENTA_FARMACIA','DEVOLUCION_VENTA_FARMACIA') AND im.tipo='ENTRADA' THEN im.cantidad ELSE 0 END) entrada,
                SUM(CASE WHEN im.referencia_tipo='VENTA_FARMACIA' THEN im.cantidad ELSE -im.cantidad END) cantidad
                FROM inventario_movimientos im JOIN report_scope sc ON im.clinica_id=sc.c AND im.sede_id=sc.s
                JOIN almacenes a ON a.id_almacen=im.almacen_id AND a.clinica_id=sc.c AND a.sede_id=sc.s AND a.tipo='FARMACIA'
                JOIN medicamentos m ON m.id_medicamento=im.medicamento_id AND m.clinica_id=sc.c
                WHERE ((im.referencia_tipo='VENTA_FARMACIA' AND im.tipo='SALIDA') OR (im.referencia_tipo IN ('ANULACION_VENTA_FARMACIA','DEVOLUCION_VENTA_FARMACIA') AND im.tipo='ENTRADA'))".$dated('im.fecha');
            array_push($args,$filters['desde'],$filters['hasta']);
            if($warehouse){$base.=' AND a.id_almacen=?';$args[]=$warehouse;}
            $base.=' GROUP BY m.id_medicamento,m.med_CodMed,m.med_Nombre,m.med_Concen,m.med_Presen';
            $order='cantidad '.($filters['orden']==='menor'?'ASC':'DESC').',medicamento,id';$search=['codigo','medicamento'];
            $summary=['salida'=>'COALESCE(SUM(salida),0)','entrada'=>'COALESCE(SUM(entrada),0)','cantidad'=>'COALESCE(SUM(cantidad),0)'];
        } elseif ($kind==='dispensaciones') {
            $base="SELECT d.id_dispensacion id,dd.id_detalle detalle,DATE_FORMAT(d.fecha,'%d/%m/%Y %H:%i:%s') fecha,d.fecha fecha_raw,LPAD(d.id_dispensacion,8,'0') numero,LPAD(d.receta_id,8,'0') receta,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) paciente,$name medicamento,a.nombre almacen,l.numero_lote lote,CASE WHEN d.estado='ANULADA' THEN 0 ELSE dd.cantidad END cantidad,d.estado
                FROM dispensaciones d JOIN report_scope sc ON d.clinica_id=sc.c AND d.sede_id=sc.s
                JOIN pacientes p ON p.id_paciente=d.paciente_id AND p.clinica_id=sc.c
                JOIN farmacia_dispensacion_neta dd ON dd.dispensacion_id=d.id_dispensacion AND dd.clinica_id=sc.c
                JOIN medicamentos m ON m.id_medicamento=dd.medicamento_id AND m.clinica_id=sc.c
                LEFT JOIN medicamento_lotes l ON l.id_lote=dd.lote_id AND l.clinica_id=sc.c AND l.medicamento_id=dd.medicamento_id
                LEFT JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=sc.c AND a.sede_id=sc.s AND a.tipo='FARMACIA'
                WHERE (dd.lote_id IS NULL OR a.id_almacen IS NOT NULL)".$dated('d.fecha');
            array_push($args,$filters['desde'],$filters['hasta']);
            if($warehouse){$base.=' AND a.id_almacen=?';$args[]=$warehouse;}
            if($filters['estado']!==''){$base.=' AND d.estado=?';$args[]=$filters['estado'];}
            $order='fecha_raw DESC,id DESC,detalle';$search=['numero','receta','paciente','medicamento','lote','almacen'];
            $summary=['operaciones'=>'COUNT(DISTINCT id)','cantidad'=>'COALESCE(SUM(cantidad),0)','anuladas'=>"COUNT(DISTINCT CASE WHEN estado='ANULADA' THEN id END)"];
        } elseif ($kind==='anulaciones') {
            // Fecha de anulación real en auditoría, no fecha original de emisión.
            $base="SELECT al.id_audit id,al.created_at fecha_raw,DATE_FORMAT(al.created_at,'%d/%m/%Y %H:%i:%s') fecha,co.numero,v.cliente,f.nombre financiador,co.total total_anulado,v.importe_paciente,v.importe_seguro,JSON_UNQUOTE(JSON_EXTRACT(al.new_values,'$.motivo')) motivo,CONCAT_WS(' ',u.nombres,u.apellidos) usuario
                FROM audit_logs al JOIN report_scope sc ON al.clinica_id=sc.c AND al.sede_id=sc.s
                JOIN farmacia_ventas v ON v.comprobante_id=al.entity_id AND v.clinica_id=sc.c AND v.sede_id=sc.s
                JOIN comprobantes co ON co.id_comprobante=v.comprobante_id AND co.clinica_id=sc.c AND co.sede_id=sc.s AND co.estado='ANULADO' AND co.moneda='PEN'
                JOIN financiadores f ON f.id_financiador=v.financiador_id AND f.clinica_id=sc.c
                LEFT JOIN usuarios u ON u.id_usuario=al.user_id AND u.clinica_id=sc.c
                WHERE al.action='ANULAR' AND al.module='FARMACIA' AND al.entity='COMPROBANTE'".$dated('al.created_at');
            array_push($args,$filters['desde'],$filters['hasta']);
            $order='fecha_raw DESC,id DESC';$search=['numero','cliente','financiador','motivo','usuario'];
            $summary=['total_anulado'=>'COALESCE(SUM(total_anulado),0)','importe_paciente'=>'COALESCE(SUM(importe_paciente),0)','importe_seguro'=>'COALESCE(SUM(importe_seguro),0)'];
        } else throw new DomainException('Reporte no disponible.');

        $where='';
        if($filters['q']!=='') {
            // Escapar los comodines para que el buscador haga una búsqueda literal.
            $term='%'.strtr($filters['q'],['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $where=' WHERE ('.implode(' OR ',array_map(static function($key)use($kind){
                $field="x.$key";
                if($key==='periodo'&&$kind==='ventas')$field="CONCAT(SUBSTRING(x.periodo,9,2),'/',SUBSTRING(x.periodo,6,2),'/',LEFT(x.periodo,4))";
                if($key==='periodo'&&$kind==='ventas-mensuales')$field="CONCAT(RIGHT(x.periodo,2),'/',LEFT(x.periodo,4))";
                return "$field LIKE ? ESCAPE '!'";
            },$search)).')';
            foreach($search as $_)$args[]=$term;
        }
        $from=' FROM ('.$base.') x'.$where;
        $aggregates=['COUNT(*) total'];foreach($summary as $key=>$expr)$aggregates[]="$expr $key";
        $stats=$this->query($cte.'SELECT '.implode(',',$aggregates).$from,$args)->fetch(PDO::FETCH_ASSOC)?:[];
        $total=(int)($stats['total']??0);$page=max(1,min($filters['page'],max(1,(int)ceil($total/10))));
        if($export&&$total>20000)throw new DomainException('Demasiados registros. Reduzca el intervalo o aplique un filtro.');
        $rows=$this->query($cte.'SELECT x.*'.$from.' ORDER BY '.$order.($export?'':' LIMIT 10 OFFSET '.(($page-1)*10)),$args)->fetchAll(PDO::FETCH_ASSOC);
        $chart=[];
        if(!$export&&in_array($kind,['ventas','ventas-mensuales'],true))$chart=$this->query($cte.'SELECT periodo,total_neto'.$from.' ORDER BY periodo ASC LIMIT 366',$args)->fetchAll(PDO::FETCH_ASSOC);
        return ['rows'=>$rows,'total'=>$total,'page'=>$page,'stats'=>$stats,'chart'=>$chart];
    }
}
