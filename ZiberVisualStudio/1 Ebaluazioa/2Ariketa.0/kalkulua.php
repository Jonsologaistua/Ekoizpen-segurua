<?php

class Kalkulagailua

    {
        //atributuak sortu
        public $emaitza=0;

        //
        public function __construct($zen1, $zen2){
                    $this->zen1 = $zen2;
                    $this->zen2 = $zen2;
                }
        //
        function gehiketa(){
                    $this->emaitza= $this->zen1 + $this->zen2;
                    echo"Gehiketa" . $this->emaitza;
                    echo "/n";
                }

        function kenketa(){
                    $this->emaitza= $this->zen1 - $this->zen2;
                    echo"Kenketa" . $this->emaitza;
                    echo "/n";
                }
        
        
        function biderketa(){
                    $this->emaitza= $this->zen1 * $this->zen2;
                    echo"Kenketa" . $this->emaitza;
                    echo "\n";
                }
        
        function zatiketa(){
                    $this->emaitza= $this->zen1 / $this->zen2;
                    echo"Kenketa" . $this->emaitza;
                    echo "\n";
                }

}
?>
