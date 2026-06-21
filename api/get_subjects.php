<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$class_id = intval($_GET['class_id'] ?? 0);
$school_id = $_SESSION['school_id'] ?? 0;

if (!$class_id) { echo json_encode([]); exit; }

$subjects = fetchAll($conn, "SELECT id, name, full_mark, pass_mark FROM subjects WHERE class_id = '$class_id' AND school_id = '$school_id' AND status = 1 ORDER BY name");
echo json_encode($subjects);
