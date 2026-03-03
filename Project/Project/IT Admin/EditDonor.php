<?php
include 'Dbconnection.php';

$donor = null;
$fetch_error_msg = "";
$success_msg = "";
$add_error_msg = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $stmt = $connect->prepare("SELECT * FROM Donor WHERE Donor_ID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $donor = $result->fetch_assoc();
    $stmt->close();

   
    $phone_stmt = $connect->prepare("SELECT Phone_no FROM Donor_Phone WHERE Donor_ID = ?");
    $phone_stmt->bind_param("s", $id);
    $phone_stmt->execute();
    $phone_result = $phone_stmt->get_result();
    $phones = [];
    while ($row = $phone_result->fetch_assoc()) {
        $phones[] = $row['Phone_no'];
    }
    $phone_stmt->close();

    
    $email_stmt = $connect->prepare("SELECT Email FROM Donor_Email WHERE Donor_ID = ?");
    $email_stmt->bind_param("s", $id);
    $email_stmt->execute();
    $email_result = $email_stmt->get_result();
    $emails = [];
    while ($row = $email_result->fetch_assoc()) {
        $emails[] = $row['Email'];
    }
    $email_stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    $current_phone1 = isset($phones[0]) ? $phones[0] : '';
    $current_phone2 = isset($phones[1]) ? $phones[1] : '';
    $current_email1 = isset($emails[0]) ? $emails[0] : '';
    $current_email2 = isset($emails[1]) ? $emails[1] : '';

    
    $update_donor_stmt = $connect->prepare("UPDATE Donor SET First_Name = ?, Last_Name = ?, Address = ?, NIC = ?, DOB = ?, Height = ?, Weight = ?, Gender = ?, Blood_Type = ?, Last_donate_date = ? WHERE Donor_ID = ?");
    $update_donor_stmt->bind_param("sssssiissss", $Firstname, $Lastname, $Address, $NIC, $DOB, $Height, $Weight, $Gender, $Bloodtype, $Ldonatedate, $Donorid);

    if ($update_donor_stmt->execute()) {
       
        
        if ($Phone1 !== $current_phone1) {
            if ($current_phone1) {
                $update_phone_stmt = $connect->prepare("UPDATE Donor_Phone SET Phone_no = ? WHERE Donor_ID = ? AND Phone_no = ?");
                $update_phone_stmt->bind_param("sss", $Phone1, $Donorid, $current_phone1);
                $update_phone_stmt->execute();
                $update_phone_stmt->close();

            } else {
                $insert_phone_stmt = $connect->prepare("INSERT INTO Donor_Phone (Donor_ID, Phone_no) VALUES (?, ?)");
                $insert_phone_stmt->bind_param("ss", $Donorid, $Phone1);
                $insert_phone_stmt->execute();
                $insert_phone_stmt->close();
            }
        }
    
        if ($Phone2 !== $current_phone2) {
            if ($current_phone2) {
                
                $update_phone2_stmt = $connect->prepare("UPDATE Donor_Phone SET Phone_no = ? WHERE Donor_ID = ? AND Phone_no = ?");
                $update_phone2_stmt->bind_param("sss", $Phone2, $Donorid, $current_phone2);
                $update_phone2_stmt->execute();
                $update_phone2_stmt->close();
            } else {
                
                $insert_phone2_stmt = $connect->prepare("INSERT INTO Donor_Phone (Donor_ID, Phone_no) VALUES (?, ?)");
                $insert_phone2_stmt->bind_param("ss", $Donorid, $Phone2);
                $insert_phone2_stmt->execute();
                $insert_phone2_stmt->close();
            }
        }

        if ( $Email1 !==  $current_email1) {
            if ($current_email1) {
                $update_email_stmt = $connect->prepare("UPDATE Donor_email SET Email = ? WHERE Donor_ID = ? AND Email = ?");
                $update_email_stmt->bind_param("sss", $Email1, $Donorid, $current_email1);
                $update_email_stmt->execute();
                $update_email_stmt->close();

            } else {
                $insert_email_stmt = $connect->prepare("INSERT INTO Donor_Email (Donor_ID, Email) VALUES (?, ?)");
                $insert_email_stmt->bind_param("ss", $Donorid, $Email1);
                $insert_email_stmt->execute();
                $insert_email_stmt->close();
            }
        }

       if ( $Email2 !==  $current_email2) {
            if ($current_email2) {
                $update_email_stmt = $connect->prepare("UPDATE Donor_email SET Email = ? WHERE Donor_ID = ? AND Email = ?");
                $update_email_stmt->bind_param("sss", $Email2, $Donorid, $current_email2);
                $update_email_stmt->execute();
                $update_email_stmt->close();

            } else {
                $insert_email_stmt = $connect->prepare("INSERT INTO Donor_Email (Donor_ID, Email) VALUES (?, ?)");
                $insert_email_stmt->bind_param("ss", $Donorid, $Email2);
                $insert_email_stmt->execute();
                $insert_email_stmt->close();
            }
        }
    
        $success_msg = "Donor information updated successfully!";
    } else {
        $add_error_msg = "Error updating donor: " . $update_donor_stmt->error;
    }

    $update_donor_stmt->close();
}
?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Update Donor</title>
    <link href="Donor page\editdonor.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Update Donor Information</h1>

<form method="POST">
    <label for="donorid">Donor ID:</label>
    <input type="text" id="donorid" name="donorid" value="<?php echo $donor['Donor_ID']; ?>" readonly><br>
    
    <label for="fname">First Name:</label>
    <input type="text" id="fname" name="fname" value="<?php echo $donor['First_Name']; ?>" required><br>

    <label for="lname">Last Name:</label>
    <input type="text" id="lname" name="lname" value="<?php echo $donor['Last_Name']; ?>" required><br>

    <label for="address">Address:</label>
    <textarea id="address" name="address" required><?php echo $donor['Address']; ?></textarea><br>

    <label for="NIC">NIC:</label>
    <input type="text" id="NIC" name="NIC" value="<?php echo $donor['NIC']; ?>" required><br>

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

    <label for="phone_1">Phone 1:</label>
    <input type="text" id="phone_1" name="phone_1" value="<?php echo isset($phones[0]) ? $phones[0] : ''; ?>" required><br>

    <label for="phone_2">Phone 2:</label>
    <input type="text" id="phone_2" name="phone_2" value="<?php echo isset($phones[1]) ? $phones[1] : ''; ?>"><br>

    <label for="email_1">Email 1:</label>
    <input type="email" id="email_1" name="email_1" value="<?php echo isset($emails[0]) ? $emails[0] : ''; ?>" required><br>

    <label for="email_2">Email 2:</label>
    <input type="email" id="email_2" name="email_2" value="<?php echo isset($emails[1]) ? $emails[1] : ''; ?>"><br>

    <button type="submit">Update Donor</button>

    <?php if ($success_msg): ?>
    <p class="success"><?php echo $success_msg; ?></p>
    <a href='Donor.php' class='edit'>Back</a> 
<?php endif; ?>

<?php if ($add_error_msg): ?>
    <p class="error"><?php echo $add_error_msg; ?></p>
<?php endif; ?>

</form>

<?php
$connect->close();
?>

</body>

</html>