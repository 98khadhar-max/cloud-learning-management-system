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
<title>Cloud Learning Management System</title>

<style>

body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6f9;
}

.navbar{
    background:#007bff;
    color:white;
    padding:20px;
    text-align:center;
    font-size:28px;
    font-weight:bold;
    position:relative;
}

.subtitle{
    text-align:center;
    margin-top:10px;
    color:#555;
}

.dashboard{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-top:40px;
}

.card{
    width:220px;
    padding:25px;
    background:white;
    border-radius:10px;
    text-align:center;
    box-shadow:0px 3px 10px rgba(0,0,0,0.1);
}

.card h2{
    color:#007bff;
    margin:0;
}

.modules{
    display:flex;
    justify-content:center;
    gap:30px;
    margin-top:50px;
}

.module{
    width:220px;
    padding:25px;
    background:white;
    border-radius:10px;
    text-align:center;
    text-decoration:none;
    color:black;
    box-shadow:0px 3px 10px rgba(0,0,0,0.1);
    transition:0.3s;
}

.module:hover{
    transform:translateY(-5px);
    background:#007bff;
    color:white;
}

.footer{
    text-align:center;
    margin-top:60px;
    padding:20px;
    color:#777;
}
.logout-btn{
    position:absolute;
    top:14px;
    right:20px;
    background:#dc3545;
    color:white;
    padding:7px 10px;
    text-decoration:none;
    border-radius:4px;
    font-size:15px;
}

</style>
</head>

<body>

<div class="navbar">
Cloud Learning Management System
<a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="subtitle">
Hosted on AWS EC2 | Cloud Computing & DevOps Internship 2026
</div>

<div class="dashboard">

<div class="card">
<h2><?php echo $student_count; ?></h2>
<p>Total Students</p>
</div>

<div class="card">
<h2><?php echo $faculty_count; ?></h2>
<p>Total Faculty</p>
</div>

<div class="card">
<h2><?php echo $course_count; ?></h2>
<p>Total Courses</p>
</div>
<div class="card">
<?php
$enrollment_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM enrollments"));
?>

<h2><?php echo $enrollment_count; ?></h2>
<p>Total Enrollments</p>
</div>
</div>

<div class="modules">

<a class="module" href="students.php">
<h3>Students</h3>
<p>Manage Student Records</p>
</a>

<a class="module" href="faculty.php">
<h3>Faculty</h3>
<p>Manage Faculty Records</p>
</a>

<a class="module" href="courses.php">
<h3>Courses</h3>
<p>Course Information</p>
</a>
<a href="enrollments.php" style="text-decoration:none;color:black;">
<div class="card">
<h2>Enrollments</h2>
<p>View Student Course Enrollments</p>
</div>
</a>
</div>

<div class="footer">
Developed by Shaik Khadar Masthan
</div>

</body>
</html>
