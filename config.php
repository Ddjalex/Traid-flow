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

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}
