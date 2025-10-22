<?php
    //Konexioa egin
    include "konexioa.php";

    //IDa jaso bada ikusi
    if(isset($_GET['id'])){

        //SQL Injection saiesteko
        $id = intval($_GET['id']);

        //SQL sententzia idatzi
        $sql="DELETE FROM ikasleak WHERE id = ?";

        //Sententzia prestatu
        if($stmt = $conn->prepare($sql)){
            $stmt->bind_param("i",$id);
            
            //Sententzia ongi exekutatzen bada
            if($stmt->execute()){
                echo "<script>alert('Ikaslea ongi ezabatu da'); window.location.href='ikasleZerrenda.php';</script>";
            }else{
                echo "<script>alert('Ez da ikaslerik ezabatu'); window.location.href='ikasleZerrenda.php';</script>";
            }
        }else{
            echo "Errorea gertatu da prestatzezrako orduan: ".$conn->error;
        }

    }else{
        //IDa ez bada jasotzen 
        echo "<script>alert('IDa ez da jaso.'); window.location.href='ikasleZerrenda.php';</script>";
    }
?>