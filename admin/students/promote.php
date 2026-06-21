<?php
$page_title = 'Promote Students';
require_once dirname(__DIR__) . '/../includes/admin_header.php';

$current_year = getCurrentAcademicYear($conn, $school_id);
$cy_id = $current_year ? $current_year['id'] : 0;
$classes = fetchAll($conn, "SELECT * FROM classes WHERE school_id='$school_id' AND status=1 ORDER BY grade_level ASC");
$all_years = fetchAll($conn, "SELECT * FROM academic_years WHERE school_id='$school_id' AND status=1 ORDER BY start_date DESC");

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['promote'])) {
    $from_class_id=intval($_POST['from_class_id']); $to_class_id=intval($_POST['to_class_id']);
    $to_year_id=intval($_POST['to_year_id']); $student_ids=$_POST['student_ids']??[];
    if(count($student_ids)>0){
        foreach($student_ids as $stu_id){
            $stu_id=intval($stu_id);
            $old=fetchSingle($conn,"SELECT id FROM enrollments WHERE student_id='$stu_id' AND academic_year_id='$cy_id' AND class_id='$from_class_id'");
            if($old) query($conn,"UPDATE enrollments SET status='promoted' WHERE id='{$old['id']}'");
            $exists=fetchSingle($conn,"SELECT id FROM enrollments WHERE student_id='$stu_id' AND academic_year_id='$to_year_id'");
            if(!$exists) query($conn,"INSERT INTO enrollments(student_id,class_id,academic_year_id,status) VALUES('$stu_id','$to_class_id','$to_year_id','active')");
        }
        setFlash('success',count($student_ids).' students promoted!');
    }
    redirect('promote.php');
}
$from_class_id=intval($_GET['from']??0);
$students_list=[];
if($from_class_id && $cy_id){
    $students_list=fetchAll($conn,"SELECT s.*,e.roll_no FROM students s JOIN enrollments e ON s.id=e.student_id WHERE e.class_id='$from_class_id' AND e.academic_year_id='$cy_id' AND e.status='active' ORDER BY e.roll_no ASC");
}
?>
<div class="form-card">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <select name="from" class="form-select" onchange="this.form.submit()">
                <option value="">Select Current Class</option>
                <?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=$from_class_id==$c['id']?'selected':''?>><?='Class '.htmlspecialchars($c['name'])?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto"><a href="promote.php" class="btn btn-outline-secondary btn-sm">Clear</a></div>
    </form>
    <?php if($from_class_id && count($students_list)>0): ?>
    <form method="POST">
        <input type="hidden" name="from_class_id" value="<?=$from_class_id?>">
        <div class="row g-2 mb-3">
            <div class="col-md-4"><select name="to_class_id" class="form-select" required><?php foreach($classes as $c): ?><option value="<?=$c['id']?>"><?='Class '.htmlspecialchars($c['name'])?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><select name="to_year_id" class="form-select" required><?php foreach($all_years as $y): ?><option value="<?=$y['id']?>" <?=$y['is_current']?'disabled':''?>><?=htmlspecialchars($y['year_name'])?></option><?php endforeach; ?></select></div>
        </div>
        <table class="table table-hover">
            <thead><tr><th><input type="checkbox" onchange="document.querySelectorAll('.sc').forEach(e=>e.checked=this.checked)"></th><th>Roll</th><th>Name</th><th>Reg No</th></tr></thead>
            <tbody><?php foreach($students_list as $s): ?><tr><td><input type="checkbox" name="student_ids[]" value="<?=$s['id']?>" class="sc"></td><td><?=htmlspecialchars($s['roll_no']??'-')?></td><td><?=htmlspecialchars($s['first_name'].' '.$s['last_name'])?></td><td><?=htmlspecialchars($s['reg_no'])?></td></tr><?php endforeach; ?></tbody>
        </table>
        <button type="submit" name="promote" class="btn btn-warning">Promote Selected</button>
    </form>
    <?php elseif($from_class_id): ?><div class="alert alert-info">No active students in this class.</div><?php endif; ?>
</div>
<?php require_once dirname(__DIR__) . '/../includes/admin_footer.php'; ?>
