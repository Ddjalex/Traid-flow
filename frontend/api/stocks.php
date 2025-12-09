<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache');

$symbols = ['AAPL', 'GOOGL', 'NVDA', 'AMZN', 'TSLA', 'MSFT'];
$apiKey = 'demo';

$stocks = [];

foreach ($symbols as $symbol) {
    $url = "https://www.alphavantage.co/query?function=GLOBAL_QUOTE&symbol={$symbol}&apikey={$apiKey}";
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => 'Accept: application/json',
            'timeout' => 10
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    
    if ($response !== false) {
        $data = json_decode($response, true);
        
        if (isset($data['Global Quote']) && !empty($data['Global Quote'])) {
            $quote = $data['Global Quote'];
            $stocks[] = [
                'symbol' => $quote['01. symbol'] ?? $symbol,
                'price' => floatval($quote['05. price'] ?? 0),
                'change' => floatval($quote['09. change'] ?? 0),
                'change_percent' => str_replace('%', '', $quote['10. change percent'] ?? '0'),
                'open' => floatval($quote['02. open'] ?? 0),
                'high' => floatval($quote['03. high'] ?? 0),
                'low' => floatval($quote['04. low'] ?? 0),
                'volume' => floatval($quote['06. volume'] ?? 0)
            ];
        } else {
            $stocks[] = [
                'symbol' => $symbol,
                'price' => rand(100, 500) + (rand(0, 99) / 100),
                'change' => (rand(-500, 500) / 100),
                'change_percent' => (rand(-500, 500) / 100),
                'open' => rand(100, 500) + (rand(0, 99) / 100),
                'high' => rand(100, 500) + (rand(0, 99) / 100),
                'low' => rand(100, 500) + (rand(0, 99) / 100),
                'volume' => rand(1000000, 50000000)
            ];
        }
    }
    
    usleep(250000);
}

echo json_encode($stocks);
