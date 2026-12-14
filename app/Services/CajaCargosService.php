<?php
declare(strict_types=1);
require_once __DIR__.'/TarifarioService.php';
require_once __DIR__.'/ReciboCorrelativoService.php';
require_once __DIR__.'/CitaEstadoService.php';
require_once __DIR__.'/FarmaciaPosService.php';
require_once __DIR__.'/CajaAdministracionService.php';
require_once __DIR__.'/AfectacionFiscal.php';
require_once __DIR__.'/VinculacionFiscalService.php';
require_once __DIR__.'/ReceptorFiscalService.php';
final class CajaCargosService {
    private FarmaciaPosService $sql;
    public function __construct(private PDO $db, private int $c, private int $s, private int $u) {
        $this->sql=new FarmaciaPosService($db,$c,$s,$u,true);
    }
    private function fiscalEnabled(): bool {
        return (new FacturacionTenantService($this->db,$this->c,$this->s,$this->u))->integrationEnabled();
    }
    private function exec(string $q,array $p):void {$this->db->prepare($q)->execute($p);}
    private function tx(callable $fn):mixed {
        $this->db->beginTransaction();
        try {$r=$fn();$this->db->commit();return $r;}catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    private function cita(int $id):array {
        $r=$this->sql->one("SELECT c.*,pm.especialidad_id,pm.servicio_id,s.tipo modalidad,s.nombre servicio,e.nombre especialidad,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) paciente FROM citas c JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=c.clinica_id AND pm.sede_id=c.sede_id JOIN servicios s ON s.id_servicio=pm.servicio_id AND s.clinica_id=c.clinica_id AND s.sede_id=c.sede_id JOIN especialidades e ON e.id_especialidad=pm.especialidad_id AND e.clinica_id=c.clinica_id JOIN pacientes p ON p.id_paciente=c.paciente_id AND p.clinica_id=c.clinica_id WHERE c.clinica_id=? AND c.sede_id=? AND c.id_cita=? FOR UPDATE",[$this->c,$this->s,$id]);
        if(!$r)throw new DomainException('Cita no disponible en esta sede.');return $r;
    }
    // Se llama dentro de la misma transacción que registra la cita.
    public function generarCita(int $id):void {
        if(!$this->db->inTransaction())throw new LogicException('Transacción requerida.');
        $c=$this->cita($id);
        if($c['modalidad']!=='CONSULTA_EXTERNA')return;
        if($this->sql->one('SELECT id_cargo FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND cita_id=? AND origen=\'CITA\'',[$this->c,$this->s,$id]))return;
        $f=$c['financiador_id']?$this->sql->one('SELECT id_financiador,tipo FROM financiadores WHERE clinica_id=? AND id_financiador=? AND estado=1',[$this->c,$c['financiador_id']]):null;
        if(!$f)throw new DomainException('Seleccione un financiador válido para la cita.');
        $fin=(int)$f['id_financiador'];$ts=new TarifarioService($this->db,$this->c,$this->s);
        $t=$ts->resolver('consulta',(int)$c['especialidad_id'],$fin,$c['fecha_cita'],$c['modalidad']);
        if(!$t)$t=$ts->resolver('atencion',(int)$c['servicio_id'],$fin,$c['fecha_cita'],$c['modalidad']);
        if(!$t)throw new DomainException('No existe una tarifa vigente para esta consulta. Configure el Tarifario General antes de registrar la cita.');
        // No inferir cobertura de una tarifa general para un particular.
        if($f['tipo']==='PARTICULAR' && (float)$t['financiador']!==0.0)throw new DomainException('La tarifa particular tiene una cobertura inválida.');
        $this->exec("INSERT INTO cargos_atencion(clinica_id,sede_id,paciente_id,cita_id,origen,origen_id,tarifa_id,financiador_id,concepto,precio_unitario,importe_paciente,importe_financiador,estado,codigo_sunat) VALUES(?,?,?,?,'CITA',?,?,?,?,?,?,?,?,?)",[$this->c,$this->s,$c['paciente_id'],$id,$id,$t['id_tarifa'],$fin,'Consulta Externa - '.$c['especialidad'],$t['precio'],$t['paciente'],$t['financiador'],(float)$t['paciente']===0.0?'SIN_COBRO':'PENDIENTE',$t['codigo_sunat']?:null]);
        (new CitaEstadoService($this->db))->sincronizar($id,$this->c,$this->s);
    }
    public function cambiarEstadoCita(string $uuid,string $estado):void {
        if(!$this->db->inTransaction())throw new LogicException('Transacción requerida.');
        $c=$this->sql->one('SELECT id_cita FROM citas WHERE clinica_id=? AND sede_id=? AND uuid=? FOR UPDATE',[$this->c,$this->s,$uuid]);
        if(!$c)return;
        if($estado==='CONFIRMADA' && !(new CitaEstadoService($this->db))->evaluar($c,$this->c,$this->s,true)['habilitada'])throw new DomainException('La cita requiere validar el seguro o confirmar el pago en Caja POS.');
        $g=$this->sql->one("SELECT id_cargo,estado FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND cita_id=? AND origen='CITA' FOR UPDATE",[$this->c,$this->s,$c['id_cita']]);
        $anular=in_array($estado,['CANCELADA','NO_ASISTIO','REPROGRAMADA'],true);
        if($anular && ($g['estado']??null)==='PAGADO') throw new DomainException('La cita tiene un pago registrado. Requiere conciliación y devolución antes de anularla.');
        if(!$anular && ($g['estado']??null)==='ANULADO') throw new DomainException('El cargo de esta cita está anulado. Registre una nueva cita.');
        // Cancellation must never leave an open attention after the administrative action.
        if($anular){
            $rows=$this->sql->all("SELECT id_atencion,estado FROM atenciones WHERE clinica_id=? AND sede_id=? AND cita_id=? AND tipo_atencion='CONSULTA_EXTERNA' AND estado<>'CANCELADA' FOR UPDATE",[$this->c,$this->s,$c['id_cita']]);
            foreach($rows as $attention){
                if($attention['estado']!=='ABIERTA') throw new DomainException('La consulta ya se inició o finalizó. No puede anularse desde Citas.');
                $this->exec("UPDATE atenciones SET estado='CANCELADA' WHERE id_atencion=? AND clinica_id=? AND sede_id=? AND estado='ABIERTA'",[$attention['id_atencion'],$this->c,$this->s]);
                $this->exec("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,'CANCELAR_ATENCION','CITAS','ATENCION',?,?,?)",[$this->c,$this->s,$this->u,$attention['id_atencion'],json_encode(['estado'=>'ABIERTA']),json_encode(['estado'=>'CANCELADA','cita_estado'=>$estado])]);
            }
            if($g) $this->exec("UPDATE cargos_atencion SET estado='ANULADO' WHERE id_cargo=? AND clinica_id=? AND sede_id=?",[$g['id_cargo'],$this->c,$this->s]);
        }
    }
    public function estadoCaja():array {return $this->sql->run('status',[]);}
    public function financiadores():array {return $this->sql->all('SELECT id_financiador,nombre,tipo FROM financiadores WHERE clinica_id=? AND estado=1 ORDER BY nombre',[$this->c]);}
    private function validarParticular(int $financiador):void {
        $rows=array_values(array_filter($this->financiadores(),static fn($f)=>$f['tipo']==='PARTICULAR'));
        if(count($rows)!==1 || (int)$rows[0]['id_financiador']!==$financiador)throw new DomainException('Configure un único financiador Particular activo para realizar cobros directos.');
    }
    public function documentos():array {return $this->sql->all('SELECT nombre FROM tipo_documento ORDER BY id_tipo_documento');}
    public function paciente(string $tipo,string $documento):array {
        return $this->sql->pacienteRegistrado($tipo,$documento);
    }
    public function prestaciones(int $paciente,int $financiador):array {
        return $this->sql->all("SELECT c.codigo_cita,g.concepto,g.importe_paciente,g.codigo_sunat FROM cargos_atencion g JOIN citas c ON c.id_cita=g.cita_id AND c.clinica_id=g.clinica_id AND c.sede_id=g.sede_id AND c.paciente_id=g.paciente_id JOIN pacientes p ON p.id_paciente=g.paciente_id AND p.clinica_id=g.clinica_id WHERE g.clinica_id=? AND g.sede_id=? AND g.paciente_id=? AND g.financiador_id=? AND g.origen='CITA' AND g.estado='PENDIENTE' AND g.importe_paciente>0 AND p.estado=1 AND p.deleted_at IS NULL AND c.estado IN ('RESERVADA','CONFIRMADA','ATENDIDA') ORDER BY c.fecha_cita,c.id_cita",[$this->c,$this->s,$paciente,$financiador]);
    }
    private function pacienteValido(int $id, bool $lock=false):void {
        if(!$this->sql->one("SELECT id_paciente FROM pacientes WHERE id_paciente=? AND clinica_id=? AND sede_id=? AND estado=1 AND deleted_at IS NULL AND TRIM(COALESCE(historia_clinica,''))<>''".($lock?' FOR UPDATE':''),[$id,$this->c,$this->s]))throw new DomainException('El paciente no cuenta con historia clínica activa en esta sede.');
    }
    public function catalogoCobro(int $paciente,int $financiador,string $term=''):array {
        $this->pacienteValido($paciente);
        $this->validarParticular($financiador);
        $f=$this->sql->one('SELECT tipo FROM financiadores WHERE id_financiador=? AND clinica_id=? AND estado=1',[$financiador,$this->c]);
        if(!$f)throw new DomainException('Seleccione un financiador activo.');
        $ts=new TarifarioService($this->db,$this->c,$this->s);
        $out=[];$fecha=date('Y-m-d');$fiscalEnabled=$this->fiscalEnabled();
        foreach(TarifarioService::TIPOS as $tipo=>$col){
            $catalogo=array_column($ts->catalogo($tipo),null,'id');
            $rows=$this->sql->all("SELECT DISTINCT $col item,modalidad_atencion FROM tarifas_procedimiento WHERE clinica_id=? AND (sede_id=? OR sede_id IS NULL) AND (financiador_id=? OR financiador_id IS NULL) AND $col IS NOT NULL AND estado=1 AND vigencia_desde<=? AND (vigencia_hasta IS NULL OR vigencia_hasta>=?)",[$this->c,$this->s,$financiador,$fecha,$fecha]);
            foreach($rows as $row){
                $item=$catalogo[$row['item']]??null;if(!$item)continue;
                $t=$ts->resolver($tipo,(int)$row['item'],$financiador,$fecha,$row['modalidad_atencion']);if(!$t||($f['tipo']==='PARTICULAR'&&(float)$t['financiador']!==0.0))continue;
                $concepto=$item['nombre'].($row['modalidad_atencion']?' · '.str_replace('_',' ',$row['modalidad_atencion']):'');
                if($term!==''&&stripos($concepto.' '.$item['codigo'],$term)===false)continue;
                // Evitar vender directamente un concepto ya pendiente en la cuenta.
                if($this->sql->one("SELECT id_cargo FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND paciente_id=? AND tarifa_id=? AND estado='PENDIENTE' LIMIT 1",[$this->c,$this->s,$paciente,$t['id_tarifa']]))continue;
                $out[(int)$t['id_tarifa']]=['id'=>(int)$t['id_tarifa'],'concepto'=>$concepto,'codigo'=>$item['codigo'],'codigo_sunat'=>$t['codigo_sunat']?:null,'precio_unitario'=>$t['precio'],'importe_paciente'=>$t['paciente'],'importe_financiador'=>$t['financiador'],'estado'=>'PENDIENTE','cantidad'=>1];
                if($fiscalEnabled){$tax=AfectacionFiscal::tarifa($this->db,$this->c,$this->s,(int)$t['id_tarifa']);$out[(int)$t['id_tarifa']]['afectacion_igv']=$tax;$out[(int)$t['id_tarifa']]['afectacion_label']=AfectacionFiscal::label($tax);}
            }
        }return array_values($out);
    }
    public function cobrarDirecto(int $paciente,int $financiador,array $lineas,string $metodo,string $referencia,string $clave,string $recibido,mixed $receptor=null):array {
        $this->validarPago($metodo,$referencia);
        if(!preg_match('/^[a-f0-9]{32}$/D',$clave)||!$lineas||count($lineas)>50)throw new DomainException('Detalle de cobro inválido.');
        return $this->tx(function()use($paciente,$financiador,$lineas,$metodo,$referencia,$clave,$recibido,$receptor){
            (new VinculacionFiscalService($this->db,$this->c,$this->s,$this->u))->lockConfiguration();
            $this->pacienteValido($paciente,true);
            if($this->sql->one("SELECT id_cargo FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND paciente_id=? AND origen='DIRECTO' AND clave_unidad=? LIMIT 1",[$this->c,$this->s,$paciente,$clave]))throw new DomainException('Este cobro ya fue procesado. Consulte los comprobantes antes de repetirlo.');
            $catalogo=array_column($this->catalogoCobro($paciente,$financiador),null,'id');$cargos=[];$seen=[];
            foreach($lineas as $l){
                if(!is_array($l)||!isset($l['id'],$l['precio_unitario'],$l['importe_paciente'],$l['importe_financiador'])||!ctype_digit((string)$l['id']))throw new DomainException('Prestación inválida.');
                $id=(int)$l['id'];$t=$catalogo[$id]??null;if(!$t||isset($seen[$id]))throw new DomainException('La tarifa ya no está disponible o está duplicada. Actualice el detalle.');$seen[$id]=true;
                foreach(['precio_unitario','importe_paciente','importe_financiador'] as $k)if(!is_numeric($l[$k])||round((float)$l[$k],2)!==round((float)$t[$k],2))throw new DomainException('La tarifa cambió. Vuelva a seleccionar la prestación.');
                $this->exec("INSERT INTO cargos_atencion(clinica_id,sede_id,paciente_id,origen,origen_id,clave_unidad,tarifa_id,financiador_id,concepto,precio_unitario,importe_paciente,importe_financiador,estado,codigo_sunat) VALUES(?,?,?,'DIRECTO',?,?,?,?,?,?,?,?,'PENDIENTE',?)",[$this->c,$this->s,$paciente,$id,$clave,$id,$financiador,$t['concepto'],$t['precio_unitario'],$t['importe_paciente'],$t['importe_financiador'],$t['codigo_sunat']]);
                $cargos[]=$t+['id_cargo'=>(int)$this->db->lastInsertId(),'tarifa_id'=>$id];
            }
            return $this->registrarPago($paciente,null,$cargos,$metodo,$referencia,$recibido,$receptor);
        });
    }
    public function buscar(string $codigo):array {
        if($codigo===''||strlen($codigo)>30)throw new DomainException('Ingrese un código de cita válido.');
        $rows=$this->sql->all("SELECT c.id_cita,c.codigo_cita,c.estado,c.paciente_id,c.financiador_id,p.tipo_documento,p.numero_documento,p.nombres,p.apellido_paterno,p.apellido_materno,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) paciente,f.nombre financiador,f.tipo financiador_tipo FROM citas c JOIN pacientes p ON p.id_paciente=c.paciente_id AND p.clinica_id=c.clinica_id LEFT JOIN financiadores f ON f.id_financiador=c.financiador_id AND f.clinica_id=c.clinica_id WHERE c.clinica_id=? AND c.sede_id=? AND c.codigo_cita=? LIMIT 2",[$this->c,$this->s,$codigo]);
        if(count($rows)!==1)throw new DomainException('Código de cita no encontrado o ambiguo en esta sede.');
        $c=$rows[0];$items=$this->sql->all("SELECT concepto,precio_unitario,importe_paciente,importe_financiador,estado,codigo_sunat,tarifa_id FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND cita_id=? AND origen='CITA'",[$this->c,$this->s,$c['id_cita']]);
        $fiscalEnabled=$this->fiscalEnabled();
        foreach($items as &$item){
            if($item['estado']==='PENDIENTE' && !$item['codigo_sunat'])$item['codigo_sunat']=(new TarifarioService($this->db,$this->c,$this->s))->codigoSunatTarifa((int)$item['tarifa_id']);
            if($fiscalEnabled){
                $tax=$item['estado']==='PENDIENTE'?AfectacionFiscal::tarifa($this->db,$this->c,$this->s,(int)$item['tarifa_id']):null;
                $item['afectacion_label']=$item['estado']==='PENDIENTE'?AfectacionFiscal::label($tax):'—';
            }
            unset($item['tarifa_id']);
        }unset($item);
        if(!$items)throw new DomainException('La cita no tiene un cargo registrado. Las citas anteriores a la migración requieren conciliación antes de cobrar.');
        $c['items']=$items;$c['pagable']=in_array($c['estado'],['RESERVADA','CONFIRMADA','ATENDIDA'],true)&&$items[0]['estado']==='PENDIENTE';
        unset($c['id_cita']);return $c;
    }
    public function cobrar(string $codigo,string $metodo,string $referencia,string $recibido,mixed $receptor=null):array {
        $this->validarPago($metodo,$referencia);
        return $this->tx(function()use($codigo,$metodo,$referencia,$recibido,$receptor){
            (new VinculacionFiscalService($this->db,$this->c,$this->s,$this->u))->lockConfiguration();
            $rows=$this->sql->all('SELECT id_cita FROM citas WHERE clinica_id=? AND sede_id=? AND codigo_cita=? LIMIT 2',[$this->c,$this->s,$codigo]);
            if(count($rows)!==1)throw new DomainException('Cita no disponible.');$c=$this->cita((int)$rows[0]['id_cita']);
            if(!in_array($c['estado'],['RESERVADA','CONFIRMADA','ATENDIDA'],true))throw new DomainException('La cita no admite cobros.');
            $g=$this->sql->one("SELECT * FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND cita_id=? AND origen='CITA' FOR UPDATE",[$this->c,$this->s,$c['id_cita']]);
            if(!$g||$g['estado']!=='PENDIENTE'||(float)$g['importe_paciente']<=0)throw new DomainException('No existe un saldo pendiente de cobro.');
            $a=$this->sql->one('SELECT id_atencion FROM atenciones WHERE clinica_id=? AND sede_id=? AND cita_id=? AND paciente_id=? AND estado<>\'CANCELADA\' ORDER BY id_atencion LIMIT 1',[$this->c,$this->s,$c['id_cita'],$c['paciente_id']]);
            $resultado=$this->registrarPago((int)$c['paciente_id'],$a['id_atencion']??null,[$g],$metodo,$referencia,$recibido,$receptor);
            (new CitaEstadoService($this->db))->sincronizar((int)$c['id_cita'],$this->c,$this->s);
            return $resultado;
        });
    }
    public function ticket(string $token,bool $history=false):?array {
        if(preg_match('/^[A-F0-9]{16}$/D',$token))$token='GEN-'.$token;
        if(!preg_match('/^(?:GEN-[A-F0-9]{16}|GEN[0-9]{3,7}-[0-9]{8})$/D',$token))return null;
        $v=$this->sql->one("SELECT co.id_comprobante,co.serie,co.numero,co.fecha,co.total importe_paciente,cl.nombre_comercial clinica,cl.correo clinica_correo,cl.direccion clinica_direccion,cl.telefono clinica_telefono,s.correo sede_correo,s.direccion sede_direccion,s.telefono sede_telefono,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) cliente,CONCAT_WS(' ',u.nombres,u.apellidos) usuario_nombre,ca.nombre caja_nombre FROM comprobantes co JOIN caja_sesiones cs ON cs.id_caja_sesion=co.caja_sesion_id AND cs.clinica_id=co.clinica_id AND cs.sede_id=co.sede_id JOIN cajas ca ON ca.id_caja=cs.caja_id AND ca.clinica_id=co.clinica_id AND ca.sede_id=co.sede_id JOIN usuarios u ON u.id_usuario=cs.usuario_id AND u.clinica_id=co.clinica_id JOIN pacientes p ON p.id_paciente=co.paciente_id AND p.clinica_id=co.clinica_id JOIN clinicas cl ON cl.id_clinica=co.clinica_id JOIN sedes s ON s.id_sede=co.sede_id AND s.clinica_id=co.clinica_id WHERE co.clinica_id=? AND co.sede_id=? AND co.serie REGEXP '^GEN([0-9]{3,7})?$' AND co.tipo_comprobante='RECIBO' AND co.estado='EMITIDO' AND CONCAT(co.serie,'-',co.numero)=? AND ca.codigo LIKE 'GEN-%'".($history?'':' AND cs.usuario_id=?'),$history?[$this->c,$this->s,$token]:[$this->c,$this->s,$token,$this->u]);
        if(!$v)return null;
        $args=[$this->c,$this->s,$v['id_comprobante']];
        $g=$this->sql->all("SELECT g.concepto,1 cantidad,g.precio_unitario subtotal,g.importe_paciente,g.importe_financiador,f.nombre financiador,c.codigo_cita FROM cargos_atencion g JOIN financiadores f ON f.id_financiador=g.financiador_id AND f.clinica_id=g.clinica_id LEFT JOIN citas c ON c.id_cita=g.cita_id AND c.clinica_id=g.clinica_id AND c.sede_id=g.sede_id WHERE g.clinica_id=? AND g.sede_id=? AND g.comprobante_id=? AND g.estado IN ('PAGADO','SIN_COBRO') ORDER BY g.id_cargo",$args);
        $v['pago']=$this->sql->one('SELECT metodo,monto,numero_operacion,monto_recibido,vuelto FROM pagos WHERE clinica_id=? AND comprobante_id=?',[$this->c,$v['id_comprobante']]);
        if(!$g||!$v['pago']||round(array_sum(array_column($g,'importe_paciente')),2)!==round((float)$v['importe_paciente'],2)||round((float)$v['pago']['monto'],2)!==round((float)$v['importe_paciente'],2))return null;
        $v['items']=$g;$v['total']=array_sum(array_column($g,'subtotal'));$v['importe_seguro']=array_sum(array_column($g,'importe_financiador'));$v['financiador']=implode(' / ',array_unique(array_column($g,'financiador')));$v['codigo_cita']=$g[0]['codigo_cita']??null;$v['receta_id']=null;$v['numero']=$v['serie'].'-'.$v['numero'];return $v;
    }
    // Anulación íntegra dentro de la apertura original; el resumen existente excluye recibos anulados.
    public function anularPago(int $id,array $d,bool $preview=false):array {
        if(!CajaAdministracionService::isAdmin($this->db,$this->c,$this->u)||!CajaAdministracionService::hasSede($this->db,$this->c,$this->s,$this->u))throw new DomainException('No tiene permiso para anular pagos.');
        return $this->tx(function()use($id,$d,$preview){
            $args=[$this->c,$this->s,$id];
            $co=$this->sql->one("SELECT * FROM comprobantes WHERE clinica_id=? AND sede_id=? AND id_comprobante=? AND serie REGEXP '^GEN([0-9]{3,7})?$' AND tipo_comprobante='RECIBO' AND moneda='PEN' FOR UPDATE",$args);
            if(!$co||$co['estado']!=='EMITIDO')throw new DomainException('El recibo no existe o ya fue anulado.');
            if($co['atencion_id'])throw new DomainException('El pago está vinculado a una atención. Requiere devolución autorizada.');
            $cs=$this->sql->one("SELECT cs.* FROM caja_sesiones cs JOIN cajas ca ON ca.id_caja=cs.caja_id AND ca.clinica_id=cs.clinica_id AND ca.sede_id=cs.sede_id JOIN caja_usuarios cu ON cu.caja_id=cs.caja_id AND cu.clinica_id=cs.clinica_id AND cu.sede_id=cs.sede_id AND cu.usuario_id=cs.usuario_id WHERE cs.clinica_id=? AND cs.sede_id=? AND cs.id_caja_sesion=? AND cs.usuario_id=? AND cs.estado='ABIERTA' AND ca.codigo LIKE 'GEN-%' AND ca.estado=1 FOR UPDATE",[$this->c,$this->s,$co['caja_sesion_id'],$this->u]);
            if(!$cs)throw new DomainException('Solo puede anular en su propia apertura original vigente. Las cajas cerradas requieren devolución autorizada.');
            $payments=$this->sql->all('SELECT * FROM pagos WHERE clinica_id=? AND comprobante_id=? FOR UPDATE',[$this->c,$id]);
            $g=$this->sql->all('SELECT * FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND comprobante_id=? FOR UPDATE',$args);
            $items=$this->sql->all('SELECT tipo_item,referencia_id,subtotal FROM comprobante_detalle WHERE clinica_id=? AND comprobante_id=? FOR UPDATE',[$this->c,$id]);
            $cents=static fn($v)=>(int)round((float)$v*100);
            $patient=$cents($co['total']);$insurance=0;$sum=0;$citas=[];$map=[];
            if(!$g||count($payments)!==1||$patient<=0||$cents($payments[0]['monto'])!==$patient||count($items)!==count($g))throw new DomainException('Los vínculos o importes del pago requieren conciliación.');
            foreach($items as $item){if($item['tipo_item']!=='SERVICIO'||isset($map[$item['referencia_id']]))throw new DomainException('Detalle de cobro inconsistente.');$map[$item['referencia_id']]=$cents($item['subtotal']);}
            foreach($g as $r){
                $amount=$cents($r['importe_paciente']);
                if((int)$r['paciente_id']!==(int)$co['paciente_id']||$r['atencion_id']||!in_array($r['origen'],['CITA','DIRECTO'],true)||$r['estado']!==($amount>0?'PAGADO':'SIN_COBRO')||$amount<0||($map[$r['id_cargo']]??null)!==$amount)throw new DomainException('Cargo no reversible automáticamente.');
                $sum+=$amount;$insurance+=$cents($r['importe_financiador']);
                if($r['origen']==='CITA'){
                    $c=$this->cita((int)$r['cita_id']);
                    if((int)$c['paciente_id']!==(int)$co['paciente_id']||!in_array($c['estado'],['RESERVADA','CONFIRMADA'],true)||$this->sql->one("SELECT id_atencion FROM atenciones WHERE clinica_id=? AND sede_id=? AND cita_id=? AND estado<>'CANCELADA' FOR UPDATE",[$this->c,$this->s,$r['cita_id']]))throw new DomainException('La cita ya tiene una atención registrada o no permite anulación directa.');
                    $citas[]=(int)$r['cita_id'];
                }elseif($r['cita_id'])throw new DomainException('Vínculo de cargo inconsistente.');
            }
            if($sum!==$patient||$insurance<0)throw new DomainException('Los importes requieren conciliación.');
            $cash=$payments[0]['metodo']==='EFECTIVO';
            if($cash&&$cents($this->sql->summary($cs)['esperado'])<$patient)throw new DomainException('Efectivo insuficiente para el reintegro.');
            $v=['numero'=>$co['serie'].'-'.$co['numero'],'paciente'=>number_format($patient/100,2,'.',''),'seguro'=>number_format($insurance/100,2,'.',''),'referencia_requerida'=>!$cash];
            if($preview)return $v;
            $reason=is_string($d['motivo']??null)?trim($d['motivo']):'';$ref=is_string($d['referencia_reembolso']??null)?trim($d['referencia_reembolso']):'';
            if(!preg_match('/^.{1,400}$/usD',$reason)||($d['pago_confirmado']??'')!=='1'||(!$cash&&($ref===''||mb_strlen($ref)>100))||($insurance>0&&($d['seguro_confirmado']??'')!=='1')||($d['expected_patient']??'')!==$v['paciente']||($d['expected_insurance']??'')!==$v['seguro'])throw new DomainException('Confirme los importes, motivo y reintegro antes de anular.');
            $this->exec("UPDATE comprobantes SET estado='ANULADO' WHERE clinica_id=? AND sede_id=? AND id_comprobante=?",$args);
            foreach($g as $r){
                // El cargo directo se anula; el de cita vuelve a estar disponible para un nuevo pago.
                $state=$r['origen']==='CITA'?($cents($r['importe_paciente'])>0?'PENDIENTE':'SIN_COBRO'):'ANULADO';
                $this->exec('UPDATE cargos_atencion SET estado=?,comprobante_id=? WHERE clinica_id=? AND sede_id=? AND id_cargo=?',[$state,$r['origen']==='CITA'?null:$id,$this->c,$this->s,$r['id_cargo']]);
            }
            foreach(array_unique($citas) as $cita)(new CitaEstadoService($this->db))->sincronizar($cita,$this->c,$this->s);
            $this->exec("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,'ANULAR','CAJA_GENERAL','COMPROBANTE',?,?,?)",[$this->c,$this->s,$this->u,$id,json_encode(['estado'=>'EMITIDO','pagos'=>$payments,'cargos'=>$g],JSON_THROW_ON_ERROR),json_encode(['estado'=>'ANULADO','motivo'=>$reason,'importe_reintegrado'=>$v['paciente'],'seguro'=>$v['seguro'],'referencia_reembolso'=>$ref,'caja_sesion_id'=>$cs['id_caja_sesion'],'citas'=>$citas],JSON_THROW_ON_ERROR)]);
            return ['estado'=>'ANULADO'];
        });
    }
    private function validarPago(string $metodo,string $referencia):void {
        if(!in_array($metodo,['EFECTIVO','TARJETA','YAPE','PLIN','TRANSFERENCIA'],true)||($metodo!=='EFECTIVO'&&trim($referencia)==='')||strlen($referencia)>100)throw new DomainException('Seleccione el medio de pago e ingrese la operación cuando corresponda.');
    }
    private function registrarPago(int $paciente,?int $atencion,array $cargos,string $metodo,string $referencia,string $recibido,mixed $receptor=null):array {
            $cs=$this->sql->one("SELECT cs.id_caja_sesion FROM caja_sesiones cs JOIN cajas ca ON ca.id_caja=cs.caja_id AND ca.clinica_id=cs.clinica_id AND ca.sede_id=cs.sede_id JOIN caja_usuarios cu ON cu.caja_id=ca.id_caja AND cu.clinica_id=ca.clinica_id AND cu.sede_id=ca.sede_id AND cu.usuario_id=cs.usuario_id WHERE cs.clinica_id=? AND cs.sede_id=? AND cs.usuario_id=? AND cs.estado='ABIERTA' AND ca.estado=1 AND ca.codigo LIKE 'GEN-%' ORDER BY cs.id_caja_sesion DESC LIMIT 1 FOR UPDATE",[$this->c,$this->s,$this->u]);
            if(!$cs)throw new DomainException('Debe abrir una caja principal asignada antes de cobrar.');
        $centavos=0;foreach($cargos as $g)$centavos+=(int)round((float)$g['importe_paciente']*100);
        if($centavos<=0)throw new DomainException('No existe un importe pendiente de cobro.');
        $efectivo=0;$vuelto=0;
        if($metodo==='EFECTIVO'){
            if(!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D',$recibido))throw new DomainException('Ingrese un monto recibido válido.');
            $efectivo=(int)round((float)$recibido*100);
            if($efectivo<$centavos)throw new DomainException('El monto recibido debe ser igual o mayor al total a pagar.');
            $vuelto=$efectivo-$centavos;
        }
        $receptor=(new ReceptorFiscalService($this->db,$this->c,$this->s,$this->u))->prepare($paciente,$receptor,$centavos);
        $total=number_format($centavos/100,2,'.','');[$serie,$numero]=ReciboCorrelativoService::reservar($this->db,$this->c,$this->s,'recibo_caja');
        $this->exec("INSERT INTO comprobantes(clinica_id,sede_id,atencion_id,paciente_id,caja_sesion_id,tipo_comprobante,serie,numero,subtotal,igv,total) VALUES(?,?,?,?,?,'RECIBO',?,?,?,0,?)",[$this->c,$this->s,$atencion,$paciente,$cs['id_caja_sesion'],$serie,$numero,$total,$total]);$co=(int)$this->db->lastInsertId();
        $fiscalEnabled=$this->fiscalEnabled();
        foreach($cargos as $g){
            $importe=$g['importe_paciente'];
            $sunat=$g['codigo_sunat']??null;
            if(!$sunat && !empty($g['tarifa_id']))$sunat=(new TarifarioService($this->db,$this->c,$this->s))->codigoSunatTarifa((int)$g['tarifa_id']);
            $tax=$fiscalEnabled && !empty($g['tarifa_id']) ? AfectacionFiscal::tarifa($this->db,$this->c,$this->s,(int)$g['tarifa_id']) : null;
            $this->exec("INSERT INTO comprobante_detalle(clinica_id,comprobante_id,tipo_item,referencia_id,concepto,cantidad,precio_unitario,subtotal,codigo_sunat,afectacion_igv) VALUES(?,?,'SERVICIO',?,?,1,?,?,?,?)",[$this->c,$co,$g['id_cargo'],$g['concepto'],$importe,$importe,$sunat,$tax]);
            $this->exec("UPDATE cargos_atencion SET estado=?,comprobante_id=?,atencion_id=?,codigo_sunat=? WHERE id_cargo=? AND clinica_id=? AND sede_id=?",[(float)$importe>0?'PAGADO':'SIN_COBRO',$co,$atencion,$sunat,$g['id_cargo'],$this->c,$this->s]);
            $this->exec("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,new_values) VALUES(?,?,?,'COBRO','CAJA_GENERAL','cargos_atencion',?,?)",[$this->c,$this->s,$this->u,$g['id_cargo'],json_encode(['comprobante'=>$co,'importe'=>$importe],JSON_THROW_ON_ERROR)]);
        }
        $this->exec('INSERT INTO pagos(clinica_id,comprobante_id,metodo,monto,numero_operacion,monto_recibido,vuelto) VALUES(?,?,?,?,?,?,?)',[$this->c,$co,$metodo,$total,$referencia?:null,number_format($efectivo/100,2,'.',''),number_format($vuelto/100,2,'.','')]);
        (new VinculacionFiscalService($this->db,$this->c,$this->s,$this->u))->registerAutomatic($co,$receptor);
        return ['recibo'=>$serie.'-'.$numero,'importe'=>$total,'token'=>$serie.'-'.$numero];
    }
}
