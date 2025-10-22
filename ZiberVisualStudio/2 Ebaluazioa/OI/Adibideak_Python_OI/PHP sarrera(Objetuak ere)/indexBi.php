<?php
    require "Persona.php";

    echo  "Sartu zure izena: ";
    $izena = trim(fgets(STDIN)); //teklatutik irakurri

    echo  "Sartu zure abizena: ";
    $abizena = trim(fgets(STDIN)); //teklatutik irakurri

    echo  "Sartu zure adina : ";
    $adina = trim(fgets(STDIN)); // Karaktere katea
    $adina = (int)$adina; // Parseatu

    echo  "\nZure izena:" .$izena; 
    echo  "\nZure adina:" .$adina; 

    $persona1 = new Persona($izena, $abizena, $adina);


    echo "Izen dena: ".$persona1->nombreCompleto();
    //echo "\n\n".$persona1->getNombre();
/*
    echo "\n Sartu izen berria: ";
    $izenBi = trim(fgets(STDIN)); //teklatutik irakurri
    $persona1->setNombre($izenBi);

    echo "\n".$persona1->getNombre();*/

    /*
    printCaracteristicas($persona1);
    echo "\n";

    function printCaracteristicas($persona1)
    {
        echo "\nZure datuak: ". $persona1->nombreCompleto();
        
        //echo $persona1->getNombre();
    }

    if($persona1->getEdad()<18){
        echo "Adin txikikoa zara";
    }
    else{
        echo "Adin nagusikoa zara";
    }
    echo "\n";
*/

/*
    //For-a rekorridu
    for($i=0; $i<5; $i++){
        echo $i;
        echo "\n";
    }
    echo "\n";
*/





/*
    //Zenbat aldiz rekorritzeko begira
    for($i=0; $i<=$persona1->getEdad(); $i++){
        echo $i;
        echo "\n";
    }*/
/*
    //Objetuak sortu
    $persona2 = new Persona("izen1", "a", 10);
    $persona3 = new Persona("izen2", "b", 20);
    $persona4 = new Persona("izen3", "c", 30);







    //Array bat sortu
    $pertsonak = [$persona2,$persona3,$persona4];
*/
/*
    echo $pertsonak[0]->nombreCompleto();

    echo $persona2->nombreCompleto();
*/
/*
$i = 0;
while ($i < 5) {
    echo $i;  
    $i++;
}
switch ($i) {
    case 0:
        echo "i es igual a 0";
        break;
    case 1:
        echo "i es igual a 1";
        break;
    case 2:
        echo "i es igual a 2";
        break;
}



    //Array-a rekorritu
    foreach ($pertsonak as $pertsona) {
        echo $pertsona->getApellido();
        echo "\n";
    }
*/

?>
