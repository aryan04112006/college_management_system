<?php
require 'config.php'; require_login();
$page_title='Students';
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_student'])) {
 try {
  $q=$pdo->prepare("INSERT INTO students(roll_no,full_name,email,phone,department,semester) VALUES(?,?,?,?,?,?)");
  $q->execute([trim($_POST['roll_no']),trim($_POST['full_name']),trim($_POST['email']),trim($_POST['phone']),trim($_POST['department']),trim($_POST['semester'])]);
  $msg='Student added successfully.';
 } catch(PDOException $e) { $msg='Could not add student. Check that the roll number is unique.'; }
}
if(isset($_GET['delete'])) { $q=$pdo->prepare("DELETE FROM students WHERE id=?"); $q->execute([(int)$_GET['delete']]); header('Location: students.php'); exit; }
$students=$pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
require 'header.php';
?>
<?php if($msg): ?><div class="success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<div class="panel"><h3>Add new student</h3><form method="post" class="form-grid">
<input name="roll_no" placeholder="Roll number" required><input name="full_name" placeholder="Full name" required><input type="email" name="email" placeholder="Email"><input name="phone" placeholder="Phone"><input name="department" placeholder="Department (e.g. IT)" required><input name="semester" placeholder="Semester (e.g. 3)" required><button class="btn" name="add_student">Save student</button></form></div>
<div class="panel"><div class="panel-head"><h3>Student directory</h3><span class="muted"><?=$count=count($students)?> records</span></div><div class="table-wrap"><table><thead><tr><th>Roll no.</th><th>Name</th><th>Email</th><th>Department</th><th>Semester</th><th>Action</th></tr></thead><tbody>
<?php foreach($students as $s): ?><tr><td><?=htmlspecialchars($s['roll_no'])?></td><td><?=htmlspecialchars($s['full_name'])?></td><td><?=htmlspecialchars($s['email']??'')?></td><td><?=htmlspecialchars($s['department'])?></td><td><?=htmlspecialchars($s['semester'])?></td><td><a class="danger-link" onclick="return confirm('Delete this student?')" href="?delete=<?=$s['id']?>">Delete</a></td></tr><?php endforeach; ?>
<?php if(!$students): ?><tr><td colspan="6" class="empty">No student records found.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require 'footer.php'; ?>
