<?php
$page_title = 'Sections';
require_once dirname(__DIR__) . '/includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    if ($action === 'add') {
        $section_class_id = intval($_POST['class_id']);
        $name = escape($conn, $_POST['name']);
        $teacher_id = intval($_POST['teacher_id'] ?? 0);
        query($conn, "INSERT INTO sections (school_id, class_id, academic_year_id, name, teacher_id) VALUES ('$school_id', '$section_class_id', '$cy_id', '$name', " . ($teacher_id ? "'$teacher_id'" : "NULL") . ")");
        setFlash('success', 'Section added!');
    } elseif ($action === 'edit') {
        $sec_id = intval($_POST['id']);
        $section_class_id = intval($_POST['class_id']);
        $name = escape($conn, $_POST['name']);
        $teacher_id = intval($_POST['teacher_id'] ?? 0);
        query($conn, "UPDATE sections SET class_id='$section_class_id', name='$name', teacher_id=" . ($teacher_id ? "'$teacher_id'" : "NULL") . " WHERE id='$sec_id' AND school_id='$school_id'");
        setFlash('success', 'Section updated!');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM sections WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Section deleted!');
    }
    redirect('sections.php' . ($class_id ? "?class_id=$class_id" : ''));
}

$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");
$teachers = fetchAll($conn, "SELECT * FROM teachers WHERE school_id = '$school_id' AND status = 1");

$where = "s.school_id = '$school_id' AND s.academic_year_id = '$cy_id'";
if ($class_id) $where .= " AND s.class_id = '$class_id'";
$sections = fetchAll($conn, "SELECT s.*, c.name as class_name, t.first_name as t_fname, t.last_name as t_lname FROM sections s JOIN classes c ON s.class_id = c.id LEFT JOIN teachers t ON s.teacher_id = t.id WHERE $where ORDER BY c.grade_level ASC, s.name ASC");
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Sections <?= $current_year ? '(' . $current_year['year_name'] . ')' : '' ?></h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" onchange="location=this.value" style="width:auto;">
                        <option value="sections.php">All Classes</option>
                        <?php foreach ($classes as $c): ?>
                        <option value="?class_id=<?= $c['id'] ?>" <?= $class_id == $c['id'] ? 'selected' : '' ?>>Class <?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#secAddModal">+ Add Section</button>
                </div>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Class</th><th>Section</th><th>Class Teacher</th><th>Students</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($sections as $s): 
                        $stu_count = getCount($conn, 'enrollments', "section_id = '{$s['id']}' AND academic_year_id = '$cy_id' AND status = 'active'");
                    ?>
                    <tr>
                        <td><?= 'Class ' . htmlspecialchars($s['class_name']) ?></td>
                        <td><strong>Section <?= htmlspecialchars($s['name']) ?></strong></td>
                        <td><?= $s['t_fname'] ? htmlspecialchars($s['t_fname'] . ' ' . $s['t_lname']) : '<span class="text-muted">Not assigned</span>' ?></td>
                        <td><?= $stu_count ?></td>
                        <td>
                            <a href="students/?section=<?= $s['id'] ?>" class="btn btn-sm btn-info text-white" title="Students"><i class="fas fa-users"></i></a>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#secEditModal<?= $s['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#secDeleteModal<?= $s['id'] ?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sections) && $cy_id): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No sections found.</td></tr>
                    <?php elseif (!$cy_id): ?>
                    <tr><td colspan="5" class="text-center text-warning py-3">Please set a current academic year first.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="secAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Section</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <?php if (!$cy_id): ?>
                <div class="alert alert-warning small mb-0">Please set a current academic year first.</div>
                <?php else: ?>
                <div class="mb-2">
                    <label class="form-label small">Class</label>
                    <select name="class_id" class="form-select form-select-sm" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $class_id == $c['id'] ? 'selected' : '' ?>>Class <?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Section Name <small>(A, B, C...)</small></label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g., A" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Class Teacher</label>
                    <select name="teacher_id" class="form-select form-select-sm">
                        <option value="0">None</option>
                        <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <?php if ($cy_id): ?><button type="submit" class="btn btn-primary btn-sm">Add Section</button><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php foreach ($sections as $s): ?>
<!-- Edit Modal -->
<div class="modal fade" id="secEditModal<?= $s['id'] ?>">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Section</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <div class="mb-2">
                    <label class="form-label small">Class</label>
                    <select name="class_id" class="form-select form-select-sm" required>
                        <option value="">Select</option>
                        <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $s['class_id'] == $c['id'] ? 'selected' : '' ?>>Class <?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Section Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($s['name']) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Class Teacher</label>
                    <select name="teacher_id" class="form-select form-select-sm">
                        <option value="0">None</option>
                        <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $s['teacher_id'] == $t['id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="secDeleteModal<?= $s['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete section <strong><?= htmlspecialchars($s['name']) ?></strong> of Class <?= htmlspecialchars($s['class_name']) ?>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
