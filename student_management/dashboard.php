<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['admin']; ?></h2>

<a href="add_student.php">Add Student</a> |
<a href="view_students.php">View Students</a> |
<a href="attendance.php">Attendance</a> |
<a href="marks.php">Marks</a> |
<a href="logout.php">Logout</a>

</body>
</html>
