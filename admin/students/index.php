<?php
$page_title = 'Students';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;

$section_id = isset($_GET['section']) ? intval($_GET['section']) : 0;
$class_filter = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;

$where = "s.school_id = '$school_id'";
if ($cy_id) $where .= " AND e.academic_year_id = '$cy_id'";
if ($section_id) $where .= " AND e.section_id = '$section_id'";
if ($class_filter) $where .= " AND e.class_id = '$class_filter'";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $del_id = intval($_POST['id']);
    $del_stu = fetchSingle($conn, "SELECT id FROM students WHERE id='$del_id' AND school_id='$school_id'");
    if ($del_stu) {
        query($conn, "DELETE FROM enrollments WHERE student_id='$del_id'");
        query($conn, "DELETE FROM students WHERE id='$del_id'");
        setFlash('success', 'Student deleted!');
    }
    redirect('index.php');
}

$students = fetchAll($conn, "SELECT s.*, e.roll_no, e.id as enrollment_id, e.status as enroll_status, 
    c.name as class_name, sec.name as section_name 
    FROM students s 
    LEFT JOIN enrollments e ON s.id = e.student_id 
    LEFT JOIN classes c ON e.class_id = c.id 
    LEFT JOIN sections sec ON e.section_id = sec.id 
    WHERE $where 
    ORDER BY e.roll_no ASC, s.first_name ASC LIMIT 500");

$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");
$sections = [];
if ($class_filter) {
    $sections = fetchAll($conn, "SELECT * FROM sections WHERE class_id = '$class_filter' AND academic_year_id = '$cy_id' AND status = 1");
}

$filter_params = ($class_filter ? 'class_id='.$class_filter : '') . ($section_id ? '&section='.$section_id : '');
?>
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Students <?= $current_year ? '(' . $current_year['year_name'] . ')' : '' ?></h5>
        <div>
            <a href="add.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Student</a>
            <a href="documents.php" class="btn btn-info btn-sm text-white"><i class="fas fa-file"></i> Documents</a>
            <a href="promotion.php" class="btn btn-warning btn-sm"><i class="fas fa-arrow-up"></i> Promotion</a>
            <a href="alumni.php" class="btn btn-secondary btn-sm"><i class="fas fa-graduation-cap"></i> Alumni</a>
            <a href="id_card.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-id-card"></i> ID Card</a>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-3">
            <select class="form-select form-select-sm" onchange="location='?class_id='+this.value">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $class_filter == $c['id'] ? 'selected' : '' ?>><?= 'Class ' . htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select form-select-sm" onchange="location='?section='+this.value<?= $class_filter ? '+ \'&class_id='.$class_filter.'\'' : '' ?>">
                <option value="">All Sections</option>
                <?php foreach ($sections as $sec): ?>
                <option value="<?= $sec['id'] ?>" <?= $section_id == $sec['id'] ? 'selected' : '' ?>><?= 'Section ' . htmlspecialchars($sec['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control form-control-sm" placeholder="Search students..." onkeyup="filterTable('searchInput', 'studentTable')" id="searchInput">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm" id="studentTable">
            <thead><tr><th>Roll</th><th>Reg No.</th><th>Name</th><th>Class</th><th>Section</th><th>Gender</th><th>Guardian</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['roll_no'] ?? '-') ?></td>
                    <td><small><?= htmlspecialchars($s['reg_no']) ?></small></td>
                    <td><strong><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></strong></td>
                    <td><?= $s['class_name'] ? htmlspecialchars($s['class_name']) : '-' ?></td>
                    <td><?= $s['section_name'] ? htmlspecialchars($s['section_name']) : '-' ?></td>
                    <td><?= ucfirst($s['gender']) ?></td>
                    <td><small><?= htmlspecialchars($s['guardian_name'] ?? '-') ?></small></td>
                    <td><small><?= htmlspecialchars($s['guardian_phone'] ?? $s['phone'] ?? '-') ?></small></td>
                    <td><span class="badge bg-<?= $s['enroll_status'] == 'active' ? 'success' : 'secondary' ?>"><?= $s['enroll_status'] ?? 'N/A' ?></span></td>
                    <td>
                        <a href="view.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#stuDeleteModal<?= $s['id'] ?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($students) == 0): ?>
                <tr><td colspan="10" class="text-center text-muted py-4">No students found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($students as $s): ?>
<!-- Delete Modal -->
<div class="modal fade" id="stuDeleteModal<?= $s['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete <strong><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></strong> and all enrollments?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
