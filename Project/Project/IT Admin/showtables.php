<?php
include 'Dbconnection.php';
$result = $connect->query("SHOW TABLES");
echo "<h2>Tables in blood_share database:</h2><ul>";
while ($row = $result->fetch_row()) {
    echo "<li><b>" . $row[0] . "</b></li>";
}
echo "</ul>";
$connect->close();
?>
