
  <!DOCTYPE html>
<html lang="en">
    <?php require "db.php" ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rides-XDrive</title>
    <!-- linking custom css -->
    <link rel="stylesheet" href="css/style.css">
     <!--Linking Font awesome for icons-->
    <link rel="stylesheet" href="css/all.min.css">
    <!-- Linking favicon icon -->
     <link href="xdrive/images/favicon.png" rel="icon">
     <style>
        @import url(css/root.css);
        /* Card */
.content-card{
    background:var(--light-pink-color);
    padding:25px;
    border-radius:var(--border-radius-medium);
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.card-title{
    color:var(--primary-color);
    margin-bottom:20px;
}

/* Table */
.table-container{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table thead{
    background:var(--primary-color);
    color:var(--white-color);
}

table th, table td{
    padding:12px 15px;
    text-align:left;
}

table th{
    font-weight:600;
}

table tbody tr{
    border-bottom:1px solid #ddd;
    transition:0.3s;
}

table tbody tr:hover{
    border: 2px solid var(--secondary-color);
    background:transparent;

    color:var(--dark-color);
}
/* Topbar */
.topbar{
    
    padding:15px 20px;
    margin-bottom:20px;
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
        <h2 >Rides  </h2>
    </div>
     <?php
                      $index=1;
                        
                        $q="select 
                                rides.ride_id, rides.pickup_location, rides.dropoff_location, rides.date, rides.time,
                                rides.car_type, rides.status
                                
                              from
                                rides
                            

                       order by 
                                ride_id  desc";
  
                $result = $conn->query($q);?>

                 <div class="content-card">
    <h3 class="card-title">All Registered Rides</h3>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ride ID</th>
                    <th>Pickup Location</th>
                    <th>Dropoff Location</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Car Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $index = 1;
                foreach($result as $row){ 
                ?>
                <tr>
                    <td><?php echo $index++; ?></td>
                    <td><?php echo $row["ride_id"]; ?></td>
                    <td><?php echo $row["pickup_location"]; ?></td>
                    <td><?php echo $row["dropoff_location"]; ?></td>
                    <td><?php echo $row["date"]; ?></td>
                    <td><?php echo $row["time"]; ?></td>
                    <td><?php echo $row["car_type"]; ?></td>
                    <td><?php echo $row["status"]; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</div>
</body>
</html>

