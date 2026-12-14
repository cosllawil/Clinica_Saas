<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/AppointmentRepository.php';
require_once __DIR__ . '/../Repositories/AttentionRepository.php';
require_once __DIR__ . '/../Repositories/AuditLogRepository.php';
require_once __DIR__ . '/CitaEstadoService.php';

final class ClinicalAttentionService
{
    public function __construct(
        private readonly PDO $db,
        private readonly AppointmentRepositoryInterface $appointments,
        private readonly AttentionRepositoryInterface $attentions,
        private readonly AuditLogRepository $auditLogs,
    ) {}

    public static function fromDatabase(PDO $db): self
    {
        return new self($db, new AppointmentRepository($db), new AttentionRepository($db), new AuditLogRepository($db));
    }

    public function prepare(string $uuid, int $clinicaId, int $sedeId, int $userId, bool $consultation, callable $authorize, string $ip, string $userAgent, ?string $requestId): array
    {
        $this->assertActiveBranch($clinicaId, $sedeId);
        $this->db->beginTransaction();

        try {
            $appointment = $this->appointments->findClinicalAppointmentByUuid($uuid, $clinicaId, $sedeId, true);
            if ($appointment === null) {
                throw new DomainException('La cita no existe o no pertenece a la sede activa.');
            }

            if (!in_array($appointment['cita_estado'], ['RESERVADA', 'CONFIRMADA'], true)) {
                throw new DomainException('La cita no se encuentra disponible para atención.');
            }

            $this->validateAppointmentRelations($appointment);
            if ($appointment['fecha_cita'] !== (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d')) {
                throw new DomainException('Solo se pueden iniciar citas del día actual.');
            }
            $existing = $this->attentions->findForAppointment((int)$appointment['id_cita'], $clinicaId, $sedeId);
            if (!$authorize($appointment, $existing)) {
                throw new DomainException('No tienes autorización para iniciar esta atención.');
            }
            if ($existing && ($existing['tipo_atencion'] !== 'CONSULTA_EXTERNA' || !in_array($existing['estado'], ['ABIERTA','EN_ATENCION'], true))) {
                throw new DomainException('La atención de esta cita está cerrada o no corresponde a consulta externa.');
            }
            if ($consultation && (!$existing || $existing['estado'] === 'ABIERTA')) {
                (new CitaEstadoService($this->db))->assertConsultationReady((int)$appointment['id_cita'], $clinicaId, $sedeId, true);
            }
            if ($existing) {
                $this->db->commit();
                return $existing;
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

            $this->auditLogs->register([
                ':clinica_id' => $clinicaId,
                ':sede_id' => $sedeId,
                ':user_id' => $userId,
                ':action' => 'CREAR_ATENCION',
                ':module' => $consultation ? 'CONSULTA_EXTERNA' : 'TRIAJE',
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

            return ['id_atencion' => $attentionId, 'uuid' => $uuidAttention, 'numero_atencion' => $number, 'profesional_id' => (int)$appointment['profesional_id'], 'estado' => 'ABIERTA'];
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

    private function validateAppointmentRelations(array $appointment): void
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
