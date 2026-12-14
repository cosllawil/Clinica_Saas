<?php
declare(strict_types=1);
require_once __DIR__.'/../Services/SunatProductCatalog.php';
require_once __DIR__.'/../Services/BillingPresentation.php';
require_once __DIR__.'/../Services/SunatMedicationAssignment.php';
trait SunatAssignmentControllerTrait
{
    abstract protected function sunatModule(): string;
    private function sunatAssignment(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        try {
        if (!BillingPresentation::showsSunat() || !SunatMedicationAssignment::canManage($_SESSION)) {
            http_response_code(403); echo json_encode(['success'=>false,'message'=>'La asignación SUNAT requiere facturación integrada y permisos de administración.']); return;
        }
            if ($this->resolveAssignmentToken($_POST['navigation_token'] ?? null) !== 'assignment') {
                http_response_code(403); echo json_encode(['success'=>false,'message'=>'Enlace inválido o expirado. Abra nuevamente la asignación SUNAT desde el listado.']); return;
            }
            $service = new SunatMedicationAssignment(Database::connection(), $cid, $this->sunatModule(), (int)($_SESSION['sede_id'] ?? 0));
            $action = $_POST['sunat_assignment'];
            if ($action === 'preview') $result = $service->preview();
            elseif ($action === 'apply') {
                $selected = json_decode((string)($_POST['selected'] ?? ''), true, 512, JSON_THROW_ON_ERROR);
                $manual = json_decode((string)($_POST['manual'] ?? '{}'), true, 512, JSON_THROW_ON_ERROR);
                if (!is_array($selected) || !is_array($manual)) throw new InvalidArgumentException('Selección inválida.');
                $result = ['updated'=>$service->apply($selected,$manual)];
            } else throw new InvalidArgumentException('Operación inválida.');
            echo json_encode(['success'=>true]+$result, JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $e) {
            error_log('Asignación SUNAT: '.$e->getMessage());
            echo json_encode(['success'=>false,'message'=>$e instanceof InvalidArgumentException ? $e->getMessage() : 'No se pudo completar la asignación SUNAT.']);
        }
    }

    private function assignmentTokenScope(): string
    {
        return (int)($_SESSION['clinica_id'] ?? 0).':'.(int)($_SESSION['sede_id'] ?? 0).':'.(int)($_SESSION['usuario_id'] ?? 0);
    }

    private function issueAssignmentToken(string $target): string
    {
        $tokens = &$_SESSION[$this->sunatModule().'_sunat_navigation'][$this->assignmentTokenScope()];
        if (!is_array($tokens)) $tokens = [];
        $now = time();
        foreach ($tokens as $token => $entry) {
            if ($entry['expires'] <= $now) unset($tokens[$token]);
            elseif ($entry['target'] === $target) return $token;
        }
        $token = bin2hex(random_bytes(24));
        $tokens[$token] = ['target'=>$target, 'expires'=>$now+7200];
        return $token;
    }

    private function resolveAssignmentToken(mixed $token): ?string
    {
        if (!is_string($token) || !preg_match('/^[a-f0-9]{48}$/D', $token)) return null;
        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id']) || empty($_SESSION['usuario_id']) || empty($_SESSION['sede_elegida'])) return null;
        $entry = $_SESSION[$this->sunatModule().'_sunat_navigation'][$this->assignmentTokenScope()][$token] ?? null;
        return $entry && $entry['expires'] > time() ? $entry['target'] : null;
    }

    private function renderSunatAssignment(): bool
    {
        $navigationTarget = null;
        if (array_key_exists('view', $_GET)) {
            AccessResponse::deny(403, 'Abra la asignación SUNAT desde el listado del catálogo.'); return true;
        }
        if (array_key_exists('token', $_GET)) {
            $navigationTarget = $this->resolveAssignmentToken($_GET['token']);
            if ($navigationTarget === null) {
                AccessResponse::deny(403, 'Enlace inválido o expirado. Abra nuevamente el formulario desde el listado.'); return true;
            }
        }
        if ($navigationTarget === 'assignment') {
            if (!BillingPresentation::showsSunat() || !SunatMedicationAssignment::canManage($_SESSION)) { AccessResponse::deny(403, 'La asignación SUNAT requiere facturación integrada y permisos de administración.'); return true; }
            $activeView = $this->sunatModule();
            $sunatAssignmentPage = true;
            $sunatNavigationToken = $_GET['token'];
            $sunatBackToken = $this->issueAssignmentToken('list');
            $hideWelcomeBanner = true;
            $this->renderDashboard(get_defined_vars());
            return true;
        }
        return false;
    }
}
