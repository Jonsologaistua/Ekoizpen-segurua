<?php
    include "konexioa.php";

    //IDa jaso den ikusi
    if(isset($_GET['id'])){
        $id=intval($_GET['id']);

        //Ikaslearen datuak jasotzeko...
        $sql = "SELECT id,izena,abizena,adina,nan FROM ikasleak WHERE id = ?";

        if($stmt = $conn->prepare($sql)){
            $stmt->bind_param("i",$id);
            $stmt->execute();

            $result = $stmt->get_result();

            //Erregistro bakarra jaso dudan ikusi
            if($result->num_rows==1){
                $row = $result->fetch_assoc();
            }else{
                echo "<script>alert('Ez da ikaslerik aurkitu'); window.location.href='ikasleZerrenda.php';</script>";
            }
        }
    }else{
        echo "<script>alert('Ez da IDrik jaso'); window.location.href='ikasleZerrenda.php';</script>";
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
<h1>Ikasleak eguneratu</h1>
    <form action="eguneratu.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id'] ?>"><br>
        Izena: <input type="text" name="izena" value="<?php echo $row['izena'] ?>" require><br>
        Abizena: <input type="text" name="abizena" value="<?php echo $row['abizena'] ?>" require><br>
        Adina: <input type="text" name="adina" value="<?php echo $row['adina'] ?>" require><br>
        NAN: <input type="text" name="nan" value="<?php echo $row['nan'] ?>" require><br>
        <input type="submit" value="Ikaslea eguneratu">
    </form>
    <br>
    <form action="index.php" method="post">
        <input type="submit" value="Hasierara joan">
    </form>
</body>
</html>