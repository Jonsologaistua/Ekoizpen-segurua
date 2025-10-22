
    <?php 
        
    require "kalkulua.php";

        //menua

        $menua=1;

        WHILE($menua=!0){
        echo"\n";
        echo"------menua-----";
        echo"\n";
        echo"- 1. Gehiketa  -";
        echo"\n";
        echo"- 2. Kenketa   -";
        echo"\n";
        echo"- 3. Biderketa -";
        echo"\n";
        echo"- 4. Zatiketa  -"; 
        echo"\n";
        echo"- 5. Atera     -"; 
        echo"\n";       
        echo"----------------";
        echo"\n";     
        echo "sartu eragiketa mota: ";
        //menuko zenbakia
        $zen = trim(fgets(STDIN));
        $zen = (int)$zen;

        if($menua!=0){

            //zenabakiak sartu
            echo "sartu zenbakia 1: ";
            $zen1 = trim(fgets(STDIN));
            $zen1 = (int)$zen1;

            echo "sartu zenbakia 2:";
            $zen2 = trim(fgets(STDIN));
            $zen2 = (int)$zen2;
        }
        
        $eragiketak = new Kalkulagailua($zen1, $zen2);
        $eragiketak->gehiketa();
        $eragiketak->kenketa();    

        }

    ?>
