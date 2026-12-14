<?php
declare(strict_types=1);

final class AtencionInsumosService
{
    public function __construct(private PDO $db) {}

    private const WAREHOUSE_SCOPE = "codigo='INS-CONSULTA' AND tipo='GENERAL' AND estado=1";
    private const AVAILABLE_LOT = "medicamento_id IS NULL AND estado='ACTIVO' AND stock>0 AND (fecha_vencimiento IS NULL OR fecha_vencimiento>=CURRENT_DATE())";

    /** Existencias utilizables en Consulta Externa, con el mismo criterio del consumo. */
    public function availableStock(int $clinic, int $branch, array $ids): array
    {
        if ($clinic <= 0 || $branch <= 0 || !$ids) return [];
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $sql = 'SELECT insumo_id, SUM(stock) AS stock FROM medicamento_lotes WHERE clinica_id=? AND almacen_id IN (SELECT id_almacen FROM almacenes WHERE clinica_id=? AND sede_id=? AND '.self::WAREHOUSE_SCOPE.') AND '.self::AVAILABLE_LOT." AND insumo_id IN ($marks) GROUP BY insumo_id";
        $q = $this->db->prepare($sql);
        $q->execute([$clinic, $clinic, $branch, ...$ids]);
        return $q->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function search(int $clinic, string $term): array
    {
        $term = mb_substr($term, 0, 120);
        $sql = "SELECT id_insumo, ins_CodIns AS codigo, ins_Nombre AS nombre, COALESCE(ins_FormaFarmaceutica,'') AS unidad, COALESCE(ins_Presen,'') AS presentacion FROM insumos WHERE clinica_id=? AND estado=1";
        $params = [$clinic];
        if ($term !== '') {
            $sql .= ' AND (ins_CodIns LIKE ? OR ins_Nombre LIKE ?)';
            $params[] = '%'.$term.'%'; $params[] = '%'.$term.'%';
        }
        $q=$this->db->prepare($sql.' ORDER BY ins_Nombre,id_insumo LIMIT 25');
        $q->execute($params);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function load(int $clinic, int $branch, int $attention): array
    {
        $q=$this->db->prepare('SELECT ai.id_atencion_insumo, ai.insumo_id, ai.cantidad, ai.observacion, ai.unidad, ai.presentacion, i.ins_CodIns AS codigo, i.ins_Nombre AS nombre FROM atencion_insumo ai JOIN insumos i ON i.id_insumo=ai.insumo_id AND i.clinica_id=ai.clinica_id WHERE ai.clinica_id=? AND ai.sede_id=? AND ai.atencion_id=? ORDER BY ai.id_atencion_insumo');
        $q->execute([$clinic,$branch,$attention]);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    // Called only inside guardarAtencion's authorized transaction, after locking the attention.
    public function save(int $clinic, int $branch, int $attention, int $user, array $items): void
    {
        if (!$this->db->inTransaction() || $user <= 0 || !array_is_list($items) || count($items)>500) throw new DomainException('Detalle de insumos inválido.');
        $old=[];
        foreach($this->load($clinic,$branch,$attention) as $row) $old[(int)$row['insumo_id']]=$row;
        $seen=[];
        $audit=$this->db->prepare("INSERT INTO audit_logs (clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES (?,?,?,?,'CONSULTA_EXTERNA','ATENCION_INSUMO',?,?,?)");
        $record = static function(string $action, int $id, ?array $before, ?array $after) use ($audit,$clinic,$branch,$user,$attention): void {
            $encode=static fn(?array $value): ?string => $value===null?null:json_encode($value,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);
            $audit->execute([$clinic,$branch,$user,$action,$id,$encode($before===null?null:['atencion_id'=>$attention]+$before),$encode($after===null?null:['atencion_id'=>$attention]+$after)]);
        };
        $catalog=$this->db->prepare('SELECT estado, ins_FormaFarmaceutica AS unidad, ins_Presen AS presentacion FROM insumos WHERE id_insumo=? AND clinica_id=? FOR UPDATE');
        $insert=$this->db->prepare('INSERT INTO atencion_insumo (clinica_id,sede_id,atencion_id,insumo_id,cantidad,unidad,presentacion,observacion,registrado_por,actualizado_por) VALUES (?,?,?,?,?,?,?,?,?,?)');
        $update=$this->db->prepare('UPDATE atencion_insumo SET cantidad=?,observacion=?,actualizado_por=?,fecha_actualizacion=CURRENT_TIMESTAMP WHERE clinica_id=? AND sede_id=? AND atencion_id=? AND insumo_id=?');
        $delete=$this->db->prepare('DELETE FROM atencion_insumo WHERE clinica_id=? AND sede_id=? AND atencion_id=? AND insumo_id=?');
        foreach($items as $item) {
            if(!is_array($item)) throw new DomainException('Insumo inválido.');
            $id=filter_var($item['insumo_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            $raw=$item['cantidad']??null;
            $obs=$item['observacion']??'';
            if(!$id || isset($seen[$id])) throw new DomainException('Insumo inválido o duplicado.');
            if(!is_scalar($raw) || !preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D',(string)$raw) || (float)$raw<=0) throw new DomainException('La cantidad del insumo debe ser mayor que cero y tener hasta dos decimales.');
            if(!is_string($obs) || mb_strlen($obs)>500) throw new DomainException('La observación del insumo no debe superar 500 caracteres.');
            $obs=trim($obs); $seen[$id]=true;
            $catalog->execute([$id,$clinic]); $current=$catalog->fetch(PDO::FETCH_ASSOC);
            if(!$current) throw new DomainException('Insumo no disponible en esta clínica.');
            if(isset($old[$id])) {
                if((float)$old[$id]['cantidad']===(float)$raw && (string)$old[$id]['observacion']===$obs) continue;
                if(!(int)$current['estado']) throw new DomainException('No se puede modificar un insumo desactivado.');
                $update->execute([$raw,$obs,$user,$clinic,$branch,$attention,$id]);
                $record('ACTUALIZAR',(int)$old[$id]['id_atencion_insumo'],$old[$id],array_replace($old[$id],['cantidad'=>$raw,'observacion'=>$obs]));
            } else {
                if(!(int)$current['estado']) throw new DomainException('Insumo desactivado.');
                $insert->execute([$clinic,$branch,$attention,$id,$raw,$current['unidad']??'',$current['presentacion']??'',$obs,$user,$user]);
                $record('REGISTRAR',(int)$this->db->lastInsertId(),null,['insumo_id'=>$id,'cantidad'=>$raw,'observacion'=>$obs]);
            }
        }
        foreach($old as $id=>$row) if(!isset($seen[$id])) {
            $delete->execute([$clinic,$branch,$attention,$id]);
            $record('ELIMINAR',(int)$row['id_atencion_insumo'],$row,null);
        }
    }
    // Consumo definitivo: comparte lotes y Kardex con inventario, dentro de la transacción clínica.
    public function consume(int $clinic, int $branch, int $attention, int $user): void
    {
        if (!$this->db->inTransaction() || min($clinic,$branch,$attention,$user)<=0) throw new DomainException('Consumo de insumos no autorizado.');
        $items=$this->load($clinic,$branch,$attention);
        if (!$items) return;
        $q=$this->db->prepare("SELECT id_almacen FROM almacenes WHERE clinica_id=? AND sede_id=? AND ".self::WAREHOUSE_SCOPE." FOR UPDATE");
        $q->execute([$clinic,$branch]); $warehouse=$q->fetchColumn();
        if (!$warehouse) throw new DomainException('Configure el almacén de insumos de Consulta Externa para esta sede.');
        $q=$this->db->prepare("SELECT id_movimiento FROM inventario_movimientos WHERE clinica_id=? AND sede_id=? AND referencia_tipo='CONSUMO_ATENCION_INSUMO' AND referencia_id=? LIMIT 1 FOR UPDATE");
        $q->execute([$clinic,$branch,$attention]);
        if ($q->fetchColumn()) throw new DomainException('Esta atención ya registra consumo de inventario. Solicite revisión antes de continuar.');
        usort($items,static fn($a,$b)=>(int)$a['insumo_id']<=>(int)$b['insumo_id']);
        $lots=$this->db->prepare("SELECT id_lote,stock,precio_compra FROM medicamento_lotes WHERE clinica_id=? AND almacen_id=? AND insumo_id=? AND ".self::AVAILABLE_LOT." ORDER BY fecha_vencimiento IS NULL,fecha_vencimiento,id_lote FOR UPDATE");
        $update=$this->db->prepare("UPDATE medicamento_lotes SET stock=?,estado=? WHERE id_lote=? AND clinica_id=? AND almacen_id=? AND insumo_id=? AND medicamento_id IS NULL");
        $move=$this->db->prepare("INSERT INTO inventario_movimientos(clinica_id,sede_id,insumo_id,lote_id,almacen_id,tipo,cantidad,costo_unitario,referencia_tipo,referencia_id,usuario_id) VALUES(?,?,?,?,?,'SALIDA',?,?,'CONSUMO_ATENCION_INSUMO',?,?)");
        $units=static fn($n): int => (int)round((float)$n*100);
        $decimal=static fn(int $n): string => sprintf('%d.%02d',intdiv($n,100),$n%100);
        foreach($items as $item) {
            $id=(int)$item['insumo_id']; $pending=$units($item['cantidad']);
            if ($pending<=0) throw new DomainException('Cantidad de insumo inválida.');
            $lots->execute([$clinic,$warehouse,$id]); $rows=$lots->fetchAll(PDO::FETCH_ASSOC);
            if (array_sum(array_map(static fn($r)=>$units($r['stock']),$rows))<$pending) throw new DomainException('Stock insuficiente para el insumo: '.$item['nombre'].'.');
            foreach($rows as $lot) {
                if (!$pending) break;
                $stock=$units($lot['stock']); $take=min($stock,$pending); $left=$stock-$take;
                $update->execute([$decimal($left),$left?'ACTIVO':'AGOTADO',$lot['id_lote'],$clinic,$warehouse,$id]);
                if ($update->rowCount()!==1) throw new DomainException('No se pudo actualizar el lote de insumos.');
                $move->execute([$clinic,$branch,$id,$lot['id_lote'],$warehouse,$decimal($take),$lot['precio_compra'],$attention,$user]);
                $pending-=$take;
            }
        }
    }
}
