<?php
$page_title = 'View Homework';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$id = intval($_GET['id']);
$hw = fetchSingle($conn, "SELECT h.*, c.name as class_name, s.name as subject_name, t.first_name as teacher_name, t.last_name as teacher_last FROM homework h JOIN classes c ON h.class_id=c.id JOIN subjects s ON h.subject_id=s.id LEFT JOIN teachers t ON h.teacher_id=t.id WHERE h.id='$id' AND h.school_id='$school_id'");
if (!$hw) { setFlash('danger','Homework not found'); redirect('index.php'); }

$submissions = fetchAll($conn, "SELECT hs.*, CONCAT(st.first_name,' ',st.last_name) as student_name, st.reg_no FROM homework_submissions hs JOIN students st ON hs.student_id=st.id WHERE hs.homework_id='$id' ORDER BY hs.submitted_at DESC");
?>
<div class="form-card mb-2">
    <div class="d-flex justify-content-between align-items-start">
        <div><h5 class="fw-bold mb-1"><?=htmlspecialchars($hw['title'])?></h5>
            <small class="text-muted"><?=htmlspecialchars($hw['class_name'])?> | <?=htmlspecialchars($hw['subject_name'])?> | Due: <?=$hw['due_date']?bsDate($hw['due_date']):'-'?> | Max: <?=$hw['max_marks']?:'N/A'?></small></div>
        <div><a href="grade.php?id=<?=$id?>" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Grade</a> <a href="index.php" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
    </div>
    <?php if($hw['description']): ?><hr><p><?=nl2br(htmlspecialchars($hw['description']))?></p><?php endif; ?>
    <?php if($hw['file']): ?><a href="../uploads/homework/<?=$hw['file']?>" class="btn btn-sm btn-outline-primary" target="_blank"><i class="fas fa-paperclip me-1"></i>Attachment</a><?php endif; ?>
</div>
<div class="table-container">
    <h6 class="fw-bold mb-2">Submissions (<?=count($submissions)?>)</h6>
    <table class="table table-sm table-hover">
        <thead><tr><th>Student</th><th>Reg No</th><th>Submitted</th><th>File</th><th>Marks</th><th>Status</th></tr></thead>
        <tbody><?php if($submissions): foreach($submissions as $s): ?><tr>
            <td><?=htmlspecialchars($s['student_name'])?></td><td><small><?=htmlspecialchars($s['reg_no'])?></small></td>
            <td><small><?=date('M d, H:i',strtotime($s['submitted_at']))?></small></td>
            <td><?php if($s['file']): ?><a href="../uploads/homework/<?=$s['file']?>" target="_blank"><i class="fas fa-file"></i></a><?php else: ?><span class="text-muted">-</span><?php endif; ?></td>
            <td><span class="badge bg-<?=$s['marks_obtained']!==null?'success':'secondary'?>"><?=$s['marks_obtained']!==null?$s['marks_obtained'].'/'.$hw['max_marks']:'Pending'?></span></td>
            <td><span class="badge bg-<?=$s['status']==='graded'?'success':($s['status']==='late'?'warning':'info')?>"><?=ucfirst($s['status'])?></span></td>
        </tr><?php endforeach; else: ?><tr><td colspan="6" class="text-center text-muted py-3">No submissions yet.</td></tr><?php endif; ?></tbody>
    </table>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
