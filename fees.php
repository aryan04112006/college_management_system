<?php
require 'config.php'; require_login(); $page_title='Fees'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $q=$pdo->prepare("INSERT INTO fees(student_id,amount,paid_on,note) VALUES(?,?,?,?)");
 $q->execute([(int)$_POST['student_id'],(float)$_POST['amount'],$_POST['paid_on'],trim($_POST['note'])]); $msg='Payment recorded.';
}
$students=$pdo->query("SELECT id,roll_no,full_name FROM students ORDER BY full_name")->fetchAll();
$payments=$pdo->query("SELECT f.*,s.full_name,s.roll_no FROM fees f JOIN students s ON s.id=f.student_id ORDER BY f.paid_on DESC,f.id DESC")->fetchAll();
require 'header.php';
?>
<?php if($msg): ?><div class="success"><?=$msg?></div><?php endif; ?><div class="panel"><h3>Record fee payment</h3><?php if(!$students): ?><p class="empty">Add students first.</p><?php else: ?><form method="post" class="form-grid"><select name="student_id" required><option value="">Select student</option><?php foreach($students as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['roll_no'].' - '.$s['full_name'])?></option><?php endforeach; ?></select><input type="number" name="amount" min="0.01" step="0.01" placeholder="Amount (₹)" required><input type="date" name="paid_on" value="<?=date('Y-m-d')?>" required><input name="note" placeholder="Payment note"><button class="btn">Save payment</button></form><?php endif; ?></div>
<div class="panel"><h3>Payment history</h3><div class="table-wrap"><table><thead><tr><th>Date</th><th>Roll no.</th><th>Student</th><th>Amount</th><th>Note</th></tr></thead><tbody><?php foreach($payments as $p): ?><tr><td><?=htmlspecialchars($p['paid_on'])?></td><td><?=htmlspecialchars($p['roll_no'])?></td><td><?=htmlspecialchars($p['full_name'])?></td><td>₹<?=number_format($p['amount'],2)?></td><td><?=htmlspecialchars($p['note']??'')?></td></tr><?php endforeach; ?><?php if(!$payments): ?><tr><td colspan="5" class="empty">No payments recorded.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require 'footer.php'; ?>
