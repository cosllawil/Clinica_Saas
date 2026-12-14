<?php

declare(strict_types=1);

final class Role
{
    public const SUPERADMIN = 'SUPERADMIN';
    public const ADMIN_CLINICA = 'ADMIN_CLINICA';
    public const MEDICO = 'MEDICO';
    public const ENFERMERA = 'ENFERMERA';
    public const RECEPCIONISTA = 'RECEPCIONISTA';
    public const PACIENTE = 'PACIENTE';

    public static function getAll(): array
    {
        return [
            self::SUPERADMIN => 'Super Administrador',
            self::ADMIN_CLINICA => 'Administrador de Clínica',
            self::MEDICO => 'Médico / Especialista',
            self::ENFERMERA => 'Enfermera(o)',
            self::RECEPCIONISTA => 'Recepcionista',
            self::PACIENTE => 'Paciente',
        ];
    }

    public static function isValid(string $role): bool
    {
        return array_key_exists($role, self::getAll());
    }
}
