<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__.'/SunatAssignmentControllerTrait.php';
require_once __DIR__ . '/../Services/CatalogoCodigoService.php';

final class EspecialidadesController extends AuthenticatedDashboardController
{
    use SunatAssignmentControllerTrait;
    protected function sunatModule(): string { return 'especialidades'; }

    public function especialidades(): void
    {
        if ($this->renderSunatAssignment()) return;
        $sunatNavigationToken = $this->issueAssignmentToken('assignment');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $search = trim((string)($_GET['search'] ?? ''));
        $filters = [
            'codigo' => trim((string)($_GET['codigo'] ?? '')),
            'especialidad_id' => trim((string)($_GET['especialidad_id'] ?? '')),
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $whereSql = 'a.clinica_id = :clinica_id AND a.deleted_at IS NULL';
        $params = [':clinica_id' => $clinicaId];

        if ($filters['codigo'] !== '') {
            $whereSql .= ' AND a.codigo LIKE :codigo';
            $params[':codigo'] = '%' . $filters['codigo'] . '%';
        }

        if ($filters['especialidad_id'] !== '') {
            $whereSql .= ' AND a.id_especialidad = :especialidad_id';
            $params[':especialidad_id'] = ctype_digit($filters['especialidad_id']) ? (int)$filters['especialidad_id'] : 0;
        }

        $catalogoStmt = $db->prepare('SELECT id_especialidad, nombre FROM especialidades WHERE clinica_id = ? AND deleted_at IS NULL ORDER BY nombre, id_especialidad');
        $catalogoStmt->execute([$clinicaId]);
        $especialidadesFiltro = $catalogoStmt->fetchAll(PDO::FETCH_ASSOC);

        if (!array_filter($filters, static fn($v) => $v !== '')) {
            $whereSql .= ' AND 1=0';
        }
        if ($search !== '') {
            $whereSql .= ' AND (a.codigo LIKE :search1 OR a.nombre LIKE :search2 OR a.descripcion LIKE :search3 OR a.codigo_sunat LIKE :search4)';
            $searchPattern = '%' . $search . '%';
            $params[':search1'] = $searchPattern;
            $params[':search2'] = $searchPattern;
            $params[':search3'] = $searchPattern;
            $params[':search4'] = $searchPattern;
        }

        $stmtCount = $db->prepare("SELECT COUNT(*) FROM especialidades a WHERE $whereSql");
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $totalRegistros = (int)$stmtCount->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $page = min($page, $totalPaginas);
        $offset = ($page - 1) * $limit;
        $stmt = $db->prepare("
            SELECT a.*, c.nombre_comercial AS clinica_nombre
            FROM especialidades a
            LEFT JOIN clinicas c ON a.clinica_id = c.id_clinica
            WHERE $whereSql
            ORDER BY a.nombre ASC
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $especialidades = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'especialidades';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevaEspecialidad(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $especialidadData = null;
        $uuid = $_GET['uuid'] ?? '';
        if ($uuid !== '') {
            $stmt = $db->prepare('SELECT * FROM especialidades WHERE uuid = ? AND clinica_id = ? AND deleted_at IS NULL');
            $stmt->execute([$uuid, $clinicaId]);
            $especialidadData = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        $codigoNuevo = $especialidadData ? '' : CatalogoCodigoService::siguiente($db, 'especialidades', $clinicaId);
        $stmtEstados = $db->query('SELECT id_estado, nombre, valor FROM estado ORDER BY id_estado ASC');
        $estadosEspecialidad = $stmtEstados->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'nueva_especialidad';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarEspecialidad(): void
    {
        if (isset($_POST['sunat_assignment'])) { $this->sunatAssignment(); return; }
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesión no válida.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)$_SESSION['clinica_id'];
        $idEspecialidad = !empty($_POST['id_especialidad']) ? (int)$_POST['id_especialidad'] : 0;
        $codigo = strtoupper(trim((string)($_POST['codigo'] ?? '')));
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        $estado = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;
        $estado = $estado === 1 ? 1 : 0;

        if ($nombre === '' || ($idEspecialidad > 0 && $codigo === '')) {
            echo json_encode(['success' => false, 'message' => 'El código y el nombre de la especialidad son obligatorios.']);
            return;
        }

        try {
            $updateSunat=BillingPresentation::acceptsSunat($_POST);
            require_once __DIR__.'/../Services/AfectacionFiscal.php';
            [$updateTax,$tax]=AfectacionFiscal::input($_POST,BillingPresentation::showsSunat());
            if ($updateTax) {
                $db->beginTransaction();
                AfectacionFiscal::lockClinic($db,$clinicaId);
                $conflict=AfectacionFiscal::conflict($db,$clinicaId,0,'consulta',$idEspecialidad,$tax);
                if($conflict!==null) { echo json_encode($conflict); return; }
            }
            $sunat=$updateSunat?(new SunatProductCatalog($db))->validate($_POST['codigo_sunat']??null):null;
            if ($idEspecialidad > 0) {
                $stmtCheck = $db->prepare('SELECT id_especialidad FROM especialidades WHERE codigo = ? AND clinica_id = ? AND id_especialidad <> ?');
                $stmtCheck->execute([$codigo, $clinicaId, $idEspecialidad]);
                if ($stmtCheck->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe una especialidad con este código.']);
                    return;
                }
                $stmt = $db->prepare('UPDATE especialidades SET codigo = ?, nombre = ?, descripcion = ?, estado = ?, codigo_sunat = CASE WHEN ? = 1 THEN ? ELSE codigo_sunat END,afectacion_igv=CASE WHEN ?=1 THEN ? ELSE afectacion_igv END WHERE id_especialidad = ? AND clinica_id = ? AND deleted_at IS NULL');
                $stmt->execute([$codigo, $nombre, $descripcion, $estado, (int)$updateSunat, $sunat,$updateTax,$tax, $idEspecialidad, $clinicaId]);
            } else {
                $stmt = $db->prepare('INSERT INTO especialidades (uuid, clinica_id, codigo, nombre, descripcion, estado, codigo_sunat,afectacion_igv) VALUES (UUID(), ?, ?, ?, ?, ?, ?,?)');
                $codigo = CatalogoCodigoService::insertar($db, 'especialidades', $clinicaId, null,
                    static fn(string $nuevo) => $stmt->execute([$clinicaId, $nuevo, $nombre, $descripcion, $estado, $sunat,$tax]));
            }

            if ($db->inTransaction()) $db->commit();
            echo json_encode(['success' => true, 'codigo' => $codigo]);
        } catch (InvalidArgumentException $e) {
            echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
        } catch (\PDOException $e) {
            error_log('Error al guardar especialidad: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error de base de datos al guardar la especialidad.']);
        } finally {
            if ($db->inTransaction()) $db->rollBack();
        }
    }

    public function toggleEstadoEspecialidad(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'error' => 'Sesion no valida.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)$_SESSION['clinica_id'];
        $idEspecialidad = (int)($_POST['id_especialidad'] ?? 0);
        $nuevoEstado = (int)($_POST['nuevo_estado'] ?? 0);
        $nuevoEstado = $nuevoEstado === 1 ? 1 : 0;

        if ($idEspecialidad <= 0) {
            echo json_encode(['success' => false, 'error' => 'Especialidad no valida.']);
            return;
        }

        try {
            $stmt = $db->prepare('UPDATE especialidades SET estado = ? WHERE id_especialidad = ? AND clinica_id = ? AND deleted_at IS NULL');
            $stmt->execute([$nuevoEstado, $idEspecialidad, $clinicaId]);

            if ($stmt->rowCount() === 0) {
                echo json_encode(['success' => false, 'error' => 'No se encontro la especialidad seleccionada.']);
                return;
            }

            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al cambiar estado de especialidad: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Error de base de datos al cambiar el estado.']);
        }
    }
}
