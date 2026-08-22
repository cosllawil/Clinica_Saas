<?php

declare(strict_types=1);

final class RegisterValidator
{
    public function validateStep(int $step, array $data): array
    {
        return match ($step) {
            1 => $this->validateAccount($data),
            2 => trim((string) ($data['verification_code'] ?? '')) === '' ? ['verification_code' => true] : [],
            3 => $this->validateClinic($data),
            default => [],
        };
    }

    private function validateAccount(array $data): array
    {
        $errors = [];
        foreach (['nombres', 'apellidos', 'email', 'telefono', 'password', 'password_confirmation'] as $field) {
            if (trim((string) ($data[$field] ?? '')) === '') $errors[$field] = true;
        }
        if (!preg_match('/^[\p{L} ]+$/u', trim((string) ($data['nombres'] ?? '')))) $errors['nombres'] = true;
        if (!preg_match('/^[\p{L} ]+$/u', trim((string) ($data['apellidos'] ?? '')))) $errors['apellidos'] = true;
        if (!preg_match('/^\d{9}$/', (string) ($data['telefono'] ?? ''))) $errors['telefono'] = true;
        if (($data['password'] ?? '') !== ($data['password_confirmation'] ?? '')) $errors['password_confirmation'] = true;
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors['email'] = true;
        return $errors;
    }

    private function validateClinic(array $data): array
    {
        $errors = [];
        foreach (['ruc', 'razon_social', 'nombre_comercial', 'clinica_telefono', 'clinica_email', 'direccion'] as $field) {
            if (trim((string) ($data[$field] ?? '')) === '') $errors[$field] = true;
        }
        if (!preg_match('/^\d{11}$/', (string) ($data['ruc'] ?? ''))) $errors['ruc'] = true;
        if (!preg_match('/^[\p{L} ]+$/u', trim((string) ($data['razon_social'] ?? '')))) $errors['razon_social'] = true;
        if (!preg_match('/^[\p{L} ]+$/u', trim((string) ($data['nombre_comercial'] ?? '')))) $errors['nombre_comercial'] = true;
        if (!preg_match('/^\d{9}$/', (string) ($data['clinica_telefono'] ?? ''))) $errors['clinica_telefono'] = true;
        return $errors;
    }
}
