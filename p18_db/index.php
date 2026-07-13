
<?php 
session_start();
include "includes/db.php";



?>

<!doctype html>

<html> 

<head> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body{
            margin: 20px
        }
    </style>
</head>


<body>

<div class="container">

<div class="row main-box">

<div class="col-md-6">
<div class="card shadow">

<div class=" card-header bg-primary text-white">
    <h3 >Create Account</h3>
</div>

<div class="card-body">

<form action="" method="POST">

<input  type="text"
name="fullname" class="form-control mb-3"
placeholder="FullName">

<input  type="email"
name="email" class="form-control mb-3"
placeholder="Email">

<input  type="password"
name="password" class="form-control mb-3"
placeholder="password">

<button type"submit" name="register" class="btn btn-primary w-100"> Register</button>

</form>
</div>

</div>
</div>



<div class="col-md-6">
<div class="card shadow">

<div class=" card-header bg-success text-white">
    <h3 >Login</h3>
</div>

<div class="card-body">

<form action="" method="POST">



<input  type="email"
name="email" class="form-control mb-3"
placeholder="Email">

<input  type="password"
name="password" class="form-control mb-3"
placeholder="password">

<button type"submit" name="register" class="btn btn-success w-100"> Login</button>

</form>
</div>

</div>
</div>


    
</div>

    
</div>

</body>




</html>