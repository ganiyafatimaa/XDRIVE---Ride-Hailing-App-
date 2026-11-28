<!DOCTYPE html>
<html lang="en">
    <?php
  require "../../db.php";
  session_start();
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Xdrive</title>
     <!--Linking Font awesome for icons--> 
     <link rel="stylesheet" href="../css/all.min.css">
    <!-- Linking Swiper CSS -->
    <link rel="stylesheet" href="../css/swiper-bundle.min.css"/>
    <!-- Linking custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/login.css">
        <!-- Linking favicon icon -->
        <link href="../images/favicon.png" rel="icon">
      
</head>

<?php

$error = "";
  if(isset($_POST["email"]) && $_POST["email"]!="" && isset($_POST["password"]) && $_POST["password"]!="" ){
   


    $email = $_POST["email"];
    $password = $_POST["password"];

   $stmt = $conn->prepare("SELECT * FROM drivers WHERE email=? AND password=?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();
$firstrow = $result->fetch_assoc();
    


  



    if($firstrow){

    $_SESSION['logged_in'] = true;
    $_SESSION["first_name"] = $firstrow["first_name"];
    $_SESSION["last_name"] = $firstrow["last_name"];
    $_SESSION["email"] = $firstrow["email"];
    $_SESSION["driver_id"] = $firstrow["driver_id"];

    // Popup message set
    $_SESSION['login_success'] = "Login Successful!";

    header("Location: drivermodule.php");
    exit(); 
}
    else{
        $error = "Invalid Email or Password";
    }
}
?>
<body>
    <!--Header/ Navbar-->
    <?php require "header_driver.php"; ?>
    <main>
       
        <section class="login-section">
            <div class="section-content">
            <div class="form-content">
                <h2 class="section-title">Log In As Driver</h2>
                <form action="loginasdriver.php" method="post">
                     <div class="input-field">
                        <input type="email" name="email" placeholder=" Email" required>
                        
                    </div>
                    <div class="input-field">
                        <input type="password" name="password" placeholder="Password" required>
                     
                    </div>
                    <a href="#" class="forget-pass">Forget Password?</a>
                    <button type="submit">Log In</button>
                </form>
                <div class="bottom-link">
                    Don't have an account? <a href="signupasdriver.php">Sign Up</a>
                </div>
            </div>
            </div>
            </div>
            
        </section>
        <!-- Footer section -->
        <?php require "../usermodule/footer.php"; ?>
    </main>
</body>
</html>


