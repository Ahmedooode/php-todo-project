<?php

    session_start();

    if(isset($_GET['id'])){
        $db_server = "localhost";
        $db_user = "root";
        $db_pass = "";
        $db_name = "todo-php";
        $conn = "";

        $conn = mysqli_connect($db_server ,$db_user, $db_pass,$db_name);

        
        if(!$conn){
            $_SESSION['errors'] =  "connect error" . mysqli_connect_error($conn);
        }



        $id = $_GET['id'];

        $sql = "SELECT * FROM `tasks` WHERE `id` = '$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($result);


        if(!$row){
             $_SESSION['errors'] = "data not exists";
        }else{
            $sql = "DELETE FROM `tasks` WHERE `id` = '$id'";
            $result = mysqli_query($conn, $sql);
            $_SESSION['success'] = "data deleted successfully";
        }



        

            // REDIRECTION

            header("location:../design/index.php");
        
    }