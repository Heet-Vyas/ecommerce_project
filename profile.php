<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("includes/db.php");
include("includes/header.php");

$user = $_SESSION['user'];
?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-primary text-white text-center py-4">

<i class="bi bi-person-circle display-1"></i>

<h2 class="mt-3 mb-0">

My Profile

</h2>

</div>

<div class="card-body p-5">

<div class="row mb-4">

<div class="col-md-4 fw-bold">

Full Name

</div>

<div class="col-md-8">

<?php echo htmlspecialchars($user['user_name']); ?>

</div>

</div>

<hr>

<div class="row mb-4">

<div class="col-md-4 fw-bold">

Email Address

</div>

<div class="col-md-8">

<?php echo htmlspecialchars($user['email']); ?>

</div>

</div>

<hr>

<div class="row mb-4">

<div class="col-md-4 fw-bold">

Phone Number

</div>

<div class="col-md-8">

<?php echo htmlspecialchars($user['phone']); ?>

</div>

</div>

<hr>

<div class="row mb-4">

<div class="col-md-4 fw-bold">

Address

</div>

<div class="col-md-8">

<?php echo htmlspecialchars($user['addres']); ?>

</div>

</div>

<hr>

<div class="row mb-4">

<div class="col-md-4 fw-bold">

User ID

</div>

<div class="col-md-8">

#<?php echo $user['user_id']; ?>

</div>

</div>

<div class="text-center mt-5">

<a href="edit_profile.php" class="btn btn-primary me-2 mb-2">

<i class="bi bi-pencil-square"></i>

Edit Profile

</a>

<a href="change_password.php" class="btn btn-warning me-2">
    <i class="bi bi-key-fill"></i>
    Change Password
</a>

<a href="user-dashboard.php" class="btn btn-secondary mb-2">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>