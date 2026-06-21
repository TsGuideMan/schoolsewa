<?php
$page_title = 'New Homework';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$teachers = fetchAll($conn, "SELECT * FROM teachers WHERE school_id='$school_id' AND status=1 ORDER BY first_name");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY name");
$subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND status=1 ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = escape($conn, $_POST['title']);
    $description = escape($conn, $_POST['description']);
    $class_id = intval($_POST['class_id']);
    $section_id = intval($_POST['section_id'] ?: 0);
    $subject_id = intval($_POST['subject_id']);
    $teacher_id = intval($_POST['teacher_id']);
    $due_date = escape($conn, $_POST['due_date']);
    $max_marks = floatval($_POST['max_marks'] ?: 0);
    $section_val = $section_id ? "'$section_id'" : "NULL";
    $due_val = $due_date ? "'$due_date'" : "NULL";

    $file = '';
    if (!empty($_FILES['file']['name'])) {
        $up = uploadFile($_FILES['file'], '../uploads/homework/', ['jpg','jpeg','png','gif','pdf','doc','docx','zip']);
        if ($up['success']) $file = $up['filename'];
    }

    query($conn, "INSERT INTO homework (school_id, class_id, section_id, subject_id, teacher_id, title, description, due_date, file, max_marks) VALUES ('$school_id','$class_id',$section_val,'$subject_id','$teacher_id','$title','$description',$due_val,'$file','$max_marks')");
    addAuditLog($conn, "Created homework: $title", 'homework', mysqli_insert_id($conn));
    setFlash('success', 'Homework created!');
    redirect('index.php');
}
?>
<div class="form-card">
    <form method="POST" enctype="multipart/form-data">
        <div class="row mb-2"><div class="col-md-6"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label">Class *</label><select name="class_id" class="form-select" id="hwClass" required onchange="loadSections(this.value)"><?php foreach($classes as $c): ?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Section</label><select name="section_id" class="form-select" id="hwSection"><option value="">All Sections</option></select></div></div>
        <div class="row mb-2"><div class="col-md-4"><label class="form-label">Subject *</label><select name="subject_id" class="form-select" required><?php foreach($subjects as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['name'])?></option><?php endforeach; ?></select></div>
        <div class="col-md-4"><label class="form-label">Teacher</label><select name="teacher_id" class="form-select"><?php foreach($teachers as $t): ?><option value="<?=$t['id']?>"><?=htmlspecialchars($t['first_name'].' '.($t['last_name']??''))?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Max Marks</label><input type="number" step="0.1" name="max_marks" class="form-control"></div></div>
        <div class="mb-2"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"></textarea></div>
        <div class="mb-2"><label class="form-label">Attachment</label><input type="file" name="file" class="form-control"></div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Create</button>
        <a href="index.php" class="btn btn-secondary btn-sm">Cancel</a>
    </form>
</div>
<script>function loadSections(cid){fetch('<?=$base?>../api/get_sections.php?class_id='+cid).then(r=>r.json()).then(d=>{var s=document.getElementById('hwSection');s.innerHTML='<option value="">All Sections</option>';d.forEach(function(x){s.innerHTML+='<option value="'+x.id+'">'+x.name+'</option>'})})}</script>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
