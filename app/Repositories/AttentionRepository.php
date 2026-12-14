<?php

declare(strict_types=1);

require_once __DIR__ . '/AttentionRepositoryInterface.php';

final class AttentionRepository implements AttentionRepositoryInterface
{
    public function __construct(private readonly PDO $db) {}

    // The caller holds the appointment lock in the same transaction.
    public function findForAppointment(int $citaId, int $clinicaId, int $sedeId): ?array
    {
        $statement = $this->db->prepare('SELECT id_atencion, uuid, numero_atencion, profesional_id, estado, tipo_atencion FROM atenciones WHERE cita_id = ? AND clinica_id = ? AND sede_id = ? ORDER BY id_atencion LIMIT 2 FOR UPDATE');
        $statement->execute([$citaId, $clinicaId, $sedeId]);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows) > 1) throw new DomainException('La cita tiene atenciones duplicadas. Solicita una revisión administrativa.');
        return $rows[0] ?? null;
    }

    public function create(array $attention): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO atenciones (
                clinica_id, sede_id, uuid, numero_atencion, paciente_id, cita_id,
                servicio_id, profesional_id, financiador_id, tipo_atencion,
                fecha_ingreso, estado, observacion
            ) VALUES (
                :clinica_id, :sede_id, :uuid, :numero_atencion, :paciente_id, :cita_id,
                :servicio_id, :profesional_id, :financiador_id, :tipo_atencion,
                :fecha_ingreso, :estado, :observacion
            )'
        );
        $statement->execute($attention);

        return (int) $this->db->lastInsertId();
    }

    public function assignFinalNumber(int $attentionId, int $clinicaId): string
    {
        // Las citas SIS reservan el número antes del ingreso; las demás conservan el correlativo histórico.
        $reserved = $this->db->prepare('SELECT c.numero_atencion_reservado FROM atenciones a JOIN citas c ON c.id_cita=a.cita_id AND c.clinica_id=a.clinica_id AND c.sede_id=a.sede_id WHERE a.id_atencion=? AND a.clinica_id=?');
        $reserved->execute([$attentionId, $clinicaId]);
        $number = $reserved->fetchColumn() ?: 'AT-' . str_pad((string) $attentionId, 6, '0', STR_PAD_LEFT);
        $statement = $this->db->prepare(
            'UPDATE atenciones
             SET numero_atencion = :numero_atencion
             WHERE id_atencion = :id_atencion AND clinica_id = :clinica_id'
        );
        $statement->execute([
            ':numero_atencion' => $number,
            ':id_atencion' => $attentionId,
            ':clinica_id' => $clinicaId,
        ]);

        if ($statement->rowCount() !== 1) {
            throw new RuntimeException('No se pudo asignar el número de atención.');
        }

        return $number;
    }
}
