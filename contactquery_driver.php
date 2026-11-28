<?php
require "../../db.php";
session_start();
 // Popup message set
    
error_reporting(E_ALL);
ini_set('display_errors', 1);

$driverId = $_SESSION['driver_id'] ?? 0;

// DELETE (SOFT DELETE)
if(isset($_GET["p"]) && $_GET["p"] =='del' && isset($_GET["id"])){

    $id = $_GET["id"];
    $query = "UPDATE contact_driver SET last_updated_by='$driverId', status='InActive' WHERE contact_id='$id'";
    $conn->query($query);
    header("location: drivermodule.php");
    exit;
}

// SAVE / UPDATE
$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];

if(isset($_POST["contact_id"]) && $_POST["contact_id"]!=""){
    
    $contact_id = $_POST["contact_id"];
    $query = "UPDATE contact_driver 
              SET name='$name', email='$email', message='$message'
              WHERE contact_id='$contact_id'";
} 
else {
    $query = "INSERT INTO contact_driver (name, email, message)
              VALUES ('$name', '$email', '$message')";
}

$status = $conn->query($query);

if($status){
   $_SESSION['message_sent'] = "Message Sent Successfully!";

    header("Location: drivermodule.php");
    exit(); }

    else{
        $error = "Failed to send message. Please try again.";
        echo $conn->error; // show SQL error
    }
?>
