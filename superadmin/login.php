<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (isLoggedIn() && hasRole('superadmin')) {
    redirect('index.php');
}

$error = $success = '';
$login_tab = $_GET['tab'] !== 'register';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';

    if ($action === 'login') {
        $username = escape($conn, $_POST['username']);
        $password = $_POST['password'];
        $user = fetchSingle($conn, "SELECT * FROM users WHERE username = '$username' AND role = 'superadmin' AND status = 1");
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['school_id'] = $user['school_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['username'] = $user['username'];
            query($conn, "UPDATE users SET last_login = NOW() WHERE id = '{$user['id']}'");
            addAuditLog($conn, 'Super Admin logged in', 'auth', $user['id']);
            redirect('index.php');
        } else {
            $error = 'Invalid credentials!';
        }
    } elseif ($action === 'register') {
        $school_name = escape($conn, $_POST['school_name']);
        $address = escape($conn, $_POST['address']);
        $phone = escape($conn, $_POST['phone']);
        $email = escape($conn, $_POST['email']);
        $admin_name = escape($conn, $_POST['admin_name']);
        $admin_email = escape($conn, $_POST['admin_email']);
        $admin_phone = escape($conn, $_POST['admin_phone']);
        $username = escape($conn, $_POST['username']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];

        if ($password !== $confirm) {
            $error = 'Passwords do not match!';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters!';
        } else {
            $check = fetchSingle($conn, "SELECT id FROM users WHERE username = '$username'");
            if ($check) {
                $error = 'Username already taken!';
            } else {
                query($conn, "INSERT INTO schools (name, address, phone, email, status) VALUES ('$school_name', '$address', '$phone', '$email', 0)");
                $school_id = mysqli_insert_id($conn);

                $pw_hash = password_hash($password, PASSWORD_DEFAULT);
                query($conn, "INSERT INTO users (school_id, username, password, role, full_name, email, phone, status) VALUES ('$school_id', '$username', '$pw_hash', 'admin', '$admin_name', '$admin_email', '$admin_phone', 1)");

                addAuditLog($conn, "New school registered: $school_name", 'school', $school_id);

                $success = 'Registration submitted! An administrator will activate your account.';
                $login_tab = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolSewa - Super Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-dark" style="font-family:system-ui,sans-serif;">
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 50%,#0f172a 100%);">
    <div class="row w-100 align-items-center" style="max-width:1100px;">
        <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
            <div class="mb-3">
                <i class="fas fa-crown" style="font-size:3.5rem;color:#a855f7;opacity:.9;"></i>
                <h1 style="font-size:2.5rem;font-weight:800;color:#fff;margin:10px 0 5px;letter-spacing:-1px;">SchoolSewa</h1>
                <p style="color:#a855f7;font-size:1.05rem;font-weight:500;">Multi-School Management Platform</p>
            </div>
            <p style="color:#94a3b8;font-size:.95rem;line-height:1.6;max-width:420px;">
                Complete school management system with student, teacher, attendance, exam, fee, and content management for ECD-12 schools across Nepal.
            </p>
            <div class="d-flex gap-3 mt-3 justify-content-center justify-content-md-start">
                <span class="text-light small"><i class="fas fa-check-circle text-success me-1"></i>Multi-School</span>
                <span class="text-light small"><i class="fas fa-check-circle text-success me-1"></i>Multi-Year</span>
                <span class="text-light small"><i class="fas fa-check-circle text-success me-1"></i>Cloud Ready</span>
            </div>
            <div class="mt-4">
                <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left me-1"></i> Back to Home</a>
                <a href="../admin/login.php" class="btn btn-outline-secondary btn-sm ms-2"><i class="fas fa-user-shield me-1"></i> Admin Login</a>
            </div>
        </div>
        <div class="col-md-6">
            <div style="background:rgba(30,41,59,.8);backdrop-filter:blur(12px);border-radius:16px;border:1px solid rgba(51,65,85,.6);padding:30px;max-width:460px;margin:auto;">
                <ul class="nav nav-pills mb-3 justify-content-center" style="gap:4px;">
                    <li class="nav-item" style="flex:1;"><button class="nav-link w-100 text-center <?= $login_tab ? 'active' : '' ?>" style="<?= $login_tab ? 'background:#7c3aed;border:none;' : 'color:#94a3b8;' ?>font-size:13px;font-weight:600;padding:8px;border-radius:8px;" onclick="switchTab('login')"><i class="fas fa-sign-in-alt me-1"></i>Login</button></li>
                    <li class="nav-item" style="flex:1;"><button class="nav-link w-100 text-center <?= !$login_tab ? 'active' : '' ?>" style="<?= !$login_tab ? 'background:#7c3aed;border:none;' : 'color:#94a3b8;' ?>font-size:13px;font-weight:600;padding:8px;border-radius:8px;" onclick="switchTab('register')"><i class="fas fa-user-plus me-1"></i>Register School</button></li>
                </ul>

                <?php if ($error): ?><div class="alert alert-danger py-2 small"><?= $error ?></div><?php endif; ?>
                <?php if ($success): ?><div class="alert alert-success py-2 small"><?= $success ?></div><?php endif; ?>

                <div id="loginForm" style="<?= $login_tab ? 'display:block' : 'display:none' ?>">
                    <form method="POST">
                        <input type="hidden" name="action" value="login">
                        <div class="mb-2"><label class="form-label text-light small">Username</label><input type="text" name="username" class="form-control form-control-sm" required style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div>
                        <div class="mb-3"><label class="form-label text-light small">Password</label><input type="password" name="password" class="form-control form-control-sm" required style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div>
                        <button type="submit" class="btn w-100 fw-bold" style="background:#7c3aed;color:#fff;font-size:14px;padding:8px;border-radius:8px;">Login</button>
                    </form>
                </div>

                <div id="registerForm" style="<?= !$login_tab ? 'display:block' : 'display:none' ?>">
                    <form method="POST">
                        <input type="hidden" name="action" value="register">
                        <div class="mb-2"><label class="form-label text-light small">School Name</label><input type="text" name="school_name" class="form-control form-control-sm" required style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div>
                        <div class="row mb-2"><div class="col"><label class="form-label text-light small">Address</label><input type="text" name="address" class="form-control form-control-sm" style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div><div class="col"><label class="form-label text-light small">Phone</label><input type="text" name="phone" class="form-control form-control-sm" style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div></div>
                        <div class="mb-2"><label class="form-label text-light small">Email</label><input type="email" name="email" class="form-control form-control-sm" style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div>
                        <hr style="border-color:#334155;margin:10px 0;">
                        <div class="mb-2"><label class="form-label text-light small">Admin Name</label><input type="text" name="admin_name" class="form-control form-control-sm" required style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div>
                        <div class="row mb-2"><div class="col"><label class="form-label text-light small">Admin Email</label><input type="email" name="admin_email" class="form-control form-control-sm" style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div><div class="col"><label class="form-label text-light small">Admin Phone</label><input type="text" name="admin_phone" class="form-control form-control-sm" style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div></div>
                        <div class="mb-2"><label class="form-label text-light small">Username</label><input type="text" name="username" class="form-control form-control-sm" required style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div>
                        <div class="row mb-3"><div class="col"><label class="form-label text-light small">Password</label><input type="password" name="password" class="form-control form-control-sm" required style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div><div class="col"><label class="form-label text-light small">Confirm</label><input type="password" name="confirm_password" class="form-control form-control-sm" required style="background:#0f172a;border:1px solid #334155;color:#fff;font-size:13px;"></div></div>
                        <button type="submit" class="btn w-100 fw-bold" style="background:#7c3aed;color:#fff;font-size:14px;padding:8px;border-radius:8px;">Register School</button>
                        <p class="text-muted small text-center mt-2 mb-0">Registration requires admin approval.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function switchTab(tab) {
    document.getElementById('loginForm').style.display = tab === 'login' ? 'block' : 'none';
    document.getElementById('registerForm').style.display = tab === 'register' ? 'block' : 'none';
    document.querySelectorAll('.nav-pills .nav-link').forEach(function(b) { b.style.background = 'transparent'; b.style.color = '#94a3b8'; });
    var btns = document.querySelectorAll('.nav-pills .nav-link');
    btns[tab === 'login' ? 0 : 1].style.background = '#7c3aed';
    btns[tab === 'login' ? 0 : 1].style.color = '#fff';
    var url = new URL(window.location);
    url.searchParams.set('tab', tab === 'login' ? 'login' : 'register');
    window.history.replaceState({}, '', url);
}
</script>
</body>
</html>
