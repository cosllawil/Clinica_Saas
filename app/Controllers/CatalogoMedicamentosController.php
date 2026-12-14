<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/CatalogSearchFilters.php';

require_once __DIR__.'/SunatAssignmentControllerTrait.php';

final class CatalogoMedicamentosController extends AuthenticatedDashboardController
{
    use SunatAssignmentControllerTrait;
    protected function sunatModule(): string { return 'medicamentos'; }

    public function nuevoMedicamento(): void
    {
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        if (!$cid) { AccessResponse::deny(403, 'No tienes permiso para esta operación.'); }
        $medicamentoData = null;
        $uuid = trim((string)($_GET['uuid'] ?? ''));
        if ($uuid !== '') {
            $st = Database::connection()->prepare('SELECT * FROM medicamentos WHERE uuid=? AND clinica_id=? AND deleted_at IS NULL');
            $st->execute([$uuid, $cid]);
            $medicamentoData = $st->fetch(PDO::FETCH_ASSOC);
            if (!$medicamentoData) { http_response_code(404); return; }
        }
        $activeView = 'nuevo_medicamento';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    private function medicamentoValues(array $input): array
    {
        $values = [];
        foreach (['med_CodMed'=>50, 'med_Nombre'=>200, 'med_FormaFarmaceutica'=>100, 'med_Presen'=>120, 'med_Concen'=>100] as $key=>$max) {
            $value = trim((string)($input[$key] ?? ''));
            if (($key === 'med_CodMed' || $key === 'med_Nombre') && $value === '') throw new InvalidArgumentException('Código y nombre son obligatorios.');
            if ((function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : preg_match_all('/./us', $value)) > $max) throw new InvalidArgumentException('Longitud inválida en '.$key.'.');
            $values[] = $value;
        }
        $cost = str_replace(',', '.', trim((string)($input['med_Costo'] ?? '')));
        $stock = trim((string)($input['stock_minimo'] ?? '0'));
        if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $cost) || !preg_match('/^\d+$/D', $stock) || (float)$stock > 2147483647) throw new InvalidArgumentException('Costo o stock mínimo inválido.');
        return array_merge($values, [$cost, (int)$stock]);
    }

    public function guardarMedicamento(): void
    {
        if (isset($_POST['sunat_assignment'])) { $this->sunatAssignment(); return; }
        header('Content-Type: application/json');
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        if (!$cid) { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Sesión no válida.']); return; }
        try {
            $values = $this->medicamentoValues($_POST);
            $prescripcion = (string)($_POST['requiere_receta'] ?? '1');
            if (!in_array($prescripcion, ['0','1'], true)) throw new InvalidArgumentException('Seleccione la condición de venta.');
            $estado = (string)($_POST['estado'] ?? '');
            if (!in_array($estado, ['0','1'], true)) throw new InvalidArgumentException('Seleccione el estado.');
            $uuid = trim((string)($_POST['uuid'] ?? ''));
            $db = Database::connection();
            $updateSunat=BillingPresentation::acceptsSunat($_POST);
            require_once __DIR__.'/../Services/AfectacionFiscal.php';
            [$updateTax,$tax]=AfectacionFiscal::input($_POST,BillingPresentation::showsSunat());
            $sunat=$updateSunat?(new SunatProductCatalog($db))->validate($_POST['codigo_sunat']??null):null;
            if ($uuid !== '') {
                $check = $db->prepare('SELECT id_medicamento FROM medicamentos WHERE uuid=? AND clinica_id=? AND deleted_at IS NULL');
                $check->execute([$uuid,$cid]);
                if (!$check->fetchColumn()) throw new InvalidArgumentException('Medicamento no encontrado.');
                $st = $db->prepare('UPDATE medicamentos SET med_CodMed=?,med_Nombre=?,med_FormaFarmaceutica=?,med_Presen=?,med_Concen=?,med_Costo=?,stock_minimo=?,requiere_receta=?,estado=?,codigo_sunat=CASE WHEN ?=1 THEN ? ELSE codigo_sunat END,afectacion_igv=CASE WHEN ?=1 THEN ? ELSE afectacion_igv END WHERE uuid=? AND clinica_id=? AND deleted_at IS NULL');
                $st->execute(array_merge($values, [(int)$prescripcion,(int)$estado,(int)$updateSunat,$sunat,$updateTax,$tax,$uuid,$cid]));
            } else {
                $st = $db->prepare('INSERT INTO medicamentos (clinica_id,uuid,med_CodMed,med_Nombre,med_FormaFarmaceutica,med_Presen,med_Concen,med_Costo,stock_minimo,requiere_receta,estado,codigo_sunat,afectacion_igv) VALUES (?,UUID(),?,?,?,?,?,?,?,?,?,?,?)');
                $st->execute(array_merge([$cid],$values,[(int)$prescripcion,(int)$estado,$sunat,$tax]));
            }
            echo json_encode(['success'=>true]);
        } catch (InvalidArgumentException $e) { echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
        catch (Throwable $e) { error_log($e->getMessage()); echo json_encode(['success'=>false,'message'=>($e instanceof PDOException && (string)$e->getCode()==='23000')?'Ya existe un medicamento con ese código.':'No se pudo guardar el medicamento.']); }
    }

    public function toggleEstadoMedicamento(): void
    {
        header('Content-Type: application/json');
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        $uuid = trim((string)($_POST['uuid'] ?? ''));
        $estado = (string)($_POST['nuevo_estado'] ?? '');
        if (!$cid || !$uuid || !in_array($estado,['0','1'],true)) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Datos inválidos.']); return; }
        try {
            $db = Database::connection();
            $st = $db->prepare('SELECT id_medicamento FROM medicamentos WHERE uuid=? AND clinica_id=? AND deleted_at IS NULL');
            $st->execute([$uuid,$cid]);
            if (!$st->fetchColumn()) throw new InvalidArgumentException('Medicamento no encontrado.');
            $st = $db->prepare('UPDATE medicamentos SET estado=? WHERE uuid=? AND clinica_id=? AND deleted_at IS NULL');
            $st->execute([(int)$estado,$uuid,$cid]);
            echo json_encode(['success'=>true]);
        } catch (Throwable $e) { error_log($e->getMessage()); echo json_encode(['success'=>false,'message'=>'No se pudo actualizar el medicamento.']); }
    }

    public function importarMedicamentos(): void
    {
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        $file = $_FILES['archivo'] ?? null;
        $type = 'error';
        try {
            if (!$cid || !$file || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) throw new InvalidArgumentException('No se pudo cargar el archivo.');
            if ($file['size'] > 20*1024*1024) throw new InvalidArgumentException('El archivo supera 20 MB.');
            require_once __DIR__.'/../Core/MedicationImport.php';
            $rows = MedicationImport::rows($file['tmp_name'], strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)));
            $db = Database::connection();
            $db->beginTransaction();
            $find = $db->prepare('SELECT id_medicamento,deleted_at,stock_minimo FROM medicamentos WHERE clinica_id=? AND med_CodMed=?');
            $insert = $db->prepare('INSERT INTO medicamentos (clinica_id,uuid,med_CodMed,med_Nombre,med_FormaFarmaceutica,med_Presen,med_Concen,med_Costo,stock_minimo,estado) VALUES (?,UUID(),?,?,?,?,?,?,?,1)');
            $update = $db->prepare('UPDATE medicamentos SET med_Nombre=?,med_FormaFarmaceutica=?,med_Presen=?,med_Concen=?,med_Costo=?,stock_minimo=? WHERE id_medicamento=? AND clinica_id=? AND deleted_at IS NULL');
            $new = $updated = $skipped = 0;
            foreach ($rows as $row) {
                try { $values = $this->medicamentoValues($row); } catch (InvalidArgumentException $e) { $skipped++; continue; }
                $find->execute([$cid,$values[0]]); $existing = $find->fetch(PDO::FETCH_ASSOC);
                if ($existing && $existing['deleted_at'] !== null) { $skipped++; continue; }
                if ($existing) { if (!array_key_exists('stock_minimo',$row)) $values[6]=(int)$existing['stock_minimo']; $update->execute(array_merge(array_slice($values,1),[$existing['id_medicamento'],$cid])); $updated++; }
                else { $insert->execute(array_merge([$cid],$values)); $new++; }
            }
            $db->commit();
            $message = "Importación completada: {$new} nuevos, {$updated} actualizados y {$skipped} omitidos.";
            $type = 'success';
        } catch (Throwable $e) {
            if (isset($db) && $db->inTransaction()) $db->rollBack();
            error_log('Importación medicamentos: '.$e->getMessage());
            $message = $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se pudo importar el archivo.';
        }
        $_SESSION['medicamentos_import_message'] = ['type'=>$type,'message'=>$message];
        header('Location: /Clinica_Saas/medicamentos');
        exit;
    }

    public function medicamentos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        if ($this->renderSunatAssignment()) return;
        $db = Database::connection(); $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        [$filters, $hasCriteria, $search] = CatalogSearchFilters::read($_GET); $page = max(1, (int)($_GET['page'] ?? 1)); $limit = 10; $offset = ($page - 1) * $limit;
        $where = 'm.clinica_id=:clinica_id AND m.deleted_at IS NULL'; $params = [':clinica_id'=>$clinicaId];
        CatalogSearchFilters::apply($where, $params, $filters, $search, 'm.med_CodMed', ['m.med_Nombre']);
        $st=$db->prepare("SELECT COUNT(*) FROM medicamentos m WHERE $where"); foreach($params as $k=>$v)$st->bindValue($k,$v); $st->execute(); $totalRegistros=(int)$st->fetchColumn(); $totalPaginas=max(1,(int)ceil($totalRegistros/$limit));
        $page=min($page,$totalPaginas); $offset=($page-1)*$limit;
        require_once __DIR__.'/../Services/FarmaciaPosService.php';
        $sedeId=(int)($_SESSION['sede_id']??0);
        $stockSql=FarmaciaPosService::availableStockSql(true);
        $st=$db->prepare("SELECT m.*, CASE WHEN m.estado=1 THEN $stockSql ELSE 0 END AS stock_disponible FROM medicamentos m WHERE $where ORDER BY m.med_Nombre LIMIT :limit OFFSET :offset"); $st->bindValue(':stock_sede',$sedeId,PDO::PARAM_INT); foreach($params as $k=>$v)$st->bindValue($k,$v); $st->bindValue(':limit',$limit,PDO::PARAM_INT);$st->bindValue(':offset',$offset,PDO::PARAM_INT);$st->execute(); $medicamentos=$st->fetchAll(PDO::FETCH_ASSOC);
        $sunatNavigationToken = $this->issueAssignmentToken('assignment');
        $activeView='medicamentos'; $hideWelcomeBanner=true; $this->renderDashboard(get_defined_vars());
    }
}
