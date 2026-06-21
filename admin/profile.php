<?php
$page_title = 'My Profile';
require_once dirname(__DIR__) . '/includes/admin_header.php';

$user = fetchSingle($conn, "SELECT * FROM users WHERE id = '{$_SESSION['user_id']}'");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = escape($conn, $_POST['full_name']);
    $email = escape($conn, $_POST['email']);
    $phone = escape($conn, $_POST['phone']);
    mysqli_query($conn, "UPDATE users SET full_name='$name', email='$email', phone='$phone' WHERE id='{$_SESSION['user_id']}'");
    $_SESSION['full_name'] = $name;
    setFlash('success', 'Profile updated successfully.');
    redirect('profile.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    if (!password_verify($old, $user['password'])) {
        setFlash('danger', 'Current password is incorrect.');
    } elseif ($new !== $confirm) {
        setFlash('danger', 'New passwords do not match.');
    } elseif (strlen($new) < 6) {
        setFlash('danger', 'Password must be at least 6 characters.');
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hash' WHERE id='{$_SESSION['user_id']}'");
        setFlash('success', 'Password changed successfully.');
    }
    redirect('profile.php');
}
?>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <h5 class="mb-3"><i class="fas fa-user-edit me-2"></i>Edit Profile</h5>
                <form method="post">
                    <div class="mb-2">
                        <label class="form-label small">Full Name</label>
                        <input type="text" name="full_name" class="form-control form-control-sm" value="<?= $user['full_name'] ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm" value="<?= $user['email'] ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Phone</label>
                        <input type="text" name="phone" class="form-control form-control-sm" value="<?= $user['phone'] ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary btn-sm">Update Profile</button>
                </form>
            </div>
            <div class="col-md-6">
                <h5 class="mb-3"><i class="fas fa-key me-2"></i>Change Password</h5>
                <form method="post">
                    <div class="mb-2">
                        <label class="form-label small">Current Password</label>
                        <input type="password" name="old_password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">New Password</label>
                        <input type="password" name="new_password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-warning btn-sm">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
