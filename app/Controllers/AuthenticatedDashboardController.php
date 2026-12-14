<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/BaseController.php';

abstract class AuthenticatedDashboardController extends BaseController
{
    public function __construct()
    {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login');
        }
    }
}
