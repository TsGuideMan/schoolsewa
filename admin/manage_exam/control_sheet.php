<?php
$page_title = 'Control Sheet';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

$students = []; $subjects = []; $exam_info = null;
if ($exam_id && $class_id) {
    $exam_info = fetchSingle($conn, "SELECT * FROM exams WHERE id='$exam_id'");
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='$class_id' AND status=1 ORDER BY name");
    $students = fetchAll($conn, "SELECT e.id as enroll_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no, sec.name as section_name
        FROM enrollments e JOIN students s ON e.student_id=s.id LEFT JOIN sections sec ON e.section_id=sec.id
        WHERE e.class_id='$class_id' AND e.status='active' ORDER BY sec.name, e.roll_no");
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
<?php if ($exam_info && $students): ?>
<div class="text-end mb-2"><button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button></div>
<div style="border:1px solid #d1d5db;padding:15px;border-radius:8px;">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #1a56db;padding-bottom:8px;margin-bottom:10px;">
        <div><strong>Exam:</strong> <?=htmlspecialchars($exam_info['name'])?></div>
        <div><strong>Date:</strong> <?=bsDate($exam_info['start_date'])?> - <?=bsDate($exam_info['end_date'])?></div>
        <div><strong>Students:</strong> <?=count($students)?></div>
    </div>
    <table class="table table-sm table-bordered" style="font-size:.7rem;">
        <thead><tr><th>#</th><th>Roll</th><th>Student Name</th><th>Reg No</th><th>Section</th><?php foreach($subjects as $sub):?><th style="text-align:center;"><?=htmlspecialchars($sub['name'])?><br><small>FM:<?=$sub['full_mark']?></small></th><?php endforeach;?></tr></thead>
        <tbody><?php $sn=1;foreach($students as $st):?><tr>
            <td><?=$sn++?></td><td><?=$st['roll_no']??'-'?></td>
            <td><?=htmlspecialchars($st['name'])?></td><td><?=htmlspecialchars($st['reg_no'])?></td>
            <td><?=htmlspecialchars($st['section_name']??'-')?></td>
            <?php foreach($subjects as $sub):
                $m = fetchSingle($conn,"SELECT marks_obtained FROM exam_results WHERE enrollment_id='{$st['enroll_id']}' AND exam_id='$exam_id' AND subject_id='{$sub['id']}'");
            ?><td style="text-align:center;"><?=$m['marks_obtained']!==null?$m['marks_obtained']:''?></td>
            <?php endforeach;?>
        </tr><?php endforeach;?></tbody>
    </table>
    <div style="display:flex;justify-content:space-between;font-size:.7rem;margin-top:10px;padding-top:8px;border-top:1px solid #ccc;">
        <div><strong>Class Teacher:</strong> ________________</div>
        <div><strong>Exam Controller:</strong> ________________</div>
        <div><strong>Principal:</strong> ________________</div>
    </div>
</div>
<style media="print">body{background:#fff!important;}.sidebar,.topbar,.form-card,.btn{display:none!important;}.main-content{margin:0!important;padding:0!important;}@page{margin:10mm;}</style>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-warning">No students found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
