<?php
session_start();
require "../../db.php";

if(!isset($_SESSION['driver_id'])){
    header("Location: loginasadriver.php");
    exit();
}

if(isset($_GET['ride_id'])){

    $ride_id = $_GET['ride_id'];
    $driver_id = $_SESSION['driver_id'];

    $update = "UPDATE rides 
               SET request='Accepted', driver_id='$driver_id' 
               WHERE ride_id='$ride_id' AND status='Confirmed'";

    mysqli_query($conn,$update);

    header("Location: ridetracking_driver.php?success=accepted");
    exit();
}
?>