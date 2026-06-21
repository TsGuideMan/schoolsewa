<?php
$page_title = 'Grade Sheet';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$enrollment_id = intval($_GET['enrollment_id'] ?? 0);

$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status IN ('completed','ongoing') ORDER BY id DESC");
$enrollments = [];
if ($exam_id) {
    $enrollments = fetchAll($conn, "SELECT e.id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, e.roll_no, c.name as class_name FROM enrollments e JOIN students s ON e.student_id=s.id JOIN classes c ON e.class_id=c.id WHERE e.class_id IN (SELECT class_id FROM exams WHERE id='$exam_id') AND e.status='active' ORDER BY e.roll_no");
}
$exam = $enrollment_id ? fetchSingle($conn,"SELECT * FROM exams WHERE id='$exam_id'") : null;
$enroll = null;
$subjects = []; $results = []; $total_ob = 0; $total_fm = 0;
if ($enrollment_id && $exam) {
    $enroll = fetchSingle($conn, "SELECT e.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, s.dob, s.father_name, s.mother_name, c.name as class_name, sec.name as section_name, sch.name as school_name, sch.address as school_addr
        FROM enrollments e JOIN students s ON e.student_id=s.id JOIN classes c ON e.class_id=c.id LEFT JOIN sections sec ON e.section_id=sec.id JOIN schools sch ON e.school_id=sch.id WHERE e.id='$enrollment_id'");
    $subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='{$enroll['class_id']}' AND status=1 ORDER BY name");
    foreach ($subjects as $sub) {
        $er = fetchSingle($conn, "SELECT marks_obtained, grade FROM exam_results WHERE enrollment_id='$enrollment_id' AND exam_id='$exam_id' AND subject_id='{$sub['id']}'");
        $m = floatval($er['marks_obtained'] ?? 0);
        $results[] = ['subject'=>$sub['name'], 'fm'=>$sub['full_mark'], 'obtained'=>$m, 'grade'=>$er['grade']??nepalGrade(0)['grade']];
        $total_ob += $m;
        $total_fm += floatval($sub['full_mark']);
    }
}
$pct = $total_fm>0 ? round(($total_ob/$total_fm)*100,1) : 0;
$overall = nepalGrade($pct);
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
        <?php if($enrollments):?>
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-user-graduate text-muted"></i></span>
            <select name="enrollment_id" class="form-select" required onchange="this.form.submit()">
                <option value="">Select...</option>
                <?php foreach($enrollments as $en):?>
                <option value="<?=$en['id']?>" <?=$enrollment_id==$en['id']?'selected':''?>><?=htmlspecialchars($en['name'])?> (<?=$en['reg_no']?>)</option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
        <?php endif;?>
    </form>
</div>
<?php if ($enroll): ?>
<div class="text-center mb-2"><button class="btn btn-primary btn-sm" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button></div>
<div class="row justify-content-center"><div class="col-lg-7">
<div style="border:2px solid #1a56db;padding:20px 25px;border-radius:8px;">
    <h5 style="text-align:center;font-weight:800;margin:0;"><?=htmlspecialchars($enroll['school_name'])?></h5>
    <p style="text-align:center;font-size:.7rem;margin:2px 0 10px;"><?=htmlspecialchars($enroll['school_addr'])?></p>
    <h6 style="text-align:center;background:#1a56db;color:#fff;padding:5px;border-radius:4px;font-size:.85rem;"><?=htmlspecialchars($exam['name'])?> - GRADE SHEET</h6>
    <table style="width:100%;font-size:.78rem;margin:8px 0;"><tr><td><strong>Student:</strong> <?=htmlspecialchars($enroll['student_name'])?></td><td><strong>Class:</strong> <?=htmlspecialchars($enroll['class_name'])?> <?=$enroll['section_name']?'('.$enroll['section_name'].')':''?></td></tr>
    <tr><td><strong>Reg No:</strong> <?=htmlspecialchars($enroll['reg_no'])?></td><td><strong>Roll No:</strong> <?=htmlspecialchars($enroll['roll_no']??'-')?></td></tr></table>
    <table style="width:100%;border-collapse:collapse;font-size:.75rem;">
        <thead><tr style="background:#1a56db;color:#fff;"><th style="padding:4px 8px;border:1px solid #333;">S.N.</th><th style="padding:4px 8px;border:1px solid #333;text-align:left;">Subject</th><th style="padding:4px 8px;border:1px solid #333;">Full Mark</th><th style="padding:4px 8px;border:1px solid #333;">Obtained</th><th style="padding:4px 8px;border:1px solid #333;">Grade</th></tr></thead>
        <tbody><?php $sn=1;foreach($results as $r):?><tr><td style="padding:3px 8px;border:1px solid #333;text-align:center;"><?=$sn++?></td><td style="padding:3px 8px;border:1px solid #333;"><?=htmlspecialchars($r['subject'])?></td><td style="padding:3px 8px;border:1px solid #333;text-align:center;"><?=$r['fm']?></td><td style="padding:3px 8px;border:1px solid #333;text-align:center;"><?=$r['obtained']?></td><td style="padding:3px 8px;border:1px solid #333;text-align:center;"><?=$r['grade']?></td></tr><?php endforeach;?></tbody>
        <tfoot><tr style="font-weight:700;background:#f1f5f9;"><td colspan="2" style="padding:4px 8px;border:1px solid #333;text-align:center;">Total</td><td style="padding:4px 8px;border:1px solid #333;text-align:center;"><?=$total_fm?></td><td style="padding:4px 8px;border:1px solid #333;text-align:center;"><?=$total_ob?></td><td style="padding:4px 8px;border:1px solid #333;text-align:center;"><?=$overall['grade']?></td></tr></tfoot>
    </table>
    <p style="text-align:center;font-size:.8rem;margin-top:8px;">Percentage: <strong><?=$pct?>%</strong> | Grade: <strong><?=$overall['grade']?></strong> (GP: <?=$overall['gp']?>)</p>
    <p style="text-align:center;font-size:.7rem;color:#475569;"><?=$overall['description']?></p>
    <div style="display:flex;justify-content:space-between;margin-top:15px;padding-top:10px;border-top:1px solid #ccc;">
        <div style="text-align:center;width:120px;"><hr style="margin:0 0 3px;"><small>Class Teacher</small></div>
        <div style="text-align:center;width:120px;"><hr style="margin:0 0 3px;"><small>Exam Controller</small></div>
        <div style="text-align:center;width:120px;"><hr style="margin:0 0 3px;"><small>Principal</small></div>
    </div>
</div></div></div>
<style media="print">body{background:#fff!important;}.sidebar,.topbar,.form-card,.btn{display:none!important;}.main-content{margin:0!important;padding:0!important;}@page{margin:10mm;}</style>
<?php elseif($enrollment_id): ?>
<div class="alert alert-warning">Record not found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
