<?php

declare(strict_types=1);

/** Correlativos de catálogos, con el mismo ámbito de sus índices únicos. */
final class CatalogoCodigoService
{
    public static function siguiente(PDO $db, string $catalogo, int $clinicaId, ?int $sedeId = null): string
    {
        if ($clinicaId <= 0 || (in_array($catalogo, ['turnos', 'turnos_personal', 'servicios', 'consultorios', 'areas'], true) && ($sedeId ?? 0) <= 0)) {
            throw new InvalidArgumentException('Ámbito de catálogo inválido.');
        }
        switch ($catalogo) {
            case 'turnos':
                $prefijo = 'TUR-';
                $where = 'clinica_id = ? AND sede_id = ?';
                $params = [$clinicaId, $sedeId];
                break;
            case 'turnos_personal':
                $prefijo = 'TPE-';
                $where = 'clinica_id = ? AND sede_id = ?';
                $params = [$clinicaId, $sedeId];
                break;
            case 'tipos_prestacion':
                $prefijo = 'TPR-';
                $where = 'clinica_id = ?';
                $params = [$clinicaId];
                break;
            case 'especialidades':
                $prefijo = 'ESP-';
                $where = 'clinica_id = ?';
                $params = [$clinicaId];
                break;
            case 'servicios':
                $prefijo = 'SER-';
                $where = 'clinica_id = ? AND sede_id = ?';
                $params = [$clinicaId, $sedeId];
                break;
            case 'consultorios':
                $prefijo = 'CON-';
                $where = 'clinica_id = ? AND sede_id = ?';
                $params = [$clinicaId, $sedeId];
                break;
            case 'areas':
                $prefijo = 'ARE-';
                $where = 'clinica_id = ? AND sede_id = ?';
                $params = [$clinicaId, $sedeId];
                break;
            case 'cargos':
                $prefijo = 'CAR-';
                $where = 'clinica_id = ?';
                $params = [$clinicaId];
                break;
            default:
                throw new InvalidArgumentException('Catálogo inválido.');
        }
        // Incluye registros inactivos y eliminados lógicamente: sus códigos siguen ocupados.
        $stmt = $db->prepare("SELECT COALESCE(MAX(CAST(SUBSTRING(codigo, 5) AS UNSIGNED)), 0) FROM {$catalogo} WHERE {$where} AND codigo REGEXP ?");
        $stmt->execute([...$params, '^' . $prefijo . '[0-9]{1,15}$']);
        $numero = (int) $stmt->fetchColumn() + 1;
        return $prefijo . str_pad((string) $numero, 4, '0', STR_PAD_LEFT);
    }

    /** Recalcula al guardar; el índice UNIQUE resuelve carreras entre formularios. */
    public static function insertar(PDO $db, string $catalogo, int $clinicaId, ?int $sedeId, callable $insertar): string
    {
        for ($intento = 0; $intento < 5; $intento++) {
            $codigo = self::siguiente($db, $catalogo, $clinicaId, $sedeId);
            try {
                $insertar($codigo);
                return $codigo;
            } catch (PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) !== 1062 || $intento === 4) {
                    throw $e;
                }
            }
        }
        throw new LogicException('No se pudo generar el código.');
    }
}
