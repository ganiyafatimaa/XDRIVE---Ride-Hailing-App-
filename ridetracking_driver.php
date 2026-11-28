<?php
session_start();
require "../../db.php";

// Driver login check
if(!isset($_SESSION['driver_id'])){
    header("Location: loginasadriver.php");
    exit();
}

$driver_id = $_SESSION['driver_id'];

// Get latest accepted ride of this driver
$q = "SELECT * FROM rides
      WHERE driver_id='$driver_id'
      AND request='Accepted'
      ORDER BY ride_id DESC
      LIMIT 1";

$result = mysqli_query($conn,$q);
$ride = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Track Ride - XDrive</title>

<link rel="stylesheet" href="../css/trackride.css">
<link rel="stylesheet" href="../css/style.css">
<link rel="icon" href="../images/favicon.png">

</head>

<body>

<?php require "header_driver.php"; ?>

<div class="track-container">

<h2 class="section-title">Ride Tracking</h2>

<div class="map-box">
    <!-- Pickup Pin -->
    <img src="../images/pin-pickup.png" class="pin pickup">

    <!-- Drop Pin -->
    <img src="../images/pin-dropoff.png" class="pin dropoff">
</div>

<!-- Ride Details -->
<div class="ride-details">

<?php if($ride){ ?>

<h3>Ride Details</h3>

<div class="ride-row">
    <div class="ride-info">
        <p><b>Pickup Location:</b> <?= htmlspecialchars($ride['pickup_location']); ?></p>
        <p><b>Dropoff Location:</b> <?= htmlspecialchars($ride['dropoff_location']); ?></p>
        <p><b>Date:</b> <?= htmlspecialchars($ride['date']); ?></p>
        <p><b>Time:</b> <?= htmlspecialchars($ride['time']); ?></p>
        <p><b>Car Type:</b> <?= htmlspecialchars($ride['car_type']); ?></p>
        <p><b>Fare:</b> Rs <?= htmlspecialchars($ride['fare']); ?></p>
    </div>
</div>

<?php } else { ?>

<p style="color:red; font-size:18px;">
No active ride found.
</p>

<?php } ?>

</div>
</div>

<?php require "../usermodule/footer.php"; ?>

</body>
</html>