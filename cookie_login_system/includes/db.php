<?php

$host = "localhost";

$user = "root";

$password = "";

$database = "cookie_login_system";

$conn = mysqli_connect(
$host,
$user,
$password,
$database
);

if(!$conn){

die("Database Connection Failed");

}

?>