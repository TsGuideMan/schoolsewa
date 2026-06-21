<?php
$page_title = 'Attendance Report';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");

$class_id = intval($_GET['class_id'] ?? 0);
$section_id = intval($_GET['section_id'] ?? 0);
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$start_date = "$year-$month-01";
$end_date = date('Y-m-t', strtotime($start_date));

$students_att = [];
if ($class_id && $cy_id) {
    $enrollments = fetchAll($conn, "SELECT e.id as enroll_id, s.id, s.first_name, s.last_name, e.roll_no 
        FROM enrollments e JOIN students s ON e.student_id = s.id 
        WHERE e.class_id = '$class_id' AND e.academic_year_id = '$cy_id' AND e.status = 'active' 
        ORDER BY e.roll_no ASC");
    
    foreach ($enrollments as $en) {
        $present = getCount($conn, 'attendance', "enrollment_id = '{$en['enroll_id']}' AND date BETWEEN '$start_date' AND '$end_date' AND status = 'present'");
        $absent = getCount($conn, 'attendance', "enrollment_id = '{$en['enroll_id']}' AND date BETWEEN '$start_date' AND '$end_date' AND status = 'absent'");
        $late = getCount($conn, 'attendance', "enrollment_id = '{$en['enroll_id']}' AND date BETWEEN '$start_date' AND '$end_date' AND status = 'late'");
        $leave = getCount($conn, 'attendance', "enrollment_id = '{$en['enroll_id']}' AND date BETWEEN '$start_date' AND '$end_date' AND status = 'leave'");
        $total = $present + $absent + $late + $leave;
        $students_att[] = [
            'roll' => $en['roll_no'],
            'name' => $en['first_name'] . ' ' . $en['last_name'],
            'present' => $present, 'absent' => $absent, 'late' => $late, 'leave' => $leave, 'total' => $total
        ];
    }
}
?>
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Attendance Report</h5>
        <button class="btn btn-sm btn-success" onclick="window.print()"><i class="fas fa-print me-2"></i>Print</button>
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <select name="class_id" class="form-select" onchange="this.form.submit()">
                <option value="">Select Class</option>
                <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $class_id == $c['id'] ? 'selected' : '' ?>><?= 'Class ' . htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <select name="section_id" class="form-select">
                <option value="">All</option>
                <?php $secs = fetchAll($conn, "SELECT * FROM sections WHERE class_id='$class_id' AND academic_year_id='$cy_id'");
                foreach ($secs as $sec): ?>
                <option value="<?= $sec['id'] ?>" <?= $section_id == $sec['id'] ? 'selected' : '' ?>><?= htmlspecialchars($sec['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <select name="month" class="form-select" onchange="this.form.submit()">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>" <?= $month == $m ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-auto">
            <select name="year" class="form-select" onchange="this.form.submit()">
                <?php for ($y = date('Y') - 2; $y <= date('Y') + 1; $y++): ?>
                <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </form>
    <?php if (count($students_att) > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead><tr><th>Roll</th><th>Name</th><th>Present</th><th>Absent</th><th>Late</th><th>Leave</th><th>Total</th><th>%</th></tr></thead>
            <tbody>
                <?php foreach ($students_att as $sa): 
                    $pct = $sa['total'] > 0 ? round(($sa['present'] / $sa['total']) * 100, 1) : 0;
                ?>
                <tr>
                    <td><?= htmlspecialchars($sa['roll'] ?? '-') ?></td>
                    <td><strong><?= htmlspecialchars($sa['name']) ?></strong></td>
                    <td><span class="badge bg-success"><?= $sa['present'] ?></span></td>
                    <td><span class="badge bg-danger"><?= $sa['absent'] ?></span></td>
                    <td><span class="badge bg-warning"><?= $sa['late'] ?></span></td>
                    <td><span class="badge bg-info"><?= $sa['leave'] ?></span></td>
                    <td><?= $sa['total'] ?></td>
                    <td>
                        <div class="progress" style="height:20px;">
                            <div class="progress-bar bg-<?= $pct >= 75 ? 'success' : ($pct >= 50 ? 'warning' : 'danger') ?>" style="width:<?= $pct ?>%;"><?= $pct ?>%</div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php elseif ($class_id): ?>
    <div class="alert alert-info">No attendance data for this period.</div>
    <?php endif; ?>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
