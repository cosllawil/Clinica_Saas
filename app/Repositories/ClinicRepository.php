<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/Database.php';

final class ClinicRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function create(array $data): int
    {
        $stmtUuid = $this->db->query("SELECT UUID() AS uuid");
        $uuid = $stmtUuid->fetchColumn();

        $stmtCount = $this->db->query("SELECT COUNT(*) FROM clinicas");
        $count = (int) $stmtCount->fetchColumn() + 1;
        $codigo = 'CLI-' . str_pad((string) $count, 5, '0', STR_PAD_LEFT);

        $sql = "INSERT INTO clinicas (
            uuid, codigo, nombre_comercial, razon_social, ruc,
            direccion, telefono, correo, estado
        ) VALUES (
            :uuid, :codigo, :nombre_comercial, :razon_social, :ruc,
            :direccion, :telefono, :correo, 'PENDIENTE'
        )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':uuid' => $uuid,
            ':codigo' => $codigo,
            ':nombre_comercial' => $data['nombre_comercial'] ?? '',
            ':razon_social' => $data['razon_social'] ?? null,
            ':ruc' => $data['ruc'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':telefono' => $data['clinica_telefono'] ?? null,
            ':correo' => $data['clinica_email'] ?? null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function existsByRuc(string $ruc): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM clinicas WHERE ruc = ?");
        $stmt->execute([$ruc]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function existsByNombreComercial(string $nombre): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM clinicas WHERE nombre_comercial = ?");
        $stmt->execute([$nombre]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
