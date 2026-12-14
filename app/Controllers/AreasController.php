<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Services/CatalogoCodigoService.php';

final class AreasController extends AuthenticatedDashboardController
{
    public function areas(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $whereSql = 'a.clinica_id = :clinica_id AND a.sede_id = :sede_id AND a.deleted_at IS NULL';
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];

        if ($search !== '') {
            $whereSql .= ' AND (a.codigo LIKE :search1 OR a.nombre LIKE :search2 OR a.descripcion LIKE :search3)';
            $searchPattern = '%' . $search . '%';
            $params[':search1'] = $searchPattern;
            $params[':search2'] = $searchPattern;
            $params[':search3'] = $searchPattern;
        }

        $stmtCount = $db->prepare("SELECT COUNT(*) FROM areas a WHERE $whereSql");
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $totalRegistros = (int)$stmtCount->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $stmt = $db->prepare("
            SELECT a.*, c.nombre_comercial AS clinica_nombre
            FROM areas a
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
        $areas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'areas';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevaArea(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $areaData = null;
        if (!empty($_GET['uuid'])) {
            $stmt = $db->prepare('SELECT * FROM areas WHERE uuid = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL');
            $stmt->execute([trim((string)$_GET['uuid']), $clinicaId, $sedeId]);
            $areaData = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        $stmtEstados = $db->query('SELECT id_estado, nombre, valor FROM estado ORDER BY id_estado ASC');
        $estadosArea = $stmtEstados->fetchAll(PDO::FETCH_ASSOC);
        $codigoNuevo = $areaData ? '' : CatalogoCodigoService::siguiente($db, 'areas', $clinicaId, $sedeId);
        $activeView = 'nueva_area';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarArea(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'message' => 'Seleccione una sede antes de registrar areas.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)$_SESSION['clinica_id'];
        $sedeId = (int)$_SESSION['sede_id'];
        $idArea = !empty($_POST['id_area']) ? (int)$_POST['id_area'] : 0;
        $codigo = strtoupper(trim((string)($_POST['codigo'] ?? '')));
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        $estado = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;
        $estado = $estado === 1 ? 1 : 0;

        if (($idArea > 0 && $codigo === '') || $nombre === '') {
            echo json_encode(['success' => false, 'message' => 'El codigo y el nombre del area son obligatorios.']);
            return;
        }

        try {
            if ($idArea > 0) {
                $sqlCheck = 'SELECT id_area FROM areas WHERE codigo = ? AND clinica_id = ? AND sede_id = ?';
                $paramsCheck = [$codigo, $clinicaId, $sedeId];
                $sqlCheck .= ' AND id_area <> ?';
                $paramsCheck[] = $idArea;
                $stmtCheck = $db->prepare($sqlCheck);
                $stmtCheck->execute($paramsCheck);
                if ($stmtCheck->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe un area con este codigo en la sede seleccionada.']);
                    return;
                }
            }

            if ($idArea > 0) {
                $stmt = $db->prepare('UPDATE areas SET codigo = ?, nombre = ?, descripcion = ?, estado = ? WHERE id_area = ? AND clinica_id = ? AND sede_id = ?');
                $stmt->execute([$codigo, $nombre, $descripcion, $estado, $idArea, $clinicaId, $sedeId]);
            } else {
                $stmt = $db->prepare('INSERT INTO areas (clinica_id, sede_id, uuid, codigo, nombre, descripcion, estado) VALUES (?, ?, UUID(), ?, ?, ?, ?)');
                $codigo = CatalogoCodigoService::insertar($db, 'areas', $clinicaId, $sedeId,
                    static fn(string $nuevo) => $stmt->execute([$clinicaId, $sedeId, $nuevo, $nombre, $descripcion, $estado]));
            }

            echo json_encode(['success' => true, 'codigo' => $codigo]);
        } catch (\PDOException $e) {
            error_log('Error al guardar area: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error de base de datos al guardar el area.']);
        }
    }

    public function toggleEstadoArea(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'error' => 'Sesion no valida.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $clinicaId = (int)$_SESSION['clinica_id'];
        $sedeId = (int)$_SESSION['sede_id'];
        $idArea = (int)($_POST['id_area'] ?? 0);
        $nuevoEstado = (int)($_POST['nuevo_estado'] ?? 0);
        $nuevoEstado = $nuevoEstado === 1 ? 1 : 0;

        if ($idArea <= 0) {
            echo json_encode(['success' => false, 'error' => 'Area no valida.']);
            return;
        }

        try {
            $stmt = $db->prepare('UPDATE areas SET estado = ? WHERE id_area = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL');
            $stmt->execute([$nuevoEstado, $idArea, $clinicaId, $sedeId]);

            if ($stmt->rowCount() === 0) {
                echo json_encode(['success' => false, 'error' => 'No se encontro el area seleccionada.']);
                return;
            }

            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al actualizar estado de area: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'No se pudo actualizar el estado del area.']);
        }
    }
}
