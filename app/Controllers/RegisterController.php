<?php

declare(strict_types=1);

final class RegisterController
{
    public function handle(array $query, array $request, array &$session): array
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($query['fresh'])) {
            unset($session['register_data'], $session['register_step'], $session['register_complete'], $session['register_verification_code'], $session['register_code_sent_at']);
            header('Location: /Clinica_Saas/register');
            exit;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($query['step'])) {
            $session['register_step'] = max(1, min(4, (int) $query['step']));
            if (isset($query['email']) && is_string($query['email'])) {
                $session['register_data'] = array_merge($session['register_data'] ?? [], ['email' => $query['email']]);
            }
            header('Location: /Clinica_Saas/register');
            exit;
        }

        $step = max(1, min(4, (int) ($session['register_step'] ?? 1)));
        $data = $session['register_data'] ?? [];
        $errors = [];

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $postedStep = (int) ($request['step'] ?? 1);
            if ($postedStep === 2 && ($request['action'] ?? '') === 'resend_code') {
                $code = (string) random_int(100000, 999999);
                $session['register_verification_code'] = $code;
                $session['register_code_sent_at'] = time();
                $session['register_resend_notice'] = true;

                require_once __DIR__ . '/../Services/MailService.php';
                $mailService = new MailService();
                $mailService->sendVerificationCode($session['register_data']['email'] ?? '', $code);

                header('Location: /Clinica_Saas/register');
                exit;
            }

            $data = array_merge($data, $request);
            unset($data['_csrf'], $data['step'], $data['action']);
            $session['register_data'] = $data;

            if ($postedStep === 1) {
                $password = $request['password'] ?? '';
                $passwordConfirmation = $request['password_confirmation'] ?? '';

                if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                    $errors[] = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.";
                    $session['register_step'] = 1;
                } elseif ($password !== $passwordConfirmation) {
                    $errors[] = "Las contraseñas no coinciden.";
                    $session['register_step'] = 1;
                } else {
                    $code = (string) random_int(100000, 999999);
                    $session['register_verification_code'] = $code;
                    $session['register_code_sent_at'] = time();

                    require_once __DIR__ . '/../Services/MailService.php';
                    $mailService = new MailService();
                    $mailService->sendVerificationCode($data['email'], $code);
                    $session['register_step'] = 2;
                    header('Location: /Clinica_Saas/register');
                    exit;
                }
            } elseif ($postedStep === 2) {
                $inputCode = $request['verification_code'] ?? '';
                $savedCode = $session['register_verification_code'] ?? null;

                if (!$savedCode || $inputCode !== $savedCode) {
                    $errors[] = "El código de verificación ingresado es incorrecto.";
                    $session['register_step'] = 2;
                } else {
                    $session['register_step'] = 3;
                    header('Location: /Clinica_Saas/register');
                    exit;
                }
            } elseif ($postedStep === 3) {
                require_once __DIR__ . '/../Services/RegisterService.php';
                try {
                    $service = new RegisterService();
                    $service->registerTenant($data);
                    $session['register_step'] = 4;
                    $session['register_complete'] = true;
                    header('Location: /Clinica_Saas/register');
                    exit;
                } catch (Exception $e) {
                    $errors[] = $e->getMessage();
                }
            } elseif ($postedStep === 4) {
                unset($session['register_data'], $session['register_step'], $session['register_complete'], $session['register_verification_code'], $session['register_code_sent_at']);
                header('Location: /Clinica_Saas/');
                exit;
            }
        }

        return [
            'step' => $step,
            'data' => $data,
            'errors' => $errors,
            'complete' => !empty($session['register_complete']),
        ];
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
