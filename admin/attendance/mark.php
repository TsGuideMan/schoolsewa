<?php
$page_title = 'Attendance';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");

$class_id = intval($_GET['class_id'] ?? 0);
$section_id = intval($_GET['section_id'] ?? 0);
$att_date = escape($conn, $_GET['date'] ?? date('Y-m-d'));

$enrollments = [];
if ($class_id && $cy_id) {
    $section_filter = $section_id ? "AND e.section_id = '$section_id'" : '';
    $enrollments = fetchAll($conn, "SELECT e.id as enroll_id, s.id, s.first_name, s.last_name, e.roll_no 
        FROM enrollments e JOIN students s ON e.student_id = s.id 
        WHERE e.class_id = '$class_id' AND e.academic_year_id = '$cy_id' AND e.status = 'active' $section_filter
        ORDER BY e.roll_no ASC");
}

// Save attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_attendance'])) {
    foreach ($_POST['attendance'] as $enroll_id => $status) {
        $enroll_id = intval($enroll_id);
        $status = escape($conn, $status);
        $existing = fetchSingle($conn, "SELECT id FROM attendance WHERE enrollment_id = '$enroll_id' AND date = '$att_date'");
        if ($existing) {
            query($conn, "UPDATE attendance SET status = '$status' WHERE id = '{$existing['id']}'");
        } else {
            query($conn, "INSERT INTO attendance (enrollment_id, date, status, marked_by) VALUES ('$enroll_id', '$att_date', '$status', '{$_SESSION['user_id']}')");
        }
    }
    setFlash('success', 'Attendance saved!');
    redirect("mark.php?class_id=$class_id&section_id=$section_id&date=$att_date");
}

// Get existing attendance for the date
$existing_att = [];
if ($class_id) {
    $att_records = fetchAll($conn, "SELECT * FROM attendance WHERE date = '$att_date'");
    foreach ($att_records as $a) {
        $existing_att[$a['enrollment_id']] = $a['status'];
    }
}
?>
<div class="form-card">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Mark Attendance</h5>
        <div>
            <a href="report.php?class_id=<?= $class_id ?>&section_id=<?= $section_id ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-chart-bar me-2"></i>Report</a>
        </div>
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
                <option value="">All Sections</option>
                <?php $secs = fetchAll($conn, "SELECT * FROM sections WHERE class_id='$class_id' AND academic_year_id='$cy_id' AND status=1");
                foreach ($secs as $sec): ?>
                <option value="<?= $sec['id'] ?>" <?= $section_id == $sec['id'] ? 'selected' : '' ?>><?= htmlspecialchars($sec['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <input type="date" name="date" class="form-control" value="<?= $att_date ?>" onchange="this.form.submit()">
        </div>
        <div class="col-auto"><a href="mark.php?class_id=<?= $class_id ?>&section_id=<?= $section_id ?>&date=<?= date('Y-m-d') ?>" class="btn btn-outline-primary btn-sm">Today</a></div>
    </form>

    <?php if (count($enrollments) > 0): ?>
    <form method="POST">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="table-dark">
                    <tr><th>#</th><th>Roll</th><th>Student Name</th>
                        <th class="text-center bg-success text-white">Present</th>
                        <th class="text-center bg-danger text-white">Absent</th>
                        <th class="text-center bg-warning">Late</th>
                        <th class="text-center bg-info text-white">Leave</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enrollments as $i => $en): 
                        $current_status = $existing_att[$en['enroll_id']] ?? 'present';
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($en['roll_no'] ?? '-') ?></td>
                        <td><strong><?= htmlspecialchars($en['first_name'] . ' ' . $en['last_name']) ?></strong></td>
                        <td class="text-center"><input type="radio" name="attendance[<?= $en['enroll_id'] ?>]" value="present" <?= $current_status == 'present' ? 'checked' : '' ?> required></td>
                        <td class="text-center"><input type="radio" name="attendance[<?= $en['enroll_id'] ?>]" value="absent" <?= $current_status == 'absent' ? 'checked' : '' ?>></td>
                        <td class="text-center"><input type="radio" name="attendance[<?= $en['enroll_id'] ?>]" value="late" <?= $current_status == 'late' ? 'checked' : '' ?>></td>
                        <td class="text-center"><input type="radio" name="attendance[<?= $en['enroll_id'] ?>]" value="leave" <?= $current_status == 'leave' ? 'checked' : '' ?>></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button type="submit" name="save_attendance" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Attendance</button>
    </form>
    <?php elseif ($class_id): ?>
    <div class="alert alert-info">No active students in this class.</div>
    <?php endif; ?>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
