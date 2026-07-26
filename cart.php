<?php
session_start();

include("includes/db.php");
include("includes/header.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user']['user_id'];

/* ==========================
REMOVE PRODUCT
========================== */

if(isset($_GET['remove'])){

    $id = (int)$_GET['remove'];

    mysqli_query($con,"
    DELETE FROM cart
    WHERE order_id='$id'
    AND user_id='$uid'
    ");

    header("Location: cart.php");
    exit();
}


/* ==========================
CONFIRM PURCHASE
========================== */

if(isset($_POST['confirm'])){

    mysqli_query($con,"
    UPDATE cart
    SET stat='Confirmed'
    WHERE user_id='$uid'
    AND stat='cart'
    ");

    header("Location: orders.php");
    exit();
}

$result = mysqli_query($con,"
SELECT *
FROM cart
WHERE user_id='$uid'
AND stat='cart'
");

$total = 0;
?>

<div class="container py-5">

<div class="row">

<!-- ================= LEFT ================= -->

<div class="col-lg-8">

<h2 class="fw-bold mb-4">

My Shopping Cart

</h2>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

$total += $row['price'];

?>

<div class="card shadow-sm border-0 mb-3 cart-card">

<div class="row g-0 align-items-center">

<div class="col-md-3">

<img
src="<?php echo htmlspecialchars($row['img']); ?>"
class="img-fluid rounded-start cart-image"
alt="<?php echo htmlspecialchars($row['order_name']); ?>"
onerror="this.src='https://via.placeholder.com/250x220?text=No+Image';">

</div>

<div class="col-md-9">

<div class="card-body">

<h5 class="fw-bold">

<?php echo htmlspecialchars($row['order_name']); ?>

</h5>

<p class="text-success fs-5">

₹<?php echo number_format($row['price']); ?>

</p>

<a
href="cart.php?remove=<?php echo $row['order_id']; ?>"
class="btn btn-outline-danger"
onclick="return confirm('Remove this product from cart?')">

Remove

</a>

</div>

</div>

</div>

</div>

<?php
}
?>

<?php
}else{
?>

<div class="alert alert-warning">

<h4>Your cart is empty.</h4>

<p>

Looks like you haven't added any products yet.

</p>

<a href="products.php" class="btn btn-dark">

Continue Shopping

</a>

</div>

<?php
}
?>

</div>

<!-- ================= RIGHT ================= -->

<div class="col-lg-4">

<div class="card shadow border-0">

<div class="card-body">

<h4 class="fw-bold mb-4">

Order Summary

</h4>

<hr>

<div class="d-flex justify-content-between">

<span>

Items

</span>

<span>

<?php echo mysqli_num_rows($result); ?>

</span>

</div>

<div class="d-flex justify-content-between mt-3">

<strong>

Total

</strong>

<strong class="text-success">

₹<?php echo number_format($total); ?>

</strong>

</div>

<hr>

<a
href="products.php"
class="btn btn-outline-dark w-100 mb-3">

Continue Shopping

</a>

<?php if($total>0){ ?>

<form method="POST">

<button
name="confirm"
class="btn btn-success w-100">

Confirm Purchase

</button>

</form>

<?php } ?>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>