<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/BaseController.php';

require_once __DIR__ . '/../Repositories/MedicoRepository.php';
require_once __DIR__ . '/../Services/PlanLimitsService.php';
require_once __DIR__ . '/../Services/RegistroProfesionalService.php';

final class MedicosController extends BaseController
{
    private MedicoRepository $medicoRepository;

    public function __construct()
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $this->medicoRepository = new MedicoRepository($db);
    }

    public function index(array $query, array $request, array &$session): array
    {
        $clinicaId = $session['clinica_id'] ?? 0;

        if (!$clinicaId) {
            AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login');
        }

        $filters = [];
        foreach (['dni', 'apellido_paterno', 'apellido_materno'] as $key) {
            $filters[$key] = is_string($query[$key] ?? null) ? trim($query[$key]) : '';
        }
        $hasCriteria = count(array_filter($filters, static fn($value) => $value !== '')) > 0;
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';
        $page = max(1, (int)($query['page'] ?? 1));
        $limit = 10;
        $totalRegistros = $hasCriteria ? $this->medicoRepository->countByClinica($clinicaId, $search, $filters) : 0;
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $page = min($page, $totalPaginas);
        $offset = ($page - 1) * $limit;
        $medicos = $hasCriteria ? $this->medicoRepository->findAllByClinicaPaginated($clinicaId, $limit, $offset, $search, $filters) : [];
        if (!AccessResponse::isNavigationProbe($_SERVER)) {
            $flashError = $session['flash_error'] ?? null;
            unset($session['flash_error']);
        }
        $activeView = 'medicos';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function create(array $query, array $request, array &$session): array
    {
        $clinicaId = (int)($session['clinica_id'] ?? 0);
        $sedeId = (int)($session['sede_id'] ?? 0);
        if (!$clinicaId) {
            AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login');
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && AccessResponse::expectsJson($_SERVER)) {
            PlanLimitsService::enforceLimitOrJson('profesionales', (int)$clinicaId);
        } else {
            PlanLimitsService::enforceLimitOrRedirect('profesionales', (int)$clinicaId, '/Clinica_Saas/medicos');
        }
        $errors = [];

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $numeroDocumento = is_string($request['numero_documento'] ?? null) ? trim($request['numero_documento']) : '';
            if (empty($numeroDocumento)) {
                $errors[] = 'El DNI del médico es obligatorio.';
            }

            if (empty($errors)) {
                $db=Database::connection();
                try {
                $db->beginTransaction();
                $registro=new RegistroProfesionalService($db);
                $registro->lock((int)$clinicaId,(int)$sedeId);
                if (!preg_match('/^[0-9]{8}$/D', (string)$numeroDocumento)) throw new RuntimeException('Ingresa un DNI válido.');
                // Empleados es el único lugar donde se registran Área y Cargo.
                // No crear empleados básicos ni modificar sus datos desde Médicos.
                $tipo = is_string($request['tipo_profesional'] ?? null) ? trim($request['tipo_profesional']) : '';
                $empleadoId = $registro->empleadoParaPerfil($clinicaId, $sedeId, $numeroDocumento, $tipo);

                $firmaPath = null;
                $uploadsDir = __DIR__ . '/../../public/uploads/firmas';

                if (isset($_FILES['firma_archivo']) && $_FILES['firma_archivo']['error'] === UPLOAD_ERR_OK) {
                    if (!is_dir($uploadsDir)) {
                        mkdir($uploadsDir, 0777, true);
                    }
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['firma_archivo']['tmp_name']);
                    $ext = ['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp','image/gif'=>'gif'][$mime] ?? null;
                    if ($ext === null) throw new RuntimeException('La firma debe ser una imagen PNG, JPG, WEBP o GIF.');
                    $filename = 'firma_' . $empleadoId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                    $filepath = $uploadsDir . '/' . $filename;

                    if (!move_uploaded_file($_FILES['firma_archivo']['tmp_name'], $filepath)) throw new RuntimeException('No se pudo guardar la firma.');
                    $firmaPath = '/Clinica_Saas/public/uploads/firmas/' . $filename;
                } else {
                    $firmaBase64 = $request['firma_base64'] ?? '';
                    if (!empty($firmaBase64)) {
                        if (!is_dir($uploadsDir)) {
                            mkdir($uploadsDir, 0777, true);
                        }

                        $filename = 'firma_' . $empleadoId . '_' . bin2hex(random_bytes(8)) . '.png';
                        $filepath = $uploadsDir . '/' . $filename;

                        $base64Data = explode(',', $firmaBase64);
                        $imageData = base64_decode($base64Data[1] ?? $base64Data[0], true);
                        if ($imageData === false || (new finfo(FILEINFO_MIME_TYPE))->buffer($imageData) !== 'image/png') throw new RuntimeException('La firma dibujada no es válida.');
                        if (file_put_contents($filepath, $imageData) === false) throw new RuntimeException('No se pudo guardar la firma.');
                        $firmaPath = '/Clinica_Saas/public/uploads/firmas/' . $filename;
                    }
                }

                $data = [
                    'clinica_id' => $clinicaId,
                    'empleado_id' => $empleadoId,
                    'tipo_profesional' => $tipo,
                    'colegio_profesional' => $request['colegio_profesional'] ?? '',
                    'numero_colegiatura' => $request['numero_colegiatura'] ?? '',
                    'rne' => $request['rne'] ?? '',
                    'registro_especialidad' => $request['registro_especialidad'] ?? '',
                    'firma_digital_path' => $firmaPath,
                    'estado' => 1,
                ];

                $especialidadesIds = $request['especialidades'] ?? [];
                if (!is_array($especialidadesIds)) {
                    $especialidadesIds = [$especialidadesIds];
                }
                $especialidadesIds = array_filter(array_map('intval', $especialidadesIds));
                $registro->profile((int)$clinicaId,(int)$sedeId,(int)$empleadoId,$data,$especialidadesIds);
                $db->commit();

                if (AccessResponse::expectsJson($_SERVER)) { header('Content-Type: application/json'); echo json_encode(['success'=>true]); exit; }
                header('Location: /Clinica_Saas/medicos');
                exit;
                } catch (Throwable $e) {
                    if ($db->inTransaction()) $db->rollBack();
                    if (!empty($firmaPath) && !empty($filepath) && is_file($filepath)) unlink($filepath);
                    $message=$e instanceof PDOException ? 'No se pudo guardar. Revisa documento y colegiatura.' : ($e instanceof RuntimeException ? $e->getMessage() : 'No se pudo registrar al profesional.');
                    if (AccessResponse::expectsJson($_SERVER)) { header('Content-Type: application/json'); echo json_encode(['success'=>false,'message'=>$message,'error'=>$message]); exit; }
                    $errors[]=$message;
                }
            }
        }

        $todasEspecialidades = $this->medicoRepository->getAllEspecialidades($clinicaId);
        $tiposProfesionales = $this->medicoRepository->getAllTiposProfesional();
        $activeView = 'nuevo_medico';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
        return [];
    }

    public function edit(array $query, array $request, array &$session): array
    {
        $uuid = $query['uuid'] ?? '';
        $medico = $this->medicoRepository->findByUuid($uuid);
        $errors = [];

        if (!$medico) {
            header('Location: /Clinica_Saas/medicos');
            exit;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $firmaPath = $medico['firma_digital_path'] ?? null;
            $uploadsDir = __DIR__ . '/../../public/uploads/firmas';
            $empleadoId = $medico['empleado_id'] ?? 0;

            if (isset($_FILES['firma_archivo']) && $_FILES['firma_archivo']['error'] === UPLOAD_ERR_OK) {
                if (!is_dir($uploadsDir)) {
                    mkdir($uploadsDir, 0777, true);
                }
                $ext = pathinfo($_FILES['firma_archivo']['name'], PATHINFO_EXTENSION);
                $filename = 'firma_' . $empleadoId . '_' . time() . '.' . $ext;
                $filepath = $uploadsDir . '/' . $filename;

                if (move_uploaded_file($_FILES['firma_archivo']['tmp_name'], $filepath)) {
                    $firmaPath = '/Clinica_Saas/public/uploads/firmas/' . $filename;
                }
            }

            $data = [
                'tipo_profesional' => $request['tipo_profesional'] ?? 'MEDICO',
                'colegio_profesional' => $request['colegio_profesional'] ?? '',
                'numero_colegiatura' => $request['numero_colegiatura'] ?? '',
                'rne' => $request['rne'] ?? '',
                'registro_especialidad' => $request['registro_especialidad'] ?? '',
                'firma_digital_path' => $firmaPath,
                'estado' => $medico['estado'], // maintain existing state
            ];

            $this->medicoRepository->updateEmpleadoBasico($empleadoId, [
                'numero_documento' => $request['numero_documento'] ?? $medico['numero_documento'],
                'nombres' => $request['nombres'] ?? $medico['nombres'],
                'apellido_paterno' => $request['apellido_paterno'] ?? $medico['apellido_paterno'],
                'apellido_materno' => $request['apellido_materno'] ?? $medico['apellido_materno']
            ]);

            $this->medicoRepository->update($medico['id_profesional'], $data);

            $especialidadesIds = $request['especialidades'] ?? [];
            if (!is_array($especialidadesIds)) {
                $especialidadesIds = [$especialidadesIds];
            }
            $especialidadesIds = array_filter(array_map('intval', $especialidadesIds));
            $this->medicoRepository->assignEspecialidades($medico['id_profesional'], $session['clinica_id'], $especialidadesIds);

            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') { header('Content-Type: application/json'); echo json_encode(['success'=>true]); exit; }
                header('Location: /Clinica_Saas/medicos');
            exit;
        }

        $todasEspecialidades = $this->medicoRepository->getAllEspecialidades($session['clinica_id']);
        $especialidadesMedico = $this->medicoRepository->getEspecialidadesByProfesional((int) $medico['id_profesional'], $session['clinica_id']);
        $tiposProfesionales = $this->medicoRepository->getAllTiposProfesional();
        $activeView = 'editar_medico';
        $hideWelcomeBanner = true;
        $medicoData = $medico;
        $formErrors = $errors;
        $this->renderDashboard(get_defined_vars());
        return [];
    }

    public function delete(array $query, array $request, array &$session): void
    {
        $id = (int)($query['id'] ?? 0);
        if ($id > 0) {
            $this->medicoRepository->delete($id);
        }
        header('Location: /Clinica_Saas/medicos');
        exit;
    }

    public function buscarEmpleadoAjax(array $request, array &$session): void
    {
        header('Content-Type: application/json');

        $clinicaId = $session['clinica_id'] ?? 0;
        $numeroDocumento = $request['numero_documento'] ?? '';

        if (empty($numeroDocumento)) {
            echo json_encode(['success' => false, 'message' => 'Número de documento es requerido.']);
            exit;
        }

        $empleado = $this->medicoRepository->findEmpleadoByDocumento($numeroDocumento, $clinicaId);

        if ($empleado) {
            echo json_encode([
                'success' => true,
                'data' => [
                    'id_empleado' => $empleado['id_empleado'],
                    'nombres' => $empleado['nombres'],
                    'apellido_paterno' => $empleado['apellido_paterno'],
                    'apellido_materno' => $empleado['apellido_materno']
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Empleado no encontrado en la base local.']);
        }
        exit;
    }
    public function toggleEstado(array $request, array &$session): void
    {
        header('Content-Type: application/json');
        $id = $request['id'] ?? '';
        $nuevo_estado = $request['nuevo_estado'] ?? '';

        if (empty($id) || $nuevo_estado === '') {
            echo json_encode(['success' => false, 'error' => 'Parámetros incompletos.']);
            exit;
        }

        try {
            $this->medicoRepository->updateEstado((int)$id, (int)$nuevo_estado);
            echo json_encode(['success' => true]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Error al actualizar el estado.']);
        }
        exit;
    }
}
