<?php
include("includes/db.php");
include("includes/header.php");

// Search
$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($con, trim($_GET['search']));

    $query = "SELECT * FROM product
              WHERE pnm LIKE '%$search%'
              OR categ LIKE '%$search%'
              ORDER BY pid DESC";
}
else{
    $query = "SELECT * FROM product ORDER BY pid DESC";
}

$result = mysqli_query($con,$query);
?>

<div class="container py-5">

    <div class="row mb-4">

        <div class="col-md-6">
            <h2 class="fw-bold">
                All Products
            </h2>
            <p class="text-muted">
                Browse our latest footwear collection.
            </p>
        </div>

        <div class="col-md-6">

            <form method="GET">

                <div class="input-group">

                    <input
                    type="text"
                    class="form-control"
                    name="search"
                    placeholder="Search by Product or Category"
                    value="<?php echo htmlspecialchars($search); ?>">

                    <button class="btn btn-dark">
                        Search
                    </button>

                </div>

            </form>

        </div>

    </div>

    <div class="row">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="col-lg-3 col-md-4 col-sm-6 mb-4">

<div class="card product-card h-100">

<div class="product-image">

<img
src="<?php echo htmlspecialchars($row['img']); ?>"
class="card-img-top"
alt="<?php echo htmlspecialchars($row['pnm']); ?>"
onerror="this.src='https://via.placeholder.com/300x250?text=No+Image';">

</div>

<div class="card-body d-flex flex-column">

<span class="badge bg-primary mb-2">

<?php echo htmlspecialchars($row['categ']); ?>

</span>

<h5 class="fw-bold">

<?php echo htmlspecialchars($row['pnm']); ?>

</h5>

<p class="text-muted small flex-grow-1">

<?php echo substr(htmlspecialchars($row['descp']),0,70); ?>...

</p>

<h4 class="text-success mb-3">

₹<?php echo number_format($row['price']); ?>

</h4>

<a
href="product-details.php?id=<?php echo $row['pid']; ?>"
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

<div class="alert alert-warning text-center">

No Products Found.

</div>

</div>

<?php } ?>

</div>

</div>

<?php include("includes/footer.php"); ?>