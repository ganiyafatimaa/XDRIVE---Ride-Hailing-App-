<?php
session_start();
require "../../db.php";

// login user id
$user_id = $_SESSION['user_id'] ?? 0;

// latest ride of this user
$q = "SELECT * FROM rides WHERE user_id='$user_id' ORDER BY ride_id DESC LIMIT 1";
$ride = mysqli_fetch_assoc(mysqli_query($conn,$q));
?>

<!DOCTYPE html>
<html>
<head>
<title>Track Ride - XDrive</title>
<link rel="stylesheet" href="../css/trackride.css">
<link rel="icon" href="../images/favicon.png">
<link rel=stylesheet href="../css/style.css">

</head>

<body>
     <?php
if(isset($_SESSION['ride_booked'])) {
?>
<script>
alert("<?php echo $_SESSION['ride_booked']; ?>");
</script>
<?php
unset($_SESSION['ride_booked']); 
}
?>
 
<?php require "header_user.php"; ?>
<div class="track-container">

<h2 class="section-title">Ride Tracking</h2>

<div class="map-box">
    <!-- Pickup Pin -->
    <img src="images/pin-pickup.png" class="pin pickup">

    <!-- Drop Pin -->
    <img src="images/pin-dropoff.png" class="pin dropoff">

</div>

<!-- Ride Details -->
<div class="ride-details">

<?php if($ride){ ?>
<h3>Ride Details</h3>

<div class="ride-row">
    <div class="ride-info">
        <p><b>Pickup Location:</b> <?= $ride['pickup_location']; ?></p>
        <p><b>Dropoff Location:</b> <?= $ride['dropoff_location']; ?></p>
        <p><b>Date:</b> <?= $ride['date']; ?></p>
        <p><b>Time:</b> <?= $ride['time']; ?></p>
        <p><b>Car Type:</b> <?= $ride['car_type']; ?></p>
        <p><b>Fare:</b> Rs<?= $ride['fare']; ?></p>
        <p><b>Status:</b> <?= $ride['status'] ?? 'Pending'; ?></p>
    </div>

    <?php if(($ride['status'] ?? 'Pending') == 'Pending'){ ?>
    <div class="ride-action">

        <!-- Confirm Ride Button -->
        <a href="confirmride.php?ride_id=<?= $ride['ride_id']; ?>" 
           class="confirm-btn"
           onclick="return confirm('Do you want to confirm this ride?')">
           Confirm Ride
        </a>

        <!-- Cancel Ride Button -->
        <a href="cancelride.php?ride_id=<?= $ride['ride_id']; ?>" 
           class="cancel-btn"
           onclick="return confirm('Are you sure you want to cancel this ride?')">
           Cancel Ride
        </a>

    </div> 
    <?php } ?>
</div>
<?php } else { ?>
<p>No ride booked yet!</p>
<?php } ?>

</div>
</div>
<?php require "footer.php"; ?>

</body>
</html>