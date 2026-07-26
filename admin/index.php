<?php
session_start();
include("includes/db.php");

// If already logged in
if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit();
}

$message = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $query = mysqli_query($con,
        "SELECT * FROM admin
        WHERE admin_email='$email'
        AND admin_pass='$password'");

    if(mysqli_num_rows($query) == 1){

        $admin = mysqli_fetch_assoc($query);

        $_SESSION['admin'] = $admin;

        // Remember Me
        if(isset($_POST['remember'])){

            setcookie("admin_email",$email,time()+86400*30,"/");
            setcookie("admin_password",$password,time()+86400*30,"/");

        }else{

            setcookie("admin_email","",time()-3600,"/");
            setcookie("admin_password","",time()-3600,"/");

        }

        header("Location: dashboard.php");
        exit();

    }else{

        $message = "Invalid Email or Password!";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/admin.css">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center align-items-center vh-100">

<div class="col-lg-5 col-md-7">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body p-5">

<div class="text-center mb-4">

<i class="bi bi-shield-lock-fill text-primary" style="font-size:55px;"></i>

<h2 class="fw-bold mt-3">
Admin Login
</h2>

<p class="text-muted">
Login to manage your store
</p>

</div>

<?php if($message!=""){ ?>

<div class="alert alert-danger alert-dismissible fade show">

<?php echo $message; ?>

<button class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Email Address
</label>

<input
type="email"
name="email"
class="form-control form-control-lg"
placeholder="Enter Email"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<div class="input-group">

<input
type="password"
id="password"
name="password"
class="form-control form-control-lg"
placeholder="Enter Password"
required>

<button
type="button"
class="btn btn-outline-secondary"
id="togglePassword">

<i id="eyeIcon" class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="form-check mb-4">

<input
class="form-check-input"
type="checkbox"
name="remember"
id="remember">

<label
class="form-check-label"
for="remember">

Remember Me

</label>

</div>

<button
type="submit"
name="login"
class="btn btn-primary w-100 btn-lg">

<i class="bi bi-box-arrow-in-right"></i>

 Login

</button>

</form>

<hr>

<div class="text-center">

<a href="../index.php" class="text-decoration-none">

<i class="bi bi-arrow-left"></i>

Back to Website

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/css/js/admin.js"></script>

</body>
</html>