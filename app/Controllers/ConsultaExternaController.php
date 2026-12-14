<?php

declare(strict_types=1);

require_once __DIR__ . '/ConsultaExternaBaseController.php';
require_once __DIR__ . '/../Services/ClinicalAttentionService.php';

final class ConsultaExternaController extends ConsultaExternaBaseController
{
    public function index(): void
    {
        $this->requireAuthenticated(false);
        $clinicaId = $this->clinicId();
        $sedeId = $this->branchId();
        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        $loggedDoctor = $this->getLoggedDoctor($usuarioId, $clinicaId);
        $isDoctor = ($loggedDoctor !== null);
        $roles=(new AtencionEspecializadaService($this->db))->access($clinicaId,$sedeId,$usuarioId);
        if(!$roles || (!$isDoctor && !in_array('ADMIN_CLINICA',$roles,true))) { AccessResponse::deny(403, 'Acceso restringido.'); }
        $admin = in_array('ADMIN_CLINICA',$roles,true);
        $canTakeGeneral = $admin && $isDoctor && $this->isGeneralDoctor($clinicaId,(int)$loggedDoctor['id_profesional']);
        $canAttend = $isDoctor || $admin;



        $fecha = trim((string) ($_GET['fecha'] ?? ''));
        if ($fecha === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            $fecha = (new DateTimeImmutable('today', new DateTimeZone('America/Lima')))->format('Y-m-d');
        }
        $stmtMedicos = $this->db->prepare("
            SELECT 
                ps.id_profesional, 
                e.nombres, 
                e.apellido_paterno
            FROM profesionales_salud ps
            INNER JOIN empleados e ON e.id_empleado = ps.empleado_id AND e.clinica_id = ps.clinica_id
            WHERE ps.clinica_id = ? 
              AND ps.estado = 1
              AND ps.id_profesional IN (
                  SELECT pm.profesional_id 
                  FROM programacion_medica pm 
                  WHERE pm.clinica_id = ? 
                    AND pm.sede_id = ? 
                    AND pm.fecha = ? 
                    AND pm.estado_id <> 4
              )
            GROUP BY ps.id_profesional, e.nombres, e.apellido_paterno
            ORDER BY e.apellido_paterno ASC, e.nombres ASC
        ");
        $stmtMedicos->execute([
            $clinicaId,
            $clinicaId,
            $sedeId,
            $fecha,
        ]);
        $profesionalesFiltro = $stmtMedicos->fetchAll(PDO::FETCH_ASSOC);
        if ($isDoctor && !$admin) {
            $profesionalId = (int) $loggedDoctor['id_profesional'];
        } else {

            $profesionalId = (int) ($_GET['profesional_id'] ?? 0);
            if ($profesionalId > 0) {
                $medicoValido = false;
                foreach ($profesionalesFiltro as $med) {
                    if ((int)$med['id_profesional'] === $profesionalId) {
                        $medicoValido = true;
                        break;
                    }
                }
                if (!$medicoValido) {
                    $profesionalId = 0;
                }
            }
        }

        $estado = strtoupper(trim((string) ($_GET['estado'] ?? '')));
        $search = trim((string) ($_GET['search'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;


        $where = [
            'c.clinica_id = ?',
            'c.sede_id = ?',
            'c.fecha_cita = ?'
        ];
        $params = [$clinicaId, $sedeId, $fecha];
        if ($profesionalId > 0) {
            $where[] = 'COALESCE(a.profesional_id, pm.profesional_id) = ?';
            $params[] = $profesionalId;
        }
        if ($estado !== '') {
            if ($estado === 'ABIERTA') {
                $where[] = "(COALESCE(a.estado, '') = 'ABIERTA' OR (a.id_atencion IS NULL AND c.estado IN ('RESERVADA', 'CONFIRMADA')))";
                $where[] = "c.estado <> 'CANCELADA' AND (a.estado IS NULL OR a.estado <> 'CANCELADA')";
            } elseif ($estado === 'EN_ATENCION') {
                $where[] = "a.estado = 'EN_ATENCION'";
            } elseif ($estado === 'FINALIZADA') {
                $where[] = "(a.estado = 'FINALIZADA' OR c.estado IN ('ATENDIDA', 'ATENDIDO'))";
            } elseif ($estado === 'CANCELADA') {
                $where[] = "(UPPER(a.estado) IN ('CANCELADA', 'CANCELADO') OR UPPER(c.estado) IN ('CANCELADA', 'CANCELADO'))";
            }
        } else {

            $where[] = "UPPER(c.estado) NOT IN ('CANCELADA', 'CANCELADO') AND (a.estado IS NULL OR UPPER(a.estado) NOT IN ('CANCELADA', 'CANCELADO'))";
        }

        if ($search !== '') {
            $where[] = '(
                p.nombres LIKE ? 
                OR p.apellido_paterno LIKE ? 
                OR p.apellido_materno LIKE ? 
                OR p.numero_documento LIKE ? 
                OR p.historia_clinica LIKE ? 
                OR a.numero_atencion LIKE ? 
                OR c.codigo_cita LIKE ?
            )';
            $term = '%' . $search . '%';
            for ($i = 0; $i < 7; $i++) {
                $params[] = $term;
            }
        }

        $whereSql = implode(' AND ', $where);
        $countSql = "
            SELECT COUNT(*) 
            FROM citas c
            INNER JOIN pacientes p ON p.id_paciente = c.paciente_id AND p.clinica_id = c.clinica_id
            LEFT JOIN atenciones a ON a.cita_id = c.id_cita AND a.clinica_id = c.clinica_id AND a.sede_id = c.sede_id AND a.tipo_atencion = 'CONSULTA_EXTERNA'
            LEFT JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id AND pm.clinica_id = c.clinica_id
            WHERE {$whereSql}
        ";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $totalRecords = (int) $countStmt->fetchColumn();
        $totalPages = max(1, (int) ceil($totalRecords / $limit));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT 
                COALESCE(a.id_atencion, 0) AS id_atencion,
                COALESCE(a.profesional_id, pm.profesional_id) AS atencion_profesional_id,
                COALESCE(a.uuid, c.uuid) AS atencion_uuid,
                c.id_cita,
                c.uuid AS cita_uuid,
                COALESCE(a.numero_atencion, c.codigo_cita) AS numero_atencion,
                COALESCE(a.estado, CASE WHEN c.estado IN ('RESERVADA', 'CONFIRMADA') THEN 'ABIERTA' WHEN c.estado IN ('ATENDIDA', 'ATENDIDO') THEN 'FINALIZADA' ELSE c.estado END) AS atencion_estado,
                COALESCE(a.fecha_ingreso, CONCAT(c.fecha_cita, ' ', COALESCE(c.hora_cita, '08:00:00'))) AS fecha_ingreso,
                a.fecha_egreso,
                p.id_paciente,
                p.uuid AS paciente_uuid,
                p.nombres AS pac_nombres,
                p.apellido_paterno AS pac_paterno,
                p.apellido_materno AS pac_materno,
                p.numero_documento AS pac_doc,
                p.historia_clinica,
                p.fecha_nacimiento,
                p.sexo AS pac_sexo,
                p.foto AS pac_foto,
                p.grupo_sanguineo,
                e.id_empleado,
                e.nombres AS med_nombres,
                e.apellido_paterno AS med_paterno,
                esp.nombre AS especialidad_nombre,
                esp.codigo AS especialidad_codigo,
                c.hora_cita,
                c.fecha_cita,
                c.observacion AS cita_motivo,
                co.nombre AS consultorio_nombre,
                f.nombre AS financiador_nombre,
                COALESCE((SELECT COUNT(*) FROM consultas_medicas cm WHERE cm.atencion_id = a.id_atencion), 0) AS tiene_consulta,
                COALESCE((SELECT COUNT(*) FROM signos_vitales sv WHERE sv.atencion_id = a.id_atencion), 0) AS tiene_triaje,
                COALESCE((SELECT COUNT(*) FROM recetas r WHERE r.atencion_id = a.id_atencion), 0) AS tiene_receta
            FROM citas c
            INNER JOIN pacientes p ON p.id_paciente = c.paciente_id AND p.clinica_id = c.clinica_id
            LEFT JOIN atenciones a ON a.cita_id = c.id_cita AND a.clinica_id = c.clinica_id AND a.sede_id = c.sede_id AND a.tipo_atencion = 'CONSULTA_EXTERNA'
            LEFT JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id AND pm.clinica_id = c.clinica_id
            LEFT JOIN profesionales_salud ps ON ps.id_profesional = COALESCE(a.profesional_id, pm.profesional_id) AND ps.clinica_id = c.clinica_id
            LEFT JOIN empleados e ON e.id_empleado = ps.empleado_id AND e.clinica_id = c.clinica_id
            LEFT JOIN especialidades esp ON esp.id_especialidad = COALESCE(pm.especialidad_id, 0) AND esp.clinica_id = c.clinica_id
            LEFT JOIN consultorios co ON co.id_consultorio = pm.consultorio_id AND co.clinica_id = c.clinica_id
            LEFT JOIN financiadores f ON f.id_financiador = COALESCE(a.financiador_id, c.financiador_id) AND f.clinica_id = c.clinica_id
            WHERE {$whereSql}
            ORDER BY 
                CASE COALESCE(a.estado, CASE WHEN c.estado IN ('RESERVADA', 'CONFIRMADA') THEN 'ABIERTA' WHEN c.estado IN ('ATENDIDA', 'ATENDIDO') THEN 'FINALIZADA' ELSE c.estado END) 
                    WHEN 'EN_ATENCION' THEN 1 
                    WHEN 'ABIERTA' THEN 2 
                    WHEN 'FINALIZADA' THEN 3 
                    ELSE 4 
                END ASC,
                c.hora_cita ASC,
                c.id_cita ASC
            LIMIT ? OFFSET ?
        ";

        $listParams = array_merge($params, [$limit, $offset]);
        $stmt = $this->db->prepare($sql);
        foreach ($listParams as $idx => $val) {
            if (is_int($val)) {
                $stmt->bindValue($idx + 1, $val, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($idx + 1, $val, PDO::PARAM_STR);
            }
        }
        $stmt->execute();
        $atenciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Tokens opacos de navegación, vinculados a la sesión y al contexto activo.
        $now = time();
        $tokens = $_SESSION['consulta_externa_tokens'] ?? [];
        foreach ($tokens as $key => $entry) {
            if (($entry['expires'] ?? 0) <= $now) unset($tokens[$key]);
        }
        foreach ($atenciones as &$item) {
            if ((int)$item['id_atencion'] > 0) {
                $token = bin2hex(random_bytes(24));
                $tokens[$token] = ['uuid' => (string)$item['atencion_uuid'], 'user' => $usuarioId,
                    'clinic' => $clinicaId, 'branch' => $sedeId, 'mode' => 'view', 'expires' => $now + 7200];
                $item['token_view'] = $token;
            }
            $item['can_take'] = $canTakeGeneral && ($item['especialidad_codigo']??'')==='MEDGEN' && (!(int)$item['id_atencion'] || !$this->hasClinicalRecords($clinicaId,(int)$item['id_atencion']));
            $item['can_admin_manage'] = $admin && ($item['especialidad_codigo']??'')==='MEDGEN' && in_array($item['atencion_estado'],['ABIERTA','EN_ATENCION'],true);
        }
        unset($item);
        $_SESSION['consulta_externa_tokens'] = array_slice($tokens, -1000, null, true);

        $filters = [
            'fecha' => $fecha,
            'profesional_id' => $profesionalId,
            'estado' => $estado,
            'search' => $search,
        ];

        $activeView = 'consulta_externa';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    // POST only: resolve a scheduled appointment to its existing or new clinical record.
    public function prepararAtencion(): void
    {
        $this->requireAuthenticated(true);
        $clinic=$this->clinicId(); $branch=$this->branchId(); $user=(int)$_SESSION['usuario_id'];
        $uuid=trim((string)($_POST['cita_uuid']??''));
        if (!$this->isUuid($uuid)) $this->json(['success'=>false,'message'=>'Cita no válida.'],422);
        $clinical=new AtencionEspecializadaService($this->db);
        $roles=$clinical->access($clinic,$branch,$user);
        $authorize=static function(array $cita, ?array $existing) use ($clinical,$clinic,$branch,$user,$roles): bool {
            $professional=(int)($existing['profesional_id']??$cita['profesional_id']);
            return (bool)$roles && ($clinical->professional($clinic,$branch,$user,$professional)!==null
                || (in_array('ADMIN_CLINICA',$roles,true) && $cita['especialidad_codigo']==='MEDGEN'));
        };
        try {
            $row=ClinicalAttentionService::fromDatabase($this->db)->prepare($uuid,$clinic,$branch,$user,true,$authorize,
                (string)($_SERVER['REMOTE_ADDR']??''),(string)($_SERVER['HTTP_USER_AGENT']??''),$_SERVER['HTTP_X_REQUEST_ID']??null);
            $mode=$row['estado']==='EN_ATENCION'?'edit':'start';
            $token=bin2hex(random_bytes(24));
            $now=time();
            $tokens=array_filter($_SESSION['consulta_externa_tokens']??[],static fn($entry)=>($entry['expires']??0)>$now);
            $tokens[$token]=['uuid'=>$row['uuid'],'user'=>$user,'clinic'=>$clinic,'branch'=>$branch,'mode'=>$mode,'expires'=>$now+7200];
            $_SESSION['consulta_externa_tokens']=array_slice($tokens,-1000,null,true);
            $this->json(['success'=>true,'uuid'=>$row['uuid'],'token'=>$token,'mode'=>$mode]);
        } catch(DomainException $e) {
            $this->json(['success'=>false,'message'=>$e->getMessage()],422);
        } catch(Throwable $e) {
            error_log('Preparación de consulta externa: '.$e->getMessage());
            $this->json(['success'=>false,'message'=>'No se pudo preparar la atención.'],500);
        }
    }

    public function atender(string $routeMode = 'start'): void
    {
        header('Cache-Control: no-store, private');
        $this->requireAuthenticated(false);
        $clinicaId = $this->clinicId();
        $sedeId = $this->branchId();
        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        $token = (string) ($_GET['token'] ?? '');
        $entry = preg_match('/^[a-f0-9]{48}$/D', $token) ? ($_SESSION['consulta_externa_tokens'][$token] ?? null) : null;
        if (!$entry || $entry['expires'] <= time() || $entry['user'] !== $usuarioId
            || $entry['clinic'] !== $clinicaId || $entry['branch'] !== $sedeId
            || ($entry['mode'] ?? null) !== $routeMode) {
            header('Location: /Clinica_Saas/consulta-externa');
            exit;
        }
        $uuid = $entry['uuid'];
        $viewMode = $routeMode === 'view';
        header('Referrer-Policy: no-referrer');

        $loggedDoctor = $this->getLoggedDoctor($usuarioId, $clinicaId);
        $isDoctor = ($loggedDoctor !== null);

        $sql = "
            SELECT 
                a.id_atencion,
                a.cita_id,
                a.uuid AS atencion_uuid,
                a.numero_atencion,
                a.profesional_id,
                a.estado AS atencion_estado,
                a.fecha_ingreso,
                a.fecha_egreso,
                a.observacion AS atencion_observacion,
                p.id_paciente,
                p.uuid AS paciente_uuid,
                p.nombres AS pac_nombres,
                p.apellido_paterno AS pac_paterno,
                p.apellido_materno AS pac_materno,
                p.tipo_documento AS pac_tipo_doc,
                p.numero_documento AS pac_doc,
                p.historia_clinica,
                p.fecha_nacimiento,
                p.sexo AS pac_sexo,
                p.foto AS pac_foto,
                p.grupo_sanguineo,
                p.factor_rh,
                p.celular AS pac_celular,
                p.direccion AS pac_direccion,
                e.id_empleado,
                e.nombres AS med_nombres,
                e.apellido_paterno AS med_paterno,
                esp.nombre AS especialidad_nombre,
                c.hora_cita,
                c.fecha_cita,
                c.observacion AS cita_motivo,
                co.nombre AS consultorio_nombre,
                f.nombre AS financiador_nombre
            FROM atenciones a
            INNER JOIN pacientes p ON p.id_paciente = a.paciente_id AND p.clinica_id = a.clinica_id
            LEFT JOIN profesionales_salud ps ON ps.id_profesional = a.profesional_id AND ps.clinica_id = a.clinica_id
            LEFT JOIN empleados e ON e.id_empleado = ps.empleado_id AND e.clinica_id = a.clinica_id
            LEFT JOIN citas c ON c.id_cita = a.cita_id AND c.clinica_id = a.clinica_id AND c.sede_id = a.sede_id
            LEFT JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id AND pm.clinica_id = a.clinica_id
            LEFT JOIN especialidades esp ON esp.id_especialidad = pm.especialidad_id AND esp.clinica_id = a.clinica_id
            LEFT JOIN consultorios co ON co.id_consultorio = pm.consultorio_id AND co.clinica_id = a.clinica_id
            LEFT JOIN financiadores f ON f.id_financiador = a.financiador_id AND f.clinica_id = a.clinica_id
            WHERE a.uuid = :uuid AND a.clinica_id = :clinica_id AND a.sede_id = :sede_id AND a.tipo_atencion = 'CONSULTA_EXTERNA'
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uuid' => $uuid, ':clinica_id' => $clinicaId, ':sede_id' => $sedeId]);
        $atencion = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$atencion) {
            header('Location: /Clinica_Saas/consulta-externa');
            exit;
        }

        if ($routeMode === 'edit' && $atencion['atencion_estado'] !== 'EN_ATENCION') {
            header('Location: /Clinica_Saas/consulta-externa');
            exit;
        }

        $clinical = new AtencionEspecializadaService($this->db);
        $roles = $clinical->access($clinicaId,$sedeId,$usuarioId);
        $professional = $clinical->professional($clinicaId,$sedeId,$usuarioId,(int)$atencion['profesional_id']);
        $admin = in_array('ADMIN_CLINICA',$roles,true);
        if (!$roles || (!$professional && !$admin)) { AccessResponse::deny(403, 'Acceso restringido.'); }
        $atencionId = (int)$atencion['id_atencion'];
        $context = $clinical->context($clinicaId,$sedeId,$atencionId);
        $allowed = $clinical->allowed($clinicaId,(int)$atencion['profesional_id'],$context);
        $adminGeneral = $this->canManageGeneral($admin, $clinical, $clinicaId, $sedeId, $atencionId);
        $canValidateClinical = (bool)$professional;
        $isReadOnly = (!$professional && !$adminGeneral) || ($context!=='GENERAL' && !$allowed) || !in_array($atencion['atencion_estado'],['ABIERTA','EN_ATENCION'],true) || $viewMode;
        $canPrescribe = $adminGeneral || ($professional && $context!=='PSICOLOGIA' && !preg_match('/psicolog/i',(string)$professional['tipo_profesional']) && in_array(strtoupper((string)$professional['colegio_profesional']),['CMP','COP'],true));
        if(!$isReadOnly && $atencion['atencion_estado']==='ABIERTA') {
            if ($atencion['fecha_cita'] !== (new DateTimeImmutable('today',new DateTimeZone('America/Lima')))->format('Y-m-d')) {
                AccessResponse::deny(403, 'Solo se pueden iniciar citas del día actual.');
            }
            try {
                $this->db->beginTransaction();
                if ($atencion['cita_id']) (new CitaEstadoService($this->db))->assertConsultationReady((int)$atencion['cita_id'],$clinicaId,$sedeId,true);
                $update=$this->db->prepare("UPDATE atenciones SET estado='EN_ATENCION' WHERE id_atencion=? AND clinica_id=? AND sede_id=? AND profesional_id=? AND estado='ABIERTA'");
                $update->execute([$atencionId,$clinicaId,$sedeId,$atencion['profesional_id']]);
                if (!$update->rowCount()) throw new DomainException('La atención cambió. Actualiza el listado.');
                $this->db->commit();
                $atencion['atencion_estado']='EN_ATENCION';
            } catch(Throwable $e) {
                if ($this->db->inTransaction()) $this->db->rollBack();
                if (!$e instanceof DomainException) error_log('Inicio consulta: '.$e->getMessage());
                AccessResponse::deny(403,$e instanceof DomainException?$e->getMessage():'No se pudo iniciar la consulta.');
            }
        }
        $especializados = $clinical->load($clinicaId,$sedeId,$atencionId,$allowed);
        $edad = '—';
        if (!empty($atencion['fecha_nacimiento'])) {
            try {
                $dob = new DateTimeImmutable($atencion['fecha_nacimiento']);
                $now = new DateTimeImmutable('today', new DateTimeZone('America/Lima'));
                $diff = $now->diff($dob);
                $edad = $diff->y . ' años';
                if ($diff->y === 0) {
                    $edad = $diff->m . ' meses';
                }
            } catch (Throwable) {
            }
        }
        $atencion['pac_edad'] = $edad;
        extract($this->loadClinicalDetails($clinicaId, $sedeId, $atencionId, (int)$atencion['id_paciente']));
        $stmtEsp = $this->db->prepare("SELECT id_especialidad, nombre FROM especialidades WHERE clinica_id = :clinica_id AND estado = 1 AND deleted_at IS NULL ORDER BY nombre ASC");
        $stmtEsp->execute([':clinica_id' => $clinicaId]);
        $especialidadesList = $stmtEsp->fetchAll(PDO::FETCH_ASSOC);
        $stmtPrio = $this->db->prepare("SELECT id_prioridad, nombre FROM prioridades_atencion WHERE estado = 1 ORDER BY id_prioridad ASC");
        $stmtPrio->execute();
        $prioridadesAtencion = $stmtPrio->fetchAll(PDO::FETCH_ASSOC);
        $isOdontologo = in_array('odontograma',$allowed,true);
        $isSaludMental = in_array('examen-mental',$allowed,true);
        $isGinecologo = in_array('ginecologia',$allowed,true);
        $isPediatra = in_array('pediatria',$allowed,true);
        $interconsultas = $this->loadInterconsultas($clinicaId,$atencionId);
        require_once __DIR__.'/../Services/HospitalizacionOrdenService.php';
        $hospitalService = new HospitalizacionOrdenService($this->db);
        $hospitalizacionServicios = $hospitalService->servicios($clinicaId,$sedeId);
        $hospitalizacionOrden = $hospitalService->load($clinicaId,$sedeId,$atencionId);
        $canHospitalize = (bool)$professional && $context!=='PSICOLOGIA' && strtoupper((string)$professional['colegio_profesional'])==='CMP';
        $canPreviewHospitalization = $adminGeneral && !$isReadOnly && !$canHospitalize;
        $historialAtenciones = [];
        $historialError = false;
        try {
            $historialAtenciones = $this->loadPatientHistory($clinicaId, $sedeId, $usuarioId, $atencion, $clinical);
        } catch (Throwable $historyException) {
            error_log('Consulta externa: error al recuperar historial clínico.');
            $historialError = true;
        }
        $activeView = 'atencion_medica';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    /** Print persisted clinical records using the same access scope as the attention screen. */

    public function atencionDetalle(): void
    {
        header('Cache-Control: no-store, private');
        $this->requireAuthenticated(true);
        $uuid = trim((string) ($_GET['uuid'] ?? ''));
        $clinicaId = $this->clinicId();
        $sedeId = $this->branchId();

        if ($uuid === '') {
            $this->json(['success' => false, 'message' => 'Parámetro de atención no válido.'], 400);
        }

        $sql = "
            SELECT 
                a.id_atencion,
                a.uuid AS atencion_uuid,
                a.numero_atencion,
                a.profesional_id,
                a.estado AS atencion_estado,
                a.fecha_ingreso,
                a.fecha_egreso,
                a.observacion AS atencion_observacion,
                p.id_paciente,
                p.uuid AS paciente_uuid,
                p.nombres AS pac_nombres,
                p.apellido_paterno AS pac_paterno,
                p.apellido_materno AS pac_materno,
                p.tipo_documento AS pac_tipo_doc,
                p.numero_documento AS pac_doc,
                p.historia_clinica,
                p.fecha_nacimiento,
                p.sexo AS pac_sexo,
                p.foto AS pac_foto,
                p.grupo_sanguineo,
                p.factor_rh,
                p.celular AS pac_celular,
                p.direccion AS pac_direccion,
                e.id_empleado,
                e.nombres AS med_nombres,
                e.apellido_paterno AS med_paterno,
                esp.nombre AS especialidad_nombre,
                c.hora_cita,
                c.fecha_cita,
                c.observacion AS cita_motivo,
                co.nombre AS consultorio_nombre,
                f.nombre AS financiador_nombre
            FROM atenciones a
            INNER JOIN pacientes p ON p.id_paciente = a.paciente_id AND p.clinica_id = a.clinica_id
            LEFT JOIN profesionales_salud ps ON ps.id_profesional = a.profesional_id AND ps.clinica_id = a.clinica_id
            LEFT JOIN empleados e ON e.id_empleado = ps.empleado_id AND e.clinica_id = a.clinica_id
            LEFT JOIN citas c ON c.id_cita = a.cita_id AND c.clinica_id = a.clinica_id AND c.sede_id = a.sede_id
            LEFT JOIN programacion_medica pm ON pm.id_programacion = c.programacion_id AND pm.clinica_id = a.clinica_id
            LEFT JOIN especialidades esp ON esp.id_especialidad = pm.especialidad_id AND esp.clinica_id = a.clinica_id
            LEFT JOIN consultorios co ON co.id_consultorio = pm.consultorio_id AND co.clinica_id = a.clinica_id
            LEFT JOIN financiadores f ON f.id_financiador = a.financiador_id AND f.clinica_id = a.clinica_id
            WHERE a.uuid = :uuid AND a.clinica_id = :clinica_id AND a.sede_id = :sede_id AND a.tipo_atencion = 'CONSULTA_EXTERNA'
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uuid' => $uuid, ':clinica_id' => $clinicaId, ':sede_id' => $sedeId]);
        $atencion = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$atencion) {
            $this->json(['success' => false, 'message' => 'No se encontró la atención solicitada.'], 404);
        }
        $clinical = new AtencionEspecializadaService($this->db);
        $uid=(int)$_SESSION['usuario_id'];$roles=$clinical->access($clinicaId,$sedeId,$uid);
        if(!$roles || (!$clinical->professional($clinicaId,$sedeId,$uid,(int)$atencion['profesional_id']) && !in_array('ADMIN_CLINICA',$roles,true))) $this->json(['success'=>false,'message'=>'Acceso restringido.'],403);
        $atencionId = (int) $atencion['id_atencion'];
        $edad = '—';
        if (!empty($atencion['fecha_nacimiento'])) {
            try {
                $dob = new DateTimeImmutable($atencion['fecha_nacimiento']);
                $now = new DateTimeImmutable('today', new DateTimeZone('America/Lima'));
                $diff = $now->diff($dob);
                $edad = $diff->y . ' años';
                if ($diff->y === 0) {
                    $edad = $diff->m . ' meses';
                }
            } catch (Throwable) {
            }
        }
        $atencion['pac_edad'] = $edad;
        extract($this->loadClinicalDetails($clinicaId, $sedeId, $atencionId, (int)$atencion['id_paciente']));

        $this->json([
            'success' => true,
            'data' => [
                'atencion' => $atencion,
                'signos_vitales' => $signosVitales,
                'consulta_medica' => $consultaMedica,
                'diagnosticos' => $diagnosticos,
                'receta' => $receta,
                'receta_detalles' => $recetaDetalles,
                'procedimientos' => $procedimientos,
                'insumos' => $insumosAtencion,
                'interconsultas' => $this->loadInterconsultas($clinicaId,$atencionId),
                'especializados' => $clinical->load($clinicaId,$sedeId,$atencionId,$clinical->allowed($clinicaId,(int)$atencion['profesional_id'],$clinical->context($clinicaId,$sedeId,$atencionId))),
            ]
        ]);
    }

    /** Shared reader for the authorized attention form, detail endpoint and prior encounters. */

    private function loadClinicalDetails(int $clinicaId, int $sedeId, int $atencionId, int $patientId, bool $allRecipes = false): array
    {
        require_once __DIR__ . '/../Services/SignosVitalesService.php';
        $vitalService = new SignosVitalesService($this->db);
        $signosVitales = $vitalService->current($clinicaId, $sedeId, $atencionId) ?: null;
        $stmtCM = $this->db->prepare("
            SELECT * FROM consultas_medicas 
            WHERE atencion_id = :atencion_id AND clinica_id = :clinica_id AND sede_id = :sede_id
            ORDER BY id_consulta DESC LIMIT 1
        ");
        $stmtCM->execute([':atencion_id' => $atencionId, ':clinica_id' => $clinicaId, ':sede_id' => $sedeId]);
        $consultaMedica = $stmtCM->fetch(PDO::FETCH_ASSOC) ?: null;
        $stmtDiag = $this->db->prepare("
            SELECT ad.*, d.codigo, d.descripcion
            FROM atencion_diagnostico ad
            INNER JOIN diagnosticos_cie10 d ON d.id_diagnostico = ad.diagnostico_id AND (d.clinica_id = ad.clinica_id OR d.clinica_id IS NULL)
            WHERE ad.atencion_id = :atencion_id AND ad.clinica_id = :clinica_id
            ORDER BY ad.principal DESC, ad.id_atencion_diagnostico ASC
        ");
        $stmtDiag->execute([':atencion_id' => $atencionId, ':clinica_id' => $clinicaId]);
        $diagnosticos = $stmtDiag->fetchAll(PDO::FETCH_ASSOC);
        $stmtRec = $this->db->prepare("
            SELECT * FROM recetas 
            WHERE atencion_id = :atencion_id AND clinica_id = :clinica_id AND sede_id = :sede_id AND paciente_id = :paciente_id AND estado <> 'ANULADA'
            ORDER BY id_receta DESC LIMIT 1
        ");
        $stmtRec->execute([':atencion_id' => $atencionId, ':clinica_id' => $clinicaId, ':sede_id' => $sedeId, ':paciente_id' => $patientId]);
        $receta = $stmtRec->fetch(PDO::FETCH_ASSOC) ?: null;
        $recetaDetalles = [];
        if ($receta) {
            $recipeScope = $allRecipes ? '' : ' AND r.id_receta = :receta_id';
            $stmtRD = $this->db->prepare("
                SELECT rd.*, p.med_CodMed AS producto_codigo, p.med_Nombre AS producto_nombre,
                       r.estado AS receta_estado, r.fecha AS receta_fecha
                FROM receta_detalle rd
                JOIN recetas r ON r.id_receta = rd.receta_id AND r.clinica_id = rd.clinica_id
                LEFT JOIN medicamentos p ON p.id_medicamento = rd.medicamento_id AND p.clinica_id = rd.clinica_id
                WHERE r.atencion_id = :atencion_id AND r.clinica_id = :clinica_id
                  AND r.sede_id = :sede_id AND r.paciente_id = :paciente_id AND r.estado <> 'ANULADA'" . $recipeScope . "
                ORDER BY r.id_receta DESC, rd.id_receta_detalle ASC
            ");
            $args = [':atencion_id'=>$atencionId, ':clinica_id'=>$clinicaId, ':sede_id'=>$sedeId, ':paciente_id'=>$patientId];
            if (!$allRecipes) $args[':receta_id'] = $receta['id_receta'];
            $stmtRD->execute($args);
            $recetaDetalles = $stmtRD->fetchAll(PDO::FETCH_ASSOC);
        }
        $stmtProc = $this->db->prepare("
            SELECT ap.*, pr.codigo, pr.nombre
            FROM atencion_procedimiento ap
            INNER JOIN procedimientos pr ON pr.id_procedimiento = ap.procedimiento_id AND pr.clinica_id = ap.clinica_id
            WHERE ap.atencion_id = :atencion_id AND ap.clinica_id = :clinica_id
            ORDER BY ap.id_atencion_procedimiento ASC
        ");
        $stmtProc->execute([':atencion_id' => $atencionId, ':clinica_id' => $clinicaId]);
        $procedimientos = $stmtProc->fetchAll(PDO::FETCH_ASSOC);
        $insumosAtencion = (new AtencionInsumosService($this->db))->load($clinicaId,$sedeId,$atencionId);
        return compact('signosVitales', 'consultaMedica', 'diagnosticos', 'receta', 'recetaDetalles', 'procedimientos', 'insumosAtencion');
    }

    /** The caller has already authenticated and authorized access to the current encounter. */

    private function loadPatientHistory(int $clinic, int $branch, int $user, array $current, AtencionEspecializadaService $clinical): array
    {
        require_once __DIR__ . '/../Repositories/HistoriaClinicaRepository.php';
        $patient = (int)$current['id_paciente'];
        $currentId = (int)$current['id_atencion'];
        $q = $this->db->prepare("SELECT a.id_atencion, a.numero_atencion, a.fecha_ingreso, a.estado, a.observacion,
            a.tipo_atencion, s.nombre AS servicio, esp.nombre AS especialidad, co.nombre AS consultorio,
            CONCAT_WS(' ', e.nombres, e.apellido_paterno, e.apellido_materno) AS profesional
            FROM atenciones a
            LEFT JOIN servicios s ON s.id_servicio=a.servicio_id AND s.clinica_id=a.clinica_id AND s.sede_id=a.sede_id
            LEFT JOIN profesionales_salud ps ON ps.id_profesional=a.profesional_id AND ps.clinica_id=a.clinica_id
            LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=a.clinica_id
            LEFT JOIN citas c ON c.id_cita=a.cita_id AND c.clinica_id=a.clinica_id AND c.sede_id=a.sede_id
            LEFT JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=a.clinica_id AND pm.sede_id=a.sede_id
            LEFT JOIN especialidades esp ON esp.id_especialidad=pm.especialidad_id AND esp.clinica_id=a.clinica_id
            LEFT JOIN consultorios co ON co.id_consultorio=pm.consultorio_id AND co.clinica_id=a.clinica_id
            WHERE a.clinica_id=? AND a.sede_id=? AND a.paciente_id=?
              AND a.tipo_atencion='CONSULTA_EXTERNA' AND a.estado<>'CANCELADA'
              AND (a.fecha_ingreso < ? OR (a.fecha_ingreso = ? AND a.id_atencion <= ?))
            ORDER BY a.fecha_ingreso DESC, a.id_atencion DESC");
        $q->execute([$clinic, $branch, $patient, $current['fecha_ingreso'], $current['fecha_ingreso'], $currentId]);
        $history = $q->fetchAll(PDO::FETCH_ASSOC);
        foreach ($history as &$entry) {
            $id = (int)$entry['id_atencion'];
            $entry += $this->loadClinicalDetails($clinic, $branch, $id, $patient, true);
            $entry['interconsultas'] = $this->loadInterconsultas($clinic, $id);
            // Historical form types are determined by what was actually saved, not by today's assignments.
            $entry['especializados'] = $clinical->load($clinic, $branch, $id, array_keys(AtencionEspecializadaService::FIELDS));
            $entry['es_actual'] = $id === $currentId;
        }
        unset($entry);
        $history = array_values(array_filter($history, static function(array $entry): bool {
            foreach (['signosVitales','consultaMedica','diagnosticos','recetaDetalles','procedimientos','insumosAtencion','interconsultas','especializados'] as $key) {
                if (!empty($entry[$key])) return true;
            }
            return trim((string)($entry['observacion'] ?? '')) !== '';
        }));
        if ($history) (new HistoriaClinicaRepository($this->db, $clinic, $branch))->log($user, $patient, 'VIEW');
        return $history;
    }

    private function administrativeAttention(int $clinic,int $branch,int $attention): ?array
    {
        $q=$this->db->prepare("SELECT a.id_atencion,a.estado,a.profesional_id,c.fecha_cita FROM atenciones a JOIN citas c ON c.id_cita=a.cita_id AND c.clinica_id=a.clinica_id AND c.sede_id=a.sede_id JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=c.clinica_id AND pm.sede_id=c.sede_id JOIN especialidades e ON e.id_especialidad=pm.especialidad_id AND e.clinica_id=a.clinica_id WHERE a.id_atencion=? AND a.clinica_id=? AND a.sede_id=? AND a.tipo_atencion='CONSULTA_EXTERNA' AND e.codigo='MEDGEN' AND e.estado=1 AND e.deleted_at IS NULL");
        $q->execute([$attention,$clinic,$branch]);
        $row=$q->fetch(PDO::FETCH_ASSOC);
        if(!$row || $row['fecha_cita']!==(new DateTimeImmutable('today',new DateTimeZone('America/Lima')))->format('Y-m-d') || !in_array($row['estado'],['ABIERTA','EN_ATENCION'],true)) return null;
        return $row;
    }

    private function canManageGeneral(bool $admin, AtencionEspecializadaService $clinical, int $clinic, int $branch, int $attention): bool
    {
        return $admin && $clinical->context($clinic,$branch,$attention)==='GENERAL' && $this->administrativeAttention($clinic,$branch,$attention)!==null;
    }

    /** Persistencia única de la consulta. Requiere bloqueo de la atención. */

    private function persistConsultation(int $clinic,int $branch,int $attention,int $professional,int $user,array $data,bool $preliminary,string $now): void
    {
        $fields=['motivo_consulta','tiempo_enfermedad','enfermedad_actual','antecedentes_relevantes','examen_fisico','impresion_clinica','plan_trabajo'];
        $clean=[];
        foreach($fields as $field){
            $value=$data[$field]??'';
            if(!is_string($value)||($field==='tiempo_enfermedad'?mb_strlen($value)>100:strlen($value)>60000)) throw new DomainException('Revisa la longitud o el formato de los campos de anamnesis.');
            $clean[$field]=trim($value);
        }
        $q=$this->db->prepare('SELECT * FROM consultas_medicas WHERE clinica_id=? AND sede_id=? AND atencion_id=? ORDER BY id_consulta DESC LIMIT 1 FOR UPDATE');
        $q->execute([$clinic,$branch,$attention]);$old=$q->fetch(PDO::FETCH_ASSOC);
        if($old){
            if((int)$old['profesional_id']!==$professional)throw new DomainException('El profesional de la consulta no coincide con la atención.');
            $set=implode(', ',array_map(static fn($f)=>$f.'=?',$fields));
            $q=$this->db->prepare('UPDATE consultas_medicas SET '.$set.', actualizado_por=?, fecha_actualizacion=?, pendiente_revision=? WHERE id_consulta=? AND clinica_id=? AND sede_id=?');
            $q->execute([...array_values($clean),$user,$now,(int)$preliminary,$old['id_consulta'],$clinic,$branch]);
        }else{
            $columns=implode(',',$fields);$placeholders=implode(',',array_fill(0,count($fields), '?'));
            $q=$this->db->prepare('INSERT INTO consultas_medicas (clinica_id,sede_id,atencion_id,profesional_id,'.$columns.',fecha_consulta,registrado_por,actualizado_por,fecha_actualizacion,pendiente_revision) VALUES (?,?,?,?,'.$placeholders.',?,?,?,?,?)');
            $q->execute([$clinic,$branch,$attention,$professional,...array_values($clean),$now,$user,$user,$now,(int)$preliminary]);
        }
        $audit=$this->db->prepare("INSERT INTO audit_logs (clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES (?,?,?,?,'CONSULTA_EXTERNA','ATENCION',?,?,?)");
        $audit->execute([$clinic,$branch,$user,$preliminary?'REGISTRO_PRELIMINAR':'GUARDAR_CONSULTA',$attention,json_encode(['pendiente_revision'=>$old['pendiente_revision']??null,'actualizado_por'=>$old['actualizado_por']??null]),json_encode(['pendiente_revision'=>(int)$preliminary,'actualizado_por'=>$user])]);
    }

    private function isGeneralDoctor(int $clinic,int $professional): bool
    {
        $q=$this->db->prepare("SELECT 1 FROM profesionales_salud ps JOIN profesional_especialidad pe ON pe.profesional_id=ps.id_profesional AND pe.clinica_id=ps.clinica_id JOIN especialidades e ON e.id_especialidad=pe.especialidad_id AND e.clinica_id=pe.clinica_id WHERE ps.clinica_id=? AND ps.id_profesional=? AND ps.estado=1 AND ps.colegio_profesional='CMP' AND ps.numero_colegiatura REGEXP '^[0-9]+$' AND e.codigo='MEDGEN' AND e.estado=1 AND e.deleted_at IS NULL LIMIT 1");
        $q->execute([$clinic,$professional]);return (bool)$q->fetchColumn();
    }

    private function hasClinicalRecords(int $clinic,int $attention): bool
    {
        foreach (['consultas_medicas','atencion_diagnostico','recetas','atencion_procedimiento','atencion_insumo','interconsultas','atencion_formulario_especializado','hospitalizacion_ordenes'] as $table) {
            $q=$this->db->prepare("SELECT 1 FROM $table WHERE clinica_id=? AND atencion_id=? LIMIT 1");$q->execute([$clinic,$attention]);if($q->fetchColumn())return true;
        }
        return false;
    }

    public function asumirAtencion(): void
    {
        $this->requireAuthenticated(true);
        $clinic=$this->clinicId();$branch=$this->branchId();$user=(int)$_SESSION['usuario_id'];
        $service=new AtencionEspecializadaService($this->db);
        $doctor=$this->getLoggedDoctor($user,$clinic);
        if(($_POST['modo']??'')==='administrativo') {
            if(!in_array('ADMIN_CLINICA',$service->access($clinic,$branch,$user),true))$this->json(['success'=>false,'message'=>'Acceso administrativo restringido.'],403);
            $uuid=trim((string)($_POST['uuid']??''));
            try {
                $this->db->beginTransaction();
                $q=$this->db->prepare('SELECT id_atencion FROM atenciones WHERE uuid=? AND clinica_id=? AND sede_id=? FOR UPDATE');$q->execute([$uuid,$clinic,$branch]);$id=(int)$q->fetchColumn();
                $row=$id?$this->administrativeAttention($clinic,$branch,$id):null;
                if(!$row||$service->context($clinic,$branch,$id)!=='GENERAL')throw new DomainException('Solo se permite gestionar atenciones vigentes de Medicina General.');
                $this->db->commit();
            }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();$this->json(['success'=>false,'message'=>$e instanceof DomainException?$e->getMessage():'No se pudo abrir la atención administrativa.'],409);}
            $this->json(['success'=>true]);
        }
        if(!in_array('ADMIN_CLINICA',$service->access($clinic,$branch,$user),true)||!$doctor||!$this->isGeneralDoctor($clinic,(int)$doctor['id_profesional']))$this->json(['success'=>false,'message'=>'Vincule su cuenta a una ficha médica de Medicina General habilitada.'],403);
        $new=(int)$doctor['id_profesional'];$uuid=trim((string)($_POST['uuid']??''));
        try {
            $this->db->beginTransaction();
            $q=$this->db->prepare("SELECT a.id_atencion,a.profesional_id,a.estado,c.fecha_cita,e.codigo FROM atenciones a JOIN citas c ON c.id_cita=a.cita_id AND c.clinica_id=a.clinica_id AND c.sede_id=a.sede_id JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=c.clinica_id AND pm.sede_id=c.sede_id JOIN especialidades e ON e.id_especialidad=pm.especialidad_id AND e.clinica_id=a.clinica_id WHERE a.uuid=? AND a.clinica_id=? AND a.sede_id=? AND a.tipo_atencion='CONSULTA_EXTERNA' FOR UPDATE");
            $q->execute([$uuid,$clinic,$branch]);$row=$q->fetch(PDO::FETCH_ASSOC);
            $today=(new DateTimeImmutable('today',new DateTimeZone('America/Lima')))->format('Y-m-d');
            if(!$row||$row['codigo']!=='MEDGEN'||$row['fecha_cita']!==$today||!in_array($row['estado'],['ABIERTA','EN_ATENCION'],true))throw new DomainException('Solo puede asumir atenciones vigentes de Medicina General de hoy.');
            $id=(int)$row['id_atencion'];$old=(int)$row['profesional_id'];
            if($old!==$new){
                if($this->hasClinicalRecords($clinic,$id))throw new DomainException('Ya existe documentación clínica. No se puede cambiar su autor mediante esta operación.');
                $this->db->prepare('UPDATE atenciones SET profesional_id=? WHERE id_atencion=? AND clinica_id=? AND sede_id=?')->execute([$new,$id,$clinic,$branch]);
                $this->db->prepare("INSERT INTO audit_logs (clinica_id,sede_id,user_id,action,module,entity,entity_id,old_values,new_values) VALUES (?,?,?,'REASIGNAR','CONSULTA_EXTERNA','ATENCION',?,?,?)")->execute([$clinic,$branch,$user,$id,json_encode(['profesional_id'=>$old]),json_encode(['profesional_id'=>$new])]);
            }
            $this->db->commit();
        } catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();$this->json(['success'=>false,'message'=>$e instanceof DomainException?$e->getMessage():'No se pudo reasignar la atención.'],409);}
        $this->json(['success'=>true]);
    }

    public function guardarAtencion(): void
    {
        $this->requireAuthenticated(true);
        $clinicaId = $this->clinicId();
        $sedeId = $this->branchId();
        $userId = (int) ($_SESSION['usuario_id'] ?? 0);

        $rawJson = file_get_contents('php://input');
        $payload = json_decode($rawJson, true);
        if (!is_array($payload)) {
            $payload = $_POST;
        }

        $uuid = trim((string) ($payload['uuid'] ?? ''));
        $estadoFinal = trim((string) ($payload['estado_final'] ?? 'EN_ATENCION'));
        if (!in_array($estadoFinal, ['EN_ATENCION', 'FINALIZADA'], true)) {
            $estadoFinal = 'EN_ATENCION';
        }

        if ($uuid === '') {
            $this->json(['success' => false, 'message' => 'Atención médica no identificada.'], 400);
        }
        $stmt = $this->db->prepare("
            SELECT a.id_atencion, a.paciente_id, a.cita_id, a.profesional_id, a.estado
            FROM atenciones a
            WHERE a.uuid = :uuid AND a.clinica_id = :clinica_id AND a.sede_id = :sede_id AND a.tipo_atencion = 'CONSULTA_EXTERNA'
            LIMIT 1
        ");
        $stmt->execute([':uuid' => $uuid, ':clinica_id' => $clinicaId, ':sede_id' => $sedeId]);
        $atencion = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$atencion) {
            $this->json(['success' => false, 'message' => 'Atención no encontrada.'], 404);
        }
        $clinical = new AtencionEspecializadaService($this->db);
        $roles=$clinical->access($clinicaId,$sedeId,$userId);
        $professional=$clinical->professional($clinicaId,$sedeId,$userId,(int)$atencion['profesional_id']);
        if(!$roles) $this->json(['success'=>false,'message'=>'Acceso restringido.'],403);
        $adminGeneral = $this->canManageGeneral(in_array('ADMIN_CLINICA',$roles,true),$clinical,$clinicaId,$sedeId,(int)$atencion['id_atencion']);
        if(!$professional && !$adminGeneral) $this->json(['success'=>false,'message'=>'Atención no autorizada.'],403);
        if(!$professional && $estadoFinal==='FINALIZADA') $this->json(['success'=>false,'message'=>'La finalización clínica requiere la validación del profesional responsable. Guarda la atención para su revisión.'],403);
        $atencionId = (int) $atencion['id_atencion'];
        $pacienteId = (int) $atencion['paciente_id'];
        $citaId = $atencion['cita_id'] ? (int) $atencion['cita_id'] : null;
        $profesionalId = (int)$atencion['profesional_id'];
        $now = (new DateTimeImmutable('now', new DateTimeZone('America/Lima')))->format('Y-m-d H:i:s');

        try {
            $this->db->beginTransaction();
            $lock=$this->db->prepare("SELECT estado,profesional_id FROM atenciones WHERE id_atencion=? AND clinica_id=? AND sede_id=? AND tipo_atencion='CONSULTA_EXTERNA' FOR UPDATE");
            $lock->execute([$atencionId,$clinicaId,$sedeId]);$locked=$lock->fetch(PDO::FETCH_ASSOC);
            if(!$locked || $locked['estado']!=='EN_ATENCION' || (int)$locked['profesional_id']!==$profesionalId) throw new DomainException('La atención ya no está disponible para modificaciones.');
            $context=$clinical->context($clinicaId,$sedeId,$atencionId);
            if(!$professional && !$this->canManageGeneral(in_array('ADMIN_CLINICA',$roles,true),$clinical,$clinicaId,$sedeId,$atencionId))throw new DomainException('Atención general no autorizada.');
            $allowed=$clinical->allowed($clinicaId,$profesionalId,$context);
            if($context!=='GENERAL'&&!$allowed)throw new DomainException('La especialidad de la atención no está autorizada para este profesional.');
            foreach(['signos_vitales','consulta_medica','diagnosticos','receta_detalles','procedimientos','interconsultas','especializados'] as $key)if(!array_key_exists($key,$payload)||!is_array($payload[$key]))throw new DomainException('Formulario incompleto.');
            if($estadoFinal==='FINALIZADA' && trim((string)($payload['consulta_medica']['motivo_consulta']??''))==='')throw new DomainException('El motivo de consulta es obligatorio.');
            if($payload['receta_detalles'] && !$adminGeneral && ($context==='PSICOLOGIA'||preg_match('/psicolog/i',(string)$professional['tipo_profesional'])||!in_array(strtoupper((string)$professional['colegio_profesional']),['CMP','COP'],true)))throw new DomainException('El profesional no está autorizado para prescribir medicamentos.');
            $clinical->save($clinicaId,$sedeId,$atencionId,$profesionalId,$userId,$allowed,$payload['especializados']);

            $sv = $payload['signos_vitales'] ?? [];
            if (is_array($sv) && $sv) {
                require_once __DIR__.'/../Services/SignosVitalesService.php';
                $vitalService = new SignosVitalesService($this->db);
                $vitalService->save($clinicaId, $sedeId, $atencionId, $sv, $userId, $vitalService->employee($clinicaId, $sedeId, $userId), false);
            }

            $this->persistConsultation($clinicaId,$sedeId,$atencionId,$profesionalId,$userId,$payload['consulta_medica'],!$professional,$now);

            $diagnosticos = $payload['diagnosticos'] ?? [];
            if (is_array($diagnosticos)) {

                $stmtDelDiag = $this->db->prepare("DELETE FROM atencion_diagnostico WHERE atencion_id = ? AND clinica_id = ?");
                $stmtDelDiag->execute([$atencionId, $clinicaId]);

                $stmtInsDiag = $this->db->prepare("
                    INSERT INTO atencion_diagnostico (
                        clinica_id, atencion_id, diagnostico_id, tipo, principal, observacion
                    ) VALUES (?, ?, ?, ?, ?, ?)
                ");

                foreach ($diagnosticos as $d) {
                    $diagId = (int)($d['diagnostico_id'] ?? 0);
                    $check=$this->db->prepare('SELECT id_diagnostico FROM diagnosticos_cie10 WHERE id_diagnostico=? AND (clinica_id=? OR clinica_id IS NULL) AND estado=1');$check->execute([$diagId,$clinicaId]);if(!$check->fetchColumn())throw new DomainException('Diagnóstico no autorizado o inexistente.');
                    $tipo = in_array(($d['tipo'] ?? ''), ['PRESUNTIVO', 'DEFINITIVO', 'REPETITIVO'], true) ? $d['tipo'] : 'PRESUNTIVO';
                    $principal = !empty($d['principal']) ? 1 : 0;
                    $obs = trim((string)($d['observacion'] ?? ''));
                    $stmtInsDiag->execute([$clinicaId, $atencionId, $diagId, $tipo, $principal, $obs]);
                }
            }

            $recetaItems = $payload['receta_detalles'] ?? [];
            if (is_array($recetaItems)) {
                $stmtCheckRec = $this->db->prepare("SELECT id_receta FROM recetas WHERE atencion_id = ? AND clinica_id = ? AND estado <> 'ANULADA' LIMIT 1");
                $stmtCheckRec->execute([$atencionId, $clinicaId]);
                $recetaId = $stmtCheckRec->fetchColumn();
                if ($recetaId) { $q=$this->db->prepare("SELECT estado FROM recetas WHERE id_receta=? FOR UPDATE");$q->execute([$recetaId]);if($q->fetchColumn()!=='PENDIENTE')throw new DomainException('La receta ya fue procesada y no puede modificarse.'); }
                if (!$recetaId && $recetaItems) {
                    $stmtInsRec = $this->db->prepare("
                        INSERT INTO recetas (clinica_id, sede_id, atencion_id, paciente_id, profesional_id, fecha, estado)
                        VALUES (?, ?, ?, ?, ?, ?, 'PENDIENTE')
                    ");
                    $stmtInsRec->execute([$clinicaId, $sedeId, $atencionId, $pacienteId, $profesionalId, $now]);
                    $recetaId = (int) $this->db->lastInsertId();
                }

                $stmtDelRD = $this->db->prepare("DELETE FROM receta_detalle WHERE receta_id = ? AND clinica_id = ?");
                if($recetaId) $stmtDelRD->execute([$recetaId, $clinicaId]);
                if($recetaId && !$recetaItems) $this->db->prepare("UPDATE recetas SET estado='ANULADA' WHERE id_receta=? AND clinica_id=?")->execute([$recetaId,$clinicaId]);

                $stmtInsRD = $this->db->prepare("
                    INSERT INTO receta_detalle (
                        clinica_id, receta_id, medicamento_id, cantidad, dosis, frecuencia, via_administracion, duracion, indicaciones
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                foreach ($recetaItems as $item) {
                    $medicamentoId = (int)($item['medicamento_id'] ?? 0);
                    $check=$this->db->prepare('SELECT id_medicamento FROM medicamentos WHERE id_medicamento=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL');$check->execute([$medicamentoId,$clinicaId]);if(!$check->fetchColumn())throw new DomainException('Medicamento no autorizado o inexistente.');
                    $rawCantidad=$item['cantidad']??null; if(!is_numeric($rawCantidad)||(float)$rawCantidad<=0||(float)$rawCantidad>99999999.99)throw new DomainException('Cantidad de medicamento inválida.');$cantidad=(float)$rawCantidad;
                    $dosis = trim((string)($item['dosis'] ?? ''));
                    if($dosis===''||trim((string)($item['frecuencia']??''))==='')throw new DomainException('Completa la dosis y frecuencia de cada medicamento.');
                    $frecuencia = trim((string)($item['frecuencia'] ?? ''));
                    $via = trim((string)($item['via_administracion'] ?? 'Oral'));
                    $duracion = trim((string)($item['duracion'] ?? ''));
                    $ind = trim((string)($item['indicaciones'] ?? ''));

                    $stmtInsRD->execute([
                        $clinicaId,
                        $recetaId,
                        $medicamentoId,
                        $cantidad,
                        $dosis,
                        $frecuencia,
                        $via,
                        $duracion,
                        $ind
                    ]);
                }
            }

            $procedimientos = $payload['procedimientos'] ?? [];
            if (is_array($procedimientos)) {
                $executed=$this->db->prepare('SELECT COUNT(*) FROM atencion_procedimiento WHERE atencion_id=? AND clinica_id=? AND realizado_por IS NOT NULL');$executed->execute([$atencionId,$clinicaId]);
                if((int)$executed->fetchColumn()>0)throw new DomainException('La atención contiene procedimientos ejecutados; requiere revisión antes de modificar sus órdenes.');
                $stmtDelProc = $this->db->prepare("DELETE FROM atencion_procedimiento WHERE atencion_id = ? AND clinica_id = ?");
                $stmtDelProc->execute([$atencionId, $clinicaId]);

                $stmtInsProc = $this->db->prepare("
                    INSERT INTO atencion_procedimiento (
                        clinica_id, atencion_id, procedimiento_id, cantidad, precio, observacion
                    ) VALUES (?, ?, ?, ?, ?, ?)
                ");

                foreach ($procedimientos as $proc) {
                    $procId = (int)($proc['procedimiento_id'] ?? 0);
                    $check=$this->db->prepare('SELECT PrecioUnitario FROM procedimientos WHERE id_procedimiento=? AND clinica_id=? AND estado=1');$check->execute([$procId,$clinicaId]);$price=$check->fetchColumn();if($price===false||!is_numeric($price)||(float)$price<0)throw new DomainException('Procedimiento o precio inválido.');
                    $rawCantidad=$proc['cantidad']??null;if(!is_numeric($rawCantidad)||(float)$rawCantidad<=0||(float)$rawCantidad>99999999.99)throw new DomainException('Cantidad de procedimiento inválida.');$cant=(float)$rawCantidad;
                    $obs = trim((string)($proc['observacion'] ?? ''));
                    $stmtInsProc->execute([$clinicaId, $atencionId, $procId, $cant, $price, $obs]);
                }
            }

            // Older clients must not erase supplies by omitting the key.
            if (array_key_exists('insumos', $payload)) {
                if (!is_array($payload['insumos'])) throw new DomainException('Detalle de insumos inválido.');
                (new AtencionInsumosService($this->db))->save($clinicaId,$sedeId,$atencionId,$userId,$payload['insumos']);
            }
            $this->saveInterconsultas($clinicaId,$atencionId,$profesionalId,$payload['interconsultas']);
            require_once __DIR__.'/../Services/HospitalizacionOrdenService.php';
            $hospitalAuthorized = (bool)$professional && $context!=='PSICOLOGIA' && strtoupper((string)$professional['colegio_profesional'])==='CMP';
            $hospitalIssued = (new HospitalizacionOrdenService($this->db))->save($clinicaId,$sedeId,$atencionId,$profesionalId,$userId,$hospitalAuthorized,$estadoFinal==='FINALIZADA',array_key_exists('hospitalizacion',$payload),$payload['hospitalizacion']??null);
            if ($estadoFinal === 'FINALIZADA') {
                (new AtencionInsumosService($this->db))->consume($clinicaId,$sedeId,$atencionId,$userId);
                $stmtUpdAtencion = $this->db->prepare("
                    UPDATE atenciones 
                    SET estado = 'FINALIZADA', fecha_egreso = ? 
                    WHERE id_atencion = ? AND clinica_id = ?
                ");
                $stmtUpdAtencion->execute([$now, $atencionId, $clinicaId]);

                if ($citaId) {
                    $stmtUpdCita = $this->db->prepare("UPDATE citas SET estado = 'ATENDIDA' WHERE id_cita = ? AND clinica_id = ?");
                    $stmtUpdCita->execute([$citaId, $clinicaId]);
                }
            } else {
                $stmtUpdAtencion = $this->db->prepare("
                    UPDATE atenciones 
                    SET estado = 'EN_ATENCION' 
                    WHERE id_atencion = ? AND clinica_id = ? AND estado != 'FINALIZADA'
                ");
                $stmtUpdAtencion->execute([$atencionId, $clinicaId]);
            }

            $audit=$this->db->prepare("INSERT INTO clinical_access_logs (clinica_id,sede_id,user_id,paciente_id,atencion_id,action,reason,ip,user_agent) VALUES (?,?,?,?,?,'VIEW',?,?,?)");
            // The existing audit enum only supports access. Record access with explicit reason; writer is also stored in specialized and vital records.
            $audit->execute([$clinicaId,$sedeId,$userId,$pacienteId,$atencionId,'Acceso durante guardado '.$estadoFinal,substr($_SERVER['REMOTE_ADDR']??'',0,45),substr($_SERVER['HTTP_USER_AGENT']??'',0,1000)]);
            $this->db->commit();

            $msg = ($estadoFinal === 'FINALIZADA')
                ? ($hospitalIssued ? 'Atención finalizada y orden de hospitalización generada correctamente.' : '¡Atención médica finalizada con éxito!')
                : 'Atención médica guardada correctamente.';

            $this->json([
                'success' => true,
                'message' => $msg,
                'data' => [
                    'estado' => $estadoFinal,
                    'atencion_id' => $atencionId
                ]
            ]);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('Error guardando atención médica: ' . $e->getMessage());
            $this->json(['success'=>false,'message'=>$e instanceof DomainException?$e->getMessage():'No se pudo guardar la atención médica. Revisa el registro de errores del servidor.'],$e instanceof DomainException?422:500);
        }
    }

    private function loadInterconsultas(int $clinic,int $attention): array
    {
        $q=$this->db->prepare("SELECT i.id_interconsulta,i.especialidad_solicitada_id AS especialidad_id,e.nombre AS especialidad_nombre,i.prioridad_id,p.nombre AS prioridad_nombre,i.motivo,i.resumen_clinico,i.estado,i.medico_responde_id,i.respuesta,i.fecha_solicitud,i.fecha_respuesta FROM interconsultas i JOIN especialidades e ON e.id_especialidad=i.especialidad_solicitada_id AND e.clinica_id=i.clinica_id LEFT JOIN prioridades_atencion p ON p.id_prioridad=i.prioridad_id WHERE i.clinica_id=? AND i.atencion_id=? AND i.estado<>'CANCELADA' ORDER BY i.id_interconsulta");$q->execute([$clinic,$attention]);return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    private function saveInterconsultas(int $clinic,int $attention,int $professional,array $items): void
    {
        $old=[];foreach($this->loadInterconsultas($clinic,$attention) as $row)$old[(int)$row['id_interconsulta']]=$row;
        foreach($items as $item){$id=(int)($item['id_interconsulta']??0);$esp=(int)($item['especialidad_id']??0);$prio=(int)($item['prioridad_id']??0);$motivo=trim((string)($item['motivo']??''));$resumen=trim((string)($item['resumen_clinico']??''));
            if($id && !isset($old[$id]))throw new DomainException('Interconsulta inválida.');
            if($id && ($old[$id]['estado']!=='PENDIENTE'||!empty($old[$id]['medico_responde_id']))){unset($old[$id]);continue;}
            $q=$this->db->prepare('SELECT id_especialidad FROM especialidades WHERE id_especialidad=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL');$q->execute([$esp,$clinic]);if(!$q->fetchColumn()||$motivo==='')throw new DomainException('Especialidad o motivo de interconsulta inválido.');
            $q=$this->db->prepare('SELECT id_prioridad FROM prioridades_atencion WHERE id_prioridad=? AND estado=1');$q->execute([$prio]);if(!$q->fetchColumn())throw new DomainException('Prioridad de interconsulta inválida.');
            if($id){$this->db->prepare("UPDATE interconsultas SET especialidad_solicitada_id=?,prioridad_id=?,motivo=?,resumen_clinico=? WHERE id_interconsulta=? AND clinica_id=? AND atencion_id=? AND estado='PENDIENTE' AND medico_responde_id IS NULL")->execute([$esp,$prio,$motivo,$resumen,$id,$clinic,$attention]);unset($old[$id]);}
            else $this->db->prepare("INSERT INTO interconsultas (clinica_id,atencion_id,especialidad_solicitada_id,medico_solicitante_id,prioridad_id,motivo,resumen_clinico,estado) VALUES (?,?,?,?,?,?,?,'PENDIENTE')")->execute([$clinic,$attention,$esp,$professional,$prio,$motivo,$resumen]);
        }
        foreach($old as $id=>$row)if($row['estado']==='PENDIENTE')$this->db->prepare("UPDATE interconsultas SET estado='CANCELADA' WHERE id_interconsulta=? AND clinica_id=? AND atencion_id=? AND estado='PENDIENTE' AND medico_responde_id IS NULL")->execute([$id,$clinic,$attention]);
    }
}
