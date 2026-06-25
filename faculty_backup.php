<?php
include 'config.php';
$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM faculty
            WHERE faculty_name LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM faculty";
}

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Faculty</title>
<link rel="stylesheet" href="assets/css/style.css">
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

<div class="container">
<div class="sidebar">

<div class="logo">
🎓Smart<span>Campus</span>
</div>

<a href="index.php">🏠 Dashboard</a>

<a href="students.php">👨‍🎓 Students</a>

<a href="faculty.php" style="background:#2563eb;">👨‍🏫 Faculty</a>

<a href="courses.php">📚 Courses</a>

<a href="enrollments.php">📝 Enrollments</a>

<a href="logout.php">🚪 Logout</a>

</div>
<div class="content">

<div class="table-box">

<h2>Faculty</h2>
<p style="margin-bottom:20px;color:#666;">
Manage faculty records
</p>

<form method="GET" style="margin-bottom:20px;">

<input type="text"
name="search"
placeholder="Search faculty..."
value="<?php echo $search; ?>"
style="padding:10px;width:270px;border:1px solid #ddd;border-radius:6px;">

<button type="submit"
style="padding:10px 18px;background:#2563eb;color:white;border:none;border-radius:6px;">
Search
</button>

</form>
<a href="add_faculty.php"
style="background:#2563eb;color:white;padding:12px 22px;text-decoration:none;border-radius:8px;float:right;margin-bottom:20px;">
+ Add Faculty
</a>

<table class="recent-table">
<tr>
<th style="text-align:center;">ID</th>
<th style="text-align:center;">Name</th>
<th style="text-align:center;">Email</th>
<th style="text-align:center;">Actions</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
<td style="text-align:center;"><?php echo $row['id']; ?></td>
<td style="text-align:center;"><?php echo $row['faculty_name']; ?></td>
<td style="text-align:center;"><?php echo $row['email']; ?></td>
<td style="text-align:center;">
<a href="edit_faculty.php?id=<?php echo $row['id']; ?>" style="background:#2563eb;;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;">Edit</a>

<a href="delete_faculty.php?id=<?php echo $row['id']; ?>"
style="background:red;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;"
onclick="return confirm('Delete this faculty?')">
Delete
</a>
</td>
</tr>
<?php
}
?>

</table>
</div>
</div>

<div class="footer-bar">
© 2026 SmartCampus Learning Management System. All rights reserved.
</div>

</body>
</html>

