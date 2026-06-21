<?php
$page_title = 'Super Admin Dashboard';
require_once 'includes/header.php';

$total_schools = getCount($conn, 'schools');
$active_schools = getCount($conn, 'schools', "status = 1");
$total_users = getCount($conn, 'users');
$total_students = getCount($conn, 'students');
$total_teachers = getCount($conn, 'teachers');
$total_packages = getCount($conn, 'packages', "status = 1");
$active_subs = getCount($conn, 'school_subscriptions', "status = 'active'");
$expiring = getCount($conn, 'school_subscriptions', "status = 'active' AND end_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)");

$recent_logs = fetchAll($conn, "SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 10");
$recent_schools = fetchAll($conn, "SELECT * FROM schools ORDER BY created_at DESC LIMIT 5");
$rev_data = fetchAll($conn, "SELECT COALESCE(SUM(amount),0) as total FROM school_subscriptions WHERE payment_status = 'paid'");
$total_revenue = $rev_data[0]['total'] ?? 0;
?>
<div class="row g-2 mb-3">
    <div class="col-md-3 col-6"><div class="card border-0 shadow-sm stat-card-super"><div class="card-body p-3"><small class="text-muted">Total Schools</small><h4 class="mb-0 mt-1"><?= $total_schools ?></h4><small class="text-success"><?= $active_schools ?> active</small></div></div></div>
    <div class="col-md-3 col-6"><div class="card border-0 shadow-sm stat-card-super"><div class="card-body p-3"><small class="text-muted">Total Users</small><h4 class="mb-0 mt-1"><?= $total_users ?></h4></div></div></div>
    <div class="col-md-3 col-6"><div class="card border-0 shadow-sm stat-card-super"><div class="card-body p-3"><small class="text-muted">Students / Teachers</small><h4 class="mb-0 mt-1"><?= $total_students ?> / <?= $total_teachers ?></h4></div></div></div>
    <div class="col-md-3 col-6"><div class="card border-0 shadow-sm stat-card-super"><div class="card-body p-3"><small class="text-muted">Revenue</small><h4 class="mb-0 mt-1">Rs. <?= number_format($total_revenue) ?></h4><small class="text-warning"><?= $expiring ?> expiring soon</small></div></div></div>
</div>

<div class="row g-2">
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-header bg-white py-2"><h6 class="mb-0"><i class="fas fa-school me-2"></i>Recent Schools</h6></div>
            <div class="card-body p-2">
                <table class="table table-sm mb-0">
                    <thead><tr><th>School</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody><?php foreach ($recent_schools as $s): ?><tr><td><small><?= htmlspecialchars($s['name']) ?></small></td><td><span class="badge bg-<?= $s['status'] ? 'success' : 'danger' ?>"><?= $s['status'] ? 'Active' : 'Inactive' ?></span></td><td><small><?= date('Y-m-d', strtotime($s['created_at'])) ?></small></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
        <div class="card shadow-sm mt-2"><div class="card-header bg-white py-2"><h6 class="mb-0"><i class="fas fa-box me-2"></i>Packages</h6></div>
            <div class="card-body p-2">
                <?php $pkg = fetchAll($conn, "SELECT * FROM packages WHERE status=1"); ?>
                <div class="row g-1"><?php foreach ($pkg as $p): ?><div class="col-6"><div class="p-2 border rounded bg-light"><small><strong><?= htmlspecialchars($p['name']) ?></strong></small><br><small class="text-muted">Rs. <?= number_format($p['price']) ?> / yr</small></div></div><?php endforeach; ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-header bg-white py-2"><h6 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activity</h6></div>
            <div class="card-body p-2">
                <?php if ($recent_logs): ?>
                <div style="max-height:300px;overflow-y:auto"><?php foreach ($recent_logs as $l): ?><div class="d-flex gap-2 mb-1 border-bottom pb-1"><small class="text-muted" style="min-width:60px"><?= date('m/d', strtotime($l['created_at'])) ?></small><small><strong><?= htmlspecialchars($l['full_name'] ?? 'System') ?></strong> <?= htmlspecialchars($l['action']) ?></small></div><?php endforeach; ?></div>
                <?php else: ?><p class="text-muted small mb-0">No activity recorded yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
