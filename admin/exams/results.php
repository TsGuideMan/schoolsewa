<?php
$page_title = 'Exam Results';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$exam = fetchSingle($conn, "SELECT e.*, c.name as class_name, et.name as exam_type_name FROM exams e JOIN classes c ON e.class_id = c.id JOIN exam_types et ON e.exam_type_id = et.id WHERE e.id = '$exam_id' AND e.school_id = '$school_id'");
if (!$exam) { setFlash('danger', 'Exam not found!'); redirect('index.php'); }

$subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id = '$school_id' AND class_id = '{$exam['class_id']}' AND status = 1");
$results = fetchAll($conn, "SELECT er.*, s.first_name, s.last_name, s.reg_no, e.roll_no, sub.name as subject_name, sub.full_mark, sub.pass_mark
    FROM exam_results er 
    JOIN enrollments e ON er.enrollment_id = e.id 
    JOIN students s ON e.student_id = s.id 
    JOIN subjects sub ON er.subject_id = sub.id 
    WHERE er.exam_id = '$exam_id' 
    ORDER BY e.roll_no ASC, sub.name ASC");

$student_results = [];
foreach ($results as $r) {
    $sid = $r['enrollment_id'];
    if (!isset($student_results[$sid])) {
        $student_results[$sid] = [
            'student_name' => $r['first_name'] . ' ' . $r['last_name'],
            'roll_no' => $r['roll_no'],
            'subjects' => [],
            'total' => 0, 'total_marks' => 0
        ];
    }
    $student_results[$sid]['subjects'][] = $r;
    $student_results[$sid]['total'] += $r['marks_obtained'];
    $student_results[$sid]['total_marks'] += $r['full_mark'];
}

function getGradeLabel($total, $full) {
    $pct = ($total / max($full, 1)) * 100;
    if ($pct >= 90) return 'A+'; if ($pct >= 80) return 'A'; if ($pct >= 70) return 'B+';
    if ($pct >= 60) return 'B'; if ($pct >= 50) return 'C+'; if ($pct >= 40) return 'C';
    if ($pct >= 35) return 'D'; return 'NG';
}
?>
<div class="form-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Results: <?= htmlspecialchars($exam['name']) ?> (Class <?= htmlspecialchars($exam['class_name']) ?>)</h5>
        <button class="btn btn-sm btn-success" onclick="window.print()"><i class="fas fa-print me-2"></i>Print</button>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-dark">
                <tr><th>#</th><th>Roll</th><th>Student</th>
                    <?php foreach ($subjects as $sub): ?><th><?= htmlspecialchars($sub['name']) ?></th><?php endforeach; ?>
                <th>Total</th><th>Grade</th></tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($student_results as $sr): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($sr['roll_no'] ?? '-') ?></td>
                    <td><strong><?= htmlspecialchars($sr['student_name']) ?></strong></td>
                    <?php foreach ($subjects as $sub): 
                        $found = false;
                        foreach ($sr['subjects'] as $r) {
                            if ($r['subject_id'] == $sub['id']) { echo '<td>' . $r['marks_obtained'] . '</td>'; $found = true; break; }
                        }
                        if (!$found) echo '<td>-</td>';
                    endforeach; ?>
                    <td><strong><?= $sr['total'] ?>/<?= $sr['total_marks'] ?></strong></td>
                    <td><span class="badge bg-<?= getGradeLabel($sr['total'], $sr['total_marks']) == 'NG' ? 'danger' : 'success' ?>"><?= getGradeLabel($sr['total'], $sr['total_marks']) ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($student_results) == 0): ?>
                <tr><td colspan="<?= 4 + count($subjects) ?>" class="text-center text-muted py-3">No results yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
