<?php include('header.php'); ?>
<?php require_once 'admin/layouts/config.php'; ?>
<?php

// Fetch latest 6 rewards ordered by order_position
// Fetch latest 6 achievements ordered by order_position
$achievements = [];
$result = $conn->query("SELECT image FROM achievements ORDER BY order_position ASC, created_at DESC ");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $achievements[] = $row['image'];
    }
}

$limit = 6; // 6 images per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$total_images = count($achievements);
$total_pages = ceil($total_images / $limit);

// Slice the array for the current page
$current_images = array_slice($achievements, $offset, $limit);
?>

<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/labrix/image-gallery.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:08:03 GMT -->
<head>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="Awaiken">
	<!-- Page Title -->
    <title>Labrix - Laboratory & Science Research HTML Template</title>
	<!-- Favicon Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
	<!-- Google Fonts Css-->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;family=Sora:wght@100..800&amp;display=swap" rel="stylesheet">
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
</head>
<body>


    <?php include 'header.php'?>
    <!-- Page Header Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Our Achievements</h1>
                        <nav class="wow fadeInUp">
                            <h4 style="color:white">A moment of pride and honor</h4>
                        </nav>                     
                        
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Scrolling Ticker Section Start -->
    <?php include 'component/affiliation-bar.php'?>
    <!-- Scrolling Ticker Section End -->

    <!-- Photo Gallery Section Start -->
    <!-- <div class="page-gallery">
        <div class="container">
            <div class="row gallery-items page-gallery-box">
                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp">
                        <a href="images/gallery-1.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-1.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="0.2s">
                        <a href="images/gallery-2.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-2.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="0.4s">
                        <a href="images/gallery-3.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-3.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="0.6s">
                        <a href="images/gallery-4.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-4.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="0.8s">
                        <a href="images/gallery-5.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-5.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1s">
                        <a href="images/gallery-6.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-6.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.2s">
                        <a href="images/gallery-7.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-7.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.4s">
                        <a href="images/gallery-8.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-8.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s">
                        <a href="images/gallery-9.jpg" data-cursor-text="View">
                            <figure class="image-anime">
                                <img src="images/gallery-9.jpg" alt="">
                            </figure>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <div class="page-gallery">
        <div class="container">
            <!-- gallery section start -->
            <div class="row gallery-items page-gallery-box">
                <?php
                $delay = 0;
                foreach ($current_images as $img) {
                    $delay += 0.2;
                ?>
                    <div class="col-lg-4 col-md-6 ">
                    <!-- Image Gallery start -->
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="<?php echo $delay; ?>s">
                        <a href="assets/achievement/<?php echo $img; ?>" data-cursor-text="View">
                        <figure class="image-anime">
                            <img src="assets/achievement/<?php echo $img; ?>" alt="">
                        </figure>
                        </a>
                    </div>
                    <!-- Image Gallery end -->
                    </div>
                <?php } ?>
                </div>
                <!-- gallery section end -->

                <!-- Pagination -->
                <div class="pagination text-center mt-4">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page-1; ?>">&laquo; Prev</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page+1; ?>">Next &raquo;</a>
                <?php endif; ?>
                </div>
            </div>
        </div>
    <!-- Photo Gallery Section End -->    

    <!-- Footer Start -->
    <?php include 'footer.php'?>
    <!-- Footer End -->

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
</body>

<!-- Mirrored from html.awaikenthemes.com/labrix/image-gallery.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:08:05 GMT -->
</html>