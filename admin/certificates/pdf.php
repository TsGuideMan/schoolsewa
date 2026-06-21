<?php
require_once dirname(__DIR__) . '/../config/database.php';
require_once dirname(__DIR__) . '/../includes/functions.php';
if (!isLoggedIn()) exit;

$id = intval($_GET['id']);
$cert = fetchSingle($conn, "SELECT c.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, s.dob, s.father_name, s.mother_name, s.gender,
    sch.name as school_name, sch.address as school_addr, sch.phone as school_phone, sch.email as school_email
    FROM certificates c JOIN students s ON c.student_id=s.id JOIN schools sch ON c.school_id=sch.id WHERE c.id='$id'");
if (!$cert) exit;

$params = json_decode($cert['params'], true) ?? [];
$bs_issue = bsDate($cert['issue_date']);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html><html><head>
<style>
body{font-family:serif;padding:40px;color:#333;}
.cert-wrap{max-width:750px;margin:auto;border:3px double #1a56db;padding:40px;position:relative;text-align:center;}
h2{font-size:1.3rem;font-weight:800;color:#1a56db;text-transform:uppercase;letter-spacing:2px;margin-bottom:5px;}
h4{font-size:1rem;margin-bottom:20px;letter-spacing:3px;}
hr{width:50%;border-top:2px solid #1a56db;margin:15px auto;}
p{font-size:.9rem;line-height:1.9;text-align:left;}
strong{color:#000;}
.footer{display:flex;justify-content:space-between;margin-top:40px;}
.seal{width:70px;height:70px;border:2px solid #1a56db;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.5rem;color:#1a56db;margin:auto;}
.qr{position:absolute;bottom:20px;right:20px;width:70px;}
</style></head><body onload="window.print()">
<div class="cert-wrap">
    <h2><?=htmlspecialchars($cert['school_name'])?></h2>
    <p style="text-align:center;font-size:.8rem;"><?=htmlspecialchars($cert['school_addr'])?> | <?=htmlspecialchars($cert['school_phone'])?></p>
    <hr>
    <h4><?=strtoupper(str_replace('_',' ',$cert['cert_type']))?> CERTIFICATE</h4>
    <p style="text-align:center;font-size:.8rem;">Cert No: <?=htmlspecialchars($cert['cert_number'])?> | Date: <?=$bs_issue?></p>
    <hr style="width:30%;">
    <p>This is to certify that <strong><?=htmlspecialchars($cert['student_name'])?></strong>, registration number <strong><?=htmlspecialchars($cert['reg_no'])?></strong>, 
    son/daughter of <strong><?=htmlspecialchars($cert['father_name']??'N/A')?></strong> and <strong><?=htmlspecialchars($cert['mother_name']??'N/A')?></strong>,
    was a student of this institution and bears a good moral character.</p>
    <?php if(!empty($params['purpose'])):?><p>Purpose: <em><?=htmlspecialchars($params['purpose'])?></em></p><?php endif;?>
    <?php if(!empty($params['remarks'])):?><p><em><?=nl2br(htmlspecialchars($params['remarks']))?></em></p><?php endif;?>
    <div class="footer">
        <div class="text-center"><div class="seal">School Seal</div></div>
        <div style="margin-top:30px;"><hr style="width:140px;margin:0 auto 5px;"><small>Principal / Administrator</small></div>
    </div>
</div>
</body></html>
