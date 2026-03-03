<?php
include("Dbconnection.php"); 


if (isset($_GET['deleteregreq'])) {
    $regdelete_id = $_GET['deleteregreq'];

    $stmt = $connect->prepare("DELETE FROM program_reg_form WHERE Reg_form_ID = ?");
    $stmt->bind_param("i", $regdelete_id );
    $stmt->execute();
    $stmt->close();

    header("Location: Requests.php");
    exit();
}

            
$dregreq = "SELECT * FROM program_reg_form";
$dregreqResult = mysqli_query($connect, $dregreq);

$regreqdata = [];
if (mysqli_num_rows($dregreqResult) > 0) {
    while ($row = mysqli_fetch_assoc($dregreqResult)) {
        $regreqdata [] = $row; 
    }
}

if (isset($_GET['deleteEreq'])) {
    $reqdelete_id = $_GET['deleteEreq'];

    $stmt = $connect->prepare("DELETE FROM program_req_form WHERE Req_form_ID = ?");
    $stmt->bind_param("i", $reqdelete_id );
    $stmt->execute();
    $stmt->close();

    header("Location: Requests.php");
    exit();
}


$Veventreq = "SELECT * FROM program_req_form";
$VeventreqResult = mysqli_query($connect, $Veventreq);

$reqdata = [];
if (mysqli_num_rows($VeventreqResult) > 0) {
    while ($row = mysqli_fetch_assoc($VeventreqResult)) {
        $reqdata [] = $row; 
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $Req_form_ID = $_POST['req_f_id'];
    $Programname = $_POST['P_name'];
    $Location = $_POST['Location'];
    $Programdate = $_POST['P_date'];
    $Starttime = $_POST['S_time'];
    $Endtime = $_POST['E_time'];
    $Description = $_POST['Description'];
   
   
    
    $stmt = $connect->prepare("INSERT INTO approved_program_req_form(Program_Name, Location, P_date, Start_time, End_time, Description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param( "ssssss",   $Programname, $Location, $Programdate,   $Starttime,  $Endtime, $Description );
    $stmt->execute();
    $stmt->close();

    header("Location: Requests.php");
    exit();
}



?>

<!DOCTYPE html>

<html>

    <head>

        <title>Requests</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>
        <link rel="stylesheet" href="Requests page\Request.css"/>
        <link rel="stylesheet" href="Dashboard page\Dashboard.css"/>

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

    <body>

        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="Inventory.php">Inventory</a></li>
            <li><a href="Analysis.html">Analysis</a></li>
            <li><a href="Requests.php" class="active">Requests</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Inventory.php">Inventory</a></li>
            <li><a href="Analysis.html">Analysis</a></li>
            <li><a href="Requests.php"  class="active" id="active">Requests</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>
        

        <script src="Header and footer/navmenu.js"></script>


        <div class="dashboard">
            <h1>Program Register Requests</h1>
            <table>
                <thead>
                    <tr>
                        <th>Program ID</th>
                        <th>Program Name</th>
                        <th>Donor ID</th>
                        <th>Response</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ( $regreqdata as $donorregreq ): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($donorregreq["Program_ID"]); ?></td>
                        <td><?php echo htmlspecialchars($donorregreq["Program_name"]); ?></td>
                        <td><?php echo htmlspecialchars($donorregreq["Donor_ID"]); ?></td>
                        <td>
                        <form method="GET">
                            <input type="hidden" name="deleteregreq" value="<?php echo $donorregreq["Reg_form_ID"]; ?>">
                            <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this request?');">Reject</button>
                        </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <br>
    <br>
        <div class="dashboard">
            <h1>Volunteer Program Requests</h1>
            <table>
                <thead>
                    <tr>
                        <th>Program Name</th>
                        <th>Location</th>
                        <th>Program Date</th>
                        <th>Time</th>
                        <th>Volunteer ID</th>
                        <th>Response</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ( $reqdata as $Vreqdata ): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($Vreqdata["Program_Name"]); ?></td>
                        <td><?php echo htmlspecialchars($Vreqdata["Location"]); ?></td>
                        <td><?php echo htmlspecialchars($Vreqdata["P_date"]); ?></td>
                        <td><?php echo htmlspecialchars($Vreqdata["Start_time"]. " To ".$Vreqdata["End_time"]); ?></td>
                        <td><?php echo htmlspecialchars($Vreqdata["Vol_ID"]); ?></td>
                        <td>
                        <form method="POST">
                            <input type="hidden" name="P_name" value="<?php echo $Vreqdata["Program_Name"]; ?>">
                            <input type="hidden" name="Location" value="<?php echo $Vreqdata["Location"]; ?>">
                            <input type="hidden" name="P_date" value="<?php echo $Vreqdata["P_date"]; ?>">
                            <input type="hidden" name="S_time" value="<?php echo $Vreqdata["Start_time"]; ?>">
                            <input type="hidden" name="E_time" value="<?php echo $Vreqdata["End_time"]; ?>">
                            <input type="hidden" name="Description" value="<?php echo $Vreqdata["Description"]; ?>">
                            <input type="hidden" name="Vol_ID" value="<?php echo $Vreqdata["Vol_ID"]; ?>">
                            <input type="hidden" name="req_f_id" value="<?php echo $Vreqdata["Req_form_ID"]; ?>">
                            <button type="submit" class="delete">Approve</button>
                            </form>
                            <form method="GET">
                            <input type="hidden" name="deleteEreq" value="<?php echo $Vreqdata["Req_form_ID"]; ?>">
                            <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this request?');">Reject</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <br>
        <br>

        <footer>
            <div class="footer-section">
                <h4>Contact Us</h4>
                <p>Phone: +9481-33-28-445</p>
                <p>Email: inf@bloodshare.com</p>
                <p>Address: No.9,Blood share, Balagolla, Sri lanka</p>
                <p>Hours: Mon-Fri: 9am - 5pm</p>
            </div>
            
            <div class="footer-section">
                <h4>Follow Us</h4>
                <a href="https://www.facebook.com/">Facebook</a> | <a href="https://www.youtube.com/">Twitter</a> | <a href="https://www.linkedin.com/uas/login-submit">Instagram</a>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="Dashboard.html">Dashboard</a></li>
                    <li><a href="Inventory.html">Inventory</a></li>
                    <li><a href="Analysis.html">Analysis</a></li>
                    <li><a href="Requests.html">Requests</a></li>
                    <li><a href="Calendar.html">Calendar</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Our Mission</h4>
                <p>Saving lives through blood donation. Your contribution makes a difference!</p>
            </div>
            
            
            
            <div class="footer-bottom">
                <p>&copy; 2024 Blood Donation System | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
         </footer>

    </body>
</html>