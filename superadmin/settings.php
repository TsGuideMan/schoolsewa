<?php
$page_title = 'System Settings';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key === 'action') continue;
        $k = escape($conn, $key);
        $v = escape($conn, $value);
        $exists = fetchSingle($conn, "SELECT id FROM system_settings WHERE setting_key='$k'");
        if ($exists) {
            query($conn, "UPDATE system_settings SET setting_value='$v' WHERE setting_key='$k'");
        } else {
            query($conn, "INSERT INTO system_settings (setting_key, setting_value) VALUES ('$k', '$v')");
        }
    }
    addAuditLog($conn, 'Updated system settings', 'system', 0, 'Settings updated via super admin');
    setFlash('success', 'Settings saved!');
    redirect('settings.php');
}

$settings = fetchAll($conn, "SELECT * FROM system_settings ORDER BY setting_key");
$setting_map = [];
foreach ($settings as $s) { $setting_map[$s['setting_key']] = $s['setting_value']; }

function sv($key, $map) { return htmlspecialchars($map[$key] ?? ''); }
?>
<form method="POST">
<div class="row g-2">
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-header bg-white py-2"><h6 class="mb-0"><i class="fas fa-globe me-2"></i>Platform Info</h6></div>
            <div class="card-body">
                <div class="mb-2"><label class="form-label small">Platform Name</label><input type="text" name="platform_name" class="form-control form-control-sm" value="<?= sv('platform_name', $setting_map) ?>"></div>
                <div class="mb-2"><label class="form-label small">Platform Email</label><input type="email" name="platform_email" class="form-control form-control-sm" value="<?= sv('platform_email', $setting_map) ?>"></div>
                <div class="mb-2"><label class="form-label small">Platform Phone</label><input type="text" name="platform_phone" class="form-control form-control-sm" value="<?= sv('platform_phone', $setting_map) ?>"></div>
                <div class="mb-2"><label class="form-label small">Currency</label><select name="currency" class="form-select form-select-sm"><option value="NPR" <?= sv('currency', $setting_map)=='NPR'?'selected':'' ?>>NPR (Rs.)</option><option value="USD" <?= sv('currency', $setting_map)=='USD'?'selected':'' ?>>USD ($)</option><option value="INR" <?= sv('currency', $setting_map)=='INR'?'selected':'' ?>>INR (₹)</option></select></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-header bg-white py-2"><h6 class="mb-0"><i class="fas fa-cog me-2"></i>Configuration</h6></div>
            <div class="card-body">
                <div class="mb-2"><label class="form-label small">Default Language</label><select name="default_language" class="form-select form-select-sm"><option value="english" <?= sv('default_language', $setting_map)=='english'?'selected':'' ?>>English</option><option value="nepali" <?= sv('default_language', $setting_map)=='nepali'?'selected':'' ?>>Nepali</option></select></div>
                <div class="mb-2"><label class="form-label small">Maintenance Mode</label><select name="maintenance_mode" class="form-select form-select-sm"><option value="0" <?= sv('maintenance_mode', $setting_map)=='0'?'selected':'' ?>>Disabled</option><option value="1" <?= sv('maintenance_mode', $setting_map)=='1'?'selected':'' ?>>Enabled</option></select></div>
                <div class="mb-2"><label class="form-label small">New Registration</label><select name="new_registration" class="form-select form-select-sm"><option value="1" <?= sv('new_registration', $setting_map)=='1'?'selected':'' ?>>Open</option><option value="0" <?= sv('new_registration', $setting_map)=='0'?'selected':'' ?>>Closed</option></select></div>
                <div class="mb-2"><label class="form-label small">Trial Days</label><input type="number" name="trial_days" class="form-control form-control-sm" value="<?= sv('trial_days', $setting_map) ?: '30' ?>"></div>
            </div>
        </div>
    </div>
</div>
<button type="submit" class="btn btn-primary btn-sm mt-2"><i class="fas fa-save me-1"></i>Save Settings</button>
</form>
<?php require_once 'includes/footer.php'; ?>
