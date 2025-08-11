<?php

// first : Connection

        $db_server = "localhost";
        $db_user = "root";
        $db_pass = "";
        $db_name = "todo-php";
        $conn = "";

        $conn = mysqli_connect($db_server ,$db_user, $db_pass,$db_name);

        mysqli_close($conn);

       
// second: Create tables:

        $conn = mysqli_connect($db_server ,$db_user, $db_pass,$db_name);

        $sql = "CREATE TABLE tasks(

            `id` INT PRIMARY KEY AUTO_INCREMENT,
            `title` VARCHAR(200) NOT NULL
        )";

        $result = mysqli_query($conn, $sql);

        mysqli_close($conn);
?>