<?php
 $servername = "localhost";
 $username = "root";
 $password = "";
 $dbname = "ikastetxea";

 $conn = new mysqli($servername,$username,$password,$dbname);

 if($conn->connect_error){
    die("errorea konexioa egitean".$conn->connect_error);
 }
?>