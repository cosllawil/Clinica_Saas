<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class CatalogoDiagnosticosController extends AuthenticatedDashboardController
{
    public function diagnosticos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $readFilter = static fn(string $key): string => is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
        $filters = ['codigo' => $readFilter('codigo'), 'descripcion' => $readFilter('descripcion')];
        $hasCriteria = $filters['codigo'] !== '' || $filters['descripcion'] !== '';
        $search = $hasCriteria ? $readFilter('search') : '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $diagnosticos = [];
        $totalRegistros = 0;
        $totalPaginas = 1;
        if ($hasCriteria) {
            $where = 'clinica_id = :clinica';
            $params = [':clinica' => (int)($_SESSION['clinica_id'] ?? 0)];
            foreach (['codigo', 'descripcion'] as $field) {
                if ($filters[$field] !== '') {
                    $where .= " AND $field LIKE :$field";
                    $params[":$field"] = '%' . $filters[$field] . '%';
                }
            }
            if ($search !== '') {
                $where .= ' AND (codigo LIKE :q1 OR descripcion LIKE :q2)';
                $params[':q1'] = $params[':q2'] = '%' . $search . '%';
            }
            $st = $db->prepare("SELECT COUNT(*) FROM diagnosticos_cie10 WHERE $where");
            $st->execute($params);
            $totalRegistros = (int)$st->fetchColumn();
            $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
            $page = min($page, $totalPaginas);
            $st = $db->prepare("SELECT * FROM diagnosticos_cie10 WHERE $where ORDER BY descripcion, id_diagnostico LIMIT :limit OFFSET :offset");
            foreach ($params as $k => $value) $st->bindValue($k, $value);
            $st->bindValue(':limit', $limit, PDO::PARAM_INT);
            $st->bindValue(':offset', ($page - 1) * $limit, PDO::PARAM_INT);
            $st->execute();
            $diagnosticos = $st->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $page = 1;
        }
        $activeView = 'diagnosticos';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoDiagnostico(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $diagnosticoData = null;
        if (!empty($_GET['uuid'])) {
            $st = $db->prepare('SELECT * FROM diagnosticos_cie10 WHERE uuid=?');
            $st->execute([$_GET['uuid']]);
            $diagnosticoData = $st->fetch(PDO::FETCH_ASSOC);
        }
        $activeView = 'nuevo_diagnostico';
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarDiagnostico(): void
    {
        header('Content-Type: application/json');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $id = (int)($_POST['id_diagnostico'] ?? 0);
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estado = ((int)($_POST['estado'] ?? 1) === 1) ? 1 : 0;

        if ($codigo === '' || $descripcion === '') {
            echo json_encode(['success' => false, 'message' => 'Complete los campos obligatorios.']);
            return;
        }

        try {
            $q = 'SELECT id_diagnostico FROM diagnosticos_cie10 WHERE codigo=?';
            $p = [$codigo];
            if ($id > 0) {
                $q .= ' AND id_diagnostico<>?';
                $p[] = $id;
            }
            $st = $db->prepare($q);
            $st->execute($p);
            if ($st->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Ya existe un diagnóstico con este código.']);
                return;
            }

            if ($id > 0) {
                $st = $db->prepare('UPDATE diagnosticos_cie10 SET codigo=?,descripcion=?,estado=? WHERE id_diagnostico=?');
                $st->execute([$codigo, $descripcion, $estado, $id]);
            } else {
                $st = $db->prepare('INSERT INTO diagnosticos_cie10 (codigo,descripcion,estado) VALUES (?,?,?)');
                $st->execute([$codigo, $descripcion, $estado]);
            }
            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos.']);
        }
    }

    public function toggleEstadoDiagnostico(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $id = (int)($_POST['id_diagnostico'] ?? 0);
        $nuevo_estado = $_POST['nuevo_estado'] ?? '1';
        if ($id > 0) {
            $st = $db->prepare('UPDATE diagnosticos_cie10 SET estado=? WHERE id_diagnostico=?');
            $st->execute([$nuevo_estado, $id]);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'ID inválido']);
        }
    }

    public function importarDiagnosticos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $file = $_FILES['archivo'] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) $this->redirectImport('No se pudo cargar el archivo.', 'error');
        $extension = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ['xlsx', 'xlsm', 'csv'], true) || (int)$file['size'] > 10 * 1024 * 1024) $this->redirectImport('Selecciona un archivo .xlsx, .xlsm o .csv de máximo 10 MB.', 'error');
        try {
            $rows = $extension === 'csv' ? $this->readDiagnosticCsv($file['tmp_name']) : $this->readDiagnosticXlsx($file['tmp_name']);
            if (!$rows) throw new RuntimeException('El archivo no contiene filas de datos.');
            $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
            if ($clinicaId <= 0) throw new RuntimeException('No se pudo identificar la clínica del usuario.');
            $db = Database::connection(); $db->beginTransaction(); $find = $db->prepare('SELECT id_diagnostico FROM diagnosticos_cie10 WHERE codigo=? AND clinica_id=? LIMIT 1');
            $insert = $db->prepare('INSERT INTO diagnosticos_cie10 (clinica_id,uuid,codigo,descripcion,estado) VALUES (?,?,?,?,?)'); $update = $db->prepare('UPDATE diagnosticos_cie10 SET descripcion=?,estado=? WHERE id_diagnostico=? AND clinica_id=?');
            $new = $updated = $skipped = 0;
            foreach ($rows as $row) { $code = strtoupper(trim((string)($row[0] ?? ''))); $description = trim((string)($row[1] ?? '')); $status = ((int)($row[2] ?? 1) === 0) ? 0 : 1; if ($code === '' || $description === '' || strlen($code) > 15) { $skipped++; continue; } $find->execute([$code, $clinicaId]); $id = $find->fetchColumn(); if ($id) { $update->execute([$description, $status, $id, $clinicaId]); $updated++; } else { $insert->execute([$clinicaId, bin2hex(random_bytes(16)), $code, $description, $status]); $new++; } }
            $db->commit(); $this->redirectImport("Importación completada: {$new} nuevos, {$updated} actualizados y {$skipped} omitidos.", 'success');
        } catch (Throwable $e) { if (isset($db) && $db->inTransaction()) $db->rollBack(); error_log('Importación diagnósticos: ' . $e->getMessage()); $this->redirectImport('No se pudo procesar el archivo. Verifica las columnas codigo, descripcion y estado.', 'error'); }
    }

    private function readDiagnosticCsv(string $path): array
    {
        $h = fopen($path, 'rb');
        if (!$h) throw new RuntimeException('No se pudo leer el archivo CSV.');
        $rows = [];
        $headerChecked = false;
        $delimiter = null;
        while (($line = fgets($h)) !== false) {
            if ($delimiter === null) {
                $sample = preg_replace('/^\xEF\xBB\xBF/', '', $line);
                $counts = [',' => substr_count($sample, ','), ';' => substr_count($sample, ';'), "\t" => substr_count($sample, "\t")];
                arsort($counts);
                $delimiter = (string)array_key_first($counts);
            }
            $row = str_getcsv($line, $delimiter);
            if (count($row) < 2 && str_contains((string)($row[0] ?? ''), ';')) {
                $row = str_getcsv((string)$row[0], ';');
            }
            if (count($row) < 2 && str_contains((string)($row[0] ?? ''), "\t")) {
                $row = str_getcsv((string)$row[0], "\t");
            }
            if (isset($row[0])) $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string)$row[0]);
            if (!$headerChecked) {
                $this->validateDiagnosticHeader($row);
                $headerChecked = true;
                continue;
            }
            $rows[] = $row;
        }
        fclose($h);
        if (!$headerChecked) throw new RuntimeException('El archivo debe contener el encabezado codigo y descripcion.');
        return $rows;
    }

    private function readDiagnosticXlsx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) throw new RuntimeException('xlsx inválido');
        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $sharedDoc = simplexml_load_string($sharedXml);
            $sharedDoc->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            foreach ($sharedDoc->xpath('//x:si') as $item) {
                $parts = $item->xpath('.//x:t');
                $shared[] = implode('', array_map(static fn($part) => (string)$part, $parts ?: []));
            }
        }
        $sheet = simplexml_load_string((string)$zip->getFromName('xl/worksheets/sheet1.xml'));
        $sheet->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $rows = [];
        foreach ($sheet->xpath('//x:sheetData/x:row') ?: [] as $row) {
            $values = [];
            foreach ($row->xpath('./x:c') ?: [] as $cell) {
                $value = '';
                $type = (string)$cell['t'];
                if ($type === 'inlineStr') {
                    $parts = $cell->xpath('.//x:t');
                    $value = implode('', array_map(static fn($part) => (string)$part, $parts ?: []));
                } else {
                    $value = (string)($cell->v ?? '');
                    if ($type === 's') $value = $shared[(int)$value] ?? '';
                }
                $reference = (string)$cell['r'];
                preg_match('/^[A-Z]+/', $reference, $columnMatch);
                if (!empty($columnMatch[0])) $values[$columnMatch[0]] = $value;
            }
            if ($values) $rows[] = [$values['A'] ?? '', $values['B'] ?? '', $values['C'] ?? ''];
        }
        $zip->close();
        if (!$rows) throw new RuntimeException('El archivo debe contener el encabezado codigo y descripcion.');
        $this->validateDiagnosticHeader($rows[0]);
        array_shift($rows);
        return array_values(array_filter($rows, static function (array $row): bool {
            $code = strtolower(trim((string)$row[0]));
            return $code !== '' && !in_array($code, ['codigo', 'código', 'code'], true);
        }));
    }

    private function validateDiagnosticHeader(array $header): void
    {
        $normalize = static function ($value): string {
            $value = trim((string)$value);
            $value = function_exists('iconv') ? (string)iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) : $value;
            return strtolower(preg_replace('/[^a-z0-9]+/', '', $value));
        };
        if ($normalize($header[0] ?? '') !== 'codigo' || $normalize($header[1] ?? '') !== 'descripcion') {
            throw new RuntimeException('Encabezado inválido. Las dos primeras columnas deben ser codigo y descripcion.');
        }
    }

    private function redirectImport(string $message, string $type): never { $_SESSION['diagnosticos_import_message'] = ['message' => $message, 'type' => $type]; header('Location: /Clinica_Saas/diagnosticos'); exit; }
}
