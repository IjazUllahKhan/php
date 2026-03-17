<?php

function greetUser($name = "Guest",$rollNo = 100){
    echo "User name: $name and rollNo: $rollNo \n";
}

echo greetUser();

//echo greetUser("iuk");
echo greetUser($rollNo = 145,$name = "imran");
?>