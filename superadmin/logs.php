<?php
$page_title = 'Audit Logs';
require_once 'includes/header.php';

$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 50;
$offset = ($page - 1) * $limit;

$where = '';
if ($search) {
    $s = escape($conn, $search);
    $where = "WHERE al.action LIKE '%$s%' OR u.full_name LIKE '%$s%' OR al.entity_type LIKE '%$s%'";
}
$total = getCount($conn, 'audit_logs al LEFT JOIN users u ON al.user_id = u.id', $where ? ltrim($where, 'WHERE') : '');
$total_pages = ceil($total / $limit);
$logs = fetchAll($conn, "SELECT al.*, u.full_name, u.username FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id $where ORDER BY al.created_at DESC LIMIT $limit OFFSET $offset");
?>
<div class="table-container">
    <div class="table-header"><h6 class="mb-0"><i class="fas fa-history me-2"></i>Audit Logs (<?= $total ?>)</h6>
        <form method="GET" class="d-flex gap-1"><input type="text" name="search" class="form-control form-control-sm" style="width:auto" placeholder="Search logs..." value="<?= htmlspecialchars($search) ?>"><button class="btn btn-sm btn-outline-primary"><i class="fas fa-search"></i></button></form>
    </div>
    <table class="table table-sm table-hover">
        <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Entity</th><th>IP</th><th>Details</th></tr></thead>
        <tbody><?php foreach ($logs as $l): ?>
            <tr>
                <td><small class="text-muted"><?= date('Y-m-d H:i', strtotime($l['created_at'])) ?></small></td>
                <td><small><strong><?= htmlspecialchars($l['full_name'] ?? 'System') ?></strong> (<?= htmlspecialchars($l['username'] ?? '') ?>)</small></td>
                <td><small><?= htmlspecialchars($l['action']) ?></small></td>
                <td><small><?= $l['entity_type'] ? htmlspecialchars($l['entity_type']) . ' #' . $l['entity_id'] : '-' ?></small></td>
                <td><small><?= htmlspecialchars($l['ip_address'] ?? '-') ?></small></td>
                <td><small><?= htmlspecialchars(substr($l['details'] ?? '', 0, 100)) ?></small></td>
            </tr>
        <?php endforeach; ?></tbody>
    </table>
    <?php if ($total_pages > 1): ?>
    <nav><ul class="pagination pagination-sm justify-content-center"><?php for ($i=1; $i<=$total_pages; $i++): ?><li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a></li><?php endfor; ?></ul></nav>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
