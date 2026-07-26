<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("includes/db.php");
include("includes/header.php");

$user = $_SESSION['user'];
$message = "";

if(isset($_POST['change'])){

    $current = trim($_POST['current_password']);
    $new = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    // Check current password
    if($current != $user['pass']){

        $message = "<div class='alert alert-danger'>
                        Current password is incorrect.
                    </div>";

    }
    elseif(strlen($new) < 6){

        $message = "<div class='alert alert-warning'>
                        New password must be at least 6 characters.
                    </div>";

    }
    elseif($new != $confirm){

        $message = "<div class='alert alert-danger'>
                        New password and Confirm Password do not match.
                    </div>";

    }
    else{

        $uid = $user['user_id'];

        $update = mysqli_query($con,
        "UPDATE user
        SET pass='$new'
        WHERE user_id='$uid'");

        if($update){

            // Update session password
            $_SESSION['user']['pass'] = $new;

            $message = "<div class='alert alert-success'>
                            Password changed successfully.
                        </div>";

        }else{

            $message = "<div class='alert alert-danger'>
                            Failed to change password.
                        </div>";

        }

    }

}
?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-warning text-dark text-center py-3">

<h3 class="mb-0">
<i class="bi bi-key-fill"></i>
Change Password
</h3>

</div>

<div class="card-body p-4">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Current Password
</label>

<input
type="password"
name="current_password"
class="form-control"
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
required>

</div>

<div class="d-grid">

<button
type="submit"
name="change"
class="btn btn-warning">

<i class="bi bi-key-fill"></i>

Change Password

</button>

</div>

</form>

<hr>

<div class="text-center">

<a href="profile.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back to Profile

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>