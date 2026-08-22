<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$ruc = preg_replace('/\D/', '', (string) ($_GET['ruc'] ?? ''));
if (strlen($ruc) !== 11) {
    http_response_code(400);
    echo json_encode(['error' => 'RUC inválido'], JSON_UNESCAPED_UNICODE);
    exit;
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
    http_response_code(502);
    echo json_encode(['error' => 'No se pudo consultar el RUC'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($response, true);
if (!is_array($data)) {
    http_response_code(502);
    echo json_encode(['error' => 'Respuesta inválida del servicio de RUC'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
