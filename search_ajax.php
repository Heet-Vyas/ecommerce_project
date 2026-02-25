<?php
include 'includes/db.php';

$keyword = $_POST['keyword'] ?? '';

$res = mysqli_query($con,
"SELECT * FROM product WHERE pnm LIKE '%$keyword%'");

if(mysqli_num_rows($res) > 0){

    while($p = mysqli_fetch_assoc($res)){
?>

<div class="col-md-3 col-sm-6 mb-4">
    <div class="card h-100 shadow-sm">
        <img src="<?php echo $p['img']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">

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

<?php
    }

}else{
    echo "<h5 class='text-center text-danger'>No Products Found</h5>";
}
?>
