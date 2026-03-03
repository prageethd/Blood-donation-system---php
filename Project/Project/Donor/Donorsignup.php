<?php

include 'Dbconnection.php';


$d_reg_form = null;
$add_error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
   
        $First_name = $_POST['fname'];
        $Last_name = $_POST['lname'];
        $Address = $_POST['address'];
        $NIC = $_POST['NIC'];
        $Passcode = $_POST['password'];
        $Phone1 = $_POST['Phone1'];
        $Phone2 = $_POST['Phone2'];
        $Email1 = $_POST['Email1'];
        $Email2 = $_POST['Email2'];
        $DOB = $_POST['DOB'];
        $Height = $_POST['height'];
        $Weight = $_POST['weight'];
        $Gender = $_POST['gender'];
        $Blood_type = $_POST['bloodtype'];
        $A1 = $_POST['A1'];
        $A2 = $_POST['A2'];
        $A3 = $_POST['A3'];
        $A4 = $_POST['A4'];
        $A5 = $_POST['A5'];
        $A6 = $_POST['A6'];
        $A7 = $_POST['A7'];
        $A8 = $_POST['A8'];
        $A9 = $_POST['A9'];
        $A10 = $_POST['A10'];


        $hashed_passcode = password_hash( $Passcode, PASSWORD_DEFAULT);

    $stmt_check = $connect->prepare("SELECT * FROM Donor_reg_form WHERE NIC = ? OR Phone_1 = ? OR Email_1 = ?");
    $stmt_check->bind_param("sss", $NIC, $Phone1, $Email1);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        $add_error_msg = "Duplicate entry detected. Please use unique values for NIC, Phone 1, or Email 1.";
    } else {
        // Proceed with insertion
        $stmt = $connect->prepare("INSERT INTO Donor_reg_form (First_Name, Last_Name, Address, NIC, Passcode, Phone_1, Phone_2, Email_1, Email_2, DOB, Height, Weight, Gender, Blood_Type, A1, A2, A3, A4, A5, A6, A7, A8, A9, A10) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssiissssssssssss", $First_name, $Last_name, $Address, $NIC, $hashed_passcode, $Phone1, $Phone2, $Email1, $Email2, $DOB, $Height, $Weight, $Gender, $Blood_type, $A1, $A2, $A3, $A4, $A5, $A6, $A7, $A8, $A9, $A10);

        if ($stmt->execute()) {
            $success_msg = "Submitted the form successfully. We will contact you as soon as possible for a physical test.";
        } else {
            $add_error_msg = "Error adding record: " . $stmt->error;
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>

<html>

    <head>

        <title>Sign Up</title>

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
                
               <h2>Donor Registration Form</h2> <br>
                <b>First name :</b> <input type="text" name="fname" ><br><br>
                <b>Last name :</b> <input type="text" name="lname"><br><br>
                <b>NIC :</b><input type="text" name="NIC"><br><br>
                <b>Password :</b><input type="password" name="password"><br><br>
                <b>Address:</b> 
                <textarea  name="address"></textarea><br><br>
                <b>Phone 1 :</b><input type="text" name="Phone1" ><br><br>
                <b>phone 2:</b><input type="text" name="Phone2"><br><br>
                <b>Email 1 :</b><input type="text" name="Email1"><br><br>
                <b>Email 2 :</b><input type="text" name="Email2"><br><br>
                <b>Date Of Birth :</b><input type="date" name="DOB"><br><br>
                <b>Height :</b><input type="number" name="height"><br><br>
                <b>Weight :</b><input type="number" name="weight"><br><br>
                <b>Gender :</b>
                <input type="radio" name="gender" value="male"> <b>Male</b>
                <input type="radio" name="gender" value="female"> <b>Female</b>
                <br>

                <b>Blood Type :</b><input type="text" name="bloodtype"><br><br>



                 <h3><u>Please read below conditions carefully and fill all the details </u></h3></details> <br><br>
                     
                 <!-- Rules -->
                  <p class="parasign2">
                         1.) Are you age between 18 - 60?
                          <input type="radio" name="A1" value="yes"> Yes
                          <input type="radio" name="A1" value="no">No<br><br>
                         2.) Are you weighted above 50kg
                          <input type="radio" name="A2" value="yes">Yes
                          <input type="radio" name="A2" value="no">No<br><br>
                       
                          3.)Have you ever donated blood?      
                         <input type="radio" name="A3" value="yes">Yes
                         <input type="radio" name="A3" value="no">No<br><br>
                       
                         4.) When was the last time that you donated your blood? &nbsp;           
                         <input type="date" name="A4"> <br><br> 

                         5.)Have you ever had  sexual interelationship
                          <input type="radio" name="A5" value="yes">Yes
                          <input type="radio" name="A5" value="no">No<br><br>

                         6.) Do you have tatoos?
                          <input type="radio" name="A6" value="yes">Yes 
                          <input type="radio" name="A6" value="no">No<br><br>

                         7.) Are you in a pregnant state? 
                         <input type="radio" name="A7" value="yes"> Yes
                         <input type="radio" name="A7" value="no">No<br><br>

                         8.) Are you currently getting any medicine??
                         <input type="radio" name="A8" value="yes"> Yes
                         <input type="radio" name="A8" value="no">No<br><br>

                         9.) Have you ever faced to any operation?
                         <input type="radio" name="A9" value="yes"> Yes
                         <input type="radio" name="A9" value="no">No<br><br>
                        
                         10.)Do you have any of these diseases? (Diabetes,  Cholostrol, Heart diseases ) <br>
                         <input type="radio" name="A10" value="yes"> Yes
                         <input type="radio" name="A10" value="no">No<br><br>

                         
                    </p>     
                <!--___________________________________________________________________________________-->

                <input type="checkbox" name="Accept" value="Accept"> I Accept the Terms of Use & Privacy Policy<br>
                <br>
                <button type="submit" class="signup"> <b>Sign Up </b></button>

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