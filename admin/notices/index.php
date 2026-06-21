<?php
$page_title = 'Notices';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    if ($action === 'add' || $action === 'edit') {
        $title = escape($conn, $_POST['title']);
        $content = escape($conn, $_POST['content']);
        $publish_date = escape($conn, $_POST['publish_date']);
        $expire_date = escape($conn, $_POST['expire_date']);
        $file_name = $_POST['existing_file'] ?? '';
        if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
            $upload = uploadFile($_FILES['file'], '../uploads/notices/', ['pdf', 'doc', 'docx', 'jpg', 'png']);
            if ($upload['success']) $file_name = $upload['filename'];
        }
        if ($action === 'add') {
            query($conn, "INSERT INTO notices (school_id, title, content, file, publish_date, expire_date, created_by) VALUES ('$school_id', '$title', '$content', '$file_name', '$publish_date', '$expire_date', '{$_SESSION['user_id']}')");
            setFlash('success', 'Notice published!');
        } else {
            $id = intval($_POST['id']);
            query($conn, "UPDATE notices SET title='$title', content='$content', file='$file_name', publish_date='$publish_date', expire_date='$expire_date' WHERE id='$id' AND school_id='$school_id'");
            setFlash('success', 'Notice updated!');
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM notices WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Notice deleted!');
    }
    redirect('index.php');
}

$notices = fetchAll($conn, "SELECT * FROM notices WHERE school_id = '$school_id' ORDER BY publish_date DESC");
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">All Notices</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ntAddModal"><i class="fas fa-plus"></i> Publish Notice</button>
            </div>
            <table class="table table-hover" id="noticeTable">
                <thead><tr><th>Date</th><th>Title</th><th>Download</th><th>Expires</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($notices as $n): 
                        $is_expired = $n['expire_date'] && $n['expire_date'] < date('Y-m-d');
                        $has_file = $n['file'] && file_exists(dirname(__DIR__).'/../uploads/notices/'.$n['file']);
                    ?>
                    <tr class="<?= $is_expired ? 'text-muted' : '' ?>">
                        <td><small><?= formatDate($n['publish_date']) ?></small></td>
                        <td><strong><?= htmlspecialchars($n['title']) ?></strong></td>
                        <td>
                            <?php if ($has_file): ?>
                                <a href="<?= $asset_url ?>uploads/notices/<?= $n['file'] ?>" class="btn btn-sm btn-outline-primary" download><i class="fas fa-download"></i></a>
                                <button class="btn btn-sm btn-outline-info" onclick="window.open('<?= $asset_url ?>uploads/notices/<?= $n['file'] ?>','_blank')"><i class="fas fa-eye"></i></button>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        <td><small><?= $n['expire_date'] ? formatDate($n['expire_date']) : '-' ?></small></td>
                        <td><span class="badge bg-<?= $is_expired ? 'secondary' : 'success' ?>"><?= $is_expired ? 'Expired' : 'Active' ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#ntEditModal<?= $n['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#ntDeleteModal<?= $n['id'] ?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="ntAddModal">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Publish Notice</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-2">
                    <label class="form-label small">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Content</label>
                    <textarea name="content" class="form-control form-control-sm" rows="3"></textarea>
                </div>
                <div class="row mb-2">
                    <div class="col"><label class="form-label small">Publish Date</label><input type="date" name="publish_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col"><label class="form-label small">Expire Date</label><input type="date" name="expire_date" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Attachment (PDF/DOC/Image)</label>
                    <input type="file" name="file" class="form-control form-control-sm">
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Publish Notice</button></div>
        </form>
    </div>
</div>

<?php foreach ($notices as $n): ?>
<!-- Edit Modal -->
<div class="modal fade" id="ntEditModal<?= $n['id'] ?>">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Notice</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $n['id'] ?>">
                <input type="hidden" name="existing_file" value="<?= $n['file'] ?>">
                <div class="mb-2">
                    <label class="form-label small">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-sm" value="<?= htmlspecialchars($n['title']) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Content</label>
                    <textarea name="content" class="form-control form-control-sm" rows="3"><?= htmlspecialchars($n['content']) ?></textarea>
                </div>
                <div class="row mb-2">
                    <div class="col"><label class="form-label small">Publish Date</label><input type="date" name="publish_date" class="form-control form-control-sm" value="<?= $n['publish_date'] ?>"></div>
                    <div class="col"><label class="form-label small">Expire Date</label><input type="date" name="expire_date" class="form-control form-control-sm" value="<?= $n['expire_date'] ?>"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Attachment</label>
                    <input type="file" name="file" class="form-control form-control-sm">
                    <?php if ($n['file']): ?><small class="text-muted">Current: <?= $n['file'] ?></small><?php endif; ?>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update Notice</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="ntDeleteModal<?= $n['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete notice <strong><?= htmlspecialchars($n['title']) ?></strong>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $n['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
