<?php require_once 'admin/layouts/config.php'; ?>
<?php
$data = [
    'achievement' => [],
    'reward'      => [],
    'testimonial' => [],
    'news'        => []
];

$sql = "
(
  SELECT 'achievement' AS type, image, order_position, created_at
  FROM achievements
  ORDER BY order_position ASC, created_at DESC
  LIMIT 6
)
UNION ALL
(
  SELECT 'reward' AS type, image, order_position, created_at
  FROM rewards
  ORDER BY order_position ASC, created_at DESC
  LIMIT 6
)
UNION ALL
(
  SELECT 'testimonial' AS type, image, order_position, created_at
  FROM testimonials
  ORDER BY order_position ASC, created_at DESC
  LIMIT 6
)
UNION ALL
(
  SELECT 'news' AS type, image, order_position, created_at
  FROM news
  ORDER BY order_position ASC, created_at DESC
  LIMIT 6
)";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[$row['type']][] = $row['image'];
    }
}

$achievements = $data['achievement'];
$rewards      = $data['reward'];
$testimonials = $data['testimonial'];
$news         = $data['news'];



$videos = [
    "https://www.youtube.com/embed/KzylVYXlA1E",
    "https://www.youtube.com/embed/19eWwM-7QDY",
    "https://www.youtube.com/embed/vSDYTR4ROkI",
    "https://www.youtube.com/embed/K5qdDZzgjlI",
    "https://www.youtube.com/embed/vqSugvVs9dE",
    "https://www.youtube.com/embed/T51ndKh8-Jk",
    "https://www.youtube.com/embed/G8FHCrkFeZU",
    "https://www.youtube.com/embed/51htuNT-tl8",
    "https://www.youtube.com/embed/rRb8CxmlCR0"
];
?>

<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/labrix/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:07:53 GMT -->
<head>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="Awaiken">
	<!-- Page Title -->
    <title>Dr. Shivam Khare| Home</title>

	<!-- Favicon Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
	<!-- Google Fonts Css-->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;family=Sora:wght@100..800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

	<!-- Bootstrap Css -->
	<link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
	<!-- SlickNav Css -->
	<link href="css/slicknav.min.css" rel="stylesheet">
	<!-- Swiper Css -->
	<link rel="stylesheet" href="css/swiper-bundle.min.css">
	<!-- Font Awesome Icon Css-->
	<link href="css/all.min.css" rel="stylesheet" media="screen">
	<!-- Animated Css -->
	<link href="css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
	<link rel="stylesheet" href="css/magnific-popup.css">
	<!-- Mouse Cursor Css File -->
	<link rel="stylesheet" href="css/mousecursor.css">
	<!-- Main Custom Css -->
	<link href="css/custom.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>
<body>

   

    <?php include 'header.php' ?>

    <!-- Hero Section Start -->
    <div class="hero hero-parent dark-section ">
        <div class=" container">
        <div class="row align-items-center">
            
                <div class="col-lg-10 col-xl-8">
                    <!-- Hero Content Start -->
                    <div class="hero-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Caring for Your Digestive Health</h3>
                            <h1 class="text-anime-style-3" data-cursor="-opaque">
                                Expert Gastroenterology & Liver Care You Can Trust
                            </h1>
                            <div class="wow fadeInUp" data-wow-delay="0.2s">
                              
                            </div>
                        </div>
                        <!-- Section Title End -->
                        
                        <!-- Hero Button Start -->
                        <div class="hero-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="https://wa.me/8860640641" class="btn-default btn-highlighted">Book Appointment</a>
                            <a href="services.php" class="btn-default btn-border">Explore Treatments</a>
                        </div>
                        <!-- Hero Button End -->

                        <!-- Hero Body Start -->
                        <div class="hero-body wow fadeInUp" data-wow-delay="0.6s">
                            <!-- Hero Experience Box Start -->
                            <div class="hero-experience-box">
                                <h2><span class="counter">10</span>+</h2>
                                <p>Years of Experience</p>
                            </div>
                            <!-- Hero Experience Box End -->

                            <!-- Satisfy Client Box Start -->
                            <div class="satisfy-client-box">
                                <!-- Satisfy Client Images Start -->
                                <div class="satisfy-client-images">
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="images/clients/1.png" alt="Patient Testimonial">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="images/clients/2.png" alt="Patient Testimonial">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="images/clients/3.png" alt="Patient Testimonial">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="images/clients/4.png" alt="Patient Testimonial">
                                        </figure>
                                    </div>
                                </div>
                                <!-- Satisfy Client Images End -->
                                
                                <!-- Satisfy Client Content Start -->
                                <div class="satisfy-client-content">
                                    <p>Trusted By</p>
                                    <h3>5000+ Satisfied Patients</h3>
                                </div>
                                <!-- Satisfy Client Content End -->
                            </div>
                            
                            <!-- Satisfy Client Box End -->
                        </div>
                        <!-- Hero Body End -->
                    </div>
                    <!-- Hero Content End -->
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section End -->

    <!-- Scrolling Ticker Section Start -->
    <?php include 'component/affiliation-bar.php'?>
    <!-- Scrolling Ticker Section End -->


    <!-- About Us Section Start -->
   <?php include 'component/about-us.php'?>
    <!-- About Us Section End -->

    <!-- Our Services Section Start -->
   <?php include 'component/services.php'?>

    <!-- Our Services Section End -->

    <!-- Why Choose Us Section Start -->
    <?php include 'component/why-us.php'?>

    <!-- Why Choose Us Section End -->

    <!-- What We Do Section Start -->
    <?php include 'component/achievements.php'?>

    <!-- What We Do Section End -->

    <!-- Case Study Section Start -->
    <?php include 'component/rewards.php'?>

    <!-- Our FAQs Section Start -->
    <?php include 'component/faq.php'?>
    <!-- Our FAQs Section End -->
     
    <!-- Our Blog Section Start -->
    <?php include 'component/news.php'?>
    <!-- Our Blog Section End -->

    <!-- Our Testimonial Section Start -->
    <?php include 'component/testimonial.php'?>
    <!-- Our Testimonial Section End -->

    <!-- social media post starts -->
    <?php include 'component/social.php'?>
    <!-- social media post ends -->
    

   <?php include 'footer.php' ?>

    <!-- Jquery Library File -->
    <script src="js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <!-- Magnific js file -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="js/SmoothScroll.js"></script>
    <!-- Parallax js -->
    <script src="js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="js/gsap.min.js"></script>
    <script src="js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="js/SplitText.js"></script>
    <script src="js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="js/function.js"></script>
	<script src="../../demo.awaikenthemes.com/assets/js/theme-panel.js"></script>
    <script src="js/script.js"></script>
</body>

<!-- Mirrored from html.awaikenthemes.com/labrix/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:07:56 GMT -->
</html>