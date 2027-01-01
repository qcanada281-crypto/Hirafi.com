<?php
// ==================== HIRAFI LOGIN ====================

// Disable error display, log errors instead
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json; charset=utf-8');

try {
    require_once 'config.php';
    require_once 'rate_limiter.php';
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ في تحميل الملفات المطلوبة: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
}

$response = ['success' => false, 'message' => 'بيانات الدخول غير صحيحة'];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('طريقة الطلب غير صحيحة');
    }

    $data = json_decode(file_get_contents('php://input'), true);

    $email = trim($data['email'] ?? '');
    $craftsmanCode = trim($data['craftsmanCode'] ?? '');
    $identifier = trim($data['identifier'] ?? '');
    $remember = $data['remember'] ?? false;

    if ($email === '' && $craftsmanCode === '' && $identifier !== '') {
        if (strpos($identifier, '@') !== false) {
            $email = $identifier;
        } else {
            $craftsmanCode = $identifier;
        }
    }

    if ($email === '' && $craftsmanCode === '') {
        throw new Exception('البريد الإلكتروني أو كود الحرفي مطلوب');
    }

    // Rate limiting check
    $identifier = $_SERVER['REMOTE_ADDR'] . ':' . ($email ?: $craftsmanCode);
    if (RateLimiter::isLocked($identifier)) {
        $lockoutTime = RateLimiter::getLockoutTime($identifier);
        throw new Exception('تم تجاوز عدد المحاولات المسموح بها. يرجى المحاولة بعد ' . ceil($lockoutTime / 60) . ' دقيقة');
    }

    if ($email !== '' && $craftsmanCode !== '') {
        $stmt = $conn->prepare(
            "SELECT id, craftsman_id, full_name, email, status
             FROM craftsmen
             WHERE email = ? AND craftsman_id = ?
             LIMIT 1"
        );
        $stmt->bind_param('ss', $email, $craftsmanCode);
    } elseif ($email !== '') {
        $stmt = $conn->prepare(
            "SELECT id, craftsman_id, full_name, email, status
             FROM craftsmen
             WHERE email = ?
             LIMIT 1"
        );
        $stmt->bind_param('s', $email);
    } else {
        $stmt = $conn->prepare(
            "SELECT id, craftsman_id, full_name, email, status
             FROM craftsmen
             WHERE craftsman_id = ?
             LIMIT 1"
        );
        $stmt->bind_param('s', $craftsmanCode);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('البريد الإلكتروني أو كود الحرفي غير مسجل');
    }

    $craftsman = $result->fetch_assoc();

    if ($craftsman['status'] === 'pending') {
        throw new Exception('حسابك قيد المراجعة حالياً. <a href="contact.html" style="text-decoration:underline;color:inherit;font-weight:bold;">تواصل مع الإدارة</a> للاستفسار.');
    }
    if ($craftsman['status'] !== 'active') {
        throw new Exception('حسابك معطل حالياً. <a href="contact.html" style="text-decoration:underline;color:inherit;font-weight:bold;">تواصل مع الإدارة</a>');
    }

    // Clear rate limiting on successful login
    RateLimiter::clearAttempts($identifier);

    $_SESSION['craftsman_id'] = $craftsman['id'];
    $_SESSION['craftsman_number'] = $craftsman['craftsman_id'];
    $_SESSION['craftsman_name'] = $craftsman['full_name'];
    $_SESSION['craftsman_email'] = $craftsman['email'];
    $_SESSION['user_type'] = 'craftsman';

    if ($remember) {
        issueRememberCookie('craftsman_remember');
    }

    $response['success'] = true;
    $response['message'] = 'تم الدخول بنجاح';
    $response['redirect'] = 'backend/artisan_dashboard.php';

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
