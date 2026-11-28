<?php
session_start();
require "../db.php";

// logout popup message set
$_SESSION['logout_success'] = "Logout Successful!";

// session destroy 
unset($_SESSION['user_id']);
unset($_SESSION['driver_id']);
unset($_SESSION['logged_in']);

// Redirect
header("Location: mode.php");
exit();
?>