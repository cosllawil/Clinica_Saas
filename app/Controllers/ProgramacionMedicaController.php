<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Repositories/ProgramacionAgendaRepository.php';
require_once __DIR__ . '/../Enums/TipoProgramacionMedica.php';

final class ProgramacionMedicaController extends AuthenticatedDashboardController
{
    private function verificarAcceso(PDO $db): void
    {
        $clinica = (int)($_SESSION['clinica_id'] ?? 0);
        $sede = (int)($_SESSION['sede_id'] ?? 0);
        $usuario = (int)($_SESSION['usuario_id'] ?? 0);
        if ($clinica <= 0 || $sede <= 0 || !CajaAdministracionService::hasSede($db,$clinica,$sede,$usuario)) {
            AccessResponse::deny(403,'Seleccione una sede autorizada para gestionar la programación médica.','sede');
        }
        if (($_SESSION['tipo_usuario'] ?? '') === 'TENANT') return;
        $stmt = $db->prepare("SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.usuario_id=? AND ur.clinica_id=? AND p.codigo IN ('VER_PROGRAMACI_ON_M_EDICA','VER_PROGRAMACION_MEDICA') LIMIT 1");
        $stmt->execute([$usuario,$clinica]);
        if (!$stmt->fetchColumn()) AccessResponse::deny(403,'No tiene permiso para acceder a Programación Médica.');
    }

