<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/functions.php';

$school_id = $_GET['school'] ?? 1;
$school = fetchSingle($conn, "SELECT * FROM schools WHERE id = '$school_id' AND status = 1");
if (!$school) {
    $school = fetchSingle($conn, "SELECT * FROM schools WHERE status = 1 LIMIT 1");
    $school_id = $school['id'];
}
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
    $is_in_school = strpos($script_dir, '/school/') !== false || basename($script_dir) === 'school';
$root_path = $is_in_school ? '../' : '';

$current_page = $page_title ?? 'Home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Home' ?> - <?= htmlspecialchars($school['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= $root_path ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $root_path ?>index.php?school=<?= $school_id ?>">
            <i class="fas fa-school me-2" style="color:var(--primary)"></i><?= htmlspecialchars($school['name']) ?>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item"><a class="nav-link px-3 <?= $current_page==='Home'?'active':'' ?>" href="<?= $root_path ?>index.php?school=<?= $school_id ?>"><i class="fas fa-home me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link px-3 <?= $current_page==='About'?'active':'' ?>" href="<?= $root_path ?>school/about.php?school=<?= $school_id ?>"><i class="fas fa-info-circle me-1"></i>About</a></li>
                <li class="nav-item"><a class="nav-link px-3 <?= $current_page==='Notices'?'active':'' ?>" href="<?= $root_path ?>school/notices.php?school=<?= $school_id ?>"><i class="fas fa-bullhorn me-1"></i>Notices</a></li>
                <li class="nav-item"><a class="nav-link px-3 <?= $current_page==='Events'?'active':'' ?>" href="<?= $root_path ?>school/events.php?school=<?= $school_id ?>"><i class="fas fa-calendar-alt me-1"></i>Events</a></li>
                <li class="nav-item"><a class="nav-link px-3 <?= $current_page==='Gallery'?'active':'' ?>" href="<?= $root_path ?>school/gallery.php?school=<?= $school_id ?>"><i class="fas fa-images me-1"></i>Gallery</a></li>
                <li class="nav-item"><a class="nav-link px-3 <?= $current_page==='Contact'?'active':'' ?>" href="<?= $root_path ?>school/contact.php?school=<?= $school_id ?>"><i class="fas fa-envelope me-1"></i>Contact</a></li>
                <li class="nav-item"><a class="nav-link px-3 <?= $current_page==='Result Check'?'active':'' ?>" href="<?= $root_path ?>school/result_check.php?school=<?= $school_id ?>"><i class="fas fa-search me-1"></i>Results</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-sm px-3" style="background:var(--primary);color:#fff;border-radius:20px;" href="<?= $root_path ?>admin/login.php"><i class="fas fa-lock me-1"></i>Admin</a></li>
            </ul>
        </div>
    </div>
</nav>
