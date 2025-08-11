<?php
session_start();

if (isset($_POST['id']) && isset($_POST['title'])) {
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "todo-php";

    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

    if (!$conn) {
        die("Connection error: " . mysqli_connect_error());
    }

    $id = $_POST['id'];
    $title = $_POST['title'];

    $sql = "UPDATE tasks SET title = '$title' WHERE id = '$id'";
    mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) > 0) {
        $_SESSION['success'] = "Task updated successfully";
    }

    header("Location: ../design/index.php");
}
