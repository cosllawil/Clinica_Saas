<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class EmpleadosController extends AuthenticatedDashboardController
{
    public function empleados(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $whereSql = "e.clinica_id = :clinica_id AND e.sede_id = :sede_id AND e.deleted_at IS NULL";
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];

        if ($search !== '') {
            $whereSql .= " AND (e.nombres LIKE :search1 OR e.apellido_paterno LIKE :search2 OR e.apellido_materno LIKE :search3 OR e.numero_documento LIKE :search4)";
            $searchPattern = '%' . $search . '%';
            $params[':search1'] = $searchPattern;
            $params[':search2'] = $searchPattern;
            $params[':search3'] = $searchPattern;
            $params[':search4'] = $searchPattern;
        }

        $stmtCount = $db->prepare("SELECT COUNT(*) FROM empleados e WHERE $whereSql");
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $totalRegistros = (int) $stmtCount->fetchColumn();
        $totalPaginas = max(1, ceil($totalRegistros / $limit));
        $stmt = $db->prepare("
            SELECT e.*, c.nombre AS cargo_nombre, cl.nombre_comercial AS clinica_nombre 
            FROM empleados e 
            LEFT JOIN cargos c ON e.cargo_id = c.id_cargo 
            LEFT JOIN clinicas cl ON e.clinica_id = cl.id_clinica 
            WHERE $whereSql 
            ORDER BY e.id_empleado DESC 
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        $activeView = 'empleados';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoEmpleado(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $stmtAreas = $db->prepare("SELECT id_area, nombre FROM areas WHERE clinica_id = ? AND sede_id = ? AND estado = 1 AND deleted_at IS NULL ORDER BY nombre ASC");
        $stmtAreas->execute([$clinicaId, $sedeId]);
        $areas = $stmtAreas->fetchAll(PDO::FETCH_ASSOC);
        $stmtCargos = $db->prepare("SELECT id_cargo, nombre FROM cargos WHERE clinica_id = ? AND estado = 1 ORDER BY nombre ASC");
        $stmtCargos->execute([$clinicaId]);
        $cargos = $stmtCargos->fetchAll(PDO::FETCH_ASSOC);
        $stmtSexo = $db->query("SELECT id_sexo, nombre FROM sexo ORDER BY id_sexo ASC");
        $sexos = $stmtSexo->fetchAll(PDO::FETCH_ASSOC);
        $empleadoData = null;
        if (!empty($_GET['uuid'])) {
            $stmtEmp = $db->prepare("SELECT * FROM empleados WHERE uuid = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL");
            $stmtEmp->execute([$_GET['uuid'], $clinicaId, $sedeId]);
            $empleadoData = $stmtEmp->fetch(PDO::FETCH_ASSOC);
        }

        $activeView = 'nuevo_empleado';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarEmpleado(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesión no válida.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)$_SESSION['clinica_id'];
        $sedeId = isset($_SESSION['sede_id']) ? (int)$_SESSION['sede_id'] : null;
        $idEmpleado = $_POST['id_empleado'] ?? '';
        $tipoDoc = $_POST['tipo_documento'] ?? 'DNI';
        $numDoc = $_POST['numero_documento'] ?? '';
        $nombres = $_POST['nombres'] ?? '';
        $apePaterno = $_POST['apellido_paterno'] ?? '';
        $apeMaterno = $_POST['apellido_materno'] ?? '';
        $sexoId = $_POST['sexo'] ?? '';
        $sexo = null;
        if ($sexoId) {
            $stmtSex = $db->prepare("SELECT nombre FROM sexo WHERE id_sexo = ?");
            $stmtSex->execute([$sexoId]);
            $sexoData = $stmtSex->fetch(PDO::FETCH_ASSOC);
            if ($sexoData && in_array(strtoupper(substr($sexoData['nombre'], 0, 1)), ['M', 'F'])) {
                $sexo = strtoupper(substr($sexoData['nombre'], 0, 1));
            } else {
                $sexo = 'OTRO';
            }
        }
        $fechaNacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;
        $celular = $_POST['celular'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $fechaIngreso = !empty($_POST['fecha_ingreso']) ? $_POST['fecha_ingreso'] : null;
        $estado = $_POST['estado'] ?? 'ACTIVO';
        $areaId = !empty($_POST['area_id']) ? (int)$_POST['area_id'] : null;
        $cargoId = !empty($_POST['cargo_id']) ? (int)$_POST['cargo_id'] : null;

        if (empty($numDoc) || empty($nombres)) {
            echo json_encode(['success' => false, 'message' => 'El número de documento y nombres son obligatorios.']);
            return;
        }

        try {
            if (!empty($idEmpleado)) {
                $stmt = $db->prepare("UPDATE empleados SET tipo_documento = ?, numero_documento = ?, nombres = ?, apellido_paterno = ?, apellido_materno = ?, sexo = ?, fecha_nacimiento = ?, celular = ?, correo = ?, direccion = ?, fecha_ingreso = ?, estado = ?, area_id = ?, cargo_id = ? WHERE id_empleado = ? AND clinica_id = ? AND sede_id = ?");
                $stmt->execute([$tipoDoc, $numDoc, $nombres, $apePaterno, $apeMaterno, $sexo, $fechaNacimiento, $celular, $correo, $direccion, $fechaIngreso, $estado, $areaId, $cargoId, $idEmpleado, $clinicaId, $sedeId]);
            } else {
                $stmtCheck = $db->prepare("SELECT id_empleado FROM empleados WHERE numero_documento = ? AND clinica_id = ? AND deleted_at IS NULL");
                $stmtCheck->execute([$numDoc, $clinicaId]);
                if ($stmtCheck->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe un empleado con este número de documento.']);
                    return;
                }

                $stmt = $db->prepare("INSERT INTO empleados (clinica_id, sede_id, uuid, tipo_documento, numero_documento, nombres, apellido_paterno, apellido_materno, sexo, fecha_nacimiento, celular, correo, direccion, fecha_ingreso, estado, area_id, cargo_id) VALUES (?, ?, UUID(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$clinicaId, $sedeId, $tipoDoc, $numDoc, $nombres, $apePaterno, $apeMaterno, $sexo, $fechaNacimiento, $celular, $correo, $direccion, $fechaIngreso, $estado, $areaId, $cargoId]);
            }

            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al guardar empleado: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error de base de datos al guardar el empleado.']);
        }
    }

    public function toggleEstadoEmpleado(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $idEmpleado = (int) ($_POST['id_empleado'] ?? 0);
        $nuevoEstado = strtoupper(trim((string) ($_POST['nuevo_estado'] ?? '')));
        if ($clinicaId <= 0 || $sedeId <= 0 || $idEmpleado <= 0) {
            echo json_encode(['success' => false, 'error' => 'Empleado no válido.']);
            return;
        }

        if (!in_array($nuevoEstado, ['ACTIVO', 'INACTIVO'], true)) {
            echo json_encode(['success' => false, 'error' => 'El estado solicitado no es válido.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            $stmt = $db->prepare('SELECT estado FROM empleados WHERE id_empleado = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL LIMIT 1');
            $stmt->execute([$idEmpleado, $clinicaId, $sedeId]);
            $estadoActual = strtoupper((string) $stmt->fetchColumn());

            if ($estadoActual === '') {
                echo json_encode(['success' => false, 'error' => 'No se encontró el empleado seleccionado.']);
                return;
            }

            if ($estadoActual === 'CESADO') {
                echo json_encode(['success' => false, 'error' => 'El empleado cesado debe gestionarse desde su ficha.']);
                return;
            }

            $esTransicionValida = ($estadoActual === 'ACTIVO' && $nuevoEstado === 'INACTIVO')
                || ($estadoActual === 'INACTIVO' && $nuevoEstado === 'ACTIVO');

            if (!$esTransicionValida) {
                echo json_encode(['success' => false, 'error' => 'El estado del empleado ya fue actualizado. Recarga la página e inténtalo nuevamente.']);
                return;
            }

            $stmt = $db->prepare('UPDATE empleados SET estado = ? WHERE id_empleado = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL');
            $stmt->execute([$nuevoEstado, $idEmpleado, $clinicaId, $sedeId]);
            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al actualizar estado de empleado: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'No se pudo actualizar el estado del empleado.']);
        }
    }
}
