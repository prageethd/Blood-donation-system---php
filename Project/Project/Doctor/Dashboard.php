<?php

include 'session.php';

include("Dbconnection.php"); 

checkSession();

$result = $connect->query("SELECT COUNT(*) AS count FROM donor_reg_form"); 
$tot_req = $result->fetch_assoc();

?>



<!DOCTYPE html>

<html>

    <head>

        <title>Blood</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>

        <link rel="stylesheet" href="Dashboard\Dashboard.css"/>

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

    <body>

        <button class="btnreg"><a href="session.php?logout=true">Log Out</a></button>
        
        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php" class="active">Dashboard</a></li>
            <li><a href="Reg request.php">Registration Request</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first" class="active" id="active">Dashboard</a></li>
            <li><a href="Reg request.php">Registration Request</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>
    <main>
        <div class="request-section">
            <div class="new-request">
                <h2>New Request</h2>
                <div class="toggle">
                    <input type="checkbox" id="notification" checked>
                    <label for="notification">Off</label>
                    <input type="checkbox" id="notification" checked>
                    <label for="notification">On</label>
                </div>
            </div>

            <div class="total-requests">
                <h2>Total Requests</h2>
                <p><?php echo htmlspecialchars($tot_req["count"]); ?></p> 
            </div>
        </div>

        <div class="analytics-section">
          
                <img src="Image/OIP (1).jpeg" width="650px" height="350px" alt="Annual Requests Graph"> 
            
                
                <div class = "calendar">
        
                    <div class="calendar-header">
                
                        <input type ="button" value="<" id = "back" />
            
                        <p id="currentdate"></p>
            
                        <input type ="button" value=">" id = "forward"/>
                
                    </div>
            
                    <hr/>
            
                    <table id="table" ></table>
            
                </div>

    <script src="Calendar page/Calendarjs.js"></script>
                
                   
                </a>
            </div>
        </div>
    </main>
    <footer>
        <div class="footer-section">
            <h4>Contact Us</h4>
            <p>Phone: +9481-33-28-445</p>
            <p>Email: inf@bloodshare.com</p>
            <p>Address: No.9,Blood share, Balagolla, Sri lanka</p>
            <p>Hours: Mon-Fri: 9am - 5pm</p>
        </div>
        
        <div class="footer-section">
            <h4>Follow Us</h4>
            <a href="https://www.facebook.com/">Facebook</a> | <a href="https://www.youtube.com/">Twitter</a> | <a href="https://www.linkedin.com/uas/login-submit">Instagram</a>
        </div>
        
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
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
                


    <script src="Header and footer\navmenu.js"></script>
</body>
</html>
