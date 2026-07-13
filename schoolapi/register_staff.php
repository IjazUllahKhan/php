<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$department = $_POST['department'];

$sql = "INSERT INTO staff (name,email,phone,department)
        VALUES ('$name','$email','$phone','$department')";

if($connection->query($sql)){
    echo "success";
}else{
    echo "failed";
}
?>