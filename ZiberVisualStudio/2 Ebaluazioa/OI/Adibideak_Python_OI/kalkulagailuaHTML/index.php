<?php require("eragiketak.php") ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulagailua</title>
</head>
<body>
<?php
    if(array_key_exists('gehiketa', $_POST)) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        echo Eragiketak::gehiketa($num1,$num2);
    }elseif (array_key_exists('kenketa', $_POST)){
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        echo Eragiketak::kenketa($num1,$num2);
    }elseif (array_key_exists('biderketa', $_POST)){
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        echo Eragiketak::biderketa($num1,$num2);
    }elseif (array_key_exists('zatiketa', $_POST)){
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        echo Eragiketak::zatiketa($num1,$num2);
    }
?>
<form method="post">
    <input type="number" name="num1">
    <input type="number" name="num2">
    <br>
    <input type="submit" name="gehiketa" value="Gehiketa">
    <input type="submit" name="kenketa" value="Kenketa">
    <input type="submit" name="biderketa" value="Biderketa">
    <input type="submit" name="zatiketa" value="Zatiketa">
</form>
</body>
</html>