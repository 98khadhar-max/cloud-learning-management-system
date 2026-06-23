<?php
$conn = new mysqli("localhost","campususer","campus123","smartcampus");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}
?>
