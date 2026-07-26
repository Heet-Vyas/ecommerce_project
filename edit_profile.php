<?php
session_start();

include("includes/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$message = "";

if(isset($_POST['update'])){

    $name  = mysqli_real_escape_string($con, trim($_POST['name']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $address = mysqli_real_escape_string($con, trim($_POST['address']));
    $phone = mysqli_real_escape_string($con, trim($_POST['phone']));

    $uid = $user['user_id'];

    // Check if email already exists
    $check = mysqli_query($con,
    "SELECT * FROM user
    WHERE email='$email'
    AND user_id!='$uid'");

    if(mysqli_num_rows($check) > 0){

        $message = "<div class='alert alert-danger'>
                        Email already exists.
                    </div>";

    }else{

        mysqli_query($con,
        "UPDATE user SET

        user_name='$name',
        email='$email',
        addres='$address',
        phone='$phone'

        WHERE user_id='$uid'");

        // Update Session
        $_SESSION['user']['user_name'] = $name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['addres'] = $address;
        $_SESSION['user']['phone'] = $phone;

        $user = $_SESSION['user'];

        $message = "<div class='alert alert-success'>
                        Profile Updated Successfully.
                    </div>";

    }

}

include("includes/header.php");
?>

<div class="container my-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

<h3 class="mb-0">

Edit Profile

</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Full Name

</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($user['user_name']); ?>"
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
value="<?php echo htmlspecialchars($user['email']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Address

</label>

<textarea
name="address"
class="form-control"
rows="3"
required><?php echo htmlspecialchars($user['addres']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Phone Number

</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($user['phone']); ?>"
pattern="[0-9]{10}"
required>

</div>

<div class="d-grid">

<button
type="submit"
name="update"
class="btn btn-success">

Update Profile

</button>

</div>

</form>

<hr>

<a href="profile.php" class="btn btn-secondary w-100">

← Back to Profile

</a>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>