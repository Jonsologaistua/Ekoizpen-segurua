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
    <h1>Ikaslea zerrenda</h1>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Izena</th>
                <th>Abizena</th>
                <th>Adina</th>
                <th>NAN</th>
            </tr>
                <?php
                    $sql ="SELECT * FROM ikaslea";

                    $result = $conn->query($sql);

                    if($result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                            echo "<tr>";
                            echo "<td>".$row["ID"]."</td>";
                            echo "<td>".$row["Izena"]."</td>";
                            echo "<td>".$row["Abizena"]."</td>";
                            echo "<td>".$row["Adina"]."</td>";
                            echo "<td>".$row["nan"]."</td>";
                            echo "</tr>";
                        }
                    }
                ?>
            

        </table>
</body>
</html>