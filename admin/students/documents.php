<?php
$page_title = 'Student Documents';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'upload') {
        $student_id = intval($_POST['student_id']);
        $doc_type = escape($conn, $_POST['doc_type']);
        $doc_name = escape($conn, $_POST['doc_name']);
        if (!empty($_FILES['file']['name'])) {
            $up = uploadFile($_FILES['file'], '../uploads/documents/', ['jpg','jpeg','png','gif','pdf','doc','docx']);
            if ($up['success']) {
                query($conn, "INSERT INTO student_documents (student_id, doc_type, doc_name, file) VALUES ('$student_id','$doc_type','$doc_name','{$up['filename']}')");
                addAuditLog($conn, "Uploaded document for student #$student_id", 'student', $student_id);
                setFlash('success', 'Document uploaded!');
            } else { setFlash('danger', $up['error']); }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $d = fetchSingle($conn, "SELECT file FROM student_documents WHERE id='$id'");
        if ($d && $d['file']) @unlink('../uploads/documents/'.$d['file']);
        query($conn, "DELETE FROM student_documents WHERE id='$id'");
        setFlash('success', 'Document deleted!');
    }
    redirect('documents.php');
}

$student_id = $_GET['student_id'] ?? '';
$docs = [];
$student = null;
if ($student_id) {
    $student = fetchSingle($conn, "SELECT s.*, c.name as class_name FROM students s LEFT JOIN enrollments e ON e.student_id=s.id AND e.status='active' LEFT JOIN classes c ON e.class_id=c.id WHERE s.id='$student_id' AND s.school_id='$school_id'");
    $docs = fetchAll($conn, "SELECT * FROM student_documents WHERE student_id='$student_id' ORDER BY uploaded_at DESC");
}
$students = fetchAll($conn, "SELECT id, first_name, last_name, reg_no FROM students WHERE school_id='$school_id' AND status=1 ORDER BY first_name");
$doc_types = ['photo','birth_certificate','transcript','character_cert','citizenship','passport','report_card','other'];
?>
<div class="table-container">
    <div class="table-header"><h5><i class="fas fa-file-alt me-2"></i>Student Documents</h5></div>
    <form method="GET" class="d-flex gap-2 mb-2">
        <select name="student_id" class="form-select form-select-sm" style="width:300px" onchange="this.form.submit()">
            <option value="">Select Student</option><?php foreach($students as $s): ?><option value="<?=$s['id']?>" <?=$student_id==$s['id']?'selected':''?>><?=htmlspecialchars($s['first_name'].' '.$s['last_name'].' ('.$s['reg_no'].')')?></option><?php endforeach; ?>
        </select>
        <?php if($student): ?><span class="badge bg-primary d-flex align-items-center"><?=htmlspecialchars($student['class_name']??'N/A')?></span><?php endif; ?>
    </form>
</div>
<?php if ($student): ?>
<div class="row mt-2 g-2">
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-header py-2 bg-white fw-semibold"><i class="fas fa-upload me-1"></i>Upload Document</div>
            <div class="card-body p-3"><form method="POST" enctype="multipart/form-data"><input type="hidden" name="action" value="upload"><input type="hidden" name="student_id" value="<?=$student_id?>">
                <div class="mb-2"><label class="form-label">Document Type</label><select name="doc_type" class="form-select form-select-sm"><?php foreach($doc_types as $t): ?><option value="<?=$t?>"><?=ucfirst(str_replace('_',' ',$t))?></option><?php endforeach; ?></select></div>
                <div class="mb-2"><label class="form-label">Name</label><input type="text" name="doc_name" class="form-control form-control-sm" placeholder="e.g. Grade 10 Transcript"></div>
                <div class="mb-2"><label class="form-label">File *</label><input type="file" name="file" class="form-control form-control-sm" required></div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-upload"></i> Upload</button>
            </form></div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm"><div class="card-header py-2 bg-white fw-semibold"><i class="fas fa-files me-1"></i>Documents (<?=count($docs)?>)</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0"><thead><tr><th>Type</th><th>Name</th><th>Uploaded</th><th>File</th><th>Actions</th></tr></thead>
                    <tbody><?php if($docs): foreach($docs as $d): ?><tr><td><span class="badge bg-secondary"><?=ucfirst(str_replace('_',' ',$d['doc_type']))?></span></td>
                        <td><small><?=htmlspecialchars($d['doc_name']?:'-')?></small></td><td><small><?=date('Y-m-d',strtotime($d['uploaded_at']))?></small></td>
                        <td><a href="../uploads/documents/<?=$d['file']?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a></td>
                        <td><form method="POST" class="d-inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$d['id']?>"><button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form></td>
                    </tr><?php endforeach; else: ?><tr><td colspan="5" class="text-center text-muted py-2">No documents.</td></tr><?php endif; ?></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info mt-2">Select a student to manage documents.</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
