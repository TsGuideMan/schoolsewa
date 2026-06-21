<?php
ob_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/functions.php';

if (!isLoggedIn()) {
    setFlash('warning', 'Please login first.');
    $parts = explode('/', trim($_SERVER['PHP_SELF'], '/'));
    $depth = count($parts) > 2 ? count($parts) - 2 : 0;
    redirect(str_repeat('../', $depth) . 'login.php');
}

$role = $_SESSION['role'] ?? '';
$full_name = $_SESSION['full_name'] ?? '';

$parts = explode('/', trim(dirname($_SERVER['PHP_SELF']), '/'));
$base = '';
for ($i = count($parts) - 1; $i >= 0; $i--) {
    if ($parts[$i] === 'admin') break;
    $base .= '../';
}
$admin_url = $base;
$asset_url = $base . '../';

$is_super_access = false;

// Super Admin: entering a school from the super panel (redirect to clean URL)
if (isset($_GET['super_access']) && $role === 'superadmin') {
    $_SESSION['super_access_school_id'] = intval($_GET['super_access']);
    $clean_url = strtok($_SERVER['REQUEST_URI'], '?');
    redirect($clean_url);
}

// Super Admin: exiting school admin mode
if (isset($_GET['exit_super_access']) && $role === 'superadmin') {
    unset($_SESSION['super_access_school_id']);
    redirect($asset_url . 'superadmin/index.php');
}

