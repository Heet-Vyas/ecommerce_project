<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("db.php");

// Cart Count
$cart_count = 0;

if(isset($_SESSION['user'])){

    $uid = $_SESSION['user']['user_id'];

    $cart = mysqli_query($con,
    "SELECT * FROM cart
    WHERE user_id='$uid'
    AND stat='cart'");

    $cart_count = mysqli_num_rows($cart);

}
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Men's Footwear Store</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

<div class="container">

<a
class="navbar-brand fw-bold"
href="index.php">

<i class="bi bi-bag-fill"></i>

Men's Footwear

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="navbarNav">

<!-- Search -->

<form
class="d-flex mx-auto"
action="search.php"
method="GET">

<input
class="form-control me-2"
type="search"
name="q"
placeholder="Search Products..."
required>

<button
class="btn btn-warning">

<i class="bi bi-search"></i>

</button>

</form>

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">

<a
class="nav-link"
href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="products.php">

Products

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="about.php">

About

</a>

</li>

<?php if(isset($_SESSION['user'])){ ?>

<li class="nav-item">

<a
class="nav-link position-relative"
href="cart.php">

<i class="bi bi-cart3"></i>

Cart

<?php if($cart_count>0){ ?>

<span
class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

<?php echo $cart_count; ?>

</span>

<?php } ?>

</a>

</li>

<li class="nav-item dropdown">

<a
class="nav-link dropdown-toggle"
href="#"
role="button"
data-bs-toggle="dropdown">

<i class="bi bi-person-circle"></i>

<?php echo htmlspecialchars($_SESSION['user']['user_name']); ?>

</a>

<ul class="dropdown-menu dropdown-menu-end shadow">

<li>

<a
class="dropdown-item"
href="user-dashboard.php">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

</li>

<li>

<a
class="dropdown-item"
href="profile.php">

<i class="bi bi-person"></i>

My Profile

</a>

</li>

<li>

<a
class="dropdown-item"
href="orders.php">

<i class="bi bi-bag-check"></i>

My Orders

</a>

</li>

<li>

<a
class="dropdown-item"
href="cart.php">

<i class="bi bi-cart"></i>

My Cart

</a>

</li>

<li><hr class="dropdown-divider"></li>

<li>

<a
class="dropdown-item text-danger"
href="logout.php">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</li>

</ul>

</li>

<?php } else { ?>

<li class="nav-item">

<a
class="nav-link"
href="login.php">

<i class="bi bi-box-arrow-in-right"></i>

Login

</a>

</li>

<li class="nav-item">

<a
class="btn btn-warning ms-lg-2"
href="register.php">

Register

</a>

</li>

<?php } ?>

</ul>

</div>

</div>

</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/css/js/main.js"></script>