    public function programacionMedica(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $this->verificarAcceso($db);
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $search = trim((string) ($_GET['search'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $hoy = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
        $mes = (string) ($_GET['mes'] ?? substr($hoy, 0, 7));
        if (!preg_match('/^(20[0-9]{2})-(0[1-9]|1[0-2])$/D', $mes)) $mes = substr($hoy, 0, 7);
        $inicioMes = $mes . '-01';
        $finMes = (new DateTimeImmutable($inicioMes))->modify('+1 month')->format('Y-m-d');
        $dia = (string) ($_GET['dia'] ?? ($mes === substr($hoy, 0, 7) ? $hoy : ''));
        $fechaDia = DateTimeImmutable::createFromFormat('!Y-m-d', $dia);
        if (!$fechaDia || $fechaDia->format('Y-m-d') !== $dia || substr($dia,0,7) !== $mes) $dia = '';
        $hasta = (string) ($_GET['hasta'] ?? '');
        $fechaHasta = DateTimeImmutable::createFromFormat('!Y-m-d', $hasta);
        if (!$dia || !$fechaHasta || $fechaHasta->format('Y-m-d') !== $hasta || substr($hasta,0,7) !== $mes || $hasta < $dia) $hasta = '';
        $dep = max(0, (int) ($_GET['dep'] ?? 0));
        $esp = max(0, (int) ($_GET['esp'] ?? 0));
        $med = max(0, (int) ($_GET['med'] ?? 0));
        $catalogosAgenda = (new ProgramacionAgendaRepository($db, $clinicaId, $sedeId))->catalogos();
        [$espInternas, $medInternos] = ProgramacionAgendaRepository::resolver($catalogosAgenda, $dep, $esp, $med);
        $limit = 10;

        $from = ' FROM programacion_medica pm
            INNER JOIN profesionales_salud ps ON ps.id_profesional = pm.profesional_id AND ps.clinica_id = pm.clinica_id
            INNER JOIN empleados emp ON emp.id_empleado = ps.empleado_id AND emp.clinica_id = pm.clinica_id
            INNER JOIN especialidades esp ON esp.id_especialidad = pm.especialidad_id AND esp.clinica_id = pm.clinica_id
            INNER JOIN servicios srv ON srv.id_servicio = pm.servicio_id AND srv.clinica_id = pm.clinica_id AND srv.sede_id = pm.sede_id
            LEFT JOIN consultorios con ON con.id_consultorio = pm.consultorio_id AND con.clinica_id = pm.clinica_id AND con.sede_id = pm.sede_id
            LEFT JOIN turnos tur ON tur.id_turno = pm.turno_id AND tur.clinica_id = pm.clinica_id AND tur.sede_id = pm.sede_id
            LEFT JOIN estado_programacion_medica epm ON epm.id_estado = pm.estado_id ';
        $where = 'pm.clinica_id = :clinica_id AND pm.sede_id = :sede_id';
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];
        $where .= ' AND pm.fecha >= :inicio_mes AND pm.fecha < :fin_mes';
        $params += [':inicio_mes'=>$inicioMes, ':fin_mes'=>$finMes];
        ProgramacionAgendaRepository::agregarFiltro($where, $params, 'pm.especialidad_id', 'esp', $espInternas);
        ProgramacionAgendaRepository::agregarFiltro($where, $params, 'pm.profesional_id', 'med', $medInternos);
        if ($search !== '') {
            $where .= ' AND (emp.nombres LIKE :q1 OR emp.apellido_paterno LIKE :q2 OR emp.apellido_materno LIKE :q3 OR esp.nombre LIKE :q4 OR srv.nombre LIKE :q5 OR pm.fecha LIKE :q6)';
            $query = '%' . $search . '%';
            $params += [':q1' => $query, ':q2' => $query, ':q3' => $query, ':q4' => $query, ':q5' => $query, ':q6' => $query];
        }

        $stmt = $db->prepare('SELECT pm.fecha, COUNT(*) AS cantidad' . $from . ' WHERE ' . $where . ' GROUP BY pm.fecha');
        $stmt->execute($params);
        $conteoAgenda = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        if ($dia !== '') { $where .= ' AND pm.fecha BETWEEN :dia AND :hasta'; $params[':dia'] = $dia; $params[':hasta'] = $hasta ?: $dia; }

        $stmt = $db->prepare('SELECT COUNT(*)' . $from . ' WHERE ' . $where);
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->execute();
        $totalRegistros = (int) $stmt->fetchColumn();
        $totalPaginas = max(1, (int) ceil($totalRegistros / $limit));
        $page = min($page, $totalPaginas);
        $offset = ($page - 1) * $limit;

        $stmt = $db->prepare('SELECT pm.*, epm.nombre AS estado, CONCAT_WS(\' \', emp.nombres, emp.apellido_paterno, emp.apellido_materno) AS profesional_nombre, esp.nombre AS especialidad_nombre, srv.nombre AS servicio_nombre, con.nombre AS consultorio_nombre, tur.descripcion AS turno_nombre' . $from . ' WHERE ' . $where . ' ORDER BY pm.fecha DESC, pm.hora_inicio DESC LIMIT :limit OFFSET :offset');
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $programaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($programaciones as &$programacion) {
            $programacion['tipo_programacion_nombre'] = TipoProgramacionMedica::tryFrom((string) ($programacion['tipo_programacion'] ?? ''))?->etiqueta() ?? 'No registrado';
        }
        unset($programacion);

        $activeView = 'programacion_medica';
        $hideWelcomeBanner = true;
        if (($_GET['fragment'] ?? '') === '1' && !AccessResponse::isNavigationProbe($_SERVER)) {
            header('Cache-Control: private, no-store');
            require __DIR__ . '/../Views/dashboard/programacion_medica.php';
            return;
        }
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevaProgramacionMedica(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $this->verificarAcceso($db);
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $programacionData = null;
        $uuid = trim((string) ($_GET['uuid'] ?? ''));
        $id = (int) ($_GET['id'] ?? 0);
        if ($uuid !== '') {
            $stmt = $db->prepare('SELECT * FROM programacion_medica WHERE uuid = ? AND clinica_id = ? AND sede_id = ?');
            $stmt->execute([$uuid, $clinicaId, $sedeId]);
            $programacionData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } elseif ($id > 0) {
            $stmt = $db->prepare('SELECT * FROM programacion_medica WHERE id_programacion = ? AND clinica_id = ? AND sede_id = ?');
            $stmt->execute([$id, $clinicaId, $sedeId]);
            $programacionData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        if (($uuid !== '' || $id > 0) && $programacionData === null) {
            AccessResponse::deny(404, 'Programación no encontrada en la sede actual.');
        }
        $soloConsulta = ($_GET['fragment'] ?? '') === '1' && ($_GET['consulta'] ?? '') === '1' && $programacionData !== null;
        $hoy = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
        if (!$soloConsulta && $programacionData !== null && !empty($programacionData['fecha']) && $programacionData['fecha'] < $hoy) {
            if (($_GET['fragment'] ?? '') === '1') AccessResponse::deny(403, 'No se puede editar una programación médica de fecha pasada.');
            header('Location: /Clinica_Saas/programacion-medica?error=' . urlencode('No se puede editar una programación médica de fecha pasada.'));
            exit;
        }

        $stmt = $db->prepare("SELECT ps.id_profesional, ps.tipo_profesional, emp.nombres, emp.apellido_paterno, emp.apellido_materno
            FROM profesionales_salud ps INNER JOIN empleados emp ON emp.id_empleado = ps.empleado_id AND emp.clinica_id = ps.clinica_id
            WHERE ps.clinica_id = ? AND ((emp.sede_id = ? AND (ps.estado = 1 AND emp.estado = 'ACTIVO' AND emp.deleted_at IS NULL)) OR ps.id_profesional = ?)
            ORDER BY emp.nombres, emp.apellido_paterno, emp.apellido_materno");
        $stmt->execute([$clinicaId, $sedeId, $soloConsulta ? (int)$programacionData['profesional_id'] : 0]);
        $profesionalesProgramacion = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $db->prepare("SELECT pe.profesional_id, pe.principal, esp.id_especialidad, esp.nombre
            FROM profesional_especialidad pe
            INNER JOIN especialidades esp ON esp.id_especialidad = pe.especialidad_id
            WHERE pe.clinica_id = ? AND esp.clinica_id = ? AND esp.estado = 1 AND esp.deleted_at IS NULL
            ORDER BY pe.profesional_id, pe.principal DESC, esp.nombre");
        $stmt->execute([$clinicaId, $clinicaId]);
        $especialidadesPorProfesional = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $especialidad) {
            $especialidadesPorProfesional[(int) $especialidad['profesional_id']][] = [
                'id' => (int) $especialidad['id_especialidad'],
                'nombre' => $especialidad['nombre'],
                'principal' => (int) $especialidad['principal'] === 1,
            ];
        }

        $stmt = $db->prepare("SELECT pm.profesional_id, pm.servicio_id, pm.consultorio_id
            FROM programacion_medica pm
            WHERE pm.clinica_id = ? AND pm.sede_id = ? AND pm.estado_id <> 4
              AND pm.servicio_id IS NOT NULL
            ORDER BY pm.profesional_id, pm.fecha DESC, pm.hora_inicio DESC, pm.id_programacion DESC");
        $stmt->execute([$clinicaId, $sedeId]);
        $serviciosConsultoriosPorProfesional = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $programacion) {
            $profesionalId = (int) $programacion['profesional_id'];
            if (!isset($serviciosConsultoriosPorProfesional[$profesionalId])) {
                $serviciosConsultoriosPorProfesional[$profesionalId] = [
                    'servicio_id' => (int) $programacion['servicio_id'],
                    'consultorio_id' => (int) ($programacion['consultorio_id'] ?? 0),
                ];
            }
        }

        $stmt = $db->prepare('SELECT id_especialidad, nombre FROM especialidades WHERE clinica_id = ? AND ((estado = 1 AND deleted_at IS NULL) OR id_especialidad = ?) ORDER BY nombre');
        $stmt->execute([$clinicaId, $soloConsulta ? (int)($programacionData['especialidad_id'] ?? 0) : 0]);
        $especialidadesProgramacion = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt = $db->prepare('SELECT id_servicio, nombre, tipo, especialidad_id FROM servicios WHERE clinica_id = ? AND sede_id = ? AND ((estado = 1 AND deleted_at IS NULL) OR id_servicio = ?) ORDER BY nombre');
        $stmt->execute([$clinicaId, $sedeId, $soloConsulta ? (int)($programacionData['servicio_id'] ?? 0) : 0]);
        $serviciosProgramacion = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $tiposServicioProgramacion = (new ProgramacionAgendaRepository($db, $clinicaId, $sedeId))->tiposServicio();
        $tiposProgramacion = TipoProgramacionMedica::opciones();
        $tipoProgramacionSeleccionado = (string) ($programacionData['tipo_programacion'] ?? TipoProgramacionMedica::Normal->value);
        $stmt = $db->query('SELECT id_estado, nombre FROM estado_programacion_medica ORDER BY id_estado ASC');
        $estadosProgramacion = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt = $db->prepare('SELECT id_consultorio, nombre, servicio_id FROM consultorios WHERE clinica_id = ? AND sede_id = ? AND ((estado = 1 AND deleted_at IS NULL) OR id_consultorio = ?) ORDER BY nombre');
        $stmt->execute([$clinicaId, $sedeId, $soloConsulta ? (int)($programacionData['consultorio_id'] ?? 0) : 0]);
        $consultoriosProgramacion = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt = $db->prepare('SELECT id_turno, codigo, descripcion, hora_inicio, hora_fin FROM turnos WHERE clinica_id = ? AND sede_id = ? AND ((estado = 1) OR id_turno = ?) ORDER BY hora_inicio, descripcion');
        $stmt->execute([$clinicaId, $sedeId, $soloConsulta ? (int)($programacionData['turno_id'] ?? 0) : 0]);
        $turnosProgramacion = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $camposExtendidos = ProgramacionAgendaRepository::camposExtendidos($db);
        $activeView = 'nueva_programacion_medica';
        $hideWelcomeBanner = true;
        if (($_GET['fragment'] ?? '') === '1' && !AccessResponse::isNavigationProbe($_SERVER)) {
            header('Cache-Control: private, no-store');
            require __DIR__ . '/../Views/dashboard/nueva_programacion_medica.php';
            return;
        }
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarProgramacionMedica(): void
    {
        header('Content-Type: application/json');
        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesión no válida.']);
            return;
        }

        $id = (int) ($_POST['id_programacion'] ?? 0);
        $profesionalId = (int) ($_POST['profesional_id'] ?? 0);
        $especialidadId = (int) ($_POST['especialidad_id'] ?? 0);
        $servicioId = (int) ($_POST['servicio_id'] ?? 0);
        $consultorioId = (int) ($_POST['consultorio_id'] ?? 0);
        $turnoId = (int) ($_POST['turno_id'] ?? 0);
        $fecha = trim((string) ($_POST['fecha'] ?? ''));
        $fechas = $_POST['fechas'] ?? [$fecha];
        if (!is_array($fechas) || count($fechas) < 1 || count($fechas) > 31 || ($id > 0 && count($fechas) !== 1)) {
            echo json_encode(['success'=>false,'message'=>'Seleccione entre una y 31 fechas para un nuevo registro.']); return;
        }
        if (count(array_filter($fechas, 'is_string')) !== count($fechas)) { echo json_encode(['success'=>false,'message'=>'Fechas no válidas.']); return; }
        $fechas = array_values(array_unique($fechas));
        if (!$fechas || ($id > 0 && $fechas[0] !== $fecha)) { echo json_encode(['success'=>false,'message'=>'Fechas no válidas.']); return; }
        $fecha = $fechas[0];
        $horaInicio = trim((string) ($_POST['hora_inicio'] ?? ''));
        $horaFin = trim((string) ($_POST['hora_fin'] ?? ''));
        $duracion = (int) ($_POST['duracion_cita'] ?? 0);
        $cupos = (int) ($_POST['cantidad_cupos'] ?? 0);
        $cuposAdicionales = (int) ($_POST['cupos_adicionales'] ?? 0);
        $estadoId = (int) ($_POST['estado'] ?? 1);
        $tipoProgramacion = (string) ($_POST['tipo_programacion'] ?? TipoProgramacionMedica::Normal->value);
        $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
        if (TipoProgramacionMedica::tryFrom($tipoProgramacion) === null || (function_exists('mb_strlen') ? mb_strlen($descripcion, 'UTF-8') : strlen($descripcion)) > 500) {
            echo json_encode(['success'=>false,'message'=>'Tipo de programación o descripción no válidos.']); return;
        }
        $fechaValida = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        if ($profesionalId <= 0 || $especialidadId <= 0 || $servicioId <= 0 || !$fechaValida || $fechaValida->format('Y-m-d') !== $fecha || !preg_match('/^([01]\\d|2[0-3]):[0-5]\\d$/', $horaInicio) || !preg_match('/^([01]\\d|2[0-3]):[0-5]\\d$/', $horaFin) || $duracion < 5 || $duracion > 240 || $cupos < 1 || $cupos > 1000 || $cuposAdicionales < 0 || $cuposAdicionales > 1000 || $estadoId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Revise los datos obligatorios de la programación.']);
            return;
        }
        if (strtotime($horaInicio) >= strtotime($horaFin)) {
            echo json_encode(['success' => false, 'message' => 'La hora de fin debe ser posterior a la hora de inicio.']);
            return;
        }

        $hoy = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
        foreach ($fechas as $f) {
            $d = DateTimeImmutable::createFromFormat('!Y-m-d', $f);
            if (!$d || $d->format('Y-m-d') !== $f || $f < $hoy) {
                echo json_encode(['success'=>false,'message'=>'Todas las fechas deben ser válidas y no anteriores a hoy.']); return;
            }
        }
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $this->verificarAcceso($db);
        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) $_SESSION['sede_id'];

        $camposExtendidos = ProgramacionAgendaRepository::camposExtendidos($db);
        if (!$camposExtendidos && ($tipoProgramacion !== TipoProgramacionMedica::Normal->value || $descripcion !== '')) { echo json_encode(['success'=>false,'message'=>'Instale la migración de programación médica para usar estos campos.']); return; }
        $horaInicioDb = $horaInicio . ':00';
        $horaFinDb = $horaFin . ':00';

        try {
            $db->beginTransaction();
            // Serialize agenda writes for the clinic, including batches and reactivation.
            $agendaRepo = new ProgramacionAgendaRepository($db, $clinicaId, $sedeId);
            $agendaRepo->bloquearClinica();
            $original = null;
            if ($id > 0) {
                $stmt = $db->prepare('SELECT * FROM programacion_medica WHERE id_programacion=? AND clinica_id=? AND sede_id=? FOR UPDATE');
                $stmt->execute([$id,$clinicaId,$sedeId]);
                $original = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$original || $original['fecha'] < $hoy) throw new RuntimeException('La programación no existe en esta sede o corresponde a una fecha pasada.');
            }
            $stmt = $db->prepare("SELECT 1 FROM profesionales_salud ps INNER JOIN empleados emp ON emp.id_empleado = ps.empleado_id AND emp.clinica_id=ps.clinica_id WHERE ps.id_profesional = ? AND ps.clinica_id = ? AND emp.sede_id = ? AND ps.estado = 1 AND emp.estado = 'ACTIVO' AND emp.deleted_at IS NULL");
            $stmt->execute([$profesionalId, $clinicaId, $sedeId]);
            if (!$stmt->fetchColumn()) throw new RuntimeException('El profesional seleccionado no está disponible.');
            $stmt = $db->prepare('SELECT 1 FROM profesional_especialidad pe JOIN especialidades e ON e.id_especialidad=pe.especialidad_id AND e.clinica_id=pe.clinica_id WHERE pe.clinica_id=? AND pe.profesional_id=? AND pe.especialidad_id=? AND e.estado=1 AND e.deleted_at IS NULL');
            $stmt->execute([$clinicaId,$profesionalId,$especialidadId]);
            if (!$stmt->fetchColumn()) throw new RuntimeException('La especialidad no está asignada al profesional seleccionado.');
            $stmt = $db->prepare('SELECT 1 FROM estado_programacion_medica WHERE id_estado=?');
            $stmt->execute([$estadoId]);
            if (!$stmt->fetchColumn()) throw new RuntimeException('Estado de programación no válido.');
            $stmt = $db->prepare('SELECT id_servicio, especialidad_id, tipo FROM servicios WHERE id_servicio = ? AND clinica_id = ? AND sede_id = ? AND estado = 1 AND deleted_at IS NULL');
            $stmt->execute([$servicioId, $clinicaId, $sedeId]);
            $servicioSeleccionado = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$servicioSeleccionado) throw new RuntimeException('El servicio seleccionado no es válido.');
            $parServicioAnterior = $original && (int)$original['servicio_id'] === $servicioId && (int)$original['especialidad_id'] === $especialidadId;
            if ((int)$servicioSeleccionado['especialidad_id'] !== $especialidadId && !$parServicioAnterior) throw new RuntimeException('El servicio no pertenece a la especialidad seleccionada.');
            $tipoServicioFiltro = trim((string)($_POST['tipo_servicio_filtro'] ?? ''));
            if ($tipoServicioFiltro !== '' && $servicioSeleccionado['tipo'] !== $tipoServicioFiltro) throw new RuntimeException('El servicio no corresponde al tipo seleccionado.');

            if ($consultorioId > 0) {
                $stmt = $db->prepare('SELECT servicio_id FROM consultorios WHERE id_consultorio = ? AND clinica_id = ? AND sede_id = ? AND estado = 1 AND deleted_at IS NULL');
                $stmt->execute([$consultorioId, $clinicaId, $sedeId]);
                $servicioConsultorio = $stmt->fetchColumn();
                if ($servicioConsultorio === false) throw new RuntimeException('El consultorio seleccionado no es válido.');
                $parAnterior = $original && (int)$original['servicio_id'] === $servicioId && (int)$original['consultorio_id'] === $consultorioId;
                if ((int)$servicioConsultorio !== $servicioId && !$parAnterior) throw new RuntimeException('El consultorio no pertenece al servicio seleccionado.');
            }
            if ($turnoId > 0) {
                $stmt = $db->prepare('SELECT 1 FROM turnos WHERE id_turno = ? AND clinica_id = ? AND sede_id = ? AND estado = 1');
                $stmt->execute([$turnoId, $clinicaId, $sedeId]);
                if (!$stmt->fetchColumn()) throw new RuntimeException('El turno seleccionado no es válido.');
            }

            foreach ($fechas as $fecha) {
                if ($estadoId !== 4) $agendaRepo->validarCruces($sedeId, $id, $profesionalId, $consultorioId, $fecha, $horaInicioDb, $horaFinDb);

                if ($id > 0) {
                    $stmt = $db->prepare('UPDATE programacion_medica SET uuid = COALESCE(NULLIF(uuid, \'\'), UUID()), profesional_id = ?, especialidad_id = ?, servicio_id = ?, consultorio_id = ?, turno_id = ?, fecha = ?, hora_inicio = ?, hora_fin = ?, duracion_cita = ?, cantidad_cupos = ?, cupos_adicionales = ?, estado_id = ? WHERE id_programacion = ? AND clinica_id = ? AND sede_id = ?');
                    $stmt->execute([$profesionalId, $especialidadId, $servicioId, $consultorioId ?: null, $turnoId ?: null, $fecha, $horaInicioDb, $horaFinDb, $duracion, $cupos, $cuposAdicionales, $estadoId, $id, $clinicaId, $sedeId]);
                } else {
                    $stmt = $db->prepare('INSERT INTO programacion_medica (uuid, clinica_id, sede_id, profesional_id, especialidad_id, servicio_id, consultorio_id, turno_id, fecha, hora_inicio, hora_fin, duracion_cita, cantidad_cupos, cupos_adicionales, estado_id) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$clinicaId, $sedeId, $profesionalId, $especialidadId, $servicioId, $consultorioId ?: null, $turnoId ?: null, $fecha, $horaInicioDb, $horaFinDb, $duracion, $cupos, $cuposAdicionales, $estadoId]);
                }
                if ($camposExtendidos && (array_key_exists('tipo_programacion', $_POST) || array_key_exists('descripcion', $_POST))) {
                    $savedId = $id > 0 ? $id : (int)$db->lastInsertId();
                    $stmt = $db->prepare('UPDATE programacion_medica SET tipo_programacion=?, descripcion=? WHERE id_programacion=? AND clinica_id=? AND sede_id=?');
                    $stmt->execute([$tipoProgramacion,$descripcion !== '' ? $descripcion : null,$savedId,$clinicaId,$sedeId]);
                }
            }
            $db->commit();
            echo json_encode(['success' => true, 'cantidad'=>count($fechas)]);
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Error al guardar programación médica: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'No se pudo guardar la programación médica.']);
        } catch (RuntimeException $e) {
            if ($db->inTransaction()) $db->rollBack();
            echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Error agenda: '.$e->getMessage());
            echo json_encode(['success'=>false,'message'=>'No se pudo guardar la programación médica.']);
        }
    }

    public function cambiarEstadoProgramacionMedica(): void
    {
        header('Content-Type: application/json');
        $id = (int) ($_POST['id_programacion'] ?? 0);
        $estadoId = (int) ($_POST['nuevo_estado'] ?? 0);
        if ($id <= 0 || !in_array($estadoId, [1, 4], true) || empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'error' => 'Programación no válida.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $this->verificarAcceso($db);
        $hoy = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) $_SESSION['sede_id'];
        try {
            $db->beginTransaction();
            $agendaRepo = new ProgramacionAgendaRepository($db, $clinicaId, $sedeId);
            $agendaRepo->bloquearClinica();
            $stmt = $db->prepare('SELECT * FROM programacion_medica WHERE id_programacion=? AND clinica_id=? AND sede_id=? FOR UPDATE');
            $stmt->execute([$id,$clinicaId,$sedeId]);
            $p = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$p) throw new RuntimeException('Programación no encontrada.');
            if ($p['fecha'] < $hoy) throw new RuntimeException('No se puede cancelar ni modificar una programación de fecha pasada.');
            if ($estadoId === 1 && (int)$p['estado_id'] !== 1) {
                $agendaRepo->validarCruces($sedeId,$id,(int)$p['profesional_id'],(int)$p['consultorio_id'],$p['fecha'],$p['hora_inicio'],$p['hora_fin']);
            }
            $stmt = $db->prepare('UPDATE programacion_medica SET estado_id=? WHERE id_programacion=? AND clinica_id=? AND sede_id=?');
            $stmt->execute([$estadoId,$id,$clinicaId,$sedeId]);
            $db->commit();
            echo json_encode(['success'=>true]);
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Error al actualizar estado de programación: '.$e->getMessage());
            echo json_encode(['success'=>false,'error'=>'No se pudo actualizar la programación.']);
        } catch (RuntimeException $e) {
            if ($db->inTransaction()) $db->rollBack();
            echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Error estado agenda: '.$e->getMessage());
            echo json_encode(['success'=>false,'error'=>'No se pudo actualizar la programación.']);
        }
    }
}
