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
🎓 SmartCampus
</div>

<a href="index.php">🏠 Dashboard</a>

<a href="students.php">👨‍🎓 Students</a>

<a href="faculty.php">👨‍🏫 Faculty</a>

<a href="courses.php">📚 Courses</a>

<a href="enrollments.php">📝 Enrollments</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="content">

<div class="header">
<h1>Dashboard</h1>
<p>Welcome to SmartCampus Admin Panel</p>
</div>

<div class="cards">

<div class="card">
<h2><?php echo $student_count; ?></h2>
<p>Students</p>
</div>

<div class="card">
<h2><?php echo $faculty_count; ?></h2>
<p>Faculty</p>
</div>

<div class="card">
<h2><?php echo $course_count; ?></h2>
<p>Courses</p>
</div>

<div class="card">
<h2>3</h2>
<p>Enrollments</p>
</div>

</div>

<div class="table-box">

<h2>SmartCampus Dashboard</h2>

<p>
Cloud Learning Management System deployed on AWS EC2 with PHP and MariaDB.
</p>

</div>

</div>

</div>

<div class="footer-bar">
© 2026 SmartCampus. All rights reserved.
</div>

</body>
</html>
