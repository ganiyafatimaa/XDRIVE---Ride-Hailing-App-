<!DOCTYPE html>
<html lang="en">
<head>
    <?php require "../../db.php" ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xdrive-Book</title>
    <!--Linking Font awesome for icons-->
    <link rel="stylesheet" href="../css/all.min.css">
    <!-- Linking Swiper CSS -->
    <link rel="stylesheet" href="../css/swiper-bundle.min.css"/>
    <!-- Linking custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/book-now.css">
    <!-- Linking favicon icon -->
     <link href="../images/favicon.png" rel="icon">
      
</head>
<?php
if(isset($_SESSION['ride_error'])) {
?>
<script>
alert("<?php echo $_SESSION['ride_error']; ?>");
</script>
<?php
unset($_SESSION['ride_error']); 
}
?>
<body>
    <?php
if(isset($_GET['login']) && $_GET['login'] == 0){
?>
<script>
alert("User not logged in! Please login first.");
window.location.href = "loginasuser.php";
</script>
<?php } ?> 
    <!--Header/ Navbar Start-->
    <?php require "header_user.php" ?>
    <!--Header/ Navbar end-->

<main>
        <section class="book-section section-content">
            <h1 class="section-title">Book a Ride</h1>
            	<?php
$ride_id  = "";
$pickup_location = "";
$dropoff_location = "";
$date = "";
$time = "";
$car_type = "";
$fare = "";

if(isset($_GET["p"]) && $_GET["p"] == 'edit' && isset($_GET["id"]) && $_GET["id"] != '') {

    $query = "SELECT * FROM rides WHERE ride_id = " . $_GET["id"];
    $result = $conn->query($query);

    if($result && $result->num_rows > 0) {

        $firstrow = $result->fetch_assoc();

        if(isset($firstrow["pickup_location"]) && $firstrow["pickup_location"] != "") {

            $ride_id  = $firstrow["ride_id"];
            $pickup_location = $firstrow["pickup_location"];
            $dropoff_location = $firstrow["dropoff_location"];
            $date = $firstrow["date"];
            $time = $firstrow["time"];
            $car_type = $firstrow["car_type"];
            $fare = $firstrow["fare"];

            // Popup message set
            $_SESSION['ride_booked'] = "Ride Booked Successfully!";

            header("Location: trackride.php");
            exit();
        } else {
            $_SESSION['ride_error'] = "Error booking ride! Please try again.";
        }
    } else {
        $_SESSION['ride_error'] = "Invalid Ride ID!";
    }
}
?>
            <form class="book-form" method="post" action="bookquery.php">
                <input type="hidden" name="ride_id" value="<?php echo $ride_id ?>">
                 <label for="pickup-location">Pickup Location:</label>
                <input type="text" id="pickup-location" name="pickup_location" value="<?php echo $pickup_location ?>" required>
                
                <label for="dropoff-location">Drop-off Location:</label>
                <input type="text" id="dropoff-location" name="dropoff_location" value="<?php echo $dropoff_location ?>" required>

                <label for="date">Date:</label>
                <input type="date" id="date" name="date" value="<?php echo $date ?>" required>

                <label for="time">Time:</label>
                <input type="time" id="time" name="time" value="<?php echo $time ?>" required>

                <label for="car-type">Car Type:</label>
                <select id="car-type" name="car_type" value="<?php echo $car_type ?>" required>
                    <option value="sedan">Sedan</option>
                     <option value="mini">Mini</option>
                    <option value="suv">SUV</option>
                    <option value="luxury">Luxury</option>
                     <option value="scooter">Scooter</option>
                      <option value="parcel">Parcel</option>
                </select>
                  <label for="fare">Fare:</label>
                <input type="text" id="fare" name="fare" value="<?php echo $fare ?>" required>
                <button type="submit" class="book-button">Book Now</button>
            </form>
        </section>
        <!-- footer section start -->
        <?php require "../footer.php" ?>
        <!-- footer section end -->
    </main>
</body>
</html> 
