<?php
include 'db.php';

$conn->query("UPDATE users SET
name='$_POST[name]',
email='$_POST[email]',
phone='$_POST[phone]',
position='$_POST[position]'
WHERE id=$_POST[id]");
?>