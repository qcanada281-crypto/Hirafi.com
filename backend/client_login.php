<?php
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
/** @var mysqli $conn */

$response = ['success' => false, 'message' => 'بيانات الدخول غير صحيحة'];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('طريقة الطلب غير صحيحة');
    }

    $data       = json_decode(file_get_contents('php://input'), true) ?? [];
    $email      = trim($data['email'] ?? '');
    $password   = $data['password'] ?? '';
    $remember   = (bool)($data['remember'] ?? false);

    if (empty($email) || empty($password)) {
        throw new Exception('البريد الإلكتروني وكلمة المرور مطلوبان');
    }

    $identifier = $_SERVER['REMOTE_ADDR'] . ':' . $email;
    if (RateLimiter::isLocked($identifier)) {
        $minutes = ceil(RateLimiter::getLockoutTime($identifier) / 60);
        throw new Exception("تم تجاوز عدد المحاولات المسموح بها. يرجى المحاولة بعد $minutes دقيقة");
    }

    $stmt = $conn->prepare(
        "SELECT id, full_name, email, password, status FROM clients WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $client = $stmt->get_result()->fetch_assoc();

    if (!$client) {
        throw new Exception('البريد الإلكتروني غير مسجل');
    }
    if ($client['status'] === 'banned') {
        throw new Exception('حسابك موقوف. تواصل مع الإدارة للاستفسار.');
    }
    if ($client['status'] !== 'active') {
        throw new Exception('حسابك غير مفعل حالياً.');
    }
    if (!password_verify($password, $client['password'])) {
        RateLimiter::recordFailure($identifier);
        throw new Exception('كلمة المرور غير صحيحة');
    }

    // Clear rate limiting on successful login
    RateLimiter::clearAttempts($identifier);

    $_SESSION['client_id']    = $client['id'];
    $_SESSION['client_name']  = $client['full_name'];
    $_SESSION['client_email'] = $client['email'];
    $_SESSION['user_type']    = 'client';

    if ($remember) {
        issueRememberCookie('client_remember');
    }

    $response['success']  = true;
    $response['message']  = 'مرحباً ' . $client['full_name'] . '!';
    $response['redirect'] = 'backend/client_dashboard.php';

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
