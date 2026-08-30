<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/Database.php';

final class BranchRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function create(array $data, int $clinicaId): int
    {
        $stmtUuid = $this->db->query("SELECT UUID() AS uuid");
        $uuid = $stmtUuid->fetchColumn();

        // Count branches for this clinic to generate code
        $stmtCount = $this->db->prepare("SELECT COUNT(*) FROM sedes WHERE clinica_id = ?");
        $stmtCount->execute([$clinicaId]);
        $count = (int) $stmtCount->fetchColumn() + 1;
        $codigo = 'SED-' . str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        $sql = "INSERT INTO sedes (
            clinica_id, uuid, codigo, nombre, direccion, telefono, correo, principal, estado
        ) VALUES (
            :clinica_id, :uuid, :codigo, :nombre, :direccion, :telefono, :correo, 1, 1
        )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':clinica_id' => $clinicaId,
            ':uuid' => $uuid,
            ':codigo' => $codigo,
            ':nombre' => 'Sede Principal',
            ':direccion' => $data['direccion'] ?? null,
            ':telefono' => $data['clinica_telefono'] ?? null,
            ':correo' => $data['clinica_email'] ?? null,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
