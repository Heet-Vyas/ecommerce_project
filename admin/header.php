<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$adminName = "Admin";

if (isset($_SESSION['admin']['admin_nm'])) {
    $adminName = $_SESSION['admin']['admin_nm'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/admin.css">

</head>

<body class="bg-light">

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container-fluid">

        <!-- Mobile Sidebar Button -->
        <button class="btn btn-dark d-lg-none me-2" onclick="toggleSidebar()">
            <i class="bi bi-list fs-4"></i>
        </button>

        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="bi bi-shop"></i> ShoeStore Admin
        </a>

        <div class="ms-auto d-flex align-items-center">

            <!-- Admin Dropdown -->
            <div class="dropdown">

                <a class="btn btn-dark dropdown-toggle"
                   href="#"
                   role="button"
                   data-bs-toggle="dropdown">

                    <i class="bi bi-person-circle"></i>
                    <?php echo htmlspecialchars($adminName); ?>

                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow">

                    <li>
                        <a class="dropdown-item" href="profile.php">
                            <i class="bi bi-person"></i>
                            My Profile
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item text-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>