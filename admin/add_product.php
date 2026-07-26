<?php
include("includes/auth.php");
include("includes/db.php");

include("header.php");
include("sidebar.php");

$message = "";

if(isset($_POST['add_product'])){

    $name = mysqli_real_escape_string($con,$_POST['pnm']);
    $price = mysqli_real_escape_string($con,$_POST['price']);
    $desc = mysqli_real_escape_string($con,$_POST['descp']);
    $category = mysqli_real_escape_string($con,$_POST['categ']);
    $image = mysqli_real_escape_string($con,$_POST['img']);

    $sql = "INSERT INTO product(pnm,price,descp,categ,img)
            VALUES('$name','$price','$desc','$category','$image')";

    if(mysqli_query($con,$sql)){

        echo "<script>
        alert('Product Added Successfully');
        window.location='products.php';
        </script>";

        exit();

    }else{

        $message = "Something went wrong.";

    }

}
?>

<div class="main-content">

<div class="container-fluid">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">
<i class="bi bi-plus-circle"></i>
Add New Product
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
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Price (₹)

</label>

<input
type="number"
name="price"
class="form-control"
min="1"
required>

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

<option value="">Select Category</option>

<option>Boots</option>

<option>Loafers</option>

<option>Flip-Flop</option>

<option>Sneaker</option>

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
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Image URL

</label>

<input
type="url"
name="img"
id="imageInput"
class="form-control"
placeholder="https://example.com/image.jpg"
required
oninput="previewImageURL()">

</div>

<div class="mb-3 text-center">

<img
id="previewImage"
src="https://placehold.co/300x300?text=Preview"
class="img-fluid rounded border"
style="max-width:250px;">

</div>

<div class="text-end">

<button
type="submit"
name="add_product"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Add Product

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

    let url=document.getElementById("imageInput").value;

    document.getElementById("previewImage").src=url;

}
</script>

<?php include("footer.php"); ?>