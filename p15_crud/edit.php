<?php
include 'db.php';

// Check ID
if (!isset($_GET['id'])) {
    die("Invalid Request");
}

// Secure ID (basic)
$id = intval($_GET['id']);

// Fetch user data
$result = $conn->query("SELECT * FROM users WHERE id=$id");

if ($result->num_rows == 0) {
    die("User not found");
}

$row = $result->fetch_assoc();

// Update user
if (isset($_POST['updateBtn'])) {

    // Basic security
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);

    $sql = "UPDATE users SET 
            name='$name',
            email='$email',
            phone='$phone',
            position='$position'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">

    <script>
        function validateForm() {
            let name = document.forms["userForm"]["name"].value;
            let email = document.forms["userForm"]["email"].value;

            if (name === "" || email === "") {
                alert("Name and Email are required");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Edit User</h2>

    <form name="userForm" method="POST" onsubmit="return validateForm()">

        <input type="text" name="name"
               value="<?php echo htmlspecialchars($row['name']); ?>"
               placeholder="Name">

        <input type="email" name="email"
               value="<?php echo htmlspecialchars($row['email']); ?>"
               placeholder="Email">

        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($row['phone']); ?>"
               placeholder="Phone">

        <input type="text" name="position"
               value="<?php echo htmlspecialchars($row['position']); ?>"
               placeholder="Position">
        
        <button type="submit" name="updateBtn">Update User</button>

        <a href="index.php" style="margin-left:10px;">⬅ Back</a>

    </form>
</div>

</body>
</html>