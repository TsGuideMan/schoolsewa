<?php
$page_title = 'Gallery';
require_once dirname(__DIR__) . '/includes/public_header.php';

$album = $_GET['album'] ?? '';
$extra_where = $album ? "AND album = '" . escape($conn, $album) . "'" : '';
$images = fetchAll($conn, "SELECT * FROM gallery WHERE school_id = '$school_id' AND status = 1 $extra_where ORDER BY created_at DESC");
$albums = fetchAll($conn, "SELECT DISTINCT album FROM gallery WHERE school_id = '$school_id' AND status = 1 AND album IS NOT NULL AND album != '' ORDER BY album");
?>
<section class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold text-white">Photo Gallery</h1>
        <p class="text-white-50 mt-2">Moments captured at <?= htmlspecialchars($school['name']) ?></p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if ($albums): ?>
        <div class="text-center mb-4">
            <a href="?school=<?= $school_id ?>" class="btn btn-sm px-3 me-1 mb-1" style="border-radius:20px;background:<?= !$album?'var(--primary)':'#f1f5f9' ?>;color:<?= !$album?'#fff':'#64748b' ?>;border:none;">All</a>
            <?php foreach ($albums as $a): ?>
            <a href="?school=<?= $school_id ?>&album=<?= urlencode($a['album']) ?>" class="btn btn-sm px-3 me-1 mb-1" style="border-radius:20px;background:<?= $album===$a['album']?'var(--primary)':'#f1f5f9' ?>;color:<?= $album===$a['album']?'#fff':'#64748b' ?>;border:none;"><?= htmlspecialchars($a['album']) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="row g-3">
            <?php if ($images): ?>
                <?php foreach ($images as $img): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="<?= str_starts_with($img['image'],'http') ? $img['image'] : '../uploads/gallery/'.$img['image'] ?>" data-lightbox="gallery" data-caption="<?= htmlspecialchars($img['caption'] ?? '') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius:12px;cursor:pointer;">
                            <div class="gallery-img-wrap" style="height:200px;overflow:hidden;position:relative;">
                                <img src="<?= str_starts_with($img['image'],'http') ? $img['image'] : '../uploads/gallery/'.$img['image'] ?>" alt="<?= htmlspecialchars($img['caption'] ?? 'Gallery') ?>" style="width:100%;height:100%;object-fit:cover;transition:.4s;">
                                <div class="gallery-overlay"><i class="fas fa-search-plus"></i></div>
                            </div>
                            <?php if ($img['caption']): ?>
                            <div class="card-body p-2 text-center bg-white">
                                <small style="color:#475569;font-size:.78rem;"><?= htmlspecialchars($img['caption']) ?></small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12 text-center py-5">
                <div style="width:70px;height:70px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;"><i class="far fa-images fa-2x text-muted"></i></div>
                <h6 class="text-muted">No photos in the gallery yet.</h6>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/includes/public_footer.php'; ?>
