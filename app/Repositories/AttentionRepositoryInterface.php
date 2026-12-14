<?php

declare(strict_types=1);

interface AttentionRepositoryInterface
{
    public function findForAppointment(int $citaId, int $clinicaId, int $sedeId): ?array;
    public function create(array $attention): int;
    public function assignFinalNumber(int $attentionId, int $clinicaId): string;
}
