<?php
$page_title = 'Package & Subscription Management';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if (strpos($action, 'pkg_') === 0) {
        $action = substr($action, 4);
        if ($action === 'add' || $action === 'edit') {
            $name = escape($conn, $_POST['name']);
            $desc = escape($conn, $_POST['description']);
            $price = floatval($_POST['price']);
            $days = intval($_POST['duration_days']);
            $max_s = intval($_POST['max_schools']);
            $max_stu = intval($_POST['max_students']);
            $max_tch = intval($_POST['max_teachers']);
            $features = escape($conn, $_POST['features']);
            $status = intval($_POST['status']);
            if ($action === 'add') {
                query($conn, "INSERT INTO packages (name, description, price, duration_days, max_schools, max_students, max_teachers, features, status) VALUES ('$name','$desc','$price','$days','$max_s','$max_stu','$max_tch','$features','$status')");
                addAuditLog($conn, "Created package: $name", 'package', mysqli_insert_id($conn));
                setFlash('success', 'Package created!');
            } else {
                $id = intval($_POST['id']);
                query($conn, "UPDATE packages SET name='$name', description='$desc', price='$price', duration_days='$days', max_schools='$max_s', max_students='$max_stu', max_teachers='$max_tch', features='$features', status='$status' WHERE id='$id'");
                addAuditLog($conn, "Updated package: $name", 'package', $id);
                setFlash('success', 'Package updated!');
            }
        } elseif ($action === 'delete') {
            $id = intval($_POST['id']);
            $p = fetchSingle($conn, "SELECT name FROM packages WHERE id='$id'");
            query($conn, "DELETE FROM packages WHERE id='$id'");
            addAuditLog($conn, "Deleted package: {$p['name']}", 'package', $id);
            setFlash('success', 'Package deleted!');
        }
    } elseif ($action === 'assign_subscription') {
        $school_id = intval($_POST['school_id']);
        $package_id = intval($_POST['package_id']);
        $start = escape($conn, $_POST['start_date']);
        $end = escape($conn, $_POST['end_date']);
        $amount = floatval($_POST['amount']);
        $status = escape($conn, $_POST['sub_status']);
        query($conn, "INSERT INTO school_subscriptions (school_id, package_id, start_date, end_date, amount, payment_status, status) VALUES ('$school_id','$package_id','$start','$end','$amount','pending','$status')");
        $s = fetchSingle($conn, "SELECT name FROM schools WHERE id='$school_id'");
        $p = fetchSingle($conn, "SELECT name FROM packages WHERE id='$package_id'");
        addAuditLog($conn, "Assigned subscription: {$p['name']} to {$s['name']}", 'subscription', mysqli_insert_id($conn));
        setFlash('success', 'Subscription assigned!');
    } elseif ($action === 'update_payment') {
        $sid = intval($_POST['sub_id']);
        $pay = escape($conn, $_POST['payment_status']);
        $st = escape($conn, $_POST['sub_status']);
        query($conn, "UPDATE school_subscriptions SET payment_status='$pay', status='$st' WHERE id='$sid'");
        addAuditLog($conn, "Updated subscription #$sid: payment=$pay, status=$st", 'subscription', $sid);
        setFlash('success', 'Subscription updated!');
    } elseif ($action === 'delete_sub') {
        $sid = intval($_POST['sub_id']);
        query($conn, "DELETE FROM school_subscriptions WHERE id='$sid'");
        addAuditLog($conn, "Deleted subscription #$sid", 'subscription', $sid);
        setFlash('success', 'Subscription deleted!');
    }
    redirect('packages.php');
}

