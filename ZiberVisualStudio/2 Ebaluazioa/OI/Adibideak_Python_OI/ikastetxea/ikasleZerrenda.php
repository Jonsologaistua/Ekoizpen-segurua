<?php
    include "konexioa.php"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ikasleen zerrenda</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Izena</th>
            <th>Abizena</th>
            <th>Adina</th>
            <th>NAN</th>
            <th>Eguneratu</th>
            <th>Ezabatu</th>
        </tr>

        <?php
            //kontsulta
            $sql = "SELECT id,izena,abizena,adina,nan FROM ikasleak";

            //Query-a exekutatu
            $result = $conn->query($sql);

            //Erregistroak badaude
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                        echo "<td>".$row["id"]."</td>";
                        echo "<td>".$row["izena"]."</td>";
                        echo "<td>".$row["abizena"]."</td>";
                        echo "<td>".$row["adina"]."</td>";
                        echo "<td>".$row["nan"]."</td>";
                        echo "<td><a href='ikasleaEguneratu.php?id=".$row['id']. "'><img src='update.png' width='20'> </a></td>";
                        echo "<td><a href='ezabatu.php?id=".$row['id']. "'><img src='delete.png' width='20'> </a></td>";
                    echo "</tr>";
                }
            } else{
                echo "<tr><td>Ez da ikaslerik jaso</td></tr>";
            }
        
            //konexioa itxi
            $conn->close();
        ?>

    </table>
</body>
</html>