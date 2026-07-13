<?php
include 'db.php';

$id = $_POST['id'];

$sql = "DELETE FROM staff WHERE id='$id'";

if($connection->query($sql)){
    echo "success";
}else{
    echo "failed";
}
?>