<?php
include("Dbconnection.php"); 

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $stmt = $connect->prepare("DELETE FROM blood_donation_program WHERE Program_ID = ?");
    $stmt->bind_param("s", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: Event.php");
    exit();
}

            
$programQuery = "SELECT * FROM blood_donation_program";
$programResult = mysqli_query($connect, $programQuery);

$programs = [];
if (mysqli_num_rows($programResult) > 0) {
    while ($row = mysqli_fetch_assoc($programResult)) {
        $programs[] = $row; 
    }
}

?>

<!DOCTYPE html>



    <head>

        <title>Event</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>

        <link rel="stylesheet" href="Donor page\donor.css"/>

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

   

        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="Donor.php">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php" class="active">Event</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Donor.php">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php" class="active" id="active">Event</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>

      <div class="addbtn">
        <a href = "AddEvent.php" class="addbtnnav" >Add Event</a>
      </div>


        <table>
            <tr>
                <th>Event ID</th>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Time</th>
                <th>Event Location</th>
                <th>Description</th>
                <th>Action</th>


            </tr>
            
          
            <?php foreach ($programs as $Event): ?>
            <tr>
                <td><?php echo htmlspecialchars($Event["Program_ID"]); ?></td>
                <td><?php echo htmlspecialchars($Event["Program_name"]); ?></td>
                <td><?php echo htmlspecialchars($Event["P_date"]); ?></td>
                <td><?php echo htmlspecialchars($Event["Start_time"] . " - " . $Event["End_time"] ); ?></td>
                <td><?php echo htmlspecialchars($Event["Location"]); ?></td>
                <td><?php echo htmlspecialchars($Event["Description"]); ?></td>

                <td>
                    <span class='actionbtn'> 
                        <a href='EditEvent.php?id=<?php echo $Event["Program_ID"]; ?>' class='edit'>Edit</a> 
                        <form method="GET" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $Event["Program_ID"]; ?>">
                            <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this event?');">Delete</button>
                        </form>
                    </span> 
                </td>
            </tr>
        <?php endforeach; ?>
            
        </table>

        

        <script src="Header and footer/navmenu.js"></script>


    </body>
</html>