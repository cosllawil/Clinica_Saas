<?php
declare(strict_types=1);
final class FarmaciaDispensacionService {
 public function __construct(private FarmaciaPosService $db){}
 private function base():string{return " FROM dispensaciones d JOIN pacientes p ON p.id_paciente=d.paciente_id AND p.clinica_id=d.clinica_id LEFT JOIN recetas r ON r.id_receta=d.receta_id AND r.clinica_id=d.clinica_id AND r.sede_id=d.sede_id LEFT JOIN atenciones a ON a.id_atencion=r.atencion_id AND a.clinica_id=d.clinica_id AND a.sede_id=d.sede_id LEFT JOIN financiadores f ON f.id_financiador=a.financiador_id AND f.clinica_id=d.clinica_id LEFT JOIN empleados e ON e.id_empleado=d.atendido_por AND e.clinica_id=d.clinica_id WHERE d.clinica_id=? AND d.sede_id=?";}
 private function columns():string{return "d.id_dispensacion,d.receta_id,d.fecha,d.estado,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) paciente,p.numero_documento,p.historia_clinica,COALESCE(f.nombre,IF(a.id_atencion IS NOT NULL AND a.financiador_id IS NULL,'Particular (Sin Seguro)','Sin identificar')) financiador,COALESCE(NULLIF(CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno),''),'Sin registrar') responsable,(SELECT COALESCE(SUM(dd.cantidad),0) FROM farmacia_dispensacion_neta dd WHERE dd.clinica_id=d.clinica_id AND dd.dispensacion_id=d.id_dispensacion) cantidad";}
 public function filters(array $q):array{
  $date=(string)($q['fecha']??'');if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)||!checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4)))$date='';
  $state=(string)($q['estado']??'TODAS');if(!in_array($state,['TODAS','COMPLETA','PARCIAL','ANULADA'],true))$state='TODAS';
  return ['fecha'=>$date,'estado'=>$state,'financiador'=>max(0,(int)($q['financiador']??0)),'almacen'=>max(0,(int)($q['almacen']??0)),'search'=>mb_substr(trim((string)($q['search']??'')),0,100)];
 }
 public function listing(array $f,int $page,bool $statsOnly=false):array{
  $args=[$this->db->c,$this->db->s];$base=$this->base();
  $stats=$this->db->one("SELECT COUNT(*) hoy,COALESCE(SUM((SELECT COALESCE(SUM(dd.cantidad),0) FROM farmacia_dispensacion_neta dd WHERE dd.clinica_id=d.clinica_id AND dd.dispensacion_id=d.id_dispensacion)),0) unidades,COALESCE(SUM(f.tipo<>'PARTICULAR'),0) seguros,COALESCE(SUM(f.tipo='PARTICULAR' OR (a.id_atencion IS NOT NULL AND a.financiador_id IS NULL)),0) particulares".$base." AND d.estado<>'ANULADA' AND DATE(d.fecha)=CURRENT_DATE()",$args);
  if($f['fecha']!==''){$base.=' AND DATE(d.fecha)=?';$args[]=$f['fecha'];}if($f['estado']!=='TODAS'){$base.=' AND d.estado=?';$args[]=$f['estado'];}if($f['financiador']){$base.=' AND f.id_financiador=?';$args[]=$f['financiador'];}
  if($f['almacen']){$base.=' AND EXISTS(SELECT 1 FROM farmacia_dispensacion_neta dd JOIN medicamento_lotes l ON l.id_lote=dd.lote_id AND l.clinica_id=dd.clinica_id JOIN almacenes al ON al.id_almacen=l.almacen_id AND al.clinica_id=l.clinica_id AND al.sede_id=d.sede_id WHERE dd.dispensacion_id=d.id_dispensacion AND dd.clinica_id=d.clinica_id AND al.id_almacen=?)';$args[]=$f['almacen'];}
  if($f['search']!==''){$base.=" AND (LPAD(d.id_dispensacion,8,'0') LIKE ? OR LPAD(d.receta_id,8,'0') LIKE ? OR CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE ? OR p.numero_documento LIKE ? OR p.historia_clinica LIKE ?)";for($i=0;$i<5;$i++)$args[]='%'.$f['search'].'%';}
  if($statsOnly){$total=0;$pages=1;$page=1;$deliveries=[];}else{
  $total=(int)$this->db->one('SELECT COUNT(*) total'.$base,$args)['total'];$pages=max(1,(int)ceil($total/10));$page=min($page,$pages);
  $deliveries=$this->db->all('SELECT '.$this->columns().$base.' ORDER BY d.fecha DESC,d.id_dispensacion DESC LIMIT 10 OFFSET '.(($page-1)*10),$args);
  }
  $funders=$this->db->all('SELECT id_financiador id,nombre FROM financiadores WHERE clinica_id=? ORDER BY nombre',[$this->db->c]);
  $warehouses=$this->db->all("SELECT id_almacen id,nombre FROM almacenes WHERE clinica_id=? AND sede_id=? AND tipo='FARMACIA' ORDER BY nombre",[$this->db->c,$this->db->s]);return compact('deliveries','stats','total','page','pages','funders','warehouses');
 }
 public function detail(int $id):?array{
  $d=$this->db->one('SELECT '.$this->columns().$this->base().' AND d.id_dispensacion=?',[$this->db->c,$this->db->s,$id]);if(!$d)return null;
  $d['items']=$this->db->all("SELECT CONCAT_WS(' ',m.med_Nombre,m.med_Concen,m.med_Presen) medicamento,l.numero_lote,al.nombre almacen,dd.cantidad FROM farmacia_dispensacion_neta dd JOIN dispensaciones d ON d.id_dispensacion=dd.dispensacion_id AND d.clinica_id=dd.clinica_id LEFT JOIN medicamentos m ON m.id_medicamento=dd.medicamento_id AND m.clinica_id=dd.clinica_id LEFT JOIN medicamento_lotes l ON l.id_lote=dd.lote_id AND l.clinica_id=dd.clinica_id LEFT JOIN almacenes al ON al.id_almacen=l.almacen_id AND al.clinica_id=l.clinica_id AND al.sede_id=d.sede_id WHERE d.clinica_id=? AND d.sede_id=? AND d.id_dispensacion=? ORDER BY dd.id_detalle",[$this->db->c,$this->db->s,$id]);
  $d['institution']=$this->db->one('SELECT c.nombre_comercial,COALESCE(s.correo,c.correo) correo,COALESCE(s.direccion,c.direccion) direccion,COALESCE(s.telefono,c.telefono) telefono FROM clinicas c JOIN sedes s ON s.clinica_id=c.id_clinica WHERE c.id_clinica=? AND s.id_sede=?',[$this->db->c,$this->db->s]);return $d;
 }
}
