<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Repositories/AppointmentRepository.php';
require_once __DIR__ . '/../Repositories/AttentionRepository.php';
require_once __DIR__ . '/../Repositories/AuditLogRepository.php';
require_once __DIR__ . '/../Services/AdmissionService.php';

final class AdmissionController extends BaseController
{
    private AdmissionService $service;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $db = Database::connection();
        $this->service = new AdmissionService(
            $db,
            new AppointmentRepository($db),
            new AttentionRepository($db),
            new AuditLogRepository($db),
        );
    }

    public function index(): void
    {
        $this->requireAuthenticated(false);
        $filters = $this->filtersFromQuery();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;

        try {
            $totalRecords = $this->service->countAppointments($this->clinicId(), $this->branchId(), $filters);
            $totalPages = max(1, (int) ceil($totalRecords / $limit));
            $page = min($page, $totalPages);
            $appointments = $this->service->listAppointments($this->clinicId(), $this->branchId(), $filters, $limit, ($page - 1) * $limit);
            $filterOptions = $this->service->filterOptions($this->clinicId(), $this->branchId(), $filters['fecha']);
        } catch (DomainException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            $appointments = [];
            $filterOptions = ['servicios' => [], 'profesionales' => []];
            $totalRecords = 0;
            $totalPages = 1;
        }

        $activeView = 'admission';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function detail(): void
    {
        $this->requireAuthenticated(true);
        $uuid = trim((string) ($_GET['uuid'] ?? ''));

        if (!$this->isUuid($uuid)) {
            $this->json(['success' => false, 'message' => 'La cita solicitada no es válida.', 'data' => []], 422);
        }

        try {
            $detail = $this->service->appointmentDetail($uuid, $this->clinicId(), $this->branchId());
            $this->json(['success' => true, 'message' => '', 'data' => $detail]);
        } catch (DomainException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage(), 'data' => []], 404);
        } catch (Throwable $exception) {
            error_log('Error al consultar detalle de admisión: ' . $exception->getMessage());
            $this->json(['success' => false, 'message' => 'No se pudo consultar el detalle de la cita.', 'data' => []], 500);
        }
    }

    public function admit(): void
    {
        $this->requireAuthenticated(true);
        $uuid = trim((string) ($_POST['uuid'] ?? ''));

        if (!$this->isUuid($uuid)) {
            $this->json(['success' => false, 'message' => 'La cita solicitada no es válida.', 'data' => []], 422);
        }

        try {
            $attention = $this->service->admit(
                $uuid,
                $this->clinicId(),
                $this->branchId(),
                (int) $_SESSION['usuario_id'],
                (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
                (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''),
                isset($_SERVER['HTTP_X_REQUEST_ID']) ? (string) $_SERVER['HTTP_X_REQUEST_ID'] : null,
            );
            $this->json(['success' => true, 'message' => 'Paciente admitido correctamente.', 'data' => $attention]);
        } catch (DomainException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage(), 'data' => []], 422);
        } catch (Throwable $exception) {
            error_log('Error al admitir cita: ' . $exception->getMessage());
            $this->json(['success' => false, 'message' => 'No se pudo realizar la admisión.', 'data' => []], 500);
        }
    }

    private function filtersFromQuery(): array
    {
        $date = trim((string) ($_GET['fecha'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
        }

        $state = strtoupper(trim((string) ($_GET['estado'] ?? '')));
        $search = trim((string) ($_GET['search'] ?? ''));

        return [
            'fecha' => $date,
            'search' => function_exists('mb_substr') ? mb_substr($search, 0, 100) : substr($search, 0, 100),
            'servicio_id' => max(0, (int) ($_GET['servicio_id'] ?? 0)),
            'profesional_id' => max(0, (int) ($_GET['profesional_id'] ?? 0)),
            'estado' => $state,
        ];
    }

    private function requireAuthenticated(bool $json): void
    {
        if (!empty($_SESSION['usuario_id']) && $this->clinicId() > 0 && $this->branchId() > 0) {
            return;
        }

        if ($json) {
            $this->json(['success' => false, 'message' => 'Tu sesión ha expirado.', 'data' => []], 401);
        }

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

    private function isUuid(string $value): bool
    {
        return preg_match('/^(?:[0-9a-f]{32}|[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})$/i', $value) === 1;
    }

    private function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
