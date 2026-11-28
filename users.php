
  <!DOCTYPE html>
<html lang="en">
    <?php require "db.php" ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XDrive-Users</title>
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
        <h2 >Users   </h2>
    </div>
     <?php
                      $index=1;
                        
                        $q="select 
                                users.user_id, users.first_name,users.last_name, users.email 
                                
                              from
                                users
                            

                       order by 
                                user_id  desc";
  
                $result = $conn->query($q);?>

                 <div class="content-card">
    <h3 class="card-title">All Registered Users</h3>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>User ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $index = 1;
                foreach($result as $row){ 
                ?>
                <tr>
                    <td><?php echo $index++; ?></td>
                    <td><?php echo $row["user_id"]; ?></td>
                    <td><?php echo $row["first_name"]; ?></td>
                    <td><?php echo $row["last_name"]; ?></td>
                    <td><?php echo $row["email"]; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</div>
</body>
</html>
