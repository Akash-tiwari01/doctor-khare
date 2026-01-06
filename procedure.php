<?php 
        include 'procedure-pages.php';

        $page = isset($_GET['page']) ? $_GET['page'] : '404';

        if(array_key_exists($page, $pages)) {
            $page = $pages[$page];
        } else {
            header('Location:404.php');
        }
     ?>


    


<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/labrix/service-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:07:58 GMT -->
<head>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="Awaiken">
	<!-- Page Title -->
    <title>Dr.Khare | <?php echo $page['header']?></title>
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

    

    <!-- Header Start -->
	<?php include 'header.php'?>
	<!-- Header End -->

    <!-- Page Header Start -->
    <div class="page-header parallaxie" style="background-image:url('<?php echo $page['banner-image'];?>');">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque"><?php echo $page['header']?></h1>                        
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

    <!-- Page Service Single Start -->
    <div class="page-service-single">
        <div class="container">
            <div class="row">
                

                <div class="col-lg-8">
                    <!-- Service Single Content Start -->
                    <div class="service-single-content">
                        <!-- Page Single image Start -->
                       <?php if(array_key_exists('video',$page) && $page['video']!==""):?>
                        <div class="page-single-image">
                            <figure class="video-wrapper">
                                <iframe width="860" height="515" 
                                        src="<?php echo $page['video'];?>"
                                        title="YouTube video player" 
                                        frameborder="0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                        allowfullscreen>
                                </iframe>
                            </figure>
                        </div>
                        <?php elseif(array_key_exists('img',$page) && $page['img']!==""): ?>
                            <div class="page-single-image">
                                <figure class="image-anime reveal">
                                    <img src="images/procedure/<?php echo $page['img'];?>" alt="image">
                                </figure>
                            </div>
                        <?php endif;?>
                        <!-- Page Single image End -->
                        
                        <!-- Service Entry Start -->
                        <?php foreach ($page['content'] as $section): ?>
                            <div class="service-entry">
                                <?php if(array_key_exists('heading',$section)):?>
                                    <h2 class="text-anime-style-3"><?php echo $section['heading'];?></h2>
                                <?php endif;?>

                                <?php if(array_key_exists('para',$section)): foreach ($section['para'] as $para):?>
                                <p class="wow fadeInUp"><?php echo $para;?></p>
                                <?php endforeach; endif;?>
                                <?php if(array_key_exists('list',$section)):?>
                                    <?php foreach($section['list'] as $list):?>
                                    
                                        <?php if($list['hasList']==="points") :?>   
                                        
                                        <!-- Service Result Box Start -->
                                        <div class="service-result-box">
                                            <?php if(array_key_exists('list_heading',$list)):?>
                                                <h3 class="text-anime-style-3"><?php echo $list['list_heading'];?></h3>
                                            <?php endif;?>

                                            <ul class="wow fadeInUp" data-wow-delay="0.2s">
                                                <?php foreach($list['list_item'] as $li):?>
                                                    <li><?php echo $li ?></li>    
                                                <?php endforeach?>
                                            </ul>
                                        </div>
                                        <!-- Service Result Box End -->
                                        <?php elseif($list['hasList']==="subHeading"): ?>
                                        <!-- Service Partnership Box Start -->
                                        <div class="service-partnership-box">
                                        <?php if(array_key_exists('list_heading',$list)):?>
                                                <h3 class="text-anime-style-3"><?php echo $list['list_heading'];?></h3>
                                            <?php endif;?>

                                            <!-- Service Partnership Content Start -->
                                            <div class="service-partnership-content">
                                                <!-- Our Experiment Item Start -->
                                                <?php foreach($list['list_item'] as $li):?>
                                                    <div class="our-experiment-item wow fadeInUp" data-wow-delay="0.2s">
                                                    <h3><?php echo $li['item_heading']  ?></h3>
                                                    <p><?php echo $li['item_para']  ?></p>
                                                    </div>
                                                <?php endforeach ?>
                                                <!-- Our Experiment Item End -->
                                            
                                            </div>
                                            <!-- Service Partnership Content End -->
                                            
                                        </div>
                                        <?php endif ?>
                                    <?php endforeach; ?>
                                <?php endif;?>
                                <!-- Service Partnership Box End -->
                            </div>

                        <?php endforeach;?>
                        <!-- Service Entry End -->
                        
                        <!-- Page Single FAQs Start -->
                        <!-- <div class="page-single-faqs">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Frequently asked question</h2>
                            </div>

                            <div class="faq-accordion" id="faqaccordion">
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading1">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                            Q1. What types of research services do you offer?
                                        </button>
                                    </h2>
                                    <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#faqaccordion">
                                        <div class="accordion-body">
                                            <p>We specialize in laboratory testing, analytical research, scientific custom experiments and data interpretation.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="accordion-header" id="heading2">
                                        <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                            Q2. Can I request a custom research project?
                                        </button>
                                    </h2>
                                    <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="heading2" data-bs-parent="#faqaccordion">
                                        <div class="accordion-body">
                                            <p>We specialize in laboratory testing, analytical research, scientific custom experiments and data interpretation.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                    <h2 class="accordion-header" id="heading3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                            Q3. How long does a typical research project take?
                                        </button>
                                    </h2>
                                    <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqaccordion">
                                        <div class="accordion-body">
                                            <p>We specialize in laboratory testing, analytical research, scientific custom experiments and data interpretation.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                    <h2 class="accordion-header" id="heading4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                            Q4. Are your labs certified or accredited?
                                        </button>
                                    </h2>
                                    <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqaccordion">
                                        <div class="accordion-body">
                                            <p>We specialize in laboratory testing, analytical research, scientific custom experiments and data interpretation.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                                    <h2 class="accordion-header" id="heading5">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                            Q5. How do I submit a sample or start a project?
                                        </button>
                                    </h2>
                                    <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#faqaccordion">
                                        <div class="accordion-body">
                                            <p>We specialize in laboratory testing, analytical research, scientific custom experiments and data interpretation.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    <!-- Service Single Content End -->
                </div>

                <div class="col-lg-4 flex-column-reverse">
                    <!-- Page Single Sidebar Start -->
                    <?php include 'component/sidebar-2.php'?>
                    <!-- Page Single Sidebar End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Service Single End -->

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

<!-- Mirrored from html.awaikenthemes.com/labrix/service-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:07:59 GMT -->
</html>