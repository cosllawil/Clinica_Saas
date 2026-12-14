<?php

declare(strict_types=1);
$loggedName = trim((string)($_SESSION['nombres'] ?? 'Usuario') . ' ' . (string)($_SESSION['apellidos'] ?? ''));
$nameParts = preg_split('/\s+/', $loggedName);
$initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . substr($nameParts[count($nameParts) - 1] ?? '', 0, 1));
$userPhoto = !empty($_SESSION['foto']) ? '/Clinica_Saas/public/uploads/avatars/' . htmlspecialchars($_SESSION['foto'], ENT_QUOTES, 'UTF-8') : null;
$avatarHtml = $userPhoto ? '<img src="' . $userPhoto . '" alt="Avatar" class="avatar-img">' : htmlspecialchars($initials, ENT_QUOTES, 'UTF-8');
$avatarStyle = $userPhoto ? 'class="avatar-transparent"' : '';
$userRole = (string)($_SESSION['tipo_usuario'] ?? 'USUARIO');
$userRoleLabel = ucwords(strtolower(str_replace('_', ' ', $userRole)));
$shortName = trim((string)($nameParts[0] ?? 'Usuario') . ' ' . trim(explode(' ', (string)($_SESSION['apellidos'] ?? ''))[0] ?? ''));
$clinicBranches = [];
$currentBranchId = (int)($_SESSION['sede_id'] ?? 0);
$isSuperAdmin = ($userRole === 'SUPERADMIN');
$isConfigured = !empty($_SESSION['clinica_configurada']);
$needsSetup = (!$isSuperAdmin && !$isConfigured);
$hideBranchOverview = true;
if (!$isSuperAdmin && !empty($_SESSION['clinica_id'])) {
    try {
        $stmtBranches = Database::connection()->prepare('SELECT s.id_sede, s.nombre, CONCAT(COALESCE(NULLIF(s.direccion, \'\'), c.direccion), CASE WHEN cfg_d.valor IS NOT NULL THEN CONCAT(\', \, COALESCE(dep.nombre, cfg_d.valor)) ELSE \'\' END, CASE WHEN cfg_dist.valor IS NOT NULL THEN CONCAT(\' - \, COALESCE(dist.nombre, cfg_dist.valor)) ELSE \'\' END) AS direccion, s.principal, c.logo_path, s.foto_sede AS foto_clinica, (SELECT COUNT(*) FROM consultorios co WHERE co.sede_id = s.id_sede) AS consultorios, (SELECT COUNT(*) FROM usuarios u WHERE u.sede_id = s.id_sede AND u.deleted_at IS NULL) AS usuarios, (SELECT COUNT(*) FROM citas ci WHERE ci.sede_id = s.id_sede AND ci.fecha_cita = CURRENT_DATE()) AS citas_hoy FROM sedes s INNER JOIN clinicas c ON c.id_clinica = s.clinica_id LEFT JOIN clinica_configuracion cfg_d ON cfg_d.clinica_id = c.id_clinica AND cfg_d.clave = \'departamento\' LEFT JOIN clinica_configuracion cfg_dist ON cfg_dist.clinica_id = c.id_clinica AND cfg_dist.clave = \'distrito\' LEFT JOIN departamentos dep ON dep.id = cfg_d.valor LEFT JOIN distritos dist ON dist.id = cfg_dist.valor WHERE s.clinica_id = ? AND s.deleted_at IS NULL AND s.estado = 1 ORDER BY s.principal DESC, s.nombre ASC');
        $stmtBranches->execute([(int)$_SESSION['clinica_id']]);
        $clinicBranches = $stmtBranches->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $fallbackBranches = Database::connection()->prepare('SELECT s.id_sede, s.nombre, COALESCE(NULLIF(s.direccion, \'\'), c.direccion) AS direccion, s.principal, c.logo_path, s.foto_sede AS foto_clinica, 0 AS consultorios, 0 AS usuarios, 0 AS citas_hoy FROM sedes s INNER JOIN clinicas c ON c.id_clinica = s.clinica_id WHERE s.clinica_id = ? AND s.deleted_at IS NULL AND s.estado = 1 ORDER BY s.principal DESC, s.nombre ASC');
        $fallbackBranches->execute([(int)$_SESSION['clinica_id']]);
        $clinicBranches = $fallbackBranches->fetchAll(PDO::FETCH_ASSOC);
    }
    if ($clinicBranches) {
        try {
            $stmtLocation = Database::connection()->prepare("SELECT clave, valor FROM clinica_configuracion WHERE clinica_id = ? AND clave IN ('departamento', 'distrito')");
            $stmtLocation->execute([(int)$_SESSION['clinica_id']]);
            $locationConfig = [];
            foreach ($stmtLocation->fetchAll(PDO::FETCH_ASSOC) as $locationRow) {
                $locationConfig[$locationRow['clave']] = (string)$locationRow['valor'];
            }
            $department = '';
            $district = '';
            if (!empty($locationConfig['departamento'])) {
                $stmtDepartment = Database::connection()->prepare('SELECT nombre FROM departamentos WHERE id = ? LIMIT 1');
                $stmtDepartment->execute([$locationConfig['departamento']]);
                $department = (string)($stmtDepartment->fetchColumn() ?: $locationConfig['departamento']);
            }
            if (!empty($locationConfig['distrito'])) {
                $stmtDistrict = Database::connection()->prepare('SELECT nombre FROM distritos WHERE id = ? LIMIT 1');
                $stmtDistrict->execute([$locationConfig['distrito']]);
                $district = (string)($stmtDistrict->fetchColumn() ?: $locationConfig['distrito']);
            }
            $locationSuffix = trim($department . ($district !== '' ? ' - ' . $district : ''));
            if ($locationSuffix !== '') {
                foreach ($clinicBranches as &$branch) {
                    $address = trim((string)($branch['direccion'] ?? ''));
                    if (strpos($address, ' - ') === false) {
                        $branch['direccion'] = $address !== '' ? $address . ', ' . $locationSuffix : $locationSuffix;
                    }
                }
                unset($branch);
            }
        } catch (Throwable $e) {
        }
    }
}
$tamanoEquipoOpciones = [];
$departamentoOpciones = [];
$monedaOpciones = [];
$zonaHorariaOpciones = [];
if ($needsSetup) {
    try {
        $zonaHorariaOpciones = Database::connection()->query("SELECT codigo, nombre FROM zona_horaria WHERE activo = 1 ORDER BY id_zona_horaria ASC")->fetchAll();
    } catch (Throwable $e) {
        $zonaHorariaOpciones = [
            ['codigo' => 'America/Lima', 'nombre' => '(GMT-05:00) Lima'],
            ['codigo' => 'America/Bogota', 'nombre' => '(GMT-05:00) Bogotá'],
            ['codigo' => 'America/Santiago', 'nombre' => '(GMT-04:00) Santiago'],
            ['codigo' => 'America/Buenos_Aires', 'nombre' => '(GMT-03:00) Buenos Aires'],
        ];
    }
    try {
        $monedaOpciones = Database::connection()->query("SELECT codigo, nombre FROM moneda_base WHERE activo = 1 ORDER BY id_moneda ASC")->fetchAll();
    } catch (Throwable $e) {
        $monedaOpciones = [
            ['codigo' => 'PEN', 'nombre' => 'Soles (S/)'],
            ['codigo' => 'USD', 'nombre' => 'Dólares ($)'],
            ['codigo' => 'EUR', 'nombre' => 'Euros (€)'],
        ];
    }
    $departamentoOpciones = Database::connection()->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC")->fetchAll();
}
$firstName = $nameParts[0] ?? $loggedName;
if ($isSuperAdmin) {
    $displayName = 'Superadmin';
} elseif ($userRole === 'TENANT' || $userRole === 'MEDICO') {
    $sexo = strtoupper((string)($_SESSION['sexo'] ?? 'M'));
    $prefix = ($sexo === 'F') ? 'Dra.' : 'Dr.';
    $displayName = $prefix . ' ' . $firstName;
} else {
    $displayName = $firstName;
}
$subtitle = 'Gestiona tu clínica de forma rápida, segura y eficiente.';
if (!$isSuperAdmin && !empty($_SESSION['clinica_id'])) {
    $db = Database::connection();
    $stmtC = $db->prepare("SELECT nombre_comercial FROM clinicas WHERE id_clinica = ?");
    $stmtC->execute([$_SESSION['clinica_id']]);
    $clinicName = $stmtC->fetchColumn() ?: 'Clínica';
    $sedeName = '';
    if (!empty($_SESSION['sede_id'])) {
        $stmtS = $db->prepare("SELECT nombre FROM sedes WHERE id_sede = ?");
        $stmtS->execute([$_SESSION['sede_id']]);
        $sedeName = $stmtS->fetchColumn();
    }
    $subtitle = $sedeName ? ($clinicName . ' - ' . $sedeName) : $clinicName;
}
$timezone = new DateTimeZone('America/Lima');
$date = new DateTime('now', $timezone);
$hour = (int)$date->format('H');
if ($hour >= 6 && $hour < 12) {
    $greeting = 'Buenos días';
} elseif ($hour >= 12 && $hour < 19) {
    $greeting = 'Buenas tardes';
} else {
    $greeting = 'Buenas noches';
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
    <title>CliniSaaS | Sistema Clínico</title>
    <meta name="description" content="Dashboard principal de CliniSaaS para la gestión integral de pacientes, citas, historias clínicas y administración de la clínica.">
    <link rel="icon" href="/Clinica_Saas/public/assets/img/favicon.png">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/dashboard.css?v=<?= assetVersion('public/assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/page-loader.css?v=<?= assetVersion('public/assets/css/page-loader.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/app.css?v=<?= assetVersion('public/assets/css/app.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/elegir-sede-panel.css?v=<?= assetVersion('public/assets/css/elegir-sede-panel.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/setup.css?v=<?= assetVersion('public/assets/css/setup.css') ?>">

    <style>
        body.elegir-sede-page.clinic-dashboard .dash-sidebar {
            overflow: hidden !important;
        }
        body.elegir-sede-page.clinic-dashboard .clinical-menu,
        body.elegir-sede-page.clinic-dashboard .model-sidebar-menu {
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }
    </style>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="/Clinica_Saas/public/assets/js/jquery.min.js?v=<?= assetVersion('public/assets/js/jquery.min.js') ?>"></script>
    <link href="/Clinica_Saas/public/assets/css/select2.min.css?v=<?= assetVersion('public/assets/css/select2.min.css') ?>" rel="stylesheet" />
    <script src="/Clinica_Saas/public/assets/js/select2.min.js?v=<?= assetVersion('public/assets/js/select2.min.js') ?>"></script>
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/select2_all.css?v=<?= assetVersion('public/assets/css/select2_all.css') ?>">
    <script src="/Clinica_Saas/public/assets/js/select2_all.js?v=<?= assetVersion('public/assets/js/select2_all.js') ?>"></script>
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
</head>
<?php
$bodyClasses = 'clinic-dashboard elegir-sede-page' . ($needsSetup ? ' setup-mode' : '');
?>

<body class="<?= $bodyClasses ?>" data-user-role="<?= htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8') ?>">
    <div id="page-loader" role="status" aria-live="polite" aria-label="Cargando página">
        <div class="page-loader-card">
            <svg class="page-loader-spinner" aria-hidden="true" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="spinner-track" d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4011 91.5091 50 91.5091C72.5989 91.5091 90.9186 73.1895 90.9186 50.5908C90.9186 27.9925 72.5989 9.67256 50 9.67256C27.4011 9.67256 9.08144 27.9925 9.08144 50.5908Z" />
                <path class="spinner-value" d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8828 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" />
            </svg>
            <span>Cargando...</span>
        </div>
    </div>
    <div class="dash-layout">
        <?php require __DIR__ . '/_disabled_dashboard_sidebar.php'; ?>
        <?php if (false): ?>
        <aside class="dash-sidebar elegir-sede-disabled-menu" aria-label="Menú principal desactivado">
            <a class="dash-brand" href="#"><img src="/Clinica_Saas/public/assets/img/logodashboard.png" alt="CliniSaaS"></a>
            <nav class="clinical-menu" style="pointer-events: none; opacity: 0.6;">
                <a class="dash-nav-link clinical-home active" href="#"><i data-lucide="house" class="nav-icon"></i>Dashboard</a>
                <?php
                $fullDashboardMenu = [
                    'MÓDULOS' => ['Gestión Clínica', 'Servicios Médicos', 'Enfermería', 'Médicos'],
                    'OPERACIONES' => ['Farmacia', 'Inventario', 'Compras', 'Caja y Facturación', 'Contabilidad'],
                    'INFORMACIÓN' => ['Seguros', 'Referencias', 'Documentos', 'Gestión'],
                    'RECURSOS' => ['Biomédicos', 'Personal'],
                    'REPORTES' => ['Reportes'],
                    'NOTIFICACIONES' => ['Notificaciones'],
                    'SISTEMA' => ['Administración', 'Seguridad'],
                    'INTEGRACIONES' => ['Integraciones'],
                    'CONFIGURACIÓN' => ['Configuración'],
                    'MIS PLANES' => ['Mis Planes'],
                ];
                $fullDashboardIcons = [
                    'Gestión Clínica' => 'users-round', 'Servicios Médicos' => 'heart-pulse', 'Enfermería' => 'syringe',
                    'Médicos' => 'stethoscope', 'Farmacia' => 'pill', 'Inventario' => 'boxes', 'Compras' => 'shopping-cart',
                    'Caja y Facturación' => 'wallet-cards', 'Contabilidad' => 'calculator', 'Seguros' => 'shield-check',
                    'Referencias' => 'share-2', 'Documentos' => 'file-text', 'Gestión' => 'folder-open', 'Biomédicos' => 'activity',
                    'Personal' => 'users', 'Reportes' => 'chart-no-axes-combined', 'Notificaciones' => 'bell',
                    'Administración' => 'building-2', 'Seguridad' => 'user-cog', 'Integraciones' => 'plug',
                    'Configuración' => 'settings', 'Mis Planes' => 'credit-card'
                ];
                foreach ($fullDashboardMenu as $section => $groups):
                    ?><p class="dash-section-label<?= $section === 'SISTEMA' ? ' second' : '' ?>"><?= $section ?></p><?php
                    foreach ($groups as $group):
                        ?><div class="menu-group"><button type="button" class="menu-group-toggle"><i data-lucide="<?= $fullDashboardIcons[$group] ?>" class="nav-icon"></i><span><?= $group ?></span><i data-lucide="chevron-down" class="menu-chevron"></i></button></div><?php
                    endforeach;
                endforeach;
                ?>
            </nav>
            <div class="dash-sidebar-bottom">
                <a class="dash-logout" href="/Clinica_Saas/logout"><span>↪</span> Cerrar sesión</a>
            </div>
        </aside>
        <?php endif; ?>
        <aside class="dash-sidebar branch-promo-sidebar" style="display: none !important;">
            <div class="branch-promo">
                <div class="branch-promo__content">
                    <img class="branch-promo__logo" src="/Clinica_Saas/public/assets/img/logosedes.png" alt="CliniSaaS">
                    <p class="branch-promo__tagline">Sistema de Gestión para Clínicas</p>
                    <h1>Gestiona todas<br>tus sedes en un<br><strong>solo sistema</strong></h1>
                    <p class="branch-promo__intro">Accede de forma rápida y segura<br>a la sede donde vas a trabajar.</p>
                    <div class="branch-promo__benefits">
                        <div><span><i data-lucide="building-2"></i></span>
                            <p><b>Múltiples sedes</b><small>Administra todas tus ubicaciones</small></p>
                        </div>
                        <div><span><i data-lucide="shield"></i></span>
                            <p><b>Seguro y confiable</b><small>Tu información siempre protegida</small></p>
                        </div>
                        <div><span><i data-lucide="zap"></i></span>
                            <p><b>Acceso rápido</b><small>Selecciona tu sede en un solo paso</small></p>
                        </div>
                        <div><span><i data-lucide="chart-no-axes-column-increasing"></i></span>
                            <p><b>Control total</b><small>Datos de cada sede organizados</small></p>
                        </div>
                    </div>
                </div>
                <div class="branch-promo__scene" aria-hidden="true"></div>
                <img class="branch-promo__doctor" src="/Clinica_Saas/public/assets/img/doctor-sedes.png" alt="">
            </div>

        </aside>
        <main class="dash-main">
            <?php $isBranchSelectionPage = true; require __DIR__ . '/_dashboard_header.php'; ?>

            <div class="dash-content branch-selection-content">
                <section class="branch-selector-stage">
                    <section class="branch-selector-stage__heading">
                        <h1><?= htmlspecialchars($clinicaNombre ?? $clinicName ?? 'Tu clínica', ENT_QUOTES, 'UTF-8') ?></h1>
                        <p>Selecciona la sede para continuar</p>
                        <img class="simple-branch-doctor" style="display:block!important;position:absolute!important;right:22px!important;bottom:-80px!important;width:210px!important;height:210px!important;object-fit:contain!important;filter:none!important;" src="/Clinica_Saas/public/assets/img/doctor-dashboard.png" alt="" aria-hidden="true">
                    </section>
                    <div class="branch-list-card">
                        <div class="branch-selector-grid">
                            <?php foreach (($sedes ?? []) as $sede):
                                $sedeImage = trim((string)($sede['foto_sede'] ?? ''));
                                $sedeImage = $sedeImage !== ''
                                    ? (str_starts_with($sedeImage, '/') ? $sedeImage : '/Clinica_Saas/' . ltrim($sedeImage, '/'))
                                    : '/Clinica_Saas/public/assets/img/hospital-reception.png';
                                $isPrincipal = !empty($sede['principal']);
                            ?>
                                <article class="branch-selector-card <?= $isPrincipal ? 'is-primary' : '' ?>" data-branch-name="<?= htmlspecialchars((string)$sede['nombre'], ENT_QUOTES, 'UTF-8') ?>" data-branch-address="<?= htmlspecialchars((string)($sede['direccion'] ?: 'Dirección no registrada'), ENT_QUOTES, 'UTF-8') ?>" data-branch-image="<?= htmlspecialchars($sedeImage, ENT_QUOTES, 'UTF-8') ?>" data-branch-users="<?= (int)($sede['usuarios'] ?? 0) ?>" data-branch-medics="<?= (int)($sede['profesionales'] ?? 0) ?>" data-branch-patients="<?= (int)($sede['pacientes'] ?? 0) ?>">
                                    <div class="branch-selector-card__photo">
                                        <img src="<?= htmlspecialchars($sedeImage, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string)$sede['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?php if ($isPrincipal): ?>
                                            <span class="branch-selector-card__primary"><i data-lucide="star"></i>Sede principal</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="branch-selector-card__body">
                                        <div class="branch-selector-card__title">
                                            <h2><?= htmlspecialchars((string)$sede['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                                            <span class="branch-selector-card__status"><span aria-hidden="true"></span>Activa</span>
                                        </div>
                                        <p class="branch-selector-card__address"><i data-lucide="map-pin"></i><?= htmlspecialchars((string)($sede['direccion'] ?: 'Dirección no registrada'), ENT_QUOTES, 'UTF-8') ?></p>
                                        <div class="branch-selector-card__stats">
                                            <p><i data-lucide="users"></i><span><b><?= number_format((int)($sede['usuarios'] ?? 0)) ?></b> Usuarios</span></p>
                                            <p><i data-lucide="stethoscope"></i><span><b><?= number_format((int)($sede['profesionales'] ?? 0)) ?></b> Médicos</span></p>
                                            <p><i data-lucide="users-round"></i><span><b><?= number_format((int)($sede['pacientes'] ?? 0)) ?></b> Pacientes</span></p>
                                        </div>
                                        <button type="button" class="branch-selector-card__enter" data-branch-id="<?= (int)$sede['id_sede'] ?>" data-branch-redirect="/Clinica_Saas/dashboard">
                                            Ingresar <i data-lucide="arrow-right"></i>
                                        </button>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <aside class="branch-selection-detail" aria-live="polite">
                        <img class="branch-selection-detail__image" src="" alt="">
                        <div class="branch-selection-detail__body">
                            <div class="branch-selection-detail__title">
                                <h2></h2><span><b></b> Activa</span>
                            </div>
                            <p class="branch-selection-detail__address"><i data-lucide="map-pin"></i><span></span></p>
                            <div class="branch-selection-detail__stats">
                                <div><b></b><small>Usuarios</small></div>
                                <div><b></b><small>Médicos</small></div>
                                <div><b></b><small>Pacientes</small></div>
                            </div>
                            <button type="button" class="branch-selection-detail__enter">Ingresar a esta sede <i data-lucide="arrow-right"></i></button>
                        </div>
                    </aside>

                </section>
                <?php
                $validViews = [
                    'perfil',
                    'paciente',
                    'sede',
                    'nueva_sede',
                    'editar_sede',
                    'historia',
                    'medicos',
                    'nuevo_medico',
                    'editar_medico',
                    'especialidades',
                    'nueva_especialidad',
                    'programacion_medica',
                    'nueva_programacion_medica',
                    'turnos',
                    'nuevo_turno',
                    'consultorios',
                    'nuevo_consultorio',
                    'areas',
                    'nueva_area',
                    'servicios',
                    'nuevo_servicio',
                    'tarifas',
                    'nueva_tarifa',
                    'diagnosticos',
                    'nuevo_diagnostico',
                    'empleados',
                    'nuevo_empleado',
                    'editar_empleado',
                    'cargos',
                    'nuevo_cargo',
                    'roles',
                    'nuevo_rol',
                    'turnospersonal',
                    'nuevo_turnopersonal',
                    'procedimientos',
                    'insumos',
                    'nuevo_procedimiento',
                    'mis_planes',
                    'suscripcion',
                    'historial_pagos',
                    'citas',
                    'nueva_cita',
                    'editar_cita',
                    'consulta_externa',
                    'atencion_medica',
                    'usuarios',
                    'nuevo_usuario',
                    'permisos'
                ];
                if (isset($activeView) && in_array($activeView, $validViews, true)):
                    require __DIR__ . '/' . $activeView . '.php';
                else:
                    if (!empty($isSuperAdmin)):
                        require __DIR__ . '/dashboard_saas.php';
                    elseif (empty($needsSetup)):
                        require __DIR__ . '/dashboard_clinica.php';
                    else:
                ?>
                        <div class="setup-wizard-layout" style="display: grid; grid-template-columns: 260px 1fr; gap: 24px; align-items: start; max-width: 1050px; margin: 0 auto; width: 100%;">
                            <aside class="dash-panel" style="padding: 24px; position: sticky; top: 24px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 1px;">PROGRESO</span>
                                    <span id="setup-progress-text" style="font-size: 13px; font-weight: 800; color: #1e293b;">50%</span>
                                </div>
                                <div style="width: 100%; height: 6px; background: #e2e8f0; border-radius: 4px; margin-bottom: 24px;">
                                    <div id="setup-progress-bar" style="width: 50%; height: 100%; background: #2563eb; border-radius: 4px; transition: width 0.8s ease;"></div>
                                </div>
                                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 16px;">
                                    <li id="step1-indicator" style="display: flex; align-items: center; gap: 12px; background: #eff6ff; padding: 8px 12px; margin: -8px -12px; border-radius: 8px; transition: all 0.3s ease;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #1e3a8a; display: flex; align-items: center; justify-content: center;">
                                            <div style="width: 8px; height: 8px; border-radius: 50%; background: #1e3a8a;"></div>
                                        </div>
                                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">1. Datos de la Clínica</span>
                                    </li>
                                    <li id="step2-indicator" style="display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1;"></div>
                                        <span style="font-size: 13px; font-weight: 600; color: #94a3b8;">2. Perfil del Administrador</span>
                                    </li>
                                    <li id="step3-indicator" style="display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1;"></div>
                                        <span style="font-size: 13px; font-weight: 600; color: #94a3b8;">3. Finalizar</span>
                                    </li>
                                </ul>
                            </aside>
                            <main class="dash-panel" style="padding: 0; display: flex; flex-direction: column; min-height: 0;">
                                <form id="setupForm" action="/Clinica_Saas/dashboard/setup/save" method="POST" enctype="multipart/form-data" novalidate style="display: flex; flex-direction: column; height: auto; margin: 0;">
                                    <div style="padding: 32px; flex: none;">
                                        <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px;">
                                            <div>
                                                <h2 id="setup-main-title" style="font-size: 20px; font-weight: 700; color: #0c2143; margin: 0 0 4px 0;">Configuración de la Clínica</h2>
                                                <p id="setup-main-subtitle" style="color: #64748b; font-size: 13px; margin: 0;">Personaliza CliniSaaS con la información de tu sede principal.</p>
                                            </div>
                                        </div>
                                        <div id="setup-step1-fields">
                                            <div class="setup-identity-card" style="margin-bottom: 25px;">
                                                <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Identidad Visual</h3>
                                                <label style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Logo de la Clínica</label>
                                                <div id="logo-dropzone" tabindex="0" style="border: 2px dashed #d7e0eb; border-radius: 9px; padding: 20px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s; outline: none;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onblur="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';" onmouseover="this.style.borderColor='#3b82f6'; this.style.background='#eff6ff';" onmouseout="this.style.borderColor='#d7e0eb'; this.style.background='#f8fafc';" onclick="document.getElementById('logo_input').click();">
                                                    <i id="logo-icon" data-lucide="image-plus" style="width: 28px; height: 28px; color: #64748b; margin: 0 auto 10px; display: block;"></i>
                                                    <p id="logo-filename" style="margin: 0; font-size: 13px; color: #475569; font-weight: 500;">Haz clic para subir tu logo o arrástralo aquí</p>
                                                    <p style="margin: 4px 0 0; font-size: 11px; color: #94a3b8;">Formatos soportados: PNG, JPG (Máx. 2MB)</p>
                                                    <input type="file" id="logo_input" name="logo" accept="image/png, image/jpeg" style="display: none;">
                                                </div>
                                                <div class="setup-slogan-field">
                                                    <label for="slogan" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Slogan</label>
                                                    <div class="setup-slogan-input flex items-center border-[1.5px] border-[#d7e0eb] rounded-lg h-[45px] px-[12px] bg-white transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                        <span class="text-[#647892] w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                            <i data-lucide="home" class="w-[18px] h-[18px]"></i>
                                                        </span>
                                                        <input type="text" id="slogan" name="slogan" maxlength="150" autocomplete="off" autocapitalize="sentences" spellcheck="false" placeholder="Ingresa el slogan de tu clínica" class="flex-1 ml-1 w-full bg-transparent text-[#243b5e] outline-none" style="min-width: 0; font-size: 14px; text-transform: capitalize;">
                                                    </div>
                                                </div>
                                                <div class="setup-slogan-field setup-clinic-photo-field">
                                                    <label style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Foto de la Clínica</label>
                                                    <div id="clinic-photo-dropzone" tabindex="0" style="border: 2px dashed #d7e0eb; border-radius: 9px; padding: 20px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s; outline: none;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onblur="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';" onmouseover="this.style.borderColor='#3b82f6'; this.style.background='#eff6ff';" onmouseout="this.style.borderColor='#d7e0eb'; this.style.background='#f8fafc';" onclick="document.getElementById('clinic_photo_input').click();">
                                                        <i id="clinic-photo-icon" data-lucide="image-plus" style="width: 28px; height: 28px; color: #64748b; margin: 0 auto 10px; display: block;"></i>
                                                        <p id="clinic-photo-filename" style="margin: 0; font-size: 13px; color: #475569; font-weight: 500;">Haz clic para subir la foto de tu clínica o arrástrala aquí</p>
                                                        <p style="margin: 4px 0 0; font-size: 11px; color: #94a3b8;">Formatos soportados: PNG, JPG (Máx. 2MB)</p>
                                                        <input type="file" id="clinic_photo_input" name="foto_clinica" accept="image/png, image/jpeg" style="display: none;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="setup-regional-card">
                                                <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Preferencias Regionales</h3>
                                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px;">
                                                    <div>
                                                        <label style="display: block; pointer-events: auto; user-select: none; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Moneda Base</label>
                                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                <i data-lucide="coins" style="width: 20px; height: 20px;"></i>
                                                            </span>
                                                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="moneda" name="moneda" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" required>
                                                                    <?php foreach ($monedaOpciones as $monedaOpcion): ?>
                                                                        <option value="<?= htmlspecialchars((string)$monedaOpcion['codigo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$monedaOpcion['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label style="display: block; pointer-events: auto; user-select: none; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Zona Horaria</label>
                                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                <i data-lucide="clock" style="width: 20px; height: 20px;"></i>
                                                            </span>
                                                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="zona_horaria" name="zona_horaria" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" required>
                                                                    <?php foreach ($zonaHorariaOpciones as $zonaHorariaOpcion): ?>
                                                                        <option value="<?= htmlspecialchars((string)$zonaHorariaOpcion['codigo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$zonaHorariaOpcion['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="setup-section-card setup-location-card">
                                                <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Ubicación Sede Principal</h3>
                                                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 25px;">
                                                    <div>
                                                        <label for="departamento" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Departamento</label>
                                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                <i data-lucide="map" style="width: 20px; height: 20px;"></i>
                                                            </span>
                                                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="departamento" name="departamento" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" required>
                                                                    <option value="">Seleccione...</option>
                                                                    <?php foreach ($departamentoOpciones as $departamentoOpcion): ?>
                                                                        <option value="<?= htmlspecialchars((string)$departamentoOpcion['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$departamentoOpcion['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label for="provincia" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Provincia</label>
                                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors"><i data-lucide="map-pin" style="width: 20px; height: 20px;"></i></span>
                                                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="provincia" name="provincia" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" required>
                                                                    <option value="">Seleccione...</option>
                                                                </select>
                                                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label for="distrito" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Distrito</label>
                                                        <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                            <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors"><i data-lucide="map-pinned" style="width: 20px; height: 20px;"></i></span>
                                                            <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;"><select id="distrito" name="distrito" class="historia-select2 w-full bg-transparent dark:text-slate-200 outline-none" required>
                                                                    <option value="">Seleccione...</option>
                                                                </select>
                                                                <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="setup-step2-fields" class="setup-profile-card" style="display: none;">
                                            <div id="perfil-loading-overlay" class="fixed inset-0 hidden flex-col items-center justify-center transition-all duration-300" style="position: fixed; inset: 0; z-index: 99999; width: 100vw; height: 100vh; background: rgba(31, 41, 55, .50); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);">
                                                <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
                                                    <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
                                                    <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Buscando en reniec...</span>
                                                </div>
                                            </div>
                                            <div id="setup-profile-fields" style="display: block; margin-bottom: 20px;">
                                                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden mb-6">
                                                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4" style="background-color: #f1f5f9;">
                                                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Datos personales</h4>
                                                    </div>
                                                    <div class="p-5 flex flex-col gap-6">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                            <div>
                                                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">DNI</label>
                                                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                        <i data-lucide="id-card" class="w-[18px] h-[18px]"></i>
                                                                    </span>
                                                                    <input type="text" name="dni" value="<?= htmlspecialchars($_SESSION['dni'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="flex-1 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" placeholder="Tu número de documento" autocomplete="off" maxlength="8" minlength="8" pattern="\d{8}" title="El DNI debe contener exactamente 8 números" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                                                    <button type="button" onclick="if(typeof validarDNIBuscar === 'function') validarDNIBuscar()" class="h-full px-3 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm">
                                                                        <i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i>
                                                                        Buscar
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Nombres</label>
                                                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                        <i data-lucide="user" class="w-[18px] h-[18px]"></i>
                                                                    </span>
                                                                    <input type="text" name="nombres" value="<?= htmlspecialchars($_SESSION['nombres'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" placeholder="Tus nombres" autocomplete="off" title="Solo se permiten letras" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '').replace(/(?:^|\s)\S/g, function(a) { return a.toUpperCase(); });">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                            <div>
                                                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Apellidos</label>
                                                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                        <i data-lucide="users" class="w-[18px] h-[18px]"></i>
                                                                    </span>
                                                                    <input type="text" name="apellidos" value="<?= htmlspecialchars($_SESSION['apellidos'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors" placeholder="Tus apellidos" autocomplete="off" title="Solo se permiten letras" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '').replace(/(?:^|\s)\S/g, function(a) { return a.toUpperCase(); });">
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Correo Electrónico</label>
                                                                <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors">
                                                                    <span class="text-[#647892] w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                        <i data-lucide="mail" class="w-[18px] h-[18px]"></i>
                                                                    </span>
                                                                    <input type="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" readonly class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-400 bg-transparent ml-1 transition-colors" autocomplete="off">
                                                                </div>
                                                                <p class="mt-1.5 text-[12.5px] text-slate-500 dark:text-slate-400/80 flex items-center transition-colors"><i data-lucide="info" class="w-3.5 h-3.5 mr-1 text-slate-400 dark:text-slate-500"></i> El correo se utiliza para iniciar sesión.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pt-2 mb-6">
                                                    <div class="bg-slate-50/70 dark:bg-[#0f172a]/50 border border-[#e2e8f0] dark:border-slate-700/50 rounded-xl p-5 transition-colors">
                                                        <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-3 transition-colors">Foto de Perfil</label>
                                                        <div class="flex items-center gap-4">
                                                            <div id="avatar-preview-container" class="w-16 h-16 rounded-full border border-slate-200 dark:border-slate-600 shadow-sm bg-white dark:bg-slate-800 overflow-hidden shrink-0 flex items-center justify-center text-slate-400 transition-colors">
                                                                <?php if (!empty($_SESSION['foto'])): ?>
                                                                    <img id="avatar-preview-img" src="/Clinica_Saas/public/uploads/avatars/<?= htmlspecialchars($_SESSION['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil" class="w-full h-full object-cover cursor-pointer hover:opacity-80 transition-opacity" onclick="if(typeof openPhotoModal === 'function') openPhotoModal()">
                                                                    <div id="avatar-placeholder-icon" style="display: none;"><i data-lucide="user"></i></div>
                                                                <?php else: ?>
                                                                    <img id="avatar-preview-img" src="" alt="Foto de perfil" class="w-full h-full object-cover cursor-pointer hover:opacity-80 transition-opacity" style="display: none;" onclick="if(typeof openPhotoModal === 'function') openPhotoModal()">
                                                                    <div id="avatar-placeholder-icon"><i data-lucide="user"></i></div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="flex-1">
                                                                <div class="flex items-center gap-3">
                                                                    <input type="file" name="foto_perfil" id="foto_perfil_input" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="if(typeof previewProfileImage === 'function') previewProfileImage(this)">
                                                                    <label for="foto_perfil_input" class="cursor-pointer flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border-[1.5px] border-[#d7e0eb] dark:border-slate-700 hover:bg-[#f1f5f9] dark:hover:bg-slate-700 dark:hover:border-blue-500 text-[#243b5e] dark:text-slate-200 text-[13px] font-semibold rounded-lg transition-all duration-200 shadow-sm">
                                                                        <i data-lucide="image-plus" class="w-4 h-4 text-blue-600 dark:text-blue-500"></i>
                                                                        Elegir imagen...
                                                                    </label>
                                                                    <span id="file_name_display" class="text-[13px] text-slate-500 dark:text-slate-400 font-medium truncate max-w-[200px] transition-colors">Ningún archivo seleccionado</span>
                                                                </div>
                                                                <p class="mt-2 text-[12.5px] text-slate-500 dark:text-slate-400/80 transition-colors">Sube una imagen en formato JPG, PNG o WEBP.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                                                    <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4" style="background-color: #f1f5f9;">
                                                        <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Preferencias</h4>
                                                    </div>
                                                    <div class="p-5 flex flex-col gap-6">
                                                        <div>
                                                            <label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Prefijo Profesional</label>
                                                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] w-full md:w-1/2 transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                                                <span class="text-[#647892] w-[24px] shrink-0 flex items-center justify-center transition-colors">
                                                                    <i data-lucide="stethoscope" class="w-[18px] h-[18px]"></i>
                                                                </span>
                                                                <div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">
                                                                    <select id="select2-prefijo" name="sexo" required class="w-full bg-transparent dark:text-slate-200 outline-none">
                                                                        <option value="M" <?= ($_SESSION['sexo'] ?? 'M') === 'M' ? 'selected' : '' ?> class="dark:bg-slate-800 dark:text-slate-200">Dr. (Masculino)</option>
                                                                        <option value="F" <?= ($_SESSION['sexo'] ?? 'M') === 'F' ? 'selected' : '' ?> class="dark:bg-slate-800 dark:text-slate-200">Dra. (Femenino)</option>
                                                                    </select>
                                                                    <span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">
                                                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <p class="mt-1.5 text-[12.5px] text-slate-500 dark:text-slate-400/80 transition-colors">Define si el sistema te saludará como Dr. o Dra. en el dashboard.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="setup-form-footer" style="padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; background: #fdfdfd; border-radius: 0 0 13px 13px;">
                                        <button type="button" disabled class="btn-back btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 opacity-50 cursor-not-allowed">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M19 12H5" />
                                                <path d="m12 19-7-7 7-7" />
                                            </svg>
                                            Atrás
                                        </button>
                                        <div style="display: flex; gap: 16px; align-items: center;">
                                            <button type="submit" class="btn-submit bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                                Continuar
                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2.5"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M5 12h14" />
                                                    <path d="m12 5 7 7-7 7" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <div id="setup-success-content" style="display: none; padding: 60px 32px; text-align: center; flex: 1; flex-direction: column; justify-content: center; align-items: center; animation: fadeIn 0.5s ease;">
                                    <div style="width: 80px; height: 80px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                                        <i data-lucide="check" style="width: 40px; height: 40px; color: #22c55e; stroke-width: 3;"></i>
                                    </div>
                                    <h2 style="font-size: 24px; font-weight: 800; color: #0c2143; margin-bottom: 12px;">¡Configuración Exitosa!</h2>
                                    <p style="color: #64748b; font-size: 15px; max-width: 400px; margin: 0 auto 32px;">Tu clínica ha sido configurada correctamente y está lista para operar. Preparando tu nuevo espacio de trabajo...</p>
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <div style="width: 8px; height: 8px; background: #3b82f6; border-radius: 50%; animation: bounce 1.4s infinite ease-in-out both;"></div>
                                        <div style="width: 8px; height: 8px; background: #3b82f6; border-radius: 50%; animation: bounce 1.4s infinite ease-in-out both; animation-delay: 0.16s;"></div>
                                        <div style="width: 8px; height: 8px; background: #3b82f6; border-radius: 50%; animation: bounce 1.4s infinite ease-in-out both; animation-delay: 0.32s;"></div>
                                    </div>
                                </div>
                            </main>
          
                        </div>
                    <?php endif; ?>
                <?php endif;
                ?>
                <?php require __DIR__ . '/_dashboard_footer.php'; ?>
            </div>
        </main>
    </div>
    <div id="logout-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0" style="background: rgba(31, 41, 55, .50);">
        <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365]" id="logout-modal-content">
            <div class="flex items-start gap-4 mb-5">
                <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-amber-200 bg-amber-50 dark:bg-amber-500/10 dark:border-amber-500/30 text-amber-500">
                    <i data-lucide="log-out" class="w-6 h-6"></i>
                </div>
                <div class="pt-1">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">¿Cerrar sesión?</h3>
                    <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">Estás a punto de cerrar tu sesión.</p>
                    <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed">Para volver a acceder al sistema deberás<br>iniciar sesión nuevamente.</p>
                </div>
            </div>
            <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
                <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                <p class="text-[14.5px] font-medium leading-snug">Por seguridad, recuerda cerrar sesión cuando termines de utilizar el sistema.</p>
            </div>
            <div class="flex items-center justify-end gap-4">
                <button id="btn-cancel-logout" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                    <i data-lucide="x" class="w-[18px] h-[18px]"></i> Cancelar
                </button>
                <a href="/Clinica_Saas/logout" id="btn-confirm-logout" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                    <i data-lucide="log-out" class="w-[18px] h-[18px]"></i> Cerrar sesión
                </a>
            </div>
        </div>
    </div>
    <div id="logout-progress-overlay" class="login-loader logout-loader-overlay">
        <div id="logout-progress-card" class="loader-card">
            <div class="loader-icon-container">
                <svg class="spinner-svg" viewBox="0 0 100 100">
                    <circle class="spinner-outer-ring" cx="50" cy="50" r="49" fill="none"></circle>
                    <circle cx="50" cy="50" r="46" fill="none" stroke="rgba(255, 255, 255, 0.15)" stroke-width="4"></circle>
                    <circle id="logout-spinner-path" cx="50" cy="50" r="46" fill="none" stroke="#3b82f6" stroke-width="4" stroke-dasharray="0 289" stroke-linecap="round" class="spinner-path"></circle>
                </svg>
                <div class="shield-icon">
                    <i data-lucide="log-out" class="lucide-log-out logout-shield-icon"></i>
                </div>
            </div>
            <h2 id="loader-title">Cerrando sesión</h2>
            <p id="loader-text">Asegurando tu cuenta...</p>
            <div class="progress-wrapper">
                <div class="progress-track">
                    <div class="progress-fill" id="logout-progress-bar">
                        <div class="progress-glow"></div>
                    </div>
                </div>
                <div class="progress-percentage" id="logout-progress-text">0%</div>
            </div>
            <div class="status-section" id="logout-status-section">
                <div class="status-content">
                    <div class="status-icon-success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="status-text-wrapper">
                        <h4>Sesión cerrada</h4>
                        <p>Redirigiendo al inicio...</p>
                    </div>
                    <div class="status-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </div>
      
    </div>
    <script src="/Clinica_Saas/public/assets/js/page-loader.js?v=<?= assetVersion('public/assets/js/page-loader.js') ?>"></script>
    <script src="/Clinica_Saas/public/assets/js/dashboard.js?v=<?= assetVersion('public/assets/js/dashboard.js') ?>"></script>
    <script src="/Clinica_Saas/public/assets/js/elegir-sede.js?v=<?= assetVersion('public/assets/js/elegir-sede.js') ?>"></script>
    <script src="/Clinica_Saas/public/assets/js/setup.js?v=<?= assetVersion('public/assets/js/setup.js') ?>"></script>

    <?php require __DIR__ . '/../components/validation_modal.php'; ?>
    <script defer src="/Clinica_Saas/public/assets/js/access-response.js?v=<?= assetVersion('public/assets/js/access-response.js') ?>"></script>
</body>

</html>
