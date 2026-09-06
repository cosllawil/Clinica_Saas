<?php

declare(strict_types=1);

final class DashboardController
{
    public function __construct()
    {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            header('Location: /Clinica_Saas/');
            exit;
        }
    }

    public function index(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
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

            if ($susc) {
                if ($susc['estado'] === 'TRIAL' && !empty($susc['trial_ends_at'])) {
                    $endDate = new DateTime($susc['trial_ends_at']);

                    $interval = $now->diff($endDate);
                    $daysLeft = $interval->invert ? -$interval->days : $interval->days;

                    $trialDaysLeft = $daysLeft;

                    if ($daysLeft < 0) {
                        $isExpired = true;
                        $daysExpired = abs($daysLeft);
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } else {
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'trial';
                    }
                } elseif ($susc['estado'] === 'ACTIVE' && !empty($susc['ends_at'])) {
                    $endDate = new DateTime($susc['ends_at']);

                    $interval = $now->diff($endDate);
                    $daysLeft = $interval->invert ? -$interval->days : $interval->days;

                    if ($daysLeft < 0) {
                        $isExpired = true;
                        $daysExpired = abs($daysLeft);
                        $trialDaysLeft = $daysLeft;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } elseif ($daysLeft <= 2) {
                        $trialDaysLeft = $daysLeft;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expiring';
                    }
                }
            } else {

                $stmtClin = $db->prepare("SELECT created_at FROM clinicas WHERE id_clinica = ? LIMIT 1");
                $stmtClin->execute([(int)$_SESSION['clinica_id']]);
                $clinica = $stmtClin->fetch(PDO::FETCH_ASSOC);

                if ($clinica) {
                    $createdAt = new DateTime($clinica['created_at']);
                    $endDate = (clone $createdAt)->modify('+15 days');

                    $interval = $now->diff($endDate);
                    $daysLeft = $interval->invert ? -$interval->days : $interval->days;

                    $trialDaysLeft = $daysLeft;

                    if ($daysLeft < 0) {
                        $isExpired = true;
                        $daysExpired = abs($daysLeft);
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } else {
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



            $stmtCitasHoy = $db->prepare("SELECT COUNT(*) FROM citas WHERE clinica_id = ? AND sede_id = ? AND fecha_cita = CURRENT_DATE()");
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


        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function guardarSedeSeleccionada(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $sedeId = (int)($_POST['sede_id'] ?? 0);
        $stmt = Database::connection()->prepare('SELECT id_sede FROM sedes WHERE id_sede = ? AND clinica_id = ? AND deleted_at IS NULL AND estado = 1 LIMIT 1');
        $stmt->execute([$sedeId, (int)$_SESSION['clinica_id']]);
        if (!$stmt->fetchColumn()) {
            http_response_code(422);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Sede no válida']);
            exit;
        }
        $_SESSION['sede_id'] = $sedeId;
        $_SESSION['sede_elegida'] = true;
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'redirect' => '/Clinica_Saas/dashboard']);
        exit;
    }

    public function mostrarSucursales(): void
    {
        unset($_SESSION['sede_elegida']);
        header('Location: /Clinica_Saas/dashboard');
        exit;
    }



    public function perfil(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $stmt = $db->prepare('SELECT nombres, apellidos, email, sexo, dni, foto FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['usuario_id']]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        $activeView = 'perfil';
        $hideWelcomeBanner = true;
        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function pacientes(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $whereSql = "p.clinica_id = :clinica_id AND p.sede_id = :sede_id AND p.deleted_at IS NULL";
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];

        if ($search !== '') {
            $whereSql .= " AND (p.nombres LIKE :search1 OR p.apellido_paterno LIKE :search2 OR p.apellido_materno LIKE :search3 OR p.numero_documento LIKE :search4 OR p.historia_clinica LIKE :search5)";
            $searchPattern = '%' . $search . '%';
            $params[':search1'] = $searchPattern;
            $params[':search2'] = $searchPattern;
            $params[':search3'] = $searchPattern;
            $params[':search4'] = $searchPattern;
            $params[':search5'] = $searchPattern;
        }


        $stmtCount = $db->prepare("SELECT COUNT(*) FROM pacientes p WHERE $whereSql");
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $totalRegistros = (int) $stmtCount->fetchColumn();
        $totalPaginas = max(1, ceil($totalRegistros / $limit));


        $stmt = $db->prepare("
            SELECT p.*, c.nombre_comercial AS clinica_nombre, s.nombre AS sede_nombre 
            FROM pacientes p 
            LEFT JOIN clinicas c ON p.clinica_id = c.id_clinica 
            LEFT JOIN sedes s ON p.sede_id = s.id_sede 
            WHERE $whereSql 
            ORDER BY p.id_paciente DESC 
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $activeView = 'paciente';
        $hideWelcomeBanner = true;
        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function nuevaSede(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        
        $clinicaNombre = '';
        if (!empty($_SESSION['clinica_id'])) {
            $stmt = Database::connection()->prepare('SELECT nombre_comercial FROM clinicas WHERE id_clinica = ?');
            $stmt->execute([$_SESSION['clinica_id']]);
            $clinicaNombre = $stmt->fetchColumn() ?: '';
        }

        $activeView = 'nueva_sede';
        $hideWelcomeBanner = true;
        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function editarSede(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        
        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$clinicaId) {
            header('Location: /Clinica_Saas/sedes');
            exit;
        }

        $db = Database::connection();
        $clinicaNombre = '';
        $stmt = $db->prepare('SELECT nombre_comercial FROM clinicas WHERE id_clinica = ?');
        $stmt->execute([$clinicaId]);
        $clinicaNombre = $stmt->fetchColumn() ?: '';

        $identifier = $_GET['id'] ?? null;
        $uuid = $_GET['uuid'] ?? null;
        $sedeData = null;

        if ($uuid) {
            $stmt = $db->prepare('SELECT * FROM sedes WHERE uuid = ? AND clinica_id = ?');
            $stmt->execute([$uuid, $clinicaId]);
            $sedeData = $stmt->fetch();
        } elseif ($identifier) {
            $stmt = $db->prepare('SELECT * FROM sedes WHERE id_sede = ? AND clinica_id = ?');
            $stmt->execute([$identifier, $clinicaId]);
            $sedeData = $stmt->fetch();
        }

        if (!$sedeData) {
            header('Location: /Clinica_Saas/sedes');
            exit;
        }

        $activeView = 'editar_sede';
        $hideWelcomeBanner = true;
        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function updateSede(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        header('Content-Type: application/json');

        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }

        $id_sede = $_POST['id_sede'] ?? '';
        $nombre = trim($_POST['nombre'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $correo = trim($_POST['correo'] ?? '');

        if (empty($id_sede) || empty($nombre)) {
            echo json_encode(['success' => false, 'error' => 'El ID y nombre de la sede son requeridos.']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            $photoPath = null;
            error_log("FILES UPDATE: " . json_encode($_FILES));
            if (isset($_FILES['foto_sede'])) {
                if ($_FILES['foto_sede']['error'] === UPLOAD_ERR_OK) {
                    require_once __DIR__ . '/../Services/FileUploaderService.php';
                    $uploadDir = __DIR__ . '/../../public/uploads/logos/';
    
                    $newPhotoFileName = FileUploaderService::uploadImage($_FILES['foto_sede'], $uploadDir, 'sede_' . $clinicaId . '_');
                    if ($newPhotoFileName) {
                        $photoPath = '/Clinica_Saas/public/uploads/logos/' . $newPhotoFileName;
                    } else {
                        echo json_encode(['success' => false, 'error' => 'El formato de la imagen no es válido.']);
                        exit;
                    }
                } elseif ($_FILES['foto_sede']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $uploadErrors = [
                        UPLOAD_ERR_INI_SIZE => 'La imagen excede el tamaño máximo permitido por el servidor (upload_max_filesize).',
                        UPLOAD_ERR_FORM_SIZE => 'La imagen excede el tamaño máximo permitido por el formulario.',
                        UPLOAD_ERR_PARTIAL => 'La imagen se subió parcialmente.',
                    ];
                    $errorMsg = $uploadErrors[$_FILES['foto_sede']['error']] ?? 'Error desconocido al subir la imagen (Código: ' . $_FILES['foto_sede']['error'] . ').';
                    echo json_encode(['success' => false, 'error' => $errorMsg]);
                    exit;
                }
            }

            if ($photoPath) {
                $sql = "UPDATE sedes SET nombre = ?, direccion = ?, telefono = ?, correo = ?, foto_sede = ? WHERE id_sede = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nombre, $direccion, $telefono, $correo, $photoPath, $id_sede, $clinicaId]);
            } else {
                $sql = "UPDATE sedes SET nombre = ?, direccion = ?, telefono = ?, correo = ? WHERE id_sede = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nombre, $direccion, $telefono, $correo, $id_sede, $clinicaId]);
            }

            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al actualizar sede: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Error de base de datos al actualizar la sede.']);
        }
    }


    public function toggleEstadoSede(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        header('Content-Type: application/json');

        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }

        $id_sede = $_POST['id_sede'] ?? '';
        $uuid = $_POST['uuid'] ?? '';
        $nuevo_estado = isset($_POST['nuevo_estado']) ? (int)$_POST['nuevo_estado'] : 0;

        if (empty($id_sede) && empty($uuid)) {
            echo json_encode(['success' => false, 'error' => 'Se requiere el ID o UUID de la sede.']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            if (!empty($id_sede)) {
                $sql = "UPDATE sedes SET estado = ? WHERE id_sede = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nuevo_estado, $id_sede, $clinicaId]);
            } else {
                $sql = "UPDATE sedes SET estado = ? WHERE uuid = ? AND clinica_id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nuevo_estado, $uuid, $clinicaId]);
            }

            echo json_encode(['success' => true]);
        } catch (\PDOException $e) {
            error_log('Error al cambiar estado de sede: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Error de base de datos al cambiar el estado de la sede.']);
        }
    }

    public function sedes(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $whereSql = "s.clinica_id = :clinica_id AND s.deleted_at IS NULL";
        $params = [':clinica_id' => $clinicaId];

        if ($search !== '') {
            $whereSql .= " AND (s.nombre LIKE :search1 OR s.codigo LIKE :search2 OR c.nombre_comercial LIKE :search3)";
            $searchPattern = '%' . $search . '%';
            $params[':search1'] = $searchPattern;
            $params[':search2'] = $searchPattern;
            $params[':search3'] = $searchPattern;
        }

        $stmtCount = $db->prepare("
            SELECT COUNT(*) 
            FROM sedes s 
            INNER JOIN clinicas c ON s.clinica_id = c.id_clinica 
            WHERE $whereSql
        ");
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $totalRegistros = (int) $stmtCount->fetchColumn();
        $totalPaginas = max(1, ceil($totalRegistros / $limit));

        $stmt = $db->prepare("
            SELECT s.*, c.nombre_comercial AS clinica_nombre
            FROM sedes s
            INNER JOIN clinicas c ON s.clinica_id = c.id_clinica
            WHERE $whereSql 
            ORDER BY s.principal DESC, s.nombre ASC 
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $sedesData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $activeView = 'sede';
        $hideWelcomeBanner = true;
        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function saveSede(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        header('Content-Type: application/json');

        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $correo = trim($_POST['correo'] ?? '');

        if (empty($nombre)) {
            echo json_encode(['success' => false, 'error' => 'El nombre de la sede es requerido.']);
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            $stmtCount = $db->prepare("SELECT COUNT(*) FROM sedes WHERE clinica_id = ?");
            $stmtCount->execute([$clinicaId]);
            $count = (int) $stmtCount->fetchColumn() + 1;
            $codigo = 'SED-' . str_pad((string) $count, 3, '0', STR_PAD_LEFT);

            $stmtUuid = $db->query("SELECT UUID() AS uuid");
            $uuid = $stmtUuid->fetchColumn();

            $photoPath = null;
            error_log("FILES SAVE: " . json_encode($_FILES));
            if (isset($_FILES['foto_sede'])) {
                if ($_FILES['foto_sede']['error'] === UPLOAD_ERR_OK) {
                    require_once __DIR__ . '/../Services/FileUploaderService.php';
                    $uploadDir = __DIR__ . '/../../public/uploads/logos/';
    
                    $newPhotoFileName = FileUploaderService::uploadImage($_FILES['foto_sede'], $uploadDir, 'sede_' . $clinicaId . '_');
                    if ($newPhotoFileName) {
                        $photoPath = '/Clinica_Saas/public/uploads/logos/' . $newPhotoFileName;
                    } else {
                        echo json_encode(['success' => false, 'error' => 'El formato de la imagen no es válido.']);
                        exit;
                    }
                } elseif ($_FILES['foto_sede']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $uploadErrors = [
                        UPLOAD_ERR_INI_SIZE => 'La imagen excede el tamaño máximo permitido por el servidor (upload_max_filesize).',
                        UPLOAD_ERR_FORM_SIZE => 'La imagen excede el tamaño máximo permitido por el formulario.',
                        UPLOAD_ERR_PARTIAL => 'La imagen se subió parcialmente.',
                    ];
                    $errorMsg = $uploadErrors[$_FILES['foto_sede']['error']] ?? 'Error desconocido al subir la imagen (Código: ' . $_FILES['foto_sede']['error'] . ').';
                    echo json_encode(['success' => false, 'error' => $errorMsg]);
                    exit;
                }
            }

            $sql = "INSERT INTO sedes (
                clinica_id, uuid, codigo, nombre, direccion, telefono, correo, foto_sede, principal, estado
            ) VALUES (
                :clinica_id, :uuid, :codigo, :nombre, :direccion, :telefono, :correo, :foto_sede, 0, 1
            )";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':clinica_id' => $clinicaId,
                ':uuid' => $uuid,
                ':codigo' => $codigo,
                ':nombre' => $nombre,
                ':direccion' => $direccion ?: null,
                ':telefono' => $telefono ?: null,
                ':correo' => $correo ?: null,
                ':foto_sede' => $photoPath,
            ]);

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            error_log("Error guardando sede: " . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Ocurrió un error al guardar en la base de datos.']);
        }
    }

    public function historia(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $stmt = $db->query("SELECT id_estado_civil, nombre FROM estado_civil ORDER BY id_estado_civil ASC");
        $estadosCiviles = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmtSexo = $db->query("SELECT id_sexo, nombre FROM sexo ORDER BY id_sexo ASC");
        $sexos = $stmtSexo->fetchAll(PDO::FETCH_ASSOC);

        $stmtGrupo = $db->query("SELECT id_grupo_sanguineo, nombre FROM grupo_sanguineo ORDER BY id_grupo_sanguineo ASC");
        $gruposSanguineos = $stmtGrupo->fetchAll(PDO::FETCH_ASSOC);

        $stmtTipo = $db->query("SELECT id_tipo_documento, nombre FROM tipo_documento ORDER BY id_tipo_documento ASC");
        $tiposDocumento = $stmtTipo->fetchAll(PDO::FETCH_ASSOC);

        $stmtDept = $db->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC");
        $departamentos = $stmtDept->fetchAll(PDO::FETCH_ASSOC);

        $paciente = null;
        if (!empty($_GET['uuid'])) {
            $stmtPac = $db->prepare("SELECT * FROM pacientes WHERE uuid = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL");
            $stmtPac->execute([$_GET['uuid'], (int)($_SESSION['clinica_id'] ?? 0), (int)($_SESSION['sede_id'] ?? 0)]);
            $paciente = $stmtPac->fetch(PDO::FETCH_ASSOC);
        } elseif (!empty($_GET['id'])) {
            $stmtPac = $db->prepare("SELECT * FROM pacientes WHERE id_paciente = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL");
            $stmtPac->execute([$_GET['id'], (int)($_SESSION['clinica_id'] ?? 0), (int)($_SESSION['sede_id'] ?? 0)]);
            $paciente = $stmtPac->fetch(PDO::FETCH_ASSOC);
        }

        $activeView = 'historia';
        $hideWelcomeBanner = true;
        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function guardarHistoria(): void
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['clinica_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesión no válida.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $clinicaId = (int)$_SESSION['clinica_id'];
        $sedeId = isset($_SESSION['sede_id']) ? (int)$_SESSION['sede_id'] : null;

        $tipoDoc = $_POST['tipo_documento'] ?? '';
        $numDoc = $_POST['numero_documento'] ?? '';
        $historiaClinica = $_POST['numero_historia'] ?? '';
        if (empty($historiaClinica)) $historiaClinica = $numDoc;

        $nombres = $_POST['nombres'] ?? '';
        $apePaterno = $_POST['apellido_paterno'] ?? '';
        $apeMaterno = $_POST['apellido_materno'] ?? '';
        $fechaNacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;

        $sexoId = $_POST['sexo'] ?? '';
        $estadoCivilId = $_POST['estado_civil'] ?? '';

        $sexoStr = 'OTRO';
        if ($sexoId) {
            $stmtSex = $db->prepare("SELECT nombre FROM sexo WHERE id_sexo = ?");
            $stmtSex->execute([$sexoId]);
            $sexoData = $stmtSex->fetch(PDO::FETCH_ASSOC);
            if ($sexoData && in_array(strtoupper(substr($sexoData['nombre'], 0, 1)), ['M', 'F'])) {
                $sexoStr = strtoupper(substr($sexoData['nombre'], 0, 1));
            }
        }

        $estCivilStr = '';
        if ($estadoCivilId) {
            $stmtEc = $db->prepare("SELECT nombre FROM estado_civil WHERE id_estado_civil = ?");
            $stmtEc->execute([$estadoCivilId]);
            $ecData = $stmtEc->fetch(PDO::FETCH_ASSOC);
            if ($ecData) $estCivilStr = $ecData['nombre'];
        }

        $celular = $_POST['celular'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $departamento = $_POST['departamento'] ?? '';
        $provincia = $_POST['provincia'] ?? '';
        $distrito = $_POST['distrito'] ?? '';
        $ubigeo = $_POST['distrito'] ?? '';
        $grupoSanguineo = $_POST['grupo_sanguineo'] ?? '';
        $factorRh = $_POST['factor_rh'] ?? '';

        $fotoPath = null;
        $uploadDir = __DIR__ . '/../../public/uploads/pacientes/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $fileExt = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png'];

            if (in_array($fileExt, $allowedExts)) {
                $newFileName = uniqid('paciente_') . '_' . time() . '.' . $fileExt;
                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $destPath)) {
                    $fotoPath = 'public/uploads/pacientes/' . $newFileName;
                }
            }
        } elseif (!empty($_POST['foto_base64'])) {
            $base64 = $_POST['foto_base64'];
            if (strpos($base64, 'data:image') === 0) {
                $parts = explode(',', $base64);
                if (count($parts) === 2) {
                    $imageData = base64_decode($parts[1]);
                    $mimeType = explode(';', explode(':', $parts[0])[1])[0];
                    $ext = $mimeType === 'image/png' ? 'png' : 'jpg';
                    $newFileName = uniqid('paciente_') . '_' . time() . '.' . $ext;
                    $destPath = $uploadDir . $newFileName;
                    if (file_put_contents($destPath, $imageData)) {
                        $fotoPath = 'public/uploads/pacientes/' . $newFileName;
                    }
                }
            }
        }

        $postUuid = $_POST['uuid'] ?? '';
        $postId = $_POST['id_paciente'] ?? '';
        $isUpdate = !empty($postUuid) || !empty($postId);

        try {
            if ($isUpdate) {
                if (!empty($postUuid)) {
                    $whereClause = "uuid = ?";
                    $identifier = $postUuid;
                } else {
                    $whereClause = "id_paciente = ?";
                    $identifier = $postId;
                }

                if ($fotoPath) {
                    $stmt = $db->prepare("UPDATE pacientes SET historia_clinica = ?, tipo_documento = ?, numero_documento = ?, nombres = ?, apellido_paterno = ?, apellido_materno = ?, fecha_nacimiento = ?, sexo = ?, estado_civil = ?, celular = ?, telefono = ?, correo = ?, direccion = ?, departamento = ?, provincia = ?, distrito = ?, ubigeo = ?, grupo_sanguineo = ?, factor_rh = ?, foto = ? WHERE $whereClause AND clinica_id = ? AND sede_id = ?");
                    $stmt->execute([
                        $historiaClinica,
                        $tipoDoc,
                        $numDoc,
                        $nombres,
                        $apePaterno,
                        $apeMaterno,
                        $fechaNacimiento,
                        $sexoStr,
                        $estCivilStr,
                        $celular,
                        $telefono,
                        $correo,
                        $direccion,
                        $departamento,
                        $provincia,
                        $distrito,
                        $ubigeo,
                        $grupoSanguineo,
                        $factorRh,
                        $fotoPath,
                        $identifier,
                        $clinicaId,
                        $sedeId
                    ]);
                } else {
                    $stmt = $db->prepare("UPDATE pacientes SET historia_clinica = ?, tipo_documento = ?, numero_documento = ?, nombres = ?, apellido_paterno = ?, apellido_materno = ?, fecha_nacimiento = ?, sexo = ?, estado_civil = ?, celular = ?, telefono = ?, correo = ?, direccion = ?, departamento = ?, provincia = ?, distrito = ?, ubigeo = ?, grupo_sanguineo = ?, factor_rh = ? WHERE $whereClause AND clinica_id = ? AND sede_id = ?");
                    $stmt->execute([
                        $historiaClinica,
                        $tipoDoc,
                        $numDoc,
                        $nombres,
                        $apePaterno,
                        $apeMaterno,
                        $fechaNacimiento,
                        $sexoStr,
                        $estCivilStr,
                        $celular,
                        $telefono,
                        $correo,
                        $direccion,
                        $departamento,
                        $provincia,
                        $distrito,
                        $ubigeo,
                        $grupoSanguineo,
                        $factorRh,
                        $identifier,
                        $clinicaId,
                        $sedeId
                    ]);
                }
                echo json_encode(['success' => true, 'message' => 'Paciente actualizado correctamente.']);
            } else {
                $stmtAfiliacion = $db->prepare("SELECT COALESCE(MAX(numero_afiliacion), 0) + 1 FROM pacientes WHERE clinica_id = ? AND sede_id = ?");
                $stmtAfiliacion->execute([$clinicaId, $sedeId]);
                $numeroAfiliacion = (int)$stmtAfiliacion->fetchColumn();

                $uuid = sprintf(
                    '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                    mt_rand(0, 0xffff),
                    mt_rand(0, 0xffff),
                    mt_rand(0, 0xffff),
                    mt_rand(0, 0x0fff) | 0x4000,
                    mt_rand(0, 0x3fff) | 0x8000,
                    mt_rand(0, 0xffff),
                    mt_rand(0, 0xffff),
                    mt_rand(0, 0xffff)
                );

                $stmt = $db->prepare("INSERT INTO pacientes (clinica_id, sede_id, uuid, numero_afiliacion, historia_clinica, tipo_documento, numero_documento, nombres, apellido_paterno, apellido_materno, fecha_nacimiento, sexo, estado_civil, celular, telefono, correo, direccion, departamento, provincia, distrito, ubigeo, grupo_sanguineo, factor_rh, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $clinicaId,
                    $sedeId,
                    $uuid,
                    $numeroAfiliacion,
                    $historiaClinica,
                    $tipoDoc,
                    $numDoc,
                    $nombres,
                    $apePaterno,
                    $apeMaterno,
                    $fechaNacimiento,
                    $sexoStr,
                    $estCivilStr,
                    $celular,
                    $telefono,
                    $correo,
                    $direccion,
                    $departamento,
                    $provincia,
                    $distrito,
                    $ubigeo,
                    $grupoSanguineo,
                    $factorRh,
                    $fotoPath
                ]);
                echo json_encode(['success' => true, 'message' => 'Paciente guardado correctamente.']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar paciente: ' . $e->getMessage()]);
        }
    }

    public function getProvincias(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $departamento_id = $_POST['departamento_id'] ?? '';
        if (!$departamento_id) {
            echo json_encode([]);
            return;
        }

        $stmt = $db->prepare("SELECT id, nombre FROM provincias WHERE departamento_id = ? ORDER BY nombre ASC");
        $stmt->execute([$departamento_id]);

        header('Content-Type: application/json');
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function getDistritos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $provincia_id = $_POST['provincia_id'] ?? '';
        if (!$provincia_id) {
            echo json_encode([]);
            return;
        }

        $stmt = $db->prepare("SELECT id, nombre FROM distritos WHERE provincia_id = ? ORDER BY nombre ASC");
        $stmt->execute([$provincia_id]);

        header('Content-Type: application/json');
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function updatePerfil(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $sexo = $_POST['sexo'] ?? 'M';
        $dni = trim($_POST['dni'] ?? '');

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

        if (empty($nombres) || empty($dni) || strlen($dni) !== 8) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Por favor, completa todos los campos requeridos, incluyendo tu DNI válido de 8 dígitos.']);
                exit;
            }
            header('Location: /Clinica_Saas/perfil?error=1');
            exit;
        }

        require_once __DIR__ . '/../Services/FileUploaderService.php';


        $fotoPath = null;
        $uploadDir = __DIR__ . '/../../public/uploads/avatars/';

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $fotoPath = FileUploaderService::uploadImage($_FILES['foto'], $uploadDir, 'avatar_' . $_SESSION['usuario_id'] . '_');
        } elseif (!empty($_POST['foto_base64'])) {
            $fotoPath = FileUploaderService::uploadBase64($_POST['foto_base64'], $uploadDir, 'avatar_reniec_' . $_SESSION['usuario_id'] . '_');
        }

        if ($fotoPath) {
            $stmt = $db->prepare('UPDATE usuarios SET nombres = ?, apellidos = ?, sexo = ?, dni = ?, foto = ? WHERE id_usuario = ?');
            $stmt->execute([$nombres, $apellidos, $sexo, $dni, $fotoPath, (int)$_SESSION['usuario_id']]);
            $_SESSION['foto'] = $fotoPath;
        } else {
            $stmt = $db->prepare('UPDATE usuarios SET nombres = ?, apellidos = ?, sexo = ?, dni = ? WHERE id_usuario = ?');
            $stmt->execute([$nombres, $apellidos, $sexo, $dni, (int)$_SESSION['usuario_id']]);
        }

        $_SESSION['nombres'] = $nombres;
        $_SESSION['apellidos'] = $apellidos;
        $_SESSION['sexo'] = $sexo;
        $_SESSION['dni'] = $dni;
        $_SESSION['perfil_completado'] = true;

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Tus datos se actualizaron correctamente.']);
            exit;
        }

        header('Location: /Clinica_Saas/perfil?success=1');
        exit;
    }

    public function saveSetup(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }


        if (!empty($_SESSION['clinica_configurada']) && $_SESSION['clinica_configurada'] === true) {
            echo json_encode(['success' => false, 'error' => 'La clínica ya está configurada.']);
            exit;
        }

        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }


        $moneda = $_POST['moneda'] ?? 'PEN';
        $zonaHoraria = $_POST['zona_horaria'] ?? 'America/Lima';
        $departamento = $_POST['departamento'] ?? '';
        $provincia = $_POST['provincia'] ?? '';
        $distrito = $_POST['distrito'] ?? '';
        $slogan = trim($_POST['slogan'] ?? '');
        $slogan = preg_replace('/[^\\p{L}\\s]/u', '', $slogan);
        $slogan = trim($slogan);
        if ($slogan !== '') {
            $slogan = mb_strtoupper(mb_substr($slogan, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($slogan, 1, null, 'UTF-8');
        }
        $perfilDni = trim((string)($_POST['dni'] ?? ''));
        $perfilNombres = trim((string)($_POST['nombres'] ?? ''));
        $perfilApellidos = trim((string)($_POST['apellidos'] ?? ''));
        $perfilSexo = $_POST['sexo'] ?? 'M';
        $perfilFoto = null;

        require_once __DIR__ . '/../Services/FileUploaderService.php';


        $logoPath = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/logos/';
            $newFileName = FileUploaderService::uploadImage($_FILES['logo'], $uploadDir, 'logo_' . $clinicaId . '_');
            if ($newFileName) {
                $logoPath = '/Clinica_Saas/public/uploads/logos/' . $newFileName;
            }
        }

        $clinicPhotoPath = null;
        if (isset($_FILES['foto_clinica']) && $_FILES['foto_clinica']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/logos/';
            $newPhotoFileName = FileUploaderService::uploadImage($_FILES['foto_clinica'], $uploadDir, 'clinica_' . $clinicaId . '_');
            if ($newPhotoFileName) {
                $clinicPhotoPath = '/Clinica_Saas/public/uploads/logos/' . $newPhotoFileName;
            }
        }

        $fotoPerfilUpload = $_FILES['foto_perfil'] ?? $_FILES['foto'] ?? null;
        if ($fotoPerfilUpload && $fotoPerfilUpload['error'] === UPLOAD_ERR_OK) {
            $perfilFoto = FileUploaderService::uploadImage($fotoPerfilUpload, __DIR__ . '/../../public/uploads/avatars/', 'avatar_' . (int)$_SESSION['usuario_id'] . '_');
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        try {
            $db->beginTransaction();


            if ($logoPath) {
                $stmt = $db->prepare("UPDATE clinicas SET moneda = ?, timezone = ?, logo_path = ?, estado = 'ACTIVA' WHERE id_clinica = ?");
                $stmt->execute([$moneda, $zonaHoraria, $logoPath, $clinicaId]);
            } else {
                $stmt = $db->prepare("UPDATE clinicas SET moneda = ?, timezone = ?, estado = 'ACTIVA' WHERE id_clinica = ?");
                $stmt->execute([$moneda, $zonaHoraria, $clinicaId]);
            }


            $excludedFields = ['moneda', 'zona_horaria'];
            $configuracion = $_POST;
            $configuracion['slogan'] = $slogan;
            if ($clinicPhotoPath !== null) {
                $stmtUpdateSede = $db->prepare("UPDATE sedes SET foto_sede = ? WHERE clinica_id = ? AND principal = 1");
                $stmtUpdateSede->execute([$clinicPhotoPath, $clinicaId]);
            }

            $stmtConfig = $db->prepare("INSERT INTO clinica_configuracion (clinica_id, clave, valor, tipo) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor), tipo = VALUES(tipo)");

            foreach ($configuracion as $key => $value) {
                if (!in_array($key, $excludedFields)) {

                    $tipo = 'STRING';
                    if (is_numeric($value)) {
                        $tipo = (strpos((string)$value, '.') !== false) ? 'DECIMAL' : 'INT';
                    }
                    if (is_bool($value) || $value === 'true' || $value === 'false') {
                        $tipo = 'BOOL';
                    }
                    if (is_array($value)) {
                        $tipo = 'JSON';
                        $value = json_encode($value);
                    }

                    $stmtConfig->execute([$clinicaId, $key, (string)$value, $tipo]);
                }
            }

            $db->commit();

            $perfilSql = $perfilFoto ? 'UPDATE usuarios SET nombres = ?, apellidos = ?, sexo = ?, dni = ?, foto = ? WHERE id_usuario = ?' : 'UPDATE usuarios SET nombres = ?, apellidos = ?, sexo = ?, dni = ? WHERE id_usuario = ?';
            $perfilParams = $perfilFoto ? [$perfilNombres, $perfilApellidos, $perfilSexo, $perfilDni, $perfilFoto, (int)$_SESSION['usuario_id']] : [$perfilNombres, $perfilApellidos, $perfilSexo, $perfilDni, (int)$_SESSION['usuario_id']];
            $stmtPerfil = $db->prepare($perfilSql);
            $stmtPerfil->execute($perfilParams);
            if ($perfilFoto) $_SESSION['foto'] = $perfilFoto;
            $_SESSION['nombres'] = $perfilNombres;
            $_SESSION['apellidos'] = $perfilApellidos;
            $_SESSION['sexo'] = $perfilSexo;
            $_SESSION['dni'] = $perfilDni;
            $_SESSION['perfil_completado'] = true;


            $_SESSION['clinica_configurada'] = true;
            unset($_SESSION['forzar_configuracion_clinica']);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'redirect' => '/Clinica_Saas/dashboard']);
        } catch (\PDOException $e) {
            $db->rollBack();
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Error al guardar la configuración: ' . $e->getMessage()]);
        }
        exit;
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

    public function consultaDNI(): void
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true);
        $dni = $input['dni'] ?? '';

        if (strlen($dni) !== 8) {
            echo json_encode(['success' => false, 'message' => 'DNI inválido']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();


        $stmt = $db->prepare("SELECT raw_json FROM reniec_cache WHERE dni = ? LIMIT 1");
        $stmt->execute([$dni]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            echo $row['raw_json'];
            return;
        }


        require_once __DIR__ . '/../Services/ReniecService.php';
        $response = ReniecService::consultarDNI($dni);

        if ($response) {
            $responseData = json_decode($response, true);

            if (isset($responseData['success']) && $responseData['success'] === true && !empty($responseData['data']['result'])) {
                $stmtInsert = $db->prepare("INSERT IGNORE INTO reniec_cache (dni, raw_json) VALUES (?, ?)");
                $stmtInsert->execute([$dni, $response]);
            }


            echo $response;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error de conexión con la API externa.']);
        }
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

    public function consultaRUC(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $input = json_decode(file_get_contents('php://input'), true);
        $ruc = $input['ruc'] ?? $_POST['ruc'] ?? $_GET['ruc'] ?? '';

        if (empty($ruc)) {
            echo json_encode(['success' => false, 'message' => 'RUC no proporcionado.']);
            return;
        }

        require_once __DIR__ . '/../Services/RucService.php';
        $rucService = new RucService();

        try {
            $data = $rucService->consultarRuc($ruc);
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function fichaAfiliacionAjax(): void
    {
        if (empty($_SESSION['clinica_id'])) {
            http_response_code(403);
            echo "No autorizado";
            return;
        }

        $clinicaId = (int)$_SESSION['clinica_id'];
        $pacienteId = $_GET['id'] ?? null;
        $pacienteUuid = $_GET['uuid'] ?? null;

        if (!$pacienteId && !$pacienteUuid) {
            http_response_code(400);
            echo "Paciente no especificado";
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $stmtClinica = $db->prepare("SELECT nombre_comercial, logo_path, direccion, telefono, correo FROM clinicas WHERE id_clinica = ?");
        $stmtClinica->execute([$clinicaId]);
        $clinica = $stmtClinica->fetch(PDO::FETCH_ASSOC);

        $stmtSede = $db->prepare("SELECT nombre FROM sedes WHERE id_sede = ? AND clinica_id = ? AND deleted_at IS NULL LIMIT 1");
        $stmtSede->execute([(int)($_SESSION['sede_id'] ?? 0), $clinicaId]);
        $sedeNombre = $stmtSede->fetchColumn() ?: 'Sede principal';

        $stmtUbicacion = $db->prepare("SELECT COALESCE(d.nombre, cc.valor) FROM clinica_configuracion cc LEFT JOIN departamentos d ON d.id = CAST(cc.valor AS UNSIGNED) WHERE cc.clinica_id = ? AND cc.clave = 'departamento' LIMIT 1");
        $stmtUbicacion->execute([$clinicaId]);
        $ubicacionClinica = $stmtUbicacion->fetchColumn() ?: '';
        $stmtDistritoClinica = $db->prepare("SELECT COALESCE(di.nombre, cc.valor) FROM clinica_configuracion cc LEFT JOIN distritos di ON di.id = CAST(cc.valor AS UNSIGNED) WHERE cc.clinica_id = ? AND cc.clave = 'distrito' LIMIT 1");
        $stmtDistritoClinica->execute([$clinicaId]);
        $distritoClinica = $stmtDistritoClinica->fetchColumn() ?: '';
        $stmtSloganClinica = $db->prepare("SELECT valor FROM clinica_configuracion WHERE clinica_id = ? AND clave = 'slogan' LIMIT 1");
        $stmtSloganClinica->execute([$clinicaId]);
        $sloganClinica = $stmtSloganClinica->fetchColumn() ?: '';

        $whereClause = $pacienteUuid ? "uuid = ?" : "id_paciente = ?";
        $identifier = $pacienteUuid ?: $pacienteId;

        $stmtPaciente = $db->prepare("SELECT p.*, d.nombre AS departamento_nombre, pr.nombre AS provincia_nombre, di.nombre AS distrito_nombre, gs.nombre AS grupo_sanguineo_nombre
            FROM pacientes p
            LEFT JOIN departamentos d ON d.id = p.departamento
            LEFT JOIN provincias pr ON pr.id = p.provincia
            LEFT JOIN distritos di ON di.id = p.distrito
            LEFT JOIN grupo_sanguineo gs ON gs.id_grupo_sanguineo = p.grupo_sanguineo
            WHERE p.$whereClause AND p.clinica_id = ? AND p.sede_id = ? AND p.deleted_at IS NULL");
        $stmtPaciente->execute([$identifier, $clinicaId, (int)($_SESSION['sede_id'] ?? 0)]);
        $paciente = $stmtPaciente->fetch(PDO::FETCH_ASSOC);

        if (!$paciente) {
            http_response_code(404);
            echo "Paciente no encontrado";
            return;
        }

        $estaturaReniec = '';
        $firmaReniec = '';
        $huellaDerechaReniec = '';
        $dniPaciente = trim((string)($paciente['numero_documento'] ?? ''));
        if ($dniPaciente !== '') {
            $stmtReniec = $db->prepare('SELECT raw_json FROM reniec_cache WHERE dni = ? LIMIT 1');
            $stmtReniec->execute([$dniPaciente]);
            $cacheReniec = $stmtReniec->fetchColumn();
            $datosReniec = $cacheReniec ? json_decode((string)$cacheReniec, true) : null;
            $buscarReniec = static function ($valor, string $clave) use (&$buscarReniec) {
                if (!is_array($valor)) return '';
                foreach ($valor as $k => $v) {
                    if (strtolower((string)$k) === $clave && is_scalar($v)) return (string)$v;
                    if (is_array($v)) {
                        $encontrado = $buscarReniec($v, $clave);
                        if ($encontrado !== '') return $encontrado;
                    }
                }
                return '';
            };
            $estaturaReniec = $buscarReniec($datosReniec, 'estatura');
            $firmaReniec = $buscarReniec($datosReniec, 'firma');
            $huellaDerechaReniec = $buscarReniec($datosReniec, 'huella_derecha');
        }

        ob_start();
        require __DIR__ . '/../Views/dashboard/ficha_afiliacion_pdf.php';
        $html = ob_get_clean();

        $html = strtr($html, [
            'ÃƒÆ’Ã‚Â ' => 'Í',
            'ÃƒÆ’Ã‚Â³' => 'ó',
            'ÃƒÆ’Ã‚Â­' => 'í',
            'ÃƒÆ’Ã‚Â±' => 'ñ',
            'ÃƒÆ’Ã‚Âº' => 'ú',
            'ÃƒÆ’Ã‚Â¡' => 'á',
            'ÃƒÆ’Ã‚Â©' => 'é',
            'ÃƒÆ’Ã‚Â‘' => 'Ñ',
            'ÃƒÆ’Ã‚Â“' => 'Ó',
            'ÃƒÆ’Ã‚Â‰' => 'É',
            'ÃƒÆ’Ã‚Âš' => 'Ú',
            'ÃƒÆ’Ã‚Â ' => 'Á',
            'ÃƒÆ’Ã‚Â' => 'í',
            'ÃƒÂ ' => 'Í',
            'ÃƒÂ³' => 'ó',
            'ÃƒÂ­' => 'í',
            'ÃƒÂ±' => 'ñ',
            'ÃƒÂº' => 'ú',
            'ÃƒÂ¡' => 'á',
            'ÃƒÂ©' => 'é',
            'ÃƒÂ‘' => 'Ñ',
            'ÃƒÆ’Ã‚Â³' => 'ó',
            'ÃƒÆ’Ã‚Â±' => 'ñ',
            'ÃƒÆ’Ã‚Â­' => 'í',
            'ÃƒÆ’Ã‚Â©' => 'é',
            'ÃƒÆ’Ã‚Â¡' => 'á',
            'ÃƒÆ’Ã‚Âº' => 'ú',
            'ÃƒÆ’Ã‚Â ' => 'Í',
            'ÃƒÆ’Ã‚Â‘' => 'Ñ',
            'ÃƒÆ’Ã‚Â“' => 'Ó',
            'Ã‚Â°' => '°',
            'Ã‚Âº' => 'º',
            'Ã‚Âª' => 'ª',
            'Ã‚Â¿' => '¿',
            'Ã‚Â¡' => '¡',
            'Ã‚Â ' => ' ',
            'ÃƒÆ’Ã‚Â ' => 'Á',
            'ÃƒÆ’Ã‚Â‰' => 'É',
            'ÃƒÆ’Ã‚Âš' => 'Ú',
            'ClÃƒ' => 'Clí',
            'NÃ‚Â°' => 'N.°',
            'N.Â°' => 'N.°',
            'ClíÂ­nica' => 'Clínica',
            'ClÃ­nica' => 'Clínica',
            'ClíÂ­nica:' => 'Clínica:',
            'AFILIACIÃƒâ€œN' => 'AFILIACIÓN',
            'AFILIACIÃƒÂ“N' => 'AFILIACIÓN',
            'AFILIACIÃ“N' => 'AFILIACIÓN',
            'AFILIACIÃ“N' => 'AFILIACIÓN',
            'HISTORIA CLÃƒâ€œNICA' => 'HISTORIA CLÍNICA',
            'HISTORIA CLÃƒÂ NICA' => 'HISTORIA CLÍNICA',
        ]);
        $html = preg_replace('/(<div class="brand-line-1">).*?(<\/div>)/s', '$1' . $clinica['nombre_comercial'] . '$2', $html);
        $html = preg_replace('/(<div class="brand-line-2">).*?(<\/div>)/s', '$1' . $sloganClinica . '$2', $html);

        header('Content-Type: text/html; charset=UTF-8');
        echo $html;
        exit;
    }
}
