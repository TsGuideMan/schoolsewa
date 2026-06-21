<?php
$page_title = 'Homework / Assignments';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$class_id = $_GET['class_id'] ?? '';
$subject_id = $_GET['subject_id'] ?? '';
$where = "h.school_id='$school_id'";
if ($class_id) $where .= " AND h.class_id='$class_id'";
if ($subject_id) $where .= " AND h.subject_id='$subject_id'";

$homework = fetchAll($conn, "SELECT h.*, c.name as class_name, s.name as subject_name, t.first_name as teacher_name,
    (SELECT COUNT(*) FROM homework_submissions WHERE homework_id=h.id) as sub_count,
    (SELECT COUNT(*) FROM homework_submissions WHERE homework_id=h.id AND status='graded') as graded_count
    FROM homework h JOIN classes c ON h.class_id=c.id JOIN subjects s ON h.subject_id=s.id
    LEFT JOIN teachers t ON h.teacher_id=t.id WHERE $where ORDER BY h.created_at DESC");
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY name");
$subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND status=1 ORDER BY name");
?>
<div class="table-container">
    <div class="table-header">
        <h5><i class="fas fa-book me-2"></i>Homework & Assignments (<?= count($homework) ?>)</h5>
        <a href="add.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New Homework</a>
    </div>
    <form method="GET" class="d-flex gap-2 p-2 bg-light rounded-2 mb-2 flex-wrap">
        <select name="class_id" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()"><option value="">All Classes</option><?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$class_id==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?></select>
        <select name="subject_id" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()"><option value="">All Subjects</option><?php foreach($subjects as $s): ?><option value="<?=$s['id']?>" <?=$subject_id==$s['id']?'selected':''?>><?=htmlspecialchars($s['name'])?></option><?php endforeach; ?></select>
    </form>
    <table class="table table-sm table-hover">
        <thead><tr><th>Title</th><th>Class</th><th>Subject</th><th>Due Date</th><th>Max Marks</th><th>Submissions</th><th>Actions</th></tr></thead>
        <tbody><?php foreach($homework as $h): ?><tr>
            <td><strong><?=htmlspecialchars($h['title'])?></strong></td>
            <td><?=htmlspecialchars($h['class_name'])?></td>
            <td><?=htmlspecialchars($h['subject_name'])?></td>
            <td><small><?=$h['due_date']?bsDate($h['due_date']):'-'?></small></td>
            <td><?=$h['max_marks']?:'-'?></td>
            <td><span class="badge bg-info"><?=$h['sub_count']?> submitted</span> <span class="badge bg-success"><?=$h['graded_count']?> graded</span></td>
            <td><a href="view.php?id=<?=$h['id']?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a> <a href="grade.php?id=<?=$h['id']?>" class="btn btn-sm btn-outline-success"><i class="fas fa-check"></i></a></td>
        </tr><?php endforeach; ?></tbody>
    </table>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
