<?php
$page_title = 'Chance Exam Sheet';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status IN ('completed','ongoing') ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

$failed_students = [];
if ($exam_id && $class_id) {
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $enrollments = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no FROM enrollments e JOIN students s ON e.student_id=s.id WHERE e.class_id='$class_id' AND e.status='active' ORDER BY e.roll_no");
    foreach ($enrollments as $en) {
        $failed_subs = [];
        foreach ($subjects as $sub) {
            $er = fetchSingle($conn, "SELECT marks_obtained FROM exam_results WHERE enrollment_id='{$en['enroll_id']}' AND exam_id='$exam_id' AND subject_id='{$sub['id']}'");
            $m = floatval($er['marks_obtained'] ?? 0);
            $pct = $sub['full_mark']>0 ? ($m/$sub['full_mark'])*100 : 0;
            if ($pct < $sub['pass_mark']) $failed_subs[] = $sub['name'];
        }
        if ($failed_subs) {
            $en['failed_subjects'] = $failed_subs;
            $failed_students[] = $en;
        }
    }
}
?>
<div class="form-card mb-2">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-calendar-alt text-muted"></i></span>
            <select name="exam_id" class="form-select" required onchange="this.form.submit()">
                <option value="">Select Exam</option>
                <?php foreach($exams as $e):?>
                <option value="<?=$e['id']?>" <?=$exam_id==$e['id']?'selected':''?>><?=htmlspecialchars($e['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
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
    </form>
</div>
<?php if ($failed_students): ?>
<div class="table-container">
    <div class="table-header"><h6 class="mb-0">Students Eligible for Chance Exam (<?=count($failed_students)?>)</h6></div>
    <table class="table table-sm table-hover">
        <thead><tr><th>Roll</th><th>Student</th><th>Reg No</th><th>Failed Subjects</th><th>Remarks</th></tr></thead>
        <tbody><?php foreach($failed_students as $st):?><tr>
            <td><?=$st['roll_no']??'-'?></td><td><?=htmlspecialchars($st['name'])?></td><td><?=htmlspecialchars($st['reg_no'])?></td>
            <td><?php foreach($st['failed_subjects'] as $fs):?><span class="badge bg-danger me-1"><?=htmlspecialchars($fs)?></span><?php endforeach;?></td>
            <td><input type="text" class="form-control form-control-sm" style="width:150px;" placeholder="Remarks" disabled></td>
        </tr><?php endforeach;?></tbody>
    </table>
    <p class="text-muted small mt-2"><i class="fas fa-info-circle me-1"></i>These students scored below pass marks in the above subjects and are eligible for chance examination.</p>
</div>
<div class="text-end mt-1"><button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button></div>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-success">All students have passed! No chance exam needed.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
