<?php
// Global helper functions

/**
 * Escape string for safe SQL
 */
function escape($conn, $value) {
    return mysqli_real_escape_string($conn, $value);
}

/**
 * Execute query and return result
 */
function query($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Query Error: " . mysqli_error($conn) . "<br>SQL: " . $sql);
    }
    return $result;
}

/**
 * Fetch single row as associative array
 */
function fetchSingle($conn, $sql) {
    $result = query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

/**
 * Fetch all rows as associative array
 */
function fetchAll($conn, $sql) {
    $result = query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

/**
 * Get total count from a table with optional where clause
 */
function getCount($conn, $table, $where = "") {
    $sql = "SELECT COUNT(*) as total FROM $table";
    if ($where) $sql .= " WHERE $where";
    $row = fetchSingle($conn, $sql);
    return $row ? $row['total'] : 0;
}

/**
 * Get current academic year for a school
 */
function getCurrentAcademicYear($conn, $school_id) {
    $school_id = escape($conn, $school_id);
    return fetchSingle($conn, "SELECT * FROM academic_years WHERE school_id = '$school_id' AND is_current = 1 AND status = 1");
}

/**
 * Generate a unique registration number
 */
function generateRegNo($conn, $school_id) {
    $year = date('Y');
    $prefix = "SCH" . $school_id . "/" . $year . "/";
    $result = query($conn, "SELECT MAX(reg_no) as max_reg FROM students WHERE reg_no LIKE '$prefix%'");
    $row = mysqli_fetch_assoc($result);
    if ($row['max_reg']) {
        $parts = explode('/', $row['max_reg']);
        $num = intval(end($parts)) + 1;
    } else {
        $num = 1;
    }
    return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
}

/**
 * Generate receipt number
 */
function generateReceiptNo($conn, $school_id) {
    $year = date('Y');
    $prefix = "RCP/" . $school_id . "/" . $year . "/";
    $result = query($conn, "SELECT MAX(receipt_no) as max_rcp FROM payments WHERE receipt_no LIKE '$prefix%'");
    $row = mysqli_fetch_assoc($result);
    if ($row['max_rcp']) {
        $parts = explode('/', $row['max_rcp']);
        $num = intval(end($parts)) + 1;
    } else {
        $num = 1;
    }
    return $prefix . str_pad($num, 5, '0', STR_PAD_LEFT);
}

/**
 * Calculate grade based on marks
 */
function calculateGrade($marks, $full_mark = 100) {
    $percentage = ($marks / $full_mark) * 100;
    if ($percentage >= 90) return 'A+';
    if ($percentage >= 80) return 'A';
    if ($percentage >= 70) return 'B+';
    if ($percentage >= 60) return 'B';
    if ($percentage >= 50) return 'C+';
    if ($percentage >= 40) return 'C';
    if ($percentage >= 35) return 'D';
    return 'NG';
}

/**
 * Get grade point
 */
function getGradePoint($grade) {
    $points = ['A+' => 4.0, 'A' => 3.6, 'B+' => 3.2, 'B' => 2.8, 'C+' => 2.4, 'C' => 2.0, 'D' => 1.6, 'NG' => 0.0];
    return $points[$grade] ?? 0;
}

/**
 * Upload file helper
 */
function uploadFile($file, $target_dir, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf']) {
    $target_dir = rtrim($target_dir, '/') . '/';
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $filename = time() . '_' . basename($file['name']);
    $target_file = $target_dir . $filename;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (!in_array($file_type, $allowed_types)) {
        return ['success' => false, 'error' => 'File type not allowed'];
    }

    if ($file['size'] > 5242880) { // 5MB
        return ['success' => false, 'error' => 'File too large (max 5MB)'];
    }

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'filename' => $filename];
    }
    return ['success' => false, 'error' => 'Upload failed'];
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Display flash message
 */
function flash() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $message = $_SESSION['flash']['message'];
        unset($_SESSION['flash']);
        return "<div class='alert alert-$type alert-dismissible fade show'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
               </div>";
    }
    return '';
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check role
 */
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Redirect
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Get school name
 */
function getSchoolName($conn, $school_id) {
    $school = fetchSingle($conn, "SELECT name FROM schools WHERE id = '$school_id'");
    return $school ? $school['name'] : 'N/A';
}

/**
 * Get class name by id
 */
function getClassName($conn, $class_id) {
    $class = fetchSingle($conn, "SELECT name FROM classes WHERE id = '$class_id'");
    return $class ? $class['name'] : 'N/A';
}

/**
 * Format date to Nepali style
 */
function formatDate($date, $format = 'M d, Y') {
    if (!$date || $date == '0000-00-00') return '-';
    return date($format, strtotime($date));
}

/**
 * Get month name in English
 */
function getMonthName($month_num) {
    $months = ['', 'Baisakh', 'Jestha', 'Ashad', 'Shrawan', 'Bhadra', 'Ashwin', 'Kartik', 'Mangsir', 'Poush', 'Magh', 'Falgun', 'Chaitra'];
    return $months[$month_num] ?? '';
}

/**
 * Add audit log entry
 */
