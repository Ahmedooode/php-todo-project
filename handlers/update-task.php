<?php

        session_start();

        if(isset($_GET['id'])){
            $db_server = "localhost";
            $db_user = "root";
            $db_pass = "";
            $db_name = "todo-php";
            $conn = "";

            $conn = mysqli_connect( $db_server, $db_user, $db_pass, $db_name);

                
            if(!$conn){
                $_SESSION['errors'] =  "connect error" . mysqli_connect_error($conn);
            }

            $id = $_GET['id'];
            

            $sql = "SELECT * FROM tasks WHERE id = '$id' LIMIT 1";

            $result = mysqli_query($conn, $sql);
            $task = mysqli_fetch_assoc($result);   

            if(!$task){
                die("Task not found");
            }


        }