<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/AppointmentRepositoryInterface.php';
require_once __DIR__ . '/../Repositories/AttentionRepositoryInterface.php';
require_once __DIR__ . '/../Repositories/AuditLogRepository.php';
require_once __DIR__ . '/CitaEstadoService.php';

final class AdmissionService
{
    public function __construct(
        private readonly PDO $db,
        private readonly AppointmentRepositoryInterface $appointments,
        private readonly AttentionRepositoryInterface $attentions,
        private readonly AuditLogRepository $auditLogs,
    ) {}

    public function listAppointments(int $clinicaId, int $sedeId, array $filters, int $limit, int $offset): array
    {
        $this->assertActiveBranch($clinicaId, $sedeId);

        $rows = $this->appointments->findScheduledForAdmission($clinicaId, $sedeId, $filters, $limit, $offset);
        foreach ($rows as &$row) {
            $row = array_replace($row, (new CitaEstadoService($this->db))->evaluar($row, $clinicaId, $sedeId));
        }
        unset($row);
        return $rows;
    }

    public function countAppointments(int $clinicaId, int $sedeId, array $filters): int
    {
        $this->assertActiveBranch($clinicaId, $sedeId);

        return $this->appointments->countScheduledForAdmission($clinicaId, $sedeId, $filters);
    }

    public function filterOptions(int $clinicaId, int $sedeId, string $fecha): array
    {
        $this->assertActiveBranch($clinicaId, $sedeId);

        return $this->appointments->findAdmissionFilters($clinicaId, $sedeId, $fecha);
    }

    public function appointmentDetail(string $uuid, int $clinicaId, int $sedeId): array
    {
        $this->assertActiveBranch($clinicaId, $sedeId);
        $appointment = $this->appointments->findAdmissionDetailByUuid($uuid, $clinicaId, $sedeId);

        if ($appointment === null) {
            throw new DomainException('La cita no existe o no pertenece a la sede activa.');
        }

        $appointment = array_replace($appointment, (new CitaEstadoService($this->db))->evaluar($appointment, $clinicaId, $sedeId));
        return $appointment;
    }

    public function admit(string $uuid, int $clinicaId, int $sedeId, int $userId, string $ip, string $userAgent, ?string $requestId): array
    {
        $this->assertActiveBranch($clinicaId, $sedeId);
        $this->db->beginTransaction();

        try {
            $appointment = $this->appointments->findAdmissionDetailByUuid($uuid, $clinicaId, $sedeId, true);
            if ($appointment === null) {
                throw new DomainException('La cita no existe o no pertenece a la sede activa.');
            }

            if (!in_array($appointment['cita_estado'], ['RESERVADA', 'CONFIRMADA'], true)) {
                throw new DomainException('La cita no se encuentra disponible para admisión.');
            }

            $this->validateAdmissionRelations($appointment);
            if ($appointment['fecha_cita'] !== (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d')) {
                throw new DomainException('Solo se pueden admitir citas del día actual.');
            }
            if (!(new CitaEstadoService($this->db))->evaluar($appointment, $clinicaId, $sedeId, true)['habilitada']) {
                throw new DomainException('La cita requiere validar el seguro o confirmar el pago pendiente en Caja POS.');
            }

            if ($this->attentions->existsForAppointment((int) $appointment['id_cita'], $clinicaId)) {
                throw new DomainException('Esta cita ya fue admitida.');
            }

            $uuidAttention = $this->uuidV4();
            $temporaryNumber = 'TMP-' . substr(str_replace('-', '', $uuidAttention), 0, 24);
            $now = (new DateTimeImmutable('now', new DateTimeZone('America/Lima')))->format('Y-m-d H:i:s');

            $attentionId = $this->attentions->create([
                ':clinica_id' => $clinicaId,
                ':sede_id' => $sedeId,
                ':uuid' => $uuidAttention,
                ':numero_atencion' => $temporaryNumber,
                ':paciente_id' => (int) $appointment['paciente_id'],
                ':cita_id' => (int) $appointment['id_cita'],
                ':servicio_id' => (int) $appointment['servicio_id'],
                ':profesional_id' => (int) $appointment['profesional_id'],
                ':financiador_id' => $appointment['financiador_id'] === null ? null : (int) $appointment['financiador_id'],
                ':tipo_atencion' => 'CONSULTA_EXTERNA',
                ':fecha_ingreso' => $now,
                ':estado' => 'ABIERTA',
                ':observacion' => $appointment['observacion'] === '' ? null : $appointment['observacion'],
            ]);
            $number = $this->attentions->assignFinalNumber($attentionId, $clinicaId);

            $this->auditLogs->registerAdmission([
                ':clinica_id' => $clinicaId,
                ':sede_id' => $sedeId,
                ':user_id' => $userId,
                ':action' => 'ADMITIR',
                ':module' => 'ADMISION',
                ':entity' => 'ATENCION',
                ':entity_id' => $attentionId,
                ':old_values' => null,
                ':new_values' => json_encode([
                    'cita_id' => (int) $appointment['id_cita'],
                    'atencion_id' => $attentionId,
                    'numero_atencion' => $number,
                    'paciente_id' => (int) $appointment['paciente_id'],
                    'estado' => 'ABIERTA',
                ], JSON_THROW_ON_ERROR),
                ':ip' => $ip === '' ? null : substr($ip, 0, 45),
                ':user_agent' => $userAgent === '' ? null : $userAgent,
                ':request_id' => $requestId === null || $requestId === '' ? null : substr($requestId, 0, 64),
            ]);

            $this->db->commit();

            return ['id_atencion' => $attentionId, 'numero_atencion' => $number];
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }

    private function assertActiveBranch(int $clinicaId, int $sedeId): void
    {
        if ($clinicaId <= 0 || $sedeId <= 0 || !$this->appointments->activeBranchExists($clinicaId, $sedeId)) {
            throw new DomainException('La clínica o sede activa no es válida.');
        }
    }

    private function validateAdmissionRelations(array $appointment): void
    {
        if ((int) $appointment['paciente_estado'] !== 1 || $appointment['paciente_deleted_at'] !== null) {
            throw new DomainException('El paciente de la cita no se encuentra disponible.');
        }

        if ((int) $appointment['servicio_estado'] !== 1 || $appointment['servicio_deleted_at'] !== null) {
            throw new DomainException('El servicio de la cita no se encuentra disponible.');
        }

        if ($appointment['servicio_tipo'] !== 'CONSULTA_EXTERNA') {
            throw new DomainException('La cita no corresponde a una consulta externa.');
        }

        if ((int) $appointment['profesional_estado'] !== 1) {
            throw new DomainException('El profesional de la cita no se encuentra disponible.');
        }

        if ($appointment['financiador_id'] !== null && ((int) $appointment['financiador_estado'] !== 1)) {
            throw new DomainException('El financiador de la cita no se encuentra disponible.');
        }
    }

    private function uuidV4(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        $hex = bin2hex($bytes);

        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12),
        );
    }
}
