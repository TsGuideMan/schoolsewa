<?php
$page_title = 'Events';
require_once dirname(__DIR__) . '/includes/public_header.php';

$type_filter = $_GET['type'] ?? '';
$extra_where = $type_filter ? "AND type = '" . escape($conn, $type_filter) . "'" : '';
$events = fetchAll($conn, "SELECT * FROM events WHERE school_id = '$school_id' AND status = 1 $extra_where ORDER BY event_date DESC");
$types = ['academic', 'sports', 'cultural', 'meeting', 'holiday', 'other'];
?>
<section class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold text-white">School Events</h1>
        <p class="text-white-50 mt-2">Check out our upcoming and past events.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <?php foreach ($types as $t): ?>
            <a href="?school=<?= $school_id ?>&type=<?= $t ?>" class="btn btn-sm px-3 me-1 mb-1" style="border-radius:20px;background:<?= $type_filter===$t?'var(--primary)':'#f1f5f9' ?>;color:<?= $type_filter===$t?'#fff':'#64748b' ?>;border:none;"><?= ucfirst($t) ?></a>
            <?php endforeach; ?>
            <?php if ($type_filter): ?>
            <a href="?school=<?= $school_id ?>" class="btn btn-sm px-3" style="border-radius:20px;background:#e2e8f0;color:#64748b;border:none;"><i class="fas fa-times me-1"></i>Clear</a>
            <?php endif; ?>
        </div>

        <div class="row g-3">
            <?php if ($events): ?>
                <?php foreach ($events as $e): 
                    $is_upcoming = $e['event_date'] >= date('Y-m-d');
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge px-3 py-1" style="border-radius:20px;background:<?= $is_upcoming?'#16a34a':'#94a3b8' ?>;color:#fff;font-size:.7rem;"><?= $is_upcoming ? 'Upcoming' : 'Past' ?></span>
                                <span class="badge px-3 py-1" style="border-radius:20px;background:#e0e7ff;color:var(--primary);font-size:.7rem;"><?= ucfirst($e['type']) ?></span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="text-center" style="min-width:55px;">
                                    <div style="font-size:1.5rem;font-weight:800;color:var(--primary);line-height:1;"><?= date('d', strtotime($e['event_date'])) ?></div>
                                    <div style="font-size:.7rem;color:#94a3b8;text-transform:uppercase;"><?= date('M', strtotime($e['event_date'])) ?></div>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($e['title']) ?></h6>
                                    <?php if ($e['venue']): ?><small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($e['venue']) ?></small><?php endif; ?>
                                </div>
                            </div>
                            <?php if ($e['description']): ?>
                            <p style="color:#64748b;font-size:.88rem;line-height:1.6;margin:0;"><?= nl2br(htmlspecialchars($e['description'])) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12 text-center py-5">
                <div style="width:70px;height:70px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;"><i class="far fa-calendar-times fa-2x text-muted"></i></div>
                <h6 class="text-muted">No events found.</h6>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/includes/public_footer.php'; ?>
