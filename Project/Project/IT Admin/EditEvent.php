<?php
include 'Dbconnection.php';

$Program = null;
$fetch_error_msg = "";
$success_msg = "";
$add_error_msg = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $stmt = $connect->prepare("SELECT * FROM blood_donation_program WHERE Program_ID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $Program = $result->fetch_assoc();
    $stmt->close();

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $Program_id = $_POST['Program_id'];
    $Program_name = $_POST['Program_name'];
    $Program_date = $_POST['Program_date'];
    $Start_time = $_POST['Start_time'];
    $End_time = $_POST['End_time'];
    $Location = $_POST['Location'];
    $Description = $_POST['Description'];
   
    
    $update_program_stmt = $connect->prepare("UPDATE blood_donation_program SET  Program_name = ?, P_date = ?, Start_time = ?, End_time = ?, Location = ?, Description = ? WHERE Program_ID = ?");
    $update_program_stmt->bind_param("sssssss",  $Program_name,  $Program_date,  $Start_time,  $End_time,  $Location, $Description, $Program_id);

    if ($update_program_stmt->execute()) {
       
        $success_msg = "Event information updated successfully!";
    }
     else 
    {
        $add_error_msg = "Error updating event: " . $update_program_stmt->error;
    }

    $update_program_stmt->close();
}
?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Update Event</title>
    <link href="Event page\editevent.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Update Event Information</h1>

<form method="POST">
     
         
        <label for="program_id">Event ID:</label>
        <input type="text" id="program_id" name="Program_id" value="<?php echo $Program['Program_ID']; ?>" readonly><br>
         
        <label for="program_name">Event Name:</label>
        <input type="text" id="program_name" name="Program_name" value="<?php echo $Program['Program_name']; ?>" required><br>

        <label for="program_date">Event Date:</label>
        <input type="date" id="program_date" name="Program_date" value="<?php echo $Program['P_date']; ?>" required><br>

        <label for="start_time">Event Start Time:</label>
        <input type="text" id="start_time" name="Start_time" value="<?php echo $Program['Start_time']; ?>" required><br>

        <label for="end_time">Event End Time:</label>
        <input type="text" id="end_time" name="End_time" value="<?php echo $Program['End_time']; ?>" required><br>

        <label for="location">Event Location:</label>
        <textarea id="location" name="Location" required><?php echo  $Program['Location']; ?></textarea><br>

        <label for="description">Description:</label>
        <textarea id="description" name="Description"><?php echo $Program['Description']; ?></textarea><br>

    <button type="submit">Update Event</button>

    <?php if ($success_msg): ?>
        <p class="success"><?php echo $success_msg; ?></p>
        <a href='Event.php' class='edit'>Back</a> 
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