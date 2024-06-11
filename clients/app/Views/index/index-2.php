<html lang="en">

<!-- dustech/index-3.html  13 Nov 2019 12:55:20 GMT -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="irstheme">

    <title> Siddhatva </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link href="public/assets/css/themify-icons.css" rel="stylesheet">
    <link href="public/assets/css/flaticon.css" rel="stylesheet">
    <link href="public/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="public/assets/css/animate.css" rel="stylesheet">
    <link href="public/assets/css/owl.carousel.css" rel="stylesheet">
    <link href="public/assets/css/owl.theme.css" rel="stylesheet">
    <link href="public/assets/css/slick.css" rel="stylesheet">
    <link href="public/assets/css/slick-theme.css" rel="stylesheet">
    <link href="public/assets/css/swiper.min.css" rel="stylesheet">
    <link href="public/assets/css/odometer-theme-default.css" rel="stylesheet">
    <link href="public/assets/css/owl.transitions.css" rel="stylesheet">
    <link href="public/assets/css/jquery.fancybox.css" rel="stylesheet">
    <link href="public/assets/css/style1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .img-holder img {
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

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

        .btn-orange {
            color: #fff;
            background-color: #fd5f17;
            border-color: #fd5f17;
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

        .modal {
            display: none;
            position: fixed;
            z-index: 3;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.7);
        }

        .right-col {
            width: 500px;
            height: 400px;
        }


        /* Style the modal content with a fixed width */
        .modal-content {
            width: 50%;
            /* Adjust the width as needed */
            margin: 150px auto;
            /* Center the modal horizontally */
            display: grid;
            grid-template-rows: auto auto;
            grid-template-columns: 1fr;
            /* Adjust the column widths as needed */
            gap: 10px;
            /* Add some spacing between elements */
            padding: 20px;
        }


        /* Style the header */
        .modal-header {
            grid-row: 1;
            grid-column: 1 / 3;
            /* Header spans both columns */
        }

        /* Style the content container */
        .content-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        /* Style the left column containing the image */
        .image-card {
            grid-row: 2;
            grid-column: 1;
        }

        /* Style the image within the image card */
        .image-section img {
            max-width: 100%;
            /* Make the image responsive */
        }

        /* Style the right column containing the description */
        .description {
            grid-row: 2;
            grid-column: 2;
            margin-left: 20px;
        }

        /* Style the close button (if needed) */
        .close {
            grid-row: 1 / 3;
            grid-column: 3;
            cursor: pointer;
            font-size: 24px;
            justify-self: center;
        }

        /* Target the icons with a specific class to override the color */
        .features-section-s2 .fi.icon-white:before {
            color: #fff;
        }

        .btn-orange {
            color: #fff;
            background-color: #fd5f17;
            border-color: #fd5f17;
        }

        .grid.services-card {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            /* Add the box shadow style here */
            padding: 20px;
            /* Optional: Add padding for spacing around the elements */
            margin: 10px;
            /* Optional: Add margin for spacing between elements */
            border-radius: 20px;
            /* Optional: Add border radius for rounded corners */
        }

        #modalImage {
            max-width: 100%;
            height: auto;
        }

        #modal-description {
            text-align: justify;
            margin-top: 20px;
            /* Add spacing between image and text */
            font-size: 16px;
            line-height: 1.5;
            /* Adjust line spacing for better readability */
            color: #333;
            max-width: 100%;
        }

        .image-card {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            text-align: center;
            margin: 20px 0;
        }

        /* Style the image within the card */
        .image-card img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            /* Rounded corners for the image */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.7);
        }

        .social-media-links {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .custom-icon {
            color: #fd5f17;
            font-size: 2.8125rem;
            /* Adjust the font size as needed */
            /* Add more custom styles here */
        }

        .containerfact {
            width: 1430px !important;
        }
    </style>
</head>

<body>

    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <!-- start preloader -->
        <div class="preloader">
            <div class="loader">
                <div class="gear two">
                    <svg viewbox="0 0 100 100" fill="#131e4a">
                        <path d="M97.6,55.7V44.3l-13.6-2.9c-0.8-3.3-2.1-6.4-3.9-9.3l7.6-11.7l-8-8L67.9,20c-2.9-1.7-6-3.1-9.3-3.9L55.7,2.4H44.3l-2.9,13.6      c-3.3,0.8-6.4,2.1-9.3,3.9l-11.7-7.6l-8,8L20,32.1c-1.7,2.9-3.1,6-3.9,9.3L2.4,44.3v11.4l13.6,2.9c0.8,3.3,2.1,6.4,3.9,9.3      l-7.6,11.7l8,8L32.1,80c2.9,1.7,6,3.1,9.3,3.9l2.9,13.6h11.4l2.9-13.6c3.3-0.8,6.4-2.1,9.3-3.9l11.7,7.6l8-8L80,67.9      c1.7-2.9,3.1-6,3.9-9.3L97.6,55.7z M50,65.6c-8.7,0-15.6-7-15.6-15.6s7-15.6,15.6-15.6s15.6,7,15.6,15.6S58.7,65.6,50,65.6z"></path>
                    </svg>
                </div>
                <div class="gear three">
                    <svg viewbox="0 0 100 100" fill="#fd5f17">
                        <path d="M97.6,55.7V44.3l-13.6-2.9c-0.8-3.3-2.1-6.4-3.9-9.3l7.6-11.7l-8-8L67.9,20c-2.9-1.7-6-3.1-9.3-3.9L55.7,2.4H44.3l-2.9,13.6      c-3.3,0.8-6.4,2.1-9.3,3.9l-11.7-7.6l-8,8L20,32.1c-1.7,2.9-3.1,6-3.9,9.3L2.4,44.3v11.4l13.6,2.9c0.8,3.3,2.1,6.4,3.9,9.3      l-7.6,11.7l8,8L32.1,80c2.9,1.7,6,3.1,9.3,3.9l2.9,13.6h11.4l2.9-13.6c3.3-0.8,6.4-2.1,9.3-3.9l11.7,7.6l8-8L80,67.9      c1.7-2.9,3.1-6,3.9-9.3L97.6,55.7z M50,65.6c-8.7,0-15.6-7-15.6-15.6s7-15.6,15.6-15.6s15.6,7,15.6,15.6S58.7,65.6,50,65.6z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <!-- end preloader -->

        <!-- Start header -->
        <header id="header" class="site-header header-style-3">
            <nav class="navigation navbar navbar-default">
                <div class="container">
                    <div class="navbar-header">
                        <button type="button" class="open-btn">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <?php
                        foreach ($company as $c) {  ?>
                            <a href="<?= INDEX_PATH ?>" class="navbar-brand"><img src="<?php echo FETCH_IMAGE; ?>company/<?= $c['logo'] ?> " alt style="max-width: 100px; height: auto;"></a>
                        <?php } ?>
                    </div>
                    <div id="navbar" class="navbar-collapse collapse navigation-holder">
                        <button class="close-navbar"><i class="ti-close"></i></button>
                        <ul class="nav navbar-nav">
                            <li class="menu-item-has-children">
                                <a href="<?= INDEX_PATH ?>">Home</a>
                            </li>
                            <li><a href="<?= ABOUT_PATH ?>">AboutUs</a></li>
                            <li><a href="<?= GALLARY_PATH ?>">Gallery</a></li>


                            <li class="menu-item-has-children">
                                <a href="<?= INDEX_PATH ?>#news">News</a>
                            </li>

                            <li class="menu-item-has-children">
                                <a href="<?= INDEX_PATH ?>#industry">Services</a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="<?= INDEX_PATH ?>#testimonials">Testimonials</a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="<?= INDEX_PATH ?>#project">Projects</a>
                            </li>

                            <!-- <li class="menu-item-has-children">
                                <a href="<?/* = INDEX_PATH */ ?>#team">Teams</a>
                            </li> -->

                            <li>
                                <a href="<?= INDEX_PATH ?>#contact">Contact</a>
                            </li>



                        </ul>
                    </div><!-- end of nav-collapse -->

                    <div class="search-contact">
                        <div class="header-search-area">
                            <div class="header-search-form">
                                <form class="form">
                                    <div>
                                        <input type="text" class="form-control" placeholder="Search here">
                                    </div>
                                    <button type="submit" class="btn"><i class="ti-search"></i></button>
                                </form>
                            </div>

                        </div>
                        <div class="contact">
                            <div class="call">
                                <?php foreach ($company as $c) {  ?>
                                    <i class="fi flaticon-call"></i>
                                    <p>Call us anytime</p>
                                    <h5><a href="tel:+91<?= $c['contactno'] ?>">+91 <?= $c['contactno'] ?></a></h5>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div><!-- end of container -->
            </nav>
        </header>
        <!-- end of header -->


        <!-- carousel section start  -->

        <section id="carousel" class="hero-slider hero-style-3 carousel-item active">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <?php if (empty($carousel)) { ?>
                        <div class="swiper-slide">
                            <div class="slide-inner slide-bg-image" style="background-image: url('<?php echo FETCH_IMAGE . 'carousel/1698900336374.jpg' ?>');">
                                <div class="container">
                                    <div data-swiper-parallax="300" class="slide-title">
                                        <h2>Siddhatva</h2>
                                    </div>
                                    <div data-swiper-parallax="400" class="slide-text">
                                        <p>Simplify Complexity !</p>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div data-swiper-parallax="500" class="slide-btns">
                                        <a href="index.php#industry" class="theme-btn">Our services</a>
                                        <a href="<?= ABOUT_PATH ?>" class="theme-btn-s2">More about us</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <?php foreach ($carousel as $c) { ?>
                            <div class="swiper-slide">
                                <div class="slide-inner slide-bg-image" style="background-image: url('<?php echo FETCH_IMAGE . 'carousel/' . $c['file_url']; ?>');">
                                    <div class="container">
                                        <div data-swiper-parallax="300" class="slide-title">
                                            <h2><?= $c['title'] ?></h2>
                                        </div>
                                        <div data-swiper-parallax="400" class="slide-text">
                                            <p style="color:#fff"><?= $c['sub_title'] ?></p>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div data-swiper-parallax="500" class="slide-btns">
                                            <a href="index.php#industry" class="theme-btn">Our services</a>
                                            <a href="<?= ABOUT_PATH ?>" class="theme-btn-s2">More about us</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>


                <!-- swiper controls -->
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>

        <!-- end of caurosal section  -->


        <!-- start of achievements section  -->
        <section id="achivements" class="features-section-s2">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <?php foreach ($achivements as $a) { ?>
                            <div class="feature-grids clearfix">
                                <?php if ($a['id'] == 1) { ?>
                                    <div class="grid">
                                        <div class="icon">
                                            <i class="fi flaticon-star"></i>
                                        </div>
                                        <span class="count">01.</span>
                                        <h4><?= $a['title'] ?></h4>
                                    </div>
                                <?php } ?>

                                <?php if ($a['id'] == 2) { ?>
                                    <div class="grid" style="background-color: #fd5f17;">
                                        <div class="icon">
                                            <i class="fi flaticon-trophy icon-white"></i>
                                        </div>
                                        <span class="count">02.</span>
                                        <h4><?= $a['title']  ?></h4>
                                    </div>
                                <?php } ?>


                                <?php if ($a['id'] == 3) { ?>
                                    <div class="grid">
                                        <div class="icon">
                                            <i class="fi flaticon-leadership"></i>
                                        </div>
                                        <span class="count">03.</span>
                                        <h4><?= $a['title'] ?></h4>
                                    </div>
                            <?php }
                            } ?>

                            </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of achievements section -->


        <!-- start Industry Solution  -->
        <section id="industry" class="service-section-s2 section-padding">

            <div class="container">
                <div class=" row ">
                    <div class="col col-md-6">
                        <div class="section-title-s2">
                            <span style="font-size: 20px; font-weight : 700;">Industry Services</span>

                            <h2> <?php foreach ($company as $c) {  ?>
                                    <h3 style="font-size: 32px;"><?= $c['tagline'] ?></h3>
                                <?php } ?>
                            </h2>
                        </div>
                    </div>
                    <div class="col col-md-6">
                        <div class="title-text">
                            <p>Industry services offer tailored solutions for optimizing operations, ensuring efficiency, and meeting compliance in various sectors</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 col-md-2 col-sm-6">
                        <div class="service-grids clearfix">
                            <?php foreach ($features as $f) { ?>

                                <div class="grid services-card">
                                    <img src="<?php echo FETCH_IMAGE; ?>services/<?= $f['image'] ?>" alt="" width="320" height="200">
                                    <h4><a href="#"><?= $f['title'] ?></a></h4>
                                    <p><?= $f['subtitle'] ?></p>
                                    <a class="read-more" data-img="<?php echo FETCH_IMAGE; ?>services/<?= $f['image'] ?>" data-title="<?= $f['title'] ?>" data-description="<?= $f['description'] ?>">Read More <i class="fi flaticon-next"></i></a>
                                </div>

                                <div id="myModal" class="modal">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h2 id="modal-header-text" style="margin-top:-5px;margin-bottom:1px">Modal Header</h2>
                                        </div>
                                        <div class="content-container">
                                            <div class="image-card">
                                                <div class="image-section">
                                                    <img src="your-image.jpg" alt="Image Description" id="modalImage">
                                                </div>
                                            </div>
                                            <div class="description">
                                                <p id="modal-description">Modal Description goes here.</p>
                                            </div>
                                        </div>
                                        <span class="close">&times;</span>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- end industry solution -->


        <!-- start why-choose-section -->
        <section id="whychooseus" class="why-choose-section section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                        <div class="section-title-s3">

                            <?php foreach ($tagw as $tw) { ?>
                                <span style="font-size: 25px; font-weight : 700;">why choose us</span>
                                <h2><?= $tw['title'] ?></h2>
                                <p><?= $tw['subtitle'] ?></p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center align-items-center">
                    <div class="col col-xs-12">
                        <div class="why-choose-grids d-flex">
                            <div class="whychoose">
                                <?php foreach ($whychooseus as $w) { ?>
                                    <div class="grid">
                                        <div class="icon"><i class=" <?= $w['icon'] ?>" style=" color: <?= $w['iconcolor'] ?>"></i></div>
                                        <h3><?= $w['title'] ?></h3>
                                        <p><?= $w['subtitle'] ?></p>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- end why-choose-section -->
       

        <!-- start testimonials-section-s2 -->
        <section id="testimonials" class="testimonials-section-s2 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3">
                        <div class="section-title-s4">
                            <?php foreach ($tagt as $t) { ?>

                                <span style="font-size: 25px; font-weight : 700;">Testimonial</span>
                                <h3><?= $t['title'] ?></h3>
                                <h2><?= $t['subtitle'] ?></h2>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!-- <section id="carousel" class="hero-slider hero-style-3 carousel-item active">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="slide-inner slide-bg-image" style="background-image: url('<?php echo FETCH_IMAGE . 'carousel/1698900336374.jpg' ?>');">
                                <div class="container">
                                    <div data-swiper-parallax="300" class="slide-title">
                                        <h2>Siddhatva</h2>
                                    </div>
                                    <div data-swiper-parallax="400" class="slide-text">
                                        <p>Simplify Complexity !</p>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div data-swiper-parallax="500" class="slide-btns">
                                        <a href="index.php#industry" class="theme-btn">Our services</a>
                                        <a href="<?= ABOUT_PATH ?>" class="theme-btn-s2">More about us</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section> -->
            <div class="row justify-content-center">
                <div class="col col-xs-12">
                    <div class="testimonial-grids clearfix">
                        <?php foreach ($testimonials as $t) { ?>
                            <div class="grid text-center">
                                <div class="quote" style="box-shadow: 0 0 20px rgba(0, 0, 0, 0.2) !important;">
                                    <p><?= $t['description'] ?></p>
                                </div>
                                <div class="client-info">
                                    <div class="img-holder">
                                        <img src="<?php echo FETCH_IMAGE; ?>testimonials/<?= $t['image'] ?>">
                                    </div>
                                    <div class="details">
                                        <h5><?= $t['name'] ?></h5>
                                        <p><?= $t['position'] ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            </div> <!-- end container -->
        </section>
        <!-- end testimonials-section-s2 -->



        <!-- start featured-project  section-s2 -->
        <section id="project" class="featured-project-section-s2 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                        <div class="section-title-s5">
                            <?php foreach ($tagp as $p) { ?>
                                <span style="font-size: 25px; font-weight : 700;">Featured Projects </span>
                                <h2 style="overflow-wrap:break-word;"> <?= $p['title'] ?></h2></span>
                                <p style="overflow-wrap:break-word;"><?= $p['subtitle'] ?></p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-area">
                <div class="project-grids featured-project-slider clearfix">
                    <?php
                    $count = 1;
                    foreach ($faq as $f) { ?>
                        <div class="grid">
                            <div class="img-holder">
                                <img src="<?php echo FETCH_IMAGE; ?>faq/<?= $f['image'] ?>" alt>
                            </div>
                            <div class="overlay">
                                <span class="count"><?= $count ?>.</span>
                                <h3 style="overflow-wrap:break-word;"><?= $f['title'] ?></h3>
                                <p style="overflow-wrap:break-word;"><?= $f['subtitle'] ?></p>
                                <a class="read-more btn btn-orange" data-title="<?= $f['title'] ?>" data-img="<?php echo FETCH_IMAGE; ?>faq/<?= $f['image'] ?>" data-description="<?= $f['description'] ?>">Read More <i class="fi flaticon-next"></i></a>
                            </div>
                        </div>
                    <?php
                        $count++;
                    } ?>
                </div>
            </div>

        </section>
        <!-- end featured-project-section-s2 -->


        <!-- start partners-section -->
        <section id="partners" class="partners-section">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="section-title-s5">
                            <span style="text-align:center; font-size: 25px; font-weight: 700; color:#fd5f17">Clients</span>
                        </div>
                        <div class="partner-grids partners-slider">
                            <?php foreach ($brand as $b) { ?>
                                <div class="grid">
                                    <img src="<?php echo FETCH_IMAGE; ?>brand/<?= $b['image'] ?>" alt>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>

        <!-- end partners-section -->


        <!-- start fact-section -->
        <section id="fact" class="fun-fact-section">
            <div class="container containerfact">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="fun-fact-grids clearfix">
                            <?php foreach ($fact as $fa) { ?>
                                <div class="grid">
                                    <div class="info align-items-center" style="padding: 0px 0px 10px 0px; display: flex; align-items: center; justify-content:center">
                                        <div class="info-icon" style="margin-right: 30px;margin-left: -40px;color: #fff;">
                                            <i class="<?= $fa['icon'] ?>" style="font-size: 3rem;"></i>
                                        </div>
                                        <div class="info-text" style="display: flex; flex-direction: column;">
                                            <h3><span class="odometer" style="font-size: 30px;"><?= $fa['count'] ?></span></h3>
                                            <p style="text-align: left;"><?= $fa['title'] ?></p>
                                        </div>
                                    </div>

                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end fact-section -->


        <!-- start of term and policy -->


        <!-- start team-section -->
        <section id="team" class="team-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                        <div class="section-title-s5">
                            <?php foreach ($tagteam as $t) { ?>
                                <span style="font-size: 25px; font-weight : 700;"> Team</span>
                                <h2><?= $t['title'] ?></h2>
                                <p><?= $t['subtitle'] ?></p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="row justi">
                    <div class="col col-xs-12">
                        <div class="team-grids">
                            <?php foreach ($team as $t) { ?>
                                <div class="grid" style="box-shadow: 0 0 10px rgba(0,0,0,0.4);padding: 11;">
                                    <div class="img-social">
                                        <div class="img-holder">
                                            <img src="<?php echo FETCH_IMAGE; ?>team/<?= $t['image'] ?>" alt>
                                        </div>
                                        <div class="social">
                                            <ul>
                                                <?php if ($t['facebook_status'] == 1) { ?>
                                                    <li><a class="social-media-links" href="<?= $t['facebook_link'] ?>"><i class="ti-facebook"></i></a></li>
                                                <?php } ?>

                                                <?php if ($t['twitter_status'] == 1) { ?>
                                                    <li><a class="social-media-links" href="<?= $t['twitter_link'] ?>"><i class="ti-twitter-alt"></i></a></li>
                                                <?php } ?>

                                                <?php if ($t['linkedin_status'] == 1) { ?>
                                                    <li><a class="social-media-links" href="<?= $t['linkedin_link'] ?>"><i class="ti-linkedin"></i></a></li>
                                                <?php } ?>

                                                <?php if ($t['instagram_status'] == 1) { ?>
                                                    <li><a class="social-media-links" href="<?= $t['instagram_link'] ?>"><i class="ti-instagram"></i></a></li>
                                                <?php } ?>
                                            </ul>

                                        </div>
                                    </div>
                                    <div class="details">
                                        <h3><?= $t['name'] ?></h3>
                                        <span><?= $t['position'] ?></span>
                                    </div>

                                </div>
                            <?php } ?>

                        </div>
                    </div>
                </div>

            </div>
    </div> <!-- end container -->
    </section>
    <!-- end team-section -->


    <!-- contact us section  -->
    <section id="contact" class="quote-section quote-section-s2">
        <div class="content-area clearfix">
            <?php foreach ($template as $t) { ?>

                <div class="left-col">
                    <h2><?= $t['title'] ?></h2>
                    <div class="details">
                        <p><?= $t['subtitle'] ?></p>
                    <?php } ?>
                    <div class="clearfix">
                        <?php foreach ($points as $p) { ?>

                            <ul>
                                <li><i class="ti-check"></i><?= $p['point'] ?> </li>
                            </ul>

                    </div>
                <?php } ?>
                <div class="btns">
                    <a href="index.php#industry" class="theme-btn">Our Industry Service</a>
                    <!-- <a href="<?= INDEX_PATH ?>#contact" class="theme-btn-s3">Contact Us</a> -->

                </div>
                    </div>



                    <div class=" form right-col">
                        <div class="quote-area">
                            <?php foreach ($tagc as $n) { ?>

                                <h2><?= $n['title'] ?> </h2>
                                <p><?= $n['subtitle'] ?></p>
                            <?php  } ?>
                            <div id="contact">
                                <div style="margin-bottom: 20px;">
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Name*" required>
                                    <span class="name-error" id="name-error" style=" color : red ; "></span>
                                </div>
                                <div style="margin-bottom: 20px;">

                                    <input type="email" class="form-control" name="email" id="email" placeholder="Email*" required>
                                    <span class="email-error" id="email-error" style=" color : red ; "></span>
                                </div>

                                <div style="margin-bottom: 20px;">
                                    <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Phone*" required>
                                    <span class="mobile-error" id="mobile-error" style=" color : red ; "></span>

                                </div>
                                <div style="margin-bottom: 20px;">
                                    <textarea class="form-control" name="description" id="description" placeholder="Case Description..." required></textarea>
                                    <span class="description-error" id="description-error" style=" color : red ; "></span>

                                </div>
                                <div class="submit-area" style="margin-bottom: 20px;">
                                    <button class="theme-btn" onclick="return addContactus()">Submit</button>
                                </div>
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
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        </div>
    </section>

    <!-- end contact us -->


    <!-- start news  -->
    <section id="news" class="blog-section section-padding">
        <div class="container">
            <div class="row">
                <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                    <div class="section-title-s5">
                        <span style="font-size: 25px; font-weight : 700;"> News</span>

                        <?php foreach ($tagn as $n) { ?>

                            <h2><?= $n['title'] ?> </h2>
                            <p><?= $n['subtitle'] ?></p>
                        <?php  } ?>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col col-xs-12">
                    <div class="blog-grids">
                        <?php foreach ($news as $n) { ?>
                            <div class="grid">

                                <div class="entry-media">
                                    <img src="<?php echo FETCH_IMAGE; ?>news/<?= $n['image'] ?>" alt>
                                </div>
                                <div class="entry-body">
                                    <h4><a ><?= $n['title'] ?></a></h4>
                                    <p class="date"><?= $n['date'] ?></p>
                                    <a class="read-more" data-title="<?= $n['title'] ?>" data-img="<?php echo FETCH_IMAGE; ?>news/<?= $n['image'] ?>" data-description="<?= $n['description'] ?>" style="cursor:pointer;">Read More <i class="fi flaticon-next"></i></a>
                                </div>
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end news section -->

    <?php include("public/include/footer.php") ?>


    </div>
    <!-- end of page-wrapper -->



    <!-- All JavaScript files
    ================================================== -->
    <script src="public/assets/js/jquery.min.js"></script>
    <script src="public/assets/js/bootstrap.min.js"></script>

    <!-- Plugins for this template -->
    <script src="public/assets/js/jquery-plugin-collection.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>


    <!-- Custom script for this template -->
    <script src="public/assets/js/script.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Load the Latest Bootstrap 5 Framework -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

    <script src="<?= ASSETSPATH ?>/js/iconpicker/bootstrapicon-iconpicker.js"></script>

    <script src="<?= ASSETSPATH ?>/js/jquery.min.js"></script>
    <script src="<?= ASSETSPATH ?>/js/bootstrap.min.js"></script>

    <!-- Plugins for this template -->
    <script src="<?= ASSETSPATH ?>/js/jquery-plugin-collection.js"></script>


    <script>
        function addContactus() {
            //console.log("functiojn is ghetting called");
            var name = $('#name').val();
            var email = $('#email').val();
            var mobile = $('#mobile').val();
            var description = $('#description').val();
            // console.log(name);
            // console.log(email);
            // console.log(mobile);
            // console.log(description);
        var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
        if (!titlePattern.test(name)) {
        $('#name-error').show();
        $('#name-error').text("Invalid Name");
        return false;
        } else {
        $('#name-error').hide();
        }

        var mobilePattern = /^[7-9]\d{9}$/;
        if (!mobilePattern.test(mobile)) {
        $('#subject-error').show();
        $('#subject-error').text("Invalid Mobile");
        return false;
        } else {
        $('#subject-error').hide();
        }

        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailPattern.test(email)) {
        $('#email-error').show();
        $('#email-error').text("Invalid Email");
        return false;
        } else {
        $('#email-error').hide();
        }


        if (!titlePattern.test(description)) {
        $('#description-error').show();
        $('#description-error').text("Invalid Description");
        return false;
        } else {
        $('#description-error').hide();
        }


            $('.loader-wrapper').css('display', 'block');
            $.ajax({
                url: "<?= ABOUT_PATH ?>/contact",
                datatype: "json",
                type: 'POST',
                data: JSON.stringify({
                    'name': name,
                    'email': email,
                    'description': description,
                    'mobile': mobile
                }),
                success: function(data) {
                    console.log(data);
                    if (data == "success") {
                        $('.loader-wrapper').css('display', 'none');
                        Swal.fire({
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
            return false;
        }
    </script>

    <!-- <script>
function addContactus() {
   console.log("functiojn is ghetting called");
    var name = $('#name').val();
    var email = $('#email').val();
    var mobile = $('#mobile').val();
    var description = $('#description').val();
    var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (!emailRegex.test(email)) {
        $("#email-error").text("Please enter a valid email address");
        return false; 
     } 
     else 
     {
    $.ajax({
        type: 'POST',
        datatype: "json",
        url:"<?= ABOUT_PATH ?>/contact",
        data:JSON.stringify({
        'name': name,
        'email' : email,
        'mobile' : mobile,
        'description' : description
      }),
        success : function (data)
        {
            console.log("in success");
           // window.location.href = "<?= INDEX_PATH ?>/pretemplate"
        window.location.reload();
        },
        error: function(data){
           // window.location.href = "<?= COMMON_DESIGN_PATH ?>/pretemplate"
                console.log("error is" + JSON.stringify(data));

        }
    
      });

    }
}


</script> -->
    <script>
        var modal = document.getElementById('myModal');
        var closeButton = document.getElementsByClassName('close')[0];
        var modalDescription = document.getElementById('modal-description');
        var modalTitle = document.getElementById('modal-header-text');
        var modalImage = document.getElementById("modalImage");

        function openModal(description, title, imageSource) {
            modal.style.display = 'block';
            modalDescription.innerHTML = description;
            modalTitle.innerHTML = title;
            modalImage.src = imageSource;
        }

        function closeModal() {
            modal.style.display = 'none';
        }
        var readMoreLinks = document.querySelectorAll('.read-more');
        readMoreLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                var description = this.getAttribute('data-description');
                var title = this.getAttribute('data-title');
                var imageSource = this.getAttribute('data-img');

                openModal(description, title, imageSource);
            });
        });
        closeButton.addEventListener('click', closeModal);
        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                closeModal();
            }
        });
    </script>

</body>

</html>