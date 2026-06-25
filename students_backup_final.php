<?php
include 'config.php';

if(isset($_GET['search']) && $_GET['search'] != '')
{
    $search = $_GET['search'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM students
         WHERE student_name LIKE '%$search%'
         OR email LIKE '%$search%'"
    );
}
else
{
    $result = mysqli_query(
        $conn,
        "SELECT * FROM students"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartCampus - Students</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body{
font-family:Arial;
padding:20px;
}
table{
width:80%;
border-collapse:collapse;
}
th,td{
border:1px solid black;
padding:10px;
text-align:center;
}
th{
background:#007bff;
color:white;
}
</style>
</head>
<body>

<div class="topbar">

<div class="logo-header">
🎓 SmartCampus
</div>

<div class="admin-profile">
👤 Admin
</div>

</div>
<div style="margin-bottom:20px;">

<a href="index.php" style="background:#007bff;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Dashboard</a>

<a href="students.php" style="background:#28a745;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Students</a>

<a href="faculty.php" style="background:#17a2b8;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Faculty</a>

<a href="courses.php" style="background:#ffc107;color:black;padding:10px 15px;text-decoration:none;border-radius:5px;">Courses</a>

<a href="enrollments.php" style="background:#6f42c1;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Enrollments</a>

<a href="logout.php" style="background:red;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Logout</a>

</div>
<h2>Student Records</h2>
<div style="padding:20px;">
<form method="GET" style="margin-bottom:20px;">
    <input type="text"
           name="search"
           placeholder="Search student..."
           value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"
           style="padding:8px;width:250px;">

    <button type="submit"
            style="padding:8px;background:blue;color:white;border:none;">
        Search
    </button>
</form>

<a href="add_student.php" style="
background:#28a745;
color:white;
padding:10px 15px;
text-decoration:none;
border-radius:5px;
display:inline-block;
margin-bottom:15px;">
Add Student
</a>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>
<a href="edit_student.php?id=<?php echo $row['id']; ?>"
style="background:blue;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;margin-right:5px;">
Edit
</a>

<a href="delete_student.php?id=<?php echo $row['id']; ?>"
style="background:red;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;"
onclick="return confirm('Delete this student?')">
Delete
</a>
</td>
</tr>
<?php
}
?>

</table>
</div>
<div class="footer-bar">
© 2026 SmartCampus Learning Management System. All rights reserved.
</div>
</body>
</html>
