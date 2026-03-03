<?php
include("Dbconnection.php"); 


$DregQuery = "SELECT * FROM donor_reg_form";
$DregResult = mysqli_query($connect, $DregQuery);

$Donor_reg = [];
if (mysqli_num_rows($DregResult) > 0) {
    while ($row = mysqli_fetch_assoc($DregResult)) {
        $Donor_reg [] = $row; 
    }
}



?>

<!DOCTYPE html>

<html>

    <head>

        <title>Registration Request</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css">
       
        <link rel="stylesheet" href="Registration Request\Reg request.css">
       
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

    <body>

        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="Reg request.php" class="active">Registration Request</a></li>
        
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="Reg request.php" class="active first" id="active">Registration Request</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>
                <?php foreach ($Donor_reg as $Donor): ?>
                <div class="reqnotify">
                    <h2>New : Donor Registration Form</h2>
                    <h4><?php echo htmlspecialchars ("Registration form ID: " . $Donor["D_form_ID"]); ?></h4>
                    <button class="seemore"><a href="reqaccept.php?id=<?php echo $Donor['D_form_ID']; ?>">See More</a></button>
                </div>
                <?php endforeach; ?>

            <script src="Header and footer/navmenu.js"></script>
    
            <footer>
                <div class=”footer-section”>
                    <h4>Contact Us</h4>
                    <p>Phone: +9481-33-28-445</p>
                    <p>Email: inf@bloodshare.com</p>
                    <p>Address: No.9,Blood share, Balagolla, Sri lanka</p>
                    <p>Hours: Mon-Fri: 9am – 5pm</p>
                </div>
                
                <div class=”footer-section”>
                    <h4>Follow Us</h4>
                    <a href=https://www.facebook.com/>Facebook</a> | <a href=https://www.youtube.com/>Twitter</a> | <a href=https://www.linkedin.com/uas/login-submit>Instagram</a>
                </div>
                
                <div class=”footer-section”>
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href=”Dashboard.html”>Dashboard</a></li>
                        <li><a href="Reg request.html">Registration Requests</a></li>
                    </ul>
                </div>
                
                <div class=”footer-section”>
                    <h4>Our Mission</h4>
                    <p>Saving lives through blood donation. Your contribution makes a difference!</p>
                </div>
                
                
                
                <div class=”footer-bottom”>
                    <p>&copy; 2024 Blood Donation System | <a href=”#”>Privacy Policy</a> | <a href=”#”>Terms of Service</a></p>
                </div>
             </footer>
    
    </body>
</html>