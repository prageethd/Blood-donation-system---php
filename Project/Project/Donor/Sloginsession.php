<?php
session_start();

include 'Dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $Email = $_POST['Email'];
    $password = $_POST['Password'];

    $Doctor_stmt = $connect->prepare("SELECT Doc_ID FROM Doctor WHERE Email = ?");
    $Doctor_stmt->bind_param("s", $Email);
    $Doctor_stmt->execute();
    $Doctor_result = $Doctor_stmt->get_result();

    $Manager_stmt = $connect->prepare("SELECT Manager_ID FROM Manager WHERE Email = ?");
    $Manager_stmt->bind_param("s", $Email);
    $Manager_stmt->execute();
    $Manager_result = $Manager_stmt->get_result();

    $Admin_stmt = $connect->prepare("SELECT Admin_ID FROM IT_Admin WHERE Email = ?");
    $Admin_stmt->bind_param("s", $Email);
    $Admin_stmt->execute();
    $Admin_result = $Admin_stmt->get_result();

    if ($Doctor_result->num_rows > 0) {
        $Doctor = $Doctor_result->fetch_assoc();
        $_SESSION['user_id'] = $Doctor['Doc_ID'];
        header("Location: ../Doctor/Dashboard.php");
        exit();
    }

    if ($Manager_result->num_rows > 0) {
        $Manager = $Manager_result->fetch_assoc();
        $_SESSION['user_id'] = $Manager['Manager_ID'];
        header("Location: ../Manager/Dashboard.php");
        exit();
    }

    if ($Admin_result->num_rows > 0) {
        $Admin = $Admin_result->fetch_assoc();
        $_SESSION['user_id'] = $Admin['Admin_ID'];
        header("Location: ../IT Admin/Dashboard.php");
        exit();
    }

    echo "Email not found. Please check your email address.";
}
?>