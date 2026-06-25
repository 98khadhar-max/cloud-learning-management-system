<?php
include 'config.php';

$search="";

if(isset($_GET['search']))
{
    $search=$_GET['search'];

    $sql="SELECT * FROM courses
          WHERE course_name LIKE '%$search%'";
}
else
{
    $sql="SELECT * FROM courses";
}

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Courses</title>
<style>
body{
font-family:Arial;
padding:20px;
}
table{
width:100%;
border-collapse:collapse;
}
th{
background:#1877f2;
color:white;
padding:10px;
}
td{
padding:10px;
border:1px solid black;
text-align:center;
}
.btn{
background:green;
color:white;
padding:10px;
text-decoration:none;
border-radius:5px;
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
<h1>Course Records</h1>
<form method="GET">

<input type="text"
name="search"
placeholder="Search Course..."
value="<?php echo $search; ?>"
style="padding:10px;width:250px;">

<button type="submit"
style="padding:10px;background:blue;color:white;border:none;">
Search
</button>

</form>

<br>
<a href="add_course.php" class="btn">Add Course</a>

<br><br>

<table>
<tr>
<th>ID</th>
<th>Course Name</th>
<th>Course Code</th>
<th>Faculty</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['course_code']; ?></td>
<td><?php echo $row['faculty_name']; ?></td>
<td>

<a href="edit_course.php?id=<?php echo $row['id']; ?>"
style="background:blue;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;">
Edit
</a>

<a href="delete_course.php?id=<?php echo $row['id']; ?>"
style="background:red;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;"
onclick="return confirm('Delete this course?')">
Delete
</a>

</td>
</tr>
<?php
}
?>

</table>

</body>
</html>
