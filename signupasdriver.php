<!DOCTYPE html>
<html lang="en">
    <?php
  require "../../db.php";
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xdrive</title>
     <!--Linking Font awesome for icons--> 
     <link rel="stylesheet" href="../css/all.min.css">
    <!-- Linking Swiper CSS -->
    <link rel="stylesheet" href="../css/swiper-bundle.min.css"/>
    <!-- Linking custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/login.css">
      
</head>


<body>
    <!--Header/ Navbar-->
    <?php require "header_driver.php"; ?>
    <main>
        <!-- ERROR MESSAGE -->
    <?php if($error != "") { ?>
        <div class="error-popup"><?php echo $error; ?></div>
    <?php } ?>
        <section class="login-section">
            <div class="section-content">
            <div class="form-content">
                <h2 class="section-title">Sign Up As Driver</h2>
                	<?php
  $driver_id  ="";
  $first_name="" ;
$last_name= "";
 $contact_no = "";
 $email = "";
 $Password = "";
 $cnic = "";
 $license_plate = "";
    $driving_license = "";
 $car_type = "";
 
  

if(isset($_GET["p"]) && $_GET["p"] =='edit' && isset($_GET["id"]) && $_GET["id"] !='' ){
  
    $query = "select * from drivers where  driver_id = " . $_GET["id"];
    $result = $conn->query($query);

    $firstrow = $result->fetch_assoc();

    if(isset($firstrow["first_name"]) && $firstrow["first_name"]!=""){

        $driver_id  = $firstrow["driver_id"];

        $first_name = $firstrow["first_name"];
        $last_name = $firstrow["last_name"];
        $contact_no = $firstrow["contact_no"];
        $email = $firstrow["email"];
         $Password = $firstrow["password"];
         $cnic = $firstrow["cnic"];
         $license_plate = $firstrow["license_plate"];
         $driving_license = $firstrow["driving_license"];
          $car_type = $firstrow["car_type"];
        
       
             

	}}
            ?>
                <form action="signupquery_driver.php" method="post">
                    <div class="input-field">
                        <input type="hidden" name="driver_id" value="<?php echo $driver_id; ?>">
                        <input type="text" name="first_name" value="<?php echo $first_name; ?>"  placeholder="First Name" required>    
                    </div> 
                
                <div class="input-field">
                        <input type="text" name="last_name" value="<?php echo $last_name; ?>" placeholder="Last Name" required>  
                    </div>
                    <div class="input-field">
                        <input type="text" name="contact_no" value="<?php echo $contact_no; ?>" placeholder=" Contact No." required>
                        
                    </div>
                   
                <div class="input-field">
                        <input type="email" name="email" value="<?php echo $email; ?>" placeholder=" Email" required>   
                    </div>
                    <div class="input-field">
                        <input type="password" name="password" value="<?php echo $Password; ?>" placeholder="Password" required>
                     
                    </div>
                    <div class="input-field">
                        <input type="text" name="cnic" value="<?php echo $cnic; ?>" placeholder=" CNIC" required>
                        
                    </div>
                    <div class="input-field">
                        <input type="text" name="license_plate" value="<?php echo $license_plate; ?>" placeholder=" Liscence Plate" required>
                        
                    </div>
                    <div class="input-field">
                        <input type="text" name="driving_license" value="<?php echo $driving_license; ?>" placeholder=" Driving License" required>
                        
                    </div>
                    <div class="input-field">
                        <input type="text" name="car_type" value="<?php echo $car_type; ?>" placeholder=" Car Type" required>
                        
                    </div>
                    <a href="loginasuser.php" class="forget-pass">Already have an account?</a>
                    <button type="submit">Sign Up</button>
                </form>
                
            </div>
            </div>
            </div>
            
        </section>
        <!-- Footer section -->
        <?php require "../usermodule/footer.php"; ?>
    </main>
</body>
</html>


