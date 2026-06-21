<?php
header('Content-Type: application/json');
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$student_id = intval($_GET['student_id'] ?? 0);
if ($student_id) {
    $enrollments = fetchAll($conn, "SELECT e.id, c.name as class_name, ay.year_name FROM enrollments e JOIN classes c ON e.class_id=c.id JOIN academic_years ay ON e.academic_year_id=ay.id WHERE e.student_id='$student_id' ORDER BY ay.start_date DESC");
} else {
    $enrollments = [];
}
echo json_encode($enrollments);
