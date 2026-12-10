<?php
require 'config.php'; require_login();
$page_title = 'Dashboard';
$total = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$present = (int)$pdo->query("SELECT COUNT(*) FROM attendance WHERE attendance_date=CURDATE() AND status='Present'")->fetchColumn();
$fees = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM fees")->fetchColumn();
$recent = $pdo->query("SELECT * FROM students ORDER BY id DESC LIMIT 5")->fetchAll();
require 'header.php';
?>
<div class="welcome"><div><h1>Welcome back, <?=htmlspecialchars($_SESSION['username'])?> 👋</h1><p>Here's what's happening at your college today.</p></div><a class="btn" href="students.php">＋ Add student</a></div>
<div class="stats"><article class="stat"><span>Total students</span><strong><?=$total?></strong><small>Registered students</small></article><article class="stat"><span>Present today</span><strong><?=$present?></strong><small>Attendance marked</small></article><article class="stat"><span>Fees collected</span><strong>₹<?=number_format($fees,2)?></strong><small>Total recorded payments</small></article></div>
<div class="panel"><div class="panel-head"><h3>Recently added students</h3><a href="students.php">View all →</a></div>
<?php if(!$recent): ?><p class="empty">No students yet. Add your first student to get started.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Roll no.</th><th>Name</th><th>Department</th><th>Semester</th></tr></thead><tbody><?php foreach($recent as $s): ?><tr><td><?=htmlspecialchars($s['roll_no'])?></td><td><?=htmlspecialchars($s['full_name'])?></td><td><?=htmlspecialchars($s['department'])?></td><td><?=htmlspecialchars($s['semester'])?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<?php require 'footer.php'; ?>
