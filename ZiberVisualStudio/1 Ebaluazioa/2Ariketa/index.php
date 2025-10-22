
    <?php 
        
    require "kalkulua.php";

        echo "sartu zenakia 1: ";
        $zen1 = trim(fgets(STDIN));
        $zen1 = (int)$zen1;

         echo "sartu zenakia 2:";
        $zen2 = trim(fgets(STDIN));
        $zen2 = (int)$zen2;

        $eragiketak = new Kalkulagailua($zen1, $zen2);
        $eragiketak->gehiketa();
        $eragiketak->kenketa();    
    ?>
