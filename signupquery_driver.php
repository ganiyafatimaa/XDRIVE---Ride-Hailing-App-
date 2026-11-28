<?php
require "../../db.php";
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$driverId = $_SESSION['driver_id'] ?? 0;

// DELETE (SOFT DELETE)
if(isset($_GET["p"]) && $_GET["p"] =='del' && isset($_GET["id"])){

    $id = $_GET["id"];
    $query = "UPDATE drivers SET last_updated_by='$driverId', status='InActive' WHERE driver_id='$id'";
    $conn->query($query);
    header("location: index.php");
    exit;
}

// SAVE / UPDATE
$first_name = $_POST["first_name"];
$last_name = $_POST["last_name"];
$contact_no = $_POST["contact_no"];
$email = $_POST["email"];
$Password = $_POST["password"];
$cnic = $_POST["cnic"];
$license_plate = $_POST["license_plate"];
$driving_license= $_POST["driving_license"];
$car_type = $_POST["car_type"];



if(isset($_POST["driver_id"]) && $_POST["driver_id"]!=""){
    
    $driver_id = $_POST["driver_id"];
    $query = "UPDATE drivers 
              SET first_name='$first_name', last_name='$last_name', contact_no='$contact_no', email='$email', password='$Password', cnic='$cnic', license_plate='$license_plate', driving_license='$driving_license', car_type='$car_type', last_updated_by='$driverId'
              WHERE driver_id='$driver_id'";
} 
else {
    $query = "INSERT INTO drivers (first_name, last_name, contact_no, email, password, cnic, license_plate, driving_license, car_type)
              VALUES ('$first_name', '$last_name', '$contact_no', '$email', '$Password', '$cnic', '$license_plate', '$driving_license', '$car_type')";
}

$status = $conn->query($query);

if($status){
    header("location: loginasdriver.php");
} 
else { 
    echo "Unable to save, please try again<br>";
    echo $conn->error; // show SQL error
}
?>
