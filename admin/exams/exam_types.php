<?php
$page_title = 'Exam Types';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = escape($conn, $_POST['name']);
    $description = escape($conn, $_POST['description']);
    $weightage = floatval($_POST['weightage']);
    query($conn, "INSERT INTO exam_types (school_id, name, description, weightage) VALUES ('$school_id', '$name', '$description', '$weightage')");
    setFlash('success', 'Exam type added!');
    redirect('exam_types.php');
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    query($conn, "DELETE FROM exam_types WHERE id = '$id' AND school_id = '$school_id'");
    setFlash('success', 'Exam type deleted!');
    redirect('exam_types.php');
}
$exam_types = fetchAll($conn, "SELECT * FROM exam_types WHERE school_id = '$school_id' ORDER BY weightage DESC");
?>
<div class="row">
    <div class="col-md-4">
        <div class="form-card">
            <form method="POST">
                <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" placeholder="e.g., First Terminal" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <div class="mb-3"><label class="form-label">Weightage (%)</label><input type="number" name="weightage" class="form-control" step="0.01" value="0"></div>
                <button type="submit" class="btn btn-primary w-100">Add</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="table-container">
            <div class="table-header"><h5 class="mb-0">Exam Types</h5></div>
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Description</th><th>Weightage</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($exam_types as $et): ?>
                    <tr><td><strong><?= htmlspecialchars($et['name']) ?></strong></td><td><?= htmlspecialchars($et['description'] ?? '-') ?></td><td><?= $et['weightage'] ?>%</td><td><a href="?delete=<?= $et['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
