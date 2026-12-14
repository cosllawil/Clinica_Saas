<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class RolesPermisosController extends AuthenticatedDashboardController
{
    public function roles(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $where = '1=1';
        $p = [];

        if ($search !== '') {
            $where .= ' AND (codigo LIKE :q1 OR nombre LIKE :q2)';
            $p[':q1'] = '%' . $search . '%';
            $p[':q2'] = '%' . $search . '%';
        }

        $st = $db->prepare("SELECT COUNT(*) FROM roles WHERE $where");
        foreach ($p as $k => $v) $st->bindValue($k, $v);
        $st->execute();
        $totalRegistros = (int)$st->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $st = $db->prepare("SELECT * FROM roles WHERE $where ORDER BY es_sistema DESC, nombre ASC LIMIT :l OFFSET :o");
        foreach ($p as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':l', $limit, PDO::PARAM_INT);
        $st->bindValue(':o', $offset, PDO::PARAM_INT);
        $st->execute();
        $rolesList = $st->fetchAll(PDO::FETCH_ASSOC);
        $isSuperadmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        $activeView = 'roles';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoRol(): void
    {
        if (($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN') {
            header('Location: /Clinica_Saas/roles');
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $rolId = (int)($_GET['id'] ?? 0);
        $rol = null;

        if ($rolId > 0) {
            $st = $db->prepare("SELECT * FROM roles WHERE id_rol = :id");
            $st->execute([':id' => $rolId]);
            $rol = $st->fetch(PDO::FETCH_ASSOC);
        }

        $estadosRol = [
            ['valor' => 1, 'nombre' => 'ACTIVA'],
            ['valor' => 0, 'nombre' => 'INACTIVA']
        ];

        $RolData = $rol;
        $activeView = 'nuevo_rol';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarRol(): void
    {
        if (($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN') {
            echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $id = (int)($_POST['id_rol'] ?? 0);
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $nombre = trim($_POST['nombre'] ?? '');
        $estado = (int)($_POST['estado'] ?? 1);

        if (!$codigo || !$nombre) {
            echo json_encode(['success' => false, 'message' => 'Faltan campos obligatorios.']);
            exit;
        }

        try {
            if ($id > 0) {
                $st = $db->prepare("UPDATE roles SET codigo = :c, nombre = :n, estado = :e WHERE id_rol = :id");
                $st->execute([':c' => $codigo, ':n' => $nombre, ':e' => $estado, ':id' => $id]);
            } else {
                $st = $db->prepare("INSERT INTO roles (codigo, nombre, descripcion, es_sistema, estado) VALUES (:c, :n, '', 1, :e)");
                $st->execute([':c' => $codigo, ':n' => $nombre, ':e' => $estado]);
            }
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos. Código duplicado?']);
        }
    }

    public function toggleEstadoRol(): void
    {
        if (($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN') {
            echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $st = $db->prepare("UPDATE roles SET estado = CASE WHEN estado = 1 THEN 0 ELSE 1 END WHERE id_rol = :id");
            $st->execute([':id' => $id]);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function permisos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $stmtRoles = $db->query("SELECT id_rol AS id, nombre FROM roles ORDER BY nombre ASC");
        $roles = $stmtRoles->fetchAll(PDO::FETCH_ASSOC);
        $rol_id = (int)($_POST['rol_id'] ?? $_GET['rol_id'] ?? ($roles[0]['id'] ?? 0));
        $stmtPermisos = $db->query("SELECT * FROM permisos ORDER BY modulo, nombre ASC");
        $permisosRaw = $stmtPermisos->fetchAll(PDO::FETCH_ASSOC);
        $modulos = [];
        foreach ($permisosRaw as $p) {
            $modulos[$p['modulo']][] = $p;
        }

        $permisos_asignados = [];
        if ($rol_id > 0) {
            $stmtAsig = $db->prepare("SELECT permiso_id FROM rol_permiso WHERE rol_id = ?");
            $stmtAsig->execute([$rol_id]);
            $permisos_asignados = $stmtAsig->fetchAll(PDO::FETCH_COLUMN);
        }

        $activeView = 'permisos';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function apiObtenerPermisosRol(): void
    {
        header('Content-Type: application/json');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $rol_id = (int)($_GET['rol_id'] ?? 0);

        if ($rol_id === 0) {
            echo json_encode(['success' => false, 'error' => 'Rol no válido']);
            return;
        }

        try {
            $stmtAsig = $db->prepare("SELECT permiso_id FROM rol_permiso WHERE rol_id = ?");
            $stmtAsig->execute([$rol_id]);
            $permisos_asignados = $stmtAsig->fetchAll(PDO::FETCH_COLUMN);

            echo json_encode(['success' => true, 'permisos' => $permisos_asignados]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function guardarPermisos(): void
    {
        header('Content-Type: application/json');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $rol_id = (int)($_POST['rol_id'] ?? 0);
        $permisos = $_POST['permisos'] ?? [];

        if ($rol_id === 0) {
            echo json_encode(['success' => false, 'error' => 'Rol no válido']);
            return;
        }

        try {
            $db->beginTransaction();

            $stmtDel = $db->prepare("DELETE FROM rol_permiso WHERE rol_id = ?");
            $stmtDel->execute([$rol_id]);

            if (!empty($permisos)) {
                $stmtIns = $db->prepare("INSERT INTO rol_permiso (rol_id, permiso_id) VALUES (?, ?)");
                foreach ($permisos as $p_id) {
                    $stmtIns->execute([$rol_id, (int)$p_id]);
                }
            }

            $db->commit();
            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            $db->rollBack();
            echo json_encode(['success' => false, 'error' => 'Error al guardar los permisos: ' . $e->getMessage()]);
        }
    }
}
