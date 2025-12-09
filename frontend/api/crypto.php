<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache');

$url = 'https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&order=market_cap_desc&per_page=50&page=1';

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Accept: application/json',
        'timeout' => 10
    ]
]);

$response = @file_get_contents($url, false, $context);

if ($response === false) {
    echo json_encode(['error' => 'Failed to fetch crypto data']);
    exit;
}

$data = json_decode($response, true);

if ($data === null) {
    echo json_encode(['error' => 'Invalid response from API']);
    exit;
}

$formatted = [];
foreach ($data as $coin) {
    $formatted[] = [
        'image' => $coin['image'] ?? '',
        'name' => $coin['name'] ?? '',
        'symbol' => strtoupper($coin['symbol'] ?? ''),
        'market_cap' => $coin['market_cap'] ?? 0,
        'price' => $coin['current_price'] ?? 0,
        'total_supply' => $coin['total_supply'] ?? 0,
        'circulating_supply' => $coin['circulating_supply'] ?? 0,
        'price_change_24h' => $coin['price_change_percentage_24h'] ?? 0
    ];
}

echo json_encode($formatted);
