<?php
include("Dbconnection.php"); 

$add_error_msg = "";
$success_msg = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $stmt = $connect->prepare("SELECT * FROM donor_reg_form WHERE D_form_ID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $req = $result->fetch_assoc();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
   
    $First_name = $_POST['fname'];
    $Last_name = $_POST['lname'];
    $Address = $_POST['address'];
    $NIC = $_POST['NIC'];
    $Phone1 = $_POST['Phone1'];
    $Phone2 = $_POST['Phone2'];
    $Email1 = $_POST['Email1'];
    $Email2 = $_POST['Email2'];
    $DOB = $_POST['DOB'];
    $Height = $_POST['height'];
    $Weight = $_POST['weight'];
    $Gender = $_POST['gender'];
    $Blood_type = $_POST['bloodtype'];
    $lastdonatedate = $_POST['ldonatedate'];
    $hashed_passcode = $req['Passcode'];


    
    $stmt = $connect->prepare("INSERT INTO approved_donor_reg_form (First_Name, Last_Name, Address, NIC, Passcode, Phone_1, Phone_2, Email_1, Email_2, DOB, Height, Weight, Gender, Blood_Type, Last_donate_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssiisss", $First_name, $Last_name, $Address, $NIC, $hashed_passcode, $Phone1, $Phone2, $Email1, $Email2, $DOB, $Height, $Weight, $Gender, $Blood_type, $lastdonatedate );

    if ($stmt->execute()) {
        $success_msg = "Submitted the form successfully..";
    } else {
        $add_error_msg = "Error adding record: " . $stmt->error;
    }

    $stmt->close();
}


?>

<!DOCTYPE html>

<html>

    <head>

        <title>Donor Answer Form</title>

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

 
            <form method="POST" class="formsign">
                
                <h2>Donor Answer Form</h2> <br>
                 <b>First name :</b> <input type="text" name="fname" value="<?php echo $req['First_Name']; ?>" ><br><br>
                 <b>Last name :</b> <input type="text" name="lname" value="<?php echo $req['Last_Name']; ?>"><br><br>
                 <b>NIC :</b><input type="text" name="NIC" value="<?php echo $req['NIC']; ?>"><br><br>
                 <b>Address:</b> 
                 <textarea  name="address"><?php echo $req['Address']; ?></textarea><br><br>
                 <b>Phone 1 :</b><input type="text" name="Phone1" value="<?php echo $req['Phone_1']; ?>" ><br><br>
                 <b>phone 2:</b><input type="text" name="Phone2" value="<?php echo $req['Phone_2']; ?>" ><br><br>
                 <b>Email 1 :</b><input type="text" name="Email1" value="<?php echo $req['Email_1']; ?>" ><br><br>
                 <b>Email 2 :</b><input type="text" name="Email2" value="<?php echo $req['Email_2']; ?>" ><br><br>
                 <b>Date Of Birth :</b><input type="date" name="DOB" value="<?php echo $req['DOB']; ?>" ><br><br>
                 <b>Height :</b><input type="number" name="height" value="<?php echo $req['Height']; ?>" ><br><br>
                 <b>Weight :</b><input type="number" name="weight" value="<?php echo $req['Weight']; ?>" ><br><br>
                 <b>Gender :</b>
                 <input type="radio" name="gender" value="Male" <?php echo ($req['Gender'] == 'male') ? 'checked' : ''; ?>> <b>Male</b>
                 <input type="radio" name="gender" value="Female" <?php echo ($req['Gender'] == 'female') ? 'checked' : ''; ?>> <b>Female</b>
                 <br><br>
 
                 <b>Blood Type :</b><input type="text" name="bloodtype"  value="<?php echo $req['Blood_Type']; ?>"><br><br>
                      
                 
                   <p class="parasign2">
                          1.) Are you age between 18 - 60?
                          <input type="radio" name="A1" value="yes" <?php echo ($req['A1'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A1" value="no" <?php echo ($req['A1'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
                          2.) Are you weighted above 50kg
                          <input type="radio" name="A2" value="yes" <?php echo ($req['A2'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A2" value="no" <?php echo ($req['A2'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
                           3.)Have you ever donated blood?      
                           <input type="radio" name="A3" value="yes" <?php echo ($req['A3'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                           <input type="radio" name="A3" value="no" <?php echo ($req['A3'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                           <br><br>
                        
                          4.) When was the last time that you donated your blood? &nbsp;           
                          <input type="date" name="ldonatedate"  value="<?php echo $req['A4']; ?>"> <br><br> 
 
                          5.)Have you ever had  sexual interelationship
                          <input type="radio" name="A5" value="yes" <?php echo ($req['A5'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A5" value="no" <?php echo ($req['A5'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
 
                          6.) Do you have tatoos?
                          <input type="radio" name="A6" value="yes" <?php echo ($req['A6'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A6" value="no" <?php echo ($req['A6'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
 
                          7.) Are you in a pregnant state? 
                          <input type="radio" name="A7" value="yes" <?php echo ($req['A7'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A7" value="no" <?php echo ($req['A7'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
 
                          8.) Are you currently getting any medicine??
                          <input type="radio" name="A8" value="yes" <?php echo ($req['A8'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A8" value="no" <?php echo ($req['A8'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
                          9.) Have you ever faced to any operation?
                          <input type="radio" name="A9" value="Male" <?php echo ($req['A9'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A9" value="no" <?php echo ($req['A9'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
                         
                          10.)Do you have any of these diseases? (Diabetes,  Cholostrol, Heart diseases ) <br>
                          <input type="radio" name="A10" value="yes" <?php echo ($req['A10'] == 'yes') ? 'checked' : ''; ?>> <b>Yes</b>
                          <input type="radio" name="A10" value="no" <?php echo ($req['A10'] == 'no') ? 'checked' : ''; ?>> <b>No</b>
                          <br><br>
 
                          
                     </p>     

                 <br>
                 <button type="submit" class="signup"> <b>Submit</b></button>

                    <?php if ($success_msg): ?>
                    <p style="color: green;"><?php echo $success_msg; ?></p><br/><br/>
                    <button><a href="Dashboard.php">Back to Dashboard</a></button>
                    <?php endif; ?>

                    <?php if ($add_error_msg): ?>
                    <p style="color: red;"><?php echo $add_error_msg; ?></p>
                    <?php endif; ?>

             </form>

             <script src="Header and footer/navmenu.js"></script>
    
    

</body>
</html>
