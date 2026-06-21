<?php
$page_title = 'Subjects';
require_once dirname(__DIR__) . '/../includes/admin_header.php';
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action']??'add';
    if($action==='add'||$action==='edit'){
        $name=escape($conn,$_POST['name']); $code=escape($conn,$_POST['code']);
        $fm=floatval($_POST['full_mark']); $pm=floatval($_POST['pass_mark']);
        $ch=floatval($_POST['credit_hour']); $opt=isset($_POST['is_optional'])?1:0;
        $scid=intval($_POST['class_id']);
        if($action==='add'){
            query($conn,"INSERT INTO subjects(school_id,class_id,name,code,full_mark,pass_mark,credit_hour,is_optional) VALUES('$school_id','$scid','$name','$code','$fm','$pm','$ch','$opt')");
            setFlash('success','Subject added!');
        } else {
            $id=intval($_POST['id']);
            query($conn,"UPDATE subjects SET class_id='$scid',name='$name',code='$code',full_mark='$fm',pass_mark='$pm',credit_hour='$ch',is_optional='$opt' WHERE id='$id' AND school_id='$school_id'");
            setFlash('success','Subject updated!');
        }
    } elseif($action==='delete'){
        $id=intval($_POST['id']);
        query($conn,"DELETE FROM subjects WHERE id='$id' AND school_id='$school_id'");
        setFlash('success','Subject deleted!');
    }
    redirect('index.php'.($class_id?"?class_id=$class_id":''));
}
$classes=fetchAll($conn,"SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");
$where="s.school_id='$school_id'"; if($class_id)$where.=" AND s.class_id='$class_id'";
$subjects=fetchAll($conn,"SELECT s.*,c.name as class_name FROM subjects s JOIN classes c ON s.class_id=c.id WHERE $where ORDER BY c.grade_level ASC,s.name ASC");
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Subjects</h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" style="width:auto" onchange="location='?class_id='+this.value">
                        <option value="">All Classes</option>
                        <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$class_id==$c['id']?'selected':''?>>Class <?=htmlspecialchars($c['name'])?></option><?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#subjAddModal"><i class="fas fa-plus"></i> Add</button>
                </div>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Class</th><th>Subject</th><th>Code</th><th>FM</th><th>PM</th><th>Type</th><th>Actions</th></tr></thead>
                <tbody><?php foreach($subjects as $sub): ?>
                    <tr>
                        <td><?='Class '.htmlspecialchars($sub['class_name'])?></td>
                        <td><strong><?=htmlspecialchars($sub['name'])?></strong></td>
                        <td><?=htmlspecialchars($sub['code']??'-')?></td>
                        <td><?=$sub['full_mark']?></td>
                        <td><?=$sub['pass_mark']?></td>
                        <td><span class="badge bg-<?=$sub['is_optional']?'warning':'primary'?>"><?=$sub['is_optional']?'Optional':'Compulsory'?></span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#subjEditModal<?=$sub['id']?>"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#subjDeleteModal<?=$sub['id']?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="subjAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Subject</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-2"><label class="form-label small">Class</label><select name="class_id" class="form-select form-select-sm" required>
                    <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$class_id==$c['id']?'selected':''?>><?='Class '.htmlspecialchars($c['name'])?></option><?php endforeach; ?>
                </select></div>
                <div class="mb-2"><label class="form-label small">Subject Name</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Code</label><input type="text" name="code" class="form-control form-control-sm"></div><div class="col"><label class="form-label small">Credit</label><input type="number" name="credit_hour" class="form-control form-control-sm" step="0.1"></div></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Full Mark</label><input type="number" name="full_mark" class="form-control form-control-sm" step="0.1" value="100"></div><div class="col"><label class="form-label small">Pass Mark</label><input type="number" name="pass_mark" class="form-control form-control-sm" step="0.1" value="40"></div></div>
                <div class="form-check"><input type="checkbox" name="is_optional" class="form-check-input" id="io"><label class="form-check-label small" for="io">Optional</label></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Add</button></div>
        </form>
    </div>
</div>

<?php foreach($subjects as $sub): ?>
<!-- Edit Modal -->
<div class="modal fade" id="subjEditModal<?=$sub['id']?>">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Subject</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?=$sub['id']?>">
                <div class="mb-2"><label class="form-label small">Class</label><select name="class_id" class="form-select form-select-sm" required>
                    <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$sub['class_id']==$c['id']?'selected':''?>><?='Class '.htmlspecialchars($c['name'])?></option><?php endforeach; ?>
                </select></div>
                <div class="mb-2"><label class="form-label small">Subject Name</label><input type="text" name="name" class="form-control form-control-sm" value="<?=htmlspecialchars($sub['name'])?>" required></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Code</label><input type="text" name="code" class="form-control form-control-sm" value="<?=htmlspecialchars($sub['code']??'')?>"></div><div class="col"><label class="form-label small">Credit</label><input type="number" name="credit_hour" class="form-control form-control-sm" step="0.1" value="<?=$sub['credit_hour']?>"></div></div>
                <div class="row mb-2"><div class="col"><label class="form-label small">Full Mark</label><input type="number" name="full_mark" class="form-control form-control-sm" step="0.1" value="<?=$sub['full_mark']?>"></div><div class="col"><label class="form-label small">Pass Mark</label><input type="number" name="pass_mark" class="form-control form-control-sm" step="0.1" value="<?=$sub['pass_mark']?>"></div></div>
                <div class="form-check"><input type="checkbox" name="is_optional" class="form-check-input" id="eo<?=$sub['id']?>" <?=$sub['is_optional']?'checked':''?>><label class="form-check-label small" for="eo<?=$sub['id']?>">Optional</label></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="subjDeleteModal<?=$sub['id']?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete subject <strong><?=htmlspecialchars($sub['name'])?></strong>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?=$sub['id']?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
