<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');

$region = isset($_GET['region']) ? trim($_GET['region']) : '';
if ($region === '') {
    echo json_encode(['error' => 'Не указан регион. Используйте параметр "region" для запроса.']);
    exit;
}

$apiUrl = 'https://api.omt-consult.ru/index/regional';
$response = @file_get_contents($apiUrl);
if ($response === false) {
    echo json_encode(['error' => 'Не удалось получить данные с API: ' . $apiUrl]);
    exit;
}

$payload = json_decode($response, true);
if (!is_array($payload) || !isset($payload['result']) || !is_array($payload['result'])) {
    echo json_encode(['error' => 'Некорректный формат ответа API.']);
    exit;
}

// Коды топлива из API:
// A0950 -> АИ-95, D0DT0 -> ДТ, P0SUG -> Газ (пропан)
$productMap = [
    'A0950' => 'АИ-95',
    'D0DT0' => 'ДТ',
    'P0SUG' => 'Газ',
];

$fuelPrices = [];
foreach ($payload['result'] as $item) {
    if (!is_array($item)) {
        continue;
    }

    $itemRegion = isset($item['region_name']) ? trim((string)$item['region_name']) : '';
    $product = isset($item['product']) ? trim((string)$item['product']) : '';
    $index = isset($item['index']) ? (float)$item['index'] : null;

    if ($itemRegion !== $region) {
        continue;
    }

    if (!isset($productMap[$product]) || $index === null || $index <= 0) {
        continue;
    }

    $fuelPrices[$productMap[$product]] = $index;
}

if (empty($fuelPrices)) {
    echo json_encode([
        'error' => 'Не удалось найти цены для указанного региона в API.',
        'region' => $region,
    ]);
    exit;
}

echo json_encode([
    'region' => $region,
    'url' => $apiUrl,
    'prices' => $fuelPrices,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);