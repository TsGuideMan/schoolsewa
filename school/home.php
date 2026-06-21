<?php
$page_title = 'Home';
require_once dirname(__DIR__) . '/includes/public_header.php';

$notices = fetchAll($conn, "SELECT * FROM notices WHERE school_id = '$school_id' AND status = 1 AND (expire_date IS NULL OR expire_date >= CURDATE()) ORDER BY publish_date DESC LIMIT 3");
$upcoming_events = fetchAll($conn, "SELECT * FROM events WHERE school_id = '$school_id' AND status = 1 AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
$student_count = getCount($conn, 'students', "school_id='$school_id' AND status=1");
$teacher_count = getCount($conn, 'teachers', "school_id='$school_id' AND status=1");
$class_count = getCount($conn, 'classes', "school_id='$school_id' AND status=1");
$gallery_images = fetchAll($conn, "SELECT * FROM gallery WHERE school_id = '$school_id' AND status = 1 ORDER BY created_at DESC LIMIT 6");
?>
<!-- Hero -->
<section class="public-hero d-flex align-items-center">
    <div class="hero-overlay"></div>
    <div class="container position-relative text-center text-lg-start">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-white text-primary px-3 py-2 mb-3" style="border-radius:20px;font-size:.8rem;"><i class="fas fa-graduation-cap me-1"></i> Welcome to</span>
                <h1 class="display-4 fw-bold text-white mb-3" style="line-height:1.15;"><?= htmlspecialchars($school['name']) ?></h1>
                <p class="lead text-white mb-4" style="opacity:.9;max-width:540px;"><?= htmlspecialchars($school['about_school'] ?? 'A place for quality education and holistic development.') ?></p>
                <div class="d-flex gap-2 flex-wrap justify-content-center justify-content-lg-start">
                    <a href="<?= $root_path ?>school/about.php?school=<?= $school_id ?>" class="btn btn-lg px-4 fw-semibold" style="background:#fff;color:var(--primary);border-radius:30px;font-size:.95rem;"><i class="fas fa-info-circle me-2"></i>Learn More</a>
                    <a href="<?= $root_path ?>school/contact.php?school=<?= $school_id ?>" class="btn btn-lg px-4 fw-semibold" style="background:transparent;color:#fff;border:2px solid rgba(255,255,255,.4);border-radius:30px;font-size:.95rem;"><i class="fas fa-envelope me-2"></i>Contact Us</a>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div style="background:rgba(255,255,255,.12);backdrop-filter:blur(12px);border-radius:20px;padding:30px;border:1px solid rgba(255,255,255,.15);max-width:320px;margin-left:auto;">
                    <i class="fas fa-school" style="font-size:3rem;color:#fff;opacity:.9;"></i>
                    <h4 style="color:#fff;font-weight:700;margin:10px 0 5px;"><?= htmlspecialchars($school['name']) ?></h4>
                    <p style="color:rgba(255,255,255,.7);font-size:.85rem;">ECD - 12 | Quality Education</p>
                    <div style="border-top:1px solid rgba(255,255,255,.15);padding-top:12px;margin-top:10px;">
                        <div class="d-flex justify-content-around text-white">
                            <div><strong style="font-size:1.3rem;"><?= $student_count ?></strong><br><small style="font-size:.75rem;opacity:.7;">Students</small></div>
                            <div><strong style="font-size:1.3rem;"><?= $teacher_count ?></strong><br><small style="font-size:.75rem;opacity:.7;">Teachers</small></div>
                            <div><strong style="font-size:1.3rem;"><?= $class_count ?></strong><br><small style="font-size:.75rem;opacity:.7;">Classes</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="py-4" style="background:#fff;border-bottom:1px solid #e2e8f0;">
    <div class="container">
        <div class="row g-2 text-center">
            <div class="col-6 col-lg-3"><div class="p-2"><h5 class="fw-bold mb-0" style="color:var(--primary);font-size:1.5rem;"><?= $student_count ?></h5><small class="text-muted">Students Enrolled</small></div></div>
            <div class="col-6 col-lg-3"><div class="p-2"><h5 class="fw-bold mb-0" style="color:var(--primary);font-size:1.5rem;"><?= $teacher_count ?></h5><small class="text-muted">Qualified Teachers</small></div></div>
            <div class="col-6 col-lg-3"><div class="p-2"><h5 class="fw-bold mb-0" style="color:var(--primary);font-size:1.5rem;"><?= $class_count ?></h5><small class="text-muted">Classes</small></div></div>
            <div class="col-6 col-lg-3"><div class="p-2"><h5 class="fw-bold mb-0" style="color:var(--primary);font-size:1.5rem;">ECD-12</h5><small class="text-muted">Grade Levels</small></div></div>
        </div>
    </div>
</section>

<!-- Notices + Events -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Notices -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-bullhorn me-2" style="color:var(--primary)"></i>Latest Notices</h5>
                    <a href="<?= $root_path ?>school/notices.php?school=<?= $school_id ?>" class="btn btn-sm btn-outline-primary" style="border-radius:20px;">View All</a>
                </div>
                <?php if ($notices): ?>
                    <?php foreach ($notices as $n): ?>
                    <div class="card border-0 shadow-sm mb-2" style="border-radius:12px;">
                        <div class="card-body p-3">
                            <div class="d-flex gap-2">
                                <div style="width:4px;background:var(--primary);border-radius:4px;flex-shrink:0;"></div>
                                <div>
                                    <h6 class="fw-bold mb-1" style="font-size:.9rem;"><?= htmlspecialchars($n['title']) ?></h6>
                                    <p class="text-muted small mb-1"><?= htmlspecialchars(substr($n['content'], 0, 100)) ?><?= strlen($n['content']) > 100 ? '...' : '' ?></p>
                                    <small class="text-muted"><i class="far fa-calendar me-1"></i><?= formatDate($n['publish_date']) ?></small>
                                    <?php if ($n['file']): ?><a href="<?= $root_path ?>uploads/notices/<?= $n['file'] ?>" class="btn btn-sm btn-outline-primary ms-2" target="_blank" style="border-radius:15px;font-size:.7rem;"><i class="fas fa-download"></i> View</a><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 bg-light rounded-3"><i class="far fa-bell fa-2x text-muted mb-2"></i><p class="text-muted small mb-0">No notices yet.</p></div>
                <?php endif; ?>
            </div>
            <!-- Events -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-calendar-alt me-2" style="color:var(--primary)"></i>Upcoming Events</h5>
                    <a href="<?= $root_path ?>school/events.php?school=<?= $school_id ?>" class="btn btn-sm btn-outline-primary" style="border-radius:20px;">View All</a>
                </div>
                <?php if ($upcoming_events): ?>
                    <?php foreach ($upcoming_events as $e): ?>
                    <div class="card border-0 shadow-sm mb-2" style="border-radius:12px;">
                        <div class="card-body p-3">
                            <div class="d-flex gap-3 align-items-center">
                                <div class="text-center" style="min-width:50px;">
                                    <div style="font-size:1.3rem;font-weight:800;color:var(--primary);line-height:1;"><?= date('d', strtotime($e['event_date'])) ?></div>
                                    <div style="font-size:.7rem;color:#94a3b8;text-transform:uppercase;"><?= date('M', strtotime($e['event_date'])) ?></div>
                                </div>
                                <div>
                                    <span class="badge bg-info mb-1" style="font-size:.65rem;"><?= ucfirst($e['type']) ?></span>
                                    <h6 class="fw-bold mb-1" style="font-size:.9rem;"><?= htmlspecialchars($e['title']) ?></h6>
                                    <?php if ($e['venue']): ?><small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($e['venue']) ?></small><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 bg-light rounded-3"><i class="far fa-calendar-times fa-2x text-muted mb-2"></i><p class="text-muted small mb-0">No upcoming events.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
<?php if ($gallery_images): ?>
<section class="py-5" style="background:#f8fafc;">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0"><i class="fas fa-images me-2" style="color:var(--primary)"></i>Photo Gallery</h5>
            <a href="<?= $root_path ?>school/gallery.php?school=<?= $school_id ?>" class="btn btn-sm btn-outline-primary" style="border-radius:20px;">View All</a>
        </div>
        <div class="row g-2">
            <?php foreach ($gallery_images as $img): ?>
            <div class="col-4 col-md-2">
                <a href="<?= str_starts_with($img['image'],'http') ? $img['image'] : $root_path.'uploads/gallery/'.$img['image'] ?>" data-lightbox="gallery-home">
                    <div class="rounded-3 overflow-hidden" style="height:120px;">
                        <img src="<?= str_starts_with($img['image'],'http') ? $img['image'] : $root_path.'uploads/gallery/'.$img['image'] ?>" alt="<?= htmlspecialchars($img['caption'] ?? '') ?>" style="width:100%;height:100%;object-fit:cover;transition:.3s;">
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once dirname(__DIR__) . '/includes/public_footer.php'; ?>
