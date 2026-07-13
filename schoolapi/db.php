<?php
$connection = new mysqli("localhost","root","","school");

if($connection->connect_error){
    die("Connection Failed");
}
?>