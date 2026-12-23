<?php

include("connection.php");

if(isset($_POST["submit"]))
{
    $title = $_POST["title"];
    $description = $_POST["description"];
    $due_date = $_POST["due_date"];

    $sql = "INSERT INTO tasks(title, description, due_date, status)
    VALUES('$title', '$description', '$due_date', 'Pending')";

    $result = mysqli_query($conn, $sql);

    if($result)
    {
        echo "Task added successfully";
        header("refresh:2; url=index.php");
    }
    else
    {
        echo "Task not added";
    }
}

?>