<?php
include("Dbconnection.php"); 


$bloodQuery = "SELECT * FROM blood_storage";
$bloodResult = mysqli_query($connect, $bloodQuery);

$blooddata = [];
if (mysqli_num_rows($bloodResult) > 0) {
    while ($row = mysqli_fetch_assoc($bloodResult)) {
        $blooddata [] = $row; 
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Bloodtype = $_POST['Btype'];
    $Quantity = $_POST['Quantity'];
    
    $update_blood_stmt = $connect->prepare("UPDATE blood_storage SET Quantity = ? WHERE Blood_group = ? ");
    $update_blood_stmt->bind_param("ds",  $Quantity, $Bloodtype );

    if ($update_blood_stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF'] );
        exit();
    }

    $update_blood_stmt->close();

}

?>

<!DOCTYPE html>

<html>

    <head>

        <title>Inventory</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

        <link rel="stylesheet" href="Inventory page/Inventory.css">

    </head>

    <body>

        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="Inventory.php" class="active">Inventory</a></li>
            <li><a href="Analysis.html">Analysis</a></li>
            <li><a href="Requests.php">Requests</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Dashboard.php" class="first">Dashboard</a></li>
            <li><a href="Inventory.php" class="active" id="active">Inventory</a></li>
            <li><a href="Analysis.html">Analysis</a></li>
            <li><a href="Requests.php">Requests</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>
        

        


        <div class="dashboard">
            <h1>Blood Reserves</h1>
            <table>
                <tr>
                    <th>Blood Type</th>
                    <th>Units</th>
                </tr>
                <tbody>
                <?php foreach ($blooddata as $blood): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($blood["Blood_group"]); ?></td>
                        <td><span id="a-positive-units"><?php echo htmlspecialchars($blood["Quantity"]); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    

        
        <div class="ABC">
            <h2>Update Blood Units</h2>
            
                <form method="post" class="form-group">
                    <label for="type">Blood type:</label>
                    <input type="text" id="type" name="Btype" >
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="Quantity" step="0.01">
        
                <button type="submit" class="update-button">Update Units</button>

            </form>
        </div>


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

        <script src="Header and footer/navmenu.js"></script>

    </body>
</html>