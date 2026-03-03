<?php
include("Dbconnection.php"); 

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $stmt = $connect->prepare("DELETE FROM Volunteer WHERE Vol_ID = ?");
    $stmt->bind_param("s", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: Volunteer.php");
    exit();
}

            
$volunteerQuery = "SELECT * FROM Volunteer";
$volunteerResult = mysqli_query($connect, $volunteerQuery);

$volunteers = [];
if (mysqli_num_rows($volunteerResult) > 0) {
    while ($row = mysqli_fetch_assoc($volunteerResult)) {
        $volunteers[$row['Vol_ID']] = $row; 
        $volunteers[$row['Vol_ID']]['Phones'] = []; 
        $volunteers[$row['Vol_ID']]['Emails'] = [];
    }
}


$phoneQuery = "SELECT Vol_ID, Phone_no FROM Vol_Phone";
$phoneResult = mysqli_query($connect, $phoneQuery);

if (mysqli_num_rows($phoneResult) > 0) {
    while ($row = mysqli_fetch_assoc($phoneResult)) {
        $volunteers[$row['Vol_ID']]['Phones'][] = $row['Phone_no'];
    }
}


$emailQuery = "SELECT Vol_ID, Email FROM Vol_Email";
$emailResult = mysqli_query($connect, $emailQuery);

if (mysqli_num_rows($emailResult) > 0) {
    while ($row = mysqli_fetch_assoc($emailResult)) {
        $volunteers[$row['Vol_ID']]['Emails'][] = $row['Email'];
    }
}
?>

<!DOCTYPE html>



    <head>

        <title>Volunteer</title>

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
            <li><a href="Volunteer.php" class="active">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Donor.php">Donor</a></li>
            <li><a href="Volunteer.php" class="active" id="active">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>

      <div class="addbtn">
        <a href = "AddVolunteer.php" class="addbtnnav" >Add Volunteer</a>
      </div>


        <table>
            <tr>
                <th>Volunteer ID</th>
                <th>Full Name</th>
                <th>NIC</th>
                <th>Organization Name</th>
                <th>Address</th>
                <th>Program Count</th>
                <th>Add date</th>
                <th>Phone 1</th>
                <th>Phone 2</th>
                <th>Email 1</th>
                <th>Email 2</th>
                <th>Action</th>


            </tr>
            
          
            <?php foreach ($volunteers as $volunteer): ?>
            <tr>
                <td><?php echo htmlspecialchars($volunteer["Vol_ID"]); ?></td>
                <td><?php echo htmlspecialchars($volunteer["First_Name"]." ".$volunteer["Last_Name"]); ?></td>
                <td><?php echo htmlspecialchars($volunteer["NIC"]); ?></td>
                <td><?php echo htmlspecialchars($volunteer["Org_name"]); ?></td>
                <td><?php echo htmlspecialchars($volunteer["Address"]); ?></td>
                <td><?php echo htmlspecialchars($volunteer["Program_count"]); ?></td>
                <td><?php echo htmlspecialchars($volunteer["ADD_date"]); ?></td>
                
                <?php $phones = $volunteer['Phones']; ?>
                <td><?php echo isset($phones[0]) ? htmlspecialchars($phones[0]) : 'Not Entered'; ?></td>
                <td><?php echo isset($phones[1]) ? htmlspecialchars($phones[1]) : 'Not Entered'; ?></td>
                
                <?php $emails = $volunteer['Emails']; ?>
                <td><?php echo isset($emails[0]) ? htmlspecialchars($emails[0]) : 'Not Entered'; ?></td>
                <td><?php echo isset($emails[1]) ? htmlspecialchars($emails[1]) : 'Not Entered'; ?></td>
                
                <td>
                    <span class='actionbtn'> 
                        <a href='EditVolunteer.php?id=<?php echo $volunteer['Vol_ID']; ?>' class='edit'>Edit</a> 
                        <form method="GET" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $volunteer['Vol_ID']; ?>">
                            <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this donor?');">Delete</button>
                        </form>
                    </span> 
                </td>
            </tr>
        <?php endforeach; ?>
            
        </table>

        

        <script src="Header and footer/navmenu.js"></script>


    </body>
</html>