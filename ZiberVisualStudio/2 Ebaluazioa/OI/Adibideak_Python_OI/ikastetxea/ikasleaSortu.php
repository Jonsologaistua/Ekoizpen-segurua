<?php
    include "konexioa.php";

    //Formularioko datuak jaso botoian klick egin eta gero
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $izena = $_POST['izena'];
        $abizena = $_POST['abizena'];
        $adina = $_POST['adina'];
        $nan = $_POST['nan'];

        // INSERT INTO sententzia idatzi
        $sql = "INSERT INTO ikasleak (izena,abizena,adina,nan) VALUES ('$izena','$abizena','$adina','$nan')";

        if($conn->query($sql) === TRUE){
            echo "Ikaslea ongi gehitu da";
        }else{
            echo "Ikaslea ez da gehitu".$sql."<br>".$conn->error;
        }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ikasleak sortu</h1>
    <form action="ikasleaSortu.php" method="post">
        Izena: <input type="text" name="izena"><br>
        Abizena: <input type="text" name="abizena"><br>
        Adina: <input type="text" name="adina"><br>
        NAN: <input type="text" name="nan"><br>
        <input type="submit" value="Ikaslea Sortu">
    </form>
    <br>
    <form action="index.php" method="post">
        <input type="submit" value="Hasierara joan">
    </form>

</body>
</html>