<?php
$page_title = 'School Management';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $name = escape($conn, $_POST['name']);
        $address = escape($conn, $_POST['address']);
        $phone = escape($conn, $_POST['phone']);
        $email = escape($conn, $_POST['email']);
        $status = intval($_POST['status']);
        if ($action === 'add') {
            query($conn, "INSERT INTO schools (name, address, phone, email, status) VALUES ('$name', '$address', '$phone', '$email', '$status')");
            $sid = mysqli_insert_id($conn);
            // Create default admin user for school
            $default_pw = password_hash('admin123', PASSWORD_DEFAULT);
            $uname = 'admin' . $sid;
            query($conn, "INSERT INTO users (school_id, username, password, role, full_name, email, phone, status) VALUES ('$sid', '$uname', '$default_pw', 'admin', 'School Admin', '$email', '$phone', 1)");
            addAuditLog($conn, "Created school: $name", 'school', $sid);
            setFlash('success', "School created! Default login: $uname / admin123");
        } else {
            $id = intval($_POST['id']);
            query($conn, "UPDATE schools SET name='$name', address='$address', phone='$phone', email='$email', status='$status' WHERE id='$id'");
            addAuditLog($conn, "Updated school: $name", 'school', $id);
            setFlash('success', 'School updated!');
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $s = fetchSingle($conn, "SELECT name FROM schools WHERE id='$id'");
        query($conn, "DELETE FROM schools WHERE id='$id'");
        addAuditLog($conn, "Deleted school: {$s['name']}", 'school', $id);
        setFlash('success', 'School deleted!');
    }
    redirect('schools.php');
}

$schools = fetchAll($conn, "SELECT s.*, (SELECT COUNT(*) FROM users WHERE school_id = s.id) as user_count, (SELECT COUNT(*) FROM students WHERE school_id = s.id) as stu_count, (SELECT COUNT(*) FROM teachers WHERE school_id = s.id) as tch_count, (SELECT ss.status FROM school_subscriptions ss WHERE ss.school_id = s.id ORDER BY ss.id DESC LIMIT 1) as sub_status FROM schools s ORDER BY s.created_at DESC");
?>
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-school me-2"></i>All Schools (<?= count($schools) ?>)</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> Add School</button>
    </div>
    <table class="table table-hover table-sm">
        <thead><tr><th>ID</th><th>School Name</th><th>Phone</th><th>Email</th><th>Users</th><th>Students</th><th>Teachers</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody><?php foreach ($schools as $s): ?>
            <tr><td><small><?= $s['id'] ?></small></td>
                <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                <td><small><?= htmlspecialchars($s['phone'] ?? '-') ?></small></td>
                <td><small><?= htmlspecialchars($s['email'] ?? '-') ?></small></td>
                <td><?= $s['user_count'] ?></td>
                <td><?= $s['stu_count'] ?></td>
                <td><?= $s['tch_count'] ?></td>
                <td><span class="badge bg-<?= $s['status'] ? 'success' : 'danger' ?>"><?= $s['status'] ? 'Active' : 'Inactive' ?></span></td>
                <td class="text-nowrap">
                    <a href="../admin/dashboard.php?super_access=<?= $s['id'] ?>" class="btn btn-sm btn-info" title="Dashboard"><i class="fas fa-chart-pie"></i></a>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $s['id'] ?>"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $s['id'] ?>"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        <?php endforeach; ?></tbody>
    </table>
</div>

<div class="modal fade" id="addModal"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Add School</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="add">
        <div class="mb-2"><label class="form-label small">School Name</label><input type="text" name="name" class="form-control form-control-sm" required></div>
        <div class="mb-2"><label class="form-label small">Address</label><input type="text" name="address" class="form-control form-control-sm"></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm"></div><div class="col"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm"></div></div>
        <div class="mb-2"><label class="form-label small">Status</label><select name="status" class="form-select form-select-sm"><option value="1">Active</option><option value="0">Inactive</option></select></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Create School</button></div>
</form></div></div>

<?php foreach ($schools as $s): ?>
<div class="modal fade" id="editModal<?= $s['id'] ?>"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Edit School</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= $s['id'] ?>">
        <div class="mb-2"><label class="form-label small">School Name</label><input type="text" name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($s['name']) ?>" required></div>
        <div class="mb-2"><label class="form-label small">Address</label><input type="text" name="address" class="form-control form-control-sm" value="<?= htmlspecialchars($s['address'] ?? '') ?>"></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="<?= htmlspecialchars($s['phone'] ?? '') ?>"></div><div class="col"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?= htmlspecialchars($s['email'] ?? '') ?>"></div></div>
        <div class="mb-2"><label class="form-label small">Status</label><select name="status" class="form-select form-select-sm"><option value="1" <?= $s['status']?'selected':'' ?>>Active</option><option value="0" <?= !$s['status']?'selected':'' ?>>Inactive</option></select></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
</form></div></div>
<div class="modal fade" id="deleteModal<?= $s['id'] ?>"><div class="modal-dialog modal-sm"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body small">Delete <strong><?= htmlspecialchars($s['name']) ?></strong> and all data?</div>
    <div class="modal-footer"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Delete</button></div>
</form></div></div>
<?php endforeach; ?>
<?php require_once 'includes/footer.php'; ?>
