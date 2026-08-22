<?php

declare(strict_types=1);

final class UserRepository
{
    public function __construct(private readonly PDO $db) {}
    public function findActiveByLogin(string $login): ?array
    {
        $statement = $this->db->prepare('SELECT id_usuario, clinica_id, sede_id, uuid, username, email, password_hash, nombres, tipo_usuario, estado FROM usuarios WHERE (username = :login OR email = :login) AND estado = :estado AND deleted_at IS NULL LIMIT 1');
        $statement->execute(['login' => $login, 'estado' => 'ACTIVO']);
        return $statement->fetch() ?: null;
    }
}
