<?php

declare(strict_types=1);

final class AuthController
{
    public function login(): void
    {
        require __DIR__ . '/../Views/auth/login.php';
    }
}
