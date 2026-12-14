<?php

declare(strict_types=1);

final class AuthController
{
    public function login(): void
    {
        if (empty($_SESSION['usuario_id']) && $this->restoreRememberedSession()) {
            $redirect = $_SESSION['tipo_usuario'] === 'SUPERADMIN'
                ? '/Clinica_Saas/admin'
                : '/Clinica_Saas/dashboard';
            header('Location: ' . $redirect);
            exit;
        }
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function authenticate(): void
    {
        $login = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        header('Content-Type: application/json');
        if (isset($_SESSION['login_blocked_until'][$login])) {
            if ($_SESSION['login_blocked_until'][$login] > time()) {
                $timeLeft = ceil(($_SESSION['login_blocked_until'][$login] - time()) / 60);
                echo json_encode(['success' => false, 'error' => "Demasiados intentos fallidos. Inténtalo de nuevo en {$timeLeft} minuto(s)."]);
                exit;
            } else {
                unset($_SESSION['login_blocked_until'][$login]);
                $_SESSION['login_attempts'][$login] = 0;
            }
        }
        require_once __DIR__ . '/../Core/Database.php';
        require_once __DIR__ . '/../Repositories/UserRepository.php';
        $db = Database::connection();
        $userRepo = new UserRepository($db);
        $user = $userRepo->findActiveByLogin($login);
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            unset($_SESSION['login_attempts'][$login]);
            unset($_SESSION['login_blocked_until'][$login]);
            $updateStmt = $db->prepare('UPDATE usuarios SET ultimo_acceso = CURRENT_TIMESTAMP WHERE id_usuario = ?');
            $updateStmt->execute([$user['id_usuario']]);
            $remember = !empty($_POST['remember']);
            $_SESSION['usuario_id'] = $user['id_usuario'];
            $_SESSION['tipo_usuario'] = $user['tipo_usuario'];
            $_SESSION['nombres'] = $user['nombres'];
            $_SESSION['apellidos'] = $user['apellidos'] ?? '';
            $_SESSION['email'] = $user['email'];
            $_SESSION['sexo'] = $user['sexo'] ?? 'M';
            $_SESSION['foto'] = $user['foto'] ?? '';
            $_SESSION['perfil_completado'] = !empty($user['dni']);

            if ($remember) {
                $this->setRememberCookie($user);
            } else {
                $this->forgetRememberCookie();
            }

            if ($user['tipo_usuario'] === 'SUPERADMIN') {
                echo json_encode(['success' => true, 'redirect' => '/Clinica_Saas/dashboard']);
                exit;
            }

            $_SESSION['clinica_id'] = $user['clinica_id'];
            $_SESSION['sede_id'] = $user['sede_id'];
            unset($_SESSION['sede_elegida']);
            $stmtOwner = $db->prepare('SELECT es_propietario FROM usuarios_clinicas WHERE usuario_id = ? AND clinica_id = ? AND estado = "ACTIVO"');
            $stmtOwner->execute([$user['id_usuario'], $user['clinica_id']]);
            $ownerRow = $stmtOwner->fetch(PDO::FETCH_ASSOC);
            $_SESSION['is_clinic_admin'] = !empty($ownerRow['es_propietario']);
            $stmt = $db->prepare('SELECT estado FROM clinicas WHERE id_clinica = ?');
            $stmt->execute([$user['clinica_id']]);
            $clinica = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['clinica_configurada'] = ($clinica && $clinica['estado'] !== 'PENDIENTE');
            unset($_SESSION['forzar_configuracion_clinica']);
            echo json_encode(['success' => true, 'redirect' => '/Clinica_Saas/dashboard']);
            exit;
        }

        if (!isset($_SESSION['login_attempts'][$login])) {
            $_SESSION['login_attempts'][$login] = 0;
        }
        $_SESSION['login_attempts'][$login]++;
        if ($_SESSION['login_attempts'][$login] >= 3) {
            $_SESSION['login_blocked_until'][$login] = time() + (15 * 60);
            echo json_encode(['success' => false, 'error' => 'Cuenta bloqueada por múltiples intentos fallidos. Inténtalo de nuevo en 15 minutos.']);
            exit;
        }

        $intentosRestantes = 3 - $_SESSION['login_attempts'][$login];
        echo json_encode(['success' => false, 'error' => "Usuario o contraseña incorrectos. (Te quedan $intentosRestantes intentos)"]);
        exit;
    }

