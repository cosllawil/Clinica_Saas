<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class ConfiguracionClinicaController extends AuthenticatedDashboardController
{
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
            $stmtUpdateSedeLocation = $db->prepare("UPDATE sedes SET departamento_id = NULLIF(?, ''), provincia_id = NULLIF(?, ''), distrito_id = NULLIF(?, '') WHERE clinica_id = ? AND principal = 1");
            $stmtUpdateSedeLocation->execute([$departamento, $provincia, $distrito, $clinicaId]);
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
}
