<?php
$page_title = 'Classes';
require_once dirname(__DIR__) . '/includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    if ($action === 'add') {
        $name = escape($conn, $_POST['name']);
        $grade_level = intval($_POST['grade_level']);
        $description = escape($conn, $_POST['description']);
        query($conn, "INSERT INTO classes (school_id, name, grade_level, description) VALUES ('$school_id', '$name', '$grade_level', '$description')");
        setFlash('success', 'Class added!');
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $name = escape($conn, $_POST['name']);
        $grade_level = intval($_POST['grade_level']);
        $description = escape($conn, $_POST['description']);
        query($conn, "UPDATE classes SET name='$name', grade_level='$grade_level', description='$description' WHERE id='$id' AND school_id='$school_id'");
        setFlash('success', 'Class updated!');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM classes WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Class deleted!');
    }
    redirect('classes.php');
}

$classes = fetchAll($conn, "SELECT c.*, 
    (SELECT COUNT(*) FROM sections WHERE class_id = c.id) as section_count,
    (SELECT COUNT(*) FROM subjects WHERE class_id = c.id) as subject_count
    FROM classes c WHERE c.school_id = '$school_id' ORDER BY c.grade_level ASC");
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Classes (ECD-12)</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#clAddModal"><i class="fas fa-plus"></i> Add Class</button>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Level</th><th>Class</th><th>Description</th><th>Sections</th><th>Subjects</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($classes as $c): 
                        $level_class = $c['grade_level'] == 0 ? 'badge-ecd' : ($c['grade_level'] <= 5 ? 'badge-primary-level' : ($c['grade_level'] <= 10 ? 'badge-secondary-level' : 'badge-higher-level'));
                        $level_name = $c['grade_level'] == 0 ? 'ECD' : ($c['grade_level'] <= 5 ? 'Primary' : ($c['grade_level'] <= 10 ? 'Secondary' : 'Higher Secondary'));
                    ?>
                    <tr>
                        <td><span class="badge <?= $level_class ?>"><?= $level_name ?></span></td>
                        <td><strong>Class <?= htmlspecialchars($c['name']) ?></strong></td>
                        <td><?= htmlspecialchars($c['description'] ?? '-') ?></td>
                        <td><?= $c['section_count'] ?></td>
                        <td><?= $c['subject_count'] ?></td>
                        <td>
                            <a href="sections.php?class_id=<?= $c['id'] ?>" class="btn btn-sm btn-info text-white" title="Sections"><i class="fas fa-columns"></i></a>
                            <a href="subjects/?class_id=<?= $c['id'] ?>" class="btn btn-sm btn-primary" title="Subjects"><i class="fas fa-book"></i></a>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#clEditModal<?= $c['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#clDeleteModal<?= $c['id'] ?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="clAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-2">
                    <label class="form-label small">Class Name <small>(ECD, 1, 2...12)</small></label>
                    <input type="text" name="name" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Grade Level <small>(0=ECD, 1=1...)</small></label>
                    <input type="number" name="grade_level" class="form-control form-control-sm" min="0" max="12" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Description</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Add Class</button></div>
        </form>
    </div>
</div>

<?php foreach ($classes as $c): ?>
<!-- Edit Modal -->
<div class="modal fade" id="clEditModal<?= $c['id'] ?>">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <div class="mb-2">
                    <label class="form-label small">Class Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($c['name']) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Grade Level</label>
                    <input type="number" name="grade_level" class="form-control form-control-sm" min="0" max="12" value="<?= $c['grade_level'] ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Description</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2"><?= htmlspecialchars($c['description']) ?></textarea>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="clDeleteModal<?= $c['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete <strong>Class <?= htmlspecialchars($c['name']) ?></strong>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
