<?php
$page_title = 'Scholarship';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$class_id = intval($_GET['class_id'] ?? 0);
$section_id = intval($_GET['section_id'] ?? 0);
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_scholarship'])) {
    foreach (($_POST['scholarship'] ?? []) as $eid => $data) {
        $eid = intval($eid);
        $type = escape($conn, $data['type']);
        $amount = floatval($data['amount']);
        $remark = escape($conn, $data['remark']);
        query($conn, "UPDATE enrollments SET scholarship_type='$type', scholarship_amount='$amount', scholarship_remark='$remark' WHERE id='$eid'");
    }
    setFlash('success', 'Scholarship records updated!');
    redirect('scholarship.php'.($class_id?"?class_id=$class_id".($section_id?"&section_id=$section_id":''):''));
}

$sections = []; $students = [];
if ($class_id) {
    $sections = fetchAll($conn, "SELECT * FROM sections WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $w = "e.class_id='$class_id' AND e.status='active'";
    if ($section_id) $w .= " AND e.section_id='$section_id'";
    $students = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no, e.scholarship_type, e.scholarship_amount, e.scholarship_remark
        FROM enrollments e JOIN students s ON e.student_id=s.id WHERE $w ORDER BY e.roll_no");
}
?>
<div class="form-card mb-2">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-layer-group text-muted"></i></span>
            <select name="class_id" class="form-select" required onchange="this.form.submit()">
                <option value="">Select Class</option>
                <?php foreach($classes as $c):?>
                <option value="<?=$c['id']?>" <?=$class_id==$c['id']?'selected':''?>><?='Class '.htmlspecialchars($c['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <?php if($sections):?>
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-columns text-muted"></i></span>
            <select name="section_id" class="form-select" onchange="this.form.submit()">
                <option value="">All</option>
                <?php foreach($sections as $sec):?>
                <option value="<?=$sec['id']?>" <?=$section_id==$sec['id']?'selected':''?>><?=htmlspecialchars($sec['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <?php endif;?>
    </form>
</div>
<?php if ($students): ?>
<form method="POST">
    <div class="table-container">
        <table class="table table-sm table-hover">
            <thead><tr><th>Roll</th><th>Student</th><th>Reg No</th><th>Type</th><th>Amount</th><th>Remark</th></tr></thead>
            <tbody><?php foreach($students as $st):?><tr>
                <td><?=$st['roll_no']??'-'?></td><td><?=htmlspecialchars($st['name'])?></td><td><?=htmlspecialchars($st['reg_no'])?></td>
                <td><select name="scholarship[<?=$st['enroll_id']?>][type]" class="form-select form-select-sm">
                    <option value="">None</option>
                    <option value="merit" <?=$st['scholarship_type']==='merit'?'selected':''?>>Merit</option>
                    <option value="need" <?=$st['scholarship_type']==='need'?'selected':''?>>Need-based</option>
                    <option value="sports" <?=$st['scholarship_type']==='sports'?'selected':''?>>Sports</option>
                    <option value="dalit" <?=$st['scholarship_type']==='dalit'?'selected':''?>>Dalit</option>
                    <option value="janajati" <?=$st['scholarship_type']==='janajati'?'selected':''?>>Janajati</option>
                </select></td>
                <td><input type="number" name="scholarship[<?=$st['enroll_id']?>][amount]" class="form-control form-control-sm" style="width:90px;" value="<?=$st['scholarship_amount']??''?>"></td>
                <td><input type="text" name="scholarship[<?=$st['enroll_id']?>][remark]" class="form-control form-control-sm" style="width:150px;" value="<?=htmlspecialchars($st['scholarship_remark']??'')?>"></td>
            </tr><?php endforeach;?></tbody>
        </table>
    </div>
    <button type="submit" name="save_scholarship" class="btn btn-primary btn-sm mt-2"><i class="fas fa-save me-1"></i>Save Scholarship Records</button>
</form>
<?php elseif($class_id): ?>
<div class="alert alert-warning">No students found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
