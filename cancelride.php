<?php
session_start();
require "../../db.php";

if(isset($_GET['ride_id'])){
    $ride_id = $_GET['ride_id'];

    // Update ride status to Cancelled
    $q = "UPDATE rides SET status='Cancelled' WHERE ride_id='$ride_id'";
    mysqli_query($conn,$q);

    // Redirect back with success alert
    echo "<script>
            alert('Ride cancelled successfully!');
            window.location='trackride.php';
          </script>";
}
?>