<?php
session_start();
require "../../db.php";

if(!isset($_SESSION['driver_id'])){
    header("Location: loginasadriver.php");
    exit();
}

header("Location: riderequest.php");
exit();
?>