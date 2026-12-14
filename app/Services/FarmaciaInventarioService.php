<?php
declare(strict_types=1);
final class FarmaciaInventarioService {
 public function __construct(private PDO $db, private int $c, private int $s, private int $u){}
 private function query(string $sql,array $args=[]):PDOStatement{$q=$this->db->prepare($sql);$q->execute($args);return $q;}
 public function all(string $sql,array $args=[]):array{return $this->query($sql,$args)->fetchAll(PDO::FETCH_ASSOC);}
 private function one(string $sql,array $args=[]):?array{return $this->all($sql,$args)[0]??null;}
 public function almacenes():array{return $this->all("SELECT id_almacen,codigo,nombre,estado FROM almacenes WHERE clinica_id=? AND sede_id=? AND tipo='FARMACIA' ORDER BY nombre",[$this->c,$this->s]);}
 public function medicamentos(string $q):array{if(mb_strlen($q)<2)return [];return $this->all("SELECT id_medicamento id,CONCAT_WS(' — ',med_CodMed,CONCAT_WS(' ',med_Nombre,med_Concen,med_Presen)) text FROM medicamentos WHERE clinica_id=? AND estado=1 AND deleted_at IS NULL AND (med_Nombre LIKE ? OR med_CodMed LIKE ?) ORDER BY med_Nombre,id_medicamento LIMIT 30",[$this->c,'%'.$q.'%','%'.$q.'%']);}
 private function loteEditableSql():string{return "a.estado=1 AND l.estado IN ('ACTIVO','AGOTADO') AND NOT EXISTS(SELECT 1 FROM inventario_movimientos im WHERE im.clinica_id=l.clinica_id AND im.lote_id=l.id_lote AND im.tipo<>'ENTRADA') AND NOT EXISTS(SELECT 1 FROM dispensacion_detalle dd WHERE dd.clinica_id=l.clinica_id AND dd.lote_id=l.id_lote)";}
 public function listado(bool $lotes,string $search,int $page):array{
  $from=$lotes?" FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id JOIN medicamentos m ON m.id_medicamento=l.medicamento_id AND m.clinica_id=l.clinica_id WHERE a.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA'":" FROM almacenes a WHERE a.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA'";
  $args=[$this->c,$this->s];if($search!==''){$from.=$lotes?' AND (m.med_CodMed LIKE ? OR m.med_Nombre LIKE ? OR l.numero_lote LIKE ? OR a.nombre LIKE ?)':' AND (a.codigo LIKE ? OR a.nombre LIKE ?)';$args=array_merge($args,array_fill(0,$lotes?4:2,'%'.$search.'%'));}
  $total=(int)$this->query('SELECT COUNT(*)'.$from,$args)->fetchColumn();$page=max(1,min($page,(int)ceil($total/10)?:1));$offset=($page-1)*10;
  $fields=$lotes?"l.id_lote,l.medicamento_id,l.almacen_id,l.fecha_vencimiento,m.med_CodMed codigo,CONCAT_WS(' ',m.med_Nombre,m.med_Concen,m.med_Presen) medicamento,a.nombre almacen,l.numero_lote,l.stock,l.precio_compra,DATE_FORMAT(l.fecha_vencimiento,'%d/%m/%Y') vencimiento,CASE WHEN l.estado='BLOQUEADO' THEN 'BLOQUEADO' WHEN l.fecha_vencimiento<CURRENT_DATE() OR l.estado='VENCIDO' THEN 'VENCIDO' WHEN l.stock<=0 THEN 'AGOTADO' ELSE l.estado END estado,IF(".$this->loteEditableSql().",1,0) puede_editar":"a.id_almacen,a.codigo,a.nombre,IF(a.estado=1,'ACTIVO','INACTIVO') estado,IF(NOT EXISTS(SELECT 1 FROM inventario_movimientos im WHERE im.almacen_id=a.id_almacen AND im.clinica_id=a.clinica_id) AND NOT EXISTS(SELECT 1 FROM medicamento_lotes ml WHERE ml.almacen_id=a.id_almacen AND ml.clinica_id=a.clinica_id),1,0) puede_editar";
  $rows=$this->all('SELECT '.$fields.$from.($lotes?' ORDER BY l.id_lote DESC':' ORDER BY a.nombre,a.id_almacen')." LIMIT 10 OFFSET $offset",$args);return compact('rows','total','page');
 }
 public function crearAlmacen(array $d):int{
  $codigo=mb_strtoupper(trim((string)($d['codigo']??'')));$nombre=mb_strtoupper(trim((string)($d['nombre']??'')));
  if(!preg_match('/^[A-Z0-9_-]{1,30}$/D',$codigo)||$nombre===''||mb_strlen($nombre)>150)throw new DomainException('Ingrese código y nombre válidos.');
  try{$this->query("INSERT INTO almacenes(clinica_id,sede_id,codigo,nombre,tipo,estado) VALUES(?,?,?,?,'FARMACIA',1)",[$this->c,$this->s,$codigo,$nombre]);return (int)$this->db->lastInsertId();}catch(PDOException $e){if((int)($e->errorInfo[1]??0)===1062)throw new DomainException('El código de almacén ya existe en esta sede.');throw $e;}
 }
 public function editarAlmacen(array $d):int{
  $id=(int)($d['id_almacen']??0);$codigo=mb_strtoupper(trim((string)($d['codigo']??'')));$nombre=mb_strtoupper(trim((string)($d['nombre']??'')));
  if(!$id||!preg_match('/^[A-Z0-9_-]{1,30}$/D',$codigo)||$nombre===''||mb_strlen($nombre)>150)throw new DomainException('Ingrese código y nombre válidos.');
  $this->db->beginTransaction();try{
   $row=$this->one("SELECT id_almacen FROM almacenes WHERE id_almacen=? AND clinica_id=? AND sede_id=? AND tipo='FARMACIA' FOR UPDATE",[$id,$this->c,$this->s]);
   if(!$row)throw new DomainException('El almacén no existe en la sede actual.');
   if($this->one('SELECT id_movimiento FROM inventario_movimientos WHERE almacen_id=? AND clinica_id=? LIMIT 1',[$id,$this->c])||$this->one('SELECT id_lote FROM medicamento_lotes WHERE almacen_id=? AND clinica_id=? LIMIT 1',[$id,$this->c]))throw new DomainException('Este almacén ya tiene movimientos de inventario y no puede editarse.');
   try{$this->query('UPDATE almacenes SET codigo=?,nombre=? WHERE id_almacen=? AND clinica_id=? AND sede_id=?',[$codigo,$nombre,$id,$this->c,$this->s]);}catch(PDOException $e){if((int)($e->errorInfo[1]??0)===1062)throw new DomainException('El código de almacén ya existe en esta sede.');throw $e;}
   $this->db->commit();return $id;
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
 }
 public function editarLote(array $d):int{
  $id=(int)($d['id_lote']??0);
  $lote=mb_strtoupper(trim((string)($d['lote']??'')));
  if(!$id||$lote===''||mb_strlen($lote)>80)throw new DomainException('Ingrese un número de lote válido.');
  $vence=(string)($d['vence']??'');$date=DateTimeImmutable::createFromFormat('!Y-m-d',$vence);
  if(!$date||$date->format('Y-m-d')!==$vence)throw new DomainException('Ingrese una fecha de vencimiento válida.');
  $costo=(string)($d['costo']??'');if(!preg_match('/^\d{1,8}(?:\.\d{1,4})?$/D',$costo))throw new DomainException('Ingrese un costo unitario válido.');
  $this->db->beginTransaction();try{
   $row=$this->one("SELECT l.* FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.id_lote=? AND l.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA' FOR UPDATE",[$id,$this->c,$this->s]);
   if(!$row)throw new DomainException('El lote no existe en la sede actual.');
   if(!$this->one("SELECT l.id_lote FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.id_lote=? AND l.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA' AND (".$this->loteEditableSql().")",[$id,$this->c,$this->s]))throw new DomainException('El lote ya tiene salidas, dispensaciones, ajustes o transferencias, o no está disponible para editar.');
   if(!$this->one('SELECT 1 WHERE ? >= CURRENT_DATE()',[$vence]))throw new DomainException('No se permite registrar una fecha de vencimiento pasada.');
   try{$this->query('UPDATE medicamento_lotes SET numero_lote=?,fecha_vencimiento=?,precio_compra=? WHERE id_lote=? AND clinica_id=? AND almacen_id=?',[$lote,$vence,$costo,$id,$this->c,$row['almacen_id']]);}catch(PDOException $e){if((int)($e->errorInfo[1]??0)===1062)throw new DomainException('Ya existe ese número de lote para el medicamento y almacén.');throw $e;}
   $before=array_intersect_key($row,array_flip(['numero_lote','fecha_vencimiento','precio_compra']));$after=['numero_lote'=>$lote,'fecha_vencimiento'=>$vence,'precio_compra'=>$costo];
   $this->query("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,'EDITAR_LOTE','FARMACIA','MEDICAMENTO_LOTE',?,?,?)",[$this->c,$this->s,$this->u,$id,json_encode($before,JSON_THROW_ON_ERROR),json_encode($after,JSON_THROW_ON_ERROR)]);
   $this->db->commit();return $id;
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
 }
 public function entrada(array $d):void{
  // Validación secuencial: Medicamento, Almacén, lote, vencimiento, cantidad y costo.
  $m=(int)($d['medicamento']??0);
  if(!$m)throw new DomainException('Seleccione un medicamento.');
  $a=(int)($d['almacen']??0);
  if(!$a)throw new DomainException('Seleccione un almacén.');
  $lote=mb_strtoupper(trim((string)($d['lote']??'')));
  if($lote===''||mb_strlen($lote)>80)throw new DomainException('Ingrese un número de lote válido.');
  $vence=(string)($d['vence']??'');
  $date=DateTimeImmutable::createFromFormat('!Y-m-d',$vence);
  if(!$date||$date->format('Y-m-d')!==$vence)throw new DomainException('Ingrese una fecha de vencimiento válida.');
  $cantidad=(string)($d['cantidad']??'');
  if(!preg_match('/^[1-9][0-9]{0,9}$/D',$cantidad))throw new DomainException('La cantidad debe ser un número entero mayor que cero.');
  $costo=(string)($d['costo']??'');
  if(!preg_match('/^\d{1,8}(?:\.\d{1,4})?$/D',$costo))throw new DomainException('Ingrese un costo unitario válido.');

  $this->db->beginTransaction();try{
   if(!$this->one("SELECT id_almacen FROM almacenes WHERE id_almacen=? AND clinica_id=? AND sede_id=? AND tipo='FARMACIA' AND estado=1 FOR UPDATE",[$a,$this->c,$this->s]))throw new DomainException('Almacén no disponible en esta sede.');
   if(!$this->one('SELECT id_medicamento FROM medicamentos WHERE id_medicamento=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL',[$m,$this->c]))throw new DomainException('Medicamento no disponible.');
   if(!$this->one('SELECT 1 WHERE ? >= CURRENT_DATE()',[$vence]))throw new DomainException('No se permite ingresar un lote vencido.');
   $old=$this->one('SELECT * FROM medicamento_lotes WHERE clinica_id=? AND medicamento_id=? AND almacen_id=? AND numero_lote=? FOR UPDATE',[$this->c,$m,$a,$lote]);
   if($old){if(!in_array($old['estado'],['ACTIVO','AGOTADO'],true)||$old['fecha_vencimiento']!==$vence||abs((float)$old['precio_compra']-(float)$costo)>0.00001)throw new DomainException('El lote existente tiene otro costo, vencimiento o estado. Revise sus datos.');if((float)$old['stock']+(int)$cantidad>9999999999.99)throw new DomainException('Stock excede el límite permitido.');$id=$old['id_lote'];$this->query("UPDATE medicamento_lotes SET stock=stock+?,estado='ACTIVO' WHERE id_lote=? AND clinica_id=? AND almacen_id=?",[$cantidad,$id,$this->c,$a]);}
   else{$this->query("INSERT INTO medicamento_lotes(clinica_id,medicamento_id,almacen_id,numero_lote,fecha_vencimiento,stock,precio_compra,estado) VALUES(?,?,?,?,?,?,?,'ACTIVO')",[$this->c,$m,$a,$lote,$vence,$cantidad,$costo]);$id=$this->db->lastInsertId();}
   // observacion es opcional en inventario_movimientos y queda NULL para este ingreso.
   $this->query("INSERT INTO inventario_movimientos(clinica_id,sede_id,medicamento_id,lote_id,almacen_id,tipo,cantidad,costo_unitario,referencia_tipo,referencia_id,usuario_id) VALUES(?,?,?,?,?,'ENTRADA',?,?,'INGRESO_FARMACIA',?,?)",[$this->c,$this->s,$m,$id,$a,$cantidad,$costo,$id,$this->u]);
   $this->db->commit();
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
 }
 public function productos(string $search,int $warehouse,string $state,int $page,bool $export=false,bool $statsOnly=false):array{
  if(!in_array($state,['','DISPONIBLE','STOCK BAJO','AGOTADO'],true))throw new DomainException('Estado inválido.');
  $scope=" FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA'";
  $args=[$this->c,$this->s];if($warehouse){$scope.=' AND a.id_almacen=?';$args[]=$warehouse;}
  $agg="SELECT l.medicamento_id,SUM(l.stock) fisico,SUM(CASE WHEN a.estado=1 AND l.estado='ACTIVO' AND l.fecha_vencimiento>=CURRENT_DATE() THEN l.stock ELSE 0 END) disponible,COUNT(*) lotes".$scope.' GROUP BY l.medicamento_id';
  $base="SELECT m.id_medicamento id,m.med_CodMed codigo,m.codigo_sunat,CONCAT_WS(' ',m.med_Nombre,m.med_Concen,m.med_Presen) medicamento,m.stock_minimo minimo,COALESCE(x.fisico,0) fisico,COALESCE(x.disponible,0) stock,COALESCE(x.lotes,0) lotes,CASE WHEN COALESCE(x.disponible,0)<=0 THEN 'AGOTADO' WHEN x.disponible<=m.stock_minimo THEN 'STOCK BAJO' ELSE 'DISPONIBLE' END estado FROM medicamentos m LEFT JOIN ($agg) x ON x.medicamento_id=m.id_medicamento WHERE m.clinica_id=? AND m.estado=1 AND m.deleted_at IS NULL";
  $args[]=$this->c;
  $stats=array_fill_keys(['TOTAL','DISPONIBLE','STOCK BAJO','AGOTADO'],0);foreach($this->all("SELECT estado,COUNT(*) total FROM ($base) q GROUP BY estado",$args) as $r){$stats[$r['estado']]=(int)$r['total'];$stats['TOTAL']+=(int)$r['total'];}
  if($statsOnly)return compact('stats');
  $from=" FROM ($base) q WHERE 1=1";if($state!==''){$from.=' AND estado=?';$args[]=$state;}if($search!==''){$from.=' AND (codigo LIKE ? OR medicamento LIKE ? OR codigo_sunat LIKE ?)';$args[]='%'.$search.'%';$args[]='%'.$search.'%';$args[]='%'.$search.'%';}
  $total=(int)$this->query('SELECT COUNT(*)'.$from,$args)->fetchColumn();$page=max(1,min($page,(int)ceil($total/10)?:1));$offset=($page-1)*10;if($export&&$total>20000)throw new DomainException('Demasiados registros. Seleccione un filtro.');
  $rows=$this->all('SELECT *'.$from.' ORDER BY medicamento,id'.($export?'':" LIMIT 10 OFFSET $offset"),$args);return compact('rows','total','page','stats');
 }
 public function productoDetalle(int $id,string $tipo,int $warehouse=0):array{
  if(!$this->one('SELECT id_medicamento FROM medicamentos WHERE id_medicamento=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL',[$id,$this->c]))throw new DomainException('Medicamento no disponible.');
  if($tipo==='producto_tarifas')return $this->all("SELECT f.nombre financiador,t.precio,t.cobertura FROM farmacia_tarifas t JOIN financiadores f ON f.id_financiador=t.financiador_id AND f.clinica_id=t.clinica_id WHERE t.clinica_id=? AND t.sede_id=? AND t.medicamento_id=? AND f.estado=1 ORDER BY f.nombre",[$this->c,$this->s,$id]);
  $sql="SELECT a.nombre almacen,l.numero_lote,DATE_FORMAT(l.fecha_vencimiento,'%d/%m/%Y') vencimiento,l.stock,l.estado FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA' AND l.medicamento_id=?";$args=[$this->c,$this->s,$id];if($warehouse){$sql.=' AND a.id_almacen=?';$args[]=$warehouse;}return $this->all($sql.' ORDER BY l.fecha_vencimiento,l.id_lote',$args);
 }
 public function vencimientos(string $search,int $warehouse,string $state,int $page,bool $export=false,bool $statsOnly=false,bool $reportSummary=false):array{
  $status="CASE WHEN l.estado='BLOQUEADO' THEN 'BLOQUEADO' WHEN l.estado='VENCIDO' OR l.fecha_vencimiento<CURRENT_DATE() THEN 'VENCIDO' WHEN l.fecha_vencimiento IS NULL THEN 'SIN FECHA' WHEN DATEDIFF(l.fecha_vencimiento,CURRENT_DATE())<=30 THEN 'CRITICO' WHEN DATEDIFF(l.fecha_vencimiento,CURRENT_DATE())<=90 THEN 'PROXIMO' ELSE 'VIGENTE' END";
  $from=" FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id JOIN medicamentos m ON m.id_medicamento=l.medicamento_id AND m.clinica_id=l.clinica_id WHERE l.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA' AND l.stock>0";
  $args=[$this->c,$this->s];$stats=array_fill_keys(['VIGENTE','PROXIMO','CRITICO','VENCIDO','BLOQUEADO','SIN FECHA'],0);foreach($this->all("SELECT $status estado,COUNT(*) total".$from.' GROUP BY estado',$args) as $r)$stats[$r['estado']]=(int)$r['total'];
  if($statsOnly)return compact('stats');
  if($warehouse>0){$from.=' AND a.id_almacen=?';$args[]=$warehouse;}
  if($state!==''){if(!array_key_exists($state,$stats))throw new DomainException('Estado inválido.');$from.=" AND ($status)=?";$args[]=$state;}
  if($search!==''){$from.=' AND (m.med_CodMed LIKE ? OR m.med_Nombre LIKE ? OR l.numero_lote LIKE ? OR a.nombre LIKE ?)';$args=array_merge($args,array_fill(0,4,'%'.$search.'%'));}
  $total=(int)$this->query('SELECT COUNT(*)'.$from,$args)->fetchColumn();$page=max(1,min($page,(int)ceil($total/10)?:1));$offset=($page-1)*10;
  if($export&&$total>20000)throw new DomainException('Demasiados registros. Seleccione un filtro antes de exportar.');
  $rows=$this->all("SELECT l.id_lote,m.med_CodMed codigo,CONCAT_WS(' ',m.med_Nombre,m.med_Concen,m.med_Presen) medicamento,a.nombre almacen,l.numero_lote,l.stock,l.precio_compra,DATE_FORMAT(l.fecha_vencimiento,'%d/%m/%Y') vencimiento,DATEDIFF(l.fecha_vencimiento,CURRENT_DATE()) dias,$status estado,l.estado estado_lote,IF(a.estado=1 AND l.estado IN ('ACTIVO','BLOQUEADO') AND l.fecha_vencimiento>=CURRENT_DATE(),1,0) puede_cambiar".$from.' ORDER BY l.fecha_vencimiento IS NULL,l.fecha_vencimiento,l.id_lote'.($export?'':" LIMIT 10 OFFSET $offset"),$args);$result=compact('rows','total','page','stats');
  if($reportSummary)$result['report_summary']=$this->one("SELECT COALESCE(SUM(l.stock),0) stock,SUM(CASE WHEN l.precio_compra>0 THEN ROUND(l.stock*l.precio_compra,2) END) valor,COALESCE(SUM(($status)='VENCIDO'),0) vencidos".$from,$args)??[];
  return $result;
 }
 public function bloquearLote(array $d):bool{
  $id=(int)($d['id']??0);$target=$d['estado']??'';if(!in_array($target,['ACTIVO','BLOQUEADO'],true))throw new DomainException('Estado inválido.');
  $this->db->beginTransaction();try{
   $row=$this->one("SELECT l.*,a.estado almacen_activo FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.id_lote=? AND l.clinica_id=? AND a.sede_id=? AND a.tipo='FARMACIA' FOR UPDATE",[$id,$this->c,$this->s]);
   if(!$row||!$row['almacen_activo']||$row['stock']<=0||!$row['fecha_vencimiento']||!$this->query('SELECT ? >= CURRENT_DATE()',[$row['fecha_vencimiento']])->fetchColumn()||!in_array($row['estado'],['ACTIVO','BLOQUEADO'],true)||$row['estado']===$target)throw new DomainException('El lote no está disponible para esta operación. Actualice la consulta.');
   $this->query('UPDATE medicamento_lotes SET estado=? WHERE id_lote=? AND clinica_id=?',[$target,$id,$this->c]);
   $this->query("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,?,'FARMACIA','MEDICAMENTO_LOTE',?,?,?)",[$this->c,$this->s,$this->u,$target==='BLOQUEADO'?'BLOQUEAR_LOTE':'DESBLOQUEAR_LOTE',$id,json_encode(['estado'=>$row['estado']],JSON_THROW_ON_ERROR),json_encode(['estado'=>$target],JSON_THROW_ON_ERROR)]);$this->db->commit();return true;
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
 }
}
