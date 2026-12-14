<?php

declare(strict_types=1);

/** Valores del ENUM existente programacion_medica.tipo_programacion. */
enum TipoProgramacionMedica: string
{
    case Normal = 'NORMAL';
    case Extraordinaria = 'EXTRAORDINARIA';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Normal => 'Normal',
            self::Extraordinaria => 'Extraordinaria',
        };
    }

    public static function opciones(): array
    {
        return array_map(static fn(self $tipo): array => [
            'codigo' => $tipo->value,
            'nombre' => $tipo->etiqueta(),
        ], self::cases());
    }
}
