<?php
include("Dbconnection.php"); 

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $stmt = $connect->prepare("DELETE FROM Doctor WHERE Doc_ID = ?");
    $stmt->bind_param("s", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: Doctor.php");
    exit();
}

            
$doctorQuery = "SELECT * FROM Doctor";
$doctorResult = mysqli_query($connect, $doctorQuery);

$doctors = [];
if (mysqli_num_rows($doctorResult) > 0) {

    while ($row = mysqli_fetch_assoc($doctorResult)) {
        $doctors[] = $row; 
    }
    
}

?>

<!DOCTYPE html>



    <head>

        <title>Doctor</title>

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
            <li><a href="Doctor.php" class="active">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Donor.php">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php" class="active" id="active">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>

      <div class="addbtn">
        <a href = "AddDoctor.php" class="addbtnnav" >Add Doctor</a>
      </div>


        <table>
            <tr>
                <th>Doctor ID</th>
                <th>Full Name</th>
                <th>Medical License Number</th>
                <th>Education(Degrees)</th>
                <th>Specialization</th>
                <th>Work Experience</th>
                <th>Awards</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Action</th>

            </tr>
            
          
            <?php foreach ($doctors as $doctor): ?>
            <tr>
                <td><?php echo htmlspecialchars($doctor["Doc_ID"]); ?></td>
                <td><?php echo htmlspecialchars($doctor["First_Name"] . " " . $doctor["Last_Name"] ); ?></td>
                <td><?php echo htmlspecialchars($doctor["MLN"]); ?></td>
                <td><?php echo htmlspecialchars($doctor["Education"]); ?></td>
                <td><?php echo htmlspecialchars($doctor["Specialization"]); ?></td>
                <td><?php echo htmlspecialchars($doctor["Work_exp"]); ?></td>
                <td><?php echo htmlspecialchars($doctor["Awards"]); ?></td>
                <td><?php echo htmlspecialchars($doctor["Phone_no"]); ?></td>
                <td><?php echo htmlspecialchars($doctor["Email"]); ?></td>


                <td>
                    <span class='actionbtn'> 
                        <a href='EditDoctor.php?id=<?php echo $doctor["Doc_ID"]; ?>' class='edit'>Edit</a> 
                        <form method="GET" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $doctor["Doc_ID"]; ?>">
                            <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this doctor?');">Delete</button>
                        </form>
                    </span> 
                </td>
            </tr>
        <?php endforeach; ?>
            
        </table>

        

        <script src="Header and footer/navmenu.js"></script>


    </body>
</html>