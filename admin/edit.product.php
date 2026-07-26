<?php
include("includes/auth.php");
include("includes/db.php");

include("header.php");
include("sidebar.php");

// Check Product ID
if(!isset($_GET['id'])){
    header("Location: products.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch Product
$result = mysqli_query($con,"SELECT * FROM product WHERE pid='$id'");

if(mysqli_num_rows($result)==0){
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

$message = "";

// Update Product
if(isset($_POST['update_product'])){

    $name = mysqli_real_escape_string($con,$_POST['pnm']);
    $price = mysqli_real_escape_string($con,$_POST['price']);
    $desc = mysqli_real_escape_string($con,$_POST['descp']);
    $category = mysqli_real_escape_string($con,$_POST['categ']);
    $image = mysqli_real_escape_string($con,$_POST['img']);

    $sql = "UPDATE product SET

            pnm='$name',
            price='$price',
            descp='$desc',
            categ='$category',
            img='$image'

            WHERE pid='$id'";

    if(mysqli_query($con,$sql)){

        echo "<script>
            alert('Product Updated Successfully');
            window.location='products.php';
        </script>";

        exit();

    }else{

        $message = "Unable to update product.";

    }

}
?>

<div class="main-content">

<div class="container-fluid">

<div class="card shadow border-0">

<div class="card-header bg-warning">

<h4 class="mb-0 text-dark">

<i class="bi bi-pencil-square"></i>

Edit Product

</h4>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert alert-danger">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Product Name

</label>

<input
type="text"
name="pnm"
class="form-control"
required
value="<?php echo htmlspecialchars($product['pnm']); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Price (₹)

</label>

<input
type="number"
name="price"
class="form-control"
required
value="<?php echo $product['price']; ?>">

</div>

</div>

<div class="mb-3">

<label class="form-label">

Category

</label>

<select
name="categ"
class="form-select"
required>

<option value="Boots" <?php if($product['categ']=="Boots") echo "selected"; ?>>Boots</option>

<option value="Loafers" <?php if($product['categ']=="Loafers") echo "selected"; ?>>Loafers</option>

<option value="Flip-Flop" <?php if($product['categ']=="Flip-Flop") echo "selected"; ?>>Flip-Flop</option>

<option value="Sneaker" <?php if($product['categ']=="Sneaker") echo "selected"; ?>>Sneaker</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="descp"
rows="5"
class="form-control"
required><?php echo htmlspecialchars($product['descp']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Image URL

</label>

<input
type="url"
id="imageInput"
name="img"
class="form-control"
required
value="<?php echo htmlspecialchars($product['img']); ?>"
oninput="previewImageURL()">

</div>

<div class="text-center mb-4">

<img
id="previewImage"
src="<?php echo htmlspecialchars($product['img']); ?>"
class="img-fluid border rounded shadow"
style="max-width:250px;">

</div>

<div class="text-end">

<button
type="submit"
name="update_product"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Update Product

</button>

<a
href="products.php"
class="btn btn-secondary">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

</div>

<script>
function previewImageURL(){

    let url = document.getElementById("imageInput").value;

    document.getElementById("previewImage").src = url;

}
</script>

<?php include("footer.php"); ?>