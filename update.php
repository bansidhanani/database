<?php

include("connection.php");

$id = $_GET['id'];

$sql = "SELECT * FROM tasks WHERE id='$id'";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $status = $_POST['status'];

    $sql = "UPDATE tasks SET
    title='$title',
    description='$description',
    due_date='$due_date',
    status='$status'
    WHERE id='$id'";

    $result = mysqli_query($conn, $sql);

    if($result)
    {
        echo "Record updated successfully";
        header("refresh:2; url=index.php");
    }
    else
    {
        echo "Record not updated";
    }
}

?>

<form method="POST">

    Task Title:
    <input type="text" name="title"
    value="<?php echo $row['title']; ?>"><br><br>

    Description:
    <textarea name="description"><?php echo $row['description']; ?></textarea><br><br>

    Due Date:
    <input type="date" name="due_date"
    value="<?php echo $row['due_date']; ?>"><br><br>

    Status:
    <select name="status">
        <option value="Pending"
        <?php if($row['status']=="Pending") echo "selected"; ?>>
        Pending</option>

        <option value="Completed"
        <?php if($row['status']=="Completed") echo "selected"; ?>>
        Completed</option>
    </select><br><br>

    <input type="submit" name="update" value="Update Task">

</form>