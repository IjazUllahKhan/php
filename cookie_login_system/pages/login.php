<?php

include '../includes/db.php';

$message = "";

if(isset($_POST['login'])){

$email = $_POST['email'];

$password = $_POST['password'];

if(empty($email) || empty($password)){

$message = "All Fields Required";

}else{

$query = "SELECT * FROM users
WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

setcookie(
"user_email",
$email,
time()+86400
);

header("location:dashboard.php");

}else{

$message = "Invalid Email or Password";

}

}

}

?>
<!DOCTYPE html>
<html>

<head>

<title>Cookie Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4 login-card">

<h2 class="text-center mb-4">

Cookie Login System

</h2>

<?php

if($message!=""){

echo "<div class='alert alert-danger'>$message</div>";

}

?>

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

</div>

</div>

</div>

</body>
</html>