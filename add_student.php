<?php
include 'config.php';

if(isset($_POST['submit']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];

    $sql="INSERT INTO students(student_name,email)
          VALUES('$name','$email')";

    mysqli_query($conn,$sql);

    header("Location: students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<style>
body{
font-family:Arial;
background:#f4f4f4;
}

.container{
width:400px;
margin:100px auto;
background:white;
padding:20px;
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
background:#007bff;
color:white;
border:none;
}
</style>
</head>

<body>

<div class="container">
<h2>Add Student</h2>

<form method="post">
<input type="text" name="name" placeholder="Student Name" required>

<input type="email" name="email" placeholder="Email" required>

<button type="submit" name="submit">Add Student</button>
</form>

</div>

</body>
</html>
