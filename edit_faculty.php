<?php
include 'config.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM faculty WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $faculty_name = $_POST['faculty_name'];
    $email = $_POST['email'];

    mysqli_query($conn,
    "UPDATE faculty SET
    faculty_name='$faculty_name',
    email='$email'
    WHERE id=$id");

    header("Location: faculty.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Faculty</title>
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
background:blue;
color:white;
border:none;
}
</style>
</head>
<body>

<div class="form-box">
<h2>Edit Faculty</h2>

<form method="POST">

<input type="text"
name="faculty_name"
value="<?php echo $row['faculty_name']; ?>"
required>

<input type="email"
name="email"
value="<?php echo $row['email']; ?>"
required>

<button type="submit" name="update">
Update Faculty
</button>

</form>

</div>

</body>
</html>
