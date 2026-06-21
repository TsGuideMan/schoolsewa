<?php
$page_title = 'Downloads';
require_once dirname(__DIR__) . '/includes/admin_header.php';

$uploads_dir = dirname(__DIR__) . '/uploads/notices/';
$files = glob($uploads_dir . '*.{pdf,doc,docx,xls,xlsx,ppt,pptx,zip}', GLOB_BRACE);
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-3"><i class="fas fa-download me-2"></i>Downloadable Files</h5>
        <?php if (empty($files)): ?>
            <p class="text-muted small">No files available for download.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>File</th><th>Size</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($files as $f): $name = basename($f); $size = filesize($f); ?>
                        <tr>
                            <td><?= $name ?></td>
                            <td><?= round($size / 1024, 1) ?> KB</td>
                            <td><a href="<?= $asset_url ?>uploads/notices/<?= $name ?>" class="btn btn-sm btn-outline-primary" download><i class="fas fa-download"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