    private function rememberSecret(): string
    {
        return getenv('APP_KEY') ?: hash('sha256', __DIR__ . '|' . php_uname('n'));
    }

    private function setRememberCookie(array $user): void
    {
        $expires = time() + (60 * 60 * 24 * 30);
        $payload = $user['id_usuario'] . '|' . $expires;
        $signature = hash_hmac('sha256', $payload . '|' . $user['password_hash'], $this->rememberSecret());
        setcookie('clinica_remember', base64_encode($payload . '|' . $signature), [
            'expires' => $expires,
            'path' => '/Clinica_Saas',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private function restoreRememberedSession(): bool
    {
        $raw = $_COOKIE['clinica_remember'] ?? '';
        $parts = explode('|', base64_decode($raw, true) ?: '');
        if (count($parts) !== 3 || !ctype_digit($parts[0]) || !ctype_digit($parts[1]) || (int) $parts[1] < time()) {
            $this->forgetRememberCookie();
            return false;
        }

        require_once __DIR__ . '/../Core/Database.php';
        require_once __DIR__ . '/../Repositories/UserRepository.php';
        $user = (new UserRepository(Database::connection()))->findActiveById((int) $parts[0]);
        if (!$user) {
            $this->forgetRememberCookie();
            return false;
        }
        $expected = hash_hmac('sha256', $parts[0] . '|' . $parts[1] . '|' . $user['password_hash'], $this->rememberSecret());
        if (!hash_equals($expected, $parts[2])) {
            $this->forgetRememberCookie();
            return false;
        }
        $_SESSION['usuario_id'] = $user['id_usuario'];
        $_SESSION['tipo_usuario'] = $user['tipo_usuario'];
        $_SESSION['nombres'] = $user['nombres'];
        $_SESSION['apellidos'] = $user['apellidos'] ?? '';
        $_SESSION['email'] = $user['email'];
        $_SESSION['sexo'] = $user['sexo'] ?? 'M';
        $_SESSION['foto'] = $user['foto'] ?? '';
        $_SESSION['perfil_completado'] = !empty($user['dni']);
        $_SESSION['clinica_id'] = $user['clinica_id'];
        $_SESSION['sede_id'] = $user['sede_id'];
        unset($_SESSION['sede_elegida']);
        $stmtOwner = Database::connection()->prepare('SELECT es_propietario FROM usuarios_clinicas WHERE usuario_id = ? AND clinica_id = ? AND estado = "ACTIVO"');
        $stmtOwner->execute([$user['id_usuario'], $user['clinica_id']]);
        $ownerRow = $stmtOwner->fetch(PDO::FETCH_ASSOC);
        $_SESSION['is_clinic_admin'] = !empty($ownerRow['es_propietario']);
        $clinic = Database::connection()->prepare('SELECT estado FROM clinicas WHERE id_clinica = ?');
        $clinic->execute([$user['clinica_id']]);
        $clinicRow = $clinic->fetch(PDO::FETCH_ASSOC);
        $_SESSION['clinica_configurada'] = ($clinicRow && $clinicRow['estado'] !== 'PENDIENTE');
        unset($_SESSION['forzar_configuracion_clinica']);
        return true;
    }

    private function forgetRememberCookie(): void
    {
        setcookie('clinica_remember', '', ['expires' => time() - 3600, 'path' => '/Clinica_Saas']);
    }

    public function logout(): void
    {
        $accessFlash = AccessResponse::pullAlert();
        $_SESSION = [];
        if ($accessFlash && ($accessFlash['target'] ?? '') === '/Clinica_Saas/logout') {
            session_regenerate_id(true);
            AccessResponse::rememberAlert($accessFlash);
        } else {
            session_destroy();
        }
        $this->forgetRememberCookie();
        header('Location: /Clinica_Saas/');
        exit;
    }

    public function forgotPassword(): void
    {
        require __DIR__ . '/../Views/auth/forgot_password.php';
    }

    public function sendResetLink(): void
    {
        $email = $_POST['username'] ?? '';

        require_once __DIR__ . '/../Core/Database.php';
        require_once __DIR__ . '/../Repositories/UserRepository.php';
        $db = Database::connection();
        $userRepo = new UserRepository($db);
        $user = $userRepo->findActiveByLogin($email);
        header('Content-Type: application/json');
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            $stmtUpd = $db->prepare('UPDATE recuperacion_password SET utilizado = 1 WHERE usuario_id = ?');
            $stmtUpd->execute([$user['id_usuario']]);
            $stmtIns = $db->prepare('INSERT INTO recuperacion_password (usuario_id, token_hash, expira_en, utilizado, created_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR), 0, NOW())');
            $stmtIns->execute([$user['id_usuario'], $tokenHash]);
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $resetUrl = $protocol . $host . '/Clinica_Saas/reset-password?token=' . $token;
            require_once __DIR__ . '/../Services/MailService.php';
            $mailService = new MailService();
            $emailSent = $mailService->sendPasswordResetLink($user['email'], $user['nombres'], $resetUrl);
            if ($emailSent) {
                echo json_encode([
                    'success' => true,
                    'redirect' => '/Clinica_Saas/',
                    'message' => 'Se ha enviado un enlace de recuperación a tu correo.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'No se pudo enviar el correo de recuperación. Inténtalo más tarde.'
                ]);
            }
            exit;
        }

        echo json_encode([
            'success' => false,
            'error' => 'No se encontró una cuenta con ese correo electrónico.'
        ]);
        exit;
    }

    public function resetPasswordForm(): void
    {
        $token = $_GET['token'] ?? '';
        if (empty($token)) {
            require_once __DIR__ . '/../Views/auth/invalid_token.php';
            exit;
        }

        $tokenHash = hash('sha256', $token);
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $stmt = $db->prepare('SELECT usuario_id FROM recuperacion_password WHERE token_hash = ? AND expira_en > NOW() AND utilizado = 0');
        $stmt->execute([$tokenHash]);
        $resetRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resetRecord) {
            require_once __DIR__ . '/../Views/auth/invalid_token.php';
            exit;
        }

        $usuario_id = $resetRecord['usuario_id'];
        require __DIR__ . '/../Views/auth/reset_password.php';
    }

    public function updatePassword(): void
    {
        $token = $_POST['token'] ?? '';
        $usuario_id = $_POST['usuario_id'] ?? '';
        $password = $_POST['password'] ?? '';
        $password_confirmation = $_POST['password_confirmation'] ?? '';
        header('Content-Type: application/json');
        if (empty($password) || $password !== $password_confirmation) {
            echo json_encode(['success' => false, 'error' => 'Las contraseñas no coinciden.']);
            exit;
        }
        if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            echo json_encode(['success' => false, 'error' => 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.']);
            exit;
        }

        if (empty($usuario_id)) {
            echo json_encode(['success' => false, 'error' => 'Usuario no identificado.']);
            exit;
        }

        $tokenHash = hash('sha256', $token);
        require_once __DIR__ . '/../Core/Database.php';
        require_once __DIR__ . '/../Repositories/UserRepository.php';
        $db = Database::connection();
        $stmt = $db->prepare('SELECT id_recuperacion FROM recuperacion_password WHERE token_hash = ? AND usuario_id = ? AND expira_en > NOW() AND utilizado = 0');
        $stmt->execute([$tokenHash, $usuario_id]);
        $resetRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resetRecord) {
            echo json_encode(['success' => false, 'error' => 'El token es inválido o ha expirado.']);
            exit;
        }

        $userRepo = new UserRepository($db);
        $user = $userRepo->findActiveById((int) $usuario_id);

        if ($user) {
            $newHash = password_hash($password, PASSWORD_BCRYPT);
            $userRepo->updatePassword($user['id_usuario'], $newHash);
            $stmtUpd = $db->prepare('UPDATE recuperacion_password SET utilizado = 1 WHERE id_recuperacion = ?');
            $stmtUpd->execute([$resetRecord['id_recuperacion']]);
            echo json_encode([
                'success' => true,
                'redirect' => '/Clinica_Saas/',
                'message' => 'Contraseña actualizada correctamente.'
            ]);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'No se encontró el usuario activo.']);
        exit;
    }
}
