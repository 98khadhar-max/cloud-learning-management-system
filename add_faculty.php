<?php
include 'config.php';

if(isset($_POST['add']))
{
    $faculty_name = $_POST['faculty_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($conn,
    "INSERT INTO faculty(faculty_name,email,password)
    VALUES('$faculty_name','$email','$password')");

    header("Location: faculty.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Faculty</title>
<style>
body{
font-family:Arial;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.form-box{
background:white;
padding:30px;
width:400px;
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
background:green;
color:white;
border:none;
}
</style>
</head>
<body>

<div class="form-box">
<h2>Add Faculty</h2>

<form method="POST">

<input type="text"
name="faculty_name"
placeholder="Faculty Name"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button type="submit" name="add">
Add Faculty
</button>

</form>

</div>

</body>
</html>
