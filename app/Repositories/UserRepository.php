<?php

declare(strict_types=1);

final class UserRepository
{
    public function __construct(private readonly PDO $db) {}
    public function findActiveByLogin(string $login): ?array
    {
        $statement = $this->db->prepare('SELECT id_usuario, clinica_id, sede_id, uuid, username, email, password_hash, nombres, apellidos, sexo, dni, foto, tipo_usuario, estado FROM usuarios WHERE (username = :login1 OR email = :login2) AND estado = :estado AND deleted_at IS NULL LIMIT 1');
        $statement->execute(['login1' => $login, 'login2' => $login, 'estado' => 'ACTIVO']);
        return $statement->fetch() ?: null;
    }

    public function findActiveById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id_usuario, clinica_id, sede_id, uuid, username, email, password_hash, nombres, apellidos, sexo, dni, foto, tipo_usuario, estado FROM usuarios WHERE id_usuario = :id AND estado = :estado AND deleted_at IS NULL LIMIT 1');
        $statement->execute(['id' => $id, 'estado' => 'ACTIVO']);
        return $statement->fetch() ?: null;
    }

    public function createTenantUser(array $data, int $clinicaId, int $sedeId): int
    {
        $stmtUuid = $this->db->query("SELECT UUID() AS uuid");
        $uuid = $stmtUuid->fetchColumn();
        $firstWord = preg_split('/\s+/', trim($data['nombres']))[0] ?? '';
        $sexoInferred = (strtolower(substr($firstWord, -1)) === 'a') ? 'F' : 'M';

        $sql = "INSERT INTO usuarios (
            clinica_id, sede_id, uuid, username, email, password_hash,
            nombres, apellidos, sexo, tipo_usuario, estado, email_verificado_at
        ) VALUES (
            :clinica_id, :sede_id, :uuid, :username, :email, :password_hash,
            :nombres, :apellidos, :sexo, 'TENANT', 'ACTIVO', NOW()
        )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':clinica_id' => $clinicaId,
            ':sede_id' => $sedeId,
            ':uuid' => $uuid,
            ':username' => $data['email'],
            ':email' => $data['email'],
            ':password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':nombres' => $data['nombres'],
            ':apellidos' => $data['apellidos'],
            ':sexo' => $sexoInferred,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function assignOwnerToClinic(int $usuarioId, int $clinicaId): void
    {
        $sql = "INSERT INTO usuarios_clinicas (
            usuario_id, clinica_id, es_propietario, es_principal, estado
        ) VALUES (
            :usuario_id, :clinica_id, 1, 1, 'ACTIVO'
        )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':clinica_id' => $clinicaId,
        ]);
        $role = $this->db->prepare("SELECT id_rol FROM roles WHERE codigo='ADMIN_CLINICA' AND estado=1");
        $role->execute();
        $roleId = (int)$role->fetchColumn();
        if (!$roleId) throw new RuntimeException('Rol ADMIN_CLINICA no disponible.');
        $assign = $this->db->prepare('INSERT INTO usuario_rol (clinica_id, usuario_id, rol_id) VALUES (?, ?, ?)');
        $assign->execute([$clinicaId, $usuarioId, $roleId]);
    }

    public function updatePassword(int $userId, string $newPasswordHash): void
    {
        $stmt = $this->db->prepare('UPDATE usuarios SET password_hash = :password WHERE id_usuario = :id');
        $stmt->execute([
            ':password' => $newPasswordHash,
            ':id' => $userId
        ]);
    }
}
