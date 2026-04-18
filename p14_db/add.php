<?php  

include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$position = $_POST['position'];

$sql = "insert into users (name, email, phone, position)
values ('$name', 'email','phone','position')";
$conn->query($sql);
header("location: index.php");

?>