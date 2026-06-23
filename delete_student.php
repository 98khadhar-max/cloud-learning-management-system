<?php

include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";

mysqli_query($conn,$sql);

header("Location: students.php");

?>

