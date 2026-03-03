<?php
include 'Dbconnection.php';

$Manager = null;
$success_msg = "";
$add_error_msg = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $stmt = $connect->prepare("SELECT * FROM Manager WHERE Manager_ID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $Manager = $result->fetch_assoc();
    $stmt->close();

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $Manager_id = $_POST['Manager_id'];
    $First_name = $_POST['Fname'];
    $Last_name = $_POST['Lname'];
    $Phone_no = $_POST['Phone_no'];
    $Email = $_POST['Email'];
    $Education = $_POST['Education'];
    $Specialization = $_POST['Specialization'];
    $Work_exp = $_POST['Work_exp'];
    $Skills = $_POST['Skills'];
    $Projects = $_POST['Projects'];
   
    
    $update_manager_stmt = $connect->prepare("UPDATE Manager SET  First_Name = ?, Last_Name = ?, Phone_no = ?, Email = ?, Education = ?, Specialization = ?, Work_exp = ?, Skills = ?, Projects = ? WHERE Manager_ID = ?");
    $update_manager_stmt->bind_param("ssssssssss",   $First_name,  $Last_name,  $Phone_no,  $Email, $Education, $Specialization, $Work_exp,  $Skills,  $Projects, $Manager_id);

    if ($update_manager_stmt->execute()) {
       
        $success_msg = "Manager information updated successfully!";
    }
     else 
    {
        $add_error_msg = "Error updating manager: " . $update_manager_stmt->error;
    }

    $update_manager_stmt->close();
}
?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Update Manager</title>
    <link href="Manager page\editmanager.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Update Manager Information</h1>


<form method="POST">
     
         
        <label for="manager_id">Manager ID:</label>
        <input type="text" id="manager_id" name="Manager_id" value="<?php echo  $Manager['Manager_ID']; ?>" readonly><br>
         
        <label for="fname">First Name:</label>
        <input type="text" id="fname" name="Fname" value="<?php echo  $Manager['First_Name']; ?>" required><br>

        <label for="laname">Last Name:</label>
        <input type="text" id="lname" name="Lname" value="<?php echo  $Manager['Last_Name']; ?>" required><br>

        <label for="phone_no">Phone Number:</label>
        <input type="text" id="phone_no" name="Phone_no" value="<?php echo $Manager['Phone_no']; ?>" required><br>

        <label for="email">Email:</label>
        <input type="text" id="email" name="Email" value="<?php echo  $Manager['Email']; ?>" required><br>

        <label for="education">Education</label>
        <textarea id="education" name="Education"><?php echo  $Manager['Education']; ?></textarea><br>

        <label for="specialization">Specialization</label>
        <textarea id="specialization" name="Specialization"><?php echo  $Manager['Specialization']; ?></textarea><br>

        <label for="work_exp">Work Experience</label>
        <textarea id="work_exp" name="Work_exp"><?php echo  $Manager['Work_exp']; ?></textarea><br>

        <label for="skills">Skills</label>
        <textarea id="skills" name="Skills"><?php echo  $Manager['Skills']; ?></textarea><br>

        <label for="projects">Projects:</label>
        <textarea id="projects" name="Projects"><?php echo  $Manager['Projects']; ?></textarea><br>

    <button type="submit">Update Manager</button>
    
    <?php if ($success_msg): ?>
        <p class="success"><?php echo $success_msg; ?></p>
        <a href='Manager.php' class='edit'>Back</a> 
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