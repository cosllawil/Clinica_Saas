<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Core/Database.php';

final class WaitingRoomController extends BaseController
{
    public function index(): void
    {
        $this->requireAuthenticated(false);
        $db = Database::connection();
        $clinicaId = $this->clinicId();
        $sedeId = $this->branchId();
        $estado = strtoupper(trim((string) ($_GET['estado'] ?? 'TODOS')));
        $servicioId = (int) ($_GET['servicio_id'] ?? 0);
        $medicoId = (int) ($_GET['medico_id'] ?? 0);
        $search = trim((string) ($_GET['search'] ?? ''));
        $fecha = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;

        $where = ['a.clinica_id = ?', 'a.sede_id = ?', 'DATE(a.fecha_ingreso) = ?', "a.estado IN ('ABIERTA','EN_ATENCION')"];
        $params = [$clinicaId, $sedeId, $fecha];
        if ($estado === 'ABIERTA' || $estado === 'EN_ATENCION') {
            $where[3] = 'a.estado = ?';
            $params[] = $estado;
        }
        if ($servicioId > 0) { $where[] = 'a.servicio_id = ?'; $params[] = $servicioId; }
        if ($medicoId > 0) { $where[] = 'a.profesional_id = ?'; $params[] = $medicoId; }
        if ($search !== '') {
            $where[] = '(CONCAT_WS(\' \', p.nombres, p.apellido_paterno, p.apellido_materno) LIKE ? OR p.nombres LIKE ? OR p.apellido_paterno LIKE ? OR p.apellido_materno LIKE ? OR p.numero_documento LIKE ? OR p.historia_clinica LIKE ? OR a.numero_atencion LIKE ?)';
            $term = '%' . $search . '%';
            array_push($params, $term, $term, $term, $term, $term, $term, $term);
        }

        $countStmt = $db->prepare('SELECT COUNT(*) FROM atenciones a INNER JOIN pacientes p ON p.id_paciente = a.paciente_id AND p.clinica_id = a.clinica_id WHERE ' . implode(' AND ', $where));
        $countStmt->execute($params);
        $totalRegistros = (int) $countStmt->fetchColumn();
        $totalPaginas = max(1, (int) ceil($totalRegistros / $limit));
        $page = min($page, $totalPaginas);
        $offset = ($page - 1) * $limit;

        $stmt = $db->prepare("SELECT a.id_atencion, a.uuid, a.numero_atencion, a.estado, a.fecha_ingreso, a.servicio_id, a.profesional_id,
                p.nombres, p.apellido_paterno, p.apellido_materno, p.numero_documento, p.historia_clinica,
                s.nombre AS servicio_nombre, esp.nombre AS especialidad_nombre,
                CONCAT_WS(' ', e.nombres, e.apellido_paterno, e.apellido_materno) AS profesional_nombre,
                co.nombre AS consultorio_nombre
            FROM atenciones a
            INNER JOIN pacientes p ON p.id_paciente = a.paciente_id AND p.clinica_id = a.clinica_id
            LEFT JOIN servicios s ON s.id_servicio = a.servicio_id AND s.clinica_id = a.clinica_id AND s.sede_id = a.sede_id
            LEFT JOIN citas c ON c.id_cita = a.cita_id AND c.clinica_id = a.clinica_id
            LEFT JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id AND pm.clinica_id = a.clinica_id AND pm.sede_id = a.sede_id
            LEFT JOIN especialidades esp ON esp.id_especialidad = pm.especialidad_id AND esp.clinica_id = a.clinica_id
            LEFT JOIN profesionales_salud ps ON ps.id_profesional = a.profesional_id AND ps.clinica_id = a.clinica_id
            LEFT JOIN empleados e ON e.id_empleado = ps.empleado_id AND e.clinica_id = a.clinica_id AND e.sede_id = a.sede_id
            LEFT JOIN consultorios co ON co.id_consultorio = pm.consultorio_id AND co.clinica_id = a.clinica_id AND co.sede_id = a.sede_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY CASE a.estado WHEN 'EN_ATENCION' THEN 1 ELSE 2 END, a.fecha_ingreso ASC, a.id_atencion ASC LIMIT ? OFFSET ?");
        $listParams = array_merge($params, [$limit, $offset]);
        $stmt->execute($listParams);
        $espera = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $statsStmt = $db->prepare("SELECT
                SUM(estado = 'ABIERTA') AS en_espera,
                SUM(estado = 'EN_ATENCION') AS en_atencion
            FROM atenciones WHERE clinica_id = ? AND sede_id = ? AND DATE(fecha_ingreso) = ? AND estado IN ('ABIERTA','EN_ATENCION')");
        $statsStmt->execute([$clinicaId, $sedeId, $fecha]);
        $estadisticas = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: ['en_espera' => 0, 'en_atencion' => 0];

        $serviciosStmt = $db->prepare("SELECT DISTINCT s.id_servicio, s.nombre
            FROM citas c
            INNER JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id AND pm.clinica_id = c.clinica_id AND pm.sede_id = c.sede_id
            INNER JOIN servicios s ON s.id_servicio = pm.servicio_id AND s.clinica_id = c.clinica_id AND s.sede_id = c.sede_id
            WHERE c.clinica_id = ? AND c.sede_id = ? AND c.fecha_cita = ? AND c.estado IN ('RESERVADA','CONFIRMADA')
            ORDER BY s.nombre");
        $serviciosStmt->execute([$clinicaId, $sedeId, $fecha]);
        $servicios = $serviciosStmt->fetchAll(PDO::FETCH_ASSOC);
        $medicosStmt = $db->prepare("SELECT DISTINCT ps.id_profesional, CONCAT_WS(' ', e.nombres, e.apellido_paterno, e.apellido_materno) AS nombre
            FROM citas c
            INNER JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id AND pm.clinica_id = c.clinica_id AND pm.sede_id = c.sede_id
            INNER JOIN profesionales_salud ps ON ps.id_profesional = pm.profesional_id AND ps.clinica_id = c.clinica_id
            INNER JOIN empleados e ON e.id_empleado = ps.empleado_id AND e.clinica_id = c.clinica_id
            WHERE c.clinica_id = ? AND c.sede_id = ? AND c.fecha_cita = ? AND c.estado IN ('RESERVADA','CONFIRMADA')
            ORDER BY nombre");
        $medicosStmt->execute([$clinicaId, $sedeId, $fecha]);
        $medicos = $medicosStmt->fetchAll(PDO::FETCH_ASSOC);

        $activeView = 'sala_espera';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function cambiarEstado(): void
    {
        $this->requireAuthenticated(true);
        $id = (int) ($_POST['id_atencion'] ?? 0);
        $estado = strtoupper(trim((string) ($_POST['estado'] ?? '')));
        if ($id <= 0 || !in_array($estado, ['ABIERTA', 'EN_ATENCION'], true)) {
            $this->json(['success' => false, 'message' => 'Datos de la sala de espera no válidos.'], 422);
        }
        $stmt = Database::connection()->prepare('UPDATE atenciones SET estado = ? WHERE id_atencion = ? AND clinica_id = ? AND sede_id = ? AND estado IN (\'ABIERTA\', \'EN_ATENCION\')');
        $stmt->execute([$estado, $id, $this->clinicId(), $this->branchId()]);
        $this->json(['success' => $stmt->rowCount() > 0, 'message' => $stmt->rowCount() > 0 ? 'Estado actualizado.' : 'La atención ya no está disponible.']);
    }

    private function requireAuthenticated(bool $json): void
    {
        if (!empty($_SESSION['usuario_id']) && $this->clinicId() > 0 && $this->branchId() > 0) return;
        if ($json) $this->json(['success' => false, 'message' => 'Tu sesión ha expirado.'], 401);
        AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login');
    }

    private function clinicId(): int
    {
        return (int) ($_SESSION['clinica_id'] ?? 0);
    }

    private function branchId(): int
    {
        return (int) ($_SESSION['sede_id'] ?? 0);
    }

    private function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
