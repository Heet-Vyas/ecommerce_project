<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("includes/db.php");
include("includes/header.php");

$user = $_SESSION['user'];
$uid = $user['user_id'];

// Cart Count
$cartQuery = mysqli_query($con,"SELECT COUNT(*) AS total FROM cart WHERE user_id='$uid' AND stat='cart'");
$cartCount = mysqli_fetch_assoc($cartQuery)['total'];

// Orders Count
$orderQuery = mysqli_query($con,"SELECT COUNT(*) AS total FROM cart WHERE user_id='$uid' AND stat!='cart'");
$orderCount = mysqli_fetch_assoc($orderQuery)['total'];
?>

<div class="container py-5">

    <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                         width="100"
                         class="rounded-circle mb-3">

                    <h4><?php echo htmlspecialchars($user['user_name']); ?></h4>

                    <p class="text-muted">
                        <?php echo htmlspecialchars($user['email']); ?>
                    </p>

                </div>

                <div class="list-group list-group-flush">

                    <a href="user-dashboard.php" class="list-group-item list-group-item-action active">
                        🏠 Dashboard
                    </a>

                    <a href="profile.php" class="list-group-item list-group-item-action">
                        👤 My Profile
                    </a>

                    <a href="orders.php" class="list-group-item list-group-item-action">
                        📦 My Orders
                    </a>

                    <a href="cart.php" class="list-group-item list-group-item-action">
                        🛒 My Cart
                    </a>

                    <a href="logout.php" class="list-group-item list-group-item-action text-danger">
                        🚪 Logout
                    </a>

                </div>

            </div>

        </div>

        <!-- Main Content -->
        <div class="col-lg-9">

            <div class="card shadow border-0 mb-4">

                <div class="card-body">

                    <h2>
                        Welcome,
                        <?php echo htmlspecialchars($user['user_name']); ?> 👋
                    </h2>

                    <p class="text-muted mb-0">
                        Manage your account, orders, and shopping cart from one place.
                    </p>

                </div>

            </div>

            <!-- Statistics -->

            <div class="row">

                <div class="col-md-4 mb-3">

                    <div class="card bg-primary text-white shadow">

                        <div class="card-body text-center">

                            <h1><?php echo $cartCount; ?></h1>

                            <h5>Cart Items</h5>

                        </div>

                    </div>

                </div>

                <div class="col-md-4 mb-3">

                    <div class="card bg-success text-white shadow">

                        <div class="card-body text-center">

                            <h1><?php echo $orderCount; ?></h1>

                            <h5>Orders</h5>

                        </div>

                    </div>

                </div>

                <div class="col-md-4 mb-3">

                    <div class="card bg-warning shadow">

                        <div class="card-body text-center">

                            <h1>1</h1>

                            <h5>Account</h5>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Quick Actions -->

            <div class="card shadow border-0 mt-4">

                <div class="card-header bg-dark text-white">

                    Quick Actions

                </div>

                <div class="card-body">

                    <div class="row text-center">

                        <div class="col-md-4 mb-3">

                            <a href="products.php" class="btn btn-outline-primary w-100 p-3">

                                🛍<br>

                                Continue Shopping

                            </a>

                        </div>

                        <div class="col-md-4 mb-3">

                            <a href="orders.php" class="btn btn-outline-success w-100 p-3">

                                📦<br>

                                View Orders

                            </a>

                        </div>

                        <div class="col-md-4 mb-3">

                            <a href="profile.php" class="btn btn-outline-dark w-100 p-3">

                                👤<br>

                                Edit Profile

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Account Information -->

            <div class="card shadow border-0 mt-4">

                <div class="card-header bg-secondary text-white">

                    Account Information

                </div>

                <div class="card-body">

                    <table class="table">

                        <tr>
                            <th>Name</th>
                            <td><?php echo htmlspecialchars($user['user_name']); ?></td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>

                        <tr>
                            <th>Phone</th>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        </tr>

                        <tr>
                            <th>Address</th>
                            <td><?php echo htmlspecialchars($user['addres']); ?></td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>