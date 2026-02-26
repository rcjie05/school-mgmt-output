<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('registrar');

$input = json_decode(file_get_contents('php://input'), true);
$student_id = intval($input['student_id'] ?? 0);

$conn = getDBConnection();
$stmt = $conn->prepare("UPDATE study_loads SET status = 'finalized' WHERE student_id = ? AND status = 'draft'");
$stmt->bind_param("i", $student_id);

if ($stmt->execute()) {
    createNotification($conn, $student_id, 'Study Load Assigned', 'Your study load has been finalized. You can now view your enrolled subjects.');
    logAction($conn, $_SESSION['user_id'], "Finalized student study load", 'users', $student_id);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
$conn->close();
?>
