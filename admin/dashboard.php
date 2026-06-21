<?php
$page_title = 'Dashboard';
require_once dirname(__DIR__) . '/includes/admin_header.php';

// Get counts scoped to school
$school_filter = "school_id = '$school_id'";
$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;

$total_students = getCount($conn, 'students', $school_filter . " AND status = 1");
$total_teachers = getCount($conn, 'teachers', $school_filter . " AND status = 1");
$active_enrollments = 0;
if ($cy_id) {
    $active_enrollments = getCount($conn, 'enrollments', "academic_year_id = '$cy_id' AND status = 'active'");
}
$recent_payments = [];
if ($cy_id) {
    $recent_payments = fetchAll($conn, "SELECT p.*, s.first_name, s.last_name, fc.name as fee_name 
        FROM payments p 
        JOIN enrollments e ON p.enrollment_id = e.id 
        JOIN students s ON e.student_id = s.id 
        JOIN fee_categories fc ON p.fee_category_id = fc.id 
        WHERE s.school_id = '$school_id' AND e.academic_year_id = '$cy_id'
        ORDER BY p.created_at DESC LIMIT 5");
}
$recent_notices = fetchAll($conn, "SELECT * FROM notices WHERE school_id = '$school_id' AND status = 1 ORDER BY created_at DESC LIMIT 3");
?>
<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-0">Welcome, <?= $_SESSION['full_name'] ?>!</h4>
        <small class="text-muted"><?= $current_year ? 'Academic Year: ' . $current_year['year_name'] : 'No active year set' ?></small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary bg-opacity-10">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="stat-label">Total Students</p>
                    <h3 class="stat-number"><?= $total_students ?></h3>
                </div>
                <div class="stat-icon bg-primary text-white"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success bg-opacity-10">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="stat-label">Active Enrollments</p>
                    <h3 class="stat-number"><?= $active_enrollments ?></h3>
                </div>
                <div class="stat-icon bg-success text-white"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning bg-opacity-10">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="stat-label">Teachers</p>
                    <h3 class="stat-number"><?= $total_teachers ?></h3>
                </div>
                <div class="stat-icon bg-warning text-white"><i class="fas fa-chalkboard-teacher"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-info bg-opacity-10">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="stat-label">Classes</p>
                    <h3 class="stat-number"><?= getCount($conn, 'classes', $school_filter . " AND status = 1") ?></h3>
                </div>
                <div class="stat-icon bg-info text-white"><i class="fas fa-layer-group"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2 text-success"></i>Recent Payments</h5>
                <a href="fees/" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <table class="table table-hover mb-0">
                <thead><tr><th>Receipt</th><th>Student</th><th>Fee Type</th><th>Paid</th><th>Date</th></tr></thead>
                <tbody>
                    <?php if (count($recent_payments) > 0): ?>
                    <?php foreach ($recent_payments as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['receipt_no']) ?></td>
                        <td><?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?></td>
                        <td><?= htmlspecialchars($p['fee_name']) ?></td>
                        <td>Rs. <?= number_format($p['paid_amount'], 2) ?></td>
                        <td><?= formatDate($p['payment_date']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No payments yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0"><i class="fas fa-bullhorn me-2 text-warning"></i>Recent Notices</h5>
                <a href="notices/" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <?php if (count($recent_notices) > 0): ?>
            <?php foreach ($recent_notices as $n): ?>
            <div class="border-bottom pb-2 mb-2">
                <strong><?= htmlspecialchars($n['title']) ?></strong>
                <small class="text-muted d-block"><?= formatDate($n['publish_date']) ?></small>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p class="text-muted text-center py-3">No notices</p>
            <?php endif; ?>
        </div>
        <div class="table-container mt-3">
            <h5 class="mb-0"><i class="fas fa-calendar-check me-2 text-primary"></i>Quick Actions</h5>
            <div class="d-grid gap-2 mt-2">
                <a href="students/add.php" class="btn btn-primary btn-sm"><i class="fas fa-user-plus me-2"></i>Add Student</a>
                <a href="attendance/mark.php" class="btn btn-success btn-sm"><i class="fas fa-check me-2"></i>Mark Attendance</a>
                <a href="fees/collect.php" class="btn btn-warning btn-sm"><i class="fas fa-money-bill me-2"></i>Collect Fee</a>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
