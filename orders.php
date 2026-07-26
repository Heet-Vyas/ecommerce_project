<?php
session_start();

include("includes/db.php");
include("includes/header.php");

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit();
}

$uid = $_SESSION['user']['user_id'];

$query = mysqli_query($con,"
SELECT *
FROM cart
WHERE user_id='$uid'
AND stat!='cart'
ORDER BY order_id DESC
");

$total = 0;
?>

<div class="container py-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">

My Orders

</h2>

<a href="products.php" class="btn btn-dark">

Continue Shopping

</a>

</div>

<?php
if(mysqli_num_rows($query)>0){
?>

<div class="table-responsive">

<table class="table table-hover align-middle shadow">

<thead class="table-dark">

<tr>

<th>Order ID</th>

<th>Image</th>

<th>Product</th>

<th>Price</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($query)){

$total += $row['price'];

$status = strtolower($row['stat']);

$badge = "bg-secondary";

if($status=="confirmed"){
    $badge="bg-success";
}
elseif($status=="pending"){
    $badge="bg-warning text-dark";
}
elseif($status=="cancelled"){
    $badge="bg-danger";
}
elseif($status=="delivered"){
    $badge="bg-primary";
}
?>

<tr>

<td>

<strong>

#<?php echo $row['order_id']; ?>

</strong>

</td>

<td>

<img
src="<?php echo htmlspecialchars($row['img']); ?>"
style="width:80px;height:80px;object-fit:cover;border-radius:10px;"
onerror="this.src='https://via.placeholder.com/80x80?text=No+Image';">

</td>

<td>

<?php echo htmlspecialchars($row['order_name']); ?>

</td>

<td>

₹<?php echo number_format($row['price']); ?>

</td>

<td>

<span class="badge <?php echo $badge; ?>">

<?php echo ucfirst($row['stat']); ?>

</span>

</td>

</tr>

<?php
}
?>

<tr class="table-warning">

<td colspan="3">

<strong>

Total Purchased

</strong>

</td>

<td colspan="2">

<strong>

₹<?php echo number_format($total); ?>

</strong>

</td>

</tr>

</tbody>

</table>

</div>

<?php
}else{
?>

<div class="card shadow border-0">

<div class="card-body text-center py-5">

<h3>

No Orders Yet

</h3>

<p class="text-muted">

You haven't purchased any products yet.

</p>

<a href="products.php" class="btn btn-primary">

Start Shopping

</a>

</div>

</div>

<?php
}
?>

</div>

<?php include("includes/footer.php"); ?>