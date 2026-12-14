<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/CatalogSearchFilters.php';

require_once __DIR__.'/SunatAssignmentControllerTrait.php';

final class CatalogoInsumosController extends AuthenticatedDashboardController
{
    use SunatAssignmentControllerTrait;
    protected function sunatModule(): string { return 'insumos'; }

    public function nuevoInsumo(): void
    {
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        if (!$cid) { AccessResponse::deny(403, 'No tienes permiso para esta operación.'); }
        $insumoData = null;
        $uuid = trim((string)($_GET['uuid'] ?? ''));
        $codigo = trim((string)($_GET['codigo'] ?? ''));
        if ($uuid !== '' || $codigo !== '') {
            $st = Database::connection()->prepare($uuid !== '' ? 'SELECT * FROM insumos WHERE uuid=? AND clinica_id=? LIMIT 1' : 'SELECT * FROM insumos WHERE ins_CodIns=? AND clinica_id=? LIMIT 1');
            $st->execute([$uuid !== '' ? $uuid : $codigo, $cid]);
            $insumoData = $st->fetch(PDO::FETCH_ASSOC);
            if (!$insumoData) { http_response_code(404); return; }
        } elseif (str_ends_with(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/editar')) {
            http_response_code(404); return;
        }
        $activeView = 'nuevo_insumo';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarInsumo(): void
    {
        if (isset($_POST['sunat_assignment'])) { $this->sunatAssignment(); return; }
        header('Content-Type: application/json; charset=UTF-8');
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        if (!$cid) { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Sesión no válida.']); return; }
        $field = null;
        try {
            $values = [];
            foreach (['ins_CodIns'=>['Código',50], 'ins_Nombre'=>['Insumo',200], 'ins_FormaFarmaceutica'=>['Forma farmacéutica',100], 'ins_Costo'=>['Costo',0], 'stock_minimo'=>['Stock mínimo',0]] as $field=>[$label,$max]) {
                $raw = $_POST[$field] ?? '';
                $value = is_scalar($raw) ? trim((string)$raw) : '';
                if ($value === '') throw new InvalidArgumentException('Por favor, ingresa el campo '.$label.'.');
                if ($max && (function_exists('mb_strlen') ? mb_strlen($value,'UTF-8') : preg_match_all('/./us',$value)) > $max) throw new InvalidArgumentException('Longitud inválida en '.$label.'.');
                if ($field === 'ins_Costo' && !preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $value)) throw new InvalidArgumentException('Costo inválido.');
                if ($field === 'stock_minimo' && (!preg_match('/^\d+$/D',$value) || (float)$value > 2147483647)) throw new InvalidArgumentException('Stock mínimo inválido.');
                $values[$field] = $value;
            }
            foreach (['ins_Presen'=>120,'ins_Concen'=>100] as $field=>$max) {
                $raw = $_POST[$field] ?? '';
                if (!is_scalar($raw)) throw new InvalidArgumentException('Valor inválido.');
                $value = trim((string)$raw);
                if ((function_exists('mb_strlen') ? mb_strlen($value,'UTF-8') : preg_match_all('/./us',$value)) > $max) throw new InvalidArgumentException('Longitud inválida.');
                $values[$field] = $value;
            }
            $field = 'estado';
            $estado = $_POST['estado'] ?? '';
            if (!in_array($estado,['0','1'],true)) throw new InvalidArgumentException('Seleccione el estado.');
            $field = null;
            $uuid = trim((string)($_POST['uuid'] ?? ''));
            $db = Database::connection();
            $updateSunat=BillingPresentation::acceptsSunat($_POST);
            require_once __DIR__.'/../Services/AfectacionFiscal.php';
            [$updateTax,$tax]=AfectacionFiscal::input($_POST,BillingPresentation::showsSunat());
            $sunat=$updateSunat?(new SunatProductCatalog($db))->validate($_POST['codigo_sunat']??null):null;
            $args = [$values['ins_CodIns'],$values['ins_Nombre'],$values['ins_FormaFarmaceutica'],$values['ins_Presen'],$values['ins_Concen'],$values['ins_Costo'],(int)$values['stock_minimo'],(int)$estado,$sunat];
            if ($uuid !== '') {
                $check = $db->prepare('SELECT id_insumo FROM insumos WHERE uuid=? AND clinica_id=?');
                $check->execute([$uuid,$cid]);
                if (!$check->fetchColumn()) throw new InvalidArgumentException('Insumo no encontrado.');
                $st = $db->prepare('UPDATE insumos SET ins_CodIns=?,ins_Nombre=?,ins_FormaFarmaceutica=?,ins_Presen=?,ins_Concen=?,ins_Costo=?,stock_minimo=?,estado=?,codigo_sunat=CASE WHEN ?=1 THEN ? ELSE codigo_sunat END,afectacion_igv=CASE WHEN ?=1 THEN ? ELSE afectacion_igv END WHERE uuid=? AND clinica_id=?');
                $st->execute(array_merge(array_slice($args,0,-1),[(int)$updateSunat,$sunat,$updateTax,$tax,$uuid,$cid]));
            } else {
                $st = $db->prepare('INSERT INTO insumos (uuid,clinica_id,ins_CodIns,ins_Nombre,ins_FormaFarmaceutica,ins_Presen,ins_Concen,ins_Costo,stock_minimo,estado,codigo_sunat,afectacion_igv) VALUES (UUID(),?,?,?,?,?,?,?,?,?,?,?)');
                $st->execute(array_merge([$cid],$args,[$tax]));
            }
            echo json_encode(['success'=>true]);
        } catch (InvalidArgumentException $e) {
            echo json_encode(['success'=>false,'message'=>$e->getMessage(),'field'=>$field]);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $duplicate = $e instanceof PDOException && (int)($e->errorInfo[1] ?? 0) === 1062;
            echo json_encode(['success'=>false,'message'=>$duplicate?'Ya existe un insumo con ese código.':'No se pudo guardar el insumo.','field'=>$duplicate?'ins_CodIns':null]);
        }
    }

    public function toggleEstadoInsumo(): void { require_once __DIR__.'/../Core/Database.php'; $db=Database::connection();$st=$db->prepare('UPDATE insumos SET estado=? WHERE uuid=? AND clinica_id=?');$st->execute([(int)($_POST['nuevo_estado']??0),trim($_POST['uuid']??''),(int)($_SESSION['clinica_id']??0)]);echo json_encode(['success'=>true]); }

    public function metaInsumo(): void { header('Content-Type: application/json'); require_once __DIR__.'/../Core/Database.php'; $st=Database::connection()->prepare('SELECT id_insumo,uuid,estado FROM insumos WHERE clinica_id=? AND ins_CodIns=? LIMIT 1'); $st->execute([(int)($_SESSION['clinica_id']??0),trim($_GET['codigo']??'')]); echo json_encode($st->fetch(PDO::FETCH_ASSOC) ?: ['success'=>false]); }

    public function importarInsumos(): void
    {
        require_once __DIR__ . '/../Core/Database.php'; $file=$_FILES['archivo']??null; $cid=(int)($_SESSION['clinica_id']??0);
        if ($file && $file['error'] === UPLOAD_ERR_OK) { try { $extCheck = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION)); if ($extCheck === 'csv') $this->validateInsumoCsvHeaderRaw($file['tmp_name']); else $this->validateInsumoXlsxHeaderRaw($file['tmp_name']); } catch (Throwable $e) { $this->redirectInsumoImport($e->getMessage(), 'error'); } }
        if(!$file||$file['error']!==UPLOAD_ERR_OK||!$cid)$this->redirectInsumoImport('No se pudo cargar el archivo.','error');
        $ext=strtolower(pathinfo((string)$file['name'],PATHINFO_EXTENSION)); if(!in_array($ext,['xlsx','xlsm','csv'],true)||(int)$file['size']>10*1024*1024)$this->redirectInsumoImport('Selecciona un archivo Excel o CSV de máximo 10 MB.','error');
        try{$rows=$ext==='csv'?$this->readInsumoCsv($file['tmp_name']):$this->readInsumoXlsx($file['tmp_name']);$db=Database::connection();$db->beginTransaction();$find=$db->prepare('SELECT id_insumo FROM insumos WHERE clinica_id=? AND ins_CodIns=? LIMIT 1');$up=$db->prepare('UPDATE insumos SET ins_Nombre=?,ins_FormaFarmaceutica=?,ins_Presen=?,ins_Concen=?,ins_Costo=?,estado=1 WHERE id_insumo=? AND clinica_id=?');$in=$db->prepare('INSERT INTO insumos (uuid,clinica_id,ins_CodIns,ins_Nombre,ins_FormaFarmaceutica,ins_Presen,ins_Concen,ins_Costo,estado) VALUES (UUID(),?,?,?,?,?,?,?,1)');$new=$updated=$skipped=0;foreach($rows as $r){$code=trim((string)($r[0]??''));$name=trim((string)($r[1]??''));if($code===''||$name===''){$skipped++;continue;}$name=function_exists('mb_substr')?mb_substr($name,0,200,'UTF-8'):substr($name,0,200);$form=trim((string)($r[2]??''));$pres=trim((string)($r[3]??''));$conc=trim((string)($r[4]??''));$cost=(float)str_replace(',','.',preg_replace('/[^0-9,.-]/','',(string)($r[5]??0)));$find->execute([$cid,$code]);$id=$find->fetchColumn();if($id){$up->execute([$name,$form,$pres,$conc,$cost,$id,$cid]);$updated++;}else{$in->execute([$cid,$code,$name,$form,$pres,$conc,$cost]);$new++;}}$db->commit();$this->redirectInsumoImport("Importación completada: {$new} nuevos, {$updated} actualizados y {$skipped} omitidos.",'success');}catch(Throwable $e){if(isset($db)&&$db->inTransaction())$db->rollBack();error_log('Importación insumos: '.$e->getMessage());$this->redirectInsumoImport('Error técnico: '.$e->getMessage(),'error');}
    }

