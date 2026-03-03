<?php
include("Dbconnection.php"); 

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $stmt = $connect->prepare("DELETE FROM Donor WHERE Donor_ID = ?");
    $stmt->bind_param("s", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: Donor.php");
    exit();
}

            
$donorQuery = "SELECT * FROM Donor";
$donorResult = mysqli_query($connect, $donorQuery);

$donors = [];
if (mysqli_num_rows($donorResult) > 0) {
    while ($row = mysqli_fetch_assoc($donorResult)) {
        $donors[$row['Donor_ID']] = $row; 
        $donors[$row['Donor_ID']]['Phones'] = []; 
        $donors[$row['Donor_ID']]['Emails'] = [];
    }
}


$phoneQuery = "SELECT Donor_ID, Phone_no FROM Donor_Phone";
$phoneResult = mysqli_query($connect, $phoneQuery);

if (mysqli_num_rows($phoneResult) > 0) {
    while ($row = mysqli_fetch_assoc($phoneResult)) {
        $donors[$row['Donor_ID']]['Phones'][] = $row['Phone_no'];
    }
}


$emailQuery = "SELECT Donor_ID, Email FROM Donor_Email";
$emailResult = mysqli_query($connect, $emailQuery);

if (mysqli_num_rows($emailResult) > 0) {
    while ($row = mysqli_fetch_assoc($emailResult)) {
        $donors[$row['Donor_ID']]['Emails'][] = $row['Email'];
    }
}
?>

<!DOCTYPE html>



    <head>

        <title>Donor</title>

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
            <li><a href="Donor.php" class="active">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Donor.php" class="active" id="active">Donor</a></li>
            <li><a href="Volunteer.php">Volunteer</a></li>
            <li><a href="Doctor.php">Doctor</a></li>
            <li><a href="Manager.php">Manager</a></li>
            <li><a href="Event.php">Event</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>

      <div class="addbtn">
        <a href = "AddDonor.php" class="addbtnnav" >Add Donor </a>
      </div>


        <table>
            <tr>
                <th>Donor ID</th>
                <th>Full Name</th>
                <th>Address</th>
                <th>NIC</th>
                <th>DOB</th>
                <th>Height</th>
                <th>Weight</th>
                <th>Gender</th>
                <th>Last donate date</th>
                <th>Donation count</th>
                <th>Blood type</th>
                <th>Add date</th>
                <th>Phone 1</th>
                <th>Phone 2</th>
                <th>Email 1</th>
                <th>Email 2</th>
                <th>Action</th>


            </tr>
            
          
            <?php foreach ($donors as $donor): ?>
            <tr>
                <td><?php echo htmlspecialchars($donor["Donor_ID"]); ?></td>
                <td><?php echo htmlspecialchars($donor["First_Name"]." ".$donor["Last_Name"]); ?></td>
                <td><?php echo htmlspecialchars($donor["Address"]); ?></td>
                <td><?php echo htmlspecialchars($donor["NIC"]); ?></td>
                <td><?php echo htmlspecialchars($donor["DOB"]); ?></td>
                <td><?php echo htmlspecialchars($donor["Height"]); ?></td>
                <td><?php echo htmlspecialchars($donor["Weight"]); ?></td>
                <td><?php echo htmlspecialchars($donor["Gender"]); ?></td>
                <td><?php echo htmlspecialchars($donor["Last_donate_date"]); ?></td>
                <td><?php echo htmlspecialchars($donor["Donation_count"]); ?></td>
                <td><?php echo htmlspecialchars($donor["Blood_Type"]); ?></td>
                <td><?php echo htmlspecialchars($donor["ADD_date"]); ?></td>
                
                <?php $phones = $donor['Phones']; ?>
                <td><?php echo isset($phones[0]) ? htmlspecialchars($phones[0]) : 'Not Entered'; ?></td>
                <td><?php echo isset($phones[1]) ? htmlspecialchars($phones[1]) : 'Not Entered'; ?></td>
                
                <?php $emails = $donor['Emails']; ?>
                <td><?php echo isset($emails[0]) ? htmlspecialchars($emails[0]) : 'Not Entered'; ?></td>
                <td><?php echo isset($emails[1]) ? htmlspecialchars($emails[1]) : 'Not Entered'; ?></td>
                
                <td>
                    <span class='actionbtn'> 
                        <a href='EditDonor.php?id=<?php echo $donor['Donor_ID']; ?>' class='edit'>Edit</a> 
                        <form method="GET" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $donor['Donor_ID']; ?>">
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