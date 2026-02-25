<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if(!isset($_GET['id'])){
    header("location:products.php");
}

$id = $_GET['id'];
$q = mysqli_query($con,"SELECT * FROM product WHERE pid=$id");
$p = mysqli_fetch_assoc($q);
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?php echo $p['img']; ?>" class="img-fluid rounded shadow">
        </div>

        <div class="col-md-6">
            <h3><?php echo $p['pnm']; ?></h3>
            <h4 class="text-success">₹<?php echo $p['price']; ?></h4>
            <p><?php echo $p['descp']; ?></p>

            <?php if(isset($_SESSION['user'])){ ?>
                <a href="checkout.php?id=<?php echo $p['pid']; ?>" 
                   class="btn btn-primary">
                   Buy Now
                </a>
            <?php } else { ?>
                <a href="login.php" class="btn btn-warning">
                    Login to Buy
                </a>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
