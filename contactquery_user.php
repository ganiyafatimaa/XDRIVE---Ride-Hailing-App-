<?php
require "../../db.php";
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$userId = $_SESSION['user_id'] ?? 0;

// DELETE (SOFT DELETE)
if(isset($_GET["p"]) && $_GET["p"] =='del' && isset($_GET["id"])){

    $id = $_GET["id"];
    $query = "UPDATE contact_user SET last_updated_by='$userId', status='InActive' WHERE contact_id='$id'";
    $conn->query($query);
    header("location: index.php");
    exit;
}

// SAVE / UPDATE
$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];

if(isset($_POST["contact_id"]) && $_POST["contact_id"]!=""){
    
    $contact_id = $_POST["contact_id"];
    $query = "UPDATE contact_user
              SET name='$name', email='$email', message='$message'
              WHERE contact_id='$contact_id'";
} 
else {
    $query = "INSERT INTO contact_user (name, email, message)
              VALUES ('$name', '$email', '$message')";
}

$status = $conn->query($query);

if($status){
    header("location: index.php");
} 
else {
    echo "Unable to save, please try again<br>";
    echo $conn->error; // show SQL error
}
?>
