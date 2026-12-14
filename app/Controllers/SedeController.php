<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Services/CajaAdministracionService.php';

final class SedeController extends AuthenticatedDashboardController
{
    public function guardarSedeSeleccionada(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $sedeId = (int)($_POST['sede_id'] ?? 0);
        if (!CajaAdministracionService::hasSede(Database::connection(), (int)($_SESSION['clinica_id'] ?? 0), $sedeId, (int)($_SESSION['usuario_id'] ?? 0))) {
            http_response_code(422);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Sede no válida']);
            exit;
        }
        $_SESSION['sede_id'] = $sedeId;
        $_SESSION['sede_elegida'] = true;
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'redirect' => '/Clinica_Saas/dashboard']);
        exit;
    }

    public function elegirSede(): void
    {
        require_once __DIR__ . '/../Core/Database.php';

        if (empty($_SESSION['clinica_configurada'])) {
            header('Location: /Clinica_Saas/dashboard');
            exit;
        }

        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        if ($clinicaId <= 0 || ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN') {
            header('Location: /Clinica_Saas/dashboard');
            exit;
        }

        $stmt = Database::connection()->prepare('
            SELECT s.id_sede, s.nombre, s.direccion, s.principal, s.foto_sede,
                   (SELECT COUNT(*) FROM usuarios u WHERE u.clinica_id = s.clinica_id AND u.sede_id = s.id_sede AND u.deleted_at IS NULL) AS usuarios,
                   (SELECT COUNT(*) FROM profesionales_salud p INNER JOIN empleados e ON e.id_empleado = p.empleado_id WHERE p.clinica_id = s.clinica_id AND e.sede_id = s.id_sede AND p.estado = 1 AND e.deleted_at IS NULL) AS profesionales,
                   (SELECT COUNT(*) FROM pacientes p WHERE p.clinica_id = s.clinica_id AND p.sede_id = s.id_sede AND p.deleted_at IS NULL) AS pacientes
            FROM sedes s
            WHERE s.clinica_id = ? AND s.deleted_at IS NULL AND s.estado = 1
            ORDER BY s.principal DESC, s.nombre ASC
        ');
        $stmt->execute([$clinicaId]);
        $sedes = array_values(array_filter($stmt->fetchAll(PDO::FETCH_ASSOC), static fn(array $s): bool => CajaAdministracionService::hasSede(Database::connection(), $clinicaId, (int)$s['id_sede'], (int)($_SESSION['usuario_id'] ?? 0))));
        if (!$sedes) { AccessResponse::deny(403, 'No tiene una sede activa autorizada.', 'sede'); return; }

        if (count($sedes) <= 1) {
            if ($sedes) {
                $_SESSION['sede_id'] = (int) $sedes[0]['id_sede'];
                $_SESSION['sede_elegida'] = true;
            }
            header('Location: /Clinica_Saas/dashboard');
            exit;
        }

        $user = [
            'name' => trim((string) ($_SESSION['nombres'] ?? 'Usuario') . ' ' . (string) ($_SESSION['apellidos'] ?? '')),
            'email' => (string) ($_SESSION['email'] ?? ''),
            'photo' => (string) ($_SESSION['foto'] ?? ''),
        ];
        $stmtClinic = Database::connection()->prepare('SELECT nombre_comercial FROM clinicas WHERE id_clinica = ? LIMIT 1');
        $stmtClinic->execute([$clinicaId]);
        $clinicaNombre = (string) ($stmtClinic->fetchColumn() ?: 'Tu clínica');
        require __DIR__ . '/../Views/dashboard/elegirsede.php';
    }

    public function mostrarSucursales(): void
    {
        unset($_SESSION['sede_elegida']);
        header('Location: /Clinica_Saas/elegirsede');
        exit;
    }

    public function nuevaSede(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        require_once __DIR__ . '/../Services/PlanLimitsService.php';

        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        if (!PlanLimitsService::canAddSede($clinicaId)) {
            $_SESSION['flash_error'] = 'Ha alcanzado el límite de sedes permitido por su plan actual.';
            header('Location: /Clinica_Saas/sedes');
            exit;
        }

        $clinicaNombre = '';
        if (!empty($_SESSION['clinica_id'])) {
            $stmt = Database::connection()->prepare('SELECT nombre_comercial FROM clinicas WHERE id_clinica = ?');
            $stmt->execute([$_SESSION['clinica_id']]);
            $clinicaNombre = $stmt->fetchColumn() ?: '';
        }

        $stmtDept = Database::connection()->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC");
        $departamentos = $stmtDept->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'nueva_sede';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function editarSede(): void
    {
        require_once __DIR__ . '/../Core/Database.php';

        $isSuperAdmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$isSuperAdmin && !$clinicaId) {
            header('Location: /Clinica_Saas/sedes');
            exit;
        }

        $db = Database::connection();
        $clinicaNombre = '';
        if (!$isSuperAdmin && $clinicaId) {
            $stmt = $db->prepare('SELECT nombre_comercial FROM clinicas WHERE id_clinica = ?');
            $stmt->execute([$clinicaId]);
            $clinicaNombre = $stmt->fetchColumn() ?: '';
        }

        $identifier = $_GET['id'] ?? null;
        $uuid = $_GET['uuid'] ?? null;
        $sedeData = null;

        if ($uuid) {
            $sql = 'SELECT * FROM sedes WHERE uuid = ?';
            $params = [$uuid];
            if (!$isSuperAdmin) {
                $sql .= ' AND clinica_id = ?';
                $params[] = $clinicaId;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $sedeData = $stmt->fetch();
        } elseif ($identifier) {
            $sql = 'SELECT * FROM sedes WHERE id_sede = ?';
            $params = [$identifier];
            if (!$isSuperAdmin) {
                $sql .= ' AND clinica_id = ?';
                $params[] = $clinicaId;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $sedeData = $stmt->fetch();
        }

        if (!$sedeData) {
            header('Location: /Clinica_Saas/sedes');
            exit;
        }

        if ($isSuperAdmin && !empty($sedeData['clinica_id'])) {
            $stmt = $db->prepare('SELECT nombre_comercial FROM clinicas WHERE id_clinica = ?');
            $stmt->execute([$sedeData['clinica_id']]);
            $clinicaNombre = $stmt->fetchColumn() ?: '';
        }

        $stmtDept = $db->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC");
        $departamentos = $stmtDept->fetchAll(PDO::FETCH_ASSOC);
        $provincias = [];
        $distritos = [];
        if (!empty($sedeData['departamento_id'])) {
            $stmtProv = $db->prepare("SELECT id, nombre FROM provincias WHERE departamento_id = ? ORDER BY nombre ASC");
            $stmtProv->execute([$sedeData['departamento_id']]);
            $provincias = $stmtProv->fetchAll(PDO::FETCH_ASSOC);
        }
        if (!empty($sedeData['provincia_id'])) {
            $stmtDist = $db->prepare("SELECT id, nombre FROM distritos WHERE provincia_id = ? ORDER BY nombre ASC");
            $stmtDist->execute([$sedeData['provincia_id']]);
            $distritos = $stmtDist->fetchAll(PDO::FETCH_ASSOC);
        }

        $activeView = 'editar_sede';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function updateSede(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        header('Content-Type: application/json');

        $isSuperAdmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$isSuperAdmin && !$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }

        $id_sede = $_POST['id_sede'] ?? '';
        $nombre = trim($_POST['nombre'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $departamento_id = !empty($_POST['departamento_id']) ? $_POST['departamento_id'] : null;
        $provincia_id = !empty($_POST['provincia_id']) ? $_POST['provincia_id'] : null;
        $distrito_id = !empty($_POST['distrito_id']) ? $_POST['distrito_id'] : null;

        if (empty($id_sede) || empty($nombre)) {
            echo json_encode(['success' => false, 'error' => 'El ID y nombre de la sede son requeridos.']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            $photoPath = null;
            error_log("FILES UPDATE: " . json_encode($_FILES));
            if (isset($_FILES['foto_sede'])) {
                if ($_FILES['foto_sede']['error'] === UPLOAD_ERR_OK) {
                    require_once __DIR__ . '/../Services/FileUploaderService.php';
                    $uploadDir = __DIR__ . '/../../public/uploads/logos/';

                    $newPhotoFileName = FileUploaderService::uploadImage($_FILES['foto_sede'], $uploadDir, 'sede_' . $clinicaId . '_');
                    if ($newPhotoFileName) {
                        $photoPath = '/Clinica_Saas/public/uploads/logos/' . $newPhotoFileName;
                    } else {
                        echo json_encode(['success' => false, 'error' => 'El formato de la imagen no es válido.']);
                        exit;
                    }
                } elseif ($_FILES['foto_sede']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $uploadErrors = [
                        UPLOAD_ERR_INI_SIZE => 'La imagen excede el tamaño máximo permitido por el servidor (upload_max_filesize).',
                        UPLOAD_ERR_FORM_SIZE => 'La imagen excede el tamaño máximo permitido por el formulario.',
                        UPLOAD_ERR_PARTIAL => 'La imagen se subió parcialmente.',
                    ];
                    $errorMsg = $uploadErrors[$_FILES['foto_sede']['error']] ?? 'Error desconocido al subir la imagen (Código: ' . $_FILES['foto_sede']['error'] . ').';
                    echo json_encode(['success' => false, 'error' => $errorMsg]);
                    exit;
                }
            }

            if ($photoPath) {
                $sql = $isSuperAdmin ? "UPDATE sedes SET nombre = ?, direccion = ?, departamento_id = ?, provincia_id = ?, distrito_id = ?, telefono = ?, correo = ?, foto_sede = ? WHERE id_sede = ?" : "UPDATE sedes SET nombre = ?, direccion = ?, departamento_id = ?, provincia_id = ?, distrito_id = ?, telefono = ?, correo = ?, foto_sede = ? WHERE id_sede = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $isSuperAdmin ? $stmt->execute([$nombre, $direccion, $departamento_id, $provincia_id, $distrito_id, $telefono, $correo, $photoPath, $id_sede]) : $stmt->execute([$nombre, $direccion, $departamento_id, $provincia_id, $distrito_id, $telefono, $correo, $photoPath, $id_sede, $clinicaId]);
            } else {
                $sql = $isSuperAdmin ? "UPDATE sedes SET nombre = ?, direccion = ?, departamento_id = ?, provincia_id = ?, distrito_id = ?, telefono = ?, correo = ? WHERE id_sede = ?" : "UPDATE sedes SET nombre = ?, direccion = ?, departamento_id = ?, provincia_id = ?, distrito_id = ?, telefono = ?, correo = ? WHERE id_sede = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $isSuperAdmin ? $stmt->execute([$nombre, $direccion, $departamento_id, $provincia_id, $distrito_id, $telefono, $correo, $id_sede]) : $stmt->execute([$nombre, $direccion, $departamento_id, $provincia_id, $distrito_id, $telefono, $correo, $id_sede, $clinicaId]);
            }

            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al actualizar sede: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Error de base de datos al actualizar la sede.']);
        }
    }

    public function toggleEstadoSede(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        header('Content-Type: application/json');

        $isSuperAdmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$isSuperAdmin && !$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }

        $id_sede = $_POST['id_sede'] ?? '';
        $uuid = $_POST['uuid'] ?? '';
        $nuevo_estado = isset($_POST['nuevo_estado']) ? (int)$_POST['nuevo_estado'] : 0;

        if (empty($id_sede) && empty($uuid)) {
            echo json_encode(['success' => false, 'error' => 'Se requiere el ID o UUID de la sede.']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            if (!empty($id_sede)) {
                $sql = $isSuperAdmin ? "UPDATE sedes SET estado = ? WHERE id_sede = ?" : "UPDATE sedes SET estado = ? WHERE id_sede = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $isSuperAdmin ? $stmt->execute([$nuevo_estado, $id_sede]) : $stmt->execute([$nuevo_estado, $id_sede, $clinicaId]);
            } else {
                $sql = $isSuperAdmin ? "UPDATE sedes SET estado = ? WHERE uuid = ?" : "UPDATE sedes SET estado = ? WHERE uuid = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $isSuperAdmin ? $stmt->execute([$nuevo_estado, $uuid]) : $stmt->execute([$nuevo_estado, $uuid, $clinicaId]);
            }

            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al cambiar estado de sede: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Error de base de datos al cambiar el estado de la sede.']);
        }
    }

    public function sedes(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $isSuperAdmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $whereSql = "s.deleted_at IS NULL";
        $params = [];

        if ($isSuperAdmin) {
            $whereSql .= " AND 1 = 0";
        } else {
            $whereSql .= " AND s.clinica_id = :clinica_id";
            $params[':clinica_id'] = $clinicaId;
        }

        if ($search !== '') {
            $whereSql .= " AND (s.nombre LIKE :search1 OR s.codigo LIKE :search2 OR c.nombre_comercial LIKE :search3)";
            $searchPattern = '%' . $search . '%';
            $params[':search1'] = $searchPattern;
            $params[':search2'] = $searchPattern;
            $params[':search3'] = $searchPattern;
        }

        $stmtCount = $db->prepare("
            SELECT COUNT(*) 
            FROM sedes s 
            INNER JOIN clinicas c ON s.clinica_id = c.id_clinica 
            WHERE $whereSql
        ");
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $totalRegistros = (int) $stmtCount->fetchColumn();
        $totalPaginas = max(1, ceil($totalRegistros / $limit));
        $stmt = $db->prepare("
            SELECT s.*, c.nombre_comercial AS clinica_nombre
            FROM sedes s
            INNER JOIN clinicas c ON s.clinica_id = c.id_clinica
            WHERE $whereSql 
            ORDER BY s.principal DESC, s.nombre ASC 
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $sedesData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        $activeView = 'sede';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function saveSede(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        header('Content-Type: application/json');

        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $departamento_id = !empty($_POST['departamento_id']) ? $_POST['departamento_id'] : null;
        $provincia_id = !empty($_POST['provincia_id']) ? $_POST['provincia_id'] : null;
        $distrito_id = !empty($_POST['distrito_id']) ? $_POST['distrito_id'] : null;
        if (empty($nombre)) {
            echo json_encode(['success' => false, 'error' => 'El nombre de la sede es requerido.']);
            exit;
        }

        require_once __DIR__ . '/../Services/PlanLimitsService.php';
        if (!PlanLimitsService::canAddSede((int)$clinicaId)) {
            echo json_encode(['success' => false, 'error' => 'Ha alcanzado el límite de sedes permitido por su plan actual.']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            $stmtCount = $db->prepare("SELECT COUNT(*) FROM sedes WHERE clinica_id = ?");
            $stmtCount->execute([$clinicaId]);
            $count = (int) $stmtCount->fetchColumn() + 1;
            $codigo = 'SED-' . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
            $stmtUuid = $db->query("SELECT UUID() AS uuid");
            $uuid = $stmtUuid->fetchColumn();
            $photoPath = null;
            error_log("FILES SAVE: " . json_encode($_FILES));
            if (isset($_FILES['foto_sede'])) {
                if ($_FILES['foto_sede']['error'] === UPLOAD_ERR_OK) {
                    require_once __DIR__ . '/../Services/FileUploaderService.php';
                    $uploadDir = __DIR__ . '/../../public/uploads/logos/';

                    $newPhotoFileName = FileUploaderService::uploadImage($_FILES['foto_sede'], $uploadDir, 'sede_' . $clinicaId . '_');
                    if ($newPhotoFileName) {
                        $photoPath = '/Clinica_Saas/public/uploads/logos/' . $newPhotoFileName;
                    } else {
                        echo json_encode(['success' => false, 'error' => 'El formato de la imagen no es válido.']);
                        exit;
                    }
                } elseif ($_FILES['foto_sede']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $uploadErrors = [
                        UPLOAD_ERR_INI_SIZE => 'La imagen excede el tamaño máximo permitido por el servidor (upload_max_filesize).',
                        UPLOAD_ERR_FORM_SIZE => 'La imagen excede el tamaño máximo permitido por el formulario.',
                        UPLOAD_ERR_PARTIAL => 'La imagen se subió parcialmente.',
                    ];
                    $errorMsg = $uploadErrors[$_FILES['foto_sede']['error']] ?? 'Error desconocido al subir la imagen (Código: ' . $_FILES['foto_sede']['error'] . ').';
                    echo json_encode(['success' => false, 'error' => $errorMsg]);
                    exit;
                }
            }

            $sql = "INSERT INTO sedes (
                clinica_id, uuid, codigo, nombre, direccion, departamento_id, provincia_id, distrito_id, telefono, correo, foto_sede, principal, estado
            ) VALUES (
                :clinica_id, :uuid, :codigo, :nombre, :direccion, :departamento_id, :provincia_id, :distrito_id, :telefono, :correo, :foto_sede, 0, 1
            )";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':clinica_id' => $clinicaId,
                ':uuid' => $uuid,
                ':codigo' => $codigo,
                ':nombre' => $nombre,
                ':direccion' => $direccion ?: null,
                ':departamento_id' => $departamento_id,
                ':provincia_id' => $provincia_id,
                ':distrito_id' => $distrito_id,
                ':telefono' => $telefono ?: null,
                ':correo' => $correo ?: null,
                ':foto_sede' => $photoPath,
            ]);

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            error_log("Error guardando sede: " . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Ocurrió un error al guardar en la base de datos.']);
        }
    }
}
