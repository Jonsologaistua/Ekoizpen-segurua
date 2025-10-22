<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "ikastetxea";

    //konexioa egin
    $conn = new mysqli($servername,$username,$password,$dbname);

    if($conn->connect_error){
        die("Errorea konexioan: ".$conn->connect_error);
    }
?>