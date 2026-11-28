<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: loginasuser.php");
    exit();
}

require "../../db.php"; // DB connection

$user_id = $_SESSION['user_id'];

// Update Profile
if(isset($_POST['update'])){

    $first = $_POST['first_name'];
    $last  = $_POST['last_name'];
    $email = $_POST['email'];

    $q = "UPDATE users SET first_name='$first', last_name='$last', email='$email' WHERE id='$user_id'";
    mysqli_query($conn, $q);

    // Update session
    $_SESSION['first_name'] = $first;
    $_SESSION['last_name']  = $last;
    $_SESSION['email']      = $email;

    echo "<script>alert('Profile Updated Successfully'); window.location='profile_user.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Profile-XDrive</title>
<!-- custom css -->
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/editprofile.css">
</head>
<body>
    <!-- header section start -->
    <?php require "header_user.php" ?>
    <!-- header section end -->

<div class="edit-profile-container">
    <div class="edit-profile-card">

        <h2 class="section-title">Edit Profile</h2>

        <form method="POST">
            <input type="text" name="first_name" value="<?php echo $_SESSION['first_name']; ?>" required>
            <input type="text" name="last_name" value="<?php echo $_SESSION['last_name']; ?>" required>
            <input type="email" name="email" value="<?php echo $_SESSION['email']; ?>" required>

            <button type="submit" class="button update" name="update">Update Profile</button>
        </form>

        <a href="profile_user.php" class=" button back">Back to Profile</a>

    </div>
</div>
    <!-- footer section start -->
    <?php require "footer.php" ?>
    <!-- footer section end -->

</body>
</html>