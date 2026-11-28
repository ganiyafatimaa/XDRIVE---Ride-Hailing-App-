<?php
session_start();
require "../../db.php";

if(isset($_GET['success']) && $_GET['success']=="accepted"){
    echo "<script>alert('Ride Accepted Successfully!');</script>";
}

// driver login check
if(!isset($_SESSION['driver_id'])){
    header("Location: loginasadriver.php");
    exit();
}

// get ALL confirmed rides (no car type filter)
$rideQ = "SELECT * FROM rides WHERE status='Confirmed'";
$rides = mysqli_query($conn,$rideQ);
?>

<!DOCTYPE html>
<html>
<head>
<title>Ride Requests-XDrive</title>
<!-- custom css -->
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/riderequest.css">
 <!--Linking Font awesome for icons-->
    <link rel="stylesheet" href="../css/all.min.css">
    <!-- Linking Swiper CSS -->
    <link rel="stylesheet" href="../css/swiper-bundle.min.css"/>

<!-- linking favicon -->
<link href="../images/favicon.png" rel="icon">
</head>

<body>

<?php require "header_driver.php"; ?>

<section class="riderequest-section">
<div class="section-content">

<h2 class="section-title">Ride Request </h2>

<?php
if(mysqli_num_rows($rides) > 0){
    while($row = mysqli_fetch_assoc($rides)){
?>
        <!-- SINGLE RIDE CARD -->
        <div class="ride-card">
            <div class="ride-info">
                <p><b>Pickup:</b> <?php echo $row['pickup_location']; ?></p>
                <p><b>Dropoff:</b> <?php echo $row['dropoff_location']; ?></p>
                <p><b>Car_type:</b> <?php echo $row['car_type']; ?></p>
                <p><b>Fare:</b> Rs <?php echo $row['fare']; ?></p>
            </div>

            <div class="ride-buttons">
    <a href="accept.ride.php?ride_id=<?php echo $row['ride_id']; ?>" 
       class="accept-btn"
       onclick="return confirm('Are you sure you want to ACCEPT this ride?')">
       Accept Ride
    </a>

    <a href="reject_ride.php?ride_id=<?php echo $row['ride_id']; ?>" 
       class="reject-btn"
       onclick="return confirm('Are you sure you want to REJECT this ride?')">
       Reject
    </a>
</div>
        </div>
<?php 
    }
} else {
    echo "<p style='color:red;font-size:20px;'>No ride request found for your car type!</p>";
}
?>

</div>
</section>

<?php require "../usermodule/footer.php"; ?>

</body>
</html>