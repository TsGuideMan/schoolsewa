<?php
$page_title = 'Add Student';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id = '$school_id' AND status = 1 ORDER BY grade_level ASC");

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
    $admission_date = escape($conn, $_POST['admission_date']);

    $reg_no = generateRegNo($conn, $school_id);

    query($conn, "INSERT INTO students (school_id, first_name, last_name, dob, gender, blood_group, religion, caste, address, city, district, phone, guardian_name, guardian_relation, guardian_phone, reg_no, admission_date) 
                  VALUES ('$school_id', '$first_name', '$last_name', '$dob', '$gender', '$blood_group', '$religion', '$caste', '$address', '$city', '$district', '$phone', '$guardian_name', '$guardian_relation', '$guardian_phone', '$reg_no', '$admission_date')");
    $student_id = mysqli_insert_id($conn);

    // Create enrollment
    if ($cy_id && $class_id) {
        $roll_no = escape($conn, $_POST['roll_no']);
        query($conn, "INSERT INTO enrollments (student_id, class_id, section_id, academic_year_id, roll_no) 
                      VALUES ('$student_id', '$class_id', " . ($section_id ? "'$section_id'" : "NULL") . ", '$cy_id', '$roll_no')");
    }

    setFlash('success', 'Student added successfully! Reg No: ' . $reg_no);
    redirect('index.php');
}
?>
<div class="form-card">
    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Blood Group</label>
                <select name="blood_group" class="form-select">
                    <option value="">Select</option>
                    <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                    <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Religion</label>
                <input type="text" name="religion" class="form-control" placeholder="e.g., Hindu">
            </div>
            <div class="col-md-3">
                <label class="form-label">Caste/Ethnicity</label>
                <input type="text" name="caste" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">City/Village</label>
                <input type="text" name="city" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">District</label>
                <input type="text" name="district" class="form-control">
            </div>
        </div>
        <h6 class="border-bottom pb-2 mb-3">Guardian Information</h6>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Guardian Name</label>
                <input type="text" name="guardian_name" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Relation</label>
                <select name="guardian_relation" class="form-select">
                    <option value="">Select</option>
                    <option>Father</option><option>Mother</option><option>Grandfather</option>
                    <option>Grandmother</option><option>Uncle</option><option>Aunt</option><option>Other</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Guardian Phone</label>
                <input type="text" name="guardian_phone" class="form-control">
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
                    <option value="<?= $c['id'] ?>"><?= 'Class ' . htmlspecialchars($c['name']) ?></option>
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
                <input type="text" name="roll_no" class="form-control" placeholder="Auto if empty">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Admission Date</label>
                <input type="date" name="admission_date" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Student</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
