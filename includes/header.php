<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/db.php';

// Cart Count
$cart_count = 0;
if(isset($_SESSION['user'])){
    $uid = $_SESSION['user']['user_id'];
    $res = mysqli_query($con,"SELECT * FROM cart WHERE user_id='$uid' AND stat='cart'");
    $cart_count = mysqli_num_rows($res);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ecommerce Website</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">

<!-- LOGO -->
<a class="navbar-brand fw-bold" href="index.php">Men's Footwear</a>

<button class="navbar-toggler" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">

    <!-- SEARCH BAR -->
    <form class="d-flex mx-auto" onsubmit="return false;">
        <input class="form-control"
             type="search"
               placeholder="Search products..."
               id="searchInput">
    </form>

    <ul class="navbar-nav">

        <!-- HOME -->
        <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
        </li>

        

        <!-- ABOUT -->
        <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
        </li>

        <!-- PRODUCTS -->
        <li class="nav-item">
            <a class="nav-link" href="products.php">Products</a>
        </li>

        <?php if(isset($_SESSION['user'])){ ?>

            <!-- CART -->
            <li class="nav-item">
                <a class="nav-link position-relative" href="cart.php">
                    Cart
                    <?php if($cart_count > 0){ ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cart_count; ?>
                        </span>
                    <?php } ?>
                </a>
            </li>

            <!-- USER DROPDOWN -->
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle"href="#"role="button"data-bs-toggle="dropdown">
            <?php echo $_SESSION['user']['user_name'] ?? 'User'; ?>
</a>


                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="profile.php">My Account</a></li>
                    <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                </ul>
            </li>

        <?php } else { ?>

            <!-- LOGIN -->
            <li class="nav-item">
                <a class="nav-link" href="login.php">Login</a>
            </li>

            <!-- REGISTER -->
            <li class="nav-item">
                <a class="nav-link" href="register.php">Register</a>
            </li>

        <?php } ?>

    </ul>
</div>
</div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
