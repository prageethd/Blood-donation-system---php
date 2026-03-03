<?php

include 'Dbconnection.php';


$add_error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
   
        $Program_name = $_POST['P_name'];
        $Location = $_POST['Location'];
        $Program_date = $_POST['P_date'];
        $Start_time = $_POST['S_time'];
        $End_time = $_POST['E_time'];
        $Description = $_POST['Description'];
        
       

        $stmt = $connect->prepare("INSERT INTO program_req_form (Program_Name, Location, P_date, Start_time, End_time, Description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $Program_name, $Location, $Program_date, $Start_time, $End_time,  $Description);

        if ($stmt->execute()) {
            $success_msg = "Submitted the form successfully. You will get the login credentials from the email ";
        } else {
            $add_error_msg = "Error signin up: " . $stmt->error;
        }

        $stmt->close();
    
}

?>


<!DOCTYPE html>

<html>

    <head>

        <title>Request</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>

        <link rel="stylesheet" href="Request page\reqcontent.css"/>

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>
   
    <body bgcolor="lightblue">

        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="Request.php" class="active">Request</a></li>
            <li><a href="Review.html">Review</a></li>
            <li><a href="History.html">History</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Request.php"  class="active" id="active">Request</a></li>
            <li><a href="Review.html">Review</a></li>
            <li><a href="History.html">History</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>

        <h1 align="center">Hello !<br>Let Us Help With Your Events....</h1><br>
        <hr class="reqhr">
        <table align="center">
    <table border="5" width="40%" align="center" bordercolor="royalblue" bgcolor="pink">
		<tr>
            <th>
                <form method="POST">
                    <section class="form">
                        
                        <p>
                            <label for="Program Name">Program Name:</label><input type="text" name="P_name" required="yes" placeholder="Program Name"><br>
                        </p>
                        <p>
                            <lable for="Location">Location:</lable><input type="text" name="Location" required="yes" placeholder="Location"><br>
                        </p>
                        <p>
                            <label for="Date">Date:</label><input type="date" name="P_date"><br>
                        </p>
                        <p>
                            <lable for="Start Time">Start Time:</lable><input type="text" name="S_time" required="yes" placeholder="A.M / P.M">
                        </p>
                        <p>
                            <lable for="End Time">End Time:</lable><input type="text" name="E_time" required="yes" placeholder="A.M / P.M">
                        </p>
                        <p>
                            <label for="Description">Description:</label><textarea cols="50" rows="8" name="Description"></textarea><br>
                        </p>
                    </section>
                    <br>
                    <br>
                    <input type="SUBMIT" class="SUBMIT" value="Submit">
		            <input type="RESET" class="RESET"name="">

                    <?php if ($success_msg): ?>
                    <p style="color: green;"><?php echo $success_msg; ?></p><br/><br/>
                    <button><a href="Dashboard.php">Back to Home</a></button>
                    <?php endif; ?>

                    <?php if ($add_error_msg): ?>
                    <p style="color: red;"><?php echo $add_error_msg; ?></p>
                    <?php endif; ?>
                </form>
            </th>
        </tr>
	</table>
    <br>
    <hr class="reqhr">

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
        

        <script src="Header and footer/navmenu.js"></script>


    </body>
</html>