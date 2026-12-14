<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Services/CatalogoCodigoService.php';

final class ConsultoriosController extends AuthenticatedDashboardController
{
    public function consultorios(): void
    {
        require_once __DIR__ . '/../Core/Database.php';

        $db = Database::connection();
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $where = 'co.clinica_id = :clinica_id AND co.sede_id = :sede_id AND co.deleted_at IS NULL';
        $params = [
            ':clinica_id' => $clinicaId,
            ':sede_id' => $sedeId,
        ];

        if ($search !== '') {
            $where .= ' AND (co.codigo LIKE :q1 OR co.nombre LIKE :q2 OR s.nombre LIKE :q3)';
            $query = '%' . $search . '%';
            $params[':q1'] = $query;
            $params[':q2'] = $query;
            $params[':q3'] = $query;
        }

        $stmt = $db->prepare("SELECT COUNT(*) FROM consultorios co LEFT JOIN servicios s ON co.servicio_id = s.id_servicio WHERE {$where}");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        $totalRegistros = (int) $stmt->fetchColumn();
        $totalPaginas = max(1, (int) ceil($totalRegistros / $limit));
        $stmt = $db->prepare("
            SELECT co.*, s.nombre AS servicio_nombre, c.nombre_comercial AS clinica_nombre
            FROM consultorios co
            LEFT JOIN servicios s ON co.servicio_id = s.id_servicio
            LEFT JOIN clinicas c ON co.clinica_id = c.id_clinica
            WHERE {$where}
            ORDER BY co.nombre
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $consultorios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'consultorios';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoConsultorio(): void
    {
        require_once __DIR__ . '/../Core/Database.php';

        $db = Database::connection();
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $consultorioData = null;

        if (!empty($_GET['uuid'])) {
            $stmt = $db->prepare('SELECT * FROM consultorios WHERE uuid = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL');
            $stmt->execute([trim((string)$_GET['uuid']), $clinicaId, $sedeId]);
            $consultorioData = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        $stmt = $db->prepare('SELECT id_servicio, codigo, nombre FROM servicios WHERE clinica_id = ? AND sede_id = ? AND deleted_at IS NULL ORDER BY nombre');
        $stmt->execute([$clinicaId, $sedeId]);
        $serviciosConsultorio = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $estadosConsultorio = $db->query('SELECT valor, nombre FROM estado ORDER BY id_estado')->fetchAll(PDO::FETCH_ASSOC);
        $codigoNuevo = $consultorioData ? '' : CatalogoCodigoService::siguiente($db, 'consultorios', $clinicaId, $sedeId);
        $activeView = 'nuevo_consultorio';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarConsultorio(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesión no válida.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';

        $db = Database::connection();
        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) $_SESSION['sede_id'];
        $id = (int) ($_POST['id_consultorio'] ?? 0);
        $servicioId = (int) ($_POST['servicio_id'] ?? 0);
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $nombre = trim($_POST['nombre'] ?? '');
        $piso = trim($_POST['piso'] ?? '');
        $ubicacion = trim($_POST['ubicacion'] ?? '');
        $estado = ((int) ($_POST['estado'] ?? 1) === 1) ? 1 : 0;

        if ($servicioId <= 0 || ($id > 0 && $codigo === '') || $nombre === '') {
            echo json_encode(['success' => false, 'message' => 'Complete los campos obligatorios.']);
            return;
        }

        try {
            $stmt = $db->prepare('SELECT 1 FROM servicios WHERE id_servicio = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL');
            $stmt->execute([$servicioId, $clinicaId, $sedeId]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'El servicio seleccionado no es válido.']);
                return;
            }

            if ($id > 0) {
                $sql = 'SELECT id_consultorio FROM consultorios WHERE clinica_id = ? AND sede_id = ? AND codigo = ?';
                $params = [$clinicaId, $sedeId, $codigo];
                $sql .= ' AND id_consultorio <> ?';
                $params[] = $id;
    
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
                if ($stmt->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe un consultorio con este código.']);
                    return;
                }
            }

            if ($id > 0) {
                $stmt = $db->prepare('UPDATE consultorios SET servicio_id = ?, codigo = ?, nombre = ?, piso = ?, ubicacion = ?, estado = ? WHERE id_consultorio = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL');
                $stmt->execute([$servicioId, $codigo, $nombre, $piso ?: null, $ubicacion ?: null, $estado, $id, $clinicaId, $sedeId]);
            } else {
                $stmt = $db->prepare('INSERT INTO consultorios (clinica_id, sede_id, uuid, servicio_id, codigo, nombre, piso, ubicacion, estado) VALUES (?, ?, UUID(), ?, ?, ?, ?, ?, ?)');
                $codigo = CatalogoCodigoService::insertar($db, 'consultorios', $clinicaId, $sedeId,
                    static fn(string $nuevo) => $stmt->execute([$clinicaId, $sedeId, $servicioId, $nuevo, $nombre, $piso ?: null, $ubicacion ?: null, $estado]));
            }

            echo json_encode(['success' => true, 'codigo' => $codigo]);
        } catch (PDOException $e) {
            error_log('Error al guardar consultorio: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error de base de datos al guardar el consultorio.']);
        }
    }

    public function toggleEstadoConsultorio(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'error' => 'Sesión no válida.']);
            return;
        }

        $id = (int) ($_POST['id_consultorio'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'error' => 'Consultorio no válido.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';

        $estado = ((int) ($_POST['nuevo_estado'] ?? 0) === 1) ? 1 : 0;
        $stmt = Database::connection()->prepare('UPDATE consultorios SET estado = ? WHERE id_consultorio = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL');
        $stmt->execute([$estado, $id, (int) $_SESSION['clinica_id'], (int) $_SESSION['sede_id']]);
        echo json_encode(['success' => true]);
    }
}
