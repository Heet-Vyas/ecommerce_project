<?php
include("includes/db.php");
include("includes/header.php");
?>

<!-- ================= HERO SECTION ================= -->

<section class="hero-section py-5 bg-dark text-white">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1 class="display-4 fw-bold">
                    Step Into Style
                </h1>

                <p class="lead mt-3">
                    Discover premium quality men's footwear for every occasion.
                    Stylish, comfortable and affordable shoes for your everyday lifestyle.
                </p>

                <a href="products.php" class="btn btn-warning btn-lg mt-3">
                    Shop Now
                </a>

            </div>

            <div class="col-lg-6 text-center">

                <img
                src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=900"
                class="img-fluid rounded shadow"
                alt="Footwear">

            </div>

        </div>

    </div>

</section>

<!-- ================= CATEGORIES ================= -->

<section class="py-5">

<div class="container">

<h2 class="text-center fw-bold mb-5">
Shop by Category
</h2>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="card category-card h-100 text-center">

<div class="card-body">

<h1>👟</h1>

<h5>Sports Shoes</h5>

<p class="text-muted">
Performance footwear for athletes.
</p>

<a href="products.php" class="btn btn-outline-primary btn-sm">
Explore
</a>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card category-card h-100 text-center">

<div class="card-body">

<h1>👞</h1>

<h5>Formal Shoes</h5>

<p class="text-muted">
Perfect for office and meetings.
</p>

<a href="products.php" class="btn btn-outline-primary btn-sm">
Explore
</a>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card category-card h-100 text-center">

<div class="card-body">

<h1>🥾</h1>

<h5>Boots</h5>

<p class="text-muted">
Premium boots for outdoor adventures.
</p>

<a href="products.php" class="btn btn-outline-primary btn-sm">
Explore
</a>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="card category-card h-100 text-center">

<div class="card-body">

<h1>🩴</h1>

<h5>Casual Shoes</h5>

<p class="text-muted">
Comfortable footwear for daily wear.
</p>

<a href="products.php" class="btn btn-outline-primary btn-sm">
Explore
</a>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ================= LATEST PRODUCTS ================= -->

<section class="py-5 bg-light">

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">
Latest Products
</h2>

<a href="products.php" class="btn btn-dark">
View All
</a>

</div>

<div class="row g-4">

<?php

$product = mysqli_query($con,"SELECT * FROM product ORDER BY pid DESC LIMIT 8");

if(mysqli_num_rows($product)>0){

while($row=mysqli_fetch_assoc($product)){

?>

<div class="col-lg-3 col-md-4 col-sm-6">

<div class="card h-100 shadow-sm">

<img
src="<?php echo htmlspecialchars($row['img']); ?>"
class="card-img-top"
alt="<?php echo htmlspecialchars($row['pnm']); ?>"
onerror="this.src='https://via.placeholder.com/300x250?text=No+Image';">

<div class="card-body text-center">

<span class="badge bg-primary mb-2">

<?php echo htmlspecialchars($row['categ']); ?>

</span>

<h5 class="fw-bold">

<?php echo htmlspecialchars($row['pnm']); ?>

</h5>

<h4 class="text-success">

₹<?php echo number_format($row['price']); ?>

</h4>

<p class="text-muted small">

<?php echo substr(htmlspecialchars($row['descp']),0,60); ?>...

</p>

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

No Products Available.

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<!-- ================= WHY CHOOSE US ================= -->

<section class="py-5">

<div class="container">

<h2 class="text-center fw-bold mb-5">

Why Choose Us

</h2>

<div class="row g-4">

<div class="col-md-3">

<div class="shadow-box text-center">

<h1>🚚</h1>

<h5>Free Shipping</h5>

<p>
Fast delivery across India.
</p>

</div>

</div>

<div class="col-md-3">

<div class="shadow-box text-center">

<h1>💳</h1>

<h5>Secure Payment</h5>

<p>
100% Safe Checkout.
</p>

</div>

</div>

<div class="col-md-3">

<div class="shadow-box text-center">

<h1>⭐</h1>

<h5>Premium Quality</h5>

<p>
Trusted branded footwear.
</p>

</div>

</div>

<div class="col-md-3">

<div class="shadow-box text-center">

<h1>🔄</h1>

<h5>Easy Returns</h5>

<p>
Simple replacement policy.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- ================= TESTIMONIALS ================= -->

<section class="py-5 bg-light">

<div class="container">

<h2 class="text-center fw-bold mb-5">

Customer Reviews

</h2>

<div class="row g-4">

<div class="col-md-4">

<div class="testimonial h-100">

<h4 class="text-warning">

★★★★★

</h4>

<p>

Amazing quality shoes. Worth every rupee.

</p>

<strong>

- Rahul Patel

</strong>

</div>

</div>

<div class="col-md-4">

<div class="testimonial h-100">

<h4 class="text-warning">

★★★★★

</h4>

<p>

Very comfortable and stylish. Highly recommended.

</p>

<strong>

- Amit Shah

</strong>

</div>

</div>

<div class="col-md-4">

<div class="testimonial h-100">

<h4 class="text-warning">

★★★★★

</h4>

<p>

Excellent customer service and fast delivery.

</p>

<strong>

- Karan Mehta

</strong>

</div>

</div>

</div>

</div>

</section>

<!-- ================= NEWSLETTER ================= -->

<section class="bg-dark text-white py-5">

<div class="container text-center">

<h2>

Subscribe to Our Newsletter

</h2>

<p>

Receive updates about our latest collections and offers.

</p>

<form class="row justify-content-center mt-4">

<div class="col-md-5 mb-2">

<input
type="email"
class="form-control"
placeholder="Enter your email">

</div>

<div class="col-md-2 mb-2">

<button
class="btn btn-warning w-100"
type="submit">

Subscribe

</button>

</div>

</form>

</div>

</section>

<?php
include("includes/footer.php");
?>