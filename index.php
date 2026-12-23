<?php
include("connection.php");

$sql = "SELECT * FROM tasks";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Management</title>
</head>
<body>

<h2>Task Management Application</h2>

<form action="insert.php" method="POST">

    Task Title:
    <input type="text" name="title" required><br><br>

    Description:
    <textarea name="description"></textarea><br><br>

    Due Date:
    <input type="date" name="due_date"><br><br>

    <input type="submit" name="submit" value="Add Task">

</form>

<h2>Task List</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Due Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['due_date']; ?></td>
    <td><?php echo $row['status']; ?></td>

    <td>
        <a href="update.php?id=<?php echo $row['id']; ?>">Update</a>

        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>

<?php
}
?>

</table>

</body>
</html>