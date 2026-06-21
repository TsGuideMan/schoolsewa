<?php
$page_title = 'Student Promotion';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'promote') {
        $student_id = intval($_POST['student_id']);
        $from_class_id = intval($_POST['from_class_id']);
        $to_class_id = intval($_POST['to_class_id']);
        $from_ay_id = intval($_POST['from_academic_year_id']);
        $to_ay_id = intval($_POST['to_academic_year_id']);
        $status = escape($conn, $_POST['promote_status']);
        $remark = escape($conn, $_POST['remark']);
        $enroll = fetchSingle($conn, "SELECT id FROM enrollments WHERE student_id='$student_id' AND status='active'");
        if ($enroll) {
            query($conn, "UPDATE enrollments SET status='inactive' WHERE id='{$enroll['id']}'");
        }
        query($conn, "INSERT INTO promotions (student_id, from_class_id, to_class_id, from_academic_year_id, to_academic_year_id, status, remark, promoted_by) VALUES ('$student_id','$from_class_id','$to_class_id','$from_ay_id','$to_ay_id','$status','$remark','{$_SESSION['user_id']}')");
        if ($status === 'promoted' || $status === 'transferred_in') {
            query($conn, "INSERT INTO enrollments (student_id, class_id, section_id, academic_year_id, enroll_date, status) SELECT '$student_id','$to_class_id',section_id,'$to_ay_id',CURDATE(),'active' FROM enrollments WHERE student_id='$student_id' AND status='active' LIMIT 1");
        }
        if ($status === 'graduated') {
            $s = fetchSingle($conn, "SELECT first_name, last_name FROM students WHERE id='$student_id'");
            $ay = fetchSingle($conn, "SELECT year_name FROM academic_years WHERE id='$to_ay_id'");
            query($conn, "INSERT INTO alumni (student_id, school_id, graduation_year) VALUES ('$student_id','$school_id','{$ay['year_name']}')");
        }
        addAuditLog($conn, "Student #$student_id $status", 'promotion', mysqli_insert_id($conn));
        setFlash('success', "Student $status successfully!");
        redirect('promotion.php');
    } elseif ($action === 'bulk') {
        $from_class_id = intval($_POST['from_class_id']);
        $to_class_id = intval($_POST['to_class_id']);
        $from_ay_id = intval($_POST['from_academic_year_id']);
        $to_ay_id = intval($_POST['to_academic_year_id']);
        $status = escape($conn, $_POST['promote_status']);
        $students = $_POST['student_ids'] ?? [];
        $count = 0;
        foreach ($students as $sid) {
            $sid = intval($sid);
            $enroll = fetchSingle($conn, "SELECT id FROM enrollments WHERE student_id='$sid' AND status='active'");
            if ($enroll) query($conn, "UPDATE enrollments SET status='inactive' WHERE id='{$enroll['id']}'");
            query($conn, "INSERT INTO promotions (student_id, from_class_id, to_class_id, from_academic_year_id, to_academic_year_id, status, remark, promoted_by) VALUES ('$sid','$from_class_id','$to_class_id','$from_ay_id','$to_ay_id','$status','Bulk promotion','{$_SESSION['user_id']}')");
            if ($status === 'promoted') {
                query($conn, "INSERT INTO enrollments (student_id, class_id, section_id, academic_year_id, enroll_date, status) SELECT '$sid','$to_class_id',section_id,'$to_ay_id',CURDATE(),'active' FROM enrollments WHERE student_id='$sid' AND status='active' LIMIT 1");
            }
            $count++;
        }
        addAuditLog($conn, "Bulk promoted $count students", 'promotion', 0);
        setFlash('success', "$count students $status!");
        redirect('promotion.php');
    }
}

$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY name");
$academic_years = fetchAll($conn, "SELECT * FROM academic_years WHERE school_id='$school_id' AND status=1 ORDER BY start_date DESC");
$from_class = $_GET['from_class'] ?? '';
$to_class = $_GET['to_class'] ?? '';
$ay_id = $_GET['ay_id'] ?? '';

