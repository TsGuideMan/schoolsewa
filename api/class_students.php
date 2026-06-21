<?php
header('Content-Type: application/json');
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$class_id = intval($_GET['class_id'] ?? 0);
if ($class_id) {
    $students = fetchAll($conn, "SELECT s.id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no FROM students s JOIN enrollments e ON e.student_id=s.id AND e.status='active' WHERE e.class_id='$class_id' AND s.status=1 ORDER BY s.first_name");
} else {
    $students = [];
}
echo json_encode($students);
