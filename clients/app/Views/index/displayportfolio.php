<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">


    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Siddhatva India Pvt. Ltd.</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="<?php echo ASSETSPATH; ?>img/favicon1.ico" rel="icon">
    <link href="<?php echo ASSETSPATH; ?>img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?php echo ASSETSPATH; ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>vendor/aos/aos.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Variables CSS Files. Uncomment your preferred color scheme -->
    <link href="<?php echo ASSETSPATH; ?>css/variables.css" rel="stylesheet">
    <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-blue.css" rel="stylesheet"> -->
    <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-green.css" rel="stylesheet"> -->
    <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-orange.css" rel="stylesheet"> -->
    <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-purple.css" rel="stylesheet"> -->
    <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-red.css" rel="stylesheet"> -->
    <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-pink.css" rel="stylesheet"> -->

    <!-- Template Main CSS File -->
    <link href="<?php echo ASSETSPATH; ?>css/main.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: HeroBiz - v2.1.0
  * Template URL: https://bootstrapmade.com/herobiz-bootstrap-business-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top" data-scrollto-offset="0">
        <div class="container-fluid d-flex align-items-center justify-content-between">

            <a href="index.php" class="logo d-flex align-items-center scrollto me-auto me-lg-0">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <img src="<?php echo ASSETSPATH; ?>img/logo.png" alt="">
                <!-- <img src="D:\SiddhatvaWebsite\templates_2\HeroBiz\HeroBiz\assets\img"> -->

</body>

</a>

<nav id="navbar" class="navbar">
    <ul>

        <li><a class="nav-link scrollto" href="<?= INDEX_PATH ?>">Home</a></li>

        <li><a class="nav-link scrollto" href="<?= INDEX_PATH ?>#about">About</a></li>
        <li><a class="nav-link scrollto" href="<?= INDEX_PATH ?>#services">Services</a></li>
        <li><a class="nav-link scrollto" href="<?= INDEX_PATH ?>#portfolio">Portfolio</a></li>
        <li><a class="nav-link scrollto" href="<?= INDEX_PATH ?>#team">Team</a></li>



        <li><a class="nav-link scrollto" href="<?= INDEX_PATH ?>#contact">Contact</a></li>
    </ul>
    <i class="bi bi-list mobile-nav-toggle d-none"></i>
</nav><!-- .navbar -->

<a class="btn-getstarted scrollto" href="<?= INDEX_PATH ?>#about">Get Started</a>

</div>
</header><!-- End Header -->


<section id="about" class="about">
    <div class="container" data-aos="fade-up">

        <div class="section-header">
            <h2>Portfolio</h2>
            <p></p>
        </div>

        <div class="row g-4 g-lg-5" data-aos="fade-up" data-aos-delay="200">

            <div class="col-lg-5">
                <?php if($portfolio[0]['file_type'] == 1){ ?>
                <img src="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio[0]['file_url'] ?>" class="img-fluid" alt="">
                <?php } else { ?>
                <iframe style="width: 100%; height: 650px;" src="<?= $portfolio[0]['file_url'] ?>?modestbranding=1&autoplay=0&mute=1&controls=0&first_param=1&second_param=0&third_param=3"></iframe>
                <?php }?>
            </div>

            <div class="col-lg-7">
                <h3 class="pt-0 pt-lg-5"><?= $portfolio[0]['file_title'] ?></h3>

                <!-- Tabs -->
                <hr>

                <!-- Tab Content -->
                <div class="tab-content">

                    <div>




                        <div class="d-flex align-items-center mt-4">

                            <p><?= $portfolio[0]['file_description'] ?></p>
                        </div>

                        </p>
                        <!-- <div class="d-flex align-items-center mt-4">
                <i class="bi bi-check2"></i>
                <h4>Web Development</h4>
              </div>


              <div class="d-flex align-items-center mt-4">
                <i class="bi bi-check2"></i>
                <h4>Quality Analyst</h4>
              </div> -->


                    </div>

                </div>

            </div>

        </div>
</section>

