<?php
session_start();
include("includes/db.php");

$errors = [];

if(isset($_POST['register'])){

    $name  = mysqli_real_escape_string($con, trim($_POST['name']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $addr  = mysqli_real_escape_string($con, trim($_POST['addr']));
    $phone = mysqli_real_escape_string($con, trim($_POST['phone']));
    $pass  = $_POST['pass'];
    $cpass = $_POST['cpass'];

    if(empty($name) || empty($email) || empty($addr) || empty($phone) || empty($pass) || empty($cpass)){
        $errors[] = "All fields are required.";
    }

    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[] = "Please enter a valid email.";
    }

    if(strlen($pass) < 6){
        $errors[] = "Password must be at least 6 characters.";
    }

    if($pass != $cpass){
        $errors[] = "Passwords do not match.";
    }

    $check = mysqli_query($con,"SELECT * FROM user WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $errors[] = "Email already registered.";
    }

    if(empty($errors)){

        // $hash = password_hash($pass,PASSWORD_DEFAULT);

        mysqli_query($con,"
        INSERT INTO user
        (
            user_name,
            email,
            addres,
            phone,
            pass
        )
        VALUES
        (
            '$name',
            '$email',
            '$addr',
            '$phone',
            '$hash'
        )
        ");

        $user = mysqli_query($con,"SELECT * FROM user WHERE email='$email'");

        $_SESSION['user'] = mysqli_fetch_assoc($user);

        header("Location:index.php");
        exit();
    }
}
?>

<?php include("includes/header.php"); ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow border-0">

<div class="card-body p-5">

<h2 class="text-center fw-bold mb-4">

Create Account

</h2>

<?php
foreach($errors as $error){
?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php
}
?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Full Name

</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter Full Name"
required>

</div>

<div class="mb-3">

<label class="form-label">

Email

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter Email"
required>

</div>

<div class="mb-3">

<label class="form-label">

Address

</label>

<textarea
name="addr"
class="form-control"
rows="3"
placeholder="Enter Address"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Phone Number

</label>

<input
type="text"
name="phone"
class="form-control"
maxlength="10"
pattern="[0-9]{10}"
placeholder="Enter Mobile Number"
required>

</div>

<div class="mb-3">

<label class="form-label">

Password

</label>

<div class="input-group">

<input
type="password"
name="pass"
id="password"
class="form-control"
placeholder="Enter Password"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="togglePassword('password','eye1')">

<i id="eye1" class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Confirm Password

</label>

<div class="input-group">

<input
type="password"
name="cpass"
id="confirmPassword"
class="form-control"
placeholder="Confirm Password"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="togglePassword('confirmPassword','eye2')">

<i id="eye2" class="bi bi-eye"></i>

</button>

</div>

</div>

<button
type="submit"
name="register"
class="btn btn-success w-100">

Create Account

</button>

</form>

<hr>

<p class="text-center mb-0">

Already have an account?

<a href="login.php">

Login Here

</a>

</p>

</div>

</div>

</div>

</div>

</div>

<script>

function togglePassword(inputId,iconId){

    let input=document.getElementById(inputId);

    let icon=document.getElementById(iconId);

    if(input.type==="password"){

        input.type="text";

        icon.classList.remove("bi-eye");

        icon.classList.add("bi-eye-slash");

    }else{

        input.type="password";

        icon.classList.remove("bi-eye-slash");

        icon.classList.add("bi-eye");

    }

}

</script>

<?php include("includes/footer.php"); ?>