<?php

declare(strict_types=1);

interface AppointmentRepositoryInterface
{

    public function findClinicalAppointmentByUuid(string $uuid, int $clinicaId, int $sedeId, bool $forUpdate = false): ?array;
    public function activeBranchExists(int $clinicaId, int $sedeId): bool;
}
