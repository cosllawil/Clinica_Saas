<?php

declare(strict_types=1);

final class MedicoRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function listCriteria(int $clinicaId, string $search, array $filters): array
    {
        $where = ' FROM profesionales_salud p INNER JOIN empleados e ON p.empleado_id = e.id_empleado WHERE p.clinica_id = :clinica_id';
        $params = [':clinica_id' => $clinicaId];
        foreach (['dni' => 'numero_documento', 'apellido_paterno' => 'apellido_paterno', 'apellido_materno' => 'apellido_materno'] as $key => $column) {
            $value = $filters[$key] ?? '';
            if ($value === '') continue;
            $where .= $key === 'dni' ? " AND e.$column = :$key" : " AND e.$column LIKE :$key";
            $params[":$key"] = $key === 'dni' ? $value : '%' . $value . '%';
        }
        if ($search !== '') {
            $where .= " AND (CONCAT_WS(' ', e.nombres, e.apellido_paterno, e.apellido_materno) LIKE :q1 OR p.tipo_profesional LIKE :q2)";
            $params[':q1'] = '%' . $search . '%';
            $params[':q2'] = '%' . $search . '%';
        }
        return [$where, $params];
    }

    public function countByClinica(int $clinicaId, string $search = '', array $filters = []): int
    {
        [$where, $params] = $this->listCriteria($clinicaId, $search, $filters);
        $stmt = $this->db->prepare('SELECT COUNT(*)' . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findAllByClinicaPaginated(int $clinicaId, int $limit, int $offset, string $search = '', array $filters = []): array
    {
        [$where, $params] = $this->listCriteria($clinicaId, $search, $filters);
        $stmt = $this->db->prepare('SELECT p.*, e.uuid, e.nombres, e.apellido_paterno, e.apellido_materno' . $where . ' ORDER BY p.id_profesional DESC LIMIT :limit OFFSET :offset');
        foreach ($params as $key => $val) $stmt->bindValue($key, $val);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUuid(string $uuid): ?array
    {
        $sql = 'SELECT p.*, e.uuid, e.numero_documento, e.nombres, e.apellido_paterno, e.apellido_materno 
                FROM profesionales_salud p 
                INNER JOIN empleados e ON p.empleado_id = e.id_empleado 
                WHERE e.uuid = :uuid LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uuid' => $uuid]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getEmpleadosDisponibles(int $clinicaId): array
    {
        $sql = 'SELECT id_empleado, nombres, apellido_paterno, apellido_materno 
                FROM empleados 
                WHERE clinica_id = :clinica_id1 
                AND id_empleado NOT IN (SELECT empleado_id FROM profesionales_salud WHERE estado = 1 AND clinica_id = :clinica_id2)
                AND estado = 1 AND deleted_at IS NULL
                ORDER BY nombres ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'clinica_id1' => $clinicaId,
            'clinica_id2' => $clinicaId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findEmpleadoByDocumento(string $documento, int $clinicaId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM empleados WHERE numero_documento = :doc AND clinica_id = :cid AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['doc' => $documento, 'cid' => $clinicaId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function createEmpleadoBasico(array $data): int
    {
        $sql = "INSERT INTO empleados (
                    clinica_id, sede_id, uuid, tipo_documento, numero_documento, 
                    nombres, apellido_paterno, apellido_materno, estado, fecha_ingreso
                ) VALUES (
                    :clinica_id, :sede_id, UUID(), 'DNI', :numero_documento, 
                    :nombres, :apellido_paterno, :apellido_materno, 'ACTIVO', CURRENT_DATE()
                )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':clinica_id' => $data['clinica_id'],
            ':sede_id' => $data['sede_id'],
            ':numero_documento' => $data['numero_documento'],
            ':nombres' => $data['nombres'],
            ':apellido_paterno' => $data['apellido_paterno'],
            ':apellido_materno' => $data['apellido_materno']
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateEmpleadoBasico(int $empleadoId, array $data): void
    {
        $sql = "UPDATE empleados SET 
                    numero_documento = :numero_documento,
                    nombres = :nombres,
                    apellido_paterno = :apellido_paterno,
                    apellido_materno = :apellido_materno
                WHERE id_empleado = :id_empleado";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':numero_documento' => $data['numero_documento'],
            ':nombres' => $data['nombres'],
            ':apellido_paterno' => $data['apellido_paterno'],
            ':apellido_materno' => $data['apellido_materno'],
            ':id_empleado' => $empleadoId
        ]);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO profesionales_salud (
            clinica_id, empleado_id, tipo_profesional, colegio_profesional,
            numero_colegiatura, rne, registro_especialidad, firma_digital_path, estado
        ) VALUES (
            :clinica_id, :empleado_id, :tipo_profesional, :colegio_profesional,
            :numero_colegiatura, :rne, :registro_especialidad, :firma_digital_path, :estado
        )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':clinica_id' => $data['clinica_id'],
            ':empleado_id' => $data['empleado_id'],
            ':tipo_profesional' => $data['tipo_profesional'],
            ':colegio_profesional' => $data['colegio_profesional'] ?? null,
            ':numero_colegiatura' => $data['numero_colegiatura'] ?? null,
            ':rne' => $data['rne'] ?? null,
            ':registro_especialidad' => $data['registro_especialidad'] ?? null,
            ':firma_digital_path' => $data['firma_digital_path'] ?? null,
            ':estado' => $data['estado'] ?? 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = "UPDATE profesionales_salud SET 
            tipo_profesional = :tipo_profesional,
            colegio_profesional = :colegio_profesional,
            numero_colegiatura = :numero_colegiatura,
            rne = :rne,
            registro_especialidad = :registro_especialidad,
            firma_digital_path = :firma_digital_path,
            estado = :estado
            WHERE id_profesional = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':tipo_profesional' => $data['tipo_profesional'],
            ':colegio_profesional' => $data['colegio_profesional'] ?? null,
            ':numero_colegiatura' => $data['numero_colegiatura'] ?? null,
            ':rne' => $data['rne'] ?? null,
            ':registro_especialidad' => $data['registro_especialidad'] ?? null,
            ':firma_digital_path' => $data['firma_digital_path'] ?? null,
            ':estado' => $data['estado'] ?? 1,
            ':id' => $id,
        ]);
    }

    public function updateEstado(int $id, int $estado): void
    {
        $sql = "UPDATE profesionales_salud SET estado = :estado WHERE id_profesional = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':estado' => $estado,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE profesionales_salud SET estado = 0 WHERE id_profesional = :id');
        $stmt->execute(['id' => $id]);
    }
    public function assignEspecialidades(int $profesionalId, int $clinicaId, array $especialidadesIds): void
    {

        $stmt = $this->db->prepare('DELETE FROM profesional_especialidad WHERE profesional_id = :pid AND clinica_id = :cid');
        $stmt->execute([':pid' => $profesionalId, ':cid' => $clinicaId]);

        if (empty($especialidadesIds)) {
            return;
        }

        $sql = 'INSERT INTO profesional_especialidad (profesional_id, especialidad_id, clinica_id) VALUES ';
        $values = [];
        $params = [];
        foreach ($especialidadesIds as $i => $espId) {
            $values[] = "(:pid{$i}, :eid{$i}, :cid{$i})";
            $params[":pid{$i}"] = $profesionalId;
            $params[":eid{$i}"] = (int) $espId;
            $params[":cid{$i}"] = $clinicaId;
        }

        $sql .= implode(', ', $values);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    public function getEspecialidadesByProfesional(int $profesionalId, int $clinicaId): array
    {
        $stmt = $this->db->prepare('SELECT especialidad_id FROM profesional_especialidad WHERE profesional_id = :pid AND clinica_id = :cid');
        $stmt->execute([':pid' => $profesionalId, ':cid' => $clinicaId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }
    public function getAllEspecialidades(int $clinicaId): array
    {
        $stmt = $this->db->prepare('SELECT id_especialidad, nombre FROM especialidades WHERE clinica_id = :cid AND estado = 1 AND deleted_at IS NULL ORDER BY nombre ASC');
        $stmt->execute([':cid' => $clinicaId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getAllTiposProfesional(): array
    {
        $stmt = $this->db->prepare("SELECT id_tipo_profesional, nombre FROM tipos_profesional WHERE estado = 1 ORDER BY id_tipo_profesional ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
