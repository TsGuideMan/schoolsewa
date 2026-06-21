<?php
$page_title = 'Contact';
require_once dirname(__DIR__) . '/includes/public_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = escape($conn, $_POST['name']);
    $email = escape($conn, $_POST['email']);
    $phone = escape($conn, $_POST['phone']);
    $subject = escape($conn, $_POST['subject']);
    $message = escape($conn, $_POST['message']);
    query($conn, "INSERT INTO contacts (school_id, name, email, phone, subject, message) VALUES ('$school_id', '$name', '$email', '$phone', '$subject', '$message')");
    $success = true;
}
?>
<section class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold text-white">Contact Us</h1>
        <p class="text-white-50 mt-2">We'd love to hear from you. Get in touch with <?= htmlspecialchars($school['name']) ?></p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4"><i class="fas fa-map-pin me-2" style="color:var(--primary)"></i>Get in Touch</h5>
                        <div class="d-flex gap-3 mb-3">
                            <span style="width:38px;height:38px;border-radius:10px;background:#eef2ff;display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0;"><i class="fas fa-map-marker-alt"></i></span>
                            <div><strong style="font-size:.9rem;">Address</strong><p class="mb-0 text-muted small"><?= htmlspecialchars($school['address'] ?? 'N/A') ?></p></div>
                        </div>
                        <div class="d-flex gap-3 mb-3">
                            <span style="width:38px;height:38px;border-radius:10px;background:#eef2ff;display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0;"><i class="fas fa-phone"></i></span>
                            <div><strong style="font-size:.9rem;">Phone</strong><p class="mb-0 text-muted small"><?= htmlspecialchars($school['phone'] ?? 'N/A') ?></p></div>
                        </div>
                        <div class="d-flex gap-3 mb-3">
                            <span style="width:38px;height:38px;border-radius:10px;background:#eef2ff;display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0;"><i class="fas fa-envelope"></i></span>
                            <div><strong style="font-size:.9rem;">Email</strong><p class="mb-0 text-muted small"><?= htmlspecialchars($school['email'] ?? 'N/A') ?></p></div>
                        </div>
                        <?php if ($school['website']): ?>
                        <div class="d-flex gap-3">
                            <span style="width:38px;height:38px;border-radius:10px;background:#eef2ff;display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0;"><i class="fas fa-globe"></i></span>
                            <div><strong style="font-size:.9rem;">Website</strong><p class="mb-0 text-muted small"><?= htmlspecialchars($school['website']) ?></p></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card border-0 shadow-sm" style="border-radius:14px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4"><i class="fas fa-paper-plane me-2" style="color:var(--primary)"></i>Send a Message</h5>
                        <?php if (isset($success)): ?>
                        <div class="alert alert-success d-flex align-items-center gap-2" style="border-radius:10px;"><i class="fas fa-check-circle"></i> Thank you! Your message has been received.</div>
                        <?php else: ?>
                        <form method="POST">
                            <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Your Name *" required style="border-radius:10px;padding:.6rem .9rem;font-size:.9rem;"></div>
                            <div class="row mb-3"><div class="col"><input type="email" name="email" class="form-control" placeholder="Email" style="border-radius:10px;padding:.6rem .9rem;font-size:.9rem;"></div><div class="col"><input type="text" name="phone" class="form-control" placeholder="Phone" style="border-radius:10px;padding:.6rem .9rem;font-size:.9rem;"></div></div>
                            <div class="mb-3"><input type="text" name="subject" class="form-control" placeholder="Subject *" required style="border-radius:10px;padding:.6rem .9rem;font-size:.9rem;"></div>
                            <div class="mb-3"><textarea name="message" class="form-control" rows="4" placeholder="Your Message *" required style="border-radius:10px;padding:.6rem .9rem;font-size:.9rem;"></textarea></div>
                            <button type="submit" class="btn w-100 fw-semibold py-2" style="background:var(--primary);color:#fff;border-radius:30px;"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/includes/public_footer.php'; ?>
