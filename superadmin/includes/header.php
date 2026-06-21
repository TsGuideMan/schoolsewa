<?php
ob_start();
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';

if (!isLoggedIn() || !hasRole('superadmin')) {
    setFlash('warning', 'Please login as Super Admin.');
    redirect('login.php');
}

$full_name = $_SESSION['full_name'] ?? 'Super Admin';
$page_title = $page_title ?? 'Dashboard';
// Compute base URL dynamically
$script_path = dirname($_SERVER['SCRIPT_NAME']);
$depth = substr_count(trim($script_path, '/'), '/');
$base_url = $depth > 0 ? str_repeat('../', $depth) : './';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - Super Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/style.css" rel="stylesheet">
    <style>
        :root { --primary: #7c3aed; --primary-dark: #6d28d9; --sidebar-bg: #0f172a; --sidebar-hover: #1e293b; --sidebar-active: #7c3aed; }
        .sidebar { background: var(--sidebar-bg); width:220px; position:fixed; left:0; top:0; bottom:0; display:flex; flex-direction:column; transition:0.3s; z-index:1000; }
        .sidebar-brand { background: linear-gradient(135deg, #7c3aed, #a855f7); padding:12px 15px; text-align:center; }
        .sidebar-brand h5 { color:#fff; margin:0; font-size:15px; font-weight:700; }
        .sidebar-brand small { color:rgba(255,255,255,.7); font-size:11px; }
        .sidebar-menu { flex:1; overflow-y:auto; padding:8px 0; }
        .sidebar-menu .nav-link { display:flex; align-items:center; gap:10px; padding:8px 18px; color:#94a3b8; font-size:13px; text-decoration:none; transition:0.2s; }
        .sidebar-menu .nav-link:hover { background:var(--sidebar-hover); color:#fff; }
        .sidebar-menu .nav-link.active { background:var(--sidebar-active); color:#fff; }
        .sidebar-menu .nav-link i { width:18px; text-align:center; font-size:14px; }
        .sidebar-footer { border-top:1px solid #1e293b; padding:8px 0; }
        .sidebar-footer .nav-link { display:flex; align-items:center; gap:10px; padding:8px 18px; color:#94a3b8; font-size:13px; text-decoration:none; transition:0.2s; }
        .sidebar-footer .nav-link:hover { background:var(--sidebar-hover); color:#fff; }
        .sidebar-footer .nav-link.active { background:var(--sidebar-active); color:#fff; }
        .sidebar-footer .nav-link i { width:18px; text-align:center; font-size:14px; }
        .sidebar.collapsed { width:0; overflow:hidden; }
        .main-content { margin-left:220px; transition:0.3s; min-height:100vh; }
        .sidebar.collapsed ~ .main-content { margin-left:0; }
        .topbar { background:#fff; padding:10px 20px; border-bottom:2px solid #7c3aed; display:flex; align-items:center; justify-content:space-between; }
        .page-content { padding:15px 20px; }
        .user-dropdown-btn { background:transparent !important; border:none; }
        .badge-super { background:#7c3aed; color:#fff; }
        .stat-card-super { border-left:3px solid #7c3aed; transition:0.2s; }
        .stat-card-super:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,.1); }
        .table-header { display:flex; justify-content:space-between; align-items:center; padding:10px 12px; background:#f8fafc; border-bottom:1px solid #e2e8f0; }
        .table-container { border:1px solid #e2e8f0; border-radius:6px; overflow:hidden; background:#fff; }
        .table-container table { margin-bottom:0; }
        .table-container th { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.3px; padding:6px 8px !important; }
        .table-container td { font-size:13px; padding:6px 8px !important; vertical-align:middle; }
        .form-label { margin-bottom:2px; font-size:12px; font-weight:500; }
        .form-control-sm, .form-select-sm { font-size:12px; padding:3px 8px; }
        .modal-header { padding:10px 15px; }
        .modal-body { padding:12px 15px; }
        .modal-footer { padding:8px 15px; }
        .modal-title { font-size:14px; font-weight:600; }
        .card-header h6 { font-size:13px; }
        .card-body { font-size:13px; }
        @media (max-width:768px) {
            .sidebar { left:-220px; }
            .sidebar.show { left:0; }
            .main-content { margin-left:0; }
        }
        .nav-tabs .nav-link { font-size:13px; padding:6px 14px; }
    </style>
</head>
<body>
<div class="sidebar" id="superSidebar">
    <div class="sidebar-brand">
        <h5><i class="fas fa-crown me-2"></i>Super Admin</h5>
        <small>Platform Control</small>
    </div>
    <?php
    $is_schools = strpos($_SERVER['PHP_SELF'], 'schools') !== false;
    $is_packages = strpos($_SERVER['PHP_SELF'], 'packages') !== false || strpos($_SERVER['PHP_SELF'], 'subscriptions') !== false;
    $is_users = strpos($_SERVER['PHP_SELF'], 'users') !== false;
    $is_logs = strpos($_SERVER['PHP_SELF'], 'logs') !== false;
    $is_settings = strpos($_SERVER['PHP_SELF'], 'settings') !== false;
    ?>
    <div class="sidebar-menu">
        <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="schools.php" class="nav-link <?= $is_schools ? 'active' : '' ?>">
            <i class="fas fa-school"></i> Schools
        </a>
        <a href="packages.php" class="nav-link <?= $is_packages ? 'active' : '' ?>">
            <i class="fas fa-box"></i> Packages
        </a>
        <a href="users.php" class="nav-link <?= $is_users ? 'active' : '' ?>">
            <i class="fas fa-users-cog"></i> Users
        </a>
        <a href="logs.php" class="nav-link <?= $is_logs ? 'active' : '' ?>">
            <i class="fas fa-history"></i> Audit Logs
        </a>
    </div>
    <div class="sidebar-footer">
        <a href="settings.php" class="nav-link <?= $is_settings ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="<?= $base_url ?>logout.php" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>
<div class="main-content">
    <div class="topbar">
        <div>
            <button class="btn btn-sm btn-outline-secondary" id="superSidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <span class="ms-2 fw-semibold" style="font-size:14px"><?= $page_title ?></span>
        </div>
        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 border-0 user-dropdown-btn" data-bs-toggle="dropdown">
                <div class="text-end d-none d-md-block lh-1">
                    <div class="small fw-bold">Super Admin</div>
                    <small class="text-muted"><?= htmlspecialchars($full_name) ?></small>
                </div>
                <i class="fas fa-user-circle" style="font-size:1.1rem;color:#7c3aed;opacity:0.8;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><a class="dropdown-item" href="<?= $base_url ?>admin/settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= $base_url ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
    <div class="page-content">
        <?= flash() ?>
