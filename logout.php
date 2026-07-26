<?php
session_start();

// Remove all session variables
session_unset();

// Destroy session
session_destroy();

// Remove Remember Me Cookies
if(isset($_COOKIE['user_email'])){

    setcookie(
        "user_email",
        "",
        time() - 3600,
        "/"
    );

}

if(isset($_COOKIE['user_pass'])){

    setcookie(
        "user_pass",
        "",
        time() - 3600,
        "/"
    );

}

// Redirect to Home Page
header("Location: index.php");
exit();
?>