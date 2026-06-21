<?php
require_once dirname(__DIR__) . '/../config/database.php';
require_once dirname(__DIR__) . '/../includes/functions.php';
if (!isLoggedIn()) exit;

$exam_id = intval($_GET['exam_id'] ?? 0);
$enrollment_id = intval($_GET['enrollment_id'] ?? 0);

$exam = fetchSingle($conn, "SELECT * FROM exams WHERE id='$exam_id' AND school_id='$school_id'");
$enroll = fetchSingle($conn, "SELECT e.*, s.id as student_id, CONCAT(s.first_name,' ',s.last_name) as student_name, s.reg_no, s.dob, s.father_name, s.mother_name, s.guardian_name, c.name as class_name, sec.name as section_name, sch.name as school_name, sch.address as school_addr, sch.phone as school_phone, sch.logo as school_logo
    FROM enrollments e
    JOIN students s ON e.student_id=s.id
    JOIN classes c ON e.class_id=c.id
    LEFT JOIN sections sec ON e.section_id=sec.id
    JOIN schools sch ON e.school_id=sch.id
    WHERE e.id='$enrollment_id'");
if (!$exam || !$enroll) exit('Invalid request');

$subjects = fetchAll($conn, "SELECT * FROM subjects WHERE school_id='$school_id' AND class_id='{$enroll['class_id']}' AND status=1 ORDER BY name");
$results = fetchAll($conn, "SELECT * FROM exam_results WHERE enrollment_id='$enrollment_id' AND exam_id='$exam_id'");
$res_map = [];
foreach($results as $r) $res_map[$r['subject_id']] = $r;

$total_obtained = 0; $total_full = 0;
$rows = [];
foreach($subjects as $sub) {
    $ob = floatval($res_map[$sub['id']]['marks_obtained'] ?? 0);
    $fm = floatval($sub['full_mark'] ?? 100);
    $total_obtained += $ob;
    $total_full += $fm;
    $pct = $fm>0 ? round(($ob/$fm)*100,1) : 0;
    $grade = nepalGrade($pct);
    $rows[] = [$sub['name'], $fm, $ob, $pct, $grade['grade'], $grade['gp']];
}
$overall_pct = $total_full>0 ? round(($total_obtained/$total_full)*100,1) : 0;
$overall_grade = nepalGrade($overall_pct);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html><html><head>
<style>
body{font-family:sans-serif;padding:30px;font-size:.8rem;}
.marksheet-wrap{max-width:700px;margin:auto;border:2px solid #1a56db;padding:25px 30px;}
h2{font-size:1.1rem;font-weight:800;text-align:center;margin:0;text-transform:uppercase;}
.school-info{text-align:center;font-size:.75rem;color:#475569;margin:5px 0 15px;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{border:1px solid #333;padding:5px 8px;text-align:center;font-size:.78rem;}
th{background:#1a56db;color:#fff;font-weight:600;}
.subtotal{background:#f1f5f9;font-weight:700;}
.footer{display:flex;justify-content:space-between;margin-top:25px;padding-top:10px;}
.sign-line{width:160px;border-top:1px solid #333;margin-top:30px;text-align:center;font-size:.7rem;padding-top:4px;}
@media print{body{padding:10px;}.marksheet-wrap{border:2px solid #000;}@page{margin:10mm;}}
</style></head><body onload="window.print()">
<div class="marksheet-wrap">
    <h2><?=htmlspecialchars($exam['name'])?></h2>
    <div class="school-info">
        <strong><?=htmlspecialchars($enroll['school_name'])?></strong><br>
        <?=htmlspecialchars($enroll['school_addr'])?> | <?=htmlspecialchars($enroll['school_phone'])?>
    </div>
    <table style="width:auto;margin:0 auto 10px;">
        <tr><td><strong>Student:</strong> <?=htmlspecialchars($enroll['student_name'])?></td><td><strong>Class:</strong> <?=htmlspecialchars($enroll['class_name'])?> <?=$enroll['section_name']?'('.$enroll['section_name'].')':''?></td></tr>
        <tr><td><strong>Reg No:</strong> <?=htmlspecialchars($enroll['reg_no'])?></td><td><strong>Roll No:</strong> <?=htmlspecialchars($enroll['roll_no']??'-')?></td></tr>
    </table>
    <table>
        <thead><tr><th>S.N.</th><th style="text-align:left;">Subject</th><th>Full Mark</th><th>Obtained</th><th>%</th><th>Grade</th><th>GP</th></tr></thead>
        <tbody><?php $sn=1; foreach($rows as $r):?><tr>
            <td><?=$sn++?></td><td style="text-align:left;"><?=htmlspecialchars($r[0])?></td>
            <td><?=$r[1]?></td><td><?=$r[2]?></td><td><?=$r[3]?>%</td>
            <td><?=$r[4]?></td><td><?=$r[5]?></td>
        </tr><?php endforeach;?>
        <tr class="subtotal"><td colspan="2">Total</td><td><?=$total_full?></td><td><?=$total_obtained?></td><td colspan="3"><strong><?=$overall_pct?>%</strong> | Grade: <strong><?=$overall_grade['grade']?></strong> (GP: <?=$overall_grade['gp']?>)</td></tr>
        </tbody>
    </table>
    <p style="margin-top:8px;font-size:.7rem;color:#475569;"><?=$overall_grade['description']?></p>
    <div class="footer">
        <div style="text-align:center;"><div class="sign-line">Class Teacher</div></div>
        <div style="text-align:center;"><div class="sign-line">Exam Controller</div></div>
        <div style="text-align:center;"><div class="sign-line">Principal</div></div>
    </div>
</div>
</body></html>
