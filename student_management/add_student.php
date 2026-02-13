<?php
include("config.php");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $class = $_POST['class'];
    $phone = $_POST['phone'];

    $query = "INSERT INTO students (name,email,class,phone)
              VALUES ('$name','$email','$class','$phone')";
    mysqli_query($conn,$query);

    echo "Student Added Successfully!";
}
?>

<h2>Add Student</h2>

<form method="POST">
Name: <input type="text" name="name" required><br><br>
Email: <input type="email" name="email" required><br><br>
Class: <input type="text" name="class" required><br><br>
Phone: <input type="text" name="phone" required><br><br>

<input type="submit" name="submit" value="Add Student">
</form>

<br><a href="dashboard.php">Back</a>
