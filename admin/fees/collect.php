<?php
$page_title = 'Collect Fee';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enrollment_id = intval($_POST['enrollment_id']);
    $fee_category_id = intval($_POST['fee_category_id']);
    $amount = floatval($_POST['amount']);
    $discount = floatval($_POST['discount'] ?? 0);
    $fine = floatval($_POST['fine'] ?? 0);
    $paid_amount = floatval($_POST['paid_amount']);
    $payment_date = escape($conn, $_POST['payment_date']);
    $payment_method = escape($conn, $_POST['payment_method']);
    $remark = escape($conn, $_POST['remark'] ?? '');

    $receipt_no = generateReceiptNo($conn, $school_id);
    query($conn, "INSERT INTO payments (enrollment_id, fee_category_id, amount, discount, fine, paid_amount, payment_date, payment_method, receipt_no, remark, collected_by) 
                  VALUES ('$enrollment_id', '$fee_category_id', '$amount', '$discount', '$fine', '$paid_amount', '$payment_date', '$payment_method', '$receipt_no', '$remark', '{$_SESSION['user_id']}')");
    setFlash('success', 'Payment recorded! Receipt: ' . $receipt_no);
    redirect('collect.php');
}

$selected_class = intval($_GET['class_id'] ?? 0);
$selected_student = intval($_GET['student_id'] ?? 0);
$students = $selected_class ? fetchAll($conn, "SELECT s.id, s.first_name, s.last_name, s.reg_no, e.id as enrollment_id, e.roll_no 
    FROM students s JOIN enrollments e ON e.student_id = s.id 
    WHERE e.class_id = '$selected_class' AND e.academic_year_id = '$cy_id' AND e.status = 'active' 
    ORDER BY s.first_name") : [];
$categories = fetchAll($conn, "SELECT * FROM fee_categories WHERE school_id = '$school_id' AND status = 1 ORDER BY name");
?>
<div class="row">
    <div class="col-md-5">
        <div class="form-card">
            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col">
                        <select name="class_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $selected_class === $c['id'] ? 'selected' : '' ?>>Class <?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col">
                        <select name="student_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Select Student</option>
                            <?php foreach ($students as $st): ?>
                            <option value="<?= $st['id'] ?>" <?= $selected_student === (int)$st['id'] ? 'selected' : '' ?>><?= htmlspecialchars($st['first_name'] . ' ' . $st['last_name']) ?> (<?= htmlspecialchars($st['reg_no']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </form>

            <?php if ($selected_student): 
                $enr = fetchSingle($conn, "SELECT e.id FROM enrollments e WHERE e.student_id = '$selected_student' AND e.academic_year_id = '$cy_id' AND e.status = 'active'");
                if ($enr):
            ?>
            <form method="POST">
                <input type="hidden" name="enrollment_id" value="<?= $enr['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Fee Category <span class="text-danger">*</span></label>
                    <select name="fee_category_id" class="form-select" required>
                        <option value="">Select</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">Amount (Rs.) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Discount</label>
                        <input type="number" step="0.01" name="discount" class="form-control" value="0">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">Fine</label>
                        <input type="number" step="0.01" name="fine" class="form-control" value="0">
                    </div>
                    <div class="col">
                        <label class="form-label">Paid Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="paid_amount" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="cash">Cash</option>
                            <option value="bank">Bank</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Remark</label>
                    <textarea name="remark" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100"><i class="fas fa-check me-2"></i>Record Payment</button>
            </form>
            <?php else: ?>
            <p class="text-muted text-center py-3">No active enrollment found for this student.</p>
            <?php endif; endif; ?>
        </div>
    </div>
    <div class="col-md-7">
        <div class="table-container">
            <div class="table-header"><h5 class="mb-0">Payment History</h5></div>
            <table class="table table-hover">
                <thead><tr><th>Receipt</th><th>Student</th><th>Category</th><th>Paid</th><th>Date</th></tr></thead>
                <tbody>
                    <?php 
                    $history = $selected_student 
                        ? fetchAll($conn, "SELECT p.*, fc.name as cat_name, s.first_name, s.last_name FROM payments p JOIN fee_categories fc ON p.fee_category_id = fc.id JOIN enrollments e ON p.enrollment_id = e.id JOIN students s ON e.student_id = s.id WHERE e.student_id = '$selected_student' ORDER BY p.created_at DESC LIMIT 10")
                        : [];
                    ?>
                    <?php if ($history): ?>
                    <?php foreach ($history as $h): ?>
                    <tr>
                        <td><small><?= htmlspecialchars($h['receipt_no']) ?></small></td>
                        <td><?= htmlspecialchars($h['first_name'] . ' ' . $h['last_name']) ?></td>
                        <td><?= htmlspecialchars($h['cat_name']) ?></td>
                        <td><strong>Rs. <?= number_format($h['paid_amount'], 2) ?></strong></td>
                        <td><small><?= formatDate($h['payment_date']) ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Select a student to view payment history.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
