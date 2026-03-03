<?php

include 'Dbconnection.php';


$donor = null;
$fetch_error_msg = "";
$add_error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    if(isset($_POST['donor_reg_form_id'])) 
    {
        
        $donor_reg_form_id = $_POST['donor_reg_form_id'];

   
        $stmt = $connect->prepare("SELECT * FROM approved_donor_reg_form WHERE Ad_form_ID = ?");
        $stmt->bind_param("i", $donor_reg_form_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) 
        {
            $donor = $result->fetch_assoc();
        } 
        else 
        {
            $fetch_error_msg = "No donor found with this ID.";
        }

    $stmt->close();
    }
    else
    {
        $Donorid = $_POST['donorid'];
        $Firstname = $_POST['fname'];
        $Lastname = $_POST['lname'];
        $Address = $_POST['address'];
        $NIC = $_POST['NIC'];
        $Phone1 = $_POST['phone_1'];
        $Phone2 = $_POST['phone_2'];
        $Email1 = $_POST['email_1'];
        $Email2 = $_POST['email_2'];
        $DOB = $_POST['dob'];
        $Height = $_POST['height'];
        $Weight = $_POST['weight'];
        $Gender = $_POST['gender'];
        $Bloodtype = $_POST['blood_type'];
        $Ldonatedate = $_POST['last_donate_date'];
        $Password = $_POST['password'];
        $addDate = date('Y-m-d');
    
        
        if (empty($Phone1)) {
            $add_error_msg = "Phone 1 is required.";
            exit;
        }
    
        if (empty($Email1)) {
            $add_error_msg = "Email 1 is required.";
            exit;
        }
    
       
    
        
        $stmt = $connect->prepare("INSERT INTO Donor (Donor_ID, First_Name, Last_Name, Address, NIC, Passcode, DOB, Height, Weight, Gender, Blood_Type, Last_donate_date, ADD_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param( "sssssssiissss", $Donorid, $Firstname,  $Lastname, $Address,  $NIC, $Password, $DOB, $Height, $Weight, $Gender, $Bloodtype, $Ldonatedate, $addDate);
    
        if ($stmt->execute()) {
    
            if (!empty($Phone1)) {
                $stmt_phone = $connect->prepare("INSERT INTO Donor_phone (Donor_ID, Phone_no) VALUES (?, ?)");
                $stmt_phone->bind_param("ss", $Donorid, $Phone1);
                $stmt_phone->execute();
                $stmt_phone->close();
            }
    
           
            if (!empty($Phone2)) {
                $stmt_phone2 = $connect->prepare("INSERT INTO Donor_phone (Donor_ID, Phone_no) VALUES (?, ?)");
                $stmt_phone2->bind_param("ss", $Donorid, $Phone2);
                $stmt_phone2->execute();
                $stmt_phone2->close();
            }
    
           
            if (!empty($Email1)) {
                $stmt_email = $connect->prepare("INSERT INTO Donor_email (Donor_ID, Email) VALUES (?, ?)");
                $stmt_email->bind_param("ss", $Donorid, $Email1);
                $stmt_email->execute();
                $stmt_email->close();
            }
    
           
            if (!empty($Email2)) {
                $stmt_email2 = $connect->prepare("INSERT INTO Donor_email (Donor_ID, Email) VALUES (?, ?)");
                $stmt_email2->bind_param("ss", $Donorid, $Email2);
                $stmt_email2->execute();
                $stmt_email2->close();
            }
    
            $success_msg = "Donor added successfully!";
        } 
        else 
        {
            $add_error_msg = "Error adding donor: " . $stmt->error;
        }
    
        $stmt->close();
    }
}
?>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Add Donor</title>
    <link href="Donor page\adddonor.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Add New Donor</h1>

<form method="POST">
    <label for="donor_reg_form_id">Enter Registration Form ID:</label>
    <input type="text" id="donor_reg_form_id" name="donor_reg_form_id" required>
    <button type="submit">Fetch Details</button>
    <?php if ($fetch_error_msg): ?>
        <p class="error"><?php echo $fetch_error_msg; ?></p>
    <?php endif; ?>

</form>


<?php if ($donor): ?>
    
    <form method="POST">
        
        <label for="donorid">Donor ID:</label>
        <input type="text" id="donorid" name="donorid" required><br>
         
        <label for="fname">First name:</label>
        <input type="text" id="fname" name="fname" value="<?php echo $donor['First_Name']; ?>" required><br>
         
        <label for="lname">Last Name:</label>
        <input type="text" id="lname" name="lname" value="<?php echo $donor['Last_Name']; ?>" required><br>

        <label for="address">Address:</label>
        <textarea id="address" name="address" required><?php echo $donor['Address']; ?></textarea><br>

        <label for="NIC">NIC:</label>
        <input type="text" id="NIC" name="NIC" value="<?php echo $donor['NIC']; ?>" required><br>

        <label for="phone_1">Phone 1:</label>
        <input type="text" id="phone_1" name="phone_1" value="<?php echo $donor['Phone_1']; ?>" required><br>

        <label for="phone_2">Phone 2:</label>
        <input type="text" id="phone_2" name="phone_2" value="<?php echo $donor['Phone_2']; ?>"><br>

        <label for="email_1">Email 1:</label>
        <input type="email" id="email_1" name="email_1" value="<?php echo $donor['Email_1']; ?>" required><br>

        <label for="email_2">Email 2:</label>
        <input type="email" id="email_2" name="email_2" value="<?php echo $donor['Email_2']; ?>"><br>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" value="<?php echo $donor['DOB']; ?>" required><br>

        <label for="height">Height (cm):</label>
        <input type="number" id="height" name="height" value="<?php echo $donor['Height']; ?>" required><br>

        <label for="weight">Weight (kg):</label>
        <input type="number" id="weight" name="weight" value="<?php echo $donor['Weight']; ?>" required><br>

        <label for="gender">Gender:</label>
        <input type="radio" name="gender"  value="Male" <?php echo ($donor['Gender'] == 'Male') ? 'checked' : ''; ?>/>Male
        <input type="radio" name="gender" value="Female" <?php echo ($donor['Gender'] == 'Female') ? 'checked' : ''; ?>/>Female <br>

        <label for="blood_type">Blood Type:</label>
        <input type="text" id="blood_type" name="blood_type" value="<?php echo $donor['Blood_Type']; ?>" required><br>

        <label for="last_donate_date">Last Donation Date:</label>
        <input type="date" id="last_donate_date" name="last_donate_date" value="<?php echo $donor['Last_donate_date']; ?>" required><br>

        <input type="hidden" name="password" value="<?php echo $donor['Passcode']; ?>">

        <button type="submit">Add Donor</button>

    
    </form>
<?php endif; ?>

    <?php if ($success_msg): ?>
        <p class="success"><?php echo $success_msg; ?></p>
        <a href='Donor.php' class='edit'>Back</a> 
    <?php endif; ?>

    <?php if ($add_error_msg): ?>
        <p class="error"><?php echo $add_error_msg; ?></p>
    <?php endif; ?>

<?php
$connect->close();
?>

</body>

</html>