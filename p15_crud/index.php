<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD App</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<div class="container">
    <h2>User Management</h2>

    <!-- ADD FORM -->
    <form name="userForm" action="add.php" method="POST" onsubmit="return validateForm()">
        <input type="text" name="name" placeholder="Name">
        <input type="text" name="email" placeholder="Email">
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="position" placeholder="Position">
        <button type="submit" name="btn_add">Add User</button>
    </form>

    <!-- SEARCH -->
    <div class="search-box">
        <form method="GET">
            <input type="text" name="search" placeholder="Search...">
            <button type="submit" >Search</button>
        </form>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Position</th>
            <th>Action</th>
        </tr>

        <?php
        $search = "";
        if (isset($_GET['search'])) {
            $search = $_GET['search'];
            $sql = "SELECT * FROM users WHERE name LIKE '%$search%' OR email LIKE '%$search%'";
        } else {
            $sql = "SELECT * FROM users";
        }

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['position']; ?></td>
            <td class="actions">
                <a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="delete" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>