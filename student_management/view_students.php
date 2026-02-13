<?php
include("config.php");

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<h2>All Students</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Class</th>
    <th>Phone</th>
    <th>Delete</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['class']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>

</table>

<br><a href="dashboard.php">Back</a>
