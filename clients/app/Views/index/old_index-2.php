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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">

  <!-- Variables CSS Files. Uncomment your preferred color scheme -->
  <link href="<?php echo ASSETSPATH; ?>css/variables.css" rel="stylesheet">
  <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-blue.css" rel="stylesheet"> -->
  <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-green.css" rel="stylesheet"> -->
  <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-orange.css" rel="stylesheet"> -->
  <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-purple.css" rel="stylesheet"> -->
  <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-red.css" rel="sty
  
  
  
  lesheet"> -->
  <!-- <link href="<?php echo ASSETSPATH; ?>css/variables-pink.css" rel="stylesheet"> -->

  <!-- Template Main CSS File -->
  <link href="<?php echo ASSETSPATH; ?>css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: HeroBiz - v2.1.0
  * Template URL: https://bootstrapmade.com/herobiz-bootstrap-business-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  <style>
    .contactusbtn {
      font-size: 16px;
      color: var(--color-white);
      background: var(--color-primary);
      padding: 8px 23px;
      border-radius: 4px;
      transition: 0.3s;
      font-family: var(--font-secondary);
      outline: none;
      border: none;
      box-shadow: none;

    }

    .contactusbtn:hover {
      background: var(--color-primary-dark);
    }

    .aboutus {
      transition: 1.5s;
    }

    .center {
      margin: auto;
      max-width: 60%;
      width: 60%;
      height: auto;
      border: 5px solid #EEEEE4;
      padding: 183px;
    }

    .aboutus:hover {
      transform: scale(1.3);

      z-index: 2;

    }
    
    #cover-spin::after {
            content: '';
            display: block;
            position: absolute;
            left: 48%;
            top: 40%;
            width: 40px;
            height: 40px;
            border-style: solid;
            border-color: black;
            border-top-color: transparent;
            border-width: 4px;
            border-radius: 50%;
            -webkit-animation: spin .8s linear infinite;
            animation: spin .8s linear infinite;
        }

        /* Roller coaster loader */

        .loader-wrapper {
            position: fixed;
            z-index: 9999;
            height: 20%;
            width: 10%;
            margin: auto;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
        }

        .loader-wrapper:before {
            content: '';
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .loader-wrapper .loader {
            width: 148px;
            height: 100px;
            top: 0;
            left: 0;
            position: absolute;
        }

        .loader-wrapper .loader:after {
            content: "";
            top: auto;
            position: absolute;
            display: block;
            animation: shadow 1.2s infinite linear;
            -moz-animation: shadow 1.2s infinite linear;
            bottom: 0em;
            left: 0;
            height: 0.25em;
            width: 1em;
            border-radius: 50%;
            background-color: #034466;
            opacity: 0.3;
        }

        .loader-wrapper .loader .roller,
        .loader-wrapper .loader .roller:last-child {
            width: 70px;
            height: 70px;
            position: absolute;
            top: 0;
            left: 0;
            -webkit-animation: rollercoaster 1.2s infinite linear;
            -webkit-transform: rotate(135deg);
            -moz-animation: rollercoaster 1.2s infinite linear;
            -moz-transform: rotate(135deg);
            animation: rollercoaster 1.2s infinite linear;
            transform: rotate(135deg);
        }

        .loader-wrapper .loader .roller:last-child {
            left: auto;
            right: 0;
            -webkit-transform: rotate(-45deg);
            -webkit-animation: rollercoaster2 1.2s infinite linear;
            -moz-transform: rotate(-45deg);
            -moz-animation: rollercoaster2 1.2s infinite linear;
            transform: rotate(-45deg);
            animation: rollercoaster2 1.2s infinite linear;
        }

        .loader-wrapper .loader .roller:before,
        .loader-wrapper .loader .roller:last-child:before {
            content: "";
            display: block;
            width: 15px;
            height: 15px;
            background: #000;
            border-radius: 50%;
        }

        .loader-wrapper .loader.loader-2:after {
            -webkit-animation-delay: 0.15s;
            animation-delay: 0.15s;
        }

        .loader-wrapper .loader.loader-2 .roller {
            -webkit-animation-delay: 0.15s;
            animation-delay: 0.15s;
        }

        .loader-wrapper .loader.loader-3:after {
            -webkit-animation-delay: 0.3s;
            animation-delay: 0.3s;
        }

        .loader-wrapper .loader.loader-3 .roller {
            -webkit-animation-delay: 0.3s;
            animation-delay: 0.3s;
        }

        @-webkit-keyframes rollercoaster {
            0% {
                -webkit-transform: rotate(135deg);
            }

            8% {
                -webkit-transform: rotate(240deg);
            }

            20% {
                -webkit-transform: rotate(300deg);
            }

            40% {
                -webkit-transform: rotate(380deg);
            }

            45% {
                -webkit-transform: rotate(440deg);
            }

            50% {
                -webkit-transform: rotate(495deg);
                opacity: 1;
            }

            50.1% {
                -webkit-transform: rotate(495deg);
                opacity: 0;
            }

            100% {
                -webkit-transform: rotate(495deg);
                opacity: 0;
            }
        }

        @-webkit-keyframes rollercoaster2 {
            0% {
                opacity: 0;
            }

            49.9% {
                opacity: 0;
            }

            50% {
                opacity: 1;
                -webkit-transform: rotate(-45deg);
            }

            58% {
                -webkit-transform: rotate(-160deg);
            }

            70% {
                -webkit-transform: rotate(-240deg);
            }

            80% {
                -webkit-transform: rotate(-300deg);
            }

            90% {
                -webkit-transform: rotate(-340deg);
            }

            100% {
                -webkit-transform: rotate(-405deg);
            }
        }

        @-webkit-keyframes shadow {
            0% {
                opacity: 0.3;
                -webkit-transform: translateX(65px) scale(0.5, 0.5);
            }

            8% {
                -webkit-transform: translateX(30px) scale(2, 2);
            }

            13% {
                -webkit-transform: translateX(0px) scale(1.3, 1.3);
            }

            30% {
                -webkit-transform: translateX(-15px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            50% {
                -webkit-transform: translateX(60px) scale(1.2, 1.2);
                opacity: 0.3;
            }

            60% {
                -webkit-transform: translateX(130px) scale(2, 2);
                opacity: 0.05;
            }

            65% {
                -webkit-transform: translateX(145px) scale(1.2, 1.2);
            }

            80% {
                -webkit-transform: translateX(120px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            90% {
                -webkit-transform: translateX(80px) scale(0.8, 0.8);
            }

            100% {
                -webkit-transform: translateX(60px);
                opacity: 0.3;
            }
        }

        /* Moz */
        @-moz-keyframes rollercoaster {
            0% {
                -moz-transform: rotate(135deg);
            }

            8% {
                -moz-transform: rotate(240deg);
            }

            20% {
                -moz-transform: rotate(300deg);
            }

            40% {
                -moz-transform: rotate(380deg);
            }

            45% {
                -moz-transform: rotate(440deg);
            }

            50% {
                -moz-transform: rotate(495deg);
                opacity: 1;
            }

            50.1% {
                -moz-transform: rotate(495deg);
                opacity: 0;
            }

            100% {
                -moz-transform: rotate(495deg);
                opacity: 0;
            }
        }

        @-moz-keyframes rollercoaster2 {
            0% {
                opacity: 0;
            }

            49.9% {
                opacity: 0;
            }

            50% {
                opacity: 1;
                -moz-transform: rotate(-45deg);
            }

            58% {
                -moz-transform: rotate(-160deg);
            }

            70% {
                -moz-transform: rotate(-240deg);
            }

            80% {
                -moz-transform: rotate(-300deg);
            }

            90% {
                -moz-transform: rotate(-340deg);
            }

            100% {
                -moz-transform: rotate(-405deg);
            }
        }

        @-moz-keyframes shadow {
            0% {
                opacity: 0.3;
                -moz-transform: translateX(65px) scale(0.5, 0.5);
            }

            8% {
                -moz-transform: translateX(30px) scale(2, 2);
            }

            13% {
                -moz-transform: translateX(0px) scale(1.3, 1.3);
            }

            30% {
                -moz-transform: translateX(-15px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            50% {
                -moz-transform: translateX(60px) scale(1.2, 1.2);
                opacity: 0.3;
            }

            60% {
                -moz-transform: translateX(130px) scale(2, 2);
                opacity: 0.05;
            }

            65% {
                -moz-transform: translateX(145px) scale(1.2, 1.2);
            }

            80% {
                -moz-transform: translateX(120px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            90% {
                -moz-transform: translateX(80px) scale(0.8, 0.8);
            }

            100% {
                -moz-transform: translateX(60px);
                opacity: 0.3;
            }
        }

        /* No-prefix */
        @keyframes rollercoaster {
            0% {
                transform: rotate(135deg);
            }

            8% {
                transform: rotate(240deg);
            }

            20% {
                transform: rotate(300deg);
            }

            40% {
                transform: rotate(380deg);
            }

            45% {
                transform: rotate(440deg);
            }

            50% {
                transform: rotate(495deg);
                opacity: 1;
            }

            50.1% {
                transform: rotate(495deg);
                opacity: 0;
            }

            100% {
                transform: rotate(495deg);
                opacity: 0;
            }
        }

        @keyframes rollercoaster2 {
            0% {
                opacity: 0;
            }

            49.9% {
                opacity: 0;
            }

            50% {
                opacity: 1;
                transform: rotate(-45deg);
            }

            58% {
                transform: rotate(-160deg);
            }

            70% {
                transform: rotate(-240deg);
            }

            80% {
                transform: rotate(-300deg);
            }

            90% {
                transform: rotate(-340deg);
            }

            100% {
                transform: rotate(-405deg);
            }
        }

        @keyframes shadow {
            0% {
                opacity: 0.3;
                transform: translateX(65px) scale(0.5, 0.5);
            }

            8% {
                transform: translateX(30px) scale(2, 2);
            }

            13% {
                transform: translateX(0px) scale(1.3, 1.3);
            }

            30% {
                transform: translateX(-15px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            50% {
                transform: translateX(60px) scale(1.2, 1.2);
                opacity: 0.3;
            }

            60% {
                transform: translateX(130px) scale(2, 2);
                opacity: 0.05;
            }

            65% {
                transform: translateX(145px) scale(1.2, 1.2);
            }

            80% {
                transform: translateX(120px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            90% {
                transform: translateX(80px) scale(0.8, 0.8);
            }

            100% {
                transform: translateX(60px);
                opacity: 0.3;
            }
        }
  </style>
  <!-- Start of HubSpot Embed Code -->
  <script type="text/javascript" id="hs-script-loader" async defer src="//js-na1.hs-scripts.com/43680664.js"></script>
<!-- End of HubSpot Embed Code -->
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
    <li><a href="#"><span>Home</span></a></li>
    <li><a class="nav-link scrollto" href="index.php#about">About</a></li>
    <li><a class="nav-link scrollto" href="index.php#featured-services">Services</a></li>
    <li><a class="nav-link scrollto" href="index.php#portfolio">Portfolio</a></li>
    <li><a class="nav-link scrollto" href="index.php#team">Team</a></li>
    <li><a class="nav-link scrollto" href="index.php#services">FAQ</a></li>
    <li><a class="nav-link scrollto" href="index.php#contact">Contact</a></li>
  </ul>
  <i class="bi bi-list mobile-nav-toggle d-none"></i>
</nav><!-- .navbar -->

<a class="btn-getstarted scrollto" href="index.php#about">Get Started</a>

</div>
</header><!-- End Header -->

<!-- ======= Hero Section ======= -->
<section id="hero" class="hero carousel  carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
  <?php $i = 0;
  foreach ($carousel as $c) {

    if ($i == 0) {
  ?>
      <div class="carousel-item active">
        <div class="container" style="max-width:100%;">

          <div class="row justify-content-center">

            <div class="col-lg-12 col-md-12 text-center">
              <?php if ($c['file_type'] == 1) { ?>
                <img src="<?php echo FETCH_IMAGE; ?>carousel/<?= $c['file_url'] ?>" alt="" class="img-fluid img" style="width: inherit;">
              <?php } else { ?>
                <iframe style="width: 100%; height: 650px;" src="<?= $c['file_url'] ?>?modestbranding=1&autoplay=0&mute=1&controls=0&first_param=1&second_param=0&third_param=3"></iframe>
              <?php } ?>
            </div>

            <div class="col-lg-9 text-center">
              <h2><?= $c['title'] ?></h2>
              <p><?= $c['sub_title'] ?></p>
              <a href="#featured-services" class="btn-get-started scrollto ">Get Started</a>
            </div>
          </div>
        </div>
      </div><!-- End Carousel Item -->

    <?php $i++;
    } else {
    ?>
      <div class="carousel-item">
        <div class="container" style="max-width:100%;">
          <div class="row justify-content-center">

            <div class="col-lg-12 col-md-12 text-center">
              <?php if ($c['file_type'] == 1) {  ?>
                <img src="<?php echo FETCH_IMAGE; ?>carousel/<?= $c['file_url'] ?>" alt="" class="img-fluid img" style="width: inherit;">
              <?php } else { ?>
                <iframe style="width: 100%; height: 650px;" src="<?= $c['file_url'] ?>?modestbranding=1&autoplay=1&mute=1&controls=0&first_param=1&second_param=0&third_param=3"></iframe>
              <?php } ?>
            </div>

            <div class="col-lg-9 text-center">
              <h2><?= $c['title'] ?></h2>
              <p><?= $c['sub_title'] ?></p>
              <a href="#featured-services" class="btn-get-started scrollto ">Get Started</a>
            </div>

          </div>
        </div>
      </div><!-- End Carousel Item -->

    <?php $i++;
    }  ?>
  <?php } ?>


  <a class="carousel-control-prev" href="#hero" role="button" data-bs-slide="prev">
    <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
  </a>

  <a class="carousel-control-next" href="#hero" role="button" data-bs-slide="next">
    <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
  </a>

  <ol class="carousel-indicators"></ol>

</section><!-- End Hero Section -->

<main id="main">

  <!-- ======= Featured Services Section ======= -->
  <section id="featured-services" class="featured-services">
    <div class="container">

      <div class="row gy-4">
        <?php foreach ($features as $s) { ?>
          <div class="col-xl-4 col-md-6 d-flex" data-aos="zoom-out">
            <div class="service-item position-relative">
              <div class="icon"><i class=" <?= $s['image'] ?>"></i></div>
              <h4><a href="" class="stretched-link">
                  <?= $s['title'] ?></a></h4>
              <p> <?= $s['description'] ?> </p>
            </div>
          </div><!-- End Service Item -->
        <?php } ?>

      </div>
    </div>
  </section><!-- End Featured Services Section -->

  <!-- ======= About Section ======= -->
  <section id="about" class="about">
    <div class="container" data-aos="fade-up">

      <div class="section-header aboutus">
        <h2>About Us</h2>
        <p><?= $aboutus[0]['about_us_description'] ?></p>
      </div>

      <div class="row g-4 g-lg-5" data-aos="fade-up" data-aos-delay="200">

        <div class="col-lg-5">
          <div class="about-img">
            <img src="<?php echo FETCH_IMAGE; ?>topservices/<?= $services[0]['service_img'] ?>" class="img-fluid" alt="">
          </div>
        </div>

        <div class="col-lg-7">
          <h3 class="pt-0 pt-lg-5">TOP SERVICES</h3>

          <!-- Tabs -->
          <ul class="nav nav-pills mb-3">
            <?php if ($services[0]['service1_status'] == 1) { ?>
              <li><a class="nav-link active" data-bs-toggle="pill" href="#tab1"><?= $services[0]['service1_name'] ?></a></li><?php } ?>
            <?php if ($services[0]['service2_status'] == 1) { ?> <li><a class="nav-link" data-bs-toggle="pill" href="#tab2"><?= $services[0]['service2_name'] ?></a></li><?php } ?>
            <?php if ($services[0]['service3_status'] == 1) { ?> <li><a class="nav-link" data-bs-toggle="pill" href="#tab3"><?= $services[0]['service3_name'] ?></a></li><?php } ?>
          </ul><!-- End Tabs -->

          <!-- Tab Content -->
          <div class="tab-content">
            <?php if ($services[0]['service1_status'] == 1) { ?>
              <div class="tab-pane fade show active" id="tab1">

                <p class="fst-italic"><?= $services[0]['service1_subtitle'] ?></p>
                <?php $arr = explode(",", $services[0]['service1_description']);
                foreach ($arr as $a) { ?>
                  <div class="d-flex align-items-center mt-4">
                    <i class="bi bi-check2"></i>
                    <h4><?= $a ?> </h4>
                  </div>


                  <!-- <div class="d-flex align-items-center mt-4">
                <i class="bi bi-check2"></i>
                <h4>Web Development</h4>
              </div>


              <div class="d-flex align-items-center mt-4">
                <i class="bi bi-check2"></i>
                <h4>Quality Analyst</h4>
              </div> -->
                <?php } ?>

              </div>
            <?php }
            if (($services[0]['service2_status'] == 1) && ($services[0]['service1_status'] == 0)) { ?>
              <!--End Tab 1 Content -->

              <div class="tab-pane fade show active" id="tab2">

                <p class="fst-italic"><?= $services[0]['service2_subtitle'] ?></p>
                <?php $arr = explode(",", $services[0]['service2_description']);
                foreach ($arr as $a) { ?>
                  <div class="d-flex align-items-center mt-4">
                    <i class="bi bi-check2"></i>
                    <h4><?= $a ?> </h4>
                  </div>
                <?php }
                ?>
                </p>

              </div><!-- End Tab 2 Content -->
            <?php } else if ($services[0]['service2_status'] == 1) { ?>
              <div class="tab-pane fade show" id="tab2">

                <p class="fst-italic"><?= $services[0]['service2_subtitle'] ?></p>
                <?php $arr = explode(",", $services[0]['service2_description']);
                foreach ($arr as $a) { ?>
                  <div class="d-flex align-items-center mt-4">
                    <i class="bi bi-check2"></i>
                    <h4><?= $a ?> </h4>
                  </div>
                <?php }
                ?>
                </p>

              </div><!-- End Tab 2 Content -->
            <?php }
            if (($services[0]['service3_status'] == 1) && ($services[0]['service1_status'] == 0) && ($services[0]['service2_status'] == 0)) { ?>
              <div class="tab-pane fade show active" id="tab3">
                <p class="fst-italic"><?= $services[0]['service3_subtitle'] ?></p>
                <?php $arr = explode(",", $services[0]['service3_description']);
                foreach ($arr as $a) { ?>
                  <div class="d-flex align-items-center mt-4">
                    <i class="bi bi-check2"></i>
                    <h4><?= $a ?> </h4>
                  </div>

                <?php } ?>

                </p>
              </div>
            <?php } else if ($services[0]['service3_status'] == 1) { ?>
              <div class="tab-pane fade show" id="tab3">
                <p class="fst-italic"><?= $services[0]['service3_subtitle'] ?></p>

                <?php $arr = explode(",", $services[0]['service3_description']);
                foreach ($arr as $a) { ?>
                  <div class="d-flex align-items-center mt-4">
                    <i class="bi bi-check2"></i>
                    <h4><?= $a ?><br></h4>
                  </div>
                <?php } ?>

                </p>
              </div>
            <?php } ?>
          </div>

        </div>

      </div>
  </section><!-- End About Section -->

  <!-- ======= Clients Section ======= -->
  <!-- <section id="clients" class="clients">
      <div class="container" data-aos="zoom-out">

        <div class="clients-slider swiper">
          <div class="swiper-wrapper align-items-center">
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-1.png" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-2.png" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-3.png" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-4.png" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-5.png" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-6.png" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-7.png" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?php echo ASSETSPATH; ?>img/clients/client-8.png" class="img-fluid" alt=""></div>
          </div>
        </div>

      </div>
    </section>End Clients Section -->

  <!-- ======= Call To Action Section ======= -->
  <section id="cta" class="cta">
    <div class="container" data-aos="zoom-out">

      <div class="row g-5">

        <div class="col-lg-8 col-md-6 content d-flex flex-column justify-content-center order-last order-md-first">
          <h3><?= $calltoaction[0]['title'] ?></h3>
          <p> <?= $calltoaction[0]['description'] ?></p>
          <a class="cta-btn align-self-start" href="<?= $calltoaction[0]['url'] ?>">Here you Go!</a>
        </div>

        <div class="col-lg-4 col-md-6 order-first order-md-last d-flex align-items-center">
          <div class="img">
            <img src="<?php echo FETCH_IMAGE; ?>calltoaction/<?= $calltoaction[0]['image'] ?>" alt="" class="img-fluid">
          </div>
        </div>
      </div>

    </div>
  </section><!-- End Call To Action Section -->

  <!-- ======= On Focus Section ======= -->
  <section id="onfocus" class="onfocus">
    <div class="container-fluid p-0" data-aos="fade-up">

      <div class="row g-0">
        <div class="col-lg-6   position-relative"><img src="<?php echo FETCH_IMAGE; ?>videocontent/<?= $video[0]['image'] ?>" alt="" class="img-fluid">
          <a href="<?php echo FETCH_IMAGE; ?>videocontent/<?= $video[0]['video'] ?>" class="glightbox play-btn"></a>
        </div>
        <div class="col-lg-6">
          <div class="content d-flex flex-column justify-content-center h-100">
            <h3><?= $video[0]['title'] ?></h3>
            <p class="fst-italic">
              <?= $video[0]['sub_title'] ?>
            </p>
            <?php $arr = explode(",", $video[0]['sub_point']);
            foreach ($arr as $a) { ?>
              <ul>
                <li><i class="bi bi-check-circle"></i> <?= $a ?></li>

              </ul>
            <?php } ?>
            <a href="<?= $video[0]['url'] ?>" class="read-more align-self-start"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

    </div>
  </section><!-- End On Focus Section -->

  <!-- ======= Features Section ======= -->
  <section id="features" class="features">
    <?php $i = 0;
    $cnt = 0; ?>
    <div class="container" data-aos="fade-up">

      <ul class="nav nav-tabs row gy-4 d-flex">
        <?php foreach ($tabfeatures as $feature) {

          if ($i == 0) { ?>
            <li class="nav-item col-6 col-md-4 col-lg-2">
              <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#tab-1<?= $feature['id'] ?>">
                <i class="<?= $feature['icon'] ?>" style="color: <?= $feature['iconcolor'] ?>;"></i>
                <h4><?= $feature['description'] ?></h4>
              </a>
            </li><!-- End Tab 1 Nav -->
          <?php $i++;
          } else { ?>
            <li class=" nav-item col-6 col-md-4 col-lg-2">
              <a class="nav-link show" data-bs-toggle="tab" data-bs-target="#tab-1<?= $feature['id'] ?>">
                <i class="<?= $feature['icon'] ?>" style="color: <?= $feature['iconcolor'] ?>;"></i>
                <h4><?= $feature['description'] ?></h4>
              </a>
            </li><!-- End Tab 1 Nav -->
        <?php $i++;
          }
        } ?>

      </ul>

      <div class="tab-content">
        <?php foreach ($tabfeatures as $f) {
          if ($cnt == 0) { ?>

            <div class="tab-pane active show" id="tab-1<?= $f['id'] ?>">
              <div class="row gy-4">
                <div class="col-lg-8 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="100">
                  <h3> <?= $f['title'] ?></h3>
                  <p class="fst-italic">
                    <?= $f['sub_title'] ?>
                  </p>
                  <!-- <ul>
                  <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                  <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                  <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate trideta storacalaperda mastiro dolore eu fugiat nulla pariatur.</li>
                </ul> -->
                  <!-- <p>
                  Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                  velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
                  culpa qui officia deserunt mollit anim id est laborum
                </p> -->
                </div>
                <div class="col-lg-4 order-1 order-lg-2 text-center" data-aos="fade-up" data-aos-delay="200">
                  <img src="<?php echo FETCH_IMAGE; ?>features/<?= $f['image'] ?>" alt="" class="img-fluid">
                </div>
              </div>
            </div><!-- End Tab Content 1 -->
          <?php $cnt++;
          } else {
          ?> <div class="tab-pane show" id="tab-1<?= $f['id'] ?>">
              <div class="row gy-4">
                <div class="col-lg-8 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="100">
                  <h3> <?= $f['title'] ?></h3>
                  <p class="fst-italic">
                    <?= $f['sub_title'] ?>
                  </p>
                  <!-- <ul>
                  <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                  <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                  <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate trideta storacalaperda mastiro dolore eu fugiat nulla pariatur.</li>
                </ul> -->
                  <!-- <p>
                  Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                  velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
                  culpa qui officia deserunt mollit anim id est laborum
                </p> -->
                </div>
                <div class="col-lg-4 order-1 order-lg-2 text-center" data-aos="fade-up" data-aos-delay="200">
                  <img src="<?php echo FETCH_IMAGE; ?>features/<?= $f['image'] ?>" alt="" class="img-fluid">
                </div>
              </div>
            </div><!-- End Tab Content 1 -->
        <?php }
        } ?>
      </div>
    </div>
  </section><!-- End Features Section -->

  <!-- ======= Services Section ======= -->
  <section id="services" class="services">
    <div class="container" data-aos="fade-up">

      <div class="section-header">
        <h2>Frequently Asked Questions</h2>
        <!-- <p>Ea vitae aspernatur deserunt voluptatem impedit deserunt magnam occaecati dssumenda quas ut ad dolores adipisci aliquam.</p> -->
      </div>

      <div class="row gy-5">
        <?php foreach ($faq as $f) { ?>
          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="img">
                <img src="<?php echo FETCH_IMAGE; ?>frequentlyaskedquestion/<?= $f['image'] ?>" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <!-- <i class="<?= $f['icon'] ?>"></i> -->
                </div>
                <a href="#" class="stretched-link">
                  <h3><?= $f['question'] ?></h3>
                </a>
                <p><?= $f['answer'] ?></p>
              </div>
            </div>
          </div><!-- End Service Item -->
        <?php } ?>

      </div>

    </div>
  </section><!-- End Services Section -->

  <!-- ======= Testimonials Section ======= -->
  <section id="testimonials" class="testimonials">
    <div class="container" data-aos="fade-up">

      <div class="testimonials-slider swiper">
        <div class="swiper-wrapper">
          <?php foreach ($testimonials as $testimonial) { ?>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="<?php echo FETCH_IMAGE; ?>testimonials/<?= $testimonial['image'] ?>" class="testimonial-img" alt="">
                <h3><?= $testimonial['name'] ?></h3>
                <h4><?= $testimonial['position'] ?></h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <?= $testimonial['description'] ?>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->
          <?php } ?>

        </div>
        <div class="swiper-pagination"></div>
      </div>

    </div>
  </section><!-- End Testimonials Section -->

  <!-- ======= Pricing Section ======= -->


  <!-- ======= F.A.Q Section ======= -->
  <section id="faq" class="faq">
    <div class="container-fluid" data-aos="fade-up">

      <div class="row gy-4">

        <div class="col-lg-7 d-flex flex-column justify-content-center align-items-stretch  order-2 order-lg-1">

          <div class="content px-xl-5">
            <h3>Frequently Asked <strong>Questions</strong></h3>
            <p>
              <?= $askedquestiontitle[0]['title'] ?>
            </p>
          </div>

          <div class="accordion accordion-flush px-xl-5" id="faqlist">
            <?php foreach ($askedquestion as $faq) { ?>
              <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-1<?= $faq['id'] ?>">
                    <i class="bi bi-question-circle question-icon"></i>
                    <?= $faq['question'] ?>
                  </button>
                </h3>
                <div id="faq-content-1<?= $faq['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body">
                    <?= $faq['answer'] ?> </div>
                </div>
              </div><!-- # Faq item-->
            <?php } ?>

          </div>
        </div>

        <div class="col-lg-5 align-items-stretch order-1 order-lg-2 img" style='background-image: url("<?php echo FETCH_IMAGE; ?>askedquestion/<?= $askedquestiontitle[0]['image'] ?>");'>&nbsp;</div>
      </div>

    </div>
  </section><!-- End F.A.Q Section -->

  <!-- ======= Portfolio Section ======= -->
  <section id="portfolio" class="portfolio" data-aos="fade-up">

    <div class="container">

      <div class="section-header">
        <h2>Portfolio</h2>
        <p><?= $portfolio[0]['description'] ?></p>
      </div>

    </div>

    <div class="container-fluid" data-aos="fade-up" data-aos-delay="200">

      <div class="portfolio-isotope" data-portfolio-filter="*" data-portfolio-layout="masonry" data-portfolio-sort="original-order">

        <ul class="portfolio-flters">
          <li data-filter="*" class="filter-active">All</li>
          <li data-filter=".filter-app">App</li>
          <li data-filter=".filter-product">Product</li>
          <li data-filter=".filter-branding">Branding</li>
          <li data-filter=".filter-books">Books</li>
        </ul><!-- End Portfolio Filters -->
<div class="row g-0 portfolio-container">
    <?php foreach ($portfolio_app_images as $portfolio_app_image) { ?>
            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item filter-app">
              <?php if ($portfolio_app_image['file_type'] == 1) { ?>

                <img src="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_app_image['file_url'] ?>" class="img-fluid" alt="">
              <?php } else { ?>
                <iframe style="width: 100%; height: 210px;" src="<?= $portfolio_app_image['file_url'] ?>?modestbranding=1&autoplay=0&mute=1&controls=0&first_param=1&second_param=0&third_param=3"></iframe>
              <?php } ?>
              <div class="portfolio-info">
                <h4><?= $portfolio_app_image['file_title'] ?></h4>
                <a href="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_app_image['file_url'] ?>" title="App 1" data-gallery="portfolio-gallery" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="<?= INDEX_PATH ?>/portfolio_details/<?= $portfolio_app_image['id'] ?>" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          <?php } ?>
        <?php foreach ($portfolio_product_images as $portfolio_product_image) { ?>
            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item filter-product">
              <?php if ($portfolio_product_image['file_type'] == 1) { ?>
                <img src="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_product_image['file_url'] ?>" class="img-fluid" alt="">
              <?php } else { ?>
                <iframe style="width: 100%; height: 210px;" src="<?= $portfolio_product_image['file_url'] ?>?modestbranding=1&autoplay=0&mute=1&controls=0&first_param=1&second_param=0&third_param=3"></iframe>
              <?php } ?>
              <div class="portfolio-info">
                <h4><?= $portfolio_product_image['file_title'] ?></h4>
                <a href="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_product_image['file_url'] ?>" title="Product 1" data-gallery="portfolio-gallery" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="<?= INDEX_PATH ?>/portfolio_details/<?= $portfolio_product_image['id'] ?>" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->
          <?php } ?>
          <?php foreach ($portfolio_branding_images as $portfolio_branding_image) { ?>
            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item filter-branding">
              <?php if ($portfolio_branding_image['file_type'] == 1) { ?>
                <img src="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_branding_image['file_url'] ?>" class="img-fluid" alt="">
              <?php } else { ?>
                <iframe style="width: 100%; height: 210px;" src="<?= $portfolio_branding_image['file_url'] ?>?modestbranding=1&autoplay=0&mute=1&controls=0&first_param=1&second_param=0&third_param=3"></iframe>
              <?php } ?>
              <div class="portfolio-info">
                <h4><?= $portfolio_branding_image['file_title'] ?></h4>
                <a href="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_branding_image['file_url'] ?>" title="Branding 1" data-gallery="portfolio-gallery" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="<?= INDEX_PATH ?>/portfolio_details/<?= $portfolio_branding_image['id'] ?>" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->
          <?php } ?>
          <?php foreach ($portfolio_books_images as $portfolio_books_image) { ?>
            <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item filter-books">
              <?php if ($portfolio_books_image['file_type'] == 1) { ?>
                <img src="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_books_image['file_url'] ?>" class="img-fluid" alt="">
              <?php } else { ?>
                <iframe style="width: 100%; height: 210px;" src="<?= $portfolio_books_image['file_url'] ?>?modestbranding=1&autoplay=0&mute=1&controls=0&first_param=1&second_param=0&third_param=3"></iframe>
              <?php } ?>
              <div class="portfolio-info">
                <h4><?= $portfolio_books_image['file_title'] ?></h4>
                <a href="<?php echo FETCH_IMAGE; ?>portfolio/<?= $portfolio_books_image['file_url'] ?>" data-gallery="portfolio-gallery" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="<?= INDEX_PATH ?>/portfolio_details/<?= $portfolio_books_image['id'] ?>" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->
          <?php } ?>
        </div><!-- End Portfolio Container -->
      </div>
    </div>
  </section><!-- End Portfolio Section -->
  
  <div class="loader-wrapper" style="display:none">
            <div class="loader">
                <div class="roller"></div>
                <div class="roller"></div>
            </div>
            <div class="loader loader-2">
                <div class="roller"></div>
                <div class="roller"></div>
            </div>
            <div class="loader loader-3">
                <div class="roller"></div>
                <div class="roller"></div>
            </div>
        </div>
                      
  <!-- ======= Team Section ======= -->
  <section id="team" class="team">
    <div class="container" data-aos="fade-up">
      <div class="section-header">
        <h2>Our Team</h2>
        <p><?= $teamtitle[0]['title'] ?></p>
      </div>
      <div class="row gy-5">
        <?php foreach ($team as $t) { ?>
          <div class="col-xl-4 col-md-6 d-flex" data-aos="zoom-in" data-aos-delay="200">
            <div class="team-member">
              <div class="member-img">
                <img src="<?php echo FETCH_IMAGE; ?>team/<?= $t['image'] ?>" class="img-fluid" alt="">
              </div>
              <div class="member-info">
                <div class="social">
                  <?php if (($t['twitter_status']) == 1) { ?>
                    <a href="<?= $t['twitter_link'] ?>"><i class="bi bi-twitter"></i></a>
                  <?php } ?>
                  <?php if (($t['facebook_status']) == 1) { ?>
                    <a href="<?= $t['facebook_link'] ?>"><i class="bi bi-facebook"></i></a>
                  <?php } ?>
                  <?php if (($t['instagram_status']) == 1) { ?>
                    <a href="<?= $t['instagram_link'] ?>"><i class="bi bi-instagram"></i></a>
                  <?php } ?>
                  <?php if (($t['linkedin_status']) == 1) { ?>
                    <a href="<?= $t['linkedin_link'] ?>"><i class="bi bi-linkedin"></i></a>
                  <?php } ?>
                </div>
                <h4><?= $t['name'] ?></h4>
                <span><?= $t['position'] ?></span>
              </div>
            </div>
          </div><!-- End Team Member -->
        <?php } ?>
      </div>
    </div>
  </section><!-- End Team Section -->

  <!-- ======= Recent Blog Posts Section ======= -->
  <section id="recent-blog-posts" class="recent-blog-posts">

    <div class="container" data-aos="fade-up">

      <div class="section-header">
        <h2>Client Reviews</h2>
        <p></p>
      </div>
      <div class="row">
        <?php foreach ($client as $c) { ?>
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="post-box">
              <div class="post-img"><img src="<?php echo FETCH_IMAGE; ?>clientreviews/<?= $c['image'] ?>" class="img-fluid" alt=""></div>
              <div class="meta">
                <!-- <span class="post-date">Tue, December 12</span> -->
                <!-- <span class="post-author"> / Julia Parker</span> -->
              </div>
              <h3 class="post-title"><?= $c['name'] ?></h3>
              <p><?= $c['title'] ?>....</p>
              <a href="<?= INDEX_PATH ?>/client/<?= $c['id'] ?>" class="readmore stretched-link"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        <?php } ?>

      </div>

    </div>

  </section><!-- End Recent Blog Posts Section -->

  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact">
    <div class="container">

      <div class="section-header">
        <h2>Contact Us</h2>

      </div>

    </div>

    <!--<div class="center" id="mapid">
       <iframe src=" https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12097.433213460943!2d18.568860!3d73.919550!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb89d1fe6bc499443!2sThite+Nagar+Kharadi!5e0!3m2!1smk!2sbg!4v1539943755621" frameborder="0" allowfullscreen></iframe>
    </div>
    -->
    <!-- End Google Maps -->

    <div class="container">

      <div class="row gy-5 gx-lg-5">

        <div class="col-lg-4">

          <div class="info">
            <h3>Get in touch</h3>
            <p>We deal with IT well</p>

            <div class="info-item d-flex">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <a target="_blank" href="https://www.google.com/maps/place/Siddhatva+India+Pvt.+Ltd./@18.5415353,73.9333022,17z/data=!3m1!4b1!4m6!3m5!1s0x3bc2c1b25a6a0959:0x59453abfffeb1dc9!8m2!3d18.5415302!4d73.9358771!16s%2Fg%2F11h1kvwhdv?entry=ttu">
                  <div>
                <h4>Location:</h4>
                <p>Office No. 506, Nyati Eureka, near Columbia Asia Hospital, Thite Nagar, Kharadi, Pune, Maharashtra 411014.</p>
              </div>
              </a>
            </div><!-- End Info Item -->

            <div class="info-item d-flex">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h4>Email:</h4>
                <p>info@pi-sy.com</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex">
              <i class="bi bi-phone flex-shrink-0"></i>
              <div>
                <h4>Call:</h4>
                <p>+ 91 9607409966</p>
              </div>
            </div><!-- End Info Item -->

          </div>

        </div>

        <div class="col-lg-8">
          <form action="" class="php-email-form">
            <div class="row">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
              </div>
              <div class="col-md-6 mt-3 mt-md-0">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
              </div>
            </div>
            <div class="form-group mt-3">
              <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
            </div>
            <div class="form-group mt-3">
              <textarea class="form-control" name="message" id="message" placeholder="Message" required></textarea>
            </div>
            <span id="error-message" style="color:red;"></span>
            <!-- <div class="my-3">
            <div class="loading">Loading</div>
            <div class="sent-message"></div>
          </div> -->
            <br>

          </form>

          <div class="text-center"><button onclick="return addContactus()" class="btn btn-success contactusbtn" type="submit">Send Message</button></div>
        </div><!-- End Contact Form -->
      </div>

    </div>
  </section><!-- End Contact Section -->

</main><!-- End #main -->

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
<!--
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY&callback=myMap"></script>

<script>
  /*var map;

  function initMap() {
    map = new google.maps.Map(document.getElementById('mapid'), {
      center: {
        lat: 18.541604,
        lng: 73.935804
      },
      zoom: 8
    });
    var marker = new google.maps.Marker({
      position: new google.maps.LatLng(18.541604, 73.935804),
      map: map,
    });
  }*/
</script> 
-->
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?sensor=false&callback=initMap"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
  function addContactus() 
  {
    var name = $('#name').val();
    var email = $('#email').val();
    var message = $('#message').val();
    var subject = $('#subject').val();
    $('.loader-wrapper').css('display', 'block');
    $.ajax({
      url: "<?= INDEX_PATH ?>/contact",
      datatype: "json",
      type: 'POST',
      data: JSON.stringify({
        'name': name,
        'email': email,
        'message': message,
        'subject': subject
      }),
      success: function(data) {
        console.log(data);
        if (data == "success") {
          $('.loader-wrapper').css('display', 'none');
          swal({
              icon: 'success',
              title: 'Contact Us',
              text: 'Your details have been submitted successfully!!!',
            })
            .then(function() {
              window.location.reload();
            })

        } else {
          $('.loader-wrapper').css('display', 'none');
          $("#error-message").html(data);
        }
      },
      error: function(data) {
         $('.loader-wrapper').css('display', 'none');
        console.log("error is" + JSON.stringify(data));
      }
    });
  }
</script>

</body>

</html>