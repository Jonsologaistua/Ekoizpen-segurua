<?php

    class Eragiketak{

        public $zbn1=0;
        public $zbn2=0;
        public $resultado=0;
        
        function gehiketa($zbn1,$zbn2){
        
            $resultado = $zbn1 + $zbn2;
            echo "Emaitza:".$resultado."\n";
        }
        
        function kenketa($zbn1,$zbn2){
            $resultado = $zbn1 - $zbn2;
            echo "Emaitza:".$resultado."\n";
        }
        
        function biderketa($zbn1,$zbn2){
            $resultado = $zbn1 * $zbn2;
            echo "Emaitza:".$resultado."\n";
        }
        
        function zatiketa($zbn1,$zbn2){
            $resultado = $zbn1 / $zbn2;
            echo "Emaitza:".$resultado."\n";
        }
    }

?>