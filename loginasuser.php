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
if(isset($_SESSION['signup_success'])) {
?>
<script>
alert("<?php echo $_SESSION['signup_success']; ?>");
</script>
<?php
unset($_SESSION['signup_success']); 
}
?>
<?php

$error = "";
  if(isset($_POST["email"]) && $_POST["email"]!="" && isset($_POST["password"]) && $_POST["password"]!="" ){
   


    $email = $_POST["email"];
    $password = $_POST["password"];

   $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND password=?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();
$firstrow = $result->fetch_assoc();
    


  



    if($firstrow){

    $_SESSION['logged_in'] = true;
    $_SESSION["first_name"] = $firstrow["first_name"];
    $_SESSION["last_name"] = $firstrow["last_name"];
    $_SESSION["email"] = $firstrow["email"];
    $_SESSION["user_id"] = $firstrow["user_id"];

    // Popup message set
    $_SESSION['login_success'] = "Login Successful!";

    header("Location: usermodule/index.php");
    exit(); 
}
    else{
        $_SESSION['login_error'] = "Invalid Email or Password";
    }
}
?>
 <?php
if(isset($_SESSION['login_error'])) {
?>
<script>
alert("<?php echo $_SESSION['login_error']; ?>");
</script>
<?php
unset($_SESSION['login_error']); 
}
?>
<body>
    <!--Header/ Navbar-->
    <?php require "header_user.php"; ?>
    <main>
        <!-- ERROR MESSAGE -->
    <?php if($error != "") { ?>
        <div class="error-popup"><?php echo $error; ?></div>
    <?php } ?>
        <section class="login-section">
            <div class="section-content">
            <div class="form-content">
                <h2 class="section-title">Log In As User</h2>
                <form action="loginasuser.php" method="post">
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
                    Don't have an account? <a href="signupasuser.php">Sign Up</a>
                </div>
            </div>
            </div>
            </div>
            
        </section>
        <!-- Footer section -->
        <?php require "footer.php"; ?>
    </main>
</body>
</html>


