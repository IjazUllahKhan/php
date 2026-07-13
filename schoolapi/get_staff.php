<?php
include 'db.php';

$result = $connection->query("SELECT * FROM staff");

$staff = array();

while($row = $result->fetch_assoc()){
    $staff[] = $row;
}

echo json_encode($staff);
?>