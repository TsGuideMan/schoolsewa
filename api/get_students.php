<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$class_id = intval($_GET['class_id'] ?? 0);
$school_id = $_SESSION['school_id'] ?? 0;
$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;

if (!$class_id || !$cy_id) { echo json_encode([]); exit; }

$students = fetchAll($conn, "SELECT e.id as enroll_id, s.id, s.first_name, s.last_name, s.reg_no, e.roll_no 
    FROM enrollments e JOIN students s ON e.student_id = s.id 
    WHERE e.class_id = '$class_id' AND e.academic_year_id = '$cy_id' AND e.status = 'active'
    ORDER BY e.roll_no ASC");
echo json_encode($students);
