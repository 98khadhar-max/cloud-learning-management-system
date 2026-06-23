<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM faculty WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: faculty.php");
exit();
?>
