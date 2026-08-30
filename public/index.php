<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/Env.php';
Env::load(__DIR__ . '/../.env');

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';

session_start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/Clinica_Saas', '', $uri);

// Middleware de Bloqueo Duro por Suscripción Vencida (Más de 7 días)
$isExpired = $_SESSION['suscripcion_expirada'] ?? false;
$daysExpired = $_SESSION['dias_vencidos'] ?? 0;
$allowedPaths = ['/', '/login', '/logout', '/forgot-password', '/reset-password', '/suscripcion'];

if ($isExpired && $daysExpired > 7 && !in_array($path, $allowedPaths)) {
    header('Location: /Clinica_Saas/suscripcion');
    exit;
}

// Middleware de Bloqueo por Perfil Incompleto
$isSuperadmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
$isLoggedIn = !empty($_SESSION['usuario_id']);
$isClinicConfigured = !empty($_SESSION['clinica_configurada']) && $_SESSION['clinica_configurada'] === true;
$isProfileCompleted = !empty($_SESSION['perfil_completado']) && $_SESSION['perfil_completado'] === true;

$allowedProfilePaths = ['/perfil', '/api/consulta-dni', '/logout', '/login', '/', ''];

if ($isLoggedIn && !$isSuperadmin && $isClinicConfigured && !$isProfileCompleted) {
    if (!in_array($path, $allowedProfilePaths)) {
        header('Location: /Clinica_Saas/perfil');
        exit;
    }
}

if ($path === '' || $path === '/') {
    (new AuthController())->login();
} elseif ($path === '/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->authenticate();
} elseif ($path === '/forgot-password' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new AuthController())->forgotPassword();
} elseif ($path === '/forgot-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->sendResetLink();
} elseif ($path === '/reset-password' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new AuthController())->resetPasswordForm();
} elseif ($path === '/reset-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->updatePassword();
} elseif ($path === '/dashboard/setup/save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new DashboardController())->saveSetup();
} elseif ($path === '/dashboard' || $path === '/dashboard/') {
    (new DashboardController())->index();
} elseif ($path === '/suscripcion') {
    (new DashboardController())->suscripcion();
} elseif ($path === '/perfil' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new DashboardController())->perfil();
} elseif ($path === '/perfil' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new DashboardController())->updatePerfil();
} elseif ($path === '/api/consulta-dni' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new DashboardController())->consultaDNI();
} elseif ($path === '/register') {
    require_once __DIR__ . '/../app/Controllers/RegisterController.php';
    $view = (new RegisterController())->handle($_GET, $_POST, $_SESSION);
    require __DIR__ . '/../app/Views/register/index.php';
} elseif (str_starts_with($path, '/admin')) {
    echo "<h1>Admin Dashboard Placeholder</h1><p>Welcome, Superadmin.</p>";
} elseif ($path === '/logout') {
    (new AuthController())->logout();
} else {
    http_response_code(404);
    echo "Página no encontrada";
}
