<?php
include("Dbconnection.php"); 

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $stmt = $connect->prepare("DELETE FROM Manager WHERE Manager_ID = ?");
    $stmt->bind_param("s", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: Manager.php");
    exit();
}

            
$managerQuery = "SELECT * FROM Manager";
$managerResult = mysqli_query($connect, $managerQuery);

$managers = [];
if (mysqli_num_rows($managerResult) > 0) {
    while ($row = mysqli_fetch_assoc($managerResult)) {
        $managers[] = $row; 
    }
}

?>

<!DOCTYPE html>



    <head>

        <title>Manager</title>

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
            <li><a href="Manager.php" class="active">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Donor.php">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php" class="active" id="active">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>

      <div class="addbtn">
        <a href = "AddManager.php" class="addbtnnav" >Add Manager</a>
      </div>


        <table>
            <tr>
                <th>Manager ID</th>
                <th>Full Name</th>
                <th>Education(Degrees)</th>
                <th>Specialization</th>
                <th>Work Experience</th>
                <th>Skills</th>
                <th>Projects</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Action</th>

            </tr>
            
          
            <?php foreach ($managers as $manager): ?>
            <tr>
                <td><?php echo htmlspecialchars($manager["Manager_ID"]); ?></td>
                <td><?php echo htmlspecialchars($manager["First_Name"] . " " . $manager["Last_Name"] ); ?></td>
                <td><?php echo htmlspecialchars($manager["Education"]); ?></td>
                <td><?php echo htmlspecialchars($manager["Specialization"]); ?></td>
                <td><?php echo htmlspecialchars($manager["Work_exp"]); ?></td>
                <td><?php echo htmlspecialchars($manager["Skills"]); ?></td>
                <td><?php echo htmlspecialchars($manager["Projects"]); ?></td>
                <td><?php echo htmlspecialchars($manager["Phone_no"]); ?></td>
                <td><?php echo htmlspecialchars($manager["Email"]); ?></td>


                <td>
                    <span class='actionbtn'> 
                        <a href='EditManager.php?id=<?php echo $manager["Manager_ID"]; ?>' class='edit'>Edit</a> 
                        <form method="GET" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $manager["Manager_ID"]; ?>">
                            <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this manager?');">Delete</button>
                        </form>
                    </span> 
                </td>
            </tr>
        <?php endforeach; ?>
            
        </table>

        

        <script src="Header and footer/navmenu.js"></script>


    </body>
</html>