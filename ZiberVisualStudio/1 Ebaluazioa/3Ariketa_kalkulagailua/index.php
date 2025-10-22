<!DOCTYPE html>
<html lang="en">
<?php require "eragiketa.php"; ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
        if(array_key_exists("gehiketa",$_POST)){
            $zen1 = $_POST["zen1"];
            $zen2 = $_POST["zen2"];
            echo Eragiketak::gehiketa($zen1,$zen2);
        }

        elseif(array_key_exists("kenketa",$_POST)){
            $zen1 = $_POST["zen1"];
            $zen2 = $_POST["zen2"];
            echo Eragiketak::kenketa($zen1,$zen2);
        }

        elseif(array_key_exists("biderketa",$_POST)){
            $zen1 = $_POST["zen1"];
            $zen2 = $_POST["zen2"];
            echo Eragiketak::biderketa($zen1,$zen2);
        }

        elseif(array_key_exists("zatiketa",$_POST)){
            $zen1 = $_POST["zen1"];
            $zen2 = $_POST["zen2"];
            echo Eragiketak::zatiketa($zen1,$zen2);
        }

        
    ?>
    <form method="post">
        <input type="number" name="zen1" required>
        <input type="number" name="zen2" required>
        <br>
        <input type="submit" name="gehiketa" value=" + ">
        <input type="submit" name="kenketa" value=" - ">
        <input type="submit" name="biderketa" value=" * ">
        <input type="submit" name="zatiketa" value=" / ">

    </form>
</body>
</html>