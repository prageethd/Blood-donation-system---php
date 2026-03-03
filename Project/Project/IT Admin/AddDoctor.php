<?php

include 'Dbconnection.php';


$Doctor = null;
$add_error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
   
        $Doc_id = $_POST['Doc_id'];
        $First_name = $_POST['Fname'];
        $Last_name = $_POST['Lname'];
        $Passcode = $_POST['Password'];
        $Phone_no = $_POST['Phone_no'];
        $Email = $_POST['Email'];
        $MLN = $_POST['MLN'];
        $Education = $_POST['Education'];
        $Specialization = $_POST['Specialization'];
        $Work_exp = $_POST['Work_exp'];
        $Awards = $_POST['Awards'];

        $hashed_passcode = password_hash( password: $Passcode, PASSWORD_DEFAULT);
    
        
        $stmt = $connect->prepare("INSERT INTO Doctor(Doc_ID, First_Name, Last_Name, Email, Passcode, Phone_no, MLN, Education, Specialization, Work_exp, Awards) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param( "sssssssssss",  $Doc_id,$First_name, $Last_name, $Email , $hashed_passcode,  $Phone_no, $MLN,  $Education,  $Specialization, $Work_exp, $Awards);
    
        if ($stmt->execute()) {

    
            $success_msg = "Doctor added successfully!";
        } 
        else 
        {
            $add_error_msg = "Error adding doctor: " . $stmt->error;
        }
    
        $stmt->close();
    }

?>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Add Doctor</title>
    <link href="Doctor page\adddoctor.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Add New Doctor</h1>


    <form method="POST">
        
        <label for="doc_id">Doctor ID:</label>
        <input type="text" id="doc_id" name="Doc_id" required><br>
         
        <label for="fname">First Name:</label>
        <input type="text" id="fname" name="Fname" required><br>

        <label for="laname">Last Name:</label>
        <input type="text" id="lname" name="Lname" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="Password" required><br>

        <label for="phone_no">Phone Number:</label>
        <input type="text" id="phone_no" name="Phone_no" required><br>

        <label for="email">Email:</label>
        <input type="text" id="email" name="Email" required><br>

        <label for="mln">Medical License Number:</label>
        <input type="text" id="mln" name="MLN" required><br>

        <label for="education">Education:</label>
        <textarea id="education" name="Education"></textarea><br>

        <label for="specialization">Specialization:</label>
        <textarea id="specialization" name="Specialization"></textarea><br>

        <label for="work_exp">Work Experience:</label>
        <textarea id="work_exp" name="Work_exp"></textarea><br>

        <label for="awards">Awards:</label>
        <textarea id="awards" name="Awards"></textarea><br>

        <button type="submit">Add Doctor</button>

        <?php if ($success_msg): ?>
            <p class="success"><?php echo $success_msg; ?></p>
            <a href='Doctor.php' class='edit'>Back</a> 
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