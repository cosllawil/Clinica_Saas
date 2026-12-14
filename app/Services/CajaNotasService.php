<?php
declare(strict_types=1);
require_once __DIR__.'/FacturacionTenantService.php';
require_once __DIR__.'/NotaImportes.php';
/** Notas de Caja: preparación local y emisión electrónica exclusivamente Sandbox. */
final class CajaNotasService {
    public function __construct(private PDO $db,private int $c,private int $s,private int $u,private string $type) {
        if(!in_array($type,['07','08'],true)) throw new InvalidArgumentException('Tipo de nota inválido.');
    }
    public static function permission(string $type):string {return $type==='07'?'VER_NOTAS_DE_CR_EDITO':'VER_NOTAS_DE_D_EBITO';}
    /** Catálogos oficiales 09 y 10; solo los motivos habilitados se ofrecen al crear. */
    public function motives(bool $enabledOnly=true):array {
        $catalog=$this->type==='07'?'09':'10';
        $sql='SELECT codigo,descripcion FROM sunat_motivos_notas WHERE catalogo=?';
        if($enabledOnly)$sql.=' AND habilitado=1';
        $motives=$this->query($sql.' ORDER BY codigo',[$catalog])->fetchAll(PDO::FETCH_KEY_PAIR);
        // La habilitación administrativa no sustituye un manejador de negocio.
        if($enabledOnly)$motives=array_filter($motives,fn($code)=>match($this->type){
            '07'=>in_array((string)$code,['01','04','09'],true),'08'=>(string)$code==='02'
        },ARRAY_FILTER_USE_KEY);
        return $motives;
    }
    private function query(string $sql,array $args):PDOStatement {$q=$this->db->prepare($sql);$q->execute($args);return $q;}
    private function base():string {return " FROM comprobantes co LEFT JOIN pacientes p ON p.clinica_id=co.clinica_id AND p.id_paciente=co.paciente_id WHERE co.clinica_id=? AND co.sede_id=?";}
    private function fields():string {return "co.*,COALESCE(NULLIF(CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno),''),'—') paciente";}
    private function billing():FacturacionTenantService {return new FacturacionTenantService($this->db,$this->c,$this->s,$this->u);}
    public static function referenceId(array $note):int {return !empty($note['beta_reference_id'])?-(int)$note['beta_reference_id']:(int)$note['comprobante_id'];}
    public function betaEnabled():bool {return $this->billing()->sandboxEnabled();}
    private function betaReferences(string $search,int $page):array {
        // Read the accepted invoices already generated in Facturación, never create fiscal-looking copies in Caja.
        $billing=$this->billing();$cfg=$billing->config('BETA');$rows=[];
        $q=$this->query("SELECT id_prueba FROM facturacion_pruebas_beta WHERE clinica_id=? AND sede_id=? AND estado IN ('ACEPTADO','OBSERVADO') AND codigo='0' AND xml IS NOT NULL AND cdr IS NOT NULL AND (serie LIKE 'F%' OR serie LIKE 'B%') ORDER BY fecha DESC,id_prueba DESC",[$this->c,$this->s]);
        foreach($q->fetchAll(PDO::FETCH_COLUMN) as $id){
            try{$ref=$billing->cajaBetaReference((int)$id);if($ref['ruc']!==($cfg['ruc']??'')||!FacturacionTenantService::validNoteCustomer($ref))continue;FacturacionTenantService::cajaBetaAmounts($ref,$this->type,$this->type==='07'?'01':'02',(string)$ref['total']);}catch(DomainException $e){continue;}
            if($search!==''&&mb_stripos($ref['serie'].'-'.$ref['numero'].' '.$ref['paciente'].' '.$ref['cliente_numero'],$search)===false)continue;
            unset($ref['items']);$rows[]=$ref;
        }
        $total=count($rows);$pages=max(1,(int)ceil($total/10));$page=min($pages,max(1,$page));$rows=array_slice($rows,($page-1)*10,10);return compact('rows','total','pages','page');
    }
    public function references(string $search,int $page):array {
        if($this->betaEnabled())return $this->betaReferences($search,$page);
        $where=$this->base()." AND co.tipo_comprobante IN ('FACTURA','BOLETA') AND co.estado='EMITIDO' AND co.total>0 AND co.serie NOT IN ('DEMOF0712','DEMOB0712')";$args=[$this->c,$this->s];
        if($search!==''){$where.=" AND (CONCAT(co.serie,'-',co.numero) LIKE ? OR CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE ? OR p.numero_documento LIKE ?)";array_push($args,...array_fill(0,3,'%'.$search.'%'));}
        return $this->paginate($this->fields(),$where,$args,$page,'co.fecha DESC,co.id_comprobante DESC');
    }
    private function paginate(string $fields,string $where,array $args,int $page,string $order):array {
        $total=(int)$this->query('SELECT COUNT(*)'.$where,$args)->fetchColumn();$pages=max(1,(int)ceil($total/10));$page=min($pages,max(1,$page));$offset=($page-1)*10;
        $rows=$this->query('SELECT '.$fields.$where.' ORDER BY '.$order.' LIMIT 10 OFFSET '.$offset,$args)->fetchAll(PDO::FETCH_ASSOC);return compact('rows','total','pages','page');
    }
    public function listing(string $search,int $page):array {
        $where=" FROM caja_nota_borradores n LEFT JOIN comprobantes co ON co.id_comprobante=n.comprobante_id AND co.clinica_id=n.clinica_id AND co.sede_id=n.sede_id LEFT JOIN pacientes p ON p.id_paciente=co.paciente_id AND p.clinica_id=co.clinica_id LEFT JOIN facturacion_pruebas_beta br ON br.id_prueba=n.beta_reference_id AND br.clinica_id=n.clinica_id AND br.sede_id=n.sede_id LEFT JOIN facturacion_pruebas_beta em ON em.id_prueba=n.beta_emision_id AND em.clinica_id=n.clinica_id AND em.sede_id=n.sede_id WHERE n.clinica_id=? AND n.sede_id=? AND n.tipo=? AND (co.id_comprobante IS NOT NULL OR br.id_prueba IS NOT NULL)";$args=[$this->c,$this->s,$this->type];
        $stats=$this->query("SELECT COUNT(*) total,COALESCE(SUM(em.estado IN ('ACEPTADO','OBSERVADO')),0) aceptadas,COALESCE(SUM(n.beta_emision_id IS NULL OR em.estado IN ('PENDIENTE','ENVIANDO','ERROR')),0) pendientes,COALESCE(SUM(em.estado='RECHAZADO'),0) rechazadas".$where,$args)->fetch(PDO::FETCH_ASSOC);
        if($search!==''){$where.=" AND (CONCAT(co.serie,'-',co.numero) LIKE ? OR CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE ? OR n.sustento LIKE ? OR CONCAT(br.serie,'-',LPAD(br.numero,8,'0')) LIKE ? OR br.xml LIKE ? OR CONCAT(em.serie,'-',LPAD(em.numero,8,'0')) LIKE ?)";array_push($args,...array_fill(0,6,'%'.$search.'%'));}
        $data=$this->paginate("n.*,COALESCE(co.serie,br.serie) serie,COALESCE(co.numero,LPAD(br.numero,8,'0')) numero,COALESCE(co.moneda,'PEN') moneda,COALESCE(NULLIF(CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno),''),'—') paciente,em.estado estado_emision,em.serie serie_emision,em.numero numero_emision",$where,$args,$page,'n.id DESC');
        foreach($data['rows'] as &$row){if(!empty($row['beta_reference_id'])){try{$ref=$this->billing()->cajaBetaReference((int)$row['beta_reference_id']);$row['paciente']=$ref['paciente'];$row['moneda']=$ref['moneda'];}catch(DomainException $e){}}}unset($row);
        return $data+['stats'=>$stats];
    }
    public function reference(int $id,bool $lock=false):array {
        if($id<0)return $this->billing()->cajaBetaReference(-$id,$lock);
        $r=$this->query('SELECT '.$this->fields().$this->base()." AND co.id_comprobante=? AND co.tipo_comprobante IN ('FACTURA','BOLETA') AND co.estado='EMITIDO' AND co.total>0 AND co.serie NOT IN ('DEMOF0712','DEMOB0712')".($lock?' FOR UPDATE':''),[$this->c,$this->s,$id])->fetch(PDO::FETCH_ASSOC);
        if(!$r)throw new DomainException('Seleccione una factura o boleta emitida de esta sede. Los recibos internos no son elegibles.');
        return $r;
    }
    public function items(int $id):array { $ref=$this->reference($id);if($id<0)return $ref['items'];return $this->query('SELECT concepto,cantidad,precio_unitario,subtotal,codigo_sunat FROM comprobante_detalle WHERE clinica_id=? AND comprobante_id=? ORDER BY id_detalle',[$this->c,$id])->fetchAll(PDO::FETCH_ASSOC); }
    public function draft(int $id):array {
        $r=$this->query('SELECT * FROM caja_nota_borradores WHERE id=? AND clinica_id=? AND sede_id=? AND tipo=?',[$id,$this->c,$this->s,$this->type])->fetch(PDO::FETCH_ASSOC);if(!$r)throw new DomainException('Nota no disponible.');return $r;
    }
    public function save(int $id,array $data,?int $noteId=null,bool $uniqueTest=false):int {
        $reason=is_string($data['motivo']??null)?$data['motivo']:'';$text=is_string($data['sustento']??null)?trim($data['sustento']):'';
        if(!isset($this->motives()[$reason])||mb_strlen($text)<5||mb_strlen($text)>250)throw new DomainException('Seleccione un motivo y escriba un sustento de 5 a 250 caracteres.');
        $amount=NotaImportes::cents(is_string($data['importe']??null)?$data['importe']:'');
        $selection=$data['partidas']??[];if(!is_array($selection)||count($selection)>100)throw new DomainException('Selección de partidas inválida.');if($id>=0&&$selection)throw new DomainException('Las partidas de prueba solo se admiten en Sandbox.');
        $this->db->beginTransaction();try {
            if($id<0){$this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);if(!$this->betaEnabled())throw new DomainException('Active Sandbox en Facturación.');}
            $r=$this->reference($id,true);
            $previous=$noteId===null?null:$this->lockedDraft($noteId);
            if($previous!==null&&!empty(json_decode($previous['partidas_json']??'[]',true))&&!$selection)throw new DomainException('Esta nota tiene partidas asignadas; no se puede editar desde este formulario.');
            if($previous!==null&&self::referenceId($previous)!==$id)throw new DomainException('La referencia de la nota no coincide.');
            if(!$this->items($id))throw new DomainException('El comprobante no tiene detalle.');$max=NotaImportes::cents((string)$r['total']);
            if($amount<=0||($this->type==='07'&&($amount>$max||($reason==='01'&&$amount!==$max))))throw new DomainException('El importe no es válido para el motivo y el comprobante seleccionado.');
            if($id<0){if($r['ruc']!==($this->billing()->config('BETA')['ruc']??''))throw new DomainException('El comprobante no corresponde al emisor Sandbox activo.');FacturacionTenantService::cajaBetaAmounts($r,$this->type,$reason,(string)$data['importe'],$selection);}
            if($id<0){$this->billing()->validateNoteBalance($r,$this->type,$reason,$amount,$noteId,$selection);}
            else {
                $credits=$this->query("SELECT tipo,motivo,importe FROM caja_nota_borradores WHERE clinica_id=? AND sede_id=? AND comprobante_id=? AND id<>? FOR UPDATE",[$this->c,$this->s,$id,$noteId??0])->fetchAll(PDO::FETCH_ASSOC);
                NotaImportes::validate($max,$this->type,$reason,$amount,$credits);
            }
            $decimal=sprintf('%d.%02d',intdiv($amount,100),$amount%100);
            $refColumn=$id<0?'beta_reference_id':'comprobante_id';
            $duplicate=$this->query("SELECT n.id FROM caja_nota_borradores n LEFT JOIN facturacion_pruebas_beta em ON em.id_prueba=n.beta_emision_id AND em.clinica_id=n.clinica_id AND em.sede_id=n.sede_id WHERE n.clinica_id=? AND n.sede_id=? AND n.$refColumn=? AND n.tipo=? AND n.motivo=? AND n.importe=? AND n.sustento=? AND n.id<>? AND (n.beta_emision_id IS NULL".($uniqueTest?" OR em.estado IS NULL OR em.estado<>'RECHAZADO' OR em.cdr IS NULL":'').") LIMIT 1 FOR UPDATE",[$this->c,$this->s,abs($id),$this->type,$reason,$decimal,$text,$noteId??0])->fetchColumn();
            if($duplicate)throw new DomainException('Existe una nota con los mismos datos. Consulte el listado antes de repetir la operación.');
            if($noteId===null){
            $this->query('INSERT INTO caja_nota_borradores(clinica_id,sede_id,comprobante_id,beta_reference_id,tipo,motivo,sustento,importe,usuario_id,partidas_json) VALUES(?,?,?,?,?,?,?,?,?,?)',[$this->c,$this->s,$id>0?$id:null,$id<0?-$id:null,$this->type,$reason,$text,$decimal,$this->u,json_encode($selection,JSON_THROW_ON_ERROR)]);$new=(int)$this->db->lastInsertId();
            $this->query("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,new_values) VALUES(?,?,?,'CREAR_BORRADOR','CAJA_GENERAL','NOTA_ELECTRONICA',?,?)",[$this->c,$this->s,$this->u,$new,json_encode(['referencia'=>$id,'tipo'=>$this->type,'motivo'=>$reason,'importe'=>$decimal],JSON_THROW_ON_ERROR)]);
            }else{
                $this->query('UPDATE caja_nota_borradores SET motivo=?,sustento=?,importe=?,partidas_json=? WHERE id=? AND clinica_id=? AND sede_id=? AND tipo=?',[$reason,$text,$decimal,json_encode($selection,JSON_THROW_ON_ERROR),$noteId,$this->c,$this->s,$this->type]);
                $this->auditChange('EDITAR_BORRADOR',$noteId,$previous,['referencia'=>$id,'tipo'=>$this->type,'motivo'=>$reason,'sustento'=>$text,'importe'=>$decimal]);
            }
            $this->db->commit();return $noteId??$new;
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    // A persisted electronic issue cannot be edited or deleted, even after an ambiguous response.
    private function lockedDraft(int $id,bool $allowLinked=false):array {
        $r=$this->query('SELECT * FROM caja_nota_borradores WHERE id=? AND clinica_id=? AND sede_id=? AND tipo=? FOR UPDATE',[$id,$this->c,$this->s,$this->type])->fetch(PDO::FETCH_ASSOC);
        if(!$r)throw new DomainException('Nota no disponible.');if(!$allowLinked&&!empty($r['beta_emision_id']))throw new DomainException('La nota ya fue procesada; no puede editarse ni eliminarse.');return $r;
    }
    private function auditChange(string $action,int $id,array $old,?array $new):void {
        $this->query("INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES(?,?,?,?,'CAJA_GENERAL','NOTA_ELECTRONICA',?,?,?)",[$this->c,$this->s,$this->u,$action,$id,json_encode($old,JSON_THROW_ON_ERROR),$new===null?null:json_encode($new,JSON_THROW_ON_ERROR)]);
    }
    public function update(int $noteId,array $data):void {
        $note=$this->draft($noteId);$this->save(self::referenceId($note),$data,$noteId);
    }
    public function delete(int $noteId):void {
        $this->db->beginTransaction();try {
            $note=$this->lockedDraft($noteId);
            $this->query('DELETE FROM caja_nota_borradores WHERE id=? AND clinica_id=? AND sede_id=? AND tipo=?',[$noteId,$this->c,$this->s,$this->type]);
            $this->auditChange('ELIMINAR_BORRADOR',$noteId,$note,null);
            $this->db->commit();
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    /** Only undo the exact newly created Sandbox draft; never touch a linked emission. */
    public function discardUnissuedTest(int $id,int $reference,array $data):void {
        $this->db->beginTransaction();try {
            $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);
            $note=$this->lockedDraft($id,true);
            if(!empty($note['beta_emision_id'])){$this->db->commit();return;}
            if($reference>=0||self::referenceId($note)!==$reference||(int)$note['usuario_id']!==$this->u||$note['motivo']!==($data['motivo']??null)||$note['sustento']!==trim((string)($data['sustento']??''))||NotaImportes::cents((string)$note['importe'])!==NotaImportes::cents((string)($data['importe']??'')))throw new DomainException('El borrador cambió; revise Caja.');
            if(json_decode($note['partidas_json']??'[]',true,512,JSON_THROW_ON_ERROR)!==($data['partidas']??[]))throw new DomainException('Las partidas del borrador cambiaron; revise Caja.');
            $this->query('DELETE FROM caja_nota_borradores WHERE id=? AND clinica_id=? AND sede_id=? AND tipo=? AND beta_emision_id IS NULL',[$id,$this->c,$this->s,$this->type]);
            $this->auditChange('LIBERAR_RESERVA_SANDBOX',$id,$note,null);$this->db->commit();
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function emitBeta(int $id):array {
        $this->billing()->emitCajaBetaNote($id,$this->type);
        return $this->betaEmission($id);
    }
    public function betaEmission(int $id):array {
        $note=$this->draft($id);
        if(empty($note['beta_reference_id'])||empty($note['beta_emision_id']))throw new DomainException('La nota todavía no tiene emisión electrónica.');
        $row=$this->billing()->testRow((int)$note['beta_emision_id']);
        if(!$row)throw new DomainException('El documento electrónico no está disponible.');
        return $row;
    }
    public function betaPdf(int $id):string {
        $row=$this->betaEmission($id);
        if(!in_array($row['estado'],['ACEPTADO','OBSERVADO'],true)||empty($row['xml'])||empty($row['cdr']))throw new DomainException('El PDF requiere una respuesta aceptada de Sandbox.');
        require_once __DIR__.'/SandboxPdfService.php';
        $note=$this->draft($id);$row['caja_note_reason']=$this->motives(false)[$note['motivo']]??$note['motivo'];
        return SandboxPdfService::pdf($row,SandboxPdfService::brand($this->db,$this->c,$this->s));
    }
}
