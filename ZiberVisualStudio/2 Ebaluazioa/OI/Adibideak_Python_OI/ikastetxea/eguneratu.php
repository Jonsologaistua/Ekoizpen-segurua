<?php 
    include "konexioa.php";

    //Formularioko datuak jaso
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id = intval($_POST['id']);
        $izena = $_POST['izena'];
        $abizena = $_POST['abizena'];
        $adina = intval($_POST['adina']);
        $nan = $_POST['nan'];

        //Kontsulta prestatu
        $sql = "UPDATE ikasleak  SET izena = ?, abizena=?, adina=?,nan=? WHERE id = ?";

        //Sententzia pestatu
        if($stmt = $conn->prepare($sql)){
            //Parametroak enlazatu
            $stmt->bind_param("ssisi",$izena,$abizena,$adina,$nan,$id);

            //Kontsulta exekutatu
            if($stmt->execute()){
                echo "<script>alert('Ikaslea ongi eguneratu da da'); window.location.href='ikasleZerrenda.php';</script>";
            }
            else{
                echo "<script>alert('Errorea eguneratzeko orduan'); window.location.href='ikasleZerrenda.php';</script>";
            }

            //sententzia itxi
            $stmt->close();
        }else{
            echo "errorea gertatu da prestatzerako orduan".$conn->error;
        }
        $conn->close();
    }

?>