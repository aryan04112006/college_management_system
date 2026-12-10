<?php
require 'config.php'; require_login(); $page_title='Attendance'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $date=$_POST['attendance_date']??date('Y-m-d');
 foreach(($_POST['status']??[]) as $sid=>$status){
  if(in_array($status,['Present','Absent'],true)){
   $q=$pdo->prepare("INSERT INTO attendance(student_id,attendance_date,status) VALUES(?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status)");
   $q->execute([(int)$sid,$date,$status]);
  }
 }
 $msg='Attendance saved.';
}
$date=$_GET['date']??date('Y-m-d');
$students=$pdo->prepare("SELECT s.id,s.roll_no,s.full_name,a.status FROM students s LEFT JOIN attendance a ON a.student_id=s.id AND a.attendance_date=? ORDER BY s.roll_no");
$students->execute([$date]); $rows=$students->fetchAll(); require 'header.php';
?>
<?php if($msg): ?><div class="success"><?=$msg?></div><?php endif; ?><div class="panel"><form method="get" class="inline-form"><label>Attendance date</label><input type="date" name="date" value="<?=htmlspecialchars($date)?>"><button class="btn secondary">Load</button></form><form method="post"><input type="hidden" name="attendance_date" value="<?=htmlspecialchars($date)?>"><div class="table-wrap"><table><thead><tr><th>Roll no.</th><th>Student</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $s): ?><tr><td><?=htmlspecialchars($s['roll_no'])?></td><td><?=htmlspecialchars($s['full_name'])?></td><td><select name="status[<?=$s['id']?>]"><option value="Present" <?=$s['status']==='Present'?'selected':''?>>Present</option><option value="Absent" <?=$s['status']==='Absent'?'selected':''?>>Absent</option></select></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="3" class="empty">Add students before marking attendance.</td></tr><?php endif; ?></tbody></table></div><button class="btn" style="margin-top:18px">Save attendance</button></form></div>
<?php require 'footer.php'; ?>
