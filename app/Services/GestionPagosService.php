<?php
declare(strict_types=1);
require_once __DIR__.'/CajaCargosService.php';
require_once __DIR__.'/CajaAdministracionService.php';
final class GestionPagosService {
    public function __construct(private PDO $db, private int $c, private int $s, private int $u) {}
    private function query(string $sql,array $args): PDOStatement { $q=$this->db->prepare($sql);$q->execute($args);return $q; }
    public static function allowed(PDO $db,int $c,int $s,int $u): bool {
        if(!$c||!$s||!$u||!CajaAdministracionService::hasSede($db,$c,$s,$u))return false;
        if(CajaAdministracionService::isAdmin($db,$c,$u))return true;
        $q=$db->prepare("SELECT 1 FROM usuario_rol ur JOIN usuarios u ON u.id_usuario=ur.usuario_id AND u.clinica_id=ur.clinica_id AND u.tipo_usuario<>'SUPERADMIN' JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.clinica_id=? AND ur.usuario_id=? AND p.codigo='VER_PAGOS' LIMIT 1");$q->execute([$c,$u]);return (bool)$q->fetchColumn();
    }
    public function filters(array $in): array {
        $date=static function($v,$fallback){if(!is_string($v)||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$v))return $fallback;$d=DateTimeImmutable::createFromFormat('!Y-m-d',$v);return $d&&$d->format('Y-m-d')===$v?$v:$fallback;};
        $from=$date($in['desde']??null,'');$to=$date($in['hasta']??null,'');if($from!==''&&$to!==''&&$to<$from)throw new DomainException('La fecha inicial no puede ser posterior a la fecha final.');
        $enum=static fn($v,$allowed)=>is_string($v)&&in_array($v,$allowed,true)?$v:'';
        return ['desde'=>$from,'hasta'=>$to,'origen'=>$enum($in['origen']??null,['GEN','FAR']),'metodo'=>$enum($in['metodo']??null,['EFECTIVO','TARJETA','YAPE','PLIN','TRANSFERENCIA','OTRO']),'estado'=>$enum($in['estado']??null,['EMITIDO','ANULADO']),'cajero'=>max(0,(int)($in['cajero']??0)),'q'=>mb_substr(trim(is_string($in['q']??null)?$in['q']:''),0,100)];
    }
    private function source(): string {return " FROM comprobantes co JOIN (SELECT clinica_id,comprobante_id,SUM(monto) monto,MIN(fecha) fecha,GROUP_CONCAT(DISTINCT metodo ORDER BY metodo SEPARATOR ' / ') metodo FROM pagos WHERE clinica_id=? GROUP BY clinica_id,comprobante_id) pg ON pg.clinica_id=co.clinica_id AND pg.comprobante_id=co.id_comprobante LEFT JOIN farmacia_ventas fv ON fv.comprobante_id=co.id_comprobante AND fv.clinica_id=co.clinica_id AND fv.sede_id=co.sede_id LEFT JOIN pacientes p ON p.id_paciente=co.paciente_id AND p.clinica_id=co.clinica_id LEFT JOIN atenciones a ON a.id_atencion=co.atencion_id AND a.clinica_id=co.clinica_id AND a.sede_id=co.sede_id LEFT JOIN caja_sesiones cs ON cs.id_caja_sesion=co.caja_sesion_id AND cs.clinica_id=co.clinica_id AND cs.sede_id=co.sede_id LEFT JOIN usuarios u ON u.id_usuario=COALESCE(fv.usuario_id,cs.usuario_id) AND u.clinica_id=co.clinica_id LEFT JOIN (SELECT clinica_id,sede_id,comprobante_id,SUM(importe_paciente) monto,COUNT(*) operaciones FROM farmacia_devoluciones WHERE clinica_id=? AND sede_id=? GROUP BY clinica_id,sede_id,comprobante_id) ret ON ret.clinica_id=co.clinica_id AND ret.sede_id=co.sede_id AND ret.comprobante_id=co.id_comprobante WHERE co.clinica_id=? AND co.sede_id=? AND co.serie REGEXP '^(GEN|FAR)([0-9]{3,7})?$' AND co.tipo_comprobante='RECIBO' AND co.moneda='PEN'";}
    private function args():array{return [$this->c,$this->c,$this->s,$this->c,$this->s];}
    private function fields():string{return "co.id_comprobante id,LEFT(co.serie,3) origen,co.serie,co.numero,co.estado,pg.fecha,pg.metodo,pg.monto,CASE WHEN LEFT(co.serie,3)='GEN' AND co.estado='ANULADO' THEN pg.monto ELSE COALESCE(ret.monto,0) END devuelto,COALESCE(ret.operaciones,0) devoluciones,COALESCE(NULLIF(fv.cliente,''),NULLIF(CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno),''),'—') paciente,COALESCE(p.numero_documento,'') documento,COALESCE(a.numero_atencion,'') cuenta,COALESCE(CONCAT_WS(' ',u.nombres,u.apellidos),'') cajero,fv.solicitud token";}
    public function listing(array $f,int $page,bool $export=false):array {
        $sql=$this->source();$args=$this->args();if($f['desde']!==''){$sql.=' AND pg.fecha>=?';$args[]=$f['desde'];}if($f['hasta']!==''){$sql.=' AND pg.fecha<DATE_ADD(?,INTERVAL 1 DAY)';$args[]=$f['hasta'];}
        foreach(['origen'=>'LEFT(co.serie,3)','estado'=>'co.estado','cajero'=>'COALESCE(fv.usuario_id,cs.usuario_id)'] as $key=>$col){if($f[$key]){$sql.=" AND $col=?";$args[]=$f[$key];}}
        if($f['metodo']!==''){$sql.=' AND EXISTS(SELECT 1 FROM pagos pp WHERE pp.clinica_id=co.clinica_id AND pp.comprobante_id=co.id_comprobante AND pp.metodo=?)';$args[]=$f['metodo'];}
        if($f['q']!==''){$sql.=" AND (CONCAT(co.serie,'-',co.numero) LIKE ? OR fv.cliente LIKE ? OR CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE ? OR p.numero_documento LIKE ? OR a.numero_atencion LIKE ? OR EXISTS(SELECT 1 FROM pagos pp WHERE pp.clinica_id=co.clinica_id AND pp.comprobante_id=co.id_comprobante AND pp.numero_operacion LIKE ?))";for($i=0;$i<6;$i++)$args[]='%'.$f['q'].'%';}
        $stats=$this->query("SELECT COUNT(*) total,COALESCE(SUM(co.estado='EMITIDO'),0) pagados,COALESCE(SUM(co.estado='ANULADO'),0) anulados,COALESCE(SUM(CASE WHEN co.estado='EMITIDO' THEN pg.monto-COALESCE(ret.monto,0) ELSE 0 END),0) neto,COALESCE(SUM(CASE WHEN LEFT(co.serie,3)='GEN' AND co.estado='ANULADO' THEN pg.monto WHEN co.estado='EMITIDO' THEN COALESCE(ret.monto,0) ELSE 0 END),0) devoluciones".$sql,$args)->fetch(PDO::FETCH_ASSOC);
        $pages=max(1,(int)ceil((int)$stats['total']/10));$page=min(max(1,$page),$pages);$offset=($page-1)*10;
        $rows=$this->query('SELECT '.$this->fields().$sql.' ORDER BY pg.fecha DESC,co.id_comprobante DESC'.($export?' LIMIT 50001':" LIMIT 10 OFFSET $offset"),$args)->fetchAll(PDO::FETCH_ASSOC);
        if($export&&count($rows)>50000)throw new DomainException('Reduzca el intervalo de fechas para exportar hasta 50 000 registros.');
        return compact('stats','rows','page','pages');
    }
    public function cashiers():array{return $this->query("SELECT DISTINCT u.id_usuario id,CONCAT_WS(' ',u.nombres,u.apellidos) nombre".$this->source().' AND u.id_usuario IS NOT NULL ORDER BY nombre',$this->args())->fetchAll(PDO::FETCH_ASSOC);}
    public function record(int $id):?array {$r=$this->query('SELECT '.$this->fields().$this->source().' AND co.id_comprobante=?',array_merge($this->args(),[$id]))->fetch(PDO::FETCH_ASSOC);return $r?:null;}
    public function detail(int $id):?array {if(!$r=$this->record($id))return null;$r['items']=$this->query('SELECT concepto,cantidad,precio_unitario,subtotal FROM comprobante_detalle WHERE clinica_id=? AND comprobante_id=?',[$this->c,$id])->fetchAll(PDO::FETCH_ASSOC);$r['pagos']=$this->query('SELECT metodo,monto,numero_operacion,fecha,monto_recibido,vuelto FROM pagos WHERE clinica_id=? AND comprobante_id=? ORDER BY id_pago',[$this->c,$id])->fetchAll(PDO::FETCH_ASSOC);unset($r['token']);return $r;}
    public function anularCaja(int $id,array $data,bool $preview):array {
        return (new CajaCargosService($this->db,$this->c,$this->s,$this->u))->anularPago($id,$data,$preview);
    }
    public function ticket(int $id,string $format):?array {
        $r=$this->record($id);if(!$r||$r['estado']!=='EMITIDO')return null;
        $v=$r['origen']==='GEN'?(new CajaCargosService($this->db,$this->c,$this->s,$this->u))->ticket($r['serie'].'-'.$r['numero'],true):(new FarmaciaPosService($this->db,$this->c,$this->s,$this->u))->ticket((string)$r['token'],true);
        if(!$v)return null;
        $this->query("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,new_values) VALUES(?,?,?,'REIMPRESION_SOLICITADA','CAJA_GENERAL','COMPROBANTE',?,?)",[$this->c,$this->s,$this->u,$id,json_encode(['formato'=>$format],JSON_THROW_ON_ERROR)]);return ['venta'=>$v,'ticketCaja'=>$r['origen']==='GEN'];
    }
}
