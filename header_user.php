<?php 
if(session_status() == PHP_SESSION_NONE){
    session_start();  // ensure session active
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
                    <a href="index.php" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="about.php" class="nav-link">About</a>
                </li>
                <li class="nav-item">
                    <a href="vehicle.php" class="nav-link">Vehicle </a>
                </li>
                <li class="nav-item">
                    <a href="reviews.php" class="nav-link">Reviews</a>
                </li>
               
                <li class="nav-item">
                    <a href="contact_user.php" class="nav-link">Contact</a>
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
    echo '<li class="nav-item"><a href="../mode.php" class="nav-link">Login</a></li>';
}
?>
</ul>
            
        </nav> 
</header>
   
 