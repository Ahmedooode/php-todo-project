<?php

    session_start();

    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "todo-php";
    $conn = "";

    $conn = mysqli_connect($db_server ,$db_user, $db_pass,$db_name);


    if(!$conn){
        echo "connect error" . mysqli_connect_error($conn);
    }

if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['title'])){
    $title = htmlspecialchars(htmlentities($_POST['title']));

    // echo $title;

    $sql = "INSERT INTO `tasks`(`title`) VALUES('$title')";
    $result = mysqli_query($conn,$sql);
    // echo mysqli_affected_rows($conn);
    if(mysqli_affected_rows($conn) == 1){
        $_SESSION['success'] =  "data inserted successfully";
    };


    // redirection

    header("location:../design/index.php");

} 

    

