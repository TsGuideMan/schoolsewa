<?php
$page_title = 'Academic Years';
require_once dirname(__DIR__) . '/includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    if ($action === 'add') {
        $year_name = escape($conn, $_POST['year_name']);
        $start_date = escape($conn, $_POST['start_date']);
        $end_date = escape($conn, $_POST['end_date']);
        $is_current = isset($_POST['is_current']) ? 1 : 0;
        if ($is_current) query($conn, "UPDATE academic_years SET is_current = 0 WHERE school_id = '$school_id'");
        query($conn, "INSERT INTO academic_years (school_id, year_name, start_date, end_date, is_current) VALUES ('$school_id', '$year_name', '$start_date', '$end_date', '$is_current')");
        setFlash('success', 'Academic year added!');
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $year_name = escape($conn, $_POST['year_name']);
        $start_date = escape($conn, $_POST['start_date']);
        $end_date = escape($conn, $_POST['end_date']);
        $is_current = isset($_POST['is_current']) ? 1 : 0;
        if ($is_current) query($conn, "UPDATE academic_years SET is_current = 0 WHERE school_id = '$school_id'");
        query($conn, "UPDATE academic_years SET year_name='$year_name', start_date='$start_date', end_date='$end_date', is_current='$is_current' WHERE id='$id' AND school_id='$school_id'");
        setFlash('success', 'Academic year updated!');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM academic_years WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Academic year deleted!');
    }
    redirect('academic_years.php');
}

if (isset($_GET['set_current'])) {
    $id = intval($_GET['set_current']);
    query($conn, "UPDATE academic_years SET is_current = 0 WHERE school_id = '$school_id'");
    query($conn, "UPDATE academic_years SET is_current = 1 WHERE id = '$id' AND school_id = '$school_id'");
    setFlash('success', 'Current year updated!');
    redirect('academic_years.php');
}

$years = fetchAll($conn, "SELECT * FROM academic_years WHERE school_id = '$school_id' ORDER BY start_date DESC");
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Academic Years</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#acAddModal"><i class="fas fa-plus"></i> Add Year</button>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Year</th><th>Start Date</th><th>End Date</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($years as $y): ?>
                    <tr class="<?= $y['is_current'] ? 'table-primary' : '' ?>">
                        <td><strong><?= htmlspecialchars($y['year_name']) ?></strong></td>
                        <td><?= formatDate($y['start_date']) ?></td>
                        <td><?= formatDate($y['end_date']) ?></td>
                        <td>
                            <?php if ($y['is_current']): ?>
                                <span class="badge bg-success">Current</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Archived</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!$y['is_current']): ?>
                                <a href="?set_current=<?= $y['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Set as current year?')"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#acEditModal<?= $y['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#acDeleteModal<?= $y['id'] ?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="acAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Academic Year</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-2">
                    <label class="form-label small">Year <small class="text-muted">(e.g., 2082)</small></label>
                    <input type="number" name="year_name" class="form-control form-control-sm" min="2000" max="9999" step="1" placeholder="2082" required>
                </div>
                <div class="row mb-2">
                    <div class="col"><label class="form-label small">Start Date</label><input type="date" name="start_date" class="form-control form-control-sm" required></div>
                    <div class="col"><label class="form-label small">End Date</label><input type="date" name="end_date" class="form-control form-control-sm" required></div>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_current" class="form-check-input" id="acIsCurrent">
                    <label class="form-check-label small" for="acIsCurrent">Set as Current Year</label>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Add Year</button></div>
        </form>
    </div>
</div>

<?php foreach ($years as $y): ?>
<!-- Edit Modal -->
<div class="modal fade" id="acEditModal<?= $y['id'] ?>">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Academic Year</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $y['id'] ?>">
                <div class="mb-2">
                    <label class="form-label small">Year</label>
                    <input type="number" name="year_name" class="form-control form-control-sm" min="2000" max="9999" step="1" value="<?= htmlspecialchars($y['year_name']) ?>" required>
                </div>
                <div class="row mb-2">
                    <div class="col"><label class="form-label small">Start Date</label><input type="date" name="start_date" class="form-control form-control-sm" value="<?= $y['start_date'] ?>" required></div>
                    <div class="col"><label class="form-label small">End Date</label><input type="date" name="end_date" class="form-control form-control-sm" value="<?= $y['end_date'] ?>" required></div>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_current" class="form-check-input" id="acIsCurrent<?= $y['id'] ?>" <?= $y['is_current'] ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="acIsCurrent<?= $y['id'] ?>">Set as Current Year</label>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="acDeleteModal<?= $y['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete <strong><?= htmlspecialchars($y['year_name']) ?></strong>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $y['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
