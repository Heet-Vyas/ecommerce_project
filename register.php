<?php
session_start();
include 'includes/db.php';

$errors = [];
$success = "";

if(isset($_POST['register'])){

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $addr  = trim($_POST['addr']);
    $phone = trim($_POST['phone']);
    $pass  = $_POST['pass'];
    $cpass = $_POST['cpass'];

    // Validation
    if(empty($name) || empty($email) || empty($addr) || empty($phone) || empty($pass)){
        $errors[] = "All fields are required.";
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid email format.";
    }

    if(strlen($pass) < 6){
        $errors[] = "Password must be at least 6 characters.";
    }

    if($pass !== $cpass){
        $errors[] = "Passwords do not match.";
    }

    // Check duplicate email
    $check = mysqli_query($con,"SELECT * FROM user WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $errors[] = "Email already registered.";
    }

    // If no errors
    if(empty($errors)){

        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        mysqli_query($con,"INSERT INTO user(user_name,email,addres,phone,pass)
        VALUES('$name','$email','$addr','$phone','$hashed_pass')");

        // Auto Login Immediately
        $user = mysqli_query($con,"SELECT * FROM user WHERE email='$email'");
        $_SESSION['user'] = mysqli_fetch_assoc($user);

        header("Location: index.php");
        exit();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow p-4">

<h3 class="text-center mb-3">Create Account</h3>

<?php
if(!empty($errors)){
    foreach($errors as $e){
        echo "<div class='alert alert-danger'>$e</div>";
    }
}
?>

<form method="POST" autocomplete="off">
    <input name="name" class="form-control mb-3" placeholder="Full Name" required>

    <input name="email" type="email" class="form-control mb-3" placeholder="Email" required>

    <input name="addr" class="form-control mb-3" placeholder="Address" required>

    <input name="phone" pattern="[0-9]{10}" class="form-control mb-3" placeholder="10 Digit Phone" required>

    <input name="pass" type="password" class="form-control mb-3" placeholder="Password (min 6 chars)" required>

    <input name="cpass" type="password" class="form-control mb-3" placeholder="Confirm Password" required>

    <button name="register" class="btn btn-success w-100">
        Register & Login
    </button>
</form>

</div>
</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
