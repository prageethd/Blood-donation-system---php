<?php

include 'Dbconnection.php';


$volunteer = null;
$fetch_error_msg = "";
$add_error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    if(isset($_POST['Vol_reg_form_id'])) 
    {
        
        $Vol_reg_form_id = $_POST['Vol_reg_form_id'];

   
        $stmt = $connect->prepare("SELECT * FROM volunteer_reg_form WHERE V_form_ID = ?");
        $stmt->bind_param("i", $Vol_reg_form_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) 
        {
            $volunteer = $result->fetch_assoc();
        } 
        else 
        {
            $fetch_error_msg = "No volunteer found with this ID.";
        }

    $stmt->close();
    }
    else
    {
        $Vol_id = $_POST['Vol_id'];
        $Firstname = $_POST['fname'];
        $Lastname = $_POST['lname'];
        $Org_name = $_POST['Org_name'];
        $NIC = $_POST['NIC'];
        $Address = $_POST['address'];
        $Phone1 = $_POST['phone_1'];
        $Phone2 = $_POST['phone_2'];
        $Email1 = $_POST['email_1'];
        $Email2 = $_POST['email_2'];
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
    
       
    
        
        $stmt = $connect->prepare("INSERT INTO Volunteer(Vol_ID, First_Name, Last_Name, NIC, Passcode, Org_name, Address, ADD_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param( "ssssssss", $Vol_id, $Firstname, $Lastname, $NIC, $Password, $Org_name, $Address, $addDate);
    
        if ($stmt->execute()) {
    
            if (!empty($Phone1)) {
                $stmt_phone = $connect->prepare("INSERT INTO vol_phone (Vol_ID, Phone_no) VALUES (?, ?)");
                $stmt_phone->bind_param("ss", $Vol_id, $Phone1);
                $stmt_phone->execute();
                $stmt_phone->close();
            }
    
           
            if (!empty($Phone2)) {
                $stmt_phone2 = $connect->prepare("INSERT INTO vol_phone (Vol_ID, Phone_no) VALUES (?, ?)");
                $stmt_phone2->bind_param("ss", $Vol_id, $Phone2);
                $stmt_phone2->execute();
                $stmt_phone2->close();
            }
    
           
            if (!empty($Email1)) {
                $stmt_email = $connect->prepare("INSERT INTO vol_email (Vol_ID, Email) VALUES (?, ?)");
                $stmt_email->bind_param("ss", $Vol_id, $Email1);
                $stmt_email->execute();
                $stmt_email->close();
            }
    
           
            if (!empty($Email2)) {
                $stmt_email2 = $connect->prepare("INSERT INTO vol_email (Vol_ID, Email) VALUES (?, ?)");
                $stmt_email2->bind_param("ss", $Vol_id, $Email2);
                $stmt_email2->execute();
                $stmt_email2->close();
            }
    
            $success_msg = "Volunteer added successfully!";
        } 
        else 
        {
            $add_error_msg = "Error adding volunteer: " . $stmt->error;
        }
    
        $stmt->close();
    }
}
?>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Add Volunteer</title>
    <link href="Volunteer page\addvolunteer.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Add New Volunteer</h1>

<form method="POST">
    <label for="Vol_reg_form_id">Enter Registration Form ID:</label>
    <input type="text" id="Vol_reg_form_id" name="Vol_reg_form_id" required>
    <button type="submit">Fetch Details</button>
    <?php if ($fetch_error_msg): ?>
        <p class="error"><?php echo $fetch_error_msg; ?></p>
    <?php endif; ?>

</form>


<?php if ($volunteer): ?>
    
    <form method="POST">
        
        <label for="vol_id">Volunteer ID:</label>
        <input type="text" id="vol_id" name="Vol_id" required><br>
         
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

        <label for="phone_1">Phone 1:</label>
        <input type="text" id="phone_1" name="phone_1" value="<?php echo $volunteer['Phone_1']; ?>" required><br>

        <label for="phone_2">Phone 2:</label>
        <input type="text" id="phone_2" name="phone_2" value="<?php echo $volunteer['Phone_2']; ?>"><br>

        <label for="email_1">Email 1:</label>
        <input type="email" id="email_1" name="email_1" value="<?php echo $volunteer['Email_1']; ?>" required><br>

        <label for="email_2">Email 2:</label>
        <input type="email" id="email_2" name="email_2" value="<?php echo $volunteer['Email_2']; ?>"><br>

        <input type="hidden" name="password" value="<?php echo $volunteer['Passcode']; ?>">

        <button type="submit">Add Volunteer</button>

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