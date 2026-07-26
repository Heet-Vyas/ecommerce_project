<?php
include("includes/auth.php");
include("includes/db.php");

include("header.php");
include("sidebar.php");

// Search
$search = "";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){

    $search = mysqli_real_escape_string($con, trim($_GET['search']));

    $query = "SELECT * FROM product
              WHERE pnm LIKE '%$search%'
              OR categ LIKE '%$search%'
              ORDER BY pid DESC";

}else{

    $query = "SELECT * FROM product ORDER BY pid DESC";

}

$result = mysqli_query($con, $query);
?>

<div class="main-content">

<div class="container-fluid">

<?php
if(isset($_GET['msg']) && $_GET['msg']=="deleted"){
?>

<div class="alert alert-success alert-dismissible fade show">

<strong>Success!</strong> Product deleted successfully.

<button
type="button"
class="btn-close"
data-bs-dismiss="alert"></button>

</div>

<?php } ?>

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">
<i class="bi bi-box-seam"></i>
Products
</h2>

<a href="add_product.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Product

</a>

</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Product..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-dark" type="submit">

<i class="bi bi-search"></i>

Search

</button>

<?php if($search!=""){ ?>

<a href="products.php" class="btn btn-secondary">

Reset

</a>

<?php } ?>

</div>

</form>

<div class="card shadow border-0">

<div class="card-body table-responsive">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Image</th>

<th>Name</th>

<th>Category</th>

<th>Price</th>

<th width="220">Actions</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['pid']; ?></td>

<td>

<img
src="<?php echo htmlspecialchars($row['img']); ?>"
alt="Product Image"
style="width:80px;height:80px;object-fit:cover;border-radius:10px;">

</td>

<td>

<strong><?php echo htmlspecialchars($row['pnm']); ?></strong>

</td>

<td>

<?php echo htmlspecialchars($row['categ']); ?>

</td>

<td>

₹<?php echo number_format($row['price']); ?>

</td>

<td>

<a
href="edit_product.php?id=<?php echo $row['pid']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

Edit

</a>

<a
href="delete_product.php?id=<?php echo $row['pid']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirmDelete('Are you sure you want to delete this product?')">

<i class="bi bi-trash"></i>

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" class="text-center text-danger py-4">

No Products Found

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