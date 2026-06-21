<?php
$page_title = 'User Manual';
require_once dirname(__DIR__) . '/includes/admin_header.php';
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-4"><i class="fas fa-book me-2"></i>SchoolSewa User Manual</h4>

        <div class="accordion" id="manualAccordion">
            <?php
            $sections = [
                'Dashboard' => 'The dashboard shows an overview of your school — total students, teachers, classes, enrollments, and recent activity. Key metrics are displayed in stat cards at the top.',
                'Academics' => '<b>Academic Years:</b> Manage school years (e.g., 2080/81).<br>
                               <b>Classes:</b> Add/edit/delete classes (e.g., Class 1–10).<br>
                               <b>Sections:</b> Create sections under each class (e.g., A, B).<br>
                               <b>Subjects:</b> Assign subjects to classes.',
                'Students' => 'Add, edit, view, and delete student records. Enroll students in classes/sections for the current academic year. Search and filter by name, class, or status.',
                'Teachers' => 'Manage teacher profiles — add personal details, contact info, qualifications, and assign them to classes or subjects.',
                'Exams & Results' => 'Create exam terms (e.g., First Term, Final Exam), record marks for each subject, and publish results for students/parents to view.',
                'Attendance' => 'Mark student attendance daily. Filter by class, section, and date. View attendance history and reports.',
                'Fees' => 'Define fee structures (tuition, transport, etc.), collect payments from students, and track payment history. View pending and collected amounts.',
                'Notices' => 'Publish school notices with optional file attachments. Notices appear on the public school website automatically.',
                'Events' => 'Create school events with date, description, and image. Events display on the public calendar.',
                'Gallery' => 'Upload images organized by albums. Gallery displays on the public school website.',
                'Settings' => 'Update school profile — name, address, contact, about, vision, and mission. These appear on the public school pages.',
            ];
            $i = 0;
            foreach ($sections as $title => $desc):
                $i++;
            ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s<?= $i ?>">
                        <?= $title ?>
                    </button>
                </h2>
                <div id="s<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                    <div class="accordion-body small"><?= $desc ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
