<?php
require_once '../../backend/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$user = getCurrentUser();
$userId = $user['id'];

$assetType = sanitize($_POST['asset_type'] ?? '');
$pair = sanitize($_POST['pair'] ?? '');
$leverage = intval($_POST['leverage'] ?? 1);
$duration = intval($_POST['duration'] ?? 1);
$side = sanitize($_POST['side'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);

if (empty($assetType) || empty($pair) || empty($side) || $amount <= 0) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

if (!in_array($leverage, [5, 10, 25, 50, 100])) {
    $leverage = 5;
}

if ($duration < 1 || $duration > 60) {
    $duration = 1;
}

if (!in_array($side, ['buy', 'sell'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid trade side']);
    exit;
}

$pdo = getDbConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO trades (user_id, asset_type, pair, leverage, duration, side, amount, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'open', NOW())
        RETURNING id
    ");
    $stmt->execute([$userId, $assetType, $pair, $leverage, $duration, $side, $amount]);
    $result = $stmt->fetch();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Trade placed successfully',
        'trade_id' => $result['id']
    ]);
} catch (PDOException $e) {
    error_log("Trade creation failed: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to place trade']);
}
