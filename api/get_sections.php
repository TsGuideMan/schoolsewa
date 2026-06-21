<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (!isset($_GET['class_id'])) {
    echo json_encode([]);
    exit;
}

$class_id = intval($_GET['class_id']);
$school_id = intval($_GET['school_id'] ?? 0);

// Try to get from session if available, otherwise from DB
if (!$school_id && isset($_SESSION['school_id'])) {
    $school_id = $_SESSION['school_id'];
}

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;

$sections = fetchAll($conn, "SELECT id, name FROM sections WHERE class_id = '$class_id' AND academic_year_id = '$cy_id' AND status = 1 ORDER BY name");
echo json_encode($sections);
