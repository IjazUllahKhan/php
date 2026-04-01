<?php

function findFactorial($num){

     $result = $num;
     $num = $num -1;
    while($num >= 1){

        $result = $result*$num;
        $num = $num -1;
    }
    return $result ;
}

echo findFactorial(5);


?>