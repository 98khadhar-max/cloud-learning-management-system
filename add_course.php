<?php
include 'config.php';

if(isset($_POST['submit']))
{
    $course_name = $_POST['course_name'];
    $course_code = $_POST['course_code'];
    $faculty_name = $_POST['faculty_name'];

    mysqli_query($conn,
    "INSERT INTO courses(course_name,course_code,faculty_name)
    VALUES('$course_name','$course_code','$faculty_name')");

    header("Location:courses.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Course</title>

<style>
body{
font-family:Arial;
background:#f2f2f2;
}

.form-box{
width:400px;
margin:100px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

input{
width:100%;
padding:10px;
margin:10px 0;
}

button{
width:100%;
padding:10px;
background:#1877f2;
color:white;
border:none;
}
</style>

</head>

<body>

<div class="form-box">

<h2>Add Course</h2>

<form method="POST">

<input type="text"
name="course_name"
placeholder="Course Name"
required>

<input type="text"
name="course_code"
placeholder="Course Code"
required>

<input type="text"
name="faculty_name"
placeholder="Faculty Name"
required>

<button type="submit" name="submit">
Add Course
</button>

</form>

</div>

</body>
</html>
