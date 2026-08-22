<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Controllers/RegisterController.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$view = (new RegisterController())->handle($_GET, $_POST, $_SESSION);

require __DIR__ . '/../app/Views/register/index.php';
