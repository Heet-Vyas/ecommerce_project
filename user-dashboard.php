<?php session_start(); if(!isset($_SESSION['user'])) header('location:login.php'); include 'includes/header.php'; ?>
<div class="container my-4">
<div class="row">
<div class="col-md-3">
<div class="list-group">
<a href="profile.php" class="list-group-item list-group-item-action">My Profile</a>
<a href="orders.php" class="list-group-item list-group-item-action">My Orders</a>
<a href="cart.php" class="list-group-item list-group-item-action">My Cart</a>
<a href="logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
</div>
</div>
<div class="col-md-9">
<div class="card p-4 shadow">
<h4>Welcome, <?php echo $_SESSION['user']['user_name']; ?> 👋</h4>
<p>Manage your profile, orders, and cart from here.</p>
<div class="row text-center">
<div class="col-md-4"><div class="p-3 bg-primary text-white rounded">Profile</div></div>
<div class="col-md-4"><div class="p-3 bg-success text-white rounded">Orders</div></div>
<div class="col-md-4"><div class="p-3 bg-warning text-white rounded">Cart</div></div>
</div>
</div>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>