<?php
session_start();

define('SITE_NAME', 'Trade Flow Globalex');
define('SITE_TAGLINE', 'Access a Wealth of Trading Opportunities');
define('BASE_URL', '/');

$site_config = [
    'name' => SITE_NAME,
    'tagline' => SITE_TAGLINE,
    'email' => 'support@tradeflowglobalex.com',
    'phone' => '+1 (800) 123-4567',
];

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/email.php';

initDatabase();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return getUserById($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function requireVerified() {
    $user = getCurrentUser();
    if (!$user || !$user['is_verified']) {
        redirect('verify.php');
    }
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function flashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
