<?php
include 'db.php';
$conn->query("DELETE FROM users WHERE id=$_POST[id]");
?>