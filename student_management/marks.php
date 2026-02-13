<?php
include("config.php");

if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];

    mysqli_query($conn, "INSERT INTO marks (student_id,subject,marks)
                         VALUES ('$student_id','$subject','$marks')");
    echo "Marks Added!";
}

$students = mysqli_query($conn, "SELECT * FROM students");
?>

<h2>Add Marks</h2>

<form method="POST">
Student:
<select name="student_id">
<?php while($s = mysqli_fetch_assoc($students)){ ?>
<option value="<?php echo $s['id']; ?>">
<?php echo $s['name']; ?>
</option>
<?php } ?>
</select><br><br>

Subject: <input type="text" name="subject"><br><br>
Marks: <input type="number" name="marks"><br><br>

<input type="submit" name="submit" value="Add Marks">
</form>

<br><a href="dashboard.php">Back</a>
