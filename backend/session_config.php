<?php
// ============================================
// HIRAFI.MA - Secure Session Configuration
// Include this at the top of all PHP files that use sessions
// ============================================

function isHttpsRequest(): bool
{
    return !empty($_SERVER['HTTPS']) && strcasecmp($_SERVER['HTTPS'], 'off') !== 0;
}

function issueRememberCookie(string $name): void
{
    // HTTP development sessions must not send a persistent login token.
    if (!isHttpsRequest()) {
        return;
    }

    setcookie($name, bin2hex(random_bytes(32)), [
        'expires' => time() + 30 * 24 * 60 * 60,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
}

if (session_status() === PHP_SESSION_NONE) {
    // Keep the session lifetime configured by PHP.
    session_start([
        'cookie_httponly' => true,           // Prevent JavaScript access to session cookie
        'cookie_secure' => isHttpsRequest() || (bool) ini_get('session.cookie_secure'),
        'cookie_samesite' => 'Strict',       // Prevent CSRF
        'use_strict_mode' => true,           // Prevent session fixation
        'use_cookies' => true,              // Force cookie-based sessions
        'use_only_cookies' => true,          // Reject session IDs in URLs
    ]);
}
