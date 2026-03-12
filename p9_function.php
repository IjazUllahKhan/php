<?php


function greet(){
    echo "This is greet function \n";
}

greet();


function add($num1,$num2){
    return $num1+$num2;
}

echo add(65,34);



function calAvg($num1,$num2,$num3){
    $avg = ($num1 + $num2 + $num3)/3;
    return $avg;

}
$avg = calAvg(64,76,87);
echo "\n Average: $avg";





?>