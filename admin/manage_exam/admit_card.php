<?php
$page_title = 'Admit Card';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);
$student_id = intval($_GET['student_id'] ?? 0);
$exams = fetchAll($conn, "SELECT * FROM exams WHERE school_id='$school_id' AND status IN ('pending','ongoing') ORDER BY id DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");

$students = [];
if ($exam_id && $class_id) {
    $students = fetchAll($conn, "SELECT e.id as enroll_id, s.id as student_id, CONCAT(s.first_name,' ',s.last_name) as name, s.reg_no, s.photo, e.roll_no, sec.name as section_name, c.name as class_name
        FROM enrollments e JOIN students s ON e.student_id=s.id LEFT JOIN sections sec ON e.section_id=sec.id JOIN classes c ON e.class_id=c.id
        WHERE e.class_id='$class_id' AND e.status='active' ORDER BY e.roll_no");
}
$sel_student = null;
if ($student_id) {
    $sel_student = fetchSingle($conn, "SELECT s.*, e.roll_no, c.name as class_name, sec.name as section_name, sch.name as school_name, sch.address as school_addr, sch.phone as school_phone, sch.logo as school_logo
        FROM students s JOIN enrollments e ON e.student_id=s.id AND e.status='active' LEFT JOIN sections sec ON e.section_id=sec.id JOIN classes c ON e.class_id=c.id JOIN schools sch ON s.school_id=sch.id WHERE s.id='$student_id'");
    if (!$sel_student) $student_id = 0;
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
        <div class="col-auto">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="fas fa-user-graduate text-muted"></i></span>
            <select name="student_id" class="form-select" onchange="this.form.submit()">
                <option value="">All</option>
                <?php foreach($students as $st):?>
                <option value="<?=$st['student_id']?>" <?=$student_id==$st['student_id']?'selected':''?>><?=htmlspecialchars($st['name'])?></option>
                <?php endforeach;?>
            </select>
            </div>
        </div>
    </form>
</div>
<?php if ($sel_student): ?>
<div class="text-center mb-2"><button class="btn btn-primary btn-sm" onclick="window.print()"><i class="fas fa-print me-1"></i>Print Admit Card</button></div>
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="card border-0 shadow-sm" style="border:2px solid #1a56db!important;border-radius:10px;">
            <div style="background:linear-gradient(135deg,#1a56db,#1e40af);color:#fff;padding:12px 20px;text-align:center;">
                <h5 style="font-weight:800;letter-spacing:1px;margin:0;font-size:1rem;"><?=htmlspecialchars($sel_student['school_name'])?></h5>
                <small style="font-size:.65rem;"><?=htmlspecialchars($sel_student['school_addr'])?> | <?=htmlspecialchars($sel_student['school_phone'])?></small>
            </div>
            <div style="border-bottom:1px dashed #ccc;text-align:center;padding:8px;background:#f8fafc;"><strong style="font-size:.85rem;">ADMIT CARD</strong></div>
            <div style="padding:12px 20px;display:flex;gap:12px;">
                <div style="flex-shrink:0;"><div style="width:70px;height:70px;border-radius:6px;overflow:hidden;border:1px solid #e2e8f0;">
                    <img src="<?=$sel_student['photo']?$asset_url.htmlspecialchars($sel_student['photo']):'https://ui-avatars.com/api/?name='.urlencode($sel_student['first_name'].'+'.$sel_student['last_name']).'&size=70&background=1a56db&color=fff'?>" style="width:100%;height:100%;object-fit:cover;" alt="">
                </div></div>
                <div style="flex:1;font-size:.75rem;line-height:1.9;">
                    <div><strong>Name:</strong> <?=htmlspecialchars($sel_student['first_name'].' '.$sel_student['last_name'])?></div>
                    <div><strong>Class:</strong> <?=htmlspecialchars($sel_student['class_name'])?> | <strong>Roll:</strong> <?=htmlspecialchars($sel_student['roll_no']??'-')?></div>
                    <div><strong>Reg No:</strong> <?=htmlspecialchars($sel_student['reg_no'])?> | <strong>Section:</strong> <?=htmlspecialchars($sel_student['section_name']??'-')?></div>
                </div>
            </div>
            <div style="padding:5px 20px 12px;">
                <table style="width:100%;font-size:.72rem;border-collapse:collapse;">
                    <thead><tr style="background:#1a56db;color:#fff;"><th style="padding:3px 6px;text-align:left;">Subject</th><th style="padding:3px 6px;text-align:center;">Date</th><th style="padding:3px 6px;text-align:center;">Time</th><th style="padding:3px 6px;text-align:center;">Signature</th></tr></thead>
                    <tbody><?php foreach(fetchAll($conn,"SELECT * FROM subjects WHERE class_id=(SELECT class_id FROM enrollments WHERE student_id='{$sel_student['id']}' AND status='active' LIMIT 1) AND status=1 ORDER BY name") as $sub):?><tr><td style="padding:2px 6px;"><?=htmlspecialchars($sub['name'])?></td><td style="padding:2px 6px;text-align:center;">-</td><td style="padding:2px 6px;text-align:center;">-</td><td style="padding:2px 6px;text-align:center;"></td></tr><?php endforeach;?></tbody>
                </table>
            </div>
            <div style="border-top:1px dashed #ccc;padding:8px 20px;display:flex;justify-content:space-between;align-items:center;font-size:.6rem;">
                <div><small class="text-muted">Class Teacher Signature</small></div>
                <div><small class="text-muted">Principal Signature</small></div>
            </div>
        </div>
    </div>
</div>
<style media="print">body{background:#fff!important;}.sidebar,.topbar,.form-card,.btn{display:none!important;}.main-content{margin:0!important;padding:0!important;}@page{margin:10mm;}</style>
<?php elseif($exam_id && $class_id && !$student_id && $students): ?>
<div class="alert alert-info">Select a student above to generate admit card.</div>
<?php elseif($exam_id && $class_id): ?>
<div class="alert alert-warning">No students found.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
