<?php
$page_title = 'Exam Ranking & Marksheet';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status=1 ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'generate_ranking') {
    $exam_id_g = intval($_POST['exam_id']);
    $class_id_g = intval($_POST['class_id']);
    $enrollments = fetchAll($conn, "SELECT e.id as enroll_id, e.student_id FROM enrollments e WHERE e.class_id='$class_id_g' AND e.status='active'");
    foreach ($enrollments as $en) {
        $results = fetchAll($conn, "SELECT SUM(er.marks_obtained) as total, SUM(sub.full_mark) as fm FROM exam_results er JOIN subjects sub ON er.subject_id=sub.id WHERE er.enrollment_id='{$en['enroll_id']}' AND er.exam_id='$exam_id_g'");
        if ($results && $results[0]['total'] !== null) {
            $total = $results[0]['total'];
            $fm = $results[0]['fm'] ?: 1;
            $pct = round(($total / $fm) * 100, 2);
            $grade_data = nepalGrade($pct);
            $result_status = $pct >= 35 ? 'pass' : 'fail';
            $existing = fetchSingle($conn, "SELECT id FROM exam_rankings WHERE exam_id='$exam_id_g' AND enrollment_id='{$en['enroll_id']}'");
            if ($existing) {
                query($conn, "UPDATE exam_rankings SET total_marks='$total', percentage='$pct', grade='{$grade_data['grade']}', result='$result_status' WHERE id='{$existing['id']}'");
            } else {
                query($conn, "INSERT INTO exam_rankings (exam_id, enrollment_id, total_marks, percentage, grade, result) VALUES ('$exam_id_g','{$en['enroll_id']}','$total','$pct','{$grade_data['grade']}','$result_status')");
            }
        }
    }
    // Assign ranks
    $all = fetchAll($conn, "SELECT id FROM exam_rankings WHERE exam_id='$exam_id_g' ORDER BY percentage DESC");
    $rank = 1;
    foreach ($all as $r) {
        query($conn, "UPDATE exam_rankings SET rank='$rank' WHERE id='{$r['id']}'");
        $rank++;
    }
    addAuditLog($conn, "Generated ranking for exam #$exam_id_g", 'exam', $exam_id_g);
    setFlash('success', 'Ranking generated!');
    redirect('ranking.php?exam_id='.$exam_id_g.'&class_id='.$class_id_g);
}

$rankings = [];
if ($exam_id && $class_id) {
    $rankings = fetchAll($conn, "SELECT r.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, e.class_id FROM exam_rankings r JOIN enrollments e ON r.enrollment_id=e.id JOIN students s ON e.student_id=s.id WHERE r.exam_id='$exam_id' AND e.class_id='$class_id' ORDER BY r.rank ASC");
}
?>
<div class="form-card mb-2">
    <form method="POST" class="row g-2 align-items-end">
        <input type="hidden" name="action" value="generate_ranking">
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-calendar-alt text-muted"></i></span>
            <select name="exam_id" class="form-select" required>
                <option value="">Select Exam</option>
                <?php foreach($exams as $e):?>
                <option value="<?=$e['id']?>"><?=htmlspecialchars($e['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-layer-group text-muted"></i></span>
            <select name="class_id" class="form-select" required>
                <option value="">Select Class</option>
                <?php foreach($classes as $c):?>
                <option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <div class="col-auto">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-calculator me-1"></i>Generate</button>
        </div>
    </form>
</div>

<div class="form-card mb-2">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-calendar-alt text-muted"></i></span>
            <select name="exam_id" class="form-select" onchange="this.form.submit()">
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
            <select name="class_id" class="form-select" onchange="this.form.submit()">
                <option value="">Select Class</option>
                <?php foreach($classes as $c):?>
                <option value="<?=$c['id']?>" <?=$class_id==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <?php if($exam_id && $class_id):?>
        <div class="col-auto">
            <label class="form-label">&nbsp;</label>
            <a href="marksheet.php?exam_id=<?=$exam_id?>&class_id=<?=$class_id?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf"></i> Marksheet</a>
        </div>
        <?php endif;?>
    </form>
</div>

<?php if ($rankings): ?>
<div class="table-container">
    <h6 class="fw-bold mb-2"><i class="fas fa-list me-2"></i>Rankings</h6>
    <table class="table table-sm table-hover">
        <thead><tr><th>Rank</th><th>Student</th><th>Reg No</th><th>Total</th><th>Percentage</th><th>Grade</th><th>Result</th><th></th></tr></thead>
        <tbody><?php foreach($rankings as $r):?><tr class="<?=$r['rank']<=3?'table-success':''?>">
            <td><strong><?php if($r['rank']==1):?>🥇<?php elseif($r['rank']==2):?>🥈<?php elseif($r['rank']==3):?>🥉<?php endif;?> #<?=$r['rank']?></strong></td>
            <td><?=htmlspecialchars($r['student_name'])?></td><td><small><?=htmlspecialchars($r['reg_no'])?></small></td>
            <td><strong><?=$r['total_marks']?></strong></td>
            <td><?=$r['percentage']?>%</td>
            <td><span class="badge bg-<?=$r['grade']==='A+'?'success':($r['grade']==='NG'?'danger':'primary')?>"><?=$r['grade']?></span></td>
            <td><span class="badge bg-<?=$r['result']==='pass'?'success':'danger'?>"><?=ucfirst($r['result'])?></span></td>
            <td><a href="print_marksheet.php?exam_id=<?=$exam_id?>&enrollment_id=<?=$r['enrollment_id']?>" class="btn btn-sm btn-outline-info" target="_blank" title="Print Marksheet"><i class="fas fa-print"></i></a></td>
        </tr><?php endforeach;?></tbody>
    </table>
</div>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-info">No rankings yet. Click <strong>Generate</strong> above to create rankings.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
