<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Management CRUD</title>
    <!-- Practice adding CSS frameworks here -->
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h2>User Management</h2>
        <a href="add.php" class="btn btn-success">Add New User</a>
    </div>
    
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Position</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- PHP logic would go here to loop through database results -->
            <tr>
                <td>1</td>
                <td>John Doe</td>
                <td>john@example.com</td>
                <td>+123456789</td>
                <td>Developer</td>
                <td>
                    <a href="edit.php?id=1" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete.php?id=1" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