$packages = fetchAll($conn, "SELECT * FROM packages ORDER BY price ASC");
$schools = fetchAll($conn, "SELECT id, name FROM schools WHERE status=1 ORDER BY name");
$subscriptions = fetchAll($conn, "SELECT ss.*, s.name as school_name, p.name as package_name FROM school_subscriptions ss JOIN schools s ON ss.school_id = s.id JOIN packages p ON ss.package_id = p.id ORDER BY ss.created_at DESC");
$active_packages = array_filter($packages, fn($p) => $p['status'] == 1);
?>
<ul class="nav nav-tabs mb-2" id="pkgTab">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#packages">Packages</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#subscriptions">Subscriptions</a></li>
</ul>
<div class="tab-content">
<div class="tab-pane active" id="packages">
<div class="table-container">
    <div class="table-header"><h6 class="mb-0"><i class="fas fa-box me-2"></i>Packages (<?= count($packages) ?>)</h6><button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPkgModal"><i class="fas fa-plus"></i> Add Package</button></div>
    <table class="table table-sm table-hover">
        <thead><tr><th>#</th><th>Name</th><th>Price</th><th>Duration</th><th>Max Schools</th><th>Max Students</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody><?php foreach ($packages as $i=>$p): $i++; ?>
            <tr><td><small><?= $i ?></small></td><td><strong><?= htmlspecialchars($p['name']) ?></strong></td><td>Rs. <?= number_format($p['price']) ?></td><td><?= $p['duration_days'] ?> days</td><td><?= $p['max_schools'] ?></td><td><?= $p['max_students'] ?></td><td><span class="badge bg-<?= $p['status']?'success':'secondary' ?>"><?= $p['status']?'Active':'Inactive' ?></span></td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editPkgModal<?= $p['id'] ?>"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletePkgModal<?= $p['id'] ?>"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        <?php endforeach; ?></tbody>
    </table>
</div>
</div>
<div class="tab-pane" id="subscriptions">
<div class="table-container">
    <div class="table-header"><h6 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Subscriptions (<?= count($subscriptions) ?>)</h6><button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSubModal"><i class="fas fa-plus"></i> Assign Subscription</button></div>
    <table class="table table-sm table-hover">
        <thead><tr><th>School</th><th>Package</th><th>Start</th><th>End</th><th>Amount</th><th>Payment</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody><?php foreach ($subscriptions as $s): ?>
            <tr><td><?= htmlspecialchars($s['school_name']) ?></td><td><?= htmlspecialchars($s['package_name']) ?></td><td><small><?= $s['start_date'] ?></small></td><td><small class="<?= strtotime($s['end_date']) < time() ? 'text-danger fw-bold' : '' ?>"><?= $s['end_date'] ?></small></td><td>Rs. <?= number_format($s['amount']) ?></td>
                <td><span class="badge bg-<?= $s['payment_status']==='paid'?'success':($s['payment_status']==='pending'?'warning':'danger') ?>"><?= ucfirst($s['payment_status']) ?></span></td>
                <td><span class="badge bg-<?= $s['status']==='active'?'info':($s['status']==='expired'?'dark':'secondary') ?>"><?= ucfirst($s['status']) ?></span></td>
                <td>
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editSubModal<?= $s['id'] ?>"><i class="fas fa-pen"></i></button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteSubModal<?= $s['id'] ?>"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        <?php endforeach; ?></tbody>
    </table>
</div>
</div>
</div>

<!-- Add Package Modal -->
<div class="modal fade" id="addPkgModal"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Add Package</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="pkg_add">
        <div class="mb-2"><label class="form-label small">Package Name</label><input type="text" name="name" class="form-control form-control-sm" required></div>
        <div class="mb-2"><label class="form-label small">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Price (NPR)</label><input type="number" step="0.01" name="price" class="form-control form-control-sm" value="0"></div><div class="col"><label class="form-label small">Duration (days)</label><input type="number" name="duration_days" class="form-control form-control-sm" value="365"></div></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Max Schools</label><input type="number" name="max_schools" class="form-control form-control-sm" value="1"></div><div class="col"><label class="form-label small">Max Students</label><input type="number" name="max_students" class="form-control form-control-sm" value="0"></div><div class="col"><label class="form-label small">Max Teachers</label><input type="number" name="max_teachers" class="form-control form-control-sm" value="0"></div></div>
        <div class="mb-2"><label class="form-label small">Features (comma separated)</label><textarea name="features" class="form-control form-control-sm" rows="2" placeholder='["Student","Teacher","Attendance"]'></textarea></div>
        <div class="mb-2"><label class="form-label small">Status</label><select name="status" class="form-select form-select-sm"><option value="1">Active</option><option value="0">Inactive</option></select></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Create</button></div>
</form></div></div>

