<?php

declare(strict_types=1);

final class AuthService
{
    public function __construct(private readonly UserRepository $users) {}
    public function login(string $login, string $password, bool $remember): void
    {
        if ($login === '' || $password === '') { throw new InvalidArgumentException('Credenciales incompletas'); }
        $user = $this->users->findActiveByLogin($login);
        if ($user === null || !password_verify($password, $user['password_hash'])) { throw new RuntimeException('Credenciales inválidas'); }
        session_regenerate_id(true);
        $_SESSION['auth'] = ['usuario_id' => (int) $user['id_usuario'], 'clinica_id' => $user['clinica_id'], 'sede_id' => $user['sede_id'], 'tipo_usuario' => $user['tipo_usuario'], 'remember' => $remember];
    }
}
