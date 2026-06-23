<?php
include 'config.php';

$result = mysqli_query($conn,"SELECT * FROM enrollments");
?>

<!DOCTYPE html>
<html>
<head>
<title>Enrollments</title>

<style>
body{
    font-family:Arial;
    margin:30px;
}

h2{
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#007bff;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border:1px solid #ccc;
    text-align:center;
}
</style>

</head>
<body>

<div style="margin-bottom:20px;">

<a href="index.php" style="background:#007bff;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Dashboard</a>

<a href="students.php" style="background:#28a745;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Students</a>

<a href="faculty.php" style="background:#17a2b8;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Faculty</a>

<a href="courses.php" style="background:#ffc107;color:black;padding:10px 15px;text-decoration:none;border-radius:5px;">Courses</a>

<a href="enrollments.php" style="background:#6f42c1;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Enrollments</a>

<a href="logout.php" style="background:red;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Logout</a>

</div>
<h2>Enrollment Records</h2>

<table>

<tr>
<th>ID</th>
<th>Student Name</th>
<th>Course Name</th>
<th>Faculty Name</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['faculty_name']; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>
