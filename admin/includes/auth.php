<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

if (isset($_SESSION['admin'])) {
    return;
}

if (isset($_COOKIE['admin_email']) && isset($_COOKIE['admin_password'])) {

    $email = mysqli_real_escape_string($con, $_COOKIE['admin_email']);
    $password = mysqli_real_escape_string($con, $_COOKIE['admin_password']);

    $query = mysqli_query($con,
        "SELECT * FROM admin
         WHERE admin_email='$email'
         AND admin_pass='$password'");

    if (mysqli_num_rows($query) == 1) {
        $_SESSION['admin'] = mysqli_fetch_assoc($query);
        return;
    }
}

header("Location: index.php");
exit();
?>