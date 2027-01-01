<?php
// ============================================
// HIRAFI.MA - Rate Limiter for Login Protection
// Prevents brute-force attacks on login endpoints
// ============================================

class RateLimiter {
    private static $attemptsFile = __DIR__ . '/../tmp/login_attempts.json';
    private static $maxAttempts = 5;
    private static $lockoutTime = 900; // 15 minutes
    
    /**
     * Check if IP is rate-limited
     */
    public static function isLocked($identifier) {
        $attempts = self::getAttempts();
        $key = self::getKey($identifier);
        
        if (!isset($attempts[$key])) {
            return false;
        }
        
        $data = $attempts[$key];
        
        // Check if lockout period has expired
        if (time() - $data['last_attempt'] > self::$lockoutTime) {
            unset($attempts[$key]);
            self::saveAttempts($attempts);
            return false;
        }
        
        // Check if max attempts exceeded
        return $data['count'] >= self::$maxAttempts;
    }
    
    /**
     * Record a failed attempt
     */
    public static function recordFailure($identifier) {
        $attempts = self::getAttempts();
        $key = self::getKey($identifier);
        
        if (!isset($attempts[$key])) {
            $attempts[$key] = ['count' => 0, 'last_attempt' => 0];
        }
        
        $attempts[$key]['count']++;
        $attempts[$key]['last_attempt'] = time();
        
        self::saveAttempts($attempts);
    }
    
    /**
     * Clear attempts on successful login
     */
    public static function clearAttempts($identifier) {
        $attempts = self::getAttempts();
        $key = self::getKey($identifier);
        
        if (isset($attempts[$key])) {
            unset($attempts[$key]);
            self::saveAttempts($attempts);
        }
    }
    
    /**
     * Get remaining lockout time in seconds
     */
    public static function getLockoutTime($identifier) {
        $attempts = self::getAttempts();
        $key = self::getKey($identifier);
        
        if (!isset($attempts[$key])) {
            return 0;
        }
        
        $elapsed = time() - $attempts[$key]['last_attempt'];
        $remaining = self::$lockoutTime - $elapsed;
        
        return max(0, $remaining);
    }
    
    /**
     * Get attempts from file
     */
    private static function getAttempts() {
        if (!file_exists(self::$attemptsFile)) {
            return [];
        }
        
        $data = file_get_contents(self::$attemptsFile);
        return json_decode($data, true) ?: [];
    }
    
    /**
     * Save attempts to file
     */
    private static function saveAttempts($attempts) {
        $dir = dirname(self::$attemptsFile);
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                // Silently fail if directory creation fails
                return;
            }
        }
        
        @file_put_contents(self::$attemptsFile, json_encode($attempts));
    }
    
    /**
     * Generate key for identifier
     */
    private static function getKey($identifier) {
        return hash('sha256', (string)$identifier);
    }
}
?>
