<?php
// ============================================
// HIRAFI.MA - CSRF Protection
// ============================================

class CSRFProtection {
    private static $tokenName = 'csrf_token';
    private static $sessionKey = 'csrf_tokens';
    
    /**
     * Generate a new CSRF token
     */
    public static function generate() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::$sessionKey])) {
            $_SESSION[self::$sessionKey] = [];
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::$sessionKey][$token] = time();
        
        // Keep only last 10 tokens to prevent session bloat
        if (count($_SESSION[self::$sessionKey]) > 10) {
            $_SESSION[self::$sessionKey] = array_slice($_SESSION[self::$sessionKey], -10, null, true);
        }
        
        return $token;
    }
    
    /**
     * Get current CSRF token (generate if doesn't exist)
     */
    public static function getToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::$sessionKey]) || empty($_SESSION[self::$sessionKey])) {
            return self::generate();
        }
        
        return array_key_last($_SESSION[self::$sessionKey]);
    }
    
    /**
     * Validate CSRF token
     */
    public static function validate($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::$sessionKey]) || !is_array($_SESSION[self::$sessionKey])) {
            return false;
        }
        
        if (!isset($_SESSION[self::$sessionKey][$token])) {
            return false;
        }
        
        // Token expires after 1 hour
        if (time() - $_SESSION[self::$sessionKey][$token] > 3600) {
            unset($_SESSION[self::$sessionKey][$token]);
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate CSRF token from request
     */
    public static function validateRequest() {
        $token = $_POST[self::$tokenName] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        
        if (empty($token)) {
            return false;
        }
        
        return self::validate($token);
    }
    
    /**
     * Get HTML input field for CSRF token
     */
    public static function getField() {
        $token = self::getToken();
        return '<input type="hidden" name="' . self::$tokenName . '" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
    
    /**
     * Get meta tag for AJAX requests
     */
    public static function getMetaTag() {
        $token = self::getToken();
        return '<meta name="csrf-token" content="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
    
    /**
     * Clean up expired tokens
     */
    public static function cleanup() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::$sessionKey]) || !is_array($_SESSION[self::$sessionKey])) {
            return;
        }
        
        $now = time();
        foreach ($_SESSION[self::$sessionKey] as $token => $timestamp) {
            if ($now - $timestamp > 3600) {
                unset($_SESSION[self::$sessionKey][$token]);
            }
        }
    }
}

// Auto-cleanup on session start
if (session_status() === PHP_SESSION_ACTIVE) {
    CSRFProtection::cleanup();
}
?>
