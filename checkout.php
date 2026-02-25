<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit();
}

$pid = $_GET['id'];
$uid = $_SESSION['user']['user_id'];
$uname = $_SESSION['user']['user_name'];
$phone = $_SESSION['user']['phone'];

$q = mysqli_query($con,"SELECT * FROM product WHERE pid='$pid'");
$p = mysqli_fetch_assoc($q);

$order_id = rand(1000,9999);

mysqli_query($con,"INSERT INTO cart(order_id,order_name,price,user_id,user_name,stat,phone,img)
VALUES('$order_id','".$p['pnm']."','".$p['price']."','$uid','$uname','cart','$phone','".$p['img']."')");

header("location:cart.php");
exit();
?>
