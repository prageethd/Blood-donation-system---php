<?php
session_start(); 
function checkSession() {
    if (!isset($_SESSION['user_id'])) {
       
        header("Location: ../Donor/Login.html"); 
        exit();
    }
}


if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
    session_unset(); // Remove all session variables

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }

    session_destroy(); // Destroy the session
    header("Location: ../Donor/Login.html");
    exit();
}

?>