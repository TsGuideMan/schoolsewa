<?php
$page_title = 'Marksheet';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$section_id = intval($_GET['section_id'] ?? 0);
$enrollment_id = intval($_GET['enrollment_id'] ?? 0);

$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status=1 ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_marks'])) {
    foreach ($_POST['marks'] as $er_id => $marks) {
        $marks = floatval($marks);
        $enroll = intval($_POST['enroll_id']);
        $grade = nepalGrade(($marks / max(1, intval($_POST['fm'][$er_id] ?? 100))) * 100);
        $existing = fetchSingle($conn, "SELECT id FROM exam_results WHERE enrollment_id='$enroll' AND exam_id='$exam_id' AND subject_id='".intval($_POST['sub_id'][$er_id])."'");
        if ($existing) {
            query($conn, "UPDATE exam_results SET marks_obtained='$marks', grade='{$grade['grade']}' WHERE id='{$existing['id']}'");
        } else {
            query($conn, "INSERT INTO exam_results (exam_id, enrollment_id, subject_id, marks_obtained, grade) VALUES ('$exam_id','$enroll','".intval($_POST['sub_id'][$er_id])."','$marks','{$grade['grade']}')");
        }
    }
    setFlash('success','Marks saved!');
    redirect('marksheet.php?exam_id='.$exam_id.'&class_id='.$class_id.($section_id?'&section_id='.$section_id:''));
}

$sections = [];
$students_data = [];
if ($exam_id && $class_id) {
    $enroll_where = "e.class_id='$class_id' AND e.status='active'";
    if ($section_id) $enroll_where .= " AND e.section_id='$section_id'";
    $students_data = fetchAll($conn, "SELECT e.id as enroll_id, s.id as student_id, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no FROM enrollments e JOIN students s ON e.student_id=s.id WHERE $enroll_where ORDER BY s.first_name");
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $sections = fetchAll($conn, "SELECT * FROM sections WHERE school_id='$school_id' AND status=1 ORDER BY name");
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
    </form>
</div>
<?php if ($students_data && isset($subjects)): ?>
<form method="POST">
    <input type="hidden" name="save_marks" value="1">
    <div class="table-container" style="overflow-x:auto;">
        <table class="table table-sm table-bordered">
            <thead><tr><th style="min-width:180px;">Student</th><th>Reg No</th><?php foreach($subjects as $sub):?><th style="min-width:80px;"><?=htmlspecialchars($sub['name'])?><br><small class="text-muted">/<?=$sub['full_mark']?></small><input type="hidden" name="fm[<?=$sub['id']?>]" value="<?=$sub['full_mark']?>"></th><?php endforeach;?></tr></thead>
            <tbody><?php foreach($students_data as $st):?><tr>
                <td><strong><?=htmlspecialchars($st['student_name'])?></strong></td>
                <td><small><?=htmlspecialchars($st['reg_no'])?></small></td>
                <?php foreach($subjects as $sub):
                    $existing = fetchSingle($conn, "SELECT id, marks_obtained FROM exam_results WHERE enrollment_id='{$st['enroll_id']}' AND exam_id='$exam_id' AND subject_id='{$sub['id']}'");
                ?><td><input type="hidden" name="enroll_id" value="<?=$st['enroll_id']?>"><input type="hidden" name="sub_id[<?=$sub['id']?>]" value="<?=$sub['id']?>"><input type="number" step="0.01" name="marks[<?=$st['enroll_id']?>_<?=$sub['id']?>]" class="form-control form-control-sm" style="width:70px;" value="<?=$existing['marks_obtained']??''?>"></td>
                <?php endforeach;?>
            </tr><?php endforeach;?></tbody>
        </table>
    </div>
    <button type="submit" class="btn btn-primary btn-sm mt-2"><i class="fas fa-save me-1"></i>Save All Marks</button>
    <a href="ranking.php?exam_id=<?=$exam_id?>&class_id=<?=$class_id?>" class="btn btn-outline-primary btn-sm mt-2"><i class="fas fa-trophy me-1"></i>View Rankings</a>
    <a href="print_marksheet.php?exam_id=<?=$exam_id?>&enrollment_id=<?=$students_data[0]['enroll_id']??0?>" class="btn btn-outline-secondary btn-sm mt-2"><i class="fas fa-print me-1"></i>Print Marksheet</a>
</form>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-warning">No students found in this class for the selected exam.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
