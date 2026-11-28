<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: loginasuser.php");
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
<?php require "header_user.php" ?>
<!-- header section end -->
<section class="profile-section">
    <div class="profile-card">

        <div class="profile-image">
            <i class="fas fa-user-circle fa-4x"></i>
        </div>

        <div class="profile-details">
            <h2>
                <?php 
                echo $_SESSION['first_name'] ?? 'User';
                echo " ";
                echo $_SESSION['last_name'] ?? '';
                ?>
            </h2>

            <p>Email: <?php echo $_SESSION['email'] ?? ''; ?></p>
            <p>User ID: <?php echo $_SESSION['user_id'] ?? ''; ?></p>
        </div>

        <a href="editprofile_user.php" class="edit-btn">Edit Profile</a>
        <a href="../logout.php" class="logout-btn">Logout</a>

    </div>
</section>
<!-- footer section start -->
<?php require "footer.php" ?>
<!-- footer section end -->

</body>
</html>