function addAuditLog($conn, $action, $entity_type = null, $entity_id = null, $details = null) {
    $user_id = $_SESSION['user_id'] ?? 0;
    $school_id = $_SESSION['school_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $school_val = $school_id ? "'$school_id'" : "NULL";
    $etype = $entity_type ? "'" . mysqli_real_escape_string($conn, $entity_type) . "'" : "NULL";
    $eid = $entity_id ? intval($entity_id) : "NULL";
    $det = $details ? "'" . mysqli_real_escape_string($conn, $details) . "'" : "NULL";
    $act = mysqli_real_escape_string($conn, $action);
    mysqli_query($conn, "INSERT INTO audit_logs (user_id, school_id, action, entity_type, entity_id, details, ip_address) VALUES ('$user_id', $school_val, '$act', $etype, $eid, $det, '$ip')");
}

/**
 * Generate certificate number
 */
function generateCertNumber($conn, $school_id, $type) {
    $prefix = strtoupper(substr($type, 0, 3));
    $year = date('Y');
    $row = fetchSingle($conn, "SELECT COUNT(*) as c FROM certificates WHERE school_id='$school_id' AND YEAR(created_at)='$year'");
    $num = ($row['c'] ?? 0) + 1;
    return $prefix . '/' . $school_id . '/' . $year . '/' . str_pad($num, 5, '0', STR_PAD_LEFT);
}

/**
 * Generate QR data for certificate verification
 */
function generateCertQR($cert_id, $cert_number) {
    $base = dirname($_SERVER['SCRIPT_NAME']);
    return "http://$_SERVER[HTTP_HOST]" . rtrim($base, '/') . "/verify.php?cert=" . urlencode($cert_number);
}

/**
 * Get Nepal grading system
 */
function nepalGrade($percentage) {
    if ($percentage >= 90) return ['grade'=>'A+','gp'=>4.0,'description'=>'Outstanding'];
    if ($percentage >= 80) return ['grade'=>'A','gp'=>3.6,'description'=>'Excellent'];
    if ($percentage >= 70) return ['grade'=>'B+','gp'=>3.2,'description'=>'Very Good'];
    if ($percentage >= 60) return ['grade'=>'B','gp'=>2.8,'description'=>'Good'];
    if ($percentage >= 50) return ['grade'=>'C+','gp'=>2.4,'description'=>'Above Average'];
    if ($percentage >= 40) return ['grade'=>'C','gp'=>2.0,'description'=>'Average'];
    if ($percentage >= 35) return ['grade'=>'D','gp'=>1.6,'description'=>'Below Average'];
    return ['grade'=>'NG','gp'=>0.0,'description'=>'Non-Graded'];
}

/**
 * Nepali calendar functions
 */
function bsMonths() {
    return ['Baisakh','Jestha','Ashad','Shrawan','Bhadra','Ashwin','Kartik','Mangsir','Poush','Magh','Falgun','Chaitra'];
}
function bsDays() {
    return ['Aaitabar','Sombar','Mangalbar','Budhabar','Bihibar','Sukrabar','Sanibar'];
}

$GLOBALS['bs_month_days'] = [
    [30,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,31,30,29,30,29,30,30],[31,31,32,32,31,30,30,29,30,29,30,30],[31,32,31,32,31,30,30,30,29,29,30,31],[30,32,31,32,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],[31,32,31,32,31,30,30,30,29,30,29,31],
    [31,32,31,32,31,30,30,30,29,30,29,31],[31,31,32,31,31,30,30,30,29,30,29,31],
];

function adToBs($ad_date) {
    if (!$ad_date || $ad_date == '0000-00-00') return ['year'=>'','month'=>'','day'=>'','bs'=>'','month_name'=>'','day_name'=>''];
    $ref_ad = strtotime('1943-04-14');
    $target = strtotime($ad_date);
    $diff_days = floor(($target - $ref_ad) / 86400);
    if ($diff_days < 0) return ['year'=>'','month'=>'','day'=>'','bs'=>'','month_name'=>'','day_name'=>''];
    $bs_year = 2000; $bs_month = 0; $total_days = 0;
    foreach ($GLOBALS['bs_month_days'] as $y_idx => $months) {
        $year_days = array_sum($months);
        if ($diff_days < $total_days + $year_days) {
            $bs_year = 2000 + $y_idx;
            foreach ($months as $m_idx => $days) {
                if ($diff_days < $total_days + $days) { $bs_month = $m_idx + 1; $bs_day = $diff_days - $total_days + 1; break 2; }
                $total_days += $days;
            }
        }
        $total_days += $year_days;
    }
    $months = bsMonths(); $days = bsDays();
    $day_idx = date('w', $target);
    return ['year'=>$bs_year,'month'=>sprintf('%02d',$bs_month),'day'=>sprintf('%02d',$bs_day),'bs'=>sprintf("%04d-%02d-%02d",$bs_year,$bs_month,$bs_day),'month_name'=>$months[$bs_month-1]??'','day_name'=>$days[$day_idx]??'','formatted'=>sprintf("%04d-%02d-%02d BS (%s %d)",$bs_year,$bs_month,$bs_day,$months[$bs_month-1]??'',$bs_day)];
}

function currentBsDate() { return adToBs(date('Y-m-d')); }
function getBsMonthsData() {
    global $bs_month_days;
    $data = [];
    foreach ($bs_month_days as $idx => $months) {
        $data[2000 + $idx] = $months;
    }
    return $data;
}
function bsDate($ad_date, $format='full') {
    $bs = adToBs($ad_date);
    if (!$bs['year']) return '-';
    if ($format==='full') return $bs['year'].'-'.$bs['month'].'-'.$bs['day'].' BS';
    if ($format==='short') return $bs['year'].'/'.$bs['month'].'/'.$bs['day'];
    return $bs['formatted'];
}
