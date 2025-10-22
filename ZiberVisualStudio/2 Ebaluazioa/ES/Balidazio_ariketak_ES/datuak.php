<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $izena = ($_POST['izena']);
    $abizena = htmlspecialchars($_POST['abizena']);
    $adina = ($_POST['adina']);
    $email = ($_POST['email']);
    $nan = ($_POST['nan']);

#DATUAK BALIDATU:

        #str_replace

            $izena = str_replace('a', '4', $izena);

        #karaktera utzak zahieztu

            if (empty($_POST["izena"])) {

                echo "izen bat behar da";
                $izena_ona = false;
            } else {
                $izena_ona = true;
            }

        #Zanitazioa    

            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);    

        #Balidazioa

            $adina = filter_var($_POST["adina"],FILTER_VALIDATE_INT);

            if ($adina !== false) {
                echo "Adina ondo dago: $adina. <br>";
            } else {
                echo "Adina ez dago ondo. <br>";
            }
        
        #Preg_mach

            if (preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
                echo "Email ondo dago.<br>";
                $email_ona = true;
            } else {
                echo "Email ez dago ondo.<br>";
                $email_ona = false;
            }

            if (preg_match("/^[0-9A-Z]+$/", $nan)) {
                echo "NAN ondo dago.<br>";
                $nan_ona = true;
            } else {
                echo "NAN ez dago ondo.<br>";
                $nan_ona = false;
            }



#DATUAK GORDE:

    if ($email_ona && $nan_ona && $izena_ona) {
        $lerroa = "Izena: $izena | Abizena: $abizena | Adina: $adina | Email: $email | NAN: $nan" . PHP_EOL;
        file_put_contents("datuak.txt", $lerroa, FILE_APPEND | LOCK_EX);
        echo "<strong>Datuak gorde dira fitxategian.</strong><br>";
    } else {
        echo "<strong>Datu batzuk ez dira baliozkoak, ez dira gorde.</strong><br>";
    }
}
?>
