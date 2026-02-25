<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit();
}

$uid = $_SESSION['user']['user_id'];

/* REMOVE ITEM */
if(isset($_GET['remove'])){
    mysqli_query($con,"DELETE FROM cart WHERE order_id='".$_GET['remove']."' AND user_id='$uid'");
    header("location:cart.php");
    exit();
}

/* CONFIRM PURCHASE */
if(isset($_POST['confirm'])){
    mysqli_query($con,"UPDATE cart SET stat='confirmed' WHERE user_id='$uid' AND stat='cart'");
    header("location:orders.php");
    exit();
}

$total = 0;
$q = mysqli_query($con,"SELECT * FROM cart WHERE user_id='$uid' AND stat='cart'");
?>

<div class="container my-5">
<h3>My Cart</h3>

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($c=mysqli_fetch_assoc($q)){
$total += $c['price'];
?>

<tr>
<td><img src="<?php echo $c['img']; ?>" width="70"></td>
<td><?php echo $c['order_name']; ?></td>
<td>₹<?php echo $c['price']; ?></td>
<td>
<a href="cart.php?remove=<?php echo $c['order_id']; ?>"
   class="btn btn-danger btn-sm">
Remove
</a>

</td>
</tr>

<?php } ?>

<tr class="table-warning">
<td colspan="2"><strong>Total</strong></td>
<td colspan="2"><strong>₹<?php echo $total; ?></strong></td>
</tr>

</table>

<div class="d-flex justify-content-between mt-3">

<a href="products.php" class="btn btn-outline-dark">
← Continue Shopping
</a>

<?php if($total > 0){ ?>
<form method="POST">
<button name="confirm" class="btn btn-success">
Confirm Purchase →
</button>
</form>
<?php } ?>

</div>


</div>

<?php include 'includes/footer.php'; ?>
