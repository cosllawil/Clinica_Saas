<?php

declare(strict_types=1);

require_once __DIR__ . '/AppointmentRepositoryInterface.php';

final class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function __construct(private readonly PDO $db) {}

    public function findClinicalAppointmentByUuid(string $uuid, int $clinicaId, int $sedeId, bool $forUpdate = false): ?array
    {
        $lock = $forUpdate ? ' FOR UPDATE' : '';
        $sql = "
            SELECT c.id_cita, c.uuid, c.codigo_cita, c.paciente_id, c.financiador_id, c.fecha_cita, c.hora_cita,
                   c.estado AS cita_estado, c.observacion,
                   p.clinica_id AS paciente_clinica_id, p.sede_id AS paciente_sede_id,
                   p.estado AS paciente_estado, p.deleted_at AS paciente_deleted_at,
                   p.nombres AS paciente_nombres, p.apellido_paterno, p.apellido_materno, p.foto,
                   p.numero_documento, p.tipo_documento, p.historia_clinica, p.fecha_nacimiento, p.sexo,
                   TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
                   pm.id_programacion, pm.servicio_id, pm.profesional_id, pm.consultorio_id,
                   s.nombre AS servicio_nombre, s.tipo AS servicio_tipo, s.estado AS servicio_estado,
                   s.deleted_at AS servicio_deleted_at,
                   esp.nombre AS especialidad_nombre, esp.codigo AS especialidad_codigo,
                   ps.estado AS profesional_estado,
                   CONCAT_WS(' ', e.nombres, e.apellido_paterno, e.apellido_materno) AS medico_nombre,
                   co.nombre AS consultorio_nombre, co.codigo AS consultorio_codigo,
                   f.nombre AS financiador_nombre, f.estado AS financiador_estado, f.tipo AS financiador_tipo,
                   c.created_at,
                   CONCAT_WS(' ', u.nombres, u.apellidos) AS usuario_nombre
            FROM citas c
            INNER JOIN pacientes p ON p.id_paciente = c.paciente_id
                AND p.clinica_id = c.clinica_id
            INNER JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id
                AND pm.clinica_id = c.clinica_id AND pm.sede_id = c.sede_id
            INNER JOIN servicios s ON s.id_servicio = pm.servicio_id
                AND s.clinica_id = c.clinica_id AND s.sede_id = c.sede_id
            INNER JOIN profesionales_salud ps ON ps.id_profesional = pm.profesional_id
                AND ps.clinica_id = c.clinica_id
            INNER JOIN empleados e ON e.id_empleado = ps.empleado_id
                AND e.clinica_id = c.clinica_id
            LEFT JOIN especialidades esp ON esp.id_especialidad = pm.especialidad_id
                AND esp.clinica_id = c.clinica_id
            LEFT JOIN consultorios co ON co.id_consultorio = pm.consultorio_id
                AND co.clinica_id = c.clinica_id AND co.sede_id = c.sede_id
            LEFT JOIN financiadores f ON f.id_financiador = c.financiador_id
                AND f.clinica_id = c.clinica_id
            LEFT JOIN usuarios u ON u.id_usuario = c.usuario_id
            WHERE c.uuid = :uuid
              AND c.clinica_id = :clinica_id
              AND c.sede_id = :sede_id
            LIMIT 1$lock
        ";
        $statement = $this->db->prepare($sql);
        $statement->execute([
            ':uuid' => $uuid,
            ':clinica_id' => $clinicaId,
            ':sede_id' => $sedeId,
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function activeBranchExists(int $clinicaId, int $sedeId): bool
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM sedes WHERE id_sede = :sede_id AND clinica_id = :clinica_id AND estado = 1 AND deleted_at IS NULL LIMIT 1'
        );
        $statement->execute([':clinica_id' => $clinicaId, ':sede_id' => $sedeId]);

        return (bool) $statement->fetchColumn();
    }
}
