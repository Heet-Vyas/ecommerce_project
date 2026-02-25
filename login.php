<?php
session_start();
include 'includes/db.php';

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $pass  = $_POST['pass'];

    $q = mysqli_query($con,"SELECT * FROM user WHERE email='$email'");

    if(mysqli_num_rows($q) > 0){

        $user = mysqli_fetch_assoc($q);

        if(password_verify($pass, $user['pass'])){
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
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow p-4">

<h3 class="text-center mb-3">Login</h3>

<?php if($error != "") echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST" autocomplete="off">
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="pass" class="form-control mb-3" placeholder="Password" required>

    <button name="login" class="btn btn-dark w-100">
        Login
    </button>
</form>

<hr>

<div class="text-center">
    <a href="register.php" class="btn btn-outline-primary w-100">
        New User? Register Here
    </a>
</div>

</div>
</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
