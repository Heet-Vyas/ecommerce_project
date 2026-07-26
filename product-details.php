<?php
session_start();
include("includes/db.php");
include("includes/header.php");

if(!isset($_GET['id'])){
    header("Location: products.php");
    exit();
}

$id = (int)$_GET['id'];

$product = mysqli_query($con,"SELECT * FROM product WHERE pid='$id'");

if(mysqli_num_rows($product)==0){
    echo "<div class='container py-5'>
            <div class='alert alert-danger text-center'>
                Product not found.
            </div>
          </div>";
    include("includes/footer.php");
    exit();
}

$p = mysqli_fetch_assoc($product);
?>

<div class="container py-5">

<div class="row">

<div class="col-lg-6">

<div class="card shadow border-0">

<img
src="<?php echo htmlspecialchars($p['img']); ?>"
class="img-fluid rounded"
style="height:500px;object-fit:cover;"
alt="<?php echo htmlspecialchars($p['pnm']); ?>"
onerror="this.src='https://via.placeholder.com/600x500?text=No+Image';">

</div>

</div>

<div class="col-lg-6">

<span class="badge bg-primary mb-3">

<?php echo htmlspecialchars($p['categ']); ?>

</span>

<h2 class="fw-bold">

<?php echo htmlspecialchars($p['pnm']); ?>

</h2>

<h3 class="text-success my-3">

₹<?php echo number_format($p['price']); ?>

</h3>

<hr>

<h5>Description</h5>

<p class="text-muted">

<?php echo nl2br(htmlspecialchars($p['descp'])); ?>

</p>

<hr>

<div class="mb-3">

<strong>Availability :</strong>

<span class="badge bg-success">

In Stock

</span>

</div>

<div class="mb-4">

<strong>Delivery :</strong>

Free Shipping Across India

</div>

<div class="d-flex gap-3">

<?php if(isset($_SESSION['user'])){ ?>

<a
href="checkout.php?id=<?php echo $p['pid']; ?>"
class="btn btn-success btn-lg">

Buy Now

</a>

<?php } else { ?>

<a
href="login.php"
class="btn btn-warning btn-lg">

Login to Buy

</a>

<?php } ?>

<a
href="products.php"
class="btn btn-outline-dark btn-lg">

Back

</a>

</div>

</div>

</div>

</div>

<!-- ================= Related Products ================= -->

<div class="container pb-5">

<h3 class="fw-bold mb-4">

Related Products

</h3>

<div class="row">

<?php

$category = mysqli_real_escape_string($con,$p['categ']);

$related = mysqli_query($con,"
SELECT * FROM product
WHERE categ='$category'
AND pid!='$id'
LIMIT 4
");

if(mysqli_num_rows($related)>0){

while($r=mysqli_fetch_assoc($related)){

?>

<div class="col-lg-3 col-md-4 col-sm-6 mb-4">

<div class="card product-card h-100">

<img
src="<?php echo htmlspecialchars($r['img']); ?>"
class="card-img-top"
style="height:220px;object-fit:cover;"
alt="<?php echo htmlspecialchars($r['pnm']); ?>">

<div class="card-body">

<h6 class="fw-bold">

<?php echo htmlspecialchars($r['pnm']); ?>

</h6>

<p class="text-success">

₹<?php echo number_format($r['price']); ?>

</p>

<a
href="product-details.php?id=<?php echo $r['pid']; ?>"
class="btn btn-primary w-100">

View Details

</a>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-secondary">

No related products found.

</div>

</div>

<?php } ?>

</div>

</div>

<?php include("includes/footer.php"); ?>