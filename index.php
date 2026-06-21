<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isset($_GET['school'])) {
    $school_id = intval($_GET['school']);
    $school = fetchSingle($conn, "SELECT * FROM schools WHERE id = '$school_id' AND status = 1");
    if ($school) {
        include 'school/home.php';
        exit;
    }
}

$schools = fetchAll($conn, "SELECT * FROM schools WHERE status = 1 ORDER BY name");
$total_schools = count($schools);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolSewa - Multi-School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body style="font-family:system-ui,sans-serif;background:#f8fafc;">
<!-- Navbar -->
<nav class="navbar navbar-expand-sm navbar-dark" style="background:#0f172a;padding:10px 20px;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php" style="font-size:1.1rem;"><i class="fas fa-school me-2 text-primary" style="color:#a855f7 !important;"></i>SchoolSewa</a>
        <div class="d-flex gap-2">
            <a href="admin/login.php" class="btn btn-sm" style="background:#7c3aed;color:#fff;border-radius:6px;font-size:12px;"><i class="fas fa-lock me-1"></i>Admin</a>
            <a href="superadmin/login.php" class="btn btn-sm btn-outline-light" style="border-radius:6px;font-size:12px;"><i class="fas fa-crown me-1"></i>Super</a>
        </div>
    </div>
</nav>

<!-- Hero -->
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 50%,#0f172a 100%);padding:60px 20px 50px;text-align:center;">
    <div class="container">
        <i class="fas fa-school" style="font-size:3rem;color:#a855f7;opacity:.9;"></i>
        <h1 style="font-size:2.5rem;font-weight:800;color:#fff;margin:12px 0 5px;letter-spacing:-1px;">SchoolSewa</h1>
        <p style="color:#a855f7;font-size:1.05rem;font-weight:500;">Multi-School Management Platform</p>
        <p style="color:#94a3b8;max-width:600px;margin:15px auto 0;font-size:.95rem;">
            Complete school management system — students, teachers, attendance, exams, fees, notices, events &amp; gallery. ECD-12, multi-year, multi-school.
        </p>
        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
            <a href="admin/login.php" class="btn btn-lg fw-bold" style="background:#7c3aed;color:#fff;padding:10px 30px;border-radius:10px;font-size:14px;"><i class="fas fa-lock me-2"></i>Admin Login</a>
            <a href="superadmin/login.php" class="btn btn-lg fw-bold" style="background:transparent;color:#fff;border:2px solid #334155;padding:10px 30px;border-radius:10px;font-size:14px;"><i class="fas fa-crown me-2"></i>Super Admin</a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="container" style="margin-top:-25px;">
    <div class="row justify-content-center g-2">
        <div class="col-md-4 col-6"><div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;"><h4 style="color:#7c3aed;font-weight:800;"><?= $total_schools ?></h4><small class="text-muted">Schools</small></div></div>
        <div class="col-md-4 col-6"><div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;"><h4 style="color:#7c3aed;font-weight:800;">ECD-12</h4><small class="text-muted">Grade Levels</small></div></div>
        <div class="col-md-4 col-6"><div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;"><h4 style="color:#7c3aed;font-weight:800;">NPR</h4><small class="text-muted">Currency</small></div></div>
    </div>
</div>

<!-- School List -->
<div class="container py-5">
    <h5 class="text-center mb-4 fw-bold" style="color:#0f172a;"><i class="fas fa-building me-2" style="color:#7c3aed;"></i>Our Schools</h5>
    <?php if ($total_schools > 0): ?>
    <div class="row justify-content-center g-3">
        <?php foreach ($schools as $s): ?>
        <div class="col-md-4 col-lg-3">
            <a href="index.php?school=<?= $s['id'] ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;transition:.2s;">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-school" style="font-size:1.8rem;color:#7c3aed;"></i>
                        <h6 class="mt-2 mb-1 fw-bold" style="color:#0f172a;font-size:14px;"><?= htmlspecialchars($s['name']) ?></h6>
                        <?php if (!empty($s['address'])): ?><small class="text-muted"><i class="fas fa-map-pin me-1"></i><?= htmlspecialchars($s['address']) ?></small><?php endif; ?>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="text-center text-muted">No schools registered yet.</p>
    <?php endif; ?>
</div>

<!-- Features -->
<div style="background:#fff;padding:40px 0;border-top:1px solid #e2e8f0;">
    <div class="container">
        <h5 class="text-center mb-4 fw-bold" style="color:#0f172a;"><i class="fas fa-star me-2" style="color:#7c3aed;"></i>Features</h5>
        <div class="row g-2 justify-content-center">
            <?php
            $features = [
                ['fa-users', 'Student & Teacher Mgmt', 'Full CRUD with enrollment, profiles, and reports.'],
                ['fa-check-circle', 'Attendance', 'Daily attendance tracking with filters.'],
                ['fa-file-alt', 'Exams & Results', 'Create exams, record marks, calculate grades.'],
                ['fa-receipt', 'Fee Management', 'Structures, categories, payments & collection.'],
                ['fa-bullhorn', 'Notices & Events', 'Publish notices, manage school calendar.'],
                ['fa-images', 'Gallery', 'Upload and organize photos in albums.'],
            ];
            foreach ($features as $f): ?>
            <div class="col-md-4 col-6"><div class="p-3 text-center"><i class="fas <?= $f[0] ?>" style="font-size:1.3rem;color:#7c3aed;"></i><h6 class="mt-2 mb-1 fw-bold" style="font-size:13px;"><?= $f[1] ?></h6><small class="text-muted"><?= $f[2] ?></small></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Footer -->
<div style="background:#0f172a;color:#94a3b8;text-align:center;padding:20px;font-size:12px;">
    &copy; <?= date('Y') ?> SchoolSewa. All rights reserved.
</div>
</body>
</html>
