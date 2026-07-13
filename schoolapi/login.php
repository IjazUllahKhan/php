<?php
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = $connection->query($sql);

if($result->num_rows > 0){
    echo "success";
}else{
    echo "failed";
}
?>
