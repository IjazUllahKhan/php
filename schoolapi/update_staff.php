<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$department = $_POST['department'];

$sql = "UPDATE staff SET 
        name='$name',
        email='$email',
        phone='$phone',
        department='$department'
        WHERE id='$id'";

if($connection->query($sql)){
    echo "success";
}else{
    echo "failed";
}
?>