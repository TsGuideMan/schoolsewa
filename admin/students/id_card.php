<?php
$page_title = 'ID Card';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$student_id = intval($_GET['id'] ?? 0);
$student = null;
if ($student_id) {
    $student = fetchSingle($conn, "SELECT s.*, e.roll_no, c.name as class_name, sec.name as section_name, sch.name as school_name, sch.address as school_addr, sch.phone as school_phone, sch.email as school_email, sch.logo as school_logo
        FROM students s
        LEFT JOIN enrollments e ON e.student_id=s.id AND e.status='active'
        LEFT JOIN classes c ON e.class_id=c.id
        LEFT JOIN sections sec ON e.section_id=sec.id
        JOIN schools sch ON s.school_id=sch.id
        WHERE s.id='$student_id' AND s.school_id='$school_id'");
}
$students_list = fetchAll($conn, "SELECT s.id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no FROM students s WHERE s.school_id='$school_id' AND s.status=1 ORDER BY s.first_name");
?>
<div class="form-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-auto">
            <label class="form-label">Select Student</label>
            <select name="id" class="form-select form-select-sm" required onchange="this.form.submit()">
                <option value="">Choose student...</option>
                <?php foreach($students_list as $s):?>
                <option value="<?=$s['id']?>" <?=$student_id==$s['id']?'selected':''?>><?=htmlspecialchars($s['name'])?> (<?=htmlspecialchars($s['reg_no'])?>)</option>
                <?php endforeach;?>
            </select>
        </div>
    </form>
</div>
<?php if ($student): ?>
<div class="text-center mb-3">
    <button class="btn btn-primary btn-sm" onclick="window.print()"><i class="fas fa-print me-1"></i>Print ID Card</button>
</div>
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden;border:2px solid #1a56db!important;">
            <div style="background:linear-gradient(135deg,#1a56db,#1e40af);color:#fff;padding:20px 25px 15px;text-align:center;">
                <h5 style="font-weight:800;letter-spacing:1px;margin:0;"><?=htmlspecialchars($student['school_name'])?></h5>
                <small><?=htmlspecialchars($student['school_addr'])?> | <?=htmlspecialchars($student['school_phone'])?></small>
            </div>
            <div class="text-center p-3">
                <div style="width:100px;height:100px;border-radius:50%;overflow:hidden;margin:0 auto 5px;border:2px solid #e2e8f0;">
                    <img src="<?=$student['photo']? $asset_url.htmlspecialchars($student['photo']):'https://ui-avatars.com/api/?name='.urlencode($student['first_name'].'+'.$student['last_name']).'&size=100&background=1a56db&color=fff'?>" style="width:100%;height:100%;object-fit:cover;" alt="photo">
                </div>
                <h6 class="fw-bold mb-0"><?=htmlspecialchars($student['first_name'].' '.$student['last_name'])?></h6>
                <small class="text-muted"><?=$student['class_name']?htmlspecialchars($student['class_name']):'-'?> <?=$student['section_name']?'('.$student['section_name'].')':''?></small>
            </div>
            <div style="padding:0 25px 20px;">
                <table style="width:100%;font-size:.78rem;line-height:2;">
                    <tr><td style="color:#64748b;width:90px;">Reg No</td><td class="fw-bold"><?=htmlspecialchars($student['reg_no'])?></td></tr>
                    <tr><td style="color:#64748b;">Roll No</td><td class="fw-bold"><?=htmlspecialchars($student['roll_no']??'-')?></td></tr>
                    <tr><td style="color:#64748b;">Gender</td><td><?=ucfirst($student['gender'])?></td></tr>
                    <tr><td style="color:#64748b;">DOB</td><td><?=bsDate($student['dob'])?></td></tr>
                    <tr><td style="color:#64748b;">Blood Group</td><td><?=htmlspecialchars($student['blood_group']??'-')?></td></tr>
                    <tr><td style="color:#64748b;">Guardian</td><td><?=htmlspecialchars($student['guardian_name']??'-')?></td></tr>
                    <tr><td style="color:#64748b;">Phone</td><td><?=htmlspecialchars($student['guardian_phone']??$student['phone']??'-')?></td></tr>
                </table>
            </div>
            <div style="border-top:1px dashed #d1d5db;padding:12px 25px;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <small style="font-size:.6rem;color:#64748b;"><?=htmlspecialchars($student['school_name'])?></small><br>
                    <small style="font-size:.65rem;color:#1a56db;font-weight:700;"><?=htmlspecialchars($student['school_addr'])?></small>
                </div>
                <div style="text-align:right;">
                    <?php $qr_data = (isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].dirname(dirname(dirname($_SERVER['SCRIPT_NAME']))).'/verify.php?cert='.urlencode($student['reg_no']); ?>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=50x50&data=<?=urlencode($qr_data)?>" style="width:45px;height:45px;" alt="QR">
                </div>
            </div>
        </div>
    </div>
</div>
<style media="print">
body{background:#fff!important;}.sidebar,.topbar,.form-card,.btn,.sidebar-footer{display:none!important;}.main-content{margin:0!important;padding:0!important;}
.card{box-shadow:none!important;border:2px solid #000!important;}.table-container,.nav-group{display:none!important;}
@page{margin:15mm;}
</style>
<?php elseif($student_id): ?>
<div class="alert alert-warning">Student not found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
