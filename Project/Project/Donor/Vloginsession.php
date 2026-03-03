<?php
session_start();

include 'Dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $NIC = $_POST['NIC'];
    $password = $_POST['Password'];

 
    $volunteer_stmt = $connect->prepare("SELECT Vol_ID, Passcode FROM Volunteer WHERE NIC = ?");
    $volunteer_stmt->bind_param("s", $NIC );
    $volunteer_stmt->execute();
    $volunteer_result = $volunteer_stmt->get_result();

    $donor_stmt = $connect->prepare("SELECT Donor_ID, Passcode  FROM Donor WHERE NIC = ?");
    $donor_stmt->bind_param("s", $NIC);
    $donor_stmt->execute();
    $donor_result = $donor_stmt->get_result();

   
    if ($volunteer_result->num_rows > 0) {
        $volunteer = $volunteer_result->fetch_assoc();
        if (password_verify($password, $volunteer['Passcode'])) {
          
            $_SESSION['user_id'] = $volunteer['Vol_ID'];
            header("Location: ../Volunteer/Dashboard.php");
            exit();
        } else {
            echo "Invalid email or password.";
        }
    }

    
    if ($donor_result->num_rows > 0) {
        $donor = $donor_result->fetch_assoc();
        if (password_verify($password, $donor['Passcode'])) {
            
            $_SESSION['user_id'] = $donor['Donor_ID'];
            header("Location: ../Donorlog/Home.php");
            exit();
        } else {
            echo "Invalid email or password.";
        }
    }

   
    echo "Invalid email or password.";
}
?>