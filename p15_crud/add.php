<?php
include 'db.php';

if (isset($_POST['btn_add'])) {

    // Escape input (basic security)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);

    // Simple query
    $sql = "INSERT INTO users (name, email, phone, position)
            VALUES ('$name', '$email', '$phone', '$position')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>