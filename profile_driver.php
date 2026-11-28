<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: loginasdriver.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Profile-Xdrive</title>
<!-- custom css -->
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/profile.css">
<!-- linking Font awesome for icons -->
<link rel="stylesheet" href="../css/all.min.css">
<!-- linking favicon -->
<link href="../images/favicon.png" rel="icon">
</head>
<body>
<!-- header section start -->
<?php require "header_driver.php" ?>
<!-- header section end -->
<section class="profile-section">
    <div class="profile-card">

        <div class="profile-image">
            <i class="fas fa-user-circle fa-4x"></i>
        </div>

        <div class="profile-details">
            <h2>
                <?php 
                echo $_SESSION['first_name'] ?? 'Driver';
                echo " ";
                echo $_SESSION['last_name'] ?? '';
                ?>
            </h2>

            <p>Email: <?php echo $_SESSION['email'] ?? ''; ?></p>
            <p>Driver ID: <?php echo $_SESSION['driver_id'] ?? ''; ?></p>
        </div>

        <a href="editprofile_driver.php" class="edit-btn">Edit Profile</a>
        <a href="../logout.php" class="logout-btn">Logout</a>

    </div>
</section>
<!-- footer section start -->
<?php require "../usermodule/footer.php" ?>
<!-- footer section end -->

</body>
</html>