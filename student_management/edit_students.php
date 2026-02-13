<?php
include("config.php");

$id=$_GET['id'];
$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE id=$id"));

if(isset($_POST['update'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $class=$_POST['class'];
    $phone=$_POST['phone'];

    mysqli_query($conn,"UPDATE students SET 
    name='$name',
    email='$email',
    class='$class',
    phone='$phone'
    WHERE id=$id");

    header("Location:view_students.php");
}
?>

<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Student</h2>

<form method="POST">
<input type="text" name="name" value="<?php echo $data['name']; ?>"><br>
<input type="email" name="email" value="<?php echo $data['email']; ?>"><br>
<input type="text" name="class" value="<?php echo $data['class']; ?>"><br>
<input type="text" name="phone" value="<?php echo $data['phone']; ?>"><br>
<input type="submit" name="update" value="Update">
</form>

</body>
</html>
