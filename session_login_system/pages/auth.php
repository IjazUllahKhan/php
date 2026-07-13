<?php

if(isset($_SESSION['variable']['user_email']))
{
    echo "Cookie Found: " . $_SESSION['user_email'];
}
else
{
    echo "session Not Found";
}

?>
<?php
error_reporting(E_ALL);

ini_set('display_errors', 1);

session_start();

// include '../includes/db.php';

$message = "";


# REGISTER SYSTEM

if(isset($_POST['register'])){

$name = $_POST['name'];

$email = $_POST['email'];

$password = $_POST['password'];

if(
empty($name) ||
empty($email) ||
empty($password)
){

$message = "All Fields Required";

}else{

$checkEmail = "SELECT * FROM users
WHERE email='$email'";

$checkResult = mysqli_query(
$conn,
$checkEmail
);

if(mysqli_num_rows($checkResult)>0){

$message = "Email Already Exists";

}else{

$insert = "INSERT INTO users(
name,
email,
password
)

VALUES(
'$name',
'$email',
'$password'
)";

if(mysqli_query($conn,$insert)){

$message = "Account Created Successfully";

}else{

$message = "Registration Failed";

}

}

}

}

# LOGIN SYSTEM

if(isset($_POST['login'])){

$email = $_POST['email'];

$password = $_POST['password'];

$query = "SELECT * FROM users
WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

$_SESSION['user_email'] = $email;

header("location:dashboard.php");

}else{

$message = "Invalid Email or Password";

}

}

?>
<!DOCTYPE html>
<html>

<head>

<title>Session Authentication</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow p-4 auth-card">

<h2 class="text-center mb-4">

Session Authentication System

</h2>

<?php

if($message!=""){

echo "<div class='alert alert-info'>$message</div>";

}

?>

<ul class="nav nav-tabs mb-4">

<li class="nav-item">

<button
class="nav-link active"
data-bs-toggle="tab"
data-bs-target="#login">

Login

</button>

</li>

<li class="nav-item">

<button
class="nav-link"
data-bs-toggle="tab"
data-bs-target="#register">

Create Account

</button>

</li>

</ul>

<div class="tab-content">

<!-- LOGIN TAB -->

<div class="tab-pane fade show active"
id="login">

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control">

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control">

</div>

<button type="submit"
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

<!-- REGISTER TAB -->

<div class="tab-pane fade"
id="register">

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input type="text"
name="name"
class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control">

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control">

</div>

<button type="submit"
name="register"
class="btn btn-success w-100">

Create Account

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>