    private function readInsumoCsv(string $path): array{$h=fopen($path,'rb');$rows=[];$first=true;while(($line=fgets($h))!==false){$d=substr_count($line,';')>substr_count($line,',')?';':',';$r=str_getcsv($line,$d);if($first){$first=false;continue;}$rows[]=$r;}fclose($h);return $rows;}

    private function readInsumoXlsx(string $path): array{$zip=new ZipArchive();if($zip->open($path)!==true)throw new RuntimeException('xlsx inválido');$ns='http://schemas.openxmlformats.org/spreadsheetml/2006/main';$shared=[];$sxXml=$zip->getFromName('xl/sharedStrings.xml');if($sxXml!==false){$sx=simplexml_load_string($sxXml);$sx->registerXPathNamespace('x',$ns);foreach($sx->xpath('//x:si')?:[] as $si){$si->registerXPathNamespace('x',$ns);$p=$si->xpath('.//x:t');$shared[]=implode('',array_map(static fn($v)=>(string)$v,$p?:[]));}}$sheet=simplexml_load_string((string)$zip->getFromName('xl/worksheets/sheet1.xml'));$sheet->registerXPathNamespace('x',$ns);$rows=[];foreach($sheet->xpath('//x:sheetData/x:row')?:[] as $row){$row->registerXPathNamespace('x',$ns);$v=[];foreach($row->xpath('./x:c')?:[] as $c){$c->registerXPathNamespace('x',$ns);$t=(string)$c['t'];if($t==='inlineStr'){$p=$c->xpath('.//x:t');$value=implode('',array_map(static fn($x)=>(string)$x,$p?:[]));}else{$value=(string)($c->v??'');if($t==='s')$value=$shared[(int)$value]??'';}preg_match('/^[A-Z]+/',(string)$c['r'],$m);if(!empty($m[0]))$v[$m[0]]=$value;}if($v)$rows[]=[$v['A']??'',$v['B']??'',$v['C']??'',$v['D']??'',$v['E']??'',$v['F']??''];}$zip->close();return array_values(array_filter($rows,static fn($r)=>!in_array(strtolower(trim((string)$r[0])),['ins_codins','codigo','código'],true)));}

