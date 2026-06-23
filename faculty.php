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

<div style="margin-bottom:20px;">

<a href="index.php" style="background:#007bff;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Dashboard</a>

<a href="students.php" style="background:#28a745;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Students</a>

<a href="faculty.php" style="background:#17a2b8;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Faculty</a>

<a href="courses.php" style="background:#ffc107;color:black;padding:10px 15px;text-decoration:none;border-radius:5px;">Courses</a>

<a href="enrollments.php" style="background:#6f42c1;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Enrollments</a>

<a href="logout.php" style="background:red;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">Logout</a>

</div>
<h2>Faculty Records</h2>
<form method="GET" style="margin-bottom:15px;">
<input type="text"
name="search"
placeholder="Search faculty..."
value="<?php echo $search; ?>"
style="padding:8px;">

<button type="submit"
style="padding:8px;background:blue;color:white;border:none;">
Search
</button>
</form>
<a href="add_faculty.php"
style="background:green;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin-bottom:15px;
display:inline-block;">
Add Faculty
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
<td><?php echo $row['faculty_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>
<a href="edit_faculty.php?id=<?php echo $row['id']; ?>" style="background:blue;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;">Edit</a>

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

</body>
</html>

