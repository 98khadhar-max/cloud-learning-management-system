<?php
include 'config.php';

if(isset($_GET['search']) && $_GET['search']!='')
{
    $search=$_GET['search'];

    $result=mysqli_query(
        $conn,
        "SELECT * FROM students
        WHERE student_name LIKE '%$search%'
        OR email LIKE '%$search%'"
    );
}
else
{
    $result=mysqli_query(
        $conn,
        "SELECT * FROM students"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.page-card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.page-title h2{
    margin:0;
}

.page-title p{
    color:#666;
    margin-top:5px;
}

.add-btn{
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:6px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f3f4f6;
    color:#111827;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
}

.edit-btn{
    background:#2563eb;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:4px;
}

.delete-btn{
    background:#ef4444;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:4px;
}
table{
    text-align:center;
}

th{
    text-align:center;
}

td{
    text-align:center;
}
</style>

</head>
<body>

<div class="container">

<div class="sidebar">

<div class="logo">
🎓 Smart<span>Campus</span>
</div>

<a href="index.php">🏠 Dashboard</a>
<a href="students.php" style="background:#2563eb;">👨‍🎓 Students</a>
<a href="faculty.php">👨‍🏫 Faculty</a>
<a href="courses.php">📚 Courses</a>
<a href="enrollments.php">📝 Enrollments</a>
<a href="logout.php">🚪 Logout</a>

</div>

<div class="content">

<div class="topbar">

<div class="logo-header">
🎓 SmartCampus
</div>

<div class="admin-profile">
👤 Admin
</div>

</div>

<div class="page-card">

<div class="page-header">

<div class="page-title">
<h2>Students</h2>
<p>Manage student records</p>
</div>

<a href="add_student.php" class="add-btn">
+ Add Student
</a>

</div>
<form method="GET" style="margin-bottom:20px;">

<input type="text"
name="search"
placeholder="Search student..."
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"
style="padding:10px;width:250px;border:1px solid #ccc;border-radius:6px;">

<button type="submit"
style="background:#2563eb;color:white;border:none;padding:10px 15px;border-radius:6px;">
Search
</button>

</form>
<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>

<a class="edit-btn"
href="edit_student.php?id=<?php echo $row['id']; ?>">
✏ Edit
</a>

<a class="delete-btn"
href="delete_student.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this student?')">
🗑 Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<div class="footer-bar">
© 2026 SmartCampus Learning Management System. All rights reserved.
</div>

</div>

</div>

</body>
</html>
