<?php
session_start();

// Remove all session variables
session_unset();

// Destroy session
session_destroy();

// Remove Remember Me cookies
if(isset($_COOKIE['admin_email'])){

    setcookie(
        "admin_email",
        "",
        time() - 3600,
        "/"
    );

}

if(isset($_COOKIE['admin_password'])){

    setcookie(
        "admin_password",
        "",
        time() - 3600,
        "/"
    );

}

// Redirect to Login Page
header("Location: index.php");
exit();
?>