<?php
$page_title = 'Result Check';
require_once dirname(__DIR__) . '/includes/public_header.php';

$reg_no = $_POST['reg_no'] ?? '';
$results = [];

if ($reg_no) {
    $reg_no = escape($conn, $reg_no);
    $student = fetchSingle($conn, "SELECT s.* FROM students s WHERE s.reg_no = '$reg_no' AND s.school_id = '$school_id'");
    if ($student) {
        $enrollment = fetchSingle($conn, "SELECT e.id, c.name as class_name, sec.name as section_name, ay.year_name 
            FROM enrollments e JOIN classes c ON e.class_id = c.id 
            LEFT JOIN sections sec ON e.section_id = sec.id 
            JOIN academic_years ay ON e.academic_year_id = ay.id 
            WHERE e.student_id = '{$student['id']}' AND e.status = 'active' 
            ORDER BY ay.start_date DESC LIMIT 1");
        if ($enrollment) {
            $results = fetchAll($conn, "SELECT er.marks_obtained, er.grade, sub.name as subject_name, sub.full_mark, sub.pass_mark,
                e.name as exam_name, et.name as exam_type
                FROM exam_results er JOIN subjects sub ON er.subject_id = sub.id
                JOIN exams e ON er.exam_id = e.id
                JOIN exam_types et ON e.exam_type_id = et.id
                WHERE er.enrollment_id = '{$enrollment['id']}'
                ORDER BY e.id DESC, sub.name");
        }
    }
}
?>
<section class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold text-white">Result Check</h1>
        <p class="text-white-50 mt-2">View your exam results online.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm" style="border-radius:14px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-search me-2" style="color:var(--primary)"></i>Search Results</h5>
                        <form method="POST">
                            <div class="mb-2">
                                <label class="form-label small text-muted">Enter your registration number</label>
                                <div class="input-group">
                                    <input type="text" name="reg_no" class="form-control" placeholder="e.g. SCH1/2026/0001" value="<?= htmlspecialchars($reg_no) ?>" required style="padding:.6rem .9rem;font-size:.9rem;border-radius:30px 0 0 30px;">
                                    <button type="submit" class="btn px-4" style="background:var(--primary);color:#fff;border-radius:0 30px 30px 0;"><i class="fas fa-search me-1"></i>Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if ($reg_no && !$student): ?>
                <div class="alert alert-danger mt-3 d-flex align-items-center gap-2" style="border-radius:10px;"><i class="fas fa-exclamation-circle"></i> No student found with registration number: <strong><?= htmlspecialchars($reg_no) ?></strong></div>
                <?php endif; ?>

                <?php if (isset($student) && $student): ?>
                <div class="card border-0 shadow-sm mt-4" style="border-radius:14px;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:50px;height:50px;border-radius:50%;background:#eef2ff;display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.3rem;"><i class="fas fa-user-graduate"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h5>
                                <small class="text-muted">Reg No: <?= htmlspecialchars($student['reg_no']) ?></small><br>
                                <small class="text-muted">Class: <?= htmlspecialchars($enrollment['class_name'] ?? '') ?> | <?= htmlspecialchars($enrollment['section_name'] ?? '') ?> | Year: <?= htmlspecialchars($enrollment['year_name'] ?? '') ?></small>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($results): ?>
                <div class="card border-0 shadow-sm mt-3" style="border-radius:14px;overflow:hidden;">
                    <div class="card-header bg-white py-3 px-4 fw-bold"><i class="fas fa-file-alt me-2" style="color:var(--primary)"></i>Exam Results</div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light"><tr><th style="font-size:.8rem;">Exam</th><th style="font-size:.8rem;">Subject</th><th style="font-size:.8rem;">Marks</th><th style="font-size:.8rem;">Grade</th></tr></thead>
                            <tbody>
                                <?php 
                                $exam_group = '';
                                foreach ($results as $r): 
                                    $current_exam = $r['exam_name'] . ' (' . $r['exam_type'] . ')';
                                    if ($current_exam !== $exam_group) {
                                        $exam_group = $current_exam;
                                        echo '<tr><td colspan="4" class="bg-light fw-semibold" style="font-size:.85rem;">' . htmlspecialchars($exam_group) . '</td></tr>';
                                    }
                                ?>
                                <tr>
                                    <td></td>
                                    <td style="font-size:.88rem;"><?= htmlspecialchars($r['subject_name']) ?></td>
                                    <td style="font-size:.88rem;"><?= $r['marks_obtained'] ?> / <?= $r['full_mark'] ?></td>
                                    <td><span class="badge px-3 py-1" style="border-radius:20px;background:<?= $r['grade']==='NG'?'#dc2626':($r['grade']==='A+'?'#16a34a':'var(--primary)') ?>;color:#fff;"><?= $r['grade'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-info mt-3 d-flex align-items-center gap-2" style="border-radius:10px;"><i class="fas fa-info-circle"></i> No results published yet for this student.</div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/includes/public_footer.php'; ?>
