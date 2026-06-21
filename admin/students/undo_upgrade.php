<?php
$page_title = 'Undo Upgrade';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['undo'])) {
    $promotion_id = intval($_POST['promotion_id']);
    $promo = fetchSingle($conn, "SELECT p.*, e.id as enroll_id FROM promotions p JOIN enrollments e ON e.student_id=p.student_id AND e.class_id=p.to_class_id AND e.status='active' WHERE p.id='$promotion_id'");
    if ($promo) {
        query($conn, "UPDATE enrollments SET class_id='{$promo['from_class_id']}', status='active' WHERE id='{$promo['enroll_id']}'");
        query($conn, "UPDATE promotions SET status='repeated' WHERE id='$promotion_id'");
        setFlash('success', 'Upgrade undone. Student moved back to previous class.');
    } else {
        setFlash('danger', 'Could not find matching enrollment.');
    }
    redirect('undo_upgrade.php');
}

$promotions = fetchAll($conn, "SELECT p.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, fc.name as from_class, tc.name as to_class, ay1.year_name as from_year, ay2.year_name as to_year
    FROM promotions p JOIN students s ON p.student_id=s.id JOIN classes fc ON p.from_class_id=fc.id JOIN classes tc ON p.to_class_id=tc.id
    LEFT JOIN academic_years ay1 ON p.from_academic_year_id=ay1.id LEFT JOIN academic_years ay2 ON p.to_academic_year_id=ay2.id
    WHERE s.school_id='$school_id' AND p.status='promoted' ORDER BY p.promoted_at DESC");
?>
<div class="form-card mb-2">
    <p class="small text-muted mb-0">Revert student promotions that were made in error. This moves the student back to their previous class.</p>
</div>
<?php if ($promotions): ?>
<div class="table-container">
    <table class="table table-sm table-hover">
        <thead><tr><th>Student</th><th>Reg No</th><th>From</th><th>To</th><th>Year</th><th>Date</th><th>Action</th></tr></thead>
        <tbody><?php foreach($promotions as $p):?><tr>
            <td><?=htmlspecialchars($p['student_name'])?></td>
            <td><?=htmlspecialchars($p['reg_no'])?></td>
            <td><?='Class '.htmlspecialchars($p['from_class'])?></td>
            <td><?='Class '.htmlspecialchars($p['to_class'])?></td>
            <td><small><?=htmlspecialchars($p['from_year']??'-')?> → <?=htmlspecialchars($p['to_year']??'-')?></small></td>
            <td><small><?=formatDate($p['promoted_at'])?></small></td>
            <td>
                <form method="POST" onsubmit="return confirm('Undo upgrade for <?=htmlspecialchars($p['student_name'])?>? They will return to Class <?=htmlspecialchars($p['from_class'])?>.');">
                    <input type="hidden" name="promotion_id" value="<?=$p['id']?>">
                    <button type="submit" name="undo" class="btn btn-sm btn-warning"><i class="fas fa-undo me-1"></i>Undo</button>
                </form>
            </td>
        </tr><?php endforeach;?></tbody>
    </table>
</div>
<?php else: ?>
<div class="alert alert-info">No promoted students available to undo.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
