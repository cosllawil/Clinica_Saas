<?php

declare(strict_types=1);

class RucService
{

    public function consultarRuc(string $ruc): array
    {
        $ruc = preg_replace('/\D/', '', $ruc);
        if (strlen($ruc) !== 11) {
            throw new Exception('RUC inválido');
        }

        $url = 'https://digital.regionhuanuco.gob.pe/tramite/persona/ruc/' . $ruc;

        if (function_exists('curl_init')) {
            $curl = curl_init($url);
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_HTTPHEADER => ['Accept: application/json', 'User-Agent: Clinica-Saas-Ruc-Lookup'],
            ]);
            $response = curl_exec($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
        } else {
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'timeout' => 10,
                    'ignore_errors' => true,
                    'header' => "Accept: application/json\r\nUser-Agent: Clinica-Saas-Ruc-Lookup\r\n",
                ],
            ]);
            $response = @file_get_contents($url, false, $context);
            $status = 200;
        }

        if ($response === false || $response === '' || ($status >= 400 && $status !== 0)) {
            throw new Exception('No se pudo consultar el RUC');
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            throw new Exception('Respuesta inválida del servicio de RUC');
        }

        return $data;
    }
}
