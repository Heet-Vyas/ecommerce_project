<?php
include("includes/auth.php");
include("includes/db.php");

include("header.php");
include("sidebar.php");

// Update Order Status
if(isset($_POST['update_status'])){

    $id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($con,$_POST['status']);

    mysqli_query($con,"UPDATE cart
                       SET stat='$status'
                       WHERE order_id='$id'");

    header("Location: orders.php?msg=updated");
    exit();
}

// Search
$search="";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){

    $search=mysqli_real_escape_string($con,$_GET['search']);

    $query="SELECT * FROM cart
            WHERE stat!='cart'
            AND (
                user_name LIKE '%$search%'
                OR order_name LIKE '%$search%'
                OR phone LIKE '%$search%'
            )
            ORDER BY order_id DESC";

}else{

    $query="SELECT * FROM cart
            WHERE stat!='cart'
            ORDER BY order_id DESC";

}

$result=mysqli_query($con,$query);
?>

<div class="main-content">

<div class="container-fluid">

<?php if(isset($_GET['msg']) && $_GET['msg']=="updated"){ ?>

<div class="alert alert-success alert-dismissible fade show">

Order updated successfully.

<button class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php } ?>

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">
<i class="bi bi-bag-check-fill"></i>
Orders
</h2>

</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Order..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-dark">

<i class="bi bi-search"></i>

Search

</button>

<?php if($search!=""){ ?>

<a href="orders.php" class="btn btn-secondary">

Reset

</a>

<?php } ?>

</div>

</form>

<div class="card shadow">

<div class="card-body table-responsive">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Image</th>
<th>Product</th>
<th>User</th>
<th>Phone</th>
<th>Price</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['order_id']; ?></td>

<td>

<img
src="<?php echo $row['img']; ?>"
style="width:70px;height:70px;object-fit:cover;border-radius:8px;">

</td>

<td>

<?php echo htmlspecialchars($row['order_name']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['user_name']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['phone']); ?>

</td>

<td>

₹<?php echo number_format($row['price']); ?>

</td>

<td>

<?php
$status=$row['stat'];

if($status=="pending"){
    echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($status=="confirmed"){
    echo "<span class='badge bg-primary'>Confirmed</span>";
}
elseif($status=="processed"){
    echo "<span class='badge bg-info'>Processed</span>";
}
elseif($status=="shipped"){
    echo "<span class='badge bg-success'>Shipped</span>";
}
else{
    echo "<span class='badge bg-secondary'>$status</span>";
}
?>

</td>

<td>

<form method="POST" class="d-flex">

<input
type="hidden"
name="order_id"
value="<?php echo $row['order_id']; ?>">

<select
name="status"
class="form-select form-select-sm me-2">

<option value="pending" <?php if($status=="pending") echo "selected"; ?>>Pending</option>

<option value="confirmed" <?php if($status=="confirmed") echo "selected"; ?>>Confirmed</option>

<option value="processed" <?php if($status=="processed") echo "selected"; ?>>Processed</option>

<option value="shipped" <?php if($status=="shipped") echo "selected"; ?>>Shipped</option>

</select>

<button
name="update_status"
class="btn btn-success btn-sm">

Update

</button>

</form>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="8" class="text-center text-danger py-4">

No Orders Found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include("footer.php"); ?>