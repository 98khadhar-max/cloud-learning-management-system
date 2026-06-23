<?php
include 'config.php';

$msg="";

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql="SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0)
    {
    session_start();
    $_SESSION['admin']=$username;
    header("Location:index.php");
    exit();
    }
    else
    {
        $msg="Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
font-family:Arial;
background:#f4f4f4;
}

.container{
width:350px;
margin:100px auto;
padding:20px;
background:white;
border-radius:10px;
box-shadow:0 0 10px gray;
}

input{
width:100%;
padding:10px;
margin:10px 0;
box-sizing:border-box;
}

button{
width:100%;
padding:10px;
background:#007bff;
color:white;
border:none;
box-sizing:border-box;
cursor:pointer;
}

h2{
text-align:center;
}

.error{
color:red;
text-align:center;
}
</style>
</head>

<body>

<div class="container">

<h2>Admin Login</h2>

<p class="error"><?php echo $msg; ?></p>

<form method="post">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>
