<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/CatalogSearchFilters.php';

require_once __DIR__.'/SunatAssignmentControllerTrait.php';

final class CatalogoProcedimientosController extends AuthenticatedDashboardController
{
    use SunatAssignmentControllerTrait;
    protected function sunatModule(): string { return 'procedimientos'; }

    public function procedimientos(): void
    {
        if ($this->renderSunatAssignment()) return;
        $sunatNavigationToken = $this->issueAssignmentToken('assignment');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        [$filters, $hasCriteria, $search] = CatalogSearchFilters::read($_GET);
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $where = 'p.clinica_id=:clinica_id';
        $params = [':clinica_id' => $clinicaId];
        CatalogSearchFilters::apply($where, $params, $filters, $search, 'p.codigo', ['p.nombre', 'p.descripcion']);

        $st = $db->prepare("SELECT COUNT(*) FROM procedimientos p WHERE $where");
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->execute();
        $totalRegistros = (int)$st->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $page = min($page, $totalPaginas); $offset = ($page - 1) * $limit;
        $st = $db->prepare("SELECT p.*, c.nombre_comercial as clinica_nombre FROM procedimientos p LEFT JOIN clinicas c ON p.clinica_id=c.id_clinica WHERE $where ORDER BY p.nombre LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':limit', $limit, PDO::PARAM_INT);
        $st->bindValue(':offset', $offset, PDO::PARAM_INT);
        $st->execute();
        $procedimientos = $st->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'procedimientos';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoProcedimiento(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $procedimientoData = null;
        if (!empty($_GET['uuid'])) {
            $st = $db->prepare('SELECT * FROM procedimientos WHERE uuid=? AND clinica_id=?');
            $st->execute([trim($_GET['uuid']), (int)($_SESSION['clinica_id'] ?? 0)]);
            $procedimientoData = $st->fetch(PDO::FETCH_ASSOC);
        }
        $activeView = 'nuevo_procedimiento';
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarProcedimiento(): void
    {
        if (isset($_POST['sunat_assignment'])) { $this->sunatAssignment(); return; }
        header('Content-Type: application/json');
        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesion no valida.']);
            return;
        }
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $cid = (int)$_SESSION['clinica_id'];
        $uuid = trim($_POST['uuid'] ?? '');
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $nombre = trim($_POST['nombre'] ?? '');
        $precioUnitario = (float)str_replace(',', '.', (string)($_POST['PrecioUnitario'] ?? 0));
        $estado = ((int)($_POST['estado'] ?? 1) === 1) ? 1 : 0;

        if ($codigo === '' || $nombre === '' || $precioUnitario <= 0 || !isset($_POST['PrecioUnitario']) || !isset($_POST['estado'])) {
            echo json_encode(['success' => false, 'message' => 'Complete Código, Procedimiento, Costo y Estado.']);
            return;
        }

        try {
            $updateSunat=BillingPresentation::acceptsSunat($_POST);
            require_once __DIR__.'/../Services/AfectacionFiscal.php';
            [$updateTax,$tax]=AfectacionFiscal::input($_POST,BillingPresentation::showsSunat());
            $sunat=$updateSunat?(new SunatProductCatalog($db))->validate($_POST['codigo_sunat']??null):null;
            $q = 'SELECT id_procedimiento FROM procedimientos WHERE codigo=? AND clinica_id=?';
            $p = [$codigo, $cid];
            if ($uuid !== '') {
                $q .= ' AND uuid<>?';
                $p[] = $uuid;
            }
            $st = $db->prepare($q);
            $st->execute($p);
            if ($st->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Ya existe un procedimiento con este codigo.']);
                return;
            }

            if ($uuid !== '') {
                $st = $db->prepare('UPDATE procedimientos SET codigo=?,nombre=?,PrecioUnitario=?,estado=?,codigo_sunat=CASE WHEN ?=1 THEN ? ELSE codigo_sunat END,afectacion_igv=CASE WHEN ?=1 THEN ? ELSE afectacion_igv END WHERE uuid=? AND clinica_id=?');
                $st->execute([$codigo, $nombre, $precioUnitario, $estado, (int)$updateSunat, $sunat,$updateTax,$tax, $uuid, $cid]);
            } else {
                $st = $db->prepare('INSERT INTO procedimientos (clinica_id,uuid,codigo,nombre,PrecioUnitario,estado,codigo_sunat,afectacion_igv) VALUES (?,UUID(),?,?,?,?,?,?)');
                $st->execute([$cid, $codigo, $nombre, $precioUnitario, $estado, $sunat,$tax]);
            }
            echo json_encode(['success' => true]);
        } catch (InvalidArgumentException $e) {
            echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos.']);
        }
    }

    public function importarProcedimientosConPrecio(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $file = $_FILES['archivo'] ?? null;
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        if (!$file || $file['error'] !== UPLOAD_ERR_OK || !$cid) $this->redirectProcedureImport('No se pudo cargar el archivo.', 'error');
        $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        try {
            if ($ext !== 'csv') $this->validateProcedureXlsxHeader($file['tmp_name']);
            $rows = $ext === 'csv' ? $this->readProcedureCsv($file['tmp_name']) : $this->readProcedureXlsxSafe($file['tmp_name']);
            $db = Database::connection();
            $db->beginTransaction();
            $find = $db->prepare('SELECT id_procedimiento FROM procedimientos WHERE clinica_id=? AND codigo=? LIMIT 1');
            $insert = $db->prepare('INSERT INTO procedimientos (clinica_id,uuid,codigo,nombre,PrecioUnitario,estado) VALUES (?,UUID(),?,?,?,1)');
            $update = $db->prepare('UPDATE procedimientos SET nombre=?,PrecioUnitario=?,estado=1 WHERE id_procedimiento=? AND clinica_id=?');
            $new = $updated = $skipped = 0;
            foreach ($rows as $row) {
                $codigo = strtoupper(trim((string)($row[0] ?? '')));
                $nombre = trim((string)($row[1] ?? ''));
                $precio = (float)str_replace(',', '.', preg_replace('/[^0-9,.-]/', '', (string)($row[2] ?? '0')));
                if ($codigo === '' || $nombre === '' || strlen($codigo) > 30) { $skipped++; continue; }
                $nombre = function_exists('mb_substr') ? mb_substr($nombre, 0, 250, 'UTF-8') : substr($nombre, 0, 250);
                $find->execute([$cid, $codigo]);
                $id = $find->fetchColumn();
                if ($id) { $update->execute([$nombre, $precio, $id, $cid]); $updated++; }
                else { $insert->execute([$cid, $codigo, $nombre, $precio]); $new++; }
            }
            $db->commit();
            $this->redirectProcedureImport("Importación completada: {$new} nuevos, {$updated} actualizados y {$skipped} omitidos.", 'success');
        } catch (Throwable $e) {
            if (isset($db) && $db->inTransaction()) $db->rollBack();
            error_log('Importación procedimientos con precio: ' . $e->getMessage());
            $this->redirectProcedureImport('Error técnico: ' . $e->getMessage(), 'error');
        }
    }

    public function importarProcedimientos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $file = $_FILES['archivo'] ?? null; $cid = (int)($_SESSION['clinica_id'] ?? 0);
        if (!$file || $file['error'] !== UPLOAD_ERR_OK || !$cid) $this->redirectProcedureImport('No se pudo cargar el archivo.', 'error');
        $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx','xlsm','csv'], true) || (int)$file['size'] > 10 * 1024 * 1024) $this->redirectProcedureImport('Selecciona un archivo Excel o CSV de máximo 10 MB.', 'error');
        try {
            if ($ext !== 'csv') $this->validateProcedureXlsxHeader($file['tmp_name']);
            $rows = $ext === 'csv' ? $this->readProcedureCsv($file['tmp_name']) : $this->readProcedureXlsxSafe($file['tmp_name']);
            $db = Database::connection(); $db->beginTransaction();
            $find = $db->prepare('SELECT id_procedimiento FROM procedimientos WHERE clinica_id=? AND codigo=? LIMIT 1');
            $insert = $db->prepare('INSERT INTO procedimientos (clinica_id,uuid,codigo,nombre,descripcion,estado) VALUES (?,UUID(),?,?,?,?)');
            $update = $db->prepare('UPDATE procedimientos SET nombre=?,descripcion=?,estado=? WHERE id_procedimiento=? AND clinica_id=?');
            $new=$updated=$skipped=0;
            foreach ($rows as $row) { $code=strtoupper(trim((string)($row[0]??''))); $name=trim((string)($row[1]??'')); $description=trim((string)($row[2]??'')); $rawStatus=trim((string)($row[3]??'')); $status=($rawStatus===''||in_array(strtolower($rawStatus),['1','activo','activa','true','si','sí'],true))?1:0; if($code===''||$name===''||strlen($code)>30){$skipped++;continue;} $name=function_exists('mb_substr')?mb_substr($name,0,250,'UTF-8'):substr($name,0,250); $find->execute([$cid,$code]); $id=$find->fetchColumn(); if($id){$update->execute([$name,$description,$status,$id,$cid]);$updated++;}else{$insert->execute([$cid,$code,$name,$description,$status]);$new++;} }
            $db->commit(); $this->redirectProcedureImport("Importación completada: {$new} nuevos, {$updated} actualizados y {$skipped} omitidos.",'success');
        } catch (Throwable $e) { if(isset($db)&&$db->inTransaction())$db->rollBack(); error_log('Importación procedimientos: '.$e->getMessage()); $this->redirectProcedureImport('Error técnico: '.$e->getMessage(),'error'); }
    }

    private function readProcedureCsv(string $path): array
    {
        $h = fopen($path, 'rb'); if (!$h) throw new RuntimeException('No se pudo leer el archivo CSV.');
        $rows = []; $headerChecked = false; $delimiter = null;
        while (($line = fgets($h)) !== false) {
            $sample = preg_replace('/^\xEF\xBB\xBF/', '', $line);
            if ($delimiter === null) { $counts = [';' => substr_count($sample, ';'), ',' => substr_count($sample, ','), "\t" => substr_count($sample, "\t")]; arsort($counts); $delimiter = (string)array_key_first($counts); }
            $row = str_getcsv($line, $delimiter);
            if (count($row) < 2 && str_contains((string)($row[0] ?? ''), ';')) $row = str_getcsv((string)$row[0], ';');
            if (count($row) < 2 && str_contains((string)($row[0] ?? ''), "\t")) $row = str_getcsv((string)$row[0], "\t");
            if (isset($row[0])) $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string)$row[0]);
            if (!$headerChecked) { $this->validateProcedureHeader($row); $headerChecked = true; continue; }
            $rows[] = $row;
        }
        fclose($h); if (!$headerChecked) throw new RuntimeException('El archivo debe contener encabezado.'); return $rows;
    }

    private function readProcedureXlsx(string $path): array { $zip=new ZipArchive();if($zip->open($path)!==true)throw new RuntimeException('xlsx inválido');$shared=[];$sxXml=$zip->getFromName('xl/sharedStrings.xml');if($sxXml!==false){$sx=simplexml_load_string($sxXml);$sx->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main');foreach($sx->xpath('//x:si') as $si){$parts=$si->xpath('.//x:t');$shared[]=implode('',array_map(static fn($p)=>(string)$p,$parts?:[]));}}$sheet=simplexml_load_string((string)$zip->getFromName('xl/worksheets/sheet1.xml'));$sheet->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main');$rows=[];foreach($sheet->xpath('//x:sheetData/x:row')?:[] as $r){$v=[];foreach($r->xpath('./x:c')?:[] as $c){$t=(string)$c['t'];if($t==='inlineStr'){$p=$c->xpath('.//x:t');$value=implode('',array_map(static fn($x)=>(string)$x,$p?:[]));}else{$value=(string)($c->v??'');if($t==='s')$value=$shared[(int)$value]??'';}preg_match('/^[A-Z]+/',(string)$c['r'],$m);if(!empty($m[0]))$v[$m[0]]=$value;}if($v)$rows[]=[$v['A']??'',$v['B']??'',$v['C']??'',$v['D']??''];}$zip->close();return array_values(array_filter($rows,static fn($r)=>!in_array(strtolower(trim((string)$r[0])),['codigo','código','code'],true))); }

    private function readProcedureXlsxSafe(string $path): array
    {
        $zip = new ZipArchive(); if ($zip->open($path) !== true) throw new RuntimeException('xlsx inválido');
        $ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'; $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) { $sx = simplexml_load_string($sharedXml); $sx->registerXPathNamespace('x', $ns); foreach ($sx->xpath('//x:si') ?: [] as $si) { $si->registerXPathNamespace('x', $ns); $parts = $si->xpath('.//x:t'); $shared[] = implode('', array_map(static fn($v)=>(string)$v, $parts ?: [])); } }
        $sheet = simplexml_load_string((string)$zip->getFromName('xl/worksheets/sheet1.xml')); $sheet->registerXPathNamespace('x', $ns); $rows = [];
        foreach ($sheet->xpath('//x:sheetData/x:row') ?: [] as $row) { $row->registerXPathNamespace('x', $ns); $values = []; foreach ($row->xpath('./x:c') ?: [] as $cell) { $cell->registerXPathNamespace('x', $ns); $type = (string)$cell['t']; if ($type === 'inlineStr') { $parts = $cell->xpath('.//x:t'); $value = implode('', array_map(static fn($v)=>(string)$v, $parts ?: [])); } else { $value = (string)($cell->v ?? ''); if ($type === 's') $value = $shared[(int)$value] ?? ''; } preg_match('/^[A-Z]+/', (string)$cell['r'], $m); if (!empty($m[0])) $values[$m[0]] = $value; } if ($values) $rows[] = [$values['A'] ?? '', $values['B'] ?? '', $values['C'] ?? '', $values['D'] ?? '']; }
        $zip->close(); return array_values(array_filter($rows, static fn($r)=>!in_array(strtolower(trim((string)$r[0])), ['codigo','código','code'], true)));
    }

    private function validateProcedureHeader(array $header): void
    {
        $normalize = static function ($value): string { $value = trim((string)$value); $value = function_exists('iconv') ? (string)iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) : $value; return strtolower(preg_replace('/[^a-z0-9]+/', '', $value)); };
        $first = $normalize($header[0] ?? ''); $second = $normalize($header[1] ?? '');
        if ($first !== 'codigo' || !in_array($second, ['nombre','descripcion'], true)) throw new RuntimeException('Encabezado inválido. Las dos primeras columnas deben ser codigo y nombre.');
    }

    private function validateProcedureXlsxHeader(string $path): void
    {
        $zip = new ZipArchive(); if ($zip->open($path) !== true) throw new RuntimeException('xlsx inválido');
        $shared = []; $xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($xml !== false) { $doc = simplexml_load_string($xml); $doc->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main'); foreach ($doc->xpath('//x:si') ?: [] as $si) { $parts = $si->xpath('.//x:t'); $shared[] = implode('', array_map(static fn($v)=>(string)$v, $parts ?: [])); } }
        $sheet = simplexml_load_string((string)$zip->getFromName('xl/worksheets/sheet1.xml')); $sheet->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main'); $first = $sheet->xpath('//x:sheetData/x:row')[0] ?? null; $values = [];
        if ($first) foreach ($first->xpath('./x:c') ?: [] as $cell) { $value = (string)($cell->v ?? ''); if ((string)$cell['t'] === 's') $value = $shared[(int)$value] ?? ''; preg_match('/^[A-Z]+/', (string)$cell['r'], $m); if (!empty($m[0])) $values[$m[0]] = $value; }
        $zip->close(); $this->validateProcedureHeader([$values['A'] ?? '', $values['B'] ?? '']);
    }

    private function redirectProcedureImport(string $message,string $type): never { $_SESSION['procedimientos_import_message']=['message'=>$message,'type'=>$type];header('Location: /Clinica_Saas/procedimientos');exit; }

    public function toggleEstadoProcedimiento(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $uuid = trim($_POST['uuid'] ?? '');
        $nuevo_estado = $_POST['nuevo_estado'] ?? '1';
        if ($uuid !== '') {
            $st = $db->prepare('UPDATE procedimientos SET estado=? WHERE uuid=? AND clinica_id=?');
            $st->execute([$nuevo_estado, $uuid, (int)($_SESSION['clinica_id'] ?? 0)]);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'ID inválido']);
        }
    }
}