$promotions = fetchAll($conn, "SELECT p.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, fc.name as from_class, tc.name as to_class FROM promotions p JOIN students s ON p.student_id=s.id JOIN classes fc ON p.from_class_id=fc.id JOIN classes tc ON p.to_class_id=tc.id WHERE s.school_id='$school_id' ORDER BY p.promoted_at DESC LIMIT 50");
?>
<ul class="nav nav-tabs mb-2">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#single">Single Promotion</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#bulk">Bulk Promotion</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#history">History</a></li>
</ul>
<div class="tab-content">
<div class="tab-pane active" id="single">
<div class="form-card">
    <form method="POST">
        <input type="hidden" name="action" value="promote">
        <div class="row mb-2"><div class="col-md-3"><label class="form-label">Student</label><select name="student_id" class="form-select form-select-sm" required><?php $sts=fetchAll($conn,"SELECT s.id,CONCAT(s.first_name,' ',s.last_name) as name,s.reg_no,c.name as cn FROM students s LEFT JOIN enrollments e ON e.student_id=s.id AND e.status='active' LEFT JOIN classes c ON e.class_id=c.id WHERE s.school_id='$school_id' AND s.status=1 ORDER BY s.first_name");foreach($sts as $st):?><option value="<?=$st['id']?>"><?=htmlspecialchars($st['name'].' ('.$st['reg_no'].') - '.$st['cn'])?></option><?php endforeach;?></select></div>
        <div class="col-md-2"><label class="form-label">From Class</label><select name="from_class_id" class="form-select form-select-sm" required><?php foreach($classes as $c):?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach;?></select></div>
        <div class="col-md-2"><label class="form-label">To Class</label><select name="to_class_id" class="form-select form-select-sm" required><?php foreach($classes as $c):?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach;?></select></div>
        <div class="col-md-2"><label class="form-label">From Year</label><select name="from_academic_year_id" class="form-select form-select-sm"><?php foreach($academic_years as $ay):?><option value="<?=$ay['id']?>"><?=htmlspecialchars($ay['year_name'])?></option><?php endforeach;?></select></div>
        <div class="col-md-3"><label class="form-label">To Year</label><select name="to_academic_year_id" class="form-select form-select-sm"><?php foreach($academic_years as $ay):?><option value="<?=$ay['id']?>"><?=htmlspecialchars($ay['year_name'])?></option><?php endforeach;?></select></div></div>
        <div class="row mb-2"><div class="col-md-3"><label class="form-label">Status</label><select name="promote_status" class="form-select form-select-sm"><option value="promoted">Promoted</option><option value="demoted">Demoted</option><option value="repeated">Repeated</option><option value="transferred_out">Transferred Out</option><option value="transferred_in">Transferred In</option><option value="graduated">Graduated</option><option value="dropped">Dropped</option></select></div>
        <div class="col-md-6"><label class="form-label">Remark</label><input type="text" name="remark" class="form-control form-control-sm"></div>
        <div class="col-md-3 d-flex align-items-end"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-arrow-right me-1"></i>Process</button></div></div>
    </form>
</div>
</div>
<div class="tab-pane" id="bulk">
<div class="form-card">
    <form method="POST">
        <input type="hidden" name="action" value="bulk">
        <div class="row mb-2"><div class="col-md-3"><label class="form-label">From Class</label><select name="from_class_id" class="form-select form-select-sm" required id="bulkFromClass" onchange="loadBulkStudents()"><?php foreach($classes as $c):?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach;?></select></div>
        <div class="col-md-3"><label class="form-label">To Class</label><select name="to_class_id" class="form-select form-select-sm" required><?php foreach($classes as $c):?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach;?></select></div>
        <div class="col-md-2"><label class="form-label">From Year</label><select name="from_academic_year_id" class="form-select form-select-sm"><?php foreach($academic_years as $ay):?><option value="<?=$ay['id']?>"><?=htmlspecialchars($ay['year_name'])?></option><?php endforeach;?></select></div>
        <div class="col-md-2"><label class="form-label">To Year</label><select name="to_academic_year_id" class="form-select form-select-sm"><?php foreach($academic_years as $ay):?><option value="<?=$ay['id']?>"><?=htmlspecialchars($ay['year_name'])?></option><?php endforeach;?></select></div>
        <div class="col-md-2"><label class="form-label">Status</label><select name="promote_status" class="form-select form-select-sm"><option value="promoted">Promoted</option><option value="graduated">Graduated</option></select></div></div>
        <div id="bulkStudentList" class="mb-2 p-2 border rounded bg-light" style="max-height:200px;overflow-y:auto;">
            <p class="text-muted small mb-0">Select a class to load students.</p>
        </div>
        <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Process bulk promotion?')"><i class="fas fa-users-cog me-1"></i>Process All</button>
    </form>
</div>
<script>function loadBulkStudents(){var cid=document.getElementById('bulkFromClass').value;if(!cid)return;fetch('<?=$base?>../api/class_students.php?class_id='+cid).then(r=>r.json()).then(d=>{var h='';d.forEach(function(s){h+='<label class="d-block small"><input type="checkbox" name="student_ids[]" value="'+s.id+'" checked> '+s.name+' ('+s.reg_no+')</label>';});if(!h)h='<p class="text-muted small mb-0">No students in this class.</p>';document.getElementById('bulkStudentList').innerHTML=h;})}</script>
</div>
<div class="tab-pane" id="history">
<div class="table-container"><h6 class="fw-bold mb-2">Recent Promotions</h6>
    <table class="table table-sm"><thead><tr><th>Student</th><th>From</th><th>To</th><th>Status</th><th>Date</th><th>Remark</th></tr></thead>
        <tbody><?php foreach($promotions as $p):?><tr><td><strong><?=htmlspecialchars($p['student_name'])?></strong><br><small><?=htmlspecialchars($p['reg_no'])?></small></td>
        <td><?=htmlspecialchars($p['from_class'])?></td><td><?=htmlspecialchars($p['to_class'])?></td>
        <td><span class="badge bg-<?=$p['status']==='promoted'?'success':($p['status']==='graduated'?'info':($p['status']==='dropped'?'danger':'warning'))?>"><?=ucfirst(str_replace('_',' ',$p['status']))?></span></td>
        <td><small><?=date('Y-m-d',strtotime($p['promoted_at']))?></small></td><td><small><?=htmlspecialchars($p['remark']?:'-')?></small></td></tr>
        <?php endforeach;?></tbody>
    </table>
</div>
</div>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
