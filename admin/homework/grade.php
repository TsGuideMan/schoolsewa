<?php
$page_title = 'Grade Homework';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$id = intval($_GET['id']);
$hw = fetchSingle($conn, "SELECT h.* FROM homework h WHERE h.id='$id' AND h.school_id='$school_id'");
if (!$hw) { setFlash('danger','Homework not found'); redirect('index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['marks'] as $sub_id => $marks) {
        $sub_id = intval($sub_id);
        $marks = $marks !== '' ? floatval($marks) : "NULL";
        $feedback = escape($conn, $_POST['feedback'][$sub_id] ?? '');
        $status = $marks !== "NULL" ? "'graded'" : "'submitted'";
        $marks_val = $marks !== "NULL" ? "'$marks'" : "NULL";
        $graded_at = $marks !== "NULL" ? "NOW()" : "NULL";
        $graded_by = $marks !== "NULL" ? "'" . $_SESSION['user_id'] . "'" : "NULL";
        query($conn, "UPDATE homework_submissions SET marks_obtained=$marks_val, feedback='$feedback', status=$status, graded_at=$graded_at, graded_by=$graded_by WHERE id='$sub_id'");
    }
    addAuditLog($conn, "Graded homework: {$hw['title']}", 'homework', $id);
    setFlash('success', 'Grades saved!');
    redirect('view.php?id='.$id);
}

$submissions = fetchAll($conn, "SELECT hs.*, CONCAT(st.first_name,' ',st.last_name) as student_name, st.reg_no FROM homework_submissions hs JOIN students st ON hs.student_id=st.id WHERE hs.homework_id='$id' ORDER BY st.first_name");
?>
<div class="form-card">
    <div class="d-flex justify-content-between align-items-center">
        <a href="view.php?id=<?=$id?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <form method="POST">
        <table class="table table-sm table-hover mt-2">
            <thead><tr><th>Student</th><th>Reg No</th><th>Submitted</th><th>File</th><th>Marks</th><th>Feedback</th></tr></thead>
            <tbody><?php foreach($submissions as $s): ?><tr>
                <td><?=htmlspecialchars($s['student_name'])?></td><td><small><?=htmlspecialchars($s['reg_no'])?></small></td>
                <td><small><?=date('m/d',strtotime($s['submitted_at']))?></small></td>
                <td><?php if($s['file']): ?><a href="../uploads/homework/<?=$s['file']?>" target="_blank"><i class="fas fa-file"></i></a><?php else: ?>-<?php endif; ?></td>
                <td><input type="number" step="0.1" name="marks[<?=$s['id']?>]" class="form-control form-control-sm" style="width:80px" value="<?=$s['marks_obtained']?>"></td>
                <td><input type="text" name="feedback[<?=$s['id']?>]" class="form-control form-control-sm" value="<?=htmlspecialchars($s['feedback']??'')?>"></td>
            </tr><?php endforeach; ?></tbody>
        </table>
        <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-save me-1"></i>Save All Grades</button>
    </form>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
