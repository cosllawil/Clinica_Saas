<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Csrf.php';
require_once __DIR__ . '/../Services/AtencionEspecializadaService.php';
require_once __DIR__ . '/../Services/AtencionInsumosService.php';

abstract class ConsultaExternaBaseController extends BaseController
{
    protected PDO $db;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = Database::connection();
    }

    protected function requireAuthenticated(bool $json = false): void
    {
        if (!empty($_SESSION['usuario_id']) && $this->clinicId() > 0 && $this->branchId() > 0) {
            $service=new AtencionEspecializadaService($this->db);
            if($service->access($this->clinicId(),$this->branchId(),(int)$_SESSION['usuario_id'])) return;
            if($json)$this->json(['success'=>false,'message'=>'Acceso restringido a Consulta Externa.'],403);
            AccessResponse::deny(403, 'Acceso restringido a Consulta Externa.');
        }

        if ($json) {
            $this->json(['success' => false, 'message' => 'Tu sesión ha expirado.', 'data' => []], 401);
        }

        AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login');
    }

    protected function clinicId(): int
    {
        return (int) ($_SESSION['clinica_id'] ?? 0);
    }

    protected function branchId(): int
    {
        return (int) ($_SESSION['sede_id'] ?? 0);
    }

    protected function isUuid(string $value): bool
    {
        return preg_match('/^(?:[0-9a-f]{32}|[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})$/i', $value) === 1;
    }

    protected function getLoggedDoctor(int $usuarioId, int $clinicaId): ?array
    {
        if ($usuarioId <= 0 || $clinicaId <= 0) {
            return null;
        }


        $stmt = $this->db->prepare("
            SELECT ps.id_profesional, ps.empleado_id,
                   CONCAT('Dr(a). ', emp.nombres, ' ', emp.apellido_paterno) AS nombre_completo,
                   COALESCE(ps.tipo_profesional, 'Médico') AS tipo_profesional
            FROM profesionales_salud ps
            INNER JOIN empleados emp ON emp.id_empleado = ps.empleado_id AND emp.clinica_id=ps.clinica_id
            WHERE emp.usuario_id = :usuario_id 
              AND ps.clinica_id = :clinica_id 
              AND ps.estado = 1 
              AND emp.estado = 'ACTIVO' 
              AND emp.deleted_at IS NULL
              AND (emp.sede_id IS NULL OR emp.sede_id=:sede_id)
            LIMIT 1
        ");
        $stmt->execute([':usuario_id' => $usuarioId, ':clinica_id' => $clinicaId, ':sede_id'=>$this->branchId()]);
        $doc = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($doc) {
            return $doc;
        }

        return null;
    }

    protected function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
