<?php
// ============================================
// HIRAFI.MA - Security Headers
// Apply to all PHP files via include
// ============================================

// Prevent clickjacking
header('X-Frame-Options: SAMEORIGIN');

// Prevent MIME type sniffing
header('X-Content-Type-Options: nosniff');

// Enable XSS protection
header('X-XSS-Protection: 1; mode=block');

// Referrer policy
header('Referrer-Policy: strict-origin-when-cross-origin');

// Permissions policy
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

// Content Security Policy (basic - adjust based on actual needs)
// Note: This is a basic CSP. You may need to adjust based on your actual external resources
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self'; frame-ancestors 'self';");

// HSTS (uncomment in production with HTTPS)
// header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');

// Remove PHP version
header('X-Powered-By: PHP');

// Remove server info (if possible in Apache config)
?>
