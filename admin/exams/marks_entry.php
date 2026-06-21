<?php
$page_title = 'Marks Entry';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$exam = fetchSingle($conn, "SELECT e.*, c.name as class_name, et.name as exam_type_name FROM exams e JOIN classes c ON e.class_id = c.id JOIN exam_types et ON e.exam_type_id = et.id WHERE e.id = '$exam_id' AND e.school_id = '$school_id'");
if (!$exam) { setFlash('danger', 'Exam not found!'); redirect('index.php'); }

$subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id = '$school_id' AND class_id = '{$exam['class_id']}' AND status = 1");
$enrollments = fetchAll($conn, "SELECT e.id as enroll_id, s.id as student_id, s.first_name, s.last_name, s.reg_no, e.roll_no 
    FROM enrollments e JOIN students s ON e.student_id = s.id 
    WHERE e.class_id = '{$exam['class_id']}' AND e.academic_year_id = '{$exam['academic_year_id']}' AND e.status = 'active' 
    ORDER BY e.roll_no ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_marks'])) {
    foreach ($_POST['marks'] as $enroll_id => $subject_marks) {
        foreach ($subject_marks as $subject_id => $marks) {
            $marks = floatval($marks);
            $subject = fetchSingle($conn, "SELECT * FROM subjects WHERE id = '$subject_id'");
            $grade = calculateGrade($marks, $subject ? $subject['full_mark'] : 100);
            $existing = fetchSingle($conn, "SELECT id FROM exam_results WHERE exam_id = '$exam_id' AND enrollment_id = '$enroll_id' AND subject_id = '$subject_id'");
            if ($existing) {
                query($conn, "UPDATE exam_results SET marks_obtained = '$marks', grade = '$grade' WHERE id = '{$existing['id']}'");
            } else {
                query($conn, "INSERT INTO exam_results (exam_id, enrollment_id, subject_id, marks_obtained, grade, entered_by) 
                             VALUES ('$exam_id', '$enroll_id', '$subject_id', '$marks', '$grade', '{$_SESSION['user_id']}')");
            }
        }
    }
    setFlash('success', 'Marks saved!');
    redirect('marks_entry.php?exam_id=' . $exam_id);
}

$existing_marks = [];
$results = fetchAll($conn, "SELECT * FROM exam_results WHERE exam_id = '$exam_id'");
foreach ($results as $r) {
    $existing_marks[$r['enrollment_id']][$r['subject_id']] = $r;
}
?>
<div class="form-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="fas fa-pen me-2"></i>Marks: <?= htmlspecialchars($exam['name']) ?> (Class <?= htmlspecialchars($exam['class_name']) ?>)</h5>
        <div><a href="index.php" class="btn btn-sm btn-secondary">Back</a></div>
    </div>
    <form method="POST">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="table-dark">
                    <tr>
                        <th>#</th><th>Roll</th><th>Student</th>
                        <?php foreach ($subjects as $sub): ?>
                        <th><?= htmlspecialchars($sub['name']) ?><br><small class="text-muted">FM:<?= $sub['full_mark'] ?>/PM:<?= $sub['pass_mark'] ?></small></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enrollments as $i => $en): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= htmlspecialchars($en['roll_no'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($en['first_name'] . ' ' . $en['last_name']) ?></td>
                        <?php foreach ($subjects as $sub): 
                            $val = isset($existing_marks[$en['enroll_id']][$sub['id']]) ? $existing_marks[$en['enroll_id']][$sub['id']]['marks_obtained'] : '';
                        ?>
                        <td><input type="number" name="marks[<?= $en['enroll_id'] ?>][<?= $sub['id'] ?>]" class="form-control form-control-sm" style="width:80px;" step="0.1" min="0" max="<?= $sub['full_mark'] ?>" value="<?= $val ?>"></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button type="submit" name="save_marks" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save All Marks</button>
    </form>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
