<?php
$page_title = 'User Management';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $school_id = intval($_POST['school_id']);
        $username = escape($conn, $_POST['username']);
        $full_name = escape($conn, $_POST['full_name']);
        $email = escape($conn, $_POST['email']);
        $phone = escape($conn, $_POST['phone']);
        $role = escape($conn, $_POST['role']);
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $check = fetchSingle($conn, "SELECT id FROM users WHERE username='$username'");
        if ($check) { setFlash('danger', 'Username already taken!'); }
        else {
            query($conn, "INSERT INTO users (school_id, username, password, role, full_name, email, phone, status) VALUES ('$school_id','$username','$password','$role','$full_name','$email','$phone',1)");
            addAuditLog($conn, "Created user: $username ($role)", 'user', mysqli_insert_id($conn));
            setFlash('success', "User created! Default password: admin123");
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $full_name = escape($conn, $_POST['full_name']);
        $email = escape($conn, $_POST['email']);
        $phone = escape($conn, $_POST['phone']);
        $role = escape($conn, $_POST['role']);
        $status = intval($_POST['status']);
        query($conn, "UPDATE users SET full_name='$full_name', email='$email', phone='$phone', role='$role', status='$status' WHERE id='$id'");
        addAuditLog($conn, "Updated user #$id", 'user', $id);
        setFlash('success', 'User updated!');
    } elseif ($action === 'reset_pass') {
        $id = intval($_POST['id']);
        $pw = password_hash('admin123', PASSWORD_DEFAULT);
        query($conn, "UPDATE users SET password='$pw' WHERE id='$id'");
        addAuditLog($conn, "Reset password for user #$id", 'user', $id);
        setFlash('success', 'Password reset to admin123');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM users WHERE id='$id' AND role != 'superadmin'");
        addAuditLog($conn, "Deleted user #$id", 'user', $id);
        setFlash('success', 'User deleted!');
    }
    redirect('users.php');
}

$users = fetchAll($conn, "SELECT u.*, s.name as school_name FROM users u LEFT JOIN schools s ON u.school_id = s.id ORDER BY u.created_at DESC");
$schools = fetchAll($conn, "SELECT id, name FROM schools WHERE status=1 ORDER BY name");
?>
<div class="table-container">
    <div class="table-header"><h6 class="mb-0"><i class="fas fa-users-cog me-2"></i>All Users (<?= count($users) ?>)</h6><button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fas fa-plus"></i> Add User</button></div>
    <table class="table table-sm table-hover">
        <thead><tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Email</th><th>Phone</th><th>School</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody><?php foreach ($users as $u): ?>
            <tr><td><small><?= $u['id'] ?></small></td><td><strong><?= htmlspecialchars($u['username']) ?></strong></td><td><?= htmlspecialchars($u['full_name'] ?? '-') ?></td>
                <td><span class="badge bg-<?= $u['role']==='superadmin'?'dark':($u['role']==='admin'?'primary':'info') ?>"><?= ucfirst($u['role']) ?></span></td>
                <td><small><?= htmlspecialchars($u['email'] ?? '-') ?></small></td><td><small><?= htmlspecialchars($u['phone'] ?? '-') ?></small></td>
                <td><small><?= htmlspecialchars($u['school_name'] ?? '-') ?></small></td>
                <td><span class="badge bg-<?= $u['status']?'success':'danger' ?>"><?= $u['status']?'Active':'Inactive' ?></span></td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $u['id'] ?>"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#resetPwModal<?= $u['id'] ?>"><i class="fas fa-key"></i></button>
                    <?php if ($u['role'] !== 'superadmin'): ?><button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal<?= $u['id'] ?>"><i class="fas fa-trash"></i></button><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?></tbody>
    </table>
</div>

<div class="modal fade" id="addUserModal"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Add User</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="add">
        <div class="row mb-2"><div class="col"><label class="form-label small">School</label><select name="school_id" class="form-select form-select-sm"><option value="0">All / Platform</option><?php foreach ($schools as $s): ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?></select></div><div class="col"><label class="form-label small">Role</label><select name="role" class="form-select form-select-sm"><option value="admin">Admin</option><option value="teacher">Teacher</option><option value="accountant">Accountant</option><option value="librarian">Librarian</option></select></div></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Username</label><input type="text" name="username" class="form-control form-control-sm" required></div><div class="col"><label class="form-label small">Full Name</label><input type="text" name="full_name" class="form-control form-control-sm" required></div></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm"></div><div class="col"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm"></div></div>
        <small class="text-muted">Default password: <strong>admin123</strong></small>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Create</button></div>
</form></div></div>

<?php foreach ($users as $u): ?>
<div class="modal fade" id="editUserModal<?= $u['id'] ?>"><div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Edit User</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= $u['id'] ?>">
        <div class="row mb-2"><div class="col"><label class="form-label small">Full Name</label><input type="text" name="full_name" class="form-control form-control-sm" value="<?= htmlspecialchars($u['full_name']) ?>"></div><div class="col"><label class="form-label small">Role</label><select name="role" class="form-select form-select-sm" <?= $u['role']==='superadmin'?'disabled':'' ?>><option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>Admin</option><option value="teacher" <?= $u['role']==='teacher'?'selected':'' ?>>Teacher</option><option value="accountant" <?= $u['role']==='accountant'?'selected':'' ?>>Accountant</option><option value="librarian" <?= $u['role']==='librarian'?'selected':'' ?>>Librarian</option></select></div></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?= htmlspecialchars($u['email'] ?? '') ?>"></div><div class="col"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="<?= htmlspecialchars($u['phone'] ?? '') ?>"></div></div>
        <div class="mb-2"><label class="form-label small">Status</label><select name="status" class="form-select form-select-sm"><option value="1" <?= $u['status']?'selected':'' ?>>Active</option><option value="0" <?= !$u['status']?'selected':'' ?>>Inactive</option></select></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
</form></div></div>
<div class="modal fade" id="resetPwModal<?= $u['id'] ?>"><div class="modal-dialog modal-sm"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Reset Password</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body small">Reset password for <strong><?= htmlspecialchars($u['username']) ?></strong> to <strong>admin123</strong>?</div>
    <div class="modal-footer"><input type="hidden" name="action" value="reset_pass"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button type="submit" class="btn btn-secondary btn-sm">Reset</button></div>
</form></div></div>
<?php if ($u['role'] !== 'superadmin'): ?>
<div class="modal fade" id="deleteUserModal<?= $u['id'] ?>"><div class="modal-dialog modal-sm"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body small">Delete user <strong><?= htmlspecialchars($u['username']) ?></strong>?</div>
    <div class="modal-footer"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button type="submit" class="btn btn-danger btn-sm">Delete</button></div>
</form></div></div>
<?php endif; ?>
<?php endforeach; ?>
<?php require_once 'includes/footer.php'; ?>
