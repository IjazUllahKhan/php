<?php 

    echo "<h1> If-Elseif_else Statement practice</h1> </br>";
    $age = 19;
    echo "age: $age </br>";
    if($age <10){
        echo "You are child";
    }

    elseif($age > 10 && $age < 15){
        echo "You are boy";
    }
    else{
        echo "you are men";
    }


?>