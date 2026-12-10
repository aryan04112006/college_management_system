<?php require_once 'config.php'; require_login(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>College Management System</title><link rel="stylesheet" href="style.css"></head><body>
<aside class="sidebar"><div class="brand"><span class="brand-mark small">C</span><span>Campus<span class="accent">Desk</span></span></div>
<nav><a href="index.php">▦ Dashboard</a><a href="students.php">♙ Students</a><a href="attendance.php">✓ Attendance</a><a href="fees.php">₹ Fees</a></nav>
<div class="side-bottom"><small>Signed in as <?=htmlspecialchars($_SESSION['username'])?></small><a href="logout.php">↪ Logout</a></div></aside>
<div class="main"><header class="topbar"><div><span class="muted">COLLEGE ADMINISTRATION</span><h2><?=htmlspecialchars($page_title ?? 'Dashboard')?></h2></div><div class="user-pill">● <?=htmlspecialchars($_SESSION['username'])?></div></header><section class="content">
