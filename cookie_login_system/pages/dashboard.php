<?php

if(!isset($_COOKIE['user_email'])){

header("location:auth.php");

}

?>
<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<a class="navbar-brand">

Authentication System

</a>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</nav>

<div class="container mt-5">

<div class="card shadow p-5 dashboard-card">

<h1>

Welcome

<?php

echo $_COOKIE['user_email'];

?>

</h1>

<p>

You are successfully logged in.

</p>

</div>

</div>

</body>
</html>