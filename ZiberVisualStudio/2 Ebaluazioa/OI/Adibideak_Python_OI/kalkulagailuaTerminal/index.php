<?php 
    require "eragiketak.php";
    $menua=1;

    while($menua!=0){
        echo "***************MENUA***************\n";
        echo "* 1- Gehiketa                     *\n";
        echo "* 2- Kenketa                      *\n";
        echo "* 3- Biderketa                    *\n";
        echo "* 4- Zatiketa                     *\n";
        echo "* 0- Irten                        *\n";
        echo "***********************************\n";
        $menua = trim(fgets(STDIN));
        $menua = (int)$menua;

        if($menua!=0){
            //Zenbakiak eskuratu
            echo "Sartu lehen zenbakia: ";
            $zbn1 = trim(fgets(STDIN));
            $zbn1 = (int)$zbn1;
            echo "Sartu bigarren zenbaka: ";
            $zbn2 = trim(fgets(STDIN));
            $zbn2 = (int)$zbn2;
        }


        $eragiketa=new Eragiketak();

        switch($menua){
            case 0:{
                echo "Agur!";
                break;
            }
            case 1:{
                echo "Gehiketa";
                $eragiketa->gehiketa($zbn1,$zbn2);
                break;
            }
            case 2:{
                echo "Kenketa";
                kenketa();
                break;
            }
            case 3:{
                echo "Biderketa";
                biderketa();
                break;
            }
            case 4:{
                echo "Zatiketa";
                zatiketa();
                break;
            }
        }
    }
?>