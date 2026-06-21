<?php
$page_title = 'Student Profile';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$id = intval($_GET['id'] ?? 0);
$student = fetchSingle($conn, "SELECT * FROM students WHERE id = '$id' AND school_id = '$school_id'");
if (!$student) { setFlash('danger', 'Student not found!'); redirect('index.php'); }

$enrollments = fetchAll($conn, "SELECT e.*, c.name as class_name, sec.name as section_name, ay.year_name 
    FROM enrollments e JOIN classes c ON e.class_id = c.id LEFT JOIN sections sec ON e.section_id = sec.id 
    JOIN academic_years ay ON e.academic_year_id = ay.id WHERE e.student_id = '$id' ORDER BY ay.start_date DESC");
$current_enrollment = $enrollments[0] ?? null;
$att_stats = [];
if ($current_enrollment) {
    $eid = $current_enrollment['id'];
    $att_stats['present'] = getCount($conn, 'attendance', "enrollment_id='$eid' AND status='present'");
    $att_stats['absent'] = getCount($conn, 'attendance', "enrollment_id='$eid' AND status='absent'");
    $att_stats['late'] = getCount($conn, 'attendance', "enrollment_id='$eid' AND status='late'");
}
$latest_results = fetchAll($conn, "SELECT er.*, sub.name as subject_name FROM exam_results er JOIN subjects sub ON er.subject_id=sub.id WHERE er.enrollment_id='{$current_enrollment['id']}' ORDER BY er.id DESC LIMIT 10");
?>
<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <h4><?= htmlspecialchars($student['first_name'].' '.$student['last_name']) ?></h4>
                <p class="text-muted">Reg: <?= htmlspecialchars($student['reg_no']) ?> | <?= ucfirst($student['gender']) ?></p>
                <span class="badge bg-<?= $current_enrollment['status']=='active'?'success':'secondary'?> fs-6"><?= ucfirst($current_enrollment['status']) ?></span>
                <p class="mt-2">Class <?= htmlspecialchars($current_enrollment['class_name']) ?> | Roll: <?= htmlspecialchars($current_enrollment['roll_no']??'-') ?></p>
                <a href="id_card.php?id=<?=$id?>" class="btn btn-outline-primary btn-sm mt-2"><i class="fas fa-id-card me-1"></i>ID Card</a>
            </div>
        </div>
        <?php if(!empty($att_stats)): ?>
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-bold">Attendance</div>
            <div class="card-body d-flex justify-content-around text-center">
                <div><span class="badge bg-success fs-6"><?=$att_stats['present']?></span><br><small>P</small></div>
                <div><span class="badge bg-danger fs-6"><?=$att_stats['absent']?></span><br><small>A</small></div>
                <div><span class="badge bg-warning fs-6"><?=$att_stats['late']?></span><br><small>L</small></div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Personal Details</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-2"><strong>DOB:</strong> <?=formatDate($student['dob'])?></div>
                    <div class="col-6 mb-2"><strong>Religion:</strong> <?=htmlspecialchars($student['religion']??'-')?></div>
                    <div class="col-6 mb-2"><strong>Guardian:</strong> <?=htmlspecialchars($student['guardian_name']??'-')?> (<?=htmlspecialchars($student['guardian_relation']??'-')?>)</div>
                    <div class="col-6 mb-2"><strong>Guardian Phone:</strong> <?=htmlspecialchars($student['guardian_phone']??'-')?></div>
                    <div class="col-12 mb-2"><strong>Address:</strong> <?=htmlspecialchars($student['address']??'-')?></div>
                </div>
            </div>
        </div>
        <?php if(!empty($latest_results)): ?>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Latest Marks</div>
            <div class="card-body p-0">
                <table class="table mb-0"><thead><tr><th>Subject</th><th>Marks</th><th>Grade</th></tr></thead><tbody>
                    <?php foreach($latest_results as $r): ?>
                    <tr><td><?=htmlspecialchars($r['subject_name'])?></td><td><?=$r['marks_obtained']?></td><td><span class="badge bg-<?=$r['grade']=='NG'?'danger':'success'?>"><?=$r['grade']?></span></td></tr>
                    <?php endforeach; ?>
                </tbody></table>
            </div>
        </div>
        <?php endif; ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Academic History</div>
            <div class="card-body p-0">
                <table class="table mb-0"><thead><tr><th>Year</th><th>Class</th><th>Roll</th><th>Status</th></tr></thead><tbody>
                    <?php foreach($enrollments as $e): ?>
                    <tr><td><?=htmlspecialchars($e['year_name'])?></td><td>Class <?=htmlspecialchars($e['class_name'])?></td><td><?=htmlspecialchars($e['roll_no']??'-')?></td><td><span class="badge bg-<?=$e['status']=='active'?'success':'secondary'?>"><?=$e['status']?></span></td></tr>
                    <?php endforeach; ?>
                </tbody></table>
            </div>
        </div>
    </div>
</div>
<div class="mt-3"><a href="edit.php?id=<?=$id?>" class="btn btn-warning">Edit</a><a href="index.php" class="btn btn-secondary ms-2">Back</a></div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
