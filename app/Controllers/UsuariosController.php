<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Services/PlanLimitsService.php';

final class UsuariosController extends AuthenticatedDashboardController
{
    public function usuarios()
    {
        $db = Database::connection();
        $isSuperadmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        $clinicaId = $_SESSION['clinica_id'] ?? null;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $search = trim($_GET['search'] ?? '');

        $whereParams = [];
        $whereSql = '1=1';

        if (!$isSuperadmin) {
            $whereSql .= ' AND u.clinica_id = :clinica_id';
            $whereParams[':clinica_id'] = $clinicaId;
        }

        if ($search !== '') {
            $whereSql .= ' AND (u.nombres LIKE :search OR u.apellidos LIKE :search OR u.email LIKE :search)';
            $whereParams[':search'] = '%' . $search . '%';
        }

        $queryCount = "SELECT COUNT(*) FROM usuarios u WHERE $whereSql";
        $stmtCount = $db->prepare($queryCount);
        $stmtCount->execute($whereParams);
        $totalRegistros = $stmtCount->fetchColumn();
        $totalPaginas = max(1, ceil($totalRegistros / $limit));
        $query = "
            SELECT u.*, c.nombre_comercial as clinica_nombre, s.nombre as sede_nombre
            FROM usuarios u
            LEFT JOIN clinicas c ON u.clinica_id = c.id_clinica
            LEFT JOIN sedes s ON u.sede_id = s.id_sede
            WHERE $whereSql
            ORDER BY u.created_at DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $db->prepare($query);
        foreach ($whereParams as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $usuariosList = $stmt->fetchAll();
        if (!AccessResponse::isNavigationProbe($_SERVER)) {
            $flashError = $_SESSION['flash_error'] ?? null;
            unset($_SESSION['flash_error']);
        }
        $activeView = 'usuarios';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoUsuario()
    {
        $db = Database::connection();
        $isSuperadmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        $usuarioData = [];

        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $sql = 'SELECT * FROM usuarios WHERE id_usuario = :id AND deleted_at IS NULL';
            $params = [':id' => $id];
            if (!$isSuperadmin) {
                $sql .= ' AND clinica_id = :cid';
                $params[':cid'] = $clinicaId;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $usuarioData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        }
        if (!$isSuperadmin && !$usuarioData) {
            PlanLimitsService::enforceLimitOrRedirect('usuarios', $clinicaId, '/Clinica_Saas/usuarios');
        }


        $stmtTipos = $db->prepare("SELECT id_tipo_profesional, nombre FROM tipos_profesional WHERE estado = 1 ORDER BY id_tipo_profesional ASC");
        $stmtTipos->execute();
        $tiposProfesionales = $stmtTipos->fetchAll(PDO::FETCH_ASSOC) ?: [];
        $stmtEsp = $db->prepare('SELECT id_especialidad, nombre FROM especialidades WHERE clinica_id = :cid AND estado = 1 AND deleted_at IS NULL ORDER BY nombre ASC');
        $stmtEsp->execute([':cid' => $clinicaId]);
        $todasEspecialidades = $stmtEsp->fetchAll(PDO::FETCH_ASSOC) ?: [];
        $activeView = 'nuevo_usuario';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function toggleEstadoUsuario()
    {
        if (empty($_POST['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID de usuario requerido.']);
            return;
        }

        $db = Database::connection();
        $id = (int)$_POST['id'];
        $stmt = $db->prepare("SELECT estado FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id]);
        $estadoActual = $stmt->fetchColumn();
        if ($estadoActual === false) {
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado.']);
            return;
        }

        $nuevoEstado = ($estadoActual === 'ACTIVO') ? 'BLOQUEADO' : 'ACTIVO';
        $update = $db->prepare("UPDATE usuarios SET estado = ? WHERE id_usuario = ?");
        $update->execute([$nuevoEstado, $id]);
        echo json_encode(['success' => true]);
    }
}
