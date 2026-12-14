<?php
declare(strict_types=1);
require_once __DIR__ . '/Asset.php';

/** Presentation only: authorization remains in the existing guards. */
final class AccessResponse
{
    public static function isNavigationProbe(array $server): bool
    {
        return ($server['REQUEST_METHOD'] ?? '') === 'GET'
            && ($server['HTTP_X_CLINICA_NAVIGATION'] ?? '') === '1';
    }

    public static function isDocumentNavigation(array $server): bool
    {
        $dest = strtolower((string)($server['HTTP_SEC_FETCH_DEST'] ?? ''));
        $mode = strtolower((string)($server['HTTP_SEC_FETCH_MODE'] ?? ''));
        return ($dest === 'document' || $dest === '') && ($mode === 'navigate' || $mode === '');
    }

    public static function expectsJson(array $server): bool
    {
        if (self::isNavigationProbe($server)) return true;
        $dest = strtolower((string)($server['HTTP_SEC_FETCH_DEST'] ?? ''));
        $accept = strtolower((string)($server['HTTP_ACCEPT'] ?? ''));
        if (str_contains($accept, 'application/json') || strtolower((string)($server['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest') return true;
        if (in_array($dest, ['document','iframe','frame'], true)) return false;
        if (str_contains(strtolower((string)($server['CONTENT_TYPE'] ?? '')), 'application/json')) return true;
        $path = parse_url((string)($server['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?: '';
        $path = preg_replace('~^/Clinica_Saas(?=/|$)~', '', $path);
        return str_starts_with($path, '/api/') || in_array($path, [
            '/farmacia/dispensacion/detalle','/citas/interconsultas','/consulta-externa/detalle',
            '/consulta-externa/asumir','/consulta-externa/guardar',
            '/consulta-externa/preparar','/interconsultas/accion','/dashboard/getNotificaciones',
            '/dashboard/getAtencionesPorDia','/dashboard/getPacientesPorConsultorio'
        ], true) || str_starts_with($path, '/consulta-externa/buscar-');
    }

    public static function alert(int $status, string $message, array $session, string $destination = ''): array
    {
        $logged = !empty($session['usuario_id']);
        $title = match ($status) {401,419 => 'Sesión no válida', 402 => 'Suscripción vencida', 404 => 'Página no disponible', 429 => 'Límite alcanzado', default => 'Acceso denegado'};
        $target = !$logged ? '/' : match ($destination) {
            'sede' => '/elegirsede', 'login' => '/logout', 'plan' => '/suscripcion', default => '/dashboard'
        };
        return ['title'=>$title,'message'=>$message,'target'=>'/Clinica_Saas'.$target];
    }

    public static function rememberAlert(array $alert): void
    {
        $_SESSION['_access_alert_flash'] = ['alert' => $alert, 'expires' => time() + 120];
    }

    public static function pullAlert(): ?array
    {
        $pending = $_SESSION['_access_alert_flash'] ?? null;
        unset($_SESSION['_access_alert_flash']);
        if (!is_array($pending) || ($pending['expires'] ?? 0) < time() || !is_array($pending['alert'] ?? null)) return null;
        return $pending['alert'];
    }

    // Fixed, local return destinations only. Avoid loops if the safe page is denied too.
    public static function redirectTarget(array $alert, array $server, array $session): ?string
    {
        $target = $alert['target'];
        $current = parse_url((string)($server['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?: '';
        if (!empty($session['_access_alert_flash']) || rtrim($target, '/') === rtrim($current, '/')) {
            $target = '/Clinica_Saas/';
        }
        return rtrim($target, '/') === rtrim($current, '/') ? null : $target;
    }

    public static function deny(int $status, string $message, string $destination = ''): never
    {
        http_response_code($status);
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        $accessAlert = self::alert($status,$message,$_SESSION ?? [],$destination);
        if (self::expectsJson($_SERVER)) {
            header('Content-Type: application/json; charset=UTF-8');
            $payload = ['success'=>false,'message'=>$message,'error'=>$message];
            if (self::isNavigationProbe($_SERVER)) {
                $payload['title'] = $accessAlert['title'];
                $payload['target'] = $accessAlert['target'];
                $payload['accessDenied'] = true;
            }
            echo json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE);
            exit;
        }
        // A manually entered URL has no active app page to preserve. Redirect to a
        // safe page, where the existing validation modal consumes the one-time alert.
        if (session_status() === PHP_SESSION_ACTIVE && self::isDocumentNavigation($_SERVER)) {
            $target = self::redirectTarget($accessAlert, $_SERVER, $_SESSION);
            if ($target !== null) {
                self::rememberAlert($accessAlert);
                header('Location: '.$target, true, 303);
                exit;
            }
        }
        // Preserve the existing HTTP error response for embedded documents, HTML
        // AJAX requests, or exceptional cases where no safe redirect is possible.
        header('Content-Type: text/html; charset=UTF-8');
        require __DIR__.'/../Views/errors/access.php';
        exit;
    }
}
