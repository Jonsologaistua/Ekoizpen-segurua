<?php
    include "konexioa.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Datuak gehitzeko formularioa</h1>
    <form action="/action_page.php">
      <label>Izena:</label>
        <input type="text" name="izena"><br>
      <label>Abizena:</label>
        <input type="text" name="abizena"><br>
      <label>Adina</label>
        <input type="text" name="adina"><br>
      <label>nan</label>
        <input type="text" name="nan"><br>
        <input type="submit" value="IkasleaGehitu.php">

    </form>
    <?php
        $izena = $_POST['izena'];
        $abizena = $_POST['abizena'];
        $adina = $_POST['adina'];
        $nan = $_POST['nan'];
        
        $sql ="INSERT INTO `ikaslea` (`Izena`, `Abizena`, `Adina`, `nan`) VALUES ($izena,$abizena,$adina,$nan); ";

                ?>
</body>
</html>