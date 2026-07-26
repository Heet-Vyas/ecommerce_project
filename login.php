<?php
session_start();
include("includes/db.php");

// If already logged in
if(isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $password = trim($_POST['pass']);

    if(empty($email) || empty($password)){

        $error = "Please enter email and password.";

    }else{

        $query = mysqli_query($con,
        "SELECT * FROM user WHERE email='$email'");

        if(mysqli_num_rows($query) == 1){

            $user = mysqli_fetch_assoc($query);

            if($password == $user['pass']){

                $_SESSION['user'] = $user;

                header("Location: index.php");
                exit();

            }else{
                $error = "Incorrect Password.";
            }

        }else{

            $error = "Email not registered.";

        }

    }

}

include("includes/header.php");
?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-5 col-md-7">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-dark text-white text-center py-4">

<h2 class="mb-0">

Login

</h2>

<p class="mb-0 mt-2">

Welcome Back!

</p>

</div>

<div class="card-body p-4">

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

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
class="form-control"
placeholder="Enter your email"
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
name="pass"
class="form-control"
placeholder="Enter your password"
required>

<button
type="button"
class="btn btn-outline-secondary"
id="togglePassword">

<i id="eyeIcon" class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="text-end mb-3">

<a href="forgot.php" class="text-decoration-none">

Forgot Password?

</a>

</div>

<div class="d-grid">

<button
type="submit"
name="login"
class="btn btn-dark">

Login

</button>

</div>

</form>

<hr>

<div class="text-center">

<p>

Don't have an account?

</p>

<a href="register.php"
class="btn btn-outline-primary w-100">

Create Account

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>