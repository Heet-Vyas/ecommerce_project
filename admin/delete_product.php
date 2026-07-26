<?php
include("includes/auth.php");
include("includes/db.php");

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int)$_GET['id'];

// Check if product exists
$check = mysqli_query($con, "SELECT * FROM product WHERE pid='$id'");

if (mysqli_num_rows($check) == 0) {
    header("Location: products.php");
    exit();
}

// Delete Product
mysqli_query($con, "DELETE FROM product WHERE pid='$id'");

// Redirect back to products page
header("Location: products.php?msg=deleted");
exit();
?>