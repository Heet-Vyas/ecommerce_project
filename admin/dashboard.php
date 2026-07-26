<?php
include("includes/auth.php");
include("includes/db.php");

include("header.php");
include("sidebar.php");

// Dashboard Counts
$productCount = mysqli_num_rows(mysqli_query($con,"SELECT * FROM product"));

$userCount = mysqli_num_rows(mysqli_query($con,"SELECT * FROM user"));

$orderCount = mysqli_num_rows(mysqli_query($con,"SELECT * FROM cart"));

$revenue = mysqli_fetch_assoc(mysqli_query($con,
"SELECT SUM(price) AS total FROM cart"));

$totalRevenue = $revenue['total'];

$recentOrders = mysqli_query($con,
"SELECT * FROM cart ORDER BY order_id DESC LIMIT 5");
?>

<div class="main-content">

<div class="container-fluid">

<h2 class="mb-4 fw-bold">
Dashboard
</h2>

<div class="row">

<!-- Products -->

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow text-white bg-primary">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6>Total Products</h6>

<h2><?php echo $productCount; ?></h2>

</div>

<i class="bi bi-box-seam fs-1"></i>

</div>

</div>

</div>

</div>

<!-- Users -->

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow text-white bg-success">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6>Total Users</h6>

<h2><?php echo $userCount; ?></h2>

</div>

<i class="bi bi-people-fill fs-1"></i>

</div>

</div>

</div>

</div>

<!-- Orders -->

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow text-white bg-warning">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6>Total Orders</h6>

<h2><?php echo $orderCount; ?></h2>

</div>

<i class="bi bi-cart-check-fill fs-1"></i>

</div>

</div>

</div>

</div>

<!-- Revenue -->

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow text-white bg-danger">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h6>Total Revenue</h6>

<h2>₹<?php echo number_format($totalRevenue); ?></h2>

</div>

<i class="bi bi-currency-rupee fs-1"></i>

</div>

</div>

</div>

</div>

</div>

<!-- Recent Orders -->

<div class="card shadow border-0 mt-3">

<div class="card-header bg-dark text-white">

<h5 class="mb-0">
Recent Orders
</h5>

</div>

<div class="card-body table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>Order ID</th>

<th>Product</th>

<th>User</th>

<th>Price</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

while($row=mysqli_fetch_assoc($recentOrders))
{

?>

<tr>

<td>#<?php echo $row['order_id']; ?></td>

<td><?php echo $row['order_name']; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td>

<?php

$status = strtolower($row['stat']);

if($status=="pending")
{
    echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($status=="processed")
{
    echo "<span class='badge bg-primary'>Processed</span>";
}
elseif($status=="shipped")
{
    echo "<span class='badge bg-success'>Shipped</span>";
}
else
{
    echo "<span class='badge bg-secondary'>$status</span>";
}

?>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include("footer.php"); ?>