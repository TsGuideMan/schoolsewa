<?php
$page_title = 'Alumni Management';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update') {
        $id = intval($_POST['id']);
        $occupation = escape($conn, $_POST['current_occupation']);
        $institution = escape($conn, $_POST['current_institution']);
        $phone = escape($conn, $_POST['phone']);
        $email = escape($conn, $_POST['email']);
        $address = escape($conn, $_POST['address']);
        $social = escape($conn, $_POST['social_link']);
        query($conn, "UPDATE alumni SET current_occupation='$occupation', current_institution='$institution', phone='$phone', email='$email', address='$address', social_link='$social' WHERE id='$id'");
        setFlash('success','Alumni updated!');
    } elseif ($action === 'delete') {
        query($conn, "DELETE FROM alumni WHERE id='".intval($_POST['id'])."'");
        setFlash('success','Alumni deleted!');
    }
    redirect('alumni.php');
}

$alumni = fetchAll($conn, "SELECT a.*, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, c.name as last_class FROM alumni a JOIN students s ON a.student_id=s.id LEFT JOIN promotions p ON p.student_id=s.id AND p.status='graduated' LEFT JOIN classes c ON p.to_class_id=c.id WHERE a.school_id='$school_id' ORDER BY a.graduation_year DESC, s.first_name");
?>
<div class="table-container">
    <div class="table-header"><h5><i class="fas fa-graduation-cap me-2"></i>Alumni (<?=count($alumni)?>)</h5></div>
    <table class="table table-sm table-hover">
        <thead><tr><th>Student</th><th>Reg No</th><th>Last Class</th><th>Grad Year</th><th>Occupation</th><th>Contact</th><th>Actions</th></tr></thead>
        <tbody><?php if($alumni): foreach($alumni as $a):?><tr>
            <td><strong><?=htmlspecialchars($a['student_name'])?></strong></td>
            <td><small><?=htmlspecialchars($a['reg_no'])?></small></td>
            <td><?=htmlspecialchars($a['last_class']??'-')?></td>
            <td><small><?=htmlspecialchars($a['graduation_year']??'-')?></small></td>
            <td><small><?=htmlspecialchars($a['current_occupation']?:'-')?></small></td>
            <td><small><?=htmlspecialchars($a['phone']?:$a['email']?:'-')?></small></td>
            <td><button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editAlumni<?=$a['id']?>"><i class="fas fa-edit"></i></button>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$a['id']?>"><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></td>
        </tr><?php endforeach; else:?><tr><td colspan="7" class="text-center text-muted py-3">No alumni records. Promote students with "Graduated" status to add them here.</td></tr><?php endif;?></tbody>
    </table>
</div>
<?php foreach($alumni as $a):?>
<div class="modal fade" id="editAlumni<?=$a['id']?>"><div class="modal-dialog modal-sm"><form method="POST" class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Edit Alumni</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=$a['id']?>">
        <div class="mb-2"><label class="form-label small">Occupation</label><input type="text" name="current_occupation" class="form-control form-control-sm" value="<?=htmlspecialchars($a['current_occupation']??'')?>"></div>
        <div class="mb-2"><label class="form-label small">Institution</label><input type="text" name="current_institution" class="form-control form-control-sm" value="<?=htmlspecialchars($a['current_institution']??'')?>"></div>
        <div class="row mb-2"><div class="col"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="<?=htmlspecialchars($a['phone']??'')?>"></div><div class="col"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?=htmlspecialchars($a['email']??'')?>"></div></div>
        <div class="mb-2"><label class="form-label small">Address</label><input type="text" name="address" class="form-control form-control-sm" value="<?=htmlspecialchars($a['address']??'')?>"></div>
        <div class="mb-2"><label class="form-label small">Social Link</label><input type="url" name="social_link" class="form-control form-control-sm" value="<?=htmlspecialchars($a['social_link']??'')?>"></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
</form></div></div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
