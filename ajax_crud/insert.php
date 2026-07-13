<?php
include 'db.php';

$conn->query("INSERT INTO users (name,email,phone,position)
VALUES ('$_POST[name]','$_POST[email]','$_POST[phone]','$_POST[position]')");
?>