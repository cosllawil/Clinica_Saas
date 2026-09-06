<?php

declare(strict_types=1);

final class ReniecService
{

    public static function consultarDNI(string $dni): ?string
    {
        $url = 'https://api.masitaprex.com/v3/consulta/dni';
        $data = ['dni' => $dni];
        $apiKey = $_ENV['RENIEC_API_KEY'] ?? '';

        $headers = [
            'x-api-key: ' . $apiKey,
            'Content-Type: application/json'
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
        }

        curl_close($ch);

        if ($response) {
            return $response;
        }

        return null;
    }
}
