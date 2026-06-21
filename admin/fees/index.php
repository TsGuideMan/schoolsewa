<?php
$page_title = 'Fee Management';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$categories = fetchAll($conn, "SELECT * FROM fee_categories WHERE school_id = '$school_id' AND status = 1 ORDER BY name");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level");
$structures = fetchAll($conn, "SELECT fs.*, fc.name as category_name, c.name as class_name FROM fee_structures fs JOIN fee_categories fc ON fs.fee_category_id = fc.id JOIN classes c ON fs.class_id = c.id WHERE fs.school_id = '$school_id' AND fs.academic_year_id = '$cy_id' ORDER BY c.grade_level, fc.name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_structure') {
        $class_id = intval($_POST['class_id']);
        $category_id = intval($_POST['category_id']);
        $amount = floatval($_POST['amount']);
        $frequency = escape($conn, $_POST['frequency']);
        if ($class_id && $category_id && $amount > 0) {
            query($conn, "INSERT INTO fee_structures (school_id, class_id, academic_year_id, fee_category_id, amount, frequency) VALUES ('$school_id', '$class_id', '$cy_id', '$category_id', '$amount', '$frequency')");
            setFlash('success', 'Fee structure added!');
        }
    } elseif ($action === 'delete_structure') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM fee_structures WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Fee structure removed.');
    } elseif ($action === 'add_category') {
        $cat_name = escape($conn, $_POST['cat_name']);
        $cat_desc = escape($conn, $_POST['cat_desc']);
        $is_optional = intval($_POST['is_optional']);
        query($conn, "INSERT INTO fee_categories (school_id, name, description, is_optional) VALUES ('$school_id', '$cat_name', '$cat_desc', '$is_optional')");
        setFlash('success', 'Category added!');
    } elseif ($action === 'delete_category') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM fee_categories WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Category deleted.');
    }
    redirect('index.php');
}

$payments = fetchAll($conn, "SELECT p.*, s.first_name, s.last_name, s.reg_no, fc.name as fee_name, c.name as class_name FROM payments p JOIN enrollments e ON p.enrollment_id = e.id JOIN students s ON e.student_id = s.id JOIN fee_categories fc ON p.fee_category_id = fc.id JOIN classes c ON e.class_id = c.id WHERE s.school_id = '$school_id' ORDER BY p.created_at DESC LIMIT 20");
?>
<ul class="nav nav-tabs mb-3" id="feeTabs">
    <li class="nav-item"><a class="nav-link active" href="#structures" data-bs-toggle="tab">Fee Structures</a></li>
    <li class="nav-item"><a class="nav-link" href="#payments" data-bs-toggle="tab">Recent Payments</a></li>
    <li class="nav-item"><a class="nav-link" href="#categories" data-bs-toggle="tab">Categories</a></li>
</ul>
<div class="tab-content">
    <div class="tab-pane fade show active" id="structures">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Fee Structures (<?= $cy_id ? htmlspecialchars($current_year['year_name']) : 'N/A' ?>)</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#feeStrAddModal"><i class="fas fa-plus"></i> Add Structure</button>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Class</th><th>Category</th><th>Amount</th><th>Frequency</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($structures): ?>
                    <?php foreach ($structures as $s): ?>
                    <tr>
                        <td>Class <?= htmlspecialchars($s['class_name']) ?></td>
                        <td><?= htmlspecialchars($s['category_name']) ?></td>
                        <td>Rs. <?= number_format($s['amount'], 2) ?></td>
                        <td><span class="badge bg-info"><?= ucfirst(str_replace('_', ' ', $s['frequency'])) ?></span></td>
                        <td><button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#feeStrDeleteModal<?= $s['id'] ?>"><i class="fas fa-trash"></i></button></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No fee structures set for this academic year.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane fade" id="payments">
        <div class="table-container">
            <div class="table-header"><h5 class="mb-0">Recent Payments</h5></div>
            <table class="table table-hover">
                <thead><tr><th>Receipt</th><th>Student</th><th>Class</th><th>Fee</th><th>Amount</th><th>Date</th><th>Method</th></tr></thead>
                <tbody>
                    <?php if ($payments): ?>
                    <?php foreach ($payments as $p): ?>
                    <tr>
                        <td><small><?= htmlspecialchars($p['receipt_no']) ?></small></td>
                        <td><?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?></td>
                        <td>Class <?= htmlspecialchars($p['class_name']) ?></td>
                        <td><?= htmlspecialchars($p['fee_name']) ?></td>
                        <td><strong>Rs. <?= number_format($p['paid_amount'], 2) ?></strong></td>
                        <td><small><?= formatDate($p['payment_date']) ?></small></td>
                        <td><span class="badge bg-secondary"><?= ucfirst($p['payment_method']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">No payments recorded yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane fade" id="categories">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Fee Categories</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#feeCatAddModal"><i class="fas fa-plus"></i> Add Category</button>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Description</th><th>Type</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
                        <td><?= htmlspecialchars($cat['description'] ?? '-') ?></td>
                        <td><span class="badge bg-<?= $cat['is_optional'] ? 'warning' : 'primary' ?>"><?= $cat['is_optional'] ? 'Optional' : 'Compulsory' ?></span></td>
                        <td><button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#feeCatDeleteModal<?= $cat['id'] ?>"><i class="fas fa-trash"></i></button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Structure Modal -->
<div class="modal fade" id="feeStrAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Fee Structure</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add_structure">
                <div class="mb-2">
                    <label class="form-label small">Class <span class="text-danger">*</span></label>
                    <select name="class_id" class="form-select form-select-sm" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>">Class <?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Fee Category <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select form-select-sm" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row mb-2">
                    <div class="col">
                        <label class="form-label small">Amount (Rs.) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control form-control-sm" required>
                    </div>
                    <div class="col">
                        <label class="form-label small">Frequency</label>
                        <select name="frequency" class="form-select form-select-sm">
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                            <option value="one_time">One Time</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Add Structure</button></div>
        </form>
    </div>
</div>

<?php foreach ($structures as $s): ?>
<!-- Delete Structure Modal -->
<div class="modal fade" id="feeStrDeleteModal<?= $s['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete this fee structure (<?= htmlspecialchars($s['category_name']) ?> - Rs. <?= number_format($s['amount'], 2) ?>)?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete_structure">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<!-- Add Category Modal -->
<div class="modal fade" id="feeCatAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Fee Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add_category">
                <div class="mb-2">
                    <label class="form-label small">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="cat_name" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Description</label>
                    <textarea name="cat_desc" class="form-control form-control-sm" rows="2"></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Type</label>
                    <select name="is_optional" class="form-select form-select-sm">
                        <option value="0">Compulsory</option>
                        <option value="1">Optional</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Add Category</button></div>
        </form>
    </div>
</div>

<?php foreach ($categories as $cat): ?>
<!-- Delete Category Modal -->
<div class="modal fade" id="feeCatDeleteModal<?= $cat['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete category <strong><?= htmlspecialchars($cat['name']) ?></strong>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete_category">
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
