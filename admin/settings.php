<?php
$page_title = 'School Settings';
require_once dirname(__DIR__) . '/includes/admin_header.php';

$school = fetchSingle($conn, "SELECT * FROM schools WHERE id = '$school_id'");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = escape($conn, $_POST['name']);
    $address = escape($conn, $_POST['address']);
    $phone = escape($conn, $_POST['phone']);
    $email = escape($conn, $_POST['email']);
    $website = escape($conn, $_POST['website']);
    $established_year = escape($conn, $_POST['established_year']);
    $principal_name = escape($conn, $_POST['principal_name']);
    $about_school = escape($conn, $_POST['about_school']);
    $vision = escape($conn, $_POST['vision']);
    $mission = escape($conn, $_POST['mission']);

    $logo = $school['logo'] ?? '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
        $upload = uploadFile($_FILES['logo'], '../uploads/settings/', ['jpg', 'jpeg', 'png', 'gif']);
        if ($upload['success']) { $logo = $upload['filename']; }
    }

    query($conn, "UPDATE schools SET name='$name', address='$address', phone='$phone', email='$email', website='$website', established_year='$established_year', principal_name='$principal_name', about_school='$about_school', vision='$vision', mission='$mission', logo='$logo' WHERE id='$school_id'");
    setFlash('success', 'School settings updated!');
    redirect('settings.php');
}
?>
<div class="form-card">
    <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">School Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($school['name']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Established Year</label>
                <input type="text" name="established_year" class="form-control" value="<?= htmlspecialchars($school['established_year'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Principal Name</label>
                <input type="text" name="principal_name" class="form-control" value="<?= htmlspecialchars($school['principal_name'] ?? '') ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($school['address'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($school['phone'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($school['email'] ?? '') ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Website</label>
                <input type="text" name="website" class="form-control" value="<?= htmlspecialchars($school['website'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">School Logo</label>
                <input type="file" name="logo" class="form-control" accept="image/*">
                <?php if ($school['logo']): ?>
                <small class="text-muted">Current: <?= htmlspecialchars($school['logo']) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">About School</label>
            <textarea name="about_school" class="form-control" rows="4"><?= htmlspecialchars($school['about_school'] ?? '') ?></textarea>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Vision</label>
                <textarea name="vision" class="form-control" rows="3"><?= htmlspecialchars($school['vision'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Mission</label>
                <textarea name="mission" class="form-control" rows="3"><?= htmlspecialchars($school['mission'] ?? '') ?></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Settings</button>
    </form>
</div>
<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
