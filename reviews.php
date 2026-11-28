<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews-XDrive</title>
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
    <?php require "header_user.php"; ?>
     <!--Header/ Navbar end-->
  
<main>
<section class="review-section ">
        <h2 class="section-title">Reviews</h2>
        <div class="section-content">
    <div class="slider-container swiper">
        <div class="slider-wrapper"> 
            <ul class="reviews-list swiper-wrapper">
                <li class="reviews swiper-slide">
                    <img src="../images/user-1.jpg" alt="User" class="user-image">
                    <h3 class="name"> Sarah Jhonson</h3>
                    <i class="feedback">Great experience, the ride was smooth, 
                        the car was clean, and the driver was incredibly polite. I’ll
                         definitely book again.</i>
                </li>
                <li class="reviews swiper-slide">
                    <img src="../images/user-2.jpg" alt="User" class="user-image">
                    <h3 class="name"> John Smith</h3>
                    <i class="feedback">Excellent service, the driver was professional and friendly. 
                        The booking process was easy, and the fare was reasonable. Highly recommend!</i>
                </li>
                <li class="reviews swiper-slide">
                    <img src="../images/user-3.jpg" alt="User" class="user-image">
                    <h3 class="name"> Emily Davis</h3>
                    <i class="feedback">The service was outstanding, the driver was punctual and courteous.
                         I had a wonderful experience and will definitely use this service again.</i>
                </li>
                <li class="reviews swiper-slide">
                    <img src="../images/user-4.jpg" alt="User" class="user-image">
                    <h3 class="name">Dr. Michael Brown</h3>
                    <i class="feedback">The service was outstanding, the driver was punctual and courteous.
                         I had a wonderful experience and will definitely use this service again.</i>
                </li>
                <li class="reviews swiper-slide">
                    <img src="../images/user-5.jpg" alt="User" class="user-image">
                    <h3 class="name">Jessica Lee</h3>
                    <i class="feedback">The service was outstanding, the driver was punctual and courteous.
                         I had a wonderful experience and will definitely use this service again.</i>
                </li>
            </ul>
            <div class="swiper-pagination"></div>
            <div class="swiper-slide-button  swiper-button-prev"></div>
            <div class="swiper-slide-button swiper-button-next"></div>
         </div> 
    </div>


        </div>
      </section>
       <!-- Footer section -->
     <section class="footer-section">
        <div class="section-content">
            <p class="copyright-text">© 2024 XDrive. All rights reserved.</p>
            <div class="social-link-list">
                        <a href="#" class="social-link"><i class="fa-brands
                            fa-facebook"></i></a>
                            <a href="#" class="social-link"><i class="fa-brands
                            fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fa-brands
                            fa-x-twitter"></i></a>
                      </div>
                      <p class="policy-test">
                        <a href="#" class="policy-link">Privacy Policy</a>
                        <span class="seperator"></span>
                        <a href="#" class="policy-link">Refund Policy</a>
                      </p>
        </div>
     </section>
      </main>
      <!-- Linking swiper script -->
    <script src="../js/swiper-bundle.min.js"></script>
    <!-- Linking custom script -->
    <script src="../js/script.js"></script>
      </body>
      </html>