    private function validateInsumoHeader(array $header): void { if(count($header)<2&&isset($header[0])){$raw=(string)$header[0];foreach(['; ',',','\t','|'] as $sep){if(str_contains($raw,$sep)){$header=str_getcsv($raw,$sep);break;}}} $normalize=static function($v): string { $v=trim((string)$v); $v=function_exists('iconv')?(string)iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$v):$v; return strtolower(preg_replace('/[^a-z0-9]+/','',$v)); }; $first=$normalize($header[0]??''); $second=$normalize($header[1]??''); $validFirst=in_array($first,['inscodins','inscodigo','codigo','codinsumo','codigoinsumo'],true)||str_contains($first,'cod'); $validSecond=in_array($second,['insnombre','nombre','descripcion','descripcioninsumo'],true)||str_contains($second,'nom')||str_contains($second,'desc'); if(!$validFirst||!$validSecond) throw new RuntimeException('Encabezado inválido. Las dos primeras columnas deben identificar código y nombre del insumo.'); }

    private function validateInsumoCsvHeader(string $path): void { $h=fopen($path,'rb'); if(!$h)throw new RuntimeException('No se pudo leer el CSV.'); $line=fgets($h); fclose($h); if($line===false)throw new RuntimeException('El CSV debe tener encabezado.'); $line=preg_replace('/^\xEF\xBB\xBF/','',$line); $counts=[';' => substr_count($line,';'),',' => substr_count($line,','),"\t" => substr_count($line,"\t")]; arsort($counts); $d=(string)array_key_first($counts); $this->validateInsumoHeader(str_getcsv($line,$d)); }

    private function validateInsumoXlsxHeader(string $path): void { $zip=new ZipArchive(); if($zip->open($path)!==true)throw new RuntimeException('xlsx inválido'); $shared=[];$xml=$zip->getFromName('xl/sharedStrings.xml');if($xml!==false){$d=simplexml_load_string($xml);$d->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main');foreach($d->xpath('//x:si')?:[] as $si){$p=$si->xpath('.//x:t');$shared[]=implode('',array_map(static fn($v)=>(string)$v,$p?:[]));}}$sheet=simplexml_load_string((string)$zip->getFromName('xl/worksheets/sheet1.xml'));$sheet->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main');$row=$sheet->xpath('//x:sheetData/x:row')[0]??null;$v=[];if($row)foreach($row->xpath('./x:c')?:[] as $c){$c->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main');$type=(string)$c['t'];if($type==='inlineStr'){$parts=$c->xpath('.//x:t');$x=implode('',array_map(static fn($p)=>(string)$p,$parts?:[]));}else{$x=(string)($c->v??'');if($type==='s')$x=$shared[(int)$x]??'';}preg_match('/^[A-Z]+/',(string)$c['r'],$m);if(!empty($m[0]))$v[$m[0]]=$x;}$zip->close();$this->validateInsumoHeader([$v['A']??'',$v['B']??'']);}

    private function validateInsumoCsvHeaderRaw(string $path): void { $raw=(string)file_get_contents($path); if(substr($raw,0,2)==="\xFF\xFE"||substr($raw,0,2)==="\xFE\xFF")$raw=(string)mb_convert_encoding($raw,'UTF-8','UTF-16'); $raw=strtolower($raw); if(!str_contains($raw,'ins_codins')||!str_contains($raw,'ins_nombre')) throw new RuntimeException('Encabezado inválido. Las dos primeras columnas deben ser ins_CodIns e ins_Nombre.'); }

    private function validateInsumoXlsxHeaderRaw(string $path): void { $zip=new ZipArchive(); if($zip->open($path)!==true)throw new RuntimeException('xlsx inválido'); $sheet=(string)$zip->getFromName('xl/worksheets/sheet1.xml'); $shared=(string)$zip->getFromName('xl/sharedStrings.xml'); $zip->close(); $raw=strtolower($sheet.' '.$shared); if(!str_contains($raw,'ins_codins')||!str_contains($raw,'ins_nombre')) throw new RuntimeException('Encabezado inválido. Las dos primeras columnas deben ser ins_CodIns e ins_Nombre.'); }

    private function redirectInsumoImport(string $message,string $type):never{$_SESSION['insumos_import_message']=['message'=>$message,'type'=>$type];header('Location: /Clinica_Saas/insumos');exit;}

    public function insumos(): void
    {
        if ($this->renderSunatAssignment()) return;
        $sunatNavigationToken = $this->issueAssignmentToken('assignment');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection(); $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        [$filters, $hasCriteria, $search] = CatalogSearchFilters::read($_GET); $page = max(1, (int)($_GET['page'] ?? 1)); $limit = 10; $offset = ($page - 1) * $limit;
        $where = 'i.clinica_id=:clinica_id'; $params = [':clinica_id'=>$clinicaId];
        CatalogSearchFilters::apply($where, $params, $filters, $search, 'i.ins_CodIns', ['i.ins_Nombre']);
        $st=$db->prepare("SELECT COUNT(*) FROM insumos i WHERE $where"); foreach($params as $k=>$v)$st->bindValue($k,$v); $st->execute(); $totalRegistros=(int)$st->fetchColumn(); $totalPaginas=max(1,(int)ceil($totalRegistros/$limit));
        $page=min($page,$totalPaginas); $offset=($page-1)*$limit;
        $st=$db->prepare("SELECT i.* FROM insumos i WHERE $where ORDER BY i.ins_Nombre LIMIT :limit OFFSET :offset"); foreach($params as $k=>$v)$st->bindValue($k,$v); $st->bindValue(':limit',$limit,PDO::PARAM_INT);$st->bindValue(':offset',$offset,PDO::PARAM_INT);$st->execute();$insumos=$st->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__.'/../Services/AtencionInsumosService.php';
        $stockPorInsumo=(new AtencionInsumosService($db))->availableStock($clinicaId,(int)($_SESSION['sede_id']??0),array_column($insumos,'id_insumo'));
        foreach ($insumos as &$insumo) { $insumo['stock_disponible']=(int)$insumo['estado']===1 ? ($stockPorInsumo[$insumo['id_insumo']]??'0') : '0'; }
        unset($insumo);
        $activeView='insumos'; $hideWelcomeBanner=true; $this->renderDashboard(get_defined_vars());
    }
}
