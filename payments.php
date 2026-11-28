<?php
require 'db.php';


$ride_id = isset($_GET['ride_id']) ? intval($_GET['ride_id']) : 0;

$sql = "SELECT rides.ride_id, rides.fare, 
               users.first_name AS user_name, users.email,
               drivers.first_name AS driver_name, drivers.email
        FROM rides
        JOIN users ON rides.user_id = users.user_id
        JOIN drivers ON rides.driver_id = drivers.driver_id
        WHERE rides.ride_id = $ride_id";

$result = $conn->query($sql);
if(!$result){
    die("Query Failed: " . $conn->error);
}
$ride = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ride Payment</title>
    <!-- linking custom css -->
    <link rel="stylesheet" href="css/style.css">
     <!--Linking Font awesome for icons-->
    <link rel="stylesheet" href="css/all.min.css">
    <!-- Linking favicon icon -->
     <link href="xdrive/images/favicon.png" rel="icon">
     <style>
        @import url(css/root.css);
 
        
        .payment-box {
            background: white;
            width: 450px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        

        .info {
            margin-bottom: 15px;
            padding: 10px;
            border-left: 5px solid #ff6600;
            background: #fff5f0;
        }

        .info strong {
            color: #800000;
        }

        .fare {
            font-size: 22px;
            text-align: center;
            margin: 20px 0;
            color: #ff6600;
            font-weight: bold;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #800000;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #ff6600;
        }
    </style>
</head>
<body>

 <!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo">XDrive</div>
    <ul>
        <li class="sidebar-item">
            <a href="index.php" class="sidebar-link"><i class="fa fa-home"></i> Dashboard</a>
    </li>
        
        <li class="sidebar-item">
            <a href="users.php" class="sidebar-link"><i class="fa fa-users"></i> Users</a>
        </li>
         <li class="sidebar-item">
            <a href="drivers.php" class="sidebar-link"><i class="fa fa-users"></i> Drivers</a>
        </li>
        <li class="sidebar-item">
            <a href="rides.php" class="sidebar-link"><i class="fa fa-car"></i> Rides</a>
        </li>
        <li class="sidebar-item">
            <a href="payments.php" class="sidebar-link"><i class="fa fa-money-bill"></i> Payments</a>
        </li>
       
    </ul>
</div>
<!-- Main Content -->
<div class="main" id="main">

    <!-- Top Navbar -->
    <div class="topbar">
        <h2 >Payments  </h2>


    <?php if($ride) { ?>

        <div class="info">
            <strong>User:</strong> <?php echo $ride['user_name']; ?><br>
            <strong>Email:</strong> <?php echo $ride['email']; ?>
        </div>

        <div class="info">
            <strong>Driver:</strong> <?php echo $ride['driver_name']; ?><br>
            <strong>Email:</strong> <?php echo $ride['email']; ?>
        </div>

        <div class="fare">
            Total Fare: PKR <?php echo $ride['fare']; ?>
        </div>

    <?php } else { ?>
        <p style="text-align:center; color:red;">Ride not found!</p>
    <?php } ?>

</div>

</body>
</html>