<?php
include 'config.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];

    $name = $_POST['name'];

    mysqli_query($conn,
    "UPDATE students
    SET student_name='$name', email='$email'
    WHERE id=$id");

    header("Location: students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>

<style>
body{
font-family:Arial;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.container{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
width:400px;
}

h2{
text-align:center;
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
cursor:pointer;
}
</style>
</head>

<body>

<div class="container">

<h2>Edit Student</h2>

<form method="post">

<input type="text"
name="name"
value="<?php echo $row['student_name']; ?>"
required>

<input type="email"
name="email"
value="<?php echo $row['email']; ?>"
required>

<button type="submit" name="update">
Update Student
</button>

</form>

</div>

</body>
</html>
