<?php include 'includes/db.php'; include 'includes/header.php'; ?>
<div class="container my-4">
<h2 class="text-center">Latest Products</h2>
<div class="row">
<?php
$q=mysqli_query($con,"SELECT * FROM product LIMIT 8");
while($row=mysqli_fetch_assoc($q)){
?>
<div class="col-md-3 col-sm-6">
<div class="card">
<img src="<?php echo $row['img']; ?>" class="card-img-top">
<div class="card-body text-center">
<h6><?php echo $row['pnm']; ?></h6>
<p>₹<?php echo $row['price']; ?></p>
<a href="product-details.php?id=<?php echo $row['pid']; ?>" class="btn btn-primary btn-sm">View</a>
</div></div></div>
<?php } ?>
</div></div>
<?php include 'includes/footer.php'; ?>
