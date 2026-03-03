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

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>
        <link rel="stylesheet" href="Dashboard page\dashboard.css">

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

    <body>

        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php" class="active">Dashboard</a></li>
            <li><a href="Request.php">Request</a></li>
            <li><a href="Review.html">Review</a></li>
            <li><a href="History.html">History</a></li>
        
        </ul>

        <button type="button" class="button1"><a href="session.php?logout=true">Log Out</a></button>


        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="active first" id="active">Dashboard</a></li>
            <li><a href="Request.php">Request</a></li>
            <li><a href="Review.html">Review</a></li>
            <li><a href="History.html">History</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>

            <div class="backimage">
            <img src="Image/jkl.png"></image>
            </div>
        <p class="paradash">

        Welcome to 
        </p>

        <p class="paradash1">
            Blood
        </p>

        <p class="paradash2">
            Share~
        </p>

        <p class="paradash3">
            Thanks for your valuable support...
        </p>

        <table border="4" height="150px" width="450px" bgcolor="pink" bordercolor="royalblue" align="center">
            <tr>
                <th>
                    <h2>Request for a <br>event</h2>
                    <a href="Request.html" class="reqshortcut">Request</a>
                </th>
            </tr>
        </table>

        <table border="5" width="800px" height="400px" bgcolor="white" bordercolor="royalblue" align="center">
            <tr>
                <th>
                    <h2><b><u>Services we receive from Volunteers!!!</u></b></h2>
                    <p>Volunteers play a vital role in blood donation programs, acting as the backbone of these life-saving initiatives. As sponsors of such programs, volunteers contribute their time, energy, and resources to ensure the smooth operation of donation drives and raise awareness about the importance of donating blood.<br><br> They help with organizing events, managing logistics, recruiting donors, and providing support to healthcare staff. Their efforts help ensure a steady supply of blood for hospitals, which is crucial for patients in need of transfusions during surgeries, accidents, or treatments for severe illnesses. By sponsoring blood donation programs, volunteers not only contribute to the well-being of their community but also foster a culture of compassion, generosity, and civic responsibility. Their commitment saves countless lives and inspires others to participate in this noble cause.</p>
                </th>
            </tr>
        </table>

        <table border="3" height="150px" width="450px" bgcolor="pink" bordercolor="royalblue" align="center">
            <tr>
                <th>
                    <h2>View calender page</h2>
                    <a href="Calendar.html" class="calshortcut">Calender</a>
                </th>
            </tr>
        </table>
        <br>

        <div id="clock">00:00:00</div>

        
        <script src="Header and footer/navmenu.js"></script>
        <script src="Dashboard page\dashboard.js"></script>

        


    </body>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 Blood Share | All rights reserved.</p>
            <ul class="socials">
                <button><li><a href="https://www.facebook.com/">Facebook</a></li></button>
                <button><li><a href="https://www.instagram.com/">Instagram</a></li></button>
                <button><li><a href="https://www.youtube.com/">YouTube</a></li></button>
                <button><li><a href="https://www.linkedin.com/uas/login-submit">LinkedIn</a></li></button>
            </ul>
        </div>
        </footer>
</html>