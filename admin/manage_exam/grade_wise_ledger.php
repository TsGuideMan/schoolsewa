<?php
$page_title = 'Grade Wise Ledger';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$grade_filter = $_GET['grade'] ?? '';

$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status IN ('completed','ongoing') ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

$grades = ['A+','A','B+','B','C+','C','D+','NG'];
$rows = [];
if ($exam_id && $class_id) {
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $stu = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no FROM enrollments e JOIN students s ON e.student_id=s.id WHERE e.class_id='$class_id' AND e.status='active' ORDER BY e.roll_no");
    foreach ($stu as $st) {
        $total_ob = 0; $total_fm = 0; $grades_arr = [];
        foreach ($subjects as $sub) {
            $er = fetchSingle($conn, "SELECT marks_obtained FROM exam_results WHERE enrollment_id='{$st['enroll_id']}' AND exam_id='$exam_id' AND subject_id='{$sub['id']}'");
            $m = floatval($er['marks_obtained'] ?? 0);
            $total_ob += $m;
            $total_fm += floatval($sub['full_mark']);
            $grades_arr[] = nepalGrade($total_fm>0?($total_ob/$total_fm*100):0)['grade'];
        }
        $pct = $total_fm>0 ? round(($total_ob/$total_fm)*100,1) : 0;
        $overall = nepalGrade($pct);
        $st['percentage'] = $pct;
        $st['total'] = $total_ob;
        $st['overall_grade'] = $overall['grade'];
        $rows[] = $st;
    }
    usort($rows, fn($a,$b)=>$a['overall_grade']<=>$b['overall_grade']);
    if ($grade_filter) $rows = array_filter($rows, fn($r)=>$r['overall_grade']===$grade_filter);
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
        <?php if($exam_id && $class_id):?>
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-star text-muted"></i></span>
            <select name="grade" class="form-select" onchange="this.form.submit()">
                <option value="">All</option>
                <?php foreach($grades as $g):?>
                <option value="<?=$g?>" <?=$grade_filter===$g?'selected':''?>><?=$g?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <?php endif;?>
    </form>
</div>
<?php if ($rows): ?>
<div class="table-container">
    <table class="table table-sm table-hover">
        <thead><tr><th>Roll</th><th>Student</th><th>Reg No</th><th>Total</th><th>Percentage</th><th>Grade</th></tr></thead>
        <tbody><?php foreach($rows as $r):?><tr>
            <td><?=$r['roll_no']??'-'?></td><td><?=htmlspecialchars($r['name'])?></td><td><?=htmlspecialchars($r['reg_no'])?></td>
            <td><strong><?=$r['total']?></strong></td><td><?=$r['percentage']?>%</td>
            <td><span class="badge bg-<?=$r['overall_grade']==='A+'?'success':($r['overall_grade']==='NG'?'danger':'primary')?>"><?=$r['overall_grade']?></span></td>
        </tr><?php endforeach;?></tbody>
    </table>
</div>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-warning">No records found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
