<?php
$page_title = 'Application Form';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status IN ('pending','ongoing') ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $exam_id_p = intval($_POST['exam_id']);
    foreach (($_POST['students'] ?? []) as $eid) {
        $eid = intval($eid);
        $existing = fetchSingle($conn, "SELECT id FROM exam_results WHERE exam_id='$exam_id_p' AND enrollment_id='$eid' LIMIT 1");
        if (!$existing) {
            $subs = fetchAll($conn, "SELECT id FROM subjects WHERE class_id=(SELECT class_id FROM enrollments WHERE id='$eid') AND status=1");
            foreach ($subs as $sub) {
                query($conn, "INSERT INTO exam_results (exam_id, enrollment_id, subject_id, marks_obtained) VALUES ('$exam_id_p','$eid','{$sub['id']}',0)");
            }
        }
    }
    setFlash('success', 'Students registered for exam!');
    redirect("application.php?exam_id=$exam_id_p&class_id=$class_id");
}

$students = [];
if ($exam_id && $class_id) {
    $students = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no, sec.name as section_name,
        (SELECT COUNT(*) FROM exam_results WHERE exam_id='$exam_id' AND enrollment_id=e.id AND marks_obtained>0) as has_marks
        FROM enrollments e JOIN students s ON e.student_id=s.id LEFT JOIN sections sec ON e.section_id=sec.id
        WHERE e.class_id='$class_id' AND e.status='active' ORDER BY e.roll_no");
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
<?php if ($students): ?>
<form method="POST">
    <input type="hidden" name="exam_id" value="<?=$exam_id?>">
    <input type="hidden" name="register" value="1">
    <div class="table-container">
        <table class="table table-sm table-hover">
            <thead><tr><th style="width:40px;"><input type="checkbox" id="selectAll" onchange="document.querySelectorAll('.stu-cb').forEach(c=>c.checked=this.checked)"></th><th>Roll</th><th>Student</th><th>Reg No</th><th>Section</th><th>Status</th></tr></thead>
            <tbody><?php foreach($students as $st):?><tr>
                <td><input type="checkbox" name="students[]" value="<?=$st['enroll_id']?>" class="stu-cb" <?=$st['has_marks']?'checked disabled':''?>></td>
                <td><?=$st['roll_no']??'-'?></td>
                <td><?=htmlspecialchars($st['name'])?></td>
                <td><?=htmlspecialchars($st['reg_no'])?></td>
                <td><?=htmlspecialchars($st['section_name']??'-')?></td>
                <td><?=$st['has_marks']?'<span class="badge bg-success">Registered</span>':'<span class="badge bg-warning">Pending</span>'?></td>
            </tr><?php endforeach;?></tbody>
        </table>
    </div>
    <button type="submit" class="btn btn-primary btn-sm mt-2"><i class="fas fa-check me-1"></i>Register Selected</button>
</form>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-warning">No active students in this class.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
