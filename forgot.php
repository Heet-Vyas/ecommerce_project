<?php
session_start();

include("includes/db.php");
include("includes/header.php");

$message = "";

if(isset($_POST['reset'])){

    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $newPassword = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if(empty($email) || empty($newPassword) || empty($confirmPassword)){

        $message = "<div class='alert alert-danger'>
                        All fields are required.
                    </div>";

    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $message = "<div class='alert alert-danger'>
                        Invalid email address.
                    </div>";

    }
    elseif(strlen($newPassword) < 6){

        $message = "<div class='alert alert-warning'>
                        Password must be at least 6 characters.
                    </div>";

    }
    elseif($newPassword != $confirmPassword){

        $message = "<div class='alert alert-danger'>
                        Passwords do not match.
                    </div>";

    }
    else{

        $check = mysqli_query($con,
        "SELECT * FROM user WHERE email='$email'");

        if(mysqli_num_rows($check) == 1){

        mysqli_query($con,
        "UPDATE user
        SET pass='$newPassword'
        WHERE email='$email'");

            $message = "<div class='alert alert-success'>
                            Password reset successfully.
                            <br><br>
                            <a href='login.php' class='btn btn-success btn-sm'>
                                Login Now
                            </a>
                        </div>";

        }else{

            $message = "<div class='alert alert-danger'>
                            Email is not registered.
                        </div>";

        }

    }

}
?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-5">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-primary text-white text-center">

<h3>

Forgot Password

</h3>

</div>

<div class="card-body p-4">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Email Address

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter Registered Email"
required>

</div>

<div class="mb-3">

<label class="form-label">

New Password

</label>

<input
type="password"
name="new_password"
class="form-control"
placeholder="Enter New Password"
required>

</div>

<div class="mb-3">

<label class="form-label">

Confirm Password

</label>

<input
type="password"
name="confirm_password"
class="form-control"
placeholder="Confirm Password"
required>

</div>

<div class="d-grid">

<button
type="submit"
name="reset"
class="btn btn-primary">

Reset Password

</button>

</div>

</form>

<hr>

<div class="text-center">

<a href="login.php">

← Back to Login

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>