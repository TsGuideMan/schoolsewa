<?php
$page_title = 'Certificates';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'generate') {
        $student_id = intval($_POST['student_id']);
        $cert_type = escape($conn, $_POST['cert_type']);
        $issue_date = escape($conn, $_POST['issue_date']);
        $params = escape($conn, $_POST['params'] ?? '{}');
        $enrollment_id = intval($_POST['enrollment_id'] ?: 0);
        $enroll_val = $enrollment_id ? "'$enrollment_id'" : "NULL";
        $cert_no = generateCertNumber($conn, $school_id, $cert_type);
        $qr_data = generateCertQR(0, $cert_no); // placeholder ID

        query($conn, "INSERT INTO certificates (school_id, student_id, enrollment_id, cert_type, cert_number, issue_date, params, qr_data) VALUES ('$school_id','$student_id',$enroll_val,'$cert_type','$cert_no','$issue_date','$params','$qr_data')");
        $cid = mysqli_insert_id($conn);
        $qr_data = generateCertQR($cid, $cert_no);
        query($conn, "UPDATE certificates SET qr_data='$qr_data' WHERE id='$cid'");
        addAuditLog($conn, "Generated $cert_type certificate #$cert_no", 'certificate', $cid);
        setFlash('success', "Certificate #$cert_no generated!");
        redirect('index.php');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM certificates WHERE id='$id'");
        setFlash('success', 'Certificate deleted!');
        redirect('index.php');
    }
}

$type_filter = $_GET['type'] ?? '';
$where = "c.school_id='$school_id'";
if ($type_filter) $where .= " AND c.cert_type='$type_filter'";
$certs = fetchAll($conn, "SELECT c.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, cl.name as class_name FROM certificates c JOIN students s ON c.student_id=s.id LEFT JOIN enrollments e ON c.enrollment_id=e.id LEFT JOIN classes cl ON e.class_id=cl.id WHERE $where ORDER BY c.created_at DESC");
$students = fetchAll($conn, "SELECT s.*, e.id as enroll_id, c.name as class_name FROM students s LEFT JOIN enrollments e ON e.student_id=s.id AND e.status='active' LEFT JOIN classes c ON e.class_id=c.id WHERE s.school_id='$school_id' AND s.status=1 ORDER BY s.first_name");
$types = ['marksheet','character','transfer','migration','bonafide','recommendation','admit_card','id_card'];
?>
<div class="table-container">
    <div class="table-header">
        <h5><i class="fas fa-certificate me-2"></i>Certificates (<?=count($certs)?>)</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#genModal"><i class="fas fa-plus"></i> Generate</button>
    </div>
    <div class="d-flex gap-1 p-2 flex-wrap">
        <a href="index.php" class="btn btn-sm <?=!$type_filter?'btn-primary':'btn-outline-secondary'?>">All</a>
        <?php foreach($types as $t): ?><a href="?type=<?=$t?>" class="btn btn-sm <?=$type_filter===$t?'btn-primary':'btn-outline-secondary'?>"><?=ucfirst(str_replace('_',' ',$t))?></a><?php endforeach; ?>
    </div>
    <table class="table table-sm table-hover">
        <thead><tr><th>Cert #</th><th>Student</th><th>Type</th><th>Issue Date</th><th>QR</th><th>Actions</th></tr></thead>
        <tbody><?php foreach($certs as $c): ?><tr>
            <td><small><?=htmlspecialchars($c['cert_number'])?></small></td>
            <td><strong><?=htmlspecialchars($c['student_name'])?></strong><br><small class="text-muted"><?=htmlspecialchars($c['reg_no'])?></small></td>
            <td><span class="badge bg-info"><?=ucfirst(str_replace('_',' ',$c['cert_type']))?></span></td>
            <td><small><?=bsDate($c['issue_date'])?></small></td>
            <td><?php if($c['qr_data']): ?><a href="<?=htmlspecialchars($c['qr_data'])?>" target="_blank" class="btn btn-sm btn-outline-dark"><i class="fas fa-qrcode"></i></a><?php endif; ?></td>
            <td><a href="view.php?id=<?=$c['id']?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-print"></i></a> <a href="pdf.php?id=<?=$c['id']?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf"></i></a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this certificate?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$c['id']?>"><button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form></td>
        </tr><?php endforeach; ?></tbody>
    </table>
</div>

<div class="modal fade" id="genModal"><div class="modal-dialog modal-lg"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Generate Certificate</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="generate">
        <div class="row mb-2"><div class="col"><label class="form-label">Student *</label><select name="student_id" class="form-select form-select-sm" required id="certStudent" onchange="loadEnroll(this.value)"><option value="">Select Student</option><?php foreach($students as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['first_name'].' '.$s['last_name'].' ('.$s['reg_no'].')')?></option><?php endforeach; ?></select></div>
        <div class="col"><label class="form-label">Certificate Type</label><select name="cert_type" class="form-select form-select-sm" required><?php foreach($types as $t): ?><option value="<?=$t?>"><?=ucfirst(str_replace('_',' ',$t))?></option><?php endforeach; ?></select></div>
        <div class="col"><label class="form-label">Issue Date</label><input type="date" name="issue_date" class="form-control form-control-sm" value="<?=date('Y-m-d')?>"></div></div>
        <div class="mb-2"><label class="form-label">Enrollment (optional)</label><select name="enrollment_id" class="form-select form-select-sm" id="certEnroll"><option value="">Auto</option></select></div>
        <div class="mb-2"><label class="form-label">Custom Parameters (JSON)</label><textarea name="params" class="form-control form-control-sm" rows="2">{"purpose": "", "remarks": ""}</textarea></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Generate</button></div>
</form></div></div>
<script>function loadEnroll(sid){if(!sid)return;fetch('<?=$base?>../api/student_enrollments.php?student_id='+sid).then(r=>r.json()).then(d=>{var e=document.getElementById('certEnroll');e.innerHTML='<option value="">Auto</option>';d.forEach(function(x){e.innerHTML+='<option value="'+x.id+'">'+x.class_name+' - '+x.year_name+'</option>'})})}</script>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
