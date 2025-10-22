<?php
    require "pertsona.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
           
    //Instanciamos un objeto y lo visualizamos
    $persona1 = new Persona("John", "Doe", "33");
    printCaracteristicas($persona1);
    echo "\n";

    function printCaracteristicas($persona1)
    {
        echo 'Nombre completo: '. $persona1->nombreCompleto();
        echo "\n";
        echo $persona1->getEdad();
    }
?>
</body>
</html>

    