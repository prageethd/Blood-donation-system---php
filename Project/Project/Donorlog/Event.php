<?php
include("Dbconnection.php"); 


$programQuery = "SELECT * FROM blood_donation_program";
$programResult = mysqli_query($connect, $programQuery);

$programs = [];
if (mysqli_num_rows($programResult) > 0) {
    while ($row = mysqli_fetch_assoc($programResult)) {
        $programs[] = $row; 
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $ProgramID = $_POST['P_id'];
    $Programname = $_POST['P_name'];
    
    $stmt = $connect->prepare("INSERT INTO program_reg_form(Program_ID, Program_name) VALUES (?, ?)");
    $stmt->bind_param( "ss",    $ProgramID ,  $Programname);
    $stmt->execute();
    $stmt->close();

    header("Location: Event.php");
    exit();
}


?>


<!DOCTYPE html>

<html>

    <head>

        <title>Events</title>

        <meta charset="UTF-8"/>

        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link rel="stylesheet" href="Header and footer/headerandfooter.css"/>
        <link rel="stylesheet" href="Event page/event.css">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    </head>

    <body>

        <div class="header">

        <img class="Pname" src="Image/Bl.jpg" alt="pname image"/>
        
        </div>

        <ul class="navbar" id="navbar">

            <li class="menuicon" id="menuicon">☰</li>
            <li><a href="Home.php">Home</a></li>
            <li><a href="Event.php" class="active">Events</a></li>
            <li><a href="Instructions.html">Instructions</a></li>
            <li><a href="ContactUs.html">Contact Us</a></li>
            <li><a href="AboutUs.php">About Us</a></li>
        
        </ul>

        <ul class="navmenu" id="navmenu">


            <li><div class="cancelbtn" id ="mbartop"><i class="material-icons" id="cancelicon">close</i></div></li>
            <li><a href="Home.php" class="first">Home</a></li>
            <li><a href="Event.php" class="active" id="active">Events</a></li>
            <li><a href="Instructions.html">Instructions</a></li>
            <li><a href="ContactUs.html">Contact Us</a></li>
            <li><a href="AboutUs.php">About Us</a></li>
            <li><a href="Calendar.html">Calendar</a></li>
        
        </ul>
       
      
        <?php foreach ($programs as $Event): ?>
        <p class="events"> <b> <br>
        <?php echo htmlspecialchars($Event["Program_ID"]); ?> <br><br>
        <?php echo htmlspecialchars($Event["Program_name"]); ?> <br><br>
        <?php echo htmlspecialchars($Event["Description"]); ?><br><br>
        <?php echo htmlspecialchars($Event["Location"]); ?><br><br>
        <?php echo htmlspecialchars($Event["Start_time"]). " To " . htmlspecialchars($Event["End_time"]); ?><br><br>
        <?php echo htmlspecialchars($Event["P_date"]); ?>

        <form method="POST">
            <input type="hidden" name="P_id" value="<?php echo $Event["Program_ID"]; ?>">
            <input type="hidden" name="P_name" value="<?php echo $Event["Program_name"]; ?>">
            <button type="submit" class="btnreg"> Register</button>
        </form>
        </b></p>
        <?php endforeach; ?>


        <script src="Header and footer/navmenu.js"></script>


    </body>
</html>