<?php 
include 'includes/db.php'; 
include 'includes/header.php'; 
?>

<div class="container mt-4">

    <h2 class="text-center mb-4">All Products</h2>

    <div class="row" id="productContainer">

    <?php
    $res = mysqli_query($con, "SELECT * FROM product");
    while($p = mysqli_fetch_assoc($res)){

        $img = trim($p['img']);

        // If image is not full URL, assume local uploads folder
        if (!filter_var($img, FILTER_VALIDATE_URL)) {
            $img = $img; // already contains uploads/...
        }
    ?>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">

                <img src="<?php echo $img; ?>"
                     class="card-img-top"
                     style="height:200px; object-fit:cover;"
                     onerror="this.src='https://via.placeholder.com/300x200?text=No+Image';">

                <div class="card-body text-center">
                    <h6 class="fw-bold"><?php echo $p['pnm']; ?></h6>
                    <p class="text-success fw-bold">₹<?php echo $p['price']; ?></p>

                    <a href="product-details.php?id=<?php echo $p['pid']; ?>" 
                       class="btn btn-success btn-sm">
                        View Details
                    </a>
                </div>

            </div>
        </div>

    <?php } ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
document.getElementById("searchInput")?.addEventListener("keyup", function(){

    let keyword = this.value;

    fetch("search_ajax.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "keyword=" + keyword
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("productContainer").innerHTML = data;
    });

});
</script>
