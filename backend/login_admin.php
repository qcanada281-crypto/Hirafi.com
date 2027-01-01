<?php
// ==================== ADMIN LOGIN ====================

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
    $password = $data['password'] ?? '';
    $role = $data['role'] ?? '';

    if (empty($email) || empty($password)) {
        throw new Exception('البريد الإلكتروني وكلمة المرور مطلوبة');
    }

    // Rate limiting check
    $identifier = $_SERVER['REMOTE_ADDR'] . ':' . $email;
    if (RateLimiter::isLocked($identifier)) {
        $lockoutTime = RateLimiter::getLockoutTime($identifier);
        throw new Exception('تم تجاوز عدد المحاولات المسموح بها. يرجى المحاولة بعد ' . ceil($lockoutTime / 60) . ' دقيقة');
    }

    // Check if admin table exists, if not create it
    $conn->query("CREATE TABLE IF NOT EXISTS admins (
        id INT PRIMARY KEY AUTO_INCREMENT,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(255),
        role VARCHAR(50) DEFAULT 'admin',
        status VARCHAR(20) DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Check if default admin exists, if not create one
    // SECURITY WARNING: This creates a default admin with weak credentials.
    // CHANGE THIS IMMEDIATELY AFTER FIRST LOGIN via admin panel or direct database update
    $check_admin = $conn->query("SELECT * FROM admins WHERE email = 'admin@hirafi.ma'");
    if ($check_admin->num_rows === 0) {
        $default_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admins (email, password, full_name, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", 'admin@hirafi.ma', $default_password, 'مدير النظام', 'admin');
        $stmt->execute();
    }

    $stmt = $conn->prepare("SELECT id, email, password, full_name, role FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('البريد الإلكتروني غير مسجل');
    }

    $admin = $result->fetch_assoc();

    if ($admin['password'] && password_verify($password, $admin['password'])) {
        // Clear rate limiting on successful login
        RateLimiter::clearAttempts($identifier);
        
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['user_type'] = 'admin';

        $response['success'] = true;
        $response['message'] = 'تم الدخول بنجاح';
        $response['redirect'] = 'admin_dashboard.html';
    } else {
        // Record failed attempt
        RateLimiter::recordFailure($identifier);
        throw new Exception('كلمة المرور غير صحيحة');
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