<?php foreach ($packages as $p): ?>
<div class="modal fade" id="editPkgModal<?= $p['id'] ?>"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Edit Package</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="pkg_edit"><input type="hidden" name="id" value="<?= $p['id'] ?>">
        <div class="mb-2"><label class="form-label small">Package Name</label><input type="text" name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($p['name']) ?>" required></div>
        <div class="mb-2"><label class="form-label small">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"><?= htmlspecialchars($p['description']) ?></textarea></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Price (NPR)</label><input type="number" step="0.01" name="price" class="form-control form-control-sm" value="<?= $p['price'] ?>"></div><div class="col"><label class="form-label small">Duration</label><input type="number" name="duration_days" class="form-control form-control-sm" value="<?= $p['duration_days'] ?>"></div></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Max Schools</label><input type="number" name="max_schools" class="form-control form-control-sm" value="<?= $p['max_schools'] ?>"></div><div class="col"><label class="form-label small">Max Students</label><input type="number" name="max_students" class="form-control form-control-sm" value="<?= $p['max_students'] ?>"></div><div class="col"><label class="form-label small">Max Teachers</label><input type="number" name="max_teachers" class="form-control form-control-sm" value="<?= $p['max_teachers'] ?>"></div></div>
        <div class="mb-2"><label class="form-label small">Features</label><textarea name="features" class="form-control form-control-sm" rows="2"><?= htmlspecialchars($p['features']) ?></textarea></div>
        <div class="mb-2"><label class="form-label small">Status</label><select name="status" class="form-select form-select-sm"><option value="1" <?= $p['status']?'selected':'' ?>>Active</option><option value="0" <?= !$p['status']?'selected':'' ?>>Inactive</option></select></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
</form></div></div>
<div class="modal fade" id="deletePkgModal<?= $p['id'] ?>"><div class="modal-dialog modal-sm"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body small">Delete package <strong><?= htmlspecialchars($p['name']) ?></strong>?</div>
    <div class="modal-footer"><input type="hidden" name="action" value="pkg_delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Delete</button></div>
</form></div></div>
<?php endforeach; ?>

<!-- Assign Subscription Modal -->
<div class="modal fade" id="addSubModal"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Assign Subscription</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="assign_subscription">
        <div class="mb-2"><label class="form-label small">School</label><select name="school_id" class="form-select form-select-sm" required><?php foreach ($schools as $s): ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?></select></div>
        <div class="mb-2"><label class="form-label small">Package</label><select name="package_id" class="form-select form-select-sm" required><?php foreach ($active_packages as $p): ?><option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-days="<?= $p['duration_days'] ?>"><?= htmlspecialchars($p['name']) ?> (Rs. <?= number_format($p['price']) ?>)</option><?php endforeach; ?></select></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Start Date</label><input type="date" name="start_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div><div class="col"><label class="form-label small">End Date</label><input type="date" name="end_date" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+1 year')) ?>"></div></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Amount</label><input type="number" step="0.01" name="amount" class="form-control form-control-sm"></div><div class="col"><label class="form-label small">Status</label><select name="sub_status" class="form-select form-select-sm"><option value="active">Active</option><option value="expired">Expired</option><option value="cancelled">Cancelled</option></select></div></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Assign</button></div>
</form></div></div>

<?php foreach ($subscriptions as $s): ?>
<div class="modal fade" id="editSubModal<?= $s['id'] ?>"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Update Subscription</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="update_payment"><input type="hidden" name="sub_id" value="<?= $s['id'] ?>">
        <div class="mb-2"><label class="form-label small">Payment Status</label><select name="payment_status" class="form-select form-select-sm"><option value="pending" <?= $s['payment_status']==='pending'?'selected':'' ?>>Pending</option><option value="paid" <?= $s['payment_status']==='paid'?'selected':'' ?>>Paid</option><option value="cancelled" <?= $s['payment_status']==='cancelled'?'selected':'' ?>>Cancelled</option></select></div>
        <div class="mb-2"><label class="form-label small">Subscription Status</label><select name="sub_status" class="form-select form-select-sm"><option value="active" <?= $s['status']==='active'?'selected':'' ?>>Active</option><option value="expired" <?= $s['status']==='expired'?'selected':'' ?>>Expired</option><option value="cancelled" <?= $s['status']==='cancelled'?'selected':'' ?>>Cancelled</option></select></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-info btn-sm">Update</button></div>
</form></div></div>
<div class="modal fade" id="deleteSubModal<?= $s['id'] ?>"><div class="modal-dialog modal-sm"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body small">Delete subscription for <strong><?= htmlspecialchars($s['school_name']) ?></strong>?</div>
    <div class="modal-footer"><input type="hidden" name="action" value="delete_sub"><input type="hidden" name="sub_id" value="<?= $s['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Delete</button></div>
</form></div></div>
<?php endforeach; ?>
<?php require_once 'includes/footer.php'; ?>
