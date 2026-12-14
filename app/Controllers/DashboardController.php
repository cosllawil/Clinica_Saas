<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class DashboardController extends AuthenticatedDashboardController
{
    public function index(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $setupRequired = empty($_SESSION['clinica_configurada']);
        if (!$setupRequired && ($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN' && !empty($_SESSION['clinica_id']) && empty($_SESSION['sede_elegida'])) {
            $branchCountStmt = Database::connection()->prepare('SELECT COUNT(*) FROM sedes WHERE clinica_id = ? AND deleted_at IS NULL AND estado = 1');
            $branchCountStmt->execute([(int) $_SESSION['clinica_id']]);
            if ((int) $branchCountStmt->fetchColumn() > 1) {
                header('Location: /Clinica_Saas/elegirsede');
                exit;
            }
        }
        $userStatement = Database::connection()->prepare('SELECT email, apellidos FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $userStatement->execute([(int) $_SESSION['usuario_id']]);
        if ($userData = $userStatement->fetch()) {
            $_SESSION['email'] = $userData['email'] ?? '';
            $_SESSION['apellidos'] = $userData['apellidos'] ?? '';
        }
        $showTrialBanner = false;
        $trialDaysLeft = 0;
        $hideWelcomeBanner = false;
        $bannerType = 'trial';
        $isExpired = false;
        $daysExpired = 0;

        if (($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN' && !empty($_SESSION['clinica_id'])) {
            $db = Database::connection();
            $stmtSusc = $db->prepare("SELECT estado, trial_ends_at, ends_at FROM suscripciones WHERE clinica_id = ? ORDER BY id_suscripcion DESC LIMIT 1");
            $stmtSusc->execute([(int)$_SESSION['clinica_id']]);
            $susc = $stmtSusc->fetch(PDO::FETCH_ASSOC);
            $now = new DateTime();
            $today = new DateTime($now->format('Y-m-d'));

            if ($susc) {
                if ($susc['estado'] === 'TRIAL' && !empty($susc['trial_ends_at'])) {
                    $endDate = new DateTime($susc['trial_ends_at']);
                    $targetDay = new DateTime($endDate->format('Y-m-d'));

                    if ($now > $endDate) {
                        $isExpired = true;
                        $daysExpired = max(1, (int)$targetDay->diff($today)->format('%a'));
                        $trialDaysLeft = -$daysExpired;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } else {
                        $calDays = (int)$today->diff($targetDay)->format('%r%a');
                        $daysLeft = max(1, $calDays);
                        $trialDaysLeft = $daysLeft;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'trial';
                    }
                } elseif ($susc['estado'] === 'ACTIVE' && !empty($susc['ends_at'])) {
                    $endDate = new DateTime($susc['ends_at']);
                    $targetDay = new DateTime($endDate->format('Y-m-d'));

                    if ($now > $endDate) {
                        $isExpired = true;
                        $daysExpired = max(1, (int)$targetDay->diff($today)->format('%a'));
                        $trialDaysLeft = -$daysExpired;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } else {
                        $calDays = (int)$today->diff($targetDay)->format('%r%a');
                        $daysLeft = max(1, $calDays);
                        if ($daysLeft <= 2) {
                            $trialDaysLeft = $daysLeft;
                            $showTrialBanner = true;
                            $hideWelcomeBanner = true;
                            $bannerType = 'expiring';
                        }
                    }
                }
            } else {

                $stmtClin = $db->prepare("SELECT created_at FROM clinicas WHERE id_clinica = ? LIMIT 1");
                $stmtClin->execute([(int)$_SESSION['clinica_id']]);
                $clinica = $stmtClin->fetch(PDO::FETCH_ASSOC);

                if ($clinica) {
                    $createdAt = new DateTime($clinica['created_at']);
                    $endDate = (clone $createdAt)->modify('+15 days');
                    $targetDay = new DateTime($endDate->format('Y-m-d'));

                    if ($now > $endDate) {
                        $isExpired = true;
                        $daysExpired = max(1, (int)$targetDay->diff($today)->format('%a'));
                        $trialDaysLeft = -$daysExpired;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } else {
                        $calDays = (int)$today->diff($targetDay)->format('%r%a');
                        $daysLeft = max(1, $calDays);
                        $trialDaysLeft = $daysLeft;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'trial';
                    }
                }
            }

            $_SESSION['suscripcion_expirada'] = $isExpired;
            $_SESSION['dias_vencidos'] = $daysExpired;

            if ($isExpired && $daysExpired > 7) {
                header('Location: /Clinica_Saas/suscripcion');
                exit;
            }
        }

        $db = Database::connection();
        $isSuperadmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';

        if ($isSuperadmin) {
            $stmtClinicas = $db->query("SELECT COUNT(*) FROM clinicas");
            $total_clinicas = $stmtClinicas->fetchColumn();
            $stmtNuevos = $db->query("SELECT COUNT(*) FROM clinicas WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
            $nuevas_clinicas = $stmtNuevos->fetchColumn();
            $stmtUsr = $db->query("SELECT COUNT(*) FROM usuarios");
            $total_usuarios = $stmtUsr->fetchColumn();
            $stmtNuevosUsr = $db->query("SELECT COUNT(*) FROM usuarios WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
            $nuevos_usuarios = $stmtNuevosUsr->fetchColumn();
            $stmtSusc = $db->query("SELECT COUNT(*) FROM suscripciones WHERE estado = 'ACTIVE'");
            $suscripciones_activas = $stmtSusc->fetchColumn();
            $stmtNuevasSusc = $db->query("SELECT COUNT(*) FROM suscripciones WHERE estado = 'ACTIVE' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
            $nuevas_suscripciones = $stmtNuevasSusc->fetchColumn();
            $stmtIngresos = $db->query("
                SELECT SUM(pl.precio_mensual) 
                FROM suscripciones s 
                JOIN planes pl ON s.plan_id = pl.id_plan 
                WHERE s.estado = 'ACTIVE'
            ");
            $ingresos_mensuales = (float) ($stmtIngresos->fetchColumn() ?: 0);

            $stmtNuevosIngresos = $db->query("
                SELECT SUM(pl.precio_mensual) 
                FROM suscripciones s 
                JOIN planes pl ON s.plan_id = pl.id_plan 
                WHERE s.estado = 'ACTIVE' 
                AND MONTH(s.created_at) = MONTH(CURRENT_DATE()) 
                AND YEAR(s.created_at) = YEAR(CURRENT_DATE())
            ");
            $ingresos_nuevos_mes = (float) ($stmtNuevosIngresos->fetchColumn() ?: 0);
            $ingresos_mes_anterior = max(1, ($ingresos_mensuales - $ingresos_nuevos_mes));
            $crecimiento_ingresos = ($ingresos_mes_anterior > 0 && $ingresos_mensuales > 0) ? round((($ingresos_mensuales - $ingresos_mes_anterior) / $ingresos_mes_anterior) * 100, 1) : 0;
            $stmtAcumulados = $db->query("SELECT SUM(monto) FROM pagos_saas WHERE estado = 'PAID'");
            $ingresos_acumulados = (float) ($stmtAcumulados->fetchColumn() ?: 0);
            $stmtPagosMes = $db->query("SELECT SUM(monto) FROM pagos_saas WHERE estado = 'PAID' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
            $pagos_mes_actual = (float) ($stmtPagosMes->fetchColumn() ?: 0);
            $pagos_mes_anterior = max(1, $ingresos_acumulados - $pagos_mes_actual);
            $crecimiento_acumulado = ($pagos_mes_anterior > 0 && $ingresos_acumulados > 0) ? round((($pagos_mes_actual) / $pagos_mes_anterior) * 100, 1) : 0;
            $meses_labels = [];
            $meses_nombres = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
            for ($i = 5; $i >= 0; $i--) {
                $mesIndex = (int)date('n', strtotime("-$i months")) - 1;
                $meses_labels[] = $meses_nombres[$mesIndex];
            }

            $stmtVencer = $db->query("
                SELECT c.nombre_comercial, s.estado, s.ends_at, s.trial_ends_at 
                FROM suscripciones s 
                JOIN clinicas c ON s.clinica_id = c.id_clinica 
                WHERE s.estado IN ('TRIAL', 'ACTIVE') 
                ORDER BY LEAST(COALESCE(s.ends_at, '9999-12-31'), COALESCE(s.trial_ends_at, '9999-12-31')) ASC 
                LIMIT 50
            ");
            $clinicas_por_vencer = $stmtVencer->fetchAll(PDO::FETCH_ASSOC);
            $stmtPlanes = $db->query("
                SELECT p.nombre, COUNT(s.id_suscripcion) as total 
                FROM planes p 
                LEFT JOIN suscripciones s ON p.id_plan = s.plan_id AND s.estado IN ('ACTIVE', 'TRIAL') 
                WHERE p.nombre != 'Periodo de Prueba'
                GROUP BY p.id_plan, p.nombre
                ORDER BY p.id_plan ASC
            ");
            $distribucion_planes = $stmtPlanes->fetchAll(PDO::FETCH_ASSOC);
            $total_suscripciones_grafico = array_sum(array_column($distribucion_planes, 'total'));
            $colores_planes = ['#3b82f6', '#10b981', '#8b5cf6'];
            foreach ($distribucion_planes as $index => &$plan) {
                $plan['color'] = $colores_planes[$index % count($colores_planes)];
                $plan['porcentaje'] = $total_suscripciones_grafico > 0 ? round(($plan['total'] / $total_suscripciones_grafico) * 100, 1) : 0;
            }
            unset($plan);
            $data['distribucion_planes'] = $distribucion_planes;
            $data['total_suscripciones_grafico'] = $total_suscripciones_grafico;
            $stmtBackups = $db->query("
                SELECT 
                    (SELECT fecha_backup FROM system_backups WHERE estado = 'EXITOSO' ORDER BY fecha_backup DESC LIMIT 1) as ultimo_backup,
                    (SELECT fecha_backup FROM system_backups WHERE estado = 'PROGRAMADO' ORDER BY fecha_backup ASC LIMIT 1) as siguiente_programado,
                    (SELECT COUNT(*) FROM system_backups WHERE estado = 'FALLIDO') as backups_fallidos
            ");
            $backups_stats = $stmtBackups->fetch(PDO::FETCH_ASSOC);
            $data['backups_stats'] = $backups_stats;
            $stmtUltimas = $db->query("
                SELECT 
                    c.nombre_comercial,
                    COALESCE(p.nombre, 'Sin plan') as plan,
                    c.estado,
                    (SELECT COUNT(*) FROM usuarios_clinicas WHERE clinica_id = c.id_clinica) as usuarios,
                    c.created_at
                FROM clinicas c
                LEFT JOIN (
                    SELECT clinica_id, MAX(plan_id) as plan_id 
                    FROM suscripciones 
                    WHERE estado IN ('ACTIVE', 'TRIAL')
                    GROUP BY clinica_id
                ) s ON c.id_clinica = s.clinica_id
                LEFT JOIN planes p ON s.plan_id = p.id_plan
                WHERE MONTH(c.created_at) = MONTH(CURRENT_DATE())
                AND YEAR(c.created_at) = YEAR(CURRENT_DATE())
                ORDER BY c.created_at DESC
                LIMIT 5
            ");
            $ultimas_clinicas = $stmtUltimas->fetchAll(PDO::FETCH_ASSOC);
            $data['ultimas_clinicas'] = $ultimas_clinicas;
        } elseif (!empty($_SESSION['clinica_id'])) {

            $c_id = (int) $_SESSION['clinica_id'];
            $sede_id = (int) ($_SESSION['sede_id'] ?? 0);
            $stmtPac = $db->prepare("SELECT COUNT(*) FROM pacientes WHERE clinica_id = ? AND sede_id = ?");
            $stmtPac->execute([$c_id, $sede_id]);
            $total_pacientes = $stmtPac->fetchColumn();
            $stmtCitasM = $db->prepare("SELECT COUNT(*) FROM citas WHERE clinica_id = ? AND sede_id = ? AND MONTH(fecha_cita) = MONTH(CURRENT_DATE()) AND YEAR(fecha_cita) = YEAR(CURRENT_DATE())");
            $stmtCitasM->execute([$c_id, $sede_id]);
            $citas_mes = $stmtCitasM->fetchColumn();
            $stmtIng = $db->prepare("SELECT COALESCE(SUM(total), 0) FROM comprobantes WHERE clinica_id = ? AND sede_id = ? AND estado = 'EMITIDO' AND MONTH(fecha) = MONTH(CURRENT_DATE()) AND YEAR(fecha) = YEAR(CURRENT_DATE())");
            $stmtIng->execute([$c_id, $sede_id]);
            $ingresos_mes = $stmtIng->fetchColumn();
            $stmtIngAnual = $db->prepare("SELECT COALESCE(SUM(total), 0) FROM comprobantes WHERE clinica_id = ? AND sede_id = ? AND estado = 'EMITIDO' AND YEAR(fecha) = YEAR(CURRENT_DATE())");
            $stmtIngAnual->execute([$c_id, $sede_id]);
            $ingresos_anio = $stmtIngAnual->fetchColumn();
            $stmtCitasHoy = $db->prepare("SELECT COUNT(*) FROM citas WHERE clinica_id = ? AND sede_id = ? AND fecha_cita = CURRENT_DATE() AND estado != 'CANCELADA'");
            $stmtCitasHoy->execute([$c_id, $sede_id]);
            $citas_hoy = $stmtCitasHoy->fetchColumn();
            $stmtCitasPend = $db->prepare("SELECT COUNT(*) FROM citas WHERE clinica_id = ? AND sede_id = ? AND fecha_cita = CURRENT_DATE() AND estado IN ('RESERVADA', 'CONFIRMADA', 'PENDIENTE')");
            $stmtCitasPend->execute([$c_id, $sede_id]);
            $citas_pendientes = $stmtCitasPend->fetchColumn();
            $stmtPacAten = $db->prepare("SELECT COUNT(*) FROM citas WHERE clinica_id = ? AND sede_id = ? AND fecha_cita = CURRENT_DATE() AND estado = 'ATENDIDO'");
            $stmtPacAten->execute([$c_id, $sede_id]);
            $pacientes_atendidos_hoy = $stmtPacAten->fetchColumn();
            $stmtPacNuevos = $db->prepare("SELECT COUNT(*) FROM pacientes WHERE clinica_id = ? AND sede_id = ? AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
            $stmtPacNuevos->execute([$c_id, $sede_id]);
            $pacientes_nuevos_mes = $stmtPacNuevos->fetchColumn();
            $stmtPacCancelados = $db->prepare("SELECT COUNT(*) FROM citas WHERE clinica_id = ? AND sede_id = ? AND fecha_cita = CURRENT_DATE() AND estado IN ('CANCELADA', 'CANCELADO')");
            $stmtPacCancelados->execute([$c_id, $sede_id]);
            $pacientes_cancelados_hoy = $stmtPacCancelados->fetchColumn();
            $stmtIngHoy = $db->prepare("SELECT COALESCE(SUM(total), 0) FROM comprobantes WHERE clinica_id = ? AND sede_id = ? AND estado = 'EMITIDO' AND fecha = CURRENT_DATE()");
            $stmtIngHoy->execute([$c_id, $sede_id]);
            $ingresos_dia = $stmtIngHoy->fetchColumn();
            $stmtIngAyer = $db->prepare("SELECT COALESCE(SUM(total), 0) FROM comprobantes WHERE clinica_id = ? AND sede_id = ? AND estado = 'EMITIDO' AND fecha = CURRENT_DATE() - INTERVAL 1 DAY");
            $stmtIngAyer->execute([$c_id, $sede_id]);
            $ingresos_ayer = $stmtIngAyer->fetchColumn();
            $porcentaje_ingresos = 0;
            if ($ingresos_ayer > 0) {
                $porcentaje_ingresos = (($ingresos_dia - $ingresos_ayer) / $ingresos_ayer) * 100;
            } elseif ($ingresos_dia > 0) {
                $porcentaje_ingresos = 100;
            }
            $trend_ingresos = $porcentaje_ingresos >= 0 ? '+' . number_format($porcentaje_ingresos, 1) . '%' : number_format($porcentaje_ingresos, 1) . '%';
            $trend_class = $porcentaje_ingresos >= 0 ? 'green' : 'red';
            $stmtProx = $db->prepare("
                SELECT c.hora_cita, c.estado, p.nombres, p.apellido_paterno, p.apellido_materno
                FROM citas c
                JOIN pacientes p ON c.paciente_id = p.id_paciente
                    AND p.clinica_id = c.clinica_id
                    AND p.sede_id = c.sede_id
                WHERE c.clinica_id = ? AND c.sede_id = ? AND c.fecha_cita = CURRENT_DATE() AND c.estado IN ('RESERVADA', 'CONFIRMADA')
                ORDER BY c.hora_cita ASC
                LIMIT 50
            ");
            $stmtProx->execute([$c_id, $sede_id]);
            $proximas_citas = $stmtProx->fetchAll(PDO::FETCH_ASSOC);
            $stmtAtendidos = $db->prepare("
                SELECT c.hora_cita, c.fecha_cita, c.observacion, c.estado, 
                       p.nombres, p.apellido_paterno, p.apellido_materno, p.fecha_nacimiento,
                       u.nombres AS medico_nombres, u.apellidos AS medico_apellidos,
                       s.nombre AS servicio_nombre
                FROM citas c
                JOIN pacientes p ON c.paciente_id = p.id_paciente
                    AND p.clinica_id = c.clinica_id
                    AND p.sede_id = c.sede_id
                LEFT JOIN programacion_medica pm ON c.programacion_id = pm.id_programacion
                LEFT JOIN usuarios u ON pm.profesional_id = u.id_usuario
                LEFT JOIN servicios s ON pm.servicio_id = s.id_servicio
                WHERE c.clinica_id = ? AND c.sede_id = ? AND c.estado = 'ATENDIDO'
                ORDER BY c.fecha_cita DESC, c.hora_cita DESC
                LIMIT 30
            ");
            $stmtAtendidos->execute([$c_id, $sede_id]);
            $ultimos_pacientes = $stmtAtendidos->fetchAll(PDO::FETCH_ASSOC);
            $stmtPlan = $db->prepare("
                SELECT s.estado, s.ends_at, s.trial_ends_at, pl.nombre AS plan_nombre
                FROM suscripciones s
                JOIN planes pl ON s.plan_id = pl.id_plan
                WHERE s.clinica_id = ?
                ORDER BY s.id_suscripcion DESC
                LIMIT 1
            ");
            $stmtPlan->execute([$c_id]);
            $estado_plan = $stmtPlan->fetch(PDO::FETCH_ASSOC);
        }

        $this->renderDashboard(get_defined_vars());
    }

    public function getPacientesPorConsultorio(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            return;
        }

        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $filtro = $_GET['filtro'] ?? 'Hoy';
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $dateCondition = "c.fecha_cita = CURRENT_DATE()";
        if ($filtro === 'Ayer') {
            $dateCondition = "c.fecha_cita = CURRENT_DATE() - INTERVAL 1 DAY";
        } elseif ($filtro === 'Esta semana') {
            $dateCondition = "c.fecha_cita >= CURRENT_DATE() - INTERVAL 7 DAY";
        }

        $sql = "
            SELECT 
                co.nombre as consultorio, 
                COUNT(c.id_cita) as total_pacientes
            FROM citas c
            INNER JOIN programacion_medica pm ON c.programacion_id = pm.id_programacion
            INNER JOIN consultorios co ON pm.consultorio_id = co.id_consultorio
            WHERE c.clinica_id = ? AND c.sede_id = ?
            AND {$dateCondition}
            GROUP BY co.id_consultorio, co.nombre
            ORDER BY total_pacientes DESC
        ";

        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$clinicaId, $sedeId]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'data' => $data]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function getNotificaciones(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            return;
        }

        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $sql = "
            SELECT 
                id_notificacion, titulo, mensaje, tipo, fecha
            FROM notificaciones
            WHERE clinica_id = ? AND usuario_id = ?
            ORDER BY fecha DESC
            LIMIT 15
        ";

        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$clinicaId, $usuarioId]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'data' => $data]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function getIngresosChart(): void
    {
        header('Content-Type: application/json');

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN') {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            return;
        }

        $rango = $_GET['rango'] ?? '6meses';
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $mesesData = [];
        $meses_nombres = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $ingresos_acumulados = 0;
        $crecimiento = 0;

        try {
            if ($rango === '6meses') {
                $stmtAcumulados = $db->query("SELECT SUM(monto) FROM pagos_saas WHERE estado = 'PAID'");
                $ingresos_acumulados = (float) ($stmtAcumulados->fetchColumn() ?: 0);
                $stmtPagosMes = $db->query("SELECT SUM(monto) FROM pagos_saas WHERE estado = 'PAID' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
                $pagos_mes_actual = (float) ($stmtPagosMes->fetchColumn() ?: 0);
                $pagos_mes_anterior = max(1, $ingresos_acumulados - $pagos_mes_actual);
                $crecimiento = ($pagos_mes_anterior > 0 && $ingresos_acumulados > 0) ? round((($pagos_mes_actual) / $pagos_mes_anterior) * 100, 1) : 0;

                for ($i = 5; $i >= 0; $i--) {
                    $mesIndex = (int)date('n', strtotime("-$i months")) - 1;
                    $mesesData[] = $meses_nombres[$mesIndex];
                }
            } else {
                $stmtAcumulados = $db->query("SELECT SUM(monto) FROM pagos_saas WHERE estado = 'PAID' AND YEAR(created_at) = YEAR(CURRENT_DATE())");
                $ingresos_acumulados = (float) ($stmtAcumulados->fetchColumn() ?: 0);
                $stmtPagosMes = $db->query("SELECT SUM(monto) FROM pagos_saas WHERE estado = 'PAID' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
                $pagos_mes_actual = (float) ($stmtPagosMes->fetchColumn() ?: 0);
                $stmtMesAnterior = $db->query("SELECT SUM(monto) FROM pagos_saas WHERE estado = 'PAID' AND MONTH(created_at) = MONTH(CURRENT_DATE() - INTERVAL 1 MONTH) AND YEAR(created_at) = YEAR(CURRENT_DATE() - INTERVAL 1 MONTH)");
                $pagos_mes_anterior_real = max(1, (float) ($stmtMesAnterior->fetchColumn() ?: 0));
                $crecimiento = ($pagos_mes_anterior_real > 0 && $ingresos_acumulados > 0) ? round((($pagos_mes_actual - $pagos_mes_anterior_real) / $pagos_mes_anterior_real) * 100, 1) : 0;

                for ($i = 0; $i < 12; $i++) {
                    $mesesData[] = $meses_nombres[$i];
                }
            }

            echo json_encode([
                'success' => true,
                'acumulados' => number_format($ingresos_acumulados, 0, '.', ','),
                'crecimiento' => abs($crecimiento),
                'signo' => $crecimiento >= 0 ? '↑' : '↓',
                'color' => $crecimiento >= 0 ? '#10b981' : '#ef4444',
                'meses' => $mesesData
            ]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function getAtencionesPorDia(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            return;
        }

        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $filtro = $_GET['filtro'] ?? 'Últimos 7 días';

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $days = 7;
        if ($filtro === 'Último mes') {
            $days = 30;
        }

        $sql = "
            SELECT 
                DATE(fecha_cita) as fecha, 
                COUNT(id_cita) as total_atenciones
            FROM citas 
            WHERE clinica_id = ? AND sede_id = ?
            AND fecha_cita >= CURRENT_DATE() - INTERVAL ? DAY
            AND fecha_cita <= CURRENT_DATE()
            GROUP BY DATE(fecha_cita)
            ORDER BY fecha ASC
        ";

        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$clinicaId, $sedeId, $days - 1]);
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $data = [];
            $total_atenciones_periodo = 0;
            $start = new DateTime("-" . ($days - 1) . " days");
            $end = new DateTime();
            $mapa = [];
            foreach ($resultados as $r) {
                $mapa[$r['fecha']] = (int) $r['total_atenciones'];
                $total_atenciones_periodo += (int) $r['total_atenciones'];
            }

            $diasEspanol = ['Sun' => 'Dom', 'Mon' => 'Lun', 'Tue' => 'Mar', 'Wed' => 'Mié', 'Thu' => 'Jue', 'Fri' => 'Vie', 'Sat' => 'Sáb'];
            for ($i = 0; $i < $days; $i++) {
                $current = (clone $start)->modify("+$i days");
                $fechaStr = $current->format('Y-m-d');
                $diaSemana = $diasEspanol[$current->format('D')];

                $data[] = [
                    'fecha' => $fechaStr,
                    'etiqueta' => $days <= 7 ? $diaSemana : $current->format('d/m'),
                    'total' => $mapa[$fechaStr] ?? 0
                ];
            }


            $stmtTendencia = $db->prepare("
                SELECT 
                    SUM(CASE WHEN fecha_cita = CURRENT_DATE() THEN 1 ELSE 0 END) as atenciones_hoy,
                    SUM(CASE WHEN fecha_cita = CURRENT_DATE() - INTERVAL 1 DAY THEN 1 ELSE 0 END) as atenciones_ayer
                FROM citas 
                WHERE clinica_id = ? AND sede_id = ? AND fecha_cita >= CURRENT_DATE() - INTERVAL 1 DAY
            ");
            $stmtTendencia->execute([$clinicaId, $sedeId]);
            $tendenciaData = $stmtTendencia->fetch(PDO::FETCH_ASSOC);
            $hoy = (int) ($tendenciaData['atenciones_hoy'] ?? 0);
            $ayer = (int) ($tendenciaData['atenciones_ayer'] ?? 0);
            $porcentaje = 0;
            if ($ayer > 0) {
                $porcentaje = (($hoy - $ayer) / $ayer) * 100;
            } elseif ($hoy > 0) {
                $porcentaje = 100;
            }

            echo json_encode([
                'success' => true,
                'data' => $data,
                'total_periodo' => $total_atenciones_periodo,
                'hoy' => $hoy,
                'tendencia' => $porcentaje
            ]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
