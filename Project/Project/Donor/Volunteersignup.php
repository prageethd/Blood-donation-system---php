<?php

include 'Dbconnection.php';


$add_error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
   
        $First_name = $_POST['fname'];
        $Last_name = $_POST['lname'];
        $Address = $_POST['address'];
        $NIC = $_POST['NIC'];
        $Passcode = $_POST['password'];
        $Orgname = $_POST['orgname'];
        $Phone1 = $_POST['Phone1'];
        $Phone2 = $_POST['Phone2'];
        $Email1 = $_POST['Email1'];
        $Email2 = $_POST['Email2'];
      


        $hashed_passcode = password_hash( $Passcode, PASSWORD_DEFAULT);

    $stmt_check = $connect->prepare("SELECT * FROM volunteer_reg_form WHERE NIC = ? OR Phone_1 = ? OR Email_1 = ?");
    $stmt_check->bind_param("sss", $NIC, $Phone1, $Email1);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        $add_error_msg = "Duplicate entry detected. Please use unique values for NIC, Phone 1, or Email 1.";
    } else {
        // Proceed with insertion
        $stmt = $connect->prepare("INSERT INTO volunteer_reg_form (First_Name, Last_Name, Address, NIC, Passcode, Org_name, Phone_1, Phone_2, Email_1, Email_2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssss", $First_name, $Last_name, $Address, $NIC, $hashed_passcode,  $Orgname, $Phone1, $Phone2, $Email1, $Email2);

        if ($stmt->execute()) {
            $success_msg = "Submitted the form successfully. You will get the login credentials from the email ";
        } else {
            $add_error_msg = "Error signin up: " . $stmt->error;
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html>

    <head>

        <title>Sign Up </title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css">
        <link rel="stylesheet" href="Sign up page/signin.css">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>


    <body>
        
        <div class="header">

            <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
            
            </div>
    
            <ul class="navbar" id="navbar">
    
                <li class="menuicon" id="menuicon">☰</li>
                <li><a href="Home.html" class="active">Home</a></li>
                <li><a href="Event.php">Events</a></li>
                <li><a href="Instructions.html">Instructions</a></li>
                <li><a href="ContactUs.html">Contact Us</a></li>
                <li><a href="AboutUs.html">About Us</a></li>
            
            </ul>
    
            <ul class="navmenu" id="navmenu">
    
    
                <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
                <li><a href="Home.html" class="active first" id="active">Home</a></li>
                <li><a href="Event.php">Events</a></li>
                <li><a href="Instructions.html">Instructions</a></li>
                <li><a href="ContactUs.html">Contact Us</a></li>
                <li><a href="AboutUs.html">About Us</a></li>
                <li><a href="Calendar.html">Calendar</a></li>
            
            </ul>
                    <p class="parasign "> <b><h1><center>Hello!</b> <br>Create A New Account</center></h1></p>        
                    <p class = "parasign"><b>Let's set up your account</b></p>
    
                    <center> <button class="btnsign"> <a href="Donorsignup.php">Donor</a></button> <button class="btnsign"><a href="Volunteersignup.php"> Volunteer</a></button></center> <br><br>
                    <form method="POST" class="formsign">
                    <div class="textali">
                   <h2>Volunteer Registration Form</h2> <br>
                    <b>First Name :</b> <input type="text" name="fname"><br><br>
                    <b>Last name : </b> <input type="text" name="lname"><br><br>
                    <b>NIC:   </b>  <input type="text" name="NIC"><br><br>
                    <b>Password :</b><input type="text" name="password"><br><br>
                    <b>Organization Name :</b><input type="text" name="orgname"><br><br>
                    <b>Address :</b><input type="text" name="address"><br><br>
                    <b>Phone 1 :</b><input type="text" name="Phone1"><br><br>
                    <b>Phone 2 :</b><input type="text" name="Phone2"><br><br>
                    <b>Email 1 :</b><input type="text" name="Email1" ><br><br>
                    <b>Email2 :</b><input type="text" name="Email2" ><br>
                     </div>
    
                     <h3><u>Please read below conditions carefully and fill all the details </u></h3></details> <br><br>
                    
                    <!--___________________________________________________________________________________-->
    
                    <input type="checkbox" name="Accept" value="Accept"> I Accept the Terms of Use & Privacy Policy<br>
                    <br>
                    <button class="signup"> <b>Sign Up </b></button>

                    <?php if ($success_msg): ?>
                    <p style="color: green;"><?php echo $success_msg; ?></p><br/><br/>
                    <button><a href="Home.html">Back to Home</a></button>
                    <?php endif; ?>

                    <?php if ($add_error_msg): ?>
                    <p style="color: red;"><?php echo $add_error_msg; ?></p>
                    <?php endif; ?>

                </form>
            <script src="Header and footer/navmenu.js"></script>

        
    
     
        </body>
    </html>



