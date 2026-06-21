<?php
$page_title = 'Gallery';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    if ($action === 'add') {
        $caption = escape($conn, $_POST['caption']);
        $album = escape($conn, $_POST['album']);
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload = uploadFile($_FILES['image'], '../uploads/gallery/', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            if ($upload['success']) {
                query($conn, "INSERT INTO gallery (school_id, image, caption, album, uploaded_by) VALUES ('$school_id', '{$upload['filename']}', '$caption', '$album', '{$_SESSION['user_id']}')");
                setFlash('success', 'Image uploaded!');
            } else { setFlash('danger', $upload['error']); }
        } else { setFlash('danger', 'Please select an image.'); }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $caption = escape($conn, $_POST['caption']);
        $album = escape($conn, $_POST['album']);
        query($conn, "UPDATE gallery SET caption='$caption', album='$album' WHERE id='$id' AND school_id='$school_id'");
        setFlash('success', 'Image updated!');
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $img = fetchSingle($conn, "SELECT image FROM gallery WHERE id = '$id' AND school_id = '$school_id'");
        if ($img && !str_starts_with($img['image'],'http') && file_exists('../uploads/gallery/' . $img['image'])) { unlink('../uploads/gallery/' . $img['image']); }
        query($conn, "DELETE FROM gallery WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Image deleted!');
    }
    redirect('index.php');
}

$images = fetchAll($conn, "SELECT * FROM gallery WHERE school_id = '$school_id' ORDER BY created_at DESC");
$albums = fetchAll($conn, "SELECT DISTINCT album FROM gallery WHERE school_id = '$school_id' AND album != '' ORDER BY album");
$album = isset($_GET['album']) ? escape($conn, $_GET['album']) : '';
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Gallery Images (<?= count($images) ?>)</h5>
                <div class="d-flex gap-2">
                    <?php if ($albums): ?>
                    <select class="form-select form-select-sm" style="width:auto" onchange="location='?album='+encodeURIComponent(this.value)">
                        <option value="">All Albums</option>
                        <?php foreach ($albums as $a): ?>
                        <option value="<?= htmlspecialchars($a['album']) ?>" <?= $album == $a['album'] ? 'selected' : '' ?>><?= htmlspecialchars($a['album']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php endif; ?>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#galAddModal"><i class="fas fa-upload"></i> Upload</button>
                </div>
            </div>
            <div class="row g-2 p-2">
                <?php if ($images): ?>
                    <?php foreach ($images as $img): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm">
                            <img src="<?= str_starts_with($img['image'],'http') ? $img['image'] : '../uploads/gallery/'.$img['image'] ?>" class="card-img-top" style="height:140px;object-fit:cover" alt="<?= htmlspecialchars($img['caption'] ?? '') ?>">
                            <div class="card-body p-2">
                                <?php if ($img['caption']): ?><small class="d-block text-muted text-truncate"><?= htmlspecialchars($img['caption']) ?></small><?php endif; ?>
                                <?php if ($img['album']): ?><span class="badge bg-info tiny-badge"><?= htmlspecialchars($img['album']) ?></span><?php endif; ?>
                                <div class="d-flex gap-1 mt-1">
                                    <button class="btn btn-sm btn-warning flex-fill" data-bs-toggle="modal" data-bs-target="#galEditModal<?= $img['id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn btn-sm btn-danger flex-fill" data-bs-toggle="modal" data-bs-target="#galDeleteModal<?= $img['id'] ?>"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="col-12 text-center py-4 text-muted">No images uploaded yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="galAddModal">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Upload Image</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-2">
                    <label class="form-label small">Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control form-control-sm" accept="image/*" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Caption</label>
                    <input type="text" name="caption" class="form-control form-control-sm" placeholder="Brief description">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Album</label>
                    <input type="text" name="album" class="form-control form-control-sm" list="albumList" placeholder="Album name">
                    <datalist id="albumList">
                        <?php foreach ($albums as $a): ?>
                        <option value="<?= htmlspecialchars($a['album']) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-upload me-1"></i>Upload</button></div>
        </form>
    </div>
</div>

<?php foreach ($images as $img): ?>
<!-- Edit Modal -->
<div class="modal fade" id="galEditModal<?= $img['id'] ?>">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Image</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $img['id'] ?>">
                <div class="text-center mb-2">
                    <img src="<?= str_starts_with($img['image'],'http') ? $img['image'] : '../uploads/gallery/'.$img['image'] ?>" style="max-height:120px;border-radius:6px;" alt="">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Caption</label>
                    <input type="text" name="caption" class="form-control form-control-sm" value="<?= htmlspecialchars($img['caption'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Album</label>
                    <input type="text" name="album" class="form-control form-control-sm" list="albumList" value="<?= htmlspecialchars($img['album'] ?? '') ?>">
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm"><i class="fas fa-save me-1"></i>Update</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="galDeleteModal<?= $img['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete this image?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $img['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
