<?php
declare(strict_types=1);
final class CajaAdministracionService {
 public const TYPES=['FAR'=>'Farmacia','ADM'=>'Admisión','LAB'=>'Laboratorio','GEN'=>'General'];
 public function __construct(private PDO $db,private int $c,private int $s,private int $u,private string $type){if(!in_array($type,['FAR','GEN'],true))$this->fail('Tipo de caja no válido.');}
 private function all(string $sql,array $p=[]):array{$q=$this->db->prepare($sql);$q->execute($p);return $q->fetchAll(PDO::FETCH_ASSOC);}
 private function exec(string $sql,array $p=[]):void{$q=$this->db->prepare($sql);$q->execute($p);}
 private function fail(string $m):never{throw new DomainException($m);}
 public static function isAdmin(PDO $db,int $c,int $u):bool{
  $q=$db->prepare("SELECT 1 FROM usuarios u JOIN usuario_rol ur ON ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id JOIN roles r ON r.id_rol=ur.rol_id WHERE u.id_usuario=? AND u.clinica_id=? AND u.tipo_usuario<>'SUPERADMIN' AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND r.codigo='ADMIN_CLINICA' AND r.estado=1 LIMIT 1");$q->execute([$u,$c]);return (bool)$q->fetchColumn();
 }
 /** SQL interno: alias u corresponde a usuarios. La propiedad no sustituye al rol del módulo. */
 public const OWNER_ACCESS = "EXISTS(SELECT 1 FROM usuarios_clinicas uc WHERE uc.usuario_id=u.id_usuario AND uc.clinica_id=u.clinica_id AND uc.estado='ACTIVO' AND uc.es_propietario=1)";
 public const BRANCH_ACCESS = "(u.sede_id=s.id_sede OR EXISTS(SELECT 1 FROM usuario_sedes us WHERE us.usuario_id=u.id_usuario AND us.clinica_id=u.clinica_id AND us.sede_id=s.id_sede AND us.estado=1) OR ".self::OWNER_ACCESS.")";
 public static function hasSede(PDO $db,int $c,int $s,int $u):bool{
  $q=$db->prepare("SELECT 1 FROM usuarios u JOIN sedes s ON s.clinica_id=u.clinica_id AND s.id_sede=? AND s.estado=1 AND s.deleted_at IS NULL WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND u.tipo_usuario<>'SUPERADMIN' AND ".self::BRANCH_ACCESS." LIMIT 1");$q->execute([$s,$u,$c]);return (bool)$q->fetchColumn();
 }
 public function users():array{return array_values(array_filter($this->all("SELECT u.id_usuario id,CONCAT_WS(' ',u.nombres,u.apellidos) nombre,EXISTS(SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 LEFT JOIN rol_permiso rp ON rp.rol_id=r.id_rol LEFT JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id AND (r.codigo='ADMIN_CLINICA' OR p.codigo=?)) autorizado FROM usuarios u WHERE u.clinica_id=? AND u.tipo_usuario<>'SUPERADMIN' AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND (u.sede_id=? OR EXISTS(SELECT 1 FROM usuario_sedes us WHERE us.usuario_id=u.id_usuario AND us.clinica_id=u.clinica_id AND us.sede_id=? AND us.estado=1) OR ".self::OWNER_ACCESS.") ORDER BY nombre,u.id_usuario",[$this->type==='FAR'?'VER_CAJA_DE_FARMACIA':'VER_APERTURA_CIERRE',$this->c,$this->s,$this->s]),static fn(array $r):bool=>(int)$r['autorizado']===1));}
 public function listing(string $search,int $page):array{
  $where=' FROM cajas c WHERE c.clinica_id=? AND c.sede_id=? AND c.codigo LIKE ?';$p=[$this->c,$this->s,$this->type.'-%'];if($search!==''){$where.=' AND (c.codigo LIKE ? OR c.nombre LIKE ?)';$p[]='%'.$search.'%';$p[]='%'.$search.'%';}
  $total=(int)$this->all('SELECT COUNT(*) total'.$where,$p)[0]['total'];$pages=max(1,(int)ceil($total/10));$page=min(max(1,$page),$pages);
  $rows=$this->all("SELECT c.*, (SELECT COUNT(*) FROM caja_usuarios cu WHERE cu.caja_id=c.id_caja AND cu.clinica_id=c.clinica_id AND cu.sede_id=c.sede_id) usuarios, EXISTS(SELECT 1 FROM caja_sesiones cs WHERE cs.caja_id=c.id_caja AND cs.clinica_id=c.clinica_id AND cs.sede_id=c.sede_id AND cs.estado='ABIERTA') abierta".$where.' ORDER BY c.nombre,c.id_caja LIMIT 10 OFFSET '.(($page-1)*10),$p);
  foreach($rows as &$r){$r['tipo']=self::TYPES[substr($r['codigo'],0,3)]??'Otra';$r['asignados']=array_column($this->all('SELECT usuario_id FROM caja_usuarios WHERE clinica_id=? AND sede_id=? AND caja_id=? ORDER BY usuario_id',[$this->c,$this->s,$r['id_caja']]),'usuario_id');}unset($r);return compact('rows','total','page','pages');
 }
 private function audit(string $action,int $id,?array $old,array $new):void{$this->exec('INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,?,?,?,?,?,?)',[$this->c,$this->s,$this->u,$action,'CAJAS','cajas',$id,$old===null?null:json_encode($old,JSON_THROW_ON_ERROR),json_encode($new,JSON_THROW_ON_ERROR)]);}
 private function name(array $d):string{$n=mb_strtoupper(trim((string)($d['nombre']??'')),'UTF-8');if($n===''||mb_strlen($n)>100)$this->fail('Ingrese un nombre de caja válido.');return $n;}
 private function assign(int $id,array $d):array{
  $raw=$d['usuarios']??null;if(!is_array($raw)||count($raw)>1000)$this->fail('Seleccione usuarios válidos.');$allowed=[];foreach($this->users() as $r)$allowed[(string)$r['id']]=true;
  $ids=[];foreach($raw as $v){if(!is_scalar($v)||!isset($allowed[(string)$v]))$this->fail('Un usuario no está autorizado en esta sede o no tiene permiso de caja.');$ids[(string)$v]=(int)$v;}
  $this->exec('DELETE FROM caja_usuarios WHERE clinica_id=? AND sede_id=? AND caja_id=?',[$this->c,$this->s,$id]);foreach($ids as $uid)$this->exec('INSERT INTO caja_usuarios(clinica_id,sede_id,caja_id,usuario_id) VALUES(?,?,?,?)',[$this->c,$this->s,$id,$uid]);return array_values($ids);
 }
 public function write(string $action,array $d):array{
  $this->db->beginTransaction();try{
   if($action==='create'){$name=$this->name($d);$type=(string)($d['tipo']??'');if($type!==$this->type)$this->fail('Tipo de caja no autorizado en este módulo.');$this->exec('INSERT INTO cajas(clinica_id,sede_id,codigo,nombre,estado) VALUES(?,?,?,?,1)',[$this->c,$this->s,$type.'-'.bin2hex(random_bytes(6)),$name]);$id=(int)$this->db->lastInsertId();$ids=$this->assign($id,$d);$this->audit('CREAR_CAJA',$id,null,['nombre'=>$name,'tipo'=>$type,'usuarios'=>$ids]);}
   else{$id=(int)($d['id']??0);$row=$this->all('SELECT * FROM cajas WHERE id_caja=? AND clinica_id=? AND sede_id=? AND codigo LIKE ? FOR UPDATE',[$id,$this->c,$this->s,$this->type.'-%'])[0]??null;if(!$row)$this->fail('Caja no encontrada.');
    if($this->all("SELECT id_caja_sesion FROM caja_sesiones WHERE caja_id=? AND clinica_id=? AND sede_id=? AND estado='ABIERTA' FOR UPDATE",[$id,$this->c,$this->s]))$this->fail('Cierre la sesión abierta antes de modificar esta caja.');
    if($action==='edit'){$name=$this->name($d);$this->exec('UPDATE cajas SET nombre=? WHERE id_caja=? AND clinica_id=? AND sede_id=?',[$name,$id,$this->c,$this->s]);$this->audit('EDITAR_CAJA',$id,['nombre'=>$row['nombre']],['nombre'=>$name]);}
    elseif($action==='assign'){$old=array_column($this->all('SELECT usuario_id FROM caja_usuarios WHERE caja_id=? AND clinica_id=? AND sede_id=?',[$id,$this->c,$this->s]),'usuario_id');$ids=$this->assign($id,$d);$this->audit('ASIGNAR_CAJA',$id,['usuarios'=>$old],['usuarios'=>$ids]);}
    elseif($action==='toggle'){$state=(int)$row['estado']===1?0:1;$this->exec('UPDATE cajas SET estado=? WHERE id_caja=? AND clinica_id=? AND sede_id=?',[$state,$id,$this->c,$this->s]);$this->audit('ESTADO_CAJA',$id,['estado'=>(int)$row['estado']],['estado'=>$state]);}else $this->fail('Acción no válida.');}
   $this->db->commit();return ['id'=>$id];
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
 }
}
