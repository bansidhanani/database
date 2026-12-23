<?php

include("connection.php");

$id = $_GET['id'];

$sql = "DELETE FROM tasks WHERE id='$id'";

$result = mysqli_query($conn, $sql);

if($result)
{
    echo "Record deleted successfully";
    header("refresh:2; url=index.php");
}
else
{
    echo "Record not deleted";
}

?>