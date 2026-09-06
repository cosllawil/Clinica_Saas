<?php

declare(strict_types=1);
$loggedName = trim((string)($_SESSION['nombres'] ?? 'Usuario') . ' ' . (string)($_SESSION['apellidos'] ?? ''));
$nameParts = preg_split('/\s+/', $loggedName);
$initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . substr($nameParts[count($nameParts) - 1] ?? '', 0, 1));
$userPhoto = !empty($_SESSION['foto']) ? '/Clinica_Saas/public/uploads/avatars/' . htmlspecialchars($_SESSION['foto'], ENT_QUOTES, 'UTF-8') : null;
$avatarHtml = $userPhoto ? '<img src="' . $userPhoto . '" alt="Avatar" style="width:44px;height:44px;object-fit:cover;border-radius:50%;display:block;margin:auto;">' : htmlspecialchars($initials, ENT_QUOTES, 'UTF-8');
$avatarStyle = $userPhoto ? 'style="background: transparent !important; border: none !important;"' : '';
$userRole = (string)($_SESSION['tipo_usuario'] ?? 'USUARIO');
$userRoleLabel = ucwords(strtolower(str_replace('_', ' ', $userRole)));
$shortName = trim((string)($nameParts[0] ?? 'Usuario') . ' ' . trim(explode(' ', (string)($_SESSION['apellidos'] ?? ''))[0] ?? ''));
$clinicBranches = [];
$currentBranchId = (int)($_SESSION['sede_id'] ?? 0);

$isSuperAdmin = ($userRole === 'SUPERADMIN');
$isConfigured = !empty($_SESSION['clinica_configurada']);
$needsSetup = (!$isSuperAdmin && (!$isConfigured || !empty($_SESSION['forzar_configuracion_clinica'])));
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
    try {
        $stmtTamanoEquipo = Database::connection()->query("SELECT codigo, nombre FROM tamano_equipo WHERE activo = 1 ORDER BY id_tamano_equipo ASC");
        $tamanoEquipoOpciones = $stmtTamanoEquipo->fetchAll();
    } catch (Throwable $e) {
        $tamanoEquipoOpciones = [
            ['codigo' => '1', 'nombre' => 'Solo yo'],
            ['codigo' => '2-5', 'nombre' => 'De 2 a 5 profesionales'],
            ['codigo' => '6-20', 'nombre' => 'De 6 a 20 profesionales'],
            ['codigo' => '21+', 'nombre' => 'Más de 20 profesionales'],
        ];
    }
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
    <title>CliniSaaS | Sistema Clínico</title>
    <meta name="description" content="Dashboard principal de CliniSaaS para la gestión integral de pacientes, citas, historias clínicas y administración de la clínica.">
    <link rel="icon" href="/Clinica_Saas/public/assets/img/favicon.png">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/dashboard.css?v=2.18">
    <?php if (!$isSuperAdmin && !$needsSetup): ?>
        <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/dashboard_clinica.css?v=<?= time() ?>">
        <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= time() ?>"><?php endif; ?>
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/page-loader.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=2">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/app.css?v=2.0">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: ['class', '.dark-mode']
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <?php if ($needsSetup): ?>
        <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/setup.css?v=4.7">
    <?php endif; ?>
</head>

