<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Services/CupoCitaService.php';

final class CitasController extends BaseController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login');
        }
    }

    public function interconsultasCita(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: private, no-store');
        $db = Database::connection();
        $clinic = (int) ($_SESSION['clinica_id'] ?? 0);
        $branch = (int) ($_SESSION['sede_id'] ?? 0);
        $user = (int) ($_SESSION['usuario_id'] ?? 0);
        $uuid = trim((string) ($_GET['uuid'] ?? ''));
        try {
            $permission = $db->prepare("SELECT 1 FROM usuarios u
                JOIN sedes s ON s.id_sede=? AND s.clinica_id=u.clinica_id AND s.estado=1 AND s.deleted_at IS NULL
                JOIN usuario_rol ur ON ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id
                JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1
                WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL
                AND (r.codigo='ADMIN_CLINICA' OR u.sede_id=s.id_sede OR EXISTS (
                    SELECT 1 FROM usuario_sedes us WHERE us.usuario_id=u.id_usuario AND us.clinica_id=u.clinica_id AND us.sede_id=s.id_sede AND us.estado=1
                ))
                AND (r.codigo IN ('ADMIN_CLINICA','RECEPCIONISTA') OR EXISTS (
                    SELECT 1 FROM rol_permiso rp JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1
                    WHERE rp.rol_id=r.id_rol AND p.codigo='VER_AGENDA_Y_CITAS'
                )) LIMIT 1");
            $permission->execute([$branch, $user, $clinic]);
            if (!$permission->fetchColumn()) {
                http_response_code(403);
                echo json_encode(['success'=>false]); return;
            }
            $q = $db->prepare("SELECT c.paciente_id, c.codigo_cita, CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) AS paciente, p.historia_clinica, p.numero_documento, p.fecha_nacimiento, p.sexo, p.foto FROM citas c JOIN pacientes p ON p.id_paciente=c.paciente_id AND p.clinica_id=c.clinica_id WHERE c.uuid=? AND c.clinica_id=? AND c.sede_id=? AND c.estado <> 'CANCELADA' LIMIT 1");
            $q->execute([$uuid,$clinic,$branch]);
            $patient = $q->fetch(PDO::FETCH_ASSOC);
            if (!$patient) { http_response_code(404); echo json_encode(['success'=>false]); return; }
            $q = $db->prepare("SELECT a.numero_atencion AS cuenta, i.fecha_solicitud AS fecha, esp.nombre AS destino, pr.nombre AS prioridad, CASE WHEN i.estado='RESPONDIDA' THEN 'Atendida' WHEN i.estado='CANCELADA' THEN 'Anulada' WHEN i.medico_responde_id IS NOT NULL THEN 'En Atención' ELSE 'Pendiente' END AS estado FROM interconsultas i JOIN atenciones a ON a.id_atencion=i.atencion_id AND a.clinica_id=i.clinica_id JOIN especialidades esp ON esp.id_especialidad=i.especialidad_solicitada_id AND esp.clinica_id=i.clinica_id LEFT JOIN prioridades_atencion pr ON pr.id_prioridad=i.prioridad_id WHERE a.clinica_id=? AND a.sede_id=? AND a.paciente_id=? AND a.tipo_atencion='CONSULTA_EXTERNA' ORDER BY i.fecha_solicitud DESC,i.id_interconsulta DESC");
            $q->execute([$clinic,$branch,$patient['paciente_id']]);
            $rows=$q->fetchAll(PDO::FETCH_ASSOC);
            $patient['fecha_nacimiento'] = !empty($patient['fecha_nacimiento']) ? date('d/m/Y', strtotime($patient['fecha_nacimiento'])) : '—';
            $patient['sexo'] = ['M'=>'Masculino','F'=>'Femenino','OTRO'=>'Otro'][$patient['sexo'] ?? ''] ?? '—';
            foreach($rows as &$row) $row['fecha']=date('d/m/Y H:i:s',strtotime($row['fecha']));
            unset($row,$patient['paciente_id']);
            echo json_encode(['success'=>true,'patient'=>$patient,'rows'=>$rows], JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $e) {
            error_log('Consulta interconsultas cita: '.$e->getMessage());
            http_response_code(500); echo json_encode(['success'=>false]);
        }
    }

    public function citas(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        // Consulta de estados sin modificar filtros, sesión de calendario ni citas.
        if (isset($_GET['estados_citas'])) {
            header('Content-Type: application/json; charset=UTF-8');
            header('Cache-Control: private, no-store');
            $uuids = array_values(array_unique(array_filter(explode(',', (string)$_GET['estados_citas']), static fn($v) => preg_match('/^[0-9a-f-]{36}$/iD', $v))));
            if (count($uuids)>100 || $clinicaId<=0 || $sedeId<=0) { http_response_code(400); echo json_encode(['estados'=>[], 'ahora'=>time()]); return; }
            require_once __DIR__ . '/../Services/CitaEstadoService.php';
            $service=new CitaEstadoService($db);
            $estados=[]; $cacheEstados=[];
            if ($uuids) {
                $q=$db->prepare('SELECT id_cita,uuid FROM citas WHERE clinica_id=? AND sede_id=? AND uuid IN ('.implode(',',array_fill(0,count($uuids),'?')).')');
                $q->execute(array_merge([$clinicaId,$sedeId],$uuids));
                foreach($q->fetchAll(PDO::FETCH_ASSOC) as $c) {
                    $estados[$c['uuid']]=$service->evaluar($c,$clinicaId,$sedeId);
                    $cacheEstados[(int)$c['id_cita']]=$estados[$c['uuid']];
                }
            }
            $respuesta=['estados'=>$estados,'ahora'=>time()];
            if (isset($_GET['resumen_fecha'])) {
                $respuesta['resumen']=$service->resumenAgenda($clinicaId,$sedeId,(string)$_GET['resumen_fecha'],(int)($_GET['resumen_profesional'] ?? 0),(int)($_GET['resumen_consultorio'] ?? 0),($_GET['resumen_activo'] ?? '')==='1',$cacheEstados);
            }
            echo json_encode($respuesta); return;
        }
        if (isset($_GET['fecha']) || isset($_GET['vista'])) {
            $_SESSION['citas_calendar_vista'] = 'mes';
            $fechaSolicitada = trim((string) ($_GET['fecha'] ?? ''));
            $fechaCalendario = DateTimeImmutable::createFromFormat('!Y-m-d', $fechaSolicitada, CupoCitaService::zona($db, $clinicaId));
            if ($fechaCalendario && $fechaCalendario->format('Y-m-d') === $fechaSolicitada) {
                $_SESSION['citas_calendar_fecha'] = $fechaCalendario->format('Y-m-d');
            }

            header('Location: /Clinica_Saas/citas', true, 303);
            exit;
        }

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 5;
        $offset = ($page - 1) * $limit;
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $isFromCalendarNav = (strpos($referer, '/Clinica_Saas/citas') !== false);
        if (!$isFromCalendarNav) {
            unset($_SESSION['citas_calendar_profesional_id']);
            unset($_SESSION['citas_calendar_filter_source']);
            unset($_SESSION['citas_calendar_fecha']);
            unset($_SESSION['citas_calendar_vista']);
            unset($_SESSION['citas_calendar_consultorio_id']);
        }

        $hoy = new DateTimeImmutable('today', CupoCitaService::zona($db, $clinicaId));
        $calendarView = 'mes';
        $fechaSeleccionada = $hoy;
        $fechaParam = trim((string) ($_SESSION['citas_calendar_fecha'] ?? ''));
        if ($fechaParam !== '') {
            $fechaSolicitada = DateTimeImmutable::createFromFormat('!Y-m-d', $fechaParam, CupoCitaService::zona($db, $clinicaId));
            if ($fechaSolicitada && $fechaSolicitada->format('Y-m-d') === $fechaParam) {
                $fechaSeleccionada = $fechaSolicitada;
            }
        }

        $_SESSION['citas_calendar_vista'] = $calendarView;
        $_SESSION['citas_calendar_fecha'] = $fechaSeleccionada->format('Y-m-d');
        $diaSemana = (int) $fechaSeleccionada->format('N');
        $weekStart = $fechaSeleccionada->modify('-' . ($diaSemana - 1) . ' days');
        $weekEnd = $weekStart->modify('+6 days');
        if ($calendarView === 'dia') {
            $calendarStart = $fechaSeleccionada;
            $calendarEnd = $fechaSeleccionada;
        } elseif ($calendarView === 'mes') {
            $calendarStart = $fechaSeleccionada->modify('first day of this month');
            $calendarEnd = $fechaSeleccionada->modify('last day of this month');
        } else {
            $calendarStart = $weekStart;
            $calendarEnd = $weekEnd;
        }
        $stmtProf = $db->prepare("
            SELECT ps.id_profesional,
                   emp.nombres AS prof_nombres, emp.apellido_paterno AS prof_ap_paterno, emp.apellido_materno AS prof_ap_materno,
                   MAX(esp.nombre) AS prof_especialidad,
                   MAX(pm.hora_inicio) AS pm_hora_inicio,
                   MAX(pm.hora_fin) AS pm_hora_fin,
                   GROUP_CONCAT(DISTINCT CONCAT(
                       COALESCE(NULLIF(TRIM(t.descripcion), ''), CASE WHEN HOUR(pm.hora_inicio) < 13 THEN 'Mañana' ELSE 'Tarde' END),
                       ' (', LEFT(pm.hora_inicio, 5), ' - ', LEFT(pm.hora_fin, 5), ')'
                   ) ORDER BY pm.hora_inicio, pm.hora_fin SEPARATOR '|') AS prof_turnos,
                   MAX(co.codigo) AS consultorio_codigo,
                   MAX(co.nombre) AS consultorio_nombre,
                   GROUP_CONCAT(pm.consultorio_id) AS consultorio_ids,
                   SUM(COALESCE(pm.cantidad_cupos, 0) + COALESCE(pm.cupos_adicionales, 0)) AS total_cupos,
                   SUM((SELECT COUNT(*) FROM citas c WHERE c.programacion_id = pm.id_programacion AND c.fecha_cita = pm.fecha AND UPPER(c.estado) NOT IN ('CANCELADA', 'CANCELADO'))) AS total_citas
            FROM programacion_medica pm
            INNER JOIN profesionales_salud ps ON pm.profesional_id = ps.id_profesional
            INNER JOIN empleados emp ON ps.empleado_id = emp.id_empleado
            LEFT JOIN especialidades esp ON pm.especialidad_id = esp.id_especialidad
            LEFT JOIN consultorios co ON pm.consultorio_id = co.id_consultorio
            LEFT JOIN turnos t ON pm.turno_id = t.id_turno
            WHERE pm.clinica_id = :cid AND pm.sede_id = :sid
              AND pm.fecha BETWEEN :ws AND :we
              AND pm.estado_id = 1
            GROUP BY ps.id_profesional, emp.nombres, emp.apellido_paterno, emp.apellido_materno
            ORDER BY total_citas DESC
        ");
        $stmtProf->execute([
            ':cid' => $clinicaId,
            ':sid' => $sedeId,
            ':ws'  => $fechaSeleccionada->format('Y-m-d'),
            ':we'  => $fechaSeleccionada->format('Y-m-d'),
        ]);
        $profesionalesDia = $stmtProf->fetchAll(PDO::FETCH_ASSOC);
        $selectedProfesionalId = $_SESSION['citas_calendar_profesional_id'] ?? null;
        $selectedConsultorioId = $_SESSION['citas_calendar_consultorio_id'] ?? null;
        if ($selectedConsultorioId && !$selectedProfesionalId) {
            foreach ($profesionalesDia as $p) {
                $consultorioIds = array_map('trim', explode(',', (string)($p['consultorio_ids'] ?? '')));
                if (in_array((string)$selectedConsultorioId, $consultorioIds, true)) {
                    $selectedProfesionalId = $p['id_profesional'];
                    $_SESSION['citas_calendar_profesional_id'] = $selectedProfesionalId;
                    $_SESSION['citas_calendar_filter_source'] = 'consultorio_auto';
                    break;
                }
            }
        }
        $hasActiveFilter = (!empty($selectedProfesionalId) || !empty($selectedConsultorioId) || !empty($search) || !empty($_SESSION['citas_calendar_especialidad_id']));
        $whereSql = "c.clinica_id = :clinica_id AND c.sede_id = :sede_id AND c.fecha_cita = :fecha_cita";
        if (!$hasActiveFilter) {
            // Keep the existing active-list behavior; show cancellation history even without a filter.
            $whereSql .= " AND UPPER(c.estado) IN ('CANCELADA', 'CANCELADO')";
        }
        $params = [
            ':clinica_id' => $clinicaId,
            ':sede_id' => $sedeId,
            ':fecha_cita' => $fechaSeleccionada->format('Y-m-d'),
        ];

        if ($selectedProfesionalId) {
            $whereSql .= ' AND pm.profesional_id = :profesional_id';
            $params[':profesional_id'] = (int) $selectedProfesionalId;
        }

        if ($selectedConsultorioId) {
            $whereSql .= ' AND pm.consultorio_id = :consultorio_id';
            $params[':consultorio_id'] = (int) $selectedConsultorioId;
        }

        if ($search !== '') {
            $whereSql .= " AND (p.nombres LIKE :search1 OR p.apellido_paterno LIKE :search2 OR p.apellido_materno LIKE :search3 OR p.numero_documento LIKE :search4)";
            $searchPattern = '%' . $search . '%';
            $params[':search1'] = $searchPattern;
            $params[':search2'] = $searchPattern;
            $params[':search3'] = $searchPattern;
            $params[':search4'] = $searchPattern;
        }

        $stmtCount = $db->prepare("
            SELECT COUNT(*)
            FROM citas c
            LEFT JOIN pacientes p ON c.paciente_id = p.id_paciente
            LEFT JOIN programacion_medica pm ON c.programacion_id = pm.id_programacion
            WHERE $whereSql
        ");
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $totalRegistros = (int) $stmtCount->fetchColumn();
        $totalPaginas = max(1, ceil($totalRegistros / $limit));
        $stmt = $db->prepare("
            SELECT c.*, p.nombres, p.apellido_paterno, p.apellido_materno, p.numero_documento, p.tipo_documento,
                   cl.nombre_comercial AS clinica_nombre, s.nombre AS sede_nombre,
                   sv.nombre AS servicio_nombre, esp.nombre AS especialidad_nombre,
                   (SELECT ps.numero_afiliacion
                    FROM paciente_seguro ps
                    WHERE ps.paciente_id = c.paciente_id
                      AND ps.clinica_id = c.clinica_id
                      AND ps.financiador_id = c.financiador_id
                      AND ps.activo = 1
                    ORDER BY ps.id_paciente_seguro DESC LIMIT 1) AS numero_afiliacion,
                   (SELECT ps.plan
                    FROM paciente_seguro ps
                    WHERE ps.paciente_id = c.paciente_id
                      AND ps.clinica_id = c.clinica_id
                      AND ps.financiador_id = c.financiador_id
                      AND ps.activo = 1
                    ORDER BY ps.id_paciente_seguro DESC LIMIT 1) AS seguro_plan,
                   f.nombre AS financiador_nombre
            FROM citas c
            LEFT JOIN pacientes p ON c.paciente_id = p.id_paciente
            LEFT JOIN clinicas cl ON c.clinica_id = cl.id_clinica
            LEFT JOIN sedes s ON c.sede_id = s.id_sede
            LEFT JOIN programacion_medica pm ON c.programacion_id = pm.id_programacion
            LEFT JOIN servicios sv ON pm.servicio_id = sv.id_servicio
            LEFT JOIN especialidades esp ON pm.especialidad_id = esp.id_especialidad
            LEFT JOIN financiadores f ON c.financiador_id = f.id_financiador
            WHERE $whereSql
            ORDER BY c.hora_cita ASC, c.id_cita DESC
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);


        $whereCitas = "c.clinica_id = :cid AND c.sede_id = :sid AND c.fecha_cita BETWEEN :ws AND :we AND UPPER(c.estado) NOT IN ('CANCELADA', 'CANCELADO')";
        $whereProg = "pm.clinica_id = :cid AND pm.sede_id = :sid AND pm.fecha BETWEEN :ws AND :we AND pm.estado_id = 1";
        $paramsProg = [
            ':cid' => $clinicaId,
            ':sid' => $sedeId,
            ':ws'  => $calendarStart->format('Y-m-d'),
            ':we'  => $calendarEnd->format('Y-m-d')
        ];

        if ($selectedProfesionalId) {
            $whereCitas .= " AND pm.profesional_id = :pid";
            $whereProg .= " AND pm.profesional_id = :pid";
            $paramsProg[':pid'] = $selectedProfesionalId;
        }

        if ($selectedConsultorioId) {
            $whereCitas .= " AND pm.consultorio_id = :conid";
            $whereProg .= " AND pm.consultorio_id = :conid";
            $paramsProg[':conid'] = $selectedConsultorioId;
        }

        $stmtCal = $db->prepare("
            SELECT c.id_cita, c.uuid, c.codigo_cita, c.numero_cuenta, c.fecha_cita, c.hora_cita, c.estado, c.origen, c.es_adicional,
                   p.nombres AS pac_nombres, p.apellido_paterno AS pac_ap_paterno, p.apellido_materno AS pac_ap_materno,
                   p.historia_clinica AS numero_historia,
                   pm.profesional_id, pm.duracion_cita, pm.hora_inicio AS pm_hora_inicio, pm.hora_fin AS pm_hora_fin,
                   sv.nombre AS servicio_nombre_cal,
                   esp.nombre AS especialidad_nombre,
                   co.codigo AS consultorio_codigo, co.nombre AS consultorio_nombre,
                   emp.nombres AS med_nombres, emp.apellido_paterno AS med_ap_paterno, emp.apellido_materno AS med_ap_materno,
                   f.nombre AS financiador_nombre,
                   c.programacion_id,
                   u.nombres AS usuario_nombres, u.apellidos AS usuario_apellidos
            FROM citas c
            LEFT JOIN pacientes p ON c.paciente_id = p.id_paciente
            LEFT JOIN financiadores f ON c.financiador_id = f.id_financiador
            LEFT JOIN programacion_medica pm ON c.programacion_id = pm.id_programacion
            LEFT JOIN servicios sv ON pm.servicio_id = sv.id_servicio
            LEFT JOIN especialidades esp ON pm.especialidad_id = esp.id_especialidad
            LEFT JOIN consultorios co ON pm.consultorio_id = co.id_consultorio
            LEFT JOIN profesionales_salud ps ON pm.profesional_id = ps.id_profesional
            LEFT JOIN empleados emp ON ps.empleado_id = emp.id_empleado
            LEFT JOIN usuarios u ON c.usuario_id = u.id_usuario
            WHERE $whereCitas
            ORDER BY c.fecha_cita, c.hora_cita
        ");
        $stmtCal->execute($paramsProg);
        $citasExistentes = $stmtCal->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../Services/CitaEstadoService.php';
        $estadoService = new CitaEstadoService($db);
        $estadosVisibles = [];
        foreach ($citasExistentes as &$citaCalendario) {
            $idEstado = (int)$citaCalendario['id_cita'];
            $estadosVisibles[$idEstado] = $estadoService->evaluar($citaCalendario,$clinicaId,$sedeId);
            $citaCalendario['estado'] = $estadosVisibles[$idEstado]['estado_visible'];
        }
        unset($citaCalendario);
        foreach ($citas as &$citaListado) {
            $idEstado = (int)$citaListado['id_cita'];
            $e = $estadosVisibles[$idEstado] ?? $estadoService->evaluar($citaListado,$clinicaId,$sedeId);
            $citaListado['estado'] = $e['estado_visible'];
        }
        unset($citaListado);
        $stmtProg = $db->prepare("
            SELECT pm.id_programacion, pm.fecha, pm.hora_inicio, pm.hora_fin, pm.duracion_cita, pm.cantidad_cupos, pm.cupos_adicionales,
                   esp.nombre AS especialidad_nombre, co.nombre AS consultorio_nombre, t.descripcion AS turno_descripcion,
                   pm.profesional_id
            FROM programacion_medica pm
            LEFT JOIN especialidades esp ON pm.especialidad_id = esp.id_especialidad
            LEFT JOIN consultorios co ON pm.consultorio_id = co.id_consultorio
            LEFT JOIN turnos t ON pm.turno_id = t.id_turno
            WHERE $whereProg
        ");
        $stmtProg->execute($paramsProg);
        $programaciones = $stmtProg->fetchAll(PDO::FETCH_ASSOC);
        $slotsCalendario = [];
        foreach ($programaciones as $prog) {
            $fechaProg = $prog['fecha'];
            $zonaCupos = CupoCitaService::zona($db,$clinicaId);
            $duracion = (int)$prog['duracion_cita'];
            if ($duracion <= 0) $duracion = 30;
            $intervalos = CupoCitaService::intervalos($prog,$zonaCupos);
            foreach ($intervalos as $horaStr => $finCupo) {
                $citaOcupada = null;
                foreach ($citasExistentes as $c) {
                    if ($c['programacion_id'] == $prog['id_programacion'] && $c['fecha_cita'] === $fechaProg && $c['hora_cita'] === $horaStr && empty($c['es_adicional'])) {
                        $citaOcupada = $c;
                        break;
                    }
                }

                $slotsCalendario[] = [
                    'is_slot' => true,
                    'id_programacion' => $prog['id_programacion'],
                    'estado_slot' => $citaOcupada ? 'ocupado' : ($finCupo <= time() ? 'vencido' : 'disponible'),
                    'fin_cupo_epoch' => $finCupo,
                    'cupos_adicionales' => (int)$prog['cupos_adicionales'],
                    'fecha_cita' => $fechaProg,
                    'hora_cita' => $horaStr,
                    'duracion_cita' => $duracion,
                    'profesional_id' => $prog['profesional_id'],
                    'uuid' => $citaOcupada['uuid'] ?? '',
                    'codigo_cita' => $citaOcupada['codigo_cita'] ?? '',
                    'numero_cuenta' => $citaOcupada['numero_cuenta'] ?? null,
                    'pac_nombres' => $citaOcupada['pac_nombres'] ?? '',
                    'pac_ap_paterno' => $citaOcupada['pac_ap_paterno'] ?? '',
                    'pac_ap_materno' => $citaOcupada['pac_ap_materno'] ?? '',
                    'numero_historia' => $citaOcupada['numero_historia'] ?? '',
                    'usuario_registro' => trim(($citaOcupada['usuario_nombres'] ?? '') . ' ' . ($citaOcupada['usuario_apellidos'] ?? '')),
                    'estado_cita' => $citaOcupada['estado'] ?? '',
                    'financiador_nombre' => $citaOcupada['financiador_nombre'] ?? '',
                    'servicio_nombre_cal' => $citaOcupada['servicio_nombre_cal'] ?? $prog['especialidad_nombre'],
                    'especialidad_nombre' => $prog['especialidad_nombre'],
                    'consultorio_nombre' => $prog['consultorio_nombre'] ?? '',
                    'med_nombres' => $citaOcupada['med_nombres'] ?? '',
                    'med_ap_paterno' => $citaOcupada['med_ap_paterno'] ?? '',
                    'med_ap_materno' => $citaOcupada['med_ap_materno'] ?? '',
                    'turno_descripcion' => $prog['turno_descripcion'] ?? '',
                    'es_adicional' => $citaOcupada['es_adicional'] ?? 0,
                ];
            }
            foreach ($citasExistentes as $c) {
                if ($c['programacion_id'] == $prog['id_programacion'] && $c['fecha_cita'] === $fechaProg && (!empty($c['es_adicional']) || !isset($intervalos[$c['hora_cita']]))) {
                    $slotsCalendario[] = [
                        'is_slot' => true,
                        'id_programacion' => $prog['id_programacion'],
                        'estado_slot' => 'ocupado',
                        'fecha_cita' => $c['fecha_cita'],
                        'hora_cita' => $c['hora_cita'],
                        'duracion_cita' => $prog['duracion_cita'] > 0 ? (int)$prog['duracion_cita'] : 30,
                        'profesional_id' => $prog['profesional_id'],
                        'uuid' => $c['uuid'] ?? '',
                        'codigo_cita' => $c['codigo_cita'] ?? '',
                        'numero_cuenta' => $c['numero_cuenta'] ?? null,
                        'pac_nombres' => $c['pac_nombres'] ?? '',
                        'pac_ap_paterno' => $c['pac_ap_paterno'] ?? '',
                        'pac_ap_materno' => $c['pac_ap_materno'] ?? '',
                        'numero_historia' => $c['numero_historia'] ?? '',
                        'usuario_registro' => trim(($c['usuario_nombres'] ?? '') . ' ' . ($c['usuario_apellidos'] ?? '')),
                        'estado_cita' => $c['estado'] ?? '',
                        'financiador_nombre' => $c['financiador_nombre'] ?? '',
                        'servicio_nombre_cal' => $c['servicio_nombre_cal'] ?? $prog['especialidad_nombre'],
                        'especialidad_nombre' => $prog['especialidad_nombre'],
                        'consultorio_nombre' => $prog['consultorio_nombre'] ?? '',
                        'med_nombres' => $c['med_nombres'] ?? '',
                        'med_ap_paterno' => $c['med_ap_paterno'] ?? '',
                        'med_ap_materno' => $c['med_ap_materno'] ?? '',
                        'turno_descripcion' => $prog['turno_descripcion'] ?? '',
                        'es_adicional' => (int)($c['es_adicional'] ?? 0),
                    ];
                }
            }
        }
        usort($slotsCalendario, function ($a, $b) {
            $dateA = $a['fecha_cita'] . ' ' . $a['hora_cita'];
            $dateB = $b['fecha_cita'] . ' ' . $b['hora_cita'];
            return strcmp($dateA, $dateB);
        });

        $citasSemana = $slotsCalendario;
        error_log("SLOTS_DEBUG: profesionalId=$selectedProfesionalId, programaciones=" . count($programaciones) . ", slots=" . count($slotsCalendario) . ", calendarStart=" . $calendarStart->format('Y-m-d') . ", calendarEnd=" . $calendarEnd->format('Y-m-d'));
        $stmtMedicosFiltro = $db->prepare("
            SELECT ps.id_profesional,
                   emp.nombres AS prof_nombres,
                   emp.apellido_paterno AS prof_ap_paterno,
                   emp.apellido_materno AS prof_ap_materno
            FROM profesionales_salud ps
            INNER JOIN empleados emp ON emp.id_empleado = ps.empleado_id
            WHERE ps.clinica_id = :cid
              AND ps.estado = 1
              AND emp.estado = 'ACTIVO'
              AND emp.deleted_at IS NULL
            ORDER BY emp.nombres, emp.apellido_paterno, emp.apellido_materno
        ");
        $stmtMedicosFiltro->execute([':cid' => $clinicaId]);
        $medicosFiltro = $stmtMedicosFiltro->fetchAll(PDO::FETCH_ASSOC);
        $statsHoy = $estadoService->resumenAgenda($clinicaId,$sedeId,$fechaSeleccionada->format('Y-m-d'),(int)$selectedProfesionalId,(int)$selectedConsultorioId,$hasActiveFilter,$estadosVisibles);
        $totalCupos = $statsHoy['total_cupos'];
        $cuposLibres = $statsHoy['cupos_libres'];
        $stmtConsultorios = $db->prepare("
            SELECT id_consultorio, nombre 
            FROM consultorios 
            WHERE clinica_id = :cid AND sede_id = :sid AND estado = 1 AND deleted_at IS NULL
            ORDER BY nombre ASC
        ");
        $stmtConsultorios->execute([':cid' => $clinicaId, ':sid' => $sedeId]);
        $consultoriosList = $stmtConsultorios->fetchAll(PDO::FETCH_ASSOC);
        $stmtPacientes = $db->prepare("
            SELECT id_paciente, nombres, apellido_paterno, apellido_materno, numero_documento 
            FROM pacientes 
            WHERE clinica_id = :cid AND sede_id = :sid AND estado = 1 AND deleted_at IS NULL
            ORDER BY nombres ASC
        ");
        $stmtPacientes->execute([':cid' => $clinicaId, ':sid' => $sedeId]);
        $pacientesList = $stmtPacientes->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'citas';
        $hideWelcomeBanner = true;
        $issueCitaToken = fn(int $id, string $fecha, string $hora, int $adicional = 0): string => $this->issueCitaToken($id, $fecha, $hora, $adicional);
        $this->renderDashboard(get_defined_vars());
    }

    // Token opaco de navegación: mismo patrón de sesión que Interconsultas.
    private function citaTokenScope(): string
    {
        return (int)($_SESSION['clinica_id'] ?? 0) . ':' . (int)($_SESSION['sede_id'] ?? 0) . ':' . (int)($_SESSION['usuario_id'] ?? 0);
    }

    private function issueCitaToken(int $id, string $fecha, string $hora, int $adicional): string
    {
        $scope = $this->citaTokenScope();
        $tokens = &$_SESSION['cita_navigation'][$scope];
        if (!is_array($tokens)) $tokens = [];
        $data = ['id' => $id, 'fecha' => $fecha, 'hora' => $hora, 'adicional' => $adicional];
        foreach ($tokens as $token => $entry) {
            if ($entry['expires'] < time()) unset($tokens[$token]);
            elseif ($entry['data'] === $data) return $token;
        }
        if (count($tokens) >= 5000) array_shift($tokens);
        $token = bin2hex(random_bytes(24));
        $tokens[$token] = ['data' => $data, 'expires' => time() + 7200];
        return $token;
    }

    private function resolveCitaToken(mixed $token): ?array
    {
        if (!is_string($token) || !preg_match('/^[a-f0-9]{48}$/D', $token)) return null;
        $entry = $_SESSION['cita_navigation'][$this->citaTokenScope()][$token] ?? null;
        return $entry && $entry['expires'] >= time() ? $entry['data'] : null;
    }

    public function nueva_cita(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        // Búsqueda de catálogo en la misma ruta autenticada de Citas.
        if (($_GET['catalogo'] ?? '') === 'centros-poblados') {
            $this->buscarCentrosPoblados($db);
            return;
        }
        if (($_GET['catalogo'] ?? '') === 'cpms') {
            $this->buscarCpms($db);
            return;
        }
        if (($_GET['catalogo'] ?? '') === 'establecimientos') {
            $this->buscarEstablecimientos($db);
            return;
        }
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $citaToken = $_GET['token'] ?? '';
        $contextoCita = $this->resolveCitaToken($citaToken);
        if (!$contextoCita) {
            $_SESSION['flash_error'] = 'El enlace de la cita no es válido o ha expirado. Seleccione nuevamente el cupo.';
            header('Location: /Clinica_Saas/citas'); exit;
        }
        header('Cache-Control: private, no-store');
        $programacionId = $contextoCita['id'];
        $fechaCita = $contextoCita['fecha'];
        $esAdicional = $contextoCita['adicional'];
        $horaInicioCita = $contextoCita['hora'];
        $hoy = new DateTimeImmutable('today', CupoCitaService::zona($db, $clinicaId));
        $fechaCitaObj = DateTimeImmutable::createFromFormat('!Y-m-d', $fechaCita, CupoCitaService::zona($db, $clinicaId));
        if ($fechaCita !== '' && (!$fechaCitaObj || $fechaCitaObj->format('Y-m-d') !== $fechaCita || $fechaCitaObj < $hoy)) {
            $_SESSION['flash_error'] = 'No está permitido programar citas en fechas anteriores a la fecha actual.';
            header('Location: /Clinica_Saas/citas');
            exit;
        }


        if ($programacionId > 0) {
            $stmt = $db->prepare("
                SELECT pm.*, emp.nombres AS medico_nombres, CONCAT(emp.apellido_paterno, ' ', emp.apellido_materno) AS medico_apellidos,
                       s.codigo AS servicio_codigo, s.nombre AS servicio_nombre_base, COALESCE(esp.nombre, s.nombre) AS especialidad_nombre, c.nombre AS consultorio_nombre, CONCAT(s.codigo, ' = ', s.nombre) AS servicio_nombre, COALESCE(ts.nombre, s.tipo COLLATE utf8mb4_0900_ai_ci) AS tipo_servicio_nombre
                FROM programacion_medica pm
                LEFT JOIN profesionales_salud ps ON pm.profesional_id = ps.id_profesional
                LEFT JOIN empleados emp ON ps.empleado_id = emp.id_empleado
                LEFT JOIN especialidades esp ON pm.especialidad_id = esp.id_especialidad
                LEFT JOIN servicios s ON pm.servicio_id = s.id_servicio
                LEFT JOIN tipos_servicio ts ON ts.codigo = s.tipo COLLATE utf8mb4_0900_ai_ci AND ts.estado = 1
                LEFT JOIN consultorios c ON pm.consultorio_id = c.id_consultorio
                WHERE pm.id_programacion = :pid AND pm.clinica_id = :cid AND pm.sede_id = :sid
            ");
            $stmt->execute([':pid' => $programacionId, ':cid' => $clinicaId, ':sid' => $sedeId]);
            $programacionInfo = $stmt->fetch(PDO::FETCH_ASSOC);
            try {
                CupoCitaService::validar($db,$clinicaId,$sedeId,$programacionId,$fechaCita,$horaInicioCita,$esAdicional);
            } catch (DomainException $e) {
                $_SESSION['flash_error']=$e->getMessage();
                header('Location: /Clinica_Saas/citas'); exit;
            }
        }

        $horaFinCita = (new DateTimeImmutable($fechaCita . ' ' . $horaInicioCita, CupoCitaService::zona($db, $clinicaId)))
            ->modify('+' . max(1, (int)($programacionInfo['duracion_cita'] ?: 30)) . ' minutes')->format('H:i');

        $stmtPacientes = $db->prepare("
            SELECT id_paciente, nombres, apellido_paterno, apellido_materno, numero_documento, tipo_documento, historia_clinica, fecha_nacimiento
            FROM pacientes
            WHERE clinica_id = :cid AND sede_id = :sid AND deleted_at IS NULL
            ORDER BY nombres ASC
        ");
        $stmtPacientes->execute([':cid' => $clinicaId, ':sid' => $sedeId]);
        $pacientesList = $stmtPacientes->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/PacientesController.php';
        ['sexos' => $sexos, 'estadosCiviles' => $estadosCiviles, 'patientCatalogs' => $patientCatalogs] = PacientesController::patientFormCatalogs($db);
        $procedenciasPaciente = $db->query('SELECT nombre FROM paciente_procedencia ORDER BY id_procedencia')->fetchAll(PDO::FETCH_ASSOC);
        $ocupacionesPaciente = $db->query('SELECT nombre FROM ocupacion ORDER BY nombre, id_ocupacion')->fetchAll(PDO::FETCH_ASSOC);
        $tiposDocumento = PacientesController::documentCatalog($db);
        $departamentos = PacientesController::departamentosCatalog($db);
        $paises = $db->query('SELECT id, codigo, nombre FROM paises ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
        $paisPeruId = '';
        foreach ($paises as $pais) {
            if (trim($pais['codigo']) === 'PER') { $paisPeruId = (string)$pais['id']; break; }
        }
        // Catálogos SIS independientes de la programación interna de la clínica.
        $origenesAtencionSis = $db->query('SELECT id_tipo_origen_atencion, codigo, descripcion AS nombre FROM tipos_origen_atencion WHERE id_tipo_origen_atencion IN (1, 2, 3) ORDER BY id_tipo_origen_atencion')->fetchAll(PDO::FETCH_ASSOC);
        $tiposServicioSis = $db->query('SELECT id_tipo_servicio, descripcion AS nombre FROM tipos_servicio_sis ORDER BY id_tipo_servicio')->fetchAll(PDO::FETCH_ASSOC);
        $especialidadesSis = $db->query('SELECT id_especialidad, nombre FROM especialidades_sis ORDER BY nombre, id_especialidad')->fetchAll(PDO::FETCH_ASSOC);
        $serviciosHis = $db->query('SELECT ups, descripcion AS nombre FROM up_servicios_his ORDER BY ups')->fetchAll(PDO::FETCH_ASSOC);
        $prestacionesSis = $db->query("SELECT codigo, descripcion AS nombre FROM prestaciones_sis WHERE codigo IN ('056', '071') ORDER BY codigo")->fetchAll(PDO::FETCH_ASSOC);
        $tiposEdad = $db->query('SELECT codigo, descripcion AS nombre FROM tipos_edad ORDER BY id_tipo_edad')->fetchAll(PDO::FETCH_ASSOC);
        $tiposReferencia = $db->query('SELECT id_tipo_referencia, descripcion AS nombre FROM tipos_referencia ORDER BY id_tipo_referencia')->fetchAll(PDO::FETCH_ASSOC);
        // Sugerencia editable para una consulta externa; no acredita nivel ni condición de usuario nuevo.
        $consultaCpmsSugerida = $db->query("SELECT codigo_cpms, descripcion AS nombre FROM cpms WHERE codigo_cpms = '99203' AND descripcion LIKE 'CONSULTA AMBULATORIA%' LIMIT 1")->fetchAll(PDO::FETCH_ASSOC);
        $catalogoFinanciamiento = $db->query('SELECT id_financiamiento, nombre FROM financiamiento ORDER BY nombre, id_financiamiento')->fetchAll(PDO::FETCH_ASSOC);
        $mapaFinanciamiento = $this->mapaFinanciamiento($db, $clinicaId);

        require_once __DIR__ . '/../Services/ReniecService.php';
        $reniecEnabled = ReniecService::provider() !== 'NINGUNO';
        $activeView = 'nueva_cita';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    private function buscarCentrosPoblados(PDO $db): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: private, no-store');
        $empty = ['results' => [], 'pagination' => ['more' => false]];
        if ((int)($_SESSION['clinica_id'] ?? 0) <= 0 || (int)($_SESSION['sede_id'] ?? 0) <= 0) {
            http_response_code(403); echo json_encode($empty); return;
        }
        $distrito = $_GET['distrito_id'] ?? '';
        $term = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        if (!is_string($distrito) || !preg_match('/^[0-9]{6}$/D', $distrito) || mb_strlen($term, 'UTF-8') > 100) {
            echo json_encode($empty); return;
        }
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>1000]]) ?: 1;
        $pattern = strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']);
        try {
            $stmt = $db->prepare("SELECT cp.id, cp.nombre AS text FROM centros_poblados cp INNER JOIN distritos d ON d.id = cp.distrito_id WHERE cp.distrito_id = :distrito AND cp.nombre LIKE :nombre ESCAPE '!' ORDER BY cp.nombre, cp.id LIMIT 21 OFFSET :inicio");
            $stmt->bindValue(':distrito', $distrito);
            $stmt->bindValue(':nombre', '%' . $pattern . '%');
            $stmt->bindValue(':inicio', ($page - 1) * 20, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['results' => array_slice($rows, 0, 20), 'pagination' => ['more' => count($rows) > 20 && $page < 1000]], JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $e) {
            error_log('Catálogo centros poblados: ' . $e->getMessage());
            http_response_code(500); echo json_encode($empty);
        }
    }

    private function buscarCpms(PDO $db): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: private, no-store');
        if ((int) ($_SESSION['clinica_id'] ?? 0) <= 0 || (int) ($_SESSION['sede_id'] ?? 0) <= 0) {
            http_response_code(403);
            echo json_encode(['results' => [], 'pagination' => ['more' => false]]);
            return;
        }
        $term = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]) ?: 1;
        if (mb_strlen($term, 'UTF-8') < 2 || mb_strlen($term, 'UTF-8') > 150) {
            echo json_encode(['results' => [], 'pagination' => ['more' => false]]);
            return;
        }
        $pattern = strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']);
        $size = 20;
        $offset = ($page - 1) * $size;
        try {
            $stmt = $db->prepare("SELECT codigo_cpms, descripcion FROM cpms
                WHERE descripcion LIKE 'CONSULTA AMBULATORIA%'
                  AND (codigo_cpms LIKE :codigo ESCAPE '!' OR descripcion LIKE :descripcion ESCAPE '!')
                ORDER BY codigo_cpms LIMIT :limite OFFSET :inicio");
            $stmt->bindValue(':codigo', $pattern . '%', PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', '%' . $pattern . '%', PDO::PARAM_STR);
            $stmt->bindValue(':limite', $size + 1, PDO::PARAM_INT);
            $stmt->bindValue(':inicio', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $more = count($rows) > $size && $page < 1000;
            $results = array_map(static fn(array $row): array => [
                'id' => (string) $row['codigo_cpms'],
                'text' => $row['codigo_cpms'] . ' = ' . $row['descripcion'],
            ], array_slice($rows, 0, $size));
            echo json_encode(['results' => $results, 'pagination' => ['more' => $more]], JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $e) {
            error_log('Búsqueda CPMS en Citas: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['results' => [], 'pagination' => ['more' => false]]);
        }
    }

    private function buscarEstablecimientos(PDO $db): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: private, no-store');
        if ((int) ($_SESSION['clinica_id'] ?? 0) <= 0 || (int) ($_SESSION['sede_id'] ?? 0) <= 0) {
            http_response_code(403);
            echo json_encode(['results' => [], 'pagination' => ['more' => false]]);
            return;
        }
        $codigo = is_string($_GET['codigo'] ?? null) ? trim($_GET['codigo']) : '';
        $nombre = is_string($_GET['nombre'] ?? null) ? trim($_GET['nombre']) : '';
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]) ?: 1;
        if (($codigo === '' && mb_strlen($nombre, 'UTF-8') < 2) || strlen($codigo) > 10 || mb_strlen($nombre, 'UTF-8') > 150 || ($codigo !== '' && !ctype_digit($codigo))) {
            echo json_encode(['results' => [], 'pagination' => ['more' => false]]); return;
        }
        $busqueda = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
        if (mb_strlen($busqueda, 'UTF-8') > 150) { http_response_code(400); echo json_encode(['results' => []]); return; }
        $size = 5; $offset = ($page - 1) * $size;
        try {
            $where = []; $params = [];
            if ($codigo !== '') {
                $where[] = '(renaes LIKE :codigo OR renaes = :normalizado)';
                $params[':codigo'] = $codigo . '%';
                $params[':normalizado'] = str_pad(ltrim($codigo, '0'), 8, '0', STR_PAD_LEFT);
            }
            if ($nombre !== '') {
                $where[] = "establecimiento LIKE :descripcion ESCAPE '!'";
                $params[':descripcion'] = '%' . strtr($nombre, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            }
            if ($busqueda !== '') {
                $patron = '%' . strtr($busqueda, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
                $columnas = ['renaes', 'establecimiento', 'distrito', 'provincia', 'departamento'];
                $filtrosTabla = [];
                foreach ($columnas as $i => $columna) {
                    $clave = ':tabla' . $i;
                    $filtrosTabla[] = "$columna LIKE $clave ESCAPE '!'";
                    $params[$clave] = $patron;
                }
                $where[] = '(' . implode(' OR ', $filtrosTabla) . ')';
            }
            $condicion = implode(' AND ', $where);
            $conteo = $db->prepare('SELECT COUNT(*) FROM establecimientos WHERE ' . $condicion);
            $conteo->execute($params);
            $total = (int) $conteo->fetchColumn();
            $stmt = $db->prepare('SELECT renaes, establecimiento, distrito, provincia, departamento FROM establecimientos WHERE ' . $condicion . ' ORDER BY renaes LIMIT :limite OFFSET :inicio');
            foreach ($params as $key => $value) $stmt->bindValue($key, $value, PDO::PARAM_STR);
            $stmt->bindValue(':limite', $size + 1, PDO::PARAM_INT);
            $stmt->bindValue(':inicio', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $more = count($rows) > $size;
            $results = array_map(static fn(array $row): array => [
                'id' => (string) $row['renaes'],
                'nombre' => $row['establecimiento'],
                'distrito' => $row['distrito'],
                'provincia' => $row['provincia'],
                'departamento' => $row['departamento'],
                'text' => $row['renaes'] . ' = ' . $row['establecimiento'],
            ], array_slice($rows, 0, $size));
            echo json_encode(['results' => $results, 'pagination' => ['more' => $more], 'total' => $total], JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $e) {
            error_log('Búsqueda de establecimientos en Citas: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['results' => [], 'pagination' => ['more' => false]]);
        }
    }

    private function mapaFinanciamiento(PDO $db, int $clinicaId): array
    {
        // Los identificadores del catálogo SIS no son los de los financiadores de cada clínica.
        $stmt = $db->prepare("SELECT c.id_financiamiento, MIN(f.id_financiador) AS id_financiador
            FROM financiamiento c JOIN financiadores f
              ON f.clinica_id = ? AND f.estado = 1
              AND (f.codigo COLLATE utf8mb4_unicode_ci = c.nombre COLLATE utf8mb4_unicode_ci
                   OR f.nombre COLLATE utf8mb4_unicode_ci = c.nombre COLLATE utf8mb4_unicode_ci
                   OR (UPPER(TRIM(c.nombre)) = 'PARTICULAR (CAT-A)' AND UPPER(TRIM(f.tipo)) = 'PARTICULAR'))
            GROUP BY c.id_financiamiento HAVING COUNT(DISTINCT f.id_financiador) = 1");
        $stmt->execute([$clinicaId]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function editar_cita(bool $modoSoloLectura = false): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $uuid = trim((string) ($_GET['uuid'] ?? ''));

        if ($clinicaId <= 0 || $sedeId <= 0 || $uuid === '') {
            $_SESSION['flash_error'] = 'No se pudo identificar la cita a modificar.';
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        $stmt = $db->prepare("
            SELECT c.uuid, c.codigo_cita, c.numero_orden_pago, c.numero_cuenta, c.numero_atencion_reservado, c.paciente_id, c.financiador_id, c.fecha_cita, c.hora_cita, c.estado, c.observacion,
                   p.nombres AS paciente_nombres,
                   p.apellido_paterno AS paciente_apellido_paterno,
                   p.apellido_materno AS paciente_apellido_materno,
                   p.numero_documento AS paciente_numero_documento,
                   p.tipo_documento AS paciente_tipo_documento,
                   p.historia_clinica AS paciente_historia_clinica,
                   p.fecha_nacimiento AS paciente_fecha_nacimiento,
                   p.sexo AS paciente_sexo,
                   p.foto AS paciente_foto,
                   f.nombre AS financiador_nombre,
                   psg.numero_afiliacion AS seguro_numero_afiliacion,
                   psg.plan AS seguro_plan,
                   psg.fecha_inicio AS seguro_fecha_inicio,
                   psg.fecha_fin AS seguro_fecha_fin,
                   psg.activo AS seguro_activo,
                   emp.nombres AS medico_nombres,
                   CONCAT_WS(' ', emp.apellido_paterno, emp.apellido_materno) AS medico_apellidos,
                   sv.nombre AS especialidad_nombre,
                   co.nombre AS consultorio_nombre,
                   pm.duracion_cita
            FROM citas c
            LEFT JOIN pacientes p ON c.paciente_id = p.id_paciente
            LEFT JOIN financiadores f ON c.financiador_id = f.id_financiador
            LEFT JOIN paciente_seguro psg ON psg.id_paciente_seguro = (
                SELECT psg2.id_paciente_seguro
                FROM paciente_seguro psg2
                WHERE psg2.clinica_id = c.clinica_id
                  AND psg2.paciente_id = c.paciente_id
                  AND psg2.financiador_id = c.financiador_id
                ORDER BY psg2.activo DESC, psg2.id_paciente_seguro DESC
                LIMIT 1
            )
            LEFT JOIN programacion_medica pm ON c.programacion_id = pm.id_programacion
            LEFT JOIN profesionales_salud ps ON pm.profesional_id = ps.id_profesional
            LEFT JOIN empleados emp ON ps.empleado_id = emp.id_empleado
            LEFT JOIN servicios sv ON pm.servicio_id = sv.id_servicio
            LEFT JOIN consultorios co ON pm.consultorio_id = co.id_consultorio
            WHERE c.uuid = :uuid
              AND c.clinica_id = :clinica_id
              AND c.sede_id = :sede_id
            LIMIT 1
        ");
        $stmt->execute([
            ':uuid' => $uuid,
            ':clinica_id' => $clinicaId,
            ':sede_id' => $sedeId,
        ]);
        $cita = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$cita) {
            $_SESSION['flash_error'] = 'La cita solicitada no existe o no pertenece a la sede actual.';
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        $hoy = new DateTimeImmutable('today', CupoCitaService::zona($db, $clinicaId));
        if (!$modoSoloLectura && ($cita['fecha_cita'] ?? '') < $hoy->format('Y-m-d')) {
            $_SESSION['flash_error'] = 'No está permitido modificar citas de fechas anteriores a la fecha actual.';
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        $stmtEstados = $db->query("SELECT codigo, nombre FROM estados_cita ORDER BY orden ASC");
        $estadosCitaDB = $stmtEstados->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'editar_cita';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function consultar_cita(): void
    {
        $this->editar_cita(true);
    }

    public function actualizar_cita(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $uuid = trim((string) ($_POST['uuid'] ?? ''));
        $estado = strtoupper(trim((string) ($_POST['estado'] ?? '')));
        $observacion = trim((string) ($_POST['observacion'] ?? ''));
        $estadosPermitidos = ['RESERVADA', 'CONFIRMADA', 'ATENDIDA', 'NO_ASISTIO', 'CANCELADA', 'REPROGRAMADA'];

        if ($clinicaId <= 0 || $sedeId <= 0 || $uuid === '' || !in_array($estado, $estadosPermitidos, true)) {
            $_SESSION['flash_error'] = 'Los datos de actualización de la cita no son válidos.';
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        $observacionLength = function_exists('mb_strlen') ? mb_strlen($observacion) : strlen($observacion);
        if ($observacionLength > 500) {
            $_SESSION['flash_error'] = 'La observación no puede superar los 500 caracteres.';
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        $hoy = new DateTimeImmutable('today', CupoCitaService::zona($db, $clinicaId));
        $stmtFecha = $db->prepare('SELECT fecha_cita FROM citas WHERE uuid = :uuid AND clinica_id = :clinica_id AND sede_id = :sede_id LIMIT 1');
        $stmtFecha->execute([
            ':uuid' => $uuid,
            ':clinica_id' => $clinicaId,
            ':sede_id' => $sedeId,
        ]);
        $fechaCita = $stmtFecha->fetchColumn();
        if (!$fechaCita || $fechaCita < $hoy->format('Y-m-d')) {
            $_SESSION['flash_error'] = 'No está permitido modificar citas de fechas anteriores a la fecha actual.';
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        try {
            require_once __DIR__.'/../Services/CajaCargosService.php';
            $db->beginTransaction();
            (new CajaCargosService($db,$clinicaId,$sedeId,(int)$_SESSION['usuario_id']))->cambiarEstadoCita($uuid,$estado);
            $stmt = $db->prepare("
                UPDATE citas
                SET estado = :estado,
                    observacion = :observacion
                WHERE uuid = :uuid
                  AND clinica_id = :clinica_id
                  AND sede_id = :sede_id
            ");
            $stmt->execute([
                ':estado' => $estado,
                ':observacion' => $observacion === '' ? null : $observacion,
                ':uuid' => $uuid,
                ':clinica_id' => $clinicaId,
                ':sede_id' => $sedeId,
            ]);
            $db->commit();
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { header('Content-Type: application/json'); echo json_encode(['success'=>true]); exit; }
            header('Location: /Clinica_Saas/citas'); exit;
        } catch (Throwable $e) {
            if($db->inTransaction())$db->rollBack();
            error_log('Error al actualizar cita: ' . $e->getMessage());
            $_SESSION['flash_error'] = $e instanceof DomainException?$e->getMessage():'No fue posible actualizar la cita. Inténtelo nuevamente.';
        }

        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
        exit;
    }

    public function eliminarCita(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $uuid = trim((string) ($_POST['uuid'] ?? ''));
        $hoy = new DateTimeImmutable('today', CupoCitaService::zona($db, $clinicaId));

        if ($clinicaId <= 0 || $sedeId <= 0 || $uuid === '') {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'No se pudo identificar la cita a eliminar.']);
            exit;
        }

        try {
            require_once __DIR__.'/../Services/CajaCargosService.php';
            $db->beginTransaction();
            (new CajaCargosService($db,$clinicaId,$sedeId,(int)$_SESSION['usuario_id']))->cambiarEstadoCita($uuid,'CANCELADA');
            $stmt = $db->prepare("
                UPDATE citas
                SET estado = 'CANCELADA'
                WHERE uuid = :uuid
                  AND clinica_id = :clinica_id
                  AND sede_id = :sede_id
                  AND fecha_cita >= :fecha_minima
                  AND estado <> 'CANCELADA'
            ");
            $stmt->execute([
                ':uuid' => $uuid,
                ':clinica_id' => $clinicaId,
                ':sede_id' => $sedeId,
                ':fecha_minima' => $hoy->format('Y-m-d'),
            ]);

            if ($stmt->rowCount() === 0) {
                $db->rollBack();
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'La cita no está disponible para eliminar.']);
                exit;
            }

            $db->commit();
            echo json_encode(['success' => true]);
        } catch (Throwable $e) {
            if($db->inTransaction())$db->rollBack();
            error_log('Error al eliminar cita: ' . $e->getMessage());
            http_response_code($e instanceof DomainException?422:500);
            echo json_encode(['success' => false, 'message' => $e instanceof DomainException?$e->getMessage():'No fue posible eliminar la cita. Inténtelo nuevamente.']);
        }
    }

    public function guardarCita(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        if ($clinicaId === 0) {
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        $contextoCita = $this->resolveCitaToken($_POST['cita_token'] ?? null);
        if (!$contextoCita) {
            $message = 'El enlace de la cita ha expirado o no es válido. Seleccione nuevamente el cupo.';
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
                http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$message]); exit;
            }
            $_SESSION['flash_error'] = $message;
            header('Location: /Clinica_Saas/citas'); exit;
        }
        $programacionId = $contextoCita['id'];
        $fechaCita = $contextoCita['fecha'];
        $horaCita = $contextoCita['adicional'] ? trim((string)($_POST['hora_cita'] ?? '')) : $contextoCita['hora'];
        $pacienteId = (int)($_POST['paciente_id'] ?? 0);
        $financiadorId = (int)($_POST['financiador_id'] ?? 0);
        $observacion = trim($_POST['observacion'] ?? '');
        $esAdicional = $contextoCita['adicional'];
        $estado = 'RESERVADA';

        $hoy = new DateTimeImmutable('today', CupoCitaService::zona($db, $clinicaId));
        $fechaCitaObj = DateTimeImmutable::createFromFormat('!Y-m-d', $fechaCita, CupoCitaService::zona($db, $clinicaId));
        if (!$fechaCitaObj || $fechaCitaObj->format('Y-m-d') !== $fechaCita || $fechaCitaObj < $hoy) {
            $_SESSION['flash_error'] = 'No está permitido programar citas en fechas anteriores a la fecha actual.';
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
            exit;
        }

        if ($programacionId > 0 && $pacienteId > 0 && $fechaCita !== '' && $horaCita !== '') {
            try {
                $stmtCheck = $db->prepare("
                    SELECT c.hora_cita, pm.servicio_id, pm.profesional_id 
                    FROM citas c
                    INNER JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id
                    WHERE c.paciente_id = :paciente_id 
                      AND c.fecha_cita = :fecha_cita
                      AND c.estado NOT IN ('CANCELADA', 'CANCELADO', 'NO_ASISTIO', 'REPROGRAMADA')
                ");
                $stmtCheck->execute([
                    ':paciente_id' => $pacienteId,
                    ':fecha_cita' => $fechaCita
                ]);
                $citasExistentes = $stmtCheck->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($citasExistentes)) {
                    $stmtProg = $db->prepare("SELECT servicio_id, profesional_id FROM programacion_medica WHERE id_programacion = :prog LIMIT 1");
                    $stmtProg->execute([':prog' => $programacionId]);
                    $nuevaProg = $stmtProg->fetch(PDO::FETCH_ASSOC);
                    if ($nuevaProg) {
                        foreach ($citasExistentes as $citaExt) {
                            if ($citaExt['servicio_id'] == $nuevaProg['servicio_id'] || $citaExt['profesional_id'] == $nuevaProg['profesional_id']) {
                                $_SESSION['flash_error'] = 'El paciente ya tiene una cita agendada para esta especialidad o médico hoy. Si requiere más tiempo, por favor edite la cita existente.';
                                if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
                                exit;
                            }
                            if (substr((string)$citaExt['hora_cita'], 0, 5) === substr((string)$horaCita, 0, 5)) {
                                $_SESSION['flash_error'] = 'El paciente ya tiene otra cita (diferente especialidad) agendada exactamente a las ' . substr((string)$horaCita, 0, 5) . '.';
                                if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
                                exit;
                            }
                        }
                    }
                }
                require_once __DIR__.'/../Services/CajaCargosService.php';
                $db->beginTransaction();
                if (!in_array($_POST['cita_busqueda_modo'] ?? '', ['sis','reniec','nuevo'], true)) {
                    throw new DomainException('Debe seleccionar una modalidad de búsqueda.');
                }
                $stHistoria = $db->prepare("SELECT historia_clinica FROM pacientes WHERE id_paciente=? AND clinica_id=? AND sede_id=? AND estado=1 AND deleted_at IS NULL FOR UPDATE");
                $stHistoria->execute([$pacienteId,$clinicaId,$sedeId]);
                $historia = $stHistoria->fetchColumn();
                if ($historia === false || trim((string)$historia) === '') {
                    throw new DomainException('El paciente no cuenta con historia clínica registrada en esta sede.');
                }
                // Guardar solamente los datos complementarios editados del paciente identificado.
                if (isset($_POST['cita_datos_paciente'])) {
                    $datos = $_POST['cita_datos_paciente'];
                    if (!is_array($datos)) throw new DomainException('Datos complementarios no válidos.');
                    $limites = ['procedencia' => 150, 'ocupacion' => 120, 'numero_hijo' => 2, 'nombre_padre' => 150];
                    $asignaciones = $valores = [];
                    foreach ($limites as $campo => $maximo) {
                        if (!array_key_exists($campo, $datos)) continue;
                        if (!is_string($datos[$campo])) throw new DomainException('Datos complementarios no válidos.');
                        $valor = trim($datos[$campo]);
                        if (mb_strlen($valor, 'UTF-8') > $maximo || ($campo === 'numero_hijo' && $valor !== '' && !preg_match('/^[0-9]{1,2}$/D', $valor))) {
                            throw new DomainException('Revise los datos complementarios del paciente.');
                        }
                        if ($valor !== '' && in_array($campo, ['procedencia', 'ocupacion'], true)) {
                            $tabla = $campo === 'procedencia' ? 'paciente_procedencia' : 'ocupacion';
                            $catalogo = $db->prepare("SELECT nombre FROM `$tabla` WHERE nombre = ? LIMIT 1");
                            $catalogo->execute([$valor]);
                            $nombreCatalogo = $catalogo->fetchColumn();
                            if ($nombreCatalogo === false) throw new DomainException('Seleccione una opción válida de ' . $campo . '.');
                            $valor = $nombreCatalogo;
                        }
                        $asignaciones[] = "$campo = ?";
                        $valores[] = $valor === '' ? null : ($campo === 'numero_hijo' ? (int) $valor : $valor);
                    }
                    if ($asignaciones) {
                        $actualizarPaciente = $db->prepare('UPDATE pacientes SET ' . implode(', ', $asignaciones) . ' WHERE id_paciente = ? AND clinica_id = ? AND sede_id = ?');
                        $actualizarPaciente->execute([...$valores, $pacienteId, $clinicaId, $sedeId]);
                    }
                }
                if (array_key_exists('cita-financiamiento-catalogo', $_POST)) {
                    $catalogoId = (int) $_POST['cita-financiamiento-catalogo'];
                    $mapa = $this->mapaFinanciamiento($db, $clinicaId);
                    $financiadorId = (int) ($mapa[$catalogoId] ?? 0);
                    if (!$financiadorId) {
                        throw new DomainException('El financiamiento seleccionado no tiene un financiador interno activo y único en esta clínica. Configure su equivalencia antes de guardar.');
                    }
                }
                $stFinanciador = $db->prepare('SELECT tipo FROM financiadores WHERE id_financiador = ? AND clinica_id = ? AND estado = 1');
                $stFinanciador->execute([$financiadorId, $clinicaId]);
                $tipoFinanciador = $stFinanciador->fetchColumn();
                if ($financiadorId <= 0 || $tipoFinanciador === false) {
                    throw new DomainException('Seleccione un financiador válido para la cita.');
                }
                if (in_array($_POST['cita_busqueda_modo'] ?? '', ['reniec', 'nuevo'], true)
                    && strtoupper(trim((string)$tipoFinanciador)) !== 'PARTICULAR') {
                    throw new DomainException('Para Buscar RENIEC o Paciente nuevo, el financiamiento debe ser Particular.');
                }
                $esSis = strtoupper(trim((string)$tipoFinanciador)) === 'SIS';
                if ($esSis) {
                    $origen = $_POST['cita-vista-origen'] ?? '';
                    $tipoReferencia = $_POST['cita-vista-ref-tipo'] ?? '';
                    $codigoEstablecimiento = $_POST['cita_vista_ref_estab'] ?? '';
                    $nombreEstablecimiento = $_POST['cita_vista_ref_nombre'] ?? '';
                    $numeroReferencia = $_POST['cita_vista_ref_num'] ?? '';
                    $prestacion = $_POST['cita-vista-prestacion'] ?? '';
                    if (!in_array($origen, ['2', '3'], true)) throw new DomainException('Por favor, selecciona Referencia o Contrareferencia como origen.');
                    if ($tipoReferencia !== '1') throw new DomainException('Por favor, selecciona Establecimiento MINSA como tipo de referencia.');
                    if (!is_string($codigoEstablecimiento) || trim($codigoEstablecimiento) === '') throw new DomainException('Por favor, ingresa el campo Estab. ' . ($origen === '3' ? 'Contrareferencia' : 'Referencia') . '.');
                    if (!is_string($nombreEstablecimiento) || trim($nombreEstablecimiento) === '') throw new DomainException('Por favor, ingresa el campo Nombre de Establecimiento.');
                    if (!is_string($numeroReferencia) || trim($numeroReferencia) === '') throw new DomainException('Por favor, ingresa el campo N.º Referencia.');
                    if (!in_array($prestacion, ['056', '071'], true)) throw new DomainException('Por favor, selecciona el campo Cód. Prestación (SIS).');
                    $stReferencia = $db->prepare('SELECT establecimiento FROM establecimientos WHERE renaes = ? LIMIT 1');
                    $stReferencia->execute([trim($codigoEstablecimiento)]);
                    $nombreCatalogo = $stReferencia->fetchColumn();
                    if ($nombreCatalogo === false || trim((string)$nombreCatalogo) !== trim($nombreEstablecimiento)) {
                        throw new DomainException('Seleccione un establecimiento válido del catálogo RENIPRESS.');
                    }
                }
                // Serializar la asignación de códigos dentro de las nuevas citas.
                $lock = $db->prepare('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE');
                $lock->execute([$clinicaId]);
                CupoCitaService::validar($db,$clinicaId,$sedeId,$programacionId,$fechaCita,$horaCita,$esAdicional,true);
                $stmtMax = $db->query("SELECT MAX(CAST(codigo_cita AS UNSIGNED)) FROM citas WHERE codigo_cita REGEXP '^[0-9]+$' AND CAST(codigo_cita AS UNSIGNED) < 10000000");
                $maxCodigo = $stmtMax->fetchColumn();
                $codigoCita = $maxCodigo ? (string) ((int)$maxCodigo + 1) : '1000001';
                $stmt = $db->prepare("
                    INSERT INTO citas (clinica_id, sede_id, paciente_id, programacion_id, financiador_id, fecha_cita, hora_cita, estado, observacion, uuid, codigo_cita, es_adicional, usuario_id) 
                    VALUES (:cid, :sid, :paciente, :prog, :financiador, :fecha, :hora, :estado, :observacion, UUID(), :codigo, :es_adicional, :usuario)
                ");
                $stmt->execute([
                    ':cid' => $clinicaId,
                    ':sid' => $sedeId,
                    ':paciente' => $pacienteId,
                    ':prog' => $programacionId,
                    ':financiador' => $financiadorId,
                    ':fecha' => $fechaCita,
                    ':hora' => $horaCita,
                    ':estado' => $estado,
                    ':observacion' => $observacion,
                    ':codigo' => $codigoCita,
                    ':es_adicional' => $esAdicional,
                    ':usuario' => $_SESSION['usuario_id']
                ]);
                $idCita=(int)$db->lastInsertId();
                (new CajaCargosService($db,$clinicaId,$sedeId,(int)$_SESSION['usuario_id']))->generarCita($idCita);
                $numeros = ['numero_orden_pago'=>null, 'numero_cuenta'=>null, 'numero_atencion'=>null];
                if ($esSis) {
                    // Reservar identificadores sin crear una atención clínica antes del ingreso.
                    $numeros['numero_cuenta'] = 'CT-' . str_pad((string)$idCita, 8, '0', STR_PAD_LEFT);
                    $numeros['numero_atencion'] = 'AT-C-' . str_pad((string)$idCita, 6, '0', STR_PAD_LEFT);
                } else {
                    $cargo = $db->prepare("SELECT id_cargo FROM cargos_atencion WHERE clinica_id=? AND sede_id=? AND cita_id=? AND origen='CITA' LIMIT 1");
                    $cargo->execute([$clinicaId,$sedeId,$idCita]);
                    if (!$cargo->fetchColumn()) throw new DomainException('No se generó el cargo de la cita. Verifique el servicio y el tarifario.');
                    // Caja POS busca y cobra mediante el código de cita existente.
                    $numeros['numero_orden_pago'] = $codigoCita;
                }
                $q = $db->prepare('UPDATE citas SET numero_orden_pago=?, numero_cuenta=?, numero_atencion_reservado=? WHERE id_cita=? AND clinica_id=? AND sede_id=?');
                $q->execute([$numeros['numero_orden_pago'],$numeros['numero_cuenta'],$numeros['numero_atencion'],$idCita,$clinicaId,$sedeId]);
                $db->commit();
                if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { header('Content-Type: application/json'); echo json_encode(['success'=>true]+$numeros); exit; }
                header('Location: /Clinica_Saas/citas'); exit;
            } catch (Throwable $e) {
                if($db->inTransaction())$db->rollBack();
                $_SESSION['flash_error']=$e instanceof DomainException?$e->getMessage():'No se pudo guardar la cita y su cargo. Inténtelo nuevamente.';
                if(!($e instanceof DomainException))error_log('Cita y cargo: '.$e->getMessage());
            }
        }

        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$_SESSION['flash_error'] ?? 'No se pudo guardar la cita.']); unset($_SESSION['flash_error']); exit; }
            header('Location: /Clinica_Saas/citas');
        exit;
    }

    public function navegarCalendarioCitas(): void
    {
        if (isset($_POST['sis_action'])) {
            require_once __DIR__ . '/../Core/Database.php';
            require_once __DIR__ . '/../Services/SisService.php';
            SisService::handle(Database::connection(), (int)($_SESSION['clinica_id'] ?? 0), (int)($_SESSION['sede_id'] ?? 0), (int)($_SESSION['usuario_id'] ?? 0));
            return;
        }
        $vista = 'mes';
        $fecha = trim((string) ($_POST['fecha'] ?? ''));
        if (isset($_POST['mes'], $_POST['anio'])) {
            $mes = (int) $_POST['mes'];
            $anio = (int) $_POST['anio'];
            $dia = max(1, (int) ($_POST['dia'] ?? 1));

            if ($mes >= 1 && $mes <= 12 && $anio >= 2000 && $anio <= 2100) {
                $primerDiaMes = new DateTimeImmutable(sprintf('%04d-%02d-01', $anio, $mes), CupoCitaService::zona(Database::connection(), (int)($_SESSION['clinica_id'] ?? 0)));
                $fecha = $primerDiaMes
                    ->setDate($anio, $mes, min($dia, (int) $primerDiaMes->format('t')))
                    ->format('Y-m-d');
            }
        }
        $fechaSeleccionada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, CupoCitaService::zona(Database::connection(), (int)($_SESSION['clinica_id'] ?? 0)));
        if ($fechaSeleccionada && $fechaSeleccionada->format('Y-m-d') === $fecha) {
            $_SESSION['citas_calendar_fecha'] = $fechaSeleccionada->format('Y-m-d');
        }
        $_SESSION['citas_calendar_vista'] = $vista;
        $profesionalId = $_POST['profesional_id'] ?? null;
        if ($profesionalId !== null) {
            if ($profesionalId === '') {
                unset($_SESSION['citas_calendar_profesional_id']);
                unset($_SESSION['citas_calendar_filter_source']);
            } else {
                $_SESSION['citas_calendar_profesional_id'] = (int) $profesionalId;
                if (isset($_POST['filter_source'])) {
                    $_SESSION['citas_calendar_filter_source'] = $_POST['filter_source'];
                    if ($_POST['filter_source'] === 'select') {
                        unset($_SESSION['citas_calendar_consultorio_id']);
                    }
                }
            }
        }

        $consultorioId = $_POST['consultorio_id'] ?? null;
        if ($consultorioId !== null) {
            if ($consultorioId === '') {
                unset($_SESSION['citas_calendar_consultorio_id']);
            } else {
                $_SESSION['citas_calendar_consultorio_id'] = (int) $consultorioId;
            }
            unset($_SESSION['citas_calendar_profesional_id']);
            unset($_SESSION['citas_calendar_filter_source']);
        }

        header('Location: /Clinica_Saas/citas', true, 303);
        exit;
    }

    public function ticketPdf(): void
    {
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $uuid = trim((string) ($_GET['uuid'] ?? ''));

        if ($clinicaId <= 0 || $uuid === '') {
            http_response_code(400);
            echo 'Parámetros no válidos.';
            exit;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $stmt = $db->prepare("
            SELECT c.id_cita, c.uuid, c.codigo_cita, c.fecha_cita, c.hora_cita, c.orden, c.estado, c.observacion, c.created_at,
                   p.nombres AS pac_nombres, p.apellido_paterno AS pac_paterno, p.apellido_materno AS pac_materno,
                   p.numero_documento, p.tipo_documento, p.historia_clinica,
                   s.nombre AS servicio_nombre,
                   esp.nombre AS especialidad_nombre,
                   e.nombres AS med_nombres, e.apellido_paterno AS med_paterno, e.apellido_materno AS med_materno,
                   co.nombre AS consultorio_nombre,
                   f.nombre AS financiador_nombre,
                   u.nombres AS usu_nombres, u.apellidos AS usu_apellidos,
                   u.email AS usu_email,
                   pm.hora_inicio AS prog_inicio, pm.hora_fin AS prog_fin, pm.duracion_cita,
                   t.descripcion AS turno_nombre
            FROM citas c
            INNER JOIN pacientes p ON p.id_paciente = c.paciente_id
            INNER JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id
            LEFT JOIN servicios s ON s.id_servicio = pm.servicio_id
            LEFT JOIN profesionales_salud ps ON ps.id_profesional = pm.profesional_id
            LEFT JOIN empleados e ON e.id_empleado = ps.empleado_id
            LEFT JOIN especialidades esp ON esp.id_especialidad = pm.especialidad_id
            LEFT JOIN consultorios co ON co.id_consultorio = pm.consultorio_id
            LEFT JOIN turnos t ON t.id_turno = pm.turno_id
            LEFT JOIN financiadores f ON f.id_financiador = c.financiador_id
            LEFT JOIN usuarios u ON u.id_usuario = c.usuario_id
            WHERE c.uuid = :uuid AND c.clinica_id = :cid
            LIMIT 1
        ");
        $stmt->execute([':uuid' => $uuid, ':cid' => $clinicaId]);
        $cita = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$cita) {
            http_response_code(404);
            echo 'Cita no encontrada.';
            exit;
        }
        $stmtClin = $db->prepare("
            SELECT cl.nombre_comercial, cl.razon_social, cl.ruc, cl.direccion AS clinica_direccion, cl.telefono AS clinica_telefono, cl.correo AS clinica_correo, cl.logo_path,
                   sd.nombre AS sede_nombre, sd.direccion AS sede_direccion, sd.telefono AS sede_telefono, sd.correo AS sede_correo
            FROM clinicas cl
            LEFT JOIN sedes sd ON sd.id_sede = :sid AND sd.clinica_id = cl.id_clinica
            WHERE cl.id_clinica = :cid
            LIMIT 1
        ");
        $stmtClin->execute([':sid' => $sedeId, ':cid' => $clinicaId]);
        $clinicaData = $stmtClin->fetch(PDO::FETCH_ASSOC) ?: [];
        $cupoNumero = 1;
        if (!empty($cita['orden'])) {
            $cupoNumero = (int) $cita['orden'];
        } elseif (!empty($cita['codigo_cita']) && preg_match('/-(\d+)$/', (string)$cita['codigo_cita'], $m)) {
            $cupoNumero = (int) $m[1];
        } elseif (!empty($cita['hora_cita']) && !empty($cita['prog_inicio'])) {
            $duracion = !empty($cita['duracion_cita']) ? (int) $cita['duracion_cita'] : 15;
            $diffMins = max(0, (strtotime((string)$cita['hora_cita']) - strtotime((string)$cita['prog_inicio'])) / 60);
            $cupoNumero = (int) floor($diffMins / $duracion) + 1;
        }
        $medicoNombre = trim(($cita['med_nombres'] ?? '') . ' ' . ($cita['med_paterno'] ?? '') . ' ' . ($cita['med_materno'] ?? ''));
        if ($medicoNombre === '') {
            $medicoNombre = 'Por Asignar';
        }
        $pacienteNombre = trim(($cita['pac_nombres'] ?? '') . ' ' . ($cita['pac_paterno'] ?? '') . ' ' . ($cita['pac_materno'] ?? ''));
        $horaStr = !empty($cita['hora_cita']) ? (string)$cita['hora_cita'] : (string)($cita['prog_inicio'] ?? '');
        $horaH = $horaStr !== '' ? (int) date('H', strtotime($horaStr)) : 8;
        $turnoRaw = trim((string)($cita['turno_nombre'] ?? ''));

        if ($turnoRaw === '' || stripos($turnoRaw, 'completo') !== false) {
            if ($horaH < 13) {
                $turnoNombre = 'Mañana';
            } elseif ($horaH < 19) {
                $turnoNombre = 'Tarde';
            } else {
                $turnoNombre = 'Noche';
            }
        } else {
            if (stripos($turnoRaw, 'mañana') !== false) {
                $turnoNombre = 'Mañana';
            } elseif (stripos($turnoRaw, 'tarde') !== false) {
                $turnoNombre = 'Tarde';
            } elseif (stripos($turnoRaw, 'noche') !== false) {
                $turnoNombre = 'Noche';
            } else {
                $turnoNombre = $horaH < 13 ? 'Mañana' : ($horaH < 19 ? 'Tarde' : 'Noche');
            }
        }
        $estabReferencia = '';
        $nroReferencia = '';
        if (!empty($cita['paciente_id'])) {
            $stmtRef = $db->prepare("
                SELECT codigo, establecimiento_origen, establecimiento_destino
                FROM referencias
                WHERE clinica_id = :cid AND paciente_id = :pid
                ORDER BY id_referencia DESC
                LIMIT 1
            ");
            $stmtRef->execute([':cid' => $clinicaId, ':pid' => $cita['paciente_id']]);
            $refData = $stmtRef->fetch(PDO::FETCH_ASSOC);
            if ($refData) {
                $nroReferencia = trim((string)($refData['codigo'] ?? ''));
                $estabReferencia = trim((string)($refData['establecimiento_origen'] ?? ($refData['establecimiento_destino'] ?? '')));
            }
        }
        $usuarioNombre = trim(($cita['usu_nombres'] ?? '') . ' ' . ($cita['usu_apellidos'] ?? ''));
        if ($usuarioNombre === '' && !empty($cita['usu_email'])) {
            $usuarioNombre = explode('@', (string)$cita['usu_email'])[0];
        }
        if ($usuarioNombre === '') {
            $usuarioNombre = $_SESSION['usuario_nombre'] ?? 'Administración';
        }
        $hospitalNombre = !empty($clinicaData['nombre_comercial']) ? $clinicaData['nombre_comercial'] : 'CLÍNICA';
        $hospitalWeb = !empty($clinicaData['clinica_correo']) ? $clinicaData['clinica_correo'] : (!empty($clinicaData['sede_correo']) ? $clinicaData['sede_correo'] : '');
        $hospitalDireccion = !empty($clinicaData['sede_direccion']) ? $clinicaData['sede_direccion'] : (!empty($clinicaData['clinica_direccion']) ? $clinicaData['clinica_direccion'] : '');
        $hospitalTelefono = !empty($clinicaData['sede_telefono']) ? $clinicaData['sede_telefono'] : (!empty($clinicaData['clinica_telefono']) ? $clinicaData['clinica_telefono'] : '');
        $logoBase64 = null;
        if (!empty($clinicaData['logo_path'])) {
            $cleanPath = ltrim(str_replace('/Clinica_Saas/', '', (string)$clinicaData['logo_path']), '/');
            $fullLogoPath = dirname(__DIR__, 2) . '/' . $cleanPath;
            if (file_exists($fullLogoPath)) {
                $logoData = file_get_contents($fullLogoPath);
                $mime = mime_content_type($fullLogoPath) ?: 'image/png';
                $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode($logoData);
            }
        }

        ob_start();
        require __DIR__ . '/../Views/dashboard/ticket_cita_pdf.php';
        $html = (string) ob_get_clean();

        if (!isset($_GET['pdf']) || $_GET['pdf'] !== '1') {
            header('Content-Type: text/html; charset=UTF-8');
            echo $html;
            exit;
        }

        require_once __DIR__.'/../Services/RecipePdfService.php';
        RecipePdfService::respond($html,'ticket');
        exit;
    }
}
