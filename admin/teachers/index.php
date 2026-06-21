<?php
$page_title = 'Teachers';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $fn=escape($conn,$_POST['first_name']); $ln=escape($conn,$_POST['last_name']);
        $gen=escape($conn,$_POST['gender']); $qual=escape($conn,$_POST['qualification']);
        $spec=escape($conn,$_POST['specialization']); $ph=escape($conn,$_POST['phone']);
        $em=escape($conn,$_POST['email']); $addr=escape($conn,$_POST['address']);
        $jd=escape($conn,$_POST['join_date']); $sal=floatval($_POST['salary']);
        query($conn,"INSERT INTO teachers(school_id,first_name,last_name,gender,qualification,specialization,phone,email,address,join_date,salary) VALUES('$school_id','$fn','$ln','$gen','$qual','$spec','$ph','$em','$addr','$jd','$sal')");
        setFlash('success','Teacher added!');
    } elseif ($action === 'edit') {
        $id=intval($_POST['id']);
        $fn=escape($conn,$_POST['first_name']); $ln=escape($conn,$_POST['last_name']);
        $gen=escape($conn,$_POST['gender']); $qual=escape($conn,$_POST['qualification']);
        $spec=escape($conn,$_POST['specialization']); $ph=escape($conn,$_POST['phone']);
        $em=escape($conn,$_POST['email']); $addr=escape($conn,$_POST['address']);
        $jd=escape($conn,$_POST['join_date']); $sal=floatval($_POST['salary']);
        query($conn,"UPDATE teachers SET first_name='$fn',last_name='$ln',gender='$gen',qualification='$qual',specialization='$spec',phone='$ph',email='$em',address='$addr',join_date='$jd',salary='$sal' WHERE id='$id' AND school_id='$school_id'");
        setFlash('success','Teacher updated!');
    } elseif ($action === 'delete') {
        $id=intval($_POST['id']);
        query($conn,"DELETE FROM teachers WHERE id='$id' AND school_id='$school_id'");
        setFlash('success','Teacher deleted!');
    }
    redirect('index.php');
}
$teachers=fetchAll($conn,"SELECT * FROM teachers WHERE school_id='$school_id' ORDER BY first_name");
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Teachers (<?=count($teachers)?>)</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tchAddModal"><i class="fas fa-plus"></i> Add Teacher</button>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Gender</th><th>Qualification</th><th>Specialization</th><th>Phone</th><th>Salary</th><th>Actions</th></tr></thead>
                <tbody><?php foreach($teachers as $t): ?>
                    <tr>
                        <td><strong><?=htmlspecialchars($t['first_name'].' '.$t['last_name'])?></strong></td>
                        <td><?=ucfirst($t['gender'])?></td>
                        <td><?=htmlspecialchars($t['qualification']??'-')?></td>
                        <td><?=htmlspecialchars($t['specialization']??'-')?></td>
                        <td><?=htmlspecialchars($t['phone']??'-')?></td>
                        <td>Rs.<?=number_format($t['salary'],2)?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#tchEditModal<?=$t['id']?>"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#tchDeleteModal<?=$t['id']?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="tchAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Teacher</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="row mb-2"><div class="col"><label class="form-label small">First Name</label><input type="text" name="first_name" class="form-control form-control-sm" required></div><div class="col"><label class="form-label small">Last Name</label><input type="text" name="last_name" class="form-control form-control-sm" required></div></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Gender</label><select name="gender" class="form-select form-select-sm"><option value="male">Male</option><option value="female">Female</option></select></div><div class="col"><label class="form-label small">Qualification</label><input type="text" name="qualification" class="form-control form-control-sm"></div></div>
                <div class="mb-2"><label class="form-label small">Specialization</label><input type="text" name="specialization" class="form-control form-control-sm"></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm"></div><div class="col"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm"></div></div>
                <div class="mb-2"><label class="form-label small">Address</label><input type="text" name="address" class="form-control form-control-sm"></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Join Date</label><input type="date" name="join_date" class="form-control form-control-sm" value="<?=date('Y-m-d')?>"></div><div class="col"><label class="form-label small">Salary (Rs.)</label><input type="number" name="salary" class="form-control form-control-sm" step="0.01"></div></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Add Teacher</button></div>
        </form>
    </div>
</div>

<?php foreach($teachers as $t): ?>
<!-- Edit Modal -->
<div class="modal fade" id="tchEditModal<?=$t['id']?>">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Teacher</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?=$t['id']?>">
                <div class="row mb-2"><div class="col"><label class="form-label small">First Name</label><input type="text" name="first_name" class="form-control form-control-sm" value="<?=htmlspecialchars($t['first_name'])?>" required></div><div class="col"><label class="form-label small">Last Name</label><input type="text" name="last_name" class="form-control form-control-sm" value="<?=htmlspecialchars($t['last_name'])?>" required></div></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Gender</label><select name="gender" class="form-select form-select-sm"><option value="male" <?=$t['gender']=='male'?'selected':''?>>Male</option><option value="female" <?=$t['gender']=='female'?'selected':''?>>Female</option></select></div><div class="col"><label class="form-label small">Qualification</label><input type="text" name="qualification" class="form-control form-control-sm" value="<?=htmlspecialchars($t['qualification']??'')?>"></div></div>
                <div class="mb-2"><label class="form-label small">Specialization</label><input type="text" name="specialization" class="form-control form-control-sm" value="<?=htmlspecialchars($t['specialization']??'')?>"></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="<?=htmlspecialchars($t['phone']??'')?>"></div><div class="col"><label class="form-label small">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?=htmlspecialchars($t['email']??'')?>"></div></div>
                <div class="mb-2"><label class="form-label small">Address</label><input type="text" name="address" class="form-control form-control-sm" value="<?=htmlspecialchars($t['address']??'')?>"></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Join Date</label><input type="date" name="join_date" class="form-control form-control-sm" value="<?=$t['join_date']?>"></div><div class="col"><label class="form-label small">Salary (Rs.)</label><input type="number" name="salary" class="form-control form-control-sm" step="0.01" value="<?=$t['salary']?>"></div></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update Teacher</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="tchDeleteModal<?=$t['id']?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete teacher <strong><?=htmlspecialchars($t['first_name'].' '.$t['last_name'])?></strong>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?=$t['id']?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
