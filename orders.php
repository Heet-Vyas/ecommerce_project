<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit();
}

$uid = $_SESSION['user']['user_id'];
$total = 0;

$q = mysqli_query($con,"SELECT * FROM cart WHERE user_id='$uid' AND stat!='cart'");
?>

<div class="container my-5">
<h3>My Orders</h3>

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>Order ID</th>
<th>Product</th>
<th>Price</th>
<th>Status</th>
</tr>

<?php while($o=mysqli_fetch_assoc($q)){
$total += $o['price'];
?>

<tr>
<td>#<?php echo $o['order_id']; ?></td>
<td><?php echo $o['order_name']; ?></td>
<td>₹<?php echo $o['price']; ?></td>
<td>
<span class="badge bg-success">
<?php echo $o['stat']; ?>
</span>
</td>
</tr>

<?php } ?>

<tr class="table-warning">
<td colspan="2"><strong>Total Purchased</strong></td>
<td colspan="2"><strong>₹<?php echo $total; ?></strong></td>
</tr>

</table>

</div>

<?php include 'includes/footer.php'; ?>
