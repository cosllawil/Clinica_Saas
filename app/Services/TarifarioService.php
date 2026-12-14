<?php
declare(strict_types=1);
require_once __DIR__.'/CatalogoCodigoService.php';
require_once __DIR__.'/AfectacionFiscal.php';

final class TarifarioService
{
    public const TIPOS = ['consulta'=>'especialidad_id','procedimiento'=>'procedimiento_id','insumo'=>'insumo_id','atencion'=>'servicio_id'];
    public function __construct(private PDO $db, private int $clinica, private int $sede, private ?int $usuarioGestor=null) {}
    private ?array $sedesCache=null;
    public function sedes(): array {
        if($this->sedesCache!==null)return $this->sedesCache;
        $rows=$this->all("SELECT id_sede,nombre FROM sedes WHERE clinica_id=? AND estado=1 AND deleted_at IS NULL ORDER BY principal DESC,nombre,id_sede",[$this->clinica]);
        return $this->sedesCache=array_values(array_filter($rows,fn(array $r):bool=>$this->usuarioGestor!==null?CajaAdministracionService::hasSede($this->db,$this->clinica,(int)$r['id_sede'],$this->usuarioGestor):(int)$r['id_sede']===$this->sede));
    }
    private function sedesSql(): string {
        return implode(',',array_map('intval',array_column($this->sedes(),'id_sede'))) ?: 'NULL';
    }
    // Ámbito operativo del tarifario: sede actual y tarifas comunes de la clínica.
    private function tarifaScope(string $alias): string {
        $prefix=$alias.'.';
        return "({$prefix}sede_id IS NULL OR {$prefix}sede_id=?) AND ({$prefix}servicio_id IS NULL OR EXISTS (SELECT 1 FROM servicios scope_sv WHERE scope_sv.id_servicio={$prefix}servicio_id AND scope_sv.clinica_id=? AND scope_sv.sede_id=?))";
    }
    private function tarifaScopeArgs(): array { return [$this->sede,$this->clinica,$this->sede]; }
    private function all(string $sql, array $args=[]): array {
        $st=$this->db->prepare($sql); $st->execute($args); return $st->fetchAll(PDO::FETCH_ASSOC);
    }
    private function one(string $sql,array $args=[]): ?array { return $this->all($sql,$args)[0]??null; }
    private function exec(string $sql,array $args): void { $this->db->prepare($sql)->execute($args); }
    public static function reparto(string $precio,string $cobertura,?string $fijo=null): array {
        $total=(int)round((float)$precio*100);
        $paciente=$fijo!==null?(int)round((float)$fijo*100):$total-(int)round($total*(float)$cobertura/100);
        if($total<0||$paciente<0||$paciente>$total||(float)$cobertura<0||(float)$cobertura>100) throw new DomainException('Cobertura o copago inválido.');
        return ['paciente'=>number_format($paciente/100,2,'.',''),'financiador'=>number_format(($total-$paciente)/100,2,'.','')];
    }
    private function catalogSql(string $tipo): array {
        return match($tipo){
            'consulta'=>['especialidades','id_especialidad','codigo','nombre',' AND deleted_at IS NULL'],
            'procedimiento'=>['procedimientos','id_procedimiento','codigo','nombre',''],
            'insumo'=>['insumos','id_insumo','ins_CodIns','ins_Nombre',''],
            'atencion'=>['servicios','id_servicio','codigo','nombre',' AND deleted_at IS NULL AND tipo IN (\'CONSULTA_EXTERNA\',\'EMERGENCIA\',\'HOSPITALIZACION\',\'OTRO\') AND sede_id IN ('.$this->sedesSql().')'],
            default=>throw new DomainException('Tipo de prestación inválido.')};
    }
    public function catalogo(string $tipo,int $actual=0): array {
        [$tabla,$id,$codigo,$nombre,$extra]=$this->catalogSql($tipo);
        return $this->all("SELECT $id id,COALESCE($codigo,'') codigo,COALESCE($nombre,'') nombre FROM $tabla WHERE clinica_id=? AND ((estado=1 $extra) OR $id=?) ORDER BY $nombre",[$this->clinica,$actual]);
    }
    // Los tipos base son una clasificación de respaldo, no nuevos catálogos clínicos.
    public function tipos(bool $todos=false): array {
        $this->exec("INSERT IGNORE INTO tipos_prestacion (clinica_id,codigo,nombre,origen_catalogo,es_base) SELECT ?,c.codigo,c.nombre_base,c.codigo,1 FROM catalogos_prestacion c WHERE NOT EXISTS (SELECT 1 FROM tipos_prestacion t WHERE t.clinica_id=? AND t.codigo=c.codigo)",[$this->clinica,$this->clinica]);
        return $this->all('SELECT * FROM tipos_prestacion WHERE clinica_id=?'.($todos?'':' AND estado=1').' ORDER BY es_base DESC,id_tipo_prestacion',[$this->clinica]);
    }
    public function origenes(): array {
        return array_column($this->all('SELECT codigo,nombre FROM catalogos_prestacion ORDER BY orden'),'nombre','codigo');
    }
    public function estados(): array {
        return $this->all('SELECT valor,nombre FROM estado WHERE valor IN (0,1) ORDER BY id_estado');
    }
    public function tipoPorCodigo(string $codigo): ?array {
        return $this->one('SELECT * FROM tipos_prestacion WHERE clinica_id=? AND codigo=? AND estado=1',[$this->clinica,$codigo]);
    }
    public function clasificacion(string $origen,int $item): string {
        $r=$this->one('SELECT t.codigo FROM tipo_prestacion_items m JOIN tipos_prestacion t ON t.id_tipo_prestacion=m.tipo_id AND t.clinica_id=m.clinica_id AND t.estado=1 WHERE m.clinica_id=? AND m.origen_catalogo=? AND m.item_id=?',[$this->clinica,$origen,$item]);
        return $r['codigo']??$origen;
    }
    public function catalogoTipo(array $tipo,int $actual=0,bool $sedeActual=false): array {
        [$tabla,$id,$codigo,$nombre,$extra]=$this->catalogSql($tipo['origen_catalogo']);
        $scope=$tipo['origen_catalogo']==='atencion'?' AND c.sede_id IN ('.($sedeActual?(string)$this->sede:$this->sedesSql()).')':'';
        $where=(int)$tipo['es_base'] ? 't.id_tipo_prestacion IS NULL' : 't.id_tipo_prestacion=?';
        $args=[$tipo['origen_catalogo'],$this->clinica,$actual];
        if(!(int)$tipo['es_base'])$args[]=$tipo['id_tipo_prestacion'];
        return $this->all("SELECT c.$id id,COALESCE(c.$codigo,'') codigo,COALESCE(c.$nombre,'') nombre FROM $tabla c LEFT JOIN tipo_prestacion_items m ON m.clinica_id=c.clinica_id AND m.origen_catalogo=? AND m.item_id=c.$id LEFT JOIN tipos_prestacion t ON t.clinica_id=m.clinica_id AND t.id_tipo_prestacion=m.tipo_id AND t.estado=1 WHERE c.clinica_id=? AND ((c.estado=1 $extra) OR c.$id=?) AND $where $scope ORDER BY c.$nombre",$args);
    }
    public function itemsTipo(int $id): array {
        return array_map('intval',array_column($this->all('SELECT item_id FROM tipo_prestacion_items WHERE clinica_id=? AND tipo_id=?',[$this->clinica,$id]),'item_id'));
    }
    public function catalogoAdministrable(string $origen,int $tipoId=0): array {
        [$tabla,$id,$codigo,$nombre,$extra]=$this->catalogSql($origen);
        $scope=$origen==='atencion'?' AND c.sede_id IN ('.$this->sedesSql().')':'';
        return $this->all("SELECT c.$id id,COALESCE(c.$codigo,'') codigo,COALESCE(c.$nombre,'') nombre FROM $tabla c LEFT JOIN tipo_prestacion_items m ON m.clinica_id=c.clinica_id AND m.origen_catalogo=? AND m.item_id=c.$id WHERE c.clinica_id=? AND ((c.estado=1 $extra AND m.tipo_id IS NULL) OR m.tipo_id=?) $scope ORDER BY c.$nombre",[$origen,$this->clinica,$tipoId]);
    }
    public function siguienteCodigoTipo(): string {
        return strtolower(CatalogoCodigoService::siguiente($this->db, 'tipos_prestacion', $this->clinica));
    }
    public function estadoTipo(int $id,int $estado): void {
        $this->tx(function() use ($id,$estado) {
            $tipo=$this->one('SELECT * FROM tipos_prestacion WHERE clinica_id=? AND id_tipo_prestacion=? FOR UPDATE',[$this->clinica,$id]);
            if(!$tipo || (int)$tipo['es_base'])throw new DomainException('No se puede cambiar el estado de un tipo base o inexistente.');
            if($tipo['origen_catalogo']==='atencion' && array_diff($this->itemsTipo($id),array_map('intval',array_column($this->catalogoAdministrable('atencion',$id),'id'))))throw new DomainException('Este tipo incluye servicios de sedes no autorizadas.');
            $this->exec('UPDATE tipos_prestacion SET estado=? WHERE clinica_id=? AND id_tipo_prestacion=?',[$estado,$this->clinica,$id]);
        });
    }
    public function guardarTipo(array $d): void {
        $this->tipos();
        $this->tx(function()use($d){
            $id=(int)($d['id_tipo_prestacion']??0);$nombre=trim((string)($d['nombre']??''));$origen=(string)($d['origen_catalogo']??'');
            if($nombre===''||!preg_match('/^.{1,150}$/usD',$nombre)||(!isset(self::TIPOS[$origen])||!isset($this->origenes()[$origen])))throw new DomainException('Ingrese nombre y catálogo válidos.');
            $old=$id?$this->one('SELECT * FROM tipos_prestacion WHERE clinica_id=? AND id_tipo_prestacion=?',[$this->clinica,$id]):null;
            if($id&&!$old)throw new DomainException('Tipo de prestación no encontrado.');
            $codigo=$old ? $old['codigo'] : $this->siguienteCodigoTipo();
            if($old&&$origen!==$old['origen_catalogo'])throw new DomainException('No se puede cambiar el catálogo de un tipo existente.');
            if($this->one('SELECT id_tipo_prestacion FROM tipos_prestacion WHERE clinica_id=? AND (codigo=? OR nombre=?) AND id_tipo_prestacion<>?',[$this->clinica,$codigo,$nombre,$id]))throw new DomainException('Ya existe un tipo con ese código o nombre.');
            if($old&&(int)$old['es_base']){
                $this->exec('UPDATE tipos_prestacion SET nombre=? WHERE id_tipo_prestacion=? AND clinica_id=?',[$nombre,$id,$this->clinica]);
                return;
            }
            $items=json_decode((string)($d['items_json']??''),true);
            if(!is_array($items)||!array_is_list($items)||count($items)>20000)throw new DomainException('Selección de prestaciones inválida.');
            $ids=[];foreach($items as $item){if(!is_scalar($item)||!ctype_digit((string)$item)||(int)$item<=0)throw new DomainException('Prestación inválida.');$ids[]=(int)$item;}
            $ids=array_values(array_unique($ids));$allowed=array_map('intval',array_column($this->catalogoAdministrable($origen,$id),'id'));
            if(array_diff($ids,$allowed))throw new DomainException('Una prestación no está disponible o ya pertenece a otro tipo. Actualice la página.');
            if($id&&$origen==='atencion'&&array_diff($this->itemsTipo($id),$allowed))throw new DomainException('Este tipo incluye servicios de sedes no autorizadas. Solicite la edición a un administrador con acceso a todas ellas.');
            $estado=(int)($d['estado']??1)===1?1:0;
            if($id)$this->exec('UPDATE tipos_prestacion SET nombre=?,estado=? WHERE id_tipo_prestacion=? AND clinica_id=?',[$nombre,$estado,$id,$this->clinica]);
            else{$this->exec('INSERT INTO tipos_prestacion (clinica_id,codigo,nombre,origen_catalogo,estado) VALUES (?,?,?,?,?)',[$this->clinica,$codigo,$nombre,$origen,$estado]);$id=(int)$this->db->lastInsertId();}
            $this->exec('DELETE FROM tipo_prestacion_items WHERE clinica_id=? AND tipo_id=?',[$this->clinica,$id]);
            foreach(array_chunk($ids,250) as $chunk){$args=[];foreach($chunk as $item)array_push($args,$this->clinica,$origen,$item,$id);$this->exec('INSERT INTO tipo_prestacion_items (clinica_id,origen_catalogo,item_id,tipo_id) VALUES '.implode(',',array_fill(0,count($chunk),'(?,?,?,?)')),$args);}
        });
    }
    // Una modalidad es el tipo de un servicio existente, no un catálogo duplicado.
    public function modalidades(?int $sede=null): array {
        $where=$sede===null?'sede_id IN ('.$this->sedesSql().')':'sede_id=? AND sede_id IN ('.$this->sedesSql().')';
        return array_column($this->all("SELECT DISTINCT CAST(tipo AS CHAR) AS modalidad FROM servicios WHERE clinica_id=? AND estado=1 AND deleted_at IS NULL AND $where ORDER BY modalidad",$sede===null?[$this->clinica]:[$this->clinica,$sede]),'modalidad');
    }
    private function modalidadValida(string $modalidad,?int $sede): bool {
        return in_array($modalidad,$this->modalidades($sede),true);
    }
    public function financiadores(): array {return $this->all('SELECT id_financiador,codigo,nombre FROM financiadores WHERE clinica_id=? AND estado=1 ORDER BY nombre',[$this->clinica]);}
    public function listado(string $search,string $tipo,int $fin,int $page,string $modalidad=''): array {
        $this->tipos();
        $source="CASE WHEN t.especialidad_id IS NOT NULL THEN 'consulta' WHEN t.insumo_id IS NOT NULL THEN 'insumo' WHEN t.servicio_id IS NOT NULL THEN 'atencion' ELSE 'procedimiento' END";
        $from=" FROM tarifas_procedimiento t LEFT JOIN procedimientos p ON p.id_procedimiento=t.procedimiento_id AND p.clinica_id=t.clinica_id LEFT JOIN especialidades e ON e.id_especialidad=t.especialidad_id AND e.clinica_id=t.clinica_id LEFT JOIN insumos i ON i.id_insumo=t.insumo_id AND i.clinica_id=t.clinica_id LEFT JOIN servicios sv ON sv.id_servicio=t.servicio_id AND sv.clinica_id=t.clinica_id LEFT JOIN financiadores f ON f.id_financiador=t.financiador_id AND f.clinica_id=t.clinica_id LEFT JOIN sedes s ON s.id_sede=t.sede_id AND s.clinica_id=t.clinica_id LEFT JOIN tipo_prestacion_items m ON m.clinica_id=t.clinica_id AND m.origen_catalogo=($source) AND m.item_id=COALESCE(t.especialidad_id,t.insumo_id,t.procedimiento_id,t.servicio_id) LEFT JOIN tipos_prestacion ct ON ct.clinica_id=t.clinica_id AND ct.id_tipo_prestacion=m.tipo_id AND ct.estado=1 LEFT JOIN tipos_prestacion bt ON bt.clinica_id=t.clinica_id AND bt.codigo=($source) AND bt.es_base=1 WHERE t.clinica_id=? AND ".$this->tarifaScope('t');
        $args=[$this->clinica,...$this->tarifaScopeArgs()];
        if($tipo!==''){$from.=' AND COALESCE(ct.codigo,bt.codigo)=?';$args[]=$tipo;}
        if($fin>0){$from.=' AND t.financiador_id=?';$args[]=$fin;}
        if($modalidad==='general'){$from.=' AND t.modalidad_atencion IS NULL';}elseif($modalidad!==''){$from.=' AND t.modalidad_atencion=?';$args[]=$modalidad;}
        if($search!==''){$from.=" AND (COALESCE(p.nombre,e.nombre,i.ins_Nombre,sv.nombre,'') LIKE ? OR COALESCE(p.codigo,e.codigo,i.ins_CodIns,sv.codigo,'') LIKE ? OR f.nombre LIKE ?)";array_push($args,...array_fill(0,3,'%'.$search.'%'));}
        $totalRegistros=(int)$this->one('SELECT COUNT(*) n'.$from,$args)['n'];
        $totalPaginas=max(1,(int)ceil($totalRegistros/10)); $page=min(max(1,$page),$totalPaginas); $offset=($page-1)*10;
        $tarifasData=$this->all("SELECT t.*,COALESCE(p.nombre,e.nombre,i.ins_Nombre,sv.nombre,'No disponible') procedimiento_nombre,COALESCE(p.codigo,e.codigo,i.ins_CodIns,sv.codigo,'') procedimiento_codigo,COALESCE(p.codigo_sunat,e.codigo_sunat,i.codigo_sunat,sv.codigo_sunat) codigo_sunat,sv.sede_id fiscal_service_sede,f.nombre financiador_nombre,s.nombre sede_nombre,COALESCE(ct.nombre,bt.nombre) tipo".$from." ORDER BY t.id_tarifa DESC LIMIT 10 OFFSET $offset",$args);
        foreach($tarifasData as &$row){$row['afectacion_igv']=AfectacionFiscal::tariffRow($this->db,$this->clinica,(int)($row['sede_id']??$row['fiscal_service_sede']??$this->sede),$row);}
        unset($row);
        return compact('tarifasData','totalRegistros','totalPaginas','page');
    }
    public function buscar(string $uuid): ?array {return $this->one('SELECT t.* FROM tarifas_procedimiento t WHERE t.uuid=? AND t.clinica_id=? AND '.$this->tarifaScope('t'),[$uuid,$this->clinica,...$this->tarifaScopeArgs()]);}
    private function validarFecha(string $v): bool { $d=DateTimeImmutable::createFromFormat('!Y-m-d',$v);return $d!==false&&$d->format('Y-m-d')===$v; }
    private function importe(mixed $v,int $digits=10): string {
        if(!is_scalar($v)||!preg_match('/^\d{1,'.$digits.'}(?:\.\d{1,2})?$/D',(string)$v))throw new DomainException('Ingrese importes válidos con hasta dos decimales.');return (string)$v;
    }
    private function tx(callable $fn): mixed {
        $this->db->beginTransaction();try{
            // Serializa las modificaciones de tarifas de una misma clínica.
            if(!$this->one('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->clinica]))throw new DomainException('Clínica no válida.');
            $r=$fn();$this->db->commit();return $r;
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    private function validarSolape(array $r,int $id): void {
        if(!(int)$r['estado'])return;
        foreach(self::TIPOS as $col)if($r[$col]!==null)break;
        if($this->one("SELECT id_tarifa FROM tarifas_procedimiento WHERE clinica_id=? AND sede_id <=> ? AND financiador_id <=> ? AND modalidad_atencion <=> ? AND $col=? AND estado=1 AND id_tarifa<>? AND (vigencia_hasta IS NULL OR vigencia_hasta>=?) AND (? IS NULL OR vigencia_desde<=?) LIMIT 1 FOR UPDATE",[$this->clinica,$r['sede_id'],$r['financiador_id'],$r['modalidad_atencion'],$r[$col],$id,$r['vigencia_desde'],$r['vigencia_hasta'],$r['vigencia_hasta']]))throw new DomainException('Ya existe una tarifa activa con vigencia superpuesta. Cierre la vigencia anterior o seleccione otro periodo.');
        // Una equivalencia confirmada no debe producir otra tarifa del mismo ámbito,
        // financiador, modalidad y vigencia. No inferir equivalencias por nombres.
        if($r['especialidad_id']!==null || $r['servicio_id']!==null) {
            if($this->one("SELECT t.id_tarifa FROM tarifas_procedimiento t
                JOIN servicios sv ON sv.clinica_id=t.clinica_id AND sv.deleted_at IS NULL AND sv.estado=1
                    AND ((t.servicio_id=sv.id_servicio AND sv.fiscal_especialidad_id=?) OR (t.especialidad_id=sv.fiscal_especialidad_id AND sv.id_servicio=?))
                JOIN especialidades e ON e.clinica_id=sv.clinica_id AND e.id_especialidad=sv.fiscal_especialidad_id AND e.estado=1 AND e.deleted_at IS NULL
                WHERE t.clinica_id=? AND t.sede_id <=> ? AND t.financiador_id <=> ? AND t.modalidad_atencion <=> ?
                    AND (? IS NULL OR sv.sede_id=?) AND t.estado=1 AND t.id_tarifa<>?
                    AND (t.vigencia_hasta IS NULL OR t.vigencia_hasta>=?) AND (? IS NULL OR t.vigencia_desde<=?) LIMIT 1 FOR UPDATE",
                [$r['especialidad_id'],$r['servicio_id'],$this->clinica,$r['sede_id'],$r['financiador_id'],$r['modalidad_atencion'],$r['sede_id'],$r['sede_id'],$id,$r['vigencia_desde'],$r['vigencia_hasta'],$r['vigencia_hasta']]))
                throw new DomainException('Ya existe una tarifa activa para la misma prestación en el otro catálogo, con el mismo ámbito, financiador, modalidad y vigencia superpuesta. Para consultas por especialidad utilice Especialidades. Cierre o desactive la tarifa duplicada antes de continuar.');
        }
    }
    public function guardar(array $d): void {
        $this->tx(function()use($d){
            $id=(int)($d['id_tarifa']??0);$codigoTipo=(string)($d['tipo']??'');$item=(int)($d['item_id']??0);
            $tipoData=$this->tipoPorCodigo($codigoTipo);
            if(!$tipoData)throw new DomainException('Tipo de prestación no válido.');
            $tipo=$tipoData['origen_catalogo'];
            if($this->clasificacion($tipo,$item)!==$codigoTipo)throw new DomainException('La prestación no pertenece al tipo seleccionado. Actualice la página.');
            [$tabla,$pk,,,$extra]=$this->catalogSql($tipo);
            if(!$this->one("SELECT $pk FROM $tabla WHERE $pk=? AND clinica_id=? AND estado=1 $extra",[$item,$this->clinica]))throw new DomainException('Seleccione una prestación activa de su clínica.');
            $fin=(int)($d['financiador_id']??0);$payer=$fin?$this->one('SELECT tipo FROM financiadores WHERE id_financiador=? AND clinica_id=? AND estado=1',[$fin,$this->clinica]):null;
            if($fin&&!$payer)throw new DomainException('Financiador no válido.');
            $precio=$this->importe($d['precio']??'');$cobertura=$this->importe($d['cobertura']??'0',3);$fijo=($d['copago_fijo']??'')===''?null:$this->importe($d['copago_fijo']);
            if((!$fin||strtoupper($payer['tipo'])==='PARTICULAR')&&((float)$cobertura!==0.0||$fijo!==null))throw new DomainException('Las tarifas generales y particulares no admiten cobertura.');
            self::reparto($precio,$cobertura,$fijo);
            if($fijo!==null&&(float)$cobertura!==0.0)throw new DomainException('Seleccione cobertura porcentual o copago fijo, no ambos.');
            $desde=(string)($d['vigencia_desde']??'');$hasta=($d['vigencia_hasta']??'')?:null;
            if(!$this->validarFecha($desde)||($hasta!==null&&(!$this->validarFecha($hasta)||$hasta<$desde)))throw new DomainException('Fechas de vigencia inválidas.');
            $ambito=$d['ambito']??null;
            if($ambito==='general'){$sede=null;}
            else {
                if(!is_string($ambito)||!preg_match('/^[1-9][0-9]*$/D',$ambito)||!in_array($ambito,array_map('strval',array_column($this->sedes(),'id_sede')),true))throw new DomainException('Seleccione una sede activa y autorizada.');
                $sede=(int)$ambito;
                if($sede!==$this->sede)throw new DomainException('Cambie a la sede correspondiente para administrar sus tarifas.');
            }
            if($tipo==='atencion') {
                $servicio=$this->one('SELECT sede_id,tipo FROM servicios WHERE id_servicio=? AND clinica_id=?',[$item,$this->clinica]);
                if(!$servicio||(int)$servicio['sede_id']!==$this->sede||($sede!==null&&$sede!==(int)$servicio['sede_id']))throw new DomainException('El servicio no pertenece a la sede seleccionada.');
            }
            $modalidad=$d['modalidad_atencion']??'';
            if(!is_string($modalidad))throw new DomainException('Seleccione una modalidad válida.');
            $modalidad=$modalidad===''?null:$modalidad;
            if($modalidad!==null&&!$this->modalidadValida($modalidad,$sede))throw new DomainException('La modalidad no tiene servicios activos en el ámbito seleccionado.');
            if($tipo==='atencion'&&$modalidad!==null&&$modalidad!==$servicio['tipo'])throw new DomainException('La modalidad debe coincidir con el tipo del servicio seleccionado.');
            $r=array_fill_keys(array_values(self::TIPOS),null);$r[self::TIPOS[$tipo]]=$item;
            $r+=['sede_id'=>$sede,'modalidad_atencion'=>$modalidad,'financiador_id'=>$fin?:null,'precio'=>$precio,'cobertura'=>$cobertura,'copago_fijo'=>$fijo,'vigencia_desde'=>$desde,'vigencia_hasta'=>$hasta,'estado'=>(int)($d['estado']??1)===1?1:0];
            if($id&&!$this->one('SELECT t.id_tarifa FROM tarifas_procedimiento t WHERE t.id_tarifa=? AND t.clinica_id=? AND '.$this->tarifaScope('t'),[$id,$this->clinica,...$this->tarifaScopeArgs()]))throw new DomainException('Tarifa no encontrada.');
            $this->validarSolape($r,$id);$cols=array_keys($r);$vals=array_values($r);
            if($id)$this->exec('UPDATE tarifas_procedimiento SET '.implode('=?,',$cols).'=? WHERE id_tarifa=? AND clinica_id=?',[...$vals,$id,$this->clinica]);
            else $this->exec('INSERT INTO tarifas_procedimiento (clinica_id,uuid,'.implode(',',$cols).') VALUES (?,UUID(),'.implode(',',array_fill(0,count($cols),'?')).')',[$this->clinica,...$vals]);
        });
    }
    public function estado(string $uuid,int $estado): void {
        $this->tx(function()use($uuid,$estado){$r=$this->buscar($uuid);if(!$r)throw new DomainException('Tarifa no encontrada.');$r['estado']=$estado;$this->validarSolape($r,(int)$r['id_tarifa']);$this->exec('UPDATE tarifas_procedimiento SET estado=? WHERE id_tarifa=? AND clinica_id=?',[$estado,$r['id_tarifa'],$this->clinica]);});
    }
    public function codigoSunatTarifa(int $tarifaId): ?string {
        $tarifa=$this->one('SELECT * FROM tarifas_procedimiento WHERE id_tarifa=? AND clinica_id=? AND (sede_id=? OR sede_id IS NULL)',[$tarifaId,$this->clinica,$this->sede]);
        if(!$tarifa)return null;
        $tipos=array_filter(self::TIPOS,static fn($col)=>!empty($tarifa[$col]));
        if(count($tipos)!==1)return null;
        $tipo=array_key_first($tipos);
        return $this->codigoSunatPrestacion($tipo,(int)$tarifa[$tipos[$tipo]]);
    }
    private function codigoSunatPrestacion(string $tipo,int $item): ?string {
        [$tabla,$pk,,,$extra]=$this->catalogSql($tipo);
        $prestacion=$this->one("SELECT codigo_sunat FROM $tabla WHERE $pk=? AND clinica_id=? AND estado=1 $extra",[$item,$this->clinica]);
        return $prestacion['codigo_sunat']??null;
    }
    public function resolver(string $tipo,int $item,int $fin,string $fecha,?string $modalidad=null): ?array {
        if(!isset(self::TIPOS[$tipo])||!$this->validarFecha($fecha))throw new DomainException('Prestación o fecha inválida.');
        if($tipo==='atencion'&&!$this->one('SELECT id_servicio FROM servicios WHERE id_servicio=? AND clinica_id=? AND sede_id=? AND estado=1 AND deleted_at IS NULL',[$item,$this->clinica,$this->sede]))return null;
        $col=self::TIPOS[$tipo];$r=$this->one("SELECT t.* FROM tarifas_procedimiento t WHERE clinica_id=? AND (sede_id=? OR sede_id IS NULL) AND $col=? AND (financiador_id=? OR financiador_id IS NULL) AND (modalidad_atencion=? OR modalidad_atencion IS NULL) AND estado=1 AND vigencia_desde<=? AND (vigencia_hasta IS NULL OR vigencia_hasta>=?) ORDER BY (financiador_id IS NOT NULL) DESC,(modalidad_atencion IS NOT NULL) DESC,(sede_id IS NOT NULL) DESC,vigencia_desde DESC,id_tarifa DESC LIMIT 1",[$this->clinica,$this->sede,$item,$fin,$modalidad,$fecha,$fecha]);
        if(!$r)return null;
        return $r+['codigo_sunat'=>$this->codigoSunatPrestacion($tipo,$item)]+self::reparto($r['precio'],$r['cobertura'],$r['copago_fijo']);
    }
}