<?php 
    $bodyClasses = 'clinic-dashboard';
    if ($needsSetup || (!$isSuperAdmin && !empty($clinicBranches) && empty($_SESSION['sede_elegida']))) {
        $bodyClasses .= ' sidebar-collapsed';
    }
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
        <aside class="dash-sidebar" <?php if ($needsSetup || (!$isSuperAdmin && $clinicBranches && empty($_SESSION['sede_elegida']))) echo 'style="pointer-events: none; opacity: 0.6;" aria-hidden="true"'; ?>>
            <a class="dash-brand" href="/Clinica_Saas/dashboard"><img src="/Clinica_Saas/public/assets/img/logodashboard.png" alt="CliniSaaS"></a>
            <?php
            $sidebarIcons = ['Gestión Clínica' => 'users-round', 'Servicios Médicos' => 'heart-pulse', 'Enfermería' => 'syringe', 'Médicos' => 'stethoscope', 'Farmacia' => 'pill', 'Inventario' => 'boxes', 'Compras' => 'shopping-cart', 'Caja y Facturación' => 'wallet-cards', 'Contabilidad' => 'calculator', 'Seguros' => 'shield-check', 'Referencias' => 'share-2', 'Documentos' => 'file-text', 'Gestión' => 'folder-open', 'Biomédicos' => 'activity', 'Recursos Humanos' => 'users', 'Reportes' => 'chart-no-axes-combined', 'Notificaciones' => 'bell', 'Administración' => 'building-2', 'Seguridad' => 'user-cog', 'Integraciones' => 'plug', 'Configuración' => 'settings'];
            $sidebarGroups = [
                'Gestión Clínica' => ['Pacientes', 'Agenda y Citas', 'Admisión', 'Sala de Espera', 'Historia Clínica', 'Signos Vitales', 'Diagnósticos', 'Procedimientos', 'Recetas Médicas', 'Interconsultas'],
                'Servicios Médicos' => ['Consulta Externa', 'Emergencia', 'Hospitalización', 'Laboratorio', 'Imágenes / Radiología', 'Centro Quirúrgico', 'Banco de Sangre', 'Anatomía Patológica', 'Nutrición', 'Obstetricia'],
                'Enfermería' => ['Notas de Enfermería', 'Programación de Enfermería', 'Cambios de Turno', 'Seguimiento de Pacientes'],
                'Médicos' => ['Médicos', 'Especialidades', 'Programación Médica', 'Turnos', 'Consultorios'],
                'Farmacia' => ['Productos', 'Recetas Pendientes', 'Dispensación', 'Lotes', 'Vencimientos'],
                'Inventario' => ['Almacenes', 'Stock', 'Kardex', 'Movimientos', 'Transferencias', 'Stock Bajo', 'Próximos a Vencer'],
                'Compras' => ['Proveedores', 'Órdenes de Compra', 'Recepciones', 'Compras'],
                'Caja y Facturación' => ['Caja', 'Apertura / Cierre', 'Cobros', 'Pagos', 'Comprobantes', 'Facturación Electrónica', 'Notas de Crédito', 'Notas de Débito'],
                'Contabilidad' => ['Plan Contable', 'Asientos Contables', 'Libro Diario', 'Ingresos', 'Gastos'],
                'Seguros' => ['Financiadores', 'SIS', 'EPS', 'SOAT', 'Seguros Privados'],
                'Referencias' => ['Referencias', 'Contrarreferencias', 'Seguimiento'],
                'Documentos' => ['Documentos Clínicos', 'Consentimientos', 'Archivos del Paciente'],
                'Gestión' => ['Documentos', 'Recepción', 'Derivaciones', 'Seguimiento', 'Archivo'],
                'Biomédicos' => ['Equipos', 'Mantenimiento', 'Calibraciones', 'Incidentes'],
                'Recursos Humanos' => ['Empleados', 'Cargos', 'Áreas', 'Turnos del Personal'],
                'Reportes' => ['Reportes Clínicos', 'Reportes Médicos', 'Reportes de Citas', 'Reportes de Farmacia', 'Reportes de Inventario', 'Reportes Financieros', 'Indicadores'],
                'Notificaciones' => ['Notificaciones Internas', 'Email', 'SMS', 'WhatsApp'],
                'Administración' => ['Sedes', 'Áreas', 'Servicios', 'Consultorios', 'Tarifario', 'Configuración Clínica'],
                'Seguridad' => ['Usuarios', 'Roles', 'Permisos', 'Sesiones', 'Auditoría'],
                'Integraciones' => ['APIs', 'SQL Server', 'SISGALEN', 'REFCON', 'Servicios Externos'],
                'Configuración' => ['Datos de la Clínica', 'Datos Tributarios', 'Facturación', 'Series y Correlativos', 'Logo', 'Plantillas', 'Correo', 'Notificaciones', 'Seguridad']
            ];
            ?>
            <nav class="clinical-menu">
                <a class="dash-nav-link clinical-home active" href="/Clinica_Saas/dashboard"><i data-lucide="house" class="nav-icon"></i>Dashboard</a>
                <p class="dash-section-label">MÓDULOS</p>
                <?php $sectionByGroup = ['GestiÃ³n ClÃ­nica' => 'MÃ“DULOS', 'Servicios MÃ©dicos' => 'MÃ“DULOS', 'EnfermerÃ­a' => 'MÃ“DULOS', 'MÃ©dicos' => 'MÃ“DULOS', 'Farmacia' => 'OPERACIONES', 'Inventario' => 'OPERACIONES', 'Compras' => 'OPERACIONES', 'Caja y FacturaciÃ³n' => 'OPERACIONES', 'Contabilidad' => 'OPERACIONES', 'Seguros' => 'INFORMACIÃ“N', 'Referencias' => 'INFORMACIÃ“N', 'Documentos' => 'INFORMACIÃ“N', 'GestiÃ³n' => 'INFORMACIÃ“N', 'BiomÃ©dicos' => 'RECURSOS', 'Recursos Humanos' => 'RECURSOS', 'Reportes' => 'REPORTES Y COMUNICACIONES', 'Notificaciones' => 'REPORTES Y COMUNICACIONES', 'AdministraciÃ³n' => 'CONFIGURACIÃ“N', 'Seguridad' => 'CONFIGURACIÃ“N', 'Integraciones' => 'REPORTES Y COMUNICACIONES', 'ConfiguraciÃ³n' => 'CONFIGURACIÃ“N'];
                $lastSection = '';
                foreach ($sidebarGroups as $group => $items): $section = $sectionByGroup[$group] ?? 'MÃ“DULOS';
                    if ($section !== $lastSection): ?><p class="dash-section-label"><?= $section ?></p><?php $lastSection = $section;
                                                                                                    endif; ?>
                    <div class="menu-group">
                        <button id="menu-toggle-<?= md5($group) ?>" class="menu-group-toggle" type="button"><i data-lucide="<?= $sidebarIcons[$group] ?>" class="nav-icon"></i><span><?= htmlspecialchars($group, ENT_QUOTES, 'UTF-8') ?></span><i data-lucide="chevron-down" class="menu-chevron"></i></button>
                        <div class="submenu">
                            <?php foreach ($items as $item): ?><a href="<?= $item === 'Pacientes' ? '/Clinica_Saas/pacientes' : ($item === 'Sedes' ? '/Clinica_Saas/sedes' : '#') ?>"><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></a><?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </nav>
            <script>
                document.querySelectorAll('.menu-group-toggle').forEach(b => b.addEventListener('click', () => {
                    const group = b.parentElement;
                    const wasOpen = group.classList.contains('open');
                    document.querySelector('.clinical-home').classList.remove('active');
                    document.querySelectorAll('.menu-group-toggle').forEach(item => item.classList.remove('active'));
                    document.querySelectorAll('.menu-group').forEach(item => item.classList.remove('open'));
                    if (!wasOpen) {
                        group.classList.add('open');
                        b.classList.add('active');
                    }
                }));
                document.querySelectorAll('.submenu a').forEach(a => a.addEventListener('click', () => {
                    document.querySelector('.clinical-home').classList.remove('active');
                    document.querySelectorAll('.menu-group-toggle').forEach(item => item.classList.remove('active'));
                    a.closest('.menu-group').querySelector('.menu-group-toggle').classList.add('active');
                }));
            </script>
            <div class="model-sidebar-menu legacy-model-menu">
                <a class="dash-nav-link active" href="/Clinica_Saas/dashboard"><span class="nav-icon">⌂</span>Dashboard</a>
                <p class="dash-section-label">MÓDULOS</p>
                <a class="dash-nav-link" href="#"><span class="nav-icon">♙</span>Admisión</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">♧</span>Consultorios</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">⚙</span>Emergencia</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">♧</span>Laboratorio</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">⌕</span>Farmacia</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">▤</span>Hospitalización</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">▣</span>Caja</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">▤</span>Historia Clínica</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">♧</span>Contabilidad</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">▤</span>Reportes</a>
                <p class="dash-section-label second">CONFIGURACIÓN</p>
                <a class="dash-nav-link" href="#"><span class="nav-icon">♙</span>Usuarios</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">♢</span>Roles y Permisos</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">⚙</span>Configuración</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">⌁</span>Auditoría</a>
            </div>
            <p class="dash-section-label legacy-menu-title">MENÚ PRINCIPAL</p>
            <nav class="dash-nav">
                <a class="dash-nav-link active" href="/Clinica_Saas/dashboard"><span class="nav-icon">⌂</span>Inicio</a>
                <a class="dash-nav-link" href="/Clinica_Saas/pacientes"><span class="nav-icon">♙</span>Pacientes</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">▣</span>Citas médicas</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">▤</span>Historias clínicas</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">◈</span>Especialistas</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">◫</span>Reportes</a>
            </nav>
            <p class="dash-section-label second">GESTIÓN</p>
            <nav class="dash-nav">
                <a class="dash-nav-link" href="/Clinica_Saas/sedes"><span class="nav-icon">🏢</span>Sedes</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">⚙</span>Configuración</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">?</span>Centro de ayuda</a>
            </nav>
            <div class="dash-sidebar-bottom">
                <a class="dash-profile" href="/Clinica_Saas/logout"><span class="profile-avatar" <?= $avatarStyle ?>><?= $avatarHtml ?></span><span><strong><?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($userRoleLabel, ENT_QUOTES, 'UTF-8') ?></small></span><i data-lucide="log-out" class="profile-logout-icon"></i></a>
                <a class="dash-logout" href="/Clinica_Saas/logout"><span>↪</span> Cerrar sesión</a>
            </div>
        </aside>

        <main class="dash-main">
            <header class="dash-header">
                <button id="btn-nav-hamburger" class="nav-hamburger" type="button" aria-label="Abrir menú">☰</button>
                <?php if (!$isSuperAdmin && $clinicBranches && empty($needsSetup) && !empty($_SESSION['sede_elegida'])): ?>
                    <?php $activeBranch = null;
                    foreach ($clinicBranches as $branchOption) {
                        if ((int)$branchOption['id_sede'] === $currentBranchId) {
                            $activeBranch = $branchOption;
                            break;
                        }
                    }
                    $activeBranch = $activeBranch ?: ($clinicBranches[0] ?? null); ?>
                    <div class="branch-switcher <?= $userRole === 'TENANT' ? 'branch-switcher-owner' : 'branch-switcher-worker' ?>" style="display:flex!important;flex-direction:row!important;align-items:center!important;flex-wrap:nowrap!important;">
                        <i data-lucide="building-2" aria-hidden="true" style="flex:0 0 auto;"></i>
                        <select class="branch-select" aria-label="Sede activa" disabled style="flex:1 1 auto;min-width:0;width:auto;">
                            <?php if ($activeBranch): ?>
                                <option value="<?= (int)$activeBranch['id_sede'] ?>" selected><?= htmlspecialchars($activeBranch['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endif; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="dash-mobile-brand">Clini<span>SaaS</span></div>
                <div class="dash-search"><span>⌕</span><input id="input-global-search" type="search" placeholder="Buscar paciente, cita..." aria-label="Buscar"></div>
                <div class="dash-header-actions"><button id="btn-notifications" class="header-action" aria-label="Notificaciones">♧<b>3</b></button><span class="header-divider"></span>
                    <div id="dropdown-user-profile" class="dash-user" data-name="<?= htmlspecialchars($loggedName, ENT_QUOTES, 'UTF-8') ?>" data-email="<?= htmlspecialchars((string)($_SESSION['correo'] ?? $_SESSION['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-needs-setup="<?= $needsSetup ? 'true' : 'false' ?>"><span class="user-avatar" <?= $avatarStyle ?>><?= $avatarHtml ?></span><span><strong><?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($userRoleLabel, ENT_QUOTES, 'UTF-8') ?></small></span></div>
                </div>
            </header>
            <div class="dash-content <?= (!$isSuperAdmin && $clinicBranches && empty($needsSetup) && empty($_SESSION['sede_elegida'])) ? 'branch-selection-content' : '' ?>">
                <?php if (isset($activeView) && $activeView === 'perfil'): ?>
                    <?php require __DIR__ . '/perfil.php'; ?>
                <?php elseif (isset($activeView) && $activeView === 'paciente'): ?>
                    <?php require __DIR__ . '/paciente.php'; ?>
                <?php elseif (isset($activeView) && $activeView === 'sede'): ?>
                    <?php require __DIR__ . '/sede.php'; ?>
                <?php elseif (isset($activeView) && $activeView === 'nueva_sede'): ?>
                    <?php require __DIR__ . '/nueva_sede.php'; ?>
                <?php elseif (isset($activeView) && $activeView === 'editar_sede'): ?>
                    <?php require __DIR__ . '/editar_sede.php'; ?>
                <?php elseif (isset($activeView) && $activeView === 'historia'): ?>
                    <?php require __DIR__ . '/historia.php'; ?>
                <?php else: ?>
                    <?php if (!empty($isSuperAdmin)): ?>
                        <?php require __DIR__ . '/dashboard_saas.php'; ?>
                    <?php elseif (empty($needsSetup)): ?>
                        <?php require __DIR__ . '/dashboard_clinica.php'; ?>
                    <?php else: ?>
                        <div class="setup-wizard-layout" style="display: grid; grid-template-columns: 260px 1fr; gap: 24px; width: calc(100% - 20px); margin: 0 auto;">

                            <aside class="dash-panel" style="padding: 24px; align-self: start;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 1px;">PROGRESO</span>
                                    <span id="setup-progress-text" style="font-size: 13px; font-weight: 800; color: #1e293b;">65%</span>
                                </div>
                                <div style="width: 100%; height: 6px; background: #e2e8f0; border-radius: 4px; margin-bottom: 24px;">
                                    <div id="setup-progress-bar" style="width: 65%; height: 100%; background: #2563eb; border-radius: 4px; transition: width 0.8s ease;"></div>
                                </div>

                                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 16px;">
                                    <li style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; background: #1e3a8a; display: flex; align-items: center; justify-content: center; color: white;">
                                            <i data-lucide="check" style="width: 12px; height: 12px; stroke-width: 3;"></i>
                                        </div>
                                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">1. Datos de la Clínica</span>
                                    </li>
                                    <li id="step2-indicator" style="display: flex; align-items: center; gap: 12px; background: #eff6ff; padding: 8px 12px; margin: -8px -12px; border-radius: 8px; transition: all 0.3s ease;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #1e3a8a; display: flex; align-items: center; justify-content: center;">
                                            <div style="width: 8px; height: 8px; border-radius: 50%; background: #1e3a8a;"></div>
                                        </div>
                                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">2. Especialidades</span>
                                    </li>
                                    <li id="step3-indicator" style="display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1;"></div>
                                        <span style="font-size: 13px; font-weight: 600; color: #94a3b8;">3. Perfil</span>
                                    </li>
                                    <li id="step4-indicator" style="display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1;"></div>
                                        <span style="font-size: 13px; font-weight: 600; color: #94a3b8;">4. Finalizar</span>
                                    </li>
                                </ul>
                            </aside>

                            <main class="dash-panel" style="padding: 0; display: flex; flex-direction: column; min-height: 0;">
                                <form id="setupForm" action="/Clinica_Saas/dashboard/setup/save" method="POST" enctype="multipart/form-data" novalidate style="display: flex; flex-direction: column; height: auto; margin: 0;">

                                    <div style="padding: 32px; flex: none;">
                                        <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px;">
                                            <div>
                                                <h2 id="setup-main-title" style="font-size: 20px; font-weight: 700; color: #0c2143; margin: 0 0 4px 0;">Configurar Especialidades</h2>
                                                <p id="setup-main-subtitle" style="color: #64748b; font-size: 13px; margin: 0;">Personaliza CliniSaaS para tu especialidad médica.</p>
                                            </div>
                                        </div>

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
                                                    <input type="file" id="clinic_photo_input" name="foto_clinica" accept="image/png, image/jpeg" style="display:none;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="setup-regional-card">
                                            <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Preferencias Regionales</h3>
                                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px;">
                                                <div>
                                                    <label for="moneda" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Moneda Base</label>
                                                    <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                        <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;">
                                                            <i data-lucide="coins" style="width: 20px; height: 20px;"></i>
                                                        </span>
                                                        <select id="moneda" name="moneda" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;" required>
                                                            <?php foreach ($monedaOpciones as $monedaOpcion): ?>
                                                                <option value="<?= htmlspecialchars((string)$monedaOpcion['codigo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$monedaOpcion['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label for="zona_horaria" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Zona Horaria</label>
                                                    <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                        <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;">
                                                            <i data-lucide="clock" style="width: 20px; height: 20px;"></i>
                                                        </span>
                                                        <select id="zona_horaria" name="zona_horaria" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;" required>
                                                            <?php foreach ($zonaHorariaOpciones as $zonaHorariaOpcion): ?>
                                                                <option value="<?= htmlspecialchars((string)$zonaHorariaOpcion['codigo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$zonaHorariaOpcion['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="setup-section-card">
                                            <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Ubicación Sede Principal</h3>
                                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 25px;">
                                                <div>
                                                    <label for="departamento" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Departamento</label>
                                                    <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                        <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;">
                                                            <i data-lucide="map" style="width: 20px; height: 20px;"></i>
                                                        </span>
                                                        <select id="departamento" name="departamento" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;" required>
                                                            <option value="">Seleccione...</option>
                                                            <?php foreach ($departamentoOpciones as $departamentoOpcion): ?>
                                                                <option value="<?= htmlspecialchars((string)$departamentoOpcion['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$departamentoOpcion['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label for="provincia" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Provincia</label>
                                                    <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                        <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;"><i data-lucide="map-pin" style="width: 20px; height: 20px;"></i></span>
                                                        <select id="provincia" name="provincia" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;" required>
                                                            <option value="">Seleccione...</option>
                                                        </select>
                                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label for="distrito" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Distrito</label>
                                                    <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                        <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;"><i data-lucide="map-pinned" style="width: 20px; height: 20px;"></i></span>
                                                        <select id="distrito" name="distrito" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;" required>
                                                            <option value="">Seleccione...</option>
                                                        </select>
                                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="setup-section-card">
                                            <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Especialidades</h3>
                                            <h3 id="setup-profile-title" style="display: none; margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">3. Perfil</h3>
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
                                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px;">
                                                <div>
                                                    <label for="tamano_equipo" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Tamaño del Equipo</label>
                                                    <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                        <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;">
                                                            <i data-lucide="users" style="width: 20px; height: 20px;"></i>
                                                        </span>
                                                        <select id="tamano_equipo" name="tamano_equipo" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;" required>
                                                            <option value="">Seleccione...</option>
                                                            <?php foreach ($tamanoEquipoOpciones as $opcionTamano): ?>
                                                                <option value="<?= htmlspecialchars($opcionTamano['codigo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($opcionTamano['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label for="especialidad" style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Especialidad Principal</label>
                                                    <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                        <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;">
                                                            <i data-lucide="stethoscope" style="width: 20px; height: 20px;"></i>
                                                        </span>
                                                        <select id="especialidad" name="especialidad" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;" required>
                                                            <option value="">Selecciona una especialidad...</option>
                                                            <option value="odontologia">Odontología</option>
                                                            <option value="ginecologia">Ginecología y Obstetricia</option>
                                                            <option value="oftalmologia">Oftalmología</option>
                                                            <option value="medicina_general">Medicina General (Estándar)</option>
                                                        </select>
                                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div id="dynamic-odontologia" style="display: none; background: #f8fafc; padding: 25px; border-radius: 12px; margin-top: 20px; border: 1px dashed #cbd5e1;">
                                            <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Configuración Odontológica</h3>
                                            <div style="margin-bottom: 20px;">
                                                <label style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Número de sillones (Unidades Dentales)</label>
                                                <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                    <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;">
                                                        <i data-lucide="activity" style="width: 20px; height: 20px;"></i>
                                                    </span>
                                                    <input type="number" id="sillones" name="odontologia_sillones" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent;" min="1" max="20" placeholder="Ej. 3">
                                                </div>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                                <input type="checkbox" id="odontograma" name="odontologia_odontograma" value="1" checked style="width: 18px; height: 18px; cursor: pointer; accent-color: #3b82f6;">
                                                <label for="odontograma" style="margin: 0; font-weight: 500; cursor: pointer; color: #475569; font-size: 14px;">Activar módulo de Odontograma Digital</label>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <input type="checkbox" id="rx_dental" name="odontologia_rx" value="1" style="width: 18px; height: 18px; cursor: pointer; accent-color: #3b82f6;">
                                                <label for="rx_dental" style="margin: 0; font-weight: 500; cursor: pointer; color: #475569; font-size: 14px;">Cuento con equipo de Rayos X Panorámicos</label>
                                            </div>
                                        </div>

                                        <div id="dynamic-ginecologia" style="display: none; background: #f8fafc; padding: 25px; border-radius: 12px; margin-top: 20px; border: 1px dashed #cbd5e1;">
                                            <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Configuración Ginecológica</h3>
                                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                                <input type="checkbox" id="embarazo" name="ginecologia_embarazo" value="1" checked style="width: 18px; height: 18px; cursor: pointer; accent-color: #3b82f6;">
                                                <label for="embarazo" style="margin: 0; font-weight: 500; cursor: pointer; color: #475569; font-size: 14px;">Activar control de gestación (Semanas, FPP)</label>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                                <input type="checkbox" id="ecografia" name="ginecologia_ecografia" value="1" style="width: 18px; height: 18px; cursor: pointer; accent-color: #3b82f6;">
                                                <label for="ecografia" style="margin: 0; font-weight: 500; cursor: pointer; color: #475569; font-size: 14px;">Módulo de captura de Ecografías 3D/4D</label>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <input type="checkbox" id="papanicolau" name="ginecologia_papanicolau" value="1" checked style="width: 18px; height: 18px; cursor: pointer; accent-color: #3b82f6;">
                                                <label for="papanicolau" style="margin: 0; font-weight: 500; cursor: pointer; color: #475569; font-size: 14px;">Registro de Papanicolau (PAP)</label>
                                            </div>
                                        </div>

                                        <div id="dynamic-oftalmologia" style="display: none; background: #f8fafc; padding: 25px; border-radius: 12px; margin-top: 20px; border: 1px dashed #cbd5e1;">
                                            <h3 style="margin: 0 0 15px; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Configuración Oftalmológica</h3>
                                            <div style="margin-bottom: 20px;">
                                                <label style="display: block; font-size: 14px; font-weight: 600; color: #0c2143; margin-bottom: 7px;">Optotipos preferidos</label>
                                                <div style="display: flex; align-items: center; border: 2px solid #d7e0eb; border-radius: 9px; height: 45px; padding: 0 15px; background: #fff; transition: all 0.2s;" onfocusin="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 4px rgba(59, 130, 246, 0.1)';" onfocusout="this.style.borderColor='#d7e0eb'; this.style.boxShadow='none';">
                                                    <span style="color: #647892; width: 28px; display: flex; align-items: center; justify-content: flex-start;">
                                                        <i data-lucide="eye" style="width: 20px; height: 20px;"></i>
                                                    </span>
                                                    <select id="oftalmologia_optotipo" name="oftalmologia_optotipo" style="border: 0; outline: 0; font-family: inherit; font-size: 14px; color: #243b5e; width: 100%; background: transparent; cursor: pointer; appearance: none;">
                                                        <option value="snellen">Cartilla de Snellen</option>
                                                        <option value="logmar">LogMAR</option>
                                                    </select>
                                                    <i data-lucide="chevron-down" style="width: 18px; height: 18px; color: #647892; pointer-events: none;"></i>
                                                </div>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <input type="checkbox" id="refraccion" name="oftalmologia_refraccion" value="1" checked style="width: 18px; height: 18px; cursor: pointer; accent-color: #3b82f6;">
                                                <label for="refraccion" style="margin: 0; font-weight: 500; cursor: pointer; color: #475569; font-size: 14px;">Activar recetas de refracción integradas</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="setup-form-footer" style="padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; background: #fdfdfd; border-radius: 0 0 13px 13px;">
                                        <button type="button" disabled class="btn-back btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2 opacity-50 cursor-not-allowed">
                                            <i data-lucide="arrow-left" class="w-[18px] h-[18px]"></i> Atrás
                                        </button>
                                        <div style="display: flex; gap: 16px; align-items: center;">
                                            <button type="submit" class="btn-submit bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                                                Continuar <span>→</span>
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
                <?php endif; // Fin if activeView === perfil 
                ?>
                <footer class="dash-footer"><span>Copyright © <?= date('Y') ?></span><span>Desarrollado por <a href="https://wcoscol.com/" target="_blank" rel="noopener noreferrer">wcoscol</a></span></footer>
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

    <div id="logout-progress-overlay" class="login-loader" style="display: none; background: rgba(31, 41, 55, .50); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);">
        <div id="logout-progress-card" class="loader-card">
            <div class="loader-icon-container">
                <svg class="spinner-svg" viewBox="0 0 100 100">
                    <circle class="spinner-outer-ring" cx="50" cy="50" r="49" fill="none"></circle>
                    <circle cx="50" cy="50" r="46" fill="none" stroke="rgba(255, 255, 255, 0.15)" stroke-width="4"></circle>
                    <circle id="logout-spinner-path" cx="50" cy="50" r="46" fill="none" stroke="#3b82f6" stroke-width="4" stroke-dasharray="0 289" stroke-linecap="round" class="spinner-path"></circle>

                </svg>
                <div class="shield-icon">
                    <i data-lucide="log-out" class="lucide-log-out" style="width: 32px; height: 32px; margin-top: 6px;"></i>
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
    <script src="/Clinica_Saas/public/assets/js/page-loader.js"></script>
    <script src="/Clinica_Saas/public/assets/js/dashboard.js?v=<?= time() ?>"></script>

    <?php if ($needsSetup): ?>
        <script src="/Clinica_Saas/public/assets/js/setup.js?v=<?= time() ?>"></script>
    <?php endif; ?>

    <div id="validation-modal" class="validation-modal" role="dialog" aria-modal="true" aria-labelledby="validation-modal-title" aria-describedby="validation-modal-message">
        <div class="validation-modal__dialog">
            <div class="validation-modal__body">
                <div class="validation-modal__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" />
                        <path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" />
                    </svg>
                </div>
                <div class="validation-modal__content">
                    <h2 id="validation-modal-title">Validación</h2>
                    <p id="validation-modal-message"></p>
                </div>
            </div>
            <div class="validation-modal__footer">
                <button type="button" id="validation-modal-close">✓&nbsp; Entendido</button>
            </div>
        </div>
    </div>

    <div id="historia-loading-overlay" class="fixed inset-0 hidden flex-col items-center justify-center transition-all duration-300" style="position: fixed; inset: 0; z-index: 99999; width: 100vw; height: 100vh; background: rgba(31, 41, 55, .50);">
        <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-2xl border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
            <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
            <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors" id="historia-loading-text">Buscando en reniec...</span>
        </div>
    </div>
    <script>
        $(function() {
            $('.branch-select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
        });
    </script>
</body>

</html>