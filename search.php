<?php include 'includes/db.php'; include 'includes/header.php'; ?>
<div class="container">
<form method="GET">
<input type="text" name="q" class="form-control" placeholder="Search product...">
</form>
<div class="row mt-3">
<?php
if(isset($_GET['q'])){
$k=$_GET['q'];
$r=mysqli_query($con,"SELECT * FROM product WHERE pnm LIKE '%$k%'");
while($p=mysqli_fetch_assoc($r)){
?>
<div class="col-md-3">
<div class="card">
<img src="<?php echo $p['img']; ?>" class="card-img-top">
<div class="card-body text-center">
<?php echo $p['pnm']; ?> - ₹<?php echo $p['price']; ?>
</div></div></div>
<?php }} ?>
</div></div>
<?php include 'includes/footer.php'; ?>