<?php
$page_title = 'Edit Student';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$id = intval($_GET['id'] ?? 0);
$student = fetchSingle($conn, "SELECT * FROM students WHERE id = '$id' AND school_id = '$school_id'");
if (!$student) { setFlash('danger', 'Student not found!'); redirect('index.php'); }

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");
$current_enrollment = fetchSingle($conn, "SELECT * FROM enrollments WHERE student_id = '$id' AND academic_year_id = '$cy_id'");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = escape($conn, $_POST['first_name']);
    $last_name = escape($conn, $_POST['last_name']);
    $dob = escape($conn, $_POST['dob']);
    $gender = escape($conn, $_POST['gender']);
    $blood_group = escape($conn, $_POST['blood_group']);
    $religion = escape($conn, $_POST['religion']);
    $caste = escape($conn, $_POST['caste']);
    $address = escape($conn, $_POST['address']);
    $city = escape($conn, $_POST['city']);
    $district = escape($conn, $_POST['district']);
    $phone = escape($conn, $_POST['phone']);
    $guardian_name = escape($conn, $_POST['guardian_name']);
    $guardian_relation = escape($conn, $_POST['guardian_relation']);
    $guardian_phone = escape($conn, $_POST['guardian_phone']);
    $class_id = intval($_POST['class_id']);
    $section_id = intval($_POST['section_id']);

    query($conn, "UPDATE students SET first_name='$first_name', last_name='$last_name', dob='$dob', gender='$gender', blood_group='$blood_group', religion='$religion', caste='$caste', address='$address', city='$city', district='$district', phone='$phone', guardian_name='$guardian_name', guardian_relation='$guardian_relation', guardian_phone='$guardian_phone' WHERE id='$id'");

    if ($current_enrollment) {
        $roll_no = escape($conn, $_POST['roll_no']);
        query($conn, "UPDATE enrollments SET class_id='$class_id', section_id=" . ($section_id ? "'$section_id'" : "NULL") . ", roll_no='$roll_no' WHERE id='{$current_enrollment['id']}'");
    } elseif ($cy_id && $class_id) {
        $roll_no = escape($conn, $_POST['roll_no']);
        query($conn, "INSERT INTO enrollments (student_id, class_id, section_id, academic_year_id, roll_no) VALUES ('$id', '$class_id', " . ($section_id ? "'$section_id'" : "NULL") . ", '$cy_id', '$roll_no')");
    }

    setFlash('success', 'Student updated successfully!');
    redirect('view.php?id=' . $id);
}
?>
<div class="form-card">
    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($student['first_name']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($student['last_name']) ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="male" <?= $student['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
                    <option value="female" <?= $student['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
                    <option value="other" <?= $student['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Blood Group</label>
                <select name="blood_group" class="form-select">
                    <option value="">Select</option>
                    <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                    <option <?= $student['blood_group'] === $bg ? 'selected' : '' ?>><?= $bg ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" class="form-control" value="<?= $student['dob'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Religion</label>
                <input type="text" name="religion" class="form-control" value="<?= htmlspecialchars($student['religion'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Caste/Ethnicity</label>
                <input type="text" name="caste" class="form-control" value="<?= htmlspecialchars($student['caste'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($student['address'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">City/Village</label>
                <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($student['city'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">District</label>
                <input type="text" name="district" class="form-control" value="<?= htmlspecialchars($student['district'] ?? '') ?>">
            </div>
        </div>
        <h6 class="border-bottom pb-2 mb-3">Guardian Information</h6>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Guardian Name</label>
                <input type="text" name="guardian_name" class="form-control" value="<?= htmlspecialchars($student['guardian_name'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Relation</label>
                <select name="guardian_relation" class="form-select">
                    <option value="">Select</option>
                    <?php foreach (['Father','Mother','Grandfather','Grandmother','Uncle','Aunt','Other'] as $rel): ?>
                    <option <?= ($student['guardian_relation'] ?? '') === $rel ? 'selected' : '' ?>><?= $rel ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Guardian Phone</label>
                <input type="text" name="guardian_phone" class="form-control" value="<?= htmlspecialchars($student['guardian_phone'] ?? '') ?>">
            </div>
        </div>
        <h6 class="border-bottom pb-2 mb-3">Enrollment Details</h6>
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Academic Year</label>
                <input type="text" class="form-control" value="<?= $current_year ? htmlspecialchars($current_year['year_name']) : 'N/A' ?>" disabled>
            </div>
            <div class="col-md-3">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select" required data-dynamic="sections" data-target="sectionSelect">
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($current_enrollment['class_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= 'Class ' . htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Section</label>
                <select name="section_id" class="form-select" id="sectionSelect">
                    <option value="">Select Section</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Roll No.</label>
                <input type="text" name="roll_no" class="form-control" value="<?= htmlspecialchars($current_enrollment['roll_no'] ?? '') ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update Student</button>
        <a href="view.php?id=<?= $id ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
