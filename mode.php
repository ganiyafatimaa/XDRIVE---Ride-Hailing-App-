<!DOCTYPE html>
<html lang="en">
    <?php
  session_start();
  require "../db.php";
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xdrive</title>
     <!--Linking Font awesome for icons--> 
     <link rel="stylesheet" href="css/all.min.css">
    <!-- Linking Swiper CSS -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css"/>
    <!-- Linking custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mode.css">
    <!-- Linking favicon icon -->
     <link href="images/favicon.png" rel="icon">
      
</head>
<body>
    <?php
if(isset($_SESSION['logout_success'])) {
?>
<script>
alert("<?php echo $_SESSION['logout_success']; ?>");
</script>
<?php
unset($_SESSION['logout_success']); 
}
?>
    <!--Header/ Navbar-->
     <header>
        <nav class="navbar section-content" >
            <a href="index.php" class="nav-logo">
                <h2 class="logo-text">XDrive</h2>
            </a>
            
            
            <!--Nav Menu-->
            <ul class="nav-menu">
            
                 <li class="nav-item">
                    <a href="usermodule/index.php" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="usermodule/about.php" class="nav-link">About</a>
                </li>
                <li class="nav-item">
                    <a href="usermodule/vehicle.php" class="nav-link">Vehicle </a>
                </li>
                <li class="nav-item">
                    <a href="usermodule/reviews.php" class="nav-link">Reviews</a>
                </li>
               
                <li class="nav-item">
                    <a href="usermodule/contact_user.php" class="nav-link">Contact</a>
                </li>
               <?php
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
    echo '
    <li class="nav-item account-item">
        <i class="fa fa-user account-icon" onclick="toggleAccountMenu()"></i>
        <div id="account-menu" class="account-menu" style="display: none;">
            <a href="profile_user.php">Profile</a>
            <a href="trackride.php">Bookings</a>
            <a href="../logout.php">Logout</a>

        </div>
    </li>';
} else {
    echo '<li class="nav-item"><a href="mode.php" class="nav-link">Login</a></li>';
}
?>
</ul>
        </nav> 
</header>
   

    <main>
       <section class="mode-section section-content">
    <h1 class="section-title">Choose Your Mode</h1>

    <div class="mode-options">

        <!-- Passenger Mode -->
        <a href="usermodule/loginasuser.php" class="mode-option">
            <i class="fas fa-user"></i>
            <div class="mode-box">
                <h3>Passenger Mode</h3>
                <p>Book rides easily</p>
            </div>
        </a>

        <!-- Driver Mode -->
        <a href="drivermodule/loginasdriver.php" class="mode-option">
            <i class="fas fa-car"></i>
            <div class="mode-box">
                <h3>Driver Mode</h3>
                <p>Start earning today</p>
            </div>
        </a>

    </div>
</section>
</main>
    <!--Footer-->
    <?php require "usermodule/footer.php"; ?>