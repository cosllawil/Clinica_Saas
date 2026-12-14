<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';

final class PerfilUsuarioController extends AuthenticatedDashboardController
{
    public function perfil(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $stmt = $db->prepare('SELECT nombres, apellidos, email, sexo, dni, foto FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['usuario_id']]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        $activeView = 'perfil';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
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
}
