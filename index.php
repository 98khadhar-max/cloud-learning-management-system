<?php
session_start();
include 'config.php';

$student_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
$faculty_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM faculty"));
$course_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM courses"));
if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>SmartCampus Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<body>

<div class="container">

<div class="sidebar">

<div class="logo">
🎓Smart<span style="color:#2563eb;">Campus</span>
</div>

<a href="index.php" style="background:#2563eb;">🏠 Dashboard</a>

<a href="students.php">👨‍🎓 Students</a>

<a href="faculty.php">👨‍🏫 Faculty</a>

<a href="courses.php">📚 Courses</a>

<a href="enrollments.php">📝 Enrollments</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="content">

<div class="topbar">

<div class="logo-header">
🎓 SmartCampus
</div>

<div class="admin-profile">
👤 Admin ▼
</div>

</div>
<div class="header">
<h1>Dashboard</h1>
<p>Welcome to SmartCampus Admin Panel</p>
</div>

<div class="cards">

<div class="card student-card">
<div class="icon">👥</div>
<h2><?php echo $student_count; ?></h2>
<p>Students</p>
</div>

<div class="card faculty-card">
<div class="icon">👤</div>
<h2><?php echo $faculty_count; ?></h2>
<p>Faculty</p>
</div>

<div class="card course-card">
<div class="icon">📚</div>
<h2><?php echo $course_count; ?></h2>
<p>Courses</p>
</div>

<div class="card enrollment-card">
<div class="icon">📋</div>
<h2>3</h2>
<p>Enrollments</p>
</div>

</div>

<div class="table-box">

<h2>Recent Enrollments</h2>

<table class="recent-table">

<tr>
<th>ID</th>
<th>Student Name</th>
<th>Course Name</th>
<th>Faculty Name</th>
</tr>

<?php

$result = mysqli_query($conn,
"SELECT * FROM enrollments ORDER BY id DESC LIMIT 3");

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['faculty_name']; ?></td>
</tr>

<?php
}
?>

</table>

</div>

</div>

</div>

<div class="footer-bar">
    © 2026 SmartCampus Learning Management System. All rights reserved.
</div>

</body>
</html>
