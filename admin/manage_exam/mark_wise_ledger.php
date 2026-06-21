<?php
$page_title = 'Mark Wise Ledger';
require_once dirname(__DIR__) . '/../includes/admin_header.php';
$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$subject_id = intval($_GET['subject_id'] ?? 0);
$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status IN ('completed','ongoing') ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");
$subjects = []; $rows = [];
if ($exam_id && $class_id) {
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    if ($subject_id) {
        $rows = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no, sec.name as section, er.marks_obtained, er.grade
            FROM enrollments e JOIN students s ON e.student_id=s.id LEFT JOIN sections sec ON e.section_id=sec.id
            LEFT JOIN exam_results er ON er.enrollment_id=e.id AND er.exam_id='$exam_id' AND er.subject_id='$subject_id'
            WHERE e.class_id='$class_id' AND e.status='active' ORDER BY e.roll_no");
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
        <?php if($subjects):?>
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-book text-muted"></i></span>
            <select name="subject_id" class="form-select" required onchange="this.form.submit()">
                <option value="">Select...</option>
                <?php foreach($subjects as $sub):?>
                <option value="<?=$sub['id']?>" <?=$subject_id==$sub['id']?'selected':''?>><?=htmlspecialchars($sub['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <?php endif;?>
    </form>
</div>
<?php if ($rows): $sub_info = fetchSingle($conn,"SELECT * FROM subjects WHERE id='$subject_id'");?>
<div class="table-container">
    <div class="table-header"><h6 class="mb-0"><?=htmlspecialchars($sub_info['name'])?> (FM: <?=$sub_info['full_mark']?>, PM: <?=$sub_info['pass_mark']?>)</h6></div>
    <table class="table table-sm table-hover">
        <thead><tr><th>Roll</th><th>Student</th><th>Reg No</th><th>Section</th><th>Marks</th><th>Grade</th><th>Status</th></tr></thead>
        <tbody><?php foreach($rows as $r): $pct = $sub_info['full_mark']>0?($r['marks_obtained']/$sub_info['full_mark']*100):0;?>
            <tr><td><?=$r['roll_no']??'-'?></td><td><?=htmlspecialchars($r['name'])?></td><td><?=htmlspecialchars($r['reg_no'])?></td><td><?=htmlspecialchars($r['section']??'-')?></td>
            <td><strong><?=$r['marks_obtained']!==null?$r['marks_obtained']:'-'?></strong> / <?=$sub_info['full_mark']?></td>
            <td><?=$r['grade']?'<span class="badge bg-primary">'.$r['grade'].'</span>':'-'?></td>
            <td><?=$r['marks_obtained']!==null?($pct>=$sub_info['pass_mark']?'<span class="badge bg-success">Pass</span>':'<span class="badge bg-danger">Fail</span>'):'<span class="badge bg-secondary">N/A</span>'?></td>
        </tr><?php endforeach;?></tbody>
    </table>
</div>
<div class="text-end mt-1"><button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button></div>
<?php elseif($subject_id): ?>
<div class="alert alert-warning">No records found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
