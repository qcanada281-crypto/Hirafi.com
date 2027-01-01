<?php
// ==================== LOGOUT ====================

require_once __DIR__ . '/session_config.php';

// Destroy session data
$_SESSION = [];

$params = session_get_cookie_params();
$expired = [
    'expires' => time() - 3600,
    'path' => '/',
    'secure' => $params['secure'],
    'httponly' => true,
    'samesite' => 'Strict',
];

if (ini_get('session.use_cookies')) {
    setcookie(session_name(), '', array_replace($expired, [
        'path' => $params['path'],
        'domain' => $params['domain'],
    ]));
}

session_destroy();

// Also clear cookies from older versions of the login pages.
foreach (['client_remember', 'craftsman_remember', 'craftsmen_remember', 'admin_remember'] as $name) {
    setcookie($name, '', $expired);
}

$redirect = '../index.html';
$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
    (isset($_SERVER['HTTP_ACCEPT']) && stripos((string)$_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
    (isset($_GET['format']) && strtolower((string)$_GET['format']) === 'json')
);

if ($isAjax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'message' => 'تم تسجيل الخروج بنجاح',
        'redirect' => $redirect,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

header('Location: ' . $redirect);
exit;
