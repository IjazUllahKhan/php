<?php

$host = "localhost";

$user = "root";

$password = "";

$database = "session_login_system";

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