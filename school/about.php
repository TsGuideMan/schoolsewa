<?php
$page_title = 'About';
require_once dirname(__DIR__) . '/includes/public_header.php';
?>
<section class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold text-white">About <?= htmlspecialchars($school['name']) ?></h1>
        <p class="text-white-50 mt-2">Learn about our history, vision, and mission.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-10">
                <div class="row g-4">
                    <?php if ($school['about_school']): ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3"><span style="width:30px;height:30px;border-radius:8px;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem;"><i class="fas fa-book-open"></i></span><h5 class="fw-bold mb-0">Our Story</h5></div>
                                <p style="color:#475569;line-height:1.8;"><?= nl2br(htmlspecialchars($school['about_school'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($school['vision']): ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3"><span style="width:30px;height:30px;border-radius:8px;background:#16a34a;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem;"><i class="fas fa-eye"></i></span><h5 class="fw-bold mb-0">Our Vision</h5></div>
                                <p style="color:#475569;line-height:1.8;"><?= nl2br(htmlspecialchars($school['vision'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($school['mission']): ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3"><span style="width:30px;height:30px;border-radius:8px;background:#f59e0b;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem;"><i class="fas fa-bullseye"></i></span><h5 class="fw-bold mb-0">Our Mission</h5></div>
                                <p style="color:#475569;line-height:1.8;"><?= nl2br(htmlspecialchars($school['mission'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3"><span style="width:30px;height:30px;border-radius:8px;background:#0ea5e9;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem;"><i class="fas fa-info-circle"></i></span><h5 class="fw-bold mb-0">Quick Info</h5></div>
                                <table class="table table-borderless mb-0" style="font-size:.9rem;">
                                    <tr><td style="width:120px;color:#64748b;"><i class="fas fa-calendar me-2" style="color:var(--primary);width:16px;"></i>Established</td><td class="fw-medium"><?= htmlspecialchars($school['established_year'] ?? '-') ?></td></tr>
                                    <tr><td style="color:#64748b;"><i class="fas fa-user-tie me-2" style="color:var(--primary);width:16px;"></i>Principal</td><td class="fw-medium"><?= htmlspecialchars($school['principal_name'] ?? '-') ?></td></tr>
                                    <tr><td style="color:#64748b;"><i class="fas fa-map-pin me-2" style="color:var(--primary);width:16px;"></i>Address</td><td class="fw-medium"><?= htmlspecialchars($school['address'] ?? '-') ?></td></tr>
                                    <tr><td style="color:#64748b;"><i class="fas fa-phone me-2" style="color:var(--primary);width:16px;"></i>Phone</td><td class="fw-medium"><?= htmlspecialchars($school['phone'] ?? '-') ?></td></tr>
                                    <tr><td style="color:#64748b;"><i class="fas fa-envelope me-2" style="color:var(--primary);width:16px;"></i>Email</td><td class="fw-medium"><?= htmlspecialchars($school['email'] ?? '-') ?></td></tr>
                                    <tr><td style="color:#64748b;"><i class="fas fa-globe me-2" style="color:var(--primary);width:16px;"></i>Website</td><td class="fw-medium"><?= htmlspecialchars($school['website'] ?? '-') ?></td></tr>
                                    <tr><td style="color:#64748b;"><i class="fas fa-layer-group me-2" style="color:var(--primary);width:16px;"></i>Grades</td><td class="fw-medium">ECD - 12</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/includes/public_footer.php'; ?>
