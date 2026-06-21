<?php
$page_title = 'Marks Entry (6-12)';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$section_id = intval($_GET['section_id'] ?? 0);
$subject_id = intval($_GET['subject_id'] ?? 0);

$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status IN ('pending','ongoing','completed') ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND grade_level BETWEEN 6 AND 12 AND status=1 ORDER BY grade_level ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_marks'])) {
    foreach ($_POST['marks'] as $er_id => $marks) {
        $marks = floatval($marks);
        $enroll = intval($_POST['eid']);
        $sub_id_p = intval($_POST['sub_id']);
        $fm = intval($_POST['fm']);
        $pct = $fm > 0 ? ($marks / $fm) * 100 : 0;
        $grade = nepalGrade($pct);
        $existing = fetchSingle($conn, "SELECT id FROM exam_results WHERE enrollment_id='$enroll' AND exam_id='$exam_id' AND subject_id='$sub_id_p'");
        if ($existing) {
            query($conn, "UPDATE exam_results SET marks_obtained='$marks', grade='{$grade['grade']}' WHERE id='{$existing['id']}'");
        } else {
            query($conn, "INSERT INTO exam_results (exam_id, enrollment_id, subject_id, marks_obtained, grade) VALUES ('$exam_id','$enroll','$sub_id_p','$marks','{$grade['grade']}')");
        }
    }
    setFlash('success', 'Marks saved!');
    redirect("marks_entry_6_12.php?exam_id=$exam_id&class_id=$class_id".($section_id?"&section_id=$section_id":'').($subject_id?"&subject_id=$subject_id":''));
}

$sections = [];
$subjects = [];
$students_data = [];
if ($exam_id && $class_id) {
    $sections = fetchAll($conn, "SELECT * FROM sections WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $w = "e.class_id='$class_id' AND e.status='active'";
    if ($section_id) $w .= " AND e.section_id='$section_id'";
    $students_data = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no FROM enrollments e JOIN students s ON e.student_id=s.id WHERE $w ORDER BY e.roll_no");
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
        <?php if($subjects):?>
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-book text-muted"></i></span>
            <select name="subject_id" class="form-select" onchange="this.form.submit()">
                <option value="">All</option>
                <?php foreach($subjects as $sub):?>
                <option value="<?=$sub['id']?>" <?=$subject_id==$sub['id']?'selected':''?>><?=htmlspecialchars($sub['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <?php endif;?>
    </form>
</div>
<?php if ($students_data): ?>
<form method="POST">
<?php
$display_subjects = $subject_id ? array_filter($subjects, fn($s)=>$s['id']==$subject_id) : $subjects;
foreach($display_subjects as $sub):
?>
<div class="table-container mb-2">
<div class="table-header"><h6 class="mb-0"><?=htmlspecialchars($sub['name'])?> (FM: <?=$sub['full_mark']?>, PM: <?=$sub['pass_mark']?>)</h6></div>
<table class="table table-sm table-bordered"><thead><tr><th>Roll</th><th>Student</th><th>Reg No</th><th style="width:80px;">Marks</th></tr></thead><tbody>
<?php foreach($students_data as $st): $er = fetchSingle($conn,"SELECT marks_obtained FROM exam_results WHERE enrollment_id='{$st['enroll_id']}' AND exam_id='$exam_id' AND subject_id='{$sub['id']}'");?>
<tr><td><?=$st['roll_no']??'-'?></td><td><?=htmlspecialchars($st['name'])?></td><td><?=htmlspecialchars($st['reg_no'])?></td>
<td><input type="hidden" name="eid" value="<?=$st['enroll_id']?>"><input type="hidden" name="sub_id" value="<?=$sub['id']?>"><input type="hidden" name="fm" value="<?=$sub['full_mark']?>"><input type="number" step="0.01" name="marks[<?=$st['enroll_id']?>_<?=$sub['id']?>]" class="form-control form-control-sm" style="width:70px;" value="<?=$er['marks_obtained']??''?>"></td>
</tr><?php endforeach;?></tbody></table>
</div>
<?php endforeach;?>
<button type="submit" name="save_marks" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Save All Marks</button>
</form>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-warning">No students or subjects found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
