<?php
require_once 'admin/layouts/config.php';

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $appointment_type = trim($_POST['appointment_type'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $phone) {
        // Insert into DB
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, appointment_type, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $name, $email, $phone, $appointment_type, $message);
        if ($stmt->execute()) {
            // Send email
            $to = 'info@drshivamkhare.in';
            $subject = 'New Contact/Appointment Request';
            $body = "Name: $name\nEmail: $email\nPhone: $phone\nAppointment Type: $appointment_type\nMessage: $message";
            $headers = "From: no-reply@shivam.swingtradersunilmaurya.com\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/plain; charset=UTF-8\r\n";
            @mail($to, $subject, $body, $headers);
            $success = 'Thank you! Your message has been sent.';
        } else {
            $error = 'There was an error saving your message. Please try again.';
        }
        $stmt->close();
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>


<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/labrix/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:08:05 GMT -->
<head>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="Awaiken">
	<!-- Page Title -->
    <title>Dr. Shivam Khare| Contact Us</title>
   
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

    <?php if ($success): ?>
        <script>alert(`<?php echo $success; ?>`)</script>
    <?php elseif ($error): ?>
        <script>alert(`<?php echo $error; ?> `)</script>
    <?php endif; ?>

  

    <?php include 'header.php'?>

    <!-- Page Header Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Contact us</h1>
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

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Us Box Start -->
                    <div class="contact-us-box">
                        <!-- Contact Us Content Start -->
                        <div class="contact-us-content">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h3 class="wow fadeInUp">Contact us</h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Have Questions? We're Ready to Help</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- Contact Info List Start -->
                            <div class="contact-info-list">
                                <!-- Contact Info Item Start -->
                                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="icon-box">
                                        <img src="images/icon-phone.svg" alt="">
                                    </div>
                                    <div class="contact-item-content">
                                        <p>Contact</p>
                                        <h3><a href="tel:+918860640641">+91 886-064-0641</a></h3>
                                        <h3><a href="tel:+918368428635">+91 836-842-8635</a></h3>
                                    </div>
                                </div>
                                <!-- Contact Info Item End -->

                                <!-- Contact Info Item Start -->
                                <a href="mailto:drshivam909@gmail.com">
                                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                    <div class="icon-box">
                                        <img src="images/icon-mail.svg" alt="">
                                    </div>
                                    <div class="contact-item-content">
                                        <p style='color:#45566A'>Email</p>
                                        <h3><a href="mailto:info@domain.com">info@domain.com</a></h3>
                                    </div>
                                </div>
                                </a>
                                <!-- Contact Info Item End -->

                                <!-- Contact Info Item Start -->
                                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.8s">
                                    <div class="icon-box">
                                        <img src="images/icon-location.svg" alt="">
                                    </div>
                                    <div class="contact-item-content">
                                        <p>Delhi Digestive Centre</p>
                                        <a href="https://share.google/TEJ913qchoWm5I9TM">
                                        <h3>GROUND FLOOR, 42, Pusa Rd, opposite Metro Pillar Number 124, Block 8A, WEA, Karol Bagh, New Delhi, 110005</h3>
                                        </a>
                                    </div>
                                </div>
                                <!-- Contact Info Item End -->

                                 <!-- Contact Info Item Start -->
                                 <div class="contact-info-item wow fadeInUp" data-wow-delay="0.8s">
                                    <div class="icon-box">
                                        <img src="images/icon-location.svg" alt="">
                                    </div>
                                    <div class="contact-item-content">
                                        <p>Sir Ganga Ram Hospital</p>
                                        <a href="https://share.google/rO3YVMCzQtYmkMOBl">
                                            <h3>Sir Ganga Ram Hospital Marg, Old Rajinder Nagar, New Delhi, Delhi 110060</h3>
                                        </a>
                                    </div>
                                </div>
                                <!-- Contact Info Item End -->
                            </div>
                            <!-- Contact Info List End -->
                        </div>
                        <!-- Contact Us Content End -->

                        <!-- Contact Us Image Start -->
                        <div class="contact-us-image">
                            <div class="contact-us-img">
                                <figure class="image-anime">
                                    <img src="images/contact-us-image.jpg" alt="">
                                </figure>
                            </div>
                            <!-- Working Hours Box Start -->
                            <div class="working-hours-box">
                                <!-- Working Hours Header Start -->
                                <div class="working-hours-header">
                                    <h3>Working Hours:</h3>
                                </div>
                                <!-- Working Hours Header End -->

                                <!-- Working Hours Body Start -->
                                <div class="Consultation Hours">
                                    <ul>
                                        <li>Mon - Fri: <span>09:00AM - 06:00PM</span></li>
                                        <li>Saturday: <span>09:00AM - 02:00PM</span></li>
                                        <li>Sunday: <span>Emergency Only </span></li>
                                    </ul>
                                </div>
                                <!-- Working Hours Body End -->
                            </div>
                            <!-- Working Hours Box End -->
                        </div>
                        <!-- Contact Us Image End -->                        
                    </div>
                    <!-- Contact Us Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->

    <!-- Contact Form Map Section Start -->
    <div class="contact-form-map">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Form Box start -->
                    <div class="contact-form-box">
                        <!-- Contact Form Box End -->
                        <div class="contact-us-form">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Get in touch with us</h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">We're here to answer your questions & explore new possibilities together.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- Contact Form Start -->
                            <div class="contact-form wow fadeInUp" data-wow-delay="0.4s">
                                <form  action="./contact.php" method="POST" data-toggle="validator">
                                    <div class="row">                                
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="name" class="form-control" id="fname" placeholder="Full Name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-6 mb-4">
                                            <select name="appointment_type" class="form-control" id="lname" required>
                                                <option value="" disabled selected>Appointment Type </option>
                                                <option value="General Consultation">General Consultation</option>
                                                <option value="Endoscopy">Endoscopy</option>
                                                <option value="Colonoscopy">Colonoscopy</option>
                                                <option value="Follow-up">Follow-up</option>
                                                <option value="Emergency">Emergency</option>
                                                <option value="Other Reason">Other Reason</option>
                                            </select>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="email" name ="email" class="form-control" id="email" placeholder="Email" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-12 mb-5">
                                            <textarea name="message" class="form-control" id="message" rows="4" placeholder="Message..."></textarea>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="col-md-12">
                                            <button type="submit" name="submit" class="btn-default btn-highlighted"><span> <i class="fas fa-paper-plane"></i>Book Appointment </span></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Contact Form End -->
                        </div>

                        <!-- Google Map Start -->
                        <div class="google-map">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.7400823043104!2d77.1897968!3d28.637551100000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d02a1490a0cf1%3A0x40e2f9526695fe8a!2sSir%20Ganga%20Ram%20Hospital%20Rd%2C%20Old%20Rajinder%20Nagar%2C%20Delhi%2C%20110060!5e0!3m2!1sen!2sin!4v1757262747932!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <!-- Google Map End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact Form Map Section End -->

    <?php include 'footer.php'?>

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

<!-- Mirrored from html.awaikenthemes.com/labrix/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Sep 2025 12:08:06 GMT -->
</html>