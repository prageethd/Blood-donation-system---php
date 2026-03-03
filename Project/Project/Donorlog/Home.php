<?php

include("Dbconnection.php");

include("session.php");

checkSession();

?>

<!DOCTYPE html>

<html>

    <head>

        <title>Home</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css">
        <link rel="stylesheet" href="Calendar page/Calendarcss.css">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
        <link rel="stylesheet" href="Home/home.css">
    
    </head>

    
    <button class="btnreg"><a href="session.php?logout=true">Log Out</a></button>
    
        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        
        
         

    </div>
    <body>
        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Home.php" class="active">Home</a></li>
            <li><a href="Event.php">Events</a></li>
            <li><a href="Instructions.html">Instructions</a></li>
            <li><a href="ContactUs.html">Contact Us</a></li>
            <li><a href="AboutUs.php">About Us</a></li>
            
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Home.php" class="active first" id="active">Home</a></li>
            <li><a href="Event.php">Events</a></li>
            <li><a href="Instructions.html">Instructions</a></li>
            <li><a href="ContactUs.html">Contact Us</a></li>
            <li><a href="AboutUs.php">About Us</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>  
        <br><br>
      <!--  adding image and details-->
         

       
       <!--image slider-->
 <center>      
<form class="formhome">
  <div class="slider parahome2"> 
    <div class="images">
        
        <input type="radio" name="slide" id="img1" checked>
        <input type="radio" name="slide" id="img2">
        <input type="radio" name="slide" id="img3">
        <input type="radio" name="slide" id="img4">

        <img src="Image last/one.jpeg" class="m1">
        <img src="Image last/two.jpeg" class="m2">
        <img src="Image last/three.jpeg" class="m3">
        <img src="Image last/four.jpeg" class="m4">
         
    </div>
          <div class="dots">
            <label for="img1"></label>
            <label for="img2"></label>
            <label for="img3"></label>
            <label for="img4"></label>

        </div>       
        <p class="parahome2"> <h3>Please slide and carefully read our story to get us know well </h3></p>    
    </div>
</form>
</center>
    <br>
<!--______________________________________________________________-->> 
     <center>
        <br><br><br>
      <p class="parahome"><b><br>Do you like to become a donor? <br><br><button class="b1">Read more</button>
      </b> <br> </p>
      <p class="parahome"><b><br>Do you like to become  a volunteer?<br><br><button class="b1">Read more</button></b> </p>
      </center>
      
      
      
        <!--calander-->
        <div class = "calendar ">
        <div class="calendar-header">
    
            <input type ="button" value="<" id = "back"/>

            <p id="currentdate"></p>

            <input type ="button" value=">" id = "forward"/>
    
        </div>
      <hr/>

      <table id="table" ></table>

  </div>

  <script src="Header and footer/navmenu.js"></script>
  <script src="Calendar page/Calendarjs.js"></script>



    </body>
</html>