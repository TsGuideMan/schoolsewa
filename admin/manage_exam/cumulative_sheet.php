<?php
$page_title = 'Cumulative Sheet';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$class_id = intval($_GET['class_id'] ?? 0);
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

$exams_list = [];
$students = [];
$subjects = [];
if ($class_id) {
    $exams_list = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND class_id='$class_id' AND status='completed' ORDER BY start_date ASC");
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $students = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no FROM enrollments e JOIN students s ON e.student_id=s.id WHERE e.class_id='$class_id' AND e.status='active' ORDER BY e.roll_no");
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
    </form>
</div>
<?php if ($students && $exams_list && $subjects): ?>
<div class="table-container" style="overflow-x:auto;">
    <table class="table table-sm table-bordered" style="font-size:.72rem;">
        <thead><tr><th rowspan="2" style="vertical-align:middle;">Student</th><th rowspan="2" style="vertical-align:middle;">Roll</th>
        <?php foreach($exams_list as $ex):?><th colspan="2" style="text-align:center;background:#e0f2fe;"><?=htmlspecialchars($ex['name'])?></th><?php endforeach;?>
        <th rowspan="2" style="vertical-align:middle;">Total %</th></tr>
        <tr><?php foreach($exams_list as $ex):?><th style="background:#e0f2fe;">%</th><th style="background:#e0f2fe;">Grade</th><?php endforeach;?></tr>
        </thead>
        <tbody><?php foreach($students as $st):
            $grand_total = 0; $grand_count = 0;
            $exam_pcts = [];
            foreach($exams_list as $ex) {
                $total_ob = 0; $total_fm = 0;
                foreach($subjects as $sub) {
                    $er = fetchSingle($conn, "SELECT marks_obtained FROM exam_results WHERE enrollment_id='{$st['enroll_id']}' AND exam_id='{$ex['id']}' AND subject_id='{$sub['id']}'");
                    $total_ob += floatval($er['marks_obtained']??0);
                    $total_fm += floatval($sub['full_mark']);
                }
                $p = $total_fm>0 ? round(($total_ob/$total_fm)*100,1) : 0;
                $exam_pcts[] = ['pct'=>$p, 'grade'=>nepalGrade($p)['grade']];
                $grand_total += $p;
                $grand_count++;
            }
        ?><tr>
            <td><?=htmlspecialchars($st['name'])?></td><td><?=$st['roll_no']??'-'?></td>
            <?php foreach($exam_pcts as $ep):?><td><?=$ep['pct']?>%</td><td><span class="badge bg-<?=$ep['grade']==='A+'?'success':'primary'?>"><?=$ep['grade']?></span></td><?php endforeach;?>
            <td><strong><?=$grand_count>0?round($grand_total/$grand_count,1):0?>%</strong></td>
        </tr><?php endforeach;?></tbody>
    </table>
</div>
<div class="text-end mt-1"><button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button></div>
<?php elseif($class_id): ?>
<div class="alert alert-warning">No completed exams or students for this class.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
