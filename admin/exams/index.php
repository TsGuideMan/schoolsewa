<?php
$page_title = 'Exams';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = escape($conn, $_POST['name']);
    $exam_type_id = intval($_POST['exam_type_id']);
    $class_id = intval($_POST['class_id']);
    $start_date = escape($conn, $_POST['start_date']);
    $end_date = escape($conn, $_POST['end_date']);
    query($conn, "INSERT INTO exams (school_id, class_id, academic_year_id, exam_type_id, name, start_date, end_date) 
                  VALUES ('$school_id', '$class_id', '$cy_id', '$exam_type_id', '$name', '$start_date', '$end_date')");
    setFlash('success', 'Exam created!');
    redirect('index.php');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    query($conn, "DELETE FROM exams WHERE id = '$id' AND school_id = '$school_id'");
    setFlash('success', 'Exam deleted!');
    redirect('index.php');
}

$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");
$exam_types = fetchAll($conn, "SELECT * FROM exam_types WHERE school_id = '$school_id' AND status = 1");
$exams = fetchAll($conn, "SELECT e.*, c.name as class_name, et.name as exam_type_name 
    FROM exams e JOIN classes c ON e.class_id = c.id JOIN exam_types et ON e.exam_type_id = et.id 
    WHERE e.school_id = '$school_id' AND e.academic_year_id = '$cy_id' ORDER BY e.start_date DESC");
?>
<div class="row">
    <div class="col-md-4">
        <div class="form-card">
            <form method="POST">
                <div class="mb-3"><label class="form-label">Class</label><select name="class_id" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($classes as $c): ?><option value="<?= $c['id'] ?>"><?= 'Class ' . htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="mb-3"><label class="form-label">Exam Type</label><select name="exam_type_id" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($exam_types as $et): ?><option value="<?= $et['id'] ?>"><?= htmlspecialchars($et['name']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required placeholder="e.g., 2081 First Terminal"></div>
                <div class="row"><div class="col"><label class="form-label">Start</label><input type="date" name="start_date" class="form-control"></div>
                <div class="col"><label class="form-label">End</label><input type="date" name="end_date" class="form-control"></div></div>
                <button type="submit" class="btn btn-primary w-100 mt-3">Create</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Exams <?= $current_year ? '(' . $current_year['year_name'] . ')' : '' ?></h5>
                <a href="exam_types.php" class="btn btn-sm btn-outline-primary">Exam Types</a>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Class</th><th>Type</th><th>Dates</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($exams as $ex): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($ex['name']) ?></strong></td>
                        <td><?= 'Class ' . htmlspecialchars($ex['class_name']) ?></td>
                        <td><?= htmlspecialchars($ex['exam_type_name']) ?></td>
                        <td><small><?= formatDate($ex['start_date']) ?> - <?= formatDate($ex['end_date']) ?></small></td>
                        <td>
                            <a href="marks_entry.php?exam_id=<?= $ex['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-pen"></i> Marks</a>
                            <a href="results.php?exam_id=<?= $ex['id'] ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-chart-bar"></i> Results</a>
                            <a href="?delete=<?= $ex['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
