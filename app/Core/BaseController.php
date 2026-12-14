<?php

declare(strict_types=1);
require_once __DIR__.'/../Services/CajaAdministracionService.php';

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/AccessResponse.php';

class BaseController
{
    protected function renderDashboard(array $data = []): void
    {
        if (AccessResponse::isNavigationProbe($_SERVER) && http_response_code() < 400) {
            header('Cache-Control: private, no-store');
            http_response_code(204);
            exit;
        }
        extract($data);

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
        $isTenant = ($userRole === 'TENANT');
        $isConfigured = !empty($_SESSION['clinica_configurada']);
        $needsSetup = (!$isSuperAdmin && !$isConfigured);

        $userPermissions = [];
        if (!$isSuperAdmin && !$isTenant && !empty($_SESSION['usuario_id'])) {
            try {
                $stmtPerms = Database::connection()->prepare("
                    SELECT p.codigo 
                    FROM usuarios u
                    JOIN usuario_rol ur ON u.id_usuario = ur.usuario_id
                    JOIN rol_permiso rp ON ur.rol_id = rp.rol_id
                    JOIN permisos p ON rp.permiso_id = p.id_permiso
                    WHERE u.id_usuario = ? AND p.estado = 1
                ");
                $stmtPerms->execute([(int)$_SESSION['usuario_id']]);
                $userPermissions = $stmtPerms->fetchAll(PDO::FETCH_COLUMN);
            } catch (Throwable $e) {
                error_log("Error fetching permissions: " . $e->getMessage());
            }
        }

        if (!$isSuperAdmin && !empty($_SESSION['clinica_id'])) {
            try {
                $stmtBranches = Database::connection()->prepare('SELECT s.id_sede, s.nombre, s.telefono, s.correo, s.estado, COALESCE(NULLIF(s.direccion, \'\'), c.direccion) AS direccion_base, s.principal, c.logo_path, s.foto_sede AS foto_clinica, (SELECT COUNT(*) FROM consultorios co WHERE co.sede_id = s.id_sede) AS consultorios, (SELECT COUNT(*) FROM usuarios u WHERE u.sede_id = s.id_sede AND u.deleted_at IS NULL) AS usuarios, (SELECT COUNT(*) FROM citas ci WHERE ci.sede_id = s.id_sede AND ci.fecha_cita = CURRENT_DATE() AND ci.estado != \'CANCELADA\') AS citas_hoy, dep.nombre AS dep_nombre, prov.nombre AS prov_nombre, dist.nombre AS dist_nombre FROM sedes s INNER JOIN clinicas c ON c.id_clinica = s.clinica_id LEFT JOIN departamentos dep ON s.departamento_id = dep.id LEFT JOIN provincias prov ON s.provincia_id = prov.id LEFT JOIN distritos dist ON s.distrito_id = dist.id WHERE s.clinica_id = ? AND s.deleted_at IS NULL AND s.estado = 1 ORDER BY s.principal DESC, s.nombre ASC');
                $stmtBranches->execute([(int)$_SESSION['clinica_id']]);
                $clinicBranches = $stmtBranches->fetchAll(PDO::FETCH_ASSOC);
                $clinicBranches = array_values(array_filter($clinicBranches, static fn(array $branch): bool => CajaAdministracionService::hasSede(Database::connection(), (int)($_SESSION['clinica_id'] ?? 0), (int)$branch['id_sede'], (int)($_SESSION['usuario_id'] ?? 0))));
            } catch (Throwable $e) {
                error_log("Error cargando sedes complejas (fallback activado): " . $e->getMessage());
                $stmtBranches = Database::connection()->prepare('SELECT s.id_sede, s.nombre, s.telefono, s.correo, s.estado, COALESCE(NULLIF(s.direccion, \'\'), c.direccion) AS direccion_base, s.principal, c.logo_path, s.foto_sede AS foto_clinica, 0 AS consultorios, 0 AS usuarios, 0 AS citas_hoy, dep.nombre AS dep_nombre, prov.nombre AS prov_nombre, dist.nombre AS dist_nombre FROM sedes s INNER JOIN clinicas c ON c.id_clinica = s.clinica_id LEFT JOIN departamentos dep ON s.departamento_id = dep.id LEFT JOIN provincias prov ON s.provincia_id = prov.id LEFT JOIN distritos dist ON s.distrito_id = dist.id WHERE s.clinica_id = ? AND s.deleted_at IS NULL AND s.estado = 1 ORDER BY s.principal DESC, s.nombre ASC');
                $stmtBranches->execute([(int)$_SESSION['clinica_id']]);
                $clinicBranches = $stmtBranches->fetchAll(PDO::FETCH_ASSOC);
                $clinicBranches = array_values(array_filter($clinicBranches, static fn(array $branch): bool => CajaAdministracionService::hasSede(Database::connection(), (int)($_SESSION['clinica_id'] ?? 0), (int)$branch['id_sede'], (int)($_SESSION['usuario_id'] ?? 0))));
            }

            foreach ($clinicBranches as &$branch) {
                $prov = $branch['prov_nombre'] ?? '';
                $dist = $branch['dist_nombre'] ?? '';
                $loc = implode(' - ', array_filter([$prov, $dist]));

                $dir = trim((string)($branch['direccion_base'] ?? ''));
                $branch['direccion'] = $loc ? ($dir ? "$dir, $loc" : $loc) : ($dir ?: 'Sin ubicación');
            }
            unset($branch);
        }

        $zonaHorariaOpciones = [
            ['codigo' => 'America/Lima', 'nombre' => '(GMT-05:00) Lima'],
            ['codigo' => 'America/Bogota', 'nombre' => '(GMT-05:00) Bogotá'],
            ['codigo' => 'America/Santiago', 'nombre' => '(GMT-04:00) Santiago'],
            ['codigo' => 'America/Buenos_Aires', 'nombre' => '(GMT-03:00) Buenos Aires'],
        ];
        $monedaOpciones = [
            ['codigo' => 'PEN', 'nombre' => 'Soles (S/)'],
            ['codigo' => 'USD', 'nombre' => 'Dólares ($)'],
            ['codigo' => 'EUR', 'nombre' => 'Euros (€)'],
        ];
        $tamanoEquipoOpciones = [
            ['codigo' => '1', 'nombre' => 'Solo yo'],
            ['codigo' => '2-5', 'nombre' => 'De 2 a 5 profesionales'],
            ['codigo' => '6-20', 'nombre' => 'De 6 a 20 profesionales'],
            ['codigo' => '21+', 'nombre' => 'Más de 20 profesionales'],
        ];
        $departamentoOpciones = [];

        if ($needsSetup) {
            try {
                $zonaDb = Database::connection()->query("SELECT codigo, nombre FROM zona_horaria WHERE activo = 1 ORDER BY id_zona_horaria ASC")->fetchAll();
                if ($zonaDb) $zonaHorariaOpciones = $zonaDb;

                $monedaDb = Database::connection()->query("SELECT codigo, nombre FROM moneda_base WHERE activo = 1 ORDER BY id_moneda ASC")->fetchAll();
                if ($monedaDb) $monedaOpciones = $monedaDb;

                $departamentoOpciones = Database::connection()->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC")->fetchAll();
            } catch (Throwable $e) {
                error_log("Error cargando catálogos de base de datos para Setup: " . $e->getMessage());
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

        require __DIR__ . '/../Views/dashboard/index.php';
    }
}