// Determine current school_id
if (isset($_SESSION['super_access_school_id']) && $role === 'superadmin') {
    $school_id = intval($_SESSION['super_access_school_id']);
    $is_super_access = true;
} else {
    $school_id = $_SESSION['school_id'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Dashboard' ?> - SchoolSewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= $asset_url ?>assets/css/style.css" rel="stylesheet">
    <?php if (isset($extra_css)) echo $extra_css; ?>
    <script>window._BS_DATA = <?= json_encode($bs_months ?? getBsMonthsData()) ?>;</script>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <h5><i class="fas fa-<?= $is_super_access ? 'crown' : 'school' ?> me-2"></i><?= $is_super_access ? 'Super Admin' : 'SchoolSewa' ?></h5>
        <small><?= getSchoolName($conn, $school_id) ?></small>
        <?php if ($is_super_access): ?>
        <a href="?exit_super_access=1" class="d-block small" style="color:#a855f7;font-size:.65rem;margin-top:2px;"><i class="fas fa-arrow-left me-1"></i>Back to Super Panel</a>
        <?php endif; ?>
    </div>
<?php
// Helper: check if any page in a group is active
function menuActive($pages) {
    foreach ($pages as $p) {
        if (strpos($_SERVER['PHP_SELF'], $p) !== false) return true;
    }
    return false;
}
$is_academic = menuActive(['academic_years','classes.php','sections.php','subjects','homework']);
$is_student = menuActive(['students','attendance','id_card','scholarship','undo_upgrade']);
$is_people = menuActive(['teachers','certificates']);
$is_exam = menuActive(['exams','marksheet','ranking','manage_exam']);
$is_finance = menuActive(['fees']);
$is_content = menuActive(['notices','events','gallery']);
?>
    <?php if ($is_super_access): ?>
    <div class="px-3 py-2" style="background:rgba(124,58,237,.12);border-bottom:1px solid rgba(124,58,237,.2);">
        <form method="GET" class="d-flex gap-1 align-items-center">
            <i class="fas fa-school" style="color:#7c3aed;font-size:.75rem;"></i>
            <select name="super_access" class="form-select form-select-sm" style="font-size:.72rem;padding:2px 4px;background:#1e293b;color:#fff;border:1px solid #334155;" onchange="this.form.submit()">
                <?php $all_schools = fetchAll($conn, "SELECT id, name FROM schools ORDER BY name");
                foreach ($all_schools as $sch): ?>
                <option value="<?= $sch['id'] ?>" <?= $school_id==$sch['id']?'selected':'' ?>><?= htmlspecialchars($sch['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button type="submit" class="btn btn-sm" style="background:#7c3aed;color:#fff;padding:1px 6px;font-size:.65rem;">Go</button></noscript>
        </form>
    </div>
    <?php endif; ?>
    <div class="sidebar-menu">
        <a href="<?= $admin_url ?>dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>

        <div class="nav-group <?= $is_student ? 'expanded' : '' ?>">
            <a href="#" class="nav-link nav-parent" data-toggle="submenu">
                <i class="fas fa-user-graduate"></i><span>Student Entry</span><i class="fas fa-chevron-down ms-auto arrow"></i>
            </a>
            <div class="nav-submenu">
                <a href="<?= $admin_url ?>students/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'students') !== false && strpos($_SERVER['PHP_SELF'], 'scholarship')===false && strpos($_SERVER['PHP_SELF'], 'undo_upgrade')===false && strpos($_SERVER['PHP_SELF'], 'id_card')===false ? 'active' : '' ?>"><i class="fas fa-info-circle"></i> Student Information</a>
                <a href="<?= $admin_url ?>students/scholarship.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'scholarship') !== false ? 'active' : '' ?>"><i class="fas fa-award"></i> Scholarship</a>
                <a href="<?= $admin_url ?>attendance/mark.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'attendance') !== false ? 'active' : '' ?>"><i class="fas fa-check-circle"></i> Attendance</a>
                <a href="<?= $admin_url ?>students/" class="nav-link"><i class="fas fa-edit"></i> Update</a>
                <a href="<?= $admin_url ?>students/id_card.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'id_card') !== false ? 'active' : '' ?>"><i class="fas fa-id-card"></i> ID Card</a>
                <a href="<?= $admin_url ?>students/undo_upgrade.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'undo_upgrade') !== false ? 'active' : '' ?>"><i class="fas fa-undo"></i> Undo Upgrade</a>
            </div>
        </div>

        <div class="nav-group <?= $is_exam ? 'expanded' : '' ?>">
            <a href="#" class="nav-link nav-parent" data-toggle="submenu">
                <i class="fas fa-clipboard-check"></i><span>Manage Exam</span><i class="fas fa-chevron-down ms-auto arrow"></i>
            </a>
            <div class="nav-submenu">
                <a href="<?= $admin_url ?>manage_exam/application.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'application') !== false ? 'active' : '' ?>"><i class="fas fa-file-alt"></i> Application Form</a>
                <a href="<?= $admin_url ?>manage_exam/admit_card.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'admit_card') !== false ? 'active' : '' ?>"><i class="fas fa-id-card"></i> Admit Card</a>
                <a href="<?= $admin_url ?>manage_exam/marks_entry_1_5.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'marks_entry_1_5') !== false ? 'active' : '' ?>"><i class="fas fa-pen"></i> Marks Entry(1-5)</a>
                <a href="<?= $admin_url ?>manage_exam/marks_entry_6_12.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'marks_entry_6_12') !== false ? 'active' : '' ?>"><i class="fas fa-pen"></i> Marks Entry(6-12)</a>
                <a href="<?= $admin_url ?>manage_exam/mark_wise_ledger.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'mark_wise_ledger') !== false ? 'active' : '' ?>"><i class="fas fa-list"></i> Mark wise ledger</a>
                <a href="<?= $admin_url ?>manage_exam/grade_wise_ledger.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'grade_wise_ledger') !== false ? 'active' : '' ?>"><i class="fas fa-list"></i> Grade wise ledger</a>
                <a href="<?= $admin_url ?>manage_exam/grade_sheet.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'grade_sheet') !== false ? 'active' : '' ?>"><i class="fas fa-file-pdf"></i> Grade Sheet</a>
                <a href="<?= $admin_url ?>manage_exam/cumulative_sheet.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'cumulative_sheet') !== false ? 'active' : '' ?>"><i class="fas fa-table"></i> Cumulative Sheet</a>
                <a href="<?= $admin_url ?>manage_exam/control_sheet.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'control_sheet') !== false ? 'active' : '' ?>"><i class="fas fa-clipboard-list"></i> Control Sheet</a>
                <a href="<?= $admin_url ?>manage_exam/chance_exam.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'chance_exam') !== false ? 'active' : '' ?>"><i class="fas fa-redo"></i> Chance Exam Sheet</a>
                <a href="<?= $admin_url ?>manage_exam/supplementary.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'supplementary') !== false ? 'active' : '' ?>"><i class="fas fa-plus-circle"></i> Supplementary Exam</a>
            </div>
        </div>

        <div class="nav-group <?= $is_academic ? 'expanded' : '' ?>">
            <a href="#" class="nav-link nav-parent" data-toggle="submenu">
                <i class="fas fa-book-open"></i><span>Academics</span><i class="fas fa-chevron-down ms-auto arrow"></i>
            </a>
            <div class="nav-submenu">
                <a href="<?= $admin_url ?>academic_years.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'academic_years') !== false ? 'active' : '' ?>"><i class="fas fa-calendar-alt"></i> Academic Years</a>
                <a href="<?= $admin_url ?>classes.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'classes.php') !== false ? 'active' : '' ?>"><i class="fas fa-layer-group"></i> Classes</a>
                <a href="<?= $admin_url ?>sections.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'sections') !== false ? 'active' : '' ?>"><i class="fas fa-columns"></i> Sections</a>
                <a href="<?= $admin_url ?>subjects/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'subjects') !== false ? 'active' : '' ?>"><i class="fas fa-book"></i> Subjects</a>
                <a href="<?= $admin_url ?>homework/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'homework') !== false ? 'active' : '' ?>"><i class="fas fa-pencil-alt"></i> Homework</a>
            </div>
        </div>

        <div class="nav-group <?= $is_people ? 'expanded' : '' ?>">
            <a href="#" class="nav-link nav-parent" data-toggle="submenu">
                <i class="fas fa-users"></i><span>People</span><i class="fas fa-chevron-down ms-auto arrow"></i>
            </a>
            <div class="nav-submenu">
                <a href="<?= $admin_url ?>teachers/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'teachers') !== false ? 'active' : '' ?>"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
                <a href="<?= $admin_url ?>certificates/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'certificates') !== false ? 'active' : '' ?>"><i class="fas fa-award"></i> Certificates</a>
            </div>
        </div>

        <div class="nav-group <?= $is_finance ? 'expanded' : '' ?>">
            <a href="#" class="nav-link nav-parent" data-toggle="submenu">
                <i class="fas fa-money-bill-wave"></i><span>Finance</span><i class="fas fa-chevron-down ms-auto arrow"></i>
            </a>
            <div class="nav-submenu">
                <a href="<?= $admin_url ?>fees/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'fees') !== false ? 'active' : '' ?>"><i class="fas fa-receipt"></i> Fee Management</a>
            </div>
        </div>

        <div class="nav-group <?= $is_content ? 'expanded' : '' ?>">
            <a href="#" class="nav-link nav-parent" data-toggle="submenu">
                <i class="fas fa-palette"></i><span>Content</span><i class="fas fa-chevron-down ms-auto arrow"></i>
            </a>
            <div class="nav-submenu">
                <a href="<?= $admin_url ?>notices/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'notices') !== false ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> Notices</a>
                <a href="<?= $admin_url ?>events/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'events') !== false ? 'active' : '' ?>"><i class="fas fa-calendar-day"></i> Events</a>
                <a href="<?= $admin_url ?>gallery/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'gallery') !== false ? 'active' : '' ?>"><i class="fas fa-images"></i> Gallery</a>
            </div>
        </div>
    </div>

    <div class="sidebar-footer">
        <a href="<?= $admin_url ?>settings.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'settings') !== false ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="<?= $asset_url ?>logout.php" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <?php if ($is_super_access): ?>
    <div class="super-mode-banner" style="background:linear-gradient(90deg,#4c1d95,#7c3aed);color:#fff;padding:4px 16px;display:flex;align-items:center;justify-content:space-between;font-size:.8rem;">
        <span><i class="fas fa-crown me-1"></i> Super Admin Mode — <strong><?= getSchoolName($conn, $school_id) ?></strong></span>
        <a href="?exit_super_access=1" class="text-white text-decoration-none small" style="opacity:.9;"><i class="fas fa-arrow-left me-1"></i> Back to Super Admin Panel</a>
    </div>
    <?php endif; ?>
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <button class="btn btn-sm btn-outline-secondary" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <span class="ms-2 fw-semibold"><?= $page_title ?? 'Dashboard' ?></span>
        </div>
        <div class="dropdown user-dropdown">
            <button class="btn d-flex align-items-center gap-2 border-0 user-dropdown-btn" data-bs-toggle="dropdown">
                <div class="text-end d-none d-md-block lh-1">
                    <div class="small fw-bold"><?= ucfirst($role) ?></div>
                    <small class="text-muted"><?= $full_name ?></small>
                </div>
                <i class="fas fa-user-circle" style="font-size:1.1rem;color:#555;opacity:0.7;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><h6 class="dropdown-header"><?= $full_name ?></h6></li>
                <li><a class="dropdown-item" href="<?= $admin_url ?>profile.php"><i class="fas fa-user-circle me-2"></i>Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= $admin_url ?>download.php"><i class="fas fa-download me-2"></i>Download</a></li>
                <li><a class="dropdown-item" href="<?= $admin_url ?>user_manual.php"><i class="fas fa-book me-2"></i>User Manual</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= $admin_url ?>settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
                <li><a class="dropdown-item text-danger" href="<?= $asset_url ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
    <div class="page-content">
        <?= flash() ?>
