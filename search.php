<?php
include("includes/db.php");
include("includes/header.php");

$keyword = "";

if(isset($_GET['q'])){
    $keyword = mysqli_real_escape_string($con, trim($_GET['q']));
}
?>

<div class="container py-5">

    <div class="text-center mb-5">

        <h2 class="fw-bold">

            Search Products

        </h2>

        <p class="text-muted">

            Find your favorite footwear

        </p>

    </div>

    <form method="GET" class="mb-5">

        <div class="input-group input-group-lg">

            <input
                type="text"
                name="q"
                class="form-control"
                placeholder="Search by product or category..."
                value="<?php echo htmlspecialchars($keyword); ?>">

            <button class="btn btn-dark">

                Search

            </button>

        </div>

    </form>

    <div class="row">

<?php

if($keyword != ""){

$query = mysqli_query($con,

"SELECT * FROM product
WHERE pnm LIKE '%$keyword%'
OR categ LIKE '%$keyword%'
ORDER BY pid DESC");

if(mysqli_num_rows($query)>0){

while($product=mysqli_fetch_assoc($query)){

?>

<div class="col-lg-3 col-md-4 col-sm-6 mb-4">

<div class="card h-100 shadow-sm border-0">

<img
src="<?php echo htmlspecialchars($product['img']); ?>"
class="card-img-top"
style="height:220px;object-fit:cover;"
onerror="this.src='https://via.placeholder.com/300x220?text=No+Image';">

<div class="card-body text-center">

<h5 class="fw-bold">

<?php echo htmlspecialchars($product['pnm']); ?>

</h5>

<p class="text-muted mb-2">

<?php echo htmlspecialchars($product['categ']); ?>

</p>

<h5 class="text-success">

₹<?php echo number_format($product['price']); ?>

</h5>

<a
href="product-details.php?id=<?php echo $product['pid']; ?>"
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

<h4>No Products Found</h4>

<p>

No products matched

<strong>

<?php echo htmlspecialchars($keyword); ?>

</strong>

</p>

<a
href="products.php"
class="btn btn-dark">

View All Products

</a>

</div>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-info text-center">

Please enter a product name or category to search.

</div>

</div>

<?php

}

?>

</div>

</div>

<?php include("includes/footer.php"); ?>