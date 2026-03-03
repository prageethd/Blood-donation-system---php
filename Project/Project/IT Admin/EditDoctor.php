<?php
include 'Dbconnection.php';

$Doctor = null;
$success_msg = "";
$add_error_msg = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $stmt = $connect->prepare("SELECT * FROM Doctor WHERE Doc_ID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $Doctor = $result->fetch_assoc();
    $stmt->close();

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $Doc_id = $_POST['Doc_id'];
    $First_name = $_POST['Fname'];
    $Last_name = $_POST['Lname'];
    $Phone_no = $_POST['Phone_no'];
    $Email = $_POST['Email'];
    $MLN = $_POST['MLN'];
    $Education = $_POST['Education'];
    $Specialization = $_POST['Specialization'];
    $Work_exp = $_POST['Work_exp'];
    $Awards = $_POST['Awards'];
   
    
    $update_doctor_stmt = $connect->prepare("UPDATE Doctor SET  First_Name = ?, Last_Name = ?, Phone_no = ?, Email = ?, MLN = ?, Education = ?, Specialization = ?, Work_exp = ?, Awards = ? WHERE Doc_ID = ?");
    $update_doctor_stmt->bind_param("ssssssssss",   $First_name,  $Last_name,  $Phone_no,  $Email,   $MLN, $Education, $Specialization, $Work_exp, $Awards, $Doc_id);

    if ($update_doctor_stmt->execute()) {
       
        $success_msg = "Doctor information updated successfully!";
    }
     else 
    {
        $add_error_msg = "Error updating doctor: " . $update_doctor_stmt->error;
    }

    $update_doctor_stmt->close();
}
?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Update Doctor</title>
    <link href="Doctor page\editdoctor.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Update Doctor Information</h1>

<form method="POST">
     
         
        <label for="doc_id">Doctor ID:</label>
        <input type="text" id="doc_id" name="Doc_id" value="<?php echo  $Doctor['Doc_ID']; ?>" readonly><br>
         
        <label for="fname">First Name:</label>
        <input type="text" id="fname" name="Fname" value="<?php echo  $Doctor['First_Name']; ?>" required><br>

        <label for="laname">Last Name:</label>
        <input type="text" id="lname" name="Lname" value="<?php echo  $Doctor['Last_Name']; ?>" required><br>

        <label for="phone_no">Phone Number:</label>
        <input type="text" id="phone_no" name="Phone_no" value="<?php echo $Doctor['Phone_no']; ?>" required><br>

        <label for="email">Email:</label>
        <input type="text" id="email" name="Email" value="<?php echo  $Doctor['Email']; ?>" required><br>

        <label for="mln">Medical License Number:</label>
        <input type="text" id="mln" name="MLN" value="<?php echo  $Doctor['MLN']; ?>" required><br>

        <label for="education">Education</label>
        <textarea id="education" name="Education"><?php echo  $Doctor['Education']; ?></textarea><br>

        <label for="specialization">Specialization</label>
        <textarea id="specialization" name="Specialization"><?php echo  $Doctor['Specialization']; ?></textarea><br>

        <label for="work_exp">Work Experience</label>
        <textarea id="work_exp" name="Work_exp"><?php echo  $Doctor['Work_exp']; ?></textarea><br>

        <label for="awards">Awards</label>
        <textarea id="awards" name="Awards"><?php echo  $Doctor['Awards']; ?></textarea><br>

    <button type="submit">Update Doctor</button>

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