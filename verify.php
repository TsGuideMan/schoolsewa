<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$cert_no = $_GET['cert'] ?? '';
$cert = null;
if ($cert_no) {
    $cert = fetchSingle($conn, "SELECT c.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, sch.name as school_name FROM certificates c JOIN students s ON c.student_id=s.id JOIN schools sch ON c.school_id=sch.id WHERE c.cert_number='$cert_no'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate - SchoolSewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body style="background:#f1f5f9;font-family:system-ui,sans-serif;">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="text-center mb-4">
                <i class="fas fa-shield-alt fa-3x text-primary"></i>
                <h3 class="fw-bold mt-2">Certificate Verification</h3>
                <p class="text-muted">Enter certificate number to verify</p>
            </div>
            <form method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="cert" class="form-control form-control-lg" placeholder="e.g. MAR/1/2026/00001" value="<?=htmlspecialchars($cert_no)?>" required>
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-search"></i> Verify</button>
                </div>
            </form>
            <?php if ($cert_no): ?>
                <?php if ($cert): ?>
                <div class="card border-0 shadow-sm" style="border-radius:14px;">
                    <div class="card-body p-4 text-center">
                        <div style="width:60px;height:60px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;"><i class="fas fa-check-circle text-success fa-2x"></i></div>
                        <h5 class="fw-bold text-success">✓ Certificate Verified</h5>
                        <hr>
                        <table class="table table-borderless text-start mb-0">
                            <tr><td style="width:120px;color:#64748b;">Certificate No</td><td class="fw-bold"><?=htmlspecialchars($cert['cert_number'])?></td></tr>
                            <tr><td style="color:#64748b;">Type</td><td><span class="badge bg-info"><?=ucfirst(str_replace('_',' ',$cert['cert_type']))?></span></td></tr>
                            <tr><td style="color:#64748b;">School</td><td><?=htmlspecialchars($cert['school_name'])?></td></tr>
                            <tr><td style="color:#64748b;">Student</td><td class="fw-bold"><?=htmlspecialchars($cert['student_name'])?></td></tr>
                            <tr><td style="color:#64748b;">Reg No</td><td><?=htmlspecialchars($cert['reg_no'])?></td></tr>
                            <tr><td style="color:#64748b;">Issue Date</td><td><?=bsDate($cert['issue_date'])?></td></tr>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="card border-0 shadow-sm" style="border-radius:14px;">
                    <div class="card-body p-4 text-center">
                        <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;"><i class="fas fa-times-circle text-danger fa-2x"></i></div>
                        <h5 class="fw-bold text-danger">✗ Certificate Not Found</h5>
                        <p class="text-muted">No certificate found with number: <strong><?=htmlspecialchars($cert_no)?></strong></p>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            <div class="text-center mt-3"><a href="index.php" class="text-muted small"><i class="fas fa-arrow-left me-1"></i>Back to Home</a></div>
        </div>
    </div>
</div>
</body>
</html>
