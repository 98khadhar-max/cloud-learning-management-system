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
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:400px;
    padding:35px;
    background:white;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

h1{
    margin-bottom:5px;
}

p{
    text-align:center;
    color:#666;
    margin-top:0;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#1d4ed8;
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

<h1 style="text-align:center;color:#2563eb;margin-bottom:5px;">
🎓 SmartCampus
</h1>

<p style="text-align:center;color:#666;margin-top:0;">
Learning Management System
</p>

<h2 style="text-align:center;">
Admin Login
</h2>

<p class="error"><?php echo $msg; ?></p>

<form method="post">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>
