<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/Database.php';

final class PlanLimitsService
{
    public static function isSubscriptionExpired(int $clinicaId): bool
    {
        return self::getSubscriptionDaysExpired($clinicaId) > 0;
    }

    public static function getSubscriptionDaysExpired(int $clinicaId): int
    {
        if ($clinicaId <= 0) return 0;
        $details = self::getPlanDetailsAndUsage($clinicaId);
        $endsAt = $details['plan']['fecha_fin'] ?? null;
        if (!$endsAt) return 0;
        try {
            $end = new DateTimeImmutable($endsAt);
            $now = new DateTimeImmutable('now');
            return $end < $now ? max(1, (int) $end->diff($now)->days) : 0;
        } catch (Exception) {
            return 0;
        }
    }

    private static function getLimits(int $clinicaId): ?array
    {
        $db = Database::connection();
        $stmt = $db->prepare("
            SELECT p.max_sedes, p.max_usuarios, p.max_profesionales, p.max_pacientes 
            FROM suscripciones s 
            JOIN planes p ON s.plan_id = p.id_plan 
            WHERE s.clinica_id = ? AND s.estado IN ('ACTIVE', 'TRIAL')
            ORDER BY s.id_suscripcion DESC LIMIT 1
        ");
        $stmt->execute([$clinicaId]);
        $limits = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($limits) {
            return $limits;
        }

        $stmtTrial = $db->prepare("
            SELECT max_sedes, max_usuarios, max_profesionales, max_pacientes 
            FROM planes 
            WHERE codigo = 'TRIAL' OR tipo = 'TRIAL' 
            LIMIT 1
        ");
        $stmtTrial->execute();
        return $stmtTrial->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function getPlanDetailsAndUsage(int $clinicaId): ?array
    {
        $db = Database::connection();
        $stmt = $db->prepare("
            SELECT p.nombre AS plan_nombre, p.precio_mensual AS precio, 'PEN' AS moneda, p.max_sedes, p.max_usuarios, p.max_profesionales, p.max_pacientes, s.estado, s.started_at, s.ends_at AS fecha_fin, s.billing_cycle, c.nombre_comercial AS clinica_nombre, c.ruc AS clinica_ruc
            FROM suscripciones s 
            JOIN planes p ON s.plan_id = p.id_plan 
            JOIN clinicas c ON s.clinica_id = c.id_clinica
            WHERE s.clinica_id = ? 
            ORDER BY s.id_suscripcion DESC LIMIT 1
        ");
        $stmt->execute([$clinicaId]);
        $plan = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$plan) {

            $stmtClin = $db->prepare("SELECT nombre_comercial, ruc, created_at FROM clinicas WHERE id_clinica = ?");
            $stmtClin->execute([$clinicaId]);
            $clinica = $stmtClin->fetch(PDO::FETCH_ASSOC);

            if (!$clinica) return null;

            $stmtTrial = $db->prepare("
                SELECT nombre AS plan_nombre, precio_mensual AS precio, 'PEN' AS moneda, max_sedes, max_usuarios, max_profesionales, max_pacientes
                FROM planes 
                WHERE codigo = 'TRIAL' OR tipo = 'TRIAL' 
                LIMIT 1
            ");
            $stmtTrial->execute();
            $trialPlan = $stmtTrial->fetch(PDO::FETCH_ASSOC);

            if (!$trialPlan) return null;

            $createdAt = new DateTime($clinica['created_at']);
            $endDate = (clone $createdAt)->modify('+15 days');

            $plan = array_merge($trialPlan, [
                'estado' => 'TRIAL',
                'started_at' => $createdAt->format('Y-m-d H:i:s'),
                'fecha_fin' => $endDate->format('Y-m-d H:i:s'),
                'billing_cycle' => 'TRIAL',
                'clinica_nombre' => $clinica['nombre_comercial'],
                'clinica_ruc' => $clinica['ruc']
            ]);
        }

        $usage = [];
        $usage['sedes'] = (int) $db->query("SELECT COUNT(*) FROM sedes WHERE clinica_id = $clinicaId AND deleted_at IS NULL")->fetchColumn();
        $usage['usuarios'] = (int) $db->query("SELECT COUNT(*) FROM usuarios WHERE clinica_id = $clinicaId AND deleted_at IS NULL")->fetchColumn();
        $usage['pacientes'] = (int) $db->query("SELECT COUNT(*) FROM pacientes WHERE clinica_id = $clinicaId AND deleted_at IS NULL")->fetchColumn();

        return [
            'plan' => $plan,
            'usage' => $usage
        ];
    }

    private const RESOURCES = [
        'sedes' => ['sedes', 'max_sedes', ' AND deleted_at IS NULL'],
        'pacientes' => ['pacientes', 'max_pacientes', ' AND deleted_at IS NULL'],
        'usuarios' => ['usuarios', 'max_usuarios', ' AND deleted_at IS NULL'],
        'profesionales' => ['profesionales_salud', 'max_profesionales', ''],
    ];

    private static function canAdd(string $entity, int $clinicaId): bool
    {
        $resource = self::RESOURCES[$entity] ?? null;
        if ($clinicaId <= 0 || !$resource) return false;
        $limits = self::getLimits($clinicaId);
        if (!$limits) return false;
        [$table, $limitKey, $filter] = $resource;
        $stmt = Database::connection()->prepare("SELECT COUNT(*) FROM {$table} WHERE clinica_id = ?{$filter}");
        $stmt->execute([$clinicaId]);
        // NULL means unlimited; zero remains a real limit.
        return $limits[$limitKey] === null || (int) $stmt->fetchColumn() < (int) $limits[$limitKey];
    }

    public static function canAddSede(int $clinicaId): bool
    {
        return self::canAdd('sedes', $clinicaId);
    }

    public static function canAddPaciente(int $clinicaId): bool
    {
        return self::canAdd('pacientes', $clinicaId);
    }

    public static function canAddUsuario(int $clinicaId): bool
    {
        return self::canAdd('usuarios', $clinicaId);
    }

    public static function canAddProfesional(int $clinicaId): bool
    {
        return self::canAdd('profesionales', $clinicaId);
    }

    private static function limitMessage(string $entity): string
    {
        $resource = isset(self::RESOURCES[$entity]) ? " de {$entity}" : '';
        return "Ha alcanzado el límite{$resource} permitido por su plan actual.";
    }

    public static function enforceLimitOrRedirect(string $entity, int $clinicaId, string $redirectUrl): void
    {
        $entity = strtolower($entity);
        if (self::canAdd($entity, $clinicaId)) return;
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash_error'] = self::limitMessage($entity);
        header('Location: ' . $redirectUrl);
        exit;
    }

    public static function enforceLimitOrJson(string $entity, int $clinicaId): void
    {
        $entity = strtolower($entity);
        if (self::canAdd($entity, $clinicaId)) return;
        $errorMsg = self::limitMessage($entity);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $errorMsg, 'message' => $errorMsg]);
        exit;
    }
}
