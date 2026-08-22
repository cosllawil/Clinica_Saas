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
                $session['register_verification_code'] = (string) random_int(100000, 999999);
                $session['register_code_sent_at'] = time();
                $session['register_resend_notice'] = true;
                header('Location: /Clinica_Saas/register');
                exit;
            }

            $data = array_merge($data, $request);
            unset($data['_csrf'], $data['step']);
            $session['register_data'] = $data;
            $session['register_step'] = min(4, $postedStep + 1);
            if ($postedStep === 4) $session['register_complete'] = true;
            header('Location: /Clinica_Saas/register');
            exit;
        }

        return [
            'step' => $step,
            'data' => $data,
            'errors' => $errors,
            'complete' => !empty($session['register_complete']),
        ];
    }
}
