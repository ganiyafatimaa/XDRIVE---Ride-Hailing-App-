<?php
require "../db.php";

$ride_id = $_POST['ride_id'];
$lat = $_POST['lat'];
$lng = $_POST['lng'];

$q = "INSERT INTO driver_location (ride_id, lat, lng) 
      VALUES ('$ride_id','$lat','$lng')";
mysqli_query($conn, $q);
?>