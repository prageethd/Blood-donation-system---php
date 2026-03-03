<?php

include("Dbconnection.php");



$result = $connect->query("SELECT COUNT(*) AS count FROM donor"); 
$tot_donors = $result->fetch_assoc();

$result = $connect->query("SELECT COUNT(*) AS count FROM volunteer"); 
$tot_volunteers = $result->fetch_assoc();

$result = $connect->query("SELECT COUNT(*) AS count  FROM doctor"); 
$tot_doctor = $result->fetch_assoc();

$result = $connect->query("SELECT COUNT(*) AS count  FROM manager"); 
$tot_manager = $result->fetch_assoc();

$result = $connect->query("SELECT COUNT(*) AS count  FROM blood_donation_program"); 
$tot_event = $result->fetch_assoc();

?>

<!DOCTYPE html>

<html>

    <head>

        <title>Dashboard</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>

        <link rel="stylesheet" href="Dashboard\dashboard.css"/>

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

    <body>


        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>


        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php" class="active">Dashboard</a></li>
            <li><a href="Donor.php">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="active first" id="active">Dashboard</a></li>
            <li><a href="Donor.php">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>
        
        <div class="boxraw">

        <div class="box">
            <h1 class="header">Donor</h1> <br/><br/>
            <h3>Total</h3> <br/>
            <h5><?php echo $tot_donors['count']; ?> </h5>
        </div>

        <div class="box">
            <h1 class="header">Volunteer</h1> <br/><br/>
            <h3>Total</h3> <br/>
            <h5><?php echo $tot_volunteers['count']; ?> </h5>
        </div>

        <div class="box">
            <h1 class="header">Doctor</h1> <br/><br/>
            <h3>Total</h3> <br/>
            <h5><?php echo $tot_doctor['count']; ?> </h5>
        </div>

        <div class="box">
            <h1 class="header">Manager</h1> <br/><br/>
            <h3>Total</h3> <br/>
            <h5><?php echo $tot_manager['count']; ?> </h5>
        </div>

        <div class="box">
            <h1 class="header">Event</h1> <br/><br/>
            <h3>Total</h3> <br/>
            <h5><?php echo $tot_event['count']; ?> </h5>
        </div>

        </div>

        

        <script src="Header and footer/navmenu.js"></script>


    </body>
</html>