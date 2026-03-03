<?php

include 'Dbconnection.php';


$Program = null;
$fetch_error_msg = "";
$add_error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    if(isset($_POST['Program_req_form_id'])) 
    {
        
        $Program_req_form_id = $_POST['Program_req_form_id'];

   
        $stmt = $connect->prepare("SELECT * FROM approved_program_req_form WHERE Ar_form_ID = ?");
        $stmt->bind_param("i", $Program_req_form_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) 
        {
            $Program = $result->fetch_assoc();
        } 
        else 
        {
            $fetch_error_msg = "No program request form found with this ID.";
        }

    $stmt->close();
    }
    else
    {
        $Program_id = $_POST['Program_id'];
        $Program_name = $_POST['Program_name'];
        $Program_date = $_POST['Program_date'];
        $Start_time = $_POST['Start_time'];
        $End_time = $_POST['End_time'];
        $Location = $_POST['Location'];
        $Description = $_POST['Description'];
        
        $stmt = $connect->prepare("INSERT INTO blood_donation_program(Program_ID, Program_name, P_date, Start_time, End_time, Location, Description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param( "sssssss",  $Program_id, $Program_name,  $Program_date,  $Start_time,  $End_time,  $Location, $Description );
    
        if ($stmt->execute()) {

    
            $success_msg = "Event added successfully!";
        } 
        else 
        {
            $add_error_msg = "Error adding event: " . $stmt->error;
        }
    
        $stmt->close();
    }
}
?>

<html>

<head>

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width = device-width, initial-scale = 1.0"/>
    <title>Add Event</title>
    <link href="Event page\addevent.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>

<body>

<h1>Add New Event</h1>


<form method="POST">
    <label for="program_req_form_id">Enter Registration Form ID:</label>
    <input type="text" id="program_req_form_id" name="Program_req_form_id" required>
    <button type="submit">Fetch Details</button>
    <?php if ($fetch_error_msg): ?>
        <p class="error"><?php echo $fetch_error_msg; ?></p>
    <?php endif; ?>
</form>



<?php if ($Program): ?>
    
    <form method="POST">
        
        <label for="program_id">Event ID:</label>
        <input type="text" id="program_id" name="Program_id" required><br>
         
        <label for="program_name">Event Name:</label>
        <input type="text" id="program_name" name="Program_name" value="<?php echo $Program['Program_Name']; ?>" required><br>

        <label for="program_date">Event Date:</label>
        <input type="date" id="program_date" name="Program_date" value="<?php echo $Program['P_date']; ?>" required><br>

        <label for="start_time">Event Start Time:</label>
        <input type="text" id="start_time" name="Start_time" value="<?php echo $Program['Start_time']; ?>" required><br>

        <label for="end_time">Event End Time:</label>
        <input type="text" id="end_time" name="End_time" value="<?php echo $Program['End_time']; ?>" required><br>

        <label for="location">Event Location:</label>
        <textarea id="location" name="Location" required><?php echo  $Program['Location']; ?></textarea><br>

        <label for="description">Description:</label>
        <textarea id="description" name="Description" required><?php echo $Program['Description']; ?></textarea><br>

        <button type="submit">Add Event</button>

    </form>

<?php endif; ?>

<?php if ($success_msg): ?>
    <p class="success"><?php echo $success_msg; ?></p>
    <a href='Event.php' class='edit'>Back</a> 
<?php endif; ?>

<?php if ($add_error_msg): ?>
    <p class="error"><?php echo $add_error_msg; ?></p>
<?php endif; ?>


<?php
$connect->close();
?>

</body>

</html>