<!-- ======= Footer ======= -->
<footer id="footer" class="footer">

    <div class="footer-content">
        <div class="container mt-5 mb-4 text-center text-md-left">
            <div class="row mt-3">

                <div class="col-md-3 col-lg-4 col-xl-3 mb-4 ">
                    <div class="footer-info">
                        <h3>Siddhatva</h3>
                        <p>
                            Office No. 506, Nyati Eureka, <br>
                            near Columbia Asia Hospital,<br> Thite Nagar, Kharadi, Pune,<br> Maharashtra 411014.<br><br>
                            <strong>Phone:</strong>+ 91 9607409966

                            <br>
                            <strong>Email:</strong> info@pi-sy.com<br>
                        </p>
                    </div>
                </div>

                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4 footer-links">
                    <h3>Useful Links</h3>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Home</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">About us</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Services</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Terms of service</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Privacy policy</a></li>
                    </ul>
                </div>

                <div class="col-md-4 col-lg-3 col-xl-3 footer-links">
                    <h3>Our Products</h3>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">ERP Software



                            </a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Custom Website</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Android Application</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Python Project</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Internships</a></li>
                    </ul>
                </div>

                <!-- <div class="col-lg-4 col-md-6 footer-newsletter">
            <h4>Our Newsletter</h4>
            <p>Tamen quem nulla quae legam multos aute sint culpa legam noster magna</p>
            <form action="" method="post">
              <input type="email" name="email"><input type="submit" value="Subscribe">
            </form>

          </div> -->

            </div>
        </div>
    </div>

    <div class="footer-legal text-center">
        <div class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">

            <div class="d-flex flex-column align-items-center align-items-lg-start">
                <div class="copyright">
                    &copy; Copyright <strong><span>Siddhatva India Pvt. Ltd.</span></strong>. All Rights Reserved
                </div>
                <div class="credits">
                    <!-- All the links in the footer should remain intact. -->
                    <!-- You can delete the links only if you purchased the pro version. -->
                    <!-- Licensing information: https://bootstrapmade.com/license/ -->
                    <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/herobiz-bootstrap-business-template/ -->
                    <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> -->
                </div>
            </div>

            <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
                <a href="https://twitter.com/Siddhatvaindia" target="_blank" class="twitter"><i class="bi bi-twitter"></i></a>
                <a href="https://business.facebook.com/SiddhatvaIndia/" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/Siddhatva_india/" target="_blank" class="instagram"><i class="bi bi-instagram"></i></a>
                <!-- <a href="#" class="google-plus"><i class="bi bi-skype"></i></a> -->
                <a href="https://www.linkedin.com/company/prank-i-systems/mycompany/" class="linkedin"><i class="bi bi-linkedin"></i></a>
            </div>

        </div>
    </div>

</footer><!-- End Footer -->

<a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="<?php echo ASSETSPATH; ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo ASSETSPATH; ?>vendor/aos/aos.js"></script>
<script src="<?php echo ASSETSPATH; ?>vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?php echo ASSETSPATH; ?>vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="<?php echo ASSETSPATH; ?>vendor/swiper/swiper-bundle.min.js"></script>
<script src="<?php echo ASSETSPATH; ?>vendor/php-email-form/validate.js"></script>

<!-- Template Main JS File -->
<script src="<?php echo ASSETSPATH; ?>js/main.js"></script>
<script src="https://maps.googleapis.com/maps/api/js"></script>

<!-- <script>
  function myMap() {

    var mapOptions = {
      center: new google.maps.LatLng(18.5204, 73.8567),
      zoom: 7
    }
   
    var map = new google.maps.Map(document.getElementById("mapid"), mapOptions);
    
    for (i = 0; i < coordinates.length; i++) {
      var marker = new google.maps.Marker({
        position: new google.maps.LatLng(18.5204, 73.8567),
        map: map,
      });
    }
  }
</script> -->
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY&callback=myMap"></script>



<script>
    var map;

    function initMap() {
        map = new google.maps.Map(document.getElementById('mapid'), {
            center: {
                lat: 18.5538,
                lng: 73.9477
            },
            zoom: 8
        });
        var marker = new google.maps.Marker({
            position: new google.maps.LatLng(18.5538, 73.9477),
            map: map,
        });
    }
</script>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?sensor=false&callback=initMap"></script>


</body>

</html>