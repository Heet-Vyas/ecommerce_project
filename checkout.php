<?php
session_start();

include("includes/db.php");
include("includes/header.php");

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location:products.php");
    exit();
}

$pid = (int)$_GET['id'];

$product = mysqli_query($con,"SELECT * FROM product WHERE pid='$pid'");

if(mysqli_num_rows($product)==0){
    header("Location:products.php");
    exit();
}

$p = mysqli_fetch_assoc($product);

$uid   = $_SESSION['user']['user_id'];
$uname = $_SESSION['user']['user_name'];
$phone = $_SESSION['user']['phone'];

if(isset($_POST['place_order'])){

    $order_id = rand(100000,999999);

    mysqli_query($con,"
    INSERT INTO cart
    (
        order_id,
        order_name,
        price,
        user_id,
        user_name,
        stat,
        phone,
        img
    )
    VALUES
    (
        '$order_id',
        '".$p['pnm']."',
        '".$p['price']."',
        '$uid',
        '$uname',
        'cart',
        '$phone',
        '".$p['img']."'
    )
    ");

    echo "<script>
    alert('Product added to cart successfully.');
    window.location='cart.php';
    </script>";

    exit();
}
?>

<div class="container py-5">

<div class="row">

<!-- Product -->

<div class="col-lg-7">

<div class="card shadow border-0">

<img
src="<?php echo htmlspecialchars($p['img']); ?>"
class="card-img-top checkout-image"
alt="<?php echo htmlspecialchars($p['pnm']); ?>"
onerror="this.src='https://via.placeholder.com/700x500?text=No+Image';">

<div class="card-body">

<h2 class="fw-bold">

<?php echo htmlspecialchars($p['pnm']); ?>

</h2>

<h3 class="text-success">

₹<?php echo number_format($p['price']); ?>

</h3>

<p class="text-muted">

<?php echo nl2br(htmlspecialchars($p['descp'])); ?>

</p>

</div>

</div>

</div>

<!-- Summary -->

<div class="col-lg-5">

<div class="card shadow border-0">

<div class="card-body">

<h3 class="fw-bold mb-4">

Order Summary

</h3>

<hr>

<p>

<strong>Customer :</strong>

<?php echo htmlspecialchars($uname); ?>

</p>

<p>

<strong>Phone :</strong>

<?php echo htmlspecialchars($phone); ?>

</p>

<p>

<strong>Product :</strong>

<?php echo htmlspecialchars($p['pnm']); ?>

</p>

<p>

<strong>Category :</strong>

<?php echo htmlspecialchars($p['categ']); ?>

</p>

<hr>

<div class="d-flex justify-content-between">

<h5>Total Amount</h5>

<h4 class="text-success">

₹<?php echo number_format($p['price']); ?>

</h4>

</div>

<div class="alert alert-info mt-4">

<b>Payment Method</b><br>

Cash On Delivery (COD)

</div>

<form method="POST">

<button
type="submit"
name="place_order"
class="btn btn-success w-100 btn-lg">

Place Order

</button>

</form>

<a
href="products.php"
class="btn btn-outline-dark w-100 mt-3">

Continue Shopping

</a>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>