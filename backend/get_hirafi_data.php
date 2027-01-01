<?php
// ==================== GET HIRAFI DATA (duplicate of get_student_data.php) ====================

header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$response = ['success' => false, 'data' => null];

try {
    if (!isset($_SESSION['craftsman_id'])) {
        throw new Exception('غير مصرح');
    }

    $craftsman_id = $_SESSION['craftsman_id'];

    // Fixed: Replace SELECT * with specific columns for security and performance
    $stmt = $conn->prepare("SELECT id, craftsman_id, full_name, email, phone, city, profession, specialization, experience_years, experience_label, date_of_birth, gender, grade, bio, excerpt, avatar, profile_image, rating, total_reviews, is_featured, badge_type, status, trust_score, completed_jobs, reputation_score, whatsapp, working_hours, address FROM craftsmen WHERE id = ?");
    $stmt->bind_param("i", $craftsman_id);
    $stmt->execute();
    $craftsman = $stmt->get_result()->fetch_assoc();

    if (!$craftsman) {
        throw new Exception('الحرفي غير موجود');
    }

    $grades_stmt = $conn->prepare("SELECT id, craftsman_id, grade_label, grade_value, notes, created_at FROM grades WHERE craftsman_id = ?");
    $grades_stmt->bind_param("i", $craftsman_id);
    $grades_stmt->execute();
    $grades = $grades_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $docs_stmt = $conn->prepare("SELECT id, craftsman_id, document_type, file_path, file_name, file_size, mime_type, created_at FROM documents WHERE craftsman_id = ?");
    $docs_stmt->bind_param("i", $craftsman_id);
    $docs_stmt->execute();
    $documents = $docs_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $response['success'] = true;
    $response['data'] = [
        'craftsman' => $craftsman,
        'grades' => $grades,
        'documents' => $documents
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
