<?php
$page_title = 'Print Certificate';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$id = intval($_GET['id']);
$cert = fetchSingle($conn, "SELECT c.*, s.first_name as s_fname, s.last_name as s_lname, s.reg_no, s.dob, s.gender, s.address as s_addr,
    s.father_name, s.mother_name, s.phone as s_phone, sch.name as school_name, sch.address as school_addr, sch.phone as school_phone, sch.email as school_email,
    e.id as enroll_id, c2.name as class_name, sec.name as section_name, ay.year_name
    FROM certificates c JOIN students s ON c.student_id=s.id JOIN schools sch ON c.school_id=sch.id
    LEFT JOIN enrollments e ON c.enrollment_id=e.id LEFT JOIN classes c2 ON e.class_id=c2.id LEFT JOIN sections sec ON e.section_id=sec.id
    LEFT JOIN academic_years ay ON e.academic_year_id=ay.id WHERE c.id='$id' AND c.school_id='$school_id'");
if (!$cert) { setFlash('danger','Certificate not found'); redirect('index.php'); }

$params = json_decode($cert['params'], true) ?? [];
$bs_issue = bsDate($cert['issue_date']);
?>
<style>
@media print { .topbar,.sidebar,.no-print{display:none!important} .main-content{margin-left:0} .page-content{padding:0} }
.cert-wrap{max-width:800px;margin:auto;padding:30px;background:#fff;border:2px solid #1a56db;position:relative;font-family:serif;}
.cert-wrap .watermark{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;opacity:.04;font-size:8rem;pointer-events:none;font-weight:bold;color:#1a56db;transform:rotate(-30deg);}
.qr-code{position:absolute;bottom:20px;right:20px;width:80px;height:80px;border:1px solid #ddd;}
.cert-wrap h2{font-size:1.5rem;font-weight:800;color:#1a56db;margin-bottom:5px;letter-spacing:2px;text-transform:uppercase;}
.cert-wrap h4{font-size:1.1rem;color:#333;margin-bottom:15px;}
.cert-wrap p{font-size:.95rem;line-height:1.8;color:#333;}
.cert-wrap .seal{width:80px;height:80px;border:2px solid #1a56db;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:.6rem;color:#1a56db;text-align:center;}
</style>
<div class="no-print mb-2 d-flex gap-2">
    <button class="btn btn-primary btn-sm" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
    <a href="pdf.php?id=<?=$id?>" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</a>
    <a href="index.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="cert-wrap" id="certPrint">
    <div class="watermark"><?=htmlspecialchars($cert['school_name'])?></div>
    <div class="text-center mb-3"><h2><?=htmlspecialchars($cert['school_name'])?></h2>
        <p class="mb-1" style="font-size:.85rem;"><?=htmlspecialchars($cert['school_addr'])?> | <?=htmlspecialchars($cert['school_phone'])?> | <?=htmlspecialchars($cert['school_email'])?></p>
        <hr style="border-top:2px solid #1a56db;width:60%;margin:10px auto;">
        <h4 style="letter-spacing:3px;font-weight:bold;">CERTIFICATE</h4>
        <p style="font-size:.85rem;color:#666;">Cert No: <?=htmlspecialchars($cert['cert_number'])?> | Issue Date: <?=$bs_issue?></p>
    </div>
    <p>This is to certify that <strong><?=htmlspecialchars($cert['s_fname'].' '.$cert['s_lname'])?></strong>, 
    son/daughter of <strong><?=htmlspecialchars($cert['father_name']??'')?></strong> and <strong><?=htmlspecialchars($cert['mother_name']??'')?></strong>,
    registration number <strong><?=htmlspecialchars($cert['reg_no'])?></strong>,
    born on <?=htmlspecialchars($cert['dob']??'')?>,
    was a student of this institution.</p>

    <?php if($cert['class_name']): ?><p>He/She studied in class <strong><?=htmlspecialchars($cert['class_name'])?></strong>
    <?php if($cert['section_name']): ?>section <strong><?=htmlspecialchars($cert['section_name'])?></strong><?php endif; ?>
    during the academic year <strong><?=htmlspecialchars($cert['year_name']??'')?></strong>.</p><?php endif; ?>

    <?php if(!empty($params['purpose'])): ?><p>This certificate is issued for: <em><?=htmlspecialchars($params['purpose'])?></em></p><?php endif; ?>
    <?php if(!empty($params['remarks'])): ?><p>Remarks: <?=nl2br(htmlspecialchars($params['remarks']))?></p><?php endif; ?>

    <p>He/She bears a good moral character and was obedient and hardworking. We wish him/her success in all future endeavors.</p>

    <div class="d-flex justify-content-between mt-4">
        <div class="text-center"><div class="seal"><div>School Seal</div></div></div>
        <div class="text-center" style="margin-top:40px;"><hr style="width:150px;margin:0 auto 5px;"><small>Principal / Administrator</small></div>
    </div>

    <?php if($cert['qr_data']): ?>
    <div class="qr-code text-center" style="font-size:.6rem;">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=<?=urlencode($cert['qr_data'])?>" style="width:70px;height:70px;" alt="QR">
        <br><small>Verify at<br><?=htmlspecialchars($cert['qr_data'])?></small>
    </div>
    <?php endif; ?>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
