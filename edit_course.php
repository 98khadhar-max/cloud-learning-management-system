<?php
include 'config.php';

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM courses WHERE id=$id");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $course_name=$_POST['course_name'];
    $course_code=$_POST['course_code'];
    $faculty_name=$_POST['faculty_name'];

    mysqli_query($conn,
    "UPDATE courses SET
    course_name='$course_name',
    course_code='$course_code',
    faculty_name='$faculty_name'
    WHERE id=$id");

    header("Location:courses.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Course</title>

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
box-shadow:0px 0px 10px gray;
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

<h2>Edit Course</h2>

<form method="POST">

<input type="text"
name="course_name"
value="<?php echo $row['course_name']; ?>"
required>

<input type="text"
name="course_code"
value="<?php echo $row['course_code']; ?>"
required>

<input type="text"
name="faculty_name"
value="<?php echo $row['faculty_name']; ?>"
required>

<button type="submit" name="update">
Update Course
</button>

</form>

</div>

</body>
</html>
