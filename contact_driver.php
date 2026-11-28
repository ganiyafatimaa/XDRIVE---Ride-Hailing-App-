 <!DOCTYPE html>
<html lang="en">
     <?php require "../../db.php" ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XDrive-Contact</title>
     <!--Linking Font awesome for icons--> 
     <link rel="stylesheet" href="../css/all.min.css">
    <!-- Linking Swiper CSS -->
    <link rel="stylesheet" href="../css/swiper-bundle.min.css"/>
    <!-- Linking custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <!-- Linking favicon icon -->
     <link href="../images/favicon.png" rel="icon">
      
 </head>
<body> 
    <!--Header/ Navbar start-->
    <?php require "header_driver.php"; ?>
     <!--Header/ Navbar end-->

    
    <main> 
        <!-- Contact section -->
     <section class="contact-section">
        <h2 class="section-title">Contact Us</h2>
        <div class="section-content">
            <ul class="contact-info-list">
                <li class="contact-info">
                    <i class="fa-solid fa-location-crosshairs"></i>
                    <p>782 Tariq Road, Karachi, Pakistan</p>
                </li>
                <li class="contact-info">
                    <i class="fa-regular fa-envelope"></i>
                    <p>info@xdrive.com</p>
                </li>
                <li class="contact-info">
                    <i class="fa-solid fa-phone"></i>
                    <p>+92-312-1234567</p>
                </li>
                <li class="contact-info">
                    <i class="fa-regular fa-clock"></i>
                    <p>Mon-Fri: 9:00 AM - 6:00 PM</p>
                </li>
                <li class="contact-info">
                    <i class="fa-regular fa-clock"></i>
                    <p><b>Sunday:</b> Closed</p>
                </li>
                <li class="contact-info">
                    <i class="fa-solid fa-globe"></i>
                    <p>www.xdrive.com</p>
                </li>
            </ul>
        <?php

            
            						
  $contact_id  ="";
  $name ="" ;
    $email = "";
 $message = "";
 
  


if(isset($_GET["p"]) && $_GET["p"] =='edit' && isset($_GET["id"]) && $_GET["id"] !='' ){
  
    $query = "select * from contact_driver where  contact_id = " . $_GET["id"];
    $result = $conn->query($query);

    $firstrow = $result->fetch_assoc();

    if(isset($firstrow["name"]) && $firstrow["name"]!=""){

        $contact_id  = $firstrow["contact_id"];

        $name = $firstrow["name"];
        $email = $firstrow["email"];
        $message = $firstrow["message"];
             

	}}
            ?>

           <form action="contactquery_driver.php" method="POST" class="contact-form">
<input type="hidden" name="contact_id" value="<?php echo $contact_id; ?>">

                <input type="text" placeholder="Name" class="form-input" required
                 name="name" value="<?php echo $name?>">
                <input type="email" placeholder="Email" class="form-input" required 
                name="email" value="<?php echo $email?>">
                <textarea placeholder="Your Message"  class="form-input" required
            name="message"><?php echo $message?></textarea>
                <button class=" submit-button">Submit</button>
            </form>
        </div>
     </section>
      <!-- Footer section start -->
        <?php require "../usermodule/footer.php" ?>
             <!-- Footer section end -->
    
    </main>
     <!-- Linking swiper script -->
    <script src="../js/swiper-bundle.min.js"></script>
    <!-- Linking custom script -->
      <script src="../js/script.js"></script> 
</body>
</html> 
