<?php
include 'Dbconnection.php';

$volunteer = null;
$fetch_error_msg = "";
$success_msg = "";
$add_error_msg = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $stmt = $connect->prepare("SELECT * FROM Volunteer WHERE Vol_ID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $volunteer = $result->fetch_assoc();
    $stmt->close();

   
    $phone_stmt = $connect->prepare("SELECT Phone_no FROM Vol_Phone WHERE Vol_ID = ?");
    $phone_stmt->bind_param("s", $id);
    $phone_stmt->execute();
    $phone_result = $phone_stmt->get_result();
    $phones = [];
    while ($row = $phone_result->fetch_assoc()) {
        $phones[] = $row['Phone_no'];
    }
    $phone_stmt->close();

    
    $email_stmt = $connect->prepare("SELECT Email FROM Vol_Email WHERE Vol_ID = ?");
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
    $Vol_id = $_POST['Vol_id'];
    $Firstname = $_POST['fname'];
    $Lastname = $_POST['lname'];
    $Org_name = $_POST['Org_name'];
    $NIC = $_POST['NIC'];
    $Address = $_POST['address'];
    $Program_count = $_POST['P_count'];
    $Phone1 = $_POST['phone_1'];
    $Phone2 = $_POST['phone_2'];
    $Email1 = $_POST['email_1'];
    $Email2 = $_POST['email_2'];
    $current_phone1 = isset($phones[0]) ? $phones[0] : '';
    $current_phone2 = isset($phones[1]) ? $phones[1] : '';
    $current_email1 = isset($emails[0]) ? $emails[0] : '';
    $current_email2 = isset($emails[1]) ? $emails[1] : '';

    
    $update_volunteer_stmt = $connect->prepare("UPDATE Volunteer SET First_Name = ?, Last_Name = ?, NIC = ?, Org_name = ?, Address = ?, Program_count = ? WHERE Vol_ID = ?");
    $update_volunteer_stmt->bind_param("sssssis", $Firstname, $Lastname, $NIC, $Org_name, $Address, $Program_count, $Vol_id);

    if ($update_volunteer_stmt->execute()) {
       
        
        if ($Phone1 !== $current_phone1) {
            if ($current_phone1) {
                $update_phone_stmt = $connect->prepare("UPDATE Vol_Phone SET Phone_no = ? WHERE Vol_ID = ? AND Phone_no = ?");
                $update_phone_stmt->bind_param("sss", $Phone1, $Vol_id, $current_phone1);
                $update_phone_stmt->execute();
                $update_phone_stmt->close();

            } else {
                $insert_phone_stmt = $connect->prepare("INSERT INTO Vol_Phone (Vol_ID, Phone_no) VALUES (?, ?)");
                $insert_phone_stmt->bind_param("ss", $Vol_id, $Phone1);
                $insert_phone_stmt->execute();
                $insert_phone_stmt->close();
            }
        }
    
        if ($Phone2 !== $current_phone2) {
            if ($current_phone2) {
                
                $update_phone2_stmt = $connect->prepare("UPDATE Vol_Phone SET Phone_no = ? WHERE Vol_ID = ? AND Phone_no = ?");
                $update_phone2_stmt->bind_param("sss", $Phone2, $Vol_id, $current_phone2);
                $update_phone2_stmt->execute();
                $update_phone2_stmt->close();
            } else {
                
                $insert_phone2_stmt = $connect->prepare("INSERT INTO Vol_Phone (Vol_ID, Phone_no) VALUES (?, ?)");
                $insert_phone2_stmt->bind_param("ss", $Vol_id, $Phone2);
                $insert_phone2_stmt->execute();
                $insert_phone2_stmt->close();
            }
        }

        if ( $Email1 !==  $current_email1) {
            if ($current_email1) {
                $update_email_stmt = $connect->prepare("UPDATE Vol_email SET Email = ? WHERE Vol_ID = ? AND Email = ?");
                $update_email_stmt->bind_param("sss", $Email1, $Vol_id, $current_email1);
                $update_email_stmt->execute();
                $update_email_stmt->close();

            } else {
                $insert_email_stmt = $connect->prepare("INSERT INTO Vol_Email (VOl_ID, Email) VALUES (?, ?)");
                $insert_email_stmt->bind_param("ss", $Vol_id, $Email1);
                $insert_email_stmt->execute();
                $insert_email_stmt->close();
            }
        }

       if ( $Email2 !==  $current_email2) {
            if ($current_email2) {
                $update_email_stmt = $connect->prepare("UPDATE Vol_email SET Email = ? WHERE Vol_ID = ? AND Email = ?");
                $update_email_stmt->bind_param("sss", $Email2, $Vol_id, $current_email2);
                $update_email_stmt->execute();
                $update_email_stmt->close();

            } else {
                $insert_email_stmt = $connect->prepare("INSERT INTO Vol_Email (Vol_ID, Email) VALUES (?, ?)");
                $insert_email_stmt->bind_param("ss", $Vol_id, $Email2);
                $insert_email_stmt->execute();
                $insert_email_stmt->close();
            }
        }
    
        $success_msg = "Volunteer information updated successfully!";
    } else {
        $add_error_msg = "Error updating volunteer: " . $update_volunteer_stmt->error;
    }

    $update_volunteer_stmt->close();
}
?>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Update Volunteer</title>
    <link href="Volunteer page\editvolunteer.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Update Volunteer Information</h1>


<form method="POST">
     
        <label for="vol_id">Volunteer ID:</label>
        <input type="text" id="vol_id" name="Vol_id" value="<?php echo $volunteer['Vol_ID']; ?>" readonly><br>
         
        <label for="fname">First name:</label>
        <input type="text" id="fname" name="fname" value="<?php echo $volunteer['First_Name']; ?>" required><br>
         
        <label for="lname">Last Name:</label>
        <input type="text" id="lname" name="lname" value="<?php echo $volunteer['Last_Name']; ?>" required><br>

        <label for="org_name">Organization Name:</label>
        <input type="text" id="org_name" name="Org_name" value="<?php echo $volunteer['Org_name']; ?>" required><br>

        <label for="NIC">NIC:</label>
        <input type="text" id="NIC" name="NIC" value="<?php echo $volunteer['NIC']; ?>" required><br>

        <label for="address">Address:</label>
        <textarea id="address" name="address" required><?php echo $volunteer['Address']; ?></textarea><br>

        <label for="p_count">Program Count:</label>
        <input type="number" id="p_count" name="P_count" value="<?php echo $volunteer['Program_count']; ?>"><br>
 
        <label for="phone_1">Phone 1:</label>
        <input type="text" id="phone_1" name="phone_1" value="<?php echo isset($phones[0]) ? $phones[0] : ''; ?>" required><br>

        <label for="phone_2">Phone 2:</label>
        <input type="text" id="phone_2" name="phone_2" value="<?php echo isset($phones[1]) ? $phones[1] : ''; ?>"><br>

        <label for="email_1">Email 1:</label>
        <input type="email" id="email_1" name="email_1" value="<?php echo isset($emails[0]) ? $emails[0] : ''; ?>" required><br>

        <label for="email_2">Email 2:</label>
        <input type="email" id="email_2" name="email_2" value="<?php echo isset($emails[1]) ? $emails[1] : ''; ?>"><br>

    <button type="submit">Update Volunteer</button>

    <?php if ($success_msg): ?>
    <p class="success"><?php echo $success_msg; ?></p>
    <a href='Volunteer.php' class='edit'>Back</a> 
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