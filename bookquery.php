<?php
session_start(); 
require "../../db.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$userId = $_SESSION['user_id'] ?? 0;

if($userId == 0){
    header("Location: book-now.php?login=0");
    exit();
}
 
// Form Data
$pickup_location  = $_POST["pickup_location"];
$dropoff_location = $_POST["dropoff_location"];
$date = $_POST["date"];
$time = $_POST["time"];
$car_type = $_POST["car_type"];
$fare = $_POST["fare"];

// UPDATE Ride
if(isset($_POST["ride_id"]) && $_POST["ride_id"] != ""){
    
    $ride_id = $_POST["ride_id"];
    $query = "UPDATE rides 
              SET pickup_location='$pickup_location', 
                  dropoff_location='$dropoff_location', 
                  date='$date', 
                  time='$time', 
                  car_type='$car_type',
                  fare='$fare'
              WHERE ride_id='$ride_id'";
} 

// INSERT Ride
else {
    $query = "INSERT INTO rides (user_id, pickup_location, dropoff_location, date, time, car_type, fare)
              VALUES ('$userId', '$pickup_location', '$dropoff_location', '$date', '$time', '$car_type', '$fare')";
}

$status = $conn->query($query);

if($status){
    $_SESSION['ride_booked'] = "Ride Booked Successfully!";
    header("Location: trackride.php");
    exit();
} 
else {
    $_SESSION['ride_error'] = "Unable to book ride!";
    header("Location: book-now.php");
    exit();
}
?>