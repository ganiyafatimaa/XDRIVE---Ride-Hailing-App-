<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    session_start();
    require "../../db.php" ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver site-XDrive</title>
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
     <?php
if(isset($_SESSION['message_sent'])) {
?>
<script>
alert("<?php echo $_SESSION['message_sent']; ?>");
</script>
<?php
unset($_SESSION['message_sent']); 
}
?>
    <!--Header/ Navbar Start-->
    <?php require "header_driver.php" ?>
    <!--Header/ Navbar end-->
    <main>
        <!-- Hero section -->
          <section class="hero-section">
            <div class="section-content">
                <div class="hero-details">
                    <h2 class="hero-title"> Perfect Ride with XDrive</h2>
                    <h4 class="hero-subtitle">Find Rides Near You </h4>
                <p class="description">Accept ride requests and start your journey today with a reliable
                 platform that connects you with passengers instantly and helps you earn more on every
                  trip. </p>
                <div class="buttons">
                    <a href="riderequest.php" class="button book-taxi">Go Online</a>
                    <a href="contact_driver.php" class=" button contact-us">Contact us</a>
                </div>
                </div>
                <div class="hero-image-wrapper">
                    <img src="../images/hero-1.png" alt="Hero Image" class="hero-image">

                </div>
            </div>
            </section>
    <!--About section -->
    <section class="about-section">
        <div class="section-content">
            <div class="about-image-wrapper">
                <img src="../images/image-1.jpg" alt="About" class="about-image">
            </div>
            <div class="about-details">
                <h2 class="section-title">About Us</h2>
                <p class="text">XDrive stands out as one of the most trusted taxi services in the city,
                     delivering safe, punctual, and budget-friendly rides for every kind of journey. Whether
                      you’re heading to work, the airport, or a night out, our experienced 
                    drivers and well-maintained vehicles ensure a comfortable travel experience every time.</p>
                      <div class="social-link-list">
                        <a href="#" class="social-link"><i class="fa-brands
                            fa-facebook"></i></a>
                            <a href="#" class="social-link"><i class="fa-brands
                            fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fa-brands
                            fa-x-twitter"></i></a>
                      </div>
            </div>
        </div>
        

    </section>
    <!-- Vehicle section -->
     <section class="vehicle-section">
        <h2 class="section-title">Vehicle Category</h2>
        <div class="section-content">
            <ul class="vehicle-list">
                
                <li class="vehicle-item">
                    <img src="../images/sedan-vehicle.png" alt="Sedan" class="vehicle-img">
                    <h3 class="name">Sedan </h3>
                    <p class="text">Comfortable 4-seater sedan, spacious and comfortable taxi
                         ideal for small families or business travel, with smooth
                          rides and enough trunk space for luggage.</p>
                </li>
                <li class="vehicle-item">
                    <img src="../images/mini-vehicle.png" alt="Mini" class="vehicle-img">
                    <h3 class="name">Mini </h3>
                    <p class="text">Compact and efficient mini taxi, perfect for short trips
                         and city navigation, with easy parking and quick pick-up.</p>
                </li>
                <li class="vehicle-item">
                    <img src="../images/suv-vehicle.png" alt="SUV" class="vehicle-img">
                    <h3 class="name">SUV </h3>
                    <p class="text">Spacious and versatile SUV, perfect for larger groups 
                        or families, offering comfort and safety for long-distance travel
                         with ample seating and storage space.</p>

                </li>
                <li class="vehicle-item">
                    <img src="../images/luxury-vehicle.png" alt="Luxury" class="vehicle-img">
                    <h3 class="name">Luxury </h3>
                    <p class="text">Premium luxury sedan, offering top-tier comfort
                         and style for special occasions or executive travel, with plush
                          interiors and advanced amenities.</p>
                </li>
                <li class="vehicle-item">
                    <img src="../images/scooter-vehicle.png" alt="Scooter" class="vehicle-img">
                    <h3 class="name">Scooter </h3>
                    <p class="text">Efficient and eco-friendly scooter, perfect for short 
                        city trips and easy parking, with quick pick-up and smooth rides.</p>
                </li>
                 <li class="vehicle-item">
                    <img src="../images/parcel.png" alt="Parcel" class="vehicle-img">
                    <h3 class="name">Parcel </h3>
                    <p class="text">Specialized vehicle for parcel delivery, designed for efficient
                         transportation of packages and goods, with secure storage and easy loading.</p>
                </li>
                 
               
            </ul>
        </div>
     </section>
     <!-- Reviews section -->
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
    <!-- Contact section start -->
     <?php
     require "contact_driver.php";
     ?>
     <!-- Contact section end -->
       
    </main>
    <!-- Linking swiper script -->
    <script src="../js/swiper-bundle.min.js"></script>
    <!-- Linking custom script -->
      <script src="../js/script.js"></script> 
</body>
</html>