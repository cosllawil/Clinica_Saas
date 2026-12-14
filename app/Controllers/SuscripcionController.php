<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class SuscripcionController extends AuthenticatedDashboardController
{
    public function misPlanes(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            header('Location: /Clinica_Saas/login');
            exit;
        }

        require_once __DIR__ . '/../Services/PlanLimitsService.php';
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $planData = PlanLimitsService::getPlanDetailsAndUsage($clinicaId);

        if (!$planData) {
            $planData = [
                'plan' => [
                    'plan_nombre' => 'Ninguno',
                    'precio' => 0,
                    'moneda' => 'PEN',
                    'max_sedes' => 0,
                    'max_usuarios' => 0,
                    'max_profesionales' => 0,
                    'max_pacientes' => 0,
                    'estado' => 'INACTIVE',
                    'started_at' => null,
                    'fecha_fin' => null,
                    'billing_cycle' => 'MONTHLY',
                    'clinica_nombre' => 'Tu Clínica',
                    'clinica_ruc' => '00000000000'
                ],
                'usage' => ['sedes' => 0, 'usuarios' => 0, 'pacientes' => 0]
            ];
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $stmtPlanes = $db->query("SELECT * FROM planes ORDER BY precio_mensual ASC");
        $planesDisponibles = $stmtPlanes->fetchAll(PDO::FETCH_ASSOC);

        // Commercial descriptions only; access permissions remain in plan_modulos.
        $planMarketingFeatures = [
            'TRIAL' => ['Acceso de prueba a los módulos habilitados', 'Sin tarjeta de crédito'],
            'BASICO' => ['Gestión Clínica', 'Servicios Médicos', 'Enfermería', 'Médicos', 'Caja y Facturación', 'Reportes básicos'],
            'PRO' => ['Todo lo del plan Básico', 'Farmacia', 'Inventario', 'Compras', 'Seguros', 'Documentos', 'Reportes avanzados'],
            'ENTERPRISE' => ['Todo lo del plan Profesional', 'Contabilidad', 'Biomédicos', 'Administración']
        ];

        foreach ($planesDisponibles as &$plan) {
            $plan['modulos'] = $planMarketingFeatures[$plan['codigo']] ?? [];
        }
        unset($plan);

        $activeView = 'mis_planes';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function historialPagos(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            header('Location: /Clinica_Saas/login');
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $whereSql = "ps.clinica_id = :clinica_id";
        $params = [':clinica_id' => $clinicaId];

        if ($search !== '') {
            $whereSql .= " AND (ps.referencia LIKE :s1 OR ps.proveedor LIKE :s2 OR ps.metodo LIKE :s3 OR p.nombre LIKE :s4 OR ps.estado LIKE :s5 OR CAST(ps.monto AS CHAR) LIKE :s6)";
            $pattern = '%' . $search . '%';
            $params[':s1'] = $pattern;
            $params[':s2'] = $pattern;
            $params[':s3'] = $pattern;
            $params[':s4'] = $pattern;
            $params[':s5'] = $pattern;
            $params[':s6'] = $pattern;
        }

        $stmtCountPagos = $db->prepare("
            SELECT COUNT(*) 
            FROM pagos_saas ps
            LEFT JOIN suscripciones s ON ps.suscripcion_id = s.id_suscripcion
            LEFT JOIN planes p ON s.plan_id = p.id_plan
            WHERE $whereSql
        ");
        foreach ($params as $key => $val) {
            $stmtCountPagos->bindValue($key, $val);
        }
        $stmtCountPagos->execute();
        $totalRegistros = (int)$stmtCountPagos->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $stmt = $db->prepare("
            SELECT 
                ps.id_pago_saas,
                ps.referencia,
                ps.proveedor,
                ps.metodo,
                ps.moneda,
                ps.monto,
                ps.estado,
                ps.paid_at,
                ps.created_at,
                p.nombre AS plan_nombre,
                p.codigo AS plan_codigo,
                s.billing_cycle,
                s.started_at AS periodo_inicio,
                s.ends_at AS periodo_fin
            FROM pagos_saas ps
            LEFT JOIN suscripciones s ON ps.suscripcion_id = s.id_suscripcion
            LEFT JOIN planes p ON s.plan_id = p.id_plan
            WHERE $whereSql
            ORDER BY ps.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $pagos = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $stmtSusc = $db->prepare("
            SELECT s.*, p.nombre AS plan_nombre, p.precio_mensual, p.precio_anual
            FROM suscripciones s
            LEFT JOIN planes p ON s.plan_id = p.id_plan
            WHERE s.clinica_id = ?
            ORDER BY s.id_suscripcion DESC
            LIMIT 1
        ");
        $stmtSusc->execute([$clinicaId]);
        $suscripcionActual = $stmtSusc->fetch(\PDO::FETCH_ASSOC);
        $stmtTotal = $db->prepare("SELECT COALESCE(SUM(monto), 0) FROM pagos_saas WHERE clinica_id = ? AND estado = 'PAID'");
        $stmtTotal->execute([$clinicaId]);
        $totalPagado = $stmtTotal->fetchColumn();
        $stmtCount = $db->prepare("SELECT COUNT(*) FROM pagos_saas WHERE clinica_id = ? AND estado = 'PAID'");
        $stmtCount->execute([$clinicaId]);
        $totalTransacciones = $stmtCount->fetchColumn();
        $stmtPending = $db->prepare("SELECT COUNT(*) FROM pagos_saas WHERE clinica_id = ? AND estado = 'PENDING'");
        $stmtPending->execute([$clinicaId]);
        $pagosPendientes = $stmtPending->fetchColumn();
        $activeView = 'historial_pagos';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function suscripcion(): void
    {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            header('Location: /Clinica_Saas/');
            exit;
        }

        require __DIR__ . '/../Views/dashboard/suscripcion.php';
    }
}
