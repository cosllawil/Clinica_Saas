<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class PacientesController extends AuthenticatedDashboardController
{
    private const AUTO_DOCUMENT_CODES = [6, 8, 9];
    private const NO_DOCUMENT_CODES = [0, 10];

    private const PATIENT_CATALOGS = [
        'id_idioma' => ['table' => 'idioma', 'label' => 'Idioma materno', 'icon' => 'languages'],
        'id_grado_instruccion' => ['table' => 'grado_instruccion', 'label' => 'Grado de Instrucción', 'icon' => 'graduation-cap'],
        'id_etnia' => ['table' => 'etnia', 'label' => 'Etnia', 'icon' => 'users'],
        'id_religion' => ['table' => 'religion', 'label' => 'Religión', 'icon' => 'book-open'],
    ];

    public static function patientFormCatalogs(PDO $db): array
    {
        $sexos = $db->query("SELECT id_sexo, nombre FROM sexo ORDER BY id_sexo ASC")->fetchAll(PDO::FETCH_ASSOC);
        $estadosCiviles = $db->query("SELECT id_estado_civil, nombre FROM estado_civil ORDER BY id_estado_civil ASC")->fetchAll(PDO::FETCH_ASSOC);
        $patientCatalogs = self::PATIENT_CATALOGS;
        foreach ($patientCatalogs as $field => &$catalog) {
            $table = $catalog['table'];
            $catalog['options'] = $db->query("SELECT `$field` AS id, nombre FROM `$table` ORDER BY nombre ASC, `$field` ASC")->fetchAll(PDO::FETCH_ASSOC);
        }
        unset($catalog);
        return compact('sexos', 'estadosCiviles', 'patientCatalogs');
    }

    public function pacientes(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $filterColumns = [
            'dni' => 'numero_documento',
            'apellido_paterno' => 'apellido_paterno',
            'apellido_materno' => 'apellido_materno',
        ];
        $filters = [];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $whereSql = "p.clinica_id = :clinica_id AND p.sede_id = :sede_id AND p.deleted_at IS NULL";
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];

        foreach ($filterColumns as $key => $column) {
            $value = $_GET[$key] ?? '';
            $value = is_string($value) ? trim($value) : '';
            if ($key === 'dni') {
                $value = preg_replace('/[^0-9]/', '', $value);
                $value = substr($value, 0, 8);
            } else {
                $value = mb_strtoupper(preg_replace("/[^\\p{L}\\p{M}\\s']/u", '', $value) ?? '', 'UTF-8');
            }
            $filters[$key] = trim($value);
            if ($filters[$key] === '') {
                continue;
            }
            $parameter = ':filter_' . $key;
            $whereSql .= " AND p.$column LIKE $parameter";
            $params[$parameter] = '%' . strtr($filters[$key], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $whereSql .= " ESCAPE '!'";
        }

        $hasCriteria = (bool) array_filter($filters, static fn($value) => $value !== '');
        $search = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
        if ($hasCriteria && $search !== '') {
            $conditions = [];
            $pattern = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            foreach ($filterColumns + ['nombres' => 'nombres', 'historia' => 'historia_clinica'] as $key => $column) {
                $parameter = ':search_' . $key;
                $conditions[] = "p.$column LIKE $parameter ESCAPE '!'";
                $params[$parameter] = $pattern;
            }
            $whereSql .= ' AND (' . implode(' OR ', $conditions) . ')';
        }

        $pacientes = [];
        $totalRegistros = 0;
        $totalPaginas = 1;
        if (!$hasCriteria) {
            $page = 1;
            $search = '';
        } else {
            $stmtCount = $db->prepare("SELECT COUNT(*) FROM pacientes p WHERE $whereSql");
            foreach ($params as $key => $value) {
                $stmtCount->bindValue($key, $value);
            }
            $stmtCount->execute();
            $totalRegistros = (int) $stmtCount->fetchColumn();
            $totalPaginas = max(1, ceil($totalRegistros / $limit));
            $page = min($page, (int)$totalPaginas);
            $offset = ($page - 1) * $limit;
            $stmt = $db->prepare("
                SELECT p.*, CASE a.tipo_atencion
                    WHEN 'CONSULTA_EXTERNA' THEN 'Consultorios Externos'
                    WHEN 'EMERGENCIA' THEN 'Emergencia'
                    WHEN 'HOSPITALIZACION' THEN 'Hospitalización'
                    WHEN 'PROCEDIMIENTO' THEN 'Procedimiento'
                    ELSE a.tipo_atencion END AS ultimo_tipo,
                    s.nombre AS ultimo_servicio, a.fecha_ingreso AS ultimo_ingreso
                FROM pacientes p
                LEFT JOIN atenciones a ON a.id_atencion = (
                    SELECT a2.id_atencion FROM atenciones a2
                    WHERE a2.paciente_id = p.id_paciente AND a2.clinica_id = p.clinica_id
                        AND a2.sede_id = p.sede_id AND a2.estado <> 'CANCELADA'
                    ORDER BY a2.fecha_ingreso DESC, a2.id_atencion DESC LIMIT 1
                ) AND a.clinica_id = p.clinica_id AND a.sede_id = p.sede_id
                LEFT JOIN servicios s ON s.id_servicio = a.servicio_id
                    AND s.clinica_id = a.clinica_id AND s.sede_id = a.sede_id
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
        }
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        $activeView = 'paciente';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public static function documentCatalog(PDO $db): array
    {
        $stmtTipo = $db->query("SELECT * FROM tipo_documento ORDER BY id_tipo_documento ASC");
        $tiposDocumento = $stmtTipo->fetchAll(PDO::FETCH_ASSOC);
        foreach ($tiposDocumento as &$tipoDocumento) {
            $codigo = (int) ($tipoDocumento['IdDocIdentidad'] ?? $tipoDocumento['IdDocumento']);
            $tipoDocumento['codigo'] = $codigo;
            $tipoDocumento['autogenerado'] = in_array($codigo, self::AUTO_DOCUMENT_CODES, true);
            $tipoDocumento['sin_documento'] = in_array($codigo, self::NO_DOCUMENT_CODES, true);
            // Mantener los valores históricos que utiliza el registro de pacientes.
            $tipoDocumento['valor'] = match ($codigo) {
                0 => 'SIN_DOCUMENTO',
                1 => 'DNI',
                2 => 'CE',
                3 => 'PASAPORTE',
                default => $tipoDocumento['nombre'],
            };
        }
        unset($tipoDocumento);
        usort($tiposDocumento, static fn(array $a, array $b): int => $a['codigo'] <=> $b['codigo']);
        return $tiposDocumento;
    }

    public static function departamentosCatalog(PDO $db): array
    {
        return $db->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function historia(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        ['sexos' => $sexos, 'estadosCiviles' => $estadosCiviles, 'patientCatalogs' => $patientCatalogs] = self::patientFormCatalogs($db);
        $stmtGrupo = $db->query("SELECT id_grupo_sanguineo, nombre FROM grupo_sanguineo ORDER BY id_grupo_sanguineo ASC");
        $gruposSanguineos = $stmtGrupo->fetchAll(PDO::FETCH_ASSOC);
        $tiposDocumento = self::documentCatalog($db);
        $departamentos = self::departamentosCatalog($db);
        $paciente = null;
        if (empty($_GET['uuid']) && empty($_GET['id'])) {
            require_once __DIR__ . '/../Services/PlanLimitsService.php';
            PlanLimitsService::enforceLimitOrRedirect('pacientes', (int)($_SESSION['clinica_id'] ?? 0), '/Clinica_Saas/pacientes');
        }

        if (!empty($_GET['uuid'])) {
            $stmtPac = $db->prepare("SELECT * FROM pacientes WHERE uuid = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL");
            $stmtPac->execute([$_GET['uuid'], (int)($_SESSION['clinica_id'] ?? 0), (int)($_SESSION['sede_id'] ?? 0)]);
            $paciente = $stmtPac->fetch(PDO::FETCH_ASSOC);
        } elseif (!empty($_GET['id'])) {
            $stmtPac = $db->prepare("SELECT * FROM pacientes WHERE id_paciente = ? AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL");
            $stmtPac->execute([$_GET['id'], (int)($_SESSION['clinica_id'] ?? 0), (int)($_SESSION['sede_id'] ?? 0)]);
            $paciente = $stmtPac->fetch(PDO::FETCH_ASSOC);
        }

        require_once __DIR__ . '/../Services/ReniecService.php';
        $reniecEnabled = ReniecService::provider() !== 'NINGUNO';


        $activeView = 'historia';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    /** Reserva persistente: la PK impide colisiones entre sesiones, clínicas y tipos. */
    private static function reservarCodigoDocumento(PDO $db, int $clinicaId, int $sedeId, int $usuarioId): array
    {
        $insert = $db->prepare('INSERT INTO paciente_documento_reserva (codigo, token_hash, clinica_id, sede_id, usuario_id) VALUES (?, ?, ?, ?, ?)');
        for ($i = 0; $i < 80; $i++) {
            $codigo = (string)random_int(90000000, 99999999);
            $token = bin2hex(random_bytes(32));
            if (self::codigoDocumentoExiste($db, $codigo)) continue;
            try {
                $insert->execute([$codigo, hash('sha256', $token), $clinicaId, $sedeId, $usuarioId]);
                return ['codigo' => $codigo, 'reserva' => $token];
            } catch (PDOException $e) {
                if ((int)($e->errorInfo[1] ?? 0) !== 1062) throw $e;
            }
        }
        throw new RuntimeException('No se pudo reservar un código disponible. Inténtelo nuevamente.');
    }

    private static function codigoDocumentoExiste(PDO $db, string $codigo, int $exceptId = 0): bool
    {
        $check = $db->prepare('SELECT 1 FROM pacientes WHERE (numero_documento = ? OR historia_clinica = ?) AND id_paciente <> ? LIMIT 1');
        $check->execute([$codigo, $codigo, $exceptId]);
        return (bool)$check->fetchColumn();
    }

    private function solicitarCodigoDocumento(PDO $db, int $clinicaId, int $sedeId): void
    {
        $tipo = $_POST['tipo_documento'] ?? '';
        $catalogo = array_column(self::documentCatalog($db), 'autogenerado', 'valor');
        $usuarioId = (int)($_SESSION['usuario_id'] ?? 0);
        if (!is_string($tipo) || empty($catalogo[$tipo]) || $sedeId <= 0 || $usuarioId <= 0) {
            echo json_encode(['success' => false, 'message' => 'No se puede generar un código para este documento.']);
            return;
        }
        try {
            echo json_encode(['success' => true] + self::reservarCodigoDocumento($db, $clinicaId, $sedeId, $usuarioId));
        } catch (Exception $e) {
            error_log('Reserva de documento de paciente: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'No se pudo generar el código. Verifique la instalación del parche e inténtelo nuevamente.']);
        }
    }

    /** Debe ejecutarse dentro de la transacción del guardado. */
    private static function validarReservaDocumento(PDO $db, string $codigo, int $clinicaId, int $sedeId): void
    {
        $token = $_POST['reserva_documento'] ?? '';
        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
            throw new RuntimeException('Genere nuevamente el código del documento antes de guardar.');
        }
        $stmt = $db->prepare('SELECT id_paciente FROM paciente_documento_reserva WHERE codigo = ? AND token_hash = ? AND clinica_id = ? AND sede_id = ? AND usuario_id = ? FOR UPDATE');
        $stmt->execute([$codigo, hash('sha256', $token), $clinicaId, $sedeId, (int)($_SESSION['usuario_id'] ?? 0)]);
        $reserva = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$reserva || $reserva['id_paciente'] !== null) {
            throw new RuntimeException('El código no está disponible. Seleccione nuevamente el tipo de documento.');
        }
    }

    private static function consumirReservaDocumento(PDO $db, string $codigo, int $idPaciente): void
    {
        $stmt = $db->prepare('UPDATE paciente_documento_reserva SET id_paciente = ? WHERE codigo = ? AND id_paciente IS NULL');
        $stmt->execute([$idPaciente, $codigo]);
        if ($stmt->rowCount() !== 1) throw new RuntimeException('No se pudo confirmar el código del documento.');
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
        if (($_POST['accion'] ?? '') === 'reservar_documento') {
            $this->solicitarCodigoDocumento($db, $clinicaId, (int)$sedeId);
            return;
        }
        // Los nombres de tablas y columnas provienen exclusivamente del catálogo fijo.
        $catalogValues = [];
        foreach (self::PATIENT_CATALOGS as $field => $catalog) {
            $value = $_POST[$field] ?? '';
            if ($value === '') {
                $catalogValues[] = null;
                continue;
            }
            if (!is_string($value) || !ctype_digit($value) || strlen($value) > 10 || (float)$value > 4294967295) {
                echo json_encode(['success' => false, 'message' => 'Seleccione una opción válida para ' . $catalog['label'] . '.']);
                return;
            }
            $table = $catalog['table'];
            $check = $db->prepare("SELECT 1 FROM `$table` WHERE `$field` = ?");
            $check->execute([$value]);
            if (!$check->fetchColumn()) {
                echo json_encode(['success' => false, 'message' => 'Seleccione una opción válida para ' . $catalog['label'] . '.']);
                return;
            }
            $catalogValues[] = (int)$value;
        }
        $fechaNacimiento = $_POST['fecha_nacimiento'] ?? '';
        $hoyPaciente = new DateTimeImmutable('today', new DateTimeZone('America/Lima'));
        $nacimientoPaciente = is_string($fechaNacimiento) ? DateTimeImmutable::createFromFormat('!Y-m-d', $fechaNacimiento, $hoyPaciente->getTimezone()) : false;
        if (!$nacimientoPaciente || $nacimientoPaciente->format('Y-m-d') !== $fechaNacimiento || $fechaNacimiento < '1000-01-01' || $nacimientoPaciente > $hoyPaciente) {
            echo json_encode(['success'=>false,'message'=>'Por favor, ingresa una fecha de nacimiento válida que no sea futura.']); return;
        }
        $menorDeEdad = $nacimientoPaciente->diff($hoyPaciente)->y < 18;
        $tutorPermitido = $menorDeEdad;
        $tutor = [];
        foreach (['tutor_tipo_documento', 'tutor_numero_documento', 'tutor_nombres', 'tutor_apellido_paterno', 'tutor_apellido_materno', 'tutor_fecha_nacimiento'] as $field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) { echo json_encode(['success'=>false,'message'=>'Datos de madre o tutor inválidos.']); return; }
            $tutor[$field] = trim($value);
        }
        if (!$tutorPermitido && array_filter($tutor, static fn($value) => $value !== '')) {
            echo json_encode(['success'=>false,'message'=>'Los datos de la madre o tutor solo se registran para pacientes menores de edad.']); return;
        }
        if ($tutorPermitido) {
            $camposObligatoriosTutor = [
                'tutor_tipo_documento' => 'Tipo de Documento',
                'tutor_numero_documento' => 'Número de Documento',
                'tutor_fecha_nacimiento' => 'Fecha de Nacimiento',
                'tutor_nombres' => 'Nombres',
                'tutor_apellido_paterno' => 'Apellido Paterno',
                'tutor_apellido_materno' => 'Apellido Materno',
            ];
            foreach ($camposObligatoriosTutor as $field => $label) {
                if ($tutor[$field] === '') {
                    echo json_encode(['success' => false, 'message' => 'Por favor, completa el campo ' . $label . ' de la madre o tutor.']);
                    return;
                }
            }
        }
        $tipoTutor = $tutor['tutor_tipo_documento'];
        $numeroTutor = $tutor['tutor_numero_documento'];
        if ($tipoTutor !== '') {
            $types = $db->query('SELECT * FROM tipo_documento')->fetchAll(PDO::FETCH_ASSOC);
            $codes = array_map(static fn($row) => (string)($row['IdDocIdentidad'] ?? $row['IdDocumento']), $types);
            if (!in_array($tipoTutor, $codes, true)) { echo json_encode(['success'=>false,'message'=>'Tipo de documento de madre o tutor inválido.']); return; }
        }
        if (($numeroTutor !== '' && $tipoTutor === '') || ($tipoTutor === '1' && !preg_match('/^[0-9]{8}$/D', $numeroTutor)) || ($numeroTutor !== '' && !preg_match('/^[\p{L}0-9\-]{1,20}$/uD', $numeroTutor))) {
            echo json_encode(['success'=>false,'message'=>'Verifique el documento de la madre o tutor.']); return;
        }
        foreach (['tutor_nombres'=>120,'tutor_apellido_paterno'=>80,'tutor_apellido_materno'=>80] as $field=>$max) {
            $value = $tutor[$field];
            if ($value !== '' && (mb_strlen($value)>$max || !preg_match("/^[\p{L}\p{M} '\x{2019}-]+$/uD", $value))) { echo json_encode(['success'=>false,'message'=>'Verifique los nombres y apellidos de la madre o tutor.']); return; }
            $tutor[$field] = mb_strtoupper($value, 'UTF-8');
        }
        $fechaTutor = $tutor['tutor_fecha_nacimiento'];
        if ($fechaTutor !== '') {
            $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $fechaTutor, $hoyPaciente->getTimezone());
            if (!$fecha || $fecha->format('Y-m-d') !== $fechaTutor || $fechaTutor < '1000-01-01' || $fecha > $hoyPaciente) {
                echo json_encode(['success'=>false,'message'=>'Verifique la fecha de nacimiento de la madre o tutor.']); return;
            }
        }
        $tutorValues = array_map(static fn($value) => $value === '' ? null : $value, array_values($tutor));
        // Los campos ocultos no deben borrar un representante ya registrado al editar.
        $tutorAssignments = implode(', ', array_map(static fn($field) => $field . ($tutorPermitido ? ' = ?' : ' = COALESCE(?, ' . $field . ')'), array_keys($tutor)));
        $tipoDoc = $_POST['tipo_documento'] ?? '';
        $numDoc = $_POST['numero_documento'] ?? '';
        $tiposPermitidos = array_column(self::documentCatalog($db), null, 'valor');
        if (!is_string($tipoDoc) || !isset($tiposPermitidos[$tipoDoc])) {
            echo json_encode(['success' => false, 'message' => 'Seleccione un tipo de documento válido.']);
            return;
        }
        $codigoTipo = (int)$tiposPermitidos[$tipoDoc]['codigo'];
        $documentoAutomatico = $tiposPermitidos[$tipoDoc]['autogenerado'];
        $patronDocumento = match (true) {
            $codigoTipo === 1 || $documentoAutomatico => '/^[0-9]{8}$/D',
            $codigoTipo === 2 || $codigoTipo >= 4 => '/^[0-9]{1,20}$/D',
            $codigoTipo === 3 => '/^[a-zA-Z0-9]{1,20}$/D',
            default => '/^[a-zA-Z0-9+\-]{1,20}$/D',
        };
        $sinDocumento = $tiposPermitidos[$tipoDoc]['sin_documento'];
        if (!$sinDocumento && (!is_string($numDoc) || !preg_match($patronDocumento, trim($numDoc)))) {
            echo json_encode(['success' => false, 'message' => 'Verifique el número de documento según el tipo seleccionado.']);
            return;
        }
        $numDoc = $sinDocumento ? null : trim($numDoc);
        $historiaClinica = $_POST['numero_historia'] ?? '';

        if (empty($historiaClinica)) $historiaClinica = $numDoc;
        $nombres = $_POST['nombres'] ?? '';
        $apePaterno = $_POST['apellido_paterno'] ?? '';
        $apeMaterno = $_POST['apellido_materno'] ?? '';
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
        $observaciones = $_POST['observaciones'] ?? '';
        if (!is_string($observaciones) || mb_strlen($observaciones, 'UTF-8') > 500) {
            echo json_encode(['success' => false, 'message' => 'Observaciones debe contener como máximo 500 caracteres.']);
            return;
        }
        $observaciones = trim($observaciones);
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
            $db->beginTransaction();
            $consumirReserva = $documentoAutomatico;
            if ($isUpdate) {
                if (!empty($postUuid)) {
                    $whereClause = "uuid = ?";
                    $identifier = $postUuid;
                } else {
                    $whereClause = "id_paciente = ?";
                    $identifier = $postId;
                }

                $actual = $db->prepare("SELECT id_paciente, tipo_documento, numero_documento, historia_clinica FROM pacientes WHERE $whereClause AND clinica_id = ? AND sede_id = ? AND deleted_at IS NULL FOR UPDATE");
                $actual->execute([$identifier, $clinicaId, $sedeId]);
                $pacienteActual = $actual->fetch(PDO::FETCH_ASSOC);
                if (!$pacienteActual) throw new RuntimeException('Paciente no encontrado.');
                $idPacienteActual = (int)$pacienteActual['id_paciente'];
                if ($sinDocumento) $historiaClinica = $pacienteActual['historia_clinica'];
                if ($documentoAutomatico) {
                    $originalAutomatico = !empty($tiposPermitidos[$pacienteActual['tipo_documento']]['autogenerado']);
                    if ($originalAutomatico && preg_match('/^[0-9]{8}$/D', (string)$pacienteActual['numero_documento'])) {
                        // No cambiar el identificador asignado al editar.
                        $numDoc = (string)$pacienteActual['numero_documento'];
                        $consumirReserva = false;
                    } else {
                        self::validarReservaDocumento($db, $numDoc, $clinicaId, (int)$sedeId);
                        if (self::codigoDocumentoExiste($db, $numDoc, $idPacienteActual)) throw new RuntimeException('El código ya existe. Seleccione nuevamente el tipo de documento.');
                    }
                    $historiaClinica = $pacienteActual['historia_clinica'];
                }

                if ($fotoPath) {
                    $stmt = $db->prepare("UPDATE pacientes SET historia_clinica = ?, tipo_documento = ?, numero_documento = ?, nombres = ?, apellido_paterno = ?, apellido_materno = ?, fecha_nacimiento = ?, sexo = ?, estado_civil = ?, id_idioma = ?, id_grado_instruccion = ?, id_etnia = ?, id_religion = ?, $tutorAssignments, celular = ?, telefono = ?, correo = ?, direccion = ?, observaciones = ?, departamento = ?, provincia = ?, distrito = ?, ubigeo = ?, grupo_sanguineo = ?, factor_rh = ?, foto = ? WHERE $whereClause AND clinica_id = ? AND sede_id = ?");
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
                        ...$catalogValues,
                        ...$tutorValues,
                        $celular,
                        $telefono,
                        $correo,
                        $direccion,
                        $observaciones,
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
                    $stmt = $db->prepare("UPDATE pacientes SET historia_clinica = ?, tipo_documento = ?, numero_documento = ?, nombres = ?, apellido_paterno = ?, apellido_materno = ?, fecha_nacimiento = ?, sexo = ?, estado_civil = ?, id_idioma = ?, id_grado_instruccion = ?, id_etnia = ?, id_religion = ?, $tutorAssignments, celular = ?, telefono = ?, correo = ?, direccion = ?, observaciones = ?, departamento = ?, provincia = ?, distrito = ?, ubigeo = ?, grupo_sanguineo = ?, factor_rh = ? WHERE $whereClause AND clinica_id = ? AND sede_id = ?");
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
                        ...$catalogValues,
                        ...$tutorValues,
                        $celular,
                        $telefono,
                        $correo,
                        $direccion,
                        $observaciones,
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
                if ($consumirReserva) self::consumirReservaDocumento($db, $numDoc, $idPacienteActual);
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Paciente actualizado correctamente.']);
            } else {
                require_once __DIR__ . '/../Services/PlanLimitsService.php';
                if (!PlanLimitsService::canAddPaciente((int)$clinicaId)) {
                    $db->rollBack();
                    echo json_encode(['success' => false, 'message' => 'Ha alcanzado el límite de pacientes permitido por su plan actual.']);
                    return;
                }

                // Serializar el correlativo de afiliación por clínica; el ID lo asigna AUTO_INCREMENT.
                if ($documentoAutomatico) {
                    self::validarReservaDocumento($db, $numDoc, $clinicaId, (int)$sedeId);
                    if (self::codigoDocumentoExiste($db, $numDoc)) throw new RuntimeException('El código ya existe. Seleccione nuevamente el tipo de documento.');
                    $historiaClinica = $numDoc;
                }
                $lockClinica = $db->prepare('SELECT id_clinica FROM clinicas WHERE id_clinica = ? FOR UPDATE');
                $lockClinica->execute([$clinicaId]);
                if (!$lockClinica->fetchColumn()) throw new RuntimeException('Clínica no válida.');
                $stmtAfiliacion = $db->prepare("SELECT COALESCE(MAX(numero_afiliacion), 0) + 1 FROM pacientes WHERE clinica_id = ?");
                $stmtAfiliacion->execute([$clinicaId]);
                $numeroAfiliacion = (int)$stmtAfiliacion->fetchColumn();

                if ($sinDocumento) {
                    // Reutilizar la reserva única existente para la historia, sin asignar documento.
                    $reservaHistoria = self::reservarCodigoDocumento($db, $clinicaId, (int)$sedeId, (int)($_SESSION['usuario_id'] ?? 0));
                    $historiaClinica = $reservaHistoria['codigo'];
                }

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

                $stmt = $db->prepare("INSERT INTO pacientes (clinica_id, sede_id, uuid, numero_afiliacion, historia_clinica, tipo_documento, numero_documento, nombres, apellido_paterno, apellido_materno, fecha_nacimiento, sexo, estado_civil, id_idioma, id_grado_instruccion, id_etnia, id_religion, tutor_tipo_documento, tutor_numero_documento, tutor_nombres, tutor_apellido_paterno, tutor_apellido_materno, tutor_fecha_nacimiento, celular, telefono, correo, direccion, observaciones, departamento, provincia, distrito, ubigeo, grupo_sanguineo, factor_rh, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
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
                    ...$catalogValues,
                        ...$tutorValues,
                    $celular,
                    $telefono,
                    $correo,
                    $direccion,
                    $observaciones,
                    $departamento,
                    $provincia,
                    $distrito,
                    $ubigeo,
                    $grupoSanguineo,
                    $factorRh,
                    $fotoPath
                ]);
                $idPacienteCreado = $db->lastInsertId();
                if ($consumirReserva) self::consumirReservaDocumento($db, $numDoc, (int)$idPacienteCreado);
                if ($sinDocumento) self::consumirReservaDocumento($db, $historiaClinica, (int)$idPacienteCreado);
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Paciente guardado correctamente.', 'id_paciente' => $idPacienteCreado]);
            }
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            if (strpos($e->getMessage(), '1062 Duplicate entry') !== false) {
                echo json_encode(['success' => false, 'message' => 'El Número de Documento o Historia Clínica ya se encuentra registrado en el sistema para otro paciente.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al guardar paciente: ' . $e->getMessage()]);
            }
        }
    }

    public function consultaDNI(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, no-store');
        require_once __DIR__ . '/../Services/ReniecService.php';
        try {
            if (!str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) throw new DomainException('Formato de consulta inválido.');
            $input = json_decode(file_get_contents('php://input'), true);
            $dni = $input['dni'] ?? '';
            if (!is_string($dni)) throw new DomainException('DNI inválido.');
            $response = ReniecService::consultarDNI($dni);
            if (!$response) throw new DomainException('No se encontraron datos o el proveedor no está disponible.');
            $payload=json_decode($response,true,512,JSON_THROW_ON_ERROR);
            unset($payload['data']['result']['imagenes']['firma'],$payload['data']['result']['imagenes']['huella_derecha']);
            if (($input['tutor'] ?? false) === true) {
                $result = $payload['data']['result'] ?? [];
                $payload = ['success' => true, 'data' => ['result' => array_intersect_key($result, array_flip(['preNombres','apePaterno','apeMaterno','feNacimiento']))]];
            }
            echo json_encode($payload,JSON_THROW_ON_ERROR);
        } catch (DomainException $e) {
            echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
        } catch (Throwable $e) {
            echo json_encode(['success'=>false,'message'=>'No se pudo consultar el proveedor.']);
        }
    }

    public function fichaAfiliacionAjax(): void
    {
        if (empty($_SESSION['clinica_id'])) {
            AccessResponse::deny(403, 'No tienes permiso para esta operación.');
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
        $stmtPaciente = $db->prepare("SELECT p.*, d.nombre AS departamento_nombre, pr.nombre AS provincia_nombre, di.nombre AS distrito_nombre, gs.nombre AS grupo_sanguineo_nombre, et.nombre AS etnia_nombre, re.nombre AS religion_nombre, idi.nombre AS idioma_nombre
            FROM pacientes p
            LEFT JOIN departamentos d ON d.id = p.departamento
            LEFT JOIN provincias pr ON pr.id = p.provincia
            LEFT JOIN distritos di ON di.id = p.distrito
            LEFT JOIN grupo_sanguineo gs ON gs.id_grupo_sanguineo = p.grupo_sanguineo
            LEFT JOIN etnia et ON et.id_etnia = p.id_etnia
            LEFT JOIN religion re ON re.id_religion = p.id_religion
            LEFT JOIN idioma idi ON idi.id_idioma = p.id_idioma
            WHERE p.$whereClause AND p.clinica_id = ? AND p.sede_id = ? AND p.deleted_at IS NULL");
        $stmtPaciente->execute([$identifier, $clinicaId, (int)($_SESSION['sede_id'] ?? 0)]);
        $paciente = $stmtPaciente->fetch(PDO::FETCH_ASSOC);
        if (!$paciente) {
            http_response_code(404);
            echo "Paciente no encontrado";
            return;
        }

        $tutorTipoNombre = '';
        if (isset($paciente['tutor_tipo_documento']) && $paciente['tutor_tipo_documento'] !== '') {
            foreach ($db->query('SELECT * FROM tipo_documento')->fetchAll(PDO::FETCH_ASSOC) as $tipo) {
                if ((string)($tipo['IdDocIdentidad'] ?? $tipo['IdDocumento']) === (string)$paciente['tutor_tipo_documento']) {
                    $tutorTipoNombre = $tipo['nombre'];
                    break;
                }
            }
        }

        $estaturaReniec = '';
        $firmaReniec = '';
        $huellaDerechaReniec = '';
        $dniPaciente = trim((string)($paciente['numero_documento'] ?? ''));
        if ($dniPaciente !== '') {
            require_once __DIR__ . '/../Services/ReniecService.php';
            $cacheReniec = ReniecService::cached($dniPaciente);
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

        if (($_GET['pdf'] ?? '') === '1') {
            require_once __DIR__ . '/../Services/RecipePdfService.php';
            RecipePdfService::respond($html, 'afiliacion');
            return;
        }

        header('Content-Type: text/html; charset=UTF-8');
        echo $html;
        exit;
    }

    public function apiGetPacienteDetalle(): void
    {
        header('Content-Type: application/json');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        if ($clinicaId === 0) {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            exit;
        }

        $paciente_id = (int)($_POST['paciente_id'] ?? 0);
        if ($paciente_id === 0) {
            echo json_encode(['success' => false, 'error' => 'ID de paciente inválido']);
            exit;
        }

        try {

            $stPac = $db->prepare('SELECT p.*, d.nombre AS departamento_nombre, pr.nombre AS provincia_nombre, di.nombre AS distrito_nombre FROM pacientes p LEFT JOIN departamentos d ON d.id = p.departamento LEFT JOIN provincias pr ON pr.id = p.provincia LEFT JOIN distritos di ON di.id = p.distrito WHERE p.id_paciente = ? AND p.clinica_id = ?');
            $stPac->execute([$paciente_id, $clinicaId]);
            $paciente = $stPac->fetch();

            if (!$paciente) {
                echo json_encode(['success' => false, 'error' => 'Paciente no encontrado']);
                exit;
            }

            $edad = '-';
            if (!empty($paciente['fecha_nacimiento']) && $paciente['fecha_nacimiento'] !== '0000-00-00') {
                $fechaNac = new DateTime($paciente['fecha_nacimiento']);
                $hoy = new DateTime();
                $diff = $hoy->diff($fechaNac);
                $edad = $diff->y . ' años';
            }

            $nombreCompleto = trim(($paciente['nombres'] ?? '') . ' ' . ($paciente['apellido_paterno'] ?? '') . ' ' . ($paciente['apellido_materno'] ?? ''));
            $nombreCompleto = mb_convert_case($nombreCompleto, MB_CASE_TITLE, "UTF-8");
            $sexoFormateado = '-';
            if ($paciente['sexo'] === 'M') {
                $sexoFormateado = 'Masculino';
            } elseif ($paciente['sexo'] === 'F') {
                $sexoFormateado = 'Femenino';
            }


            $stSeg = $db->prepare('
                SELECT ps.id_paciente_seguro, ps.financiador_id, ps.numero_afiliacion, ps.plan, ps.fecha_inicio, ps.fecha_fin, ps.activo, f.nombre as financiador_nombre
                FROM paciente_seguro ps
                LEFT JOIN financiadores f ON ps.financiador_id = f.id_financiador
                WHERE ps.paciente_id = ? AND ps.clinica_id = ?
            ');
            $stSeg->execute([$paciente_id, $clinicaId]);
            $seguros = $stSeg->fetchAll();

            // El financiador particular pertenece al catálogo de la clínica.
            $stParticular = $db->prepare("SELECT id_financiador, nombre FROM financiadores WHERE clinica_id = ? AND tipo = 'PARTICULAR' AND estado = 1 LIMIT 2");
            $stParticular->execute([$clinicaId]);
            $particulares = $stParticular->fetchAll(PDO::FETCH_ASSOC);
            $particular = count($particulares) === 1 ? $particulares[0] : null;

            // Reutiliza la definición de catálogos de Historia Clínica.
            $catalogosPaciente = [];
            foreach (self::PATIENT_CATALOGS as $field => $catalog) {
                if (empty($paciente[$field])) continue;
                $table = $catalog['table'];
                $stCatalog = $db->prepare("SELECT nombre FROM `$table` WHERE `$field` = ?");
                $stCatalog->execute([$paciente[$field]]);
                $catalogosPaciente[$field] = $stCatalog->fetchColumn() ?: null;
            }
            $data = [
                'success' => true,
                'paciente' => [
                    'id_paciente' => $paciente['id_paciente'],
                    'nombre_completo' => $nombreCompleto,
                    'documento' => ($paciente['tipo_documento'] ?? 'DNI') . ': ' . ($paciente['numero_documento'] ?? '-'),
                    'historia_clinica' => $paciente['historia_clinica'] ?? null,
                    'fecha_creacion' => !empty($paciente['created_at']) ? date('d/m/y', strtotime($paciente['created_at'])) : '',
                    'procedencia' => $paciente['procedencia'] ?? '',
                    'ocupacion' => $paciente['ocupacion'] ?? '',
                    'numero_hijo' => $paciente['numero_hijo'] ?? '',
                    'nombre_padre' => $paciente['nombre_padre'] ?? '',
                    'fecha_nacimiento' => !empty($paciente['fecha_nacimiento']) ? date('d/m/Y', strtotime($paciente['fecha_nacimiento'])) : '-',
                    'edad' => $edad,
                    'sexo' => $paciente['sexo'] ?? '-',
                    'sexoFormateado' => $sexoFormateado,
                    'nombres' => $paciente['nombres'] ?? '',
                    'apellido_paterno' => $paciente['apellido_paterno'] ?? '',
                    'apellido_materno' => $paciente['apellido_materno'] ?? '',
                    'fecha_nacimiento_iso' => ($paciente['fecha_nacimiento'] ?? '') !== '0000-00-00' ? ($paciente['fecha_nacimiento'] ?? '') : '',
                    'sexo_codigo_label' => match ($paciente['sexo'] ?? '') { 'M' => '1 = Masculino', 'F' => '2 = Femenino', default => $sexoFormateado },
                    'estado_civil' => $paciente['estado_civil'] ?? '',
                    'correo' => $paciente['correo'] ?? '',
                    'celular' => $paciente['celular'] ?? '',
                    'telefono' => $paciente['telefono'] ?? '',
                    'domicilio' => [
                        'departamento_id' => $paciente['departamento'] ?? '',
                        'provincia_id' => $paciente['provincia'] ?? '',
                        'distrito_id' => $paciente['distrito'] ?? '',
                        'departamento' => $paciente['departamento_nombre'] ?? '',
                        'provincia' => $paciente['provincia_nombre'] ?? '',
                        'distrito' => $paciente['distrito_nombre'] ?? '',
                        'direccion' => $paciente['direccion'] ?? ''
                    ],
                    'catalogos' => $catalogosPaciente,
                    'tutor' => array_intersect_key($paciente, array_flip(['tutor_tipo_documento','tutor_numero_documento','tutor_fecha_nacimiento','tutor_nombres','tutor_apellido_paterno','tutor_apellido_materno'])),
                    'foto' => $paciente['foto'] ?? null
                ],
                'seguros' => $seguros,
                'particular' => $particular
            ];

            echo json_encode($data);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Error de base de datos']);
        }
        exit;
    }
}
