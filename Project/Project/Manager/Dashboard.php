<?php

include 'session.php';

checkSession();

?>


<!DOCTYPE html>

<html>

    <head>

        <title>Dashboard</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link  rel="stylesheet" href="Header and footer/headerandfooter.css"/>
        <link  rel="stylesheet" href="Dashboard page/Dashboard.css"/>
        

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

    <body>


        
        
        
    
        
        
        <div class="Logoutbutton"><button><a href="session.php?logout=true">Log out</a></button>
        </div>



        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php" class="active">Dashboard</a></li>
            <li><a href="Inventory.php">Inventory</a></li>
            <li><a href="Analysis.html">Analysis</a></li>
            <li><a href="Requests.php">Requests</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="active first" id="active">Dashboard</a></li>
            <li><a href="Inventory.php">Inventory</a></li>
            <li><a href="Analysis.html">Analysis</a></li>
            <li><a href="Requests.php">Requests</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>
        

       
        <div class="dashboard">
            <h1>Blood percentages</h1>
            <table>
                <tr>
                    <th>Blood Type</th>
                    <th>Percentage</th>
                </tr>
                <tr>
                    <td>A+</td>
                    <td>
                        <div class="percentage-bar">
                            <div class="percentage-fill" id="a-positive-fill"></div>
                        </div>
                        <span id="a-positive-percent">0%</span>
                    </td>
                </tr>
                <tr>
                    <td>O+</td>
                    <td>
                        <div class="percentage-bar">
                            <div class="percentage-fill" id="o-positive-fill"></div>
                        </div>
                        <span id="o-positive-percent">0%</span>
                    </td>
                </tr>
                <tr>
                    <td>B+</td>
                    <td>
                        <div class="percentage-bar">
                            <div class="percentage-fill" id="b-positive-fill"></div>
                        </div>
                        <span id="b-positive-percent">0%</span>
                    </td>
                </tr>
                <tr>
                    <td>AB+</td>
                    <td>
                        <div class="percentage-bar">
                            <div class="percentage-fill" id="ab-positive-fill"></div>
                        </div>
                        <span id="ab-positive-percent">0%</span>
                    </td>
                </tr>
            </table>
        </div>
              
    </br>
</br> 

        <div class="dashboard">

            <button class="celbutton"><a href="Calendar page\Calendarcss.css" class="Dashboardcalender">calender </button>

        </div>

        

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
                    <li><a href="Dashboard.html">Dashboard</a></li>
                    <li><a href="Inventory.html">Inventory</a></li>
                    <li><a href="Analysis.html">Analysis</a></li>
                    <li><a href="Requests.html">Requests</a></li>
                    <li><a href="Calendar.html">Calendar</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Our Mission</h4>
                <p>Saving lives through blood donation. Your contribution makes a difference!</p>
            </div>
            
            
            
            <div class="footer-bottom">
                <p>&copy; 2024 Blood Donation System | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
         </footer>

           

        <script src="Dashboard page/Dashboard.js"></script>
        <script src="Header and footer/navmenu.js"></script>

        
    </body>
</html>