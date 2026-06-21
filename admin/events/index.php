<?php
$page_title = 'Events';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    if ($action === 'add' || $action === 'edit') {
        $title = escape($conn, $_POST['title']);
        $description = escape($conn, $_POST['description']);
        $event_date = escape($conn, $_POST['event_date']);
        $venue = escape($conn, $_POST['venue']);
        $type = escape($conn, $_POST['type']);
        if ($action === 'add') {
            query($conn, "INSERT INTO events (school_id, title, description, event_date, venue, type, created_by) VALUES ('$school_id', '$title', '$description', '$event_date', '$venue', '$type', '{$_SESSION['user_id']}')");
            setFlash('success', 'Event created!');
        } else {
            $id = intval($_POST['id']);
            query($conn, "UPDATE events SET title='$title', description='$description', event_date='$event_date', venue='$venue', type='$type' WHERE id='$id' AND school_id='$school_id'");
            setFlash('success', 'Event updated!');
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        query($conn, "DELETE FROM events WHERE id = '$id' AND school_id = '$school_id'");
        setFlash('success', 'Event deleted!');
    }
    redirect('index.php');
}

$events = fetchAll($conn, "SELECT * FROM events WHERE school_id = '$school_id' ORDER BY event_date DESC");
?>
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Upcoming & Past Events</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#evAddModal"><i class="fas fa-plus"></i> Add Event</button>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Date</th><th>Title</th><th>Type</th><th>Venue</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($events as $e): 
                        $is_upcoming = $e['event_date'] >= date('Y-m-d');
                    ?>
                    <tr class="<?= $is_upcoming ? '' : 'text-muted' ?>">
                        <td><small><?= formatDate($e['event_date']) ?></small></td>
                        <td><strong><?= htmlspecialchars($e['title']) ?></strong></td>
                        <td><span class="badge bg-info"><?= ucfirst($e['type']) ?></span></td>
                        <td><small><?= htmlspecialchars($e['venue'] ?? '-') ?></small></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#evEditModal<?= $e['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#evDeleteModal<?= $e['id'] ?>"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="evAddModal">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Event</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-2">
                    <label class="form-label small">Event Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Description</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
                </div>
                <div class="row mb-2">
                    <div class="col"><label class="form-label small">Date</label><input type="date" name="event_date" class="form-control form-control-sm" required></div>
                    <div class="col"><label class="form-label small">Venue</label><input type="text" name="venue" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Event Type</label>
                    <select name="type" class="form-select form-select-sm">
                        <option value="academic">Academic</option>
                        <option value="sports">Sports</option>
                        <option value="cultural">Cultural</option>
                        <option value="meeting">Meeting</option>
                        <option value="holiday">Holiday</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary btn-sm">Add Event</button></div>
        </form>
    </div>
</div>

<?php foreach ($events as $e): ?>
<!-- Edit Modal -->
<div class="modal fade" id="evEditModal<?= $e['id'] ?>">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Event</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?= $e['id'] ?>">
                <div class="mb-2">
                    <label class="form-label small">Event Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-sm" value="<?= htmlspecialchars($e['title']) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Description</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2"><?= htmlspecialchars($e['description']) ?></textarea>
                </div>
                <div class="row mb-2">
                    <div class="col"><label class="form-label small">Date</label><input type="date" name="event_date" class="form-control form-control-sm" value="<?= $e['event_date'] ?>" required></div>
                    <div class="col"><label class="form-label small">Venue</label><input type="text" name="venue" class="form-control form-control-sm" value="<?= htmlspecialchars($e['venue']) ?>"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Event Type</label>
                    <select name="type" class="form-select form-select-sm">
                        <?php foreach (['academic','sports','cultural','meeting','holiday','other'] as $t): ?>
                        <option value="<?= $t ?>" <?= $e['type']==$t?'selected':'' ?>><?= ucfirst($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning btn-sm">Update</button></div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div class="modal fade" id="evDeleteModal<?= $e['id'] ?>">
    <div class="modal-dialog modal-sm">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small">Delete event <strong><?= htmlspecialchars($e['title']) ?></strong>?</div>
            <div class="modal-footer">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $e['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
