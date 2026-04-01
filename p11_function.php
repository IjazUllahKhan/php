<?php


function findMax($nums){
    $max = $nums[0];
    foreach($nums as $num){
        if($max < $num){
           $max = $num; 
        }
    }
    return $max;

}

function findMin($nums){
    $max = $nums[0];
    foreach($nums as $num){
        if($max > $num){
           $max = $num; 
        }
    }
    return $max;

}

// $result = $num ;

$nums = array(12,43,53,45,34,35,53,63,66,37,77,32);

// foreach($nums as $num){
//     echo $num , " \n";
// }
// echo count($nums)


echo "maxNumber: ", findMax($nums),"\n";
echo "MinNumber: ",findMin($nums);

?>