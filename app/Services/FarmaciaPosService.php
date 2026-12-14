<?php
declare(strict_types=1);
require_once __DIR__.'/ReciboCorrelativoService.php';
require_once __DIR__.'/AfectacionFiscal.php';
require_once __DIR__.'/VinculacionFiscalService.php';
require_once __DIR__.'/ReceptorFiscalService.php';
final class FarmaciaPosService {
 public function __construct(private PDO $db,public int $c,public int $s,public int $u,private bool $generalCash=false){}
 public function all(string $sql,array $a=[]):array{$q=$this->db->prepare($sql);$q->execute($a);return $q->fetchAll(PDO::FETCH_ASSOC);}
 public function one(string $sql,array $a=[]):?array{return $this->all($sql,$a)[0]??null;}
 private function exec(string $sql,array $a=[]):void{$q=$this->db->prepare($sql);$q->execute($a);}
 private function fail(string $msg):never{throw new DomainException($msg);}
 private function money(mixed $v):int{if(!is_scalar($v)||!preg_match('/^\d{1,9}(?:\.\d{1,2})?$/D',(string)$v))$this->fail('Ingrese un importe válido.');return (int)round((float)$v*100);}
 private function coverage(string $type,mixed $value):int{if($type==='PARTICULAR')return 0;if(!is_scalar($value)||!preg_match('/^\d{1,3}(?:\.\d{1,2})?$/D',(string)$value))$this->fail('Ingrese una cobertura válida entre 0 y 100 %.');$coverage=$this->money($value);if($coverage>10000)$this->fail('La cobertura debe estar entre 0 y 100 %.');return $coverage;}
 private function dec(int $v):string{return number_format($v/100,2,'.','');}
 private function tx(callable $fn):mixed{$this->db->exec('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');$this->db->beginTransaction();try{$r=$fn();$this->db->commit();return $r;}catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}}
 private function cashPrefix():string{return $this->generalCash?'GEN':'FAR';}
 private function cash(bool $lock=false):?array{return $this->one("SELECT cs.*,c.nombre FROM caja_sesiones cs JOIN cajas c ON c.id_caja=cs.caja_id AND c.clinica_id=cs.clinica_id AND c.sede_id=cs.sede_id WHERE cs.clinica_id=? AND cs.sede_id=? AND cs.usuario_id=? AND cs.estado='ABIERTA' AND c.codigo LIKE '{$this->cashPrefix()}-%' ORDER BY cs.id_caja_sesion DESC LIMIT 1".($lock?' FOR UPDATE':''),[$this->c,$this->s,$this->u]);}
 public function summary(array $cash):array{$id=$cash['id_caja_sesion'];$p=$this->all("SELECT p.metodo,SUM(p.monto-COALESCE(ret.importe,0)) importe FROM pagos p JOIN comprobantes co ON co.id_comprobante=p.comprobante_id AND co.clinica_id=p.clinica_id LEFT JOIN (SELECT clinica_id,sede_id,comprobante_id,metodo,SUM(importe_paciente) importe FROM farmacia_devoluciones GROUP BY clinica_id,sede_id,comprobante_id,metodo) ret ON ret.clinica_id=co.clinica_id AND ret.sede_id=co.sede_id AND ret.comprobante_id=co.id_comprobante AND ret.metodo=p.metodo WHERE co.clinica_id=? AND co.sede_id=? AND co.caja_sesion_id=? AND co.estado='EMITIDO' GROUP BY p.metodo",[$this->c,$this->s,$id]);$a=$this->one('SELECT COALESCE(SUM(importe),0) importe FROM farmacia_caja_ajustes WHERE caja_sesion_id=?',[$id]);$ef=0;foreach($p as $r)if($r['metodo']==='EFECTIVO')$ef=(float)$r['importe'];return ['sesion'=>$cash,'pagos'=>$p,'ajustes'=>$a['importe'],'esperado'=>round((float)$cash['monto_apertura']+$ef+(float)$a['importe'],2)];}
 private function payer(int $id):array{$r=$this->one('SELECT * FROM financiadores WHERE id_financiador=? AND clinica_id=? AND estado=1',[$id,$this->c]);if(!$r)$this->fail('Seleccione un financiador válido.');return $r;}
 public static function availableStockSql(bool $named=false):string{return "COALESCE((SELECT SUM(l.stock) FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.clinica_id=m.clinica_id AND l.medicamento_id=m.id_medicamento AND a.sede_id=".($named?':stock_sede':'?')." AND a.tipo='FARMACIA' AND a.estado=1 AND l.estado='ACTIVO' AND l.fecha_vencimiento>=CURRENT_DATE()),0)";}
 private function products(string $search,int $payer, int $id=0):array{$stockSql=self::availableStockSql();$rows=$this->all("SELECT m.id_medicamento id, m.med_CodMed codigo,m.codigo_sunat,m.afectacion_igv,m.stock_minimo,m.requiere_receta,CONCAT_WS(' ',m.med_Nombre,m.med_Concen,m.med_Presen) nombre, t.precio,t.cobertura,{$stockSql} stock FROM medicamentos m LEFT JOIN farmacia_tarifas t ON t.clinica_id=m.clinica_id AND t.medicamento_id=m.id_medicamento AND t.sede_id=? AND t.financiador_id=? WHERE m.clinica_id=? AND m.estado=1 AND m.deleted_at IS NULL AND ".($id?'m.id_medicamento=?':'(m.med_Nombre LIKE ? OR m.med_CodMed LIKE ? OR m.codigo_sunat LIKE ?)')." ORDER BY m.med_Nombre LIMIT 30",array_merge([$this->s,$this->s,$payer,$this->c],$id?[$id]:['%'.$search.'%','%'.$search.'%','%'.$search.'%']));foreach($rows as &$row){$row['afectacion_label']=AfectacionFiscal::label($row['afectacion_igv']??null);}unset($row);return $rows;}
 private function recipe(int $id,bool $lock=false):array{
  $r=$this->one("SELECT r.*,a.financiador_id,a.numero_atencion,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) cliente,p.numero_documento,p.tipo_documento,p.nombres,p.apellido_paterno,p.apellido_materno,p.historia_clinica FROM recetas r JOIN atenciones a ON a.id_atencion=r.atencion_id AND a.clinica_id=r.clinica_id AND a.sede_id=r.sede_id JOIN pacientes p ON p.id_paciente=r.paciente_id AND p.clinica_id=r.clinica_id WHERE r.id_receta=? AND r.clinica_id=? AND r.sede_id=? AND r.estado IN ('PENDIENTE','PARCIAL')".($lock?' FOR UPDATE':''),[$id,$this->c,$this->s]);if(!$r)$this->fail('Receta no encontrada, anulada o ya atendida.');
  $this->pacientePorId((int)$r['paciente_id'],$lock);
  if(!$r['financiador_id']){$p=$this->one("SELECT id_financiador FROM financiadores WHERE clinica_id=? AND tipo='PARTICULAR' AND estado=1 LIMIT 1",[$this->c]);$r['financiador_id']=$p['id_financiador']??0;}
  $this->payer((int)$r['financiador_id']);
  $items=$this->all("SELECT rd.medicamento_id id,SUM(rd.cantidad)-COALESCE((SELECT SUM(dd.cantidad) FROM dispensaciones d JOIN farmacia_dispensacion_neta dd ON dd.dispensacion_id=d.id_dispensacion AND dd.clinica_id=d.clinica_id WHERE d.receta_id=rd.receta_id AND d.clinica_id=rd.clinica_id AND d.sede_id=? AND d.estado<>'ANULADA' AND dd.medicamento_id=rd.medicamento_id),0) pendiente FROM receta_detalle rd WHERE rd.receta_id=? AND rd.clinica_id=? GROUP BY rd.medicamento_id,rd.receta_id,rd.clinica_id HAVING pendiente>0",[$this->s,$id,$this->c]);
  $r['items']=[];foreach($items as $item){$product=$this->products('',(int)$r['financiador_id'],(int)$item['id'])[0]??null;if(!$product)$this->fail('La receta contiene un medicamento no disponible en el catálogo.');$r['items'][]=$product+['pendiente'=>$item['pendiente']];}return $r;
 }
 public function pendingList(string $search,string $state,string $date,int $page,bool $statsOnly=false):array{
  $args=[$this->c,$this->s];
  $base=" FROM recetas r JOIN pacientes p ON p.id_paciente=r.paciente_id AND p.clinica_id=r.clinica_id JOIN atenciones a ON a.id_atencion=r.atencion_id AND a.clinica_id=r.clinica_id AND a.sede_id=r.sede_id LEFT JOIN profesionales_salud ps ON ps.id_profesional=r.profesional_id AND ps.clinica_id=r.clinica_id LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=r.clinica_id LEFT JOIN financiadores f ON f.id_financiador=a.financiador_id AND f.clinica_id=r.clinica_id WHERE r.clinica_id=? AND r.sede_id=? AND r.estado IN ('PENDIENTE','PARCIAL','ATENDIDA')";
  $stats=$this->one("SELECT COALESCE(SUM(DATE(r.fecha)=CURRENT_DATE()),0) hoy,COALESCE(SUM(r.estado='PENDIENTE'),0) pendientes,COALESCE(SUM(r.estado='PARCIAL'),0) parciales,COALESCE(SUM(r.estado='ATENDIDA'),0) atendidas FROM recetas r WHERE r.clinica_id=? AND r.sede_id=? AND r.estado IN ('PENDIENTE','PARCIAL','ATENDIDA')",$args);
  if($statsOnly)return compact('stats');
  if($state==='ABIERTAS')$base.=" AND r.estado IN ('PENDIENTE','PARCIAL')";elseif($state!=='TODAS'){$base.=' AND r.estado=?';$args[]=$state;}
  if($date!==''){$base.=' AND DATE(r.fecha)=?';$args[]=$date;}
  if($search!==''){$base.=" AND (CAST(r.id_receta AS CHAR) LIKE ? OR LPAD(r.id_receta,8,'0') LIKE ? OR CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE ? OR p.numero_documento LIKE ? OR p.historia_clinica LIKE ? OR CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) LIKE ? OR f.nombre LIKE ?)";for($i=0;$i<7;$i++)$args[]='%'.$search.'%';}
  $total=(int)($this->one('SELECT COUNT(*) total'.$base,$args)['total']??0);$pages=max(1,(int)ceil($total/10));$page=min($page,$pages);
  $recetas=$this->all("SELECT r.id_receta,r.fecha,r.estado,p.historia_clinica,p.numero_documento,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) paciente,CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) medico,COALESCE(f.nombre,IF(a.financiador_id IS NULL,'Particular (Sin Seguro)','Sin identificar')) financiador,(SELECT COUNT(*) FROM receta_detalle rd WHERE rd.receta_id=r.id_receta AND rd.clinica_id=r.clinica_id) items".$base.' ORDER BY r.fecha DESC,r.id_receta DESC LIMIT 10 OFFSET '.(($page-1)*10),$args);
  return compact('recetas','stats','total','page','pages');
 }
 private function cashAudit(string $action,int $id,array $values):void{$this->exec("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,new_values) VALUES(?,?,?,?,'CAJA_GENERAL','caja_sesiones',?,?)",[$this->c,$this->s,$this->u,$action,$id,json_encode($values,JSON_THROW_ON_ERROR)]);}
 public function run(string $action,array $d):mixed{
  if($this->generalCash&&!in_array($action,['cash','open','close','status'],true))$this->fail('Operación no habilitada en Caja General.');
  switch($action){
   case 'cash':$cs=$this->cash();return ['actual'=>$cs?$this->summary($cs):null,'cajas'=>$this->all("SELECT c.id_caja,c.nombre FROM cajas c JOIN caja_usuarios cu ON cu.caja_id=c.id_caja AND cu.clinica_id=c.clinica_id AND cu.sede_id=c.sede_id WHERE c.clinica_id=? AND c.sede_id=? AND c.estado=1 AND c.codigo LIKE '{$this->cashPrefix()}-%' AND cu.usuario_id=? AND NOT EXISTS(SELECT 1 FROM caja_sesiones cs WHERE cs.caja_id=c.id_caja AND cs.clinica_id=c.clinica_id AND cs.sede_id=c.sede_id AND cs.estado='ABIERTA') ORDER BY c.nombre",[$this->c,$this->s,$this->u]),'historial'=>$this->all("SELECT cs.*,c.nombre FROM caja_sesiones cs JOIN cajas c ON c.id_caja=cs.caja_id AND c.clinica_id=cs.clinica_id AND c.sede_id=cs.sede_id WHERE cs.clinica_id=? AND cs.sede_id=? AND cs.usuario_id=? AND c.codigo LIKE '{$this->cashPrefix()}-%' ORDER BY cs.id_caja_sesion DESC LIMIT 100",[$this->c,$this->s,$this->u])];
   case 'open':return $this->tx(function()use($d){if(!$this->one("SELECT id_usuario FROM usuarios WHERE id_usuario=? AND clinica_id=? AND estado='ACTIVO' AND deleted_at IS NULL FOR UPDATE",[$this->u,$this->c]))$this->fail('Usuario no autorizado.');$c=$this->one("SELECT id_caja FROM cajas WHERE id_caja=? AND clinica_id=? AND sede_id=? AND estado=1 AND codigo LIKE '{$this->cashPrefix()}-%' FOR UPDATE",[(int)($d['caja']??0),$this->c,$this->s]);if(!$c)$this->fail($this->generalCash?'Seleccione una caja General.':'Seleccione una caja de Farmacia.');if(!$this->one('SELECT 1 FROM caja_usuarios WHERE clinica_id=? AND sede_id=? AND caja_id=? AND usuario_id=?',[$this->c,$this->s,$c['id_caja'],$this->u]))$this->fail('La caja no está asignada a su usuario.');if($this->cash(true)||$this->one("SELECT id_caja_sesion FROM caja_sesiones WHERE caja_id=? AND clinica_id=? AND sede_id=? AND estado='ABIERTA' FOR UPDATE",[$c['id_caja'],$this->c,$this->s]))$this->fail('Ya existe una apertura activa.');$this->exec('INSERT INTO caja_sesiones(clinica_id,sede_id,caja_id,usuario_id,monto_apertura) VALUES(?,?,?,?,?)',[$this->c,$this->s,$c['id_caja'],$this->u,$this->dec($this->money($d['monto']??''))]);if($this->generalCash)$this->cashAudit('APERTURA',(int)$this->db->lastInsertId(),['caja_id'=>$c['id_caja'],'monto_apertura'=>$this->dec($this->money($d['monto']??''))]);return true;});
   case 'adjust':case 'close':return $this->tx(function()use($d,$action){$cs=$this->cash(true);if(!$cs)$this->fail('No tiene caja abierta.');$amount=$this->money($d['monto']??'');if($action==='close'){$sum=$this->summary($cs);$this->exec("UPDATE caja_sesiones SET estado='CERRADA',fecha_cierre=NOW(),monto_cierre=? WHERE id_caja_sesion=? AND clinica_id=? AND sede_id=? AND usuario_id=? AND estado='ABIERTA'",[$this->dec($amount),$cs['id_caja_sesion'],$this->c,$this->s,$this->u]);$difference=round($amount/100-$sum['esperado'],2);if($this->generalCash)$this->cashAudit('CIERRE',(int)$cs['id_caja_sesion'],['monto_cierre'=>$this->dec($amount),'esperado'=>$sum['esperado'],'diferencia'=>$difference]);return ['diferencia'=>$difference];}if(!$this->one('SELECT 1 FROM caja_usuarios WHERE clinica_id=? AND sede_id=? AND caja_id=? AND usuario_id=?',[$this->c,$this->s,$cs['caja_id'],$this->u]))$this->fail('La caja no está asignada a su usuario. Cierre el turno y solicite la asignación.');$motivo=trim((string)($d['motivo']??''));if(!$amount||!$motivo||strlen($motivo)>200)$this->fail('Ingrese monto y motivo.');if(!in_array($d['tipo']??'', ['ingreso','egreso'],true))$this->fail('Movimiento inválido.');$signed=$d['tipo']==='egreso'?-$amount:$amount;if($signed<0&&-$signed/100>$this->summary($cs)['esperado'])$this->fail('Efectivo insuficiente.');$this->exec('INSERT INTO farmacia_caja_ajustes(caja_sesion_id,usuario_id,importe,motivo) VALUES(?,?,?,?)',[$cs['id_caja_sesion'],$this->u,$this->dec($signed),$motivo]);return true;});
   case 'status':$cs=$this->cash();return ['actual'=>$cs?$this->summary($cs):null];
   case 'products':$this->pacientePorId((int)($d['paciente_id']??0));return $this->products(substr(trim((string)($d['q']??'')),0,100),(int)($d['payer']??0));
   case 'tariff_products':return $this->tariffProducts(substr(trim((string)($d['q']??'')),0,100));
   case 'tariff_list':return $this->tariffList((int)($d['payer']??0),substr(trim((string)($d['q']??'')),0,100),max(1,(int)($d['page']??1)));
   case 'save_tariff':return $this->saveTariff($d);
   case 'delete_tariff':return $this->deleteTariff($d);
   case 'client_lookup':return $this->clientLookup($d);
   case 'recipe':return $this->recipe((int)($d['number']??0));
   case 'sale':return $this->sale($d);
   default:$this->fail('Acción no válida.');
  }
 }

 private function tariffProducts(string $search):array {
  if(strlen($search)<2)return [];
  return $this->all("SELECT id_medicamento id,med_CodMed codigo,CONCAT_WS(' ',med_Nombre,med_Concen,med_Presen) nombre FROM medicamentos WHERE clinica_id=? AND estado=1 AND deleted_at IS NULL AND (med_Nombre LIKE ? OR med_CodMed LIKE ?) ORDER BY med_Nombre LIMIT 25",[$this->c,'%'.$search.'%','%'.$search.'%']);
 }
 private function tariffList(int $payer,string $search,int $page):array {
  $sql="SELECT ft.medicamento_id,ft.financiador_id,ft.precio,ft.cobertura,m.med_CodMed codigo,m.codigo_sunat,CONCAT_WS(' ',m.med_Nombre,m.med_Concen,m.med_Presen) medicamento,f.nombre financiador FROM farmacia_tarifas ft JOIN medicamentos m ON m.id_medicamento=ft.medicamento_id AND m.clinica_id=ft.clinica_id JOIN financiadores f ON f.id_financiador=ft.financiador_id AND f.clinica_id=ft.clinica_id WHERE ft.clinica_id=? AND ft.sede_id=?";
  $args=[$this->c,$this->s];
  if($payer>0){$sql.=' AND ft.financiador_id=?';$args[]=$payer;}
  if($search!==''){$sql.=' AND (m.med_Nombre LIKE ? OR m.med_CodMed LIKE ? OR m.codigo_sunat LIKE ?)';$args[]='%'.$search.'%';$args[]='%'.$search.'%';$args[]='%'.$search.'%';}
   $total=(int)($this->one('SELECT COUNT(*) total FROM ('.$sql.') tariff_rows',$args)['total']??0);
  $page=min($page,max(1,(int)ceil($total/10)));$offset=($page-1)*10;
  $sql.=' ORDER BY f.nombre,m.med_Nombre,ft.medicamento_id,ft.financiador_id LIMIT 10 OFFSET '.$offset;return ['rows'=>$this->all($sql,$args),'total'=>$total,'page'=>$page];
 }
 private function saveTariff(array $d):array {
  $med=(int)($d['medicamento_id']??0);$payer=(int)($d['financiador_id']??0);$price=$this->money($d['precio']??'');
  if($med<=0||$payer<=0||$price<=0)$this->fail('Seleccione un medicamento, un financiador e ingrese un precio mayor que cero.');
  if(!$this->one('SELECT id_medicamento FROM medicamentos WHERE id_medicamento=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL',[$med,$this->c]))$this->fail('Medicamento no válido.');
  $fin=$this->payer($payer);$coverage=$this->dec($this->coverage($fin['tipo'],$d['cobertura']??null));
  $this->exec('INSERT INTO farmacia_tarifas(clinica_id,sede_id,medicamento_id,financiador_id,precio,cobertura) VALUES(?,?,?,?,?,?) ON DUPLICATE KEY UPDATE precio=VALUES(precio),cobertura=VALUES(cobertura)',[$this->c,$this->s,$med,$payer,$this->dec($price),$coverage]);
  return ['saved'=>true];
 }
 private function deleteTariff(array $d):array {
  $med=(int)($d['medicamento_id']??0);$payer=(int)($d['financiador_id']??0);if($med<=0||$payer<=0)$this->fail('Tarifa no válida.');
  $this->exec('DELETE FROM farmacia_tarifas WHERE clinica_id=? AND sede_id=? AND medicamento_id=? AND financiador_id=?',[$this->c,$this->s,$med,$payer]);return ['deleted'=>true];
 }
    public function pacienteRegistrado(string $tipo,string $documento):array {
        if($documento===''||strlen($documento)>20||!$this->one('SELECT nombre FROM tipo_documento WHERE nombre=?',[$tipo])||($tipo==='DNI'&&!preg_match('/^\d{8}$/D',$documento)))throw new DomainException('Ingrese un documento válido.');
        $rows=$this->all('SELECT id_paciente,nombres,apellido_paterno,apellido_materno,estado,historia_clinica FROM pacientes WHERE clinica_id=? AND sede_id=? AND tipo_documento=? AND numero_documento=? AND deleted_at IS NULL LIMIT 2',[$this->c,$this->s,$tipo,$documento]);
        if(count($rows)>1)throw new DomainException('Hay más de un paciente con este documento. Verifique en Pacientes.');
        if(count($rows)===1){
            if((int)$rows[0]['estado']!==1)throw new DomainException('El paciente está inactivo. Verifique en Pacientes.');
            if(trim((string)$rows[0]['historia_clinica'])==='')throw new DomainException('El paciente no cuenta con historia clínica en esta sede. Debe registrarla en el módulo Pacientes.');
            unset($rows[0]['estado'],$rows[0]['historia_clinica']);
            return $rows[0]+['source'=>'pacientes'];
        }
        throw new DomainException('El paciente no cuenta con historia clínica en esta sede. Debe registrarla en el módulo Pacientes.');
    }
 public function pacientePorId(int $id,bool $lock=false):array {
  $p=$this->one("SELECT id_paciente,nombres,apellido_paterno,apellido_materno FROM pacientes WHERE id_paciente=? AND clinica_id=? AND sede_id=? AND estado=1 AND deleted_at IS NULL AND TRIM(COALESCE(historia_clinica,''))<>''".($lock?' FOR UPDATE':''),[$id,$this->c,$this->s]);
  if(!$p)$this->fail('El paciente no cuenta con historia clínica en esta sede. Debe registrarla en el módulo Pacientes.');
  return $p;
 }
 private function clientLookup(array $d):array {
  return $this->pacienteRegistrado(trim((string)($d['tipo']??'DNI')),trim((string)($d['documento']??$d['dni']??'')));
 }
 public function lookupReniecDni(string $dni):array {
  if(!preg_match('/^[0-9]{8}$/D',$dni))$this->fail('Ingrese un DNI de 8 dígitos.');
  require_once __DIR__.'/ReniecService.php';
  $raw=ReniecService::consultarDNI($dni);
  $payload=json_decode((string)$raw,true);$r=$payload['data']['result']??null;
  if(empty($payload['success'])||!is_array($r)||empty($r['preNombres']))$this->fail('No se encontraron datos para este DNI o RENIEC no está disponible.');
  return ['nombres'=>$r['preNombres'],'apellido_paterno'=>$r['apePaterno']??'','apellido_materno'=>$r['apeMaterno']??'','source'=>'reniec'];
 }
 private function sale(array $d):array{return $this->tx(function()use($d){
  $link=new VinculacionFiscalService($this->db,$this->c,$this->s,$this->u);$link->lockConfiguration();
  $cs=$this->cash(true);
  $token=(string)($d['token']??'');if(!preg_match('/^[a-f0-9]{32}$/D',$token))$this->fail('Identificador de venta inválido.');
  $old=$this->one('SELECT comprobante_id FROM farmacia_ventas WHERE clinica_id=? AND sede_id=? AND solicitud=? AND usuario_id=?',[$this->c,$this->s,$token,$this->u]);if($old)return ['token'=>$token];
  $rid=(int)($d['receta']??0);$recipe=$rid?$this->recipe($rid,true):null;$payer=$this->payer((int)($recipe['financiador_id']??$d['payer']??0));$pid=(int)$payer['id_financiador'];$registered=$this->pacientePorId((int)($recipe['paciente_id']??$d['paciente_id']??0),true);
  if(!$recipe&&$payer['tipo']!=='PARTICULAR')$this->fail('Las ventas aseguradas requieren receta interna.');
  $qty=[];foreach(($d['items']??[]) as $it){$id=(int)($it['id']??0);$rawQty=$it['qty']??'';if(!is_scalar($rawQty)||!preg_match('/^[0-9]{1,9}$/D',(string)$rawQty))$this->fail('La cantidad debe ser un número entero.');$n=$this->money($rawQty);if($id<=0||$n<=0||isset($qty[$id]))$this->fail('Cantidad o producto inválido.');$qty[$id]=$n;}if(!$qty||count($qty)>100)$this->fail('Agregue medicamentos.');ksort($qty);$remaining=[];foreach(($recipe['items']??[]) as $r)$remaining[$r['id']]=$this->money($r['pendiente']);
  $fiscalEnabled=(new FacturacionTenantService($this->db,$this->c,$this->s,$this->u))->integrationEnabled();$total=0;$insurance=0;$lines=[];$alloc=[];foreach($qty as $id=>$n){if($recipe&&(!isset($remaining[$id])||$n>$remaining[$id]))$this->fail('Cantidad superior al saldo de receta.');$p=$this->products('',$pid,$id)[0]??null;if(!$p||$p['precio']===null)$this->fail('El medicamento no tiene tarifa configurada. Consulte al administrador.');if(!$recipe&&(int)$p['requiere_receta']!==0&&($d['prescription_checked']??false)!==true)$this->fail('Verifique una receta médica externa válida antes de dispensar '.$p['nombre'].'.');$price=$this->money($p['precio']);$cov=$this->coverage($payer['tipo'],$p['cobertura']);if($price<=0)$this->fail('Tarifa inválida.');$units=intdiv($n,100);if($units>intdiv(99999999999-$total,$price))$this->fail('El importe supera el límite permitido.');$line=$price*$units;$covered=intdiv($line*$cov+5000,10000);$total+=$line;$insurance+=$covered;$lines[]=[$id,$p['nombre'],$n,$price,$line,$covered,$p['codigo_sunat']?:null,$fiscalEnabled?($p['afectacion_igv']??null):null];
   $lots=$this->all("SELECT l.* FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.clinica_id=? AND l.medicamento_id=? AND a.sede_id=? AND a.tipo='FARMACIA' AND a.estado=1 AND l.estado='ACTIVO' AND l.fecha_vencimiento>=CURRENT_DATE() AND l.stock>0 ORDER BY l.fecha_vencimiento,l.id_lote FOR UPDATE",[$this->c,$id,$this->s]);$left=$n;foreach($lots as $lot){$take=min($left,$this->money($lot['stock']));if($take){$alloc[]=[$id,$lot,$take];$left-=$take;}if(!$left)break;}if($left)$this->fail('Stock vigente insuficiente para '.$p['nombre']);
  }
  if(!isset($d['expected_total'],$d['expected_patient'])||$this->money($d['expected_total'])!==$total||$this->money($d['expected_patient'])!==$total-$insurance)$this->fail('La tarifa cambió. Revise los precios antes de confirmar la venta.');
  $patient=$total-$insurance;$method=(string)($d['metodo']??'');$ref=trim((string)($d['operacion']??''));if($patient&&(!in_array($method,['EFECTIVO','TARJETA','YAPE','PLIN','TRANSFERENCIA'],true)||($method!=='EFECTIVO'&&(!$ref||strlen($ref)>100))))$this->fail('Seleccione el medio de pago e ingrese la referencia cuando corresponda.');
  if($patient&&!$cs)$this->fail('Abra su caja de Farmacia antes de vender.');if($patient&&!$this->one('SELECT 1 FROM caja_usuarios WHERE clinica_id=? AND sede_id=? AND caja_id=? AND usuario_id=?',[$this->c,$this->s,$cs['caja_id'],$this->u]))$this->fail('La caja abierta no está asignada a su usuario. Cierre el turno y solicite la asignación al administrador.');
  $received=null;$change=null;if($patient&&$method==='EFECTIVO'){$received=$this->money($d['recibido']??'');if($received<$patient)$this->fail('El monto recibido es insuficiente.');$change=$received-$patient;$ref='';}
  $client=trim(implode(' ',array_filter([$registered['nombres'],$registered['apellido_paterno'],$registered['apellido_materno']])));if(strlen($client)>200)$this->fail('Nombre de cliente demasiado largo.');
  $receptor=(new ReceptorFiscalService($this->db,$this->c,$this->s,$this->u))->prepare((int)$registered['id_paciente'],$d['receptor']??null,$patient);
  [$serie,$number]=ReciboCorrelativoService::reservar($this->db,$this->c,$this->s,'recibo_farmacia');$this->exec("INSERT INTO comprobantes(clinica_id,sede_id,atencion_id,paciente_id,caja_sesion_id,tipo_comprobante,serie,numero,subtotal,igv,total) VALUES(?,?,?,?,?,'RECIBO',?,?,?,0,?)",[$this->c,$this->s,$recipe['atencion_id']??null,$registered['id_paciente'],$patient?($cs['id_caja_sesion']??null):null,$serie,$number,$this->dec($total),$this->dec($total)]);$co=(int)$this->db->lastInsertId();
  $this->exec('INSERT INTO farmacia_ventas(comprobante_id,clinica_id,sede_id,receta_id,financiador_id,usuario_id,cliente,autorizacion,importe_seguro,importe_paciente,solicitud) VALUES(?,?,?,?,?,?,?,?,?,?,?)',[$co,$this->c,$this->s,$rid?:null,$pid,$this->u,$client,null,$this->dec($insurance),$this->dec($patient),$token]);
  foreach($lines as [$id,$name,$n,$price,$line,$covered,$sunat,$tax])$this->exec("INSERT INTO comprobante_detalle(clinica_id,comprobante_id,tipo_item,referencia_id,concepto,cantidad,precio_unitario,subtotal,farmacia_importe_seguro,codigo_sunat,afectacion_igv) VALUES(?,?,'PRODUCTO',?,?,?,?,?,?,?,?)",[$this->c,$co,$id,implode('',array_slice(preg_split('//u',$name,-1,PREG_SPLIT_NO_EMPTY),0,250)),$this->dec($n),$this->dec($price),$this->dec($line),$this->dec($covered),$sunat,$tax]);
  if($patient)$this->exec('INSERT INTO pagos(clinica_id,comprobante_id,metodo,monto,numero_operacion,monto_recibido,vuelto) VALUES(?,?,?,?,?,?,?)',[$this->c,$co,$method,$this->dec($patient),$ref?:null,$this->dec($received??0),$this->dec($change??0)]);
  $disp=null;$complete=true;if($recipe){foreach($remaining as $id=>$n)if(($qty[$id]??0)<$n)$complete=false;$this->exec('INSERT INTO dispensaciones(clinica_id,sede_id,receta_id,paciente_id,atendido_por,estado) VALUES(?,?,?,?,?,?)',[$this->c,$this->s,$rid,$recipe['paciente_id'],($this->one('SELECT id_empleado FROM empleados WHERE usuario_id=? AND clinica_id=? AND deleted_at IS NULL LIMIT 1',[$this->u,$this->c])['id_empleado']??null),$complete?'COMPLETA':'PARCIAL']);$disp=(int)$this->db->lastInsertId();$this->exec('UPDATE farmacia_ventas SET dispensacion_id=? WHERE comprobante_id=? AND clinica_id=? AND sede_id=?',[$disp,$co,$this->c,$this->s]);}
  foreach($alloc as [$id,$lot,$take]){$new=$this->money($lot['stock'])-$take;$this->exec('UPDATE medicamento_lotes SET stock=?,estado=? WHERE id_lote=? AND clinica_id=?',[$this->dec($new),$new?'ACTIVO':'AGOTADO',$lot['id_lote'],$this->c]);$this->exec("INSERT INTO inventario_movimientos(clinica_id,sede_id,medicamento_id,lote_id,almacen_id,tipo,cantidad,costo_unitario,referencia_tipo,referencia_id,usuario_id) VALUES(?,?,?,?,?,'SALIDA',?,?,'VENTA_FARMACIA',?,?)",[$this->c,$this->s,$id,$lot['id_lote'],$lot['almacen_id'],$this->dec($take),$lot['precio_compra'],$co,$this->u]);if($disp)$this->exec('INSERT INTO dispensacion_detalle(clinica_id,dispensacion_id,medicamento_id,lote_id,cantidad) VALUES(?,?,?,?,?)',[$this->c,$disp,$id,$lot['id_lote'],$this->dec($take)]);}
  if($recipe)$this->exec('UPDATE recetas SET estado=? WHERE id_receta=? AND clinica_id=? AND sede_id=?',[$complete?'ATENDIDA':'PARCIAL',$rid,$this->c,$this->s]);
  $link->registerAutomatic($co,$receptor);return ['token'=>$token];
 });}
 /** Reversión integral de un recibo POS y su dispensación vinculada. No elimina registros. */
 public function annul(array $d,bool $preview=false):array{return $this->tx(function()use($d,$preview){
  $reason=is_string($d['motivo']??null)?trim($d['motivo']):'';
  if(!$preview&&(!preg_match('/^.{1,400}$/usD',$reason)||($d['stock_confirmado']??null)!==true))$this->fail('Indique el motivo y confirme la verificación física de los medicamentos.');
  $token=is_string($d['token']??null)?$d['token']:'';$dispId=(int)($d['dispensacion_id']??0);
  if($dispId>0){$v=$this->one('SELECT solicitud FROM farmacia_ventas WHERE clinica_id=? AND sede_id=? AND dispensacion_id=?',[$this->c,$this->s,$dispId]);$token=$v['solicitud']??'';}
  if(!preg_match('/^[a-f0-9]{32}$/D',$token))$this->fail('No existe una venta vinculada de forma inequívoca. Solicite conciliación histórica.');
  $v=$this->one('SELECT v.*,co.estado,co.tipo_comprobante,co.caja_sesion_id,co.total,co.moneda,CONCAT(co.serie,CHAR(45),co.numero) numero FROM farmacia_ventas v JOIN comprobantes co ON co.id_comprobante=v.comprobante_id AND co.clinica_id=v.clinica_id AND co.sede_id=v.sede_id WHERE v.clinica_id=? AND v.sede_id=? AND v.solicitud=? FOR UPDATE',[$this->c,$this->s,$token]);
  if(!$v||$v['estado']!=='EMITIDO')$this->fail('La venta no existe o ya fue anulada.');
  if($v['tipo_comprobante']!=='RECIBO'||$v['moneda']!=='PEN')$this->fail('Solo se pueden anular recibos internos en soles.');
  $co=(int)$v['comprobante_id'];$rid=(int)$v['receta_id'];$disp=(int)$v['dispensacion_id'];
  if($dispId&&$disp!==$dispId)$this->fail('Vínculo de dispensación inválido.');
  if($rid&&!$disp)$this->fail('Venta histórica sin vínculo de dispensación verificado. No se permite anular automáticamente.');
  if(!$rid&&$disp)$this->fail('Vínculo de receta inconsistente.');
  $patient=$this->money($v['importe_paciente']);$insurance=$this->money($v['importe_seguro']);
  if($patient+$insurance!==$this->money($v['total']))$this->fail('Importes inconsistentes.');
  $payments=$this->all('SELECT * FROM pagos WHERE clinica_id=? AND comprobante_id=? FOR UPDATE',[$this->c,$co]);
  $paid=0;foreach($payments as $payment)$paid+=$this->money($payment['monto']);
  if($paid!==$patient)$this->fail('Los pagos originales no coinciden con el importe del paciente.');
  $refund='';
  if($patient){
   $cs=$this->one("SELECT cs.* FROM caja_sesiones cs JOIN cajas c ON c.id_caja=cs.caja_id AND c.clinica_id=cs.clinica_id AND c.sede_id=cs.sede_id WHERE cs.id_caja_sesion=? AND cs.clinica_id=? AND cs.sede_id=? AND cs.estado='ABIERTA' AND c.codigo LIKE 'FAR-%' FOR UPDATE",[$v['caja_sesion_id'],$this->c,$this->s]);
   if(!$cs)$this->fail('La caja original está cerrada o no disponible. Se requiere un procedimiento de devolución posterior.');
   $cash=0;foreach($payments as $payment)if($payment['metodo']==='EFECTIVO')$cash+=$this->money($payment['monto']);
   if($cash>round($this->summary($cs)['esperado']*100))$this->fail('Efectivo insuficiente en la caja original.');
   if(!$preview&&($d['pago_confirmado']??null)!==true)$this->fail('Confirme que el reintegro al paciente fue verificado.');
   $refund=is_string($d['referencia_reembolso']??null)?trim($d['referencia_reembolso']):'';
   if(!$preview&&(!preg_match('/^.{0,100}$/usD',$refund)||($cash!==$patient&&$refund==='')))$this->fail('Ingrese la referencia del reembolso no realizado en efectivo (máximo 100 caracteres).');
  }elseif($v['caja_sesion_id']!==null)$this->fail('La venta sin copago tiene una caja asociada. Solicite revisión.');
  if(!$preview&&$insurance&&($d['seguro_confirmado']??null)!==true)$this->fail('Confirme que el cargo al financiador no fue liquidado o que su reversión externa fue verificada.');
  if($rid){
   $r=$this->one('SELECT estado FROM recetas WHERE id_receta=? AND clinica_id=? AND sede_id=? FOR UPDATE',[$rid,$this->c,$this->s]);
   $delivery=$this->one("SELECT * FROM dispensaciones WHERE id_dispensacion=? AND clinica_id=? AND sede_id=? AND receta_id=? AND estado IN ('COMPLETA','PARCIAL') FOR UPDATE",[$disp,$this->c,$this->s,$rid]);
   if(!$r||!$delivery)$this->fail('La receta o dispensación vinculada no es válida.');
  }
  $out=$this->all("SELECT * FROM inventario_movimientos WHERE clinica_id=? AND sede_id=? AND referencia_tipo='VENTA_FARMACIA' AND referencia_id=? AND tipo='SALIDA' ORDER BY medicamento_id,lote_id,id_movimiento FOR UPDATE",[$this->c,$this->s,$co]);
  if(!$out||$this->one("SELECT 1 FROM inventario_movimientos WHERE clinica_id=? AND sede_id=? AND referencia_tipo IN ('ANULACION_VENTA_FARMACIA','DEVOLUCION_VENTA_FARMACIA') AND referencia_id=?",[$this->c,$this->s,$co]))$this->fail('No hay salidas originales válidas o ya existe una reversión.');
  $byProduct=[];$byLot=[];foreach($out as $m){$n=$this->money($m['cantidad']);if(!$n||!$m['lote_id'])$this->fail('Movimiento original incompleto.');$id=(int)$m['medicamento_id'];$key=$id.':'.$m['lote_id'];$byProduct[$id]=($byProduct[$id]??0)+$n;$byLot[$key]=($byLot[$key]??0)+$n;}
  $details=$this->all("SELECT referencia_id,SUM(cantidad) cantidad FROM comprobante_detalle WHERE clinica_id=? AND comprobante_id=? AND tipo_item='PRODUCTO' GROUP BY referencia_id",[$this->c,$co]);$expected=[];foreach($details as $m)$expected[(int)$m['referencia_id']]=$this->money($m['cantidad']);ksort($expected);ksort($byProduct);if($expected!==$byProduct)$this->fail('El detalle de venta no coincide con las salidas del Kardex.');
  if($disp){$expected=[];foreach($this->all('SELECT medicamento_id,lote_id,SUM(cantidad) cantidad FROM dispensacion_detalle WHERE clinica_id=? AND dispensacion_id=? GROUP BY medicamento_id,lote_id',[$this->c,$disp]) as $m)$expected[$m['medicamento_id'].':'.$m['lote_id']]=$this->money($m['cantidad']);ksort($expected);ksort($byLot);if($expected!==$byLot)$this->fail('La dispensación no coincide con los lotes de la venta.');}
  foreach($out as $m){
   $lot=$this->one("SELECT l.*,l.fecha_vencimiento>=CURRENT_DATE() vigente FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.id_lote=? AND l.clinica_id=? AND l.medicamento_id=? AND l.almacen_id=? AND a.sede_id=? AND a.tipo='FARMACIA' AND a.estado=1 FOR UPDATE",[$m['lote_id'],$this->c,$m['medicamento_id'],$m['almacen_id'],$this->s]);
   if(!$lot||!$lot['vigente']||!in_array($lot['estado'],['ACTIVO','AGOTADO'],true))$this->fail('El lote original no admite reincorporación. Se requiere una devolución controlada.');
   $new=$this->money($lot['stock'])+$this->money($m['cantidad']);if($new>99999999999)$this->fail('Existencias fuera del límite permitido.');
   if($preview)continue;
   $this->exec("UPDATE medicamento_lotes SET stock=?,estado='ACTIVO' WHERE id_lote=? AND clinica_id=? AND almacen_id=?",[$this->dec($new),$m['lote_id'],$this->c,$m['almacen_id']]);
   $this->exec("INSERT INTO inventario_movimientos(clinica_id,sede_id,medicamento_id,lote_id,almacen_id,tipo,cantidad,costo_unitario,referencia_tipo,referencia_id,observacion,usuario_id) VALUES(?,?,?,?,?,'ENTRADA',?,?,'ANULACION_VENTA_FARMACIA',?,?,?)",[$this->c,$this->s,$m['medicamento_id'],$m['lote_id'],$m['almacen_id'],$m['cantidad'],$m['costo_unitario'],$co,$reason,$this->u]);
  }
  if($preview)return ['numero'=>$v['numero'],'paciente'=>$v['importe_paciente'],'seguro'=>$v['importe_seguro'],'metodos'=>array_column($payments,'metodo'),'referencia_requerida'=>$patient>0&&$cash!==$patient];
  $this->exec("UPDATE comprobantes SET estado='ANULADO' WHERE id_comprobante=? AND clinica_id=? AND sede_id=? AND estado='EMITIDO'",[$co,$this->c,$this->s]);
  $state=null;if($disp){$this->exec("UPDATE dispensaciones SET estado='ANULADA' WHERE id_dispensacion=? AND clinica_id=? AND sede_id=?",[$disp,$this->c,$this->s]);
   $state=$this->refreshRecipeState($rid,$r['estado']);
  }
  $this->exec("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,'ANULAR','FARMACIA','COMPROBANTE',?,?,?)",[$this->c,$this->s,$this->u,$co,json_encode(['estado'=>'EMITIDO','pagos'=>$payments,'seguro'=>$v['importe_seguro'],'paciente'=>$v['importe_paciente']],JSON_THROW_ON_ERROR),json_encode(['estado'=>'ANULADO','motivo'=>$reason,'dispensacion'=>$disp?:null,'estado_receta'=>$state,'stock_confirmado'=>true,'reembolso_confirmado'=>$patient>0,'referencia_reembolso'=>$refund,'seguro_confirmado'=>$insurance>0],JSON_THROW_ON_ERROR)]);
  return ['estado'=>'ANULADO'];
 });}

 private function refreshRecipeState(int $rid,string $originalState):string{
   $remaining=$this->all("SELECT rd.medicamento_id,SUM(rd.cantidad) prescrito,COALESCE((SELECT SUM(dd.cantidad) FROM dispensaciones d JOIN farmacia_dispensacion_neta dd ON dd.dispensacion_id=d.id_dispensacion AND dd.clinica_id=d.clinica_id WHERE d.clinica_id=rd.clinica_id AND d.sede_id=? AND d.receta_id=rd.receta_id AND d.estado<>'ANULADA' AND dd.medicamento_id=rd.medicamento_id),0) entregado FROM receta_detalle rd WHERE rd.clinica_id=? AND rd.receta_id=? GROUP BY rd.medicamento_id,rd.clinica_id,rd.receta_id",[$this->s,$this->c,$rid]);
   if(!$remaining)$this->fail('Receta sin detalle.');$any=false;$all=true;foreach($remaining as $m){$a=$this->money($m['entregado']);$b=$this->money($m['prescrito']);if($a>$b)$this->fail('Receta con dispensación inconsistente.');$any=$any||$a>0;$all=$all&&$a===$b;}$state=$originalState==='ANULADA'?'ANULADA':($all?'ATENDIDA':($any?'PARCIAL':'PENDIENTE'));
   $this->exec('UPDATE recetas SET estado=? WHERE id_receta=? AND clinica_id=? AND sede_id=?',[$state,$rid,$this->c,$this->s]);
   return $state;
 }
 /** Proporción monetaria exacta en céntimos, sin multiplicación desbordada. */
 public static function returnShare(int $amount,int $returned,int $sold):int{
  if($amount<0||$returned<0||$sold<=0||$returned>$sold)throw new DomainException('Importes o cantidades inconsistentes.');
  $q=0;$r=0;$partQ=intdiv($amount,$sold);$partR=$amount%$sold;
  while($returned>0){
   if($returned&1){$q+=$partQ;$r+=$partR;if($r>=$sold){$q++;$r-=$sold;}}
   $returned=intdiv($returned,2);if(!$returned)break;
   $partQ*=2;$partR*=2;if($partR>=$sold){$partQ++;$partR-=$sold;}
  }
  return $q+($r>=intdiv($sold,2)+($sold%2)?1:0);
 }
 private function returnSale(string $token):array{
  if(!preg_match('/^[a-f0-9]{32}$/D',$token))$this->fail('Seleccione una venta válida.');
  $v=$this->one('SELECT v.*,co.estado,co.tipo_comprobante,co.caja_sesion_id,co.total,co.moneda,CONCAT(co.serie,CHAR(45),co.numero) numero FROM farmacia_ventas v JOIN comprobantes co ON co.id_comprobante=v.comprobante_id AND co.clinica_id=v.clinica_id AND co.sede_id=v.sede_id WHERE v.clinica_id=? AND v.sede_id=? AND v.solicitud=? FOR UPDATE',[$this->c,$this->s,$token]);
  if(!$v||$v['estado']!=='EMITIDO'||$v['tipo_comprobante']!=='RECIBO'||$v['moneda']!=='PEN')$this->fail('Venta no disponible para devolución.');
  if((bool)$v['receta_id']!==(bool)$v['dispensacion_id'])$this->fail('La dispensación histórica no está vinculada de forma verificable.');
  return $v;
 }
 private function returnContext(array $v):array{
  $co=(int)$v['comprobante_id'];$patient=$this->money($v['importe_paciente']);$insurance=$this->money($v['importe_seguro']);$total=$this->money($v['total']);
  if($patient+$insurance!==$total)$this->fail('Importes originales inconsistentes.');
  $items=$this->all("SELECT referencia_id,concepto,cantidad,subtotal,farmacia_importe_seguro FROM comprobante_detalle WHERE clinica_id=? AND comprobante_id=? AND tipo_item='PRODUCTO' ORDER BY referencia_id",[$this->c,$co]);
  $details=[];$sum=0;$sumInsurance=0;
  foreach($items as $item){$id=(int)$item['referencia_id'];$n=$this->money($item['cantidad']);$line=$this->money($item['subtotal']);
   if(!$id||!$n||isset($details[$id]))$this->fail('Detalle original inconsistente.');
   $covered=$item['farmacia_importe_seguro'];
   if($covered===null){if(!$insurance)$covered='0.00';elseif(!$patient)$covered=$item['subtotal'];elseif(count($items)===1)$covered=$v['importe_seguro'];else $this->fail('La venta histórica no conserva el reparto original de cobertura. Requiere conciliación.');}
   $covered=$this->money($covered);if($covered>$line)$this->fail('Cobertura original inconsistente.');
   $details[$id]=['name'=>$item['concepto'],'sold'=>$n,'patient'=>$line-$covered,'insurance'=>$covered,'returned'=>0,'patient_returned'=>0,'insurance_returned'=>0];$sum+=$line;$sumInsurance+=$covered;
  }
  if(!$details||$sum!==$total||$sumInsurance!==$insurance)$this->fail('Los importes por medicamento no coinciden con la venta.');
  $out=$this->all("SELECT im.*,l.numero_lote,a.nombre almacen FROM inventario_movimientos im JOIN medicamento_lotes l ON l.id_lote=im.lote_id AND l.clinica_id=im.clinica_id AND l.medicamento_id=im.medicamento_id AND l.almacen_id=im.almacen_id JOIN almacenes a ON a.id_almacen=im.almacen_id AND a.clinica_id=im.clinica_id AND a.sede_id=im.sede_id AND a.tipo='FARMACIA' WHERE im.clinica_id=? AND im.sede_id=? AND im.referencia_tipo='VENTA_FARMACIA' AND im.referencia_id=? AND im.tipo='SALIDA' ORDER BY im.medicamento_id,im.lote_id,im.id_movimiento",[$this->c,$this->s,$co]);
  $moves=[];$byProduct=[];$byLot=[];
  foreach($out as $m){$id=(int)$m['medicamento_id'];$n=$this->money($m['cantidad']);$key=$id.':'.$m['lote_id'];if(!$n||!isset($details[$id])||isset($byLot[$key]))$this->fail('Salidas originales inconsistentes.');$byLot[$key]=$n;$byProduct[$id]=($byProduct[$id]??0)+$n;$moves[(int)$m['id_movimiento']]=$m+['sold'=>$n,'returned'=>0];}
  foreach($details as $id=>$line)if(($byProduct[$id]??0)!==$line['sold'])$this->fail('La venta no coincide con las salidas originales.');
  if($v['dispensacion_id']){
   $expected=[];foreach($this->all('SELECT medicamento_id,lote_id,SUM(cantidad) cantidad FROM dispensacion_detalle WHERE clinica_id=? AND dispensacion_id=? GROUP BY medicamento_id,lote_id',[$this->c,$v['dispensacion_id']]) as $m)$expected[$m['medicamento_id'].':'.$m['lote_id']]=$this->money($m['cantidad']);ksort($expected);ksort($byLot);if($expected!==$byLot)$this->fail('La dispensación no coincide con los lotes vendidos.');
  }
  $returns=$this->all('SELECT movimiento_salida_id,medicamento_id,cantidad,importe_paciente,importe_seguro FROM farmacia_devoluciones WHERE clinica_id=? AND sede_id=? AND comprobante_id=?',[$this->c,$this->s,$co]);
  foreach($returns as $ret){$mid=(int)$ret['movimiento_salida_id'];$id=(int)$ret['medicamento_id'];$n=$this->money($ret['cantidad']);if(!isset($moves[$mid])||$id!==(int)$moves[$mid]['medicamento_id']||!$n)$this->fail('Historial de devoluciones inconsistente.');$moves[$mid]['returned']+=$n;$details[$id]['returned']+=$n;$details[$id]['patient_returned']+=$this->money($ret['importe_paciente']);$details[$id]['insurance_returned']+=$this->money($ret['importe_seguro']);}
  foreach($moves as $m)if($m['returned']>$m['sold'])$this->fail('Cantidad devuelta inconsistente.');
  foreach($details as $line){if($line['returned']>$line['sold']||$line['patient_returned']!==self::returnShare($line['patient'],$line['returned'],$line['sold'])||$line['insurance_returned']!==self::returnShare($line['insurance'],$line['returned'],$line['sold']))$this->fail('Importes devueltos inconsistentes.');}
  return compact('moves','details','patient','insurance');
 }
 /** Listado de lotes originales con saldo de devolución; sin modificar stock. */
 public function returnItems(array $d):array{return $this->tx(function()use($d){
  $v=$this->returnSale((string)($d['token']??''));$ctx=$this->returnContext($v);$items=[];
  foreach($ctx['moves'] as $id=>$m)if($m['sold']>$m['returned'])$items[]=['id'=>$id,'nombre'=>$ctx['details'][$m['medicamento_id']]['name'],'lote'=>$m['numero_lote'],'almacen'=>$m['almacen'],'vendido'=>$this->dec($m['sold']),'devuelto'=>$this->dec($m['returned']),'disponible'=>$this->dec($m['sold']-$m['returned'])];
  if(!$items)$this->fail('La venta ya fue devuelta en su totalidad.');return ['numero'=>$v['numero'],'items'=>$items];
 });}
 /** Una devolución por lote; transacción serializada por comprobante, con idempotencia. */
 public function returnProduct(array $d,bool $preview=false):array{return $this->tx(function()use($d,$preview){
  $v=$this->returnSale((string)($d['token']??''));$co=(int)$v['comprobante_id'];$disp=(int)$v['dispensacion_id'];$rid=(int)$v['receta_id'];$mid=(int)($d['movimiento']??0);$n=$this->money($d['cantidad']??'');$request=(string)($d['solicitud']??'');
  if(!$mid||!$n||(!$preview&&!preg_match('/^[a-f0-9]{32}$/D',$request)))$this->fail('Seleccione lote y cantidad válidos.');
  if(!$preview){$previous=$this->one('SELECT * FROM farmacia_devoluciones WHERE clinica_id=? AND sede_id=? AND usuario_id=? AND solicitud=?',[$this->c,$this->s,$this->u,$request]);if($previous){if((int)$previous['comprobante_id']!==$co||(int)$previous['movimiento_salida_id']!==$mid||$this->money($previous['cantidad'])!==$n)$this->fail('Solicitud ya utilizada en otra devolución.');return ['id'=>$previous['id_devolucion'],'estado'=>'REGISTRADA'];}}
  $ctx=$this->returnContext($v);$m=$ctx['moves'][$mid]??null;if(!$m||$n>$m['sold']-$m['returned'])$this->fail('La cantidad supera el saldo disponible para devolver.');$line=$ctx['details'][$m['medicamento_id']];$after=$line['returned']+$n;
  $patient=self::returnShare($line['patient'],$after,$line['sold'])-$line['patient_returned'];$insurance=self::returnShare($line['insurance'],$after,$line['sold'])-$line['insurance_returned'];
  $payments=$this->all('SELECT * FROM pagos WHERE clinica_id=? AND comprobante_id=? FOR UPDATE',[$this->c,$co]);$method=null;$cash=null;
  if($ctx['patient']){
   if(count($payments)!==1||$this->money($payments[0]['monto'])!==$ctx['patient'])$this->fail('Los pagos originales requieren conciliación.');$method=$payments[0]['metodo'];if(!in_array($method,['EFECTIVO','TARJETA','YAPE','PLIN','TRANSFERENCIA'],true))$this->fail('Medio de pago no admitido.');
   if($patient){$cash=$this->one("SELECT cs.* FROM caja_sesiones cs JOIN cajas c ON c.id_caja=cs.caja_id AND c.clinica_id=cs.clinica_id AND c.sede_id=cs.sede_id WHERE cs.id_caja_sesion=? AND cs.clinica_id=? AND cs.sede_id=? AND cs.estado='ABIERTA' AND c.codigo LIKE 'FAR-%' FOR UPDATE",[$v['caja_sesion_id'],$this->c,$this->s]);if(!$cash)$this->fail('La caja original está cerrada. El reintegro posterior requiere otro procedimiento.');if($method==='EFECTIVO'&&$patient>round($this->summary($cash)['esperado']*100))$this->fail('Efectivo insuficiente en la caja original.');}
  }elseif($payments||$v['caja_sesion_id']!==null)$this->fail('La venta sin copago contiene pagos o caja asociados.');
  $recipe=null;if($rid){$recipe=$this->one('SELECT estado FROM recetas WHERE id_receta=? AND clinica_id=? AND sede_id=? FOR UPDATE',[$rid,$this->c,$this->s]);$delivery=$this->one("SELECT * FROM dispensaciones WHERE id_dispensacion=? AND clinica_id=? AND sede_id=? AND receta_id=? AND estado IN ('COMPLETA','PARCIAL') FOR UPDATE",[$disp,$this->c,$this->s,$rid]);if(!$recipe||!$delivery)$this->fail('Receta o dispensación no disponible.');}
  $lot=$this->one("SELECT l.*,l.fecha_vencimiento>=CURRENT_DATE() vigente FROM medicamento_lotes l JOIN almacenes a ON a.id_almacen=l.almacen_id AND a.clinica_id=l.clinica_id WHERE l.id_lote=? AND l.clinica_id=? AND l.medicamento_id=? AND l.almacen_id=? AND a.sede_id=? AND a.tipo='FARMACIA' AND a.estado=1 FOR UPDATE",[$m['lote_id'],$this->c,$m['medicamento_id'],$m['almacen_id'],$this->s]);
  if(!$lot||!$lot['vigente']||!in_array($lot['estado'],['ACTIVO','AGOTADO'],true))$this->fail('El lote original no admite reincorporación.');$new=$this->money($lot['stock'])+$n;if($new>99999999999)$this->fail('Existencias fuera del límite permitido.');
  $result=['numero'=>$v['numero'],'paciente'=>$this->dec($patient),'seguro'=>$this->dec($insurance),'referencia_requerida'=>$patient>0&&$method!=='EFECTIVO','medicamento'=>$line['name'],'lote'=>$m['numero_lote'],'cantidad'=>$this->dec($n)];if($preview)return $result;
  $reason=is_string($d['motivo']??null)?trim($d['motivo']):'';$refund=is_string($d['referencia_reembolso']??null)?trim($d['referencia_reembolso']):'';
  if(!preg_match('/^.{1,400}$/usD',$reason)||($d['stock_confirmado']??null)!==true)$this->fail('Indique el motivo y confirme la verificación física.');
  if($this->money($d['expected_patient']??'')!==$patient||$this->money($d['expected_insurance']??'')!==$insurance)$this->fail('Los importes cambiaron. Revise nuevamente la devolución.');
  if($patient&&(($d['pago_confirmado']??null)!==true||!preg_match('/^.{0,100}$/usD',$refund)||($method!=='EFECTIVO'&&$refund==='')))$this->fail('Verifique el reintegro y su referencia.');
  if($insurance&&($d['seguro_confirmado']??null)!==true)$this->fail('Verifique la reversión del cargo al financiador.');
  $this->exec('INSERT INTO farmacia_devoluciones(clinica_id,sede_id,comprobante_id,movimiento_salida_id,dispensacion_id,medicamento_id,lote_id,almacen_id,cantidad,importe_paciente,importe_seguro,caja_sesion_id,metodo,referencia_reembolso,motivo,usuario_id,solicitud) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',[$this->c,$this->s,$co,$mid,$disp?:null,$m['medicamento_id'],$m['lote_id'],$m['almacen_id'],$this->dec($n),$this->dec($patient),$this->dec($insurance),$cash['id_caja_sesion']??null,$patient?$method:null,$patient&&$refund!==''?$refund:null,$reason,$this->u,$request]);$id=(int)$this->db->lastInsertId();
  $this->exec("UPDATE medicamento_lotes SET stock=?,estado='ACTIVO' WHERE id_lote=? AND clinica_id=? AND almacen_id=?",[$this->dec($new),$m['lote_id'],$this->c,$m['almacen_id']]);
  $this->exec("INSERT INTO inventario_movimientos(clinica_id,sede_id,medicamento_id,lote_id,almacen_id,tipo,cantidad,costo_unitario,referencia_tipo,referencia_id,observacion,usuario_id) VALUES(?,?,?,?,?,'ENTRADA',?,?,'DEVOLUCION_VENTA_FARMACIA',?,?,?)",[$this->c,$this->s,$m['medicamento_id'],$m['lote_id'],$m['almacen_id'],$this->dec($n),$m['costo_unitario'],$co,'Devolución N.º '.$id.': '.$reason,$this->u]);
  $state=null;if($disp){$allReturned=true;foreach($ctx['moves'] as $moveId=>$move)if($move['sold']!==$move['returned']+($moveId===$mid?$n:0)){$allReturned=false;break;}$this->exec('UPDATE dispensaciones SET estado=? WHERE id_dispensacion=? AND clinica_id=? AND sede_id=?',[$allReturned?'ANULADA':'PARCIAL',$disp,$this->c,$this->s]);$state=$this->refreshRecipeState($rid,$recipe['estado']);}
  $this->exec("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,'DEVOLUCION','FARMACIA','COMPROBANTE',?,?,?)",[$this->c,$this->s,$this->u,$co,json_encode(['stock'=>$lot['stock']],JSON_THROW_ON_ERROR),json_encode(['devolucion'=>$id,'movimiento_salida'=>$mid,'cantidad'=>$this->dec($n),'stock'=>$this->dec($new),'motivo'=>$reason,'paciente'=>$this->dec($patient),'seguro'=>$this->dec($insurance),'referencia_reembolso'=>$refund,'estado_receta'=>$state],JSON_THROW_ON_ERROR)]);
  return $result+['id'=>$id,'estado'=>'REGISTRADA'];
 });}

 public function ticket(string $token,bool $adminHistory=false):?array{if(!preg_match('/^[a-f0-9]{32}$/D',$token))return null;$v=$this->one('SELECT v.*,CONCAT(co.serie,CHAR(45),co.numero) numero,co.fecha,co.total,c.nombre_comercial clinica,c.correo clinica_correo,c.direccion clinica_direccion,c.telefono clinica_telefono,s.correo sede_correo,s.direccion sede_direccion,s.telefono sede_telefono,f.nombre financiador FROM farmacia_ventas v JOIN comprobantes co ON co.id_comprobante=v.comprobante_id AND co.clinica_id=v.clinica_id JOIN clinicas c ON c.id_clinica=v.clinica_id LEFT JOIN sedes s ON s.id_sede=v.sede_id AND s.clinica_id=v.clinica_id JOIN financiadores f ON f.id_financiador=v.financiador_id AND f.clinica_id=v.clinica_id WHERE v.clinica_id=? AND v.sede_id=? AND v.solicitud=? AND co.estado=' . "'EMITIDO'" . ($adminHistory?'':' AND v.usuario_id=?'),$adminHistory?[$this->c,$this->s,$token]:[$this->c,$this->s,$token,$this->u]);if($v){$warehouses=$this->all("SELECT DISTINCT a.nombre FROM inventario_movimientos im JOIN almacenes a ON a.id_almacen=im.almacen_id AND a.clinica_id=im.clinica_id AND a.sede_id=im.sede_id WHERE im.clinica_id=? AND im.sede_id=? AND im.referencia_tipo='VENTA_FARMACIA' AND im.referencia_id=? AND im.tipo='SALIDA' ORDER BY a.nombre",[$this->c,$this->s,$v['comprobante_id']]);$v['farmacia_nombre']=implode(' / ',array_column($warehouses,'nombre')) ?: 'FARMACIA';$operator=$this->one('SELECT nombres,apellidos FROM usuarios WHERE id_usuario=?',[$v['usuario_id']]);$v['usuario_nombre']=trim(($operator['nombres']??'').' '.($operator['apellidos']??''));}if($v)$v['pago']=$this->one('SELECT metodo,numero_operacion,monto_recibido,vuelto FROM pagos WHERE comprobante_id=? AND clinica_id=?',[$v['comprobante_id'],$this->c]);if($v)$v['devoluciones']=$this->one('SELECT COALESCE(SUM(importe_paciente),0) paciente,COALESCE(SUM(importe_seguro),0) seguro,COUNT(*) operaciones FROM farmacia_devoluciones WHERE clinica_id=? AND sede_id=? AND comprobante_id=?',[$this->c,$this->s,$v['comprobante_id']]);if($v)$v['items']=$this->all('SELECT concepto,cantidad,precio_unitario,subtotal FROM comprobante_detalle WHERE comprobante_id=? AND clinica_id=?',[$v['comprobante_id'],$this->c]);return $v;}
}
