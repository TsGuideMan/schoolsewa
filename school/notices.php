<?php
$page_title = 'Notices';
require_once dirname(__DIR__) . '/includes/public_header.php';

$notices = fetchAll($conn, "SELECT * FROM notices WHERE school_id = '$school_id' AND status = 1 AND (expire_date IS NULL OR expire_date >= CURDATE()) ORDER BY publish_date DESC");
?>
<section class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold text-white">Notices & Announcements</h1>
        <p class="text-white-50 mt-2">Stay updated with the latest notices from <?= htmlspecialchars($school['name']) ?></p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if ($notices): ?>
                    <?php foreach ($notices as $n): ?>
                    <div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
                        <div class="card-body p-4">
                            <div class="d-flex gap-3">
                                <div class="text-center d-none d-md-block" style="min-width:60px;">
                                    <div style="font-size:1.6rem;font-weight:800;color:var(--primary);line-height:1;"><?= date('d', strtotime($n['publish_date'])) ?></div>
                                    <div style="font-size:.75rem;color:#94a3b8;text-transform:uppercase;"><?= date('M Y', strtotime($n['publish_date'])) ?></div>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold mb-2"><?= htmlspecialchars($n['title']) ?></h5>
                                    <?php if ($n['content']): ?><p style="color:#475569;line-height:1.7;"><?= nl2br(htmlspecialchars($n['content'])) ?></p><?php endif; ?>
                                    <?php if ($n['file']): ?>
                                    <a href="../uploads/notices/<?= $n['file'] ?>" class="btn btn-sm" style="background:var(--primary);color:#fff;border-radius:20px;" target="_blank"><i class="fas fa-download me-1"></i>Download Attachment</a>
                                    <?php endif; ?>
                                    <?php if ($n['expire_date']): ?>
                                    <small class="text-muted ms-2"><i class="far fa-clock me-1"></i>Expires: <?= formatDate($n['expire_date']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="text-center py-5">
                    <div style="width:70px;height:70px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;"><i class="far fa-bell fa-2x text-muted"></i></div>
                    <h6 class="text-muted">No notices available at this time.</h6>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/includes/public_footer.php'; ?>
