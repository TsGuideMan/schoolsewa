<?php
$page_title = 'Supplementary Exam';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$class_id = intval($_GET['class_id'] ?? 0);
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

$students = [];
if ($class_id) {
    $exams = fetchAll($conn, "SELECT id, name FROM exams WHERE school_id='$school_id' AND class_id='$class_id' AND status='completed' ORDER BY start_date DESC");
    $enrollments = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no, sec.name as section_name
        FROM enrollments e JOIN students s ON e.student_id=s.id LEFT JOIN sections sec ON e.section_id=sec.id
        WHERE e.class_id='$class_id' AND e.status='active' ORDER BY e.roll_no");
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    foreach ($enrollments as $en) {
        $total_pct = 0; $count = 0; $supp_subs = [];
        foreach ($exams as $ex) {
            foreach ($subjects as $sub) {
                $er = fetchSingle($conn, "SELECT marks_obtained FROM exam_results WHERE enrollment_id='{$en['enroll_id']}' AND exam_id='{$ex['id']}' AND subject_id='{$sub['id']}'");
                $m = floatval($er['marks_obtained'] ?? 0);
                $pct = $sub['full_mark']>0 ? ($m/$sub['full_mark'])*100 : 0;
                if ($pct < $sub['pass_mark'] && $m > 0) $supp_subs[$sub['name']] = $pct;
            }
        }
        // Overall average across all exams
        foreach ($exams as $ex) {
            $tob = 0; $tfm = 0;
            foreach ($subjects as $sub) {
                $er = fetchSingle($conn, "SELECT marks_obtained, subject_id FROM exam_results WHERE enrollment_id='{$en['enroll_id']}' AND exam_id='{$ex['id']}' AND subject_id='{$sub['id']}'");
                $tob += floatval($er['marks_obtained'] ?? 0);
                $tfm += floatval($sub['full_mark']);
            }
            if ($tfm > 0) { $total_pct += ($tob/$tfm)*100; $count++; }
        }
        $avg_pct = $count>0 ? round($total_pct/$count,1) : 0;
        $en['avg_pct'] = $avg_pct;
        $en['supp_subs'] = $supp_subs;
        if ($supp_subs) $students[] = $en;
    }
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
<?php if ($students): ?>
<div class="table-container">
    <div class="table-header"><h6 class="mb-0">Supplementary Exam Candidates (<?=count($students)?>)</h6></div>
    <table class="table table-sm table-hover">
        <thead><tr><th>Roll</th><th>Student</th><th>Reg No</th><th>Section</th><th>Avg %</th><th>Supplementary Required In</th></tr></thead>
        <tbody><?php foreach($students as $st):?><tr>
            <td><?=$st['roll_no']??'-'?></td><td><?=htmlspecialchars($st['name'])?></td><td><?=htmlspecialchars($st['reg_no'])?></td>
            <td><?=htmlspecialchars($st['section_name']??'-')?></td>
            <td><span class="badge bg-<?=$st['avg_pct']>=35?'success':'danger'?>"><?=$st['avg_pct']?>%</span></td>
            <td><?php foreach($st['supp_subs'] as $sn=>$sp):?><span class="badge bg-warning me-1"><?=htmlspecialchars($sn)?> (<?=round($sp)?>%)</span><?php endforeach;?></td>
        </tr><?php endforeach;?></tbody>
    </table>
</div>
<div class="text-end mt-1"><button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button></div>
<?php elseif($class_id): ?>
<div class="alert alert-success">No supplementary exam required for this class.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
