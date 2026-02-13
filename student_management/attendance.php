<?php
include("config.php");

if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    mysqli_query($conn, "INSERT INTO attendance (student_id,date,status)
                         VALUES ('$student_id','$date','$status')");
    echo "Attendance Marked!";
}

$students = mysqli_query($conn, "SELECT * FROM students");
?>

<h2>Mark Attendance</h2>

<form method="POST">
Student:
<select name="student_id">
<?php while($s = mysqli_fetch_assoc($students)){ ?>
<option value="<?php echo $s['id']; ?>">
<?php echo $s['name']; ?>
</option>
<?php } ?>
</select><br><br>

Date: <input type="date" name="date"><br><br>

Status:
<select name="status">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select><br><br>

<input type="submit" name="submit" value="Submit">
</form>

<br><a href="dashboard.php">Back</a>
