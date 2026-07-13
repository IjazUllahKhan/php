<?php 

function hello(){
    echo "Welocme to ";
}

hello();


function fact($n){
    if ($n == 0){
        return 1;
    }
    else{
        return $n * fact($n-1);
    }
}

echo fact(4);

?>